<?php
declare(strict_types=1);

/** Language-neutral adapter for the geometry redline report. */
final class RitaModelInspector
{
    private const ORDER = ['critical' => 4, 'error' => 3, 'warning' => 2, 'info' => 1];

    public function __construct(private object $mem) {}

    /** @param array<string,mixed> $report */
    public function inspect(array $report): array
    {
        $issues = [];
        foreach (($report['defects'] ?? []) as $item) {
            if (!is_array($item) || (string)($item['code'] ?? '') === '') continue;
            $severity = (string)($item['severity'] ?? 'warning');
            $issues[] = [
                'code' => (string)$item['code'],
                'severity' => $severity,
                'ref' => (string)($item['ref'] ?? 'model'),
                'message' => $this->label('redline.issue.' . (string)$item['code']),
                'detail' => is_array($item['detail'] ?? null) ? $item['detail'] : [],
            ];
        }
        usort($issues, static fn(array $a, array $b): int => (self::ORDER[$b['severity']] ?? 0) <=> (self::ORDER[$a['severity']] ?? 0));
        $fatal = array_filter($issues, static fn(array $i): bool => in_array($i['severity'], ['critical', 'error'], true));
        return [
            'ok' => $fatal === [] && (($report['ok'] ?? true) !== false),
            'issues' => array_values($issues),
            'checked' => is_array($report['checked'] ?? null) ? $report['checked'] : [],
            'geometry' => is_array($report['geometry'] ?? null) ? $report['geometry'] : null,
        ];
    }

    public function summary(array $report): array
    {
        $result = $this->inspect($report);
        $counts = ['critical' => 0, 'error' => 0, 'warning' => 0, 'info' => 0];
        foreach ($result['issues'] as $issue) if (isset($counts[$issue['severity']])) $counts[$issue['severity']]++;
        return ['ok' => $result['ok'], 'issues' => count($result['issues'])] + $counts + ['checked' => $result['checked']];
    }

    private function label(string $code): string
    {
        $value = $this->mem->value('SELECT value FROM rita_draw_rule WHERE code = ?', [$code]);
        return (string)($value ?? $code);
    }
}
