<?php
declare(strict_types=1);

/** Граф знаний по снимку RitaEngine::snapshot(). */
final class RitaGraph
{
    private array $entities = [];
    private array $facts = [];
    private array $links = [];

    public function __construct(array $snapshot)
    {
        foreach ($snapshot['tables']['entity'] ?? [] as $entity) $this->entities[$entity['id']] = $entity;
        foreach ($snapshot['tables']['fact'] ?? [] as $fact) $this->facts[$fact['subject']][] = $fact;
        $this->links = $snapshot['tables']['link'] ?? [];
    }

    /** Сущность, её факты и направленные связи с названиями концов. */
    public function entity(string $id): ?array
    {
        if (!isset($this->entities[$id])) return null;
        $outgoing = []; $incoming = [];
        foreach ($this->links as $link) {
            if ($link['from_id'] !== $id && $link['to_id'] !== $id) continue;
            $link['from_title_ru'] = $this->entities[$link['from_id']]['title_ru'] ?? null;
            $link['to_title_ru'] = $this->entities[$link['to_id']]['title_ru'] ?? null;
            if ($link['from_id'] === $id) $outgoing[] = $link;
            if ($link['to_id'] === $id) $incoming[] = $link;
        }
        return $this->entities[$id] + ['facts' => $this->facts[$id] ?? [], 'outgoing' => $outgoing, 'incoming' => $incoming];
    }

    /** По одной записи на связь, включая направление и факты соседа. */
    public function neighbors(string $id): array
    {
        if (!isset($this->entities[$id])) return [];
        $result = [];
        foreach ($this->links as $link) {
            if ($link['from_id'] === $id) { $other = $link['to_id']; $direction = 'outgoing'; }
            elseif ($link['to_id'] === $id) { $other = $link['from_id']; $direction = 'incoming'; }
            else continue;
            if (!isset($this->entities[$other])) continue;
            $result[] = ['entity' => $this->entities[$other], 'rel' => $link['rel'], 'direction' => $direction, 'facts' => $this->facts[$other] ?? []];
        }
        return $result;
    }

    /** Поиск по названию без учёта регистра, не более 50 сущностей. */
    public function search(string $q): array
    {
        $result = [];
        foreach ($this->entities as $entity) {
            if (mb_stripos($entity['title_ru'], $q, 0, 'UTF-8') === false) continue;
            $result[] = $entity;
            if (count($result) === 50) break;
        }
        return $result;
    }
}
