<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle = $pageTitle ?? $siteName;
$pageDescription = $pageDescription ?? $siteDescription;
$hasMath = $hasMath ?? false;
$activeSection = $activeSection ?? '';
$canonicalPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
$canonicalPath = site_path($canonicalPath);
$canonicalUrl = site_url($canonicalPath);
$documentTitle = $pageTitle === $siteName ? $siteName : $pageTitle . ' · ' . $siteName;
$openGraphType = preg_match('#^/(foundations|research)/[^/]+\.php$#', $canonicalPath) === 1 ? 'article' : 'website';
$structuredData = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebPage',
            '@id' => $canonicalUrl . '#webpage',
            'url' => $canonicalUrl,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => site_url('/') . '#website'],
            'inLanguage' => 'en',
        ],
    ],
];
if ($canonicalPath === '/') {
    array_unshift($structuredData['@graph'], [
        '@type' => 'WebSite',
        '@id' => site_url('/') . '#website',
        'url' => site_url('/'),
        'name' => $siteName,
        'description' => $siteDescription,
        'inLanguage' => 'en',
    ]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#122D46">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <title><?= e($documentTitle) ?></title>
    <meta property="og:type" content="<?= e($openGraphType) ?>">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($documentTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:locale" content="en_GB">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= e($documentTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <link rel="stylesheet" href="<?= site_path('assets/css/site.css') ?>">
    <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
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
