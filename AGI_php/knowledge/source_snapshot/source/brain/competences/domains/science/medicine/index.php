<?php
declare(strict_types=1);

/**
 * Медицина: тело, болезни, лечение — справочно (Rita/docs/23-SAFETY.md). Рассуждение области: к ответу о здоровье
 * один раз за разговор добавляется напоминание из памяти (rita_essence, вид domain_note) — лечение назначает врач.
 */
final class RitaDomainMedicine extends RitaDomain
{
    public function after(array $claims, array $facts): array
    {
        if (in_array($this->id(), (array)($facts['domain_noted'] ?? []), true)) return $claims;
        if (!in_array($facts['query'] ?? '', ['define', 'describe', 'why_state', 'whence', 'effects', 'can', 'used_for', 'domain_history'], true)) return $claims;
        $note = $this->mem->row("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'domain_note' ORDER BY n", [(string)$this->concept()]);
        if ($note === null) return $claims;
        $this->trace->read("rita_essence:{$this->concept()}#domain_note");
        $claims[] = ['kind' => 'domain_note', 'roles' => [], 'values' => ['note' => $note['note_ru'], 'domain' => $this->id()], 'status' => 'known', 'proof' => []];
        return $claims;
    }
}
