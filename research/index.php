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

            <div class="research-list" aria-label="Published research summaries">
                <article class="research-entry">
                    <div class="research-entry__meta">
                        <time datetime="2001">2001</time>
                        <span>Research summary</span>
                    </div>
                    <div>
                        <h2><a href="<?= site_path('research/rnase-t1-quantum-chemistry.php') ?>">Quantum chemical reactivity indexes and the RNase T1 reaction mechanism</a></h2>
                        <p>A summary of a study using natural bond orbital analysis, Mulliken populations and condensed Fukui functions to investigate how RNase T1 reshapes the electronic environment around a phosphate substrate.</p>
                        <a class="text-link" href="<?= site_path('research/rnase-t1-quantum-chemistry.php') ?>">Read the research summary</a>
                    </div>
                </article>

                <article class="research-entry">
                    <div class="research-entry__meta">
                        <time>Current</time>
                        <span>Research infrastructure</span>
                    </div>
                    <div>
                        <h2><a href="<?= site_path('research/computational-research-environment.php') ?>">Developing a computational research environment for Microstate Engineering</a></h2>
                        <p>An overview of the software environment for defining molecular models, running quantum chemical workflows, extracting structured results and exploring electronic structure interactively.</p>
                        <a class="text-link" href="<?= site_path('research/computational-research-environment.php') ?>">Read the research article</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
