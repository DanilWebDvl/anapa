<?php

// CLI-обёртка для запуска загрузки игр через cron.
$_SERVER['DOCUMENT_ROOT'] = '/home/bitrix/www';

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
require $_SERVER['DOCUMENT_ROOT'] . '/local/cron/lib/dinamo_games_loader.php';

$result = updateDinamoGames('01KYPZAKJB0SMM0D6TGV3W0Y85');
echo date('Y-m-d H:i:s') . ' ' . json_encode($result, JSON_UNESCAPED_UNICODE) . PHP_EOL;

 
