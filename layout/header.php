<?php
/**
 * Shared profile sidebar, opens .main-content, and renders primary navigation.
 *
 * Expected optional variable:
 *   $activePage (string: 'home'|'about'|'resume'|'portfolio'|'blog'|'contact'|'')
 */

$activePage = $activePage ?? '';
?>
      <aside class="sidebar" data-sidebar aria-label="Personal profile">
         <div class="sidebar-info">
            <figure class="avatar-box">
               <img src="<?= e(SITE_PROFILE['avatar']) ?>" alt="Portrait of Sabir Ansari, founder of PyNoxi Web Solutions" width="150" height="150" loading="eager" decoding="async" fetchpriority="high">
            </figure>
            <div class="info-content">
               <a href="/" class="name" title="<?= e(SITE_PROFILE['name']) ?>"><?= e(SITE_PROFILE['name']) ?></a>
               <p class="title"><?= e(SITE_PROFILE['company']) ?></p>
            </div>
            <button type="button" class="info_more-btn" data-sidebar-btn aria-expanded="false" aria-controls="sidebar-contacts" aria-label="Toggle contact details">
               <span>Show Contacts</span>
               <?= SITE_ICONS['chevronDown'] . "\n" ?>
            </button>
         </div>
         <div class="sidebar-info_more" id="sidebar-contacts">
            <div class="separator"></div>
            <ul class="contacts-list">
               <li class="contact-item">
                  <div class="icon-box">
                     <?= SITE_ICONS['mail'] . "\n" ?>
                  </div>
                  <div class="contact-info">
                     <p class="contact-title">Email</p>
                     <a href="mailto:<?= e(SITE_PROFILE['email']) ?>" class="contact-link"><?= e(SITE_PROFILE['email']) ?></a>
                  </div>
               </li>
               <li class="contact-item">
                  <div class="icon-box">
                     <?= SITE_ICONS['phone'] . "\n" ?>
                  </div>
                  <div class="contact-info">
                     <p class="contact-title">Phone</p>
                     <span class="contact-link"><?= e(SITE_PROFILE['phoneDisplay']) ?></span>
                  </div>
               </li>
               <li class="contact-item">
                  <div class="icon-box">
                     <?= SITE_ICONS['calendar'] . "\n" ?>
                  </div>
                  <div class="contact-info">
                     <p class="contact-title">Birthday</p>
                     <time datetime="<?= e(SITE_PROFILE['birthdayIso']) ?>"><?= e(SITE_PROFILE['birthdayDisplay']) ?></time>
                  </div>
               </li>
               <li class="contact-item">
                  <div class="icon-box">
                     <?= SITE_ICONS['location'] . "\n" ?>
                  </div>
                  <div class="contact-info">
                     <p class="contact-title">Location</p>
                     <address><?= e(SITE_PROFILE['locationDisplay']) ?></address>
                  </div>
               </li>
            </ul>
            <div class="separator"></div>
            <ul class="social-list" aria-label="Social profiles">
<?php foreach (SITE_PROFILE['socials'] as $social): ?>
               <li class="social-item">
                  <a href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="<?= e($social['label']) ?>">
                     <?= SITE_ICONS[$social['icon']] . "\n" ?>
                  </a>
               </li>
<?php endforeach; ?>
            </ul>
         </div>
      </aside>
      <div class="main-content" id="main-content">
         <nav class="navbar" aria-label="Primary navigation">
            <ul class="navbar-list">
<?php foreach (SITE_NAV_ITEMS as $item):
    $isActive = ($item['key'] === $activePage);
?>
               <li class="navbar-item">
                  <a href="<?= e($item['href']) ?>" class="navbar-link<?= $isActive ? ' active' : '' ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
               </li>
<?php endforeach; ?>
            </ul>
         </nav>
