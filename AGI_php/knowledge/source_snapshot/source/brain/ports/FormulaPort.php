<?php
declare(strict_types=1);

/** Порт коннекторов представлений: речь на любом языке → формула (символьная и графическая). */
final class FormulaPort extends RitaPort
{
    public const NAME = 'formula';
    public const AREA = 'коннекторы представлений';
    public const ABOUT = 'коннекторы представлений: сущность ↔ слово ru, en, символ, знак; речь → формула';
    public const IN = ['text' => 'string'];
    public const SAMPLE = ['text' => 'x в квадрате минус 9 равно нулю'];
    public const OUT = 'connect.formula';
    public const FILES = ['Rita/brain/language/understanding/RitaConnect.php', 'Rita/kb/99-brain-comprehend.sql#rita_connector'];

    protected function run(array $in): mixed { return (new RitaConnect($this->ctx->mem))->formula((string)$in['text']); }
}
