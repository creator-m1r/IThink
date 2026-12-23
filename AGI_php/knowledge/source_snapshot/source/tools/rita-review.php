<?php
declare(strict_types=1);
/**
 * Проверка знаний Риты старшим ИИ (D-587m; по образцу дистилляции от учителя, активного обучения и калибровки):
 * Рита пишет выученное сразу в свои таблицы с уровнем 0, раз в сон отдаёт партию непроверенного, старший ИИ
 * возвращает ТОЛЬКО неверное и на что заменить — всё остальное из партии становится проверенным (3). Дёшево:
 * читается партия, пишутся только ошибки.
 *
 *   php Rita/tools/rita-review.php migrate                 — колонки слоя во всех таблицах, разметка уже имеющегося
 *   php Rita/tools/rita-review.php stats                   — сколько знаний на каждом уровне, точность способов учёбы
 *   php Rita/tools/rita-review.php self [--limit=5000]     — самопроверка своих связей (0 → 1, противоречия, отрицательные)
 *   php Rita/tools/rita-review.php wd [--limit=2000]       — исследование Викиданных: правдоподобие и второй источник
 *   php Rita/tools/rita-review.php export [--limit=300] [--control=15]  — партия на проверку (файл в Rita/var/review)
 *   php Rita/tools/rita-review.php import <партия> <ответ> — принять ответ старшего
 *
 * Ответ старшего — строки «ID<TAB>действие» только для неверного:
 *   ID	-                      неверно: убрать из знаний (хранится как опровергнутое, заново не выучивается)
 *   ID	= колонка=значение; …  исправить (для Викиданных: = val=значение)
 *   ID	?                      не уверен: оставить непроверенным
 * Строки партии, которых в ответе нет, — верные (уровень 3).
 */
putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
putenv('RITA_ROOT=' . $root);
require 'Rita/brain/core/think/RitaThink.php';
require_once 'Rita/brain/infra/RitaTrust.php';
require_once 'Rita/brain/infra/RitaSync.php';

$args = array_slice($argv, 1);
$opt = [];
$pos = [];
foreach ($args as $a) { if (preg_match('/^--([\w-]+)=(.*)$/', $a, $m)) $opt[$m[1]] = $m[2]; else $pos[] = $a; }
$cmd = $pos[0] ?? 'stats';
$dbPath = $opt['db'] ?? 'Rita/var/brain.sqlite';
$wd = 'Rita/var/wikidata-ru.sqlite';
$mem = RitaMemory::open($dbPath);
$pdo = $mem->pdo;
RitaTrust::ensureMeta($pdo);
regroupMethods($pdo);
$pdo->exec('CREATE TABLE IF NOT EXISTS rita_trust_refuted (tbl TEXT NOT NULL, k TEXT NOT NULL, row TEXT NOT NULL, note TEXT NOT NULL, at TEXT NOT NULL, PRIMARY KEY (tbl, k))');

/** Ключ опровергнутого: для связей — смысл (предмет|связь|объект|знак), для прочего — строка без колонок слоя. */
function refKey(string $t, array $r): string
{
    if ($t === 'rita_relation') return ($r['subj'] ?? '') . '|' . ($r['rel'] ?? '') . '|' . ($r['obj'] ?? '') . '|' . (($r['polarity'] ?? '') === '' ? '+' : $r['polarity']);
    foreach (array_keys(RitaTrust::COLS) as $c) unset($r[$c]);
    unset($r['rowid']);
    return sha1(json_encode($r, JSON_UNESCAPED_UNICODE));
}

/**
 * Семейство способа учёбы для калибровки: «alice:story-2026-11-01T06-28-08-23387» → «alice:story»,
 * «self:lecture:book/…#3:247» → «self:lecture»: точность считается по способу, а не по сеансу или строке.
 */
function methodKey(string $src): string
{
    $out = [];
    foreach (explode(':', $src) as $p) {
        $p = (string)preg_replace('/-\d.*$/', '', $p);
        if ($p === '' || preg_match('~[0-9/#.]~', $p) || count($out) >= 2) break;
        $out[] = $p;
    }
    return $out ? implode(':', $out) : ($src === '' ? 'unknown' : 'other');
}

/** Старые строки калибровки (по сеансам) — слить в семейства; повторный вызов ничего не меняет. */
function regroupMethods(PDO $pdo): void
{
    foreach ($pdo->query('SELECT * FROM rita_trust_method')->fetchAll(PDO::FETCH_ASSOC) as $r) {
        $k = methodKey((string)$r['src']);
        if ($k === $r['src']) continue;
        $pdo->prepare('INSERT OR IGNORE INTO rita_trust_method (src) VALUES (?)')->execute([$k]);
        $pdo->prepare('UPDATE rita_trust_method SET checked = checked + ?, wrong = wrong + ?, fixed = fixed + ?, self_ok = self_ok + ?, self_wrong = self_wrong + ?, at = ? WHERE src = ?')
            ->execute([$r['checked'], $r['wrong'], $r['fixed'], $r['self_ok'], $r['self_wrong'], $r['at'], $k]);
        $pdo->prepare('DELETE FROM rita_trust_method WHERE src = ?')->execute([$r['src']]);
    }
}

function head(PDO $pdo, string $id): string
{
    static $cache = [];
    if (!isset($cache[$id])) {
        $st = $pdo->prepare('SELECT head FROM rita_concept WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $cache[$id] = (string)($st->fetchColumn() ?: $id);
    }
    return $cache[$id];
}

/** Строка знания по-человечески — так её читает проверяющий. */
function render(PDO $pdo, string $t, array $r): string
{
    $src = trim((string)($r['trust_src'] ?? ''));
    $note = trim((string)($r['trust_note'] ?? ''));
    $tail = ($src !== '' ? " [способ: {$src}" : ' [') . ($note !== '' ? "; {$note}" : '') . ']';
    if ($t === 'rita_relation') {
        $neg = in_array((string)($r['polarity'] ?? '+'), ['-', '0'], true) ? ' не' : '';
        return head($pdo, (string)$r['subj']) . " —{$neg} " . $r['rel'] . ' — ' . head($pdo, (string)$r['obj']) . $tail;
    }
    if ($t === 'rita_concept') return 'понятие «' . ($r['head'] ?? '') . '» (' . ($r['class'] ?? '') . ', ' . ($r['id'] ?? '') . ')' . $tail;
    if ($t === 'rita_essence' && trim((string)($r['note_ru'] ?? '')) !== '') return head($pdo, (string)$r['concept']) . ': ' . $r['note_ru'] . $tail;
    $parts = [];
    foreach ($r as $c => $v) {
        if ($c === 'rowid' || array_key_exists($c, RitaTrust::COLS) || $v === null || $v === '') continue;
        $parts[] = "{$c}=" . mb_substr((string)$v, 0, 120);
    }
    return mb_substr("{$t}: " . implode('; ', $parts), 0, 400) . $tail;
}

/** Порядок таблиц для проверки: картина мира и знания из прочитанного — первыми (на них опирается ответ). */
function reviewTables(PDO $pdo): array
{
    $all = RitaTrust::tables($pdo);
    $first = ['rita_relation', 'rita_concept', 'rita_essence', 'rita_sense'];
    $rest = array_values(array_diff($all, $first));
    usort($rest, static fn($a, $b) => [!str_starts_with($a, 'rita_know_'), $a] <=> [!str_starts_with($b, 'rita_know_'), $b]);
    return array_values(array_merge(array_intersect($first, $all), $rest));
}

function hasRowid(PDO $pdo, string $t): bool
{
    try { $pdo->query("SELECT rowid FROM {$t} LIMIT 1"); return true; } catch (Throwable) { return false; }
}

switch ($cmd) {
    case 'migrate': {
        $n = RitaTrust::ensure($pdo);
        // Уже имеющееся: одобренное супервизором — 3; выученное без супервизора (слой сеанса машины) — 0;
        // выведенное правилами — 1; остальное из исходных баз — 2.
        $c3 = $c0 = 0;
        foreach (RitaSync::LAYERS as $file => $tables) {
            foreach ($tables as [$t, $where]) {
                if (!in_array('trust_level', RitaTrust::columns($pdo, $t), true)) continue;
                $lvl = str_starts_with($file, '20-') ? 3 : 0;
                $src = $lvl === 3 ? 'supervisor' : 'memory';
                $from = in_array('source', RitaTrust::columns($pdo, $t), true) ? "COALESCE(NULLIF(source, ''), '{$src}')" : "'{$src}'";
                $k = $pdo->exec("UPDATE {$t} SET trust_level = {$lvl}, trust_src = COALESCE(trust_src, {$from}) WHERE trust_level IS NULL AND ({$where})");
                if ($lvl === 3) $c3 += $k; else $c0 += $k;
            }
        }
        $c1 = RitaTrust::mark($pdo, 1, 'rule', array_values(array_filter(RitaTrust::tables($pdo), static fn($t) => $t === 'rita_derived')));
        $c2 = RitaTrust::mark($pdo, 2, 'kb');
        printf("таблиц знаний: %d; размечено: проверено %d, выведено правилами %d, из исходных баз %d, записала сама %d\n", $n, $c3, $c1, $c2, $c0);
        break;
    }
    case 'stats': {
        $lv = [];
        $zero = [];
        foreach (RitaTrust::stats($pdo) as $t => $by) {
            foreach ($by as $l => $k) $lv[$l] = ($lv[$l] ?? 0) + $k;
            if (($by['0'] ?? 0) + ($by['null'] ?? 0) > 0) $zero[$t] = ($by['0'] ?? 0) + ($by['null'] ?? 0);
        }
        ksort($lv);
        foreach ($lv as $l => $k) printf("уровень %-5s %-28s %d\n", $l, RitaTrust::LEVELS[(int)$l][0] ?? 'не размечено', $k);
        arsort($zero);
        echo "\nнепроверенное по таблицам:\n";
        foreach (array_slice($zero, 0, 15, true) as $t => $k) printf("  %-36s %d\n", $t, $k);
        $wdz = (int)$pdo->query('SELECT COUNT(*) FROM rita_trust_wd WHERE trust = 0')->fetchColumn();
        $wdo = (int)$pdo->query('SELECT COUNT(*) FROM rita_trust_wd WHERE trust >= 2')->fetchColumn();
        printf("\nВикиданные: сомнительных %d, подтверждено вторым источником %d\n", $wdz, $wdo);
        require_once 'Rita/var/code/cipher/kb_trust.php';
        echo "\nточность способов учёбы:\n", trCalib($dbPath), "\n";
        break;
    }
    case 'self': {
        require_once 'Rita/var/code/cipher/kb_trust.php';
        echo trSelf($dbPath, $wd, (int)($opt['limit'] ?? 5000)), "\n";
        // Совпавшее с опровергнутым — убрать: отрицательный пример не даёт выучить ошибку заново.
        $del = 0;
        foreach ($pdo->query("SELECT rowid, * FROM rita_relation WHERE trust_level = -1")->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $st = $pdo->prepare('SELECT 1 FROM rita_trust_refuted WHERE tbl = ? AND k = ?');
            $st->execute(['rita_relation', refKey('rita_relation', $r)]);
            if ($st->fetchColumn()) { $pdo->prepare('DELETE FROM rita_relation WHERE rowid = ?')->execute([$r['rowid']]); $del++; }
        }
        if ($del) echo "убрано совпавшего с опровергнутым: {$del}\n";
        break;
    }
    case 'wd': {
        require_once 'Rita/var/code/cipher/kb_trust.php';
        echo trWd($dbPath, $wd, (int)($opt['limit'] ?? 2000)), "\n";
        break;
    }
    case 'export': {
        $limit = (int)($opt['limit'] ?? 300);
        $control = (int)($opt['control'] ?? 15);
        $ids = [];
        $lines = [];
        // Активное обучение: противоречия первыми, затем способы учёбы с большей долей ошибок, затем остальное.
        $err = [];
        foreach ($pdo->query('SELECT src, checked, wrong FROM rita_trust_method')->fetchAll(PDO::FETCH_ASSOC) as $m) $err[$m['src']] = $m['checked'] > 0 ? $m['wrong'] / $m['checked'] : 0.5;
        $cand = [];
        foreach (reviewTables($pdo) as $t) {
            if (count($cand) >= $limit * 3) break;
            if (!in_array('trust_level', RitaTrust::columns($pdo, $t), true) || !hasRowid($pdo, $t)) continue;
            $st = $pdo->query("SELECT rowid, * FROM {$t} WHERE COALESCE(trust_level, 0) = 0 AND COALESCE(trust_note, '') NOT LIKE 'старший не уверен%' ORDER BY COALESCE(trust_note, '') LIKE 'противоречие%' DESC LIMIT " . ($limit * 3));
            foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $p = (str_starts_with((string)($r['trust_note'] ?? ''), 'противоречие') ? 2 : 0) + ($err[methodKey((string)($r['trust_src'] ?? ''))] ?? 0.5);
                $cand[] = [$p, "t:{$t}:{$r['rowid']}", render($pdo, $t, $r)];
            }
        }
        usort($cand, static fn($a, $b) => $b[0] <=> $a[0]);
        foreach (array_slice($cand, 0, $limit) as [, $id, $text]) { $ids[] = $id; $lines[] = "{$id}\t{$text}"; }
        // Сомнения в Викиданных.
        $wdOk = is_file($wd);
        $g = $wdOk ? new PDO('sqlite:' . $wd) : null;
        foreach ($pdo->query("SELECT q, p, val, note FROM rita_trust_wd WHERE trust = 0 LIMIT " . max(20, intdiv($limit, 5)))->fetchAll(PDO::FETCH_ASSOC) as $w) {
            $label = '';
            if ($g) { $s = $g->prepare('SELECT label FROM item WHERE q = ?'); $s->execute([$w['q']]); $label = (string)($s->fetchColumn() ?: ''); }
            $id = "wd:{$w['q']}:{$w['p']}:{$w['val']}";
            $ids[] = $id;
            $lines[] = "{$id}\tВикиданные: {$label} ({$w['q']}) {$w['p']} = {$w['val']} [сомнение: {$w['note']}]";
        }
        // Повтор опыта и калибровка: контрольные строки, которые Рита подтвердила сама (уровень 1).
        $ctl = 0;
        foreach ($pdo->query("SELECT rowid, * FROM rita_relation WHERE trust_level = 1 ORDER BY RANDOM() LIMIT {$control}")->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $id = "c:rita_relation:{$r['rowid']}";
            $ids[] = $id;
            $lines[] = "{$id}\t" . render($pdo, 'rita_relation', $r);
            $ctl++;
        }
        if (!$ids) { echo "непроверенного нет\n"; break; }
        $batch = date('Ymd-His');
        @mkdir('Rita/var/review', 0777, true);
        $file = "Rita/var/review/{$batch}.txt";
        $headTxt = "# Партия {$batch}: знания Риты на проверку (строк " . count($ids) . ", из них контрольных {$ctl}).\n"
            . "# Верни ТОЛЬКО неверные строки, по одной: ID<TAB>-  (неверно, убрать) | ID<TAB>= колонка=значение; …  (исправить; для Викиданных = val=…) | ID<TAB>?  (не уверен).\n"
            . "# Связь «a — rel — b»: исправление — = obj=<id понятия> или = rel=<связь>; понятие можно указать названием: = obj=«название».\n"
            . "# Всё, чего нет в ответе, считается верным. Ответ — в Rita/var/review/{$batch}.answer.txt, затем: php Rita/tools/rita-review.php import {$batch}\n";
        file_put_contents($file, $headTxt . implode("\n", $lines) . "\n");
        $pdo->prepare('REPLACE INTO rita_trust_batch (id, created, file, ids, status) VALUES (?, datetime(\'now\'), ?, ?, \'sent\')')->execute([$batch, $file, json_encode($ids, JSON_UNESCAPED_UNICODE)]);
        printf("партия %s: %d строк (контрольных %d) → %s\n", $batch, count($ids), $ctl, $file);
        break;
    }
    case 'import': {
        $batch = (string)($pos[1] ?? '');
        $row = $pdo->prepare('SELECT * FROM rita_trust_batch WHERE id = ?');
        $row->execute([$batch]);
        $b = $row->fetch(PDO::FETCH_ASSOC);
        if (!$b) { fwrite(STDERR, "нет партии {$batch}\n"); exit(1); }
        $ansFile = (string)($pos[2] ?? "Rita/var/review/{$batch}.answer.txt");
        $ans = [];
        if (is_file($ansFile)) {
            foreach (file($ansFile, FILE_IGNORE_NEW_LINES) as $ln) {
                if (trim($ln) === '' || str_starts_with(ltrim($ln), '#')) continue;
                $p = preg_split('/\t+|\s{2,}/', trim($ln), 2);
                if (count($p) === 2) $ans[trim($p[0])] = trim($p[1]);
            }
        }
        $cnt = ['ok' => 0, 'wrong' => 0, 'fixed' => 0, 'unsure' => 0, 'missing' => 0];
        $meth = static function (string $src, string $what) use ($pdo) {
            $pdo->prepare('INSERT OR IGNORE INTO rita_trust_method (src) VALUES (?)')->execute([$src]);
            $pdo->prepare("UPDATE rita_trust_method SET {$what} = {$what} + 1, at = datetime('now') WHERE src = ?")->execute([$src]);
        };
        $note = "партия {$batch}";
        $pdo->beginTransaction(); // приём целиком или никак: сбой посередине не оставит полупринятую партию
        foreach (json_decode((string)$b['ids'], true) as $id) {
            $a = $ans[$id] ?? '';
            if (str_starts_with($id, 'wd:')) {
                [, $q, $p, $val] = explode(':', $id, 4) + [3 => ''];
                if ($a === '-' || str_starts_with($a, '=')) {
                    $pdo->prepare('UPDATE rita_trust_wd SET trust = -1, note = note || ? WHERE q = ? AND p = ? AND val = ?')->execute(["; опровергнуто ({$note})", $q, $p, $val]);
                    if (preg_match('/val=(.+)$/u', $a, $m)) $pdo->prepare("INSERT OR REPLACE INTO rita_trust_wd (q, p, val, trust, note, at) VALUES (?, ?, ?, 3, ?, datetime('now'))")->execute([$q, $p, trim($m[1]), "исправлено старшим ({$note})"]);
                    $cnt[$a === '-' ? 'wrong' : 'fixed']++;
                } elseif ($a === '?') $cnt['unsure']++;
                else { $pdo->prepare('UPDATE rita_trust_wd SET trust = 3, note = note || ? WHERE q = ? AND p = ? AND val = ?')->execute(["; проверено ({$note})", $q, $p, $val]); $cnt['ok']++; }
                continue;
            }
            [$kind, $t, $rid] = explode(':', $id, 3);
            $st = $pdo->prepare("SELECT rowid, * FROM {$t} WHERE rowid = ?");
            $st->execute([(int)$rid]);
            $r = $st->fetch(PDO::FETCH_ASSOC);
            if (!$r) { $cnt['missing']++; continue; }
            $src = methodKey((string)($r['trust_src'] ?? ''));
            $cols = RitaTrust::columns($pdo, $t);
            $confirm = in_array('status', $cols, true) && in_array($t, ['rita_concept', 'rita_relation'], true) ? ", status = 'confirmed'" : '';
            if ($a === '-') {
                $pdo->prepare('REPLACE INTO rita_trust_refuted (tbl, k, row, note, at) VALUES (?, ?, ?, ?, datetime(\'now\'))')->execute([$t, refKey($t, $r), json_encode($r, JSON_UNESCAPED_UNICODE), "опровергнуто ({$note})"]);
                $pdo->prepare("DELETE FROM {$t} WHERE rowid = ?")->execute([(int)$rid]);
                $meth($src, 'checked'); $meth($src, 'wrong');
                if ($kind === 'c') $meth($src, 'self_wrong');
                $cnt['wrong']++;
            } elseif (str_starts_with($a, '=')) {
                $set = [];
                $vals = [];
                foreach (preg_split('/;\s*/u', trim(substr($a, 1))) as $kv) {
                    if (!preg_match('/^([a-z_0-9]+)\s*=\s*(.*)$/u', trim($kv), $m) || !in_array($m[1], $cols, true)) continue;
                    $v = trim($m[2]);
                    // Понятие названием «…» → его id.
                    if (preg_match('/^«(.+)»$/u', $v, $h)) { $s = $pdo->prepare('SELECT id FROM rita_concept c WHERE head = ? ORDER BY (SELECT COUNT(*) FROM rita_relation WHERE subj = c.id) DESC, id LIMIT 1'); $s->execute([$h[1]]); $v = (string)($s->fetchColumn() ?: $h[1]); }
                    $set[] = "{$m[1]} = ?";
                    $vals[] = $v;
                }
                if ($set) {
                    $pdo->prepare('REPLACE INTO rita_trust_refuted (tbl, k, row, note, at) VALUES (?, ?, ?, ?, datetime(\'now\'))')->execute([$t, refKey($t, $r), json_encode($r, JSON_UNESCAPED_UNICODE), "исправлено ({$note})"]);
                    $vals[] = "исправлено старшим ({$note})";
                    $vals[] = (int)$rid;
                    try {
                        $pdo->prepare("UPDATE {$t} SET " . implode(', ', $set) . ", trust_level = 3, trust_note = ?{$confirm} WHERE rowid = ?")->execute($vals);
                    } catch (PDOException $e) {
                        // Исправленное уже есть отдельной строкой (уникальный ключ): эта строка просто неверна — убрать.
                        if ($e->getCode() !== '23000') throw $e;
                        $pdo->prepare("DELETE FROM {$t} WHERE rowid = ?")->execute([(int)$rid]);
                    }
                }
                $meth($src, 'checked'); $meth($src, 'fixed'); $meth($src, 'wrong');
                if ($kind === 'c') $meth($src, 'self_wrong');
                $cnt['fixed']++;
            } elseif ($a === '?') {
                $pdo->prepare("UPDATE {$t} SET trust_note = ? WHERE rowid = ?")->execute(["старший не уверен ({$note})", (int)$rid]);
                $cnt['unsure']++;
            } else {
                $pdo->prepare("UPDATE {$t} SET trust_level = 3, trust_note = ?{$confirm} WHERE rowid = ?")->execute(["проверено ({$note})", (int)$rid]);
                $meth($src, 'checked');
                if ($kind === 'c') $meth($src, 'self_ok');
                $cnt['ok']++;
            }
        }
        $pdo->commit();
        $res = json_encode($cnt, JSON_UNESCAPED_UNICODE);
        $pdo->prepare("UPDATE rita_trust_batch SET status = 'done', result = ? WHERE id = ?")->execute([$res, $batch]);
        // Проверенное — в общую память машин (одобренное супервизором уходит в 20-learned-world).
        try { (new RitaSync($mem, RitaMemory::memoryRoot() . '/' . RitaMemory::machine(), true))->export(); } catch (Throwable $e) { fwrite(STDERR, 'выгрузка: ' . $e->getMessage() . "\n"); }
        printf("партия %s: верно %d, убрано %d, исправлено %d, не уверен %d, строк уже нет %d\n", $batch, $cnt['ok'], $cnt['wrong'], $cnt['fixed'], $cnt['unsure'], $cnt['missing']);
        break;
    }
    default:
        fwrite(STDERR, "команды: migrate | stats | self | wd | export | import <партия> [ответ]\n");
        exit(2);
}
