<?php
declare(strict_types=1);

/**
 * Живая самомодель (Rita/docs/82-CONSCIOUS-V2.md, D-429m; 35-CONSCIOUSNESS, раздел 3.1; закрывает L-184).
 *
 * Собирается из калибровки опыта, а не пишется рукой: где Рита решала с первого раза — сильно; где уходила в отказ
 * или её правила человек — слабо. Отвечает на вопросы о себе числами случаев и надёжности, а не готовой фразой:
 * слова берутся из rita_mind_say по коду, который возвращает этот класс.
 *
 * Навыки (карточка f8-3-4, D-473r): «умеешь ли ты рассчитать вал?» — ответ из реестра навыков rita_self_skill, но
 * «умею» говорится только тогда, когда порт навыка действительно есть в коде (RitaPorts::MAP); к навыку — опыт по его
 * классу задач из калибровки: сколько случаев и какая надёжность, или честное «опыта мало».
 */
final class RitaSelfModel
{
    public function __construct(private RitaMemory $mem, private $clock = null) {}

    /** Человеческое название класса задачи: данные rita_order self.task, иначе — код без приставки. */
    private function label(string $key): string
    {
        $code = preg_replace('/^(task|goal):/u', '', $key);
        $t = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'self.task' AND version = 1 AND key_name = ?", [$code]);
        return $t === null || $t === '' ? (string)$code : (string)$t;
    }

    /**
     * Сводка по опыту: сила, слабость и общий счёт. → {strong, weak, keys, cases, reliable, unknown}
     * strong/weak — {key_name, reliability, n} или null, если опыта нет.
     */
    public function summary(int $minCases = 1): array
    {
        $cal = new RitaSelfCalibration($this->mem, $this->clock);
        $rows = array_values(array_filter($cal->all(200), static fn(array $r) => $r['n'] >= max(1, $minCases)));
        if ($rows === []) return ['strong' => null, 'weak' => null, 'keys' => 0, 'cases' => 0, 'reliable' => 0];
        // Сила и слабость — не крайние случайные строки, а с достаточным опытом: от трёх случаев, иначе все.
        $enough = array_values(array_filter($rows, static fn(array $r) => $r['n'] >= 3));
        $pool = $enough !== [] ? $enough : $rows;
        $strong = $pool[0];
        $weak = $pool[count($pool) - 1];
        return ['strong' => ['key_name' => $strong['key_name'], 'reliability' => $strong['reliability'], 'n' => $strong['n']],
            'weak' => ['key_name' => $weak['key_name'], 'reliability' => $weak['reliability'], 'n' => $weak['n']],
            'keys' => count($rows), 'cases' => array_sum(array_column($rows, 'n')),
            'reliable' => count(array_filter($rows, static fn(array $r) => $r['reliability'] >= 0.85))];
    }

    /** Код речи для ответа о себе: свои сильные и слабые места или честное «опыта мало». */
    public function sayCode(int $minCases = 1): string
    {
        return $this->summary($minCases)['strong'] === null ? 'self.weak.none' : 'self.weak';
    }

    /** Подстановки для шаблона речи: ключи без служебной приставки, проценты целыми. */
    public function vars(int $minCases = 1): array
    {
        $s = $this->summary($minCases);
        $label = fn(?array $r) => $r === null ? '' : $this->label((string)$r['key_name']);
        $pct = static fn(?array $r) => $r === null ? '0' : (string)(int)round(100 * (float)$r['reliability']);
        return ['strong' => $label($s['strong']), 'strong_pct' => $pct($s['strong']), 'strong_n' => (string)($s['strong']['n'] ?? 0),
            'weak' => $label($s['weak']), 'weak_pct' => $pct($s['weak']), 'weak_n' => (string)($s['weak']['n'] ?? 0),
            'keys' => (string)$s['keys'], 'cases' => (string)$s['cases'], 'reliable' => (string)$s['reliable']];
    }

    /** Навыки из данных, у которых порт есть в коде. → list<{id, port, task, note, cue}> */
    public function skills(): array
    {
        $ports = self::ports();
        $out = [];
        try {
            foreach ($this->mem->rows('SELECT id, n, cue, port, task, note_ru FROM rita_self_skill ORDER BY n, id') as $r) {
                if (!isset($ports[(string)$r['port']])) continue;
                $out[] = ['id' => (string)$r['id'], 'port' => (string)$r['port'], 'task' => (string)$r['task'], 'note' => (string)$r['note_ru'], 'cue' => (string)$r['cue']];
            }
        } catch (Throwable) {}
        return $out;
    }

    /**
     * Навык, о котором спрашивают: все группы слов cue («;» — группы, «|» — варианты начальных форм) есть среди лемм.
     * → {id, port, task, note, n, reliability} или null — такого навыка нет (или его порта нет в коде).
     */
    public function skill(array $lemmas): ?array
    {
        $have = array_flip(array_map(static fn($l) => mb_strtolower((string)$l), $lemmas));
        foreach ($this->skills() as $sk) {
            $ok = true;
            foreach (explode(';', $sk['cue']) as $group) {
                $hit = false;
                foreach (explode('|', $group) as $w) if (isset($have[trim($w)])) { $hit = true; break; }
                if (!$hit) { $ok = false; break; }
            }
            if (!$ok) continue;
            $cal = null;
            foreach ((new RitaSelfCalibration($this->mem, $this->clock))->all(200) as $r) if ($r['key_name'] === 'task:' . $sk['task']) { $cal = $r; break; }
            return $sk + ['n' => (int)($cal['n'] ?? 0), 'reliability' => $cal === null ? null : (float)$cal['reliability']];
        }
        return null;
    }

    /** Имена портов, которые есть в коде (реестр RitaPorts). */
    private static function ports(): array
    {
        if (!class_exists('RitaPorts', false)) require_once dirname(__DIR__, 2) . '/ports/RitaPorts.php';
        return RitaPorts::MAP;
    }
}
