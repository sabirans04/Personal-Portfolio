<?php
require_once __DIR__ . '/layout/config.php';

$projects = [
    [
        'title' => 'PyNoxi Web Solutions',
        'category' => 'Cloud & Hosting',
        'filterKey' => 'cloud & hosting',
        'url' => 'https://pynoxi.com/',
        'img' => '/assets/img/project/pynoxi.webp',
        'w' => 600, 'h' => 450,
        'alt' => 'PyNoxi Web Solutions cloud hosting platform card',
        'desc' => 'Web hosting, WordPress, reseller, VPS, and domain services platform founded in June 2024.',
    ],
    [
        'title' => 'WAPi Notify',
        'category' => 'Modules',
        'filterKey' => 'modules',
        'url' => 'https://pynoxi.com/',
        'img' => '/assets/img/project/wapi-notify.webp',
        'w' => 600, 'h' => 450,
        'alt' => 'WAPi Notify WHMCS WhatsApp notification module overview',
        'desc' => 'WHMCS WhatsApp notification module with an admin template manager and dynamic variables.',
    ],
    [
        'title' => 'Composer for cPanel',
        'category' => 'Open Source',
        'filterKey' => 'open source',
        'url' => 'https://github.com/pynoxi/Composer-For-cPanel',
        'img' => '/assets/img/project/composer-cpanel.webp',
        'w' => 600, 'h' => 450,
        'alt' => 'Composer for cPanel PHP installer script overview',
        'desc' => 'Open-source PHP installer script for setting up Composer inside cPanel user accounts.',
    ],
    [
        'title' => 'Network-Usage',
        'category' => 'Open Source',
        'filterKey' => 'open source',
        'url' => 'https://github.com/pynoxi/Network-Usage',
        'img' => '/assets/img/project/network-usage.webp',
        'w' => 600, 'h' => 450,
        'alt' => 'Network-Usage Linux VPS terminal monitor overview',
        'desc' => 'Lightweight terminal-based network monitor for tracking Linux VPS speeds and usage via SSH.',
    ],
    [
        'title' => 'Fake Tweet Generator',
        'category' => 'Web App',
        'filterKey' => 'web app',
        'url' => 'https://github.com/sabirans04/f-tweet-gen',
        'img' => '/assets/img/project/fake-tweet-gen.webp',
        'w' => 600, 'h' => 451,
        'alt' => 'Fake Tweet Generator web application preview',
        'desc' => 'Browser tool for generating customizable mock tweet images.',
    ],
    [
        'title' => 'Personal Portfolio',
        'category' => 'Web App',
        'filterKey' => 'web app',
        'url' => 'https://github.com/sabirans04/Personal-Portfolio',
        'img' => '/assets/img/project/resume.webp',
        'w' => 600, 'h' => 451,
        'alt' => 'Sabir Ansari personal portfolio website preview',
        'desc' => 'Open-source responsive developer portfolio built with HTML, CSS, JavaScript, and PHP.',
    ],
];

$itemListElements = [];
foreach ($projects as $idx => $p) {
    $itemListElements[] = [
        '@type' => 'ListItem',
        'position' => $idx + 1,
        'name' => $p['title'],
        'url' => $p['url'],
    ];
}

$pageTitle = 'Portfolio & Projects | Sabir Ansari — PyNoxi & Open Source';
$pageDescription = 'Explore projects and case studies by Sabir Ansari including PyNoxi Web Solutions, WAPi Notify, Composer for cPanel, Network-Usage, and open-source web tools.';
$pageCanonical = SITE_URL . '/portfolio';
$activePage = 'portfolio';
$pageSchema = [
    [
        '@type' => 'CollectionPage',
        '@id' => SITE_URL . '/portfolio#webpage',
        'url' => $pageCanonical,
        'name' => 'Portfolio & Projects | Sabir Ansari',
        'isPartOf' => ['@id' => SITE_WEBSITE_ID],
        'about' => ['@id' => SITE_PERSON_ID],
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $itemListElements,
        ],
    ],
    getPersonSchema(),
    getBreadcrumbSchema($pageCanonical, 'Portfolio'),
];

$categories = ['All', 'Cloud & Hosting', 'Modules', 'Open Source', 'Web App'];

require __DIR__ . '/layout/body-head.php';
require __DIR__ . '/layout/header.php';
?>
         <article class="portfolio active" data-page="portfolio">
<?php renderBreadcrumb('Portfolio'); ?>
            <header>
               <h1 class="h2 article-title">Portfolio</h1>
            </header>
            <section class="projects" aria-label="Projects">
               <ul class="filter-list">
<?php foreach ($categories as $idx => $cat): ?>
                  <li class="filter-item">
                     <button type="button"<?= $idx === 0 ? ' class="active"' : '' ?> data-filter-btn aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>"><?= e($cat) ?></button>
                  </li>
<?php endforeach; ?>
               </ul>
               <div class="filter-select-box">
                  <button type="button" class="filter-select" data-select aria-expanded="false" aria-label="Filter projects by category">
                     <div class="select-value" data-selecct-value>Select category</div>
                     <div class="select-icon">
                        <?= SITE_ICONS['chevronDown'] . "\n" ?>
                     </div>
                  </button>
                  <ul class="select-list">
<?php foreach ($categories as $cat): ?>
                     <li class="select-item">
                        <button type="button" data-select-item><?= e($cat) ?></button>
                     </li>
<?php endforeach; ?>
                  </ul>
               </div>
               <ul class="project-list">
<?php foreach ($projects as $idx => $p): ?>
                  <li class="project-item active" data-filter-item data-category="<?= e($p['filterKey']) ?>">
                     <a href="<?= e($p['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?= e($p['title']) ?> (opens in a new tab)">
                        <figure class="project-img">
                           <div class="project-item-icon-box" aria-hidden="true">
                              <?= SITE_ICONS['eye'] . "\n" ?>
                           </div>
                           <img src="<?= e($p['img']) ?>" alt="<?= e($p['alt']) ?>" width="<?= (int)$p['w'] ?>" height="<?= (int)$p['h'] ?>" loading="<?= $idx < 3 ? 'eager' : 'lazy' ?>" decoding="async">
                        </figure>
                        <h3 class="project-title"><?= e($p['title']) ?></h3>
                        <p class="project-category"><?= e($p['category']) ?></p>
                        <p class="project-desc"><?= e($p['desc']) ?></p>
                     </a>
                  </li>
<?php endforeach; ?>
               </ul>
            </section>
            <section class="case-studies" aria-label="Featured case studies">
               <h2 class="h3 case-studies-title">Case Studies</h2>
               <div class="case-study-list">
                  <div class="case-study-card">
                     <p class="case-study-meta">Platform • Founded 23 June 2024</p>
                     <h3 class="h4">PyNoxi Web Solutions</h3>
                     <p>Built as a web hosting and cloud solutions platform offering LiteSpeed-powered cPanel web hosting, WordPress hosting, reseller hosting, VPS servers, and domain services for individuals and businesses.</p>
                     <a href="https://pynoxi.com/" target="_blank" rel="noopener noreferrer" class="inline-link">Visit pynoxi.com</a>
                  </div>
                  <div class="case-study-card">
                     <p class="case-study-meta">WHMCS Module • PyNoxi</p>
                     <h3 class="h4">WAPi Notify</h3>
                     <p>Developed to bring WhatsApp notifications into WHMCS billing workflows. Includes a built-in Message Template Manager in the WHMCS admin area with customizable formatting, emojis, and global variables.</p>
                     <a href="https://pynoxi.com/" target="_blank" rel="noopener noreferrer" class="inline-link">Explore on PyNoxi</a>
                  </div>
                  <div class="case-study-card">
                     <p class="case-study-meta">Open Source • PHP CLI</p>
                     <h3 class="h4">Composer for cPanel</h3>
                     <p>An automated PHP installer utility maintained under PyNoxi on GitHub to simplify installing and configuring Composer within cPanel hosting user accounts with SSH or Terminal access.</p>
                     <a href="https://github.com/pynoxi/Composer-For-cPanel" target="_blank" rel="noopener noreferrer" class="inline-link">View on GitHub</a>
                  </div>
               </div>
            </section>
         </article>
<?php
require __DIR__ . '/layout/footer.php';
require __DIR__ . '/layout/body-footer.php';
