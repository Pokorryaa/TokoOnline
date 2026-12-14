<?php
$src = 'C:/laragon/www/project_pemograman/assets';
$dst = __DIR__ . '/public/assets';

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($iterator as $item) {
    $target = $dst . '/' . $iterator->getSubPathname();

    if ($item->isDir()) {
        if (! is_dir($target)) {
            mkdir($target, 0777, true);
        }
    } else {
        if (! is_dir(dirname($target))) {
            mkdir(dirname($target), 0777, true);
        }
        copy($item->getPathname(), $target);
        echo "Copied {$target}\n";
    }
}
