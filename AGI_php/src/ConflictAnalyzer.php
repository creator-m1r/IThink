<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * ClaimRecord (103 §6.1): one typed claim built from a lemma without merging
 * similar formulations before semantic check (Phase A step 3).
 *
 * @phpstan-type Claim array<string,mixed>
 */
final class ConflictAnalyzer
{
    /** Status values fixed in 103 §4 outputs. */
    public const STATUSES = [
        'APPARANT_CONFLICT', 'SOURCE_DISAGREEMENT', 'MEASUREMENT_CONFLICT', 'SEMANTIC_CONFLICT',
        'TEMPORAL_CHANGE', 'RULE_CONFLICT', 'MODEL_DATA_CONFLICT', 'TRANSFORMATION_CONFLICT',
        'MIXED', 'UNRESOLVED', 'NOT_A_CONTRADICTION',
    ];

    private int $caseSeq = 0;

    /**
     * MVP step 6a / 103 Phases A–G on a set of lemmas.
     *
     * Invariants (103 §7) enforced here:
     * 1. Source claims/provenance immutable — lemmas are read, never rewritten.
     * 2. A contradiction alone proves neither side false.
     * 3. Time/object/units/definition differences are checked BEFORE a conflict is declared.
     * 4. NO explosion: from P and not-P nothing arbitrary is derived.
     * 5. Conflict is localized; independent parts are not annulled.
     * 6/7. MCS minimality is relative to the declared formalization; incomplete
     *      enumeration is explicitly marked.
     * 9. Coherence is not a truth criterion; majority is not proof (Phase E).
     * 14. The model is NOT changed by 103; revision stays with 88/42.
     *
     * @param list<Lemma> $lemmas interpreted lemmas (subject/action/object filled where possible)
     * @param list<string> $conclusionIds identifiers of conclusions depending on these lemmas
     * @return array<string,mixed> ContradictionCase record (§6.2 fields)
     */
    public function analyze(array $lemmas, array $conclusionIds = [], string $trigger = 'MVP шаг 6a'): array
    {
        $this->caseSeq++;
        $caseId = 'CC-' . str_pad((string) $this->caseSeq, 3, '0', STR_PAD_LEFT);

        // Phase A: register claims verbatim with provenance (steps 1–7).
        $claims = [];
        foreach ($lemmas as $lemma) {
            $claims[] = $this->claimFromLemma($lemma);
        }

        // Phase B: context alignment per pair (steps 8–16).
        $alignments = [];
        $pairs = [];
        $n = count($claims);
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $a = $claims[$i];
                $b = $claims[$j];
                if ($a['subject'] === null || $b['subject'] === null) {
                    continue; // entity identity unverified — pair not aligned (step 9)
                }
                $alignment = $this->alignPair($a, $b);
                $alignments[] = $alignment;
                $conflictingValue = $this->valuesConflict($a, $b);
                if ($conflictingValue !== null && $alignment['alignmentStatus'] !== 'CONTEXT_DIFFERS') {
                    $pairs[] = ['a' => $a['claimId'], 'b' => $b['claimId'], 'why' => $conflictingValue];
                }
            }
        }

        // Phase C: minimal conflict sets with minimality check (steps 17–24).
        $mcsRecords = [];
        $searchComplete = true;
        foreach ($this->conflictGroups($claims, $pairs) as $group) {
            // Brute force over subsets; bound the search and mark incompleteness (step 21).
            $limit = 8;
            if (count($group) > $limit) {
                $searchComplete = false;
                $group = array_slice($group, 0, $limit);
            }
            $mcs = $this->findMinimalConflictSet($group);
            if ($mcs !== null) {
                $mcsRecords[] = $mcs;
            }
        }
        if ($mcsRecords === []) {
            $searchComplete = $searchComplete && true;
        }

        // Phase D: source localization candidates (step 25) + dependence via 55 (step 27).
        $localizations = $this->localizeSources($claims, $pairs);

        // Phase E: at least two competing explanations where alternatives exist (step 33).
        $explanations = $this->competingExplanations($claims, $pairs, $localizations);

        // Phase F: discriminating check or UNRESOLVED preserved (steps 41–46).
        $discriminating = $this->discriminatingChecks($pairs, $explanations);

        // Phase G: impact marking — provisional/contested, never deletion (steps 47–55).
        $affectedClaimIds = array_values(array_unique(array_merge(...array_map(
            static fn (array $m): array => $m['claimIds'],
            $mcsRecords === [] ? [['claimIds' => []]] : $mcsRecords
        ))));
        $impact = [];
        foreach ($conclusionIds as $cid) {
            $impact[] = [
                'affectedNode' => $cid,
                'dependencyPath' => 'вывод опирается на леммы конфликтного набора',
                'impactType' => 'DERIVED',
                'impactStatus' => $affectedClaimIds === [] ? 'NOT_AFFECTED' : 'PROVISIONAL_CONTESTED',
                'containmentAction' => $affectedClaimIds === []
                    ? 'нет'
                    : 'пометить вывод provisional/contested, не удалять (Phase G шаг 49)',
                'authority' => 'владелец решения из семи полей (04 §1)',
                'reviewCondition' => 'различающая проверка Phase F или регистрация неразрешимости',
            ];
        }

        $status = $this->caseStatus($pairs, $alignments, $mcsRecords);

        return [
            'caseId' => $caseId,
            'openedAt' => date('c'),
            'executor' => 'AGI_php ConflictAnalyzer (103 minimum, L1)',
            'trigger' => $trigger,
            'claims' => $claims,
            'contextAlignments' => $alignments,
            'conflictStatus' => $status,
            'formalization' => 'явная типизированная форма: субъект + отношение + объект + полярность + значение/единицы; язык — нормализованные русские леммы; предположения: одинаковое нормализованное имя субъекта = та же сущность (проверяется полем entityMatch), совпадение критериев контекста; открытость мира: отсутствие записи ≠ доказательство отсутствия факта',
            'minimalConflictSets' => $mcsRecords,
            'searchComplete' => $searchComplete,
            'enumerationLimitNote' => $searchComplete ? 'полный перебор в пределах группы' : 'INCOMPLETE_ENUMERATION: группа > 8 утверждений, поиск ограничен',
            'sourceLocalizations' => $localizations,
            'competingExplanations' => $explanations,
            'discriminatingChecks' => $discriminating,
            'impact' => $impact,
            'handoff' => [
                'modelRevision' => 'только как Model Revision Proposal candidate в 88; 103 модель не меняет (инвариант 14)',
                'conceptConflict' => 'в 42',
                'measurementConflict' => 'в 56',
                'sourceDependence' => 'в 55',
                'closureRule' => 'закрытие только при доказанном объяснении, корректном контекстном разделении, исправлении подтверждённого дефекта либо регистрации неразрешимости (Phase G шаг 54); выбором стороны или удалением записи случай не закрывается (шаг 55)',
                'explosionRule' => 'из P и not-P произвольное Q не выводится (инвариант 4)',
            ],
            'unknowns' => $this->collectUnknowns($claims, $alignments),
        ];
    }

    /** Phase A: build ClaimRecord (§6.1) from a lemma, unknowns recorded explicitly. */
    private function claimFromLemma(Lemma $lemma): array
    {
        $text = $lemma->formulation;
        // Numeric value + unit, e.g. «30 %», «5 дней», «12,5 тыс.»
        $numeric = null;
        if (preg_match('/(-?\d+(?:[.,]\d+)?)\s*(%|процент[а-я]*|дн(?:я|ей)|день|суток|часа?|часов|минут[уы]?|км|м\b|кг|г\b|тыс\.?|млн\.?|рубл[яей]*|руб\.?)?/u', $text, $m)) {
            $numeric = ['value' => str_replace(',', '.', $m[1]), 'unit' => trim($m[2] ?? '')];
        }
        // Time markers: year or explicit period words.
        $time = null;
        if (preg_match('/\b(19|20)\d{2}\b/u', $text, $m)) {
            $time = $m[0];
        } elseif (preg_match('/(сегодня|вчера|завтра|сейчас|ежедневно|ежегодно|в течение)/u', $text, $m)) {
            $time = $m[1];
        }
        return [
            'claimId' => 'CL-' . $lemma->id,
            'lemmaId' => $lemma->id,
            'exactText' => $lemma->sourceQuote !== '' ? $lemma->sourceQuote : $text,
            'subject' => $lemma->subject,
            'predicate' => $lemma->action,
            'object' => $lemma->object,
            'polarity' => $lemma->negation === true ? 'negative' : ($lemma->negation === false ? 'positive' : 'UNKNOWN'),
            'quantifier' => $this->detectQuantifier($text),
            'modality' => $lemma->modality ?? 'UNKNOWN',
            'validTime' => $time ?? 'UNKNOWN',
            'observationTime' => 'UNKNOWN (дата получения в тексте не зафиксирована)',
            'location' => 'UNKNOWN',
            'population' => 'UNKNOWN',
            'conditions' => $lemma->conditions,
            'units' => $numeric['unit'] ?? 'UNKNOWN',
            'numericValue' => $numeric['value'] ?? null,
            'definitionVersion' => 'UNKNOWN (версия определения термина в тексте не зафиксирована)',
            'sourceId' => $lemma->source !== '' ? $lemma->source : 'не указан',
            'provenanceId' => 'lemmas:' . $lemma->id,
            'evidenceType' => match ($lemma->type) {
                LemmaType::Observation, LemmaType::Fact => 'сообщение источника/наблюдение',
                LemmaType::Causal, LemmaType::Hypothesis => 'вывод/гипотеза',
                LemmaType::Recommendation, LemmaType::Evaluation => 'нормативное утверждение',
                default => 'сообщение источника',
            },
            'status' => 'REGISTERED',
        ];
    }

    private function detectQuantifier(string $text): string
    {
        foreach (['все', 'каждый', 'любой'] as $q) {
            if (preg_match('/\b' . $q . '\b/u', $text)) {
                return 'универсальный («' . $q . '»)';
            }
        }
        foreach (['некоторые', 'часть', 'иногда', 'обычно'] as $q) {
            if (preg_match('/\b' . $q . '\b/iu', $text)) {
                return 'частичный («' . $q . '»)';
            }
        }
        return 'не указан (UNKNOWN)';
    }

    /** Phase B alignment (§6.3 fields): entity/time/location/population/definition/units/conditions/scope. */
    private function alignPair(array $a, array $b): array
    {
        $field = static function (string $x, string $y): string {
            if ($x === 'UNKNOWN' || $y === 'UNKNOWN' || str_starts_with($x, 'UNKNOWN') || str_starts_with($y, 'UNKNOWN')) {
                return 'UNRESOLVED';
            }
            return mb_strtolower(trim($x)) === mb_strtolower(trim($y)) ? 'MATCH' : 'DIFFER';
        };
        $fields = [
            'entityMatch' => $this->sameEntity($a, $b) ? 'MATCH' : 'DIFFER',
            'timeMatch' => $field((string) $a['validTime'], (string) $b['validTime']),
            'locationMatch' => $field((string) $a['location'], (string) $b['location']),
            'populationMatch' => $field((string) $a['population'], (string) $b['population']),
            'definitionMatch' => $field((string) $a['definitionVersion'], (string) $b['definitionVersion']),
            'unitCompatibility' => $field((string) $a['units'], (string) $b['units']),
            'conditionMatch' => $a['conditions'] === $b['conditions'] ? 'MATCH' : ($a['conditions'] === [] || $b['conditions'] === [] ? 'UNRESOLVED' : 'DIFFER'),
            'scopeMatch' => 'UNRESOLVED (область действия в тексте не ограничена явно)',
        ];
        $differ = in_array('DIFFER', $fields, true);
        $unresolved = array_values(array_filter(array_keys($fields), static fn (string $k): bool => $fields[$k] === 'UNRESOLVED'));
        // Entity mismatch or known differing context field → not the same proposition (Phase B step 15):
        // only a DIFFER in a *distinguishing* field (entity/time/location/population/units/definition/conditions)
        // with both known removes logical contradiction; UNRESOLVED fields block a final verdict (step 16).
        $distinguishingDiffer = $fields['entityMatch'] === 'DIFFER'
            || ($fields['timeMatch'] === 'DIFFER')
            || ($fields['locationMatch'] === 'DIFFER')
            || ($fields['populationMatch'] === 'DIFFER')
            || ($fields['unitCompatibility'] === 'DIFFER')
            || ($fields['definitionMatch'] === 'DIFFER');
        $status = $distinguishingDiffer
            ? 'CONTEXT_DIFFERS'
            : (($unresolved !== [] && !$differ) ? 'PARTIALLY_RESOLVED' : 'CONTEXT_MATCHES');
        // If any distinguishing field is UNRESOLVED, context match is only partial:
        // for MCS purposes partial resolution keeps the pair visible but flagged.
        if (in_array($fields['timeMatch'], ['UNRESOLVED'], true) || in_array($fields['entityMatch'], ['UNRESOLVED'], true)) {
            $status = $status === 'CONTEXT_MATCHES' ? 'PARTIALLY_RESOLVED' : $status;
        }
        return [
            'claimA' => $a['claimId'],
            'claimB' => $b['claimId'],
            ...$fields,
            'unresolvedFields' => $unresolved,
            'alignmentStatus' => $status,
            'note' => $status === 'CONTEXT_MATCHES'
                ? 'контекст совпал по известным полям; конфликт может быть логическим в объявленной формализации'
                : ($status === 'CONTEXT_DIFFERS'
                    ? 'контекст различается: это APPARENT/NOT_A_CONTRADICTION с точным объяснением выше; записи сохранены (шаг 15)'
                    : 'контекст совпадает лишь частично; окончательный вывод о противоречии не делается (шаг 16)'),
        ];
    }

    private function sameEntity(array $a, array $b): bool
    {
        $sa = mb_strtolower(trim((string) ($a['subject'] ?? '')));
        $sb = mb_strtolower(trim((string) ($b['subject'] ?? '')));
        if ($sa === '' || $sb === '') {
            return false;
        }
        return $sa === $sb || str_contains($sa, $sb) || str_contains($sb, $sa);
    }

    /** Why two claims on same subject conflict, or null when they do not. */
    private function valuesConflict(array $a, array $b): ?string
    {
        if (!$this->sameEntity($a, $b)) {
            return null;
        }
        $objA = mb_strtolower(trim((string) ($a['object'] ?? '')));
        $objB = mb_strtolower(trim((string) ($b['object'] ?? '')));
        // Same relation+object, opposite polarity → logical conflict in declared formalization.
        if ($objA !== '' && $objB !== '' && $objA === $objB
            && $a['polarity'] !== 'UNKNOWN' && $b['polarity'] !== 'UNKNOWN'
            && $a['polarity'] !== $b['polarity']) {
            return 'одинаковый субъект, отношение и объект при противоположной полярности';
        }
        // Same subject/relation, different numeric values in the same unit → measurement conflict candidate.
        if ($a['numericValue'] !== null && $b['numericValue'] !== null
            && (string) $a['units'] === (string) $b['units']
            && (float) $a['numericValue'] !== (float) $b['numericValue']) {
            // Require overlapping object vocabulary to avoid comparing unrelated numbers.
            $wordsA = $this->contentWords((string) $a['exactText']);
            $wordsB = $this->contentWords((string) $b['exactText']);
            if (count(array_intersect($wordsA, $wordsB)) >= 2) {
                return 'разные числовые значения (' . $a['numericValue'] . ' vs ' . $b['numericValue'] . ' ' . $a['units'] . ') при общем содержании';
            }
        }
        return null;
    }

    /** @return list<string> content words (len>=4, no numbers) */
    private function contentWords(string $text): array
    {
        preg_match_all('/[a-zа-яё]{4,}/iu', mb_strtolower($text), $m);
        return array_values(array_unique($m[0] ?? []));
    }

    /** Group conflicting claims sharing a subject (search units for MCS). */
    private function conflictGroups(array $claims, array $pairs): array
    {
        $byId = [];
        foreach ($claims as $c) {
            $byId[$c['claimId']] = $c;
        }
        $groups = [];
        foreach ($pairs as $p) {
            $key = mb_strtolower(trim((string) ($byId[$p['a']]['subject'] ?? '')));
            $groups[$key][$p['a']] = $byId[$p['a']];
            $groups[$key][$p['b']] = $byId[$p['b']];
        }
        return array_map('array_values', array_values($groups));
    }

    /**
     * Phase C: find a minimal conflict subset; verify minimality by removing
     * each element (steps 19–20). A set is conflicting if it contains a pair
     * with valuesConflict() !== null within the group formalization.
     */
    private function findMinimalConflictSet(array $group): ?array
    {
        $k = count($group);
        // Enumerate subsets by increasing size; first conflicting set is minimal-candidate.
        for ($size = 2; $size <= $k; $size++) {
            foreach ($this->combinations(range(0, $k - 1), $size) as $idxs) {
                $subset = array_map(static fn (int $i): array => $group[$i], $idxs);
                if (!$this->subsetConflicts($subset)) {
                    continue;
                }
                // Minimality check: removing any single element must dissolve the conflict (step 20).
                $minimal = true;
                foreach ($subset as $omit) {
                    $rest = array_values(array_filter($subset, static fn (array $c): bool => $c['claimId'] !== $omit['claimId']));
                    if ($this->subsetConflicts($rest)) {
                        $minimal = false;
                        break;
                    }
                }
                if (!$minimal) {
                    continue;
                }
                return [
                    'mcsId' => 'MCS-' . implode('+', array_map(static fn (array $c): string => $c['claimId'], $subset)),
                    'claimIds' => array_map(static fn (array $c): string => $c['claimId'], $subset),
                    'ruleIds' => [],
                    'assumptionIds' => ['same-normalized-subject=identity', 'formalization: полярность/значение при совпавшем контексте'],
                    'formalLogic' => 'типизированные атомы субъект–отношение–объект–полярность–значение; классический взрыв запрещён',
                    'solverOrMethod' => 'полный перебор подмножеств с проверкой минимальности удалением каждого элемента (Phase C шаги 19–20)',
                    'minimalityCheck' => 'выполнена: удаление любого элемента снимает конфликт',
                    'searchComplete' => true,
                    'enumerationLimit' => 'не достигнут',
                    'reproducibilityTrace' => 'группа по субъекту; перебор по возрастанию размера подмножества',
                ];
            }
        }
        return null;
    }

    private function subsetConflicts(array $subset): bool
    {
        $n = count($subset);
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                if ($this->valuesConflict($subset[$i], $subset[$j]) !== null) {
                    return true;
                }
            }
        }
        return false;
    }

    /** @return list<list<int>> */
    private function combinations(array $items, int $size): array
    {
        if ($size === 0) {
            return [[]];
        }
        if (count($items) < $size) {
            return [];
        }
        if (count($items) === $size) {
            return [$items];
        }
        $first = $items[0];
        $rest = array_slice($items, 1);
        $without = $this->combinations($rest, $size);
        $with = [];
        foreach ($this->combinations($rest, $size - 1) as $c) {
            $with[] = [$first, ...$c];
        }
        return [...$without, ...$with];
    }

    /** Phase D (steps 25–32): candidate source layers with indicators + required observation. */
    private function localizeSources(array $claims, array $pairs): array
    {
        if ($pairs === []) {
            return [];
        }
        $byId = [];
        foreach ($claims as $c) {
            $byId[$c['claimId']] = $c;
        }
        $out = [];
        foreach ($pairs as $p) {
            $a = $byId[$p['a']];
            $b = $byId[$p['b']];
            $candidates = [];
            if ($a['sourceId'] === $b['sourceId']) {
                $candidates[] = [
                    'class' => 'SOURCE_DEPENDENCE',
                    'supporting' => 'оба утверждения из одного источника (' . $a['sourceId'] . '): внешнее расхождение внутри одного канала; число публикаций ≠ число независимых свидетельств (шаг 27, 55)',
                    'contradicting' => 'один источник может содержать оба утверждения в разных контекстах — требуется проверка контекста Phase B',
                    'requiredObservation' => 'первоисточник и дата/условия каждого утверждения',
                ];
            } else {
                $candidates[] = [
                    'class' => 'SOURCE_DISAGREEMENT',
                    'supporting' => 'разные первоисточники сообщают несовместимые значения',
                    'contradicting' => 'не проверена зависимость источников (55) и измерительный тракт (56)',
                    'requiredObservation' => 'независимый первоисточник по различающему признаку (Phase F, 91)',
                ];
            }
            if ($a['units'] !== $b['units'] && $a['units'] !== 'UNKNOWN' && $b['units'] !== 'UNKNOWN') {
                $candidates[] = [
                    'class' => 'MEASUREMENT_CONFLICT',
                    'supporting' => 'разные единицы (' . $a['units'] . ' vs ' . $b['units'] . ')',
                    'contradicting' => 'преобразование единиц могло не применяться в тексте',
                    'requiredObservation' => 'исходные единицы и калибровка канала измерения (56)',
                ];
            }
            if ($a['validTime'] !== $b['validTime'] && $a['validTime'] !== 'UNKNOWN' && $b['validTime'] !== 'UNKNOWN') {
                $candidates[] = [
                    'class' => 'TEMPORAL_CHANGE',
                    'supporting' => 'разные моменты времени (' . $a['validTime'] . ' vs ' . $b['validTime'] . '): возможно корректное изменение состояния с потерянным временным индексом',
                    'contradicting' => 'временные маркеры в тексте могут быть неточны',
                    'requiredObservation' => 'снимок состояния с явным временным индексом для каждого утверждения',
                ];
            }
            if ($candidates === []) {
                $candidates[] = [
                    'class' => 'MIXED/UNKNOWN',
                    'supporting' => 'признаков по классам шага 25 недостаточно; причина не выбирается по максимуму согласованности с текущей моделью (шаг 32)',
                    'contradicting' => '—',
                    'requiredObservation' => 'различающая проверка Phase F',
                ];
            }
            $out[] = [
                'pair' => [$a['claimId'], $b['claimId']],
                'candidates' => $candidates,
                'status' => 'CANDIDATES_RECORDED',
            ];
        }
        return $out;
    }

    /** Phase E (steps 33–40): ≥2 competing explanations with predictions and falsifiers. */
    private function competingExplanations(array $claims, array $pairs, array $localizations): array
    {
        if ($pairs === []) {
            return [];
        }
        $firstClass = $localizations[0]['candidates'][0]['class'] ?? 'MIXED/UNKNOWN';
        return [
            [
                'explanationId' => 'EXPL-1',
                'mechanism' => 'Источник конфликта — ' . $firstClass . ' (первая кандидатная локализация Phase D)',
                'predictedObservations' => 'при проверке первоисточника/единиц/времени будет найден дефект канала именно этого класса',
                'falsifyingConditions' => 'первоисточники, единицы и времена обоих утверждений окажутся корректными и совпадающими',
                'requiredData' => 'первоисточники с provenance, единицы, временные индексы',
                'assumptions' => 'формализация Phase C верна',
                'applicability' => 'только данная пара утверждений',
                'status' => 'CANDIDATE',
                'reviewer' => 'независимый исполнитель (Phase G восстановление шаг 5)',
            ],
            [
                'explanationId' => 'EXPL-2',
                'mechanism' => 'Источник конфликта — не дефект источника, а различие контекста/области действия, не зафиксированное в тексте (SCOPE_CONFLICT / APPARENT)',
                'predictedObservations' => 'при восстановлении полного контекста (условия, популяция, период) утверждения окажутся совмести recipient: каждое верно в своей области',
                'falsifyingConditions' => 'полный контекст обоих утверждений совпадёт по всем полям Phase B, а значения останутся несовместимыми',
                'requiredData' => 'полный контекст: условия, популяция, место, период действия',
                'assumptions' => 'текст неполон по контексту (UNKNOWN-поля Phase B)',
                'applicability' => 'только данная пара утверждений',
                'status' => 'CANDIDATE',
                'reviewer' => 'независимый исполнитель',
            ],
        ];
    }

    /** Phase F (steps 41–46): discriminating check or preserved UNRESOLVED. */
    private function discriminatingChecks(array $pairs, array $explanations): array
    {
        if ($pairs === []) {
            return [];
        }
        return [[
            'actionType' => 'различающая проверка (handoff в 40/91, протокол и preregistration — 68)',
            'targetExplanation' => 'EXPL-1 vs EXPL-2',
            'protocol' => 'получить первоисточники обоих утверждений с датами, единицами и условиями; сравнить контекст Phase B по восстановленным полям',
            'safetyCheck' => 'только чтение источников; вмешательство не требуется',
            'cost' => 'неизвестно до выбора источника',
            'reversibility' => 'обратимо (чтение)',
            'authority' => 'в пределах доступа к источникам ответственного',
            'expectedDiscrimination' => 'EXPL-1: найден дефект канала; EXPL-2: контекст различается и конфликт снимается',
            'result' => 'NOT_EXECUTED (L1: исполнительная проверка вне этого запуска)',
            'closureEvidence' => 'нет — случай не закрывается этим запуском (шаг 55)',
        ]];
    }

    private function caseStatus(array $pairs, array $alignments, array $mcsRecords): string
    {
        if ($pairs === [] && $mcsRecords === []) {
            $hasContextDiffers = false;
            foreach ($alignments as $al) {
                if ($al['alignmentStatus'] === 'CONTEXT_DIFFERS') {
                    $hasContextDiffers = true;
                    break;
                }
            }
            return $hasContextDiffers ? 'APPARANT_CONFLICT' : 'NOT_A_CONTRADICTION';
        }
        // Any MCS in the declared formalization → conflict is real relative to it (Phase C шаг 24:
        // formal incompatibility is separated from factual error in the world).
        return 'SOURCE_DISAGREEMENT';
    }

    /** @return list<string> */
    private function collectUnknowns(array $claims, array $alignments): array
    {
        $unknown = [];
        foreach ($claims as $c) {
            foreach (['validTime', 'location', 'population', 'units', 'definitionVersion'] as $f) {
                if (is_string($c[$f]) && str_starts_with($c[$f], 'UNKNOWN')) {
                    $unknown[] = $c['claimId'] . '.' . $f . ' = UNKNOWN';
                }
            }
        }
        foreach ($alignments as $al) {
            if ($al['unresolvedFields'] !== []) {
                $unknown[] = $al['claimA'] . '/' . $al['claimB'] . ': неразрешённые поля ' . implode(', ', $al['unresolvedFields']);
            }
        }
        return array_values(array_unique($unknown));
    }
}
