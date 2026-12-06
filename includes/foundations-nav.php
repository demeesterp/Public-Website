<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentArticle = current_script();
$foundationGroups = [
    [
        'label' => 'Group I',
        'title' => 'Physical Description of Matter',
        'articles' => [
            ['file' => 'quantum-foundations.php', 'label' => 'Quantum Foundations'],
        ],
    ],
    [
        'label' => 'Group II',
        'title' => 'Computational Description of Matter',
        'articles' => [
            ['file' => 'variational-theorem.php', 'label' => 'Variational Theorem'],
            ['file' => 'hartree-fock.php', 'label' => 'Hartree–Fock Theory'],
            ['file' => 'post-hartree-fock.php', 'label' => 'Post Hartree–Fock'],
            ['file' => 'density-functional-theory.php', 'label' => 'Density Functional Theory'],
        ],
    ],
    [
        'label' => 'Group III',
        'title' => 'Statistical Behaviour of Matter',
        'articles' => [
            ['file' => 'ensemble-theory.php', 'label' => 'Ensemble Theory'],
        ],
    ],
    [
        'label' => 'Group IV',
        'title' => 'Influencing the Behaviour of Matter',
        'articles' => [
            ['file' => 'ensemble-modulation.php', 'label' => 'Ensemble Modulation'],
            ['file' => 'reactivity-indexes.php', 'label' => 'Reactivity Indexes'],
        ],
    ],
];
?>
<aside class="foundation-nav" aria-label="Scientific foundations navigation">
    <details class="foundation-nav__details">
        <summary>
            <span>Scientific foundations</span>
            <span class="foundation-nav__summary-note">8 articles</span>
        </summary>
        <div class="foundation-nav__links">
            <a class="foundation-nav__overview<?= $currentArticle === 'index.php' ? ' is-active' : '' ?>" href="<?= site_path('foundations/index.php') ?>">Overview</a>
<?php foreach ($foundationGroups as $group): ?>
            <div class="foundation-nav__group">
                <p class="foundation-nav__group-label"><?= e($group['label']) ?></p>
                <p class="foundation-nav__group-title"><?= e($group['title']) ?></p>
<?php foreach ($group['articles'] as $article): ?>
                <a class="foundation-nav__article<?= $currentArticle === $article['file'] ? ' is-active' : '' ?>" href="<?= site_path('foundations/' . $article['file']) ?>">
                    <?= e($article['label']) ?>
                </a>
<?php endforeach; ?>
            </div>
<?php endforeach; ?>
        </div>
    </details>
</aside>
