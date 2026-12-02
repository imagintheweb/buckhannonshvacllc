<?php
/* Copy this file to inc/config.php and fill in the values. inc/config.php is not committed to git.
   It's a PHP file (not .ini) so the web server runs it instead of showing the API key to visitors. */
return [
	'resend' => [
		'api_key' => 're_xxxxxxxxxxxxxxxxxxxxxxxx',
		/* Must be on a domain verified in Resend. */
		'from'    => 'Buckhannon’s HVAC Website <noreply@notifications.imaginetheweb.com>',
		/* Where contact form requests are sent. */
		'to'      => 'billy@buckhannonshvac.com',
	],
	'form'   => [
		/* Any long random string; signs the contact form so bots can't post to send.php directly. */
		'secret' => 'change-me-to-a-long-random-string',
	],
];
