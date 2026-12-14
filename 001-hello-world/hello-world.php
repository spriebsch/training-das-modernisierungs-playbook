<?php

if (PHP_VERSION_ID < 80500) {
    fwrite(STDERR, 'Du verwendest PHP ' . PHP_VERSION . ". Für das Training brauchst du mindestens PHP 8.5.\n");
    fwrite(STDERR, "Wie du php-devbox installierst, steht in Willkommen/php-devbox/README.md.\n");
    exit(1);
}

echo "Hello, World!\n";
echo 'Du verwendest PHP ' . PHP_VERSION . ".\n";
echo "Alles bereit für das Training!\n";
