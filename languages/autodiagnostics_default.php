<?php

$dictionary = array(
	'AUTODIAGNOSTICS_LINK_CODE' => 'Link Code',
	'AUTODIAGNOSTICS_POST_EVERY' => 'Post diagnostics data automatically every...',
	'AUTODIAGNOSTICS_DISABLED' => 'Disabled',
	'AUTODIAGNOSTICS_SEND_NOW' => 'Send diagnostic data now',
	'AUTODIAGNOSTICS_DATA_SENT' => 'Data sent',
	'AUTODIAGNOSTICS_LOG_SENDING' => 'Sending out diagnostics data',
	'AUTODIAGNOSTICS_LOG_RESPONSE' => "Server response: \n%s",
	'AUTODIAGNOSTICS_LOG_HOURLY' => 'Processing HOURLY event with configured every %s and the H is %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
