<?php
declare(strict_types=1);

/**
 * Любопытство Риты (D-176): по тексту учителя найти, где понимание беднее всего, и составить вопросы.
 * Понимание понятия текста — доля заполненных полей его класса (RitaWorld::slots) и число собственных связей.
 * Пробелы и вопросы:
 *   field   — пустое поле класса: «Чем питается ёж?», «Где работает пекарь?», «Какая масса у лося?»;
 *   arch    — скупое строение (меньше трёх связей): «Из чего состоит X и с чем он связан?»;
 *   purpose — изделие без назначения: «Для чего нужен X?»;
 *   motive  — живое действует в тексте, а мотив неизвестен: «Почему пчёлы строят соты?»;
 *   unclear — непонятое предложение: «Что значит: «…»?».
 * Самые бедные понятия — первыми; вопрос о поле несёт вид связи и тип значения, чтобы ответ можно было записать.
 */
final class RitaCurious
{
    private const ASK = ['eats' => 'Чем питается %s?', 'works_in' => 'Где работает %s?', 'uses_tool' => 'Чем работает %s?', 'made_from' => 'Из чего состоит %s?',
        'lives_in' => 'Где обитает %s?', 'has_part' => 'Из каких частей состоит %s?', 'made_of' => 'Из какого материала делают %s?', 'used_for' => 'Для чего нужен %s?',
        'can' => 'Что умеет %s?', 'part_of' => 'Во что входит %s?'];

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaSentence $parser, private RitaSpeak $speak) {}

    /** Вопросы по тексту. → [[concept, gap, slot, rel, range, question, poverty]] — самые бедные первыми */
    public function questions(string $text, array $unclear = [], int $limit = 3): array
    {
        $found = []; $acts = [];
        foreach (preg_split('/(?<=[.!?…])\s+/u', trim($text)) as $s) {
            $sit = $this->parser->understand((new RitaPerceive())->units($s));
            $subj = null;
            foreach ($sit['nps'] as $n) {
                if (!is_string($n['head'] ?? null) || !in_array($n['kind'], ['word'], true)) continue;
                $mods = array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $n['mods'] ?? [])));
                $c = $this->world->findByName((string)$n['head'], $mods) ?? $this->world->findByName((string)$n['head'], []);
                if ($c === null || !str_starts_with($c, 'obj:')) continue;
                $found[$c] = true;
                if ($subj === null && in_array('nom', (array)$n['cases'], true)) $subj = $c;
            }
            // Живое — подлежащее с глаголом: кандидат на вопрос о мотиве («почему пчёлы строят соты?»).
            if ($subj !== null && ($sit['verbs'][0]['lemma'] ?? null) !== null) $acts[$subj] ??= [$sit['verbs'][0]['lemma'], $s];
        }
        $out = [];
        foreach (array_keys($found) as $c) {
            $slots = $this->world->slots($c);
            $empty = [];
            foreach ($slots as $slot) if ($this->world->fieldValues($c, $slot) === []) $empty[] = $slot;
            $rels = (int)$this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE subj = ? AND rel <> 'is_a'", [$c]);
            $filled = $slots === [] ? 1.0 : 1 - count($empty) / count($slots);
            $poverty = round((1 - $filled) * 0.6 + (1 - min(1, $rels / 6)) * 0.4, 3);
            $X = $this->name($c, 'nom');
            foreach ($empty as $slot) {
                $rel = $slot['rel'] ?: null;
                // Падеж и род в вопросе: «делают головку» (винительный), «нужна ложка» (род).
                $acc = $this->name($c, 'acc');
                $need = ['f' => 'нужна', 'n' => 'нужно'][($this->world->concept($c)['gender'] ?? null) ?: 'm'] ?? 'нужен';
                $tpl = $rel !== null ? (self::ASK[$rel] ?? null) : null;
                if ($rel === 'made_of') $tpl = 'Из какого материала делают ' . $acc . '?';
                elseif ($rel === 'used_for') $tpl = "Для чего {$need} {$X}?";
                $q = $tpl !== null ? (str_contains($tpl, '%s') ? sprintf($tpl, $X) : $tpl)
                    : (!empty($slot['param']) ? 'Какая ' . $slot['title_ru'] . ' у ' . $this->name($c, 'gen') . '?' : null);
                if ($q !== null) { $out[] = ['concept' => $c, 'gap' => 'field', 'slot' => $slot['slot'], 'rel' => $rel, 'range' => $slot['range_ids'], 'question' => $q, 'poverty' => $poverty]; break; }
            }
            // Вопрос о строении — без вида связи: ответ пойдёт рассказом, связи без типа не пишутся.
            if ($rels < 3) $out[] = ['concept' => $c, 'gap' => 'arch', 'slot' => null, 'rel' => null, 'range' => null, 'question' => "Из чего состоит {$X} и с чем " . (['f' => 'она связана', 'n' => 'оно связано'][$this->world->concept($c)['gender'] ?? 'm'] ?? 'он связан') . '?', 'poverty' => $poverty + 0.05];
            if ($this->world->isa($c, 'obj:artifact') && $this->world->relations($c, 'used_for') === [] && $this->world->purposeOf($c) === [])
                $out[] = ['concept' => $c, 'gap' => 'purpose', 'slot' => null, 'rel' => 'used_for', 'range' => 'act:action,obj:activity',
                    'question' => 'Для чего ' . (['f' => 'нужна', 'n' => 'нужно'][$this->world->concept($c)['gender'] ?? 'm'] ?? 'нужен') . " {$X}?", 'poverty' => $poverty];
            if (isset($acts[$c]) && $this->world->isa($c, 'obj:living') && (new RitaMotive($this->mem, $this->world))->known($c) === null)
                $out[] = ['concept' => $c, 'gap' => 'motive', 'slot' => null, 'rel' => null, 'range' => null, 'question' => 'Почему ' . $this->name($c, 'nom') . ' ' . $this->verbForm($acts[$c]) . '?', 'poverty' => $poverty * 0.9];
        }
        foreach (array_slice($unclear, 0, 1) as $u) $out[] = ['concept' => null, 'gap' => 'unclear', 'slot' => null, 'rel' => null, 'range' => null, 'question' => "Что значит: «{$u}»?", 'poverty' => 0.5];
        usort($out, fn($a, $b) => $b['poverty'] <=> $a['poverty']);
        // Не больше одного вопроса на понятие — шире охват.
        $seen = []; $res = [];
        foreach ($out as $q) { $k = $q['concept'] ?? 'u'; if (isset($seen[$k])) continue; $seen[$k] = true; $res[] = $q; if (count($res) >= $limit) break; }
        return $res;
    }

    private function name(string $id, string $case): string
    {
        try { return $this->speak->phrase($id, $case); } catch (Throwable) { return (string)($this->world->concept($id)['head'] ?? $id); }
    }

    /** Глагол из предложения текста в той форме, как он стоял («строят»). */
    private function verbForm(array $act): string
    {
        [$lemma, $sentence] = $act;
        foreach (preg_split('/[^\p{L}-]+/u', mb_strtolower($sentence)) as $w) if ($w !== '' && mb_substr($w, 0, 3) === mb_substr($lemma, 0, 3)) return $w;
        return $lemma;
    }
}
