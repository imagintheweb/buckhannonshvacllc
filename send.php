<?php
/* Contact form handler: validates the request, emails it to the office through Resend and keeps a backup copy.
   Answers with JSON when the page sends it with fetch(), otherwise redirects back to the form. */
require __DIR__ . '/inc/site.php';
require __DIR__ . '/inc/spam.php';

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

function respond(bool $ok, string $message): never {
	global $wantsJson;
	if ($wantsJson) {
		http_response_code($ok ? 200 : 400);
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([ 'ok' => $ok, 'message' => $message ]);
	} else {
		header('Location: /?sent=' . ($ok ? '1' : '0') . '#contact', true, 303);
	}
	exit;
}

function field(string $name, int $max): string {
	$value = trim((string) ($_POST[$name] ?? ''));
	return substr($value, 0, $max);
}

/* Removes line breaks so a value can't add extra email headers. */
function oneLine(string $value): string {
	return trim(preg_replace('/[\r\n]+/', ' ', $value));
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
	header('Location: /#contact', true, 303);
	exit;
}

$name    = oneLine(field('name', 100));
$phone   = oneLine(field('phone', 40));
$email   = oneLine(field('email', 150));
$service = oneLine(field('service', 100));
$message = field('message', 3000);

$failMsg = 'Sorry, your request couldn’t be sent. Please call us at ' . $site['phone'] . '.';
$okMsg   = 'Thanks! We got your request and will get back to you during office hours. For emergencies, please call ' . $site['phone'] . '.';

/* Spam checks (inc/spam.php). Obvious bots get a success message so they don't retry. */
if (crossSite()) {
	respond(false, $failMsg);
}
$isBot = field('website', 200) !== ''
	|| !formTokenValid(field('ts', 20), field('tk', 64))
	|| hasLink($name . ' ' . $message);
if ($isBot) {
	error_log('Contact form: blocked spam from ' . clientIp());
	respond(true, $okMsg);
}

if ($name === '' || $phone === '') {
	respond(false, 'Please enter your name and phone number.');
}
$digits = strlen(preg_replace('/\D/', '', $phone));
if ($digits < 7 || $digits > 15) {
	respond(false, 'Please check your phone number.');
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
	respond(false, 'Please check your email address.');
}
if (!in_array($service, $formServices, true)) {
	$service = 'Not specified';
}

/* Checked last so typos above don't use up someone's allowance. */
if (!withinRateLimit()) {
	error_log('Contact form: rate limit reached for ' . clientIp());
	respond(false, 'We’ve received several requests from you already. Please call us at ' . $site['phone'] . '.');
}

$when = date('Y-m-d H:i T');
$body = <<<TXT
	New service request from the website

	Name:    $name
	Phone:   $phone
	Email:   $email
	Service: $service

	Details:
	$message

	Sent $when
	TXT;

$rows = '';
foreach ([ 'Name' => $name, 'Phone' => $phone, 'Email' => $email, 'Service' => $service ] as $label => $value) {
	$rows .= '<tr><td style="padding:4px 16px 4px 0;color:#56656c">' . e($label) . '</td><td style="padding:4px 0"><b>' . e($value) . '</b></td></tr>';
}
$html = '<h2 style="font-family:Arial,sans-serif;color:#0E4C5C">New service request from the website</h2>'
	. '<table style="font-family:Arial,sans-serif;font-size:15px">' . $rows . '</table>'
	. '<p style="font-family:Arial,sans-serif;font-size:15px;white-space:pre-wrap">' . e($message) . '</p>'
	. '<p style="font-family:Arial,sans-serif;font-size:13px;color:#56656c">Sent ' . e($when) . '</p>';

/* Send through Resend (inc/Mailer.php). A failure is logged, and the backup copy below still keeps the lead. */
$mailed = false;
try {
	require __DIR__ . '/inc/Mailer.php';
	$to = siteConfig('resend')['to'] ?? $site['email'];
	(new Mailer())->send($to, "Website request: $service – $name", $body, $html, $email !== '' ? $email : null);
	$mailed = true;
} catch (Throwable $ex) {
	error_log('Contact form email failed: ' . $ex->getMessage());
}

/* Backup copy outside the public web folder, so a lead isn't lost if email delivery fails. */
$logFile = dirname($_SERVER['DOCUMENT_ROOT'] ?: __DIR__) . '/buckhannon-leads.log';
$entry   = [
	'time'    => date('c'),
	'name'    => $name,
	'phone'   => $phone,
	'email'   => $email,
	'service' => $service,
	'message' => $message,
	'mailed'  => $mailed,
];
$logged = @file_put_contents($logFile, json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . "\n", FILE_APPEND | LOCK_EX) !== false;

respond($mailed || $logged, $mailed || $logged ? $okMsg : $failMsg);
