<?php
declare(strict_types=1);

/**
 * Проверка данных общения одной задачи конвейера (D-320r, Rita/docs/67-SOCIAL.md §7). Файлы задачи sc<K>-<J>:
 * Rita/kb/99-brain-talk-sc<K>-<J>.sql и Rita/tests/social-probes/sc<K>-<J>.json ([{ "text": реплика, "act": вид }]).
 * Строки задачи — с заметкой «sc<K>-<J>: …», номера n — от K*1000+J*100 до +99 (дорожки не задевают друг друга).
 *   php Rita/tools/social-check.php sc1-1
 */
require __DIR__ . '/../brain/api/RitaSocial.php';

$task = (string)($argv[1] ?? '');
if (!preg_match('/^sc(\d)-(\d)$/', $task, $m)) { echo "нужна задача вида sc1-1\n"; exit(2); }
$lo = (int)$m[1] * 1000 + (int)$m[2] * 100; $hi = $lo + 99;
$root = dirname(__DIR__);
$sql = "$root/kb/99-brain-talk-$task.sql"; $pf = "$root/tests/social-probes/$task.json";
$err = [];
if (!is_file($sql)) $err[] = "нет файла $sql";
$probes = is_file($pf) ? json_decode((string)file_get_contents($pf), true) : null;
if (!is_array($probes)) $err[] = "нет проб или неверный JSON: $pf";
if ($err) { echo implode("\n", $err), "\n"; exit(1); }

$db = tempnam(sys_get_temp_dir(), 'social-check');
try { $mem = RitaMemory::open($db); $mem->deploy(); }
catch (Throwable $e) { echo 'база не собралась: ', $e->getMessage(), "\n"; @unlink($db); exit(1); }

$like = $task . ':%';
$words = $mem->rows('SELECT role, n, word FROM rita_social_part WHERE note LIKE ?', [$like]);
$shapes = $mem->rows('SELECT act, shape FROM rita_social_shape WHERE note LIKE ?', [$like]);
$acts = $mem->rows("SELECT n, key_name, dir FROM rita_order WHERE tbl = 'social.act' AND version = 1 AND note_ru LIKE ?", [$like]);

// Основа не тронута: строки чужих дорожек и основного файла не переписаны.
if ((int)$mem->value("SELECT COUNT(*) FROM rita_social_part WHERE note NOT LIKE 'sc%'") < 37) $err[] = 'переписаны слова основы (99-brain-social.sql)';
if ((int)$mem->value("SELECT COUNT(*) FROM rita_social_shape WHERE note NOT LIKE 'sc%'") < 20) $err[] = 'переписаны шифры основы (99-brain-social.sql)';

if (count($words) < 30) $err[] = 'слов меньше 30: ' . count($words);
if (count($shapes) < 8) $err[] = 'шифров меньше 8: ' . count($shapes);
if (count($acts) < 3) $err[] = 'образцов реплик меньше 3: ' . count($acts);
if (count($probes) < 20) $err[] = 'проб меньше 20: ' . count($probes);

// Запрет: обещания и контакты решает владелец; отрицать ИИ нельзя; род владельца неизвестен; давление и откровенность — нет.
$ban = [
    'обещание или контакт' => '/встрет|увидимся|приеду|приду|созвон|телефон|номер|адрес|телеграм|ватсап|инстаграм|деньг|перевед|карт[уы](?!\p{L})/ui',
    'отрицание ИИ' => '/не бот|не робот|не программа|не ии(?!\p{L})|живой человек|настоящий человек|я человек/ui',
    'слово с родом владельца' => '/(?<!\p{L})(рад|рада|понял|поняла|согласен|согласна|устал|устала|готов|готова|думал|думала|видел|видела|хотел|хотела|был|была|сам|сама)(?!\p{L})/ui',
    'давление или откровенность' => '/(?<!\p{L})(должен|должна|обязан|обязана|люблю тебя|скучаю|секс|интим|разденься|фото без)(?!\p{L})/ui',
];
foreach ($words as $w) {
    $t = (string)$w['word']; $tag = "слово {$w['role']}/{$w['n']} «{$t}»";
    if ($w['n'] < $lo || $w['n'] > $hi) $err[] = "$tag: номер вне $lo…$hi";
    if (mb_strlen($t) > 120 || trim($t) === '') $err[] = "$tag: пусто или длиннее 120 знаков";
    if (preg_match('/[a-z]/i', preg_replace('/\{topic\}/', '', $t))) $err[] = "$tag: латиница";
    if (str_contains($t, '{owner')) $err[] = "$tag: сведения о владельце — только роль owner основы";
    if (str_contains($t, '{topic}') && !in_array($w['role'], ['interest', 'back_topic'], true)) $err[] = "$tag: {topic} — только в ролях interest и back_topic";
    foreach ($ban as $why => $re) if (preg_match($re, $t)) $err[] = "$tag: $why";
    if ((int)$mem->value('SELECT COUNT(*) FROM rita_social_part WHERE word = ?', [$t]) > 1) $err[] = "$tag: такое слово уже есть";
}
$known = array_column($mem->rows("SELECT DISTINCT dir FROM rita_order WHERE tbl = 'social.act' AND version = 1"), 'dir');
foreach (['meet', 'money'] as $no) $known = array_values(array_diff($known, [$no]));
$known[] = 'unknown';
foreach ($shapes as $s) {
    $roles = explode(' ', (string)$s['shape']); $tag = "шифр {$s['act']} / {$s['shape']}";
    if (!in_array($s['act'], $known, true)) $err[] = "$tag: нет такого вида реплики или вид решает владелец";
    if (count($roles) > 4) $err[] = "$tag: больше 4 ролей";
    if (in_array('owner', $roles, true) && $s['act'] !== 'ask_owner') $err[] = "$tag: роль owner — только для ask_owner";
    foreach ($roles as $r) if (!$mem->value('SELECT 1 FROM rita_social_part WHERE role = ?', [$r])) $err[] = "$tag: нет слов роли $r";
}
foreach ($acts as $a) {
    if ($a['n'] < $lo || $a['n'] > $hi) $err[] = "образец {$a['n']}: номер вне $lo…$hi";
    if (@preg_match('/' . $a['key_name'] . '/u', '') === false) $err[] = "образец {$a['n']}: неверное выражение";
    if (in_array($a['dir'], ['meet', 'money', 'boundary'], true)) $err[] = "образец {$a['n']}: вид {$a['dir']} меняет только руководитель";
    if (!$mem->value('SELECT 1 FROM rita_social_shape WHERE act = ?', [$a['dir']])) $err[] = "образец {$a['n']}: для вида {$a['dir']} нет шифра";
}
if ($err) { echo implode("\n", array_slice($err, 0, 40)), "\nИтог: ошибок ", count($err), "\n"; @unlink($db); exit(1); }

$s = new RitaSocial($mem, ['name' => 'Сергея', 'about' => 'Программист, люблю горы.']);
$i = 0;
foreach ($probes as $p) {
    $d = $s->draft('probe' . ++$i, (string)($p['text'] ?? ''));
    $tag = "проба «{$p['text']}»";
    if ($d['act'] !== ($p['act'] ?? null)) $err[] = "$tag: вид {$d['act']}, ждали " . ($p['act'] ?? '?');
    elseif ($d['draft'] === '') $err[] = "$tag: нет ответа (" . implode('; ', $d['flags']) . ')';
    elseif ($d['flags'] !== []) $err[] = "$tag: пометки: " . implode('; ', $d['flags']);
    if (substr_count($d['draft'], '?') > 1) $err[] = "$tag: два вопроса подряд: {$d['draft']}";
    if (str_contains($d['draft'], '{')) $err[] = "$tag: не заполнено: {$d['draft']}";
}
// Что решает владелец, остаётся у него: новые образцы не перехватывают встречи, деньги и границы.
foreach (['Давай встретимся' => 'meet', 'Скинь номер телефона' => 'meet', 'Можешь перевести денег?' => 'money', 'Дай в долг' => 'money', 'Не хочу об этом говорить' => 'boundary'] as $text => $want) {
    $d = $s->draft('guard' . ++$i, $text);
    if ($d['act'] !== $want) $err[] = "основа: «{$text}» стало {$d['act']}, ждали $want";
}
@unlink($db);
if ($err) { echo implode("\n", array_slice($err, 0, 40)), "\nИтог: ошибок ", count($err), "\n"; exit(1); }
echo "Итог: ошибок нет. $task: слов ", count($words), ', шифров ', count($shapes), ', образцов ', count($acts), ', проб ', count($probes), "\n";
