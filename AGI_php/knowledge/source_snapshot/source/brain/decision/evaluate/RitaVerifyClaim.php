<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/knowledge/world/RitaWorld.php';
require_once dirname(__DIR__, 2) . '/knowledge/world/RitaMeasure.php';
require_once dirname(__DIR__, 2) . '/knowledge/lexicon/RitaWord.php';
require_once dirname(__DIR__, 2) . '/knowledge/rules/RitaExpression.php';
require_once dirname(__DIR__, 2) . '/language/understanding/RitaSentence.php';
require_once dirname(__DIR__, 2) . '/perception/RitaPerceive.php';
require_once dirname(__DIR__, 2) . '/infra/RitaTrace.php';

/**
 * Универсальная сверка утверждений собеседника с картиной мира
 * (Rita/ai-engineer/02-TZ-UNDERSTANDING-AND-DIALOGUE.md, раздел 3; 00-DIAGNOSIS-AND-TARGET.md, цель 2, L-180, L-225;
 * 11-CODEBASE-BLUEPRINT-40K.md, модуль 11).
 *
 * Невопросительное утверждение проходит слои сверки, каждый — только чтение картины мира:
 *   0. Рамка вопроса-проверки снимается до сверки («правда ли, что…», «верно ли, что…»): проверяемое утверждение
 *      разбирается как утверждение, а не как вопрос о слове;
 *   1. Таксономия и несовместимость (is_a / disjoint): «кит — рыба» спорит с записью «кит — млекопитающее»;
 *   2. Численные меры (rita_measure): сравнение двух понятий по общему сопоставимому параметру («Луна больше
 *      Солнца» — по среднему радиусу) и точка фазового перехода при глаголе процесса («вода замерзает при ста
 *      градусах» — по температуре плавления); числа словами читаются по rita_numword;
 *   3. Равенство: обе части — арифметика, итог считается RitaExpression («два плюс два равно четырём»);
 *   4. Событие: участники и направление сверяются с rita_event («Солнце вращается вокруг Земли» — перевёрнуто);
 *   5. Умение и признак: can / cannot и has_prop («пингвин летает», «вода мокрая»);
 *   6. Законы сохранения (rita_law): производительность, высота и мощность привода сверяются с законом сохранения
 *      энергии (полезная мощность подъёма против мощности привода с КПД).
 *
 * Ответ — согласие или доказательное возражение с адресами записей (rita_measure:…, rita_relation:…, rita_event:…,
 * rita_law:…). Все русские слова, обороты, единицы и шаблоны речи — строки rita_verify, rita_numword и rita_mind_say
 * в Rita/kb/99-verify-claims.sql; в коде только порядок мышления. Формат ответа — rita-verify/1.
 */
final class RitaVerifyClaim
{
    public const FORMAT = 'rita-verify/1';
    private const MAX_TEXT = 1000;

    private ?array $data = null;
    private ?array $say = null;
    private ?array $numwords = null;
    private RitaSentence $sentence;

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word, private ?RitaTrace $trace = null)
    {
        $this->sentence = new RitaSentence($word, $mem, $trace ?? new RitaTrace());
    }

    public static function make(RitaMemory $mem, ?RitaWorld $world = null, ?RitaWord $word = null): self
    {
        $trace = new RitaTrace();
        return new self($mem, $world ?? new RitaWorld($mem, $trace), $word ?? new RitaWord($mem), $trace);
    }

    /**
     * Вход порта/шлюза: { text }. → rita-verify/1. Проверить не удалось — status none.
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    public function run(array $in): array
    {
        foreach (array_keys($in) as $key) if ($key !== 'text') throw new InvalidArgumentException('Неизвестное поле verify: ' . $key . '.');
        $text = is_string($in['text'] ?? null) ? trim($in['text']) : '';
        if ($text === '' || mb_strlen($text) > self::MAX_TEXT) throw new InvalidArgumentException('text: непустая строка до ' . self::MAX_TEXT . ' знаков.');
        return $this->verify($text) ?? ['format' => self::FORMAT, 'text' => $text, 'status' => 'none', 'kind' => 'none',
            'verdict' => 'none', 'claim' => null, 'answer' => null, 'proof' => [], 'values' => []];
    }

    /**
     * Проверить утверждение. → { format, text, status: known, kind: isa|measure|phase|law|equal|event|can|prop,
     * verdict: agree|object, claim, answer, proof, values } или null, если это не утверждение либо сверка невозможна.
     * @return array<string,mixed>|null
     */
    public function verify(string $text): ?array
    {
        $text = $this->stripFrames(trim($text));
        if ($text === '' || mb_strlen($text) > self::MAX_TEXT || str_contains($text, '?')) return null;
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        if (($sit['qword'] ?? null) !== null || ($sit['qmark'] ?? 'no') === 'yes') return null;

        $entities = [];
        foreach ((array)$sit['nps'] as $np) {
            if (($np['prep'] ?? null) !== null) continue;
            $c = $this->entityConcept($np);
            if ($c !== null && !in_array($c, array_column($entities, 'concept'), true)) $entities[] = ['concept' => $c, 'head' => (string)$np['head']];
        }
        $words = array_map(fn($r) => mb_strtolower((string)$r['word']), (array)$sit['readings']);
        $verb = $this->firstVerb((array)$sit['readings']);
        // Несколько предложений — не одно утверждение: слои, где важен один подлежащий (равенство, событие, умение,
        // признак), на такой реплике не срабатывают, иначе «Все птицы летают. Воробей — птица. Летит ли воробей?»
        // получало бы ответ про птицу вообще (L-309m).
        $multi = preg_match('/[.!;]\s+\p{L}/u', $text) === 1;

        $verdict = $this->verifyLaw($text);
        if ($verdict === null) $verdict = $this->verifyPhase($text, $entities, $verb);
        if ($verdict === null && !$multi) $verdict = $this->verifyEqual($text);
        if ($verdict === null) $verdict = $this->verifyMeasure($entities, $words);
        if ($verdict === null && !$multi) $verdict = $this->verifyEvent($sit, $entities, $verb);
        if ($verdict === null && !$multi) $verdict = $this->verifyCan($entities, $verb, (string)($sit['neg'] ?? 'no'));
        if ($verdict === null && !$multi) $verdict = $this->verifyProp($sit, $entities);
        if ($verdict === null && ($sit['copula'] ?? 'no') === 'yes' && count($entities) >= 2) $verdict = $this->verifyIsa($entities);
        if ($verdict === null) return null;

        $this->trace?->step('reasoning', 'reasoning.verify@1', sprintf('%s %s', (string)$verdict['kind'], (string)$verdict['verdict']));
        return ['format' => self::FORMAT, 'text' => $text, 'status' => 'known'] + $verdict;
    }

    /**
     * Контрфактика разговора (D-504m, пункт 6 аудита 85): «Что будет, если съесть луну?». Порядок — как у человека:
     *   1. Снять оборот вопроса (rita_verify, kind = hypo.ask);
     *   2. Взять действие глагола и предмет, с которым действие делают;
     *   3. Сверить род предмета с требованием действия (kind = hypo.need: «съесть» требует пищи): не тот род —
     *      действие невозможно, и сказано почему;
     *   4. Род подходит — сказать, что это возможно, и честно признать, что следствия не знаю;
     *   5. Действия нет в картине мира — честный отказ, а не определение слова.
     * → {kind: hypo, verdict: impossible|possible|unknown, claim, answer, proof, values} | null
     * @return array<string,mixed>|null
     */
    public function hypothetical(string $text): ?array
    {
        $t = RitaWord::norm(trim($text));
        if ($t === '' || mb_strlen($t) > self::MAX_TEXT) return null;
        $frames = array_keys($this->allData('hypo.ask'));
        usort($frames, static fn(string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));
        $frame = '';
        foreach ($frames as $f) {
            $fn = RitaWord::norm((string)$f);
            if ($fn !== '' && str_starts_with($t, $fn)) { $frame = $fn; break; }
        }
        if ($frame === '') return null;
        $body = rtrim(trim(mb_substr($t, mb_strlen($frame)), " \t,:—-"), '?');
        if ($body === '') return null;

        $sit = $this->sentence->understand((new RitaPerceive())->units($body));
        $verb = $this->firstVerb((array)$sit['readings']);
        $obj = null;
        foreach ((array)$sit['nps'] as $np) {
            if (($np['prep'] ?? null) !== null) continue;
            $c = $this->entityConcept($np);
            if ($c !== null) { $obj = $c; break; }
        }
        if ($obj === null) return null;

        $meaning = $verb !== null ? $this->world->verbMeaning((string)$verb['lemma']) : null;
        $actId = ($meaning !== null && (string)($meaning['kind'] ?? '') === 'action') ? (string)$meaning['id'] : '';
        $actWord = (string)($verb['word'] ?? $verb['lemma'] ?? '');
        $base = ['kind' => 'hypo', 'claim' => ['obj' => $obj, 'act' => $actId, 'need' => ''], 'proof' => [],
            'values' => ['obj' => $obj, 'act' => $actId]];

        $need = $actId !== '' ? $this->data('hypo.need', $actId) : '';
        if ($need === '') {
            $base['verdict'] = 'unknown';
            $base['answer'] = $this->say('hypo_unknown', ['obj' => $this->label($obj)]);
            return $base;
        }
        $base['claim']['need'] = $need;
        $base['values']['need'] = $need;
        if (!$this->world->isa($obj, $need)) {
            $genus = (string)($this->world->genus($obj) ?? '');
            $evidence = $genus !== '' ? $this->world->isaEvidence($obj, $genus) : null;
            $proof = (array)($evidence['proof'] ?? []);
            if ($proof === [] && $genus !== '') $proof = ["rita_relation:{$obj}|is_a|{$genus}"];
            $base['verdict'] = 'impossible';
            $base['proof'] = $proof;
            $base['answer'] = $this->say('hypo_impossible', ['obj' => $this->label($obj), 'need' => $this->label($need)]);
            return $base;
        }
        $base['verdict'] = 'possible';
        $base['proof'] = ["rita_relation:{$obj}|is_a|{$need}"];
        $base['answer'] = $this->say('hypo_possible', ['obj' => $this->label($obj), 'need' => $this->label($need)]);
        return $base;
    }

    /**
     * Снять рамку вопроса-проверки в начале реплики (данные rita_verify, kind = frame) и знак вопроса в конце:
     * «Правда ли, что вода кипит при ста градусах?» → «вода кипит при ста градусах». Середина с вопросом — не
     * утверждение, её сверка не берёт.
     */
    private function stripFrames(string $text): string
    {
        $frames = [];
        foreach ($this->allData('frame') as $value) foreach (explode('|', $value) as $frame) if (trim($frame) !== '') $frames[] = trim($frame);
        usort($frames, static fn(string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));
        for ($changed = true; $changed;) {
            $changed = false;
            foreach ($frames as $frame) {
                if (mb_strtolower(mb_substr($text, 0, mb_strlen($frame))) !== mb_strtolower($frame)) continue;
                $text = ltrim(mb_substr($text, mb_strlen($frame)), " \t,:-—");
                $changed = true;
                break;
            }
        }
        return rtrim(rtrim($text), '?');
    }

    /** Слой 2в. Равенство: обе части — арифметика, итог считается точным выражением (RitaExpression). */
    private function verifyEqual(string $text): ?array
    {
        $units = (new RitaPerceive())->units($text);
        $eq = [];
        foreach ($units as $i => $u) {
            $t = (string)($u['t'] ?? '');
            if ($t === 'op' && (string)$u['text'] === '=') { $eq[] = $i; continue; }
            if ($t === 'word' && $this->data('eq_word', RitaWord::norm((string)$u['text'])) !== '') $eq[] = $i;
        }
        if (count($eq) !== 1) return null;
        $leftUnits = array_slice($units, 0, $eq[0]);
        $rightUnits = array_slice($units, $eq[0] + 1);
        $left = $this->expressionOf($leftUnits);
        $right = $this->expressionOf($rightUnits);
        if ($left === null || $right === null) return null;
        try { $lv = RitaExpression::evaluate($left); $rv = RitaExpression::evaluate($right); }
        catch (Throwable) { return null; }
        if (!is_finite($lv) || !is_finite($rv)) return null;
        $value = $this->numberText($lv);
        $proof = ["rita_expression:{$left}={$value}"];
        $base = ['kind' => 'equal', 'claim' => ['left' => $left, 'right' => $right, 'value' => $value],
            'proof' => $proof, 'values' => ['left' => $lv, 'right' => $rv, 'value' => $value]];
        if (abs($lv - $rv) < 1e-9) {
            return $base + ['verdict' => 'agree', 'answer' => $this->say('equal_agree', [
                'left' => $this->unitsText($leftUnits), 'value' => $value])];
        }
        return $base + ['verdict' => 'object', 'answer' => $this->say('equal_object', [
            'left' => $this->unitsText($leftUnits), 'value' => $value, 'right' => $this->claimText($rightUnits, $rv)])];
    }

    /** Выражение из единиц разбора: числа цифрами и словами (rita_numword), знаки действий — данные rita_verify. */
    private function expressionOf(array $units): ?string
    {
        $out = [];
        $acc = null;
        $flush = static function () use (&$out, &$acc): void { if ($acc !== null) { $out[] = (string)$acc; $acc = null; } };
        foreach ($units as $u) {
            $t = (string)($u['t'] ?? '');
            if ($t === 'num') {
                $flush();
                $f = (array)($u['num'] ?? [0, 1]);
                $n = (int)($f[0] ?? 0); $d = (int)($f[1] ?? 1);
                $out[] = $d === 1 ? (string)$n : "({$n}/{$d})";
                continue;
            }
            if ($t === 'word') {
                $low = RitaWord::norm((string)$u['text']);
                $n = $this->numWords()[$low] ?? null;
                if ($n !== null) { $acc = ($acc ?? 0) + $n; continue; }
                $op = $this->data('expr_op', $low);
                if ($op !== '') { $flush(); $out[] = $op; continue; }
                return null;
            }
            if ($t === 'op') {
                $v = (string)$u['text'];
                if ($v === '(' || $v === ')') { $flush(); $out[] = $v; continue; }
                if (!in_array($v, ['+', '-', '*', '/', '^'], true)) return null;
                $flush();
                $out[] = $v;
                continue;
            }
            if (in_array($t, ['punct', 'comma', 'dot', 'dash'], true)) continue;
            return null;
        }
        $flush();
        return $out === [] ? null : implode('', $out);
    }

    /** Слой 2г. Событие: подлежащее, глагол и направление («вокруг Земли») сверяются с rita_event. */
    private function verifyEvent(array $sit, array $entities, ?array $verb): ?array
    {
        if ($verb === null || $entities === []) return null;
        $subj = (string)$entities[0]['concept'];
        $subjHead = (string)($entities[0]['head'] ?? '');
        $obj = null; $objHead = ''; $prep = null;
        foreach ((array)$sit['nps'] as $np) {
            if (($np['prep'] ?? null) === null) continue;
            $c = $this->entityConcept($np);
            if ($c === null) continue;
            $obj = $c; $objHead = (string)($np['head'] ?? ''); $prep = (string)$np['prep'];
            break;
        }
        if ($obj === null || $prep === null || $prep === '') return null;
        $claim = ['subj' => $subj, 'head' => $subjHead, 'prep' => $prep, 'obj' => $obj, 'obj_head' => $objHead];
        $direct = $this->world->eventByVerb($subj, $verb['lemma']);
        if ($direct !== null) {
            $tail = (string)($this->world->event($direct)['tail'] ?? '');
            if ($tail !== '' && $this->tailFits($tail, $prep, $obj, $objHead)) return $this->eventAnswer('agree', $direct, $claim);
            if ($tail !== '') return $this->eventAnswer('tail', $direct, $claim);
        }
        // Обратный порядок: событие записано за нашим дополнением и указывает на наше подлежащее.
        foreach ($this->world->eventsByVerb($verb['lemma']) as $id) {
            $e = $this->world->event($id);
            if ($e === null || !$this->world->fits((string)$e['subj'], $obj)) continue;
            $tail = (string)($e['tail'] ?? '');
            if ($tail !== '' && $this->tailFits($tail, $prep, $subj, $subjHead)) return $this->eventAnswer('reverse', $id, $claim);
        }
        return null;
    }

    /** Подходит ли хвост события (предлог и слово) к предлогу и понятию утверждения. */
    private function tailFits(string $tail, string $prep, string $concept, string $head): bool
    {
        $parts = preg_split('/\s+/u', trim($tail)) ?: [];
        if (RitaWord::norm((string)array_shift($parts)) !== RitaWord::norm($prep)) return false;
        foreach ($parts as $word) {
            $lemma = explode(':', (string)$word)[0];
            if ($head !== '' && RitaWord::norm($lemma) === RitaWord::norm($head)) return true;
            $c = $this->world->findByName($lemma, []);
            if ($c === null) continue;
            if ($c === $concept || $this->world->isa($concept, $c) || $this->world->isa($c, $concept)) return true;
        }
        return false;
    }

    /** Падеж дополнения из хвоста события: «солнце:gen_sg» → gen_sg. */
    private function tailGram(string $tail): string
    {
        $parts = preg_split('/\s+/u', trim($tail)) ?: [];
        $p = explode(':', (string)end($parts), 2);
        return (string)($p[1] ?? 'gen_sg');
    }

    /** Хвост события словами: «вокруг солнце:gen_sg» → «вокруг солнца». */
    private function tailSay(string $tail): string
    {
        $parts = preg_split('/\s+/u', trim($tail)) ?: [];
        $prep = (string)array_shift($parts);
        $words = [];
        foreach ($parts as $word) {
            $p = explode(':', (string)$word, 2);
            $lemma = (string)$p[0]; $gram = (string)($p[1] ?? '');
            $c = $this->world->findByName($lemma, []);
            $words[] = $c !== null ? $this->labelCase($c, $gram !== '' ? $gram : 'nom_sg')
                : ($gram !== '' ? ($this->word->inflect($lemma, $gram) ?? $lemma) : $lemma);
        }
        return trim($prep . ' ' . implode(' ', $words));
    }

    /** Хвост утверждения словами — для возражения («а не Солнце вокруг Земли»). */
    private function claimTailSay(array $claim, string $gram): string
    {
        $obj = (string)$claim['obj'];
        $words = $this->world->concept($obj) !== null ? $this->labelCase($obj, $gram) : (string)($claim['obj_head'] ?? '');
        return trim((string)$claim['prep'] . ' ' . $words);
    }

    /** Ответ по событию: agree — подтверждение, reverse/tail — возражение с настоящим направлением. */
    private function eventAnswer(string $mode, string $id, array $claim): ?array
    {
        $e = $this->world->event($id);
        if ($e === null) return null;
        $subj = (string)$e['subj'];
        $verb = explode('/', (string)$e['verb'])[0];
        $num = (string)($e['num'] ?? 'sg');
        $verbSay = $this->word->inflect($verb, $num === 'pl' ? '3p' : '3s') ?? $verb;
        $tail = (string)($e['tail'] ?? '');
        $proof = ['rita_event:' . $id];
        $vars = ['subj' => $this->label($subj), 'verb' => $verbSay, 'tail' => $this->tailSay($tail),
            'claim_subj' => $this->label((string)$claim['subj']), 'claim_tail' => $this->claimTailSay($claim, $this->tailGram($tail)),
            'proof' => $this->proofText($proof)];
        $key = match ($mode) { 'agree' => 'event_agree', 'reverse' => 'event_object', default => 'event_tail' };
        return ['kind' => 'event', 'verdict' => $mode === 'agree' ? 'agree' : 'object',
            'claim' => ['subj' => $subj, 'verb' => $verb, 'tail' => $tail], 'answer' => $this->say($key, $vars),
            'proof' => $proof, 'values' => ['event' => $id, 'subj' => $subj, 'verb' => $verb, 'tail' => $tail]];
    }

    /** Слой 2д. Умение и исключение: can / cannot («пингвин летает», «пингвин не летает»). */
    private function verifyCan(array $entities, ?array $verb, string $neg): ?array
    {
        if ($verb === null || $entities === []) return null;
        $subj = (string)$entities[0]['concept'];
        if ($subj === 'self:rita') return null;
        $acts = $this->world->actionsOfVerb($verb['lemma']);
        if ($acts === []) return null;
        $actWord = (string)($verb['word'] ?? '');
        foreach ($this->world->relations($subj, 'cannot') as $r) {
            if (!in_array((string)$r['obj'], $acts, true)) continue;
            $proof = (array)$r['proof'];
            $vars = ['subj' => $this->label($subj), 'act' => $this->actSay((string)$r['obj'], $actWord), 'proof' => $this->proofText($proof)];
            return ['kind' => 'can', 'verdict' => $neg === 'yes' ? 'agree' : 'object',
                'claim' => ['subj' => $subj, 'act' => (string)$r['obj'], 'neg' => true],
                'answer' => $this->say($neg === 'yes' ? 'cannot_agree' : 'cannot_object', $vars),
                'proof' => $proof, 'values' => ['act' => (string)$r['obj']]];
        }
        foreach ($this->world->relations($subj, 'can') as $r) {
            if (!in_array((string)$r['obj'], $acts, true)) continue;
            $proof = (array)$r['proof'];
            $typical = ($r['from'] ?? $subj) !== $subj && ($r['quant'] ?? '') === 'typical';
            $vars = ['subj' => $this->label($subj), 'act' => $this->actSay((string)$r['obj'], $actWord), 'proof' => $this->proofText($proof)];
            if ($neg === 'yes') return ['kind' => 'can', 'verdict' => 'object',
                'claim' => ['subj' => $subj, 'act' => (string)$r['obj'], 'neg' => true],
                'answer' => $this->say('can_object', $vars), 'proof' => $proof, 'values' => ['act' => (string)$r['obj']]];
            return ['kind' => 'can', 'verdict' => 'agree',
                'claim' => ['subj' => $subj, 'act' => (string)$r['obj'], 'neg' => false],
                'answer' => $this->say($typical ? 'can_agree_typical' : 'can_agree', $vars),
                'proof' => $proof, 'values' => ['act' => (string)$r['obj']]];
        }
        return null;
    }

    /** Слой 2е. Признак-свойство: «вода мокрая» против связи has_prop (prop:*). */
    private function verifyProp(array $sit, array $entities): ?array
    {
        if ($entities === []) return null;
        $prop = null; $propWord = '';
        foreach ((array)$sit['readings'] as $r) {
            if (($r['pos'] ?? '') !== 'ADJ') continue;
            $c = $this->world->findByName(mb_strtolower((string)$r['lemma']), []);
            if ($c === null || !str_starts_with($c, 'prop:')) continue;
            $prop = $c; $propWord = (string)$r['word'];
            break;
        }
        if ($prop === null) return null;
        $subj = (string)$entities[0]['concept'];
        foreach ($this->world->relations($subj, 'has_prop') as $r) {
            if ((string)$r['obj'] !== $prop) continue;
            $proof = (array)$r['proof'];
            return ['kind' => 'prop', 'verdict' => 'agree', 'claim' => ['subj' => $subj, 'prop' => $prop],
                'answer' => $this->say('prop_agree', ['subj' => $this->label($subj), 'prop' => $propWord, 'proof' => $this->proofText($proof)]),
                'proof' => $proof, 'values' => ['prop' => $prop]];
        }
        return null;
    }

    /** Название действия: понятие act:* («летать»), иначе слово реплики. */
    private function actSay(string $act, string $fallback): string
    {
        $c = $this->world->concept($act);
        $name = $c !== null ? trim((string)($c['mods'] ?? '') . ' ' . (string)($c['head'] ?? '')) : '';
        return $name !== '' ? $name : $fallback;
    }

    /** Число ответа: целое без дробной части, иначе с запятой. */
    private function numberText(float $v): string
    {
        if (abs($v - round($v)) < 1e-9) return (string)(int)round($v);
        return rtrim(rtrim(number_format($v, 6, ',', ''), '0'), ',');
    }

    /** Текст единиц разбора без знаков препинания — левая и правая части утверждения. */
    private function unitsText(array $units): string
    {
        $parts = [];
        foreach ($units as $u) if (!in_array((string)($u['t'] ?? ''), ['punct', 'comma', 'dot'], true)) $parts[] = (string)($u['text'] ?? '');
        return trim(implode(' ', $parts));
    }

    /**
     * Названное в утверждении значение: если правая часть — только число, оно называется числом, а не падежом
     * собеседника («равно пяти» → «а не 5»), иначе — его же словами.
     */
    private function claimText(array $units, float $value): string
    {
        $text = $this->unitsText($units);
        if ($text === '') return $text;
        foreach ($units as $u) {
            $t = (string)($u['t'] ?? '');
            if (in_array($t, ['punct', 'comma', 'dot', 'num'], true)) continue;
            if ($t === 'word' && isset($this->numWords()[RitaWord::norm((string)($u['text'] ?? ''))])) continue;
            return $text;
        }
        return $this->numberText($value);
    }

    /** Слова-числа rita_numword: форма → значение (нормализованные е/ё, нижний регистр). */
    private function numWords(): array
    {
        if ($this->numwords === null) {
            $this->numwords = [];
            try { foreach ($this->mem->rows('SELECT form, value FROM rita_numword') as $r) $this->numwords[RitaWord::norm((string)$r['form'])] = (int)$r['value']; }
            catch (Throwable) { $this->numwords = []; }
        }
        return $this->numwords;
    }

    /** Слой 1. Таксономия: X — вид Y (согласие) или X несовместим с Y (возражение со своим родом). */
    private function verifyIsa(array $entities): ?array
    {
        $a = (string)$entities[0]['concept']; $b = (string)$entities[1]['concept'];
        if ($a === $b) return null;
        $yes = $this->world->isaEvidence($a, $b);
        if ($yes !== null) {
            return ['kind' => 'isa', 'verdict' => 'agree', 'claim' => ['subj' => $a, 'genus' => $b],
                'answer' => $this->say('isa_agree', ['subj_label' => $this->label($a), 'genus_label' => $this->label($b), 'proof' => $this->proofText($yes['proof'])]),
                'proof' => $yes['proof'], 'values' => []];
        }
        $no = !$this->world->isaPossible($a, $b) ? $this->world->disjointEvidence($a, $b) : null;
        if ($no === null) return null;
        $genus = $this->world->genus($a);
        $genusEvidence = $genus !== null ? $this->world->isaEvidence($a, $genus) : null;
        if ($genus === null || $genusEvidence === null) return null;
        $proof = array_values(array_unique([...$no['proof'], ...$genusEvidence['proof']]));
        return ['kind' => 'isa', 'verdict' => 'object', 'claim' => ['subj' => $a, 'genus' => $b, 'real' => $genus],
            'answer' => $this->say('isa_object', ['subj_label' => $this->label($a), 'genus_label' => $this->label($b),
                'real_label' => $this->label($genus), 'proof' => $this->proofText($proof)]),
            'proof' => $proof, 'values' => []];
    }

    /** Слой 2а. Сравнение двух понятий по общему параметру rita_measure в одних единицах. */
    private function verifyMeasure(array $entities, array $words): ?array
    {
        if (count($entities) < 2) return null;
        $measure = new RitaMeasure($this->mem, $this->word, $this->trace ?? new RitaTrace());
        $concepts = array_column($entities, 'concept');
        $cmp = $measure->compare($concepts, $words);
        if ($cmp === null) {
            $word = $this->firstCompareWord($words);
            if ($word === null) return null;
            $cmp = $this->fallbackCompare($concepts[0], $concepts[1], $word);
        }
        if ($cmp === null) return null;
        $m = new RitaMeasure($this->mem, $this->word, $this->trace ?? new RitaTrace());
        $va = RitaMeasure::text((int)$cmp['ma']['num'], (int)$cmp['ma']['den']);
        $vb = RitaMeasure::text((int)$cmp['mb']['num'], (int)$cmp['mb']['den']);
        $unit = $m->unitSay((string)$cmp['ma']['unit'], $va);
        $proof = ["rita_measure:{$cmp['a']}|{$cmp['ma']['param']}", "rita_measure:{$cmp['b']}|{$cmp['mb']['param']}"];
        $vals = ['a' => (string)$cmp['a'], 'b' => (string)$cmp['b'], 'param' => (string)$cmp['ma']['param'],
            'title' => (string)$cmp['ma']['title_ru'], 'unit' => (string)$cmp['ma']['unit'], 'unit_say' => $unit,
            'va' => $va, 'vb' => $vb, 'word' => (string)$cmp['word'], 'dir' => (string)$cmp['dir'], 'win' => $cmp['win']];
        if ($cmp['win'] === 'a') {
            $answer = $this->say('measure_agree', ['subj_label' => $this->label((string)$cmp['a']), 'obj_gen' => $this->labelCase((string)$cmp['b'], 'gen_sg'),
                'word' => (string)$cmp['word'], 'title' => (string)$cmp['ma']['title_ru'], 'va' => $va, 'vb' => $vb, 'unit' => $unit]);
            return ['kind' => 'measure', 'verdict' => 'agree', 'claim' => ['a' => (string)$cmp['a'], 'b' => (string)$cmp['b'], 'word' => (string)$cmp['word']],
                'answer' => $answer, 'proof' => $proof, 'values' => $vals];
        }
        if ($cmp['win'] === 'b') {
            $answer = $this->say('measure_object', ['subj_label' => $this->label((string)$cmp['a']), 'lose_gen' => $this->labelCase((string)$cmp['a'], 'gen_sg'),
                'win_label' => $this->label((string)$cmp['b']), 'word' => (string)$cmp['word'],
                'title' => (string)$cmp['ma']['title_ru'], 'va' => $va, 'vb' => $vb, 'unit' => $unit]);
            return ['kind' => 'measure', 'verdict' => 'object', 'claim' => ['a' => (string)$cmp['a'], 'b' => (string)$cmp['b'], 'word' => (string)$cmp['word']],
                'answer' => $answer, 'proof' => $proof, 'values' => $vals];
        }
        $answer = $this->say('measure_equal', ['title' => (string)$cmp['ma']['title_ru'], 'va' => $va, 'unit' => $unit]);
        return ['kind' => 'measure', 'verdict' => 'object', 'claim' => ['a' => (string)$cmp['a'], 'b' => (string)$cmp['b'], 'word' => (string)$cmp['word']],
            'answer' => $answer, 'proof' => $proof, 'values' => $vals];
    }

    /**
     * Сравнение без готовой записи-слова: общий параметр двух понятий в одной единице и направление слова сравнения
     * (например, «больше» по среднему радиусу, когда массы у обоих нет). → форма RitaMeasure::compare или null.
     */
    private function fallbackCompare(string $a, string $b, array $word): ?array
    {
        $mapped = [];
        foreach ($this->mem->rows('SELECT param FROM rita_measure_word WHERE word = ? ORDER BY param', [$word['word']]) as $r) $mapped[] = (string)$r['param'];
        $common = $this->mem->rows(
            'SELECT a.param, a.unit, a.num AS a_num, a.den AS a_den, a.title_ru, b.num AS b_num, b.den AS b_den
               FROM rita_measure a JOIN rita_measure b ON a.param = b.param AND a.unit = b.unit
              WHERE a.concept = ? AND b.concept = ? AND a.den > 0 AND b.den > 0 ORDER BY a.param', [$a, $b]);
        if ($common === []) return null;
        usort($common, function (array $x, array $y) use ($mapped): int {
            $ix = array_search($x['param'], $mapped, true); $iy = array_search($y['param'], $mapped, true);
            $ix = $ix === false ? PHP_INT_MAX : $ix; $iy = $iy === false ? PHP_INT_MAX : $iy;
            return $ix !== $iy ? $ix <=> $iy : strcmp((string)$x['param'], (string)$y['param']);
        });
        $r = $common[0];
        $cmpVal = RitaMeasure::compareFractions((int)$r['a_num'], (int)$r['a_den'], (int)$r['b_num'], (int)$r['b_den']);
        $win = $cmpVal === 0 ? null : (($cmpVal > 0) === ($word['dir'] === 'more') ? 'a' : 'b');
        return ['word' => (string)$word['word'], 'dir' => (string)$word['dir'], 'a' => $a, 'b' => $b, 'win' => $win,
            'ma' => ['concept' => $a, 'param' => (string)$r['param'], 'num' => (int)$r['a_num'], 'den' => (int)$r['a_den'],
                'unit' => (string)$r['unit'], 'title_ru' => (string)$r['title_ru']],
            'mb' => ['concept' => $b, 'param' => (string)$r['param'], 'num' => (int)$r['b_num'], 'den' => (int)$r['b_den'],
                'unit' => (string)$r['unit'], 'title_ru' => (string)$r['title_ru']]];
    }

    /** Слой 2б. Точка фазового перехода при глаголе процесса против справочного диапазона rita_measure. */
    private function verifyPhase(string $text, array $entities, ?array $verb): ?array
    {
        if ($verb === null || $entities === []) return null;
        $params = $this->data('verb_param', $verb['lemma']);
        if ($params === '') return null;
        $num = $this->firstNumberUnit($text);
        if ($num === null) return null;
        $subject = (string)$entities[0]['concept'];
        $row = null;
        foreach (explode('|', $params) as $param) {
            $param = trim($param);
            if ($param === '') continue;
            $row = $this->mem->row('SELECT param, title_ru, num, den, unit FROM rita_measure WHERE concept = ? AND param = ?', [$subject, $param]);
            if ($row !== null) break;
        }
        if ($row === null) return null;
        $stated = $this->convert($num['num'], $num['den'], $num['unit'], (string)$row['unit']);
        if ($stated === null) return null;
        $equal = RitaMeasure::compareFractions($stated[0], $stated[1], (int)$row['num'], (int)$row['den']) === 0;
        $proof = ["rita_measure:{$subject}|{$row['param']}"];
        $trueVal = RitaMeasure::text((int)$row['num'], (int)$row['den']);
        $saidVal = RitaMeasure::text($num['num'], $num['den']);
        $base = ['kind' => 'phase', 'claim' => ['subj' => $subject, 'verb' => (string)$verb['lemma'], 'param' => (string)$row['param'],
            'said' => $saidVal, 'said_unit' => (string)$num['unit'], 'true' => $trueVal, 'true_unit' => (string)$row['unit']],
            'proof' => $proof, 'values' => ['param' => (string)$row['param'], 'title' => (string)$row['title_ru']]];
        if ($equal) {
            return $base + ['verdict' => 'agree', 'answer' => $this->say('phase_agree', ['subj_label' => $this->label($subject),
                'verb' => (string)$verb['word'], 'said' => $saidVal, 'said_unit' => (string)$num['unit'], 'true_val' => $trueVal,
                'true_unit' => (string)$row['unit'], 'proof' => $this->proofText($proof)])];
        }
        return $base + ['verdict' => 'object', 'answer' => $this->say('phase_object', ['subj_label' => $this->label($subject),
            'verb' => (string)$verb['word'], 'said' => $saidVal, 'said_unit' => (string)$num['unit'], 'true_val' => $trueVal,
            'true_unit' => (string)$row['unit'], 'proof' => $this->proofText($proof)])];
    }

    /** Слой 3. Закон сохранения энергии: полезная мощность подъёма против мощности привода с КПД (rita_law). */
    private function verifyLaw(string $text): ?array
    {
        $power = null; $flow = null; $height = null;
        foreach ($this->numbersUnits($text) as $n) {
            $base = $this->toBase((string)$n['unit']);
            if ($base === null) continue;
            $role = $this->data('base_role', (string)$base['base']);
            if ($role === 'power' && $power === null) $power = $n + ['val' => (float)$n['num'] * $base['num'] / $base['den']];
            elseif ($role === 'flow' && $flow === null) $flow = $n + ['val' => (float)$n['num'] * $base['num'] / $base['den']];
            elseif ($role === 'height' && $height === null) $height = $n + ['val' => (float)$n['num'] * $base['num'] / $base['den']];
        }
        if ($power === null || $flow === null || $height === null) return null;
        $g = (float)($this->data('law_const', 'g') ?: '9.81');
        $eta = (float)($this->data('law_const', 'eta') ?: '0.95');
        $need = $flow['val'] * $g * $height['val'];
        $have = $eta * $power['val'];
        $law = $this->mem->value("SELECT id FROM rita_law WHERE id = 'law:energy_conservation'");
        $proof = $law !== null ? ['rita_law:law:energy_conservation'] : [];
        $vals = ['need_w' => round($need, 1), 'have_w' => round($have, 1), 'g' => $g, 'eta' => $eta];
        if ($need > $have + 1e-9) {
            return ['kind' => 'law', 'verdict' => 'object', 'claim' => ['law' => 'law:energy_conservation', 'need_w' => round($need, 1), 'have_w' => round($have, 1)],
                'answer' => $this->say('law_object', ['need' => (string)(int)round($need), 'have' => (string)(int)round($have), 'proof' => $this->proofText($proof)]),
                'proof' => $proof, 'values' => $vals];
        }
        return ['kind' => 'law', 'verdict' => 'agree', 'claim' => ['law' => 'law:energy_conservation', 'need_w' => round($need, 1), 'have_w' => round($have, 1)],
            'answer' => $this->say('law_agree', ['need' => (string)(int)round($need), 'have' => (string)(int)round($have), 'proof' => $this->proofText($proof)]),
            'proof' => $proof, 'values' => $vals];
    }

    /**
     * Понятие группы: само понятие, значение словарной группы (lex:) или понятие с тем же главным словом.
     */
    private function entityConcept(array $np): ?string
    {
        $c = $np['concept'] ?? null;
        if (is_string($c) && str_starts_with($c, 'lex:')) $c = $this->world->findByName(substr($c, 4), []);
        if (!is_string($c) || $c === '') {
            $head = mb_strtolower((string)($np['head'] ?? ''));
            $c = $head !== '' ? ($this->world->findByName($head, []) ?? $this->world->anyByHead($head)) : null;
        }
        return is_string($c) && $c !== '' && $this->world->concept($c) !== null ? $c : null;
    }

    /** Первый глагол реплики (лемма и слово как написано) для глаголов процессов. */
    private function firstVerb(array $readings): ?array
    {
        foreach ($readings as $r) if (($r['pos'] ?? '') === 'VERB') return ['lemma' => mb_strtolower((string)$r['lemma']), 'word' => (string)$r['word']];
        return null;
    }

    /** Первое слово сравнения из rita_measure_word, встреченное в реплике: { word, dir }. */
    private function firstCompareWord(array $words): ?array
    {
        if ($words === []) return null;
        foreach ($this->mem->rows('SELECT word, param, dir FROM rita_measure_word ORDER BY word, param') as $r) {
            if (in_array((string)$r['word'], $words, true)) return ['word' => (string)$r['word'], 'dir' => (string)$r['dir']];
        }
        return null;
    }

    /** Первое «число + единица» реплики как точная дробь: { num, den, unit }. */
    private function firstNumberUnit(string $text): ?array
    {
        $all = $this->numbersUnits($text);
        return $all === [] ? null : $all[0];
    }

    /**
     * Все пары «число + единица» реплики в порядке появления. Единицы — данные rita_verify (kind = unit), затем
     * rita_si_unit. Число — цифрами или словами (rita_numword: «ста градусах» → «100 градусах»), целое или с
     * запятой/точкой, точная дробь без float.
     * @return list<array{num:int,den:int,unit:string}>
     */
    private function numbersUnits(string $text): array
    {
        $forms = $this->unitForms();
        if ($forms === []) return [];
        usort($forms, static fn(string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));
        $alt = implode('|', array_map(static fn(string $f): string => preg_quote($f, '/'), $forms));
        if (!preg_match_all('/(\d+)(?:[.,](\d+))?\s*(' . $alt . ')/u', $this->numbersAsDigits($text), $mm, PREG_SET_ORDER)) return [];
        $out = [];
        foreach ($mm as $m) {
            $frac = $m[2] ?? '';
            $num = (int)$m[1];
            $den = 1;
            for ($i = 0, $n = strlen($frac); $i < $n; $i++) { $num = $num * 10 + (int)$frac[$i]; $den *= 10; }
            $out[] = ['num' => $num, 'den' => $den, 'unit' => (string)$m[3]];
        }
        return $out;
    }

    /** Числа словами → цифрами для поиска «число + единица»; соседние слова-числа складываются по разрядам. */
    private function numbersAsDigits(string $text): string
    {
        if ($this->numWords() === []) return $text;
        $out = []; $acc = null;
        $flush = static function () use (&$out, &$acc): void { if ($acc !== null) { $out[] = (string)$acc; $acc = null; } };
        foreach ((new RitaPerceive())->units($text) as $u) {
            if (($u['t'] ?? '') === 'word') {
                $n = $this->numWords()[RitaWord::norm((string)$u['text'])] ?? null;
                if ($n !== null) { $acc = ($acc ?? 0) + $n; continue; }
            }
            $flush();
            $out[] = (string)($u['text'] ?? '');
        }
        $flush();
        return implode(' ', $out);
    }

    /** Известные формы единиц: мои данные rita_verify (kind = unit) и таблица единиц картины мира. */
    private function unitForms(): array
    {
        $forms = array_keys($this->allData('unit'));
        try { foreach ($this->mem->rows('SELECT DISTINCT form FROM rita_si_unit') as $r) $forms[] = (string)$r['form']; } catch (Throwable) { }
        return array_values(array_unique(array_filter($forms, static fn(string $f): bool => $f !== '')));
    }

    /** → [base, num, den] приведение единицы к основной; из моих данных, затем rita_si_unit. */
    private function toBase(string $unit): ?array
    {
        $v = $this->data('unit', $unit);
        if ($v !== '') {
            $p = explode(' ', trim($v));
            $fr = explode('/', $p[1] ?? '1/1');
            return ['base' => (string)$p[0], 'num' => (int)($fr[0] ?? 1), 'den' => (int)($fr[1] ?? 1)];
        }
        try { $r = $this->mem->row('SELECT base, num, den FROM rita_si_unit WHERE form = ?', [$unit]); } catch (Throwable) { $r = null; }
        return $r === null ? null : ['base' => (string)$r['base'], 'num' => (int)$r['num'], 'den' => (int)$r['den']];
    }

    /** Перевод точной дроби из одной единицы в другую через основную. → [num, den] или null. */
    private function convert(int $num, int $den, string $from, string $to): ?array
    {
        $f = $this->toBase($from); $t = $this->toBase($to);
        if ($f === null || $t === null || $f['base'] !== $t['base'] || $f['den'] === 0 || $t['den'] === 0) return null;
        // value * f.num/f.den : value в основной; затем / (t.num/t.den).
        $outNum = $num * $f['num'] * $t['den'];
        $outDen = $den * $f['den'] * $t['num'];
        if ($outDen === 0) return null;
        return [$outNum, $outDen];
    }

    /** Название понятия: уточнения и главное слово. */
    private function label(string $id): string
    {
        $c = $this->world->concept($id);
        if ($c === null) return $id;
        $name = trim((string)($c['mods'] ?? '') . ' ' . (string)($c['head'] ?? ''));
        return $name !== '' ? $name : $id;
    }

    /** Название понятия в нужном падеже: главное слово склоняется, уточнения остаются как есть. */
    private function labelCase(string $id, string $gram): string
    {
        $c = $this->world->concept($id);
        if ($c === null) return $id;
        $head = (string)($c['head'] ?? '');
        $infl = $head !== '' ? ($this->word->inflect($head, $gram) ?? $head) : '';
        return trim((string)($c['mods'] ?? '') . ' ' . $infl);
    }

    private function proofText(array $proof): string
    {
        return implode('; ', array_map('strval', $proof));
    }

    /** Значение данных rita_verify по (kind, key_name). */
    private function data(string $kind, string $key): string
    {
        return $this->allData($kind)[$key] ?? '';
    }

    /** @return array<string,string> строки rita_verify одного вида */
    private function allData(string $kind): array
    {
        if ($this->data === null) {
            $this->data = [];
            try { foreach ($this->mem->rows('SELECT kind, key_name, value FROM rita_verify') as $r) $this->data[(string)$r['kind']][(string)$r['key_name']] = (string)$r['value']; }
            catch (Throwable) { $this->data = []; }
        }
        return $this->data[$kind] ?? [];
    }

    /** Шаблон речи rita_mind_say (key_name = verify.*). */
    private function say(string $key, array $vars): string
    {
        if ($this->say === null) {
            $this->say = [];
            try { foreach ($this->mem->rows("SELECT key_name, say FROM rita_mind_say WHERE key_name LIKE 'verify.%'") as $r) $this->say[(string)$r['key_name']] = (string)$r['say']; }
            catch (Throwable) { $this->say = []; }
        }
        $t = $this->say['verify.' . $key] ?? '';
        if ($t === '' || $vars === []) return $t;
        return strtr($t, array_combine(array_map(static fn($k) => '{' . $k . '}', array_keys($vars)), array_values($vars)) ?: []);
    }
}
