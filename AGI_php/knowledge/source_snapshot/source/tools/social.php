<?php
declare(strict_types=1);

/**
 * Рита в общении с людьми (D-312r, Rita/docs/67-SOCIAL.md): черновики ответов от имени владельца. Отправляет человек —
 * сам, в своей переписке; Рита только предлагает и учится на правках. Профиль и переписка — только на этом компьютере
 * (вне git): профиль ~/mir-social/profile.json, база Rita/var/social/brain.sqlite.
 *
 *   php Rita/tools/social.php draft --chat=<собеседник> "реплика" [--json] — черновик, вид реплики, пометки (--json — для программ)
 *   php Rita/tools/social.php sent --id=<N> "что отправлено" [--auto]  — твой итог: правка — урок (--auto: отправила Рита, оценки нет)
 *   php Rita/tools/social.php chat --chat=<собеседник>                 — по строке: реплика → черновик → твой итог
 *                                                                       (пусто — отправлено как есть, «-» — не отправлено)
 *   php Rita/tools/social.php report                                   — сильные и слабые стороны по видам реплик
 *   php Rita/tools/social.php shapes                                   — шифры: выбраны, отправлены как есть, оживили и погасили разговор
 *   php Rita/tools/social.php gaps                                     — слабые места Риты (входят и в report)
 *   php Rita/tools/social.php forget --chat=<собеседник>               — стереть переписку с человеком
 *   php Rita/tools/social.php intro                                    — честный режим: представление Риты помощницей
 * Профиль: {"name": "…", "about": "о себе", "looking_for": "слова через запятую"}. Отсев (бот, мошенник, совпадение) —
 * в каждом черновике.
 *   --why — в черновике ещё ход мысли Риты (вид, тема, шифр и отброшенные); --profile=<файл.json> --db=<файл.sqlite>
 */
require __DIR__ . '/../brain/api/RitaSocial.php';

$cmd = $argv[1] ?? 'report'; $args = []; $o = [];
foreach (array_slice($argv, 2) as $a) { if (str_starts_with($a, '--')) { [$k, $v] = array_pad(explode('=', substr($a, 2), 2), 2, true); $o[$k] = $v; } else $args[] = $a; }
$db = (string)($o['db'] ?? __DIR__ . '/../var/social/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db); $mem->deploy();
$pf = (string)($o['profile'] ?? (getenv('HOME') . '/mir-social/profile.json'));
$profile = is_file($pf) ? (json_decode((string)file_get_contents($pf), true) ?: []) : [];
$s = new RitaSocial($mem, $profile);
$chat = (string)($o['chat'] ?? 'test');
$show = fn(array $d) => print("[{$d['id']}] {$d['act']}: " . ($d['draft'] !== '' ? $d['draft'] : '— (ответь сам)') . ($d['flags'] ? "\n  ! " . implode("\n  ! ", $d['flags']) : '')
    . (isset($o['why']) ? "\n  думаю: " . implode("\n  думаю: ", $d['think']) : '')
    . ($d['triage']['bot'] >= 1 ? "\n  ⚠ похоже на бота или мошенника: " . implode(', ', $d['triage']['signals']) : ($d['triage']['signals'] ? "\n  ? признаки: " . implode(', ', $d['triage']['signals']) : ''))
    . ($d['triage']['match'] ? "\n  ♥ совпадает с тем, что ищешь: " . implode(', ', $d['triage']['match']) : '')
    . ($d['triage']['gender'] ? "\n  пишет: " . ['f' => 'девушка', 'm' => 'парень'][$d['triage']['gender']] : '') . "\n");

$showGaps = function () use ($s) {
    $g = $s->gaps();
    echo "Слабые места Риты\n";
    if (!array_filter($g)) { echo "  пока не найдены: мало разговоров\n"; return; }
    foreach ($g['unknown'] as $r) echo "  не поняла ({$r['times']}): {$r['incoming']}\n";
    foreach ($g['no_profile'] as $r) echo "  нет сведений в профиле ({$r['times']}): {$r['act']}\n";
    foreach ($g['fading'] as $r) echo "  гасит разговор ({$r['fade']} из {$r['used']}): {$r['act']} / {$r['shape']}\n";
    foreach ($g['rewritten'] as $r) echo "  владелец переписал: {$r['draft']} → {$r['sent']}\n";
};

switch ($cmd) {
    case 'draft': $d = $s->draft($chat, implode(' ', $args)); isset($o['json']) ? print(json_encode($d, JSON_UNESCAPED_UNICODE) . "\n") : $show($d); break;
    case 'sent': $e = $s->sent((int)($o['id'] ?? 0), implode(' ', $args), isset($o['auto'])); echo $e === null ? "отправила Рита, без правки владельца\n" : "правка: $e\n"; break;
    case 'chat':
        while (($in = fgets(STDIN)) !== false) {
            if (trim($in) === '') continue;
            $d = $s->draft($chat, trim($in)); $show($d);
            echo '> '; $out = fgets(STDIN);
            if ($out === false) break;
            $out = rtrim($out, "\n");
            if ($out === '-') continue;
            echo 'правка: ' . $s->sent($d['id'], $out === '' ? $d['draft'] : $out) . "\n";
        }
        break;
    case 'forget':
        $mem->exec('DELETE FROM rita_social_log WHERE chat = ?', [$chat]); $mem->exec('DELETE FROM rita_social_topic WHERE chat = ?', [$chat]);
        $mem->exec('DELETE FROM rita_wm WHERE session = ?', ['social:' . $chat]);
        echo "переписка с «{$chat}» стёрта\n"; break;
    case 'shapes': foreach ($s->shapes() as $r) echo str_pad($r['act'], 12) . str_pad($r['shape'], 26) . "выбран {$r['used']}, отправлен как есть {$r['kept']}, разговор ожил {$r['alive']}, погас {$r['fade']}\n"; break;
    case 'gaps': $showGaps(); break;
    case 'intro': echo $s->intro(isset($o['soft']) ? 'soft' : 'intro') . "\n"; break;
    default:
        foreach ($s->report() as $r) echo str_pad($r['act'], 12) . " черновиков {$r['drafts']}, отправлено {$r['sent']}, без правки {$r['as_is']}, средняя правка " . ($r['edit'] ?? '—') . "\n";
        $showGaps();
}
