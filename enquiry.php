<?php
header('Content-Type: application/json; charset=utf-8');
function reply($code, $data) { http_response_code($code); echo json_encode($data); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405, ['ok' => false]);
if (!empty($_POST['website'])) reply(400, ['ok' => false]);   // spam bot trap
$c = require __DIR__ . '/../config.php';

$limits = ['name'=>120,'mobile'=>20,'email'=>190,'loanType'=>40,'amount'=>30,'city'=>80,'message'=>1000];
$d = [];
foreach ($limits as $k => $max) {
  $v = isset($_POST[$k]) && is_string($_POST[$k]) ? $_POST[$k] : '';
  $v = trim(preg_replace('/\s+/u', ' ', $v) ?? '');   // newline hatana zaroori (header injection)
  $d[$k] = mb_substr($v, 0, $max);
  if ($d[$k] === '' && $k !== 'message') reply(422, ['ok' => false]);
}
if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || !preg_match('/^\+?[0-9 \-]{10,16}$/', $d['mobile'])) reply(422, ['ok' => false]);

$saved = $mailed = $whatsapp = false;

if ($c['db_name'] !== '') {
  try {
    $db = new PDO("mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4", $c['db_user'], $c['db_pass'],
                  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->prepare('INSERT INTO enquiries (name,mobile,email,loan_type,amount,city,message) VALUES (?,?,?,?,?,?,?)')
       ->execute(array_values($d));
    $saved = true;
  } catch (Throwable $e) { error_log('enquiry db: ' . $e->getMessage()); }
}

if ($c['mail_from'] !== '') {
  $body = '';
  foreach ($d as $k => $v) $body .= ucfirst($k) . ": $v\n";
  $mailed = mail($c['mail_to'], '=?UTF-8?B?' . base64_encode("New enquiry: {$d['loanType']} - {$d['name']}") . '?=', $body,
    "From: {$c['mail_from']}\r\nReply-To: {$d['email']}\r\nContent-Type: text/plain; charset=utf-8");
}

if ($c['wa_token'] !== '' && $c['wa_phone_id'] !== '') {
  $params = [];
  foreach (['name','mobile','loanType','amount','city'] as $k) $params[] = ['type' => 'text', 'text' => $d[$k]];
  $ch = curl_init("https://graph.facebook.com/{$c['wa_version']}/{$c['wa_phone_id']}/messages");
  curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
    CURLOPT_HTTPHEADER => ["Authorization: Bearer {$c['wa_token']}", 'Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode(['messaging_product' => 'whatsapp', 'to' => $c['wa_to'], 'type' => 'template',
      'template' => ['name' => $c['wa_template'], 'language' => ['code' => $c['wa_lang']],
        'components' => [['type' => 'body', 'parameters' => $params]]]])]);
  $res = curl_exec($ch);
  $whatsapp = curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200;
  if (!$whatsapp) error_log('enquiry whatsapp: ' . $res);
}

$ok = $saved || $mailed || $whatsapp;
reply($ok ? 200 : 500, ['ok' => $ok]);
