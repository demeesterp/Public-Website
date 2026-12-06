<?php

$pageTitle = 'Scientific Foundations';
$pageDescription = 'Quantum, computational and statistical foundations for exploring Microstate Engineering.';
$activeSection = 'foundations';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navigation.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Scientific Foundations</p>
            <h1>A reference library for describing matter and its behaviour</h1>
            <p>Microstate Engineering draws upon several established fields of scientific research. Each provides a different perspective on the behaviour of physical systems.</p>
        </div>
    </section>

    <section class="content-section content-section--wide">
        <div class="container">
            <div class="prose">
                <p>To understand how the behaviour of a system can be influenced through deliberate physical modifications, we first need to understand how the system itself can be described.</p>
                <p>Quantum mechanics provides the fundamental description of matter at the atomic and molecular levels. However, the mathematical complexity of interacting particles requires the development of approximate computational methods. Hartree–Fock theory, post-Hartree–Fock methods and Density Functional Theory provide different approaches to this problem.</p>
                <p>Knowing the properties of individual microscopic states is only part of the problem. Physical systems can occupy many different states, and their observable behaviour depends on how these states are populated. Statistical mechanics provides the theoretical framework for understanding the relationship between microscopic states and macroscopic properties.</p>
                <p>The populations of microscopic states do not, however, provide a complete description of the behaviour of a system. We also need to understand how the system evolves between these states. Transition state theory, reaction networks and other approaches to system dynamics help us investigate these processes.</p>
                <p>Finally, we need to understand how a system responds when its physical conditions are modified. Perturbation theory, chemical reactivity theory and other methods provide tools for investigating how changes in interactions, geometry or environment influence the properties and behaviour of a system.</p>
                <p>It is within the relationship between these scientific disciplines that we wish to explore the possibilities of Microstate Engineering.</p>
                <p>The following sections introduce the scientific principles and computational methods that are relevant to this exploration.</p>
            </div>

            <div class="foundation-groups">
                <section class="foundation-group">
                    <div>
                        <p class="foundation-group__label">Group I</p>
                        <h2>Physical Description of Matter</h2>
                    </div>
                    <div>
                        <p>Before we can investigate how the behaviour of matter can be influenced, we need a physical description of matter itself.</p>
                        <p>At the molecular level, matter consists of interacting electrons and atomic nuclei. Quantum mechanics provides the mathematical framework for describing these systems, their interactions and their physical properties.</p>
                        <p>The molecular Schrödinger equation constitutes the starting point of this description.</p>
                        <div class="foundation-article-links">
                            <a class="foundation-article-link" href="<?= site_path('foundations/quantum-foundations.php') ?>">Quantum Foundations</a>
                        </div>
                    </div>
                </section>

                <section class="foundation-group">
                    <div>
                        <p class="foundation-group__label">Group II</p>
                        <h2>Computational Description of Matter</h2>
                    </div>
                    <div>
                        <p>Although quantum mechanics provides the fundamental equations describing molecular systems, solving these equations directly is generally impractical.</p>
                        <p>Several computational methods have therefore been developed to obtain approximate solutions and extract physically meaningful information from molecular systems.</p>
                        <p>The variational theorem provides a mathematical foundation for many of these methods. Hartree–Fock theory, post-Hartree–Fock methods and Density Functional Theory offer different approaches to describing electronic structure and calculating molecular properties.</p>
                        <p>These methods provide computational tools with which we can investigate how molecular systems behave and how their properties change when their physical conditions are modified.</p>
                        <div class="foundation-article-links">
                            <a class="foundation-article-link" href="<?= site_path('foundations/variational-theorem.php') ?>">Variational Theorem</a>
                            <a class="foundation-article-link" href="<?= site_path('foundations/hartree-fock.php') ?>">Hartree–Fock Theory</a>
                            <a class="foundation-article-link" href="<?= site_path('foundations/post-hartree-fock.php') ?>">Post Hartree–Fock</a>
                            <a class="foundation-article-link" href="<?= site_path('foundations/density-functional-theory.php') ?>">Density Functional Theory</a>
                        </div>
                    </div>
                </section>

                <section class="foundation-group">
                    <div>
                        <p class="foundation-group__label">Group III</p>
                        <h2>Statistical Behaviour of Matter</h2>
                    </div>
                    <div>
                        <p>A description of the individual microscopic states of a physical system does not necessarily explain its observable behaviour.</p>
                        <p>Under given physical conditions, a system may occupy many different microscopic states, each contributing to its overall behaviour according to its probability.</p>
                        <p>Statistical mechanics establishes the relationship between these microscopic states, their statistical distributions and the macroscopic properties of the system.</p>
                        <p>This introduces an important perspective for Microstate Engineering: influencing the behaviour of a physical system may involve modifying the conditions that determine the statistical distribution of its microscopic states.</p>
                        <div class="foundation-article-links">
                            <a class="foundation-article-link" href="<?= site_path('foundations/ensemble-theory.php') ?>">Ensemble Theory</a>
                        </div>
                    </div>
                </section>

                <section class="foundation-group">
                    <div>
                        <p class="foundation-group__label">Group IV</p>
                        <h2>Influencing the Behaviour of Matter</h2>
                    </div>
                    <div>
                        <p>Having introduced the physical, computational and statistical descriptions of matter, we can now consider how the behaviour of a system may be influenced.</p>
                        <p>Modifying a system's geometry, composition, interactions or environment can change the relative stability of its microscopic states, the transition rates between them and the response of the system to further perturbations.</p>
                        <p>Transition state theory, reaction network theory and chemical reactivity theory provide different scientific perspectives on these phenomena.</p>
                        <p>The relationship between these perspectives and their potential contribution to Microstate Engineering is a subject of our ongoing exploration.</p>
                        <div class="foundation-article-links">
                            <a class="foundation-article-link" href="<?= site_path('foundations/ensemble-modulation.php') ?>">Ensemble Modulation</a>
                            <a class="foundation-article-link" href="<?= site_path('foundations/reactivity-indexes.php') ?>">Reactivity Indexes</a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
