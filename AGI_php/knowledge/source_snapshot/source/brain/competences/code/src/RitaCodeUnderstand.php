<?php
declare(strict_types=1);

/**
 * Понимание просьбы о программе (Rita/docs/48-COMPETENCES.md, раздел 3): текст → что строить. Только по данным навыка:
 * словарь rc_code_word (основы слов: языки, действия, поля с типами, предметы учёта), названия и слова алгоритмов
 * rc_code_algo, запасной словарь имён наследия rcx_word. Ничего не выдумывает: незнакомое поле — имя по звучанию и
 * вопрос человеку; ничего не понятно — вопрос вместо проекта (правило плана nothing).
 *
 * → { langs, entity: {id, label, plural}|null, fields: [{name, type, label, known}], ops, storage, iface, algos, structs,
 *     families, all, unknown_fields, trace: [строки — как поняла] }
 */
final class RitaCodeUnderstand
{
    private const TRANSLIT = ['а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
        'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f',
        'х' => 'h', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya'];
    /** Служебные слова: в перечне полей не поля. */
    private const STOP = ['и', 'или', 'а', 'с', 'со', 'в', 'во', 'на', 'по', 'для', 'у', 'о', 'об', 'к', 'из', 'от', 'до', 'же', 'ли', 'не', 'это',
        'каждой', 'каждого', 'каждая', 'каждый', 'её', 'ее', 'его', 'их', 'там', 'так', 'чтобы', 'можно', 'нужно', 'надо', 'должна', 'должен', 'будет',
        'также', 'ещё', 'еще', 'тоже', 'которые', 'который', 'которая', 'такие', 'как', 'напиши', 'сделай', 'создай', 'программу', 'программа',
        'приложение', 'приложения', 'проект', 'код'];

    public static function read(RitaMemory $mem, string $text): array
    {
        $low = mb_strtolower($text);
        $sentences = preg_split('/[.!?;\n]+/u', $low) ?: [$low];
        $tokens = self::tokens($low);
        $words = $mem->rows('SELECT * FROM rc_code_word ORDER BY weight DESC, LENGTH(stem) DESC');
        $hit = static function (string $stem, array $toks) : bool {
            return self::match($stem, $toks) !== null;
        };
        $trace = [];
        $u = ['langs' => [], 'entity' => null, 'fields' => [], 'ops' => [], 'storage' => null, 'iface' => null, 'algos' => [], 'structs' => [],
            'families' => [], 'all' => false, 'arch' => [], 'unknown_fields' => [], 'trace' => &$trace];

        // 1. Языки, вид проекта, хранение, интерфейс, действия, семейства.
        foreach ($words as $w) {
            if (!in_array($w['kind'], ['lang', 'arch', 'storage', 'iface', 'op', 'family', 'all'], true)) continue;
            $at = self::match($w['stem'], $tokens);
            if ($at === null) continue;
            switch ($w['kind']) {
                case 'lang':
                    $langs = $w['target'] === '*' ? array_column($mem->rows('SELECT id FROM rc_code_lang ORDER BY id'), 'id') : [$w['target']];
                    foreach ($langs as $l) if (!in_array($l, $u['langs'], true)) $u['langs'][] = $l;
                    break;
                case 'arch': $u['arch'][$w['target']] = true; break;
                case 'storage': $u['storage'] ??= $w['target']; break;
                case 'iface': $u['iface'] ??= $w['target']; break;
                case 'op': if (!in_array($w['target'], $u['ops'], true)) $u['ops'][] = $w['target']; break;
                case 'family': if (!in_array($w['target'], $u['families'], true)) $u['families'][] = $w['target']; break;
                case 'all': $u['all'] = true; break;
            }
        }
        if ($u['langs'] !== []) $trace[] = 'язык: ' . implode(', ', $u['langs']);

        // 3. Предмет учёта: существительное из словаря (или из словаря имён RCX), если просьба — о записях: слово вида
        //    («учёт», «каталог»), перечень полей или хотя бы два действия над записями.
        $fieldsAt = null;
        foreach ($words as $w) if ($w['kind'] === 'fields' && ($i = self::match($w['stem'], $tokens)) !== null) { $fieldsAt = $fieldsAt === null ? $i : min($fieldsAt, $i); }
        if (preg_match('/:\s*\S/u', $low) && $fieldsAt === null) {
            // «учёт книг: название, автор» — перечень после двоеточия
            // Перечень — после последнего двоеточия: «на питоне: учёт фильмов: название, год» (D-565m).
            $before = mb_substr($low, 0, mb_strrpos($low, ':'));
            $fieldsAt = count(self::tokens($before)) - 1;
        }
        $recordWords = [];
        $recordOps = array_intersect($u['ops'], ['add', 'remove', 'update', 'flag', 'find']);
        $isRecords = isset($u['arch']['records']) || $fieldsAt !== null || count($recordOps) >= 2;
        if ($isRecords) {
            foreach ($tokens as $i => $t) {
                if ($fieldsAt !== null && $i > $fieldsAt) break;
                foreach ($words as $w) {
                    if ($w['kind'] !== 'noun' || self::match($w['stem'], [$t]) === null) continue;
                    $u['entity'] = ['id' => $w['target'], 'label' => $w['label'] ?? $t, 'plural' => self::plural($w['target']), 'phrase' => self::phrase($tokens, $i, $words)];
                    break 2;
                }
            }
            if ($u['entity'] === null) {
                // Незнакомое существительное после слова вида — словарь имён наследия RCX.
                foreach ($tokens as $i => $t) {
                    if ($fieldsAt !== null && $i > $fieldsAt) break;
                    if (in_array($t, self::STOP, true) || mb_strlen($t) < 3) continue;
                    $prev = $tokens[$i - 1] ?? '';
                    $isArch = false;
                    foreach ($words as $w) if ($w['kind'] === 'arch' && self::match($w['stem'], [$prev]) !== null) $isArch = true;
                    if (!$isArch) continue;
                    $en = self::legacyWord($mem, $t);
                    $base = self::baseForm($t);
                    $u['entity'] = ['id' => $en ?? self::translit($base), 'label' => $t, 'plural' => self::plural($en ?? self::translit($base)), 'phrase' => $prev . ' ' . $t];
                    if ($en === null) $u['unknown_fields'][] = $t;
                    break;
                }
            }
            if ($u['entity'] !== null) $trace[] = "предмет учёта: «{$u['entity']['label']}» → {$u['entity']['id']}";
        }

        // 4. Поля: известные слова-поля по всей просьбе; в явном перечне (после «поля», двоеточия) — и незнакомые слова.
        if ($u['entity'] !== null) {
            $seen = [];
            $listTokens = [];
            if ($fieldsAt !== null) {
                foreach ($sentences as $s) {
                    $st = self::tokens($s);
                    $k = null;
                    foreach ($words as $w) if ($w['kind'] === 'fields' && ($j = self::match($w['stem'], $st)) !== null) $k = $k === null ? $j : min($k, $j);
                    if ($k === null && str_contains($s, ':')) $k = count(self::tokens(mb_substr($s, 0, mb_strrpos($s, ':')))) - 1;
                    if ($k !== null) { $listTokens = array_slice($st, $k + 1); break; }
                }
            }
            $add = function (string $name, string $type, string $label, bool $known) use (&$u, &$seen) {
                if (isset($seen[$name]) || $name === $u['entity']['id']) return;
                $seen[$name] = true;
                $u['fields'][] = ['name' => $name, 'type' => $type, 'label' => $label, 'known' => $known];
            };
            foreach ($listTokens as $t) {
                if (in_array($t, self::STOP, true) || mb_strlen($t) < 2) continue;
                $f = self::fieldWord($words, $t);
                if ($f !== null) { $add($f['target'], $f['type'] ?? 'str', $t, true); continue; }
                if (self::isOther($words, $t)) continue;
                $en = self::legacyWord($mem, $t);
                $add($en ?? self::translit($t), 'str', $t, $en !== null);
                if ($en === null) $u['unknown_fields'][] = $t;
            }
            foreach ($tokens as $t) {
                $f = self::fieldWord($words, $t);
                if ($f !== null) $add($f['target'], $f['type'] ?? 'str', $t, true);
            }
            foreach ($tokens as $t) {
                if (self::fieldWord($words, $t) !== null || in_array($t, $listTokens, true)) $recordWords[] = $t;
                foreach ($words as $w) if (in_array($w['kind'], ['op', 'noun', 'arch'], true) && self::match($w['stem'], [$t]) !== null) $recordWords[] = $t;
            }
            if ($u['fields'] !== []) $trace[] = 'поля: ' . implode(', ', array_map(fn($f) => "{$f['label']} → {$f['name']} ({$f['type']})" . ($f['known'] ? '' : ' — не знаю слова'), $u['fields']));
            if ($u['ops'] !== []) $trace[] = 'действия: ' . implode(', ', $u['ops']);
            // «сортировка по году»: поле после «по» у действия сортировки — поле порядка.
            foreach ($tokens as $i => $t) {
                if ($t !== 'по' || !isset($tokens[$i + 1])) continue;
                $f = self::fieldWord($words, $tokens[$i + 1]);
                if ($f !== null && in_array('sort', $u['ops'], true)) $u['sort_field'] ??= $f['target'];
            }
        }
        // 5. Алгоритмы и структуры: полное название в просьбе — сильный признак; слово, которое есть только у одного
        //    алгоритма, — тоже. Из двух названий, где одно часть другого («двоичный поиск» в «двоичном дереве поиска»), —
        //    более полное.
        $algos = $mem->rows("SELECT id, kind, title_ru, words FROM rc_code_algo WHERE kind <> 'internal'");
        $df = [];
        foreach ($algos as $a) foreach (self::stems($a['words']) as $s) $df[$s] = ($df[$s] ?? 0) + 1;
        // Слова полей, действий над записями и предмета учёта — о записях, а не об алгоритме: «приоритет» задачи — не
        // куча, «список контактов» — не связный список, «ширина» стеллажа — не обход в ширину.
        foreach ($tokens as $t) foreach ($words as $w) if ($w['kind'] === 'op' && $w['target'] === 'list' && self::match($w['stem'], [$t]) !== null) $recordWords[] = $t;
        $free = array_values(array_filter($tokens, fn($t) => !in_array($t, $recordWords, true)));
        $found = [];
        foreach ($algos as $a) {
            $title = self::titleStems($a['title_ru']);
            $cover = $title === [] ? 0 : count(array_filter($title, fn($s) => self::match($s, $free) !== null)) / count($title);
            $unique = array_values(array_filter(self::stems($a['words']), fn($s) => ($df[$s] ?? 0) === 1 && mb_strlen($s) >= 3 && self::match($s, $free) !== null));
            if ($cover >= 0.999 || $unique !== []) $found[$a['id']] = ['row' => $a, 'title' => $title, 'full' => $cover >= 0.999, 'unique' => $unique];
        }
        // Нет ни полного названия, ни уникального слова — как человек: самое близкое по смыслу. Доля совпавших основ
        // алгоритма (не меньше двух основ); при равенстве — все равные (человек выберет), не больше трёх.
        if ($found === [] && $free !== []) {
            $best = []; $top = 0.0;
            foreach ($algos as $a) {
                $st = array_values(array_filter(self::stems($a['words']), fn($s) => mb_strlen($s) >= 3));
                $hit = count(array_filter($st, fn($s) => self::match($s, $free) !== null));
                if ($hit < 2 || $st === []) continue;
                $score = $hit / count($st);
                if ($score > $top + 1e-9) { $top = $score; $best = [$a]; } elseif (abs($score - $top) < 1e-9) $best[] = $a;
            }
            if ($best !== [] && count($best) <= 3) foreach ($best as $a) $found[$a['id']] = ['row' => $a, 'title' => self::titleStems($a['title_ru']), 'full' => false, 'near' => true,
                'unique' => array_values(array_filter(self::stems($a['words']), fn($s) => mb_strlen($s) >= 3 && self::match($s, $free) !== null))];
        }
        foreach ($found as $id => $f) {
            foreach ($found as $id2 => $g) {
                if ($id === $id2 || !$f['full'] || !$g['full'] || $f['unique'] !== []) continue;
                if (count($f['title']) < count($g['title']) && array_diff($f['title'], $g['title']) === []) { unset($found[$id]); break; }
            }
        }
        foreach ($found as $id => $f) {
            if ($f['row']['kind'] === 'struct') $u['structs'][] = $id; else $u['algos'][] = $id;
            $trace[] = ($f['row']['kind'] === 'struct' ? 'структура: ' : 'алгоритм: ') . $f['row']['title_ru'] . ' — по ' . ($f['full'] ? 'названию' : 'слову «' . implode('», «', $f['unique']) . '»');
        }

        if ($u['storage']) $trace[] = 'хранение: ' . $u['storage'];
        if ($u['iface']) $trace[] = 'интерфейс: ' . $u['iface'];
        if ($u['families'] !== []) $trace[] = 'виды алгоритмов: ' . implode(', ', $u['families']);
        $u['arch'] = array_keys($u['arch']);
        unset($u['trace']);
        $u['trace'] = $trace;
        return $u;
    }

    /** Признаки понятого для правил плана. */
    public static function features(array $u): array
    {
        $f = [];
        if ($u['entity'] !== null) $f['entity'] = true;
        if ($u['fields'] !== []) $f['fields'] = true;
        foreach ($u['fields'] as $x) {
            if ($x['type'] === 'str') $f['text_fields'] = true;
            if ($x['type'] === 'int' || $x['type'] === 'float') $f['num_fields'] = true;
            if ($x['type'] === 'bool') $f['bool_field'] = true;
        }
        if ($u['unknown_fields'] !== []) $f['unknown_fields'] = true;
        if ($u['ops'] !== []) $f['ops'] = true;
        foreach ($u['ops'] as $o) $f["op:{$o}"] = true;
        if ($u['algos'] !== [] || $u['structs'] !== []) $f['algos'] = true;
        if ($u['structs'] !== []) $f['structs'] = true;
        if ($u['families'] !== []) $f['family'] = true;
        foreach ($u['families'] as $x) $f["family:{$x}"] = true;
        if ($u['all']) $f['all'] = true;
        if ($u['langs'] !== []) $f['lang'] = true;
        if ($u['iface']) { $f['iface'] = true; $f["iface={$u['iface']}"] = true; }
        if ($u['storage']) { $f['storage'] = true; $f["storage={$u['storage']}"] = true; }
        // Архитектура, названная словами просьбы («очередь задач», «чат»), — признак arch:<id> для правил; выбранная
        // правилом раньше — arch_chosen (учёт записей по умолчанию тогда не нужен).
        foreach ($u['arch_words'] ?? [] as $a) $f["arch:{$a}"] = true;
        if (array_diff($u['arch_chosen'] ?? [], ['records', 'library']) !== []) $f['arch_chosen'] = true;
        return $f;
    }

    // ── слова ─────────────────────────────────────────────────────────────────────────────────────────────

    public static function tokens(string $s): array
    {
        preg_match_all('/[\p{L}\p{N}][\p{L}\p{N}\-_]*/u', mb_strtolower($s), $m);
        return $m[0];
    }

    /** Основа совпала: «книг» — начало слова; «вес=» — слово целиком; «список дел» — подряд. → номер слова или null. */
    public static function match(string $stem, array $tokens): ?int
    {
        $parts = preg_split('/\s+/u', trim($stem)) ?: [];
        $n = count($parts);
        for ($i = 0; $i + $n <= count($tokens); $i++) {
            $ok = true;
            foreach ($parts as $k => $p) {
                $t = $tokens[$i + $k];
                $exact = str_ends_with($p, '=');
                $p = rtrim($p, '=');
                if ($exact ? $t !== $p : !str_starts_with($t, $p)) { $ok = false; break; }
            }
            if ($ok) return $i;
        }
        return null;
    }

    private static function stems(string $words): array { return array_values(array_filter(preg_split('/\s+/u', mb_strtolower(trim($words))) ?: [])); }

    /** Основы слов названия: первые четыре буквы слова длиннее двух; скобки — уточнение, не часть названия. */
    public static function titleStems(string $title): array
    {
        $t = (string)preg_replace('/\([^)]*\)/u', '', mb_strtolower($title));
        $out = [];
        foreach (self::tokens($t) as $w) if (mb_strlen($w) > 2) $out[] = mb_substr($w, 0, 4);
        return array_values(array_unique($out));
    }

    private static function fieldWord(array $words, string $t): ?array
    {
        foreach ($words as $w) if ($w['kind'] === 'field' && self::match($w['stem'], [$t]) !== null) return $w;
        return null;
    }

    /** Слово значит что-то другое (действие, хранение, язык) — в перечне полей не поле. */
    private static function isOther(array $words, string $t): bool
    {
        foreach ($words as $w) if (in_array($w['kind'], ['op', 'storage', 'iface', 'lang', 'arch', 'fields', 'noun'], true) && self::match($w['stem'], [$t]) !== null) return true;
        return false;
    }

    /** Английское имя из словаря имён наследия RCX: основа русского слова — начало слова просьбы. */
    private static function legacyWord(RitaMemory $mem, string $t): ?string
    {
        try {
            $best = null; $len = 0;
            foreach ($mem->rows('SELECT word_ru, words_en FROM rcx_word') as $r) {
                $stem = (string)preg_replace('/[аяоеьйыиу]$/u', '', $r['word_ru']);
                if (mb_strlen($stem) >= 3 && str_starts_with($t, $stem) && mb_strlen($t) - mb_strlen($stem) <= 3 && mb_strlen($stem) > $len) {
                    $best = trim(explode(' ', $r['words_en'])[0]); $len = mb_strlen($stem);
                }
            }
            return $best !== null && preg_match('/^[a-z][a-z_]*$/', $best) ? $best : null;
        } catch (PDOException) {
            return null;
        }
    }

    /** Незнакомое слово без падежного окончания: «стеллажей» → «стеллаж» (для имени по звучанию). */
    public static function baseForm(string $w): string
    {
        return mb_strlen($w) > 5 ? (string)preg_replace('/(ами|ями|ов|ев|ей|ах|ях|ам|ям|ом|ем|ы|и|а|я|у|ю|е)$/u', '', $w) : $w;
    }

    public static function translit(string $w): string
    {
        $s = strtr(mb_strtolower($w), self::TRANSLIT);
        $s = trim((string)preg_replace('/[^a-z0-9]+/', '_', $s), '_');
        return $s !== '' && !ctype_digit($s[0]) ? $s : 'f_' . $s;
    }

    /** Название проекта словами просьбы: слово вида и предмет («учёт книг»); без слова вида — сам предмет. */
    private static function phrase(array $tokens, int $i, array $words): string
    {
        $prev = $tokens[$i - 1] ?? '';
        foreach ($words as $w) if ($w['kind'] === 'arch' && self::match($w['stem'], [$prev]) !== null) return ($w['label'] ?? $prev) . ' ' . $tokens[$i];
        return $tokens[$i];
    }

    public static function plural(string $en): string
    {
        if (preg_match('/(s|x|ch|sh)$/', $en)) return $en . 'es';
        if (preg_match('/(lf|af|if)$/', $en)) return substr($en, 0, -1) . 'ves';
        if (str_ends_with($en, 'fe')) return substr($en, 0, -2) . 'ves';
        if (preg_match('/[^aeiou]y$/', $en)) return substr($en, 0, -1) . 'ies';
        return $en . 's';
    }
}
