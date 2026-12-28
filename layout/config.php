<?php
/**
 * Shared site configuration, icons, navigation, and structured data helpers.
 * Update personal brand info, social links, or nav items here once.
 */

if (!defined('SITE_URL')) {
    define('SITE_URL', 'https://sabirans.com');
}

const SITE_NAME = 'Sabir Ansari';
const SITE_OG_IMAGE = SITE_URL . '/assets/img/og-image.png';
const SITE_PERSON_ID = SITE_URL . '/#person';
const SITE_WEBSITE_ID = SITE_URL . '/#website';
const SITE_PYNOXI_ID = 'https://pynoxi.com/#organization';

const SITE_PROFILE = [
    'name' => 'Sabir Ansari',
    'alternateName' => 'sabirans04',
    'role' => 'Founder of PyNoxi Web Solutions & Web Developer',
    'company' => 'PyNoxi Web Solutions',
    'companyUrl' => 'https://pynoxi.com/',
    'foundedDate' => '2024-06-23',
    'email' => 'info@sabirans.com',
    'phoneDisplay' => '+91 xxxxx-xxxx',
    'birthdayDisplay' => 'April 25, 2004',
    'birthdayIso' => '2004-04-25',
    'locationDisplay' => 'Purnia, Bihar, India',
    'city' => 'Purnia',
    'region' => 'Bihar',
    'country' => 'IN',
    'college' => 'Gandhi Institute for Technology',
    'avatar' => '/assets/img/avatars/profile-pic.webp',
    'avatarWidth' => 320,
    'avatarHeight' => 320,
    'companyLogo' => '/assets/img/clients/pynoxi.webp',
    'companyLogoWidth' => 480,
    'companyLogoHeight' => 160,
    'socials' => [
        [
            'label' => 'Sabir Ansari on GitHub',
            'url' => 'https://github.com/sabirans04',
            'icon' => 'github',
        ],
        [
            'label' => 'Sabir Ansari on X',
            'url' => 'https://x.com/sabirans04',
            'icon' => 'x',
        ],
        [
            'label' => 'Sabir Ansari on Instagram',
            'url' => 'https://www.instagram.com/sabirans04',
            'icon' => 'instagram',
        ],
        [
            'label' => 'Sabir Ansari on LinkedIn',
            'url' => 'https://www.linkedin.com/in/sabirans04',
            'icon' => 'linkedin',
        ],
    ],
];

const SITE_NAV_ITEMS = [
    ['key' => 'home', 'label' => 'Home', 'href' => '/'],
    ['key' => 'about', 'label' => 'About', 'href' => '/about'],
    ['key' => 'resume', 'label' => 'Resume', 'href' => '/resume'],
    ['key' => 'portfolio', 'label' => 'Portfolio', 'href' => '/portfolio'],
    ['key' => 'blog', 'label' => 'Blog', 'href' => '/blog'],
    ['key' => 'contact', 'label' => 'Contact', 'href' => '/contact'],
];

const SITE_ICONS = [
    'chevronDown' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="48" d="M112 184l144 144 144-144"/></svg>',
    'mail' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><rect x="48" y="96" width="416" height="320" rx="40" ry="40" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M112 160l144 112 144-112"/></svg>',
    'phone' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><rect x="128" y="16" width="256" height="480" rx="48" ry="48" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M176 16h24a8 8 0 018 8h0a16 16 0 0016 16h64a16 16 0 0016-16h0a8 8 0 018-8h24"/></svg>',
    'calendar' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><rect x="48" y="80" width="416" height="384" rx="48" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32"/><circle cx="296" cy="232" r="24" fill="currentColor"/><circle cx="376" cy="232" r="24" fill="currentColor"/><circle cx="296" cy="312" r="24" fill="currentColor"/><circle cx="376" cy="312" r="24" fill="currentColor"/><circle cx="136" cy="312" r="24" fill="currentColor"/><circle cx="216" cy="312" r="24" fill="currentColor"/><circle cx="136" cy="392" r="24" fill="currentColor"/><circle cx="216" cy="392" r="24" fill="currentColor"/><circle cx="296" cy="392" r="24" fill="currentColor"/><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M128 48v32M384 48v32"/><path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32" d="M464 160H48"/></svg>',
    'location' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M256 48c-79.5 0-144 61.39-144 137 0 87 96 224.87 131.25 272.49a15.77 15.77 0 0025.5 0C304 409.89 400 272.07 400 185c0-75.61-64.5-137-144-137z"/><circle cx="256" cy="192" r="48" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"/></svg>',
    'github' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="currentColor" d="M256 32C132.3 32 32 134.9 32 261.7c0 101.5 64.2 187.5 153.2 217.9a17.56 17.56 0 003.8.4c8.3 0 11.5-6.1 11.5-11.4 0-5.5-.2-19.9-.3-39.1a102.4 102.4 0 01-22.6 2.7c-43.1 0-52.9-33.5-52.9-33.5-10.2-26.5-24.9-33.6-24.9-33.6-19.5-13.7-.1-14.1 1.4-14.1h.1c22.5 2 34.3 23.8 34.3 23.8 11.2 19.6 26.2 25.1 39.6 25.1a63 63 0 0025.6-6c2-14.8 7.8-24.9 14.2-30.7-49.7-5.8-102-25.5-102-113.5 0-25.1 8.7-45.6 23-61.6-2.3-5.8-10-29.2 2.2-60.8a18.64 18.64 0 015-.5c8.1 0 26.4 3.1 56.6 24.1a208.21 208.21 0 01112.2 0c30.2-21 48.5-24.1 56.6-24.1a18.64 18.64 0 015 .5c12.2 31.6 4.5 55 2.2 60.8 14.3 16.1 23 36.6 23 61.6 0 88.2-52.4 107.6-102.3 113.3 8 7.1 15.2 21.1 15.2 42.5 0 30.7-.3 55.5-.3 63 0 5.4 3.1 11.5 11.4 11.5a19.35 19.35 0 004-.4C415.9 449.2 480 363.1 480 261.7 480 134.9 379.7 32 256 32z"/></svg>',
    'x' => '<svg class="icon-svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
    'instagram' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="currentColor" d="M349.33 69.33a93.62 93.62 0 0193.34 93.34v186.66a93.62 93.62 0 01-93.34 93.34H162.67a93.62 93.62 0 01-93.34-93.34V162.67a93.62 93.62 0 0193.34-93.34h186.66m0-37.33H162.67C90.8 32 32 90.8 32 162.67v186.66C32 421.2 90.8 480 162.67 480h186.66C421.2 480 480 421.2 480 349.33V162.67C480 90.8 421.2 32 349.33 32z"/><path fill="currentColor" d="M377.33 162.67a28 28 0 1128-28 27.94 27.94 0 01-28 28zM256 181.33A74.67 74.67 0 11181.33 256 74.75 74.75 0 01256 181.33m0-37.33a112 112 0 10112 112 112 112 0 00-112-112z"/></svg>',
    'linkedin' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="currentColor" d="M444.17 32H70.28C49.85 32 32 46.7 32 66.89v374.72C32 461.91 49.85 480 70.28 480h373.78c20.54 0 35.94-18.21 35.94-38.39V66.89C480.12 46.7 464.6 32 444.17 32zm-273.3 373.43h-64.18V205.88h64.18zM141 175.54h-.46c-20.54 0-33.84-15.29-33.84-34.43 0-19.49 13.65-34.42 34.65-34.42s33.85 14.82 34.31 34.42c-.01 19.14-13.31 34.43-34.66 34.43zm264.43 229.89h-64.18V296.32c0-26.14-9.34-44-32.56-44-17.74 0-28.24 12-32.91 23.69-1.75 4.2-2.22 9.92-2.22 15.76v113.66h-64.18V205.88h64.18v27.77c9.34-13.3 23.93-32.44 57.88-32.44 42.13 0 74 27.77 74 87.64z"/></svg>',
    'close' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M368 368L144 144M368 144L144 368"/></svg>',
    'book' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M256 160c16-63.16 76.43-95.41 208-96a15.94 15.94 0 0116 16v288a16 16 0 01-16 16c-128 0-177.45 25.81-208 64-30.37-38-80-64-208-64-9.88 0-16-8.05-16-17.93V80a15.94 15.94 0 0116-16c131.57.59 192 32.84 208 96zM256 160v288"/></svg>',
    'eye' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M255.66 112c-77.94 0-157.89 45.11-220.83 135.33a16 16 0 00-.27 17.77C82.92 340.8 161.8 400 255.66 400c92.84 0 173.34-59.38 221.79-135.25a16.14 16.14 0 000-17.47C428.89 172.28 347.8 112 255.66 112z"/><circle cx="256" cy="256" r="80" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="32"/></svg>',
    'paperPlane' => '<svg class="icon-svg" viewBox="0 0 512 512" aria-hidden="true" focusable="false"><path fill="currentColor" d="M473 39.05a24 24 0 00-25.5-5.46L47.47 185h-.08a24 24 0 001 45.16l.41.13 137.3 58.63a16 16 0 0015.54-3.59L422 80a7.07 7.07 0 0110 10L226.66 310.26a16 16 0 00-3.59 15.54l58.65 137.38c.06.2.12.38.19.57 3.2 9.27 11.3 15.81 21.09 16.25h1a24.63 24.63 0 0023-15.46L478.39 64.62A24 24 0 00473 39.05z"/></svg>',
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function getPersonSchema(): array
{
    return [
        '@type' => 'Person',
        '@id' => SITE_PERSON_ID,
        'name' => SITE_PROFILE['name'],
        'alternateName' => SITE_PROFILE['alternateName'],
        'jobTitle' => SITE_PROFILE['role'],
        'description' => 'Sabir Ansari is the founder of PyNoxi Web Solutions, a web developer and cloud hosting enthusiast from Purnia, Bihar, India.',
        'url' => SITE_URL . '/',
        'image' => [
            '@type' => 'ImageObject',
            'url' => SITE_URL . SITE_PROFILE['avatar'],
            'width' => SITE_PROFILE['avatarWidth'],
            'height' => SITE_PROFILE['avatarHeight'],
        ],
        'email' => 'mailto:' . SITE_PROFILE['email'],
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => SITE_PROFILE['city'],
            'addressRegion' => SITE_PROFILE['region'],
            'addressCountry' => SITE_PROFILE['country'],
        ],
        'alumniOf' => [
            '@type' => 'CollegeOrUniversity',
            'name' => SITE_PROFILE['college'],
        ],
        'hasCredential' => [
            '@type' => 'EducationalOccupationalCredential',
            'credentialCategory' => 'Diploma',
            'name' => 'Diploma in Mechanical Engineering',
            'recognizedBy' => [
                '@type' => 'CollegeOrUniversity',
                'name' => SITE_PROFILE['college'],
            ],
        ],
        'worksFor' => ['@id' => SITE_PYNOXI_ID],
        'sameAs' => array_column(SITE_PROFILE['socials'], 'url'),
    ];
}

function getPynoxiSchema(): array
{
    return [
        '@type' => 'Organization',
        '@id' => SITE_PYNOXI_ID,
        'name' => SITE_PROFILE['company'],
        'url' => SITE_PROFILE['companyUrl'],
        'foundingDate' => SITE_PROFILE['foundedDate'],
        'founder' => ['@id' => SITE_PERSON_ID],
        'logo' => [
            '@type' => 'ImageObject',
            'url' => SITE_URL . SITE_PROFILE['companyLogo'],
            'width' => SITE_PROFILE['companyLogoWidth'],
            'height' => SITE_PROFILE['companyLogoHeight'],
        ],
    ];
}

function getWebsiteSchema(): array
{
    return [
        '@type' => 'WebSite',
        '@id' => SITE_WEBSITE_ID,
        'name' => SITE_NAME,
        'url' => SITE_URL . '/',
        'inLanguage' => 'en',
        'publisher' => ['@id' => SITE_PERSON_ID],
    ];
}

function getBreadcrumbSchema(string $pageUrl, string $label): array
{
    return [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $label, 'item' => $pageUrl],
        ],
    ];
}

function renderBreadcrumb(string $label): void
{
    echo '            <nav class="breadcrumb" aria-label="Breadcrumb">' . "\n";
    echo '               <ol>' . "\n";
    echo '                  <li><a href="/">Home</a></li>' . "\n";
    echo '                  <li><span aria-current="page">' . e($label) . '</span></li>' . "\n";
    echo '               </ol>' . "\n";
    echo '            </nav>' . "\n";
}
