 <?php
    // Per-page values (override before including header.php)
    $pageTitle = 'Post–Hartree–Fock Methods (Overview)';
    $pageDescription = 'From MP2 to CCSD(T): correlation as expanded microstate access beyond single-determinant constraints.';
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
             <h1 class="text-success">Post-Hartree-Fock Corrections: MP and CI</h1>
             <p>
                 One of the key limitations of the Hartree-Fock method is its treatment of electron correlation.
                 While it accounts for exchange effects between electrons of parallel spin due to the antisymmetry of the wavefunction,
                 it <strong>does not account for dynamic correlation</strong> between electrons of opposite spin. As a result,
                 any solution to the Hartree-Fock equations inherently contains a systematic error.
             </p>

             <p>
                 To improve upon this approximation, <strong>post-Hartree-Fock methods</strong> such as <strong>Møller–Plesset perturbation theory (MP)</strong>
                 and <strong>Configuration Interaction (CI)</strong> are employed.
                 Both methods are based on the principle that the true molecular wavefunction can be better represented as a <strong>linear combination of
                     multiple Slater determinants</strong>, rather than a single one as assumed in Hartree-Fock theory.
             </p>

             <p>
                 The Hartree-Fock procedure yields a set of <strong>occupied spin orbitals</strong> as well as a set of
                 <strong>virtual (unoccupied) spin orbitals</strong>. These virtual orbitals can be used to construct additional Slater determinants
                 by promoting electrons from occupied to unoccupied orbitals. The molecular wavefunction can then be expressed as a <strong>superposition
                     of these determinants</strong>.
             </p>

             <p>
                 In this framework, the interaction between one-electron orbitals from different Slater determinants
                 introduces corrections to the Hartree-Fock energy and wavefunction. These corrections systematically
                 incorporate <strong>electron correlation effects</strong> and lead to more accurate predictions of molecular properties.
             </p>
             <p><strong>Correlation Methods — What to Trust When</strong></p>
             <p>
             <ul>
                 <li><strong>MP2:</strong> size‑consistent; good for weak correlation/noncovalent; can fail near degeneracies; basis‑set sensitive.</li>
                 <li><strong>CISD:</strong> <span class="text-danger">not size‑consistent</span> unless corrected; beware for fragmented systems.</li>
                 <li><strong>CCSD(T):</strong> “gold standard” near equilibrium; <em>non‑variational</em>; unreliable for strong static correlation.</li>
                 <li><strong>Multi‑reference:</strong> use CASSCF/CASPT2/NEVPT2 when a single determinant is inadequate (e.g., bond breaking).</li>
             </ul>
             </p>
         </div>
     </div>
 </div>
 <?php include '../includes/footer.php'; ?>