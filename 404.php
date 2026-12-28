<?php
http_response_code(404);
require_once __DIR__ . '/layout/config.php';

$pageTitle = 'Page Not Found (404) | Sabir Ansari';
$pageDescription = 'The page you are looking for could not be found on sabirans.com. Return to the homepage or browse Sabir Ansari’s portfolio and contact pages.';
$pageCanonical = null;
$pageRobots = 'noindex, follow';
$activePage = '';

require __DIR__ . '/layout/body-head.php';
require __DIR__ . '/layout/header.php';
?>
         <article class="about active" data-page="404">
            <header>
               <h1 class="h2 article-title">Page Not Found</h1>
            </header>
            <section class="empty-state-card">
               <p class="error-code" aria-hidden="true">404</p>
               <h2 class="h3">This URL does not exist</h2>
               <p>The page you requested may have been moved, renamed, or mistyped. Use the links below to continue exploring my portfolio.</p>
               <div class="cta-row">
                  <a href="/" class="cta-link">Back to Home</a>
                  <a href="/portfolio" class="cta-link cta-link--secondary">View Portfolio</a>
                  <a href="/contact" class="cta-link cta-link--secondary">Contact Me</a>
               </div>
            </section>
         </article>
<?php
require __DIR__ . '/layout/footer.php';
require __DIR__ . '/layout/body-footer.php';
