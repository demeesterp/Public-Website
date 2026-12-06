<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle = $pageTitle ?? $siteName;
$pageDescription = $pageDescription ?? $siteDescription;
$hasMath = $hasMath ?? false;
$activeSection = $activeSection ?? '';
$canonicalPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#122D46">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="canonical" href="<?= e($canonicalPath) ?>">
    <title><?= e($pageTitle) ?> · <?= e($siteName) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= site_path('assets/images/favicon.svg') ?>">
    <link rel="stylesheet" href="<?= site_path('assets/css/site.css') ?>">
<?php if ($hasMath): ?>
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']],
                displayMath: [['$$', '$$'], ['\\[', '\\]']]
            },
            options: {
                skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code']
            }
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
<?php endif; ?>
</head>
<body class="site-body">
    <a class="skip-link" href="#page-content">Skip to content</a>
