<?php

$pageTitle = 'Ongoing Research';
$pageDescription = 'A chronological research space for the evolving Microstate Engineering project.';
$activeSection = 'research';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navigation.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Ongoing Research</p>
            <h1>Documenting the evolution of the project</h1>
            <p>This section will function as a scientific research blog documenting the evolution of the Microstate Engineering project.</p>
        </div>
    </section>

    <section class="content-section">
        <div class="container">
            <div class="prose">
                <p>Future articles may contain research questions, working hypotheses, scientific reasoning, computational experiments, research results and observations, research methods, scientific software developments and open questions.</p>
            </div>

            <div class="research-empty">
                <span class="research-empty__mark" aria-hidden="true">R</span>
                <h2>No research articles have been approved for publication yet.</h2>
                <p>The research overview will present published entries chronologically, with the most recent articles first. New articles will be added as the project develops and the scientific text is ready for review.</p>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
