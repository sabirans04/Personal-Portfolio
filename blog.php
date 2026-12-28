<?php
require_once __DIR__ . '/layout/config.php';

$pageTitle = 'Blog | Sabir Ansari — Technical Articles';
$pageDescription = 'Technical articles and notes on web development, cloud hosting, and server management by Sabir Ansari. Articles will be published here once ready.';
$pageCanonical = SITE_URL . '/blog';
$pageRobots = 'noindex, follow';
$activePage = 'blog';
$pageSchema = [
    [
        '@type' => 'CollectionPage',
        '@id' => SITE_URL . '/blog#webpage',
        'url' => $pageCanonical,
        'name' => $pageTitle,
        'isPartOf' => ['@id' => SITE_WEBSITE_ID],
        'about' => ['@id' => SITE_PERSON_ID],
    ],
    getBreadcrumbSchema($pageCanonical, 'Blog'),
];

require __DIR__ . '/layout/body-head.php';
require __DIR__ . '/layout/header.php';
?>
         <article class="blog active" data-page="blog">
<?php renderBreadcrumb('Blog'); ?>
            <header>
               <h1 class="h2 article-title">Blog</h1>
            </header>
            <section class="empty-state-card">
               <h2 class="h3">Articles Coming Soon</h2>
               <p>I'm preparing practical technical guides on web development, cPanel and Linux server management, and lessons from building <a href="https://pynoxi.com/" target="_blank" rel="noopener noreferrer" class="inline-link">PyNoxi Web Solutions</a>. I prefer publishing complete, tested write-ups rather than placeholder posts, so this section will stay quiet until the first article is live.</p>
               <div class="cta-row">
                  <a href="/portfolio" class="cta-link">Browse Projects</a>
                  <a href="/about" class="cta-link cta-link--secondary">About Me</a>
               </div>
            </section>
         </article>
<?php
require __DIR__ . '/layout/footer.php';
require __DIR__ . '/layout/body-footer.php';
