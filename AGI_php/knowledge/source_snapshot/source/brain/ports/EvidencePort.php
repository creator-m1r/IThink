<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/knowledge/weights/RitaEvidence.php';

/** Порт веса-доказательства: адрес строки памяти → вес, статус и события, которые его дали. */
final class EvidencePort extends RitaPort
{
    public const NAME = 'evidence';
    public const AREA = 'вес';
    public const ABOUT = 'вес-доказательство строк памяти: подтверждения и опровержения от источников, вес Лапласа с доверием, статус, вина по следу, журнал ошибок';
    public const IN = ['addr' => 'string'];
    public const SAMPLE = ['addr' => 'rita_relation:obj:table|is_a|obj:furniture'];
    public const OUT = 'evidence.weight';
    public const FILES = ['Rita/brain/knowledge/weights/RitaEvidence.php', 'Rita/kb/99-brain-evidence.sql', 'Rita/tools/evidence.php', 'Rita/tests/rita-evidence.test.mjs', 'Rita/docs/51-ENTITY-MODEL.md'];

    protected function run(array $in): mixed { return (new RitaEvidence($this->ctx->mem))->explain((string)$in['addr']); }
}
