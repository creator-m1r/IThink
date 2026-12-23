<?php
declare(strict_types=1);

/**
 * Внутренний совет четырёх инженерных ролей (Rita/ai-engineer/24-MIND-UPGRADE-ARCHITECTURE.md, раздел 7; карточка
 * f8-3-1, D-475r). Перед самостоятельным решением или выдачей проекта кандидат проходит детерминированный раунд
 * критики: изобретатель (функции ТЗ закрыты, нет лишних звеньев), прочнист (законы и запасы — абсолютное вето),
 * технолог (собираемость, доступ, обрабатываемость), инспектор безопасности (риски человека и аварии — абсолютное вето).
 *
 * Правила ролей — строки rita_council_rule (роль, признак, сравнение, порог, сила вето, приём исправления); код знает
 * только словарь признаков досье. Нет данных для признака — роль не голосует «за», а говорит «нет свидетельства»:
 * отсутствие проверки не равно успеху. Итог: accept | accept_notes | repair | reject | insufficient, вето по ролям
 * и приёмы исправления (repair_* — уровень 3 ремонта у главного инженера).
 *
 * Досье кандидата — та же форма, что у главного инженера (rita-chief-cycle/1): checks (ответы решателей), i4
 * (свидетельство сборки B-Rep), f2 (сеточный расчёт), metrics; плюс functions {required, closed}, dfm и safety.risks.
 * Класс только читает правила и досье; в картину мира не пишет.
 */
final class RitaInnerCouncil
{
    public const ROLES = ['inventor', 'analyst', 'technologist', 'safety'];

    public function __construct(private RitaMemory $mem) {}

    /** Правила ролей из данных. → list<{role, n, feature, op, value, force, fix, code}> */
    public function rules(): array
    {
        try {
            return array_map(static fn(array $r) => ['role' => (string)$r['role'], 'n' => (int)$r['n'], 'feature' => (string)$r['feature'],
                'op' => (string)$r['op'], 'value' => (float)$r['value'], 'force' => (string)$r['force'], 'fix' => (string)$r['fix'], 'code' => (string)$r['code']],
                $this->mem->rows('SELECT role, n, feature, op, value, force, fix, code FROM rita_council_rule ORDER BY role, n'));
        } catch (Throwable) { return []; }
    }

    /**
     * Признаки досье: число или null, если свидетельства нет.
     * functions_open, stages, efficiency, check_failed, min_safety, fea_safety, clash, trapped, no_access,
     * unmachinable, setups, nonstandard, risks_open, load_fall.
     */
    public static function features(array $d): array
    {
        $num = static fn($v) => is_numeric($v) ? (float)$v : null;
        $req = isset($d['functions']['required']) ? array_values((array)$d['functions']['required']) : null;
        $closed = array_values((array)($d['functions']['closed'] ?? []));
        $checks = isset($d['checks']) && is_array($d['checks']) && $d['checks'] !== [] ? $d['checks'] : null;
        $failed = null; $minSafety = null;
        if ($checks !== null) {
            $failed = 0.0;
            foreach ($checks as $c) {
                if (($c['ok'] ?? false) !== true) $failed++;
                $s = $num($c['safety'] ?? null);
                if ($s !== null) $minSafety = $minSafety === null ? $s : min($minSafety, $s);
            }
        }
        $i4 = isset($d['i4']) && is_array($d['i4']) ? $d['i4'] : null;
        $dfm = isset($d['dfm']) && is_array($d['dfm']) ? $d['dfm'] : null;
        $risks = isset($d['safety']['risks']) ? (array)$d['safety']['risks'] : null;
        return [
            'functions_open' => $req === null ? null : (float)count(array_diff($req, $closed)),
            'stages' => $num($d['metrics']['stages'] ?? null),
            'efficiency' => $num($d['metrics']['efficiency'] ?? null),
            'check_failed' => $failed,
            'min_safety' => $minSafety,
            'fea_safety' => $num($d['f2']['minSafetyFactor'] ?? null),
            'clash' => $i4 === null ? null : (float)($num($i4['clash'] ?? 0) ?? 0),
            'trapped' => $i4 === null ? null : (float)count((array)($i4['trapped_parts'] ?? [])),
            'no_access' => $i4 === null ? null : (float)count((array)($i4['no_access'] ?? [])),
            'unmachinable' => $dfm === null ? null : (float)($num($dfm['unmachinable'] ?? 0) ?? 0),
            'setups' => $dfm === null ? null : $num($dfm['setups'] ?? null),
            'nonstandard' => $dfm === null ? null : $num($dfm['nonstandard'] ?? null),
            'risks_open' => $risks === null ? null : (float)count(array_filter($risks, static fn($r) => is_array($r) && empty($r['closed']))),
            'load_fall' => isset($d['safety']['load_fall']) ? ((bool)$d['safety']['load_fall'] ? 1.0 : 0.0) : null,
        ];
    }

    /**
     * Раунд совета. → {candidate, verdict, roles: {role: {vote, findings, missing}}, vetoes: list, fixes: list}
     * vote: for | against | veto | absolute_veto | no_evidence. Правило без признака в досье — missing у роли.
     */
    public function review(array $dossier): array
    {
        $f = self::features($dossier);
        $roles = [];
        foreach (self::ROLES as $r) $roles[$r] = ['vote' => 'for', 'findings' => [], 'missing' => [], 'checked' => 0];
        $vetoes = []; $fixes = [];
        foreach ($this->rules() as $rule) {
            $role = $rule['role'];
            if (!isset($roles[$role])) continue;
            $x = $f[$rule['feature']] ?? null;
            if ($x === null) { if ($rule['force'] !== 'note') $roles[$role]['missing'][] = $rule['feature']; continue; }
            $roles[$role]['checked']++;
            $hit = match ($rule['op']) { '>' => $x > $rule['value'], '>=' => $x >= $rule['value'], '<' => $x < $rule['value'], '<=' => $x <= $rule['value'], '==' => $x == $rule['value'], default => false };
            if (!$hit) continue;
            $finding = ['code' => $rule['code'], 'feature' => $rule['feature'], 'value' => $x, 'limit' => $rule['value'], 'force' => $rule['force'], 'fix' => $rule['fix']];
            $roles[$role]['findings'][] = $finding;
            if ($rule['force'] === 'absolute') { $roles[$role]['vote'] = 'absolute_veto'; $vetoes[] = ['role' => $role] + $finding; }
            elseif ($rule['force'] === 'veto') { if ($roles[$role]['vote'] !== 'absolute_veto') $roles[$role]['vote'] = 'veto'; $vetoes[] = ['role' => $role] + $finding; }
            if ($rule['fix'] !== '' && $rule['force'] !== 'note') $fixes[$rule['fix']] = true;
        }
        // Роль, у которой ни одно обязательное правило не проверено, честно не голосует «за».
        foreach ($roles as $r => $v) if ($v['vote'] === 'for' && $v['checked'] === 0 && $v['missing'] !== []) $roles[$r]['vote'] = 'no_evidence';
        $votes = array_column($roles, 'vote');
        $verdict = in_array('absolute_veto', $votes, true) ? 'reject'
            : (in_array('veto', $votes, true) ? 'repair'
            : (in_array('no_evidence', $votes, true) ? 'insufficient'
            : (array_filter($roles, static fn($v) => $v['findings'] !== []) !== [] ? 'accept_notes' : 'accept')));
        foreach ($roles as $r => $v) { $roles[$r]['missing'] = array_values(array_unique($v['missing'])); unset($roles[$r]['checked']); }
        return ['format' => 'rita-council/1', 'candidate' => (string)($dossier['id'] ?? ''), 'verdict' => $verdict, 'roles' => $roles,
            'vetoes' => $vetoes, 'fixes' => array_keys($fixes)];
    }

    /** Совет по нескольким кандидатам: порядок — сперва лучший вердикт, затем меньше вето. */
    public function rank(array $dossiers): array
    {
        $order = ['accept' => 0, 'accept_notes' => 1, 'insufficient' => 2, 'repair' => 3, 'reject' => 4];
        $out = array_map(fn($d) => $this->review((array)$d), array_values($dossiers));
        usort($out, static fn($a, $b) => $order[$a['verdict']] <=> $order[$b['verdict']] ?: count($a['vetoes']) <=> count($b['vetoes']) ?: strcmp($a['candidate'], $b['candidate']));
        return $out;
    }
}
