<?php
/* Spam protection for the contact form (used by send.php). */

const FORM_MIN_SECONDS = 3;          // a person needs at least this long to fill in the form
const FORM_MAX_AGE     = 2 * 86400;  // a form left open longer than this must be reloaded
const LIMIT_IP_SHORT   = 3;          // requests per IP address in 15 minutes
const LIMIT_IP_DAY     = 10;         // requests per IP address in a day
const LIMIT_SITE_HOUR  = 30;         // requests for the whole site in an hour

/* True when the signed timestamp from the form is genuine and the form was open a sensible time. */
function formTokenValid(string $ts, string $token): bool {
	if (!ctype_digit($ts) || !hash_equals(formToken((int) $ts), $token)) {
		return false;
	}
	$age = time() - (int) $ts;
	return $age >= FORM_MIN_SECONDS && $age <= FORM_MAX_AGE;
}

/* True when the text contains a link. Real service requests almost never do; spam nearly always does. */
function hasLink(string $text): bool {
	return (bool) preg_match('~https?://|www\.|\[url|<a\s|\.(com|net|org|ru|xyz|top|info)/~i', $text);
}

/* True when the request came from another website (browsers send Origin on form posts). */
function crossSite(): bool {
	$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
	if ($origin === '') {
		return false;
	}
	$host = parse_url($origin, PHP_URL_HOST) ?? '';
	return strcasecmp($host, $_SERVER['HTTP_HOST'] ?? '') !== 0
		&& strcasecmp($host, parse_url(SITE_URL, PHP_URL_HOST)) !== 0;
}

/* Visitor's IP address. Cloudflare passes the real one in CF-Connecting-IP. */
function clientIp(): string {
	$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
	return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : 'unknown';
}

/* Records this request and returns false if the IP or the whole site is over its limit.
   Counts are kept in a small file outside the public web folder (IP addresses are stored hashed). */
function withinRateLimit(): bool {
	$file = dirname($_SERVER['DOCUMENT_ROOT'] ?: __DIR__) . '/buckhannon-ratelimit.json';
	$fh   = @fopen($file, 'c+');
	if ($fh === false) {
		$file = sys_get_temp_dir() . '/buckhannon-ratelimit.json';
		$fh   = @fopen($file, 'c+');
	}
	if ($fh === false) {
		error_log('Contact form: rate limit file not writable, limits skipped');
		return true;
	}

	flock($fh, LOCK_EX);
	$data = json_decode(stream_get_contents($fh) ?: '{}', true) ?: [];
	$now  = time();
	$ip   = hash('sha256', clientIp() . formSecret());

	/* Keep only the last day of timestamps. */
	foreach ($data as $key => $times) {
		$data[$key] = array_values(array_filter($times, fn($t) => $t > $now - 86400));
		if (!$data[$key]) unset($data[$key]);
	}

	$mine     = $data[$ip] ?? [];
	$all      = $data['_site'] ?? [];
	$recent   = count(array_filter($mine, fn($t) => $t > $now - 900));
	$siteHour = count(array_filter($all, fn($t) => $t > $now - 3600));
	$allowed  = $recent < LIMIT_IP_SHORT && count($mine) < LIMIT_IP_DAY && $siteHour < LIMIT_SITE_HOUR;

	if ($allowed) {
		$data[$ip][]    = $now;
		$data['_site'][] = $now;
	}

	ftruncate($fh, 0);
	rewind($fh);
	fwrite($fh, json_encode($data));
	flock($fh, LOCK_UN);
	fclose($fh);
	return $allowed;
}
