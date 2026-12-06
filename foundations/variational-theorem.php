 <?php
    // Per-page values (override before including header.php)
    $pageTitle = 'Variational Theorem in Microstate Engineering';
    $pageDescription = 'How variational principles bound energies and shape accessible configurations in engineered systems.';
    $hasMath = true;
    ?>
 <?php include '../includes/header.php'; ?>
 <?php include '../includes/nav.php'; ?>

 <div class='container my-5'>
     <div class="row">
         <div class="col-md-3">
             <?php include('../includes/foundations-nav.php'); ?>
         </div>
         <div class="col-md-9">
             <h1 class='text-success'>The Variational Theorem and Molecular Quantum Mechanics</h2>
                 <p class="lead">
                     In quantum chemistry, solving the Schrödinger equation for a molecule means finding the allowed energy levels and wave functions that describe the behavior of its electrons. However, for systems with more than one electron, solving this equation exactly is generally impossible. This is where the <strong>variational theorem</strong> becomes essential.
                 </p>
                 <hr class="section-divider">
                 <h2>What is the Variational Theorem?</h2>
                 <p>
                     The variational theorem states that for any normalized trial wave function, the expected energy calculated using the Schrödinger Hamiltonian is always greater than or equal to the true ground state energy:
                 </p>

                 <div class="text-center my-4">
                     $$
                     E[\psi_{\text{trial}}] = \langle \psi_{\text{trial}} | \hat{H} | \psi_{\text{trial}} \rangle \geq E_0
                     $$
                 </div>

                 <p>
                     Here, \( \hat{H} \) is the Hamiltonian (energy operator), \( \psi_{\text{trial}} \) is any normalized trial wave function, and \( E_0 \) is the exact ground state energy.
                     This means that the lowest possible energy you can compute with a trial wave function gives an upper bound to the true ground state energy.
                 </p>
                 <hr class="section-divider">
                 <h2>Variational Principle (Concise Statement)</h2>

                 <p>For any normalized trial wavefunction <span class="font-italic">\(\Psi\)</span>, the energy functional satisfies</p>
                 <p class="mb-3">$$
                     E[\Psi] = \frac{\langle \Psi | \hat H | \Psi \rangle}{\langle \Psi | \Psi \rangle} \ge E_0 \ .
                     $$
                 </p>
                 <ul class="mb-0">
                     <li>Equality holds iff \(\Psi\) is the exact ground state (up to phase).</li>
                     <li>Enlarging the trial space (basis / ansätze) monotonically lowers the upper bound.</li>
                 </ul>
                 <hr class="section-divider">
                 <h2>Why is This Useful?</h2>
                 <p>
                     Since the exact wave function is unknown and too complex to calculate, we construct an approximate (trial) wave function with adjustable parameters. By tuning these parameters to minimize the energy, we get closer to the true ground state.
                     This process turns the difficult problem of solving the Schrödinger equation into a variational optimization problem.
                 </p>
                 <hr class="section-divider">
                 <h2>Applications in Molecular Calculations</h2>
                 <p>
                     The variational principle forms the basis of many computational chemistry methods:
                 </p>
                 <ul>
                     <li><strong>Hartree-Fock theory</strong>: Uses a single Slater determinant and variationally optimizes orbitals.</li>
                     <li><strong>Configuration Interaction (CI)</strong> and <strong>Møller-Plesset (MP) theory</strong>: Extend Hartree-Fock using excited determinants or perturbative corrections.</li>
                     <li><strong>Density Functional Theory (DFT)</strong>: Reformulates the variational principle using the electron density instead of the wave function.</li>
                 </ul>
                 <hr class="section-divider">
                 <h2>Summary</h2>
                 <p>
                     The variational theorem is a foundational tool in molecular quantum mechanics. It provides a practical and rigorous way to estimate the ground state energy of molecules by optimizing trial wave functions—making the intractable solvable.
                 </p>
         </div>
     </div>
     <?php include '../includes/footer.php'; ?>