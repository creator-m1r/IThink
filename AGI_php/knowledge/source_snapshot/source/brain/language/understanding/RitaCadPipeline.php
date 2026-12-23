<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaNormalize.php';
require_once __DIR__ . '/RitaCadSense.php';
require_once dirname(__DIR__, 2) . '/competences/engineering/RitaCadOps.php';

/**
 * Цепочка САПР-понимания: нормализация ввода → смысл → план операций.
 *
 * Один вход — детерминированный выход на той же базе правил.
 * Контракт: rita-cad-pipeline/1
 */
final class RitaCadPipeline
{
    private RitaNormalize $norm;
    private RitaCadSense $sense;
    private RitaCadOps $ops;

    public function __construct(RitaMemory $mem, RitaWord $lex)
    {
        $this->norm = new RitaNormalize($mem, $lex);
        $this->sense = new RitaCadSense($mem);
        $this->ops = new RitaCadOps();
    }

    /**
     * @return array{
     *   schema: string,
     *   raw: string,
     *   fixed: string,
     *   normalize: array,
     *   sense: array,
     *   plan: array,
     *   brief: string
     * }
     */
    public function run(string $text): array
    {
        $n = $this->norm->text($text);
        $fixed = (string)($n['fixed'] ?? $text);
        $s = $this->sense->sense($fixed);
        $p = $this->ops->plan($s);
        $brief = $this->ops->brief($p);

        // Если были правки — упомянуть в сводке.
        if (!empty($n['changed']) && !empty($n['fixed_from'])) {
            $kinds = [];
            foreach ($n['fixed_from'] as $f) {
                $kinds[(string)($f['kind'] ?? '')] = true;
            }
            $brief = 'Нормализовала (' . implode(', ', array_keys($kinds)) . '). ' . $brief;
        }

        return [
            'schema'    => 'rita-cad-pipeline/1',
            'raw'       => $text,
            'fixed'     => $fixed,
            'normalize' => $n,
            'sense'     => $s,
            'plan'      => $p,
            'brief'     => $brief,
        ];
    }
}
