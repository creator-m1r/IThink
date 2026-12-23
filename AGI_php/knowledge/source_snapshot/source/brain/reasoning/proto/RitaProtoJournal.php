<?php
declare(strict_types=1);

/** Append-only prototype dossier, assessment and P-334 recheck queue. */
final class RitaProtoJournal
{
    public const SCHEMA = 'rita-proto-journal/1';

    public function __construct(private RitaMemory $mem) {}

    /** @param array<string,mixed> $prototype @param array<string,mixed> $dossier */
    public function record(array $prototype, array $dossier = [], ?string $prototypeId = null): array
    {
        $id = $prototypeId ?: 'proto:' . sha1($this->json($prototype));
        $dossierId = 'dossier:' . sha1($id . ':' . $this->json($dossier) . ':' . bin2hex(random_bytes(8)));
        $now = time();
        $this->mem->exec('INSERT INTO rita_proto_dossier (dossier_id, prototype_id, payload, created_at, source) VALUES (?, ?, ?, ?, ?)', [$dossierId, $id, $this->json($dossier), $now, 'proto:journal']);
        return ['schema' => self::SCHEMA, 'prototype_id' => $id, 'dossier_id' => $dossierId, 'created_at' => $now];
    }

    /** @param array<string,mixed> $axes @param array<string,mixed> $meta */
    public function review(string $prototypeId, string $assessor, array $axes, string $verdict = 'undecided', array $meta = []): array
    {
        $now = time();
        $row = ['novelty', 'integrity', 'usefulness', 'surprise'];
        $values = [];
        foreach ($row as $axis) $values[] = array_key_exists($axis, $axes) && is_numeric($axes[$axis]) ? (float)$axes[$axis] : null;
        $id = 'review:' . sha1($prototypeId . ':' . $assessor . ':' . bin2hex(random_bytes(8)) . ':' . $this->json($axes));
        $payload = $this->json(['axes' => $axes, 'meta' => $meta, 'verdict' => $verdict]);
        $this->mem->exec('INSERT INTO rita_proto_review (review_id, prototype_id, assessor, reviewed_at, novelty, integrity, usefulness, surprise, verdict, payload, source) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', array_merge([$id, $prototypeId, $assessor, $now], $values, [$verdict, $payload, 'proto:journal']));
        $recheck = $this->queue($prototypeId, 'reviewed', $now + $this->period());
        return ['review_id' => $id, 'prototype_id' => $prototypeId, 'reviewed_at' => $now, 'recheck_id' => $recheck['recheck_id']];
    }

    /** @return list<array<string,mixed>> */
    public function due(?int $at = null): array
    {
        return $this->mem->rows("SELECT * FROM rita_proto_recheck WHERE status = 'queued' AND due_at <= ? ORDER BY due_at, recheck_id", [$at ?? time()]);
    }

    /** @return list<array<string,mixed>> */
    public function reviews(string $prototypeId): array { return $this->mem->rows('SELECT * FROM rita_proto_review WHERE prototype_id = ? ORDER BY reviewed_at, review_id', [$prototypeId]); }

    /** @return array<string,mixed> */
    private function queue(string $prototypeId, string $reason, int $due): array
    {
        $id = 'recheck:' . sha1($prototypeId . ':' . $reason . ':' . $due . ':' . bin2hex(random_bytes(8)));
        $this->mem->exec('INSERT INTO rita_proto_recheck (recheck_id, prototype_id, reason, due_at, status, payload, source) VALUES (?, ?, ?, ?, ?, ?, ?)', [$id, $prototypeId, $reason, $due, 'queued', '{}', 'proto:journal']);
        return ['recheck_id' => $id, 'due_at' => $due];
    }

    private function period(): int { $value = $this->mem->value("SELECT num FROM rita_proto_readiness_rule WHERE key_name = 'review_period_days'"); return max(1, (int)$value) * 86400; }

    private function json(array $value): string { return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR); }
}
