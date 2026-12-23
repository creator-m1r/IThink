<?php
declare(strict_types=1);

/**
 * Понимание текста (Rita/docs/27-UNDERSTANDING.md): разобранное предложение (RitaSentence) → связи картины мира.
 *
 * Каждое повествовательное предложение раскладывается на рамки «о чём — какая связь — с чем»:
 *
 *   связка        «Банкетка — это скамья без спинки»       → lacks(банкетка, спинка)
 *   у X есть Y    «У банкетки четыре ножки и сиденье»      → has_part(банкетка, ножка ×4), has_part(банкетка, сиденье)
 *   у X нет Y     «У табурета нет спинки»                  → lacks(табурет, спинка)
 *   глагол        «Пуфик делают из поролона и ткани»       → made_of(пуфик, поролон), made_of(пуфик, ткань)
 *   оборот        «… соединяет детали с помощью сварки»    → instrument: сварку используют, чтобы соединять
 *   умение        «Сварщик соединяет детали»               → can(сварщик, соединять)
 *   личное        «Мой брат Олег работает сварщиком»       → о собеседнике: брат — Олег, сварщик
 *
 * Какой предлог и глагол дают какую связь — данные rita_extract_rule (Rita/kb/93-brain-understand.sql); здесь —
 * только порядок разбора. Рамки ничего не пишут: запись с метками — RitaLearn::store.
 */
final class RitaExtract
{
    /** @var array<string, list<array<string, mixed>>> схема → строки правил */
    private array $rules = [];

    public function __construct(private RitaMemory $mem)
    {
        foreach ($mem->rows('SELECT * FROM rita_extract_rule ORDER BY scheme, ord') as $r) $this->rules[(string)$r['scheme']][] = $r;
        // Выученные на примерах учителя (D-184m) — после своих: своё правило того же глагола, предлога и падежа важнее.
        try {
            $have = [];
            foreach ($this->rules as $sch => $rs) foreach ($rs as $r) $have["{$sch}|{$r['head']}|{$r['prep']}|{$r['gram']}"] = true;
            foreach ($mem->rows("SELECT scheme, head, prep, gram, rel, theme FROM rita_extract_learn WHERE status = 'active' ORDER BY support DESC") as $r)
                if (!isset($have["{$r['scheme']}|{$r['head']}|{$r['prep']}|{$r['gram']}"])) { $this->rules[(string)$r['scheme']][] = $r + ['ord' => 100, 'note_ru' => 'выучено']; $have["{$r['scheme']}|{$r['head']}|{$r['prep']}|{$r['gram']}"] = true; }
        } catch (Throwable) { /* таблицы ещё нет */ }
    }

    /**
     * Понятие зависимого слова по связи: из всех понятий с этим главным словом — вид рода из rita_order
     * extract.obj_genus («сделан из дерева» — древесина, а не растение). Нет подходящего — null (как было).
     */
    public static function senseFor(RitaMemory $mem, RitaWorld $world, string $rel, string $head): ?string
    {
        $genus = $mem->value("SELECT dir FROM rita_order WHERE tbl = 'extract.obj_genus' AND version = 1 AND key_name = ?", [$rel]);
        if ($genus === null) return null;
        foreach ($world->byHead($head) as $c) if ($world->isa($c, (string)$genus)) return $c;
        return null;
    }

    /**
     * → list<{theme: array (группа), rel: string, obj: ?array (группа), act: ?string (лемма глагола), qty: ?int,
     *         how: string, personal: ?string (кто из близких собеседника: «брат»; '' — сам собеседник)}>
     */
    /**
     * Главный глагол (D-226l): при вспомогательном («может происходить», «научились обрабатывать», «помогает определить»;
     * rita_order extract.aux) — инфинитив за ним, иначе сказуемое.
     */
    public function mainVerb(array $sit): string
    {
        $verb = (string)$sit['verb'];
        static $aux = null;
        $aux ??= array_flip(array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'extract.aux' AND version = 1"), 'key_name'));
        if (!isset($aux[$verb])) return $verb;
        foreach ($sit['verbs'] as $v) if ((string)$v['lemma'] !== $verb && in_array('inf', (array)($v['grams'] ?? []), true)) return (string)$v['lemma'];
        return $verb;
    }

    public function frames(array $sit): array
    {
        if ($sit['qmark'] === 'yes' || $sit['qword'] !== null || $sit['words'] < 3 || $this->rules === []) return [];
        $nps = $this->coordinate($sit);
        $lemmas = array_filter(array_column($sit['readings'], 'lemma'));
        $out = [];
        $role = function (string $r) use ($nps): ?int { foreach ($nps as $i => $n) if (($n['role'] ?? '') === $r) return $i; return null; };
        $fits = fn(array $np, array $rule) => (string)($np['prep'] ?? '') === (string)$rule['prep'] && in_array($rule['gram'], (array)$np['cases'], true);
        // Множественное число зависимого слова («без ножек») — чтобы и в ответе было «нет ножек».
        $plural = function (?array $np) use ($sit): bool {
            foreach ($sit['readings'] as $r) if ($np !== null && ($r['lemma'] ?? null) === $np['head'] && $r['gram'] !== []) return array_filter($r['gram'], fn($g) => !str_ends_with((string)$g, '_pl')) === [];
            return false;
        };
        $add = function (array $theme, string $rel, ?array $obj, string $how, ?string $act = null) use (&$out, $plural) {
            $qty = is_array($obj['num'] ?? null) && (int)($obj['num'][1] ?? 1) === 1 ? (int)$obj['num'][0] : null;
            $out[] = ['theme' => $theme, 'rel' => $rel, 'obj' => $obj, 'act' => $act, 'qty' => $qty, 'how' => $how, 'personal' => null, 'plural' => $plural($obj)];
        };

        // Цель: «Чтобы повесить полку, нужны дрель и дюбели» — нужное служит действию цели (с его дополнением).
        $words = array_map(fn($r) => mb_strtolower((string)$r['word']), $sit['readings']);
        $needW = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'need.words' AND version = 1"), 'key_name');
        $needAt = null;
        foreach ($sit['readings'] as $k => $r) if (in_array($r['lemma'] ?? '', $needW, true) || in_array(mb_strtolower((string)$r['word']), $needW, true)) { $needAt = $k; break; }
        if (in_array('чтобы', $words, true) && $needAt !== null) {
            $verb = null;
            foreach ($sit['verbs'] as $v) if (in_array('inf', (array)$v['grams'], true)) { $verb = (string)$v['lemma']; break; }
            $pos = $this->positions($nps, $sit['readings']);
            $goalObj = null;
            foreach ($nps as $i => $n) if (($pos[$i] ?? 99) < $needAt && $n['prep'] === null && in_array('acc', (array)$n['cases'], true)) { $goalObj = $n; break; }
            if ($verb !== null) foreach ($nps as $i => $n) {
                if (($pos[$i] ?? -1) <= $needAt || $n['prep'] !== null || !in_array('nom', (array)$n['cases'], true)) continue;
                $pl = false;
                foreach ($sit['readings'] as $rd) if (($rd['lemma'] ?? null) === $n['head'] && $rd['gram'] !== []) { $pl = array_filter($rd['gram'], fn($g) => !str_ends_with((string)$g, '_pl')) === []; break; }
                $out[] = ['theme' => $n, 'rel' => 'used_for', 'obj' => null, 'act' => $verb, 'act_obj' => $goalObj, 'qty' => null, 'how' => 'extract.purpose', 'personal' => null, 'plural' => $pl];
            }
            return $out;
        }
        if ($sit['copula'] === 'yes' && ($l = $role('left')) !== null) {
            // Связка: предложные группы и признаки-места говорят о левой части («скамья без спинки» — у банкетки нет спинки).
            $deps = [];
            foreach ($nps as $i => $n) { if ($i !== $l && $n['prep'] !== null) $deps[] = $n; foreach ($n['attrs'] ?? [] as $a) $deps[] = $a; }
            foreach ($deps as $d) foreach ($this->rules['copula_attr'] ?? [] as $r) if ($fits($d, $r)) { $add($nps[$l], (string)$r['rel'], $d, "extract.copula:{$r['prep']}"); break; }
        } elseif (($o = $role('owner')) !== null && in_array($sit['verb'], [null, 'есть', 'быть', 'иметься'], true)) {
            // «У X есть Y и Z», «у X четыре ножки»; с «нет» — чего у X нет.
            // «Нет» первым словом — частица несогласия («Нет, у паука восемь ног»), а не отрицание обладания (E-219m).
            $neg = in_array('нет', $lemmas, true) && array_search('нет', array_values($lemmas), true) !== 0;
            foreach ($nps as $i => $n) {
                if ($i === $o || $n['prep'] !== null || $n['kind'] === 'name') continue;
                foreach ($this->rules[$neg ? 'owner_neg' : 'owner'] ?? [] as $r) if (in_array($r['gram'], (array)$n['cases'], true)) { $add($nps[$o], (string)$r['rel'], $n, $neg ? 'extract.owner_neg' : 'extract.owner'); break; }
            }
        } elseif ($sit['verb'] !== null) {
            $verb = $this->mainVerb($sit);
            $vrules = array_values(array_filter($this->rules['verb'] ?? [], fn($r) => $r['head'] === $verb));
            $subj = $role('subj') ?? $role('left');
            $used = [];
            foreach ($vrules as $r) {
                // О чём связь: подлежащее или дополнение («пуфик делают из…» — подлежащего нет, тема — винительный).
                $t = $r['theme'] === 'obj' ? ($role('obj') ?? ($subj !== null && in_array('acc', (array)$nps[$subj]['cases'], true) ? $subj : null)) : $subj;
                if ($t === null) continue;
                foreach ($nps as $i => $n) {
                    if ($i === $t || isset($used[$i]) || !$fits($n, $r)) continue;
                    $add($nps[$t], (string)$r['rel'], $n, "extract.verb:{$verb}:{$r['prep']}:{$r['gram']}", $verb);
                    $used[$i] = true;
                }
            }
            // Обороты: «с помощью сварки» — группа после слова оборота — орудие действия.
            foreach ($nps as $i => $n) foreach ($this->rules['phrase'] ?? [] as $r) {
                if ($n['head'] !== $r['head'] || (string)$n['prep'] !== (string)$r['prep'] || !isset($nps[$i + 1]) || $nps[$i + 1]['prep'] !== null) continue;
                if ($subj !== null) $add($nps[$subj], (string)$r['rel'], $nps[$i + 1], "extract.phrase:{$r['prep']}_{$r['head']}", $verb);
                $used[$i] = $used[$i + 1] = true;
            }
            // Любой другой глагол настоящего времени о подлежащем-роде — умение; творительный без предлога — орудие.
            // Возвратный глагол («скульптуры хранятся») — не умение, а то, что с предметом делают: остаётся рассказом.
            $present = in_array((string)$sit['verb_gram'], ['3s', '3p'], true);
            $reflexive = (bool)preg_match('/(ся|сь)$/u', $verb);
            if ($vrules === [] && $present && !$reflexive && $subj !== null && !in_array($verb, RitaScene::LOCATE, true)) {
                $sv = $this->rules['svo'] ?? [];
                foreach ($sv as $r) if ($r['rel'] === 'can') { $add($nps[$subj], 'can', null, 'extract.svo', $verb); break; }
                foreach ($nps as $i => $n) {
                    if ($i === $subj || isset($used[$i]) || $n['prep'] !== null) continue;
                    // Орудие — неодушевлённое: «руководит пекарем» — не орудие.
                    $anim = (int)(($this->mem->row('SELECT anim FROM rita_lex WHERE lemma = ? LIMIT 1', [(string)$n['head']]) ?? [])['anim'] ?? 0);
                    if ($anim === 1) continue;
                    foreach ($sv as $r) if ($r['rel'] === 'instrument' && $n['cases'] === [$r['gram']]) $add($nps[$subj], 'instrument', $n, 'extract.svo:ins', $verb);
                }
                // Дополнение «кого? что?» — то, что с вещью делают: «повар жарит рыбу» — рыбу жарят (undergoes).
                // С «чтобы» дополнение может быть у глагола цели («приезжают, чтобы смотреть картины») — не довод.
                $purpose = in_array('чтобы', array_map(fn($r) => mb_strtolower((string)($r['word'] ?? '')), $sit['readings']), true);
                if (!$purpose) foreach ($nps as $i => $n) {
                    if ($i === $subj || isset($used[$i]) || $n['prep'] !== null || ($n['kind'] ?? 'word') !== 'word' || !in_array('acc', (array)$n['cases'], true)) continue;   // подлежащее уже найдено: «тарелки» — вин.
                    $add($n, 'undergoes', $n, 'extract.svo:acc', $verb);
                    // Число — по формам винительного: «тарелки» (род. ед. или вин. мн.) — здесь вин. мн., «тарелки моют».
                    foreach ($sit['readings'] as $rd) if (($rd['lemma'] ?? null) === $n['head'] && ($acc = array_filter((array)$rd['gram'], fn($g) => str_starts_with((string)$g, 'acc_'))) !== []) {
                        $out[count($out) - 1]['plural'] = array_filter($acc, fn($g) => !str_ends_with((string)$g, '_pl')) === [];
                        break;
                    }
                }
            }
        }
        // «X является (неотъемлемой) частью Y», «X — часть Y», «X служит элементом Y» — X входит в Y (слова — rita_extract_rule
        // со схемой part_word: часть, элемент, компонент, звено, деталь).
        $partWords = array_map(fn($r) => (string)$r['head'], $this->rules['part_word'] ?? []);
        if ($partWords !== [] && ($sit['copula'] === 'yes' || in_array((string)$sit['verb'], ['являться', 'быть', 'служить', 'стать', 'становиться'], true))) {
            $subj = $role('subj') ?? $role('left');
            foreach ($nps as $i => $n) {
                if ($i === $subj || !in_array((string)$n['head'], $partWords, true) || !isset($nps[$i + 1])) continue;
                $whole = $nps[$i + 1];
                // «частью большинства компьютеров» — целое после слова количества.
                if (in_array((string)$whole['head'], ['большинство', 'множество', 'ряд', 'несколько', 'много', 'масса', 'группа'], true) && isset($nps[$i + 2]) && $nps[$i + 2]['prep'] === null) $whole = $nps[$i + 2];
                if ($whole['prep'] !== null || !in_array('gen', (array)$whole['cases'], true) || $subj === null) continue;
                $add($nps[$subj], 'part_of', $whole, "extract.part_word:{$n['head']}");
                break;
            }
        }
        return $this->personal($out, $nps, $sit);
    }

    /** Место главного слова каждой группы в предложении — по порядку чтений. → [индекс группы => индекс чтения] */
    private function positions(array $nps, array $rd): array
    {
        $pos = []; $from = 0;
        foreach ($nps as $i => $n) for ($k = $from; $k < count($rd); $k++) {
            if (($rd[$k]['lemma'] ?? null) === $n['head'] || mb_strtolower((string)$rd[$k]['word']) === mb_strtolower((string)$n['head'])) { $pos[$i] = $k; $from = $k + 1; break; }
        }
        return $pos;
    }

    /**
     * Однородные члены: «из поролона и ткани» — вторая группа без предлога берёт предлог и падеж первой, если союз «и»
     * есть и падеж подходит.
     */
    private function coordinate(array $sit): array
    {
        $nps = $sit['nps'];
        $rd = $sit['readings'];
        if (!in_array('и', array_column($rd, 'lemma'), true)) return $nps;
        // Место главного слова каждой группы в предложении — по порядку чтений.
        $pos = []; $from = 0;
        foreach ($nps as $i => $n) {
            for ($k = $from; $k < count($rd); $k++) {
                if (($rd[$k]['lemma'] ?? null) === $n['head'] || mb_strtolower((string)$rd[$k]['word']) === mb_strtolower((string)$n['head'])) { $pos[$i] = $k; $from = $k + 1; break; }
            }
        }
        foreach ($nps as $i => $n) {
            if ($i === 0 || $n['prep'] !== null || $n['kind'] === 'name' || !isset($pos[$i], $pos[$i - 1])) continue;
            $p = $nps[$i - 1];
            if ($p['prep'] === null) continue;
            // Между группами — союз «и» и только признаки второй («из поролона и плотной ткани»).
            $between = array_slice($rd, $pos[$i - 1] + 1, $pos[$i] - $pos[$i - 1] - 1);
            if (($between[0]['lemma'] ?? null) !== 'и' || array_filter(array_slice($between, 1), fn($r) => !in_array($r['pos'] ?? '', ['ADJ', 'NUM', 'PRON'], true)) !== []) continue;
            $case = $p['cases'][0] ?? null;
            if ($case !== null && in_array($case, (array)$n['cases'], true)) { $nps[$i]['prep'] = $p['prep']; $nps[$i]['cases'] = [$case]; $nps[$i]['role'] = $p['role'] ?? null; }
        }
        return $nps;
    }

    /**
     * Личное: тема с притяжательным («мой брат») или сам собеседник («я») — рамки становятся знанием о собеседнике,
     * а не о мире; имя рядом («брат Олег») — тоже.
     */
    private function personal(array $frames, array $nps, array $sit): array
    {
        $poss = array_map(fn($r) => (string)$r['head'], $this->rules['possessive'] ?? []);
        $who = function (array $np) use ($poss): ?string {
            if (($np['concept'] ?? null) === 'ptr:speaker') return '';
            foreach ($np['mods'] ?? [] as $m) if (in_array($m['lemma'] ?? '', $poss, true)) return (string)$np['head'];
            return null;
        };
        foreach ($frames as &$f) $f['personal'] = $who($f['theme']);
        unset($f);
        // «Мой брат — сварщик»: связка о близком — кто он.
        if ($sit['copula'] === 'yes') {
            $l = null; $r = null;
            foreach ($nps as $n) { if (($n['role'] ?? '') === 'left') $l = $n; if (($n['role'] ?? '') === 'right') $r = $n; }
            if ($l !== null && $r !== null && ($w = $who($l)) !== null) $frames[] = ['theme' => $l, 'rel' => 'is', 'obj' => $r, 'act' => null, 'qty' => null, 'how' => 'extract.copula', 'personal' => $w];
        }
        // «Мой брат Олег …» — имя сразу после близкого.
        foreach ($nps as $i => $n) {
            $w = $who($n);
            if ($w === null || $w === '' || ($nps[$i + 1]['kind'] ?? '') !== 'name') continue;
            $frames[] = ['theme' => $n, 'rel' => 'name', 'obj' => $nps[$i + 1], 'act' => null, 'qty' => null, 'how' => 'extract.name', 'personal' => $w];
        }
        // Место работы личного — одним «местом» ниже, без отдельной связи works_in («брат работает на заводе»).
        $frames = array_values(array_filter($frames, fn($f) => !($f['personal'] !== null && $f['rel'] === 'works_in')));
        // Где близкий работает или живёт: «на заводе», «в Казани» — место при личном глаголе.
        foreach ($frames as $f) if ($f['personal'] !== null && in_array($f['rel'], ['works_as', 'lives_in'], true)) {
            foreach ($nps as $n) if (($n['role'] ?? '') === 'location' && $n !== $f['obj']) {
                $frames[] = ['theme' => $f['theme'], 'rel' => 'place', 'obj' => $n, 'act' => null, 'qty' => null, 'how' => 'extract.place', 'personal' => $f['personal']];
                break 2;
            }
        }
        return $frames;
    }
}
