<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/reasoning/RitaQuality.php';

/** Порт сравнения представленных отчётов; успешное сравнение не подтверждает их происхождение. */
final class QualityPort extends RitaPort
{
    public const NAME = 'quality';
    public const AREA = 'самопроверка';
    public const ABOUT = 'сравнение прогонов по случаям: регрессии, неполнота и несопоставимость';
    public const IN = ['baseline' => 'array', 'candidate' => 'array'];
    public const OUT = 'quality.comparison';
    public const FILES = ['Rita/brain/reasoning/RitaQuality.php', 'Rita/docs/35-CONSCIOUSNESS.md#2'];
    public const SAMPLE = [
        'baseline' => ['format' => 'rita-quality-run/1', 'suite' => ['id' => 'sample',
            'hash' => '1111111111111111111111111111111111111111111111111111111111111111',
            'evaluator_hash' => '2222222222222222222222222222222222222222222222222222222222222222', 'total' => 1],
            'environment' => ['runtime' => 'php', 'platform' => 'test', 'storage' => 'sqlite', 'budget' => 200],
            'artifact_hash' => 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', 'complete' => true,
            'cases' => [['id' => 'case', 'status' => 'fail']]],
        'candidate' => ['format' => 'rita-quality-run/1', 'suite' => ['id' => 'sample',
            'hash' => '1111111111111111111111111111111111111111111111111111111111111111',
            'evaluator_hash' => '2222222222222222222222222222222222222222222222222222222222222222', 'total' => 1],
            'environment' => ['runtime' => 'php', 'platform' => 'test', 'storage' => 'sqlite', 'budget' => 200],
            'artifact_hash' => 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb', 'complete' => true,
            'cases' => [['id' => 'case', 'status' => 'pass']]],
    ];

    public function prepare(array $report): array { return RitaQuality::normalize($report); }

    public function compareStored(array $baseline, array $candidate): array
    {
        return RitaContract::guard(self::OUT, RitaQuality::compare($baseline, $candidate));
    }

    protected function run(array $in): mixed
    {
        return $this->compareStored($this->prepare($in['baseline']), $this->prepare($in['candidate']));
    }
}
