<?php
declare(strict_types=1);

require_once __DIR__ . '/../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../perception/RitaPerceive.php';
require_once __DIR__ . '/../infra/RitaTrace.php';

/**
 * Рамки рассуждения: шкалы агрегатных состояний и числовые признаки родов
 * (Rita/ai-engineer/11-CODEBASE-BLUEPRINT-40K.md, модуль 12; 12-ROADMAP-AND-CONVEYOR-SPECS.md, ra2-1; 02, раздел 3).
 *
 * Расширяет RitaDeduce двумя рамками вывода, которых нет в логике классов, условий и порядка:
 *   состояния  «Вода жидкая. Твёрдая ли вода?» — вещество стоит на шкале (твёрдое < жидкое < газообразное); названное
 *              состояние занимает своё место и исключает остальные, поэтому вопрос да/нет решается по месту на шкале;
 *   признаки   «У квадрата четыре стороны. У треугольника три стороны. Сколько сторон у квадрата?» — род имеет числовой
 *              признак (число сторон, углов); ответ берётся из реплики, а если в ней не сказано — из картины мира
 *              (rita_measure / has_part), а не арифметическим счётом.
 * Видо-временные формы глаголов сведены к одному предикату таблицей deduce.form (99-brain-deduce.sql) и здесь не
 * повторяются.
 *
 * Читает только картину мира и таблицы языка, ничего не записывает. Слова, признаки шкал и шаблоны речи — строки
 * rita_order (deduce.state, deduce.feature, deduce.frame) и rita_mind_say (frames.*) в Rita/kb/99-speech-plan.sql;
 * в коде только порядок мышления. Формат ответа — rita-frames/1.
 */
final class RitaDeduceFrames
{
    public const FORMAT = 'rita-frames/1';
    private const MAX_TEXT = 1000;

    /** @var array<string,int> лемма состояния → место на шкале */
    private array $state = [];
    /** @var array<string,string> лемма признака → параметр rita_measure */
    private array $feature = [];
    /** @var array<string,string> слово-оборот → роль (deduce.frame) */
    private array $cue = [];
    /** @var array<string,int> слово числом → число (rita_numword) */
    private array $numword = [];
    /** @var array<int,string>|null число → слово (обратный ход rita_numword, кратчайшая форма) */
    private ?array $numRev = null;
    private ?array $sayRows = null;

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word, private ?RitaTrace $trace = null)
    {
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'deduce.state' AND version = 1 ORDER BY n") as $r)
            $this->state[RitaWord::norm((string)$r['key_name'])] = (int)substr((string)$r['dir'], 4);
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'deduce.feature' AND version = 1 ORDER BY n") as $r)
            $this->feature[RitaWord::norm((string)$r['key_name'])] = (string)$r['dir'];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'deduce.frame' AND version = 1 ORDER BY n") as $r)
            $this->cue[RitaWord::norm((string)$r['key_name'])] = (string)$r['dir'];
        try { foreach ($this->mem->rows('SELECT form, value FROM rita_numword') as $r) $this->numword[RitaWord::norm((string)$r['form'])] = (int)$r['value']; }
        catch (\Throwable) { $this->numword = []; }
    }

    public static function make(RitaMemory $mem, ?RitaWorld $world = null, ?RitaWord $word = null): self
    {
        $trace = new RitaTrace();
        return new self($mem, $world ?? new RitaWorld($mem, $trace), $word ?? new RitaWord($mem), $trace);
    }

    /**
     * Вход порта/шлюза: { text }. → rita-frames/1. Нет рамки состояния или признака — status none.
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    public function run(array $in): array
    {
        foreach (array_keys($in) as $key) if ($key !== 'text') throw new InvalidArgumentException('unknown frames field: ' . $key . '.');
        $text = is_string($in['text'] ?? null) ? trim($in['text']) : '';
        if ($text === '' || mb_strlen($text) > self::MAX_TEXT) throw new InvalidArgumentException('text: non-empty string up to ' . self::MAX_TEXT . ' chars.');
        return $this->solve($text) ?? ['format' => self::FORMAT, 'text' => $text, 'status' => 'none', 'kind' => 'none', 'answer' => null, 'proof' => [], 'values' => []];
    }

    /** Дешёвый отбор: есть знак вопроса и слово состояния или признака (без разбора предложений). */
    public function looks(string $text): bool
    {
        if (!str_contains($text, '?') || mb_strlen($text) > self::MAX_TEXT) return false;
        $low = RitaWord::norm($text);
        foreach ($this->state as $lemma => $_) if ($lemma !== '' && str_contains($low, $lemma)) return true;
        foreach ($this->feature as $lemma => $_) if ($lemma !== '' && str_contains($low, $lemma)) return true;
        return false;
    }

    /**
     * Разобрать реплику: посылки — факты о состояниях и числовых признаках, последний вопрос — рамка вывода.
     * → rita-frames/1 или null, если это не рамка состояния или признака.
     * @return array<string,mixed>|null
     */
    public function solve(string $text): ?array
    {
        $text = trim($text);
        if ($text === '' || mb_strlen($text) > self::MAX_TEXT) return null;
        $sentences = $this->sentences($text);
        if ($sentences === []) return null;
        $q = $sentences[count($sentences) - 1];
        if ($q['end'] !== '?') return null;

        $states = []; $features = [];
        foreach (array_slice($sentences, 0, -1) as $s) {
            if (($st = $this->stateStatement($s['toks'])) !== null) { $states[$st['key']] = $st; continue; }
            if (($ft = $this->featureStatement($s['toks'])) !== null) $features[$ft['key']] = $ft;
        }

        $qn = $this->question($q['toks']);
        if ($qn === null) return null;
        $res = match ($qn['kind']) {
            'state_yn'      => $this->answerStateYn($qn, $states),
            'state_which'   => $this->answerStateWhich($qn, $states),
            'feature_count' => $this->answerFeatureCount($qn, $features),
            'feature_cmp'   => $this->answerFeatureCmp($qn, $features),
            default         => null,
        };
        if ($res === null) return null;
        $this->trace?->step('reasoning', 'reasoning.frames@1', (string)$res['kind']);
        return ['format' => self::FORMAT, 'text' => $text, 'status' => 'known'] + $res;
    }

    // ---------------------------------------------------------------------------------------------------------
    // Ответы

    /** «Твёрдая ли вода?» — место названного состояния против места спрошенного. */
    private function answerStateYn(array $qn, array $states): ?array
    {
        $subj = (string)$qn['subject'];
        $st = $subj !== '' ? ($states[$subj] ?? null) : null;
        if ($st === null) return $this->unknownState();
        $kind = $st['rank'] === (int)$qn['rank'] ? 'state_yes' : 'state_no';
        return ['kind' => $kind, 'answer' => $this->say('frames.' . $kind, ['subj' => $st['subj'], 'state' => $st['word']]),
            'proof' => ['rita_state:' . $subj], 'values' => ['subject' => $subj, 'state' => $st['state'], 'asked' => (string)$qn['state']]];
    }

    /** «В каком состоянии вода?» — назвать состояние предмета, если оно сказано. */
    private function answerStateWhich(array $qn, array $states): ?array
    {
        $subj = (string)$qn['subject'];
        $st = $subj !== '' ? ($states[$subj] ?? null) : null;
        if ($st === null) return $this->unknownState();
        return ['kind' => 'state_which', 'answer' => $this->say('frames.state_which', ['subj' => self::ucfirst($st['subj']), 'state' => $st['word']]),
            'proof' => ['rita_state:' . $subj], 'values' => ['subject' => $subj, 'state' => $st['state']]];
    }

    /** «Сколько сторон у квадрата?» — число признака рода из реплики или картины мира. */
    private function answerFeatureCount(array $qn, array $features): ?array
    {
        $subj = (string)$qn['subject'];
        if ($subj === '') return $this->unknownFeature();
        $v = $this->featureValue($subj, (string)$qn['param'], $features);
        if ($v === null) return $this->unknownFeature();
        $answer = $this->say('frames.feature_count', [
            'feature' => $this->inflect((string)$qn['feature'], 'gen_pl'),
            'subj' => $this->inflect($subj, 'gen_sg'),
            'num' => $this->numWord($v['num']),
        ]);
        return ['kind' => 'feature_count', 'answer' => $answer, 'proof' => [$v['src']],
            'values' => ['subject' => $subj, 'param' => (string)$qn['param'], 'num' => $v['num']]];
    }

    /** «У квадрата больше сторон, чем у треугольника?» — сравнить число признака двух родов. */
    private function answerFeatureCmp(array $qn, array $features): ?array
    {
        $a = (string)$qn['a']; $b = (string)$qn['b'];
        if ($a === '' || $b === '') return $this->unknownFeature();
        $va = $this->featureValue($a, (string)$qn['param'], $features);
        $vb = $this->featureValue($b, (string)$qn['param'], $features);
        if ($va === null || $vb === null) return $this->unknownFeature();
        $yes = $qn['dir'] === 'more' ? $va['num'] > $vb['num'] : $va['num'] < $vb['num'];
        $kind = $yes ? 'feature_more' : 'feature_less';
        $answer = $this->say('frames.' . $kind, [
            'feature' => $this->inflect((string)$qn['feature'], 'gen_pl'),
            'subj' => $this->inflect($a, 'gen_sg'), 'num' => $this->numWord($va['num']),
            'obj' => $this->inflect($b, 'gen_sg'), 'other' => $this->numWord($vb['num']),
        ]);
        return ['kind' => $kind, 'answer' => $answer, 'proof' => [$va['src'], $vb['src']],
            'values' => ['a' => $a, 'b' => $b, 'param' => (string)$qn['param'], 'va' => $va['num'], 'vb' => $vb['num']]];
    }

    private function unknownState(): array
    {
        return ['kind' => 'state_unknown', 'answer' => $this->say('frames.state_unknown', []), 'proof' => [], 'values' => []];
    }

    private function unknownFeature(): array
    {
        return ['kind' => 'feature_unknown', 'answer' => $this->say('frames.feature_unknown', []), 'proof' => [], 'values' => []];
    }

    /**
     * Число признака рода: сказанное в реплике, затем rita_measure картины мира (только целая запись).
     * @param array<string,array> $features факты реплики
     * @return array{num:int,src:string}|null
     */
    private function featureValue(string $subjLemma, string $param, array $features): ?array
    {
        $key = $subjLemma . '|' . $param;
        if (isset($features[$key])) return ['num' => (int)$features[$key]['num'], 'src' => 'rita_deduce:' . $key];
        $id = $this->world->findByName($subjLemma, []) ?? $this->world->anyByHead($subjLemma);
        if ($id === null) return null;
        $m = $this->mem->row('SELECT num, den FROM rita_measure WHERE concept = ? AND param = ?', [$id, $param]);
        if ($m !== null && (int)$m['den'] === 1) return ['num' => (int)$m['num'], 'src' => 'rita_measure:' . $id . '|' . $param];
        return null;
    }

    // ---------------------------------------------------------------------------------------------------------
    // Разбор посылок и вопроса

    /** Факт о состоянии: ближайшее существительное перед словом состояния. «Вода жидкая» → вода: agg:1. */
    private function stateStatement(array $toks): ?array
    {
        $si = null;
        foreach ($toks as $i => $t) if (isset($this->state[$t['lemma']])) { $si = $i; break; }
        if ($si === null) return null;
        $subj = null;
        for ($k = $si - 1; $k >= 0; $k--) { $l = $this->nounLemma($toks[$k]); if ($l !== null) { $subj = $toks[$k]; break; } }
        if ($subj === null) return null;
        return ['key' => $subj['lemma'], 'state' => $toks[$si]['lemma'], 'rank' => $this->state[$toks[$si]['lemma']],
            'subj' => mb_strtolower($subj['text']), 'word' => mb_strtolower($toks[$si]['text'])];
    }

    /** Факт о числовом признаке: «У квадрата четыре стороны» → квадрат|sides = 4. */
    private function featureStatement(array $toks): ?array
    {
        $ni = null;
        foreach ($toks as $i => $t) if ($t['num'] !== null) { $ni = $i; break; }
        if ($ni === null) return null;
        $feat = null;
        for ($k = $ni + 1, $n = count($toks); $k < $n; $k++) if (isset($this->feature[$toks[$k]['lemma']])) { $feat = $toks[$k]; break; }
        if ($feat === null) return null;
        $subj = null;
        for ($k = $ni - 1; $k >= 0; $k--) { $l = $this->nounLemma($toks[$k]); if ($l !== null) { $subj = $toks[$k]; break; } }
        if ($subj === null) return null;
        $param = $this->feature[$feat['lemma']];
        return ['key' => $subj['lemma'] . '|' . $param, 'subj' => $subj['lemma'], 'param' => $param, 'feature' => $feat['lemma'], 'num' => (int)$toks[$ni]['num']];
    }

    /**
     * Рамка вопроса: сколько признака, сравнение признака, состояние да/нет или состояние предмета.
     * @return array{kind:string,...}|null
     */
    private function question(array $toks): ?array
    {
        $fi = null; $si = null;
        foreach ($toks as $i => $t) {
            if ($fi === null && $t['t'] === 'word' && isset($this->feature[$t['lemma']])) $fi = $i;
            if ($si === null && $t['t'] === 'word' && isset($this->state[$t['lemma']])) $si = $i;
        }
        if ($fi !== null) {
            $feat = $toks[$fi]['lemma']; $param = $this->feature[$feat];
            if ($this->cueIndex($toks, 'count') !== null)
                return ['kind' => 'feature_count', 'subject' => $this->nounNear($toks, $fi) ?? '', 'feature' => $feat, 'param' => $param];
            $more = $this->cueIndex($toks, 'more'); $less = $this->cueIndex($toks, 'less');
            if ($more !== null || $less !== null) {
                $a = $this->nounBefore($toks, $more ?? $less);
                $b = $this->nounAfter($toks, $this->cueIndex($toks, 'than') ?? $more ?? $less);
                if ($a === null || $b === null) return null;
                return ['kind' => 'feature_cmp', 'a' => $a, 'b' => $b, 'feature' => $feat, 'param' => $param, 'dir' => $more !== null ? 'more' : 'less'];
            }
            return null;
        }
        if ($si !== null) {
            // Вопрос об имени или определении («что такое жидкость?») — не рамка состояния.
            if ($this->cueIndex($toks, 'ask') === null && $this->hasWh($toks)) return null;
            return ['kind' => 'state_yn', 'subject' => $this->nounNear($toks, $si) ?? '', 'state' => $toks[$si]['lemma'], 'rank' => $this->state[$toks[$si]['lemma']]];
        }
        $ci = $this->cueIndex($toks, 'state');
        if ($ci !== null) return ['kind' => 'state_which', 'subject' => $this->nounAfter($toks, $ci) ?? ''];
        return null;
    }

    private function hasWh(array $toks): bool
    {
        return $this->cueIndex($toks, 'wh') !== null;
    }

    // ---------------------------------------------------------------------------------------------------------
    // Слова и предложения

    /** @return list<array{toks:list<array>,end:string,text:string}> */
    private function sentences(string $text): array
    {
        $units = (new RitaPerceive())->units(mb_substr($text, 0, self::MAX_TEXT));
        $out = []; $cur = [];
        $flush = function (string $end) use (&$out, &$cur): void {
            if ($cur === []) return;
            $out[] = ['toks' => $this->toks($cur), 'end' => $end, 'text' => $this->render($cur)];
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

    /** @return list<array{t:string,text:string,low:string,num:?int,pos:?string,lemma:string,gram:string}> */
    private function toks(array $units): array
    {
        $out = [];
        foreach ($units as $u) {
            $t = ['t' => (string)$u['t'], 'text' => (string)$u['text'], 'low' => RitaWord::norm((string)$u['text']), 'num' => null, 'pos' => null, 'lemma' => '', 'gram' => ''];
            if ($u['t'] === 'num') {
                $fr = (array)($u['num'] ?? [1, 1]);
                $t['num'] = (int)round((int)($fr[0] ?? 0) / max(1, (int)($fr[1] ?? 1)));
            } elseif ($u['t'] === 'word') {
                $a = $this->best($t['low']);
                if ($a !== null) { $t['pos'] = (string)$a['pos']; $t['lemma'] = RitaWord::norm((string)($a['lemma'] ?? $t['low'])); $t['gram'] = (string)($a['gram'] ?? ''); }
                if ($t['lemma'] === '') $t['lemma'] = $t['low'];
                // Числительное словом: только если разбор дал NUM (иначе «пара» = 2 заслонила бы существительное «пар»).
                if ($t['num'] === null && in_array($t['pos'], ['NUM', null], true)) $t['num'] = $this->numword[$t['lemma']] ?? $this->numword[$t['low']] ?? null;
            }
            $out[] = $t;
        }
        return $out;
    }

    /** Первый разбор слова: существительное, прилагательное, глагол, числительное — по порядку. */
    private function best(string $low): ?array
    {
        $order = ['NOUN' => 0, 'ADJ' => 1, 'VERB' => 2, 'NUM' => 3];
        $best = null; $bo = 9;
        foreach ($this->word->analyze($low) as $a) {
            $o = $order[(string)($a['pos'] ?? '')] ?? 5;
            if ($o < $bo) { $bo = $o; $best = $a; }
        }
        return $best;
    }

    /** Содержательное существительное: не состояние, не признак, не оборот вопроса. */
    private function nounLemma(array $t): ?string
    {
        if ($t['t'] !== 'word' || $t['num'] !== null) return null;
        if (!in_array($t['pos'], ['NOUN', null], true)) return null;
        $l = (string)$t['lemma'];
        if ($l === '' || isset($this->state[$l]) || isset($this->feature[$l]) || isset($this->cue[$l])) return null;
        return $l;
    }

    /** Ближайшее существительное вокруг позиции: сначала перед, затем после. */
    private function nounNear(array $toks, int $i): ?string
    {
        for ($k = $i - 1; $k >= 0; $k--) { $l = $this->nounLemma($toks[$k]); if ($l !== null) return $l; }
        return $this->nounAfter($toks, $i);
    }

    private function nounBefore(array $toks, int $i): ?string
    {
        for ($k = $i - 1; $k >= 0; $k--) { $l = $this->nounLemma($toks[$k]); if ($l !== null) return $l; }
        return null;
    }

    private function nounAfter(array $toks, int $i): ?string
    {
        for ($k = $i + 1, $n = count($toks); $k < $n; $k++) { $l = $this->nounLemma($toks[$k]); if ($l !== null) return $l; }
        return null;
    }

    /** Номер первого слова-оборота роли (deduce.frame): по лемме или как написано. */
    private function cueIndex(array $toks, string $role): ?int
    {
        foreach ($toks as $i => $t) {
            if ($t['t'] !== 'word') continue;
            $r = $this->cue[$t['lemma']] ?? $this->cue[$t['low']] ?? null;
            if ($r === $role) return $i;
        }
        return null;
    }

    private function inflect(string $lemma, string $gram): string
    {
        return $this->word->inflect($lemma, $gram) ?? $lemma;
    }

    private static function ucfirst(string $s): string
    {
        return $s === '' ? $s : mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1);
    }

    /** Число словом: кратчайшая русская форма rita_numword с этим значением, иначе цифрами. */
    private function numWord(int $n): string
    {
        if ($this->numRev === null) {
            $this->numRev = [];
            foreach ($this->numword as $form => $val) {
                if (!preg_match('/^\p{Cyrillic}+$/u', $form)) continue;
                if (!isset($this->numRev[$val]) || mb_strlen($form) < mb_strlen($this->numRev[$val])) $this->numRev[$val] = $form;
            }
        }
        return $this->numRev[$n] ?? (string)$n;
    }

    /** Шаблон речи rita_mind_say (key_name = frames.*). */
    private function say(string $key, array $vars): string
    {
        if ($this->sayRows === null) {
            $this->sayRows = [];
            try { foreach ($this->mem->rows("SELECT key_name, say FROM rita_mind_say WHERE key_name LIKE 'frames.%'") as $r) $this->sayRows[(string)$r['key_name']] = (string)$r['say']; }
            catch (\Throwable) { $this->sayRows = []; }
        }
        $t = $this->sayRows[$key] ?? '';
        if ($t === '' || $vars === []) return $t;
        return strtr($t, array_combine(array_map(static fn($k) => '{' . $k . '}', array_keys($vars)), array_values($vars)) ?: []);
    }
}
