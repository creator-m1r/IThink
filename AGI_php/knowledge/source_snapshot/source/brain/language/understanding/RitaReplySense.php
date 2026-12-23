<?php
declare(strict_types=1);

/**
 * Смысловой разбор реплики до выбора обработчика (Rita/docs/71-OWN-CONVERSATION.md, ступень 1). Реплика целиком → намерения
 * по порядку и главное из них: спросить (ask), попросить (request), сообщить (tell), отреагировать (react), поговорить
 * о разговоре (meta). У намерения: вид вопроса, тема, отрицание, условие, ссылка на сказанное. Слова — rita_order rsense.*,
 * здесь только порядок; непонятое остаётся видимым (open), а не теряется.
 *
 *   read(text) → { acts: [{text, kind, form, topic, concept, verb, you, neg, cond, ref, open}], main: номер главного }
 */
final class RitaReplySense
{
    private array $lists = [];

    public function __construct(private RitaMemory $mem, private RitaSentence $sentence) {}

    private function list(string $tbl): array
    {
        return $this->lists[$tbl] ??= $this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]);
    }

    private function hit(string $tbl, string $low): ?string
    {
        foreach ($this->list($tbl) as $r) if (preg_match('~' . $r['dir'] . '~iu', $low)) return (string)$r['key_name'];
        return null;
    }

    public function read(string $text): array
    {
        $acts = [];
        foreach (preg_split('/(?<=[.!?…;])\s+/u', trim($text)) ?: [] as $s) if (trim($s) !== '') $acts[] = $this->act(trim($s));
        $main = 0; $best = -1;
        // Главное — последний вопрос или просьба: условия идут раньше; без них — последнее сообщение, иначе реакция.
        foreach ($acts as $i => $a) {
            $rank = ['react' => 0, 'tell' => 1, 'request' => 2, 'ask' => 2, 'meta' => 2][$a['kind']];
            if ($rank >= $best) { $best = $rank; $main = $i; }
        }
        // Вопрос без своей темы сразу после разговора о разговоре («Ты ответила не на то. Почему?») продолжает его.
        if ($main > 0 && $acts[$main]['topic'] === null && $acts[$main - 1]['kind'] === 'meta') $main--;
        return ['acts' => $acts, 'main' => $main];
    }

    private function act(string $s): array
    {
        $low = mb_strtolower($s);
        $sit = $this->sentence->understand((new RitaPerceive())->units($s));
        $verbs = array_column($sit['verbs'], 'lemma');
        $grams = array_merge(...array_map(fn($v) => (array)$v['grams'], $sit['verbs'] ?: [['grams' => []]]));
        $imper = array_filter($grams, fn($g) => str_starts_with((string)$g, 'imper')) !== [];
        $asked = $sit['qmark'] === 'yes' || $sit['qword'] !== null;
        $you = array_filter($sit['nps'], fn($n) => ($n['concept'] ?? '') === 'ptr:addressee') !== [];
        $metaVerb = array_intersect($verbs, array_column($this->list('rsense.meta_verb'), 'key_name')) !== [];
        // Просьба с вложенным вопросом («Объясни, почему…») — просьба: глагол в повелительном идёт первым.
        if ($imper && $sit['qmark'] !== 'yes') $asked = false;
        $kind = 'tell';
        if ($this->hit('rsense.react', $low) !== null) $kind = 'react';
        elseif (($you && $metaVerb && !$imper) || $this->hit('rsense.meta_ask', $low) !== null) $kind = 'meta';
        elseif ($asked) $kind = 'ask';
        elseif ($imper) $kind = 'request';
        $form = null;
        if ($kind === 'ask') $form = $this->hit('rsense.form', $low) ?? 'yesno';
        $topic = null; $concept = null;
        // Тема: предлог принадлежности («у кошки») важнее подлежащего вопроса о части; затем подлежащее и дополнение.
        $owner = array_column($this->list('rsense.owner_prep'), 'key_name');
        foreach (['owner', 'subj', 'obj', null] as $role) {
            foreach ($sit['nps'] as $n) {
                if ($topic !== null) break 2;
                if (str_starts_with((string)($n['concept'] ?? ''), 'ptr:')) continue;
                if ($role === 'owner' ? !in_array((string)($n['prep'] ?? ''), $owner, true) : ($role !== null && ($n['role'] ?? '') !== $role)) continue;
                $topic = isset($n['head']) ? mb_strtolower((string)$n['head']) : null; $concept = $n['concept'] ?? null;
            }
        }
        return ['text' => $s, 'kind' => $kind, 'form' => $form, 'topic' => $topic, 'concept' => $concept, 'verb' => $sit['verb'], 'verbs' => $verbs,
            'you' => $you, 'neg' => ($sit['neg'] ?? 'no') === 'yes', 'cond' => $this->hit('rsense.cond', $low) !== null, 'ref' => $this->hit('rsense.ref', $low) !== null,
            'open' => array_values((array)$sit['unknown'])];
    }
}
