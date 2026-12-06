 <?php
    // Per-page values (override before including header.php)
    $pageTitle = 'Hartree–Fock Theory (Foundations)';
    $pageDescription = 'Self-consistent-field method and Slater determinants seen as microstate accessibility constraints.';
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
             <h1 class="text-success">Hartree-Fock Theory and the Variational Principle</h1>
             <p>
                 The Hartree-Fock method is one of the most fundamental approaches used in electronic structure calculations.
                 Although it is an approximation, it serves as the foundation for more accurate quantum chemical methods.
                 Understanding its principles is essential for exploring both qualitative and advanced quantitative models.
             </p>
             <p>
                 Hartree-Fock theory applies the variational principle to approximate solutions of the electronic Schrödinger equation for molecules.
                 The method reduces the complex many-electron problem into a set of self-consistent one-electron equations.
             </p>
             <hr class="section-divider">
             <h2>
                 Step 1: Define the Electronic Hamiltonian
             </h2>
             <p>The electronic Hamiltonian (Born-Oppenheimer approximation) is:</p>
             <div class="text-center">
                 $$
                 \hat{H}_e = \sum_i \left( -\frac{1}{2} \nabla_i^2 - \sum_A \frac{Z_A}{r_{iA}} \right) + \sum_{i&lt;j} \frac{1}{r_{ij}}
                 $$
             </div>
             <p>This includes kinetic energy, electron-nuclear attraction, and electron-electron repulsion.</p>
             <hr class="section-divider">
             <h2>
                 Step 2: Choose a Trial Wavefunction (Slater Determinant)
             </h2>
             <p>To respect the Pauli principle, we use a Slater determinant of spin-orbitals:</p>
             <div class="text-center">
                 $$
                 \Psi(1, 2, \ldots, N) = \frac{1}{\sqrt{N!}}
                 \begin{vmatrix}
                 \psi_1(1) & \psi_2(1) & \cdots & \psi_N(1) \\
                 \psi_1(2) & \psi_2(2) & \cdots & \psi_N(2) \\
                 \vdots & \vdots & \ddots & \vdots \\
                 \psi_1(N) & \psi_2(N) & \cdots & \psi_N(N)
                 \end{vmatrix}
                 $$
             </div>
             <p>
                 This represents a wavefunction for $N$ electrons using $N$ spin orbitals.
             </p>

             <p>
                 A spin orbital is the product of two functions: one depending on the electron's spatial coordinates $(x, y, z)$ and
                 another depending on the spin coordinate. This is why we call it a <em>spin orbital</em>.
             </p>

             <p>
                 Spin orbitals are used to enforce the <strong>Pauli exclusion principle</strong> in the wavefunction.
                 Note that the electronic Schrödinger equation does not include any spin terms, so the energy solution depends only on spatial coordinates.
             </p>
             <P>Assumptions of the Slater Determinant</P>
             <ol>
                 <li>Each electron moves in its own orbital: \( \psi_a(i) \) is a one-electron wavefunction.</li>
                 <li>All orbitals are orthogonal.</li>
                 <li>The molecular wavefunction vanishes as \( (x, y, z) \rightarrow \infty \).</li>
                 <li>Electrons with parallel spins experience correlated motion due to exchange terms in the Slater determinant.</li>
             </ol>

             <p>
                 The probability of finding electron 1 at position 1, electron 2 at position 2, ..., and electron \( n \) at position \( n \) is:
             </p>

             $$
             P(1,2,\ldots,n) = \psi^*(1,2,\ldots,n)\psi(1,2,\ldots,n)
             $$

             <p>
                 Using a Slater determinant, this probability is not just a product of independent terms.
                 The determinant expansion introduces exchange terms:
             </p>

             $$
             \sum_{i=1}^{n} \left| \int \frac{d\mathbf{r}_j \psi_k^*(j) h_{v.e.}(i,j)}{r_{ij}} \psi_k(i) \right|
             $$

             <p>
                 This structure enforces the <strong>Pauli exclusion principle</strong>: no two electrons with the same spin can occupy the same orbital.
                 If they do, the Slater determinant vanishes. Since the Schrödinger equation itself does not include any explicit term enforcing
                 this principle, the use of the Slater determinant is essential.
             </p>
             <p>Each one-electron orbital is expanded as:</p>

             $$
             \psi_i = \sum_{\mu=1}^{K} C_{\mu i} \phi_\mu
             $$

             <p>
                 Where the \( \phi_\mu \) are atomic orbitals centered on the nuclei. In the limit \( K \rightarrow \infty \),
                 the expansion becomes exact. Most basis functions are composed of Gaussian primitives:
             </p>

             $$
             N x^a y^b z^c e^{-\alpha r^2}
             $$

             <p>
                 The exponents \( a, b, c \) determine the angular momentum (\( L = a + b + c \)), \( \zeta \) controls the size of the orbital,
                 and \( N \) is a normalization constant.
             </p>

             <p>
                 Choosing a basis set involves a trade-off: larger basis sets give higher accuracy but require more computational resources.
                 Advances in hardware have made high-accuracy calculations feasible for many molecules.
             </p>

             <p>Spin orbitals can be expressed in different forms depending on the electron configuration:</p>

             <h5>Roothaan-Hall (Restricted)</h5>

             $$
             \psi_k(x) =
             \begin{pmatrix}
             \phi_k(r)\alpha(\omega) \\
             \phi_k(r)\beta(\omega)
             \end{pmatrix}
             $$

             <p>
                 Here two electrons of opposite spin occupy the same spacial orbital.
                 When we use electron orbitals like these we talk about the Rothaan-Hall equations.
                 These equations can only be used to describe closed shell electron configurations because two electron are forced to reside in the same spatial orbital.
             </p>

             <h5>Pople-Nesbet (Unrestricted)</h5>

             $$
             \psi_k(x) =
             \begin{pmatrix}
             \phi_k^\alpha(r)\alpha_k(\omega) \\
             \phi_k^\beta(r)\beta_k(\omega)
             \end{pmatrix}
             $$

             <p>
                 Here each electron has its own spacial orbital.
                 When we use electron orbitals like these we talk about the Pople-Nestbeth equations.
                 Since each electron has his own spacial orbital these equations can be used to describe open shell electron configurations.
                 The Pople-Nesbeth equations result in one set of equations for the alpha eletrons and a second set of equations for the beta electrons.
                 These equations can be used to represent open shell electron configurations.
             </p>
             <hr class="section-divider">
             <h2> Step 3: Variational Principle with a Slater Determinant</h2>
             <p>
                 When using a Slater determinant as the trial wavefunction, the variational principle can be expressed as follows.
                 The total electronic energy is calculated as the expectation value of the Hamiltonian over the trial wavefunction:
             </p>

             <div class="text-center my-4">
                 $$
                 E[\Psi^{\text{SD}}] = \frac{
                 \int \Psi^{\text{SD}*}(\mathbf{x}_1, \ldots, \mathbf{x}_N)\, \hat{H}\, \Psi^{\text{SD}}(\mathbf{x}_1, \ldots, \mathbf{x}_N) \, d\mathbf{x}_1 \ldots d\mathbf{x}_N
                 }{
                 \int |\Psi^{\text{SD}}(\mathbf{x}_1, \ldots, \mathbf{x}_N)|^2 \, d\mathbf{x}_1 \ldots d\mathbf{x}_N
                 }
                 $$
             </div>

             <p>
                 Since the Slater determinant \( \Psi^{\text{SD}} \) is normalized, the denominator equals 1, and the expression simplifies to:
             </p>

             <div class="text-center my-4">
                 $$
                 E[\Psi^{\text{SD}}] = \langle \Psi^{\text{SD}} | \hat{H} | \Psi^{\text{SD}} \rangle
                 $$
             </div>

             <p>
                 This expectation value gives an upper bound to the exact ground state energy.
                 By optimizing the spin-orbitals that define the Slater determinant, the Hartree-Fock method seeks the minimum of this functional.
             </p>
             <p><strong>HF Spin Treatment and Koopmans’ Caveat</strong></p>
             <p>
             <ul>
                 <li><strong>UHF vs. ROHF:</strong> UHF allows different \(\alpha/\beta\) spatial orbitals but can suffer <em>spin contamination</em> (\(\langle \hat S^2\rangle\) deviates from the correct spin value). ROHF enforces exact spin but uses more involved equations.</li>
                 <li><strong>Koopmans’ theorem (HF):</strong> \(-\varepsilon_\text{HOMO}\) approximates the first ionization energy only in <em>frozen‑orbital</em> HF and neglects correlation; it is a guideline, not an exact result.</li>
             </ul>
             </p>
             <hr class="section-divider">

             <h2>Step 4: Derive the Hartree-Fock Equations</h2>

             <p>Minimization leads to the Fock equations:</p>
             <p>Operator Form</p>
             <p>The Hartree-Fock equation in operator form is:</p>

             $$
             \hat{F}(i) \psi_a(i) = \varepsilon_a \psi_a(i)
             $$

             <p>Where the Fock operator \( \hat{F}(i) \) consists of:</p>

             $$
             \hat{F}(i) = -\frac{1}{2} \nabla_i^2 - \sum_{A=1}^{K} \frac{Z_A}{r_{iA}} + \sum_{j=1}^{n} \left[ \hat{J}_j(i) - \hat{K}_j(i) \right]
             $$

             <ul>
                 <li>\( \nabla_i^2 \): the Laplacian (kinetic energy) of electron \( i \)</li>
                 <li>\( Z_A \): the nuclear charge of nucleus \( A \)</li>
                 <li>\( r_{iA} \): distance between electron \( i \) and nucleus \( A \)</li>
                 <li>\( \hat{J}_j(i) \): Coulomb operator (electron repulsion)</li>
                 <li>\( \hat{K}_j(i) \): Exchange operator (Pauli antisymmetry)</li>
             </ul>

             <P>Integral Form</P>
             <p>In integral form, the action of the Fock operator on a spin orbital \( \psi_a(i) \) is:</p>

             $$
             \hat{F}(i)\psi_a(i) =
             - \frac{1}{2} \nabla_i^2 \psi_a(i)
             + \sum_{A=1}^{K} \frac{Z_A}{r_{iA}} \psi_a(i)
             + \sum_{j=1}^{n} \left[
             \left( \int \frac{|\psi_j(j)|^2}{r_{ij}} d\mathbf{r}_j \right)\psi_a(i)
             - \left( \int \frac{\psi_j^*(j)\psi_a(j)}{r_{ij}} d\mathbf{r}_j \right)\psi_j(i)
             \right]
             $$

             <p class="mt-4">Definitions</p>
             <ul>
                 <li>\( A = 1 \ldots K \): nuclei</li>
                 <li>\( i, j = 1 \ldots n \): electrons</li>
                 <li>\( a, b, \ldots, k \): spin orbitals</li>
                 <li>\( r_{ij} \): distance between electrons \( i \) and \( j \)</li>
                 <li>\( r_{iA} \): distance between electron \( i \) and nucleus \( A \)</li>
             </ul>

             <p>
                 This form of the Hartree-Fock equation is fundamental to computational chemistry and underlies the
                 construction of molecular orbital approximations in quantum chemistry software.
             </p>

             <p>Limitations of the Mean-Field Approximation</p>

             <p>
                 In Hartree-Fock theory, we assume that each electron moves in an average or <strong>mean field</strong> created by all other electrons.
                 While this assumption simplifies the problem significantly, it is not an accurate reflection of how electrons actually behave.
             </p>

             <p>
                 In reality, electrons interact <strong>dynamically and instantaneously</strong> via the Coulomb force:
             </p>
             <p>
                 $$
                 V_{ee} = \sum_{i&lt;j} \frac{1}{| \mathbf{r}_i - \mathbf{r}_j|}
                 $$
             </p>


             <p>This means that the position and motion of one electron immediately influences the motion of another.
                 The Hartree-Fock approximation, however, only accounts for this through a time-independent averaged field,
                 missing these real-time <strong>correlation effects</strong>.</p>

             <p>More specifically:</p>
             <ul>
                 <li>Hartree-Fock includes <strong>exchange effects</strong> (due to antisymmetry) only for electrons with the same spin.</li>
                 <li>It completely neglects <strong>dynamic correlation</strong> between opposite-spin electrons.</li>
                 <li>The probability of finding two electrons close together is overestimated, especially for opposite spins.</li>
             </ul>

             <p><strong>Analogy:</strong> Imagine dancers on a crowded floor. The mean-field model assumes each dancer feels an average push from the crowd. But in reality, each dancer reacts dynamically to the exact location and movement of others to avoid collisions. This real-time adjustment is what Hartree-Fock ignores.</p>

             <hr class="section-divider">

             <h2> Step 5: Solve by Self-Consistent Field (SCF)</h2>
             <p>
                 In Hartree-Fock theory, the electronic wavefunction is approximated by a single Slater determinant composed of molecular spin-orbitals.
                 These orbitals are determined by minimizing the total energy using the variational principle. However, the Fock operator used to find
                 these orbitals depends on the orbitals themselves, making the problem nonlinear. The solution is an iterative process known as the
                 <strong>Self-Consistent Field (SCF)</strong> method.
             </p>

             <h4 class="mt-4">1. Choose a Basis Set</h4>
             <p>
                 Each orbital \( \psi_i \) is expressed as a linear combination of basis functions \( \chi_\mu \):
             </p>
             <div class="text-center mb-3">
                 $$
                 \psi_i(\mathbf{r}) = \sum_{\mu} C_{\mu i} \chi_\mu(\mathbf{r})
                 $$
             </div>
             <p>
                 The <strong>coefficients</strong> \( C_{\mu i} \) are the parameters that are varied to minimize the total energy.
             </p>

             <h4 class="mt-4">2. Initial Guess</h4>
             <p>
                 Start with an initial guess for the orbital coefficients \( C_{\mu i} \). This is used to construct the
                 <strong>density matrix</strong>:
             </p>
             <div class="text-center mb-3">
                 $$
                 P_{\mu\nu} = \sum_i^{\text{occ}} C_{\mu i} C_{\nu i}^*
                 $$
             </div>

             <h4 class="mt-4">3. Build the Fock Matrix</h4>
             <p>
                 Use the current density matrix to construct the Fock matrix \( F_{\mu\nu} \), which includes one-electron and
                 two-electron contributions:
             </p>
             <div class="text-center mb-3">
                 $$
                 F_{\mu\nu} = h_{\mu\nu} + \sum_{\lambda\sigma} P_{\lambda\sigma} \left[
                 \langle \mu\nu | \lambda\sigma \rangle - \frac{1}{2} \langle \mu\lambda | \nu\sigma \rangle \right]
                 $$
             </div>

             <h4 class="mt-4">4. Solve the Roothaan–Hall Equations</h4>
             <p>
                 Solve the generalized eigenvalue problem:
             </p>
             <div class="text-center mb-3">
                 $$
                 \mathbf{F} \mathbf{C} = \mathbf{S} \mathbf{C} \mathbf{\varepsilon}
                 $$
             </div>
             <p>
                 This yields updated orbital coefficients \( C_{\mu i} \) and orbital energies \( \varepsilon_i \).
             </p>

             <h4 class="mt-4">5. Update and Repeat</h4>
             <p>
                 Recalculate the density matrix and Fock matrix using the new orbitals. Iterate this procedure until
                 convergence is achieved — typically when the energy or density matrix changes less than a defined threshold.
             </p>

             <h4 class="mt-4">6. Convergence</h4>
             <p>
                 The procedure stops when the input and output orbitals are <strong>self-consistent</strong>, meaning the orbitals are
                 compatible with the Fock operator they generate.
             </p>

             <h4 class="mt-4">Summary of Varying Parameters</h4>
             <ul>
                 <li><strong>\( C_{\mu i} \)</strong>: coefficients of molecular orbitals (varied)</li>
                 <li><strong>\( P_{\mu\nu} \)</strong>: density matrix (computed)</li>
                 <li><strong>\( F_{\mu\nu} \)</strong>: Fock matrix (depends on \( P_{\mu\nu} \))</li>
                 <li><strong>\( \varepsilon_i \)</strong>: orbital energies (from diagonalization)</li>
             </ul>

             <p>
                 The SCF method transforms a nonlinear many-electron problem into a loop of linear algebra operations,
                 converging toward the optimal mean-field description of the electron system.
             </p>

             <hr class='section-divider'>

             <h2> Step 6: Compute Properties</h2>
             <p>After convergence, compute:</p>
             <ul>
                 <li>Total electronic energy</li>
                 <li>Electron density and orbital energies</li>
                 <li>Inputs for post-Hartree-Fock methods</li>
             </ul>
         </div>
     </div>
 </div>
 <?php include '../includes/footer.php'; ?>