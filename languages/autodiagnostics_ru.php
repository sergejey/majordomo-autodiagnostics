<?php

$dictionary = array(
	'AUTODIAGNOSTICS_LINK_CODE' => 'Код привязки',
	'AUTODIAGNOSTICS_POST_EVERY' => 'Публиковать данные диагностики автоматически каждые...',
	'AUTODIAGNOSTICS_DISABLED' => 'Отключено',
	'AUTODIAGNOSTICS_SEND_NOW' => 'Отправить данные диагностики сейчас',
	'AUTODIAGNOSTICS_DATA_SENT' => 'Данные отправлены',
	'AUTODIAGNOSTICS_LOG_SENDING' => 'Отправка данных диагностики',
	'AUTODIAGNOSTICS_LOG_RESPONSE' => "Ответ сервера: \n%s",
	'AUTODIAGNOSTICS_LOG_HOURLY' => 'Обработка события HOURLY: настроено каждые %s ч, текущий час %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
