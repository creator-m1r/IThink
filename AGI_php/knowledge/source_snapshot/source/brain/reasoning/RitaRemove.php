<?php
declare(strict_types=1);

/**
 * «Что будет, если убрать…?» (Rita/docs/25-MIND.md, раздел 4.10) — система как элементы и связи: что случится с целым,
 * если убрать один элемент. Рассуждение по сущности, без готовых ответов:
 *
 *   1. часть ли это целого (has_part, с наследованием и по роду: ножка — опора);
 *   2. держится ли на ней сущность: существенные признаки целого вида has_part, которым эта часть отвечает, — если да,
 *      целое перестаёт быть собой;
 *   3. чем станет остаток: среди родственников по роду — понятие, чьи существенные части все есть в остатке, а сама
 *      убранная часть ему не нужна (стул без спинки — табурет: «сиденье без спинки»);
 *   4. если сущность цела — что пропадёт: назначения, которые давала только эта часть (машина без колёс не двигается),
 *      и где оборвётся цепь работы, если часть — звено механизма (без цепи велосипед не едет: цепь передаёт движение).
 */
final class RitaRemove
{
    public function __construct(private RitaWorld $world, private RitaTrace $trace, private ?RitaMechanism $mechanism = null) {}

    /**
     * → { part_of: bool, broken: bool, broken_note: ?string, to: ?string, to_note: ?string, remain: list<string>, lost: list<string> }
     */
    public function run(string $whole, string $part): array
    {
        $parts = array_column($this->world->relations($whole, 'has_part', true), 'obj');
        // Сначала точное или более частное совпадение (ножка — вид опоры), и лишь потом родовое (колесо — вид детали).
        $hit = null;
        foreach ($parts as $p) if ($p === $part || $this->world->isa($p, $part)) { $hit = $p; break; }
        if ($hit === null) foreach ($parts as $p) if ($this->world->isa($part, $p)) { $hit = $part; break; }
        $r = ['part_of' => $hit !== null, 'broken' => false, 'broken_note' => null, 'to' => null, 'to_note' => null, 'remain' => [], 'lost' => [], 'breaks' => null, 'part_note' => null];
        if ($hit === null) return $r;
        $remain = array_values(array_filter($parts, fn($p) => $p !== $hit));
        $r['remain'] = $remain;
        // Сущность: существенный признак целого — часть, которой отвечает убранная.
        foreach ($this->essentials($whole) as $e) {
            if ($e['rel'] !== 'has_part') continue;
            if ($this->world->isa($hit, (string)$e['obj']) || $hit === $e['obj']) { $r['broken'] = true; $r['broken_note'] = (string)$e['note_ru']; break; }
        }
        if ($r['broken']) {
            // Чем станет остаток: родственник по роду, чьи существенные части есть в остатке и которому убранное не нужно.
            $g = $this->world->genus($whole);
            $cands = $g === null ? [] : array_merge($this->world->siblings($whole, 50), [$g]);
            foreach ($cands as $c) {
                $need = array_filter($this->essentials($c), fn($e) => $e['rel'] === 'has_part');
                if ($need === []) continue;
                $ok = true;
                foreach ($need as $e) {
                    $has = array_filter($remain, fn($p) => $p === $e['obj'] || $this->world->isa($p, (string)$e['obj']));
                    if ($has === [] || $this->world->isa($hit, (string)$e['obj'])) { $ok = false; break; }
                }
                if (!$ok) continue;
                if (array_filter(array_column($this->world->relations($c, 'has_part'), 'obj'), fn($p) => $p === $hit || $this->world->isa($hit, $p)) !== []) continue;
                $r['to'] = $c;
                foreach ($this->essentials($c) as $e) { $r['to_note'] = (string)$e['note_ru']; break; }
                break;
            }
        } else {
            // Что пропадёт: назначения убранной части, которых не даёт ни одна оставшаяся.
            $others = [];
            foreach ($remain as $p) foreach ($this->world->relations($p, 'used_for') as $u) $others[] = $u['obj'];
            foreach ($this->world->relations($hit, 'used_for') as $u) if (!in_array($u['obj'], $others, true)) $r['lost'][] = $u['obj'];
            // Звено механизма: без него действие не дойдёт дальше — последнее событие цепи (не самой части) не случится.
            $chain = $this->mechanism?->run($whole) ?? [];
            $at = null;
            foreach ($chain as $k => $e) if ($this->world->subjOf($e) === $hit) { $at = $k; break; }
            if ($at !== null) {
                for ($k = count($chain) - 1; $k > $at; $k--) if ($this->world->subjOf($chain[$k]) !== $hit) { $r['breaks'] = $chain[$k]; break; }
                foreach ($this->world->essence($hit) as $e) if ($e['kind'] === 'essential' && $e['concept'] === $hit) { $r['part_note'] = (string)$e['note_ru']; break; }
            }
        }
        $this->trace->step('mind', 'mind.remove@1', "{$whole} без {$hit}: " . ($r['broken'] ? 'сущность нарушена' . ($r['to'] ? " → {$r['to']}" : '') : 'сущность цела, пропадает: ' . implode(', ', $r['lost'])));
        return $r;
    }

    /** Существенные признаки понятия — только свои. */
    private function essentials(string $c): array
    {
        return array_values(array_filter($this->world->essence($c), fn($e) => $e['kind'] === 'essential' && $e['concept'] === $c));
    }
}
