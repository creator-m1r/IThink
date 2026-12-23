<?php
declare(strict_types=1);

/**
 * Конструкция любой реплики (rita-utterance/1, D-257r): понимание не только задачи. Из разбора предложения (дерево
 * связей, чтения, роли) — о ком реплика, вид вопроса, фокус-сущность, варианты выбора, вложенный вопрос, предпосылки.
 * Ответ выводится из конструкции и картины мира, а не из знакомого слова: «ты интеллект или база данных?» — выбор из
 * двух о самой Рите, «ты знаешь, что такое знать?» — определение «знать», «почему восьмёрка зелёного цвета?» — ложная
 * предпосылка (у цифры нет цвета).
 *
 * Слова языка — rita_order utter.* (союз выбора, глаголы вложенного вопроса, устойчивые ходы, способности, обещание);
 * знание — связи картины мира (is_a, has_part, lacks) и rita_essence; фразы — rita_construction. Здесь только порядок.
 *
 *   build(sit, text, ctx{person, last_query}) → rita-utterance/1
 *   inner(sit) → ?string — вложенный вопрос («Ты знаешь, что такое знать?» → «что такое знать?»)
 *   answer(u, query) → ?{ form, claims } — ответ конструкции; null — реплика идёт прежним ходом
 */
final class RitaUtterance
{
    public const SELF = 'self:rita';
    private array $lists = [];

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private ?RitaBranch $branch = null) {}

    /** Слова языка вида реплики: rita_order tbl → [key_name → dir]. */
    private function list(string $tbl): array
    {
        return $this->lists[$tbl] ??= array_column($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]), 'dir', 'key_name');
    }

    /** Слова дерева по порядку: [{ word, lemma, pos, class }], со знаками препинания. */
    private static function words(array $sit): array
    {
        return array_map(fn($w) => ['word' => (string)$w['word'], 'lemma' => (string)($w['lemma'] ?? mb_strtolower((string)$w['word'])), 'pos' => (string)($w['pos'] ?? ''),
            'class' => (string)($w['class'] ?? '')], $sit['tree']['words'] ?? []);
    }

    public function build(array $sit, string $text, array $ctx = []): array
    {
        $words = self::words($sit);
        $lemmas = array_values(array_map(fn($w) => $w['lemma'], array_filter($words, fn($w) => $w['pos'] !== 'PUNCT')));
        $nps = $sit['nps'] ?? [];
        $roleC = fn(string $r) => isset($sit['roles'][$r]) ? ($nps[$sit['roles'][$r]]['concept'] ?? null) : null;
        $subj = $roleC('subj');
        $person = (string)($ctx['person'] ?? '');
        $about = $subj === self::SELF ? 'self' : ($subj !== null && $subj === $person ? 'speaker' : ($subj !== null ? 'other' : null));
        $u = ['format' => 'rita-utterance/1', 'about' => $about, 'form' => 'other', 'focus' => null, 'options' => [], 'presup' => [],
            'qword' => $sit['qword'] ?? null, 'qmark' => ($sit['qmark'] ?? 'no') === 'yes', 'verbs' => array_values(array_column($sit['verbs'] ?? [], 'lemma')), 'text' => $text];

        // Устойчивый речевой ход: леммы подряд («проверка связи», «раз, раз, раз»).
        $joined = ' ' . implode(' ', $lemmas) . ' ';
        foreach ($this->list('utter.idiom') as $seq => $move) if (str_contains($joined, ' ' . $seq . ' ')) { $u['idiom'] = $move; break; }
        // «О чём я говорю?» — говорящий спрашивает о своей реплике.
        $speakerVerb = array_filter($sit['verbs'] ?? [], fn($v) => isset($this->list('utter.echo')[$v['lemma']]) && in_array('1s', (array)($v['grams'] ?? []), true));
        if ($speakerVerb !== [] && ($sit['qword'] ?? null) !== null) $u['echo'] = self::said($words);

        $concepts = array_values(array_filter(array_map(fn($n) => is_string($n['concept'] ?? null) ? $n['concept'] : null, $nps), fn($c) => $c !== null && !str_starts_with($c, 'ptr:') && $c !== self::SELF));
        // Выбор из двух: союз выбора между двумя группами — варианты по обе стороны союза.
        foreach ($words as $i => $w) {
            if ($w['pos'] !== 'CONJ' || !isset($this->list('utter.alt')[$w['lemma']])) continue;
            $before = $this->nearestConcept($nps, $words, $i, -1);
            $after = $this->nearestConcept($nps, $words, $i, 1);
            if ($before !== null && $after !== null && $before !== $after) { $u['form'] = 'alt'; $u['options'] = [$before, $after]; }
            break;
        }
        $verbs = array_column($sit['verbs'] ?? [], 'lemma');
        // «Твой X» (П-148, E-79): притяжательное второго лица при имени — вопрос о части Риты, а не об X вообще.
        if ($u['form'] === 'other') foreach ($nps as $n) foreach ((array)($n['det'] ?? []) as $d) {
            if (($d['role'] ?? '') !== 'possessive' || $this->mem->value("SELECT 1 FROM rita_sense WHERE lemma = ? AND concept = 'ptr:your'", [(string)($d['lemma'] ?? '')]) === null) continue;
            $u['about'] = 'self'; $u['form'] = 'own'; $u['focus'] = (string)($n['head'] ?? ''); break 2;
        }
        if ($u['form'] === 'other') {
            if ($about === 'self' && $u['qword'] === 'q:how' && array_intersect($verbs, array_keys($this->list('utter.structure'))) !== []) $u['form'] = 'structure';
            elseif ($about === 'self' && $u['qmark'] && $u['qword'] === null && $verbs === [] && $concepts !== []) { $u['form'] = 'yesno'; $u['options'] = [$concepts[0]]; }
            elseif (($sit['mood'] ?? null) === 'imper' || array_filter($sit['verbs'] ?? [], fn($v) => str_starts_with((string)($v['grams'][0] ?? ''), 'imper'))) {
                foreach ($concepts as $c) if (isset($this->list('utter.faculty')[$c])) { $u['form'] = 'faculty'; $u['focus'] = $c; $u['move'] = $this->list('utter.faculty')[$c]; break; }
            }
        }
        // Обещание рассказать в ответ на приглашение Риты («Если знаю, расскажу»).
        if ($u['form'] === 'other' && !$u['qmark'] && isset($this->list('utter.invite')[(string)($ctx['last_query'] ?? '')])
            && array_filter($sit['verbs'] ?? [], fn($v) => isset($this->list('utter.promise')[$v['lemma']]) && array_intersect((array)($v['grams'] ?? []), ['1s', '1p']) !== []) !== []) $u['form'] = 'promise';
        // Предпосылки вопроса: признак-понятие при предмете («восьмёрка зелёного цвета», «какого цвета восьмёрка») — вопрос
        // считает, что у предмета этот признак есть. Сверка — связь lacks у предмета или его рода.
        if ($u['qmark'] || $u['qword'] !== null) foreach ($concepts as $p) {
            if (!$this->world->isa($p, 'obj:feature')) continue;
            foreach ($concepts as $x) {
                if ($x === $p || $this->world->isa($x, 'obj:feature')) continue;
                $u['presup'][] = ['subj' => $x, 'rel' => 'has_prop', 'obj' => $p, 'holds' => $this->lacks($x, $p) === null, 'genus' => $this->lacks($x, $p)];
            }
        }
        if ($u['form'] === 'other' && array_filter($u['presup'], fn($pr) => !$pr['holds']) !== []) $u['form'] = 'presup';
        // «Что такое знать?» — определение действия: вопрос «что такое» и глагол в начальной форме, у которого есть понятие.
        if ($u['form'] === 'other' && $u['qword'] === 'q:what' && ($sit['such'] ?? 'no') === 'yes' && $concepts === []) {
            foreach ($sit['verbs'] ?? [] as $v) if (is_string($v['concept'] ?? null) && $this->world->concept((string)$v['concept']) !== null && in_array('inf', (array)($v['grams'] ?? []), true)) { $u['form'] = 'define_act'; $u['focus'] = (string)$v['concept']; break; }
        }
        // Время по часам: «12 часов дня», «2 часа дня» — число, час и часть суток; вторая часть суток в той же реплике
        // («2 часа дня вечером») — предпосылка, что они совпадают. Часть суток по часу — таблица time.daypart.
        $parts = $this->list('utter.daypart');
        foreach ($words as $i => $w) {
            if ($w['pos'] !== 'NUM' || !preg_match('/^\d{1,2}$/', $w['word']) || ($words[$i + 1]['lemma'] ?? '') !== 'час' || !isset($parts[$words[$i + 2]['lemma'] ?? ''])) continue;
            $n = (int)$w['word']; $part = $parts[$words[$i + 2]['lemma']];
            $hour = self::hour24($n, $part);
            if ($hour === null) break;
            $actual = $this->branch?->decide('time.daypart', ['hour' => $hour])['value'] ?? $part;
            $other = null;
            foreach ($words as $j => $x) if ($j !== $i + 2 && isset($parts[$x['lemma']]) && $parts[$x['lemma']] !== $actual) { $other = $parts[$x['lemma']]; break; }
            $u['clock'] = ['said' => $w['word'] . ' ' . $words[$i + 1]['word'] . ' ' . $words[$i + 2]['word'], 'hour' => $hour, 'part' => $actual, 'other' => $other];
            if ($u['form'] === 'other') $u['form'] = 'clock';
            break;
        }
        $u['focus'] ??= $concepts[0] ?? null;
        return $u;
    }

    /** Час суток по часам и части суток: «2 часа дня» → 14, «12 часов дня» → 12, «12 ночи» → 0, «11 вечера» → 23. */
    private static function hour24(int $n, string $part): ?int
    {
        if ($n < 1 || $n > 12) return null;
        return match ($part) {
            'morning' => $n % 12,
            'day' => $n === 12 ? 12 : ($n < 6 ? $n + 12 : $n),
            'evening' => $n === 12 ? 0 : $n + 12,
            'night' => $n === 12 ? 0 : ($n >= 9 ? $n + 12 : $n),
            default => null,
        };
    }

    /** Ближайшее понятие группы от слова i в сторону dir (по словам дерева): «интеллект» ← или → «база данных». */
    private function nearestConcept(array $nps, array $words, int $i, int $dir): ?string
    {
        for ($j = $i + $dir; $j >= 0 && $j < count($words); $j += $dir) {
            if ($words[$j]['pos'] !== 'NOUN') { if ($words[$j]['pos'] === 'PUNCT') return null; continue; }
            // Слово дерева → его группа: группа, чья голова — лемма этого слова.
            foreach ($nps as $n) if (($n['head'] ?? null) === $words[$j]['lemma'] && is_string($n['concept'] ?? null) && !str_starts_with((string)$n['concept'], 'ptr:')) return (string)$n['concept'];
            return null;
        }
        return null;
    }

    /** Род предмета, у которого записано отсутствие признака: восьмёрка → цифра (у цифры нет цвета). */
    private function lacks(string $x, string $p): ?string
    {
        foreach ([$x, ...$this->world->genera($x)] as $g) foreach ($this->world->relations($g, 'lacks') as $r) if ($r['obj'] === $p || $this->world->isa($p, (string)$r['obj'])) return $g === $x ? ($this->world->genus($x) ?? $x) : $g;
        return null;
    }

    /** Текст реплики до вопроса о ней: «Раз, раз, раз, проверка связи, о чём я говорю?» → «Раз, раз, раз, проверка связи». */
    private static function said(array $words): string
    {
        $out = [];
        foreach ($words as $w) {
            if ($w['class'] === 'question' || $w['pos'] === 'PREP' && $out !== [] && end($out) === ',') break;
            $out[] = $w['word'];
        }
        while ($out !== [] && in_array(end($out), [',', '.', '—', '-'], true)) array_pop($out);
        return (string)preg_replace('/\s+([,.!?])/u', '$1', implode(' ', $out));
    }

    /**
     * Вложенный вопрос: глагол utter.embed («знаешь», «скажи», «объясни»), запятая, затем вопросительное слово — вопрос
     * после запятой. → текст вложенного вопроса с «?» или null.
     */
    public function inner(array $sit): ?string
    {
        $words = self::words($sit);
        foreach ($words as $i => $w) {
            if ($w['pos'] !== 'VERB' || !isset($this->list('utter.embed')[$w['lemma']])) continue;
            for ($j = $i + 1; $j < count($words); $j++) {
                if ($words[$j]['pos'] === 'PUNCT' && $words[$j]['word'] === ',') {
                    if (($words[$j + 1]['class'] ?? '') !== 'question') return null;
                    $rest = array_map(fn($x) => $x['word'], array_slice($words, $j + 1));
                    while ($rest !== [] && preg_match('/^[.!?]$/u', (string)end($rest))) array_pop($rest);
                    $q = (string)preg_replace('/\s+([,.!?])/u', '$1', implode(' ', $rest));
                    return $q === '' ? null : mb_strtoupper(mb_substr($q, 0, 1)) . mb_substr($q, 1) . '?';
                }
                if (in_array($words[$j]['pos'], ['VERB', 'NOUN'], true)) break;   // глагол со своим дополнением — не вложенный вопрос
            }
        }
        return null;
    }

    /**
     * Ответ из конструкции. query — ход, выбранный прежним путём: если он уже отвечает по существу (live о себе,
     * imagine с предметом), конструкция не вмешивается.
     */
    public function answer(array $u, string $query): ?array
    {
        $one = fn(string $kind, array $roles = [], array $values = [], string $status = 'known', array $proof = []) =>
            ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => $proof];
        $genus = $this->world->genus(self::SELF);
        // Системный взгляд на саму Риту («как ты устроена», «из чего ты состоишь») — её устройство по частям.
        if ($u['about'] === 'self' && $query === 'sys') $u['form'] = 'structure';
        $claims = [];
        if (isset($u['idiom'])) $claims[] = $one((string)$u['idiom']);
        if (isset($u['echo']) && $u['echo'] !== '') $claims[] = $one('echo', [], ['said' => $u['echo']]);
        if ($claims !== []) return ['form' => 'idiom', 'claims' => $claims];
        // Время по часам — ответ на вопрос о нём или на противоречие; «встретимся в 7 вечера» — не вопрос.
        if (isset($u['clock']) && ($u['qmark'] || $u['qword'] !== null || $u['clock']['other'] !== null)) $u['form'] = 'clock';
        elseif ($u['form'] === 'clock') return null;

        switch ($u['form']) {
            case 'alt':
            case 'yesno':
                // Кто такая Рита — только связкой без глагола: «ты любишь кошек или собак?» — о предпочтении, прежний ход.
                if ($u['about'] !== 'self' || !empty($u['verbs']) || ($u['form'] === 'yesno' && $query !== 'none')) return null;
                $is = $part = $not = [];
                foreach ($u['options'] as $o) {
                    if ($this->world->isa(self::SELF, $o)) $is[] = $o;
                    elseif ($this->partOfSelf($o)) $part[] = $o;
                    else $not[] = $o;
                }
                // Имя — самый точный род Риты под вариантом: «интеллект» → «искусственный интеллект».
                foreach ($is as $o) {
                    $name = $o;
                    foreach (array_keys($this->world->ancestors(self::SELF)) as $g) if ($g !== $genus && $g !== $o && $this->world->isa($g, $o)) { $name = $g; break; }
                    $claims[] = $one('self_is', ['item' => $name, 'genus' => $genus], [], 'known', ["isa:self:rita|{$o}"]);
                }
                foreach ($part as $o) $claims[] = $one('self_part', ['item' => $o], [], 'known', ["rita_relation:self:rita|has_part|{$o}"]);
                if ($is === [] && $part === [] && count($not) === 2) $claims[] = $one('self_neither', ['a' => $not[0], 'b' => $not[1], 'genus' => $genus]);
                elseif ($is === [] && $part === [] && count($not) === 1) $claims[] = $one('self_not', ['item' => $not[0], 'genus' => $genus]);
                // Варианты — виды человека (пол): Рита говорит о себе в женском роде, хотя она не человек.
                if ($is === [] && $not !== [] && array_filter($not, fn($o) => $this->world->isa($o, 'obj:human')) !== []) {
                    $name = (string)($this->world->concept(self::SELF)['head'] ?? '');
                    if ($name !== '') $claims[] = $one('self_gender', [], ['name' => mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1)]);
                }
                return $claims !== [] ? ['form' => $u['form'], 'claims' => $claims] : null;
            case 'own':
                // Запись устройства Риты, начинающаяся с имени: «память — база данных: …»; нет такой — прежний путь.
                $f = mb_strtolower((string)$u['focus']);
                $stem = mb_substr($f, 0, max(3, mb_strlen($f) - 1));   // «рука» — «руки»: основа без последней буквы
                foreach ($this->world->essence(self::SELF) as $e) {
                    $note = (string)$e['note_ru'];
                    $first = (string)strtok(mb_strtolower($note), ' ');
                    if ($e['kind'] !== 'structure' || $f === '' || !str_starts_with($first, $stem) || mb_strlen($first) > mb_strlen($f) + 1) continue;
                    return ['form' => 'own', 'claims' => [$one('self_own', ['theme' => self::SELF], ['note' => $note], 'known', ['rita_essence:self:rita#' . $e['n']])]];
                }
                return null;
            case 'structure':
                $notes = array_values(array_filter($this->world->essence(self::SELF), fn($e) => $e['kind'] === 'structure'));
                if ($notes === []) return null;
                return ['form' => 'structure', 'claims' => [$one('self_structure', ['theme' => self::SELF], ['note' => implode('; ', array_map(fn($e) => (string)$e['note_ru'], $notes))], 'known',
                    array_map(fn($e) => 'rita_essence:self:rita#' . $e['n'], $notes))]];
            case 'faculty':
                // «Запусти воображение» без предмета — спросить, что представить; с предметом — прежний ход imagine.
                if (($u['move'] ?? null) === 'imagine' && $query !== 'imagine') return ['form' => 'faculty', 'claims' => [$one('faculty_imagine', ['theme' => (string)$u['focus']])]];
                return null;
            case 'clock':
                $c = $u['clock'];
                $hhmm = sprintf('%02d:00', $c['hour']);
                $out = [$one($c['hour'] === 12 ? 'clock_noon' : ($c['hour'] === 0 ? 'clock_midnight' : 'clock_is'), [], ['said' => $c['said'], 'time' => $hhmm])];
                if ($c['other'] !== null) {
                    $title = fn(string $p) => (string)($this->mem->value("SELECT note_ru FROM rita_order WHERE tbl = 'utter.daypart_title' AND version = 1 AND key_name = ?", [$p]) ?? $p);
                    $out[] = $one('clock_conflict', [], ['part' => $title($c['part']), 'other' => $title($c['other'])]);
                }
                return ['form' => 'clock', 'claims' => $out];
            case 'define_act':
                // Своя суть действия, не рода: «думать» не определяется как «действие — то, что делают».
                $ess = array_values(array_filter($this->world->essence((string)$u['focus']), fn($e) => $e['kind'] === 'essential' && $e['concept'] === $u['focus']));
                if ($ess === []) return null;
                $note = (string)$ess[0]['note_ru'];
                return ['form' => 'define_act', 'claims' => [$one('define_act', ['theme' => (string)$u['focus']], ['note' => mb_strtoupper(mb_substr($note, 0, 1)) . mb_substr($note, 1)], 'known',
                    ['rita_essence:' . $u['focus'] . '#' . $ess[0]['n']])]];
            case 'promise':
                return ['form' => 'promise', 'claims' => [$one('promise_ok')]];
            case 'presup':
                foreach ($u['presup'] as $pr) if (!$pr['holds']) return ['form' => 'presup', 'claims' => [$one('presup_lacks', ['theme' => $pr['subj'], 'prop' => $pr['obj'], 'genus' => $pr['genus']], [], 'known',
                    ["rita_relation:{$pr['genus']}|lacks|{$pr['obj']}"])]];
                return null;
        }
        return null;
    }

    /** Понятие — часть Риты (её память, мышление) или вид такой части. */
    private function partOfSelf(string $o): bool
    {
        foreach ($this->world->relations(self::SELF, 'has_part') as $r) if ($r['obj'] === $o || $this->world->isa((string)$r['obj'], $o)) return true;
        return false;
    }
}
