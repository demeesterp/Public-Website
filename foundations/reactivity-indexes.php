<?php
// Per-page values (override before including header.php)
$pageTitle = 'Reactivity Indices: Klopman & Fukui';
$pageDescription = 'Use Fukui functions and perturbation theory to predict reactivity as sensitivity to constraints.';
$hasMath = true;
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/nav.php'; ?>

<div class='container mt-5'>
    <div class="row">
        <div class="col-md-3">
            <?php include('../includes/foundations-nav.php'); ?>
        </div>
        <div class="col-md-9">
            <h1 class="text-success">Ensemble Theory, Klopman Theory, and the Fukui Function</h1>

            <p class="lead">These three frameworks — from statistical mechanics, quantum reactivity theory, and density functional theory — can be unified through the lens of <strong>ensemble modulation</strong> and <strong>microstate accessibility</strong>.</p>

            <hr class='section-divider'>

            <h2>1. Ensemble Theory: Microstate Weights</h2>
            <p>
                In statistical mechanics, a system's macroscopic behavior emerges from averaging over microstates:
            </p>
            <p>
                $$ P_i = \frac{e^{-\beta E_i}}{Z} \quad \text{with} \quad Z = \sum_j e^{-\beta E_j} $$
            </p>
            <p>
                Microstate engineering modifies these weights by altering energies, connectivity, or environmental coupling.
            </p>
            <hr class='section-divider'>
            <h2>2. Klopman Theory: Reactivity as Orbital Interaction</h2>
            <p>
                Klopman decomposed the interaction energy between reagents as:
            </p>
            <p>
                $$ \Delta E_{\text{int}} = \Delta E_{\text{Coulomb}} + \Delta E_{\text{Orbital}} + \cdots $$
            </p>
            <ul>
                <li>The orbital term depends on frontier orbital energies and overlaps.</li>
                <li>This reflects which <em>reactive microstates</em> become accessible upon perturbation.</li>
            </ul>
            <hr class='section-divider'>
            <h2>3. Fukui Function: Ensemble Sensitivity to Electron Number</h2>
            <p>
                The Fukui function is the derivative of the electron density with respect to electron number:
            </p>
            <p>
                $$ f(\vec{r}) = \left( \frac{\partial \rho(\vec{r})}{\partial N} \right)_{v(\vec{r})} $$
            </p>
            <ul>
                <li>It describes how the electronic ensemble changes when an electron is added or removed.</li>
                <li>Peaks in \( f^+ \) and \( f^- \) reveal likely electrophilic and nucleophilic sites.</li>
            </ul>
            <p><strong>Fukui Function — Practical Use</strong></p>
            <p>The Fukui function is defined as \( f(\mathbf r)=\left(\frac{\partial n(\mathbf r)}{\partial N}\right)_{v(\mathbf r)} \).</p>
            <p class="mb-2">In practice, use finite differences from \(N\pm1\) systems:</p>
            <ul>
                <li>\(f^+(\mathbf r) \approx n_{N+1}(\mathbf r) - n_N(\mathbf r)\) (nucleophilic attack)</li>
                <li>\(f^-(\mathbf r) \approx n_N(\mathbf r) - n_{N-1}(\mathbf r)\) (electrophilic attack)</li>
                <li>\(f^0 = \tfrac{1}{2}(f^+ + f^-)\) (radical attack)</li>
            </ul>
            <p class="mb-0 small text-muted">Local indices depend on the chosen population analysis (Mulliken/Hirshfeld/Bader) and the basis set.</p>

            <hr class='section-divider'>

            <h2>🔁 Unifying Insight</h2>
            <p>All three frameworks reflect the same principle:</p>
            <blockquote class="blockquote">
                <p class="mb-0">
                    <strong>Reactivity emerges from how perturbations (energy, charge, coupling) reshape the accessible ensemble of microstates.</strong>
                </p>
            </blockquote>

            <h4 class="h6 mt-4">Microstate Engineering Applications:</h4>
            <ul>
                <li>Use PES tuning to shift ensemble weights (Ensemble theory).</li>
                <li>Modulate orbital energies to enhance frontier interactions (Klopman).</li>
                <li>Alter hardness/softness to reshape Fukui gradients (DFT).</li>
            </ul>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>