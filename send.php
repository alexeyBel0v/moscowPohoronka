<?php
// ТВОИ ДАННЫЕ
$token = "8649689335:AAFSV2T1nOlwmBt-ganyqJKBOBAe80RmQZ8";
$chat_id = "-5153916930";

// Получаем данные из формы
$input = json_decode(file_get_contents('php://input'), true);
$name = $input['name'] ?? 'Не указано';
$phone = $input['phone'] ?? 'Не указано';
$service = $input['service'] ?? 'Не указано';

$date = date("d.m.Y H:i");

$text = "📅 <b>$date</b>\n";
$text .= "🌐 <b>Заявка с сайта: mosritualist.ru</b>\n";
$text .= "────────────────────\n";
$text .= "👤 <b>Имя:</b> $name\n";
$text .= "📞 <b>Телефон:</b> $phone\n";
$text .= "🛠 <b>Услуга:</b> $service\n";
$text .= "────────────────────";

$url = "https://api.telegram.org/bot" . $token . "/sendMessage?chat_id=" . $chat_id . "&parse_mode=html&text=" . urlencode($text);

$response = file_get_contents($url);

if ($response) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false]);
}
?>