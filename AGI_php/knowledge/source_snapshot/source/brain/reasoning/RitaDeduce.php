<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';
require_once __DIR__ . '/../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../perception/RitaPerceive.php';

/**
 * Рассуждение по сведениям реплики (Rita/docs/31-DEDUCE.md, D-235p): рабочая память — аналог контекста большой модели,
 * поэтому всё, что человек сказал в реплике, участвует в выводе вместе с картиной мира. Три машины вывода:
 *
 *   классы    «Все люди смертны. Сократ — человек. Смертен ли Сократ?» — включение классов, свойства по наследству,
 *             несовместимость («Никакие киты не рыбы»);
 *   условия   «Если идёт дождь, то земля мокрая. Земля сухая. Идёт ли дождь?» — выделение следствия (modus ponens),
 *             отрицание причины по отрицанию следствия (modus tollens), цепочки правил, противоположности слов;
 *   порядок   «Маша выше Пети, а Петя выше Васи. Кто самый высокий?» — транзитивное замыкание сравнений по мере.
 *
 * Принципы Риты: ответ выводится, а не угадывается. Не вывелось — «из сказанного это не следует», и этот исход
 * определён так же, как «да» и «нет»: обратное утверждению («если дождь, то мокро; мокро — значит, был дождь») из
 * условия не следует. Не понятое условие называется вслух, а не молча отбрасывается. Слова-связки, меры сравнения,
 * противоположности и вся речь ответа — данные (Rita/kb/99-brain-deduce.sql); здесь только порядок действий.
 *
 * Слова разных форм сводятся к одному ключу: лемма словаря Риты или, если слова в словаре нет (краткие
 * прилагательные «смертен», выдуманные слова), основа без окончания — детерминированно, без вероятностей.
 */
final class RitaDeduce
{
    private const POS = ['NOUN' => 0, 'VERB' => 1, 'ADJ' => 2, 'ADV' => 3, 'NUM' => 4, 'PRON' => 5, 'PART' => 6, 'CONJ' => 7, 'PREP' => 8];
    private const ENDINGS = ['ыми', 'ими', 'ого', 'его', 'ому', 'ему', 'ами', 'ями', 'ов', 'ев', 'ей', 'ом', 'ем', 'ой', 'ий', 'ый', 'ая', 'яя', 'ое', 'ее',
        'ые', 'ие', 'ых', 'их', 'ую', 'юю', 'ым', 'им', 'ам', 'ям', 'ах', 'ях', 'ь', 'а', 'я', 'о', 'е', 'ы', 'и', 'у', 'ю', 'й'];
    private const MAX_ROUNDS = 20;
    private const MAX_CONTEXT = 12;

    /** @var array<string, string> слово → роль (deduce.word) */
    private array $fw = [];
    /** @var array<string, array{0: string, 1: string}> сравнительная форма → [мера, знак] */
    private array $cmp = [];
    /** @var array<string, string> «мера:знак» → форма */
    private array $cmpForm = [];
    /** @var array<string, array{0: string, 1: string}> ключ прилагательного → [мера, знак] */
    private array $adjDim = [];
    /** @var array<string, string> ключ → ключ противоположного слова */
    private array $anti = [];
    /** @var array<string, list<array>> кеш разборов слова */
    private array $an = [];

    // Состояние одного решения.
    private array $edges = [];      // узел → [[куда, посылка]]: «кит — млекопитающее»
    private array $props = [];      // узел → [[набор ключей, посылка]]: «млекопитающие дышат лёгкими»
    private array $negLabel = [];   // узел → [ключ → посылка]: «никакие киты не рыбы»
    private array $negProp = [];    // узел → [[набор ключей, посылка]]
    private array $facts = [];      // утверждения о ситуации: {keys, pos, text, i}
    private array $rules = [];      // «если … то …»: {p, q, i}
    private array $ord = [];        // мера → [{hi, lo, i}]
    private array $disp = [];       // ключ → имя для ответа
    private array $prem = [];       // номер → текст посылки
    private array $premKeys = [];   // номер → ключи слов посылки (и непонятой тоже): о том ли речь, о чём вопрос
    private array $unparsedKeys = []; // ключи слов непонятых посылок: о чём человек сказал то, что Рита не разобрала

    /** @var array<string, string> лемма глагола → вид связи мира («уметь» → can) */
    private array $verbRel = [];
    /** @var array<string, string> слово речи о знаниях мира: can, cannot, isa, source */
    private array $worldWord = [];
    /** @var array<string, string> ключ слова → лемма (для поиска понятия в картине мира) */
    private array $lemOf = [];
    /** @var array<string, string> ключ словоформы → общий ключ видо-временной формы */
    private array $form = [];
    private ?RitaWorld $world = null;
    private bool $worldTried = false;

    /** @param ?\Closure(): RitaWorld $worldFn картина мира берётся лениво: загрузка всех понятий — только когда вывод до неё дошёл */
    public function __construct(private RitaMemory $mem, private RitaWord $word, private ?\Closure $worldFn = null)
    {
        $rows = fn(string $t): array => $this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$t]);
        foreach ($rows('deduce.word') as $r) $this->fw[self::fold((string)$r['key_name'])] = (string)$r['dir'];
        foreach ($rows('deduce.compare') as $r) {
            [$d, $s] = explode(':', (string)$r['dir']);
            $this->cmp[self::fold((string)$r['key_name'])] = [$d, $s];
            $this->cmpForm["{$d}:{$s}"] = (string)$r['key_name'];
        }
        foreach ($rows('deduce.verb') as $r) $this->verbRel[self::fold((string)$r['key_name'])] = (string)$r['dir'];
        foreach ($rows('deduce.world') as $r) $this->worldWord[(string)$r['key_name']] = (string)$r['dir'];
        foreach ($rows('deduce.adj') as $r) $this->adjDim[$this->wordKey((string)$r['key_name'])] = explode(':', (string)$r['dir']);
        foreach ($rows('deduce.anti') as $r) {
            $a = $this->wordKey((string)$r['key_name']); $b = $this->wordKey((string)$r['dir']);
            // Один признак может иметь несколько физических противопоставлений;
            // первый канон сохраняет прежнюю нормализацию, новые пары не затирают её.
            $this->anti[$a] ??= $b; $this->anti[$b] ??= $a;
        }
        foreach ($rows('deduce.form') as $r) {
            $this->form[$this->wordKey((string)$r['key_name'])] = $this->wordKey((string)$r['dir']);
        }
    }

    // ---------------------------------------------------------------------------------------------------------
    // Вход

    /** Похоже ли на рассуждение: условия в начале, вопрос в конце. Дёшево и без вывода — чтобы не трогать обычный разговор. */
    public function looks(string $text, bool $hasContext = false): bool
    {
        // Одинокий вопрос с «ли» при запомненных условиях сеанса: «А Платон смертен?» — решает solve, на чьих условиях.
        if ($hasContext && preg_match('/^[^.!…;?]+\?\s*$/u', trim($text))) return $this->hasAsk(self::fold($text));
        // Дешёвый отбор по тексту: условия, потом вопрос, и в условиях слово-признак. Разбор слов — только после него,
        // чтобы обычный разговор не платил за рассуждение.
        $low = self::fold($text);
        if (!preg_match('/[.!…;]\s*[^.!…;?]+\?\s*$/u', $low)) return false;
        $hit = false;
        foreach ($this->fw as $w => $role) if (in_array($role, ['all', 'no', 'if'], true) && str_contains($low, $w)) { $hit = true; break; }
        if (!$hit) foreach ($this->cmp as $f => $_) if (str_contains($low, $f)) { $hit = true; break; }
        // Без слов-признаков — условия «Мурка — кошка. Умеет ли Мурка мурлыкать?»: решает картина мира, поэтому вопрос
        // должен быть с «ли»; найдётся ли ответ в мире, показывает solve.
        if (!$hit && !$this->hasAsk($low)) return false;
        $ss = $this->sentences($text);
        if (count($ss) < 2 || $ss[count($ss) - 1]['end'] !== '?') return false;
        $mark = false;
        foreach (array_slice($ss, 0, -1) as $s) {
            if ($s['end'] === '?') return false;
            foreach ($s['toks'] as $t) if (in_array($t['role'], ['all', 'no', 'if'], true) || ($t['t'] === 'word' && isset($this->cmp[$t['low']]))) $mark = true;
        }
        return $mark || !$hit;
    }

    /**
     * Вопрос без частицы после посылок: «Все люди смертны. Сократ человек. Сократ смертен?» — сказуемое может стоять и
     * первым, и последним словом; пробуются обе записи с частицей (слово — данные, rita_order mathformal.word).
     * @return list<string>
     */
    public function rewrites(string $text): array
    {
        if (!preg_match('/^(.*[.!…;]\s*)([^.!…;?]+)\?\s*$/us', trim($text), $m)) return [];
        $li = (string)($this->mem->rows("SELECT dir FROM rita_order WHERE tbl = 'mathformal.word' AND key_name = 'ask' AND version = 1")[0]['dir'] ?? '');
        $w = preg_split('/\s+/u', trim($m[2]), -1, PREG_SPLIT_NO_EMPTY);
        if ($li === '' || count($w) < 2 || count($w) > 4 || in_array($li, array_map([self::class, 'fold'], $w), true)) return [];
        $head = $m[1]; $first = array_shift($w);
        $tail = implode(' ', $w);
        $last = array_pop($w);
        return [$head . "{$last} {$li} " . trim($first . ' ' . implode(' ', $w)) . '?', $head . "{$first} {$li} {$tail}?"];
    }

    /**
     * Открытый вывод: условия без вопроса («Все кошки млекопитающие. Мурка — кошка. Значит…»). Частное «X — Y» и общее
     * «все Y — Z» дают «X — Z», цепочкой; из условных посылок — следствия derive. null — вывода нет.
     * @return array{conclusion: string, premises: string}|null
     */
    public function conclude(string $text): ?array
    {
        $ss = $this->sentences($text);
        if (count($ss) < 2) return null;
        $univ = []; $inst = [];
        $this->edges = $this->props = $this->negLabel = $this->negProp = $this->facts = $this->rules = $this->ord = $this->disp = $this->prem = $this->premKeys = $this->unparsedKeys = [];
        foreach ($ss as $k => $s) {
            $this->prem[$k + 1] = $this->premiseText($s);
            $w = array_values(array_filter($s['toks'], fn($t) => in_array($t['t'], ['word', 'dash'], true)));
            if (count($w) < 3) continue;
            $tail = array_values(array_filter(array_slice($w, 2), fn($t) => !in_array($t['role'], ['dash', 'copula', 'neg'], true)));
            $neg = array_filter($w, fn($t) => in_array($t['role'], ['neg', 'no'], true)) !== [];
            if (in_array($w[0]['role'], ['all', 'no'], true) && $tail !== []) {
                $p = $tail[count($tail) - 1];
                $univ[$w[1]['key']] = ['to' => $p['key'], 'word' => $p['lemma'] !== '' ? $p['lemma'] : $p['low'], 'neg' => $neg, 'i' => $k + 1];
            } elseif (in_array($w[1]['role'], ['dash', 'copula'], true) && !$neg) {
                $inst[] = ['name' => (string)$w[0]['text'], 'key' => $w[2]['key'], 'i' => $k + 1];
            }
            $st = $this->statement($s['toks']);
            if ($st !== null) $this->add($st, $k + 1);
        }
        foreach ($inst as $x) {
            $key = $x['key']; $used = [$x['i']]; $found = null; $guard = 0;
            while (isset($univ[$key]) && $guard++ < self::MAX_ROUNDS) {
                $found = $univ[$key]; $used[] = $found['i']; $key = $found['to'];
                if ($found['neg']) break;
            }
            if ($found === null) continue;
            sort($used);
            return ['conclusion' => $x['name'] . ' — ' . ($found['neg'] ? $this->roleWord('neg') . ' ' : '') . $found['word'],
                'premises' => implode('; ', array_map(fn($i) => $this->prem[$i], $used))];
        }
        foreach ($this->derive() as $f) if (count($f['used'] ?? []) > 1 && isset($f['text']))
            return ['conclusion' => (string)$f['text'], 'premises' => implode('; ', array_map(fn($i) => $this->prem[$i], $f['used']))];
        return null;
    }

    /** Условия, запомненные в этом сеансе: [{text, addr}] — текст посылки и адрес реплики, где её сказали. */
    public function context(string $session): array
    {
        $d = json_decode((string)$this->mem->value("SELECT body FROM rita_wm WHERE session = ? AND id = 'deduce'", [$session]), true);
        return is_array($d) ? array_values(array_filter($d, fn($c) => isset($c['text'], $c['addr']))) : [];
    }

    /** Запомнить условия решённой реплики (последние MAX_CONTEXT, без повторов): рабочая память сеанса, не знания. */
    public function remember(string $session, int $turn, array $res): void
    {
        $own = [];
        foreach ($res['sentences'] ?? [] as $k => $t) $own[] = ['text' => $t, 'addr' => "dialog:{$session}:{$turn}#p" . ($k + 1)];
        if ($own === []) return;
        $all = [];
        foreach ([...$this->context($session), ...$own] as $c) {
            $key = mb_strtolower($c['text']);
            unset($all[$key]); // Повтор — самое недавнее упоминание, а не прежнее место в очереди.
            $all[$key] = $c;
        }
        $all = array_slice(array_values($all), -self::MAX_CONTEXT);
        $this->mem->exec('REPLACE INTO rita_wm (session, id, kind, turn, body, ring, expires) VALUES (?,?,?,?,?,?,?)',
            [$session, 'deduce', 'deduce', $turn, json_encode($all, JSON_UNESCAPED_UNICODE), 0, 'session']);
    }

    private function hasAsk(string $low): bool
    {
        foreach ($this->fw as $w => $role) if ($role === 'ask' && preg_match('/(^|[\s,])' . preg_quote($w, '/') . '([\s?]|$)/u', $low)) return true;
        return false;
    }

    /**
     * Вывести ответ на вопрос реплики из её условий. null — вопрос не того вида, который разбирается: тогда остаётся
     * обычный путь мышления.
     * @return array{kind: string, answer: string, premises: string, conclusion: string, used: list<int>, unparsed: list<string>, trivial: bool}|null
     */
    public function solve(string $text, array $context = []): ?array
    {
        // Сначала с условиями, запомненными в этом сеансе, и только если ответ выведен: «не следует» на чужом контексте
        // было бы ответом не на тот вопрос. Не вывелось — решаем по одной реплике, как раньше.
        if ($context !== [] && preg_match('/\?\s*$/u', trim($text))) {
            $r = $this->run($text, count($context), $context);
            if ($r !== null) return $r;
        }
        return $this->run($text, 0, []);
    }

    private function run(string $text, int $ctxN, array $context): ?array
    {
        $fromCtx = $ctxN > 0;
        $ss = [];
        // Каждая посылка разбирается отдельно: общий предел реплики не должен обрезать её вместе с новым вопросом.
        foreach ($context as $c) {
            $parts = $this->sentences((string)$c['text']);
            if (count($parts) !== 1 || mb_strlen((string)$c['text']) > 2000) return null;
            $ss[] = $parts[0];
        }
        $ss = [...$ss, ...$this->sentences($text)];
        if (count($ss) < 2 || $ss[count($ss) - 1]['end'] !== '?') return null;
        $q = array_pop($ss);
        $this->edges = $this->props = $this->negLabel = $this->negProp = $this->facts = $this->rules = $this->ord = $this->disp = $this->prem = $this->premKeys = $this->unparsedKeys = [];
        $unparsed = []; $mark = false;
        foreach ($ss as $k => $s) {
            $i = $k + 1;
            $this->prem[$i] = $this->premiseText($s);
            $this->premKeys[$i] = array_keys($this->content($s['toks']));
            foreach ($s['toks'] as $t) if (in_array($t['role'], ['all', 'no', 'if'], true) || ($t['t'] === 'word' && isset($this->cmp[$t['low']]))) $mark = true;
            $st = $this->statement($s['toks']);
            if ($st === null || !$this->add($st, $i)) { $unparsed[] = $this->prem[$i]; $this->unparsedKeys[] = $this->premKeys[$i]; }
        }
        // Ни одно условие не понято и признаков рассуждения нет — это обычный разговор.
        if (count($unparsed) === count($ss) && !$mark) return null;
        $known = $this->derive();

        $w = array_values(array_filter($q['toks'], fn($t) => in_array($t['t'], ['word', 'dash'], true)));
        if ($w === []) return null;
        $res = null;
        if (in_array($w[0]['role'], ['wh', 'if', 'than', 'that'], true)) return null;
        if ($w[0]['role'] === 'who') $res = $this->askWho($w);
        elseif ($w[0]['role'] === 'which') $res = $this->askWhich($w, $known);
        else {
            $st = $this->questionStatement($w);
            if ($st !== null) $res = $this->askYesNo($st, $known);
        }
        if ($res === null) return null;
        $res += ['world' => [], 'worldProof' => [], 'differs' => null];
        if ($fromCtx && !in_array($res['kind'], ['yes', 'no', 'value', 'conflict'], true)) return null;
        $res['ctx'] = $ctxN;
        $res['addrs'] = [];
        foreach ($context as $k => $c) $res['addrs'][$k + 1] = (string)$c['addr'];
        $res['sentences'] = array_map(fn($x) => $x['text'] . '.', array_slice($ss, $ctxN));
        // Без слов-признаков рассуждение включается, только если ответ дала картина мира, прикреплённая к условию.
        if (!$mark && !in_array($res['kind'], ['yes', 'no'], true)) return null;
        if (!$mark && ($res['world'] ?? []) === []) return null;
        $res['unparsed'] = $unparsed;
        $used = array_values(array_unique($res['used']));
        sort($used);
        $res['used'] = $used;
        $chain = array_map(fn($i) => $this->prem[$i], $used);
        // Знание мира в цепочке названо своим источником: условия человека и мои знания не смешиваются.
        $src = $this->worldWord['source'] ?? '';
        foreach ($res['world'] ?? [] as $f) $chain[] = ($src !== '' ? $src . ', ' : '') . $f;
        $res['premises'] = implode('; ', $chain);
        // Ответ — сказанное условие слово в слово: цепочка «X; значит, X» ничего не добавила бы.
        $res['trivial'] = ($res['world'] ?? []) === [] && count($used) <= 1 && mb_strtolower($res['premises']) === mb_strtolower($res['conclusion']);
        return $res;
    }

    // ---------------------------------------------------------------------------------------------------------
    // Слова и предложения

    private static function fold(string $w): string { return str_replace('ё', 'е', mb_strtolower(trim($w))); }

    private static function lc(string $s): string { return mb_strtolower(mb_substr($s, 0, 1)) . mb_substr($s, 1); }

    private static function uc(string $s): string { return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1); }

    /** Основа без окончания: сводит «кит, киты, китов», «смертный, смертен, смертны» к одному ключу. */
    private function stem(string $w): string
    {
        $w = self::fold($w);
        if (preg_match('/^(.{2,}[^аеиоуыэюя])ен$/u', $w, $m)) return $m[1] . 'н';
        foreach (self::ENDINGS as $e) {
            $n = mb_strlen($e);
            if (mb_strlen($w) - $n >= 3 && str_ends_with($w, $e)) return mb_substr($w, 0, -$n);
        }
        return $w;
    }

    private function analyses(string $low): array { return $this->an[$low] ??= $this->word->analyze($low); }

    private function pick(array $cands, bool $cap, bool $first): ?array
    {
        if ($cands === []) return null;
        if ($cap && !$first) foreach ($cands as $c) if (($c['kind'] ?? '') === 'name') return $c;
        usort($cands, fn($a, $b) => [self::POS[$a['pos']] ?? 9, str_starts_with((string)$a['gram'], 'nom') ? 0 : 1] <=> [self::POS[$b['pos']] ?? 9, str_starts_with((string)$b['gram'], 'nom') ? 0 : 1]);
        return $cands[0];
    }

    /** Ключ слова словаря таблиц данных: лемма и основа. */
    private function wordKey(string $w): string
    {
        $c = $this->pick($this->analyses(self::fold($w)), false, false);
        return $this->stem(self::fold($c !== null ? (string)$c['lemma'] : $w));
    }

    /** Слово языка по роли («не», «всех») — из таблицы данных, а не из кода. */
    private function roleWord(string $role): string
    {
        $w = array_search($role, $this->fw, true);
        return is_string($w) ? $w : '';
    }

    private function tok(array $u, bool $first): array
    {
        $t = ['t' => (string)$u['t'], 'text' => (string)$u['text'], 'low' => self::fold((string)$u['text']), 'cap' => (bool)($u['cap'] ?? false),
            'pos' => null, 'role' => null, 'key' => '', 'name' => false, 'capUnknown' => false, 'lemma' => '', 'gram' => ''];
        if ($t['t'] === 'dash') { $t['role'] = 'dash'; return $t; }
        if ($t['t'] !== 'word') return $t;
        $t['role'] = $this->fw[$t['low']] ?? null;
        $c = $this->pick($this->analyses($t['low']), $t['cap'], $first);
        if ($c !== null) {
            $t['pos'] = (string)$c['pos'];
            $t['lemma'] = self::fold((string)$c['lemma']);
            $t['gram'] = (string)$c['gram'];
            $t['name'] = ($c['kind'] ?? '') === 'name';
        } elseif ($t['cap']) { $t['capUnknown'] = true; $t['name'] = !$first; }
        $t['key'] = $this->stem($t['lemma'] !== '' ? $t['lemma'] : $t['low']);
        $t['key'] = $this->form[$t['key']] ?? $t['key'];
        // Глагол — по действию, а не по форме слова: «летают» и «летит» — одно действие (RitaWorld::verbActionKey),
        // иначе вопрос другим видом не сходится с посылкой (L-309m).
        if ($t['pos'] === 'VERB' && $t['lemma'] !== '' && ($act = $this->world()?->verbActionKey($t['lemma'])) !== null) $t['key'] = $act;
        if ($t['lemma'] !== '' && !$t['name']) $this->lemOf[$t['key']] ??= $t['lemma'];
        return $t;
    }

    /** @return list<array{toks: list<array>, end: string, text: string}> */
    private function sentences(string $text): array
    {
        $units = (new RitaPerceive())->units(mb_substr($text, 0, 2000));
        $out = []; $cur = [];
        $flush = function (string $end) use (&$out, &$cur): void {
            if ($cur === []) return;
            $toks = [];
            foreach ($cur as $i => $u) $toks[] = $this->tok($u, $i === 0);
            $out[] = ['toks' => $toks, 'end' => $end, 'text' => $this->render($cur)];
            $cur = [];
        };
        foreach ($units as $u) {
            if ($u['t'] === 'punct' && in_array($u['text'], ['.', '!', '?', '…', ';'], true)) { $flush($u['text'] === ';' ? '.' : $u['text']); continue; }
            $cur[] = $u;
        }
        $flush('');
        return $out;
    }

    private function render(array $units): string
    {
        $s = '';
        foreach ($units as $u) {
            $x = (string)$u['text'];
            $s .= ($u['t'] === 'punct' && in_array($x, [',', ':', ')'], true)) || $s === '' ? $x : ' ' . $x;
        }
        return $s;
    }

    /** Текст посылки в середине фразы: первая буква строчная, кроме имени. */
    private function premiseText(array $s): string
    {
        $t = $s['text'];
        return ($s['toks'][0]['name'] ?? false) || ($s['toks'][0]['capUnknown'] ?? false) ? $t : self::lc($t);
    }

    private function content(array $toks): array
    {
        $keys = [];
        foreach ($toks as $t) {
            if ($t['t'] !== 'word' || $t['role'] !== null || in_array($t['pos'], ['PRON', 'PREP', 'CONJ', 'PART'], true) || $t['key'] === '') continue;
            $keys[$t['key']] = $t;
        }
        return $keys;
    }

    private function say(array $toks, ?int $negAt = null): string
    {
        $parts = [];
        foreach ($toks as $i => $t) {
            if ($negAt === $i) $parts[] = $this->roleWord('neg');
            $parts[] = $t['name'] || $t['t'] === 'dash' || !$t['cap'] ? $t['text'] : self::lc($t['text']);
        }
        return implode(' ', $parts);
    }

    private function name(array $t): string
    {
        $n = $t['lemma'] !== '' ? $t['lemma'] : $t['text'];
        return $t['name'] ? self::uc($n) : $n;
    }

    // ---------------------------------------------------------------------------------------------------------
    // Разбор посылок

    private function statement(array $toks): ?array
    {
        // Дизъюнкцию нельзя превращать в отдельные факты, правила или сравнения.
        foreach ($toks as $t) if (($t['role'] ?? null) === 'or') return null;
        $w = array_values(array_filter($toks, fn($t) => in_array($t['t'], ['word', 'dash'], true) || ($t['t'] === 'punct' && $t['text'] === ',')));
        if ($w === []) return null;
        $if = $this->conditional($w);
        if ($if !== null) return $if;
        foreach ($w as $t) if ($t['role'] === 'if') return null;
        $w = array_values(array_filter($w, fn($t) => $t['t'] !== 'punct'));
        if (count($w) >= 3 && $this->isNoun($w[0]) && $w[1]['pos'] === 'ADJ'
            && count(array_filter($w, fn($t) => $t['role'] === 'and')) > 0) {
            $parts = [[]];
            foreach ($w as $t) {
                if ($t['role'] === 'and') $parts[] = [];
                else $parts[count($parts) - 1][] = $t;
            }
            $parts = $this->sharedAdjectives($parts);
            if ($parts === null) return null;
            $items = [];
            foreach ($parts as $part) {
                $one = $this->relation($part);
                if ($one === null || $one['kind'] !== 'rel') return null;
                $items[] = $one;
            }
            return ['kind' => 'multi', 'items' => $items];
        }
        return $this->comparison($w) ?? $this->relation($w);
    }

    private function conditional(array $w): ?array
    {
        $n = count($w);
        if (($w[0]['role'] ?? '') === 'if') {
            for ($c = 1; $c < $n; $c++) if ($w[$c]['t'] === 'punct' && $w[$c]['text'] === ',') break;
            if ($c >= $n - 1) return null;
            $p = array_slice($w, 1, $c - 1);
            $q = array_slice($w, $c + 1);
            if (($q[0]['role'] ?? '') === 'then') $q = array_slice($q, 1);
        } else {
            $k = null;
            foreach ($w as $i => $t) if ($i > 0 && $t['role'] === 'if') { $k = $i; break; }
            if ($k === null) return null;
            $only = ($w[$k - 1]['role'] ?? '') === 'only';
            $before = array_slice($w, 0, $k - ($only ? 1 : 0));
            $after = array_slice($w, $k + 1);
            // «P только если Q» означает P → Q, в отличие от «P, если Q».
            [$p, $q] = $only ? [$before, $after] : [$after, $before];
        }
        $lp = $this->conjunction($p); $lq = $this->conjunction($q);
        return $lp !== null && $lq !== null ? ['kind' => 'if', 'p' => $lp, 'q' => $lq] : null;
    }

    /** Полные утверждения или одно существительное с несколькими прилагательными. */
    private function conjunction(array $tokens): ?array
    {
        $parts = [[]];
        foreach ($tokens as $t) {
            if ($t['role'] === 'and') $parts[] = [];
            else $parts[count($parts) - 1][] = $t;
        }
        $clean = array_map(fn($part) => array_values(array_filter($part, fn($t) => $t['t'] !== 'punct')), $parts);
        $short = count($parts) > 1 && count(array_filter(array_slice($clean, 1), fn($part) => count($part) === 1)) > 0;
        if ($short) {
            $parts = $this->sharedAdjectives($clean);
            if ($parts === null) return null;
        }
        $out = [];
        foreach ($parts as $part) {
            $lit = $this->literal($part);
            if ($lit === null || (count($parts) > 1 && count($lit['keys']) < 2)) return null;
            $out[] = $lit;
        }
        return $out;
    }

    /** Одно подлежащее и только прилагательные без пропущенных связей или отрицания. */
    private function sharedAdjectives(array $parts): ?array
    {
        $first = $parts[0] ?? [];
        if (count($first) !== 2 || !$this->isNoun($first[0]) || $first[1]['pos'] !== 'ADJ' || $first[1]['role'] !== null) return null;
        foreach (array_slice($parts, 1) as $i => $part) {
            if (count($part) !== 1 || $part[0]['pos'] !== 'ADJ' || $part[0]['role'] !== null) return null;
            $parts[$i + 1] = [$first[0], $part[0]];
        }
        return $parts;
    }

    /** Утверждение о ситуации: набор ключей слов и знак. «Земля сухая» при противоположности «мокрый» — «земля не мокрая». */
    private function literal(array $toks, bool $neg = false): ?array
    {
        $parts = [];
        foreach ($toks as $t) {
            if ($t['t'] === 'punct') continue;
            if ($t['role'] === 'and' || $t['pos'] === 'CONJ' || in_array($t['role'], ['if', 'then', 'only'], true)) return null;
            if ($t['t'] === 'word' && $t['pos'] === 'PRON' && $t['role'] === null) return null;   // ссылка на другое слово — не разбираем
            if ($t['role'] === 'neg') { $neg = !$neg; continue; }
            $parts[] = $t;
        }
        $keys = array_keys($this->content($parts));
        if ($keys === []) return null;
        foreach ($keys as $i => $k) if (isset($this->anti[$k]) && strcmp($k, $this->anti[$k]) > 0) { $keys[$i] = $this->anti[$k]; $neg = !$neg; }
        $keys = array_values(array_unique($keys));
        sort($keys);
        return ['keys' => $keys, 'pos' => !$neg, 'text' => $this->say($parts)];
    }

    private function isNoun(array $t): bool
    {
        return $t['t'] === 'word' && $t['role'] === null && ($t['pos'] === 'NOUN' || $t['pos'] === null);
    }

    /** «Маша выше Пети, а Петя выше Васи» → рёбра «выше по мере». */
    private function comparison(array $w): ?array
    {
        $edges = []; $n = count($w); $from = 0;
        for ($c = 0; $c < $n; $c++) {
            if ($w[$c]['t'] !== 'word' || !isset($this->cmp[$w[$c]['low']])) continue;
            $a = null; $b = null;
            for ($k = $c - 1; $k >= $from; $k--) if ($this->isNoun($w[$k])) { $a = $k; break; }
            for ($k = $c + 1; $k < $n; $k++) { if ($this->isNoun($w[$k])) { $b = $k; break; } if (isset($this->cmp[$w[$k]['low']] )) break; }
            if ($a === null || $b === null) return null;
            [$dim, $sign] = $this->cmp[$w[$c]['low']];
            $edges[] = ['dim' => $dim, 'sign' => $sign, 'a' => $w[$a], 'b' => $w[$b], 'cmp' => $w[$c]];
            $from = $b + 1;
        }
        return $edges === [] ? null : ['kind' => 'cmp', 'edges' => $edges, 'tokens' => $w];
    }

    /** Подлежащее с позиции $i: определения-прилагательные, главное слово, зависимое существительное в родительном. */
    private function subject(array $w, int $i, bool $gen = true): array
    {
        $j = $i; $mods = [];
        while (isset($w[$j + 1]) && $w[$j]['t'] === 'word' && $w[$j]['role'] === null && $w[$j]['pos'] === 'ADJ'
            && $w[$j + 1]['t'] === 'word' && $w[$j + 1]['role'] === null && $w[$j + 1]['pos'] !== 'VERB') { $mods[] = $w[$j]; $j++; }
        $h = $w[$j] ?? null;
        if ($h === null || $h['t'] !== 'word' || $h['role'] !== null || !in_array($h['pos'], ['NOUN', null], true)) return [[], $i];
        $toks = [...$mods, $h];
        $j++;
        while ($gen && isset($w[$j]) && $w[$j]['t'] === 'word' && $w[$j]['role'] === null && $w[$j]['pos'] === 'NOUN' && str_starts_with($w[$j]['gram'], 'gen')) { $toks[] = $w[$j]; $j++; }
        return [$toks, $j, count($mods)];
    }

    /** «Все киты — млекопитающие», «Млекопитающие дышат лёгкими», «Никакие киты не рыбы», «Идёт дождь». */
    private function relation(array $w): ?array
    {
        $quant = null; $i = 0;
        if (in_array($w[0]['role'], ['all', 'no', 'some'], true)) {
            $quant = $w[0]['role']; $i = 1;
            while (isset($w[$i]) && in_array($w[$i]['low'], ['один', 'одна', 'одно'], true)) $i++;
        }
        $body = array_slice($w, $i);
        [$subj, $j, $nm] = array_pad($this->subject($body, 0), 3, 0);
        if ($subj === []) {
            // Нет подлежащего-существительного («Идёт дождь») — утверждение о ситуации.
            $lit = $quant === null ? $this->literal($body) : null;
            return $lit === null ? null : ['kind' => 'rel', 'quant' => null, 'node' => null, 'lit' => $lit, 'tokens' => $body, 'preds' => [], 'label' => null,
                'neg' => !$lit['pos'], 'head' => null, 'negAt' => null, 'copula' => false];
        }
        // «Кошки и собаки — животные»: то же о каждом подлежащем. Другие союзы («или», «а») не разбираются.
        if (($body[$j]['role'] ?? '') === 'and') {
            $subs = [$subj]; $k2 = $j;
            while (($body[$k2]['role'] ?? '') === 'and') {
                [$s2, $j2] = array_pad($this->subject($body, $k2 + 1), 2, 0);
                if ($s2 === []) return null;
                $subs[] = $s2; $k2 = $j2;
            }
            $items = [];
            foreach ($subs as $sb) {
                $one = $this->relation([...($quant !== null ? [$w[0]] : []), ...$sb, ...array_slice($body, $k2)]);
                if ($one === null || $one['kind'] !== 'rel') return null;
                $items[] = $one;
            }
            return ['kind' => 'multi', 'items' => $items];
        }
        if (isset($body[$j]) && $body[$j]['t'] === 'word' && in_array($body[$j]['pos'], ['CONJ'], true)) return null;
        $neg = $quant === 'no';
        $k = $j;
        while (isset($body[$k]) && $body[$k]['role'] === 'neg') { $neg = true; $k++; }
        $copula = false; $dash = false; $middle = [];
        while (isset($body[$k]) && in_array($body[$k]['role'], ['dash', 'copula'], true)) {
            $copula = true;
            $dash = $dash || $body[$k]['role'] === 'dash';
            $middle[] = $body[$k++];
        }
        while (isset($body[$k]) && $body[$k]['role'] === 'neg') { $neg = true; $k++; }
        $rest = array_slice($body, $k);
        $pk = $this->content($rest);
        if ($pk === []) return null;
        $tokens = [...$subj, ...$middle, ...$rest];
        $head = $subj[$nm]['key'];
        $node = implode('+', array_map(fn($t) => $t['key'], $subj));
        $label = null;
        if ($copula) {
            foreach ($rest as $t) if ($t['t'] === 'word' && $t['role'] === null && ($t['pos'] === 'NOUN' || $t['pos'] === null) && $t['key'] !== '') $label = $t['key'];
            $label ??= (string)array_key_last($pk);
        } elseif (count($pk) === 1) $label = (string)array_key_first($pk);
        return ['kind' => 'rel', 'quant' => $quant, 'neg' => $neg, 'node' => $node, 'head' => $head, 'preds' => array_map('strval', array_keys($pk)), 'label' => $label,
            'copula' => $copula, 'tokens' => $tokens, 'negAt' => count($subj) + ($dash ? count($middle) : 0),
            'lit' => $quant === null ? $this->literal([...$subj, ...$rest], $neg) : null];
    }

    // ---------------------------------------------------------------------------------------------------------
    // Запись посылок

    private function add(array $st, int $i): bool
    {
        switch ($st['kind']) {
            case 'if':
                foreach ($st['q'] as $q) $this->rules[] = ['p' => $st['p'], 'q' => $q, 'i' => $i];
                return true;
            case 'cmp':
                foreach ($st['edges'] as $e) {
                    [$hi, $lo] = $e['sign'] === '+' ? [$e['a'], $e['b']] : [$e['b'], $e['a']];
                    $this->ord[$e['dim']][] = ['hi' => $hi['key'], 'lo' => $lo['key'], 'i' => $i];
                    $this->disp[$hi['key']] ??= $this->name($hi);
                    $this->disp[$lo['key']] ??= $this->name($lo);
                }
                return true;
            case 'multi':
                $ok = true;
                foreach ($st['items'] as $it) $ok = $this->add($it, $i) && $ok;
                return $ok;
            default:
                if ($st['quant'] === 'some') return false;
                if ($st['node'] === null) {
                    if ($st['lit'] !== null) $this->facts[] = $st['lit'] + ['i' => $i];
                    return $st['lit'] !== null;
                }
                $node = $st['node'];
                if ($node !== $st['head']) $this->edges[$node][] = [$st['head'], $i];
                if ($st['neg']) {
                    if ($st['label'] !== null) { $this->negLabel[$node][$st['label']] = $i; $this->negLabel[$st['label']][$node] = $i; }
                    else $this->negProp[$node][] = [$st['preds'], $i];
                } else {
                    if ($st['label'] !== null) $this->edges[$node][] = [$st['label'], $i];
                    if ($st['label'] === null || count($st['preds']) > 1) $this->props[$node][] = [$st['preds'], $i];
                }
                if ($st['lit'] !== null) $this->facts[] = $st['lit'] + ['i' => $i];
                return true;
        }
    }

    // ---------------------------------------------------------------------------------------------------------
    // Вывод

    /** Узлы-предки: от узла вверх по включению, с номерами посылок пути. */
    private function ancestors(string $x): array
    {
        $seen = [$x => []]; $queue = [$x];
        while ($queue) {
            $n = array_shift($queue);
            foreach ($this->edges[$n] ?? [] as [$to, $i]) if (!isset($seen[$to])) { $seen[$to] = [...$seen[$n], $i]; $queue[] = $to; }
        }
        return $seen;
    }

    /** Следует ли «узел — метка» или «узел имеет свойство»: да / нет / противоречие (и то и другое) / null. */
    private function holds(string $x, array $preds, ?string $label): ?array
    {
        $up = $this->ancestors($x);
        $yes = null; $no = null;
        foreach ($up as $n => $used) {
            if ($yes === null && $label !== null && $n === $label && $n !== $x) $yes = $used;
            foreach ($this->props[$n] ?? [] as [$set, $i]) if ($yes === null && $preds !== [] && array_diff($preds, $set) === []) $yes = [...$used, $i];
        }
        $lab = $label !== null ? $this->ancestors($label) : [];
        foreach ($up as $n => $used) {
            // Противоположное слово: «смертен» и «бессмертен» не бывают вместе.
            if ($no === null && $label !== null && isset($this->anti[$label]) && $n === $this->anti[$label]) $no = $used;
            foreach ($lab as $t => $labelUsed) if ($no === null && isset($this->negLabel[$n][$t])) $no = [...$used, ...$labelUsed, $this->negLabel[$n][$t]];
            foreach ($this->negProp[$n] ?? [] as [$set, $i]) if ($no === null && $preds !== [] && array_diff($set, $preds) === []) $no = [...$used, $i];
        }
        if ($yes !== null && $no !== null) return ['v' => 'conflict', 'used' => [...$yes, ...$no]];
        if ($yes !== null) return ['v' => 'yes', 'used' => $yes];
        return $no !== null ? ['v' => 'no', 'used' => $no] : null;
    }

    private static function neg(array $lit): array { return ['keys' => $lit['keys'], 'pos' => !$lit['pos'], 'text' => '']; }

    /** Следует ли утверждение из известных: более подробное «идёт сильный дождь» влечёт «идёт дождь»; «дождь не идёт» — «сильный дождь не идёт». */
    private function entailed(array $known, array $lit): ?array
    {
        foreach ($known as $k) {
            if ($k['pos'] !== $lit['pos']) continue;
            $ok = $lit['pos'] ? array_diff($lit['keys'], $k['keys']) === [] : ($k['keys'] !== [] && array_diff($k['keys'], $lit['keys']) === []);
            if ($ok) return $k['used'];
        }
        return null;
    }

    /** Замыкание: все условия дают следствие; не Q и остальные условия дают отрицание недостающего. */
    private function derive(): array
    {
        $known = array_map(fn($f) => $f + ['used' => [$f['i']]], $this->facts);
        // Каждое правило может добавить только своё следствие и отрицания его предпосылок.
        // Каждый изменивший память проход добавляет хотя бы одно такое утверждение.
        $maxRounds = 1 + array_sum(array_map(fn($r) => 1 + count($r['p']), $this->rules));
        for ($round = 0; $round < $maxRounds; $round++) {
            $changed = false;
            foreach ($this->rules as $r) {
                $steps = [[$r['p'], $r['q']]];
                foreach ($r['p'] as $i => $p) {
                    $others = $r['p']; unset($others[$i]);
                    $steps[] = [[self::neg($r['q']), ...array_values($others)], self::neg($p)];
                }
                foreach ($steps as [$from, $to]) {
                    $u = [];
                    foreach ($from as $part) {
                        $proof = $this->entailed($known, $part);
                        if ($proof === null) continue 2;
                        $u = [...$u, ...$proof];
                    }
                    if ($this->entailed($known, $to) !== null) continue;
                    $known[] = $to + ['used' => array_values(array_unique([...$u, $r['i']]))];
                    $changed = true;
                }
            }
            if (!$changed) break;
        }
        return $known;
    }

    /** Цепочка посылок «a больше b по мере» или null. */
    private function greater(string $dim, string $a, string $b): ?array
    {
        $adj = [];
        foreach ($this->ord[$dim] ?? [] as $e) $adj[$e['hi']][] = [$e['lo'], $e['i']];
        $seen = [$a => []]; $queue = [$a];
        while ($queue) {
            $n = array_shift($queue);
            foreach ($adj[$n] ?? [] as [$to, $i]) {
                if ($to === $b) return [...$seen[$n], $i];
                if (isset($seen[$to])) continue;
                $seen[$to] = [...$seen[$n], $i];
                $queue[] = $to;
            }
        }
        return null;
    }

    // ---------------------------------------------------------------------------------------------------------
    // Вопросы

    /** «Дышит ли кит лёгкими?» — предсказуемое в вопросе ставится после подлежащего: «кит дышит лёгкими» — утверждение, истинность которого ищем. */
    private function questionStatement(array $w): ?array
    {
        $k = null;
        foreach ($w as $i => $t) if ($t['role'] === 'ask') { $k = $i; break; }
        if ($k === null) $tokens = $w;
        elseif ($k === 0) return null;
        elseif (in_array($w[0]['role'], ['check'], true)) {
            $tokens = array_slice($w, $k + 1);
            if (($tokens[0]['role'] ?? '') === 'that') $tokens = array_slice($tokens, 1);
        } else {
            $pred = array_slice($w, 0, $k);
            $rest = array_slice($w, $k + 1);
            $compare = false;
            foreach ($pred as $t) if ($t['t'] === 'word' && isset($this->cmp[$t['low']])) $compare = true;
            [$subj, $j] = $this->subject($rest, 0, !$compare);
            if ($subj === []) return null;
            $tokens = [...$subj, ...$pred, ...array_slice($rest, $j)];
        }
        if ($tokens === []) return null;
        $st = $this->comparison($tokens) ?? $this->relation($tokens);
        if ($st === null || $st['kind'] === 'multi' || ($st['neg'] ?? false) || ($st['quant'] ?? null) === 'some') return null;
        // Без «ли» — только «A выше B?» и «A — это B?»: иначе любой вопрос с «?» стал бы «да/нет».
        if ($k === null && $st['kind'] !== 'cmp' && !($st['copula'] ?? false)) return null;
        return $st;
    }

    private function askYesNo(array $st, array $known): ?array
    {
        if ($st['kind'] === 'cmp') {
            if (count($st['edges']) !== 1) return null;
            $e = $st['edges'][0];
            [$hi, $lo] = $e['sign'] === '+' ? [$e['a'], $e['b']] : [$e['b'], $e['a']];
            $fwd = $this->greater($e['dim'], $hi['key'], $lo['key']);
            $back = $this->greater($e['dim'], $lo['key'], $hi['key']);
            if ($fwd !== null && $back !== null) return $this->verdict('conflict', [...$fwd, ...$back], '');
            if ($fwd !== null) return $this->verdict('yes', $fwd, $this->say($st['tokens']));
            if ($back !== null) {
                $opp = $this->cmpForm[$e['dim'] . ':' . ($e['sign'] === '+' ? '-' : '+')] ?? null;
                if ($opp === null) return null;
                $toks = array_map(fn($t) => $t === $e['cmp'] ? ['text' => $opp] + $t : $t, $st['tokens']);
                return $this->verdict('no', $back, $this->say($toks));
            }
            return $this->mentioned([$hi['key'], $lo['key']]) ? $this->verdict('unknown', [], '') : null;
        }
        $r = null; $litSay = $this->say($st['tokens']);
        if ($st['node'] !== null) $r = $this->holds($st['node'], $st['preds'], $st['label']);
        if ($st['lit'] !== null) {
            $u = $this->entailed($known, $st['lit']); $n = $this->entailed($known, self::neg($st['lit']));
            if (($r['v'] ?? null) !== 'conflict') {
                $yes = ($r['v'] ?? null) === 'yes' ? $r['used'] : $u;
                $no = ($r['v'] ?? null) === 'no' ? $r['used'] : $n;
                if ($yes !== null && $no !== null) $r = ['v' => 'conflict', 'used' => [...$yes, ...$no]];
                elseif ($yes !== null) $r = ['v' => 'yes', 'used' => $yes];
                elseif ($no !== null) $r = ['v' => 'no', 'used' => $no];
            }
        }
        // Условий не хватило — достроить цепочку знанием мира: класс из условий + то, что Рита знает об этом классе.
        $world = null;
        if ($r === null && $st['node'] !== null && ($w = $this->worldAnswer($st)) !== null) { $r = ['v' => $w['v'], 'used' => $w['used']]; $world = $w; }
        if ($r === null) {
            $qk = [];
            foreach ($st['tokens'] as $t) if (($t['key'] ?? '') !== '' && $t['t'] === 'word' && $t['role'] === null && !in_array($t['pos'], ['PRON', 'PREP', 'CONJ', 'PART'], true)) $qk[] = $t['key'];
            return $this->mentioned($qk) ? $this->verdict('unknown', [], '') : null;
        }
        if ($r['v'] === 'conflict') return $this->verdict('conflict', $r['used'], '');
        $res = $this->verdict($r['v'], $r['used'], $r['v'] === 'yes' ? $litSay : $this->say($st['tokens'], $st['negAt'] ?? ($st['node'] === null ? 0 : null)));
        if ($world !== null) {
            $res['world'] = $world['facts'];
            $res['worldProof'] = $world['proof'];
        } elseif ($st['node'] !== null && ($w = $this->worldAnswer($st)) !== null && $w['v'] !== $r['v']) {
            // Вывод верен из условий, но расходится с картиной мира: сказать об этом, а не промолчать.
            $res['differs'] = $w['facts'][0];
            $res['worldProof'] = $w['proof'];
        }
        return $res;
    }

    // ---------------------------------------------------------------------------------------------------------
    // Картина мира

    private function world(): ?RitaWorld
    {
        if (!$this->worldTried) { $this->worldTried = true; $this->world = $this->worldFn !== null ? ($this->worldFn)() : null; }
        return $this->world;
    }

    // Ответ рассуждения пока не умеет передавать оговорку «с твоих слов», поэтому given не повышается до derived.
    private const WORLD_OK = ['known', 'derived'];

    /**
     * Что картина мира говорит о вопросе, если идти от классов, названных в условиях: «Мурка — кошка» + «кошка умеет
     * мурлыкать» → да. Только подтверждённые связи (known, derived); классы без пути из условий не берутся — иначе
     * ответ стал бы чужим знанием, не связанным с тем, что сказал человек. Если значений слова несколько, молчащие
     * не мешают, а противоположные ответы гасят друг друга: мир не отвечает.
     * @return array{v: string, used: list<int>, facts: list<string>, proof: list<string>}|null
     */
    private function worldAnswer(array $st): ?array
    {
        $w = $this->world();
        if ($w === null || $st['node'] === null) return null;
        // Есть глагол действия — вопрос об умении; иначе («Является ли Мурка животным?») — о роде.
        // Условие, которое я не разобрала, говорит о том же («Некоторые птицы не летают»), — общее знание мира о классе его не
        // отменяет, поэтому мир молчит: он правило по умолчанию, а не исключение, которое только что назвали.
        $qk = [];
        foreach ($st['tokens'] as $t) if (($t['key'] ?? '') !== '' && $t['t'] === 'word' && $t['role'] === null) $qk[] = $t['key'];
        $qk = [...$qk, ...array_keys($this->ancestors((string)$st['node']))];
        foreach ($this->unparsedKeys as $uk) if (array_intersect($qk, $uk) !== []) return null;
        $act = ($st['copula'] ?? false) ? null : $this->askedAction($st['tokens']);
        $copula = $act === null;
        if ($copula && $st['label'] === null) return null;
        foreach ($this->ancestors((string)$st['node']) as $n => $used) {
            // Сам предмет вопроса: общее знание о нём не берётся, но записанное исключение сильнее правила рода
            // («Пингвин — птица. Пингвин летает?» — нет: пингвин не летает; fable-vsemogushchiy, 02, раздел 3).
            if ($used === [] && !$copula && $n === (string)$st['node'] && ($lm = $this->lemmaOf($w, $n)) !== '' && ($cs0 = $this->concepts($w, $lm)) !== []
                && ($ex = $this->worldCan($w, $cs0, $lm, (string)$act)) !== null && $ex['v'] === 'no') return $ex + ['used' => []];
            if ($used === []) continue;
            $lemma = $this->lemmaOf($w, $n);
            $cs = $lemma !== '' ? $this->concepts($w, $lemma) : [];
            if ($cs === []) continue;
            $res = $copula ? $this->worldIsa($w, $cs, $lemma, (string)$st['label']) : $this->worldCan($w, $cs, $lemma, (string)$act);
            if ($res !== null) return $res + ['used' => $used];
        }
        return null;
    }

    /**
     * Лемма по ключу слова. Слова нет в словаре («китом») — ключ-основа сам или с самым частым окончанием начальной формы,
     * если такое слово есть в картине мира.
     */
    private function lemmaOf(RitaWorld $w, string $key): string
    {
        if (($this->lemOf[$key] ?? '') !== '') return $this->lemOf[$key];
        foreach (['', 'а', 'ь', 'о', 'я', 'е', 'й'] as $e) if ($w->byHead($key . $e) !== []) return $key . $e;
        return '';
    }

    /** Понятия слова: без уточнений («животное» — не «теплокровное животное»), а если таких нет — любые с этим главным словом. */
    private function concepts(RitaWorld $w, string $lemma): array
    {
        $own = $w->byHead($lemma);
        return $own !== [] ? $own : $w->allByHead($lemma);
    }

    /** Действие, о котором спросили: «умеет мурлыкать» → мурлыкать, «лает» → лаять; иначе null. */
    private function askedAction(array $tokens): ?string
    {
        $verbs = [];
        foreach ($tokens as $t) if ($t['t'] === 'word' && $t['pos'] === 'VERB' && $t['role'] === null && $t['lemma'] !== '') $verbs[] = $t['lemma'];
        if (count($verbs) === 2 && ($this->verbRel[$verbs[0]] ?? '') === 'can') return $verbs[1];
        if (count($verbs) === 1 && !isset($this->verbRel[$verbs[0]])) return $verbs[0];
        return null;
    }

    /** Умеет ли класс совершать действие: «can» (с наследованием по роду) и исключения «cannot». */
    private function worldCan(RitaWorld $w, array $cs, string $lemma, string $act): ?array
    {
        // Действие по виду глагола: «летит» — то же действие, что «летает» (act:fly), иначе исключение рода не найти.
        $acts = $w->actionsOfVerb($act);
        if ($acts === [] && ($key = $w->verbActionKey($act)) !== null) $acts = [$key];
        if ($acts === []) return null;
        $v = null; $proof = [];
        foreach ($cs as $c) {
            $one = null;
            foreach (['can' => 'yes', 'cannot' => 'no'] as $rel => $verdict) {
                foreach ($w->relations($c, $rel) as $r) {
                    if (!in_array($r['obj'], $acts, true) || !in_array($r['status'], self::WORLD_OK, true)) continue;
                    $one = $verdict; $proof = [...$proof, ...$r['proof']];
                    break 2;
                }
            }
            if ($one === null) continue; // значение слова, о котором мир молчит, не мешает: мешает только противоположный ответ
            if ($v !== null && $v !== $one) return null;
            $v = $one;
        }
        $word = $this->worldWord[$v === 'yes' ? 'can' : 'cannot'] ?? '';
        if ($v === null || $word === '') return null;
        return ['v' => $v, 'facts' => ["{$lemma} {$word} {$act}"], 'proof' => array_values(array_unique($proof))];
    }

    /** Является ли класс видом другого («кошка — животное») или несовместим с ним («млекопитающее не рыба»). */
    private function worldIsa(RitaWorld $w, array $cs, string $lemma, string $labelKey): ?array
    {
        $target = $this->lemmaOf($w, $labelKey);
        $ds = $target !== '' ? $this->concepts($w, $target) : [];
        if ($ds === []) return null;
        $v = null; $proof = [];
        foreach ($cs as $c) {
            $yes = null; $no = null;
            foreach ($ds as $d) {
                if ($c === $d) continue;
                $yes ??= $w->isaEvidence($c, $d);
                $no ??= $w->disjointEvidence($c, $d);
            }
            if ($yes !== null && $no !== null) return null;
            $one = $yes !== null ? 'yes' : ($no !== null ? 'no' : null);
            if ($one === null) continue; // значение слова, о котором мир молчит, не мешает: мешает только противоположный ответ
            if ($v !== null && $v !== $one) return null;
            $v = $one; $proof = [...$proof, ...($yes ?? $no)['proof']];
        }
        $neg = $this->roleWord('neg'); $isa = $this->worldWord['isa'] ?? '';
        if ($v === null || $neg === '' || $isa === '') return null;
        return ['v' => $v, 'facts' => [$v === 'yes' ? "{$lemma} {$isa} {$target}" : "{$lemma} {$neg} {$target}"], 'proof' => array_values(array_unique($proof))];
    }

    /** Упоминают ли условия хоть одно из слов вопроса: иначе «не следует» было бы ответом на чужой разговор. */
    private function mentioned(array $keys): bool
    {
        foreach ($this->premKeys as $pk) if (array_intersect($keys, $pk) !== []) return true;
        return false;
    }

    private function verdict(string $kind, array $used, string $conclusion): array
    {
        return ['kind' => $kind, 'answer' => $conclusion, 'conclusion' => $conclusion, 'used' => $used, 'premises' => '', 'unparsed' => [],
            'world' => [], 'worldProof' => [], 'differs' => null];
    }

    /** «Кто самый высокий?», «Кто выше всех?», «Кто выше: Маша или Вася?» */
    private function askWho(array $w): ?array
    {
        $dim = null; $sign = null; $pair = [];
        foreach ($w as $i => $t) {
            if ($t['role'] === 'super' && isset($w[$i + 1]) && isset($this->adjDim[$w[$i + 1]['key']])) { [$dim, $sign] = $this->adjDim[$w[$i + 1]['key']]; }
            elseif ($t['t'] === 'word' && isset($this->cmp[$t['low']])) { [$dim, $sign] = $this->cmp[$t['low']]; }
            elseif ($this->isNoun($t) && $dim !== null && $t['role'] === null) $pair[] = $t;
        }
        if ($dim === null) return null;
        $ents = [];
        foreach ($this->ord[$dim] ?? [] as $e) { $ents[$e['hi']] = true; $ents[$e['lo']] = true; }
        if ($ents === []) return null;   // о мере в условиях ни слова — это не их вопрос
        $beats = fn(string $a, string $b): ?array => $sign === '+' ? $this->greater($dim, $a, $b) : $this->greater($dim, $b, $a);
        foreach (array_keys($ents) as $a) {
            $cycle = $this->greater($dim, $a, $a);
            if ($cycle !== null) return $this->verdict('conflict', $cycle, '');
        }
        $form = $this->cmpForm["{$dim}:{$sign}"] ?? null;
        if ($form === null) return null;
        if (count($pair) === 2) {
            [$a, $b] = $pair;
            if (($u = $beats($a['key'], $b['key'])) !== null) return $this->value($form . ' ' . $this->name($a), $u);
            if (($u = $beats($b['key'], $a['key'])) !== null) return $this->value($form . ' ' . $this->name($b), $u);
            return $this->verdict('unknown_value', [], '');
        }
        $tops = [];
        foreach (array_keys($ents) as $c) {
            $used = [];
            foreach (array_keys($ents) as $o) {
                if ($o === $c) continue;
                $u = $beats($c, $o);
                if ($u === null) continue 2;
                $used = [...$used, ...$u];
            }
            $tops[$c] = $used;
        }
        if (count($tops) !== 1) return $this->verdict('unknown_value', [], '');
        $c = array_key_first($tops);
        return $this->value($this->disp[$c] . ' ' . $form . ' ' . $this->roleWord('allobj'), $tops[$c]);
    }

    private function value(string $answer, array $used): array
    {
        return ['kind' => 'value', 'answer' => $answer, 'conclusion' => $answer, 'used' => $used, 'premises' => '', 'unparsed' => []];
    }

    /** «Какая земля?» — что о ней известно: сказанное и выведенное утверждение с прилагательным. */
    private function askWhich(array $w, array $known): ?array
    {
        $subj = null;
        foreach (array_slice($w, 1) as $t) if ($t['t'] === 'word' && $t['role'] === null && ($t['pos'] === 'NOUN' || $t['pos'] === null)) { $subj = $t; break; }
        if ($subj === null) return null;
        $answer = null;
        foreach ($known as $k) {
            if (($k['text'] ?? '') === '' || !in_array($subj['key'], $k['keys'], true) || count($k['keys']) < 2) continue;
            $opposite = $this->entailed($known, self::neg($k));
            if ($opposite !== null) return $this->verdict('conflict', [...$k['used'], ...$opposite], '');
            if ($k['pos'] && $answer === null) $answer = $k;
        }
        if ($answer !== null) return $this->value($answer['text'], $answer['used']);
        return $this->mentioned([$subj['key']]) ? $this->verdict('unknown_value', [], '') : null;
    }
}
