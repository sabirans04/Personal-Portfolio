<?php
require_once __DIR__ . '/layout/config.php';

$pageTitle = 'Resume | Sabir Ansari — Education, Experience & Skills';
$pageDescription = 'View the education, engineering and founder experience, and technical skills of Sabir Ansari, founder of PyNoxi Web Solutions and web developer from Bihar, India.';
$pageCanonical = SITE_URL . '/resume';
$activePage = 'resume';
$pageSchema = [
    [
        '@type' => 'WebPage',
        '@id' => SITE_URL . '/resume#webpage',
        'url' => $pageCanonical,
        'name' => $pageTitle,
        'isPartOf' => ['@id' => SITE_WEBSITE_ID],
        'about' => ['@id' => SITE_PERSON_ID],
    ],
    getPersonSchema(),
    getBreadcrumbSchema($pageCanonical, 'Resume'),
];

require __DIR__ . '/layout/body-head.php';
require __DIR__ . '/layout/header.php';
?>
         <article class="resume active" data-page="resume">
<?php renderBreadcrumb('Resume'); ?>
            <header>
               <h1 class="h2 article-title">Resume</h1>
            </header>
            <section class="timeline">
               <div class="title-wrapper">
                  <div class="icon-box">
                     <?= SITE_ICONS['book'] . "\n" ?>
                  </div>
                  <h2 class="h3">Education</h2>
               </div>
               <ol class="timeline-list">
                  <li class="timeline-item">
                     <h3 class="h4 timeline-item-title">Gandhi Institute For Technology</h3>
                     <span>2020 — 2023</span>
                     <p class="timeline-text">
                        Completed my Diploma in Mechanical Engineering from Gandhi Institute for Technology, building a strong foundation in technical and practical problem solving.
                     </p>
                  </li>
                  <li class="timeline-item">
                     <h3 class="h4 timeline-item-title">+2 N.D. Rungta High School</h3>
                     <span>2018 — 2020</span>
                     <p class="timeline-text">
                        Completed 9th and 10th grade at +2 N.D. Rungta High School, building the foundation for my academic and technical path.
                     </p>
                  </li>
               </ol>
            </section>
            <section class="timeline">
               <div class="title-wrapper">
                  <div class="icon-box">
                     <?= SITE_ICONS['book'] . "\n" ?>
                  </div>
                  <h2 class="h3">Experience</h2>
               </div>
               <ol class="timeline-list">
                  <li class="timeline-item">
                     <h3 class="h4 timeline-item-title">Founder &amp; CEO — PyNoxi Web Solutions</h3>
                     <span>Jun 2024 — Present</span>
                     <p class="timeline-text">
                        Founded <a href="https://pynoxi.com/" target="_blank" rel="noopener noreferrer" class="inline-link">PyNoxi Web Solutions</a> on 23 June 2024 to deliver reliable cloud hosting, domain services, and modern web solutions.
                     </p>
                  </li>
                  <li class="timeline-item">
                     <h3 class="h4 timeline-item-title">Metallurgy Engineer — Mubea</h3>
                     <span>Feb 2025 — Sep 2025</span>
                     <p class="timeline-text">
                        Worked at Mubea as a Supplier Quality Assurance professional, ensuring product quality and supplier compliance.
                     </p>
                  </li>
                  <li class="timeline-item">
                     <h3 class="h4 timeline-item-title">Production Engineer — Jay Hind</h3>
                     <span>Mar 2024 — Sep 2024</span>
                     <p class="timeline-text">
                        Worked at Jay Hind as a Production Engineer, managing manufacturing processes and operations.
                     </p>
                  </li>
                  <li class="timeline-item">
                     <h3 class="h4 timeline-item-title">Production Engineer — CEAT Ltd</h3>
                     <span>Jun 2023 — Jan 2024</span>
                     <p class="timeline-text">
                        Worked at CEAT Ltd as a Production Engineer, overseeing manufacturing operations and process efficiency.
                     </p>
                  </li>
               </ol>
            </section>
            <section class="skill">
               <h2 class="h3 skills-title">My skills</h2>
               <ul class="skills-list content-card">
                  <li class="skills-item">
                     <div class="title-wrapper">
                        <h3 class="h5">Cloud Hosting Solution</h3>
                        <data value="90">90%</data>
                     </div>
                     <div class="skill-progress-bg">
                        <div class="skill-progress-fill" style="width: 90%;"></div>
                     </div>
                  </li>
                  <li class="skills-item">
                     <div class="title-wrapper">
                        <h3 class="h5">Database Management</h3>
                        <data value="70">70%</data>
                     </div>
                     <div class="skill-progress-bg">
                        <div class="skill-progress-fill" style="width: 70%;"></div>
                     </div>
                  </li>
                  <li class="skills-item">
                     <div class="title-wrapper">
                        <h3 class="h5">Server Management</h3>
                        <data value="60">60%</data>
                     </div>
                     <div class="skill-progress-bg">
                        <div class="skill-progress-fill" style="width: 60%;"></div>
                     </div>
                  </li>
                  <li class="skills-item">
                     <div class="title-wrapper">
                        <h3 class="h5">Web Design</h3>
                        <data value="50">50%</data>
                     </div>
                     <div class="skill-progress-bg">
                        <div class="skill-progress-fill" style="width: 50%;"></div>
                     </div>
                  </li>
               </ul>
               <div class="cta-row">
                  <a href="/portfolio" class="cta-link">See My Work</a>
                  <a href="/contact" class="cta-link cta-link--secondary">Contact Me</a>
               </div>
            </section>
         </article>
<?php
require __DIR__ . '/layout/footer.php';
require __DIR__ . '/layout/body-footer.php';
