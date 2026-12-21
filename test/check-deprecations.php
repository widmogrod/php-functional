<?php

declare(strict_types=1);

/*
 * Fails when loading the library emits a PHP deprecation.
 *
 * PHPUnit loads the Composer autoloader, and with it the "files" entries of composer.json,
 * before it registers its error handler, so failOnDeprecation does not see deprecations
 * raised there. This script loads the autoloader and every file of src/ and fails on
 * deprecations raised in src/.
 */

error_reporting(E_ALL);

$src = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;
$found = [];

set_error_handler(function (int $errno, string $message, string $file, int $line) use ($src, &$found): bool {
    if (!str_starts_with($file, $src)) {
        return false;
    }

    $found[] = sprintf('%s in %s on line %d', $message, $file, $line);

    return true;
}, E_DEPRECATED | E_USER_DEPRECATED);

require dirname(__DIR__) . '/vendor/autoload.php';

// let() and Algebra\Let are deprecated aliases that the library does not load on PHP 8.6 and later.
$skip = PHP_VERSION_ID >= 80600
    ? ['Monad/Control/Doo/let.php', 'Monad/Control/Doo/Algebra/Let.php']
    : [];

// Classes are only loaded when they are used, so load every file.
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    $relative = str_replace(DIRECTORY_SEPARATOR, '/', substr($file->getPathname(), strlen($src)));
    if ($file->getExtension() === 'php' && !in_array($relative, $skip, true)) {
        require_once $file->getPathname();
    }
}

restore_error_handler();

if ($found) {
    fwrite(STDERR, "Loading src/ emits deprecations:\n - " . implode("\n - ", $found) . "\n");
    exit(1);
}

echo 'Loading src/ emits no deprecations on PHP ' . PHP_VERSION . "\n";
