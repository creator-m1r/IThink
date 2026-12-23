<?php
declare(strict_types=1);

/**
 * Понимание слова по строению (Rita/docs/28-THINKING-ROLES.md, раздел 3): незнакомое или не связанное с картиной мира
 * слово разбирается по правилам словообразования — суффикс и основа из словаря:
 *
 *   «сверлильщик» = «сверли-» + «-льщик» → тот, кто сверлит (основа «сверлить» — глагол словаря);
 *   «точилка» → то, чем точат; «сверление» → действие «сверлить»; «водонепроницаемость» → свойство «быть водонепроницаемым».
 *
 * Правила — данные rita_wf_rule; основа обязана быть в словаре с нужной частью речи, иначе разбора нет (не выдумывать).
 * Итог — гипотеза: Рита говорит «судя по строению слова» и записывает понятие со статусом hypothesis.
 */
final class RitaDerive
{
    public function __construct(private RitaMemory $mem, private RitaWord $word) {}

    /** → {kind: agent|tool|process|property, base: лемма основы, suffix} или null */
    public function explain(string $lemma): ?array
    {
        $w = RitaWord::norm($lemma);
        foreach ($this->mem->rows('SELECT * FROM rita_wf_rule ORDER BY ord') as $r) {
            $suf = (string)$r['suffix'];
            if (!str_ends_with($w, $suf) || mb_strlen($w) - mb_strlen($suf) < 2) continue;
            $stem = mb_substr($w, 0, mb_strlen($w) - mb_strlen($suf));
            foreach (explode('|', (string)$r['base_ends']) as $end) {
                // Основа «сверли» + «ть» — «сверлить»; у «сварщик» — «свар» + «ить».
                $base = $stem . $end;
                foreach ($this->word->analyze($base) as $a) {
                    if ($a['lemma'] !== $base || $a['pos'] !== $r['base_pos']) continue;
                    return ['kind' => (string)$r['kind'], 'base' => $base, 'suffix' => $suf];
                }
            }
        }
        return null;
    }
}
