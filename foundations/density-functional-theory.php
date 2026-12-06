 <?php
    $pageTitle = 'Density Functional Theory (Conceptual DFT)';
    $pageDescription =  'Hohenberg–Kohn, Kohn–Sham, and conceptual DFT tools for reactivity via constraint sensitivity.';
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
            <h1 class="text-success">Introduction to Density Functional Theory (DFT)</h1>
            <p>
                Density Functional Theory (DFT) is based on the principle that all ground-state properties of an electronic system are fully 
                determined by its <strong>electron density</strong> \( \rho(r) \).
                In other words, the behavior of a system of electrons and atomic nuclei can be described entirely through this scalar function of position.
            </p>
            <hr class='section-divider'>
            
            <h2>Hohenberg–Kohn Theorems</h2>

            <p>The foundation of DFT lies in two theorems established by Hohenberg and Kohn:</p>

            <h5>Theorem 1:</h5>
            <p>
                The external potential \( V_{\text{ext}}(r) \) — and consequently, the total energy — is a <strong>unique functional</strong> of the electron density \( \rho(r) \). 
                The total energy functional can be written as:
            </p>
            $$
            E[\rho(r)] = F[\rho(r)] + \int V_{\text{ext}}(r) \rho(r) \, d^3r
            $$
            <ul>
                <li>\( E[\rho(r)] \): total energy as a functional of the density</li>
                <li>\( F[\rho(r)] \): a universal functional including kinetic and electron–electron interaction energies</li>
                <li>\( V_{\text{ext}}(r) \): external potential due to nuclei</li>
            </ul>
            <h5>Theorem 2:</h5>
            <p>
                The ground-state electron density \( \rho_0(r) \) that minimizes \( E[\rho(r)] \) is the exact ground-state density. 
                Thus, all properties of the system can be found by variationally minimizing the energy functional with respect to \( \rho(r) \).
            </p>
            <hr class='section-divider'>
            <h2 class="mt-4">The Kohn–Sham Equations</h2>
            <p>
                In practice, DFT is implemented through the <strong>Kohn–Sham (KS) equations</strong>, 
                which map the original system of strongly interacting electrons onto a fictitious system of non-interacting electrons moving in an 
                effective one-particle potential:
            </p>
            $$
            \left( -\frac{\hbar^2}{2m} \nabla^2 + v_{\text{eff}}(r) \right) \varphi_i(r) = \epsilon_i \varphi_i(r)
            $$
            <p>
                The effective potential \( v_{\text{eff}}(r) \) includes three components:
            </p>
            <ol>
                <li><strong>External potential</strong> due to nuclei: \( V_{\text{ext}}(r) \)</li>
                <li><strong>Coulomb (Hartree) potential</strong> from electron–electron repulsion:</li>
            </ol>
            $$
            v_H(r) = e^2 \int \frac{\rho(r')}{|r - r'|} \, d^3r'
            $$
            <ol start="3">
                <li><strong>Exchange–correlation potential</strong>:</li>
            </ol>
            $$
            v_{xc}(r) = \frac{\delta E_{xc}[\rho(r)]}{\delta \rho(r)}
            $$
            <p>
                The exchange–correlation term \( E_{xc}[\rho] \) encapsulates all many-body effects beyond the Hartree term and is not known exactly. 
                Much of DFT research focuses on finding accurate approximations to this functional. 
                One widely used approximation is the <strong>B3LYP functional</strong>.
            </p>
            <p>
                By solving the Kohn–Sham equations self-consistently, one obtains the ground-state electron density and total energy of the system, 
                with significantly reduced computational cost compared to wavefunction-based methods.
            </p>
            <p><strong>DFT Caveats & Common Errors</strong></p>
            <p>
                <ul>
                    <li><strong>Error modes:</strong> self‑interaction, delocalization, static correlation, and the derivative discontinuity (band gaps, charge transfer).</li>
                    <li><strong>Janak & piecewise linearity:</strong> only with the <em>exact</em> functional does \(-\varepsilon_\text{HOMO}\) equal the first ionization potential.</li>
                    <li><strong>Dispersion:</strong> include D3/D4/VV10 (or use functionals with built‑in dispersion).</li>
                </ul>
            </p>
            <hr class='section-divider'>
            <h2>Ensemble Interpretation of Density Functional Theory</h2>
            <p>
                Although DFT is often presented as a ground-state theory, it can also be understood through the lens of <strong>ensemble theory</strong>.
                In fact, the original Hohenberg–Kohn theorems allow for ensemble densities in the presence of degeneracy or fractional occupation.
                This connects DFT to statistical mechanics by recognizing that the electron density \( \rho(r) \) represents a statistical average over quantum microstates.
            </p>
            <p>
                More generally, in thermal DFT or finite-temperature extensions, the system is explicitly treated as an ensemble of quantum states with weights given by the Fermi–Dirac distribution. 
                The energy functional then incorporates entropy contributions, and the minimizing density corresponds to a <em>thermal ensemble average</em>.
            </p>
            <p>
                From the viewpoint of <strong>microstate engineering</strong>, this highlights that DFT solutions describe not just a single configuration,
                but a weighted average over accessible electronic structures — and by controlling potential energy surfaces or coupling to environments,
                one modulates this ensemble in a physically meaningful way.
            </p>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>