<?php
declare(strict_types=1);

require_once __DIR__ . '/../../knowledge/rules/RitaExpression.php';

/** Серверный инженер Риты: род, пропорции, правила и исправления из общей SQL-базы. */
final class RitaEngineer
{
    /** Пределы расчёта балки по умолчанию; опубликованная версия может задать свои ограниченные значения. */
    public const DEFAULT_SAFETY_FACTOR = 2;
    public const DEFAULT_DEFLECTION_RATIO = 250;

    private array $products = [];
    private array $kinds = [];
    private array $tables;

    public function __construct(array $snapshot)
    {
        $this->tables = $snapshot['tables'];
        foreach ($this->tables['product'] ?? [] as $p) $this->products[$p['name']] = $p;
        foreach ($this->tables['product_kind'] ?? [] as $k) $this->kinds[$k['name']] = $k;
        foreach ($snapshot['products'] ?? [] as $learned) {
            $p = $learned['product'];
            if (isset($this->products[$p['name']])) continue;
            $this->products[$p['name']] = $p;
            $this->kinds[$p['name']] = $learned['kind'] ?? [];
        }
    }

    private static function bad(string $message): never { throw new MirProblem(422, 'VALIDATION_ERROR', $message); }
    private static function kv(?string $src): array
    {
        $out = [];
        foreach (explode(';', $src ?? '') as $part) {
            $pair = explode('=', $part, 2);
            if (count($pair) === 2) $out[trim($pair[0])] = trim($pair[1]);
        }
        return $out;
    }

    private function resolve(string $name, array $seen = []): ?array
    {
        if (!isset($this->products[$name])) return null;
        if (isset($seen[$name]) || count($seen) >= 32) self::bad('Цикл или слишком глубокий род изделия.');
        $seen[$name] = true; $p = $this->products[$name]; $kind = $this->kinds[$name] ?? [];
        $parent = !empty($kind['base']) ? $this->resolve($kind['base'], $seen) : null;
        if (!empty($kind['base']) && $parent === null) self::bad('Не найден род изделия: ' . $kind['base']);
        $defs = array_replace($parent['defaults'] ?? [], self::kv($p['defaults'] ?? ''));
        $meta = $parent['params'] ?? [];
        foreach ($this->tables['product_param'] ?? [] as $q) if ($q['product'] === $name) $meta[$q['param']] = $q;
        return ['name' => $name, 'title' => $p['title_ru'] ?? $name, 'help' => $p['help_ru'] ?? '', 'defaults' => $defs,
            'params' => $meta, 'chain' => [$name, ...($parent['chain'] ?? [])], 'family' => $kind['family'] ?? $parent['family'] ?? null];
    }

    /** Структурированный запрос: product — точное имя базы; params — числа в мм; improve — до четырёх проходов. */
    public function assess(array $in): array
    {
        if (!is_string($in['product'] ?? null) || mb_strlen($in['product']) > 100) self::bad('Нужно имя изделия product, до 100 знаков.');
        if (isset($in['improve']) && !is_bool($in['improve'])) self::bad('improve — логическое значение.');
        $name = trim($in['product']); $p = $this->resolve($name);
        if ($p === null) return ['status' => 'unknown-product', 'product' => $name, 'feasible' => null,
            'questions' => [['kind' => 'unknown_product', 'subject' => $name, 'ask' => 'Что это за изделие и на что из известных оно похоже?']]];
        $given = $in['params'] ?? [];
        if (!is_array($given) || count($given) > 100) self::bad('params — объект числовых параметров, до 100 полей.');
        foreach ($given as $k => $v) {
            if (!array_key_exists($k, $p['defaults']) && !isset($p['params'][$k])) self::bad('Неизвестный параметр: ' . $k);
            if ((!is_int($v) && !is_float($v)) || !is_finite((float)$v) || abs($v) > 1e9) self::bad('Параметр ' . $k . ' должен быть конечным числом, по модулю до 1e9.');
        }
        $fixed = []; $fixErrors = []; $over = $given; $ruled = [];
        $r = $this->once($p, $over, $ruled);
        $fixes = array_column($this->tables['rule_fix'] ?? [], 'sets', 'id');
        if ($in['improve'] ?? false) for ($round = 0; $round < 4; $round++) {
            $changed = false;
            foreach ($r['checks'] as $c) {
                if ($c['level'] === 'info' || !isset($fixes[$c['id']])) continue;
                foreach (self::kv($fixes[$c['id']]) as $k => $e) {
                    try { $v = self::r3(RitaExpression::evaluate($e, $r['params'])); }
                    catch (InvalidArgumentException $ex) { $fixErrors[$c['id']] = ['id' => $c['id'], 'reason' => $ex->getMessage()]; continue; }
                    if (isset($r['params'][$k]) && abs($v - $r['params'][$k]) < 1e-9) continue;
                    $fixed[] = ['id' => $c['id'], 'k' => $k, 'from' => $r['params'][$k] ?? null, 'to' => $v];
                    $over[$k] = $v; $ruled[$k] = $c['id']; $changed = true;
                }
            }
            if (!$changed) break;
            $r = $this->once($p, $over, $ruled);
        }
        $r['fixed'] = $fixed;
        $r['unverified'] = [...$r['unverified'], ...array_values($fixErrors)];
        // Это заключение по правилам, а не приёмка геометрии или расчёт всей сборки.
        $r['scope'] = 'product-rules';
        $r['status'] = $r['unverified'] ? 'unverified' : ($r['checks'] ? 'warnings' : 'checked');
        $r['feasible'] = null;
        $r['brief'] = [$p['title'] . ': ' . $p['help']];
        foreach ($r['checks'] as $c) $r['brief'][] = $c['msg'] . ($c['advice'] ? '. Совет: ' . $c['advice'] : '');
        foreach ($fixed as $f) $r['brief'][] = 'Исправлено по правилу ' . $f['id'] . ': ' . $f['k'] . ' ' . ($f['from'] ?? '—') . ' → ' . $f['to'];
        $r['graph'] = $this->graph($r);
        return $r;
    }

    private function once(array $p, array $given, array $ruled): array
    {
        $vars = []; $sources = []; $unverified = [];
        try {
            foreach ($p['defaults'] as $k => $e) {
                $explicit = array_key_exists($k, $given);
                $vars[$k] = $explicit ? $given[$k] : RitaExpression::evaluate($e, $vars);
                $sources[$k] = ['from' => isset($ruled[$k]) ? 'правило' : ($explicit ? 'запрос' : (is_numeric($e) ? 'по умолчанию' : 'расчёт')),
                    'expression' => $explicit ? null : $e, 'dependsOn' => $explicit ? [] : RitaExpression::names($e), 'rule' => $ruled[$k] ?? null];
            }
            foreach ($given as $k => $v) if (!array_key_exists($k, $vars)) { $vars[$k] = $v; $sources[$k] = ['from' => 'запрос', 'expression' => null, 'dependsOn' => [], 'rule' => null]; }
        } catch (InvalidArgumentException $e) { $unverified[] = ['id' => 'defaults', 'reason' => $e->getMessage()]; }
        $scopes = array_filter([...$p['chain'], $p['family']]); $checks = [];
        foreach ($this->tables['rule'] ?? [] as $rule) {
            if (!in_array($rule['scope'], $scopes, true)) continue;
            try {
                if (RitaExpression::evaluate($rule['cond'], $vars) > 0) $checks[] = ['id' => $rule['id'], 'level' => $rule['level'] ?? 'warn',
                    'msg' => self::fill($rule['msg_ru'], $vars), 'advice' => empty($rule['advice_ru']) ? null : self::fill($rule['advice_ru'], $vars),
                    'dependsOn' => RitaExpression::names($rule['cond'])];
            } catch (InvalidArgumentException $e) { $unverified[] = ['id' => $rule['id'], 'reason' => $e->getMessage()]; }
        }
        return ['product' => $p['name'], 'title' => $p['title'], 'chain' => $p['chain'], 'family' => $p['family'],
            'params' => $vars, 'sources' => $sources, 'checks' => $checks, 'unverified' => $unverified];
    }

    private static function r3(float $v): float { return floor($v * 1000 + 0.5) / 1000 + 0; }
    private static function fill(string $src, array $vars): string
    {
        return preg_replace_callback('/\{([^}]+)\}/', function ($m) use ($vars) {
            $v = RitaExpression::evaluate($m[1], $vars);
            return str_replace('.', ',', (string)(abs($v) >= 100 ? floor($v + 0.5) : floor($v * 10 + 0.5) / 10));
        }, $src);
    }

    private function graph(array $r): array
    {
        $nodes = [['id' => 'product', 'kind' => 'product', 'label' => $r['title']]]; $edges = [];
        foreach ($r['params'] as $k => $v) {
            $nodes[] = ['id' => 'param:' . $k, 'kind' => 'param', 'param' => $k, 'value' => $v, ...$r['sources'][$k]];
            $edges[] = ['from' => 'product', 'to' => 'param:' . $k, 'kind' => 'sets'];
            foreach ($r['sources'][$k]['dependsOn'] as $dep) if (array_key_exists($dep, $r['params'])) $edges[] = ['from' => 'param:' . $dep, 'to' => 'param:' . $k, 'kind' => 'derives'];
        }
        foreach ($r['checks'] as $c) {
            $nodes[] = ['id' => 'rule:' . $c['id'], 'kind' => 'rule', 'label' => $c['msg'], 'advice' => $c['advice'], 'level' => $c['level']];
            foreach ($c['dependsOn'] as $k) if (array_key_exists($k, $r['params'])) $edges[] = ['from' => 'param:' . $k, 'to' => 'rule:' . $c['id'], 'kind' => 'checks'];
        }
        foreach ($r['fixed'] as $i => $f) {
            $id = 'fix:' . $i;
            $nodes[] = ['id' => $id, 'kind' => 'fix', 'rule' => $f['id'], 'param' => $f['k'], 'from' => $f['from'], 'to' => $f['to']];
            $edges[] = ['from' => $id, 'to' => 'param:' . $f['k'], 'kind' => 'fixes'];
        }
        return ['nodes' => $nodes, 'edges' => $edges];
    }

    /** Аналитическая двухопорная балка с центральной силой: мм, Н, МПа. Материал задаётся явно. */
    public static function beam(array $in): array
    {
        $material = $in['material'] ?? null;
        if (!is_array($material) || !isset($material['E'], $material['yield'])) self::bad('Нужны material.E и material.yield в МПа.');
        $v = [];
        foreach (['spanMm' => null, 'widthMm' => null, 'heightMm' => null, 'loadN' => null, 'E' => $material['E'], 'yield' => $material['yield'],
            'safetyFactor' => self::DEFAULT_SAFETY_FACTOR, 'deflectionRatio' => self::DEFAULT_DEFLECTION_RATIO] as $k => $default) {
            $x = in_array($k, ['E', 'yield'], true) ? $default : ($in[$k] ?? $default);
            if ((!is_int($x) && !is_float($x)) || !is_finite((float)$x) || ($k === 'loadN' ? $x < 0 : $x <= 0) || $x > 1e12) self::bad('Неверное число: ' . $k);
            $v[$k] = (float)$x;
        }
        $L = $v['spanMm']; $b = $v['widthMm']; $h = $v['heightMm']; $P = $v['loadN'];
        $I = $b * $h ** 3 / 12;
        if ($I <= 0 || !is_finite($I)) self::bad('Вырожденное сечение балки.');
        $moment = $P * $L / 4; $stress = $moment * ($h / 2) / $I;
        $denom = 48 * $v['E'] * $I;
        if ($denom <= 0 || !is_finite($denom)) self::bad('Недопустимая жёсткость балки.');
        $deflection = $P * $L ** 3 / $denom; $allowStress = $v['yield'] / $v['safetyFactor']; $allowDeflection = $L / $v['deflectionRatio'];
        if ($allowStress <= 0 || $allowDeflection <= 0) self::bad('Вырожденные пределы расчёта.');
        $sr = $stress / $allowStress; $dr = $deflection / $allowDeflection;
        $out = ['spanMm' => $L, 'widthMm' => $b, 'heightMm' => $h, 'loadN' => $P, 'secondMomentMm4' => $I, 'maxMomentNmm' => $moment,
            'stressMPa' => $stress, 'allowableStressMPa' => $allowStress, 'safetyFactorActual' => $stress > 0 ? $v['yield'] / $stress : null,
            'deflectionMm' => $deflection, 'allowableDeflectionMm' => $allowDeflection, 'stressRatio' => $sr, 'deflectionRatio' => $dr];
        foreach ($out as $k => $x) if ($x !== null) {
            if (!is_finite($x) || !is_finite($x * 1000)) self::bad('Расчёт выходит за числовые пределы.');
            $out[$k] = self::r3($x);
        }
        return ['model' => 'simply-supported-centre-point-load', 'material' => is_string($material['label'] ?? null) ? mb_substr($material['label'], 0, 200) : 'material', ...$out,
            'status' => $sr <= 1 && $dr <= 1 ? 'pass' : 'fail', 'passesStress' => $sr <= 1, 'passesDeflection' => $dr <= 1, 'feasible' => $sr <= 1 && $dr <= 1,
            'assumptions' => ['прямоугольное сечение работает по всей ширине', 'шарнирное опирание с двух сторон', 'сила приложена в середине пролёта',
                'запас текучести ≥ ' . $v['safetyFactor'], 'прогиб ≤ L/' . $v['deflectionRatio']]];
    }
}
