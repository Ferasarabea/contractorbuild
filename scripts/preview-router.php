<?php
/**
 * Zero-dependency visual preview for the custom theme.
 *
 * This is intentionally not a WordPress replacement. It lets contributors see
 * the committed homepage when WordPress, MySQL, or Docker are unavailable.
 */

declare(strict_types=1);

$root  = dirname(__DIR__);
$theme = $root . '/wp-content/themes/contractor-build';
$path  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
define('ABSPATH', $root . '/');

$assets = array(
	'/wp-content/themes/contractor-build/style.css'          => $theme . '/style.css',
	'/wp-content/themes/contractor-build/assets/js/site.js' => $theme . '/assets/js/site.js',
	'/wp-sitemap.xml'                                       => $root . '/wp-sitemap.xml',
);

if (isset($assets[$path])) {
	$extension = pathinfo($assets[$path], PATHINFO_EXTENSION);
	$content_types = array( 'css' => 'text/css; charset=utf-8', 'js' => 'application/javascript; charset=utf-8', 'xml' => 'application/xml; charset=utf-8' );
	header('Content-Type: ' . ($content_types[$extension] ?? 'application/octet-stream'));
	header('Cache-Control: no-store');
	readfile($assets[$path]);
	exit;
}

function esc_url(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function esc_html(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function esc_html_e(string $value, string $domain = ''): void { echo esc_html($value); }
function home_url(string $path = '/'): string { return $path; }
function language_attributes(): void { echo 'lang="en-US"'; }
function body_class(): void { echo 'class="home page-template-default"'; }
function wp_body_open(): void {}
function wp_footer(): void {}
function bloginfo(string $field): void { echo 'charset' === $field ? 'UTF-8' : 'Contractor Build'; }
function wp_nav_menu(array $args = array()): void { cb_fallback_menu(); }
function add_action(string $hook, callable|string $callback, int $priority = 10, int $accepted_args = 1): void {}
function get_header(): void { require dirname(__DIR__) . '/wp-content/themes/contractor-build/header.php'; }
function get_footer(): void { require dirname(__DIR__) . '/wp-content/themes/contractor-build/footer.php'; }
function wp_head(): void {
	global $preview_title, $preview_meta;
	$title = $preview_title ?? 'Contractor Build — Everything Contractors Need to Grow';
	$meta = $preview_meta ?? 'Websites, SEO, advertising, tracking, and growth systems built for contractors.';
	echo '<title>' . esc_html($title) . '</title>';
	echo '<meta name="description" content="' . esc_html($meta) . '">';
	echo '<meta name="robots" content="index,follow">';
	echo '<script type="application/ld+json">' . json_encode(array('@context' => 'https://schema.org', '@graph' => array(array('@type' => 'Organization', 'name' => 'Contractor Build', 'url' => '/'), array('@type' => 'WebPage', 'name' => $title, 'description' => $meta, 'url' => parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'))), JSON_UNESCAPED_SLASHES) . '</script>';
	echo '<link rel="stylesheet" href="/wp-content/themes/contractor-build/style.css">';
	echo '<script defer src="/wp-content/themes/contractor-build/assets/js/site.js"></script>';
}
function cb_fallback_menu(): void {
	$items = array('/' => 'Home', '/services/' => 'Services', '/industries/' => 'Industries', '/results/' => 'Results', '/about/' => 'About', '/resources/' => 'Resources', '/contact/' => 'Contact');
	echo '<ul>';
	foreach ($items as $url => $label) {
		echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
	}
	echo '</ul>';
}

require_once $root . '/wp-content/plugins/contractor-build-growth/includes/content-library.php';
require_once $root . '/wp-content/plugins/contractor-build-growth/includes/setup.php';

function cb_preview_audit_form(): string {
	return '<form class="lead-form" action="https://formspree.io/f/xoevbrbv" method="POST"><input type="hidden" name="subject" value="New Contractor Build marketing audit request"><div><label>Name *</label><input name="name" required autocomplete="name"></div><div><label>Company *</label><input name="company" required autocomplete="organization"></div><div><label>Email *</label><input name="email" type="email" required autocomplete="email"></div><div><label>Phone *</label><input name="phone" type="tel" required autocomplete="tel"></div><div><label>Website</label><input name="website" type="url"></div><div><label>Primary service *</label><input name="primary_service" required></div><div><label>Service area *</label><input name="service_area" required></div><div><label>Monthly marketing budget</label><select name="budget"><option value="">Select a range</option><option>Under $2,500</option><option>$2,500–$5,000</option><option>$5,000–$10,000</option><option>$10,000+</option></select></div><div class="field--full"><label>Biggest growth challenge *</label><textarea name="problem" rows="5" required></textarea></div><p class="consent">By submitting, you agree that Contractor Build may contact you about this request by phone or email. Your request will be sent to our team for review.</p><div><button class="btn btn--dark" type="submit">Get my free audit</button></div></form>';
}

function cb_preview_content(string $content): string {
	$trial_form = str_replace(array('New Contractor Build marketing audit request', 'Get my free audit', 'Biggest growth challenge *'), array('New Contractor Build 30-day Google Ads management trial request', 'Request my 30-day trial', 'What would you like to improve with Google Ads? *'), cb_preview_audit_form());
	$content = str_replace('[contractor_build_trial_form]', $trial_form, $content);
	$content = str_replace('[contractor_build_audit_form]', cb_preview_audit_form(), $content);
	$content = str_replace('[contractor_build_contact_details]', '<div class="card"><p>Phone, email, address, and social profiles appear here only after an administrator configures them.</p></div>', $content);
	$content = str_replace('[contractor_build_case_studies]', '<div class="card"><h3>No verified case studies are published yet.</h3><p>The template is ready; unverified metrics and client claims remain unpublished.</p></div>', $content);
	return $content;
}

function cb_preview_page(array $data, string $eyebrow = 'Contractor Build'): void {
	global $preview_title, $preview_meta;
	$markets = array(
		'locksmith-content-for-property-managers' => '<a href="/toledo-contractor-marketing/">Toledo</a>',
		'industries/moving-company-marketing' => '<a href="/boston-contractor-marketing/">Boston</a>',
		'roofing-project-page-template' => '<a href="/chattanooga-contractor-marketing/">Chattanooga</a> · <a href="/atlanta-contractor-marketing/">Atlanta</a> · <a href="/pensacola-contractor-marketing/">Pensacola</a>',
		'industries/roofing-marketing' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/phoenix-contractor-marketing/">Phoenix</a> · <a href="/chattanooga-contractor-marketing/">Chattanooga</a> · <a href="/pensacola-contractor-marketing/">Pensacola</a>',
		'industries/hvac-marketing' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/phoenix-contractor-marketing/">Phoenix</a>',
		'industries/plumber-marketing' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/chicago-contractor-marketing/">Chicago</a>',
		'industries/locksmith-marketing' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/toledo-contractor-marketing/">Toledo</a>',
		'industries/general-contractor-marketing' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a>',
		'services/google-ads' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/phoenix-contractor-marketing/">Phoenix</a> · <a href="/spokane-contractor-marketing/">Spokane</a> · <a href="/atlanta-contractor-marketing/">Atlanta</a> · <a href="/chicago-contractor-marketing/">Chicago</a>',
		'services/local-services-ads' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/phoenix-contractor-marketing/">Phoenix</a> · <a href="/pensacola-contractor-marketing/">Pensacola</a>',
		'services/google-business-profile' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/phoenix-contractor-marketing/">Phoenix</a>',
		'services/contractor-seo' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth contractor marketing</a> · <a href="/houston-contractor-marketing/">contractor SEO in Houston</a> · <a href="/phoenix-contractor-marketing/">contractor SEO in Phoenix</a> · <a href="/portland-contractor-marketing/">Portland</a>',
		'services/local-seo' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/phoenix-contractor-marketing/">Phoenix</a> · <a href="/chattanooga-contractor-marketing/">Chattanooga</a>',
		'services/contractor-websites' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/phoenix-contractor-marketing/">Phoenix</a> · <a href="/denver-contractor-marketing/">Denver</a> · <a href="/lancaster-contractor-marketing/">Lancaster</a> · <a href="/augusta-contractor-marketing/">Augusta</a>',
		'services/reputation-management' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/phoenix-contractor-marketing/">Phoenix</a>',
		'services/analytics-tracking' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/phoenix-contractor-marketing/">Phoenix</a> · <a href="/boston-contractor-marketing/">Boston</a> · <a href="/toledo-contractor-marketing/">Toledo</a> · <a href="/detroit-contractor-marketing/">Detroit</a>',
		'service-area-pages-for-contractors' => '<a href="/dallas-fort-worth-contractor-marketing/">Dallas–Fort Worth</a> · <a href="/augusta-contractor-marketing/">Augusta</a>',
		'industries/restoration-marketing' => '<a href="/houston-contractor-marketing/">Houston</a> · <a href="/atlanta-contractor-marketing/">Atlanta</a> · <a href="/detroit-contractor-marketing/">Detroit</a>',
		'industries/remodeling-marketing' => '<a href="/houston-contractor-marketing/">Houston</a> · <a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/denver-contractor-marketing/">Denver</a> · <a href="/lancaster-contractor-marketing/">Lancaster</a> · <a href="/portland-contractor-marketing/">Portland</a>',
		'how-to-get-general-contractor-leads' => '<a href="/houston-contractor-marketing/">Houston</a> · <a href="/denver-contractor-marketing/">Denver</a> · <a href="/lancaster-contractor-marketing/">Lancaster</a> · <a href="/portland-contractor-marketing/">Portland</a>',
		'industries/concrete-marketing' => '<a href="/wichita-contractor-marketing/">Wichita</a>',
		'cost-per-booked-job-for-contractors' => '<a href="/wichita-contractor-marketing/">Wichita</a> · <a href="/spokane-contractor-marketing/">Spokane</a> · <a href="/boston-contractor-marketing/">Boston</a> · <a href="/chicago-contractor-marketing/">Chicago</a> · <a href="/detroit-contractor-marketing/">Detroit</a>',
		'industries/pool-company-marketing' => '<a href="/phoenix-contractor-marketing/">Phoenix</a>',
		'industries/landscaping-marketing' => '<a href="/phoenix-contractor-marketing/">Phoenix</a> · <a href="/spokane-contractor-marketing/">Spokane</a> · <a href="/augusta-contractor-marketing/">Augusta</a>',
		'industries/solar-contractor-marketing' => '<a href="/phoenix-contractor-marketing/">Phoenix</a>',
		'industries/pest-control-marketing' => '<a href="/phoenix-contractor-marketing/">Phoenix</a>',
		'contractor-landing-page-launch-checklist' => '<a href="/phoenix-contractor-marketing/">Phoenix</a>',
	);
	$route = trim($GLOBALS['normalized'], '/');
	if (isset($markets[$route])) { $data['content'] .= '<h2>Local campaign examples</h2><p>See how contractors can apply this strategy in ' . $markets[$route] . '.</p><p><a href="/contractor-marketing-by-city/">Browse all markets</a></p>'; }
	$preview_title = $data['seo_title'];
	$preview_meta = $data['meta'];
	get_header();
	echo '<header class="page-hero"><div class="container"><nav class="breadcrumbs"><a href="/">Home</a> / <span>' . esc_html($data['title']) . '</span></nav><p class="eyebrow">' . esc_html($eyebrow) . '</p><h1>' . esc_html($data['title']) . '</h1><p class="lede">' . esc_html($data['excerpt'] ?? $data['tagline']) . '</p></div></header>';
	echo '<section class="section"><div class="container content-layout"><article class="entry-content">' . cb_preview_content($data['content']) . '</article><aside><div class="sidebar-cta"><p class="eyebrow">Free strategy review</p><h3>Find your next growth opportunity.</h3><p>Review the website, visibility, campaigns, tracking, and follow-up.</p><a class="btn btn--dark" href="/free-marketing-audit/">Request an audit</a></div></aside></div></section>';
	get_footer();
}

function cb_preview_archive(string $type, array $items): void {
	global $preview_title, $preview_meta;
	$is_service = 'service' === $type;
	$preview_title = ($is_service ? 'Contractor Marketing Services' : 'Industries We Serve') . ' | Contractor Build';
	$preview_meta = $is_service ? 'Compare contractor marketing services for local search, websites, Google Ads and call tracking. Find the right starting point for your trade and budget.' : 'Explore contractor marketing strategies shaped around the customer journey and economics of each trade.';
	$title = $is_service ? 'Contractor Marketing Services' : 'Industries We Help Grow';
	$intro = $is_service ? 'Choose a starting point based on where you lose work. Do customers find you, reach the right person and get an estimate?' : 'Useful strategies shaped around each trade’s urgency, sales cycle, seasonality, service area, and capacity.';
	get_header();
	echo '<header class="page-hero"><div class="container"><nav class="breadcrumbs"><a href="/">Home</a> / <span>' . esc_html($title) . '</span></nav><p class="eyebrow">Explore</p><h1>' . esc_html($title) . '</h1><p class="lede">' . esc_html($intro) . '</p></div></header>';
	if ( $is_service ) {
		echo '<section class="container entry-content"><h2>Which service should I start with?</h2><ul>';
		echo '<li><strong>Few nearby searches reach you.</strong> Compare <a href="/services/local-seo/">local SEO</a> with <a href="/services/google-ads/">Google Ads</a> for the jobs you can take now.</li>';
		echo '<li><strong>Visitors leave before making contact.</strong> Review your <a href="/services/conversion-optimization/">website conversion rate</a> before paying for more traffic.</li>';
		echo '<li><strong>Calls come in but few jobs get booked.</strong> Match <a href="/services/call-tracking/">call records</a> to estimates and <a href="/services/crm-integration/">CRM follow-up</a>.</li></ul></section>';
	}
	echo '<section class="section"><div class="container archive-grid">';
	foreach ($items as $slug => $item) { $url = '/' . ($is_service ? 'services' : 'industries') . '/' . $slug . '/'; echo '<a class="archive-card" href="' . esc_url($url) . '"><h2>' . esc_html($item['title']) . '</h2><p>' . esc_html($item['tagline']) . '</p><span class="card-link">Explore →</span></a>'; }
	echo '</div></section>';
	get_footer();
}

$normalized = '/' . trim($path, '/') . '/';
if ('//' === $normalized || '/index.php/' === $normalized) { require $theme . '/front-page.php'; exit; }
$services = cbg_service_library();
$industries = cbg_industry_library();
$core = cbg_core_page_library();
if ('/services/' === $normalized) { cb_preview_archive('service', $services); exit; }
if ('/industries/' === $normalized) { cb_preview_archive('industry', $industries); exit; }
if (preg_match('#^/services/([^/]+)/$#', $normalized, $match) && isset($services[$match[1]])) { $data = $services[$match[1]]; $data['excerpt'] = $data['tagline']; $data['content'] = cbg_render_service_content($data); cb_preview_page($data, 'Growth service'); exit; }
if (preg_match('#^/industries/([^/]+)/$#', $normalized, $match) && isset($industries[$match[1]])) { $data = $industries[$match[1]]; $data['excerpt'] = $data['tagline']; $data['content'] = cbg_render_industry_content($data); cb_preview_page($data, 'Industry strategy'); exit; }
$slug = trim($normalized, '/');
if (isset($core[$slug])) { cb_preview_page($core[$slug]); exit; }
http_response_code(404);
$preview_title = 'Page Not Found | Contractor Build';
$preview_meta = 'The requested page could not be found.';
get_header();
echo '<section class="page-hero"><div class="container"><p class="eyebrow">404</p><h1>Page not found.</h1><a class="btn" href="/">Return home</a></div></section>';
get_footer();
