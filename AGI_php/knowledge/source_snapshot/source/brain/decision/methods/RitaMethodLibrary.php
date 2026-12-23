<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once dirname(__DIR__, 2) . '/knowledge/units/RitaQuantity.php';
require_once dirname(__DIR__, 2) . '/knowledge/rules/RitaExpression.php';

/**
 * Библиотека методов (Rita/ai-engineer/38 §3, f11-1-1, D-484m): метод — строка данных rita_method; здесь только порядок.
 *
 *   select(kind, path, text) — методы, у которых совпали вид плана, ветка области и цель (основы слов в просьбе), нет слов
 *     «не подходит», все входы нашлись среди величин текста (по размерности единицы, при нескольких одинаковых — по словам
 *     перед числом) и выполнено предусловие. Лучший — меньше цена (+ цена каждого допущения). Если полного нет —
 *     лучший частичный с тем, чего не хватает (вопрос человеку).
 *   run(choice) — расчёт формулы RitaExpression в основных единицах с допущениями по умолчанию, проверка диапазона,
 *     результат в единицах показа.
 */
final class RitaMethodLibrary
{
    private ?array $methods = null;
    private ?array $cfg = null;
    private RitaQuantity $q;

    public function __construct(private RitaMemory $mem)
    {
        $this->q = new RitaQuantity($mem);
    }

    /** Все методы библиотеки (кэш на жизнь объекта); таблицы нет — пусто. */
    public function methods(): array
    {
        if ($this->methods !== null) return $this->methods;
        try { $this->methods = $this->mem->rows("SELECT * FROM rita_method WHERE status <> 'retired' ORDER BY cost, id"); }
        catch (Throwable) { $this->methods = []; }
        return $this->methods;
    }

    /** Величины текста (общий сборщик RitaQuantity). */
    public function quantities(string $text): array { return $this->q->extract($text); }

    /**
     * Выбор метода. → {full: ?choice, partial: ?choice, considered: n}; choice = {method, vars, inputs, params, cost, need}.
     */
    public function select(string $kind, string $path, string $text): array
    {
        $low = mb_strtolower($text);
        $qs = $this->quantities($text);
        $full = null; $partial = null; $n = 0;
        foreach ($this->methods() as $m) {
            if (!self::listHas((string)$m['kinds'], $kind)) continue;
            if (!self::branchOk((string)$m['branch'], $path)) continue;
            if (!self::goalOk((string)$m['goal'], $low) || self::anyWord((string)$m['avoid'], $low)) continue;
            $n++;
            $c = $this->assign($m, $qs);
            if ($c['need'] === [] && $this->condOk((string)$m['cond'], $c['vars'])) {
                if ($full === null || $c['cost'] < $full['cost'] || ($c['cost'] === $full['cost'] && count($c['inputs']) > count($full['inputs']))) $full = $c;
            } elseif ($c['need'] !== [] && ($partial === null || count($c['inputs']) > count($partial['inputs']))) {
                $partial = $c;
            }
        }
        return ['full' => $full, 'partial' => $full === null ? $partial : null, 'considered' => $n];
    }

    /** Рассчитать выбранный метод. → {ok, value_si, value, unit, check_ok, check, error?}. */
    public function run(array $choice): array
    {
        $m = $choice['method'];
        $vars = $choice['vars'];
        foreach ($choice['params'] as $p) $vars[$p['sym']] = $p['value'];
        try { $v = RitaExpression::evaluate((string)$m['formula'], $vars); }
        catch (Throwable $e) { return ['ok' => false, 'error' => mb_substr($e->getMessage(), 0, 160)]; }
        $checkOk = true; $check = '';
        if (preg_match('/^range=([\d.eE+-]+)\.\.([\d.eE+-]+)$/', (string)$m['check_rule'], $r)) {
            $checkOk = $v >= (float)$r[1] && $v <= (float)$r[2];
            $check = $r[1] . '..' . $r[2];
        }
        $shown = $v * (float)$m['out_factor'];
        return ['ok' => true, 'value_si' => $v, 'value' => self::round($shown, (int)($this->cfg()['digits'] ?? 3)), 'unit' => (string)$m['out_unit'],
            'check_ok' => $checkOk, 'check' => $check];
    }

    /** Значащие цифры для показа: 34.41 → 34.4, 0.0123456 → 0.0123. */
    public static function round(float $v, int $digits = 3): float
    {
        if ($v == 0.0) return 0.0;
        $p = $digits - (int)floor(log10(abs($v))) - 1;
        return round($v, max(0, $p));
    }

    /** Назначить входам величины текста: по размерности, при нескольких — по слову-подсказке перед числом, иначе по порядку. */
    private function assign(array $m, array $qs): array
    {
        $used = []; $vars = []; $inputs = []; $need = [];
        $near = (int)($this->cfg()['near'] ?? 40);
        foreach (self::items((string)$m['inputs']) as $in) {
            [$sym, $unit, $words] = array_pad($in, 3, '');
            $ref = $unit === '' ? null : $this->q->unitOf($unit);
            $cands = [];
            foreach ($qs as $i => $x) {
                if (isset($used[$i])) continue;
                if ($ref === null ? $x['dim'] !== [] : !RitaQuantity::sameDim($x['dim'], $ref['dim'])) continue;
                $score = 0;
                foreach (array_filter(array_map('trim', explode(',', $words))) as $w) {
                    $tail = mb_substr((string)$x['before'], -$near);
                    if ($w !== '' && preg_match('/(?:^|[^\p{L}])' . preg_quote($w, '/') . '/u', $tail)) $score += 10 + mb_strrpos($tail, $w) / 10;
                }
                $cands[] = [$score, -$i, $i];
            }
            if ($cands === []) { $need[] = ['sym' => $sym, 'unit' => $unit, 'words' => $words]; continue; }
            rsort($cands);
            $i = $cands[0][2];
            $used[$i] = true;
            $vars[$sym] = (float)$qs[$i]['si'];
            $inputs[] = ['sym' => $sym, 'value' => $qs[$i]['value'], 'unit' => $qs[$i]['unit'], 'si' => $qs[$i]['si']];
        }
        $params = [];
        foreach (self::items((string)$m['params']) as $p) {
            [$sym, $val, $unit, $note] = array_pad($p, 4, '');
            $params[] = ['sym' => $sym, 'value' => (float)$val, 'unit' => $unit, 'note' => $note];
        }
        $cost = (int)$m['cost'] + count($params) * (int)($this->cfg()['assume_cost'] ?? 2);
        return ['method' => $m, 'vars' => $vars, 'inputs' => $inputs, 'params' => $params, 'cost' => $cost, 'need' => $need];
    }

    private function condOk(string $cond, array $vars): bool
    {
        $cond = trim($cond);
        if ($cond === '') return true;
        if (!preg_match('/^([A-Za-z_]\w*)\s*(>=|<=|>|<)\s*(.+)$/', $cond, $c)) return true;
        try {
            $a = RitaExpression::evaluate($c[1], $vars); $b = RitaExpression::evaluate($c[3], $vars);
        } catch (Throwable) { return false; }
        return match ($c[2]) { '>=' => $a >= $b, '<=' => $a <= $b, '>' => $a > $b, '<' => $a < $b };
    }

    /** «a=b=c|d=e=f» → [[a,b,c],[d,e,f]] (в последнем поле «=» допустим). */
    private static function items(string $s): array
    {
        $out = [];
        foreach (array_filter(array_map('trim', explode('|', $s))) as $it) $out[] = array_map('trim', explode('=', $it, 4));
        return $out;
    }

    private static function listHas(string $list, string $x): bool
    {
        $l = array_map('trim', explode('|', $list));
        return in_array('*', $l, true) || in_array($x, $l, true);
    }

    private static function branchOk(string $branch, string $path): bool
    {
        $b = trim($branch);
        return $b === '' || $b === '*' || $path === $b || str_starts_with($path . '/', $b . '/');
    }

    /** Цель: хотя бы одна группа, в которой все основы есть в тексте. */
    private static function goalOk(string $goal, string $low): bool
    {
        foreach (array_filter(array_map('trim', explode('|', $goal))) as $group) {
            $ok = true;
            foreach (array_filter(array_map('trim', explode('+', $group))) as $w) if (mb_strpos($low, $w) === false) { $ok = false; break; }
            if ($ok) return true;
        }
        return false;
    }

    private static function anyWord(string $list, string $low): bool
    {
        foreach (array_filter(array_map('trim', explode('|', $list))) as $w) if (mb_strpos($low, $w) !== false) return true;
        return false;
    }

    private function cfg(): array
    {
        if ($this->cfg === null) {
            $this->cfg = [];
            try { foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.method' AND version = 1") as $r) $this->cfg[(string)$r['key_name']] = (string)$r['dir']; }
            catch (Throwable) {}
        }
        return $this->cfg;
    }
}
