<?php
/**
 * Shared <head>, opening <body>, skip link, optional toast container, and <main>.
 *
 * Expected optional variables set before requiring this file:
 *   $pageTitle       (string)
 *   $pageDescription (string)
 *   $pageCanonical   (string|null)
 *   $pageRobots      (string, default: 'index, follow')
 *   $pageOgType      (string, default: 'website')
 *   $pageSchema      (array|null, JSON-LD @graph items)
 *   $includeToast    (bool, default: false)
 */

require_once __DIR__ . '/config.php';

$pageTitle = $pageTitle ?? SITE_NAME . ' | Founder of PyNoxi & Web Developer';
$pageDescription = $pageDescription ?? '';
$pageCanonical = $pageCanonical ?? null;
$pageRobots = $pageRobots ?? 'index, follow';
$pageOgType = $pageOgType ?? 'website';
$pageSchema = $pageSchema ?? null;
$includeToast = $includeToast ?? false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="theme-color" content="#121212">

   <title><?= e($pageTitle) ?></title>
   <meta name="description" content="<?= e($pageDescription) ?>">
   <meta name="robots" content="<?= e($pageRobots) ?>">
   <!-- Google Search Console verification: replace CONTENT_VALUE when ready -->
   <!-- <meta name="google-site-verification" content="CONTENT_VALUE"> -->
<?php if ($pageCanonical !== null): ?>
   <link rel="canonical" href="<?= e($pageCanonical) ?>">
<?php endif; ?>

   <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
   <meta property="og:locale" content="en_US">
   <meta property="og:type" content="<?= e($pageOgType) ?>">
   <meta property="og:title" content="<?= e($pageTitle) ?>">
   <meta property="og:description" content="<?= e($pageDescription) ?>">
<?php if ($pageCanonical !== null): ?>
   <meta property="og:url" content="<?= e($pageCanonical) ?>">
<?php endif; ?>
   <meta property="og:image" content="<?= e(SITE_OG_IMAGE) ?>">
   <meta property="og:image:type" content="image/png">
   <meta property="og:image:width" content="1200">
   <meta property="og:image:height" content="630">
   <meta property="og:image:alt" content="Sabir Ansari — Founder of PyNoxi Web Solutions &amp; Web Developer">

   <meta name="twitter:card" content="summary_large_image">
   <meta name="twitter:site" content="@sabirans04">
   <meta name="twitter:creator" content="@sabirans04">
   <meta name="twitter:title" content="<?= e($pageTitle) ?>">
   <meta name="twitter:description" content="<?= e($pageDescription) ?>">
   <meta name="twitter:image" content="<?= e(SITE_OG_IMAGE) ?>">
   <meta name="twitter:image:alt" content="Sabir Ansari — Founder of PyNoxi Web Solutions &amp; Web Developer">

   <link rel="icon" href="/assets/img/favicon/favicon.ico" sizes="any">
   <link rel="apple-touch-icon" sizes="180x180" href="/assets/img/favicon/apple-touch-icon.png">
   <link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicon/favicon-32x32.png">
   <link rel="icon" type="image/png" sizes="16x16" href="/assets/img/favicon/favicon-16x16.png">
   <link rel="manifest" href="/assets/img/favicon/site.webmanifest">

   <link rel="preload" as="image" type="image/webp" href="<?= e(SITE_PROFILE['avatar']) ?>" fetchpriority="high">
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="/assets/css/style.min.css">
<?php if (is_array($pageSchema) && count($pageSchema) > 0): ?>
   <script type="application/ld+json">
<?= json_encode(['@context' => 'https://schema.org', '@graph' => $pageSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n" ?>
   </script>
<?php endif; ?>
</head>

<body>
   <a href="#main-content" class="skip-link">Skip to main content</a>
<?php if ($includeToast): ?>
   <wc-toast position="top-right"></wc-toast>
<?php endif; ?>
   <main>
