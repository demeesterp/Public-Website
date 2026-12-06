# Maintenance instructions

- Keep the website compatible with PHP 8.3.35.
- Use native PHP pages, HTML5, CSS and JavaScript only. Do not introduce Composer, third-party PHP packages, a PHP framework, a central router, URL rewriting, Markdown processing, Node.js/npm requirements, a database, CMS or administration interface.
- Use the shared files in `includes/` for the document shell, main navigation, scientific navigation and footer. Do not duplicate those components inside individual pages.
- Preserve the Modern Scientific Research visual direction: light surfaces, deep blue `#122D46`, teal `#338597`, generous whitespace and readable long-form scientific text.
- The four main sections are Introduction, Potential Applications, Scientific Foundations and Ongoing Research. Keep their labels and active navigation state consistent.
- When adding a scientific article, create a direct PHP page in `foundations/`, preserve the supplied scientific explanations, equations and references, set `$hasMath = true` when needed, and add the article to `includes/foundations-nav.php` and the article sequence in `includes/footer.php`.
- When adding a research article, create an independent PHP page in `research/`, use the shared includes, then add its date, title, abstract and link to `research/index.php` with the most recent article first.
- Do not fabricate scientific articles, research results, citations or unsupported hypotheses. Report possible scientific inaccuracies separately for later review.
- The legacy website and its Git repository under `C:\Data\Code\Microstate_Engineering` are source material only. Never modify them while working on this repository.
- Deployment is manual: run the checks locally, commit the changes to this repository, and upload the required files through FileZilla. Do not deploy to production from automation.
