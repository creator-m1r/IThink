<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/competences/engineering/synthesis/RitaFuncTree.php';
require_once dirname(__DIR__) . '/competences/engineering/synthesis/RitaPrincipleMatcher.php';
require_once dirname(__DIR__) . '/competences/engineering/synthesis/RitaArchSynth.php';
require_once dirname(__DIR__) . '/competences/engineering/synthesis/RitaModelSeed.php';

final class EngSynthPort extends RitaPort
{
    public const NAME = 'eng.synth';
    // Два вида входа: служебный {action, payload} и контракт документа 10 {spec, budget} — так порт зовёт главный инженер.
    public const IN = ['action' => '?string', 'payload' => '?array', 'spec' => '?array', 'budget' => '?int'];
    public const OUT = 'eng-synth';
    public const SAMPLE = ['action' => 'tree', 'payload' => ['functions' => ['fn:elec_to_rot', 'fn:scale_torque_speed']]];
    public const FILES = ['Rita/brain/competences/engineering/synthesis/RitaFuncTree.php', 'Rita/brain/competences/engineering/synthesis/RitaPrincipleMatcher.php', 'Rita/kb/99-eng-synthesis.sql',
        'Rita/brain/competences/engineering/synthesis/RitaArchSynth.php', 'Rita/brain/competences/engineering/synthesis/RitaPortGraph.php',
        'Rita/brain/competences/engineering/synthesis/RitaLayoutSeed.php', 'Rita/brain/competences/engineering/synthesis/RitaRcl2Emitter.php', 'Rita/kb/99-eng-portgraph.sql',
        'Rita/brain/competences/engineering/synthesis/RitaModelSeed.php'];

    protected function run(array $in): mixed
    {
        // Контракт документа 10: {spec, budget} → ансамбль кандидатов; носители берутся из spec (units/functions/synth).
        if (($in['action'] ?? null) === null) return (new RitaArchSynth($this->ctx->mem))->fromSpec((array)($in['spec'] ?? []), (int)($in['budget'] ?? 0));
        $payload = (array)($in['payload'] ?? []);
        return match (strtolower((string)$in['action'])) {
            'tree' => (new RitaFuncTree($this->ctx->mem))->build($payload),
            'principles' => ['schema' => 'rita-func-tree/1', 'nodes' => [], 'edges' => [], 'missing' => [], 'complete' => true, 'principles' => (new RitaPrincipleMatcher($this->ctx->mem))->match((string)($payload['func_id'] ?? ''), (array)($payload['limits'] ?? []))],
            // Ф5-L3: цепочка носителей → граф портов с переходниками → раскладка и рама (решатель) → программа RCL-2.
            'ports', 'synthesize' => (new RitaArchSynth($this->ctx->mem))->synthesize($payload),
            // Вертикальный срез (33 §10 п. 4): допущенная модель сущности раскладывается в задание синтеза.
            'from_model' => $this->fromModel($payload, (int)($in['budget'] ?? 0)),
            default => throw new InvalidArgumentException('eng.synth action'),
        };
    }

    /** Раскладка допущенной модели (RitaModelSeed) и синтез по ней; отказ раскладки — честное «не готово». */
    private function fromModel(array $payload, int $budget): array
    {
        $seed = (new RitaModelSeed($this->ctx->mem))->seed((array)($payload['model'] ?? []), (array)($payload['system'] ?? []));
        if (($seed['ok'] ?? false) !== true) {
            return ['schema' => 'rita-arch-cand-set/1', 'nodes' => [], 'edges' => [],
                'missing' => [(string)($seed['code'] ?? 'seed-failed')], 'complete' => false, 'ready' => false,
                'candidates' => [], 'seed' => $seed];
        }
        $out = (new RitaArchSynth($this->ctx->mem))->fromSpec((array)$seed['spec'], $budget);
        $out['seed'] = $seed;
        return $out;
    }
}
