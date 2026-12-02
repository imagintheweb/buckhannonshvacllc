<?php
require __DIR__ . '/inc/layout.php';

pageHead([
	'title'  => 'Hillsboro HVAC & Generac Generators | Buckhannon’s HVAC',
	'desc'   => 'Family-owned heating, cooling and Generac generator installs in Hillsboro, Portland, Beaverton and McMinnville. 24/7 winter emergency service. Call (971) 610-5899.',
	'path'   => '/',
	'schema' => [ businessSchema() ],
]);
?>

<main id="top">
<section class="hero band">
  <div class="wrap">
    <div>
      <h1>Heating &amp; cooling done right in Hillsboro</h1>
      <p>Family-owned HVAC with 35+ years of hands-on experience. Furnaces, AC, heat pumps, Mitsubishi ductless, Generac generators and custom sheet metal for homes and light commercial from Hillsboro and Portland to St. Helens and McMinnville.</p>
      <div class="tags">
        <span>Licensed, bonded &amp; insured</span>
        <span>CCB# <?= $site['ccb'] ?></span>
        <span>24/7 emergency service Dec–Feb</span>
        <span>Authorized Generac dealer</span>
      </div>
      <div class="cta">
        <a class="btn btn-fire" href="tel:<?= $site['phone_e164'] ?>"><svg width="18" height="18"><use href="#i-phone"/></svg>Call <?= e($site['phone']) ?></a>
        <a class="btn btn-line" href="#contact">Request service</a>
      </div>
    </div>
    <div>
      <div class="showcase" id="showcase" aria-label="Recent project photos">
        <div class="shot" id="shot">
<?php foreach ($heroPhotos as $i => $id): ?>
          <img src="<?= photoSrc($id) ?>" alt="<?= e(photoAlt($id)) ?>" width="480" height="640"<?= $i ? ' loading="lazy"' : ' class="on" fetchpriority="high"' ?>>
<?php endforeach; ?>
        </div>
        <div class="badge"><b>35+</b><span>years in<br>the trade</span></div>
        <div class="thumbs" id="thumbs">
<?php foreach ($heroPhotos as $i => $id): ?>
          <button type="button" aria-label="Show photo <?= $i + 1 ?>"<?= $i ? '' : ' aria-current="true"' ?>><img src="<?= photoSrc($id, true) ?>" alt="<?= e(photoAlt($id)) ?>" width="400" height="533"></button>
<?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php sosStrip(); ?>

<section class="band" id="services">
  <div class="wrap">
    <h2>Services</h2>
    <p>Residential and light commercial HVAC — installation, repair, maintenance and fabrication, all from one crew.</p>
    <div class="svc">
<?php foreach ($services as $slug => $svc): ?>
      <a class="card" href="/services/<?= $slug ?>/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $svc['icon'] ?></svg><h3><?= e($svc['name']) ?></h3><p><?= e($svc['card']) ?></p><span class="more">Learn more →</span></a>
<?php endforeach; ?>
    </div>
    <div class="brands"><span>Equipment we install &amp; service:</span><b>Ruud</b><b>Mitsubishi</b><b>Generac</b></div>
  </div>
</section>

<section class="band work" id="work">
  <div class="wrap">
    <h2>Our work</h2>
    <p>Recent installs and fabrication from around Washington, Multnomah, Clackamas, Columbia and Yamhill counties. Move your cursor over a photo.</p>
    <div class="grid" id="grid">
<?php foreach ($workPhotos as $id): ?>
      <div class="tilt"><img src="<?= photoSrc($id) ?>" alt="<?= e(photoAlt($id)) ?>" width="480" height="640" loading="lazy"></div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="band about" id="about">
  <div class="wrap">
    <div class="stack3d">
      <img src="<?= photoSrc('4773') ?>" alt="<?= e(photoAlt('4773')) ?>" width="480" height="640" loading="lazy">
      <img src="<?= photoSrc('4717') ?>" alt="<?= e(photoAlt('4717')) ?>" width="480" height="640" loading="lazy">
      <img src="<?= photoSrc('4759') ?>" alt="<?= e(photoAlt('4759')) ?>" width="480" height="640" loading="lazy">
    </div>
    <div>
      <h2>Family-owned, Oregon-proud</h2>
      <p>Buckhannon’s HVAC LLC is a family business built on more than three decades in the trade. We've been serving Oregon homeowners and businesses since 2018, and we treat every system like it's in our own house.</p>
      <div class="stats">
        <div><b>35+</b><span>years of experience</span></div>
        <div><b>2018</b><span>serving Oregon since</span></div>
        <div><b>24/7</b><span>winter emergency service</span></div>
      </div>
      <p class="line"><svg><use href="#i-shield"/></svg><span>Buckhannon’s HVAC LLC · Licensed, bonded and insured · Oregon CCB# <?= $site['ccb'] ?> · LHR and CHR HVAC licenses</span></p>
    </div>
  </div>
  <div class="wrap mv">
    <article>
      <h3>Our mission</h3>
      <p>At Buckhannon’s HVAC LLC, our mission is to provide reliable, high-quality heating and cooling solutions that keep our customers comfortable year-round. We are committed to delivering honest service, expert workmanship, and dependable results on every project. By using trusted equipment, factory-approved parts, and proven installation practices, we strive to ensure long-lasting performance and customer satisfaction in every home and business we serve.</p>
    </article>
    <article>
      <h3>Our vision</h3>
      <p>Our vision is to be a trusted and respected HVAC provider throughout the Portland metro area, known for our experience, integrity, and consistent quality. We aim to build lasting relationships with our customers by delivering dependable service and solutions they can rely on for years to come. As we continue to grow, we remain focused on maintaining the values of a family-owned business while setting a high standard for professionalism in the HVAC industry.</p>
    </article>
  </div>
</section>

<section class="band reviews" id="reviews">
  <div class="wrap">
    <div class="rv-intro">
      <h2>What customers say</h2>
      <div class="stars" aria-hidden="true">★★★★★</div>
      <p>Five-star reviews from homeowners and businesses we’ve worked with.</p>
      <a class="btn btn-soc" href="<?= e($site['yelp']) ?>" target="_blank" rel="noopener"><svg width="18" height="18"><use href="#i-star"/></svg>See us on Yelp</a>
    </div>
    <div class="rv" id="rv" aria-roledescription="carousel" aria-label="Customer reviews">
      <div class="rv-track">
<?php foreach ($reviews as $i => $text): ?>
        <figure class="rv-item<?= $i ? '' : ' on' ?>" aria-roledescription="slide" aria-label="Review <?= $i + 1 ?> of <?= count($reviews) ?>"<?= $i ? ' aria-hidden="true"' : '' ?>>
          <blockquote><?= e($text) ?></blockquote>
        </figure>
<?php endforeach; ?>
      </div>
      <div class="rv-nav">
        <button type="button" class="rv-btn" data-dir="-1" aria-label="Previous review">←</button>
        <span class="rv-count" aria-live="polite"><b id="rv-cur">1</b> / <?= count($reviews) ?></span>
        <button type="button" class="rv-btn" data-dir="1" aria-label="Next review">→</button>
      </div>
    </div>
  </div>
</section>

<section class="band hours" id="hours">
  <div class="wrap">
    <div class="panel">
      <h2>Office hours</h2>
      <table id="hrs">
        <tr data-d="1"><td>Monday</td><td>8:00 AM – 5:00 PM</td></tr>
        <tr data-d="2"><td>Tuesday</td><td>8:00 AM – 5:00 PM</td></tr>
        <tr data-d="3"><td>Wednesday</td><td>8:00 AM – 5:00 PM</td></tr>
        <tr data-d="4"><td>Thursday</td><td>8:00 AM – 5:00 PM</td></tr>
        <tr data-d="5"><td>Friday</td><td>8:00 AM – 5:00 PM</td></tr>
        <tr data-d="6"><td>Saturday</td><td>Closed</td></tr>
        <tr data-d="0"><td>Sunday</td><td>Closed</td></tr>
      </table>
    </div>
    <div class="panel hot">
      <h2>Winter emergency service</h2>
      <div class="big">24/7</div>
      <p>December through February, including nights, weekends and holidays. If your heat goes out, call and we'll get a tech out. The rest of the year, call during office hours.</p>
      <a class="btn" style="background:#fff;color:var(--flame)" href="tel:<?= $site['phone_e164'] ?>"><svg width="18" height="18"><use href="#i-phone"/></svg><?= e($site['phone']) ?></a>
    </div>
    <div class="area">
      <h2>Service area</h2>
      <div class="counties">
<?php foreach ($areas as $county => $cities): ?>
        <div><h3><?= e($county) ?></h3><p><?= e(implode(', ', $cities)) ?></p></div>
<?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="band contact" id="contact">
  <div class="wrap">
    <div>
      <h2>Get in touch</h2>
      <p>Call for the fastest response, or send a request for a free quote and we'll get back to you during office hours.</p>
      <div class="line"><svg><use href="#i-phone"/></svg><div><a href="tel:<?= $site['phone_e164'] ?>"><?= e($site['phone']) ?></a><br><span class="note">Office line · 24/7 emergency line December–February</span></div></div>
      <div class="line"><svg><use href="#i-mail"/></svg><div><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></div></div>
      <div class="line"><svg><use href="#i-pin"/></svg><div>Hillsboro, Oregon<br><span class="note">Serving Washington, Multnomah, Clackamas, Columbia &amp; Yamhill counties</span></div></div>
      <div class="social">
        <span class="note">Find us online</span>
        <a class="btn btn-soc" href="<?= e($site['facebook']) ?>" target="_blank" rel="noopener"><svg width="18" height="18"><use href="#i-fb"/></svg>Facebook</a>
        <a class="btn btn-soc" href="<?= e($site['yelp']) ?>" target="_blank" rel="noopener"><svg width="18" height="18"><use href="#i-star"/></svg>Reviews on Yelp</a>
      </div>
    </div>
<?php
$sent = $_GET['sent'] ?? '';
$formNote = match ($sent) {
	'1'     => 'Thanks! We got your request and will get back to you during office hours. For emergencies, please call ' . $site['phone'] . '.',
	'0'     => 'Sorry, your request couldn’t be sent. Please call us at ' . $site['phone'] . '.',
	default => 'We’ll get back to you during office hours. For emergencies, please call.',
};
?>
    <form id="f" method="post" action="/send.php">
      <div class="row2">
        <label>Name<input name="name" required maxlength="100" autocomplete="name"></label>
        <label>Phone<input name="phone" type="tel" required maxlength="40" autocomplete="tel"></label>
      </div>
      <label>Email<input name="email" type="email" maxlength="150" autocomplete="email"></label>
      <label>What do you need?
        <select name="service">
<?php foreach ($formServices as $opt): ?>
          <option><?= e($opt) ?></option>
<?php endforeach; ?>
        </select>
      </label>
      <label>Details<textarea name="message" maxlength="3000" placeholder="Equipment, symptoms, best time to reach you…"></textarea></label>
      <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
<?php $ts = time(); ?>
      <input type="hidden" name="ts" value="<?= $ts ?>">
      <input type="hidden" name="tk" value="<?= formToken($ts) ?>">
      <button class="btn btn-fire" type="submit">Send request</button>
      <p class="note<?= $sent === '1' ? ' ok' : ($sent === '0' ? ' err' : '') ?>" id="fnote" role="status"><?= e($formNote) ?></p>
      <p class="note">By sending this form you agree to our <a href="/privacy/">privacy policy</a>.</p>
    </form>
  </div>
</section>
</main>

<?php pageFoot();
