<?php
declare(strict_types=1);

function seo_meta(string $title, string $description, string $canonicalPath = ''): void
{
    $fullTitle = $title . ' • ' . APP_NAME;
    $canonical = $canonicalPath !== '' ? base_url($canonicalPath) : '';

    echo '<title>' . e($fullTitle) . '</title>' . PHP_EOL;
    echo '<meta name="description" content="' . e($description) . '">' . PHP_EOL;
    if ($canonical !== '') {
        echo '<link rel="canonical" href="' . e($canonical) . '">' . PHP_EOL;
    }
}
