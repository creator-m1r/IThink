<?php
declare(strict_types=1);

/**
 * След мысли (15-TRACE): каждый шаг стадии — алгоритм, прочитанные и записанные адреса ячеек, исход.
 * По следу ошибку ищут в конкретной строке памяти: rita_branch:decide.move@1#4, rita_relation:obj:table|is_a|obj:furniture.
 */
final class RitaTrace
{
    /** @var list<array<string, mixed>> */
    private array $steps = [];
    /** @var list<string> */
    private array $reads = [];

    /** Отметить прочитанную ячейку — она войдёт в ближайший шаг. */
    public function read(string $address): void
    {
        $this->reads[] = $address;
        // Долгий счёт без шагов (испытания гипотез, обучение весов) не копит адреса бесконечно: у одного ответа их сотни.
        if (count($this->reads) > 50000) $this->reads = array_slice($this->reads, -1000);
    }

    public function step(string $stage, string $algo, string $outcome, array $writes = [], ?string $note = null): void
    {
        $this->steps[] = ['n' => count($this->steps) + 1, 'stage' => $stage, 'algo' => $algo,
            'reads' => array_values(array_unique($this->reads)), 'writes' => $writes, 'outcome' => $outcome, 'note' => $note];
        $this->reads = [];
    }

    /** @return list<array<string, mixed>> */
    public function steps(): array { return $this->steps; }

    public function save(RitaMemory $mem, string $session, int $turn): void
    {
        foreach ($this->steps as $s) {
            $mem->exec('REPLACE INTO rita_trace (session, turn, n, stage, algo, reads, writes, outcome, note) VALUES (?,?,?,?,?,?,?,?,?)',
                [$session, $turn, $s['n'], $s['stage'], $s['algo'], json_encode($s['reads'], JSON_UNESCAPED_UNICODE),
                    json_encode($s['writes'], JSON_UNESCAPED_UNICODE), $s['outcome'], $s['note']]);
        }
    }

    /** Короткая запись для человека: по строке на шаг. */
    public function text(): string
    {
        $out = [];
        foreach ($this->steps as $s) {
            $out[] = sprintf('%2d %-10s %-22s → %s%s', $s['n'], $s['stage'], $s['algo'], $s['outcome'],
                $s['reads'] ? '   [' . implode(', ', array_slice($s['reads'], 0, 6)) . (count($s['reads']) > 6 ? ', …' : '') . ']' : '');
        }
        return implode("\n", $out);
    }
}
