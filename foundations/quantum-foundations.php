 <?php
  // Per-page values (override before including header.php)
  $pageTitle = 'Quantum Foundations for Microstate Engineering';
  $pageDescription = 'Quantum postulates, wavefunctions, and observables reframed through accessible microstates and constraints.';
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
       <h1 class="text-success">Quantum Foundations of Microstate Engineering</h1>
       <p class="lead">
         The Schrödinger equation lies at the heart of quantum mechanics and underpins our understanding of molecular behavior.
         In this section, we explain how the time-independent Schrödinger equation (TISE) connects to real-world observations
         and how the Born-Oppenheimer approximation allows us to make tractable predictions in molecular systems.
       </p>
       <hr class="section-divider">
       <h2>1. The Molecular Schrödinger Equation</h2>
       <p>The full time-independent Schrödinger equation (TISE) for a molecule is given by:</p>
       <p>
          $$
          \hat{H} \Psi(\mathbf{r}, \mathbf{R}) = E \Psi(\mathbf{r}, \mathbf{R})
          $$
        </p>
       <p>Where:</p>
       <ul>
         <li>$\hat{H}$ is the Hamiltonian operator (kinetic + potential energy)</li>
         <li>$\Psi(\mathbf{r}, \mathbf{R})$ is the total wavefunction depending on electronic $(\mathbf{r})$ and nuclear $(\mathbf{R})$ coordinates</li>
         <li>$E$ is the total energy of the system</li>
       </ul>
       <section class="my-4">
         <div class="card shadow-sm border-0">
           <div class="card-header"><strong>Formal Electronic Hamiltonian (Atomic Units)</strong></div>
           <div class="card-body">
             <p class="mb-2">Under the Born–Oppenheimer approximation, the electronic Hamiltonian is:</p>
             <p class="mb-3">$$
               \hat{H} = -\sum_i \tfrac{1}{2}\nabla_i^2
               -\sum_{iA} \tfrac{Z_A}{|\mathbf r_i-\mathbf R_A|}
               +\sum_{i&lt;j} \tfrac{1}{|\mathbf r_i-\mathbf r_j|}
               +\sum_{A&lt;B} \tfrac{Z_A Z_B}{|\mathbf R_A-\mathbf R_B|}
               $$
             </p>
             <p class="mb-0 small text-muted">Vectors are bold; hats denote operators. The last term is the nuclear–nuclear repulsion (constant shift for fixed nuclei).</p>
           </div>
         </div>
       </section>
       <hr class="section-divider">
       <h2>2. The Born-Oppenheimer Approximation</h2>
       <p>Because nuclei are much heavier and slower than electrons, we approximate the total wavefunction as:</p>

       <p>$$
         \Psi(\mathbf{r}, \mathbf{R}) \approx \psi_{\text{el}}(\mathbf{r}; \mathbf{R}) \chi(\mathbf{R})
         $$</p>

       <p>This allows us to solve first for the electronic part:</p>
       <p>$$
         \hat{H}_{\text{el}}(\mathbf{r}; \mathbf{R}) \psi_{\text{el}}(\mathbf{r}; \mathbf{R}) = E_{\text{el}}(\mathbf{R}) \psi_{\text{el}}(\mathbf{r}; \mathbf{R})
         $$</p>
       <p>and then solve for nuclear motion using $E_{\text{el}}(\mathbf{R})$ as the potential energy surface.</p>
       <section class="my-4">
         <div class="alert alert-info" role="alert">
           <strong>When Born–Oppenheimer breaks:</strong> near <em>conical intersections</em> or under strong vibronic coupling, 
           the adiabatic separation of electronic and nuclear motion fails. 
           In such cases, non‑adiabatic coupling and surface hopping (or full vibronic treatments) are required.
         </div>
       </section>
       <hr class="section-divider">
       <h2>3. Role of Electrons and Nuclei in Observables</h2>
       <p><strong>Electrons:</strong></p>
       <ul>
         <li>Determine bonding, spectra, chemical reactivity</li>
         <li>Electronic transitions explain visible and UV absorption (e.g. color)</li>
       </ul>

       <p>
         <struong> Nuclei:</struong>
       </p>
       <ul>
         <li>Define molecular geometry, vibrations, and isotope effects</li>
         <li>Vibrational modes lead to IR and Raman spectra</li>
       </ul>
       <hr class="section-divider">
       <h2>4. From Equation to Experience</h2>

       <table class="table table-bordered">
         <thead>
           <tr>
             <th>Component</th>
             <th>Description</th>
             <th>Observed Phenomena</th>
           </tr>
         </thead>
         <tbody>
           <tr>
             <td>Schrödinger Equation</td>
             <td>Governs total quantum behavior</td>
             <td>Foundation for all predictions</td>
           </tr>
           <tr>
             <td>Electrons</td>
             <td>Fast, light, quantum adaptable</td>
             <td>Color, bonding, redox, conductivity</td>
           </tr>
           <tr>
             <td>Nuclei</td>
             <td>Slow, heavy, define structure</td>
             <td>Shape, IR spectra, isotope effects</td>
           </tr>
           <tr>
             <td>Born-Oppenheimer Approximation</td>
             <td>Separates electrons and nuclei</td>
             <td>Enables tractable modeling</td>
           </tr>
         </tbody>
       </table>
       <hr class="section-divider">
       <h2>5. Variational Methods and the Hartree-Fock Approximation</h2>

       <p>Even when considering only the electronic Hamiltonian, finding an exact solution to the Schrödinger equation remains infeasible for systems with more than one electron. Fortunately, approximate solutions can be obtained using <strong>variational methods</strong>.</p>

       <p>The <strong>variational principle</strong> states that the expectation value of the Hamiltonian, calculated with any trial wavefunction that is properly normalized and satisfies the correct boundary conditions, will always be <strong>greater than or equal to</strong> the true ground state energy. Symbolically:</p>

       <p>$$
         \langle \psi_{\text{trial}} | \hat{H}_{\text{el}} | \psi_{\text{trial}} \rangle \geq E_0
         $$</p>

       <p>Here, $E_0$ is the exact ground-state energy, and the wavefunction $\psi_{\text{trial}}$ becomes a variational parameter. In mathematical terms, the <em>energy is a functional of the wavefunction</em>, meaning small changes in the wavefunction lead to changes in the predicted energy.</p>
       <p>By minimizing the expectation value of the Hamiltonian with respect to variations in the wavefunction, we can find an optimal wavefunction that best approximates the true ground state.</p>
       <p>One of the most widely used approaches is the <strong>Hartree-Fock method</strong>, which applies the variational principle under the assumption that the total wavefunction can be approximated by a single Slater determinant. There are two main formulations:</p>
       <ul>
         <li><strong>Restricted Hartree-Fock (RHF)</strong> or Roothaan-Hall method – for closed-shell systems</li>
         <li><strong>Unrestricted Hartree-Fock (UHF)</strong> or Pople-Nesbet method – for open-shell systems</li>
       </ul>
       <p>To go beyond Hartree-Fock, methods such as <strong>Rayleigh-Schrödinger perturbation theory</strong> and <strong>configuration interaction (CI)</strong> are used. These incorporate electron correlation effects neglected by Hartree-Fock, leading to more accurate descriptions of molecular systems.</p>
     </div>
   </div>
 </div>
 <?php include '../includes/footer.php'; ?>