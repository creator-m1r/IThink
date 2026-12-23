<?php
declare(strict_types=1);

require_once __DIR__ . '/../../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../../infra/RitaTrace.php';

/**
 * Омонимы между клаузами одной реплики (Rita/ai-engineer/02-TZ-UNDERSTANDING-AND-DIALOGUE.md, закон 4 С4-7;
 * 13-IMPL-LANGUAGE-AND-SPEC-ENGINE.md, раздел 2).
 *
 * Контрастные клаузы — две и более предикативные части, где одно и то же существительное названо дважды
 * («из крана на кухне капает вода, а подъёмный кран поднимает плиту»). Для каждого вхождения собирается локальное
 * окно только своей клаузы (глагол, предлог, прилагательные, соседние существительные) — без смешивания всего
 * предложения. Значение выбирается существующим механизмом признаков смысла RitaWorld::senseFeatures по кандидатам
 * rita_concept / rita_sense; дополнительные доводы — точное уточнение в имени понятия, рамка смысла (rita_cross_frame:
 * предмет, среда, деятель), назначение (rita_relation used_for / can) и слово сути (rita_essence).
 *
 * Ответы:
 *   identity — «одно и то же?», «различаются?» → при разных смыслах homonym_diff со статусом known и обеими сутями;
 *   ordinal  — «в первом / во втором случае» → определение выбранного смысла;
 *   which    — «о каком X речь?» → оба смысла по своим клаузам;
 *   близкие очки двух смыслов (rita_order arbitrator.weight ambig_delta) — короткая развилка уточнения С4-7.
 *
 * Все русские слова, обороты и шаблоны — строки rita_homonym в Rita/kb/99-speech-plan.sql; здесь только порядок.
 */
final class RitaHomonymSense
{
    public const FORMAT = 'rita-homonym/1';
    private const MAX_TEXT = 1000;
    /** Доводы локального окна клаузы: уточнение в имени, рамка смысла, назначение, слово сути. */
    private const CUE_NAME = 6.0;
    private const CUE_FRAME_EXACT = 3.0;
    private const CUE_FRAME_ISA = 1.0;
    private const CUE_ACTION = 3.0;
    private const CUE_STEM = 1.0;

    private ?array $homonymRows = null;
    private ?array $conjunctionForms = null;
    private ?float $ambigDelta = null;
    /** @var array<string,int> кэш степени понятия (число связей) для разрешения равенства очков */
    private array $degreeCache = [];

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word, private ?RitaTrace $trace = null) {}

    public static function make(RitaMemory $mem, ?RitaWorld $world = null, ?RitaWord $word = null): self
    {
        $trace = new RitaTrace();
        return new self($mem, $world ?? new RitaWorld($mem, $trace), $word ?? new RitaWord($mem), $trace);
    }

    /**
     * Вход порта/шлюза: { text }. → rita-homonym/1. Нет омонимичной конструкции — status none.
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    public function run(array $in): array
    {
        foreach (array_keys($in) as $key) if ($key !== 'text') throw new InvalidArgumentException('Неизвестное поле homonym: ' . $key . '.');
        $text = is_string($in['text'] ?? null) ? trim($in['text']) : '';
        if ($text === '' || mb_strlen($text) > self::MAX_TEXT) throw new InvalidArgumentException('text: непустая строка до ' . self::MAX_TEXT . ' знаков.');
        return $this->detect($text) ?? ['format' => self::FORMAT, 'text' => $text, 'status' => 'none', 'kind' => 'none',
            'mode' => 'none', 'head' => null, 'clauses' => [], 'answer' => null, 'question' => null, 'ordinal' => null, 'sense' => null];
    }

    /**
     * Найти контраст омонима и собрать ответ/развилку. → rita-homonym/1 или null, если многозначного слова в двух
     * клаузах нет. Читает только картину мира и таблицы языка (без записи).
     * @return array<string,mixed>|null
     */
    public function detect(string $text): ?array
    {
        $text = trim($text);
        if ($text === '' || mb_strlen($text) > self::MAX_TEXT) return null;
        $norm = RitaWord::norm($text);
        if (!$this->isQuestion($norm)) return null;
        $mode = $this->mode($norm);
        // Вопрос о смысле слова, а не любой вопрос с повтором слова: нужен оборот выбора смысла, тождества или случая.
        if ($mode === 'none') return null;
        $ordinal = $mode === 'ordinal' ? $this->ordinal($norm) : null;

        $clauses = $this->clauses($text);
        if (count($clauses) < 2) return null;
        $lemmaCache = [];
        $occ = [];
        foreach ($clauses as $i => $c) {
            if ($c['question']) continue;
            $lemmas = $lemmaCache[$i] = $this->contentLemmas($c['text']);
            foreach (array_values(array_unique($lemmas)) as $lemma) $occ[$lemma][] = $i;
        }
        // Главное слово омонимии: названо в двух клаузах и имеет не менее двух понятий.
        $head = null; $headScore = -1;
        foreach ($occ as $lemma => $indexes) {
            $indexes = array_values(array_unique($indexes));
            if (count($indexes) < 2) continue;
            $cands = $this->candidates((string)$lemma);
            if (count($cands) < 2) continue;
            $score = count($indexes) * 100 + count($cands);
            if ($score > $headScore) { $head = (string)$lemma; $headScore = $score; }
        }
        if ($head === null) return null;
        // Вопрос должен быть о самом слове («О каком кране речь?»). Иначе «какая» в задаче «4 часа … 2 часа. Какая
        // средняя скорость?» превращает повтор единицы в ложную развилку смыслов вместо решения.
        $asked = [];
        foreach ($clauses as $c) if ($c['question']) foreach ($this->contentLemmas($c['text']) as $lemma) $asked[$lemma] = true;
        if (!isset($asked[$head])) return null;

        $cands = $this->candidates($head);
        $resolved = [];
        foreach ($occ[$head] as $i) {
            $resolved[$i] = $this->resolveClause($cands, $head, $lemmaCache[$i]);
        }
        ksort($resolved);
        if (count($resolved) < 2) return null;

        $clauseOut = [];
        $chosen = [];
        $ambiguous = [];
        foreach ($resolved as $i => $r) {
            $clauseOut[] = ['index' => $i, 'text' => $clauses[$i]['text'], 'concept' => $r['concept'],
                'label' => $r['concept'] !== null ? $this->label($r['concept']) : null, 'score' => $r['top'],
                'gap' => $r['gap'], 'candidates' => array_slice($r['ranked'], 0, 3)];
            $chosen[] = $r['concept'];
            if ($r['concept'] === null) $ambiguous[] = $r;
        }

        $pair = $this->firstPair($resolved);
        $status = 'known';
        $kind = 'diff';
        $answer = null;
        $question = null;
        $sense = null;
        $proof = [];

        if ($ambiguous !== []) {
            $status = 'asked';
            $kind = 'ambiguous';
            $r = $ambiguous[0];
            $top = array_slice($r['ranked'], 0, 2);
            if (count($top) >= 2) {
                $question = $this->say('fork', ['first_label' => $this->labelGenus((string)$top[0]['id']), 'second_label' => $this->labelGenus((string)$top[1]['id'])]);
                $answer = $question;
                $proof = ['rita_concept:' . $top[0]['id'], 'rita_concept:' . $top[1]['id']];
            }
        } elseif ($pair !== null && $pair[0] === $pair[1]) {
            $kind = 'same';
            $sense = $pair[0];
            $answer = $this->say('same', ['label' => $this->label((string)$pair[0])]);
            $proof = ['rita_concept:' . $pair[0]];
        } elseif ($pair !== null) {
            [$first, $second] = $pair;
            $kind = $mode === 'ordinal' && $ordinal !== null ? 'pick' : 'diff';
            if ($kind === 'pick') {
                $sense = $ordinal === 0 ? $first : $second;
                $answer = $this->say('pick', ['ordinal' => $this->ordinalWord($ordinal), 'sense' => $this->note((string)$sense)]);
                $proof = ['rita_concept:' . $sense, 'rita_essence:' . $sense];
            } else {
                $template = $mode === 'identity' ? 'diff_identity' : 'diff';
                $answer = $this->say($template, ['first' => $this->note((string)$first), 'second' => $this->note((string)$second)]);
                $proof = ['rita_concept:' . $first, 'rita_concept:' . $second];
            }
        }
        if ($answer === null) return null;

        $this->trace?->step('language', 'language.homonym@1', sprintf('%s %s: %s (%s)', $head, $kind, implode('/', array_map('strval', array_filter($chosen))), $mode));
        return ['format' => self::FORMAT, 'text' => $text, 'status' => $status, 'kind' => $kind, 'mode' => $mode,
            'head' => $head, 'clauses' => $clauseOut, 'answer' => $answer, 'question' => $question,
            'ordinal' => $ordinal, 'sense' => $sense, 'proof' => $proof];
    }

    /** Вопрос ли реплика: знак вопроса или вопросительный оборот из данных. */
    private function isQuestion(string $norm): bool
    {
        return str_contains($norm, '?') || $this->cueHit($norm, 'which') || $this->cueHit($norm, 'identity');
    }

    /** Вид вопроса: identity | ordinal | which. Без оборота о смысле слова — none: обычный вопрос о другом. */
    private function mode(string $norm): string
    {
        if ($this->cueHit($norm, 'identity')) return 'identity';
        if ($this->cueHit($norm, 'case') && $this->ordinal($norm) !== null) return 'ordinal';
        if ($this->cueHit($norm, 'which')) return 'which';
        return 'none';
    }

    /** Порядковый номер случая (0 — первый, 1 — второй) по оборотам «в первом / во втором случае». */
    private function ordinal(string $norm): ?int
    {
        if (!$this->cueHit($norm, 'case')) return null;
        foreach (['0', '1'] as $key) if ($this->cueHit($norm, 'ordinal.' . $key)) return (int)$key;
        return null;
    }

    /**
     * Клаузы реплики: предложения, затем части по знакам препинания и противительным союзам (данные rita_conj),
     * когда по обе стороны союза есть сказуемое. Вопрос помечается отдельно и в разрешение смыслов не идёт.
     * @return list<array{text:string,question:bool}>
     */
    private function clauses(string $text): array
    {
        $out = [];
        foreach (preg_split('/(?<=[.!?…])\s+/u', trim($text)) ?: [] as $sentence) {
            $sentence = trim($sentence);
            if ($sentence === '') continue;
            $question = str_contains($sentence, '?');
            $parts = preg_split('/(?<=[,;:])\s+/u', $sentence) ?: [$sentence];
            foreach ($parts as $part) {
                $part = trim($part, " \t\n\r\0\x0B,;:—–-");
                if ($part === '') continue;
                foreach ($this->splitByContrast($part) as $piece) {
                    $piece = trim($piece, " \t\n\r\0\x0B,;:—–-");
                    if ($piece !== '') $out[] = ['text' => $piece, 'question' => $question];
                }
            }
        }
        return $out;
    }

    /**
     * Разделить часть по противительному союзу, только если слева и справа есть глагол (иначе «кран и труба» —
     * одна именная группа). Союзы — данные rita_conj rel = contrast.
     * @return list<string>
     */
    private function splitByContrast(string $part): array
    {
        $forms = $this->conjunctionForms();
        if ($forms === []) return [$part];
        $alt = implode('|', array_map(static fn($f) => preg_quote($f, '/'), $forms));
        $pieces = preg_split('/\s+(?:' . $alt . ')\s+/u', $part) ?: [$part];
        if (count($pieces) < 2) return [$part];
        foreach ($pieces as $p) if (!$this->hasVerb($p)) return [$part];
        return $pieces;
    }

    /** Есть ли в части глагол по разбору слов. */
    private function hasVerb(string $part): bool
    {
        foreach ($this->tokens($part) as $token) {
            foreach ($this->word->analyze($token) as $a) if (($a['pos'] ?? '') === 'VERB') return true;
        }
        return false;
    }

    /** @return list<string> */
    private function tokens(string $text): array
    {
        $clean = preg_replace('/[^\p{L}\p{N}-]+/u', ' ', RitaWord::norm($text)) ?? '';
        return array_values(array_filter(preg_split('/\s+/u', trim($clean), -1, PREG_SPLIT_NO_EMPTY) ?: [], static fn($t) => $t !== ''));
    }

    /**
     * Содержательные леммы клаузы: существительные, прилагательные и глаголы (первый разбор слова).
     * @return list<string>
     */
    private function contentLemmas(string $text): array
    {
        $out = [];
        foreach ($this->tokens($text) as $token) {
            if (mb_strlen($token) < 2) continue;
            $lemma = null;
            foreach ($this->word->analyze($token) as $a) {
                if (in_array((string)($a['pos'] ?? ''), ['NOUN', 'ADJ', 'VERB'], true) && is_string($a['lemma'] ?? null) && $a['lemma'] !== '') { $lemma = (string)$a['lemma']; break; }
            }
            if ($lemma === null) continue;
            $out[] = $lemma;
        }
        return array_values(array_unique($out));
    }

    /**
     * Понятия-кандидаты значения слова: предметы картины мира с этим главным словом и предметные значения rita_sense.
     * @return list<string>
     */
    private function candidates(string $lemma): array
    {
        $out = [];
        foreach ($this->world->allByHead($lemma) as $id) $out[$id] = true;
        foreach ($this->word->senses($lemma) as $s) {
            if ((string)($s['class'] ?? '') !== 'object') continue;
            $id = (string)($s['concept'] ?? '');
            if ($id !== '' && $this->world->concept($id) !== null) $out[$id] = true;
        }
        // Два понятия с одинаковым именем — не разные смыслы слова, а один и тот же смысл, записанный дважды
        // («человек» — obj:human и obj:person): оставляем укоренённое.
        $byLabel = [];
        foreach (array_keys($out) as $id) $byLabel[$this->label((string)$id)][] = (string)$id;
        $keep = [];
        foreach ($byLabel as $ids) {
            usort($ids, function (string $a, string $b): int {
                $da = $this->degree($a); $db = $this->degree($b);
                return $da !== $db ? $db <=> $da : strcmp($a, $b);
            });
            $keep[] = $ids[0];
        }
        return $keep;
    }

    /**
     * Разрешить смысл одного вхождения: очки признаков смысла плюс доводы локального окна клаузы.
     * @param list<string> $cands
     * @param list<string> $lemmas
     * @return array{concept:?string,top:float,gap:float,ranked:list<array{id:string,score:float,label:string}>}
     */
    private function resolveClause(array $cands, string $head, array $lemmas): array
    {
        $others = array_values(array_filter($lemmas, static fn($l) => $l !== $head));
        $ctx = ['domain' => '', 'lemmas' => array_values(array_unique($lemmas)), 'concepts' => $this->conceptsOf($others), 'deps' => [$head => $others]];
        $features = $this->world->senseFeatures($cands, $ctx, false, false);
        $weights = $this->world->senseWeights();
        $scores = [];
        foreach ($cands as $cand) {
            $score = 0.0;
            foreach (($features[$cand] ?? []) as $k => $v) $score += (float)($weights[$k] ?? 0.0) * (float)$v;
            $score += $this->localCues($cand, $head, $lemmas, $ctx['concepts']);
            $scores[$cand] = round($score, 6);
        }
        $ranked = [];
        foreach ($scores as $id => $score) $ranked[] = ['id' => (string)$id, 'score' => $score, 'label' => $this->label((string)$id)];
        usort($ranked, function (array $a, array $b): int {
            if ($a['score'] !== $b['score']) return $a['score'] < $b['score'] ? 1 : -1;
            $da = $this->degree($a['id']); $db = $this->degree($b['id']);
            if ($da !== $db) return $db <=> $da;
            return strcmp($a['id'], $b['id']);
        });
        $top = $ranked[0]['score'] ?? 0.0;
        $second = $ranked[1]['score'] ?? $top;
        $gap = round($top - $second, 6);
        $delta = $this->ambigDelta() * max(1.0, abs($top));
        $concept = count($ranked) >= 2 && $gap <= $delta ? null : ($ranked[0]['id'] ?? null);
        return ['concept' => $concept, 'top' => $top, 'gap' => $gap, 'ranked' => $ranked];
    }

    /**
     * Доводы клаузы сверх RitaWorld::senseFeatures: уточнение в имени понятия, рамка смысла, назначение и слово сути.
     * @param list<string> $lemmas
     * @param list<string> $concepts
     */
    private function localCues(string $cand, string $head, array $lemmas, array $concepts): float
    {
        $c = $this->world->concept($cand) ?? [];
        $mods = preg_split('/\s+/u', trim((string)($c['mods'] ?? ''))) ?: [];
        $score = 0.0;
        foreach ($mods as $mod) if ($mod !== '' && in_array($mod, $lemmas, true)) { $score += self::CUE_NAME; break; }
        $score += $this->frameCue($cand, $concepts, $head);
        $score += $this->actionCue($cand, $lemmas, $concepts);
        $score += $this->stemCue($cand, $lemmas, $head);
        return $score;
    }

    /**
     * Рамка смысла (rita_cross_frame): предмет, среда и деятель понятия против понятий клаузы. Точное совпадение
     * сильнее наследования.
     * @param list<string> $concepts
     */
    private function frameCue(string $cand, array $concepts, string $head): float
    {
        if ($concepts === []) return 0.0;
        $rows = $this->mem->rows("SELECT value FROM rita_cross_frame WHERE concept = ? AND role IN ('object', 'medium', 'agent')", [$cand]);
        $best = 0.0;
        foreach ($rows as $r) {
            $value = (string)$r['value'];
            if ($value === $head) continue;
            foreach ($concepts as $ctx) {
                if ($ctx === $value) $best = max($best, self::CUE_FRAME_EXACT);
                elseif ($this->world->isa($ctx, $value)) $best = max($best, self::CUE_FRAME_ISA);
            }
        }
        return $best;
    }

    /**
     * Назначение понятия (rita_relation used_for / can) против действий клаузы.
     * @param list<string> $lemmas
     * @param list<string> $concepts
     */
    private function actionCue(string $cand, array $lemmas, array $concepts): float
    {
        $acts = [];
        foreach ($concepts as $ctx) if (str_starts_with($ctx, 'act:')) $acts[$ctx] = true;
        foreach ($lemmas as $lemma) {
            $m = $this->world->verbMeaning($lemma);
            if (is_array($m) && str_starts_with((string)($m['id'] ?? ''), 'act:')) $acts[(string)$m['id']] = true;
        }
        if ($acts === []) return 0.0;
        foreach ($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel IN ('used_for', 'can')", [$cand]) as $r)
            if (isset($acts[(string)$r['obj']])) return self::CUE_ACTION;
        return 0.0;
    }

    /**
     * Слово сути: общая основа (первые три буквы) леммы клаузы и слова имени/сути понятия. Низкий вес — только
     * добирает при равенстве.
     * @param list<string> $lemmas
     */
    private function stemCue(string $cand, array $lemmas, string $head): float
    {
        $c = $this->world->concept($cand) ?? [];
        $text = mb_strtolower((string)($c['mods'] ?? '') . ' ' . (string)($c['head'] ?? ''));
        foreach ($this->mem->rows('SELECT note_ru FROM rita_essence WHERE concept = ? ORDER BY n', [$cand]) as $r) $text .= ' ' . mb_strtolower((string)$r['note_ru']);
        $words = preg_split('/[^\p{L}\p{N}-]+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $stems = [];
        foreach ($words as $w) if (mb_strlen($w) >= 3) $stems[mb_substr($w, 0, 3)] = true;
        $hits = 0;
        foreach (array_values(array_unique($lemmas)) as $lemma) {
            if ($lemma === $head || mb_strlen($lemma) < 4) continue;
            if (isset($stems[mb_substr($lemma, 0, 3)])) $hits++;
            if ($hits >= 3) break;
        }
        return self::CUE_STEM * $hits;
    }

    /**
     * Понятия окна клаузы для доводов рамки и назначения: голое имя, первый предмет с этим главным словом,
     * действие глагола или предметное значение слова.
     * @param list<string> $lemmas
     * @return list<string>
     */
    private function conceptsOf(array $lemmas): array
    {
        $out = [];
        foreach ($lemmas as $lemma) {
            $id = $this->world->findByName($lemma, []) ?? $this->world->anyByHead($lemma);
            if ($id === null) {
                $m = $this->world->verbMeaning($lemma);
                if (is_array($m) && is_string($m['id'] ?? null)) $id = (string)$m['id'];
            }
            if ($id === null) foreach ($this->word->senses($lemma) as $s) if (($s['class'] ?? '') === 'object') { $id = (string)$s['concept']; break; }
            if ($id !== null && $id !== '' && $this->world->concept($id) !== null) $out[$id] = true;
        }
        return array_keys($out);
    }

    /** Первая пара выбранных смыслов (по порядку клауз) для утверждения о различии/тождестве. */
    private function firstPair(array $resolved): ?array
    {
        $values = [];
        foreach ($resolved as $r) if ($r['concept'] !== null) $values[] = $r['concept'];
        return count($values) >= 2 ? [(string)$values[0], (string)$values[1]] : null;
    }

    /** Название понятия: уточнения и главное слово («водопроводный кран»). */
    private function label(string $id): string
    {
        $c = $this->world->concept($id);
        if ($c === null) return $id;
        $name = trim((string)($c['mods'] ?? '') . ' ' . (string)($c['head'] ?? ''));
        return $name !== '' ? $name : $id;
    }

    /** Название с родом для развилки: «водопроводный кран (устройство)». */
    private function labelGenus(string $id): string
    {
        $label = $this->label($id);
        $genus = $this->mem->value("SELECT obj FROM rita_essence WHERE concept = ? AND kind = 'essential' AND rel = 'is_a' ORDER BY n LIMIT 1", [$id]);
        if ($genus === null || $genus === '') return $label;
        $g = $this->label((string)$genus);
        return $g !== '' && $g !== $label ? $label . ' (' . $g . ')' : $label;
    }

    /** Суть понятия для ответа (первый существенный признак) или его название. */
    private function note(string $id): string
    {
        $note = $this->mem->value("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'essential' ORDER BY n LIMIT 1", [$id]);
        if (is_string($note) && trim($note) !== '') return trim($note);
        $c = $this->world->concept($id);
        $own = trim((string)($c['note_ru'] ?? ''));
        return $own !== '' ? $own : $this->label($id);
    }

    private function degree(string $id): int
    {
        if (!isset($this->degreeCache[$id])) $this->degreeCache[$id] = (int)$this->mem->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ? OR obj = ?', [$id, $id]);
        return $this->degreeCache[$id];
    }

    /** Слово порядкового случая для ответа («первом», «втором») — данные rita_homonym. */
    private function ordinalWord(int $i): string
    {
        return $this->say('ordinal_label.' . $i, []) !== '' ? $this->say('ordinal_label.' . $i, []) : (string)$i;
    }

    /** Обороты и шаблоны rita_homonym: value по (kind, key_name). */
    private function homonym(string $kind, string $key): string
    {
        if ($this->homonymRows === null) {
            $this->homonymRows = [];
            foreach ($this->mem->rows('SELECT kind, key_name, value FROM rita_homonym') as $r) $this->homonymRows[(string)$r['kind']][(string)$r['key_name']] = (string)$r['value'];
        }
        return $this->homonymRows[$kind][$key] ?? '';
    }

    /** Есть ли в нормализованной реплике оборот из данных (список форм через |). */
    private function cueHit(string $norm, string $key): bool
    {
        $value = $this->homonym('cue', $key);
        if ($value === '') return false;
        foreach (explode('|', $value) as $form) {
            $form = trim($form);
            if ($form !== '' && str_contains($norm, $form)) return true;
        }
        return false;
    }

    /** Подставить значения в шаблон rita_homonym (kind = say). */
    private function say(string $key, array $vars): string
    {
        $t = $this->homonym('say', $key);
        if ($t === '') return '';
        if ($vars === []) return $t;
        return strtr($t, array_combine(array_map(static fn($k) => '{' . $k . '}', array_keys($vars)), array_values($vars)) ?: []);
    }

    /** Порог близости двух смыслов из rita_order (arbitrator.weight ambig_delta). */
    private function ambigDelta(): float
    {
        if ($this->ambigDelta === null) {
            $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'arbitrator.weight' AND version = 1 AND key_name = 'ambig_delta'");
            $this->ambigDelta = $v !== null ? (float)$v : 0.35;
        }
        return $this->ambigDelta;
    }

    /** @return list<string> */
    private function conjunctionForms(): array
    {
        if ($this->conjunctionForms === null) {
            $this->conjunctionForms = [];
            try { $this->conjunctionForms = array_column($this->mem->rows("SELECT form FROM rita_conj WHERE rel = 'contrast' ORDER BY LENGTH(form) DESC"), 'form'); }
            catch (Throwable) { $this->conjunctionForms = []; }
        }
        return $this->conjunctionForms;
    }
}