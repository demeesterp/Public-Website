<?php

$pageTitle = 'Computational Research Environment';
$pageDescription = 'An overview of the computational environment developed to organize quantum chemical calculations and explore molecular electronic structure.';
$activeSection = 'research';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navigation.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Research infrastructure / current</p>
            <h1>Developing a computational research environment for Microstate Engineering</h1>
            <p>Building the software needed to organize quantum chemical calculations, interpret their results and investigate molecular behaviour.</p>
        </div>
    </section>

    <section class="content-section">
        <article class="container research-article prose">
            <div class="research-source">
                <p class="research-source__label">Research focus</p>
                <p>This article describes the computational environment being developed to support molecular-level research in Microstate Engineering.</p>
                <p class="research-source__note">The software is a research instrument. Its purpose is to make computational results accessible for investigation, not to impose a new physical model or a predetermined scientific interpretation.</p>
            </div>

            <h2>Why develop a computational environment?</h2>
            <p>Exploring Microstate Engineering at the molecular level requires detailed information about the structure of matter and the interactions between its constituent particles. Quantum chemical calculations provide a way to obtain this information, but their results often contain large quantities of numerical data that are difficult to organize and interpret directly.</p>

            <p>The computational work therefore focuses on creating an environment for organizing quantum chemical calculations, extracting their results and making those results available for scientific investigation.</p>

            <h2>Defining computational research</h2>
            <p>The application organizes research around molecular models and the calculations to be performed on them. A research definition specifies the molecules under investigation, their charges, the basis set to be used and the computational processes to be carried out.</p>

            <p>These processes consist of individual steps with configurable dependencies. This makes it possible to define computational procedures that can be applied systematically to multiple molecular systems while remaining flexible enough to change as the research develops.</p>

            <h2>Quantum chemical calculations</h2>
            <p>The application uses GAMESS as its quantum chemistry calculation engine. The currently supported calculations include:</p>
            <ul>
                <li>Molecular geometry optimization using Density Functional Theory.</li>
                <li>Electronic structure calculations using Hartree–Fock theory.</li>
                <li>Calculations involving the addition or removal of an electron.</li>
                <li>Atomic charge calculations using different computational methods.</li>
            </ul>

            <p>The application generates the corresponding GAMESS input files and processes the resulting output files. Dedicated parsers extract scientifically relevant information and convert it into structured molecular data.</p>

            <h2>Representing molecular systems</h2>
            <p>Rather than working directly with the textual output of quantum chemical calculations, the application represents molecular information through a structured model containing atoms, atomic orbitals, electron populations, molecular bonds and their associated properties.</p>

            <p>This representation provides access to electronic-structure information at several levels:</p>
            <ul>
                <li>The molecular system as a whole.</li>
                <li>Individual atoms.</li>
                <li>Individual atomic basis functions.</li>
                <li>Interactions between atoms.</li>
                <li>Contributions of molecular orbitals to atomic populations and molecular bonds.</li>
            </ul>

            <p>The aim is not to introduce a new physical model of matter. It is to make information obtained from existing quantum chemical methods more accessible for investigation.</p>

            <h2>Molecular reports</h2>
            <p>A standardized molecular report format has been developed to present information obtained from quantum chemical calculations without imposing a particular scientific interpretation.</p>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Report section</th>
                            <th scope="col">Information provided</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Atomic positions</td>
                            <td>The geometrical structure of the molecular system</td>
                        </tr>
                        <tr>
                            <td>Atomic charges</td>
                            <td>Charges obtained using different computational conventions</td>
                        </tr>
                        <tr>
                            <td>Atomic populations</td>
                            <td>Electron populations and contributions to frontier molecular orbitals</td>
                        </tr>
                        <tr>
                            <td>Atomic orbital configurations</td>
                            <td>Detailed electron populations associated with individual atomic basis functions</td>
                        </tr>
                        <tr>
                            <td>Molecular bonds</td>
                            <td>Bond distances, Mayer bond orders and orbital overlap populations</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p>The report is intended to provide a structured summary of computational results. What can be learned from those results remains a subject of investigation.</p>

            <h2>Exploring electronic structure</h2>
            <p>Particular attention has been given to the representation of electron populations and molecular orbital contributions. The application provides access to the contributions of individual atoms and atomic basis functions to the highest occupied molecular orbital (HOMO) and the lowest unoccupied molecular orbital (LUMO).</p>

            <p>It also provides information about the contributions of these orbitals to the overlap populations associated with molecular bonds. This makes it possible to investigate not only where particular electronic contributions are concentrated within a molecule, but also how they are distributed among its constituent atoms and bonds.</p>

            <p>Different population-analysis conventions, including Mulliken and Löwdin population analysis, are made available where supported by the computational results. These quantities must be interpreted with care because population analysis depends on the computational conventions and basis sets employed.</p>

            <h2>Interactive visualization</h2>
            <p>To facilitate the exploration of molecular reports, an interactive visualization environment has been developed. Molecular structures can be displayed in three dimensions, with different electronic properties represented through colours and other visual characteristics.</p>

            <p>The visualization environment provides:</p>
            <ul>
                <li>Interactive three-dimensional molecular representations.</li>
                <li>Visualization of molecular bond orders.</li>
                <li>Colouring of atoms according to selected electronic properties.</li>
                <li>Graphical representation of atomic orbital populations.</li>
                <li>Visualization of HOMO and LUMO contributions.</li>
                <li>Comparison of atomic charge and population-analysis methods.</li>
                <li>Visualization of bonding and antibonding orbital contributions.</li>
            </ul>

            <p>The graphical representation is connected to the numerical data contained in the molecular report, allowing individual atoms, orbitals and bonds to be examined in greater detail. Consistency checks help identify discrepancies in the reported numerical data.</p>

            <h2>Organizing computational workflows</h2>
            <p>Quantum chemical investigations frequently require several computational operations to be performed in a particular order. A graph-based workflow execution engine has therefore been developed as part of the application.</p>

            <p>Each computational operation is represented as a workflow step, while dependencies between operations determine their execution order. The engine provides mechanisms for managing execution states, handling failures and maintaining execution information.</p>

            <p>This infrastructure allows computational procedures to be defined independently of their implementation and modified as new research requirements emerge.</p>

            <h2>Software implementation</h2>
            <p>The application is developed using C# and .NET, with an Angular-based graphical interface. Its architecture separates computational workflow management, molecular-data processing, scientific reporting and visualization.</p>

            <p>The source code is publicly available on <a href="https://github.com/Microcanonix/MicrostateEngineering">GitHub</a>.</p>

            <h2>From software development to scientific research</h2>
            <p>The work accomplished so far has primarily concerned establishing and improving the tools required to conduct computational research. An initial research procedure has been defined:</p>
            <ol>
                <li>Construct one or more molecular models.</li>
                <li>Generate molecular reports using quantum chemical calculations.</li>
                <li>Examine the information contained in these reports in relation to known chemical reactions.</li>
                <li>Investigate what can be learned from this examination.</li>
            </ol>

            <p>How these reports should be systematically analysed, and which properties will prove most useful for understanding molecular behaviour, remain subjects of investigation. The research procedure itself may evolve as experience and scientific understanding develop.</p>

            <h2>Current status</h2>
            <p>The computational environment has reached a stage where molecular systems can be defined, computational workflows configured, quantum chemical results processed and molecular properties explored interactively.</p>

            <p>The next scientific challenge is to investigate how the information made available by these tools can contribute to a better understanding of molecular behaviour and chemical reactivity. The development of the application is therefore not an objective in itself; it provides the practical means to explore the scientific questions underlying Microstate Engineering.</p>
        </article>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
