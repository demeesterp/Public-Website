 <?php
    // Per-page values (override before including header.php)
    $pageTitle = 'Ensemble Theory & Accessibility';
    $pageDescription = 'Microcanonical, canonical, and grand canonical ensembles as levers for controlling accessible states.';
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
             <h1 class="text-success">What Is Ensemble Theory?</h1>

             <p class="lead">
                 Ensemble theory is the foundation of statistical mechanics. It connects microscopic states of a system (microstates) w
                 ith macroscopic observables like temperature, entropy, and chemical reactivity.
             </p>

             <hr class='section-divider'>

             <h2>What Is an Ensemble?</h2>
             <p>
                 An <strong>ensemble</strong> is a conceptual collection of many identical copies of a physical system, each in a possible microstate consistent with macroscopic constraints. We use it to compute statistical averages over all possible configurations.
             </p>

             <hr class='section-divider'>

             <h2>Three Key Types of Ensembles</h2>
             <p>
                 <strong>Standard Ensembles (Concise Definitions)</strong>
             </p>
             <p>
             <ul class="mb-3">
                 <li><strong>Microcanonical</strong> (E,V,N): multiplicity \(\Omega(E)\).</li>
                 <li><strong>Canonical</strong> (T,V,N): partition function \(Z(\beta)=\sum_i e^{-\beta E_i}\).</li>
                 <li><strong>Grand canonical</strong> (T,V,\(\mu\)): \(\Xi(\beta,\mu)=\sum_{N,i} e^{-\beta(E_{N,i}-\mu N)}\).</li>
             </ul>
             </p>
             <div class="table-responsive">
                 <table class="table table-bordered align-middle text-center">
                     <thead class="table-light">
                         <tr>
                             <th>Ensemble</th>
                             <th>Fixed Quantities</th>
                             <th>Thermodynamic Potential</th>
                             <th>Probability Formula</th>
                         </tr>
                     </thead>
                     <tbody>
                         <tr>
                             <td><strong>Microcanonical</strong></td>
                             <td>$E$, $V$, $N$</td>
                             <td>Entropy $S$</td>
                             <td>$P_i = \frac{1}{\Omega}$ (equal weight)</td>
                         </tr>
                         <tr>
                             <td><strong>Canonical</strong></td>
                             <td>$T$, $V$, $N$</td>
                             <td>Helmholtz free energy $F$</td>
                             <td>$P_i = \frac{e^{-\beta E_i}}{Z}$</td>
                         </tr>
                         <tr>
                             <td><strong>Grand Canonical</strong></td>
                             <td>$T$, $V$, $\mu$</td>
                             <td>Grand potential $\Omega$</td>
                             <td>$P_i = \frac{e^{-\beta(E_i - \mu N_i)}}{\mathcal{Z}}$</td>
                         </tr>
                     </tbody>
                 </table>
             </div>
             <hr class='section-divider'>
             <h2>The Canonical Partition Function</h2>
             <p>
                 In the canonical ensemble, the partition function encodes all thermodynamic information:
             </p>
             <p>
                 $$ Z = \sum_i e^{-\beta E_i} $$
             </p>
             <p>
                 From it, we can derive average energy, entropy, heat capacity, and more.
             </p>
             <hr class='section-divider'>
             <h2>Microstate Engineering Perspective</h2>
             <p>
                 In microstate engineering, we modify the system in such a way that it <strong>changes the relative weights of microstates</strong>. This can involve:
             </p>
             <ul>
                 <li>Altering the potential energy surface (PES)</li>
                 <li>Introducing external fields or couplings</li>
                 <li>Changing environmental constraints (e.g. contact with a reservoir)</li>
             </ul>
             <p>
                 These actions shift the system’s ensemble — and thus shift the observables derived from it.
             </p>
         </div>
     </div>
 </div>
 <?php include '../includes/footer.php'; ?>