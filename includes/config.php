<?php

declare(strict_types=1);

$siteName = 'Microstate Engineering';
$siteTagline = 'Exploring the microscopic behaviour of matter';
$siteDescription = 'An evolving research concept about how physical conditions influence the distribution and transitions of microscopic states.';
$siteYear = '2026';

/**
 * The site is designed to be uploaded to the document root of the hosting account.
 * Keeping links root-relative avoids any dependency on the server's filesystem path.
 */
function site_path(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function current_script(): string
{
    return basename((string) ($_SERVER['PHP_SELF'] ?? ''));
}

