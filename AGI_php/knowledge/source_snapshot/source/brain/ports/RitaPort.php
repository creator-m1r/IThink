<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/infra/RitaContract.php';

/**
 * Порт — физический файл-коннектор модуля (Rita/docs/40-MODULES.md): вход, выход и вызов модуля в одном месте. Другие
 * модули обращаются к модулю только через его порт. Внутри модуль меняется как угодно, пока порт держит вход и выход:
 *
 *   IN   — поля входа: имя → тип (string, int, bool, array, ?string …);
 *   OUT  — контракт выхода (Rita/contracts/<имя>.json);
 *   USES — порты, которые модуль зовёт сам (соседи по работе);
 *   FILES — файлы модуля: что загрузить, чтобы работать только над ним;
 *   AREA — область системы: порт — указатель навигации, от него видно, куда идти и что рядом.
 *
 * В строгом режиме (RITA_CONTRACTS=strict) вход и выход проверяются на каждом вызове; иначе порт — только вызов.
 */
abstract class RitaPort
{
    public const NAME = '';
    public const IN = [];
    public const OUT = '';
    public const USES = [];
    public const FILES = [];
    /** Пример входа: порт проверяет себя сам — пример → модуль → выход по контракту. */
    public const SAMPLE = [];
    public const ABOUT = '';
    /** Область системы, к которой ведёт порт: навигация для человека и ИИ. */
    public const AREA = '';

    public function __construct(protected RitaPorts $ctx) {}

    abstract protected function run(array $in): mixed;

    /** Вызов модуля через порт: вход → (проверка) → модуль → (проверка выхода по контракту) → выход. */
    public function call(array $in): mixed
    {
        if (RitaContract::strict()) {
            $bad = static::checkIn($in);
            if ($bad !== []) throw new InvalidArgumentException('Порт ' . static::NAME . ': ' . implode('; ', $bad));
        }
        return RitaContract::guard(static::OUT, $this->run($in));
    }

    /** Нарушения входа. */
    public static function checkIn(array $in): array
    {
        $bad = [];
        foreach (static::IN as $k => $type) {
            $nullable = str_starts_with($type, '?'); $t = ltrim($type, '?');
            if (!array_key_exists($k, $in)) { if (!$nullable) $bad[] = "нет входа {$k}"; continue; }
            $v = $in[$k];
            if ($v === null) { if (!$nullable) $bad[] = "{$k}: null"; continue; }
            $ok = match ($t) { 'string' => is_string($v), 'int' => is_int($v), 'bool' => is_bool($v), 'array' => is_array($v), default => true };
            if (!$ok) $bad[] = "{$k}: " . get_debug_type($v) . ", а нужно {$t}";
        }
        return $bad;
    }

    /** Самопроверка порта на своём примере: нарушения входа и выхода. → list<string> */
    public function selfCheck(): array
    {
        $bad = static::checkIn(static::SAMPLE);
        if ($bad !== []) return $bad;
        $out = $this->run(static::SAMPLE);
        if (static::OUT === '') return []; // no contract defined for this port
        return RitaContract::check(static::OUT, $out);
    }

    /** Паспорт порта: имя, вход, выход, соседи, файлы, назначение. */
    public static function passport(): array
    {
        return ['name' => static::NAME, 'area' => static::AREA, 'about' => static::ABOUT, 'in' => static::IN, 'out' => static::OUT, 'uses' => static::USES, 'files' => static::FILES, 'port' => static::class,
            'file' => 'Rita/brain/ports/' . substr(strrchr('\\' . static::class, '\\'), 1) . '.php', 'contract' => static::OUT !== '' ? 'Rita/contracts/' . static::OUT . '.json' : null];
    }
}
