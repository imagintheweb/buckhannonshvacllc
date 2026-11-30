<?php
require_once __DIR__ . '/site.php';

/* Google structured data for the business itself. */
function businessSchema(): array {
	global $site, $services, $areas;

	$areaServed = [];
	foreach ($areas as $county => $cities) {
		$areaServed[] = [ '@type' => 'AdministrativeArea', 'name' => "$county, OR" ];
	}
	foreach (cityList() as $city) {
		$areaServed[] = [ '@type' => 'City', 'name' => "$city, OR" ];
	}

	$offers = [];
	foreach ($services as $slug => $svc) {
		$offers[] = [
			'@type'       => 'Offer',
			'itemOffered' => [
				'@type' => 'Service',
				'name'  => $svc['name'],
				'url'   => SITE_URL . "/services/$slug/",
			],
		];
	}

	return [
		'@context'                  => 'https://schema.org',
		'@type'                     => 'HVACBusiness',
		'@id'                       => SITE_URL . '/#business',
		'name'                      => $site['name'],
		'legalName'                 => $site['legal_name'],
		'url'                       => SITE_URL . '/',
		'logo'                      => SITE_URL . '/img/icon-512.png',
		'image'                     => SITE_URL . '/img/og.jpg',
		'telephone'                 => '+1-503-747-6585',
		'email'                     => $site['email'],
		'sameAs'                    => [ $site['facebook'], $site['yelp'] ],
		'address'                   => [
			'@type'           => 'PostalAddress',
			'addressLocality' => $site['city'],
			'addressRegion'   => $site['state'],
			'addressCountry'  => 'US',
		],
		'openingHoursSpecification' => [
			[
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ],
				'opens'     => '08:00',
				'closes'    => '17:00',
			],
		],
		'contactPoint'              => [
			'@type'          => 'ContactPoint',
			'contactType'    => 'emergency',
			'telephone'      => '+1-503-747-6585',
			'hoursAvailable' => [
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ],
				'opens'     => '00:00',
				'closes'    => '23:59',
			],
		],
		'areaServed'                => $areaServed,
		'hasOfferCatalog'           => [
			'@type'           => 'OfferCatalog',
			'name'            => 'HVAC services',
			'itemListElement' => $offers,
		],
	];
}

/* Opens the page: <head>, icon sprite and header.
   $page keys: title, desc, path ('/' or '/services/x/'), schema (list of JSON-LD arrays, optional). */
function pageHead(array $page): void {
	global $site;
	$canonical = SITE_URL . $page['path'];
	$ogImage   = SITE_URL . '/img/og.jpg';
	$schema    = $page['schema'] ?? [];
	$json      = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT;
	?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['desc']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/img/favicon-32.png">
<link rel="apple-touch-icon" href="/img/apple-touch-icon.png">
<meta name="theme-color" content="#0E4C5C">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($site['name']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($page['og_title'] ?? $page['title']) ?>">
<meta property="og:description" content="<?= e($page['desc']) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<?php foreach ($schema as $data): ?>
<script type="application/ld+json">
<?= json_encode($data, $json) ?>

</script>
<?php endforeach; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('/css/style.css') ?>">
<script src="<?= asset('/js/main.js') ?>" defer></script>
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-phone" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2Z"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></g></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></g></symbol>
  <symbol id="i-fb" viewBox="0 0 24 24"><path fill="currentColor" d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.5 1.6-1.5h1.7V4.4c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2v2.3H7.6V14h2.7v8h3.2Z"/></symbol>
  <symbol id="i-star" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="m12 2.8 2.8 5.8 6.4.9-4.6 4.5 1.1 6.3L12 17.3l-5.7 3 1.1-6.3-4.6-4.5 6.4-.9L12 2.8Z"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></g></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5"/></symbol>
</svg>

<header>
  <div class="bar">
    <a class="logo" href="/" aria-label="<?= e($site['name']) ?> home"><img src="/logo-black.png" alt="" width="578" height="549"><span>Buckhannon’s<small>HVAC</small></span></a>
    <nav aria-label="Main">
      <a href="/#services">Services</a><a href="/#work">Our work</a><a href="/#about">About</a><a href="/#reviews">Reviews</a><a href="/#contact">Contact</a>
    </nav>
    <a class="btn btn-fire" href="tel:<?= $site['phone_e164'] ?>"><svg width="18" height="18"><use href="#i-phone"/></svg><span><?= e($site['phone']) ?></span></a>
  </div>
</header>
<?php
}

/* Red 24/7 emergency strip. */
function sosStrip(): void {
	global $site;
	?>
<div class="sos" role="note">
  <div class="wrap">
    <strong><span class="pulse" aria-hidden="true"></span>No heat? No AC? We answer 24 hours a day, 7 days a week.</strong>
    <a class="btn" href="tel:<?= $site['phone_e164'] ?>">Emergency line <?= e($site['phone']) ?></a>
  </div>
</div>
<?php
}

/* Closes the page: footer with service links. */
function pageFoot(): void {
	global $site, $services;
	?>
<footer>
  <div class="wrap">
    <div class="foot-brand">
      <a class="logo" href="/" aria-label="<?= e($site['name']) ?>"><img src="/logo-white.png" alt="" width="578" height="549"><span>Buckhannon’s<small>HVAC</small></span></a>
      <p><?= e($site['legal_name']) ?> · <?= e($site['city']) ?>, <?= $site['state'] ?><br><a href="tel:<?= $site['phone_e164'] ?>"><?= e($site['phone']) ?></a> · Oregon CCB# <?= $site['ccb'] ?></p>
      <span class="foot-soc">
        <a href="<?= e($site['facebook']) ?>" target="_blank" rel="noopener" aria-label="<?= e($site['name']) ?> on Facebook"><svg width="20" height="20"><use href="#i-fb"/></svg></a>
        <a href="<?= e($site['yelp']) ?>" target="_blank" rel="noopener" aria-label="<?= e($site['name']) ?> reviews on Yelp"><svg width="20" height="20"><use href="#i-star"/></svg></a>
      </span>
    </div>
    <nav class="foot-links" aria-label="Services">
      <b>Services</b>
<?php foreach ($services as $slug => $svc): ?>
      <a href="/services/<?= $slug ?>/"><?= e($svc['short']) ?></a>
<?php endforeach; ?>
    </nav>
    <p class="foot-copy">© <?= date('Y') ?> <?= e($site['legal_name']) ?></p>
  </div>
</footer>

</body>
</html>
<?php
}
