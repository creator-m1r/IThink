<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaNeuralSource.php';
require_once __DIR__ . '/RitaNeuralCheck.php';

/**
 * Нейросетевой слой — советчик символьного ядра (Rita/docs/61-HANDOFF-D295.md, раздел 8; D-297r). Не основа, а элемент
 * системы: предлагает гипотезы, ядро проверяет каждую по назначению, ход выбирает цикл мышления.
 *
 *   ask(назначение, запрос, бюджет мс) → {purpose, status: 'hypothesis', hypotheses: [{value, confidence, source, ok, why}],
 *                                         ms, cached}
 *
 * Правила:
 *   - статус ответа слоя всегда hypothesis; методов записи в знания нет (проверка — php Rita/tools/layers.php);
 *   - поставщики по порядку rita_order neural.provider — только свои части Риты (память кодов, правила речи), в бюджете;
 *   - повторяемость через журнал-кэш rita_neural_call: тот же запрос к той же версии — записанный ответ;
 *   - доверие rita_neural_trust: поставщик, чьи гипотезы ядро чаще отвергает, перестаёт спрашиваться;
 *   - конфликт гипотезы и ядра не тонет молча: conflict() пишет сомнение rita_doubt;
 *   - выключатель rita_order neural.on и RITA_NEURAL=on|off; выключен — пустой ответ, ядро работает как без слоя.
 */
final class RitaNeural
{
    /** @var list<RitaNeuralSource> */
    private array $sources = [];
    private RitaNeuralCheck $check;

    /** @param list<RitaNeuralSource> $extra поставщики сверх своих (испытания): служат всем назначениям */
    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaWorld $world, private array $extra = [])
    {
        $this->check = new RitaNeuralCheck($mem, $word, $world);
        $known = ['memory' => new RitaNeuralMemory($mem), 'voice' => new RitaNeuralVoice($mem)];
        foreach ($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'neural.provider' AND version = 1 ORDER BY n") as $r)
            if (isset($known[$r['key_name']])) $this->sources[] = $known[$r['key_name']];
        foreach ($extra as $src) $this->sources[] = $src;
    }

    public function on(): bool
    {
        $env = getenv('RITA_NEURAL');
        if ($env === 'on' || $env === 'off') return $env === 'on';
        return (string)$this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'neural.on' AND version = 1 AND key_name = 'on'") === '1';
    }

    public function ask(string $purpose, array $request, int $budgetMs = 300): array
    {
        // Бюджет назначения — данными (rita_order neural.budget): формулировке ответа нужны секунды, намерению — доли секунды.
        $b = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'neural.budget' AND version = 1 AND key_name = ?", [$purpose]);
        if ($b !== null) $budgetMs = (int)$b;
        $t0 = microtime(true);
        $out = ['purpose' => $purpose, 'status' => 'hypothesis', 'hypotheses' => [], 'accepted' => [], 'ms' => 0, 'cached' => false];
        if (!$this->on()) return $out;
        foreach ($this->sources as $src) {
            $left = $budgetMs - (int)((microtime(true) - $t0) * 1000);
            if ($left <= 0) break;
            if (!$this->serves($src, $purpose) || !$this->trusted($src, $purpose)) continue;
            [$hyps, $cached] = $this->cached($src, $purpose, $request, $left);
            $out['cached'] = $out['cached'] || $cached;
            foreach ($hyps as $h) {
                $v = $this->check->check($purpose, $request, $h['value']);
                $out['hypotheses'][] = $h + ['source' => $src->id() . '@' . $src->version()] + $v;
                if (!$cached) {
                    $this->count($src, $purpose, $v['ok']);
                    // Опыт по частям поставщика (правила своей речи): каждое правило, давшее вариант, получает вердикт.
                    // Принятое сочетание — заслуга всех его правил; отказ — вина только одиночного правила (в сочетании
                    // неясно, чьё правило испортило смысл).
                    $parts = (array)($h['rules'] ?? []);
                    if ($v['ok'] || count($parts) === 1) foreach ($parts as $rule) $this->countAs($src->id() . '#' . $rule, $purpose, $v['ok']);
                }
            }
        }
        // Проверенные ядром — первыми, внутри — по уверенности.
        usort($out['hypotheses'], fn($a, $b) => [$b['ok'], $b['confidence']] <=> [$a['ok'], $a['confidence']]);
        // Ворота: дальше в мышление идут только гипотезы, которые подтвердило ядро; отвергнутые остаются для аудита.
        $out['accepted'] = array_values(array_filter($out['hypotheses'], fn($h) => $h['ok']));
        $out['ms'] = (int)((microtime(true) - $t0) * 1000);
        return $out;
    }

    /** Лучшая гипотеза, которую ядро подтвердило, или null. */
    public function best(string $purpose, array $request, int $budgetMs = 300): ?array
    {
        return $this->ask($purpose, $request, $budgetMs)['accepted'][0] ?? null;
    }

    /** Конфликт гипотезы с выводом ядра — сомнение (rita_doubt), а не тихое «ядро победило». */
    public function conflict(string $purpose, string $subject, string $hypothesis, string $core, string $source): void
    {
        $id = 'd:neural:' . substr(md5($purpose . $subject . $hypothesis), 0, 12);
        $this->mem->exec('REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NULL, ?, ?, ?)', [
            $id, 'contradiction', $subject, "гипотеза слоя «{$hypothesis}» ({$source}) против вывода ядра «{$core}»", 'kept',
            'rita_neural_call', "нейросетевой слой: {$purpose}", 'open', 'neural', date('Y-m-d'), 'neural:conflict']);
    }

    /** Гипотезы поставщика: только строки-значения с уверенностью 0..1. */
    public static function clean(mixed $list): array
    {
        $out = [];
        foreach (is_array($list) ? $list : [] as $h) {
            if (!is_array($h) || !is_scalar($h['value'] ?? null) || trim((string)$h['value']) === '') continue;
            $x = ['value' => trim((string)$h['value']), 'confidence' => max(0.0, min(1.0, (float)($h['confidence'] ?? 0)))];
            // Части поставщика, давшие гипотезу (правила своей речи), — для опыта по частям.
            if (is_array($h['rules'] ?? null)) $x['rules'] = array_values(array_filter($h['rules'], 'is_string'));
            $out[] = $x;
        }
        return array_slice($out, 0, 5);
    }

    private function serves(RitaNeuralSource $src, string $purpose): bool
    {
        if (in_array($src, $this->extra, true)) return true;
        $dir = (string)$this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'neural.provider' AND version = 1 AND key_name = ?", [$src->id()]);
        return in_array($purpose, array_map('trim', explode(',', $dir)), true);
    }

    private function trusted(RitaNeuralSource $src, string $purpose): bool
    {
        $t = $this->mem->row('SELECT proposed, accepted FROM rita_neural_trust WHERE source = ? AND purpose = ?', [$src->id(), $purpose]);
        $lim = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'neural.trust' AND version = 1"), 'dir', 'key_name');
        if ($t === null || (int)$t['proposed'] < (int)($lim['min_seen'] ?? 20)) return true;
        return (int)$t['accepted'] / max(1, (int)$t['proposed']) >= (float)($lim['min_rate'] ?? 0.3);
    }

    /** Журнал-кэш: [гипотезы, из кэша ли]. */
    private function cached(RitaNeuralSource $src, string $purpose, array $request, int $budgetMs): array
    {
        $req = json_encode($request, JSON_UNESCAPED_UNICODE);
        $key = substr(hash('sha256', $src->id() . '|' . $src->version() . '|' . $purpose . '|' . $req), 0, 40);
        $hit = $this->mem->value('SELECT answer FROM rita_neural_call WHERE id = ?', [$key]);
        if ($hit !== null) return [json_decode((string)$hit, true) ?: [], true];
        $t = microtime(true);
        $hyps = self::clean($src->propose($purpose, $request, $budgetMs));
        $this->mem->exec('REPLACE INTO rita_neural_call (id, source, purpose, request, answer, ms, at) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$key, $src->id() . '@' . $src->version(), $purpose, $req, json_encode($hyps, JSON_UNESCAPED_UNICODE), (int)((microtime(true) - $t) * 1000), date('c')]);
        return [$hyps, false];
    }

    private function count(RitaNeuralSource $src, string $purpose, bool $ok): void { $this->countAs($src->id(), $purpose, $ok); }

    private function countAs(string $source, string $purpose, bool $ok): void
    {
        $t = $this->mem->row('SELECT proposed, accepted, rejected FROM rita_neural_trust WHERE source = ? AND purpose = ?', [$source, $purpose]) ?? ['proposed' => 0, 'accepted' => 0, 'rejected' => 0];
        $this->mem->exec('REPLACE INTO rita_neural_trust (source, purpose, proposed, accepted, rejected) VALUES (?, ?, ?, ?, ?)',
            [$source, $purpose, (int)$t['proposed'] + 1, (int)$t['accepted'] + ($ok ? 1 : 0), (int)$t['rejected'] + ($ok ? 0 : 1)]);
    }
}
