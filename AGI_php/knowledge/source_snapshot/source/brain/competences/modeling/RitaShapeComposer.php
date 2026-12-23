<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once dirname(__DIR__, 2) . '/knowledge/rules/RitaExpression.php';

/**
 * Сборщик простых 3D-моделей (D-489m): предмет картины мира → набор тел по данным rita_shape_part/rita_shape_param.
 * Зачем: Рита проектирует предметы сама, а учитель улучшает её знания о предметах (данные), не трогая готовые модели.
 * Код только читает части и считает выражения; все размеры, части и цвета — данные Rita/kb/99-shape.sql.
 */
final class RitaShapeComposer
{
    public function __construct(private RitaMemory $mem) {}

    /** Знает ли Рита, из чего состоит предмет (есть ли у него части). */
    public function knows(string $concept): bool
    {
        return (int)$this->mem->value('SELECT COUNT(*) FROM rita_shape_part WHERE concept = ?', [$concept]) > 0;
    }

    /**
     * Понятие по русскому названию или английскому имени: среди одноимённых — то, у которого есть части,
     * иначе самое общее (короткий id). Зачем: человек называет предмет словом, Рита думает понятиями.
     */
    public function resolve(string $word): ?string
    {
        $w = mb_strtolower(trim($word));
        if (str_contains($w, ':')) return $w;
        $ids = array_column($this->mem->rows('SELECT id FROM rita_concept WHERE head = ?', [$w]), 'id');
        try { foreach ($this->mem->rows("SELECT concept FROM rita_connector WHERE layer = 'en' AND form = ?", [$w]) as $r) $ids[] = (string)$r['concept']; }
        catch (Throwable) {}
        if (!$ids) return null;
        foreach ($ids as $id) if ($this->knows($id)) return $id;
        usort($ids, static fn($a, $b) => strlen($a) <=> strlen($b));
        return $ids[0];
    }

    /** Модель предмета: части с центром, размерами, поворотом и цветом; null — частей нет (учить). */
    public function compose(string $concept, array $params = []): ?array
    {
        $rows = $this->mem->rows('SELECT * FROM rita_shape_part WHERE concept = ? ORDER BY n', [$concept]);
        if (!$rows) return null;
        $vars = ['pi' => M_PI];
        foreach ($this->mem->rows('SELECT param, value FROM rita_shape_param WHERE concept = ?', [$concept]) as $r) $vars[(string)$r['param']] = (float)$r['value'];
        foreach ($params as $k => $v) $vars[(string)$k] = (float)$v;
        $parts = [];
        foreach ($rows as $r) {
            $count = trim((string)$r['repeat_n']) === '' ? 1 : max(0, (int)round($this->calc((string)$r['repeat_n'], $vars)));
            for ($i = 0; $i < $count; $i++) {
                $v = $vars + ['i' => $i];
                $parts[] = ['part' => (string)$r['part'] . ($count > 1 ? '#' . ($i + 1) : ''), 'prim' => (string)$r['prim'],
                    'pos' => [$this->calc((string)$r['x'], $v), $this->calc((string)$r['y'], $v), $this->calc((string)$r['z'], $v)],
                    'size' => [$this->calc((string)$r['sx'], $v), $this->calc((string)$r['sy'], $v), $this->calc((string)$r['sz'], $v)],
                    'rot' => [$this->calc((string)$r['rx'], $v), $this->calc((string)$r['ry'], $v), $this->calc((string)$r['rz'], $v)],
                    'color' => (string)($r['color'] ?: '#bbbbbb'), 'note' => (string)($r['note_ru'] ?? '')];
            }
        }
        unset($vars['pi']);
        return ['object' => $concept, 'units' => 'm', 'params' => $vars, 'parts' => $parts];
    }

    /** Значение выражения части; пустое — ноль, ошибка выражения — ноль (мерило покажет часть нулевого размера). */
    private function calc(string $src, array $vars): float
    {
        $src = trim($src);
        if ($src === '') return 0.0;
        try { return round(RitaExpression::evaluate($src, $vars), 4); } catch (Throwable) { return 0.0; }
    }
}
