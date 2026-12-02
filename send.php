<?php
/* Contact form handler: validates the request, emails it to the office and keeps a backup copy.
   Answers with JSON when the page sends it with fetch(), otherwise redirects back to the form. */
require __DIR__ . '/inc/site.php';

const MIN_SECONDS_ON_PAGE = 3;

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

/* Spam checks: the hidden "website" field must stay empty and the form must have been open a few seconds.
   Bots get a success message so they don't retry. */
$age = time() - (int) ($_POST['ts'] ?? 0);
if (field('website', 200) !== '' || $age < MIN_SECONDS_ON_PAGE) {
	respond(true, $okMsg);
}

if ($name === '' || $phone === '') {
	respond(false, 'Please enter your name and phone number.');
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
	respond(false, 'Please check your email address.');
}
if (!in_array($service, $formServices, true)) {
	$service = 'Not specified';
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

$subject = '=?UTF-8?B?' . base64_encode("Website request: $service – $name") . '?=';
$headers = [
	'From'         => 'Buckhannons HVAC Website <no-reply@buckhannonshvacllc.com>',
	'Content-Type' => 'text/plain; charset=UTF-8',
];
if ($email !== '') {
	$headers['Reply-To'] = $email;
}

/* @ keeps a mail server warning from breaking the JSON reply or the redirect. */
$mailed = @mail($site['email'], $subject, $body, $headers);
if (!$mailed) {
	error_log('Contact form: mail() failed for request from ' . $name);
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
