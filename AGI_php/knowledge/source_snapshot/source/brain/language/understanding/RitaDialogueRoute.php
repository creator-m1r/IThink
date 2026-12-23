<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../infra/RitaTrace.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../../perception/RitaPerceive.php';
require_once __DIR__ . '/RitaSentence.php';
require_once __DIR__ . '/RitaReplySense.php';
require_once __DIR__ . '/RitaDialogueRuleMatcher.php';

/**
 * Смысловой маршрут реплики (Ф9-L2, f9-2-4; Rita/docs/89 §5–6, ai-engineer/36 §2.4): из живой реплики вычисляются
 * смысловые признаки — вид действия, вид вопроса, полярность и область, отношение — и по ним выбирается вид хода
 * из проверенных правил `rita_dialogue_semantic_rule` (`status = verified`). Прежний выбор по образцам остаётся
 * запасным путём: тут признак берётся из разбора (RitaReplySense + смысл части RitaClauseSemantics), а не из фразы.
 *
 * Слова, связки и разметка — строки SQL: rita_dialogue_question_form (форма вопроса → вид), rita_dialogue_preference
 * (глагол предпочтения), rita_dialogue_act_marker (поправка «не прежнее, а новое»), rita_dialogue_option_marker
 * (разделитель вариантов). В PHP только порядок применения и проверка правил; русских слов нет.
 *
 * Неизвестное не выдаётся за факт: невычисленный признак не попадает в признаки, правило с недостающим признаком
 * остаётся `pending`, а маршрут помечается `fallback`.
 *
 * → { schema: rita-dialogue-route/1, route: semantic|fallback, kind, rule, act, facts, alternatives, pending,
 *     evidence, unresolved }
 */
final class RitaDialogueRoute
{
    private ?RitaSentence $sentence;
    private ?RitaReplySense $reader = null;
    private ?RitaDialogueRuleMatcher $matcher = null;
    private ?array $questionForm = null;
    private ?array $preference = null;
    private ?array $optionMarker = null;

    public function __construct(private RitaMemory $mem, ?RitaSentence $sentence = null) { $this->sentence = $sentence; }

    /** Смысловой маршрут одной реплики: признаки → проверенные правила → вид хода. */
    public function route(string $text): array
    {
        $text = trim($text);
        $out = ['schema' => 'rita-dialogue-route/1', 'route' => 'fallback', 'kind' => null, 'rule' => null,
            'act' => null, 'facts' => [], 'alternatives' => [], 'pending' => [], 'errors' => [], 'evidence' => [], 'unresolved' => []];
        if ($text === '') return $out;
        $facts = $this->facts($text, $out);
        $out['facts'] = $facts;
        $out['act'] = $facts['act'] ?? null;
        if ($facts === []) { $out['unresolved'][] = 'act'; return $out; }
        $res = $this->matcher()->resolve($facts);
        $out['errors'] = $res['errors'];
        foreach ($res['pending'] as $p) $out['pending'][] = ['rule' => $p['rule'], 'missing' => $p['missing']];
        foreach ($facts as $k => $v) if ($v === null || $v === 'unknown') $out['unresolved'][] = (string)$k;
        if ($res['matches'] === []) return $out;
        usort($res['matches'], fn(array $a, array $b): int => $a['priority'] <=> $b['priority'] ?: strcmp((string)$a['rule'], (string)$b['rule']));
        $out['route'] = 'semantic';
        $out['kind'] = (string)$res['matches'][0]['kind'];
        $out['rule'] = (string)$res['matches'][0]['rule'];
        $out['alternatives'] = array_map(fn(array $m): array => ['kind' => (string)$m['kind'], 'rule' => (string)$m['rule'], 'priority' => (int)$m['priority']], $res['matches']);
        return $out;
    }

    /** Общественный вид реплики (social.act) по смысловому виду; null — смысловой маршрут этот вид не называет. */
    public function socialAct(?string $kind): ?string
    {
        if ($kind === null || $kind === '') return null;
        $v = $this->mem->value('SELECT social_act FROM rita_dialogue_kind_act WHERE kind = ?', [$kind]);
        return is_string($v) && $v !== '' ? $v : null;
    }

    /** Признаки реплики из настоящего разбора; $out пополняется следами оснований. */
    private function facts(string $text, array &$out): array
    {
        $this->load();
        $read = $this->reader()->read($text);
        $act0 = $read['acts'][$read['main'] ?? 0] ?? null;
        if (!is_array($act0)) return [];
        $intent = ['ask' => 'question', 'tell' => 'statement', 'request' => 'request', 'react' => 'response', 'meta' => 'meta'][(string)($act0['kind'] ?? '')] ?? null;
        $facts = [];
        if ($intent !== null) $facts['act'] = $intent;
        $out['evidence'][] = ['source' => 'RitaReplySense', 'kind' => (string)($act0['kind'] ?? ''), 'form' => $act0['form'] ?? null];
        if ($intent === 'question') {
            $form = is_string($act0['form'] ?? null) ? (string)$act0['form'] : '';
            $qk = $this->questionForm[$form] ?? null;
            if ($qk !== null) { $facts['question_kind'] = $qk; $out['evidence'][] = ['source' => 'rita_dialogue_question_form', 'form' => $form]; }
            $options = $this->optionCount($text, $form);
            if ($options !== null) { $facts['option_count'] = $options; $out['evidence'][] = ['source' => 'rita_dialogue_option_marker', 'count' => $options]; }
        }
        $sem = $this->clauseFacts($text, $out);
        if ($sem !== null) {
            if (in_array($sem['polarity'] ?? null, ['positive', 'negative'], true)) $facts['polarity'] = $sem['polarity'];
            if (isset($sem['negation_kind']) && ($sem['negation_kind'] ?? '') !== 'focus') $facts['scope'] = $sem['negation_kind'];
            $lemma = $sem['predicate'] ?? null;
            if (is_string($lemma) && $lemma !== '' && isset($this->preference[RitaWord::norm($lemma)])) {
                $facts['relation'] = 'preference';
                $out['evidence'][] = ['source' => 'rita_dialogue_preference', 'lemma' => $lemma];
            }
        }
        $marker = $this->actMarker($text);
        if ($marker !== null) {
            $facts['act'] = $marker['act'];
            $facts['replacement_present'] = $marker['replacement_present'];
            $out['evidence'][] = ['source' => 'rita_dialogue_act_marker', 'act' => $marker['act']];
        }
        return $facts;
    }

    /** Смысл части: полярность, вид отрицания, лемма предиката — из RitaClauseSemantics через разбор предложения. */
    private function clauseFacts(string $text, array &$out): ?array
    {
        try { $sit = $this->sentence()->understand((new RitaPerceive())->units($text)); }
        catch (Throwable) { return null; }
        $sem = $sit['tree']['semantics'] ?? null;
        if (!is_array($sem) || !is_array($sem['utterances'] ?? null) || $sem['utterances'] === []) return null;
        $p = $sem['primary'] ?? null;
        $u = is_int($p) && isset($sem['utterances'][$p]) ? $sem['utterances'][$p] : $sem['utterances'][0];
        if (!is_array($u)) return null;
        $facts = ['polarity' => in_array($u['polarity'] ?? null, ['positive', 'negative'], true) ? $u['polarity'] : null,
            'predicate' => $u['predicate']['lemma'] ?? null, 'negation_kind' => null];
        foreach ((array)($u['negation'] ?? []) as $ng) if (is_array($ng) && ($ng['kind'] ?? '') !== 'focus' && ($ng['kind'] ?? '') !== '') { $facts['negation_kind'] = (string)$ng['kind']; break; }
        $out['evidence'][] = ['source' => 'RitaClauseSemantics', 'polarity' => $facts['polarity'], 'predicate' => $facts['predicate'], 'negation' => $facts['negation_kind']];
        return $facts;
    }

    /** Число названных вариантов для формы выбора: единица плюс число разделителей из данных; null — форма не про выбор. */
    private function optionCount(string $text, string $form): ?int
    {
        $pattern = $form !== '' ? ($this->optionMarker[$form] ?? null) : null;
        if ($pattern === null) return null;
        $n = @preg_match_all('~' . $pattern . '~iu', $text);
        return is_int($n) ? $n + 1 : null;
    }

    /** Поправка «не прежнее, а новое»: первый подошедший образец из данных; null — поправки нет. */
    private function actMarker(string $text): ?array
    {
        foreach ($this->mem->rows('SELECT act, pattern, replacement_present FROM rita_dialogue_act_marker ORDER BY act') as $r) {
            $pattern = (string)$r['pattern'];
            if ($pattern !== '' && @preg_match('~' . $pattern . '~iu', $text) === 1) {
                return ['act' => (string)$r['act'], 'replacement_present' => (int)$r['replacement_present'] === 1];
            }
        }
        return null;
    }

    private function sentence(): RitaSentence
    {
        if ($this->sentence !== null) return $this->sentence;
        $trace = new RitaTrace(); $word = new RitaWord($this->mem); $world = new RitaWorld($this->mem, $trace);
        return $this->sentence = new RitaSentence($word, $this->mem, $trace,
            fn(string $l): bool => $word->senses($l) !== [] || $world->findByName($l, []) !== null || $world->hasHead($l));
    }

    private function reader(): RitaReplySense { return $this->reader ??= new RitaReplySense($this->mem, $this->sentence()); }
    private function matcher(): RitaDialogueRuleMatcher { return $this->matcher ??= new RitaDialogueRuleMatcher($this->mem); }

    /** Загрузка данных разметки при первом обращении: кэш привязан к поколению таблиц (правка данных видна сразу). */
    private function load(): void
    {
        $gen = $this->mem->tableGen('rita_dialogue_question_form') . '|' . $this->mem->tableGen('rita_dialogue_preference') . '|' . $this->mem->tableGen('rita_dialogue_option_marker');
        if ($this->markerGen === $gen) return;
        $this->markerGen = $gen;
        $this->questionForm = []; $this->preference = []; $this->optionMarker = [];
        foreach ($this->mem->rows('SELECT source_form, question_kind FROM rita_dialogue_question_form') as $r)
            $this->questionForm[(string)$r['source_form']] = (string)$r['question_kind'];
        foreach ($this->mem->rows('SELECT lemma FROM rita_dialogue_preference') as $r)
            $this->preference[RitaWord::norm((string)$r['lemma'])] = true;
        foreach ($this->mem->rows('SELECT form, separator FROM rita_dialogue_option_marker') as $r)
            $this->optionMarker[(string)$r['form']] = (string)$r['separator'];
    }

    private ?string $markerGen = null;
}
