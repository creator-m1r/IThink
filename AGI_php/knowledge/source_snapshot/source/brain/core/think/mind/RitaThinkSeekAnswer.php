<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/infra/RitaMemory.php';
require_once dirname(__DIR__, 2) . '/conscious/RitaEpistemicCalib.php';
require_once dirname(__DIR__, 3) . '/knowledge/research/RitaClaimGraph.php';
require_once __DIR__ . '/RitaThinkSeekHonest.php';

/**
 * Сборка ответа из графа утверждений исследования в rita-answer/1 (Rita/ai-engineer/37 §4, 36 §4; задача f10-4-1).
 *
 * Вход — пробел знания (или список утверждений графа): у каждого утверждения считается истинность парой (s, c) по
 * образцу PLN — сила как доля «за» среди НЕЗАВИСИМЫХ семейств источников и уверенность c = n / (n + k) (переиспользуется
 * RitaEpistemicCalib, а независимость голосов берётся из графа происхождения RitaClaimGraph: перепечатки одного
 * каталога и модели одного семейства — один голос, 30 §6.2). Главное утверждение — с наибольшим s·c; рядом — оговорки
 * (допущения, условия, область применимости, открытые вопросы, опровержения), альтернативы (другие значения и
 * предложения моделей), блок источников со ссылками и доверием и свёрнутый ход мысли. Текст главного утверждения
 * произносится фразой происхождения из rita_provenance_say — слова, заголовки и шаги берутся из данных, в PHP только
 * порядок сборки. Форма блоков и поля ответа — контракт rita-answer/1 (36 §4): text, list, sources, thought.
 *
 * Модуль ничего не пишет: ни в картину мира, ни в постоянную память. Найденное живёт во временном контуре (П-246),
 * переносит супервизор.
 *
 * Низкая уверенность и отказ искать (f10-4-2) не превращают ответ в голое «не знаю»: при c ниже порога главное
 * утверждение остаётся вариантом с причиной сомнения и планом проверки (RitaThinkSeekHonest), а при запрете поиска
 * (options search_allowed=false и refusal=person|network|safety) ответ говорит, что Рита знает сама, почему не ищет
 * и что проверит, если разрешат. Поля ответа plan, low_confidence, search_allowed и refusal добавлены к rita-answer/1.
 */
final class RitaThinkSeekAnswer
{
    public const SCHEMA = 'rita-answer/1';

    private RitaClaimGraph $graph;
    /** Честные формулировки низкой уверенности и отказа искать (f10-4-2): план, причина, отказ. */
    private RitaThinkSeekHonest $honest;
    /** Слова одного словаря rita_order (research.answer), прочитанные один раз на сборку. */
    private ?array $words = null;
    /** Фразы происхождения rita_provenance_say, прочитанные один раз на сборку. */
    private ?array $prov = null;
    /** Доверие к источникам (rita_source_trust) по коду источника. */
    private array $trust = [];

    public function __construct(private RitaMemory $mem, private ?RitaEpistemicCalib $calib = null)
    {
        $this->graph = new RitaClaimGraph($mem);
        $this->honest = new RitaThinkSeekHonest($mem);
    }

    /** Собрать ответ rita-answer/1 по идентификатору пробела знания. */
    public function build(string $gapId, array $opts = []): array
    {
        return $this->assemble($this->graph->claims($gapId), $opts + ['gap_id' => $gapId]);
    }

    /**
     * Собрать ответ по готовому списку утверждений графа (каждое — паспорт research-claim/1 со свидетельствами).
     * → контракт rita-answer/1 с полями главного утверждения, оговорок, альтернатив и источников.
     *
     * options: gap_id; search_allowed (по умолчанию true); refusal — код причины отказа (person|network|safety);
     * need_input — у человека не хватает исходных данных. При низкой уверенности и при отказе искать ответ несёт
     * план проверки; голого «не знаю» без варианта и плана не бывает.
     */
    public function assemble(array $claims, array $opts = []): array
    {
        $judged = [];
        foreach ($claims as $c) if (is_array($c) && (string)($c['id'] ?? '') !== '') $judged[] = $this->judge($c);
        // Разговор просит говорить только утверждения названных видов (main_kinds: определение) — сырые записи
        // извлечения («obj:deformation act:can») в ответ не попадают (L-298m).
        $mainKinds = array_values(array_filter((array)($opts['main_kinds'] ?? []), 'is_string'));
        if ($mainKinds !== []) $judged = array_values(array_filter($judged, static fn(array $j): bool => in_array($j['kind'], $mainKinds, true)));
        $main = $this->pickMain($judged);

        $searchAllowed = ($opts['search_allowed'] ?? true) !== false;
        $refusalCode = (string)($opts['refusal'] ?? '');
        $gapId = (string)($opts['gap_id'] ?? ($main['gap_id'] ?? ''));

        if ($main === null) {
            $plan = $this->honest->plan(null, $opts);
            $blocks = [['kind' => 'text', 'md' => trim($this->word('no_data', 'no data') . ' ' . $this->honest->planTail($plan))]];
            $refusal = null;
            if (!$searchAllowed) {
                $refusal = $this->honest->refusal($refusalCode, null, $plan);
                $blocks = [['kind' => 'text', 'md' => $refusal['knows']],
                    ['kind' => 'text', 'md' => trim($refusal['why'] . ' ' . $refusal['next'])]];
                if ($refusal['steps'] !== [])
                    $blocks[] = ['kind' => 'list', 'items' => $refusal['steps'], 'ordered' => true,
                        'caption' => $this->word('plan_title', 'How to check')];
                $blocks[] = ['kind' => 'sources', 'items' => [], 'title' => $this->word('source_title', 'Sources')];
                $blocks[] = $this->thoughtBlock(false);
            }
            return ['schema' => self::SCHEMA, 'gap_id' => $gapId, 'blocks' => $blocks,
                'provenance' => 'none', 'confidence' => 0.0, 'confidence_label' => 'unknown',
                'main' => null, 'caveats' => [], 'alternatives' => [], 'sources' => [],
                'plan' => $plan, 'low_confidence' => true, 'search_allowed' => $searchAllowed, 'refusal' => $refusal];
        }

        $caveats = $this->caveats($main, $judged);
        $alternatives = $this->alternatives($main, $judged);
        $sources = $this->sourceItems($judged);

        $low = $this->honest->low($main);
        $plan = ($low || !$searchAllowed) ? $this->honest->plan($main, $opts) : [];
        $why = $this->honest->why($main);
        $text = $this->mainText($main);
        if ($low) {
            // У предложения модели уже сказано «я не проверяла» — добавляем к нему план; иначе честная фраза сомнения.
            $text = $main['provenance'] === 'model_proposal'
                ? trim($text . ' ' . $this->honest->planTail($plan))
                : $this->honest->lowText($main['text'], $why, $plan,
                    $main['provenance'] === 'found' || $main['provenance'] === 'verified' ? (int)round(100 * (float)$main['s'] * (float)$main['c']) : null);
        }

        $blocks = [['kind' => 'text', 'md' => $text]];
        if ($caveats !== [])
            $blocks[] = ['kind' => 'list', 'items' => $caveats, 'ordered' => false, 'caption' => $this->word('caveat_title', 'Caveats')];
        if ($alternatives !== [])
            $blocks[] = ['kind' => 'list', 'items' => array_map(static fn(array $a): string => (string)$a['text'], $alternatives),
                'ordered' => false, 'caption' => $this->word('alternative_title', 'Alternatives')];

        $refusal = null;
        if (!$searchAllowed) {
            $refusal = $this->honest->refusal($refusalCode, $text, $plan);
            $blocks[] = ['kind' => 'text', 'md' => trim($refusal['why'] . ' ' . $refusal['next'])];
            if ($refusal['steps'] !== [])
                $blocks[] = ['kind' => 'list', 'items' => $refusal['steps'], 'ordered' => true,
                    'caption' => $this->word('plan_title', 'How to check')];
        }
        $blocks[] = ['kind' => 'sources', 'items' => $sources, 'title' => $this->word('source_title', 'Sources')];
        $blocks[] = $this->thoughtBlock($plan !== []);

        return ['schema' => self::SCHEMA, 'gap_id' => $gapId, 'blocks' => $blocks,
            'provenance' => $main['provenance'], 'confidence' => $main['c'], 'confidence_label' => $main['label'],
            's' => $main['s'], 'c' => $main['c'],
            'main' => $this->flat($main), 'caveats' => $caveats, 'alternatives' => $alternatives, 'sources' => $sources,
            'plan' => $plan, 'low_confidence' => $low, 'search_allowed' => $searchAllowed, 'refusal' => $refusal];
    }

    /** Свёрнутый ход мысли: четыре обязательных шага, при плане проверки — пятый (слова из данных). */
    private function thoughtBlock(bool $withPlan): array
    {
        $steps = [$this->word('thought_gap', 'gap'), $this->word('thought_claims', 'claims'),
            $this->word('thought_verify', 'verify'), $this->word('thought_answer', 'answer')];
        if ($withPlan) $steps[] = $this->word('thought_plan', 'plan');
        return ['kind' => 'thought', 'collapsed' => true, 'steps' => $steps];
    }

    /**
     * Разбор одного утверждения: истинность (s, c) по независимым свидетельствам, происхождение, текст и оценка.
     * Свидетельства берутся из паспорта research-claim/1; семейство источника — из групп независимости графа.
     */
    private function judge(array $claim): array
    {
        $ev = array_values(array_filter((array)($claim['evidence'] ?? []), 'is_array'));
        $sources = [];
        foreach ($ev as $e) { $s = (string)($e['source_id'] ?? ''); if ($s !== '') $sources[$s] = true; }
        $family = [];
        foreach ($this->graph->independence(array_keys($sources)) as $i => $group)
            foreach ((array)($group['sources'] ?? []) as $s) $family[(string)$s] = 'f' . $i;

        $entries = [];
        foreach ($ev as $e) {
            $sid = (string)($e['source_id'] ?? '');
            $sign = (string)($e['sign'] ?? 'context');
            $entries[] = ['family' => $family[$sid] ?? ($sid !== '' ? $sid : 'unknown'),
                'strength' => $sign === 'support' ? 1.0 : ($sign === 'refute' ? 0.0 : 0.5),
                'weight' => $this->weight($sid, $e)];
        }
        $t = $this->calib()->truth($entries);
        $s = (float)$t['s']; $c = (float)$t['c'];

        return ['claim' => $claim, 'gap_id' => (string)($claim['gap_id'] ?? ''), 'id' => (string)($claim['id'] ?? ''),
            'subject' => (string)($claim['subject'] ?? ''), 'predicate' => (string)($claim['predicate'] ?? ''),
            'value' => (string)($claim['value'] ?? ''), 'unit' => (string)($claim['unit'] ?? ''),
            'kind' => (string)($claim['kind'] ?? ''), 'status' => (string)($claim['status'] ?? ''),
            's' => $s, 'c' => $c, 'label' => (string)($t['label'] ?? 'unknown'),
            'provenance' => $this->provenanceOf($claim, $ev), 'sources' => array_keys($sources), 'evidence' => $ev,
            'text' => $this->claimText($claim), 'score' => round($s * $c, 6)];
    }

    /** Главное утверждение — наибольшее s·c; при равенстве — выше уверенность, затем сила, затем стабильный id. */
    private function pickMain(array $judged): ?array
    {
        if ($judged === []) return null;
        usort($judged, static function (array $a, array $b): int {
            return ($b['score'] <=> $a['score']) ?: ($b['c'] <=> $a['c']) ?: ($b['s'] <=> $a['s']) ?: strcmp((string)$a['id'], (string)$b['id']);
        });
        return $judged[0];
    }

    /**
     * Оговорки главного утверждения (37 §4): допущения, условие истинности, область применимости, открытые вопросы и
     * опровергающие свидетельства. Повторы не дублируются, число ограничено max_caveats.
     */
    private function caveats(array $main, array $judged): array
    {
        $c = $main['claim'];
        $out = [];
        foreach ((array)($c['assumptions'] ?? []) as $x)
            $this->push($out, $this->fill($this->word('caveat_assumption', 'assumption: {x}'), ['x' => trim((string)$x)]));
        $cond = trim((string)($c['truth_conditions'] ?? ''));
        if ($cond !== '') $this->push($out, $this->fill($this->word('caveat_condition', 'condition: {x}'), ['x' => $cond]));
        $appl = trim((string)($c['applicability'] ?? ''));
        if ($appl !== '') $this->push($out, $this->fill($this->word('caveat_applicability', 'applicability: {x}'), ['x' => $appl]));
        foreach ((array)($c['open_questions'] ?? []) as $x)
            $this->push($out, $this->fill($this->word('caveat_open', 'open: {x}'), ['x' => trim((string)$x)]));
        // Опровержение, привязанное прямо к главному: цитата или утверждение как есть.
        foreach ($main['evidence'] as $e) {
            if ((string)($e['sign'] ?? '') !== 'refute') continue;
            $q = trim((string)($e['quote'] ?? ''));
            $this->push($out, $this->fill($this->word('caveat_contrary', 'contrary: {x}'), ['x' => $q !== '' ? $q : $main['text']]));
        }
        return array_slice($out, 0, max(0, (int)$this->word('max_caveats', '6')));
    }

    /**
     * Альтернативы (37 §4): другие утверждения пробела — иные значения и предложения моделей. Разные предикаты и
     * значения не схлопываются; повторы одного (предикат, значение, единица) остаются в сильнейшей редакции.
     */
    private function alternatives(array $main, array $judged): array
    {
        $sorted = $judged;
        usort($sorted, static fn(array $a, array $b): int => ($b['score'] <=> $a['score']) ?: strcmp((string)$a['id'], (string)$b['id']));
        $seen = [$this->key($main) => true];
        $out = [];
        foreach ($sorted as $j) {
            if ($j['id'] === $main['id']) continue;
            $k = $this->key($j);
            if (isset($seen[$k])) continue;
            if ($j['provenance'] === 'none' && $j['score'] <= 0) continue;   // голое утверждение без свидетельств — не вариант
            $seen[$k] = true;
            $tpl = $this->word('alternative_prefix', 'also: {x}');
            $out[] = ['claim_id' => $j['id'], 'text' => $this->fill($tpl, ['x' => $j['text']]), 'value' => $j['value'],
                'unit' => $j['unit'], 's' => $j['s'], 'c' => $j['c'], 'provenance' => $j['provenance'], 'status' => $j['status']];
            if (count($out) >= max(0, (int)$this->word('max_alternatives', '3'))) break;
        }
        return $out;
    }

    /** Блок источников: уникальные источники всех утверждений с локатором, доверием и знаком (36 §4). */
    private function sourceItems(array $judged): array
    {
        $seen = [];
        $items = [];
        foreach ($judged as $j) foreach ($j['evidence'] as $e) {
            $sid = (string)($e['source_id'] ?? '');
            if ($sid === '' || isset($seen[$sid])) continue;
            $seen[$sid] = true;
            $title = trim((string)($e['title'] ?? ''));
            $items[] = ['source_id' => $sid, 'title' => $title !== '' ? $title : $sid, 'url' => (string)($e['locator'] ?? ''),
                'trust' => $this->weight($sid, $e), 'sign' => (string)($e['sign'] ?? ''), 'origin_kind' => (string)($e['origin_kind'] ?? '')];
        }
        return $items;
    }

    /** Текст главного утверждения с фразой происхождения (данные rita_provenance_say). */
    private function mainText(array $main): string
    {
        $tpl = $this->provPhrase($main['provenance']);
        // Ответ модели не в виде определения («У змеи нет лап.», «Это не так…») — цитатой: «Алиса отвечает: …» (D-479m).
        if ($main['provenance'] === 'model_proposal' && $main['text'] !== '' && mb_strtoupper(mb_substr($main['text'], 0, 1)) === mb_substr($main['text'], 0, 1)
            && ($q = $this->provPhrase('model_answer')) !== '{claim}') $tpl = $q;
        return $this->fill($tpl, ['claim' => $main['text'], 'n' => (string)count($main['sources']),
            'model' => $this->modelName($main)]);
    }

    /** Имя внешней модели для фразы происхождения: заголовок её свидетельства, иначе родовое слово из данных. */
    private function modelName(array $main): string
    {
        if ($main['provenance'] === 'model_proposal') {
            foreach ($main['evidence'] as $e) {
                if ((string)($e['origin_kind'] ?? '') !== 'model_proposal') continue;
                $title = trim((string)($e['title'] ?? ''));
                // Имя модели для человека — данные (model_name_<код>: «alice» → «Алиса»).
                if ($title !== '') return $this->word('model_name_' . $title, $title);
            }
        }
        return $this->word('model_label', 'model');
    }

    /** Происхождение утверждения: предложение модели, расчёт, проверенное или найденное (37 §2). */
    private function provenanceOf(array $claim, array $ev): string
    {
        $kinds = [];
        foreach ($ev as $e) { $k = (string)($e['origin_kind'] ?? ''); if ($k !== '') $kinds[$k] = true; }
        $nonModel = array_filter(array_keys($kinds), static fn(string $k): bool => $k !== 'model_proposal');
        if (isset($kinds['model_proposal']) && $nonModel === []) return 'model_proposal';
        if (in_array((string)($claim['kind'] ?? ''), ['derived', 'computed', 'calculated'], true)) return 'derived';
        if ((string)($claim['status'] ?? '') === 'corroborated') return 'verified';
        return $ev !== [] ? 'found' : 'none';
    }

    /** Доверие к источнику: из опыта rita_source_trust, иначе 1; предложение модели — половинный вес. */
    private function weight(string $sid, array $e): float
    {
        if ((string)($e['origin_kind'] ?? '') === 'model_proposal') return 0.5;
        if ($sid === '') return 1.0;
        if (!array_key_exists($sid, $this->trust)) {
            $t = $this->mem->value('SELECT trust FROM rita_source_trust WHERE source = ?', [$sid]);
            $this->trust[$sid] = $t === null ? 1.0 : max(0.05, min(1.0, (float)$t));
        }
        return $this->trust[$sid];
    }

    /** Текст утверждения из паспорта: предмет (или ссылка на объект), предикат и значение с единицей. */
    private function claimText(array $claim): string
    {
        // Предложение модели произносится её словами (значение), без кода предиката.
        if ((string)($claim['predicate'] ?? '') === 'model_proposal') {
            // Внутри фразы «Алиса предполагает, что …»: без точки в конце, предмет — со строчной («что графен — …»).
            $v = rtrim(trim((string)($claim['value'] ?? '')), '.');
            $subj = mb_strtolower(trim((string)($claim['subject'] ?? '')));
            if ($subj !== '' && mb_strtolower(mb_substr($v, 0, mb_strlen($subj))) === $subj && preg_match('/^\s*[—–-]/u', mb_substr($v, mb_strlen($subj))))
                $v = $subj . mb_substr($v, mb_strlen($subj));
            return $v;
        }
        $object = trim((string)($claim['object'] ?? ''));
        // Определение «X — Y» (L-291m) произносится целиком: предмет, связка из данных и определение.
        if ((string)($claim['kind'] ?? '') === $this->word('kind_definition', 'definition') && $object !== '')
            return trim((string)($claim['subject'] ?? '')) . $this->word('define_join', ' — ') . $object;
        $subject = $this->spokenName($object !== '' ? $object : trim((string)($claim['subject'] ?? '')));
        $val = trim((string)($claim['value'] ?? '') . ' ' . (string)($claim['unit'] ?? ''));
        // Свойство-код (dynamic_load_rating) вслух не произносится: его русское имя — через английское имя понятия;
        // имени нет — «предмет: значение» (D-494m: служебные коды в речи — ошибка).
        $pred = trim((string)($claim['predicate'] ?? ''));
        if (preg_match('/^[a-z][a-z0-9_]*$/', $pred)) {
            $named = $this->spokenName(str_replace('_', ' ', $pred), true);
            if ($named === '') return $val !== '' ? $subject . $this->word('value_join', ': ') . $val : $subject;
            $pred = $named;
        }
        return implode(' ', array_values(array_filter([$subject, $pred, $val], static fn(string $x): bool => $x !== '')));
    }

    /** Имя для речи: id понятия (obj:bearing) или английское имя → русское название понятия; иначе как есть (или '' при $strict). */
    private function spokenName(string $x, bool $strict = false): string
    {
        $x = trim($x);
        try {
            if (preg_match('/^[a-z]+:[\w]+$/', $x)) { $h = $this->mem->value('SELECT head FROM rita_concept WHERE id = ?', [$x]); if ($h !== null) return (string)$h; }
            elseif (preg_match('/^[a-z][a-z ]*$/', $x)) {
                $h = $this->mem->value("SELECT c.head FROM rita_connector k JOIN rita_concept c ON c.id = k.concept WHERE k.layer = 'en' AND k.form = ? ORDER BY LENGTH(k.concept) LIMIT 1", [$x]);
                if ($h !== null) return (string)$h;
            }
        } catch (Throwable) {}
        return $strict ? '' : $x;
    }

    /** Свёрнутая запись утверждения для поля main/alternatives. */
    private function flat(array $j): array
    {
        return ['claim_id' => $j['id'], 'subject' => $j['subject'], 'predicate' => $j['predicate'], 'value' => $j['value'],
            'unit' => $j['unit'], 'kind' => $j['kind'], 'status' => $j['status'], 'text' => $j['text'],
            's' => $j['s'], 'c' => $j['c'], 'provenance' => $j['provenance']];
    }

    /** Ключ схлопывания альтернатив: один предикат, значение и единица — один вариант. */
    private function key(array $j): string
    {
        return $j['predicate'] . "\n" . $j['value'] . "\n" . $j['unit'];
    }

    /** Фраза происхождения по коду из данных; без данных — только само утверждение. */
    private function provPhrase(string $code): string
    {
        if ($this->prov === null) {
            $this->prov = [];
            foreach ($this->mem->rows('SELECT key_name, say FROM rita_provenance_say WHERE n = 1 ORDER BY key_name') as $r)
                $this->prov[(string)$r['key_name']] = (string)$r['say'];
        }
        return $this->prov[$code] ?? '{claim}';
    }

    /** Слово одного словаря rita_order (research.answer) или запасное ASCII-значение. */
    private function word(string $key, string $fallback): string
    {
        if ($this->words === null) {
            $this->words = [];
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'research.answer' AND version = 1 ORDER BY n") as $r)
                $this->words[(string)$r['key_name']] = (string)$r['dir'];
        }
        return $this->words[$key] ?? $fallback;
    }

    /** Подстановка {claim}, {n}, {model}, {x} в шаблон-строку данных. */
    private function fill(string $tpl, array $vars): string
    {
        $search = []; $replace = [];
        foreach ($vars as $k => $v) { $search[] = '{' . $k . '}'; $replace[] = (string)$v; }
        return trim(str_replace($search, $replace, $tpl));
    }

    /** Добавить строку в список, если она непустая и ещё не встречалась. */
    private function push(array &$list, string $value): void
    {
        if ($value !== '' && !in_array($value, $list, true)) $list[] = $value;
    }

    private function calib(): RitaEpistemicCalib
    {
        return $this->calib ??= new RitaEpistemicCalib($this->mem);
    }
}
