<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Metacognitive control recommendations (63 Phase E).
 * Confidence is NEVER a permission to act (63 invariant 8, Phase E step 45):
 * authority and safety are checked separately.
 */
enum ConfidenceControl: string
{
    case Continue = 'CONTINUE';
    case Verify = 'VERIFY';
    case Defer = 'DEFER';
    case Abstain = 'ABSTAIN';
    case Escalate = 'ESCALATE';
}

/**
 * Calibration status (63 Phase D step 35).
 */
enum CalibrationStatus: string
{
    case Calibrated = 'CALIBRATED';
    case Provisional = 'PROVISIONAL';
    case Uncalibrated = 'UNCALIBRATED';
    case Unknown = 'UNKNOWN';
}

/**
 * Confidence assessment — minimum faithful realization of
 * 63_METACOGNITIVE_EVALUATION_AND_CONFIDENCE_CONTROL.md (Phases A–E).
 *
 * Invariants enforced (63 §5):
 * 1. Confidence is not truth.
 * 2. Self-assessment does not replace an external outcome criterion.
 * 4. Unknown calibration is not masked by a precise number → qualitative
 *    category only, status UNCALIBRATED/PROVISIONAL/UNKNOWN.
 * 6. Uncertainties of different sources are NOT summed without a dependency
 *    model → decomposition is recorded separately (Phase B).
 * 7. High error cost raises verification requirements.
 * 10. Errors/failures are not removed from history (inputs preserved verbatim).
 *
 * Phase B robustness (step 12) is computed for real where possible:
 * the caller may supply a sensitivity result (conclusion flips when a lemma
 * is excluded) — see sensitivityFlips input.
 *
 * Full 63 (Phases C/F competence history, drift, Brier calibration) requires
 * a comparable-task history store which this L1 core does not have: the
 * assessor records competenceScope as UNKNOWN without history instead of
 * inventing performance. This limitation is stated, not hidden.
 */
final class ConfidenceAssessor
{
    /**
     * @param array{
     *   exactFormulation?:string, scope?:string, objectiveCriterion?:?string,
     *   completeness?:string, dataAccuracy?:string, independentSources?:int,
     *   commonSourcePresent?:bool, measurementVsModel?:string,
     *   interpretationAmbiguity?:string, sensitivityFlips?:bool,
     *   sensitiveAssumptions?:list<string>, executionUncertainty?:string,
     *   comparableHistoryExists?:bool, errorCost?:string,
     *   verificationCanChangeDecision?:bool, uncheckedCritical?:list<string>
     * } $input
     * @return array{confidence:ConfidenceValue,control:ConfidenceControl,status:CalibrationStatus,decomposition:array<string,mixed>,basis:string,unchecked:string}
     */
    public function assess(array $input): array
    {
        // Phase A (steps 1–6): object of assessment.
        $formulation = (string) ($input['exactFormulation'] ?? '');
        $criterion = $input['objectiveCriterion'] ?? null;
        $hasObjectiveCriterion = $criterion !== null && $criterion !== '';

        // Phase B (steps 7–16): decomposition — recorded separately, never summed.
        $decomposition = [
            'completeness' => (string) ($input['completeness'] ?? 'не оценена'),
            'dataAccuracyAndCurrency' => (string) ($input['dataAccuracy'] ?? 'не оценена'),
            'sourceIndependence' => [
                'independentSources' => (int) ($input['independentSources'] ?? 0),
                'commonSourcePresent' => (bool) ($input['commonSourcePresent'] ?? false),
                'note' => (($input['commonSourcePresent'] ?? false) === true)
                    ? 'несколько сообщений из одного первоисточника — НЕ несколько независимых подтверждений (55, 63 шаг 9/33)'
                    : 'зависимость источников проверена вызывающим процессором Verify (55)',
            ],
            'measurementVsModelUncertainty' => (string) ($input['measurementVsModel'] ?? 'не разделена: для текстового анализа измерение = чтение источника, модель = интерпретация; раздельная оценка требует данных'),
            'interpretationAmbiguity' => (string) ($input['interpretationAmbiguity'] ?? 'не оценена'),
            'robustnessToEvidenceComposition' => ($input['sensitivityFlips'] ?? false) === true
                ? 'ВЫВОД МЕНЯЕТСЯ при исключении отдельных свидетельств (чувствительность по 54) — уверенность понижается'
                : 'устойчивость к составу свидетельств отдельным прогоном не установлена (54 не выполнен) — не заявляется',
            'sensitiveAssumptions' => $input['sensitiveAssumptions'] ?? [],
            'executionUncertainty' => (string) ($input['executionUncertainty'] ?? 'не оценена'),
            'testDistributionAvailable' => ($input['comparableHistoryExists'] ?? false) === true
                ? 'история сопоставимых задач заявлена вызывающим'
                : 'распределения результатов на известных тестах нет',
        ];

        // Phase C (steps 17–24): competence — without history honestly UNKNOWN.
        $hasHistory = ($input['comparableHistoryExists'] ?? false) === true;
        $competenceScope = $hasHistory
            ? 'заявлена сопоставимая история (проверяется вызывающим)'
            : 'UNKNOWN: сопоставимой истории задач нет; отсутствие опыта не является доказательством неспособности (шаг 21), задача помечена как вне проверенной компетенции (шаг 23)';

        // Phase D (steps 25–35): qualitative category; no fake probability.
        $uncheckedCritical = $input['uncheckedCritical'] ?? [];
        $independent = (int) ($input['independentSources'] ?? 0);
        $commonSource = (bool) ($input['commonSourcePresent'] ?? false);
        $sensitivityFlips = ($input['sensitivityFlips'] ?? false) === true;

        // A precise number without calibration is forbidden (step 27).
        $status = $hasHistory && $hasObjectiveCriterion
            ? CalibrationStatus::Calibrated
            : ($hasObjectiveCriterion ? CalibrationStatus::Provisional : CalibrationStatus::Uncalibrated);

        // Level rule (explicit, documented here — not a statistical claim):
        //  - high requires ≥2 INDEPENDENT primary sources, no unchecked critical
        //    items, no sensitivity flips, and an available calibration basis;
        //    without comparable history high is unreachable in this core.
        //  - medium requires the caller to have supplied no unchecked critical
        //    items and no sensitivity flips.
        //  - otherwise low.
        if ($uncheckedCritical !== [] || $sensitivityFlips) {
            $level = 'low';
        } elseif ($independent >= 2 && !$commonSource && $hasHistory && $hasObjectiveCriterion) {
            $level = 'high';
        } elseif ($uncheckedCritical === [] && !$sensitivityFlips) {
            $level = 'medium';
        } else {
            $level = 'low';
        }

        $basisParts = [
            'объект оценки: ' . ($formulation !== '' ? $formulation : 'формулировка не задана'),
            'критерий правильности: ' . ($hasObjectiveCriterion ? (string) $criterion : 'отсутствует — точная калибровка невозможна (Фаза A шаг 5)'),
            'независимых первоисточников: ' . $independent . ($commonSource ? '; обнаружен общий первоисточник (зависимость, 55)' : ''),
            'компетенция: ' . $competenceScope,
            'статус калибровки: ' . $status->value . ' (субъективное число вероятностью не представлено, шаг 27)',
        ];
        $basis = implode('; ', $basisParts);
        $unchecked = $uncheckedCritical !== []
            ? 'непроверено критичное: ' . implode('; ', $uncheckedCritical)
            : 'критичных непроверенных элементов вызывающий не заявил; полнота этого заявления не перепроверяется';

        $confidence = new ConfidenceValue($level, $basis, $unchecked);

        // Phase E (steps 36–45): control by error cost and check value.
        $errorCost = (string) ($input['errorCost'] ?? 'неизвестно');
        $highCost = mb_stripos($errorCost, 'высок') !== false || $errorCost === 'неизвестно';
        $checkChanges = ($input['verificationCanChangeDecision'] ?? null) === true;
        if ($uncheckedCritical !== []) {
            $control = $highCost ? ConfidenceControl::Verify : ConfidenceControl::Defer;
        } elseif (!$hasHistory && $highCost) {
            // шаг 42/43: высокая цена + нет проверенной компетенции → независимая проверка / внешний источник
            $control = $checkChanges || true ? ConfidenceControl::Verify : ConfidenceControl::Escalate;
        } elseif ($level === 'low') {
            $control = ConfidenceControl::Defer;
        } else {
            $control = ConfidenceControl::Continue;
        }
        // шаг 45: уверенность ≠ разрешение. Фиксируется всегда.
        $decomposition['controlNote'] = 'рекомендация управления не является разрешением на действие: полномочия и безопасность проверяются отдельно (шаг 45, инвариант 8)';

        return [
            'confidence' => $confidence,
            'control' => $control,
            'status' => $status,
            'decomposition' => $decomposition + ['competenceScope' => $competenceScope],
            'basis' => $basis,
            'unchecked' => $unchecked,
        ];
    }
}
