<?php
declare(strict_types=1);

require_once __DIR__ . '/../../knowledge/rules/RitaMachineDb.php';

/**
 * Порождение (08-GENERATION): пункт смыслового плана → конструкция предложения → леммы → формы слов → текст.
 *
 * Конструкция — строки rita_construction: места по порядку и требования к формам. Готовых фраз нет: каждое слово
 * выбрано по понятию (rita_concept.head/mods/tail, rita_sense) и поставлено в форму, которую требует место:
 * падеж, число, согласование прилагательного с главным словом, лицо и род глагола по подлежащему, форма
 * существительного после числа (программа машины speak.count_form, запасной путь — таблица). Каждая поставленная форма проверяется
 * обратным разбором: Рита читает собственное слово своим же анализатором.
 */
final class RitaSpeak
{
    /** @var list<array{lemma: string, form: string}> формы для обратной проверки */
    private array $made = [];

    public function __construct(private RitaWord $word, private RitaWorld $world, private RitaBranch $branch,
        private RitaMemory $mem, private RitaTrace $trace, private string $lang = 'ru') {}

    /**
     * @param array{roles?: array<string, mixed>, values?: array<string, mixed>} $item
     * @param array{speaker: string, addressee: string} $ctx
     */
    public function realize(string $cid, array $item, array $ctx): string
    {
        $rows = $this->mem->rows('SELECT * FROM rita_construction WHERE lang = ? AND id = ? ORDER BY n', [$this->lang, $cid]);
        if ($rows === []) throw new RuntimeException("Нет конструкции {$cid}");
        $this->trace->read("rita_construction:{$this->lang}|{$cid}");
        $toks = [];
        foreach ($rows as $r) {
            [$kind, $arg] = array_pad(explode(':', (string)$r['slot'], 2), 2, '');
            $req = self::req((string)$r['req']);
            $roleVal = $item['roles'][$arg] ?? $item['values'][$arg] ?? null;
            if ($r['need'] === 'opt' && in_array($kind, ['c', 'l', 's', 'n', 'q', 'e'], true) && ($roleVal === null || $roleVal === [] || $roleVal === '')) continue;
            if ($r['need'] === 'opt' && isset($req['if']) && empty($item['roles'][$req['if']] ?? $item['values'][$req['if']] ?? null)) continue;
            $before = count($toks);
            switch ($kind) {
                case 'w': $toks[] = $arg; break;
                case 'p': $toks[] = ['p', $arg]; break;
                case 'c':
                    $num = ($req['num'] ?? 'sg') === 'count' ? ((($item['values']['count'] ?? [1])[0] ?? 1) > 1 ? 'pl' : 'sg') : ($req['num'] ?? 'sg');
                    $toks[] = $this->phrase((string)$item['roles'][$arg], $req['case'] ?? 'nom', $num, $this->modsOf($item, $req));
                    break;
                case 'l': $toks[] = $this->listOf((array)$item['roles'][$arg], $req, (array)($item['values']['qty'] ?? []), (array)($item['values']['counts'] ?? [])); break;
                case 's': $toks[] = (string)$item['values'][$arg]; break;
                case 'q': $toks[] = '«' . $item['values'][$arg] . '»'; break;
                case 'pr': $toks[] = $this->pronoun($arg, $req['case'] ?? 'nom'); break;
                case 'pn':  // он / она / оно — по роду понятия роли
                    $g = $this->genderOf((string)($item['roles'][$arg] ?? '')) ?? 'm';
                    $toks[] = $this->form(['m' => 'он', 'f' => 'она', 'n' => 'оно'][$g] ?? 'он', ($req['case'] ?? 'nom') . '_sg');
                    break;
                case 'loc':   // место сцены: предлог и имя места в падеже предлога — «на столе», «под окном»
                    $pl = (array)$item['values'][$arg];
                    $toks[] = $pl['prep'] . ' ' . $this->phrase((string)$pl['concept'], in_array($pl['prep'], ['в', 'на'], true) && $pl['gram'] === 'prep' ? 'loc' : (string)$pl['gram']);
                    break;
                case 'a':   // свойства-прилагательные, согласованные с понятием роли: «зелёная», «большой и красный»
                    $g = $this->genderOf((string)($item['roles'][$req['agree'] ?? 'theme'] ?? '')) ?? 'm';
                    $adj = array_map(function ($p) use ($g) {
                        $l = str_starts_with((string)$p, 'lex:') ? substr((string)$p, 4) : (string)($this->world->concept((string)$p)['head'] ?? $p);
                        return $this->form($l, 'nom_sg_' . $g);
                    }, (array)$item['roles'][$arg]);
                    $last = array_pop($adj);
                    $toks[] = $adj === [] ? (string)$last : implode(', ', $adj) . ' и ' . $last;
                    break;
                case 'x':   // лемма — сама запись места или значение роли плана: x:action → лемма из values.action
                    $lemma = is_string($item['values'][$arg] ?? null) ? $item['values'][$arg] : $arg;
                    $toks[] = $this->form($lemma, $this->gramFor($lemma, $req, $item));
                    break;
                case 'v': $toks[] = $this->verb(is_string($item['values'][$arg] ?? null) ? $item['values'][$arg] : $arg, $req, $item, $ctx); break;
                case 'n': $toks[] = $this->counted((array)$item['values'][$arg], (string)$item['roles'][$req['noun']])
                    ; break;
                case 'e':   // событие картины мира — придаточное «идёт дождь»; список событий — через запятую и союз
                    $evs = isset($item['values'][$arg]['ev']) ? [$item['values'][$arg]] : (array)$item['values'][$arg];
                    $cl = array_map(fn($e) => $this->clause($e), $evs);
                    $last = array_pop($cl);
                    $toks[] = $cl === [] ? $last : implode(', ', $cl) . ' ' . ($req['conj'] ?? 'и') . ' ' . $last;
                    break;
                default: throw new RuntimeException("Конструкция {$cid}#{$r['n']}: место «{$kind}»");
            }
            if (isset($req['cap']) && count($toks) > $before && is_string($toks[$before])) {
                $toks[$before] = mb_strtoupper(mb_substr($toks[$before], 0, 1)) . mb_substr($toks[$before], 1);
            }
        }
        return self::join($toks);
    }

    /** Формы, поставленные с начала реплики, и сброс списка. */
    public function takeMade(): array { $m = $this->made; $this->made = []; return $m; }

    /** Обратная проверка: каждую поставленную форму анализатор узнаёт как ту же лемму. → список расхождений */
    public function reverseCheck(array $made): array
    {
        $bad = [];
        foreach ($made as $m) {
            $ok = false;
            foreach ($this->word->analyze($m['form']) as $a) if (RitaWord::norm((string)$a['lemma']) === RitaWord::norm((string)$m['lemma'])) { $ok = true; break; }   // «ё» и «е» — одна буква
            if (!$ok) $bad[] = "{$m['lemma']}→{$m['form']}";
        }
        return $bad;
    }

    /** Имя понятия в нужной форме: согласуемые слова + главное + зависимые. */
    public function phrase(string $concept, string $case, string $num = 'sg', array $extraMods = []): string
    {
        $c = $this->world->concept($concept);
        if ($c === null && str_starts_with($concept, 'lex:')) {
            // Слово без контейнера в графе: имя — сама лемма в нужной форме.
            $l = $this->word->lemma(substr($concept, 4));
            $c = ['class' => ($l['pos'] ?? '') === 'VERB' ? 'action' : 'object', 'head' => substr($concept, 4), 'mods' => '', 'tail' => '', 'gender' => $l['gender'] ?? null];
        }
        if ($c === null && str_starts_with($concept, 'word:')) return substr($concept, 5);   // слово без словаря — как сказано
        if ($c === null) return $concept;
        $this->trace->read("rita_concept:{$concept}");
        return $this->phraseOf($c, $case, $num, $extraMods);
    }

    /**
     * Имя по записи понятия (класс, главное слово, признаки, хвост, род) без обращения к картине мира: им же проверяется
     * исправленное имя обратным ходом (Rita/tools/fix-names.php, E-101).
     */
    public function phraseOf(array $c, string $case, string $num = 'sg', array $extraMods = []): string
    {
        $head = (string)$c['head'];
        $lemma = $this->word->lemma($head);
        if ($c['class'] === 'action') {
            $parts = [$this->form($head, 'inf')];
        } else {
            $gender = (string)($lemma['gender'] ?? $c['gender'] ?? 'm');
            $anim = (int)($lemma['anim'] ?? 0);
            $parts = [];
            $mods = array_merge($extraMods, array_filter(explode(' ', (string)$c['mods'])));
            // Местный падеж («в лесу») — у главного слова; согласуемые слова — в предложном («в густом лесу»).
            $loc = $case === 'loc';
            if ($loc) $case = 'prep';
            foreach ($mods as $m) {
                $mc = $case === 'acc' && $anim === 1 && ($num === 'pl' || $gender === 'm') ? 'gen' : $case;
                $parts[] = $this->form($m, $num === 'pl' ? "{$mc}_pl" : "{$mc}_sg_{$gender}");
            }
            $parts[] = $lemma === null ? $head : $this->form($head, $loc && $num === 'sg' ? 'loc_sg' : "{$case}_{$num}");
        }
        foreach (array_filter(explode(' ', (string)$c['tail'])) as $t) {
            [$w, $g] = array_pad(explode(':', $t, 2), 2, null);
            $parts[] = $g === null ? $w : $this->form($w, $g);
        }
        return implode(' ', $parts);
    }

    /**
     * Событие словами: участник (если речь о его виде — сама тема: «кошка бегает по лужам»; с владельцем — «шерсть
     * кошки»), глагол в лице и числе участника (в прошедшем — в роде), зависимые слова. vfirst или inv — глагол первым.
     * @param array{ev: string, theme?: ?string, owner?: ?string, tense?: string, inv?: bool, nosubj?: bool, impers?: bool, neg?: bool} $e
     */
    public function clause(array $e): string
    {
        $ev = $this->world->event((string)$e['ev']);
        if ($ev === null) return (string)$e['ev'];
        $this->trace->read("rita_event:{$e['ev']}");
        $subj = (string)$ev['subj'];
        $num = (string)$ev['num'];
        $theme = $e['theme'] ?? null;
        if (is_string($theme) && $theme !== $subj && $this->world->fits($theme, $subj)) { $subj = $theme; $num = 'sg'; }
        $s = $this->phrase($subj, 'nom', $num);
        if (!empty($e['owner'])) $s .= ' ' . $this->phrase((string)$e['owner'], 'gen');
        // verb — «настоящее/прошедшее»: «наступать/наступить» → «наступает», в догадке о прошлом — «наступила».
        [$vPres, $vPast] = array_pad(explode('/', (string)$ev['verb'], 2), 2, null);
        if (($e['tense'] ?? 'pres') === 'past') {
            $v = $this->form($vPast ?? $vPres, $num === 'pl' ? 'past_pl' : 'past_' . ($this->genderOf($subj) ?? 'm'));
        } else {
            $v = $this->form($vPres, $num === 'pl' ? '3p' : '3s');
        }
        $tail = [];
        foreach (array_filter(explode(' ', (string)$ev['tail'])) as $t) {
            [$w, $g] = array_pad(explode(':', $t, 2), 2, null);
            $tail[] = $g === null ? $w : $this->form($w, $g);
        }
        if (!empty($e['neg'])) $v = 'не ' . $v;   // «велосипед не едет»
        if (!empty($e['nosubj'])) return implode(' ', array_merge([$v], $tail));
        // Безличный рассказ о деле без названного участника: «добывают руду», а не «кто-то добывает руду».
        if (!empty($e['impers']) && (string)$ev['subj'] === 'word:кто-то') return implode(' ', array_merge([$this->form($vPres, '3p')], $tail));
        // Глагол вперёд — по данным (vfirst) или по просьбе (inv), но с дополнениями — обычный порядок: «ветер вращает лопасти».
        $words = (int)$ev['vfirst'] === 1 || (!empty($e['inv']) && $tail === []) ? array_merge([$v, $s], $tail) : array_merge([$s, $v], $tail);
        return implode(' ', $words);
    }

    /** Перечисление понятий через запятую и союз; num=auto — множественное, если частей у целого больше одной. */
    /** Имя собственное (по словарю — вид name: Москва, Нью-Дели) — с заглавной буквы в каждой части (D-623m). */
    private function properCase(string $concept, string $text): string
    {
        $head = (string)($this->world->concept($concept)['head'] ?? '');
        $as = $head === '' ? [] : $this->word->analyze($head);
        // Только если обычного значения нет: «павлин», «клин» — и имена, и обычные слова — пишутся строчными.
        if ($as === [] || array_filter($as, fn($a) => ($a['kind'] ?? '') !== 'name') !== []) return $text;
        return mb_convert_case($text, MB_CASE_TITLE, 'UTF-8');
    }

    private function listOf(array $concepts, array $req, array $qty = [], array $counts = []): string
    {
        $num = fn($c) => ($req['num'] ?? 'sg') === 'auto' ? (($qty[$c] ?? 1) > 1 ? 'pl' : 'sg')
            // Вещественное слово во множественное не ставится: «питается рыбами и мёдом», а не «медами».
            : (($req['num'] ?? 'sg') === 'pl' && $this->word->isMass((string)($this->world->concept((string)$c)['head'] ?? '')) ? 'sg' : ($req['num'] ?? 'sg'));
        // Число, названное собеседником, ставится перед словом: «4 стула».
        $items = array_map(fn($c) => isset($counts[$c]) ? $this->counted((array)$counts[$c], (string)$c)
            : $this->properCase((string)$c, $this->phrase((string)$c, $req['case'] ?? 'nom', $num((string)$c))), $concepts);
        // Два понятия с одним именем (двойники разных дорожек: obj:climax и obj:literary_climax) — одно слово в перечне.
        $items = array_values(array_unique($items));
        if (count($items) <= 1) return $items[0] ?? '';
        $last = array_pop($items);
        return implode(', ', $items) . ' ' . ($req['conj'] ?? 'и') . ' ' . $last;
    }

    private function modsOf(array $item, array $req): array
    {
        if (!isset($req['mods'])) return [];
        $out = [];
        foreach ((array)($item['roles'][$req['mods']] ?? []) as $p) {
            if (str_starts_with((string)$p, 'lex:')) { $out[] = substr((string)$p, 4); continue; }   // прилагательное из большого словаря
            $c = $this->world->concept((string)$p);
            if ($c !== null) $out[] = (string)$c['head'];
        }
        return $out;
    }

    private function pronoun(string $who, string $case): string
    {
        return $this->form($who === 'speaker' ? 'я' : 'ты', "{$case}_sg");
    }

    /** Глагол: лицо и число по подлежащему, в прошедшем — род. */
    private function verb(string $lemma, array $req, array $item, array $ctx): string
    {
        $tense = $req['tense'] ?? 'pres';
        if ($tense === 'inf') return $this->form($lemma, 'inf');
        $subj = $req['subj'] ?? 'speaker';
        $num = $req['num'] ?? 'sg';
        if ($tense === 'past') {
            $gender = $subj === 'speaker' ? $this->genderOf($ctx['speaker'])
                : ($subj === 'addressee' ? null : $this->genderOf((string)($item['roles'][$subj] ?? '')));
            return $this->form($lemma, $num === 'pl' ? 'past_pl' : 'past_' . ($gender ?? 'm'));
        }
        $person = match ($subj) { 'speaker' => '1', 'addressee' => '2', default => '3' };
        return $this->form($lemma, $person . ($num === 'pl' ? 'p' : 's'));
    }

    private function genderOf(string $concept): ?string
    {
        if (str_starts_with($concept, 'word:')) return $this->word->lemma(substr($concept, 5))['gender'] ?? 'm';
        if (str_starts_with($concept, 'lex:')) return $this->word->lemma(substr($concept, 4))['gender'] ?? null;
        $c = $this->world->concept($concept);
        if ($c === null) return null;
        return $c['gender'] ?? ($this->word->lemma((string)$c['head'])['gender'] ?? null);
    }

    /**
     * Число и существительное в форме после числа: 1 ножка, 2 ножки, 5 ножек. Форму выбирает программа минимальной машины
     * speak.count_form из памяти (Rita/docs/03-MACHINE.md); нет программы или она не смогла — таблица speak.count_form.
     * Что обе дают одно и то же, проверяет Rita/tests/rita-machine.test.mjs.
     */
    private function counted(array $frac, string $concept): string
    {
        $text = RitaArith::text($frac);
        $c = $this->world->concept($concept);
        $head = (string)($c['head'] ?? (str_starts_with($concept, 'lex:') ? substr($concept, 4) : $concept));
        if ($frac[1] !== 1) return $text . ' ' . $this->form($head, 'gen_sg');
        $n = abs($frac[0]);
        $r = $n <= RitaMachineText::INT_MAX ? RitaMachineDb::call($this->mem, $this->trace, 'speak.count_form', ['n' => $n]) : null;
        $gram = ($r['status'] ?? null) === 'ok' && is_string($r['outputs']['gram'] ?? null) ? $r['outputs']['gram']
            : $this->branch->decide('speak.count_form', ['n10' => $n % 10, 'n100' => $n % 100])['value'];
        return $text . ' ' . $this->form($head, $gram);
    }

    private function gramFor(string $lemma, array $req, array $item): string
    {
        if (isset($req['gram'])) return $req['gram'];
        if (isset($req['agree'])) {
            $g = $this->genderOf((string)($item['roles'][$req['agree']] ?? '')) ?? 'm';
            return ($req['case'] ?? 'nom') . '_sg_' . $g;
        }
        return ($req['case'] ?? 'nom') . '_' . ($req['num'] ?? 'sg');
    }

    private function form(string $lemma, string $gram): string
    {
        $f = $this->word->inflect($lemma, $gram);
        if ($f === null) return $lemma;
        $this->made[] = ['lemma' => $lemma, 'form' => $f];
        return $f;
    }

    private static function req(string $s): array
    {
        $out = [];
        foreach (preg_split('/[;\s]+/', trim($s)) ?: [] as $kv) {
            if ($kv === '') continue;
            [$k, $v] = array_pad(explode('=', $kv, 2), 2, 'yes');
            $out[$k] = $v;
        }
        return $out;
    }

    /** Склейка: знаки препинания прилипают к предыдущему слову, тире окружено пробелами, первая буква — заглавная. */
    public static function join(array $toks): string
    {
        $s = '';
        foreach ($toks as $t) {
            if (is_array($t)) { $p = $t[1]; $s .= $p === '—' ? ' — ' : $p; continue; }
            if ($t === '') continue;
            $s .= ($s === '' || str_ends_with($s, ' ') || str_ends_with($s, '«')) ? $t : ' ' . $t;
        }
        $s = preg_replace('/\s+/u', ' ', trim($s)) ?? $s;
        $s = preg_replace('/ ([,.?!:;])/u', '$1', $s) ?? $s;
        // Предлог «с» перед стечением согласных — «со»: со стремянкой, со шкафом, со мной.
        $s = preg_replace('/(^|\s)([Сс]) (?=[сзшжщСЗШЖЩ][бвгджзклмнпрстфхцчшщ]|мн)/u', '$1$2о ', $s) ?? $s;
        // «о» перед гласной — «об»: об энергии, об уровне (но «о чём», «о ёжике»).
        $s = preg_replace('/(^|[\s(«])([Оо]) (?=[аоуэиыАОУЭИЫ])/u', '$1$2б ', $s) ?? $s;
        return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);
    }
}
