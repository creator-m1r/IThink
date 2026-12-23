<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/competences/engineering/spec/RitaSpec.php';

/**
 * Порт разбора инженерного задания (Rita/ai-engineer/02, 10, 13): свободная речь человека → формальное ТЗ
 * rita-spec/1 (цель, величины в СИ, границы, среда) вместе с противоречиями, вопросами и объяснённым.
 * Назначение и область порта — строки контракта (данные), а не PHP.
 */
final class EngSpecPort extends RitaPort
{
    public const NAME = 'eng.spec';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['text' => 'string', 'session_spec' => '?array'];
    public const OUT = 'eng.spec';
    public const FILES = ['Rita/brain/competences/engineering/spec/RitaSpec.php', 'Rita/ai-engineer/02-TZ-UNDERSTANDING-AND-DIALOGUE.md', 'Rita/ai-engineer/13-IMPL-LANGUAGE-AND-SPEC-ENGINE.md'];
    public const SAMPLE = ['text' => ''];

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/eng.spec.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }

    /** Пример входа — строка данных port.sample; картина мира при проверке не меняется. */
    public function selfCheck(): array
    {
        $sample = (string)($this->ctx->mem->value("SELECT dir FROM rita_order WHERE tbl = 'port.sample' AND version = 1 AND key_name = 'eng.spec'") ?? '');
        $bad = static::checkIn(['text' => $sample]);
        if ($bad !== []) return $bad;
        return RitaContract::check(static::OUT, $this->run(['text' => $sample]));
    }

    protected function run(array $in): mixed
    {
        return (new RitaSpec($this->ctx->mem))->parse((string)$in['text'], $in['session_spec'] ?? null);
    }
}
