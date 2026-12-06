<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$articleSequence = [
    ['file' => 'quantum-foundations.php', 'label' => 'Quantum Foundations'],
    ['file' => 'variational-theorem.php', 'label' => 'Variational Theorem'],
    ['file' => 'hartree-fock.php', 'label' => 'Hartree–Fock Theory'],
    ['file' => 'post-hartree-fock.php', 'label' => 'Post Hartree–Fock'],
    ['file' => 'density-functional-theory.php', 'label' => 'Density Functional Theory'],
    ['file' => 'ensemble-theory.php', 'label' => 'Ensemble Theory'],
    ['file' => 'ensemble-modulation.php', 'label' => 'Ensemble Modulation'],
    ['file' => 'reactivity-indexes.php', 'label' => 'Reactivity Indexes'],
];
$articleIndex = array_search(current_script(), array_column($articleSequence, 'file'), true);
?>
<?php if ($articleIndex !== false): ?>
<nav class="article-pagination" aria-label="Scientific article navigation">
    <div class="article-pagination__inner">
<?php if ($articleIndex > 0): ?>
        <a href="<?= site_path('foundations/' . $articleSequence[$articleIndex - 1]['file']) ?>">
            <span class="article-pagination__label">Previous article</span>
            <?= e($articleSequence[$articleIndex - 1]['label']) ?>
        </a>
<?php endif; ?>
<?php if ($articleIndex < count($articleSequence) - 1): ?>
        <a href="<?= site_path('foundations/' . $articleSequence[$articleIndex + 1]['file']) ?>">
            <span class="article-pagination__label">Next article</span>
            <?= e($articleSequence[$articleIndex + 1]['label']) ?>
        </a>
<?php endif; ?>
    </div>
</nav>
<?php endif; ?>
<footer class="site-footer">
    <div class="container site-footer__inner">
        <p>Microstate Engineering is an evolving research concept, not a completed scientific theory.</p>
        <p class="site-footer__copyright">© <?= e($siteYear) ?> Microstate Engineering</p>
    </div>
</footer>
<script src="<?= site_path('assets/js/site.js') ?>"></script>
</body>
</html>
