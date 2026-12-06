<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$activeSection = $activeSection ?? '';
if ($activeSection === '' && str_contains(str_replace('\\', '/', (string) ($_SERVER['PHP_SELF'] ?? '')), '/foundations/')) {
    $activeSection = 'foundations';
}
$navigationItems = [
    ['key' => 'introduction', 'label' => 'Introduction', 'href' => 'index.php'],
    ['key' => 'applications', 'label' => 'Potential Applications', 'href' => 'applications.php'],
    ['key' => 'foundations', 'label' => 'Scientific Foundations', 'href' => 'foundations/index.php'],
    ['key' => 'research', 'label' => 'Ongoing Research', 'href' => 'research/index.php'],
];
?>
<header class="site-header">
    <div class="container site-header__inner">
        <a class="site-brand" href="<?= site_path('index.php') ?>" aria-label="Microstate Engineering home">
            <span class="site-brand__mark" aria-hidden="true"><span></span></span>
            <span class="site-brand__text">
                <span class="site-brand__name">Microstate Engineering</span>
                <span class="site-brand__descriptor">A research concept in formation</span>
            </span>
        </a>

        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation">
            <span class="menu-toggle__label">Menu</span>
            <span class="menu-toggle__icon" aria-hidden="true"><span></span><span></span></span>
        </button>

        <nav class="main-navigation" id="main-navigation" aria-label="Main navigation">
            <ul>
<?php foreach ($navigationItems as $item): ?>
                <?php $isActive = $activeSection === $item['key']; ?>
                <li>
                    <a href="<?= site_path($item['href']) ?>"<?= $isActive ? ' aria-current="page" class="is-active"' : '' ?>><?= e($item['label']) ?></a>
                </li>
<?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
<span id="page-content" class="skip-target" tabindex="-1"></span>
