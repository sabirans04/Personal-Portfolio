<?php
require_once __DIR__ . '/layout/config.php';

$pageTitle = 'Contact Sabir Ansari | Web Development & PyNoxi Inquiries';
$pageDescription = 'Get in touch with Sabir Ansari in Purnia, Bihar, India for web development, cloud hosting discussions, collaborations, or project inquiries.';
$pageCanonical = SITE_URL . '/contact';
$activePage = 'contact';
$includeToast = true;
$includeContactScript = true;
$pageSchema = [
    [
        '@type' => 'ContactPage',
        '@id' => SITE_URL . '/contact#webpage',
        'url' => $pageCanonical,
        'name' => 'Contact Sabir Ansari',
        'isPartOf' => ['@id' => SITE_WEBSITE_ID],
        'mainEntity' => ['@id' => SITE_PERSON_ID],
    ],
    getPersonSchema(),
    getBreadcrumbSchema($pageCanonical, 'Contact'),
];

require __DIR__ . '/layout/body-head.php';
require __DIR__ . '/layout/header.php';
?>
         <article class="contact active" data-page="contact">
<?php renderBreadcrumb('Contact'); ?>
            <header>
               <h1 class="h2 article-title">Contact Me</h1>
            </header>
            <p class="article-content-lead">Have a question about web development, cloud hosting, or <a href="https://pynoxi.com/" target="_blank" rel="noopener noreferrer" class="inline-link">PyNoxi Web Solutions</a>? Send a message below or email <a href="mailto:info@sabirans.com" class="inline-link">info@sabirans.com</a> directly.</p>
            <section class="mapbox" data-mapbox aria-label="Location map">
               <figure>
                  <iframe
                     title="Map showing Purnia, Bihar, India"
                     src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d52021.352968720246!2d87.43791526877!3d25.77579359243634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eff97656feec5f%3A0xc57dda35d9a83807!2sPurnia%2C%20Bihar!5e1!3m2!1sen!2sin!4v1761075472047!5m2!1sen!2sin"
                     width="400" height="300" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
               </figure>
            </section>
            <section class="contact-form">
               <h2 class="h3 form-title">Contact Form</h2>
               <form action="/include/mail.php" method="POST" class="form" data-form>
                  <div class="input-wrapper">
                     <div>
                        <label for="contact-fullname" class="sr-only">Full name</label>
                        <input id="contact-fullname" type="text" name="fullname" class="form-input" placeholder="Full name" autocomplete="name" required data-form-input>
                     </div>
                     <div>
                        <label for="contact-email" class="sr-only">Email address</label>
                        <input id="contact-email" type="email" name="email" class="form-input" placeholder="Email address" autocomplete="email" required data-form-input>
                     </div>
                  </div>
                  <div>
                     <label for="contact-message" class="sr-only">Your message</label>
                     <textarea id="contact-message" name="message" class="form-input" placeholder="Your Message" required data-form-input></textarea>
                  </div>
                  <button class="form-btn" type="submit" disabled data-form-btn>
                     <?= SITE_ICONS['paperPlane'] . "\n" ?>
                     <span>Send Message</span>
                  </button>
               </form>
            </section>
         </article>
<?php
require __DIR__ . '/layout/footer.php';
require __DIR__ . '/layout/body-footer.php';
