<?php
// generate_sitemap.php
$dir = __DIR__;
$baseUrl = 'https://refineskinandbody.com';

$files = scandir($dir);
$pages = [];

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') {
        continue;
    }
    
    // Exclude specific files
    if (in_array($file, ['router.php', 'build.php', 'generate_sitemap.php', 'thank-you.php'])) {
        continue;
    }
    
    $content = file_get_contents($dir . '/' . $file);
    
    // Check if it is a user-facing page (includes includes/head.php)
    if (strpos($content, 'includes/head.php') !== false) {
        $pages[] = $file;
    }
}

// Sort pages alphabetically
sort($pages);

// Start XML output
$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$today = date('Y-m-d');

foreach ($pages as $page) {
    $cleanName = str_replace('.php', '', $page);
    if ($cleanName === 'index') {
        $url = $baseUrl . '/';
        $priority = '1.0';
    } else {
        $url = $baseUrl . '/' . $cleanName;
        $priority = '0.8';
    }
    
    $xml .= '  <url>' . "\n";
    $xml .= '    <loc>' . htmlspecialchars($url) . '</loc>' . "\n";
    $xml .= '    <lastmod>' . $today . '</lastmod>' . "\n";
    $xml .= '    <changefreq>weekly</changefreq>' . "\n";
    $xml .= '    <priority>' . $priority . '</priority>' . "\n";
    $xml .= '  </url>' . "\n";
}

// Include Blog Articles in Sitemap
$blogSlugs = [
    'how-do-you-get-rid-of-dark-circles-under-the-eyes',
    'can-stretch-marks-be-removed',
    'how-much-weight-can-you-lose-with-the-allurion-balloon',
    'mommy-makeover-surgical-and-non-surgical-options-after-pregnancy',
    'how-many-sessions-does-laser-tattoo-removal-take',
    'keloids-why-they-form-and-can-they-be-removed',
    'can-vitiligo-be-treated',
    'iv-drip-therapy-explained',
    'how-long-does-botox-last',
    'wedding-ready-skin-realistic-timeline-before-your-big-day',
    'meet-dr-william-lubega-plastic-surgery-at-refine',
    'rosacea-vs-acne-how-to-tell-the-difference',
    'what-is-the-best-age-for-microneedling',
    'why-does-eczema-get-worse-in-the-dry-season',
    'how-long-do-prp-results-last',
    'how-long-does-a-nose-job-last',
    'will-a-chemical-peel-lighten-your-skin',
    'which-is-the-best-treatment-for-skin-lightening',
    'does-hydrafacial-remove-facial-hair',
    'can-melasma-be-removed-permanently',
    'what-vitamin-deficiencies-cause-acne',
    'how-long-does-lip-filler-swelling-last',
    'what-is-the-most-effective-treatment-for-melasma',
    'what-is-the-best-age-to-get-lip-fillers',
    'do-hydrafacials-remove-blackheads',
    'how-long-will-a-chemical-peel-last',
    'what-are-common-skin-diseases-in-uganda',
    'how-quickly-do-you-lose-weight-on-mounjaro',
    'how-to-prevent-post-acne-dark-marks',
    'is-laser-hair-removal-safe-for-darker-skin-tones',
    'how-climate-and-humidity-affect-your-skin',
    'botox-vs-dermal-fillers-which-one-should-you-choose',
    'top-10-daily-skincare-habits-healthy-glowing-skin',
    'what-is-melasma-can-it-be-permanently-treated',
    'can-iv-therapy-improve-skin-glow-overall-wellness',
    'body-contouring-vs-weight-loss-whats-the-difference',
    'how-much-is-a-hair-transplant-in-uganda',
    'how-much-is-laser-hair-removal-in-uganda',
    'how-laser-hair-removal-works-benefits-myths-what-to-expect',
    'how-much-is-breast-reduction-surgery-in-uganda',
    'is-prp-hair-restoration-worth-it-recovery-explained',
    'how-much-is-liposuction-in-uganda',
    'how-thread-lifting-can-restore-youthful-appearance-without-surgery',
    'acne-scars-treatment-options-that-really-work',
    'how-much-is-breast-lifting-surgery-in-uganda',
    'can-botox-get-rid-of-double-chin',
    'is-a-hydrafacial-worth-it',
    'what-does-chemical-peel-do',
    'how-often-should-you-get-a-chemical-peel',
    'how-to-choose-the-right-treatment-for-acne-scars',
    'daily-skincare-routine-what-every-client-should-know'
];

foreach ($blogSlugs as $slug) {
    $url = $baseUrl . '/blog/' . $slug;
    $xml .= '  <url>' . "\n";
    $xml .= '    <loc>' . htmlspecialchars($url) . '</loc>' . "\n";
    $xml .= '    <lastmod>' . $today . '</lastmod>' . "\n";
    $xml .= '    <changefreq>weekly</changefreq>' . "\n";
    $xml .= '    <priority>0.8</priority>' . "\n";
    $xml .= '  </url>' . "\n";
}

$xml .= '</urlset>' . "\n";

file_put_contents($dir . '/sitemap.xml', $xml);
echo "Sitemap generated successfully in root sitemap.xml (" . (count($pages) + count($blogSlugs)) . " pages).\n";
