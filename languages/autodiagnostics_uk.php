<?php

$dictionary = array(
	'AUTODIAGNOSTICS_LINK_CODE' => 'Код прив’язки',
	'AUTODIAGNOSTICS_POST_EVERY' => 'Публікувати дані діагностики автоматично кожні...',
	'AUTODIAGNOSTICS_DISABLED' => 'Вимкнено',
	'AUTODIAGNOSTICS_SEND_NOW' => 'Надіслати дані діагностики зараз',
	'AUTODIAGNOSTICS_DATA_SENT' => 'Дані надіслано',
	'AUTODIAGNOSTICS_LOG_SENDING' => 'Надсилання даних діагностики',
	'AUTODIAGNOSTICS_LOG_RESPONSE' => "Відповідь сервера: \n%s",
	'AUTODIAGNOSTICS_LOG_HOURLY' => 'Обробка події HOURLY: налаштовано кожні %s год, поточна година %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
