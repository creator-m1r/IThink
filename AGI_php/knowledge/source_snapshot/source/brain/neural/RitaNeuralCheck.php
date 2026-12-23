<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';
require_once __DIR__ . '/../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../knowledge/weights/RitaGuess.php';
require_once __DIR__ . '/../language/understanding/RitaIntentCode.php';

/**
 * Проверка гипотезы символьным ядром по назначению (Rita/docs/61-HANDOFF-D295.md, раздел 8, пункт 4). Гипотеза, которую
 * ядро не может проверить, отвергается: слой — советчик, не источник истины.
 *
 *   intent — у каркаса намерения есть обязательные оси кода реплики (RitaIntentCode::match);
 *   typo   — исправленное слово есть в словаре и отличается не больше чем на две правки;
 *   role   — роль допускается предлогом и падежом (rita_case_role);
 *   fact   — связь не запрещена законами rita_rel_law (подтверждённая законом — «confirmed»);
 *   phrase — обратный разбор: понятия в тексте модели есть среди понятий фактов ответа (своим разбором, не на слово).
 *
 * → ['ok' => bool, 'why' => string]
 */
final class RitaNeuralCheck
{
    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaWorld $world) {}

    public function check(string $purpose, array $request, string $value): array
    {
        return match ($purpose) {
            'intent' => $this->intent($request, $value),
            'typo' => $this->typo($request, $value),
            'role' => $this->role($request, $value),
            'fact' => $this->fact($request, $value),
            'phrase' => $this->phrase($request, $value),
            default => ['ok' => false, 'why' => "назначение {$purpose} ядро не проверяет"],
        };
    }

    private function intent(array $r, string $v): array
    {
        $ok = in_array($v, array_column((new RitaIntentCode($this->mem, $this->world, $this->word))->match((string)($r['domain'] ?? ''), (array)($r['code'] ?? [])), 'intent'), true);
        return ['ok' => $ok, 'why' => $ok ? 'каркас намерения подходит к коду реплики' : 'у каркаса нет обязательных осей в коде реплики'];
    }

    private function typo(array $r, string $v): array
    {
        $from = mb_strtolower((string)($r['word'] ?? ''));
        $v = mb_strtolower($v);
        if ($this->word->analyze($v) === []) return ['ok' => false, 'why' => "слова «{$v}» нет в словаре"];
        $d = levenshtein(...array_map(fn($s) => mb_convert_encoding($s, 'UCS-2BE'), [$from, $v])) / 2;
        return ['ok' => $d <= 2, 'why' => $d <= 2 ? "словарное слово в {$d} правках" : "слишком далеко от «{$from}»: {$d} правок"];
    }

    private function role(array $r, string $v): array
    {
        $ok = (bool)$this->mem->value('SELECT 1 FROM rita_case_role WHERE prep = ? AND gram = ? AND role = ?', [(string)($r['prep'] ?? ''), (string)($r['gram'] ?? ''), $v]);
        return ['ok' => $ok, 'why' => $ok ? 'предлог и падеж допускают роль' : 'предлог и падеж такой роли не дают'];
    }

    private function fact(array $r, string $v): array
    {
        $law = RitaGuess::lawsOf($this->mem, (string)($r['subj'] ?? ''), (string)($r['rel'] ?? ''), $v);
        if ($law['refuted'] !== []) return ['ok' => false, 'why' => 'запрещено законом ' . implode(', ', $law['refuted'])];
        return ['ok' => true, 'why' => $law['confirmed'] !== [] ? 'подтверждено законом ' . implode(', ', $law['confirmed']) : 'законы не запрещают'];
    }

    /**
     * Формулировка ответа (свободная речь при однозначном решении, D-306r): модель предлагает, как сказать; ядро
     * проверяет, что сказано то же самое — обратным разбором своим кодом:
     *   1. понятий сверх ответа нет (allowed — понятия черновика Риты и её утверждений);
     *   2. сказано главное: каждое понятие из must (тема и значения утверждений);
     *   3. числа те же, что в черновике;
     *   4. слабое основание (status hypothesis | assumed | unknown) — с маркером предположения (данные decision.hedge).
     */
    private function phrase(array $r, string $v): array
    {
        $ic = new RitaIntentCode($this->mem, $this->world, $this->word);
        $direct = function (string $text) use ($ic): array {
            $code = $ic->encode($text); $out = [];
            foreach ($code['obj'] as $i => $x) if (str_starts_with((string)$x, 'word:') && isset($code['obj'][$i + 1]) && str_starts_with((string)$code['obj'][$i + 1], 'obj:')) $out[] = (string)$code['obj'][$i + 1];
            return array_values(array_unique($out));
        };
        // Оговорки («как правило», «может быть») — служебные обороты, а не понятия: вычищаются перед разбором.
        $marks = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'decision.hedge' AND version = 1"), 'key_name');
        usort($marks, fn($a, $b) => mb_strlen((string)$b) <=> mb_strlen((string)$a));
        $bare = fn(string $s) => (string)preg_replace('/' . implode('|', array_map(fn($m) => preg_quote((string)$m, '/'), $marks ?: ['\0'])) . '/iu', ' ', $s);
        $said = $direct($bare($v));
        if ($said === []) return ['ok' => false, 'why' => $this->why('no_concepts')];
        $allowed = array_values(array_unique([...(array)($r['concepts'] ?? []), ...$direct($bare((string)($r['draft'] ?? '')))]));
        $extra = array_values(array_diff($said, $allowed));
        if ($extra !== []) return ['ok' => false, 'why' => $this->why('extra', implode(', ', $extra))];
        $miss = array_values(array_diff((array)($r['must'] ?? []), $said));
        if ($miss !== []) return ['ok' => false, 'why' => $this->why('missing', implode(', ', $miss))];
        $nums = fn(string $s) => (preg_match_all('/\d+(?:[.,]\d+)?/u', $s, $m) ? array_values(array_unique($m[0])) : []);
        $n0 = $nums((string)($r['draft'] ?? '')); $n1 = $nums($v); sort($n0); sort($n1);
        if ($n0 !== $n1) return ['ok' => false, 'why' => $this->why('numbers', implode(' ', $n1), implode(' ', $n0))];
        $status = (string)($r['status'] ?? 'known');
        if (in_array($status, ['hypothesis', 'assumed', 'unknown'], true)) {
            $low = mb_strtolower($v);
            if (array_filter($marks, fn($h) => str_contains($low, (string)$h)) === []) return ['ok' => false, 'why' => $this->why('hedge', $status)];
        }
        return ['ok' => true, 'why' => $this->why('same')];
    }

    /** Пояснение вердикта — данными (rita_order neural.why): слова не живут в коде. */
    private function why(string $key, string ...$args): string
    {
        return vsprintf((string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'neural.why' AND version = 1 AND key_name = ?", [$key]) ?? $key), $args);
    }
}
