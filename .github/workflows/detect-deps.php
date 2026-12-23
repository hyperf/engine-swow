<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */
if (PHP_OS_FAMILY !== 'Darwin') {
    echo 'This script is only for macOS for now';
    exit(1);
}

$library = match ($argv[1] ?? '') {
    'openssl' => 'ssl',
    'curl' => 'curl',
    'libpq' => 'pq',
    default => throw new InvalidArgumentException('Expected openssl, curl or libpq'),
};

// Homebrew upgrades can leave stale Cellar paths in php-config --ldflags.
// Match the libraries actually loaded by PHP or its shared extensions.
$extension = $library === 'pq' ? 'pdo_pgsql' : $argv[1];
$extensionDir = trim((string) shell_exec('php-config --extension-dir'));
foreach ([PHP_BINARY, "{$extensionDir}/{$extension}.so"] as $binary) {
    if (! is_file($binary)) {
        continue;
    }
    $links = (string) shell_exec('otool -L ' . escapeshellarg($binary));
    if (! preg_match("~^\\s*(\\S+/lib{$library}(?:\\.\\d+)*\\.dylib)\\s~m", $links, $matches)) {
        continue;
    }
    $file = str_replace('@loader_path', dirname($binary), $matches[1]);
    $prefix = realpath(dirname($file, 2));
    if ($prefix && is_file($file) && is_dir("{$prefix}/include") && is_dir("{$prefix}/lib/pkgconfig")) {
        echo $prefix;
        exit(0);
    }
}
throw new RuntimeException("Cannot locate PHP's lib{$library} development files");
