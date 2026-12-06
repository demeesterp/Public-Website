<?php

$pageTitle = 'Microstate Engineering';
$pageDescription = 'Exploring how physical conditions influence the distribution and transitions of microscopic states.';
$activeSection = 'introduction';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navigation.php';
?>

<main id="main">
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__copy">
                <p class="eyebrow">Microstate Engineering / Research concept</p>
                <h1>Microstate Engineering</h1>
                <p class="hero__subtitle">Exploring the microscopic behaviour of matter</p>
                <p class="hero__lead">A starting point for investigating how the conditions around a physical system influence the microscopic states it can occupy and the transitions it can undergo.</p>
                <div class="hero__actions">
                    <a class="button" href="#working-definition">Read the working definition</a>
                    <a class="hero__link" href="<?= site_path('foundations/index.php') ?>">Explore the scientific foundations</a>
                </div>
            </div>

            <div class="state-map" aria-label="Conceptual map showing states, interactions and transitions">
                <div class="state-map__grid" aria-hidden="true"></div>
                <span class="state-map__orbit" aria-hidden="true"></span>
                <span class="state-map__orbit" aria-hidden="true"></span>
                <span class="state-map__orbit" aria-hidden="true"></span>
                <span class="state-map__node state-map__node--center" aria-hidden="true"></span>
                <span class="state-map__node state-map__node--one" aria-hidden="true"></span>
                <span class="state-map__node state-map__node--two" aria-hidden="true"></span>
                <span class="state-map__node state-map__node--three" aria-hidden="true"></span>
                <span class="state-map__node state-map__node--four" aria-hidden="true"></span>
                <span class="state-map__label state-map__label--top">Accessible states</span>
                <span class="state-map__label state-map__label--bottom">Interactions · transitions</span>
                <p class="state-map__caption">The central question: can changing constraints reshape the distributional regime of a system without prescribing a target trajectory?</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container content-grid">
            <div class="prose">
                <div class="section-heading">
                    <p class="section-kicker">The starting point</p>
                    <h2>What is Microstate Engineering?</h2>
                </div>
                <p>Microstate Engineering explores how the behaviour of physical systems can be influenced by modifying the conditions that govern their microscopic behaviour.</p>
                <p>Rather than directly controlling individual microscopic events, the idea is to modify the system or its environment in such a way that certain states and transitions become more probable and others less probable.</p>
            </div>
            <aside class="side-note">
                <strong>Scope</strong>
                <p>This definition is a starting point for the research and may evolve as our understanding develops.</p>
            </aside>
        </div>
    </section>

    <section class="section section--muted" id="working-definition">
        <div class="container">
            <div class="definition-panel">
                <p class="definition-panel__label">Working definition</p>
                <blockquote>Microstate Engineering is the deliberate modification of a system's structural constraints and couplings so as to redefine its distributional regime over microstates (or coarse-grained state classes), by altering the accessible support and transition structure of its state space — without specifying target states or trajectories.</blockquote>
                <span class="definition-panel__emphasis">It reshapes what a system can do, not merely what it is.</span>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container content-grid">
            <div class="prose">
                <div class="section-heading">
                    <p class="section-kicker">A microscopic perspective</p>
                    <h2>Understanding the concept</h2>
                </div>
                <p>Matter is not static. At the microscopic level, physical systems can exist in many different configurations and states.</p>
                <p>These microscopic states, or microstates, are not necessarily equally probable. The physical properties of a system, its internal interactions and its environment influence both the probability of these states and the possibility of transitions between them.</p>
                <p>Microstate Engineering investigates whether and how we can modify these conditions to influence the resulting behaviour of the system.</p>
                <p>Instead of attempting to control every individual particle or microscopic event, we seek to understand and influence the physical mechanisms that govern their collective behaviour.</p>
            </div>
            <aside class="side-note">
                <strong>Three connected questions</strong>
                <p>Which states are accessible? How are they distributed? What controls the transitions between them?</p>
            </aside>
        </div>
    </section>

    <section class="section section--muted">
        <div class="container content-grid">
            <div class="prose">
                <div class="section-heading">
                    <p class="section-kicker">Inspiration from nature</p>
                    <h2>Learning from enzymes</h2>
                </div>
                <p>One of the original sources of inspiration for Microstate Engineering is the remarkable ability of enzymes to influence matter at the molecular and atomic levels.</p>
                <p>Enzymes create specific molecular environments that profoundly influence chemical reactivity. Through their structure and interactions with other molecules, they can make chemical transformations occur much more readily than they would otherwise.</p>
                <p>This observation raises two fundamental questions:</p>
                <ul>
                    <li>What are the physical mechanisms that allow enzymes to influence molecular behaviour so effectively?</li>
                    <li>Can we identify general principles behind these mechanisms and eventually find other ways of exploiting them?</li>
                </ul>
                <p>Enzymes therefore provide a natural starting point for exploring Microstate Engineering.</p>
            </div>
            <aside class="side-note">
                <strong>Questions before conclusions</strong>
                <p>Enzymes are a starting point for investigation, not proof of a completed general theory.</p>
            </aside>
        </div>
    </section>

    <section class="section">
        <div class="container content-grid">
            <div class="prose">
                <div class="section-heading">
                    <p class="section-kicker">The objective of the research</p>
                    <h2>From established disciplines to an open field of study</h2>
                </div>
                <p>The objective of this project is to explore Microstate Engineering as a field of research.</p>
                <p>It seeks to develop a better understanding of how microscopic states, interactions and transitions determine the behaviour of physical systems, and how this behaviour can be influenced through deliberate physical modifications.</p>
                <p>The research draws upon established scientific disciplines, including quantum mechanics, statistical mechanics and chemical reactivity theory.</p>
                <p>Microstate Engineering is not presented here as a completed scientific theory, but as an evolving research concept whose principles, possibilities and limitations remain to be explored.</p>
            </div>
            <aside class="side-note">
                <strong>Continue exploring</strong>
                <p>Read the potential applications for educational examples, or open the scientific foundations for the underlying methods and theory.</p>
            </aside>
        </div>
        <div class="container pathways" aria-label="Explore the website">
            <a class="pathway-card" href="<?= site_path('applications.php') ?>">
                <span class="pathway-card__number">01 / Potential applications</span>
                <span>
                    <h3>See the concept in context</h3>
                    <p>Educational examples across reactions, materials, self-assembly and transport.</p>
                </span>
            </a>
            <a class="pathway-card" href="<?= site_path('foundations/index.php') ?>">
                <span class="pathway-card__number">02 / Scientific foundations</span>
                <span>
                    <h3>Build the scientific picture</h3>
                    <p>Eight articles connecting quantum, computational and statistical descriptions of matter.</p>
                </span>
            </a>
            <a class="pathway-card" href="<?= site_path('research/index.php') ?>">
                <span class="pathway-card__number">03 / Ongoing research</span>
                <span>
                    <h3>Follow the work as it develops</h3>
                    <p>A chronological research space that will grow as articles are approved for publication.</p>
                </span>
            </a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
