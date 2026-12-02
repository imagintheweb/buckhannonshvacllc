<?php
require __DIR__ . '/../inc/layout.php';

pageHead([
	'title' => 'Privacy Policy | Buckhannon’s HVAC',
	'desc'  => 'How Buckhannon’s HVAC LLC collects, uses and protects the information you share through our website.',
	'path'  => '/privacy/',
]);
?>

<main id="top">
<section class="band legal">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span>/</span> <span aria-current="page">Privacy policy</span></nav>
    <h1>Privacy policy</h1>
    <p class="note">Last updated December 2, 2026</p>

    <p><?= e($site['legal_name']) ?> (“we”, “us”) runs this website. This policy explains what information we collect through it and what we do with it.</p>

    <h2>Information we collect</h2>
    <p>When you send a service request through our contact form, we collect the details you enter: your name, phone number, email address (if you give one), the service you need and any message you write.</p>
    <p>Like most websites, our web host and our network provider (Cloudflare) automatically record basic technical information when you visit, such as your IP address, browser type and the pages you view. We use this only to keep the site running and secure.</p>
    <p>We do not use advertising trackers, and we don’t sell or rent your information to anyone.</p>

    <h2>How we use it</h2>
    <ul>
      <li>To respond to your request, schedule service and give you a quote</li>
      <li>To contact you about work we are doing or have done for you</li>
      <li>To keep records required to run our business</li>
    </ul>

    <h2>Who we share it with</h2>
    <p>We share your information only with the service providers we need to run this website and receive your requests, such as our web host and email provider, or when the law requires it.</p>

    <h2>How long we keep it</h2>
    <p>We keep service requests and customer records for as long as we need them to serve you and to meet our legal and accounting obligations.</p>

    <h2>Your choices</h2>
    <p>You can ask us to show you, correct or delete the information you sent us. Contact us using the details below and we’ll take care of it.</p>

    <h2>Links to other sites</h2>
    <p>Our site links to Facebook and Yelp. Those sites have their own privacy policies, which apply when you visit them.</p>

    <h2>Contact us</h2>
    <p><?= e($site['legal_name']) ?><br>
      <?= e($site['city']) ?>, Oregon<br>
      Phone: <a href="tel:<?= $site['phone_e164'] ?>"><?= e($site['phone']) ?></a><br>
      Email: <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p>
  </div>
</section>
</main>

<?php pageFoot();
