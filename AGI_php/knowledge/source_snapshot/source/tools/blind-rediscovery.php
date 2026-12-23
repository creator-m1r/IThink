<?php
declare(strict_types=1);

/**
 * Стенд слепого переоткрытия комбинированных машин (П-331, f5-4-3).
 *
 * Десять известных гибридов лежат в rita_eng_hybrid с функциональным заданием (функции и требуемые процессы) и
 * скрываемым ответом — ожидаемой структурной схемой. Стенд прячет машину (status = hidden), отдаёт движку только
 * функции и процессы, перебирает носители из rita_eng_principle, соединяет их через RitaPortGraph и ранжирует схемы:
 * сначала без блокирующих находок, затем с меньшим числом несоответствий процессу, затем с меньшим числом вставленных
 * переходников, затем ближе к основному носителю каталога и выше по КПД. Топ-3 сравнивается с ожидаемой схемой.
 *
 * Предметных слов в коде нет: функции, процессы, концепты, нормы и ответы — строки SQL (99-eng-books.sql).
 *
 * Запуск: php Rita/tools/blind-rediscovery.php <brain.sqlite> [<memoryDir>]
 * Выход — JSON rita-blind-rediscovery/1; код возврата 0, когда переоткрыто не меньше порога.
 * RITA_AUTOSYNC принудительно выключается: стенд только читает знание и не пишет память машины.
 */
putenv('RITA_AUTOSYNC=off');

require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';

final class RitaBlindRediscovery
{
    public const SCHEMA = 'rita-blind-rediscovery/1';

    /** Находки, при которых схема не может считаться собранной. */
    private const BLOCKING = ['no_port_match', 'no_ports', 'unknown_unit', 'ratio_out_of_range', 'adapter_without_ports', 'coupling_no_match'];

    public function __construct(private RitaMemory $mem) {}

    /**
     * @param array{hide?:bool, max_alt?:int, max_combos?:int, top?:int, threshold?:int} $opts
     * @return array{schema:string, machines:int, rediscovered:int, threshold:int, passed:bool, results:list<array>}
     */
    public function run(array $opts = []): array
    {
        $hide = (bool)($opts['hide'] ?? true);
        $maxAlt = max(1, (int)($opts['max_alt'] ?? $this->norm('max_alt', '3')));
        $maxCombos = max(1, (int)($opts['max_combos'] ?? $this->norm('max_combos', '96')));
        $topK = max(1, (int)($opts['top'] ?? $this->norm('top', '3')));
        $threshold = max(1, (int)($opts['threshold'] ?? $this->norm('threshold', '7')));

        $results = [];
        $rediscovered = 0;
        foreach ($this->machines() as $machine) {
            $id = (string)$machine['id'];
            $funcs = $this->csv((string)$machine['functions_csv']);
            $processes = $this->csv((string)$machine['process_csv']);
            $expected = implode('>', $this->csv((string)$machine['expected_csv']));
            if ($hide) $this->mem->exec('UPDATE rita_eng_hybrid SET status = ? WHERE id = ?', ['hidden', $id]);
            $cands = $this->candidates($id, $funcs, $processes, $hide, $maxAlt, $maxCombos);
            if ($hide) $this->mem->exec('UPDATE rita_eng_hybrid SET status = ? WHERE id = ?', ['known', $id]);

            $rank = null;
            foreach (array_slice($cands, 0, $topK) as $i => $c) {
                if ($c['signature'] === $expected) { $rank = $i + 1; break; }
            }
            if ($rank !== null) $rediscovered++;
            $results[] = ['id' => $id, 'title' => (string)$machine['title_ru'], 'hidden' => $hide,
                'functions' => $funcs, 'expected' => $expected, 'rank' => $rank, 'matched' => $rank !== null,
                'missing' => $cands === [] ? $funcs : [], 'top' => array_map(static fn(array $c): array => [
                    'signature' => $c['signature'], 'blocking' => $c['blocking'], 'mismatch' => $c['mismatch'],
                    'inserted' => $c['inserted'], 'rank_sum' => $c['rank_sum'], 'eta' => $c['eta'],
                    'providers' => $c['providers'], 'issues' => $c['issues'],
                ], array_slice($cands, 0, $topK))];
        }
        return ['schema' => self::SCHEMA, 'machines' => count($results), 'rediscovered' => $rediscovered,
            'threshold' => $threshold, 'passed' => count($results) > 0 && $rediscovered >= $threshold, 'results' => $results];
    }

    /** @return list<array<string,mixed>> */
    public function machines(): array
    {
        return $this->mem->rows('SELECT id, title_ru, words, functions_csv, process_csv, expected_csv, status, source FROM rita_eng_hybrid ORDER BY id');
    }

    /**
     * Перебор структурных схем: на каждую функцию — до max_alt носителей, декартово произведение не больше max_combos.
     * Скрытая машина не участвует в переборе как готовый носитель (её концепт исключается).
     * @param list<string> $funcs
     * @param list<string> $processes
     * @return list<array<string,mixed>> ранжированные схемы
     */
    private function candidates(string $machineId, array $funcs, array $processes, bool $hide, int $maxAlt, int $maxCombos): array
    {
        $matcher = new RitaPrincipleMatcher($this->mem);
        $lists = [];
        foreach ($funcs as $i => $func) {
            $carriers = $matcher->match($func);
            if ($hide) $carriers = array_values(array_filter($carriers, static fn(array $c): bool => (string)$c['carrier_concept'] !== $machineId));
            if ($carriers === []) return [];
            $lists[] = ['func' => $func, 'process' => (string)($processes[$i] ?? ''), 'carriers' => array_slice($carriers, 0, $maxAlt)];
        }
        $combos = [[]];
        foreach ($lists as $list) {
            $next = [];
            foreach ($combos as $combo) foreach ($list['carriers'] as $carrier) {
                $next[] = array_merge($combo, [$carrier]);
                if (count($next) >= $maxCombos) break 2;
            }
            $combos = $next;
        }

        $graph = new RitaPortGraph($this->mem);
        $out = [];
        foreach ($combos as $combo) {
            $units = [];
            $providers = [];
            foreach ($combo as $i => $carrier) {
                $units[] = ['id' => 'u' . ($i + 1), 'concept' => (string)$carrier['carrier_concept']];
                $providers[] = ['func' => (string)($lists[$i]['func'] ?? ''), 'process' => (string)($lists[$i]['process'] ?? ''),
                    'carrier' => (string)$carrier['carrier_concept'], 'law' => (string)$carrier['law_or_proc'],
                    'n' => (int)$carrier['n'], 'efficiency' => round((float)$carrier['efficiency_typ'], 4)];
            }
            $g = $graph->connect($units);
            $base = [];
            $inserted = 0;
            foreach ($g['units'] as $u) {
                if (!empty($u['inserted'])) { $inserted++; continue; }
                $base[] = (string)$u['concept'];
            }
            $mismatch = 0;
            foreach ($providers as $p) if ($p['process'] !== '' && $p['law'] !== $p['process']) $mismatch++;
            $blocking = 0;
            $codes = [];
            foreach ($g['issues'] as $issue) {
                $codes[] = (string)$issue['code'];
                if (in_array((string)$issue['code'], self::BLOCKING, true)) $blocking++;
            }
            $eta = 1.0;
            foreach ($providers as $p) $eta *= (float)$p['efficiency'];
            $out[] = ['signature' => implode('>', $base), 'providers' => $providers, 'blocking' => $blocking,
                'mismatch' => $mismatch, 'inserted' => $inserted, 'rank_sum' => array_sum(array_column($providers, 'n')),
                'eta' => round($eta, 4), 'issues' => array_values(array_unique($codes))];
        }
        usort($out, static fn(array $a, array $b): int => [$a['blocking'], $a['mismatch'], $a['inserted'], $a['rank_sum'], -$a['eta'], $a['signature']]
            <=> [$b['blocking'], $b['mismatch'], $b['inserted'], $b['rank_sum'], -$b['eta'], $b['signature']]);
        $seen = [];
        $unique = [];
        foreach ($out as $c) {
            if (isset($seen[$c['signature']])) continue;
            $seen[$c['signature']] = true;
            $unique[] = $c;
        }
        return $unique;
    }

    /** @return list<string> */
    private function csv(string $value): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $value)), static fn(string $v): bool => $v !== ''));
    }

    private function norm(string $key, string $fallback): string
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'blind.rediscovery' AND version = 1 AND key_name = ?", [$key]);
        return $v === null || $v === false ? $fallback : (string)$v;
    }
}

$db = $argv[1] ?? dirname(__DIR__) . '/var/blind-rediscovery.sqlite';
$memory = $argv[2] ?? (getenv('RITA_MEMORY_DIR') ?: dirname(__DIR__) . '/memory');

$mem = RitaMemory::open($db);
$mem->deploy(null, $memory);
$report = (new RitaBlindRediscovery($mem))->run();
echo json_encode($report, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), "\n";
exit(($report['passed'] ?? false) ? 0 : 1);
