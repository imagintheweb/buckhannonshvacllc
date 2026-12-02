<?php
/* Template for /services/{slug}/. The calling file sets $slug before requiring this. */
require_once __DIR__ . '/layout.php';

$svc = $services[$slug] ?? null;
if ($svc === null) {
	http_response_code(404);
	exit('Not found');
}

$url = SITE_URL . "/services/$slug/";

$serviceSchema = [
	'@context'    => 'https://schema.org',
	'@type'       => 'Service',
	'name'        => $svc['name'],
	'serviceType' => $svc['short'],
	'url'         => $url,
	'description' => $svc['desc'],
	'provider'    => [
		'@type'     => 'HVACBusiness',
		'@id'       => SITE_URL . '/#business',
		'name'      => $site['name'],
		'telephone' => '+1-971-610-5899',
		'url'       => SITE_URL . '/',
	],
	'areaServed'  => array_map(fn($c) => [ '@type' => 'AdministrativeArea', 'name' => "$c, OR" ], array_keys($areas)),
];

$breadcrumbs = [
	'@context'        => 'https://schema.org',
	'@type'           => 'BreadcrumbList',
	'itemListElement' => [
		[ '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/' ],
		[ '@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => SITE_URL . '/#services' ],
		[ '@type' => 'ListItem', 'position' => 3, 'name' => $svc['name'], 'item' => $url ],
	],
];

pageHead([
	'title'  => $svc['title'] . ' | Buckhannon’s HVAC',
	'desc'   => $svc['desc'],
	'path'   => "/services/$slug/",
	'schema' => [ $serviceSchema, $breadcrumbs ],
]);

$photoIds = $svc['photos'];
$heroId   = $photoIds[0] ?? null;
?>

<main id="top">
<section class="hero band svc-hero<?= $heroId ? '' : ' no-photo' ?>">
  <div class="wrap">
    <div>
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <a href="/#services">Services</a> <span>/</span> <span aria-current="page"><?= e($svc['short']) ?></span></nav>
      <h1><?= e($svc['name']) ?> in Hillsboro &amp; the Portland metro</h1>
      <p><?= e($svc['intro']) ?></p>
      <div class="cta">
        <a class="btn btn-fire" href="tel:<?= $site['phone_e164'] ?>"><svg width="18" height="18"><use href="#i-phone"/></svg>Call <?= e($site['phone']) ?></a>
        <a class="btn btn-line" href="/#contact">Request a free quote</a>
      </div>
    </div>
<?php if ($heroId): ?>
    <div class="svc-photo"><img src="/img/work/<?= $heroId ?>.jpg" alt="<?= e(photoAlt($heroId)) ?>" width="480" height="640" fetchpriority="high"></div>
<?php endif; ?>
  </div>
</section>

<?php sosStrip(); ?>

<section class="band">
  <div class="wrap svc-body">
    <div>
      <h2>What we do</h2>
      <ul class="checks">
<?php foreach ($svc['bullets'] as $b): ?>
        <li><svg width="22" height="22"><use href="#i-check"/></svg><?= e($b) ?></li>
<?php endforeach; ?>
      </ul>
<?php foreach ($svc['body'] as $para): ?>
      <p><?= e($para) ?></p>
<?php endforeach; ?>
    </div>
    <aside class="why">
      <h2>Why Buckhannon’s</h2>
      <ul class="checks">
        <li><svg width="22" height="22"><use href="#i-check"/></svg>Family-owned, 35+ years in the trade</li>
        <li><svg width="22" height="22"><use href="#i-check"/></svg>Licensed, bonded &amp; insured · CCB# <?= $site['ccb'] ?></li>
        <li><svg width="22" height="22"><use href="#i-check"/></svg>LHR and CHR HVAC licenses</li>
        <li><svg width="22" height="22"><use href="#i-check"/></svg>24/7 emergency service, December–February</li>
        <li><svg width="22" height="22"><use href="#i-check"/></svg>Authorized Generac dealer</li>
        <li><svg width="22" height="22"><use href="#i-check"/></svg>Honest advice and clear timelines</li>
      </ul>
      <a class="btn btn-fire" href="tel:<?= $site['phone_e164'] ?>"><svg width="18" height="18"><use href="#i-phone"/></svg><?= e($site['phone']) ?></a>
    </aside>
  </div>
</section>

<?php if (count($photoIds) > 1): ?>
<section class="band work">
  <div class="wrap">
    <h2>Recent projects</h2>
    <div class="grid">
<?php foreach ($photoIds as $id): ?>
      <div class="tilt"><img src="/img/work/<?= $id ?>.jpg" alt="<?= e(photoAlt($id)) ?>" width="480" height="640" loading="lazy"></div>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="band hours">
  <div class="wrap">
    <div class="area">
      <h2>Where we work</h2>
      <p>We serve homes and businesses throughout five counties:</p>
      <div class="counties">
<?php foreach ($areas as $county => $cities): ?>
        <div><h3><?= e($county) ?></h3><p><?= e(implode(', ', $cities)) ?></p></div>
<?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="band">
  <div class="wrap">
    <h2>Other services</h2>
    <div class="svc">
<?php foreach ($services as $otherSlug => $other): ?>
<?php if ($otherSlug === $slug) continue; ?>
      <a class="card" href="/services/<?= $otherSlug ?>/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $other['icon'] ?></svg><h3><?= e($other['name']) ?></h3><span class="more">Learn more →</span></a>
<?php endforeach; ?>
    </div>
  </div>
</section>
</main>

<?php pageFoot();
