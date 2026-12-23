<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Почему и чем похожи: объяснение, цепочка родов, сравнение, аналогия, догадка, второе мнение.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkExplain
{
    private function analogyClaim(string $c, string $rel): ?array
    {
        // Соседи — виды рода и рода выше; голос соседа весит его сходством с понятием: общие связи (части, умения,
        // назначение, пища…) и ближайший род. Кит ближе к дельфину (плавает, плавники), чем к волку, хоть оба млекопитающие.
        $feat = function (string $x) use ($rel): array {
            $f = [];
            foreach ($this->mem->rows("SELECT rel, obj FROM rita_relation WHERE subj = ? AND rel NOT IN ('is_a', 'disjoint', ?)", [$x, $rel]) as $r) $f["{$r['rel']}|{$r['obj']}"] = true;
            return $f;
        };
        $mine = $feat($c);
        // Ступени рода — по очереди, не выше двух: ближайший род, у видов которого поле известно, решает; выше прямого рода
        // голосуют только соседи с общими связями (иначе пчела «ест мышей», как сова). Значение — у трёх соседей и больше
        // и не меньше 40% голосов; нет такого — честное «не знаю».
        $top = []; $who = [];
        foreach (array_slice(array_keys($this->world->ancestors($c)), 0, 2) as $up => $anc) {
            $freq = []; $votes = []; $who = [];
            foreach ($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND status IN ('kb', 'confirmed') AND subj <> ? LIMIT 80", [$anc, $c]) as $r) {
                $sb = (string)$r['subj'];
                $os = array_column($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = ? AND status IN ('kb', 'confirmed')", [$sb, $rel]), 'obj');
                if ($os === []) continue;
                $theirs = $feat($sb);
                $shared = count(array_intersect_key($mine, $theirs));
                if ($up > 0 && $shared === 0) continue;
                $sim = 1 + 2 * $shared / max(1, min(count($mine), count($theirs)));
                foreach (array_unique($os) as $o) { $freq[(string)$o] = ($freq[(string)$o] ?? 0) + $sim; $votes[(string)$o] = ($votes[(string)$o] ?? 0) + 1; $who[(string)$o][$sb] = $sim; }
            }
            if ($freq === []) continue;
            $total = array_sum($freq);
            arsort($freq);
            $top = array_keys(array_filter($freq, fn($wt, $o) => ($votes[$o] ?? 0) >= self::ANALOGY_VOTES && $wt >= self::ANALOGY_SHARE * $total, ARRAY_FILTER_USE_BOTH));
            break;
        }
        foreach ($who as &$ws) arsort($ws); unset($ws);
        foreach ($who as $o => $ws) $who[$o] = array_keys($ws);
        $top = array_values(array_filter($top, fn($o) => $this->world->concept($o) !== null && $o !== $c && !$this->world->isa($c, $o) && $this->world->linkTypeOk($c, $rel, $o)));
        if ($top === []) return null;
        $top = array_slice($top, 0, 3);
        $X = $this->speak->phrase($c, 'nom');
        $ph = fn(string $o, string $case) => $this->speak->phrase($o, $case);
        $list = fn(string $case) => self::andList(array_map(fn($o) => $ph($o, $case), $top));
        $g = ($this->world->concept($c)['gender'] ?? null) ?: 'm';
        $need = ['f' => 'нужна', 'n' => 'нужно'][$g] ?? 'нужен';
        $loc = fn() => $this->word->placePrep((string)($this->world->concept($top[0])['head'] ?? '')) . ' ' . $list('loc');
        $text = match ($rel) {
            'lives_in' => "{$X} живёт {$loc()}",
            'eats' => "{$X} питается " . $list('ins'),
            'works_in' => "{$X} работает {$loc()}",
            'made_of' => "{$X} делают из " . $list('gen'),
            'made_from' => "{$X} состоит из " . $list('gen'),
            'has_part' => 'у ' . $ph($c, 'gen') . ' есть ' . $list('nom'),
            'used_for' => str_starts_with($top[0], 'act:') ? "{$X} {$need}, чтобы " . self::andList(array_map(fn($o) => (string)($this->world->concept($o)['head'] ?? $o), $top)) : "{$X} {$need} для " . $list('gen'),
            'can' => "{$X} умеет " . self::andList(array_map(fn($o) => (string)($this->world->concept($o)['head'] ?? $o), $top)),
            'uses_tool' => "{$X} использует " . $list('acc'),
            default => null,
        };
        if ($text === null) return null;
        $like = self::andList(array_map(fn($sb) => $ph($sb, 'gen'), array_slice($who[$top[0]], 0, 3)));
        $proof = array_map(fn($sb) => "rita_relation:{$sb}|{$rel}|{$top[0]}", array_slice($who[$top[0]], 0, 3));
        return ['kind' => 'sys_text', 'roles' => [], 'values' => ['text' => "Точно не знаю. Наверное, {$text}: так у похожих — у {$like}"], 'status' => 'hypothesis', 'proof' => $proof];
    }

    /**
     * Главная узнанная сущность реплики — основа догадки, когда фраза целиком не понята. Порядок — предметы раньше
     * свойств и действий, затем по месту в реплике; участники разговора и слова без контейнера не в счёт.
     */
    private function guess(array $sit): ?string
    {
        // Просьба — не вопрос о понятии: «Ответь в двух предложениях» (E-53).
        if ($sit['qmark'] !== 'yes' && $sit['qword'] === null && $this->dialogNotTold((string)($this->rawText ?? ''))) return null;
        $best = null;
        // Значение, уже выбранное связыванием (контекст, роль при глаголе: «ем рыбу» — рыба-еда), важнее первого прочтения.
        foreach ($sit['nps'] as $n) {
            $c = $n['concept'] ?? null;
            if ($n['kind'] !== 'word' || !is_string($c) || $c === self::SELF || str_starts_with($c, 'ptr:') || $this->world->concept($c) === null) continue;
            if ($this->world->concept($c)['class'] === 'object') return $c;
        }
        foreach ($sit['readings'] as $i => $r) {
            $c = $r['concept'] ?? null;
            if (is_string($c) && str_starts_with($c, 'lex:')) $c = $this->world->findByName(substr($c, 4), []);
            if (!is_string($c) || $c === self::SELF || $this->world->concept($c) === null) continue;
            $cls = $this->world->concept($c)['class'];
            if (!in_array($cls, ['object', 'abstract'], true)) continue;
            $rank = [$cls === 'object' ? 0 : 1, $i];
            if ($best === null || $rank < $best[0]) $best = [$rank, $c];
        }
        return $best[1] ?? null;
    }

    /**
     * Вторая линия мысли к описанию сцены — одна живая реплика от себя, по очереди разного вида (счётчик разговора):
     * спросить о недосказанном (цвет предмета, имя животного), рассказать факт о новом, или промолчать, чтобы не
     * перегружать. Порядок видов — rita_order compose.second; уже спрошенное и рассказанное не повторяется.
     */
    private function secondThought(string $session, int $turn, RitaScene $scene, array $ids): array
    {
        $kinds = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'compose.second' AND version = 1 ORDER BY n"), 'key_name');
        if ($kinds === [] || $ids === []) return [];
        $k = (int)($this->wmGet($session, 'count:second') ?? 0);
        $this->wmSet($session, 'count:second', 'count', $turn, (string)($k + 1));
        $this->trace->read('rita_order:compose.second@1');
        $asked = json_decode((string)($this->wmGet($session, 'asked') ?? '[]'), true) ?: [];
        for ($t = 0; $t < count($kinds); $t++) {
            $kind = $kinds[($k + $t) % count($kinds)];
            foreach (array_reverse($ids) as $id) {
                $e = $scene->ents[$id];
                $c = is_string($e['concept']) ? ($this->world->concept($e['concept']) !== null ? $e['concept'] : $this->world->findByName((string)$e['head'], [])) : null;
                $key = $kind . ':' . $id;
                if (in_array($key, $asked, true)) continue;
                if ($kind === 'ask_name' && $c !== null && $this->world->isa($c, 'obj:animal')) {
                    $asked[] = $key; $this->wmSet($session, 'asked', 'expect', $turn, json_encode($asked));
                    return [['kind' => 'ask_pet_name', 'roles' => ['theme' => $this->sayAs($e)], 'values' => ['ent' => $id], 'status' => 'known', 'proof' => []]];
                }
                if ($kind === 'ask_color' && ($e['props'] ?? []) === [] && !($c !== null && ($this->world->isa($c, 'obj:living') || $this->world->isa($c, 'obj:premises')))) {
                    $asked[] = $key; $this->wmSet($session, 'asked', 'expect', $turn, json_encode($asked));
                    return [['kind' => 'ask_color', 'roles' => ['theme' => $this->sayAs($e)], 'values' => ['count' => $e['count'] ?? [1, 1], 'ent' => $id], 'status' => 'known', 'proof' => []]];
                }
                if ($kind === 'fact' && $c !== null) {
                    $told = $this->told($session, $c);
                    foreach ($this->relClaims($c, 'fact', $told) as $f) {
                        $this->wmSet($session, 'told:' . $c, 'told', $turn, json_encode(array_merge($told, [$f['values']['fact']])));
                        $f['kind'] = 'by_the_way';
                        return [$f];
                    }
                }
                if ($kind === 'ask_more') {
                    // Продолжить картину: «А что ещё на столе?» — место, где стоит новая сущность.
                    foreach (array_reverse($scene->links) as $l) {
                        if ($l['a'] !== $id || in_array('ask_more:' . $l['b'], $asked, true)) continue;
                        $asked[] = 'ask_more:' . $l['b']; $this->wmSet($session, 'asked', 'expect', $turn, json_encode($asked));
                        return [['kind' => 'ask_more', 'roles' => [], 'values' => ['place' => $scene->speechOf($l['rel']) + ['concept' => $this->sayAs($scene->ents[$l['b']])], 'ent' => $l['b'], 'rel' => $l['rel']], 'status' => 'known', 'proof' => []]];
                    }
                }
            }
        }
        return [];
    }

    /**
     * Объяснение утверждения прошлого ответа по его статусу знания: выведено — цепочкой связей из доказательства;
     * допущение — почему так обычно; вычислено — с чем сравнила; сказано собеседником — что так было сказано;
     * из памяти — откуда знание.
     */
    private function explainClaim(array $c): array
    {
        $one = fn(string $kind, array $roles = [], array $values = [], string $status = 'known') =>
            ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => []];
        $theme = (string)($c['roles']['theme'] ?? '');
        if ($c['status'] === 'derived' && count($c['proof']) > 1) {
            // Первая унаследованная связь в доказательстве: она и объясняет, откуда знание.
            foreach ($c['proof'] as $addr) {
                if (preg_match('/^rita_relation:([^|]+)\|([a-z_]+)\|(.+)$/', (string)$addr, $m) && $m[2] !== 'is_a' && $m[1] !== $theme) {
                    return $this->explainChain($theme, $m[2], ['obj' => $m[3], 'from' => $m[1], 'proof' => $c['proof']]);
                }
            }
        }
        if ($c['kind'] === 'isa_yes' && isset($c['roles']['genus'])) return $this->explainIsa($theme, (string)$c['roles']['genus']);
        return match ($c['status']) {
            'assumed' => [$one('why_assumed', ['theme' => $theme])],
            'computed' => [$one('why_computed', ['theme' => $theme], ['typical' => (string)($c['values']['typical'] ?? '')])],
            'given', 'candidate' => [$one('why_given', ['theme' => $theme])],
            default => [$one('why_known', ['theme' => $theme])],
        };
    }

    /** Цепочка рода от темы до того, у кого записана связь, и сама связь: «кошка — животное — живое существо — дышит». */
    private function explainChain(string $theme, string $rel, array $r): array
    {
        $one = fn(string $kind, array $roles = [], array $values = [], string $status = 'derived') =>
            ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => []];
        $from = (string)($r['from'] ?? $theme);
        if ($from === $theme) return [$one('why_own', ['theme' => $theme, 'items' => [$r['obj']]], ['rel' => $rel], 'known')];
        $path = [$theme];
        foreach ($this->world->genera($theme) as $g) { $path[] = $g; if ($g === $from) break; }
        $out = [];
        for ($i = 0; $i + 1 < count($path); $i++) {
            $out[] = $one($i === 0 ? 'because_isa' : 'isa_step', ['theme' => $path[$i], 'genus' => $path[$i + 1]]);
        }
        $out[] = $one('inherit_' . ($rel === 'has_part' ? 'has_part' : 'can'), ['theme' => $theme, 'from' => $from, 'items' => [$r['obj']]]);
        return $out;
    }

    /** «Почему кошка — животное?» — путь по родам; один шаг — главный признак рода, если он записан. */
    private function explainIsa(string $a, string $b): array
    {
        $path = [$a];
        foreach ($this->world->genera($a) as $g) { $path[] = $g; if ($g === $b) break; }
        $out = [];
        if (count($path) > 2) {
            for ($i = 0; $i + 1 < count($path); $i++) $out[] = ['kind' => $i === 0 ? 'because_isa' : 'isa_step', 'roles' => ['theme' => $path[$i], 'genus' => $path[$i + 1]], 'values' => [], 'status' => 'derived', 'proof' => []];
            return $out;
        }
        foreach ($this->world->essence($b) as $e) if ($e['kind'] === 'essential') {
            return [['kind' => 'why_isa_essence', 'roles' => ['theme' => $a, 'genus' => $b], 'values' => ['note' => $e['note_ru']], 'status' => 'known', 'proof' => []]];
        }
        return [['kind' => 'why_known', 'roles' => ['theme' => $a], 'values' => [], 'status' => 'known', 'proof' => []]];
    }

    /**
     * Сравнение двух понятий: общий род или разные роды, чем различаются части и умения, главное в каждом.
     * Порядок линий — от общего к различию, не больше трёх различий, чтобы ответ был ясным.
     */
    private function compareClaims(string $a, string $b): array
    {
        $one = fn(string $kind, array $roles = [], array $values = [], string $status = 'derived') =>
            ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => []];
        $out = [];
        $ga = $this->world->genera($a); $gb = $this->world->genera($b);
        $common = null;
        foreach ($ga as $g) if ($g === $b || in_array($g, $gb, true)) { $common = $g; break; }
        if ($this->world->isa($a, $b)) $out[] = $one('isa_yes', ['theme' => $a, 'genus' => $b]);
        elseif ($this->world->isa($b, $a)) $out[] = $one('isa_yes', ['theme' => $b, 'genus' => $a]);
        elseif ($common !== null && $common !== 'obj:thing') $out[] = $one('cmp_common', ['a' => $a, 'b' => $b, 'genus' => $common]);
        elseif (($ga[0] ?? null) !== null && ($gb[0] ?? null) !== null) $out[] = $one('cmp_genus', ['a' => $a, 'b' => $b, 'ga' => $ga[0], 'gb' => $gb[0]]);
        $diffs = 0;
        foreach (['has_part', 'can'] as $rel) {
            $ra = $this->world->relations($a, $rel); $rb = $this->world->relations($b, $rel);
            $pa = array_column($ra, 'obj'); $pb = array_column($rb, 'obj');
            $onlyA = array_values(array_diff($pa, $pb)); $onlyB = array_values(array_diff($pb, $pa));
            if ($onlyA === [] && $onlyB === []) continue;
            // Незаписанная связь не доказывает её отсутствия у другого понятия.
            foreach ([[$a, $ra, $onlyA], [$b, $rb, $onlyB]] as [$topic, $rows, $only]) {
                $rows = array_values(array_filter($rows, fn($r) => in_array($r['obj'], $only, true)));
                foreach ($this->relationListClaims($topic, $rel, $rows) as $claim) {
                    if ($diffs >= 3) break 2;
                    $out[] = $claim; $diffs++;
                }
            }
        }
        // Назначение с ролями (D-160): одно назначение — разные условия: «Путь выбирает: у велосипеда — сам едущий,
        // у автобуса — постоянный маршрут.» Не больше двух различий, сначала самые содержательные роли.
        $pd = 0;
        foreach ((new RitaPurpose($this->mem, $this->world))->compare($a, $b) as $d) {
            $title = mb_strtoupper(mb_substr($d['title'], 0, 1)) . mb_substr($d['title'], 1);
            $out[] = $one('purpose_diff', ['a' => $a, 'b' => $b], ['role' => $title, 'av' => $d['a'], 'bv' => $d['b']], 'known');
            $diffs++;
            if (++$pd >= 2) break;
        }
        if ($diffs === 0) {
            $ea = array_values(array_filter($this->world->essence($a), fn($e) => $e['kind'] === 'essential'))[0]['note_ru'] ?? null;
            $eb = array_values(array_filter($this->world->essence($b), fn($e) => $e['kind'] === 'essential'))[0]['note_ru'] ?? null;
            if ($ea !== null && $eb !== null && $ea !== $eb) $out[] = $one('cmp_notes', [], ['na' => $ea, 'nb' => $eb], 'known');
        }
        if (count($out) <= 1 && $diffs === 0) $out[] = $one('cmp_same', ['a' => $a, 'b' => $b], [], 'unknown');
        return $out;
    }

    /**
     * Понять слово по строению и записать гипотезу: понятие new:<слово> и связь с действием основы (деятель умеет его,
     * орудие служит ему). → {claim, learned} или null — правило не подошло
     */
    private function derive(string $word, string $src, string $quote): ?array
    {
        $lemma = $this->word->lemma($word) !== null || $this->word->analyze($word) !== [] ? (string)($this->word->analyze($word)[0]['lemma'] ?? $word) : (string)($this->word->guessLemma($word)['lemma'] ?? $word);
        $d = (new RitaDerive($this->mem, $this->word))->explain($lemma);
        if ($d === null) return null;
        $learned = [];
        $learner = new RitaLearn($this->mem, $this->world, $this->word);
        $id = 'new:' . $lemma;
        if ($this->world->concept($id) === null && $this->world->findByName($lemma, []) === null) {
            $class = $d['kind'] === 'property' ? 'property' : 'object';
            $this->world->newConcept($id, $class, $lemma, '', $this->word->lemma($lemma)['gender'] ?? null, 'hypothesis', $src);
            $this->word->learnSense($lemma, $id, $class, 'hypothesis', $src);
            $learned[] = "rita_concept:{$id}";
            $learner->proof("concept:{$id}", $src, "word.derive:-{$d['suffix']}:{$d['base']}", $quote);
            if (in_array($d['kind'], ['agent', 'tool'], true)) {
                $acts = $this->world->actionsByHead($d['base']);
                $act = $acts[0] ?? 'new:' . $d['base'];
                if ($acts === [] && $this->world->concept($act) === null) { $this->world->newConcept($act, 'action', $d['base'], '', null, 'hypothesis', $src); $learned[] = "rita_concept:{$act}"; }
                $rel = $d['kind'] === 'agent' ? 'can' : 'used_for';
                $learned[] = $this->world->learn($id, $rel, $act, 'hypothesis', $src);
                $learner->proof("rel:{$id}|{$rel}|{$act}", $src, "word.derive:-{$d['suffix']}", $quote);
            }
        }
        $who = $d['suffix'] === 'тель' ? 'тот, кто или то, что' : 'тот, кто';
        return ['claim' => ['kind' => 'derive_' . $d['kind'], 'roles' => [], 'values' => ['word' => $lemma, 'base' => $d['base'], 'who' => $who], 'status' => 'hypothesis', 'proof' => ["rita_wf_rule:{$d['suffix']}"]], 'learned' => $learned];
    }
}
