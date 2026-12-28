<?php
require_once __DIR__ . '/layout/config.php';

$pageTitle = 'Sabir Ansari | Founder of PyNoxi & Web Developer';
$pageDescription = 'Sabir Ansari is the founder of PyNoxi Web Solutions, a web developer and cloud hosting enthusiast from Purnia, Bihar, India. Explore his journey, projects and technical work.';
$pageCanonical = SITE_URL . '/';
$pageOgType = 'profile';
$activePage = 'home';
$pageSchema = [
    [
        '@type' => 'ProfilePage',
        '@id' => SITE_URL . '/#profilepage',
        'url' => SITE_URL . '/',
        'name' => $pageTitle,
        'isPartOf' => ['@id' => SITE_WEBSITE_ID],
        'mainEntity' => ['@id' => SITE_PERSON_ID],
        'about' => ['@id' => SITE_PERSON_ID],
    ],
    getPersonSchema(),
    getPynoxiSchema(),
    getWebsiteSchema(),
];

require __DIR__ . '/layout/body-head.php';
require __DIR__ . '/layout/header.php';
?>
         <article class="about active" data-page="about">
            <header>
               <h1 class="h2 article-title">Sabir Ansari</h1>
            </header>
            <section class="about-text">
               <p>I'm Sabir Ansari, a web developer and cloud hosting enthusiast from Purnia, Bihar, India, and the founder of <a href="https://pynoxi.com/" target="_blank" rel="noopener noreferrer" class="inline-link">PyNoxi Web Solutions</a>, launched on 23 June 2024. I build fast, reliable websites, manage Linux hosting infrastructure, and develop practical tools for developers and small businesses.</p>
               <div class="cta-row">
                  <a href="/portfolio" class="cta-link">View Projects</a>
                  <a href="/about" class="cta-link cta-link--secondary">Read My Story</a>
               </div>
            </section>
            <section class="service">
               <h2 class="h3 service-title">What I Do</h2>
               <ul class="service-list">
                  <li class="service-item">
                     <div class="service-icon-box">
                        <img src="/assets/img/icon/icon-development.svg" alt="" width="40" height="40">
                     </div>
                     <div class="service-content-box">
                        <h3 class="h4 service-item-title">Web development</h3>
                        <p class="service-item-text">
                           Building fast, secure, and responsive business websites.
                        </p>
                     </div>
                  </li>
                  <li class="service-item">
                     <div class="service-icon-box">
                        <img src="/assets/img/icon/icon-design.svg" alt="" width="40" height="40">
                     </div>
                     <div class="service-content-box">
                        <h3 class="h4 service-item-title">Web design</h3>
                        <p class="service-item-text">
                           Creating clean, modern, and engaging website layouts.
                        </p>
                     </div>
                  </li>
                  <li class="service-item">
                     <div class="service-icon-box">
                        <img src="/assets/img/icon/icon-server.svg" alt="" width="40" height="40">
                     </div>
                     <div class="service-content-box">
                        <h3 class="h4 service-item-title">Server Management</h3>
                        <p class="service-item-text">
                           Managing servers with stability, security, and performance.
                        </p>
                     </div>
                  </li>
                  <li class="service-item">
                     <div class="service-icon-box">
                        <img src="/assets/img/icon/icon-database.svg" alt="" width="40" height="40">
                     </div>
                     <div class="service-content-box">
                        <h3 class="h4 service-item-title">Database Management</h3>
                        <p class="service-item-text">
                           Organizing data efficiently for smooth system operations.
                        </p>
                     </div>
                  </li>
               </ul>
            </section>
            <section class="testimonials">
               <h2 class="h3 testimonials-title">Testimonials</h2>
               <ul class="testimonials-list has-scrollbar">
                  <li class="testimonials-item">
                     <div class="content-card" data-testimonials-item role="button" tabindex="0" aria-label="Read testimonial from Shivam Singh">
                        <figure class="testimonials-avatar-box">
                           <img src="/assets/img/avatars/avatar-1.webp" alt="Shivam Singh" width="80" height="80" loading="lazy" decoding="async" data-testimonials-avatar>
                        </figure>
                        <h3 class="h4 testimonials-item-title" data-testimonials-title>Shivam Singh</h3>
                        <div class="testimonials-text" data-testimonials-text>
                           <p>
                              The web development service I received was excellent. They built a custom website that
                              fits my business perfectly. The team was knowledgeable, patient, and provided guidance
                              throughout the process. I am very happy with the results and would recommend their
                              services to anyone.
                           </p>
                        </div>
                     </div>
                  </li>
                  <li class="testimonials-item">
                     <div class="content-card" data-testimonials-item role="button" tabindex="0" aria-label="Read testimonial from Ananya Sharma">
                        <figure class="testimonials-avatar-box">
                           <img src="/assets/img/avatars/avatar-2.webp" alt="Ananya Sharma" width="80" height="80" loading="lazy" decoding="async" data-testimonials-avatar>
                        </figure>
                        <h3 class="h4 testimonials-item-title" data-testimonials-title>Ananya Sharma</h3>
                        <div class="testimonials-text" data-testimonials-text>
                           <p>
                              I hired their team for a website redesign and I am very impressed. The design looks modern
                              and professional, and the process was smooth. Communication was clear, and they delivered
                              faster than expected. I highly recommend them for anyone looking for quality web design
                              services.
                           </p>
                        </div>
                     </div>
                  </li>
                  <li class="testimonials-item">
                     <div class="content-card" data-testimonials-item role="button" tabindex="0" aria-label="Read testimonial from Sneha Gupta">
                        <figure class="testimonials-avatar-box">
                           <img src="/assets/img/avatars/avatar-3.webp" alt="Sneha Gupta" width="80" height="80" loading="lazy" decoding="async" data-testimonials-avatar>
                        </figure>
                        <h3 class="h4 testimonials-item-title" data-testimonials-title>Sneha Gupta</h3>
                        <div class="testimonials-text" data-testimonials-text>
                           <p>
                              I got a full web solution package from them and it exceeded my expectations. From design
                              to deployment, everything was professional and user-friendly. The team understood my
                              vision and brought it to life. I would definitely work with them again for future
                              projects.
                           </p>
                        </div>
                     </div>
                  </li>
                  <li class="testimonials-item">
                     <div class="content-card" data-testimonials-item role="button" tabindex="0" aria-label="Read testimonial from Rohit Verma">
                        <figure class="testimonials-avatar-box">
                           <img src="/assets/img/avatars/avatar-4.webp" alt="Rohit Verma" width="80" height="80" loading="lazy" decoding="async" data-testimonials-avatar>
                        </figure>
                        <h3 class="h4 testimonials-item-title" data-testimonials-title>Rohit Verma</h3>
                        <div class="testimonials-text" data-testimonials-text>
                           <p>
                              Their hosting solutions are top-notch. My website runs fast and reliably without downtime.
                              The support team is very responsive and solved all my issues quickly. I feel confident
                              that my web presence is secure and well-maintained thanks to their expertise and
                              dedication.
                           </p>
                        </div>
                     </div>
                  </li>
               </ul>
            </section>
            <div class="modal-container" data-modal-container role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modal-testimonial-title">
               <div class="overlay" data-overlay></div>
               <section class="testimonials-modal">
                  <button type="button" class="modal-close-btn" data-modal-close-btn aria-label="Close testimonial">
                     <?= SITE_ICONS['close'] . "\n" ?>
                  </button>
                  <div class="modal-img-wrapper">
                     <figure class="modal-avatar-box">
                        <img src="/assets/img/avatars/avatar-1.webp" alt="Shivam Singh" width="80" height="80" data-modal-img>
                     </figure>
                     <img src="/assets/img/icon/icon-quote.svg" alt="" width="34" height="23">
                  </div>
                  <div class="modal-content">
                     <h3 class="h3 modal-title" id="modal-testimonial-title" data-modal-title>Shivam Singh</h3>
                     <div data-modal-text>
                        <p>
                           The web development service I received was excellent. They built a custom website that fits
                           my business perfectly. The team was knowledgeable, patient, and provided guidance throughout
                           the process. I am very happy with the results and would recommend their services to anyone.
                        </p>
                     </div>
                  </div>
               </section>
            </div>
            <section class="clients">
               <h2 class="h3 clients-title">Founded &amp; Operated</h2>
               <ul class="clients-list clients-list--compact">
                  <li class="clients-item">
                     <a href="https://pynoxi.com/" target="_blank" rel="noopener noreferrer" aria-label="Visit PyNoxi Web Solutions">
                        <img src="/assets/img/clients/pynoxi.webp" alt="PyNoxi Web Solutions logo" width="480" height="160" loading="lazy" decoding="async">
                     </a>
                  </li>
               </ul>
            </section>
         </article>
<?php
require __DIR__ . '/layout/footer.php';
require __DIR__ . '/layout/body-footer.php';
