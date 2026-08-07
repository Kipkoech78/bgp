<?php
declare(strict_types=1);

/**
 * Reads config from environment first, then falls back to file defaults.
 * InfinityFree typically uses file-based values, while local/dev can use env vars.
 */
function cfg(string $name, string $default): string {
	$value = getenv($name);
	if ($value === false || trim($value) === '') {
		return $default;
	}
	return trim($value);
}

// InfinityFree MySQL credentials from your hosting control panel.
define('DB_HOST', cfg('DB_HOST', 'sqlXXX.epizy.com'));
define('DB_NAME', cfg('DB_NAME', 'epiz_xxxxxxxx_bgp'));
define('DB_USER', cfg('DB_USER', 'epiz_xxxxxxxx'));
define('DB_PASS', cfg('DB_PASS', 'CHANGE_ME'));

// Use a long random value, then open: /rsvp_admin.php?key=YOUR_KEY
define('ADMIN_KEY', cfg('ADMIN_KEY', 'CHANGE_THIS_TO_A_LONG_RANDOM_STRING'));

function is_placeholder(string $value): bool {
	return $value === ''
		|| stripos($value, 'CHANGE_') !== false
		|| stripos($value, 'sqlXXX') !== false
		|| stripos($value, 'epiz_xxxxxxxx') !== false;
}

define('DB_CONFIG_READY', !(
	is_placeholder(DB_HOST)
	|| is_placeholder(DB_NAME)
	|| is_placeholder(DB_USER)
	|| is_placeholder(DB_PASS)
	|| is_placeholder(ADMIN_KEY)
));
