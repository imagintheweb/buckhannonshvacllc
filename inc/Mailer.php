<?php
/**
 * Sends email through the Resend API (https://resend.com/docs/api-reference/emails/send-email),
 * the same way the epuerto project does. Settings come from the 'resend' section of inc/config.php.
 *
 *     $id = (new Mailer())->send('billy@example.com', 'New request', $text, $html, 'customer@example.com');
 *
 * Needs PHP's curl extension.
 */
class Mailer {
	private const ENDPOINT = 'https://api.resend.com/emails';

	private string $apiKey;
	private string $from;

	public function __construct() {
		$config       = siteConfig('resend');
		$this->apiKey = $config['api_key'] ?? '';
		$this->from   = $config['from'] ?? '';
		if ($this->apiKey === '' || $this->from === '') {
			throw new RuntimeException('Set api_key and from in the resend section of inc/config.php.');
		}
	}

	/**
	 * Sends one email and returns Resend's id for it.
	 *
	 * @param string|string[] $to one address or a list
	 * @throws RuntimeException when curl is missing, the request fails, or Resend rejects it
	 */
	public function send(string|array $to, string $subject, string $text, ?string $html = null, ?string $replyTo = null): string {
		$payload = [
			'from'    => $this->from,
			'to'      => (array) $to,
			'subject' => $subject,
			'text'    => $text,
		];
		if ($html !== null) $payload['html'] = $html;
		if ($replyTo !== null) $payload['reply_to'] = $replyTo;

		[ $status, $body ] = $this->post($payload);
		$response          = json_decode($body, true);
		if ($status < 200 || $status >= 300) {
			$message = $response['message'] ?? $body;
			throw new RuntimeException("Resend rejected the email (HTTP $status): $message");
		}
		return (string) ($response['id'] ?? '');
	}

	/** @return array{0: int, 1: string} HTTP status and response body */
	private function post(array $payload): array {
		if (!function_exists('curl_init')) {
			throw new RuntimeException('Sending email needs the PHP curl extension.');
		}
		$ch = curl_init(self::ENDPOINT);
		curl_setopt_array($ch, [
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => json_encode($payload, JSON_THROW_ON_ERROR),
			CURLOPT_HTTPHEADER     => [ 'Content-Type: application/json', "Authorization: Bearer {$this->apiKey}" ],
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_CONNECTTIMEOUT => 5,
			CURLOPT_TIMEOUT        => 15,
		]);
		$body = curl_exec($ch);
		if ($body === false) {
			throw new RuntimeException('Could not reach Resend: ' . curl_error($ch));
		}
		return [ (int) curl_getinfo($ch, CURLINFO_HTTP_CODE), $body ];
	}
}
