<?php
declare(strict_types=1);

/**
 * Слот класса мира — переменная, которую держит движок суперпозиции (Rita/docs/79-GENERATIVE-PROTOTYPING.md, раздел 4,
 * ступени 2–3; Rita/ai-engineer/14-IMPL-SYNTHESIS-AND-SUPERPOSITION.md, раздел 1). Класс PHP описывает только алгебру
 * слотов: предметных имён («стол», «ножка») здесь нет — они приходят строками картины мира.
 *
 * Ключ слота латиницей: rel:<связь>[:<значение|role:<сигнатура>>] для связи, param:<имя> для величины. Род значения
 * (rangeConcept) и единица (unit) берутся из карточки класса; required — слот нужен всем родителям суперпозиции;
 * singleValue — одно значение против набора (спор материалов решается долей родителя, а не объявлением).
 */
final class RitaSlotSpec
{
    public function __construct(
        public readonly string $key,
        public readonly string $kind,          // relation | measure
        public readonly string $rangeConcept,
        public readonly string $unit,
        public readonly bool $required,
        public readonly bool $singleValue,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'kind' => $this->kind,
            'range' => $this->rangeConcept,
            'unit' => $this->unit,
            'required' => $this->required,
            'single_value' => $this->singleValue,
        ];
    }
}
