<?php declare(strict_types=1);

function gitPaths(array $arguments): array
{
    $process = proc_open(['git', ...$arguments], [1 => ['pipe', 'w']], $pipes);
    if ($process === false) {
        throw new RuntimeException('Git konnte nicht gestartet werden.');
    }

    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    if (proc_close($process) !== 0 || $output === false) {
        throw new RuntimeException('Git-Dateiliste konnte nicht gelesen werden.');
    }

    return explode("\0", rtrim($output, "\0"));
}

function composerProjects(): array
{
    return array_filter(
        gitPaths(['ls-files', '-z', '--deduplicate', '--', ':(glob)**/composer.json']),
        static fn (string $file): bool => $file !== ''
            && preg_match('~(?:^|/)(?:vendor|node_modules)/~', $file) !== 1,
    );
}

function projectChanged(string $directory, ?array $changedPaths): bool
{
    if ($changedPaths === null || $directory === '.') {
        return $changedPaths !== [];
    }

    $prefix = $directory . '/';
    foreach ($changedPaths as $path) {
        if (str_starts_with($path, $prefix)) {
            return true;
        }
    }

    return false;
}

function dependenciesAvailable(string $manifest): bool
{
    if (is_file(dirname($manifest) . '/vendor/composer/installed.json')) {
        return true;
    }

    $contents = file_get_contents($manifest);
    if ($contents === false) {
        throw new RuntimeException('Composer-Konfiguration konnte nicht gelesen werden: ' . $manifest);
    }
    $composer = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
    $requirements = array_keys(($composer['require'] ?? []) + ($composer['require-dev'] ?? []));

    foreach ($requirements as $requirement) {
        if (str_contains($requirement, '/')) {
            return false;
        }
    }

    return true;
}

try {
    $mode = $argv[1] ?? '';
    if ($mode !== '--all' && $mode !== '--changed') {
        throw new RuntimeException('Aufruf: php bin/training-autoload.php --all|--changed');
    }

    $root = dirname(__DIR__);
    chdir($root);
    $changedPaths = null;
    if ($mode === '--changed') {
        exec('git rev-parse --verify --quiet ORIG_HEAD', result_code: $status);
        if ($status === 0) {
            $changedPaths = array_filter(
                gitPaths(['diff', '--name-only', '--no-renames', '-z', 'ORIG_HEAD', 'HEAD', '--']),
                static fn (string $path): bool => $path !== '',
            );
        }
    }

    $failed = false;
    foreach (composerProjects() as $manifest) {
        $directory = dirname($manifest);
        if (!is_file($manifest) || !projectChanged($directory, $changedPaths)) {
            continue;
        }
        if (!dependenciesAvailable($manifest)) {
            fwrite(STDERR, "Übersprungen: $directory (Composer-Pakete fehlen).\n");
            continue;
        }

        fwrite(STDOUT, "Composer-Autoloader: $directory\n");
        if (!chdir($root . '/' . $directory)) {
            throw new RuntimeException('Projektverzeichnis konnte nicht geöffnet werden: ' . $directory);
        }
        try {
            passthru('composer --no-interaction --no-plugins --no-scripts dump-autoload', $status);
            if ($status !== 0) {
                fwrite(STDERR, "Composer-Autoloader konnte nicht erzeugt werden: $directory\n");
                $failed = true;
            }
        } finally {
            chdir($root);
        }
    }

    exit($failed ? 1 : 0);
} catch (Throwable $error) {
    fwrite(STDERR, 'Training: ' . $error->getMessage() . "\n");
    exit(1);
}
