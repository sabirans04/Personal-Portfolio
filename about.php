<?php
require_once __DIR__ . '/layout/config.php';

$pageTitle = 'About Sabir Ansari | Founder Journey & Background';
$pageDescription = 'Learn how Sabir Ansari went from studying Mechanical Engineering in 2023 to building web applications and founding PyNoxi Web Solutions in June 2024.';
$pageCanonical = SITE_URL . '/about';
$pageOgType = 'profile';
$activePage = 'about';
$pageSchema = [
    [
        '@type' => 'AboutPage',
        '@id' => SITE_URL . '/about#webpage',
        'url' => $pageCanonical,
        'name' => $pageTitle,
        'isPartOf' => ['@id' => SITE_WEBSITE_ID],
        'mainEntity' => ['@id' => SITE_PERSON_ID],
        'about' => ['@id' => SITE_PERSON_ID],
    ],
    getPersonSchema(),
    getPynoxiSchema(),
    getBreadcrumbSchema($pageCanonical, 'About'),
];

require __DIR__ . '/layout/body-head.php';
require __DIR__ . '/layout/header.php';
?>
         <article class="about active" data-page="about">
<?php renderBreadcrumb('About'); ?>
            <header>
               <h1 class="h2 article-title">About Me</h1>
            </header>
            <section class="about-text">
               <p>I'm Sabir Ansari, a web developer based in Purnia, Bihar, India. My academic background is in Mechanical Engineering — I completed my Diploma in Mechanical Engineering in 2023 at Gandhi Institute for Technology — alongside hands-on manufacturing and quality engineering experience.</p>
               <p>I first got into web development during my early college years, learning how websites, servers, and databases fit together by building small projects and experimenting with real deployments. That curiosity about how reliable infrastructure powers the web stayed with me even while working in production and supplier quality roles.</p>
               <p>On 23 June 2024, I founded <a href="https://pynoxi.com/" target="_blank" rel="noopener noreferrer" class="inline-link">PyNoxi Web Solutions</a> to focus on practical cloud hosting, domain services, and modern web solutions for developers, creators, and businesses. Along the way, I've published open-source server utilities and custom modules such as <a href="https://github.com/pynoxi/Composer-For-cPanel" target="_blank" rel="noopener noreferrer" class="inline-link">Composer for cPanel</a> and <a href="https://github.com/pynoxi/Network-Usage" target="_blank" rel="noopener noreferrer" class="inline-link">Network-Usage</a>.</p>
            </section>
            <section class="service">
               <h2 class="h3 service-title">Focus Areas</h2>
               <ul class="service-list">
                  <li class="service-item">
                     <div class="service-icon-box">
                        <img src="/assets/img/icon/icon-development.svg" alt="" width="40" height="40">
                     </div>
                     <div class="service-content-box">
                        <h3 class="h4 service-item-title">Practical Web Engineering</h3>
                        <p class="service-item-text">
                           Clean HTML, CSS, JavaScript, and PHP applications designed for speed, clarity, and straightforward maintenance.
                        </p>
                     </div>
                  </li>
                  <li class="service-item">
                     <div class="service-icon-box">
                        <img src="/assets/img/icon/icon-server.svg" alt="" width="40" height="40">
                     </div>
                     <div class="service-content-box">
                        <h3 class="h4 service-item-title">Cloud &amp; Hosting Infrastructure</h3>
                        <p class="service-item-text">
                           LiteSpeed and cPanel web hosting environments, Linux VPS utilities, and reliable day-to-day server administration.
                        </p>
                     </div>
                  </li>
                  <li class="service-item">
                     <div class="service-icon-box">
                        <img src="/assets/img/icon/icon-database.svg" alt="" width="40" height="40">
                     </div>
                     <div class="service-content-box">
                        <h3 class="h4 service-item-title">Data &amp; Automation</h3>
                        <p class="service-item-text">
                           Structured database setup and notification integrations such as WAPi Notify for WHMCS workflows.
                        </p>
                     </div>
                  </li>
                  <li class="service-item">
                     <div class="service-icon-box">
                        <img src="/assets/img/icon/icon-design.svg" alt="" width="40" height="40">
                     </div>
                     <div class="service-content-box">
                        <h3 class="h4 service-item-title">Open-Source Tooling</h3>
                        <p class="service-item-text">
                           Sharing lightweight helper scripts and documentation through GitHub under both personal and PyNoxi repositories.
                        </p>
                     </div>
                  </li>
               </ul>
               <div class="cta-row">
                  <a href="/resume" class="cta-link">View Resume</a>
                  <a href="/portfolio" class="cta-link cta-link--secondary">Explore Portfolio</a>
                  <a href="/contact" class="cta-link cta-link--secondary">Get in Touch</a>
               </div>
            </section>
         </article>
<?php
require __DIR__ . '/layout/footer.php';
require __DIR__ . '/layout/body-footer.php';
