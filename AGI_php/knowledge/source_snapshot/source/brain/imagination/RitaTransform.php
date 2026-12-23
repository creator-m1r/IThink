<?php
declare(strict_types=1);

/**
 * Трансформ (06-WORLD-GRAPH, раздел 11; Rita/docs/20-PHP-BRAIN.md, раздел 6.13): новое из старого — основа сохраняет
 * свою сущность и получает свойства донора. «Придумай стол с полкой», «Соедини стул и стремянку».
 *
 *   1. основа — первое понятие (задаёт сущность), донор — понятие после «с» или второе;
 *   2. перенос — то, что есть у донора и нет у основы: части (has_part), назначение (used_for), умения (can);
 *      донор без своих свойств — тоже часть: «стол с полкой» — полка становится частью стола;
 *   3. сохранение сущности основы: её существенные признаки остаются; перенос противоположного (opposite_of)
 *      отклоняется с причиной;
 *   4. сущность донора: если после переноса выполнены и его существенные признаки — получилось сочетание двух сущностей
 *      («и стул, и стремянка»), у нового понятия два рода;
 *   5. имя — «основа с донором» (творительный), сочетание — «основа-донор»;
 *   6. новое понятие — гипотеза в рабочей памяти (rita_wm idea:<n>), не в долговременной: проверить его расчётом,
 *      ядром САПР или человеком — следующий шаг (лаборатория, 21-AUTONOMY-LAB).
 */
final class RitaTransform
{
    public function __construct(private RitaWorld $world, private RitaTrace $trace) {}

    /**
     * → { ok, base, donor, parts, uses, can, both, kept, reason } — reason, если трансформ не принят.
     */
    public function run(string $base, string $donor): array
    {
        $r = ['ok' => false, 'base' => $base, 'donor' => $donor, 'parts' => [], 'uses' => [], 'can' => [], 'both' => false, 'kept' => null, 'reason' => null];
        if ($base === $donor) return ['reason' => 'same'] + $r;
        // Противоположное не соединяется: «дружба с враждой» — уже не дружба.
        foreach ($this->world->relations($base, 'opposite_of') as $o) if ($o['obj'] === $donor || $this->world->isa($donor, $o['obj'])) return ['reason' => 'opposite'] + $r;
        // У основы — всё, что есть (с наследованием); от донора переносится только его своё: стремянка даёт ступеньки и
        // подъём на высоту, а не общее «работать», которое у неё от рода «инструмент».
        $have = fn(string $c, string $rel) => array_column($this->world->relations($c, $rel), 'obj');
        $own = fn(string $c, string $rel) => array_column(array_filter($this->world->relations($c, $rel), fn($x) => $x['from'] === $c), 'obj');
        $parts = array_values(array_diff($own($donor, 'has_part'), $have($base, 'has_part')));
        $uses = array_values(array_diff($own($donor, 'used_for'), $have($base, 'used_for')));
        $can = array_values(array_diff($own($donor, 'can'), $have($base, 'can')));
        // Донор, у которого своих частей нет, сам становится частью основы («стол с полкой»).
        $selfPart = $parts === [];
        if ($parts === [] && $uses === [] && $can === []) return ['reason' => 'nothing'] + $r;
        // Сохранение сущности основы: её существенный признак — в копии основы, перенос его не убирает.
        $kept = null;
        foreach ($this->world->essence($base) as $e) if ($e['kind'] === 'essential') { $kept = (string)$e['note_ru']; break; }
        // Сущность донора выполнена: все его существенные части и назначения перенесены — сочетание двух сущностей.
        $both = false;
        $ess = array_values(array_filter($this->world->essence($donor), fn($e) => $e['kind'] === 'essential' && $e['concept'] === $donor && in_array($e['rel'], ['has_part', 'used_for'], true)));
        if ($ess !== []) {
            $both = true;
            foreach ($ess as $e) if (!in_array($e['obj'], array_merge($parts, $uses, $have($base, $e['rel'])), true)) $both = false;
        }
        $this->trace->step('mind', 'mind.transform@1', "{$base} + {$donor}: части " . count($parts) . ', назначения ' . count($uses) . ($both ? ', две сущности' : ''));
        return ['ok' => true, 'parts' => $parts, 'uses' => $uses, 'can' => $can, 'both' => $both, 'kept' => $kept, 'self_part' => $selfPart] + $r;
    }
}
