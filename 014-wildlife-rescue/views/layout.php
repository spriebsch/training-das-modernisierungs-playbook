<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $this->escape($title) ?> · Isarwinkel</title>
<style><?php readfile(__DIR__ . '/station.css') ?></style>
</head>
<body>
<header>
    <div><strong>Wildtierstation Isarwinkel</strong> <small>Stationsbuch</small></div>
    <nav>
        <?php foreach (['/'=>'Tierbestand','/gehege'=>'Gehege','/statistik'=>'Statistik',
                       '/aufnahme'=>'Aufnehmen','/verlegung'=>'Verlegen','/auswilderung'=>'Auswildern'] as $url => $caption): ?>
            <a href="<?= $url ?>" <?= $url === $path ? 'aria-current="page"' : '' ?>><?= $caption ?></a>
        <?php endforeach ?>
    </nav>
</header>
<main>
    <h1><?= $this->escape($title) ?></h1>
    <?php if (isset($notice)): ?><p role="status"><?= $this->escape($notice) ?></p><?php endif ?>
    <?php if (isset($error)): ?><p role="alert"><?= $this->escape($error) ?></p><?php endif ?>
    <?php require __DIR__ . '/' . $template . '.php' ?>
</main>
</body>
</html>
