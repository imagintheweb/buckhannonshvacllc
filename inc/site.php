<?php
/* Site-wide data: business details, services, photos, service area and reviews.
   Every page reads from here so the details stay consistent. */

const SITE_URL = 'https://buckhannonshvacllc.com';

date_default_timezone_set('America/Los_Angeles');

/* Send www visitors to the non-www address so Google sees one version of each page.
   (The host ignores .htaccess, so this is done here.) */
if (strtolower($_SERVER['HTTP_HOST'] ?? '') === 'www.buckhannonshvacllc.com') {
	header('Location: ' . SITE_URL . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
	exit;
}

$site = [
	'name'       => 'Buckhannon’s HVAC',
	'legal_name' => 'Buckhannon’s HVAC LLC',
	'phone'      => '(971) 610-5899',
	'phone_e164' => '+19716105899',
	'email'      => 'billy@buckhannonshvac.com',
	'city'       => 'Hillsboro',
	'state'      => 'OR',
	'ccb'        => '220521',
	'facebook'   => 'https://www.facebook.com/profile.php?id=61580584900211',
	'yelp'       => 'https://www.yelp.com/biz/buckhannons-hvac-hillsboro',
];

/* Photo id => file name and description.
   Files live in /img/work/{file}.jpg and /img/work/thumb/{file}.jpg (480x640). */
$photos = [
	'4717' => [ 'file' => 'gas-furnace-installation-technicians', 'alt' => 'Technicians installing a new gas furnace and metal venting in a garage' ],
	'4736' => [ 'file' => 'gas-furnace-utility-closet', 'alt' => 'New gas furnace installed in a utility closet beside a water heater' ],
	'4759' => [ 'file' => 'air-handler-insulated-ductwork', 'alt' => 'Air handler with insulated ductwork installed in a garage alcove' ],
	'4762' => [ 'file' => 'ac-unit-concrete-pad', 'alt' => 'Outdoor AC unit installed on a concrete pad beside a home' ],
	'4770' => [ 'file' => 'ac-condenser-installation', 'alt' => 'Outdoor AC condenser on a new pad next to a house' ],
	'4773' => [ 'file' => 'ac-unit-electrical-disconnect', 'alt' => 'Outdoor AC unit on a concrete pad with new electrical disconnect' ],
	'4774' => [ 'file' => 'heat-pump-patio-installation', 'alt' => 'Outdoor heat pump unit installed on a back patio' ],
	'4779' => [ 'file' => 'outdoor-unit-new-construction', 'alt' => 'Outdoor unit installed at a new construction home' ],
	'4782' => [ 'file' => 'furnace-sheet-metal-plenum', 'alt' => 'Furnace with insulated sheet metal plenum and supply duct in a garage' ],
	'4783' => [ 'file' => 'furnace-custom-plenum-new-construction', 'alt' => 'Furnace with custom sheet metal plenum in a new construction basement' ],
	'4785' => [ 'file' => 'furnace-custom-sheet-metal-transitions', 'alt' => 'Furnace with insulated custom sheet metal transitions' ],
	'4786' => [ 'file' => 'basement-gas-furnace-installation', 'alt' => 'Gas furnace and sheet metal plenum installed in a basement' ],
	'4788' => [ 'file' => 'heat-pump-installation', 'alt' => 'Outdoor heat pump unit installed on a pad beside a home' ],
	'4795' => [ 'file' => 'custom-sheet-metal-trunk-duct', 'alt' => 'Insulated custom sheet metal trunk duct run through new framing' ],
	'4798' => [ 'file' => 'furnace-wall-alcove-ductwork', 'alt' => 'Furnace with insulated ductwork installed in a wall alcove' ],
	'4799' => [ 'file' => 'gas-furnace-custom-duct-connections', 'alt' => 'Gas furnace with custom sheet metal duct connections' ],
	'4800' => [ 'file' => 'furnace-condensate-pump-garage', 'alt' => 'Furnace, venting and condensate pump installed in a garage' ],
	'4803' => [ 'file' => 'air-handler-garage-installation', 'alt' => 'Air handler installed in a garage beside a water heater' ],
	'4804' => [ 'file' => 'high-efficiency-furnace-installation', 'alt' => 'High-efficiency furnace with new venting in a garage utility area' ],
];

$heroPhotos = [ '4804', '4788', '4785', '4779', '4762', '4736' ];
$workPhotos = [ '4803', '4798', '4800', '4799', '4795', '4786', '4783', '4788', '4782', '4770', '4762', '4774' ];

$areas = [
	'Washington County' => [ 'Hillsboro', 'Beaverton', 'Tigard', 'Tualatin', 'Forest Grove', 'Sherwood', 'Cornelius' ],
	'Multnomah County'  => [ 'Portland', 'Gresham', 'Troutdale', 'Fairview', 'Wood Village' ],
	'Clackamas County'  => [ 'Oregon City', 'Lake Oswego', 'West Linn', 'Milwaukie', 'Happy Valley', 'Wilsonville', 'Canby', 'Gladstone', 'Sandy', 'Estacada', 'Molalla' ],
	'Columbia County'   => [ 'St. Helens', 'Scappoose', 'Columbia City', 'Rainier', 'Vernonia', 'Clatskanie' ],
	'Yamhill County'    => [ 'McMinnville', 'Newberg', 'Dundee', 'Lafayette', 'Dayton', 'Carlton', 'Sheridan', 'Amity' ],
];

/* Choices in the contact form's "What do you need?" list. send.php only accepts these. */
$formServices = [
	'Furnace repair or install',
	'AC repair or install',
	'Heat pump',
	'Ductless mini-split',
	'Generac generator install',
	'Custom sheet metal / ductwork',
	'Maintenance / tune-up',
	'Light commercial',
	'Emergency — no heat / no cooling',
];

/* Reviews copied word for word from the live site. */
$reviews = [
	'We have been using the a/c a LOT this summer and it has worked just fine except when it was 108 degrees. It had a little bit of a tough time getting to our desired temp, but it shouldn\'t ever be 108 degrees here! We are very glad to have the cooling and appreciate Billy\'s diligence and attention to detail. The Robinsons.',
	'Billy and his team did a wonderful job replacing our AC unit this last summer, they took the time and went above and beyond. Billy listened intently to our concerns, then gave honest advise on what options we had. He was always clear on what was happening and the timeline they intended to meet. Even after we hit some unexpected surprises they pushed through and got it done. Thanks Billy!',
	'I have NEVER been more impressed with a business. Billy was the perfect blend of professional, kind , competent and honest. His wife, who scheduled the appointment, was the same. We will ALWAYS use them in the future and recommend them wholeheartedly.',
	'Amazing service! Our heat pump went out over a week ago. We tried utilizing our home warranty service but they couldn\'t locate a vendor to come out to diagnose and fix our furnace. Gave up on the warranty service and called Buckhannon\'s. Billy came out same day, diagnosed and fixed the problem in the same visit. We\'re extremely impressed, thankful and warm again! Highly recommend him. Bonus, he\'s a super nice guy!',
	'I\'ve worked with Billy and his company twice now- and both experiences have been fantastic. I am a Realtor and work with all kinds of contractors on a regular basis. I was referred to Buckhannon through a co-op Agent during a transaction and used them to repair/service an AC unit for my Buyers when working to close on their home. Billy was professional, on-time, friendly, and seemed very honest throughout our business relationship. I was impressed enough that I added him to my preferred vendor list.',
	'I am very happy with the quality of work Billy and Dylan did on my AC install. They were prompt and professional and kept me informed every step of the way. Highly recommend!',
];

/* Services: each one gets a card on the home page and its own page at /services/{slug}/. */
$services = [
	'furnaces' => [
		'name'     => 'Furnace repair & installation',
		'short'    => 'Furnaces',
		'title'    => 'Furnace Repair & Installation, Hillsboro',
		'desc'     => 'Gas furnace repair, replacement and new high-efficiency installs in Hillsboro and the Portland metro. Family-owned, 35+ years, 24/7 winter emergency service.',
		'card'     => 'Diagnostics, repairs and new high-efficiency furnace installs, sized properly for your home.',
		'icon'     => '<path d="M12 22c-4 0-6.5-2.6-6.5-6 0-3.8 3-5.5 3.7-9.2 1.7 1.5 2.3 3.3 2.3 4.8 1.2-1.1 1.9-2.9 1.9-4.8 3.7 2.8 5.6 6 5.6 9.2 0 3.4-2.5 6-7 6Z"/>',
		'intro'    => 'When the furnace quits on a cold Oregon night, you need someone who answers the phone and knows the equipment. We repair every make of gas furnace and install new high-efficiency systems sized to your home, not guessed.',
		'bullets'  => [ 'No-heat diagnostics and repair', 'Igniter, flame sensor, blower and control board replacement', 'High-efficiency gas furnace replacement', 'New venting, gas connections and sheet metal plenums', 'Load-based sizing so the new system isn’t oversized', '24/7 no-heat emergency service, December through February' ],
		'body'     => [
			'A furnace that is sized and installed correctly runs quieter, lasts longer and costs less to operate. Before we recommend a replacement, we look at the home, the existing ductwork and how the old system was performing, then give you honest options.',
			'Because we fabricate our own sheet metal, we can build the plenums and transitions a new furnace needs on site, so the install fits the space instead of being forced into it.',
		],
		'photos'   => [ '4786', '4799', '4736' ],
	],
	'air-conditioning' => [
		'name'     => 'AC repair & installation',
		'short'    => 'Air conditioning',
		'title'    => 'AC Repair & Installation, Hillsboro OR',
		'desc'     => 'Air conditioning repair, replacement and new AC installs in Hillsboro, Beaverton and the Portland metro. Honest advice from a family-owned HVAC company.',
		'card'     => 'Keep cool through Oregon summers with dependable air conditioning service and replacement.',
		'icon'     => '<path d="M12 2v20M4.9 4.9l14.2 14.2M2 12h20M4.9 19.1 19.1 4.9M9 3l3 3 3-3M9 21l3-3 3 3"/>',
		'intro'    => 'Oregon summers keep getting hotter. We repair central air conditioners that have stopped keeping up and install new systems that will handle the next heat wave.',
		'bullets'  => [ 'AC diagnostics and repair', 'Refrigerant leak checks and recharges', 'Capacitor, contactor and fan motor replacement', 'New central AC installation and replacement', 'Matching the new outdoor unit to your furnace or air handler', 'Concrete pads, disconnects and line sets' ],
		'body'     => [
			'If your AC is running all afternoon and the house still won’t cool down, something is usually wrong with the charge, airflow or a failing part. We find the actual cause before we suggest replacing anything.',
			'When it is time for a new system, we explain the options plainly, keep you informed on the timeline and clean up when we are done.',
		],
		'photos'   => [ '4770', '4773', '4762' ],
	],
	'heat-pumps' => [
		'name'     => 'Heat pumps',
		'short'    => 'Heat pumps',
		'title'    => 'Heat Pump Install & Repair, Hillsboro OR',
		'desc'     => 'Heat pump installation, replacement and repair in Hillsboro and the Portland metro. Efficient year-round heating and cooling with Ruud equipment and OEM parts.',
		'card'     => 'Efficient year-round heating and cooling, with Ruud equipment and factory-approved OEM parts.',
		'icon'     => '<rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="9" cy="12" r="4"/><path d="M15 9h4M15 12h4M15 15h4"/>',
		'intro'    => 'A heat pump heats your home in winter and cools it in summer with one system, and in the Willamette Valley’s mild climate it can do most of the work very efficiently. We install, replace and repair heat pumps for homes across the Portland metro.',
		'bullets'  => [ 'New heat pump installation', 'Replacing an old AC with a heat pump', 'Heat pump paired with a gas furnace as backup (dual fuel)', 'Defrost, reversing valve and refrigerant repairs', 'Ruud equipment and factory-approved OEM parts', 'Thermostat setup so the system runs efficiently' ],
		'body'     => [
			'Heat pumps work best when they are sized correctly and set up properly. We match the system to your home and the ductwork you have, and make sure the controls are set so the heat pump does the work and the backup heat only runs when it is needed.',
			'If your heat pump is blowing cold air in winter or icing up, call us. Many problems are simple repairs that don’t require a new system.',
		],
		'photos'   => [ '4788', '4774', '4779' ],
	],
	'ductless-mini-splits' => [
		'name'     => 'Mitsubishi ductless mini-splits',
		'short'    => 'Ductless mini-splits',
		'title'    => 'Ductless Mini-Splits, Hillsboro OR',
		'desc'     => 'Mitsubishi ductless mini-split installation in Hillsboro and the Portland metro. Zoned heating and cooling for additions, shops and rooms without ductwork.',
		'card'     => 'Zoned comfort for additions, shops and rooms the ductwork never reached.',
		'icon'     => '<rect x="2" y="5" width="20" height="8" rx="2"/><path d="M6 17c0 1 1 2 1 3M12 17v3M18 17c0 1-1 2-1 3M6 10h12"/>',
		'intro'    => 'Ductless mini-splits heat and cool a room or zone without ductwork. They are the cleanest fix for additions, converted garages, shops, bonus rooms and older homes where running ducts isn’t practical.',
		'bullets'  => [ 'Mitsubishi ductless system installation', 'Single-zone and multi-zone systems', 'Additions, garages, shops and ADUs', 'Rooms that are always too hot or too cold', 'Replacing baseboard or wall heaters', 'Repair and maintenance of existing mini-splits' ],
		'body'     => [
			'Each indoor unit has its own thermostat, so you only heat or cool the rooms you are using. Mini-splits are heat pumps, which makes them very efficient in the Portland metro’s mild climate.',
			'We plan where the indoor and outdoor units go, keep line sets tidy and set the system up so it is easy to use.',
		],
		'photos'   => [],
	],
	'generac-generators' => [
		'name'     => 'Generac generator installation',
		'short'    => 'Generac generators',
		'title'    => 'Generac Generator Dealer, Hillsboro OR',
		'desc'     => 'Authorized Generac dealer installing home standby generators in Hillsboro and the Portland metro. Keep the heat, lights and fridge on when the power goes out.',
		'card'     => 'As an authorized Generac dealer, we install home standby generators that keep your heat, lights and fridge running when the power goes out.',
		'icon'     => '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/>',
		'intro'    => 'Winter storms and ice regularly knock out power across the Portland metro and the surrounding counties. As an authorized Generac dealer, we install home standby generators that start on their own when the power goes out and keep your house running.',
		'bullets'  => [ 'Authorized Generac dealer', 'Home standby generator installation', 'Help choosing the right size for your home', 'Keep your furnace, heat pump or AC running during outages', 'Power for lights, refrigerator, well pump and more', 'A walkthrough of how your generator works' ],
		'body'     => [
			'A standby generator is permanently installed outside your home and turns on automatically within moments of a power outage, so you don’t have to run extension cords or refuel a portable generator in the dark.',
			'Since we are also your heating and cooling company, we make sure the generator is sized to start and run your HVAC equipment, which is the part of the house most people want to keep on.',
		],
		'photos'   => [],
	],
	'sheet-metal-ductwork' => [
		'name'     => 'Custom sheet metal ductwork',
		'short'    => 'Sheet metal & ductwork',
		'title'    => 'Custom Sheet Metal & Ductwork, Hillsboro',
		'desc'     => 'Custom sheet metal ductwork, plenums and transitions fabricated for homes and light commercial buildings in Hillsboro and the Portland metro.',
		'card'     => 'Ducts, transitions and plenums fabricated to fit the job, not forced to fit.',
		'icon'     => '<path d="M3 8h10v8H3zM13 10h4l4-4M13 14h4l4 4"/>',
		'intro'    => 'Good airflow starts with ductwork that fits. We fabricate custom sheet metal plenums, transitions and duct runs for new installs, remodels and new construction, so the system is built for the space instead of forced into it.',
		'bullets'  => [ 'Custom plenums and transitions', 'Trunk lines and branch duct runs', 'Ductwork for remodels, additions and new construction', 'Duct insulation and sealing', 'Fixing rooms with weak airflow', 'Light commercial sheet metal' ],
		'body'     => [
			'Many comfort problems, like one room that never warms up or a system that is loud, come from ductwork that was undersized or poorly connected. We can redesign and rebuild the duct sections that are causing trouble.',
			'Because we do our own fabrication, a furnace or air handler replacement doesn’t have to wait on off-the-shelf parts that don’t quite fit.',
		],
		'photos'   => [ '4795', '4783', '4785' ],
	],
	'maintenance' => [
		'name'     => 'Maintenance & tune-ups',
		'short'    => 'Maintenance',
		'title'    => 'HVAC Tune-Ups & Maintenance, Hillsboro',
		'desc'     => 'Furnace, AC and heat pump maintenance and tune-ups in Hillsboro and the Portland metro. Inspections, cleaning and performance checks that prevent breakdowns.',
		'card'     => 'Inspections, cleaning and performance checks that improve efficiency and prevent breakdowns.',
		'icon'     => '<path d="M14.7 6.3a4 4 0 0 0 5 5L22 14l-8 8-2.3-2.3a4 4 0 0 0-5-5L2 10l8-8 2.3 2.3a4 4 0 0 0 2.4 2Z"/>',
		'intro'    => 'Most breakdowns start as small problems that a tune-up would have caught. Regular maintenance keeps your furnace, AC or heat pump running efficiently and helps it last longer.',
		'bullets'  => [ 'Furnace safety and performance inspection', 'AC and heat pump tune-ups', 'Cleaning burners, coils and blower components', 'Checking electrical connections and controls', 'Filter and condensate drain checks', 'Honest recommendations, no pressure' ],
		'body'     => [
			'We suggest a heating check in the fall and a cooling check in the spring. If we find something that needs attention, we explain what it is and why, and let you decide.',
			'Keeping equipment maintained is also the best way to avoid an emergency call on the coldest or hottest day of the year.',
		],
		'photos'   => [ '4803', '4759', '4782' ],
	],
	'light-commercial' => [
		'name'     => 'Light commercial',
		'short'    => 'Light commercial',
		'title'    => 'Light Commercial HVAC, Hillsboro OR',
		'desc'     => 'Light commercial HVAC installation, repair, maintenance and custom sheet metal for buildings up to 10,000 sq ft in Hillsboro and the Portland metro.',
		'card'     => 'Installation, repairs, maintenance and custom sheet metal for buildings up to 10,000 sq ft.',
		'icon'     => '<path d="M3 21V8l6-4 6 4v13M15 21V11h6v10M3 21h18M7 12h4M7 16h4"/>',
		'intro'    => 'We handle heating and cooling for offices, shops, retail spaces and other light commercial buildings up to 10,000 square feet, from new installs to service calls.',
		'bullets'  => [ 'Buildings up to 10,000 sq ft', 'Equipment installation and replacement', 'Repairs and service calls', 'Scheduled maintenance', 'Custom sheet metal fabrication', 'Licensed for commercial HVAC work (CHR)' ],
		'body'     => [
			'Downtime costs a business money, so we respond quickly and keep you updated on what we find and when the work will be done.',
			'We hold Oregon LHR and CHR HVAC licenses in addition to our CCB license, so the same crew can handle both your home and your business.',
		],
		'photos'   => [],
	],
];

function e(string $s): string {
	return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/* Adds the file's modified time as ?v= so browsers fetch a fresh copy after every change. */
function asset(string $path): string {
	$file = dirname(__DIR__) . $path;
	return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}

function photoAlt(string $id): string {
	global $photos;
	return $photos[$id]['alt'] ?? 'Buckhannon’s HVAC project photo';
}

/* One section of inc/config.php (copy inc/config.example.php). Returns [] if the file or section is missing. */
function siteConfig(string $section): array {
	static $config = null;
	if ($config === null) {
		$file   = __DIR__ . '/config.php';
		$config = is_file($file) ? (require $file) : [];
	}
	return $config[$section] ?? [];
}

/* Secret for signing contact form tokens: inc/config.php 'form' => [ 'secret' => ... ], or derived from the API key. */
function formSecret(): string {
	return siteConfig('form')['secret'] ?? hash('sha256', (siteConfig('resend')['api_key'] ?? '') . __DIR__);
}

/* Signature for the contact form's timestamp, so send.php can tell the form was really loaded from this site. */
function formToken(int $ts): string {
	return hash_hmac('sha256', (string) $ts, formSecret());
}

/* Full-size or thumbnail URL for a photo id. */
function photoSrc(string $id, bool $thumb = false): string {
	global $photos;
	return '/img/work/' . ($thumb ? 'thumb/' : '') . $photos[$id]['file'] . '.jpg';
}

function cityList(): array {
	global $areas;
	return array_merge(...array_values($areas));
}
