<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';

/**
 * Смысл части предложения (Ф9-L2, f9-2-2; Rita/docs/88 §контракт, Rita/ai-engineer/36): поверх дерева слов (RitaSyntax,
 * RitaClause) для каждой части даёт участников с ролями и рамку предиката, область отрицания и кванторов, модальность,
 * время и вид — в виде, который принимает контракт `rita-dialogue-semantics/1`.
 *
 * Слова и нормы — строки SQL: rita_frame_role (предлог и падеж → роль), rita_semantic_marker (отрицание, квантор,
 * модальность, время, вид), rita_verb_aspect (лемма → совершенный или несовершенный вид). Код только применяет порядок
 * над связями дерева и не держит русских слов.
 *
 * Настоящий путь: RitaSyntax::tree → RitaClause::analyze → RitaClauseSemantics; далее порт syntax и живой разбор реплики.
 * Неизвестное не выдаётся за факт: вид, время, модальность и роль остаются `unknown`, перечислены в `unresolved`.
 *
 * → { format, utterances: [{clause, span, predicate, arguments, polarity, scope, tense, aspect, modality,
 *     quantifiers, negation, unresolved}], primary, unresolved, rule_trace }
 */
final class RitaClauseSemantics
{
    /** Части речи, которые могут быть участником со смысловой ролью. */
    private const ARG_POS = ['NOUN' => 1, 'PRON' => 1, 'PROPN' => 1, 'NUM' => 1, 'UNIT' => 1, 'ADJ' => 1];
    /** Роль по виду связи, когда предлога нет. */
    private const LINK_ROLE = ['nsubj' => 'agent', 'obj' => 'patient', 'amod' => 'attribute', 'acl' => 'attribute', 'xcomp' => 'complement', 'ccomp' => 'complement', 'advmod' => 'modifier'];
    /** Роль по падежу, когда предлога и особой связи нет. */
    private const CASE_ROLE = ['nom' => 'agent', 'acc' => 'patient', 'gen' => 'owner', 'dat' => 'recipient', 'ins' => 'instrument', 'prep' => 'place'];

    private ?array $frameRoles = null;
    private ?array $markers = null;
    private ?array $verbAspect = null;

    public function __construct(private RitaMemory $mem) {}

    /**
     * Смысл частей по размеченному дереву слов. $w — слова RitaSyntax (после RitaClause: есть clause, head, link, feats);
     * $clauses — части из RitaClause. Интервал `span` — полуоткрытый диапазон индексов слов части.
     */
    public function read(array $w, ?int $root, array $clauses): array
    {
        $this->load();
        $byClause = [];
        foreach ($w as $i => $x) {
            $cid = $x['clause'] ?? null;
            if ($cid !== null) $byClause[(int)$cid][] = (int)$i;
        }
        $out = ['format' => 'rita-dialogue-semantics/1', 'utterances' => [], 'primary' => null,
            'unresolved' => [], 'rule_trace' => ['rita_frame_role@1', 'rita_semantic_marker@1', 'rita_verb_aspect@1']];
        foreach ($clauses as $cl) {
            $cid = (int)$cl['id'];
            $idx = $byClause[$cid] ?? [];
            if ($idx === []) continue;
            $out['utterances'][] = $this->utterance($w, $idx, $cl, $root);
            if (!empty($cl['main']) && $out['primary'] === null) $out['primary'] = count($out['utterances']) - 1;
        }
        return $out;
    }

    /** Одна часть: предикат, участники с ролями, отрицание с областью, кванторы, модальность, время и вид. */
    private function utterance(array $w, array $idx, array $cl, ?int $root): array
    {
        $pred = $this->predicate($w, $idx, $root);
        $unresolved = [];
        $arguments = [];
        foreach ($idx as $i) {
            if ($i === $pred || !isset(self::ARG_POS[$w[$i]['pos'] ?? ''])) continue;
            $role = $this->role($w, $i, $pred);
            if ($role === 'unknown') $unresolved[] = 'role:' . (string)($w[$i]['lemma'] ?? $w[$i]['word']);
            $arguments[] = ['i' => $i, 'word' => (string)$w[$i]['word'], 'lemma' => $w[$i]['lemma'],
                'pos' => (string)$w[$i]['pos'], 'role' => $role,
                'prep' => $this->prep($w, $i), 'case' => $this->case($w, $i)];
        }

        $negation = $this->negation($w, $idx, $pred);
        $polarity = 'positive';
        $scope = [];
        foreach ($negation as $ng) {
            if ($ng['kind'] === 'focus') continue;
            $polarity = 'negative';
            foreach ($ng['target'] as $t) $scope[$t] = true;
        }
        if ($polarity === 'positive' && $pred === null) $polarity = 'unknown';

        $quantifiers = [];
        foreach ($idx as $i) {
            $q = $this->mark($w[$i], 'quantifier');
            if ($q !== null) $quantifiers[] = ['i' => $i, 'word' => (string)$w[$i]['word'], 'kind' => $q];
        }

        $modality = 'unknown';
        foreach ($idx as $i) { $m = $this->mark($w[$i], 'modality'); if ($m !== null) { $modality = $m; break; } }
        if ($modality === 'unknown') $unresolved[] = 'modality';

        $tense = $this->tense($w, $idx, $pred);
        if ($tense === 'unknown') $unresolved[] = 'tense';
        $aspect = $this->aspect($w, $idx, $pred);
        if ($aspect === 'unknown') $unresolved[] = 'aspect';

        return ['clause' => (int)$cl['id'], 'span' => [$idx[0], $idx[count($idx) - 1] + 1],
            'predicate' => $pred === null ? null : ['i' => $pred, 'lemma' => $w[$pred]['lemma']],
            'arguments' => $arguments, 'polarity' => $polarity, 'scope' => $scope === [] ? null : array_keys($scope),
            'tense' => $tense, 'aspect' => $aspect, 'modality' => $modality,
            'quantifiers' => $quantifiers, 'negation' => $negation, 'unresolved' => array_values(array_unique($unresolved))];
    }

    /** Предикат части: первая личная форма глагола, иначе корень, если он в части. */
    private function predicate(array $w, array $idx, ?int $root): ?int
    {
        foreach ($idx as $i) if (in_array($w[$i]['pos'] ?? '', ['VERB', 'ADJ'], true) && array_intersect((array)($w[$i]['feats']['vform'] ?? []), ['fin', 'past', 'imper']) !== []) return $i;
        if ($root !== null && in_array($root, $idx, true)) return $root;
        return null;
    }

    /** Роль участника: предлог и падеж (rita_frame_role), иначе вид связи, иначе падеж. */
    private function role(array $w, int $i, ?int $pred): string
    {
        if (($w[$i]['pos'] ?? '') === 'ADJ') return 'attribute';
        $prep = $this->prep($w, $i);
        $case = $this->case($w, $i);
        if ($prep !== '' && isset($this->frameRoles[$prep][$case])) return (string)$this->frameRoles[$prep][$case];
        if ($prep !== '') return 'unknown';
        $link = (string)($w[$i]['link'] ?? '');
        if (isset(self::LINK_ROLE[$link]) && $w[$i]['head'] !== null && (int)$w[$i]['head'] === $pred) return self::LINK_ROLE[$link];
        if (isset(self::CASE_ROLE[$case])) return self::CASE_ROLE[$case];
        return 'unknown';
    }

    /** Предлог участника: слово PREP слева или зависимое со связью case. */
    private function prep(array $w, int $i): string
    {
        if (($w[$i - 1]['pos'] ?? '') === 'PREP') return RitaWord::norm((string)$w[$i - 1]['word']);
        foreach ($w as $x) if (($x['head'] ?? null) === $i && ($x['link'] ?? '') === 'case') return RitaWord::norm((string)$x['word']);
        return '';
    }

    /** Падеж участника — первый разбор формы. */
    private function case(array $w, int $i): string
    {
        return (string)(($w[$i]['feats']['case'] ?? [])[0] ?? '');
    }

    /**
     * Отрицание и его область (СМ-13): маркер отрицания при сказуемом отрицает предикат («не люблю»), при участнике —
     * участника («не чай, а кофе»); «не только» — не обычное отрицание, а выделение (focus).
     */
    private function negation(array $w, array $idx, ?int $pred): array
    {
        $out = [];
        foreach ($idx as $i) {
            if ($this->mark($w[$i], 'negation') === null) continue;
            $kind = 'argument';
            $focus = false;
            for ($j = $i + 1, $k = 0; $j < count($w) && $k < 3; $j++, $k++) {
                if (($w[$j]['pos'] ?? '') === 'PUNCT') continue;
                if ($this->mark($w[$j], 'focus') !== null) $focus = true;
                break;
            }
            $h = $w[$i]['head'] ?? null;
            if ($focus) { $kind = 'focus'; $target = []; }
            elseif ($h === null) { $kind = 'constituent'; $target = []; }
            elseif ($pred !== null && (int)$h === $pred) { $kind = 'predicate'; $target = $this->subtree($w, $idx, (int)$h); }
            else { $kind = 'argument'; $target = $this->subtree($w, $idx, (int)$h); }
            $target = array_values(array_filter($target, fn($x) => $x !== $i));
            $out[] = ['i' => $i, 'word' => (string)$w[$i]['word'], 'kind' => $kind, 'target' => $target];
        }
        return $out;
    }

    /** Поддерево слова внутри части: само слово и все, кто через цепочку главных на него опирается. */
    private function subtree(array $w, array $idx, int $h): array
    {
        $set = [$h => true];
        $changed = true;
        while ($changed) {
            $changed = false;
            foreach ($idx as $i) {
                if (!isset($set[$i]) && ($w[$i]['head'] ?? null) !== null && isset($set[(int)$w[$i]['head']])) { $set[$i] = true; $changed = true; }
            }
        }
        $keys = array_keys($set);
        sort($keys);
        return $keys;
    }

    /** Время части (СМ-15): вспомогательный маркер, иначе форма личного глагола. */
    private function tense(array $w, array $idx, ?int $pred): string
    {
        $marker = null;
        foreach ($idx as $i) { $m = $this->mark($w[$i], 'tense'); if ($m !== null) { $marker = $m; break; } }
        if ($marker === 'future') return 'future';
        if ($pred !== null) {
            $vf = (array)($w[$pred]['feats']['vform'] ?? []);
            if (in_array('past', $vf, true) || $marker === 'past') return 'past';
            if (in_array('fin', $vf, true)) return 'present';
        }
        return $marker ?? 'unknown';
    }

    /** Вид части (СМ-15): явный маркер повтора или длительности; иначе вид глагольной леммы: предиката, затем опорного глагола (модальный или вспомогательный вид не несёт). */
    private function aspect(array $w, array $idx, ?int $pred): string
    {
        foreach ($idx as $i) { $m = $this->mark($w[$i], 'aspect'); if ($m !== null) return $m; }
        if ($pred !== null) {
            $lemma = $w[$pred]['lemma'] ?? null;
            if ($lemma !== null && isset($this->verbAspect[RitaWord::norm((string)$lemma)])) return (string)$this->verbAspect[RitaWord::norm((string)$lemma)];
        }
        foreach ($idx as $i) {
            if (($w[$i]['pos'] ?? '') !== 'VERB' || $i === $pred) continue;
            $lemma = $w[$i]['lemma'] ?? null;
            if ($lemma !== null && isset($this->verbAspect[RitaWord::norm((string)$lemma)])) return (string)$this->verbAspect[RitaWord::norm((string)$lemma)];
        }
        return 'unknown';
    }

    /** Значение маркера признака для слова: форма, затем лемма. */
    private function mark(array $x, string $feature): ?string
    {
        if ($this->markers === null || !isset($this->markers[$feature])) return null;
        foreach ([$x['word'] ?? null, $x['lemma'] ?? null] as $k) {
            if ($k === null || $k === '') continue;
            $key = RitaWord::norm((string)$k);
            if (isset($this->markers[$feature][$key])) return (string)$this->markers[$feature][$key];
        }
        return null;
    }

    private function load(): void
    {
        if ($this->frameRoles !== null) return;
        $this->frameRoles = []; $this->markers = []; $this->verbAspect = [];
        try { foreach ($this->mem->rows('SELECT prep, gram, role FROM rita_frame_role') as $r) $this->frameRoles[(string)$r['prep']][(string)$r['gram']] = (string)$r['role']; } catch (Throwable) {}
        try { foreach ($this->mem->rows('SELECT feature, form, value FROM rita_semantic_marker') as $r) $this->markers[(string)$r['feature']][RitaWord::norm((string)$r['form'])] = (string)$r['value']; } catch (Throwable) {}
        try { foreach ($this->mem->rows('SELECT lemma, aspect FROM rita_verb_aspect') as $r) $this->verbAspect[RitaWord::norm((string)$r['lemma'])] = (string)$r['aspect']; } catch (Throwable) {}
    }
}
