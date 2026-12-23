<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';
require_once __DIR__ . '/../solvers/RitaProfilePicker.php';
require_once __DIR__ . '/../solvers/RitaFrameSolver.php';
require_once __DIR__ . '/RitaRepairProofTrait.php';

/**
 * Ремонт отказов конструкции, уровень 1 (Rita/ai-engineer/07, §2; порт eng.repair, f7-1-1).
 *
 * Когда кандидат получает вердикт violated (прочность, прогиб, устойчивость, температура, размерная цепь),
 * модуль не перебирает параметры наугад. Он строит направленный граф влияния от нарушенного условия g_k(x) > 0
 * назад к управляемым переменным и узлам и решает рядную задачу уровня 1:
 *
 *   1. по каждому нарушенному условию считается логарифмическая чувствительность (эластичность)
 *      S_ki = (x_i / g_k) · ∂g_k/∂x_i. Для степенного закона g ~ x^p эластичность равна показателю p; показатели —
 *      данные таблицы `rita_repair_elasticity` (правило физики ремонтa), не строки кода;
 *   2. нужный относительный шаг переменной считается обратной задачей: r = util^(-1/p), util = have/limit;
 *   3. переменные сортируются по убыванию |S| / cost_penalty, а шаг проверяется по совместному конусу допустимых
 *      сдвигов: он не должен ухудшить уже зажатые (близкие к пределу) соседние ограничения (закрывает провал
 *      парных ходов, ai-engineer/07 §2, опыт E-69);
 *   4. из ряда сортамента выбирается следующий номер профиля (труба 60×60×4 → 80×80×4), больший диаметр вала
 *      или иной шаг по ряду — ближайший, который закрывает нарушение и не выходит из конуса.
 *
 * Уровень 2 (f7-1-2) включается, когда ряд уровня 1 исчерпан или упёрся в габаритное ограничение заказчика. Он меняет
 * носитель в слоте, не трогая схему:
 *
 *   1. смена марки материала по оси дефицитного свойства: отказу отвечает свойство материала (предел текучести при
 *      нехватке прочности, предел выносливости при усталости, твёрдость при износе, группа стойкости при коррозии),
 *      и берётся самая дешёвая марка, у которой это свойство выросло не меньше нормы. Правило физики «сталь на сталь
 *      не лечит прогиб» соблюдается само: отказу по прогибу отвечает модуль упругости, одинаковый у всех сталей,
 *      поэтому нужного выигрыша нет и смена марки честно отказывается (код `material.same_modulus`);
 *   2. смена типа стандартного узла в том же порту: шариковый радиальный подшипник не держит нагрузку в габарите —
 *      берётся конический роликовый или самоустанавливающийся того же посадочного диаметра (правила —
 *      `rita_repair_bearing`).
 *
 * Уровень 3 (f7-1-3) запускается, когда ни размеры, ни материал в текущей схеме не проходят. Он берёт вид отказа и
 * правило из таблицы инженерных приёмов `rita_repair_topology_move` (переосмысленные приёмы конструирования на графе
 * узлов) и делает один топологический ход:
 *
 *   add_strut        — прогиб: подкос из точки наибольшего прогиба к опоре под углом к оси, сцена рамы пересчитывается
 *                      `RitaFrameSolver` и ход принимается только по измеренному выигрышу прогиба;
 *   split_stage      — момент или передаточное число: одна ступень делится на две, чтобы каждая уложилась в предел;
 *   add_ribs         — перегрев: рёбра охлаждения вдоль корпуса добирают недостающую площадь теплоотдачи;
 *   offset_axis      — столкновение узлов: раздвижка вдоль свободной оси с пересчётом длины соединительного элемента;
 *   swap_socket_head — нет подхода ключом: винт с внутренним шестигранником того же диаметра берёт меньший ключ
 *                      (`rita_repair_socket_head`).
 *
 * Результат — исправленный кандидат (patched_candidate) с новым сечением/размером/маркой/типом узла и следом ходов.
 *
 * Уровень 4 (f7-1-4) запускается, когда ни ряд, ни материал, ни топология не дали решения. Это не перебор, а строгое
 * доказательство несовместности ТЗ: для каждого нарушенного предельного состояния берётся наилучший доступный ход
 * (самый большой профиль ряда в габарите, самый большой размер ряда, лучшая марка по оси дефицита, наименьший ключ
 * стандартного крепежа) и показывается, что даже он оставляет условие нарушенным. Из этого выводится граница
 * осуществимости — минимальное изменение входного требования, при котором решение появляется (поднять предел или
 * габарит). Доказательство строится только тогда, когда пространство решений действительно исчерпано: топологический
 * ход был приме́ним и не помог либо для этого вида отказа топологического хода нет вовсе. Русские слова и числа норм —
 * в SQL (`rita_repair_elasticity`, `rita_repair_material`, `rita_repair_bearing`, `rita_repair_topology_move`,
 * `rita_repair_socket_head`, `rita_eng_profile`, `rita_eng_material`, `rita_order`), здесь только порядок мышления.
 * Единицы — мм, Н, МПа.
 */
final class RitaDesignRepair
{
    use RitaRepairProofTrait;

    public const SCHEMA = 'rita-repair/1';
    /** Схема доказательства несовместности ТЗ (уровень 4, f7-1-4). */
    public const PROOF_SCHEMA = 'rita-repair-proof/1';
    /** Порядок предпочтения свойств профиля: сперва изгибный момент сопротивления, затем момент инерции, затем площадь. */
    private const PROFILE_ROLES = ['Wy', 'Iy', 'A'];
    private const DEFAULT_CONE_MARGIN = 0.02;
    private const DEFAULT_COST = 1.0;
    /** Роли подшипника для ряда: расчётная (грузоподъёмность) и посадочная (диаметр шейки). */
    private const BEARING_ROLE = 'C';
    private const BEARING_KINDS = ['bearing_ball' => 3.0, 'bearing_taper' => 10.0 / 3.0,
        'bearing_spherical' => 10.0 / 3.0, 'bearing_thrust' => 10.0 / 3.0];

    /** @var array<string,array{exponent:float,cost:float}>|null */
    private ?array $elasticity = null;
    private string $elasticityGen = '';
    /** @var array<string,array{property:string,gain:float}>|null правила смены марки по виду отказа */
    private ?array $materialRules = null;
    private string $materialRulesGen = '';
    /** @var array<string,int>|null ранги групп стойкости */
    private ?array $corrRanks = null;
    private string $corrRanksGen = '';
    /** @var array<string,list<string>>|null порядок видов подшипника по виду отказа */
    private ?array $bearingRules = null;
    private string $bearingRulesGen = '';
    /** @var array<string,list<array>>|null коэффициенты X, Y, e, X0, Y0 по видам подшипника */
    private ?array $bearingFactors = null;
    private string $bearingFactorsGen = '';
    /** @var array<string,array>|null топологические приёмы уровня 3 по виду отказа и его синонимам */
    private ?array $topology = null;
    private string $topologyGen = '';
    /** @var array<int,array{socket_key_mm:float,head_dia_mm:float,standard:string}>|null размеры ключа винта с внутренним шестигранником */
    private ?array $socketHeads = null;
    private string $socketHeadsGen = '';
    private bool $normsLoaded = false;
    private float $coneMargin = self::DEFAULT_CONE_MARGIN;

    public function __construct(private RitaMemory $mem) {}

    /**
     * Лестница ремонта (контракт eng.repair): сперва уровень 1 (ряд и конус), если он не справился — уровень 2
     * (смена марки материала и типа стандартного узла), затем уровень 3 (топологический приём). Если и он не помог,
     * уровень 4 пытается строго доказать несовместность ТЗ. Возвращает ответ победившего уровня; если все уровни не
     * справились и доказательства нет, остаётся честный level 0, а next_level указывает следующий шаг (4 —
     * доказательство несовместности ТЗ, 3 — уровень 3, если он ещё не был приме́ним, иначе 2).
     *
     * @param array $candidate rita-arch-cand/1 (или модель с design_vars/checks)
     * @param list<array> $violations проверки решателей (формат ai-engineer/15 §1) или тонкие отметки отказов
     * @param list<array> $history уже сделанные ходы (чтобы не повторять шаг)
     * @return array{schema:string,level:int,patched_candidate:?array,proof_infeasible:?array,next_level:?int,moves:list<array>,cone:array,notes:list<string>,elasticities:list<array>,refused:list<array>}
     */
    public function repair(array $candidate, array $violations, array $history = []): array
    {
        $level1 = $this->attemptLevel1($candidate, $violations, $history);
        if ((int)($level1['level'] ?? 0) >= 1) return $level1;

        $applicable = $this->level2Variables($candidate) !== [];
        if ($applicable) {
            $level2 = $this->attemptLevel2($candidate, $violations, $history);
            if ((int)($level2['level'] ?? 0) >= 2) return $level2;
            if (($level2['notes'] ?? []) !== []) {
                $level1['notes'] = array_values(array_unique(array_merge($level1['notes'], $level2['notes'])));
            }
            if (($level2['refused'] ?? []) !== []) $level1['refused'] = $level2['refused'];
        }

        $level3 = $this->level3Plan($candidate, $violations, $history);
        if ($level3['answer'] !== null) return $level3['answer'];
        if ($level3['notes'] !== []) {
            $level1['notes'] = array_values(array_unique(array_merge($level1['notes'], $level3['notes'])));
        }
        if ($level3['refused'] !== []) {
            $level1['refused'] = array_merge((array)($level1['refused'] ?? []), $level3['refused']);
        }
        $level1['next_level'] = $level3['applicable'] ? 4 : ($applicable ? 3 : 2);

        $proof = $this->attemptProof($candidate, $violations, $level1, (bool)$level3['applicable']);
        if ($proof !== null) return $proof;
        return $level1;
    }

    /** Уровень 1 (ряд и совместный конус) доступен и как отдельный вызов (лестница ремонта зовёт уровни по одному). */
    public function level1(array $candidate, array $violations, array $history = []): array
    {
        return $this->attemptLevel1($candidate, $violations, $history);
    }

    /** @return array уровень 1: рядный шаг по совместному конусу эластичностей */
    private function attemptLevel1(array $candidate, array $violations, array $history): array
    {
        $state = $this->prepare($candidate, $violations);
        $violated = array_values(array_filter($state['constraints'], static fn(array $c): bool => ($c['util'] ?? 0.0) > 1.0 || $c['passed'] === false));
        if ($violated === []) return $this->emptyAnswer(['no_violations'], $state['notes']);
        if ($state['variables'] === []) return $this->emptyAnswer(['no_variables'], $state['notes']);

        $best = null;
        $trace = [];
        $coneTrace = [];
        foreach ($state['variables'] as $var) {
            $plan = $this->plan($var, $state['constraints']);
            if ($plan === null) { $trace[] = $this->missTrace($var, 'not_governing'); continue; }
            if (!$plan['feasible']) { $trace[] = $this->missTrace($var, $plan['reason']); continue; }
            $step = $this->seriesStep($var, $plan);
            if ($step === null) { $trace[] = $this->missTrace($var, 'series_exhausted'); continue; }
            if ($this->isRepeat($var, $step, $history)) { $trace[] = $this->missTrace($var, 'repeat'); continue; }
            $score = $plan['strength'] / max($var['cost'], 1e-9);
            $coneTrace[$var['name']] = ['lower' => $plan['lower'], 'upper' => $plan['upper']];
            if ($best === null || $score > $best['score']) $best = ['score' => $score, 'var' => $var, 'plan' => $plan, 'step' => $step, 'trace' => $trace];
        }

        if ($best === null) return $this->emptyAnswer(['series_exhausted'], $state['notes'], $trace);
        return $this->apply($candidate, $best['var'], $best['plan'], $best['step'], array_merge($state['notes'], $best['trace']), $coneTrace);
    }

    // ── Подготовка: ограничения и переменные ─────────────────────────────────────────────────────────────────

    /**
     * Собрать ограничения и управляемые переменные. Если в кандидате есть design_vars — берутся они; иначе
     * кандидат считается рамным (layout.frame2d) и переменной становится профиль рамы из рядов сортамента.
     * @return array{constraints:list<array>,variables:list<array>,notes:list<string>}
     */
    private function prepare(array $candidate, array $violations): array
    {
        $constraints = $this->checksFrom($candidate, $violations);
        $variables = $this->normalizeVars($candidate['design_vars'] ?? null);
        $notes = [];
        if ($variables === []) {
            $frame = $this->frameVariable($candidate);
            if ($frame !== null) {
                $variables = [$frame['variable']];
                $constraints = $this->mergeConstraints($constraints, $frame['constraints']);
                if ($frame['constraints'] !== []) $notes[] = 'frame_constraints_derived';
            }
        }
        return ['constraints' => $constraints, 'variables' => $variables, 'notes' => $notes];
    }

    /** @return list<array> нормализованные ограничения из полных проверок кандидата и переданных нарушений */
    private function checksFrom(array $candidate, array $violations): array
    {
        $out = [];
        foreach ([...$this->checkList($candidate['checks'] ?? null), ...$this->checkList($violations)] as $c) {
            $n = $this->normalizeCheck($c);
            if ($n !== null) $out[] = $n;
        }
        return $out;
    }

    /** @return list<array> только полные проверки (есть kind и хотя бы have/limit); метаданные проверок пропускаются */
    private function checkList(mixed $raw): array
    {
        if (!is_array($raw)) return [];
        $out = [];
        foreach ($raw as $c) if (is_array($c) && isset($c['kind']) && (isset($c['have']) || isset($c['limit']))) $out[] = $c;
        return $out;
    }

    private function mergeConstraints(array $a, array $b): array
    {
        $seen = [];
        foreach ($a as $c) $seen[$c['kind'] . '|' . $c['target_ref']] = true;
        foreach ($b as $c) if (!isset($seen[$c['kind'] . '|' . $c['target_ref']])) $a[] = $c;
        return $a;
    }

    private function normalizeCheck(array $c): ?array
    {
        $have = $this->num($c['have'] ?? null);
        $limit = $this->num($c['limit'] ?? null);
        $util = null;
        if ($have !== null && $limit !== null && $limit > 0.0) $util = $have / $limit;
        elseif (is_numeric($c['safety_factor'] ?? null) && (float)$c['safety_factor'] > 0.0) $util = 1.0 / (float)$c['safety_factor'];
        $passed = array_key_exists('passed', $c) ? (bool)$c['passed'] : ($util === null ? null : $util <= 1.0);
        return ['kind' => strtolower((string)$c['kind']), 'target_ref' => (string)($c['target_ref'] ?? ''),
            'have' => $have, 'limit' => $limit, 'util' => $util, 'passed' => $passed,
            'governing_vars' => (array)($c['governing_vars'] ?? [])];
    }

    /** @return list<array> переменные из явного списка design_vars */
    private function normalizeVars(mixed $raw): array
    {
        if (!is_array($raw) || $raw === []) return [];
        $out = [];
        foreach ($raw as $v) {
            if (!is_array($v) || !isset($v['name'], $v['kind'])) continue;
            $kind = strtolower((string)$v['kind']);
            if ($kind === 'profile') {
                $geo = is_array($v['geometry'] ?? null) ? $v['geometry'] : null;
                if ($geo === null || !isset($geo['Iy']) || !isset($geo['Wy'])) continue;
                $roles = array_values(array_filter((array)($v['roles'] ?? self::PROFILE_ROLES), static fn($r): bool => isset($geo[$r])));
                if ($roles === []) continue;
                $out[] = ['name' => (string)$v['name'], 'kind' => 'profile', 'series_kind' => (string)($v['series_kind'] ?? 'tube_rect'),
                    'roles' => $roles, 'geometry' => $geo, 'bounds' => (array)($v['bounds'] ?? []),
                    'id' => (string)($geo['id'] ?? ($v['profile_id'] ?? '')), 'target_ref' => (string)($v['target_ref'] ?? ''),
                    'cost' => isset($v['cost_penalty']) ? (float)$v['cost_penalty'] : self::DEFAULT_COST];
            } elseif ($kind === 'number') {
                $value = $this->num($v['value'] ?? null);
                $series = array_values(array_filter(array_map(fn($x) => $this->num($x), (array)($v['series'] ?? [])), static fn($x): bool => $x !== null));
                if ($value === null || $value <= 0.0 || $series === []) continue;
                sort($series);
                $out[] = ['name' => (string)$v['name'], 'kind' => 'number', 'role' => (string)($v['role'] ?? 'd'),
                    'roles' => [(string)($v['role'] ?? 'd')], 'value' => $value, 'series' => $series,
                    'id' => '', 'geometry' => [], 'bounds' => [], 'target_ref' => (string)($v['target_ref'] ?? ''),
                    'cost' => isset($v['cost_penalty']) ? (float)$v['cost_penalty'] : self::DEFAULT_COST];
            }
        }
        return $out;
    }

    /**
     * Переменная рамы: текущий профиль кандидата (frame_profile) и ограничения, пересчитанные решателем рамы
     * по этому сечению. Профиль подставляется в стержни сцены явными числами (A, I, W), `auto_profile` снимается.
     * @return array{variable:array,constraints:list<array>}|null
     */
    private function frameVariable(array $candidate): ?array
    {
        $scene = $candidate['layout']['frame2d'] ?? null;
        if (!is_array($scene)) return null;
        $id = (string)($candidate['frame_profile'] ?? ($candidate['frame']['profile_id'] ?? ''));
        $geo = $id !== '' ? $this->profileGeometry($id) : null;
        if ($geo === null) $geo = $this->lightestProfile((string)($scene['auto_profile']['kind'] ?? 'tube_rect'), $scene['auto_profile'] ?? []);
        if ($geo === null) return null;

        $constraints = [];
        $answer = (new RitaFrameSolver($this->mem))->solve($this->withSection($scene, $geo));
        foreach ((array)($answer['checks'] ?? []) as $c) {
            $n = $this->normalizeCheck((array)$c);
            if ($n !== null) $constraints[] = $n;
        }
        $auto = (array)($scene['auto_profile'] ?? []);
        $variable = ['name' => 'frame_section', 'kind' => 'profile', 'series_kind' => (string)($auto['kind'] ?? 'tube_rect'),
            'roles' => self::PROFILE_ROLES, 'geometry' => $geo,
            'bounds' => array_intersect_key($auto, array_flip(['max_h', 'max_mass'])), 'id' => (string)($geo['id'] ?? ''),
            'target_ref' => 'frame', 'cost' => self::DEFAULT_COST];
        return ['variable' => $variable, 'constraints' => $constraints];
    }

    /** Копия сцены рамы с явным сечением в каждом стержне: A, Iy, W из профиля; требование auto_profile снято. */
    private function withSection(array $scene, array $geo): array
    {
        $elements = [];
        foreach (array_values($scene['elements'] ?? []) as $el) {
            if ((float)($el['A'] ?? 0.0) <= 0.0) $el['A'] = $geo['A'];
            if ((float)($el['I'] ?? 0.0) <= 0.0) $el['I'] = $geo['Iy'];
            if ((float)($el['W'] ?? 0.0) <= 0.0) $el['W'] = $geo['Wy'];
            $el['profile_id'] = $geo['id'];
            $elements[] = $el;
        }
        $scene['elements'] = $elements;
        unset($scene['auto_profile']);
        return $scene;
    }

    /** Нормализованная геометрия профиля по id или null. */
    private function profileGeometry(string $id): ?array
    {
        $row = $this->mem->row('SELECT * FROM rita_eng_profile WHERE id = ?', [$id]);
        if ($row === null) return null;
        $p = RitaProfilePicker::normalize($row);
        if ($p === null) return null;
        return ['id' => $p['id'], 'A' => $p['A'], 'Iy' => $p['Iy'], 'Wy' => $p['Wy'], 'mass' => $p['mass'], 'h' => $p['h']];
    }

    /** Самый лёгкий профиль ряда, проходящий требование (для рамного кандидата без записанного профиля). */
    private function lightestProfile(string $kind, array $need): ?array
    {
        $picked = (new RitaProfilePicker($this->mem))->pick(['kind' => $kind] + array_intersect_key($need, array_flip(['min_Wy', 'min_Iy', 'max_h', 'max_mass'])));
        if ($picked === null) return null;
        return ['id' => $picked['id'], 'A' => $picked['A'], 'Iy' => $picked['Iy'], 'Wy' => $picked['Wy'], 'mass' => $picked['mass'], 'h' => $picked['h']];
    }

    // ── Планирование хода: эластичности и совместный конус ───────────────────────────────────────────────────

    /**
     * Ход по переменной: для каждой её роли считается нижняя и верхняя граница относительного сдвига, след
     * нарушенных и зажатых ограничений. feasible — границы не противоречат друг другу и переменная закрывает
     * хотя бы одно нарушение.
     * @return array{feasible:bool,reason:string,strength:float,lower:?float,upper:?float,roles:array}|null
     */
    private function plan(array $var, array $constraints): ?array
    {
        $this->loadElasticity();
        $roles = [];
        $lower = null; $upper = null; $strength = 0.0; $governs = false; $reason = 'not_governing';
        foreach ($var['roles'] as $role) {
            $rl = null; $ru = null;
            foreach ($constraints as $c) {
                $row = $this->expo($c['kind'], $role);
                if ($row === null || $c['util'] === null || $c['util'] <= 0.0) continue;
                $util = (float)$c['util'];
                $p = $row['exponent'];
                if ($util > 1.0) {
                    $governs = true;
                    $strength = max($strength, abs($p) / max($row['cost'], 1e-9));
                    if ($p < 0.0) $rl = max($rl ?? 0.0, $util ** (-1.0 / $p));
                    else $ru = min($ru ?? INF, $util ** (-1.0 / $p));
                } else {
                    $bound = ((1.0 - $this->coneMargin) / $util) ** (1.0 / $p);
                    if ($p > 0.0) $ru = min($ru ?? INF, $bound);
                    else $rl = max($rl ?? 0.0, $bound);
                }
            }
            if ($rl !== null) $lower = max($lower ?? 0.0, $rl);
            if ($ru !== null) $upper = min($upper ?? INF, $ru);
            $roles[$role] = ['lower' => $rl, 'upper' => $ru];
        }
        if (!$governs) return ['feasible' => false, 'reason' => 'not_governing', 'strength' => 0.0, 'lower' => $lower, 'upper' => $upper, 'roles' => $roles];
        if ($lower !== null && $upper !== null && $lower > $upper + 1e-9) return ['feasible' => false, 'reason' => 'cone_conflict', 'strength' => $strength, 'lower' => $lower, 'upper' => $upper, 'roles' => $roles];
        return ['feasible' => true, 'reason' => 'ok', 'strength' => $strength, 'lower' => $lower, 'upper' => $upper, 'roles' => $roles];
    }

    /** Конический шаг по ряду: выбрать ближайший типоразмер, закрывающий нарушение и остающийся в конусе. */
    private function seriesStep(array $var, array $plan): ?array
    {
        if ($var['kind'] === 'profile') return $this->profileStep($var, $plan);
        return $this->numberStep($var, $plan);
    }

    private function profileStep(array $var, array $plan): ?array
    {
        $need = ['kind' => $var['series_kind']];
        $cap = [];
        foreach ($var['roles'] as $role) {
            $b = $plan['roles'][$role] ?? null;
            if ($b === null) continue;
            if ($b['lower'] !== null && $b['lower'] > 1.0) $need[$role === 'Wy' ? 'min_Wy' : ($role === 'Iy' ? 'min_Iy' : 'min_A')] = $var['geometry'][$role] * $b['lower'];
            if ($b['upper'] !== null && is_finite($b['upper'])) $cap[$role] = $var['geometry'][$role] * $b['upper'];
        }
        if (isset($var['bounds']['max_h'])) $need['max_h'] = (float)$var['bounds']['max_h'];
        if (isset($var['bounds']['max_mass'])) $need['max_mass'] = (float)$var['bounds']['max_mass'];
        if (!isset($need['min_Wy']) && !isset($need['min_Iy']) && !isset($need['min_A'])) return null;

        $currentMass = (float)($var['geometry']['mass'] ?? 0.0);
        foreach ((new RitaProfilePicker($this->mem))->filter($need) as $p) {
            if ($p['id'] === $var['id']) continue;
            if ($currentMass > 0.0 && $p['mass'] <= $currentMass) continue;
            if (isset($cap['Iy']) && $p['Iy'] > $cap['Iy'] + 1e-9) continue;
            if (isset($cap['Wy']) && $p['Wy'] > $cap['Wy'] + 1e-9) continue;
            return ['role' => $this->primaryRole($plan), 'from' => $var['id'], 'to' => $p['id'],
                'geometry' => ['id' => $p['id'], 'A' => $p['A'], 'Iy' => $p['Iy'], 'Wy' => $p['Wy'], 'mass' => $p['mass'], 'h' => $p['h']]];
        }
        return null;
    }

    private function numberStep(array $var, array $plan): ?array
    {
        $value = (float)$var['value'];
        $lo = ($plan['lower'] ?? 0.0) > 1.0 ? $value * $plan['lower'] : $value;
        $hi = ($plan['upper'] ?? INF) < 1.0 ? $value * $plan['upper'] : $value;
        if ($plan['lower'] !== null && $plan['lower'] > 1.0) {
            foreach ($var['series'] as $s) if ($s >= $lo - 1e-9 && $s <= ($plan['upper'] ?? INF) * $value + 1e-9 && $s > $value) return ['role' => $var['role'], 'from' => $value, 'to' => $s];
        } elseif ($plan['upper'] !== null && $plan['upper'] < 1.0) {
            for ($i = count($var['series']) - 1; $i >= 0; $i--) { $s = $var['series'][$i]; if ($s <= $hi + 1e-9 && $s >= $lo - 1e-9 && $s < $value) return ['role' => $var['role'], 'from' => $value, 'to' => $s]; }
        }
        return null;
    }

    private function primaryRole(array $plan): string
    {
        // Роль с наибольшей |эластичностью| (для профиля — та, что задала главное требование).
        $best = ''; $b = 0.0;
        foreach ($plan['roles'] as $role => $bnds) {
            foreach (['lower', 'upper'] as $k) if ($bnds[$k] !== null) { $m = abs(1.0 - (float)$bnds[$k]); if ($m > $b) { $b = $m; $best = (string)$role; } }
        }
        return $best;
    }

    // ── Применение хода ──────────────────────────────────────────────────────────────────────────────────────

    /** @return array исправленный кандидат и след хода */
    private function apply(array $candidate, array $var, array $plan, array $step, array $trace, array $coneTrace): array
    {
        $patch = $candidate;
        $patch['schema'] = (string)($candidate['schema'] ?? 'rita-arch-cand/1');
        $patch['id'] = (string)($candidate['id'] ?? 'cand') . ':r1';
        if ($var['kind'] === 'profile') {
            $id = (string)$step['to'];
            $patch = $this->patchFrame($patch, $var, $id);
            $patch = $this->patchDesignVars($patch, $var['name'], ['profile_id' => $id, 'geometry' => $step['geometry']]);
            $patch['frame_profile'] = $id;
        } else {
            $patch = $this->patchDesignVars($patch, $var['name'], ['value' => $step['to']]);
        }
        $move = ['variable' => $var['name'], 'role' => $step['role'], 'from' => $step['from'], 'to' => $step['to'],
            'required_factor' => $plan['lower'], 'cone' => ['lower' => $plan['lower'], 'upper' => $plan['upper']],
            'strength' => $plan['strength']];
        return ['schema' => self::SCHEMA, 'level' => 1, 'patched_candidate' => $patch, 'proof_infeasible' => null,
            'next_level' => null, 'moves' => [$move], 'cone' => $coneTrace, 'notes' => array_values(array_unique($trace)), 'elasticities' => $this->elasticityTrace($plan), 'refused' => []];
    }

    /** Обновить сцену рамы выбранным профилем и заново записать проверку solver.frame. */
    private function patchFrame(array $patch, array $var, string $id): array
    {
        $scene = $patch['layout']['frame2d'] ?? null;
        if (!is_array($scene) || $var['name'] !== 'frame_section') return $patch;
        $geo = $this->profileGeometry($id);
        if ($geo === null) return $patch;
        $patch['layout']['frame2d'] = $this->withSection($scene, $geo);
        foreach ((array)($patch['checks'] ?? []) as $k => $chk) {
            if (is_array($chk) && ($chk['port'] ?? '') === 'solver.frame') { $patch['checks'][$k]['scene'] = $patch['layout']['frame2d']; break; }
        }
        if (!isset($patch['checks']) || $patch['checks'] === []) $patch['checks'] = [['port' => 'solver.frame', 'kind' => 'frame', 'scene' => $patch['layout']['frame2d']]];
        return $patch;
    }

    private function patchDesignVars(array $patch, string $name, array $change): array
    {
        if (!is_array($patch['design_vars'] ?? null)) return $patch;
        foreach ($patch['design_vars'] as $k => $v) {
            if (!is_array($v) || (string)($v['name'] ?? '') !== $name) continue;
            if (isset($change['value'])) $patch['design_vars'][$k]['value'] = $change['value'];
            if (isset($change['profile_id'])) $patch['design_vars'][$k]['profile_id'] = $change['profile_id'];
            if (isset($change['geometry'])) $patch['design_vars'][$k]['geometry'] = $change['geometry'];
            if (isset($change['material_id'])) $patch['design_vars'][$k]['material_id'] = $change['material_id'];
            foreach (['bearing_kind', 'bearing_id', 'C', 'C0', 'D'] as $f) {
                if (isset($change[$f])) $patch['design_vars'][$k][$f] = $change[$f];
            }
        }
        return $patch;
    }

    // ── Данные: эластичности и нормы ─────────────────────────────────────────────────────────────────────────

    private function loadElasticity(): void
    {
        $gen = $this->mem->tableGen('rita_repair_elasticity');
        if (!$this->normsLoaded) {
            $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'repair.norm' AND version = 1 AND key_name = 'cone_margin'");
            if (is_numeric($v)) $this->coneMargin = max(0.0, min(0.5, (float)$v));
            $this->normsLoaded = true;
        }
        if ($this->elasticity !== null && $this->elasticityGen === $gen) return;
        $out = [];
        foreach ($this->mem->rows('SELECT failure_kind, var_role, exponent, cost_penalty FROM rita_repair_elasticity') as $r) {
            $out[strtolower((string)$r['failure_kind']) . '|' . strtolower((string)$r['var_role'])] =
                ['exponent' => (float)$r['exponent'], 'cost' => (float)($r['cost_penalty'] ?? self::DEFAULT_COST)];
        }
        $this->elasticity = $out;
        $this->elasticityGen = $gen;
    }

    private function expo(string $kind, string $role): ?array
    {
        return $this->elasticity[strtolower($kind) . '|' . strtolower($role)] ?? null;
    }

    private function elasticityTrace(array $plan): array
    {
        $out = [];
        foreach ($plan['roles'] as $role => $bnds) $out[] = ['role' => $role, 'lower' => $bnds['lower'], 'upper' => $bnds['upper']];
        return $out;
    }

    // ── Уровень 2: смена марки материала и типа стандартного узла ─────────────────────────────────────────────

    /** @return list<array> переменные уровня 2: смена марки (kind material) и типа подшипника (kind bearing) */
    private function level2Variables(array $candidate): array
    {
        $out = [];
        foreach ((array)($candidate['design_vars'] ?? []) as $v) {
            if (!is_array($v) || !isset($v['name'], $v['kind'])) continue;
            $kind = strtolower((string)$v['kind']);
            if ($kind === 'material') {
                $id = (string)($v['material_id'] ?? '');
                if ($id === '') continue;
                $out[] = ['name' => (string)$v['name'], 'kind' => 'material', 'material_id' => $id,
                    'roles' => (array)($v['roles'] ?? []), 'bounds' => (array)($v['bounds'] ?? []),
                    'target_ref' => (string)($v['target_ref'] ?? '')];
            } elseif ($kind === 'bearing') {
                $bore = $this->num($v['bore'] ?? null);
                $loads = is_array($v['loads'] ?? null) ? $v['loads'] : [];
                if ($bore === null || $bore <= 0.0) continue;
                if (($this->num($loads['rpm'] ?? null) ?? 0.0) <= 0.0) continue;
                if (($this->num($loads['hours'] ?? null) ?? 0.0) <= 0.0) continue;
                $out[] = ['name' => (string)$v['name'], 'kind' => 'bearing', 'bore' => $bore,
                    'bearing_kind' => (string)($v['bearing_kind'] ?? 'bearing_ball'),
                    'bearing_id' => (string)($v['bearing_id'] ?? ''), 'loads' => $loads,
                    'bounds' => (array)($v['bounds'] ?? []), 'target_ref' => (string)($v['target_ref'] ?? 'support_rot')];
            }
        }
        if ($out === []) {
            $mid = (string)($candidate['material_id'] ?? ($candidate['layout']['frame2d']['material_id'] ?? ''));
            if ($mid !== '') $out[] = ['name' => 'material', 'kind' => 'material', 'material_id' => $mid,
                'roles' => [], 'bounds' => [], 'target_ref' => ''];
        }
        return $out;
    }

    /** @return list<array> нарушенные ограничения (util > 1 или passed false) */
    private function governingConstraints(array $candidate, array $violations): array
    {
        $all = $this->checksFrom($candidate, $violations);
        return array_values(array_filter($all, static fn(array $c): bool => ($c['util'] ?? 0.0) > 1.0 || $c['passed'] === false));
    }

    /** @return array ответ уровня 2: ход по материалу или подшипнику, либо честный отказ с next_level 3 */
    private function attemptLevel2(array $candidate, array $violations, array $history): array
    {
        $vars = $this->level2Variables($candidate);
        if ($vars === []) return $this->emptyAnswer(['level2.no_variables'], []);
        $violated = $this->governingConstraints($candidate, $violations);
        if ($violated === []) return $this->emptyAnswer(['no_violations'], []);

        $notes = [];
        $refused = [];
        $best = null;
        foreach ($vars as $var) {
            $try = $var['kind'] === 'material'
                ? $this->materialMove($var, $violated, $history)
                : $this->bearingMove($var, $violated, $history);
            foreach ((array)($try['notes'] ?? []) as $n) $notes[] = (string)$n;
            foreach ((array)($try['refused'] ?? []) as $r) $refused[] = $r;
            if (($try['move'] ?? null) === null) continue;
            $score = (float)($try['score'] ?? 0.0);
            if ($best === null || $score > $best['score']) $best = ['score' => $score, 'var' => $var, 'move' => $try['move']];
        }
        if ($best === null) {
            return ['schema' => self::SCHEMA, 'level' => 0, 'patched_candidate' => null, 'proof_infeasible' => null,
                'next_level' => 3, 'moves' => [], 'cone' => [], 'notes' => array_values(array_unique($notes)),
                'elasticities' => [], 'refused' => $refused];
        }
        return $this->applyLevel2($candidate, $best['var'], $best['move'], array_values(array_unique($notes)), $refused);
    }

    /**
     * Ход по марке материала: по каждому нарушенному предельному состоянию берётся ось дефицитного свойства
     * (`rita_repair_material`), среди проверенных марок ищется самая дешёвая, у которой свойство выросло не меньше
     * нормы. Если нужное свойство недостижимо ни одной маркой (например модуль упругости для прогиба) — отказ с кодом
     * `material.same_modulus` и записью в refused (правило «сталь на сталь от прогиба»).
     * @return array{move:?array,notes:list<string>,refused:list<array>,score?:float}
     */
    private function materialMove(array $var, array $violated, array $history): array
    {
        $this->loadMaterialRules();
        $current = $this->materialRow((string)$var['material_id']);
        if ($current === null) return ['move' => null, 'notes' => ['material.unknown'], 'refused' => []];

        $reqs = [];
        foreach ($violated as $c) {
            $rule = $this->materialRules[$c['kind']] ?? null;
            if ($rule !== null) $reqs[] = $rule;
        }
        if ($reqs === []) return ['move' => null, 'notes' => ['material.not_governing'], 'refused' => []];

        $candidates = $this->mem->rows('SELECT * FROM rita_eng_material WHERE verified = 1 ORDER BY cost_rel ASC, id ASC');
        foreach ($candidates as $m) {
            if ((string)$m['id'] === (string)$current['id']) continue;
            $okAll = true; $gainMin = INF;
            foreach ($reqs as $r) {
                $g = $this->propertyGain($current, $m, (string)$r['property']);
                if ($g === null || $g < (float)$r['gain'] - 1e-9) { $okAll = false; break; }
                $gainMin = min($gainMin, $g);
            }
            if (!$okAll) continue;
            if ($this->isRepeat($var, ['to' => (string)$m['id']], $history)) return ['move' => null, 'notes' => ['material.repeat'], 'refused' => []];
            $move = ['variable' => $var['name'], 'change' => 'material', 'role' => 'material',
                'from' => (string)$current['id'], 'to' => (string)$m['id'],
                'name_from' => (string)($current['name_ru'] ?? ''), 'name_to' => (string)($m['name_ru'] ?? ''),
                'gain' => $gainMin, 'cost_rel' => (float)($m['cost_rel'] ?? 1.0)];
            return ['move' => $move, 'notes' => ['material.change'], 'refused' => [], 'score' => $gainMin];
        }

        $block = $this->blockingRequirement($current, $reqs, $candidates);
        $property = $block['property'] !== '' ? $block['property'] : (string)$reqs[0]['property'];
        $code = $block['code'] !== '' ? $block['code'] : ($property === 'E_pa' ? 'material.same_modulus' : 'material.no_grade');
        $refused = [['change' => 'material', 'property' => $property, 'current' => (string)$current['id'],
            'code' => $code, 'best' => $block['best'] ?? null, 'required_gain' => $block['gain'] ?? (float)$reqs[0]['gain'],
            'best_gain' => $block['best_gain'] ?? null, 'why' => $block['why'] ?? (string)($reqs[0]['why'] ?? '')]];
        return ['move' => null, 'notes' => ['material.refused', $code], 'refused' => $refused];
    }

    /**
     * Ход по типу подшипника: по нарушенному виду отказа берётся порядок видов (`rita_repair_bearing`), из справочника
     * `rita_eng_std_part` подбирается самый лёгкий типоразмер нужного вида при том же посадочном диаметре и в габарите,
     * чья динамическая грузоподъёмность достаточна на ресурс. Не нашлось — отказ с кодом `bearing.life`.
     * @return array{move:?array,notes:list<string>,refused:list<array>,score?:float}
     */
    private function bearingMove(array $var, array $violated, array $history): array
    {
        $this->loadBearingRules();
        $this->loadBearingFactors();
        $governing = [];
        foreach ($violated as $c) if (str_starts_with($c['kind'], 'bearing')) $governing[] = $c['kind'];
        if ($governing === []) return ['move' => null, 'notes' => ['bearing.not_governing'], 'refused' => []];

        $order = [];
        foreach ($governing as $k) {
            foreach ($this->bearingRules[$k] ?? ['bearing_taper', 'bearing_spherical', 'bearing_ball'] as $kind) {
                if (!in_array($kind, $order, true)) $order[] = $kind;
            }
        }

        $loads = $var['loads'];
        $fr = abs($this->num($loads['Fr'] ?? null) ?? 0.0);
        $fa = abs($this->num($loads['Fa'] ?? null) ?? 0.0);
        $rpm = (float)($this->num($loads['rpm'] ?? null) ?? 0.0);
        $hours = (float)($this->num($loads['hours'] ?? null) ?? 0.0);
        $maxD = $this->num($var['bounds']['max_D'] ?? null);
        $bore = (float)$var['bore'];
        $rows = $this->mem->rows('SELECT id, kind, designation, dims_json, mass_kg FROM rita_eng_std_part '
            . 'WHERE verified = 1 AND key_size_mm = ? ORDER BY mass_kg ASC, id ASC', [$bore]);

        $notes = []; $refused = [];
        foreach ($order as $kind) {
            if ($kind === (string)$var['bearing_kind']) continue;
            $found = null; $strong = null;
            foreach ($rows as $row) {
                if ((string)$row['kind'] !== $kind) continue;
                $dims = json_decode((string)$row['dims_json'], true);
                if (!is_array($dims)) continue;
                $c = (float)($dims['C'] ?? 0.0); $c0 = (float)($dims['C0'] ?? 0.0); $dOut = (float)($dims['D'] ?? 0.0);
                if ($c <= 0.0 || $c0 <= 0.0) continue;
                if ($maxD !== null && $dOut > $maxD + 1e-9) continue;
                $fac = $this->factorFor($kind, $c0 > 0.0 ? $fa / $c0 : 0.0);
                if ($fac === null) continue;
                $p = $this->equivalentLoad($fr, $fa, $fac);
                if ($p <= 0.0) continue;
                $exp = self::BEARING_KINDS[$kind] ?? 3.0;
                $cReq = $p * (60.0 * $rpm * $hours / 1.0e6) ** (1.0 / $exp);
                $cand = ['kind' => $kind, 'id' => (string)$row['id'], 'designation' => (string)$row['designation'],
                    'C' => $c, 'C0' => $c0, 'D' => $dOut, 'mass_kg' => (float)$row['mass_kg'],
                    'required_C' => $cReq, 'P' => $p];
                if ($strong === null || $c > $strong['C']) $strong = $cand;
                if ($c >= $cReq - 1e-9) { $found = $cand; break; }
            }
            if ($found !== null) {
                if ($this->isRepeat($var, ['to' => $kind], $history)) { $notes[] = 'bearing.repeat'; continue; }
                $move = ['variable' => $var['name'], 'change' => 'bearing', 'role' => 'bearing',
                    'from' => (string)$var['bearing_kind'], 'to' => $kind, 'bearing_id' => $found['id'],
                    'designation' => $found['designation'], 'C' => $found['C'], 'C0' => $found['C0'], 'D' => $found['D'],
                    'required_C' => $found['required_C'], 'Fr' => $fr, 'Fa' => $fa, 'rpm' => $rpm, 'hours' => $hours,
                    'P' => $found['P'], 'port' => $var['target_ref']];
                return ['move' => $move, 'notes' => ['bearing.change'], 'refused' => [],
                    'score' => $found['C'] / max($found['required_C'], 1e-9)];
            }
            if ($strong !== null) {
                $refused[] = ['change' => 'bearing', 'kind' => $kind, 'bearing_id' => $strong['id'],
                    'C' => $strong['C'], 'required_C' => $strong['required_C'], 'code' => 'bearing.life'];
            }
        }
        $notes[] = 'bearing.no_match';
        return ['move' => null, 'notes' => $notes, 'refused' => $refused];
    }

    /** @return array<string,mixed> исправленный кандидат уровня 2 и след хода */
    private function applyLevel2(array $candidate, array $var, array $move, array $notes, array $refused): array
    {
        $patch = $candidate;
        $patch['schema'] = (string)($candidate['schema'] ?? 'rita-arch-cand/1');
        $patch['id'] = (string)($candidate['id'] ?? 'cand') . ':r2';
        if ($var['kind'] === 'material') $patch = $this->patchMaterial($patch, $var, (string)$move['to']);
        else $patch = $this->patchBearing($patch, $var, $move);
        return ['schema' => self::SCHEMA, 'level' => 2, 'patched_candidate' => $patch, 'proof_infeasible' => null,
            'next_level' => null, 'moves' => [$move], 'cone' => [], 'notes' => $notes,
            'elasticities' => [], 'refused' => $refused];
    }

    /** Смена марки: правка переменной, кандидата и сцены рамы (предел, модуль, плотность), проверка сцены обновляется. */
    private function patchMaterial(array $patch, array $var, string $id): array
    {
        $m = $this->materialRow($id);
        if ($m === null) return $patch;
        $patch = $this->patchDesignVars($patch, $var['name'], ['material_id' => $id]);
        $patch['material_id'] = $id;
        $scene = $patch['layout']['frame2d'] ?? null;
        if (!is_array($scene)) return $patch;
        $yield = (float)$m['sigma_y_pa'] / 1.0e6;
        $eMod = (float)$m['E_pa'] / 1.0e6;
        $rho = (float)$m['rho'] / 1.0e9;
        $scene['material'] = is_array($scene['material'] ?? null) ? $scene['material'] : [];
        $scene['material']['yield'] = $yield;
        $scene['material']['E'] = $eMod;
        $scene['material']['rho'] = $rho;
        $scene['material_id'] = $id;
        $elements = [];
        foreach (array_values($scene['elements'] ?? []) as $el) {
            if (is_array($el)) { $el['E'] = $eMod; $el['rho'] = $rho; }
            $elements[] = $el;
        }
        $scene['elements'] = $elements;
        $patch['layout']['frame2d'] = $scene;
        foreach ((array)($patch['checks'] ?? []) as $k => $chk) {
            if (is_array($chk) && ($chk['port'] ?? '') === 'solver.frame') { $patch['checks'][$k]['scene'] = $scene; break; }
        }
        return $patch;
    }

    /** Смена типа подшипника: правка переменной кандидата выбранным типоразмером. */
    private function patchBearing(array $patch, array $var, array $move): array
    {
        return $this->patchDesignVars($patch, $var['name'], [
            'bearing_kind' => (string)$move['to'], 'bearing_id' => (string)($move['bearing_id'] ?? ''),
            'C' => (float)($move['C'] ?? 0.0), 'C0' => (float)($move['C0'] ?? 0.0), 'D' => (float)($move['D'] ?? 0.0)]);
    }

    // ── Данные уровня 2: правила смены марки и типа узла ──────────────────────────────────────────────────────

    private function materialRow(string $id): ?array
    {
        $row = $this->mem->row('SELECT * FROM rita_eng_material WHERE id = ?', [$id]);
        return is_array($row) ? $row : null;
    }

    /** Относительный выигрыш свойства при смене марки; для группы стойкости — разница рангов. */
    private function propertyGain(array $current, array $cand, string $prop): ?float
    {
        if ($prop === 'corr_group') {
            $this->loadCorrRanks();
            $rc = $this->corrRanks[(string)($cand['corr_group'] ?? '')] ?? null;
            $ro = $this->corrRanks[(string)($current['corr_group'] ?? '')] ?? null;
            if ($rc === null || $ro === null) return null;
            return (float)($rc - $ro);
        }
        $cur = $this->num($current[$prop] ?? null);
        $new = $this->num($cand[$prop] ?? null);
        if ($cur === null || $new === null || $cur <= 0.0) return null;
        return $new / $cur - 1.0;
    }

    /** Требование, которое не может закрыть ни одна марка (ось физического запрета). */
    private function blockingRequirement(array $current, array $reqs, array $candidates): array
    {
        $worst = ['property' => '', 'gain' => INF, 'code' => '', 'best' => null, 'best_gain' => null, 'why' => ''];
        foreach ($reqs as $r) {
            $maxGain = -INF; $bestId = null;
            foreach ($candidates as $m) {
                if ((string)$m['id'] === (string)$current['id']) continue;
                $g = $this->propertyGain($current, $m, (string)$r['property']);
                if ($g === null) continue;
                if ($g > $maxGain) { $maxGain = $g; $bestId = (string)$m['id']; }
            }
            if ($maxGain < (float)$r['gain'] - 1e-9 && $maxGain < (float)$worst['gain']) {
                $code = (string)$r['property'] === 'E_pa' ? 'material.same_modulus' : 'material.no_grade';
                $worst = ['property' => (string)$r['property'], 'gain' => (float)$r['gain'], 'code' => $code,
                    'best' => $bestId, 'best_gain' => $maxGain === -INF ? null : $maxGain, 'why' => (string)$r['why']];
            }
        }
        return $worst;
    }

    private function loadMaterialRules(): void
    {
        $gen = $this->mem->tableGen('rita_repair_material');
        if ($this->materialRules !== null && $this->materialRulesGen === $gen) return;
        $out = [];
        foreach ($this->mem->rows('SELECT failure_kind, property, min_gain, why_ru FROM rita_repair_material') as $r) {
            $out[strtolower((string)$r['failure_kind'])] = ['property' => (string)$r['property'],
                'gain' => (float)$r['min_gain'], 'why' => (string)$r['why_ru']];
        }
        $this->materialRules = $out;
        $this->materialRulesGen = $gen;
    }

    private function loadCorrRanks(): void
    {
        $gen = $this->mem->tableGen('rita_repair_corr');
        if ($this->corrRanks !== null && $this->corrRanksGen === $gen) return;
        $out = [];
        foreach ($this->mem->rows('SELECT corr_group, rank_n FROM rita_repair_corr') as $r) {
            $out[(string)$r['corr_group']] = (int)$r['rank_n'];
        }
        $this->corrRanks = $out;
        $this->corrRanksGen = $gen;
    }

    private function loadBearingRules(): void
    {
        $gen = $this->mem->tableGen('rita_repair_bearing');
        if ($this->bearingRules !== null && $this->bearingRulesGen === $gen) return;
        $out = [];
        foreach ($this->mem->rows('SELECT failure_kind, kind_order FROM rita_repair_bearing') as $r) {
            $out[strtolower((string)$r['failure_kind'])] = array_values(array_filter(
                array_map('trim', explode(',', (string)$r['kind_order'])), static fn($x): bool => $x !== ''));
        }
        $this->bearingRules = $out;
        $this->bearingRulesGen = $gen;
    }

    private function loadBearingFactors(): void
    {
        $gen = $this->mem->tableGen('rita_eng_bearing_factor');
        if ($this->bearingFactors !== null && $this->bearingFactorsGen === $gen) return;
        $out = [];
        foreach ($this->mem->rows('SELECT kind, fa_c0_max, e, x, y FROM rita_eng_bearing_factor ORDER BY kind, fa_c0_max') as $r) {
            $out[(string)$r['kind']][] = ['fa_c0_max' => (float)$r['fa_c0_max'], 'e' => (float)$r['e'],
                'x' => (float)$r['x'], 'y' => (float)$r['y']];
        }
        $this->bearingFactors = $out;
        $this->bearingFactorsGen = $gen;
    }

    /** Коэффициенты вида подшипника по отношению Fa/C0: первая строка с fa_c0_max >= ratio, иначе последняя. */
    private function factorFor(string $kind, float $ratio): ?array
    {
        $rows = $this->bearingFactors[$kind] ?? [];
        $last = null;
        foreach ($rows as $r) { $last = $r; if ((float)$r['fa_c0_max'] >= $ratio) return $r; }
        return $last;
    }

    /** Эквивалентная динамическая нагрузка P = X·Fr + Y·Fa при Fa/Fr > e, иначе P = Fr (чисто осевая — Y·Fa). */
    private function equivalentLoad(float $fr, float $fa, array $fac): float
    {
        $fr = abs($fr); $fa = abs($fa);
        if ($fa <= 0.0) return $fr;
        if ($fr <= 0.0) return (float)$fac['y'] * $fa;
        if ($fa / $fr > (float)$fac['e']) return (float)$fac['x'] * $fr + (float)$fac['y'] * $fa;
        return $fr;
    }

    // ── Уровень 3: топологические приёмы (подкос, ступени, рёбра, сдвиг, винт) ────────────────────────────────

    /** Уровень 3 доступен и отдельным вызовом (лестница ремонта зовёт уровни по одному). */
    public function level3(array $candidate, array $violations, array $history = []): array
    {
        $plan = $this->level3Plan($candidate, $violations, $history);
        if ($plan['answer'] !== null) return $plan['answer'];
        return $this->topologyEmpty($plan['notes'], $plan['refused'], $plan['applicable']);
    }

    /**
     * Топологический ремонт: нарушенный вид отказа → правило `rita_repair_topology_move` (или его синоним) → один ход
     * над схемой. Ходы сортируются по тяжести нарушения; первый применимый, который даёт исправленного кандидата,
     * побеждает. Если применимых нет — answer null, а applicable показывает, требовал ли отказ топологического хода.
     * @return array{answer:?array,notes:list<string>,refused:list<array>,applicable:bool}
     */
    private function level3Plan(array $candidate, array $violations, array $history): array
    {
        $this->loadTopologyMoves();
        $violated = $this->governingConstraints($candidate, $violations);
        if ($violated === []) return ['answer' => null, 'notes' => ['no_violations'], 'refused' => [], 'applicable' => false];
        usort($violated, static fn(array $a, array $b): int => (($b['util'] ?? 1.0) <=> ($a['util'] ?? 1.0)));

        $notes = [];
        $refused = [];
        $applicable = false;
        foreach ($violated as $c) {
            $row = $this->topologyRow((string)$c['kind']);
            if ($row === null) continue;
            $try = $this->applyTopology($candidate, $c, $row);
            if ($try['applicable']) $applicable = true;
            foreach ((array)$try['notes'] as $n) $notes[] = (string)$n;
            foreach ((array)$try['refused'] as $r) $refused[] = $r;
            $move = $try['move'] ?? null;
            if ($move === null) continue;
            $move['rule_id'] = (string)$row['id'];
            $move['guard'] = (string)$row['guard'];
            $try['move'] = $move;
            if ($this->isRepeat(['name' => (string)$move['variable']], ['to' => (string)$move['to']], $history)) {
                $notes[] = 'topology.repeat';
                continue;
            }
            return ['answer' => $this->applyLevel3($candidate, $try, array_values(array_unique($notes)), $refused),
                'notes' => $notes, 'refused' => $refused, 'applicable' => true];
        }
        return ['answer' => null, 'notes' => $notes, 'refused' => $refused, 'applicable' => $applicable];
    }

    /** @return array{move:?array,patch:array,notes:list<string>,refused:list<array>,applicable:bool} ход по правилу */
    private function applyTopology(array $candidate, array $c, array $row): array
    {
        return match ((string)$row['op_code']) {
            'add_strut' => $this->strutMove($candidate, $c, $row),
            'split_stage' => $this->splitStageMove($candidate, $c, $row),
            'add_ribs' => $this->ribsMove($candidate, $c, $row),
            'offset_axis' => $this->offsetMove($candidate, $c, $row),
            'swap_socket_head' => $this->socketMove($candidate, $c, $row),
            default => $this->topologyRefuse('topology.unknown_op'),
        };
    }

    /** @return array<string,mixed> исправленный кандидат уровня 3 и след топологического хода */
    private function applyLevel3(array $candidate, array $try, array $notes, array $refused): array
    {
        $patch = is_array($try['patch']) && $try['patch'] !== [] ? $try['patch'] : $candidate;
        $patch['schema'] = (string)($candidate['schema'] ?? 'rita-arch-cand/1');
        $patch['id'] = (string)($candidate['id'] ?? 'cand') . ':r3';
        return ['schema' => self::SCHEMA, 'level' => 3, 'patched_candidate' => $patch, 'proof_infeasible' => null,
            'next_level' => null, 'moves' => [$try['move']], 'cone' => [], 'notes' => $notes,
            'elasticities' => [], 'refused' => $refused];
    }

    private function topologyEmpty(array $notes, array $refused, bool $applicable): array
    {
        return ['schema' => self::SCHEMA, 'level' => 0, 'patched_candidate' => null, 'proof_infeasible' => null,
            'next_level' => $applicable ? 4 : 3, 'moves' => [], 'cone' => [],
            'notes' => array_values(array_unique($notes)), 'elasticities' => [], 'refused' => $refused];
    }

    /**
     * add_strut: подкос из узла наибольшего прогиба к опоре под углом к оси. Сцена рамы собирается с явным сечением,
     * решается RitaFrameSolver до и после хода, и ход принимается только по измеренному выигрышу прогиба.
     * @return array{move:?array,patch:array,notes:list<string>,refused:list<array>,applicable:bool}
     */
    private function strutMove(array $candidate, array $c, array $row): array
    {
        $params = $row['params'];
        $scene = $candidate['layout']['frame2d'] ?? null;
        if (!is_array($scene)) return $this->topologyRefuse('topology.no_frame');
        $geo = $this->sceneGeometry($candidate, $scene);
        if ($geo === null) return $this->topologyRefuse('topology.no_section');
        $solver = new RitaFrameSolver($this->mem);
        $resolved = $this->withSection($scene, $geo);
        $before = $solver->solve($resolved);
        if (($before['ok'] ?? false) !== true) return $this->topologyRefuse('topology.solve_failed');
        $base = (float)($before['max_deflection'] ?? 0.0);
        $anchor = $this->deflectionNode($before);
        if ($anchor === null || !isset($scene['nodes'][$anchor])) return $this->topologyRefuse('topology.no_anchor');
        $fix = $this->nodeFix($scene, $anchor);
        if (in_array('ux', $fix, true) && in_array('uy', $fix, true)) return $this->topologyRefuse('topology.anchor_fixed');

        $angle = (float)($params['angle_deg'] ?? 45.0);
        $angle = max((float)($params['min_angle_deg'] ?? 30.0), min((float)($params['max_angle_deg'] ?? 60.0), $angle));
        $span = $this->sceneSpan($scene);
        $height = $this->num($candidate['height_limit'] ?? ($scene['height_limit'] ?? null));
        $minHeight = (float)($params['min_height_mm'] ?? 50.0);
        if ($height === null || $height <= 0.0) {
            $height = max($minHeight, $span * (float)($params['height_span_ratio'] ?? 0.4));
        }
        [$ax, $ay] = $this->nodePoint($scene, $anchor);
        $dir = $this->strutDirection($scene, $ax);
        $dx = $height / max(tan(deg2rad($angle)), 1e-6);

        $nodes = array_values((array)$resolved['nodes']);
        $nodes[] = [$ax + $dir * $dx, $ay - $height];
        $newNode = count($nodes) - 1;
        $elements = array_values((array)$resolved['elements']);
        $elements[] = ['i' => $anchor, 'j' => $newNode, 'E' => $this->sceneModulus($scene),
            'A' => $geo['A'], 'I' => $geo['Iy'], 'W' => $geo['Wy']];
        $supports = array_values((array)$resolved['supports']);
        $supports[] = ['node' => $newNode, 'fix' => ['ux', 'uy']];
        $patched = $resolved;
        $patched['nodes'] = $nodes;
        $patched['elements'] = $elements;
        $patched['supports'] = $supports;

        $after = $solver->solve($patched);
        if (($after['ok'] ?? false) !== true) return $this->topologyRefuse('topology.solve_failed');
        $afterD = (float)($after['max_deflection'] ?? 0.0);
        $gain = $afterD > 1e-9 ? $base / $afterD : 1.0e6;
        $minGain = (float)($params['min_gain'] ?? 1.5);
        if ($gain < $minGain) {
            return ['move' => null, 'patch' => $candidate, 'notes' => ['topology.strut_weak'], 'applicable' => true,
                'refused' => [['op_code' => 'add_strut', 'failure_kind' => (string)$c['kind'], 'code' => 'strut.gain',
                    'gain' => $gain, 'required_gain' => $minGain]]];
        }
        $patch = $candidate;
        $patch['layout']['frame2d'] = $patched;
        $this->rebindFrameCheck($patch, $patched);
        $move = ['variable' => 'strut', 'op_code' => 'add_strut', 'failure_kind' => (string)$c['kind'],
            'to' => 'node:' . $newNode, 'anchor_node' => $anchor, 'node' => $newNode, 'angle_deg' => $angle,
            'height_mm' => $height, 'shift_mm' => $dir * $dx, 'gain' => $gain,
            'deflection_before_mm' => $base, 'deflection_after_mm' => $afterD, 'why' => (string)($row['why'] ?? '')];
        return ['move' => $move, 'patch' => $patch, 'notes' => ['topology.add_strut'], 'refused' => [], 'applicable' => true];
    }

    /**
     * split_stage: разделить одну ступень передачи на несколько, пока каждая не уложится в допускаемое отношение
     * (`max_stage_ratio` переменной или норма правила). Число ступеней округляется вверх по логарифму отношения.
     * @return array{move:?array,patch:array,notes:list<string>,refused:list<array>,applicable:bool}
     */
    private function splitStageMove(array $candidate, array $c, array $row): array
    {
        $params = $row['params'];
        foreach ((array)($candidate['design_vars'] ?? []) as $v) {
            if (!is_array($v) || strtolower((string)($v['kind'] ?? '')) !== 'stage') continue;
            $ratio = $this->num($v['ratio'] ?? null);
            if ($ratio === null || $ratio <= 1.0) continue;
            $maxRatio = $this->num($v['max_stage_ratio'] ?? null) ?? (float)($params['max_stage_ratio'] ?? 6.3);
            if ($maxRatio <= 1.0) continue;
            $stages = max((int)($params['min_stages'] ?? 2), (int)ceil(log($ratio) / log($maxRatio) - 1e-9));
            $current = (int)($this->num($v['stages'] ?? null) ?? 1);
            if ($ratio <= $maxRatio + 1e-9 || $stages <= $current) continue;
            $per = $ratio ** (1.0 / $stages);
            $patch = $candidate;
            $patch['design_vars'] = $this->setVarFields($patch['design_vars'] ?? [], (string)$v['name'],
                ['stages' => $stages, 'per_stage_ratio' => $per]);
            $move = ['variable' => (string)$v['name'], 'op_code' => 'split_stage', 'failure_kind' => (string)$c['kind'],
                'to' => $stages, 'from_stages' => $current, 'ratio' => $ratio, 'per_stage_ratio' => $per,
                'max_stage_ratio' => $maxRatio, 'why' => (string)($row['why'] ?? '')];
            return ['move' => $move, 'patch' => $patch, 'notes' => ['topology.split_stage'], 'refused' => [], 'applicable' => true];
        }
        return $this->topologyRefuse('topology.no_stage');
    }

    /**
     * add_ribs: перегрев корпуса — рёбра охлаждения добирают недостающую площадь теплоотдачи. Требуемая площадь
     * S = Q / (α·(T_доп − T_среды)), число рёбер — по площади одного ребра из правила, с пределом `max_ribs`.
     * @return array{move:?array,patch:array,notes:list<string>,refused:list<array>,applicable:bool}
     */
    private function ribsMove(array $candidate, array $c, array $row): array
    {
        $params = $row['params'];
        foreach ((array)($candidate['design_vars'] ?? []) as $v) {
            if (!is_array($v) || strtolower((string)($v['kind'] ?? '')) !== 'thermal') continue;
            $heat = $this->num($v['heat_w'] ?? null);
            $alpha = $this->num($v['u_w_m2k'] ?? null);
            $area = $this->num($v['area_m2'] ?? null);
            $ambient = $this->num($v['ambient_k'] ?? null);
            $limit = $this->num($v['limit_k'] ?? null);
            if ($heat === null || $alpha === null || $area === null || $ambient === null || $limit === null) continue;
            if ($alpha <= 0.0 || $area <= 0.0 || $limit <= $ambient) continue;
            $need = $heat / ($alpha * ($limit - $ambient));
            if ($area >= $need - 1e-9) continue;
            $perRib = (float)($params['rib_area_m2'] ?? 0.05);
            $maxRibs = (int)($params['max_ribs'] ?? 80);
            $count = $perRib > 0.0 ? (int)ceil(($need - $area) / $perRib) : 0;
            if ($count > $maxRibs) {
                return ['move' => null, 'patch' => $candidate, 'notes' => ['topology.ribs_limit'], 'applicable' => true,
                    'refused' => [['op_code' => 'add_ribs', 'failure_kind' => (string)$c['kind'], 'code' => 'ribs.area_limit',
                        'needed_ribs' => $count, 'max_ribs' => $maxRibs]]];
            }
            if ($count < 1) $count = 1;
            $newArea = $area + $count * $perRib;
            $current = (int)($this->num($v['ribs_count'] ?? null) ?? 0);
            $patch = $candidate;
            $patch['design_vars'] = $this->setVarFields($patch['design_vars'] ?? [], (string)$v['name'],
                ['ribs_count' => $current + $count, 'area_m2' => $newArea, 'temp_k' => $ambient + $heat / ($alpha * $newArea)]);
            $move = ['variable' => (string)$v['name'], 'op_code' => 'add_ribs', 'failure_kind' => (string)$c['kind'],
                'to' => $current + $count, 'ribs_added' => $count, 'added_area_m2' => $count * $perRib,
                'temp_before_k' => $ambient + $heat / ($alpha * $area),
                'temp_after_k' => $ambient + $heat / ($alpha * $newArea), 'limit_k' => $limit, 'why' => (string)($row['why'] ?? '')];
            return ['move' => $move, 'patch' => $patch, 'notes' => ['topology.add_ribs'], 'refused' => [], 'applicable' => true];
        }
        return $this->topologyRefuse('topology.no_thermal');
    }

    /**
     * offset_axis: столкновение узлов — сдвиг вдоль свободной оси на глубину внедрения плюс технологический зазор,
     * с пересчётом длины соединительного элемента (`connect_length_mm`), если он задан.
     * @return array{move:?array,patch:array,notes:list<string>,refused:list<array>,applicable:bool}
     */
    private function offsetMove(array $candidate, array $c, array $row): array
    {
        $params = $row['params'];
        $pen = $this->num($c['have'] ?? null);
        if ($pen === null) return $this->topologyRefuse('topology.no_clash');
        $clear = (float)($params['clearance_mm'] ?? 4.0);
        $shift = abs($pen) + max(0.0, $clear);
        if ($shift <= 1e-9) return $this->topologyRefuse('topology.no_clash');
        foreach ((array)($candidate['design_vars'] ?? []) as $v) {
            if (!is_array($v) || strtolower((string)($v['kind'] ?? '')) !== 'placement') continue;
            $pos = $this->num($v['pos_mm'] ?? null);
            if ($pos === null) continue;
            $fields = ['pos_mm' => $pos + $shift];
            $connect = $this->num($v['connect_length_mm'] ?? null);
            if ($connect !== null) $fields['connect_length_mm'] = $connect + $shift;
            $patch = $candidate;
            $patch['design_vars'] = $this->setVarFields($patch['design_vars'] ?? [], (string)$v['name'], $fields);
            $move = ['variable' => (string)$v['name'], 'op_code' => 'offset_axis', 'failure_kind' => (string)$c['kind'],
                'to' => $pos + $shift, 'from_mm' => $pos, 'shift_mm' => $shift, 'axis' => strtolower((string)($v['axis'] ?? 'x')),
                'clash_mm' => abs($pen), 'clearance_mm' => max(0.0, $clear), 'why' => (string)($row['why'] ?? '')];
            return ['move' => $move, 'patch' => $patch, 'notes' => ['topology.offset_axis'], 'refused' => [], 'applicable' => true];
        }
        return $this->topologyRefuse('topology.no_placement');
    }

    /**
     * swap_socket_head: болт с шестигранной головкой заменяется винтом с внутренним шестигранником того же диаметра
     * (`rita_repair_socket_head`); ход берётся, только если размер ключа винта укладывается в доступную зону.
     * @return array{move:?array,patch:array,notes:list<string>,refused:list<array>,applicable:bool}
     */
    private function socketMove(array $candidate, array $c, array $row): array
    {
        $available = $this->num($c['limit'] ?? null);
        foreach ((array)($candidate['design_vars'] ?? []) as $v) {
            if (!is_array($v) || strtolower((string)($v['kind'] ?? '')) !== 'fastener') continue;
            $thread = $this->num($v['thread_mm'] ?? null);
            if ($thread === null) continue;
            if (strtolower((string)($v['head'] ?? 'hex')) !== 'hex') continue;
            $socket = $this->socketKey($thread);
            if ($socket === null) return $this->topologyRefuse('topology.no_socket');
            $avail = $available ?? $this->num($v['available_mm'] ?? null);
            if ($avail === null) return $this->topologyRefuse('topology.no_clearance');
            if ($socket['socket_key_mm'] > $avail + 1e-9) {
                return ['move' => null, 'patch' => $candidate, 'notes' => ['topology.socket_blocked'], 'applicable' => true,
                    'refused' => [['op_code' => 'swap_socket_head', 'failure_kind' => (string)$c['kind'], 'code' => 'socket.still_blocked',
                        'socket_key_mm' => $socket['socket_key_mm'], 'available_mm' => $avail]]];
            }
            $patch = $candidate;
            $patch['design_vars'] = $this->setVarFields($patch['design_vars'] ?? [], (string)$v['name'],
                ['head' => 'socket', 'required_mm' => $socket['socket_key_mm'], 'socket_key_mm' => $socket['socket_key_mm'],
                    'head_dia_mm' => $socket['head_dia_mm'], 'standard' => $socket['standard']]);
            $move = ['variable' => (string)$v['name'], 'op_code' => 'swap_socket_head', 'failure_kind' => (string)$c['kind'],
                'to' => 'socket', 'from' => 'hex', 'thread_mm' => $thread, 'socket_key_mm' => $socket['socket_key_mm'],
                'head_dia_mm' => $socket['head_dia_mm'], 'required_before_mm' => $this->num($v['required_mm'] ?? null),
                'available_mm' => $avail, 'standard' => $socket['standard'], 'why' => (string)($row['why'] ?? '')];
            return ['move' => $move, 'patch' => $patch, 'notes' => ['topology.swap_socket_head'], 'refused' => [], 'applicable' => true];
        }
        return $this->topologyRefuse('topology.no_fastener');
    }

    /** @return array{move:null,patch:array,notes:list<string>,refused:list<array>,applicable:bool} честный отказ хода */
    private function topologyRefuse(string $note, bool $applicable = false): array
    {
        return ['move' => null, 'patch' => [], 'notes' => [$note], 'refused' => [], 'applicable' => $applicable];
    }

    // ── Данные уровня 3: приёмы на графе узлов и размеры ключа ────────────────────────────────────────────────

    private function loadTopologyMoves(): void
    {
        $gen = $this->mem->tableGen('rita_repair_topology_move');
        if ($this->topology !== null && $this->topologyGen === $gen) return;
        $out = [];
        foreach ($this->mem->rows('SELECT id, failure_kind, op_code, guard_cond, params_json, why_ru FROM rita_repair_topology_move') as $r) {
            $params = json_decode((string)$r['params_json'], true);
            if (!is_array($params)) $params = [];
            $row = ['id' => (string)$r['id'], 'op_code' => (string)$r['op_code'],
                'failure_kind' => strtolower((string)$r['failure_kind']), 'guard' => (string)$r['guard_cond'],
                'params' => $params, 'why' => (string)$r['why_ru']];
            $kind = $row['failure_kind'];
            if (!isset($out[$kind])) $out[$kind] = $row;
            foreach ((array)($params['aliases'] ?? []) as $alias) {
                $alias = strtolower((string)$alias);
                if ($alias !== '' && !isset($out[$alias])) $out[$alias] = $row;
            }
        }
        $this->topology = $out;
        $this->topologyGen = $gen;
    }

    private function topologyRow(string $kind): ?array
    {
        return $this->topology[strtolower($kind)] ?? null;
    }

    private function loadSocketHeads(): void
    {
        $gen = $this->mem->tableGen('rita_repair_socket_head');
        if ($this->socketHeads !== null && $this->socketHeadsGen === $gen) return;
        $out = [];
        foreach ($this->mem->rows('SELECT thread_mm, socket_key_mm, head_dia_mm, standard FROM rita_repair_socket_head') as $r) {
            $out[(int)$r['thread_mm']] = ['socket_key_mm' => (float)$r['socket_key_mm'],
                'head_dia_mm' => (float)$r['head_dia_mm'], 'standard' => (string)$r['standard']];
        }
        $this->socketHeads = $out;
        $this->socketHeadsGen = $gen;
    }

    /** @return array{socket_key_mm:float,head_dia_mm:float,standard:string}|null размер ключа по диаметру резьбы */
    private function socketKey(float $thread): ?array
    {
        $this->loadSocketHeads();
        return $this->socketHeads[(int)round($thread)] ?? null;
    }

    // ── Геометрия сцены рамы для топологического хода ─────────────────────────────────────────────────────────

    /** Сечение сцены: профиль кандидата, переменной или самый лёгкий по требованию auto_profile / стержня. */
    private function sceneGeometry(array $candidate, array $scene): ?array
    {
        $id = (string)($candidate['frame_profile'] ?? ($candidate['frame']['profile_id'] ?? ''));
        if ($id !== '') {
            $geo = $this->profileGeometry($id);
            if ($geo !== null) return $geo;
        }
        foreach ((array)($candidate['design_vars'] ?? []) as $v) {
            if (!is_array($v)) continue;
            $g = is_array($v['geometry'] ?? null) ? $v['geometry'] : null;
            if ($g !== null && isset($g['Iy'], $g['Wy'], $g['A'])) {
                return ['id' => (string)($g['id'] ?? ''), 'A' => (float)$g['A'], 'Iy' => (float)$g['Iy'],
                    'Wy' => (float)$g['Wy'], 'mass' => (float)($g['mass'] ?? 0.0), 'h' => (float)($g['h'] ?? 0.0)];
            }
        }
        if (is_array($scene['auto_profile'] ?? null)) {
            return $this->lightestProfile((string)($scene['auto_profile']['kind'] ?? 'tube_rect'), $scene['auto_profile']);
        }
        foreach ((array)($scene['elements'] ?? []) as $el) {
            if (is_array($el) && (float)($el['A'] ?? 0.0) > 0.0 && (float)($el['I'] ?? 0.0) > 0.0) {
                return ['id' => (string)($el['profile_id'] ?? ''), 'A' => (float)$el['A'], 'Iy' => (float)$el['I'],
                    'Wy' => (float)($el['W'] ?? 0.0), 'mass' => 0.0, 'h' => 0.0];
            }
        }
        return null;
    }

    /** Узел наибольшего перемещения (гипотенуза ux, uy) — точка приложения подкоса. */
    private function deflectionNode(array $answer): ?int
    {
        $best = null;
        $max = 1e-9;
        foreach ((array)($answer['displacements'] ?? []) as $node => $u) {
            if (!is_array($u)) continue;
            $m = hypot((float)($u[0] ?? 0.0), (float)($u[1] ?? 0.0));
            if ($m > $max) { $max = $m; $best = (int)$node; }
        }
        return $best;
    }

    /** @return list<string> закреплённые степени узла из supports */
    private function nodeFix(array $scene, int $node): array
    {
        $fix = [];
        foreach ((array)($scene['supports'] ?? []) as $s) {
            if (is_array($s) && (int)($s['node'] ?? -1) === $node) $fix = array_merge($fix, (array)($s['fix'] ?? []));
        }
        return array_values(array_unique(array_map('strval', $fix)));
    }

    /** @return array{0:float,1:float} координаты узла */
    private function nodePoint(array $scene, int $node): array
    {
        $n = (array)($scene['nodes'][$node] ?? [0.0, 0.0]);
        return [(float)($n[0] ?? 0.0), (float)($n[1] ?? 0.0)];
    }

    private function sceneSpan(array $scene): float
    {
        $xs = [];
        foreach ((array)($scene['nodes'] ?? []) as $n) if (is_array($n)) $xs[] = (float)($n[0] ?? 0.0);
        return $xs === [] ? 0.0 : max($xs) - min($xs);
    }

    /** Направление подкоса: в сторону ближайшей опоры, иначе вправо. */
    private function strutDirection(array $scene, float $ax): int
    {
        $best = null;
        $dist = INF;
        foreach ((array)($scene['supports'] ?? []) as $s) {
            if (!is_array($s)) continue;
            $sx = $this->nodePoint($scene, (int)($s['node'] ?? -1))[0];
            $d = abs($sx - $ax);
            if ($d > 1e-9 && $d < $dist) { $dist = $d; $best = $sx; }
        }
        if ($best === null) return 1;
        return $best >= $ax ? 1 : -1;
    }

    /** Модуль упругости сцены (МПа): первый стержень, иначе материал. */
    private function sceneModulus(array $scene): float
    {
        foreach ((array)($scene['elements'] ?? []) as $el) {
            $e = is_array($el) ? $this->num($el['E'] ?? null) : null;
            if ($e !== null && $e > 0.0) return $e;
        }
        $e = $this->num($scene['material']['E'] ?? null);
        return $e !== null && $e > 0.0 ? $e : 200000.0;
    }

    private function rebindFrameCheck(array &$patch, array $scene): void
    {
        foreach ((array)($patch['checks'] ?? []) as $k => $chk) {
            if (is_array($chk) && ($chk['port'] ?? '') === 'solver.frame') { $patch['checks'][$k]['scene'] = $scene; return; }
        }
    }

    /** Записать поля в переменную дизайна по имени. */
    private function setVarFields(array $vars, string $name, array $fields): array
    {
        foreach ($vars as $k => $v) {
            if (!is_array($v) || (string)($v['name'] ?? '') !== $name) continue;
            foreach ($fields as $f => $value) $vars[$k][$f] = $value;
        }
        return $vars;
    }

    // ── Служебное ────────────────────────────────────────────────────────────────────────────────────────────

    private function emptyAnswer(array $notes, array $extra, array $trace = []): array
    {
        return ['schema' => self::SCHEMA, 'level' => 0, 'patched_candidate' => null, 'proof_infeasible' => null,
            'next_level' => 2, 'moves' => [], 'cone' => [], 'notes' => array_values(array_unique(array_merge($notes, $extra, $trace))), 'elasticities' => [], 'refused' => []];
    }

    private function missTrace(array $var, string $reason): string
    {
        return $var['name'] . ':' . $reason;
    }

    private function isRepeat(array $var, array $step, array $history): bool
    {
        foreach ($history as $h) {
            if (!is_array($h)) continue;
            if ((string)($h['variable'] ?? '') === $var['name'] && (string)($h['to'] ?? '') === (string)$step['to']) return true;
        }
        return false;
    }

    private function num(mixed $v): ?float
    {
        if (is_bool($v) || $v === null || !is_numeric($v)) return null;
        $n = (float)$v;
        return is_finite($n) ? $n : null;
    }
}
