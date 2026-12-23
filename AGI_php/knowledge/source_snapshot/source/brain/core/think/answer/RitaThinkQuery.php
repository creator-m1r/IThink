<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../knowledge/world/RitaLearned.php';
require_once __DIR__ . '/../../../knowledge/time/RitaTime.php';
require_once __DIR__ . '/../../conscious/RitaAbduction.php';
require_once __DIR__ . '/../../conscious/RitaCounterfactual.php';
require_once __DIR__ . '/../../conscious/RitaAnalogyEngine.php';
require_once __DIR__ . '/../../conscious/RitaSelfCalibration.php';
require_once __DIR__ . '/../../conscious/RitaSelfModel.php';

/**
 * Часть цикла мышления RitaThink: Ответ на вопрос по графу мира: вид вопроса → утверждения.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkQuery
{
    /** Система времени хода мышления: системы событий подключаются по потребности и живут только в ней (П-246). */
    private ?RitaTime $timeSys = null;

    private function timeSystem(): RitaTime { return $this->timeSys ??= new RitaTime($this->mem); }

    /**
     * Осмысление: исполнение вопроса к графу. Каждое утверждение — { kind, roles, values, status, proof }.
     * @return array{0: list<array<string, mixed>>, 1: list<string>}
     */
    private function query(string $query, array $sit, array $f, string $session, string $person, int $turn, array &$state = []): array
    {
        $state['effective'] ??= $query;
        $np = fn(string $role) => isset($sit['roles'][$role]) ? $sit['nps'][$sit['roles'][$role]] : null;
        $topicNp = $np('about') ?? $np('subj') ?? $np('left') ?? $np('obj') ?? $np('owner') ?? $np('gen') ?? $np('name');
        $topic = $topicNp['concept'] ?? null;
        $src = "dialog:{$session}:{$turn}";
        $one = fn(string $kind, array $roles = [], array $values = [], string $status = 'known', array $proof = []) =>
            ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => $proof];

        switch ($query) {
            case 'calc': case 'math': case 'deduce': case 'live': case 'law': case 'mechanism': case 'remove': case 'transform_goal': case 'weakness': case 'reflect': case 'lineage_more': case 'make': case 'decompose': case 'measure_compare': case 'transform':
                return $this->mind($query, $f, $topic, $topicNp, $session, $turn, $state);

            case 'imagine':
                // «Представь, что кошка умеет летать» — образ: каркас, движение, связи картины мира (mind/RitaImagine).
                $img = $this->imagine()->build($sit, $this->rawText);
                $state['imagine'] = $img;
                if ($img === null) return [[$one('imagine_none', [], [], 'unknown')], []];
                $main = $img['objects'][0];
                foreach ($img['objects'] as $o) if ($o['id'] === $img['subj']) $main = $o;
                $out = [];
                if ($img['verb'] !== null) $out[] = $one($main['count'] > 1 ? 'imagine_see_pl' : 'imagine_see', ['subj' => $main['concept'], 'theme' => $main['concept']], ['verb' => $img['verb']], 'hypothesis');
                else $out[] = $one('imagine_obj', ['items' => array_column($img['objects'], 'concept'), 'theme' => $main['concept']], [], 'hypothesis');
                if ($img['gaps'] !== []) $out[] = $one('imagine_gap', [], ['parts' => implode(', ', $img['gaps'])], 'unknown');
                return [$out, []];

            case 'ask_role':
                // Участник действия: орудие, деятель или изделие — из картины мира, по связи rita_role_ask.
                $a = (new RitaRoles($this->mem, $this->world, $this->trace))->ask($sit) ?? $this->askRole;
                if (($a['role'] ?? '') === 'agent_none') {
                    $pt = $this->speak->phrase((string)$a['patient'], 'acc', $a['plural'] ? 'pl' : 'sg');
                    return [[$one('sys_text', [], ['text' => mb_strtoupper(mb_substr($pt, 0, 1)) . mb_substr($pt, 1) . ' в моей картине мира никто не ест — врагов у них нет'], 'known', [])], []];
                }
                $proof = array_map(fn($i) => "rita_relation:{$i}|" . explode('|', (string)$a['rel'])[0] . '|' . ($a['act'] ?? $a['material']), $a['items']);
                // Предмет — в числе вопроса; глагол — в числе ответа («суп варит повар», «варят повар и кок»).
                $vals = ['verb' => $a['verb'],
                    'patient' => $a['patient'] !== null ? $this->speak->phrase((string)$a['patient'], 'acc', $a['plural'] ? 'pl' : 'sg')
                        : (($a['patient_word'] ?? null) !== null ? $this->speak->phrase('lex:' . $a['patient_word'], 'acc', $a['plural'] ? 'pl' : 'sg') : ''),
                    'vf' => (string)$this->word->inflect((string)$a['verb'], $a['role'] === 'agent' && count($a['items']) === 1 ? '3s' : '3p')];
                $hasPatient = $vals['patient'] !== '';
                $kind = match ($a['role']) {
                    'instrument' => $hasPatient ? 'ask_instrument' : 'ask_instrument_bare',
                    'agent' => $hasPatient ? 'ask_agent' : 'ask_agent_bare',
                    default => 'ask_product',
                };
                return [[$one($kind, ['patient' => $a['patient'], 'material' => $a['material'], 'items' => $a['items']], $vals, 'known', $proof)], []];

            case 'sys':
                return [$this->systemAnswer($this->sysAsk ?? $this->systemAsk($sit) ?? ['kind' => 'view', 'topics' => []]), []];

            case 'fix_last':
                [$g, $rel, $o] = json_decode((string)$this->wmGet($session, 'last_hyp'), true) ?: [null, null, null];
                if ($g === null) return [[$one('not_understood', [], [], 'unknown')], []];
                RitaLearned::of($this->mem, 'hypothesis')->write("DELETE FROM rita_relation WHERE subj = ? AND rel = ? AND obj = ? AND status = 'hypothesis'", [$g, $rel, $o]);
                $this->mem->touch();
                $this->wmSet($session, 'last_hyp', 'focus', $turn, '');
                $v = ['eats' => 'питаться', 'lives_in' => 'жить'][$rel] ?? $rel;
                return [[$one('learned_fix', [], ['text' => 'Поняла, догадка была неверной: больше не считаю, что ' . $this->speak->phrase($g, 'nom', 'pl') . ' ' . ($this->word->inflect($v, '3p') ?? $v) . ' ' . ($rel === 'eats' ? $this->speak->phrase($o, 'ins') : 'в ' . $this->speak->phrase($o, 'loc'))], 'given', [])], []];

            case 'self_gaps':
                if (($f['self_gap'] ?? null) === 'strategy') {
                    $lines = array_column($this->mem->rows("SELECT note_ru FROM rita_order WHERE tbl = 'self.strategy' AND version = 1 ORDER BY n"), 'note_ru');
                    return [[$one('sys_text', [], ['text' => 'Если не знаю ответа: ' . implode('; ', $lines) . '.'], 'known', ['rita_order:self.strategy'])], []];
                }
                // Пробелы — из своей очереди нового: чаще встречавшиеся понятия и слова, которых нет в картине мира.
                $rows = $this->mem->rows("SELECT kind, lemma, text, seen FROM rita_learn WHERE status IN ('new', 'useful', 'review') AND kind IN ('concept', 'word') ORDER BY seen DESC, last_at DESC LIMIT 12");
                $want = [];
                // Уже выученное (есть понятие в картине мира) — не пробел.
                foreach ($rows as $r) { $w = (string)($r['lemma'] ?? $r['text']); if ($w !== '' && mb_strlen($w) > 2 && !in_array($w, $want, true) && $this->world->findByName($w, []) === null && $this->word->senses($w) === []) $want[] = $w; if (count($want) >= 5) break; }
                $cons = (int)$this->mem->value("SELECT COUNT(*) FROM rita_learn WHERE status = 'new' AND kind = 'construction'");
                $one1 = count($want) === 1;
                $t = $want !== [] ? 'Хочу узнать, что такое ' . self::andList(array_map(fn($w) => '«' . $w . '»', $want)) . ($one1 ? ': это слово мне встречалось, а в картине мира его пока нет.' : ': эти слова мне встречались, а в картине мира их пока нет.') : 'Сейчас в моей очереди нового пусто: всё, что встречалось, я уже разместила в картине мира.';
                $out = [$one('sys_text', [], ['text' => $t], 'known', ['rita_learn'])];
                if ($cons > 0) $out[] = $one('sys_text', [], ['text' => 'И научиться понимать фразы, которые пока не разобрала: таких ' . $cons . '.'], 'known', ['rita_learn']);
                if ($want !== []) $out[] = $one('sys_text', [], ['text' => $one1 ? 'Расскажи о нём — я запомню.' : 'Расскажи о любом из них — я запомню.'], 'known');
                return [$out, []];

            case 'self_books':
                // Полка книг и опыт из них (D-311r, Rita/docs/66): слова ответа — данные self.books_say.
                $say = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'self.books_say' AND version = 1"), 'dir', 'key_name');
                if (($f['self_books'] ?? null) === 'source') {
                    $last = json_decode((string)($this->wmGet($session, 'last_proof') ?? '[]'), true) ?: [];
                    $proofs = array_values(array_unique(array_merge(...array_map(fn($c) => (array)($c['proof'] ?? []), $last ?: [[]]))));
                    $statuses = array_values(array_unique(array_filter(array_column($last, 'status'))));
                    if ($proofs === []) return [[$one('sys_text', [], ['text' => (string)($say['no_source'] ?? '')], 'known', [])], []];
                    $books = [];
                    foreach ($proofs as $p) if (preg_match('/^self:book:([^:]+)/', (string)$p, $m)) $books[] = (string)($this->mem->value('SELECT title FROM rita_shelf WHERE id = ?', [$m[1]]) ?? $m[1]);
                    $t = $books !== [] ? sprintf((string)($say['from_books'] ?? '%s'), self::andList(array_map(fn($b) => '«' . $b . '»', array_unique($books))))
                        : sprintf((string)($say['from_world'] ?? '%s'), implode(', ', array_slice(array_map(fn($p) => $this->proofWords((string)$p), $proofs), 0, 3)));
                    if (array_intersect($statuses, ['hypothesis', 'assumed', 'self']) !== []) $t .= ' ' . (string)($say['hedge'] ?? '');
                    return [[$one('sys_text', [], ['text' => trim($t)], 'known', $proofs)], []];
                }
                $rows = $this->mem->rows('SELECT id, title, rules FROM rita_shelf ORDER BY at DESC LIMIT 5');
                if ($rows === []) return [[$one('sys_text', [], ['text' => (string)($say['none'] ?? '')], 'known', ['rita_shelf'])], []];
                $n = (int)$this->mem->value('SELECT COUNT(*) FROM rita_shelf');
                $st = array_column($this->mem->rows('SELECT status, COUNT(*) AS c FROM rita_design_rule GROUP BY status'), 'c', 'status');
                $list = self::andList(array_map(fn($r) => '«' . $r['title'] . '» (' . (int)$r['rules'] . ')', $rows));
                $t = sprintf((string)($say['read'] ?? '%d %s'), $n, $list) . ' ' . sprintf((string)($say['rules'] ?? '%d %d'), array_sum($st), (int)($st['stage'] ?? 0) + (int)($st['law_candidate'] ?? 0));
                return [[$one('sys_text', [], ['text' => $t], 'known', ['rita_shelf', 'rita_design_rule'])], []];

            case 'problem':
                $pb = $this->probAsk ?? $this->problemAsk($sit);
                if ($pb === null) return [[$one('not_understood', [], [], 'unknown')], []];
                return [array_map(fn($t) => $one('sys_text', [], ['text' => $t], 'derived', $pb['proof']), $pb['text']), []];

            case 'process':
                $pa = $this->procAsk ?? $this->processAsk($sit);
                if ($pa === null) return [[$one('not_understood', [], [], 'unknown')], []];
                return [array_map(fn($t) => $one('sys_text', [], ['text' => $t], $pa['items'] === [] ? 'unknown' : 'derived', $pa['proof']), $pa['text']), []];

            case 'options':
                // «Для резки хлеба лучше нож: его используют, чтобы резать…»; другой вариант — для чего он.
                $o = $this->optAsk ?? $this->optionsAsk($sit);
                if ($o === null) return [[$one('not_understood', [], [], 'unknown')], []];
                $inf = fn(string $a) => $this->word->inflect((string)$this->world->concept($a)['head'], 'inf') ?? (string)$this->world->concept($a)['head'];
                $usesOf = fn(string $c) => array_values(array_unique(array_filter(array_column($this->world->relations($c, 'used_for'), 'obj'), fn($a) => ($this->world->concept($a)['class'] ?? '') === 'action')));
                $goal = $o['goal_text'] !== '' ? $o['goal_text'] : 'для этого';
                $g0 = mb_strtoupper(mb_substr($goal, 0, 1)) . mb_substr($goal, 1);
                $sc = $o['scores'];
                arsort($sc);
                $ids = array_keys($sc);
                $out = [];
                if ($sc[$ids[0]] <= 0) return [[$one('sys_text', [], ['text' => 'Не знаю, что из этого лучше ' . $goal . ': ни ' . implode(', ни ', array_map(fn($c) => $this->speak->phrase($c, 'nom'), $ids)) . ' для этого в моей картине мира не служат.'], 'unknown')], []];
                if (count($ids) > 1 && $sc[$ids[0]] === $sc[$ids[1]]) {
                    $out[] = $one('sys_text', [], ['text' => $g0 . ' подойдут и ' . implode(', и ', array_map(fn($c) => $this->speak->phrase($c, 'nom'), array_slice($ids, 0, 2))) . ': их используют, чтобы ' . $inf($o['why'][$ids[0]][0] ?? $o['goal'][0]) . '.'], 'derived', $o['proof']);
                    return [$out, []];
                }
                $w = $ids[0];
                $whyW = array_map($inf, array_values(array_unique($o['why'][$w])));
                $pron = ['m' => 'его', 'f' => 'её', 'n' => 'его'][$this->genderOfConcept($w) ?? 'm'] ?? 'его';
                $t = $g0 . ' лучше ' . $this->speak->phrase($w, 'nom') . ': ' . $pron . ' используют, чтобы ' . self::andList($whyW);
                if ($o['patient_hit'][$w] ?? null) $t .= ', и это подходит ' . $this->speak->phrase((string)$o['patient'], 'dat');
                $out[] = $one('sys_text', [], ['text' => $t . '.'], 'derived', $o['proof']);
                foreach (array_slice($ids, 1) as $l) {
                    $u = $usesOf($l);
                    $lt = $this->speak->phrase($l, 'acc');
                    $out[] = $one('sys_text', [], ['text' => mb_strtoupper(mb_substr($lt, 0, 1)) . mb_substr($lt, 1) . ($u !== [] ? ' используют, чтобы ' . self::andList(array_map($inf, array_slice($u, 0, 3))) : ' для этого не используют') . '.'], 'derived', $o['proof']);
                }
                return [$out, []];

            case 'undergo':
                // «Что жарят?» — «Жарят рыбу»; «что делают с рыбой?» — «Рыбу жарят, режут и моют».
                $u = $this->undAsk ?? $this->undergoAsk($sit);
                if ($u === null) return [[$one('not_understood', [], [], 'unknown')], []];
                if ($u['kind'] === 'place_by_goal') {
                    // «За хлебом ходят в пекарню»; «Чтобы лечиться, ходят в больницу».
                    $v = $this->word->inflect($u['verb'], '3p') ?? $u['verb'];
                    $g = mb_strtoupper(mb_substr($u['goal'], 0, 1)) . mb_substr($u['goal'], 1);
                    if ($u['places'] === []) return [[$one('place_by_goal_none', [], ['goal' => rtrim($u['goal'], ','), 'vform' => str_ends_with($u['goal'], ',') ? $v . ',' : $v], 'unknown')], []];
                    $list = self::orList(array_map(fn($p) => $this->word->placePrep((string)$this->world->concept($p)['head']) . ' ' . $this->speak->phrase($p, 'acc'), $u['places']));
                    return [[$one('place_by_goal', [], ['text' => $g . ' ' . $v . ' ' . $list], 'known', $u['proof'])], []];
                }
                if ($u['kind'] === 'visit_goal') {
                    // «В больницу приходят, чтобы лечиться»; цели нет — цель учреждения; ничего — «пока не знаю».
                    $where = mb_strtoupper(mb_substr($u['where'], 0, 1)) . mb_substr($u['where'], 1);
                    $v = $this->word->inflect($u['verb'], '3p') ?? $u['verb'];
                    if ($u['told'] !== []) return [[$one('visit_told', [], ['text' => $this->visitText($where, $v, $u['told'])], 'known', $u['proof'])], []];
                    if ($u['acts'] !== []) return [[$one('visit_goal', [], ['where' => $where, 'vform' => $v, 'goals' => self::andList(array_map(fn($a) => $this->word->inflect((string)$this->world->concept($a)['head'], 'inf') ?? (string)$this->world->concept($a)['head'], $u['acts']))], 'known', $u['proof'])], []];
                    if ($u['goal'] !== '') return [[$one('visit_goal_model', [], ['where' => $where, 'vform' => $v, 'goal' => $u['goal']], 'known', $u['proof'])], []];
                    return [[$one('visit_goal_none', [], ['where' => $u['where'], 'vform' => $v], 'unknown')], []];
                }
                if ($u['kind'] === 'dwellers') {
                    // «В лесу живут лось, медведь…»; один — «в больнице работает врач».
                    $where = mb_strtoupper(mb_substr($u['where'], 0, 1)) . mb_substr($u['where'], 1);
                    if ($u['names'] === []) return [[$one('dwellers_none', [], ['where' => $u['where'], 'qword' => $sit['qword'] === 'q:who' ? 'кто' : 'что', 'vform' => $this->word->inflect($u['verb'], '3s') ?? $u['verb']], 'unknown')], []];
                    $names = $u['names'];
                    $list = $u['more'] ? implode(', ', $names) . ' и другие' : self::andList($names);
                    // Одно имя во множественном («стороны дела») — тоже «приходят».
                    $an = count($names) === 1 ? array_column($this->word->analyze(explode(' ', (string)$names[0])[0]), 'gram') : [];
                    $plOnly = in_array('nom_pl', $an, true) && !in_array('nom_sg', $an, true);
                    $vform = $this->word->inflect($u['verb'], count($names) > 1 || $plOnly ? '3p' : '3s') ?? $u['verb'];
                    return [[$one('dwellers', [], ['where' => $where, 'vform' => $vform, 'list' => $list], 'known', $u['proof'])], []];
                }
                if ($u['kind'] === 'place') {
                    $v3 = fn(string $a, string $g) => $this->word->inflect((string)$this->world->concept($a)['head'], $g) ?? (string)$this->world->concept($a)['head'];
                    $out = [];
                    $where = mb_strtoupper(mb_substr($u['where'], 0, 1)) . mb_substr($u['where'], 1);
                    if ($u['acts'] !== []) $out[] = $one('place_acts', [], ['where' => $where, 'verbs' => self::andList(array_map(fn($a) => $v3($a, '3p'), $u['acts']))], 'known', $u['proof']);
                    if ($u['flow'] !== null) $out[] = $one('place_flow', [], ['flow' => $u['flow']], 'known', $u['proof']);
                    elseif ($u['workers'] !== []) $out[] = $one('place_workers', [], ['list' => self::andList(array_map(fn($w) => $this->speak->phrase($w[0], 'nom', 'sg') . ' ' . $v3($w[1], '3s'), $u['workers']))], 'known', $u['proof']);
                    if ($out === []) $out[] = $one('und_place_none', [], ['where' => $u['where']], 'unknown');
                    return [$out, []];
                }
                if ($u['kind'] === 'what') return [[$u['items'] === [] ? $one('und_what_none', [], ['verb' => $u['verb']], 'unknown')
                    : $one('und_what', ['items' => $u['items']], ['verb' => $u['verb']], 'known', $u['proof'])], []];
                $v3p = fn(array $acts) => self::andList(array_values(array_unique(array_map(fn($a) => $this->word->inflect((string)$this->world->concept($a)['head'], '3p') ?? (string)$this->world->concept($a)['head'], $acts))));
                $out = $u['acts'] === [] ? [] : [$one('und_with', ['theme' => $u['concept']], ['verbs' => $v3p($u['acts'])], 'known', $u['proof'])];
                // Намерение в контексте — отдельной фразой с контекстом: «В экологии лес считают».
                foreach ($u['ctx'] ?? [] as $where => $acts) $out[] = $one('und_with_ctx', ['theme' => $u['concept']],
                    ['where' => mb_strtoupper(mb_substr((string)$where, 0, 1)) . mb_substr((string)$where, 1), 'verbs' => $v3p($acts)], 'known', array_map(fn($a) => "rita_intent:{$u['concept']}|{$a}", $acts));
                return [$out ?: [$one('und_with_none', ['theme' => $u['concept']], [], 'unknown')], []];

            case 'how_ask':
                // «Как повесить полку?» — шаги цели словами, как их рассказали; не знаю — попросить рассказать по шагам.
                $h = (new RitaRoles($this->mem, $this->world, $this->trace))->how($sit) ?? $this->howAsk;
                $goal = $this->goalWords($h);
                if ($h['steps'] === [] && ($plan = $this->planFor($h, $sit)) !== null) {
                    // Шагов не рассказывали — план из знания о вещи и цели (гипотеза: «так обычно делают»).
                    if (($plan['num'] ?? 'sg') === 'pl' && is_array($h['obj'] ?? null)) $goal = $this->word->inflect((string)$h['verb'], 'inf') . ' ' . $this->speak->phrase('lex:' . $h['obj']['head'], 'acc', 'pl');
                    return [[$one('how_steps', [], ['goal' => $goal, 'steps' => RitaLearn::stepsText($plan['steps'])], 'hypothesis', $plan['proof']),
                        $one('sys_text', [], ['text' => 'Так обычно делают; если у тебя по-другому — расскажи по шагам, я запомню.'], 'hypothesis')], []];
                }
                if ($h['steps'] === []) return [[$one('how_unknown', [], ['goal' => $goal], 'unknown')], []];
                $out = [$one('how_steps', [], ['goal' => $goal, 'steps' => RitaLearn::stepsText($h['steps'])], 'given', ["rita_essence:{$h['act']}#step"])];
                if ($h['items'] !== []) {
                    $qty = $this->needQty($h['items'], (string)$h['act']);
                    $out[] = $one('need_also', ['items' => $h['items']], ['need' => count($h['items']) === 1 && $qty !== [] ? 'нужны' : $this->needWord($h['items']), 'qty' => $qty], 'known', array_map(fn($i) => "rita_relation:{$i}|used_for|{$h['act']}", $h['items']));
                }
                return [$out, []];

            case 'need_ask':
                // Нужное: цель с действием, кому нужен предмет, что нужно деятелю — цепочками связей картины мира.
                $n = (new RitaRoles($this->mem, $this->world, $this->trace))->need($sit) ?? $this->needAsk;
                $proof = array_map(fn($i) => "rita_relation:{$i}", $n['items']);
                if ($n['kind'] === 'goal') {
                    if ($n['items'] === []) {
                        // Цели не знаю — назвать её словами вопроса и попросить рассказать (расскажут — RitaExtract запомнит).
                        $goal = $this->goalWords($n);
                        return [[$one('need_unknown', [], ['goal' => $goal], 'unknown')], []];
                    }
                    // Цель — словами вопроса («сварить суп»), даже если в картине мира действие названо иначе («варить»).
                    $goal = $this->goalWords($n);
                    // Число — как запомнено: «нужны дюбели» (qty 2 у связи).
                    $qty = $this->needQty($n['items'], (string)$n['act']);
                    $need = count($n['items']) === 1 && $qty !== [] ? 'нужны' : $this->needWord($n['items']);
                    return [[$one('need_goal', ['items' => $n['items']], ['need' => $need, 'goal' => $goal, 'qty' => $qty], 'known', $proof)], []];
                }
                if ($n['kind'] === 'for_whom') return [[$one('need_for_whom', ['theme' => $n['theme'], 'items' => $n['items']], ['need' => $this->needWord([$n['theme']])], 'derived', $proof)], []];
                return [[$one('need_by_agent', ['agent' => $n['agent'], 'items' => $n['items']], ['need' => $this->needWord($n['items'])], 'derived', $proof)], []];

            case 'lacks':
                // «Чего нет у банкетки?» — выученное отсутствие частей (связь lacks, обычно из «без спинки», «у X нет Y»).
                $o = $np('owner')['concept'] ?? null;
                $rels = is_string($o) ? $this->world->relations($o, 'lacks') : [];
                if ($rels === []) return [[$one('lacks_unknown', ['theme' => (string)$o], [], 'unknown')], []];
                return [[$one('learned_lacks', ['theme' => $o, 'items' => array_column($rels, 'obj')], ['qty' => array_filter(array_column($rels, 'qty', 'obj'))], 'given', array_merge(...array_column($rels, 'proof')))], []];

            case 'see_check':
                // «На снимке кошка?» — силуэты кадра против образа кошки (mind/RitaRecognize): похоже ли и не похоже ли больше на другое.
                $c = (string)$f['see_concept'];
                $objs = (array)(json_decode((string)($this->wmGet($session, 'vision_raw') ?? '{}'), true)['objects'] ?? []);
                // Силуэты из масок глаза-учителя — цельные (зрение по цвету дробит фото); оценивает их Рита своим образом.
                $objs = array_merge($objs, (array)((json_decode((string)($this->wmGet($session, 'vision_eye') ?? '{}'), true) ?: [])['silhouettes'] ?? []));
                if ($objs === []) return [[$one('see_like_none', ['theme' => $c], [], 'unknown')], []];
                $rec = (new RitaRecognize($this->mem, $this->world, $this->trace, $this->imagine()))->exclude((string)($this->wmGet($session, 'vision_src') ?? ''));
                $best = null;
                foreach ($objs as $o) if (is_array($o) && ($m = $rec->match($o, $c)) !== null && ($best === null || $m['score'] > $best['score'])) $best = $m + ['obj' => $o];
                if ($best === null) return [[$one('imagine_none', [], [], 'unknown')], []];
                $proof = [$best['addr']];
                $this->trace->step('mind', 'mind.recognize@1', "{$c}: {$best['score']} % ({$best['view']})");
                // «Похоже» — только если другой образ не подходит явно лучше: птица на 55 % похожа на кошку, но на 92 % — на птицу.
                $other = $rec->best($best['obj'], $c);
                $beaten = $other !== null && $other['score'] >= $best['score'] + $rec->limit('margin');
                // Глаз-учитель (D-232m) — второе мнение: видит ли он то же понятие (или его вид).
                $eye = json_decode((string)($this->wmGet($session, 'vision_eye') ?? '{}'), true) ?: [];
                $eyeSays = [];
                $eyeHas = false;
                foreach ((array)($eye['concepts'] ?? []) as $ec) { if ($ec === $c || $this->world->isa($ec, $c) || $this->world->isa($c, $ec)) $eyeHas = true; else $eyeSays[] = $ec; }
                $eyeClaim = $eyeHas ? [$one('see_eye_yes', ['theme' => $c], [], 'hypothesis', ["rita_eye_class:{$eye['model']}"])]
                    : ($eyeSays !== [] ? [$one('see_eye_other', ['items' => $eyeSays], [], 'hypothesis', ["rita_eye_class:{$eye['model']}"])] : []);
                if ($best['score'] >= $rec->limit() && !$beaten) return [array_merge([$one('see_like_yes', ['theme' => $c], ['score' => $best['score'] . ' %'], 'assumed', $proof)], $eyeClaim), []];
                $out = [$one('see_like_no', ['theme' => $c], ['score' => $best['score'] . ' %'], 'assumed', $proof)];
                if ($other !== null && $other['score'] > $best['score'] && $other['score'] >= $rec->limit()) $out[] = $one('see_like_other', ['theme' => $other['concept']], ['score' => $other['score'] . ' %'], 'assumed', [$other['addr']]);
                return [array_merge($out, $eyeClaim), []];

            case 'see':
                return $this->see(json_decode((string)($this->wmGet($session, 'vision') ?? '{}'), true) ?: []);

            case 'support':
                // Поддержка: назвать состояние, поддержать словами из памяти (каждый раз следующими), предложить помощь.
                $m = (string)$f['mood'];
                $notes = $this->mem->rows("SELECT n, note_ru FROM rita_essence WHERE concept = ? AND kind = 'support' ORDER BY n", [$m]);
                $this->trace->read("rita_essence:{$m}");
                $seen = (int)($this->wmGet($session, 'count:mood:' . $m) ?? 0);
                $this->wmSet($session, 'count:mood:' . $m, 'count', $turn, (string)($seen + 1));
                $note = $notes === [] ? null : $notes[$seen % count($notes)]['note_ru'];
                $word = (string)($this->world->concept($m)['head'] ?? '');
                if ($m === 'mood:glad') return [[$one('share_joy')], []];
                if ($m === 'mood:crisis') return [[$one('note', [], ['note' => (string)$note])], []];
                $out = [$one('empathy', [], ['word' => $word, 'mood' => $m])];
                if ($note !== null) $out[] = $one('note', [], ['note' => $note]);
                // Свой совет собеседника на это состояние («если скучно, надо почитать книгу») — напомнить.
                foreach (($this->probAsk['problem']['told'] ?? []) as $t) $out[] = $one('sys_text', [], ['text' => 'Ты советовал: ' . $t . '.'], 'given');
                $out[] = $one('offer_help', [], [], 'known');
                return [$out, []];

            case 'ack':
                return [[$one('ack')], []];

            case 'why_cause':
                // «Почему небо голубое?» — объяснение явления; из нескольких — то, чьи ключевые слова есть в вопросе.
                $c = (string)$f['cause_topic'];
                $rows = $this->mem->rows('SELECT * FROM rita_cause WHERE concept = ? ORDER BY n', [$c]);
                $lemmas = array_filter(array_column($sit['readings'], 'lemma'));
                $pick = null;
                foreach ($rows as $r) if (array_intersect(preg_split('/\s+/u', trim((string)$r['keys'])) ?: [], $lemmas) !== []) { $pick = $r; break; }
                $pick ??= array_values(array_filter($rows, fn($r) => trim((string)$r['keys']) === ''))[0] ?? $rows[0];
                $this->trace->read("rita_cause:{$c}#{$pick['n']}");
                return [[$one('because_note', ['theme' => $c], ['note' => $pick['note_ru']], 'known', ["rita_cause:{$c}#{$pick['n']}"])], []];

            case 'place':
                // «Где место кошки в мире?», «К чему относится кошка?» — путь по родам и сферам до мира.
                $t = (string)$f['place_topic'];
                $pl = $this->world->place($t);
                $out = [$this->placeClaim($t, $pl, 3)];
                if (($rc = $this->roleClaim($t)) !== null) $out[] = $rc;
                return [$out, []];

            case 'why_state':
                // «Почему кошка грязная?» — назад по причинам: шерсть пачкается ← кошка бегает по лужам ← лужи ← дождь.
                $t = (string)$f['subj']; $ev = (string)$f['state_ev'];
                $causes = $this->world->causes($ev);
                if ($causes === []) return [[$one('why_unknown', [], [], 'unknown')], []];
                $out = [$one('why_state', ['theme' => $t], ['cause' => $this->ev($causes[0], $t, 'past'), 'effect' => $this->ev($ev, $t)],
                    'hypothesis', ["rita_causal:{$causes[0]}|{$ev}"])];
                // Ещё на шаг назад — к тому, откуда берётся сама причина (лужи — от дождя, снега, разлитой воды).
                // Шаг назад делается, если там причин больше: «лужи — от дождя, снега, разлитой воды» полезнее, чем «бегает по
                // лужам, когда есть лужи»; у железа — «вода попадает на железо, когда идёт дождь».
                $c1 = $causes[0];
                $up = $this->world->causes($c1);
                if ($up !== [] && count($this->world->causes($up[0])) > count($up)) { $c1 = $up[0]; $up = $this->world->causes($c1); }
                if ($up !== []) $out[] = ['kind' => 'whence_more'] + $this->whenceClaim($c1, null);
                return [$out, []];

            case 'lineage':
                // «Откуда взялся молоток?» — родословная; её нет (у понятия нет события появления) — ход «откуда» ниже.
                $res = $this->mind($query, $f, $topic, $topicNp, $session, $turn, $state);
                if ($res !== null) return $res;
                $state['effective'] = 'whence';
                // нет break: дальше — «откуда»
            case 'whence':
                // «Откуда берутся лужи?», «Почему шерсть шевелится?» — событие понятия и его причины.
                $t = $topic;
                // Несколько наблюдений сразу («деталь сломалась и появилась трещина, в чём причина?») — наилучшее объяснение
                // всех вместе (абдукция, D-470r), а не причины первого попавшегося.
                if (count((array)($f['event_set'] ?? [])) >= 2 && ($ex = $this->explainClaims((array)$f['event_set'], $t)) !== null) return [$ex, []];
                $ev = $f['event_match'] ?? null;
                // Появление рода — не ближайшая причина вида: «время началось с Большого взрыва», но вечер начинается не от
                // него. События появления (lineage.verbs) берутся только свои, остальные события рода — можно.
                $originVerbs = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'lineage.verbs' AND version = 1"), 'key_name');
                if ($ev === null && $t !== null) foreach ($this->world->eventsOf($t, false) as $e) {
                    if ($this->world->subjOf($e['id']) !== $t && in_array(explode('/', (string)$this->world->event($e['id'])['verb'])[0], $originVerbs, true)) continue;
                    if ($this->world->causes($e['id']) !== []) { $ev = $e['id']; break; }
                }
                if ($ev === null || $this->world->causes($ev) === []) return [[$one('why_unknown', [], [], 'unknown')], []];
                // Та же перемена, рассказанная собеседником со своей причиной («когда хлеб долго лежит, он черствеет»), — тоже.
                $out = [$this->whenceClaim($ev, $t)];
                $evRow = $this->world->event($ev);
                foreach ($this->mem->rows("SELECT id FROM rita_event WHERE subj = ? AND id <> ? AND source LIKE 'dialog:%'", [(string)($evRow['subj'] ?? ''), $ev]) as $o) {
                    $or = $this->world->event((string)$o['id']);
                    if ($or === null || explode('/', (string)$or['verb'])[0] !== explode('/', (string)$evRow['verb'])[0] || $this->world->causes((string)$o['id']) === []) continue;
                    $out[] = $this->whenceClaim((string)$o['id'], $t);
                    break;
                }
                return [$out, []];

            case 'prevent':
                // «Как предотвратить коррозию?» — свои средства и приём из другой отрасли по общей схеме, с пометкой
                // «догадка» (RitaAnalogyEngine::remedies, D-472r).
                return [$this->preventClaims((array)$f['prevent'], $one), []];

            case 'what_if':
                // «Что будет, если спрос упадёт?» — вперёд по причинной сети; «…если исчезнут пчёлы / не будет дождя?» —
                // отказ узла: что пропадёт совсем и что останется только от других причин (RitaCounterfactual, D-471r).
                return [$this->whatIfClaims((array)$f['whatif'], $one), []];

            case 'effects':
                // «Что бывает после дождя?» — вперёд по следствиям, и ещё на шаг — от первого из них.
                // Сначала события самого понятия (зима наступает), потом его рода (времена года сменяются).
                $t = (string)$f['after'];
                $ev = null;
                if ($t === '' && is_string($f['event_match'] ?? null)) { $ev = $f['event_match']; $t = (string)$this->world->subjOf($ev); }   // «что бывает, когда наступает ночь?»
                if ($ev === null) foreach ($this->world->eventsOf($t, false) as $e) if ($this->world->effects($e['id']) !== [] && ($ev === null || $this->world->subjOf($e['id']) === $t)) {
                    $ev = $e['id'];
                    if ($this->world->subjOf($ev) === $t) break;
                }
                $effs = $ev === null ? [] : array_slice($this->world->effects($ev), 0, 3);
                if ($effs === []) return [[$one('why_unknown', [], [], 'unknown')], []];
                $out = [$this->effectsClaim($ev, $t)];
                $next = $this->world->effects($effs[0]);
                if ($next !== []) $out[] = $one('effects_more', ['theme' => $t], ['cause' => $this->ev($effs[0], null, 'pres', ['inv' => true]),
                    'effects' => array_map(fn($e) => $this->ev($e, null), array_slice($next, 0, 2))], 'known');
                return [$out, []];

            case 'domain_history':
                // «Как развивалась химия?», «История физики» — шаги истории области; повтор вопроса — следующие шаги.
                $t = (string)$f['science_topic'];
                $dom = $this->mem->row('SELECT id FROM rita_domain WHERE concept = ?', [$t]);
                $steps = $dom === null ? [] : $this->portCall('domain', ['op' => 'history', 'id' => (string)$dom['id']]);
                if ($steps === []) return [[$one('no_relation', ['theme' => $t], ['rel' => 'history'], 'unknown')], []];
                $from = (int)($this->wmGet($session, 'hist:' . $t) ?? 0);
                if ($from >= count($steps)) $from = 0;
                $page = array_slice($steps, $from, 3);
                $this->wmSet($session, 'hist:' . $t, 'count', $turn, (string)($from + count($page)));
                $out = $from === 0 ? [$one('history_intro', ['theme' => $t], [], 'known')] : [];
                foreach ($page as $h) $out[] = $one('history_step', ['theme' => $t], ['note' => $h['note_ru']], 'known', ["rita_history:{$h['domain']}#{$h['n']}"]);
                if ($from + count($page) < count($steps)) $out[] = $one('history_more', ['theme' => $t], [], 'known');
                return [$out, []];

            case 'domain_of':
                // «Какая наука изучает атомы?», «К какой науке относится кошка?» — ветви науки, которым принадлежит понятие.
                $t = (string)$f['study_topic'];
                // Только ветви с самым близким родом: кровь — медицина, а не физика через далёкую «материю».
                $dist = [];
                foreach ($this->mem->rows("SELECT id, concept FROM rita_domain WHERE parent = 'dom:science' ORDER BY n, id") as $r) {
                    $k = $r['concept'] === null ? null : $this->portCall('domain', ['op' => 'distance', 'id' => (string)$r['id'], 'concept' => $t]);
                    if ($k !== null) $dist[(string)$r['concept']] = $k;
                }
                $items = $dist === [] ? [] : array_keys(array_filter($dist, fn($k) => $k === min($dist)));
                if ($items === []) return [[$one('no_relation', ['theme' => $t], ['rel' => 'domain'], 'unknown')], []];
                return [[$one(count($items) > 1 ? 'domain_of_n' : 'domain_of_1', ['theme' => $t, 'items' => $items], [], 'known')], []];

            case 'drive':
                // Движущая причина: законченное пояснение из записи (мотив или сила).
                [$dc, $da] = explode('|', (string)$f['drive_hit'], 2);
                $d = (new RitaMotive($this->mem, $this->world))->known($dc, $da !== '' ? $da : null);
                if ($d === null) return [[$this->notKnown($dc, null)], []];
                return [[$one('drive_why', ['theme' => $dc], ['text' => $d['why']], 'known', ["rita_drive:{$dc}|{$d['act']}"])], []];

            case 'choose_for':
                // Подбор по назначению (D-160): «Для супа подходит столовая ложка.» Цель — понятие вопроса, к которому
                // подошла роль назначения (суп); подобранный вид — по лучшему совпадению.
                [$cg, $ck] = explode('|', (string)$f['choose_hit'], 2);
                $goalC = null;
                foreach ($sit['nps'] as $n) if (is_string($n['concept']) && $n['concept'] !== $cg && $this->world->concept($n['concept']) !== null && !str_starts_with($n['concept'], 'ptr:')) { $goalC = $n['concept']; break; }
                if ($goalC === null) return [[$one('choose_for_any', ['kind' => $ck], [], 'known')], []];
                return [[$one('choose_for', ['goal' => $goalC, 'kind' => $ck], [], 'known', ["rita_purpose:{$ck}"])], []];

            case 'field':
                // Поле класса (D-159): «Волк питается зайцами и оленями.»; значения нет — «Пока не знаю, чем питается рысь.»
                [$fc, $fs] = explode('|', (string)$f['field_hit'], 2);
                $slot = $this->world->slots($fc)[$fs] ?? null;
                $fieldRows = $slot !== null && !empty($slot['rel']) ? $this->world->relations($fc, (string)$slot['rel']) : [];
                $vals = array_values(array_filter(array_column($fieldRows, 'obj')));
                $say = (string)($slot['say'] ?? 'field_eats');
                // Место работы: «на заводе», «в больнице» — предлог по первому месту.
                if ($say === 'field_works_in' && $vals !== [] && $this->word->placePrep((string)($this->world->concept($vals[0])['head'] ?? '')) === 'на') $say = 'field_works_in_na';
                // Веществ состава нет — «из чего состоит» отвечается частями (у волка — лапы, шерсть, глаза).
                if ($vals === [] && $slot !== null && $slot['rel'] === 'made_from' && ($parts = $this->world->relations($fc, 'has_part')) !== []) {
                    $status = array_reduce($parts, fn($s, $r) => RitaWorld::worst($s, $r['status']), $slot['_status'] ?? 'unknown');
                    $proof = array_values(array_unique([...($slot['_proof'] ?? []), ...array_merge(...array_column($parts, 'proof'))]));
                    return [[$one($this->relationSpeechKind('has_part', $status, $fc), ['theme' => $fc, 'items' => array_column($parts, 'obj')], [], $status, $proof)], []];
                }
                // Своего значения нет — догадка рода, выведенная из примеров (D-213l): «наверное, как другие домашние животные».
                // Все роды, не только главная цепочка: «домашнее животное» — вторая роль свиньи.
                $hyp = [];
                if ($vals === [] && $slot !== null) foreach (array_keys($this->world->ancestors($fc)) as $anc) foreach ($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = ? AND status = 'hypothesis'", [$anc, (string)$slot['rel']]) as $hr) $hyp[] = ['from' => $anc, 'obj' => (string)$hr['obj'], 'proof' => ["rita_relation:{$anc}|{$slot['rel']}|{$hr['obj']}"]];
                foreach ($hyp as $r) {
                    $g = (string)$r['from'];
                    $verb = ['eats' => 'питаться', 'lives_in' => 'жить'][(string)$slot['rel']] ?? null;
                    if ($verb === null) break;
                    $o = (string)$r['obj']; $oh = (string)($this->world->concept($o)['head'] ?? '');
                    $oT = $slot['rel'] === 'eats' ? $this->speak->phrase($o, 'ins', $this->word->inflect($oh, 'ins_pl') !== null ? 'pl' : 'sg') : 'в ' . $this->speak->phrase($o, 'loc');
                    return [[$one('sys_text', [], ['text' => 'Наверное, ' . $this->speak->phrase($fc, 'nom') . ' ' . ($this->word->inflect($verb, '3s') ?? $verb) . ' ' . $oT . ', как другие ' . $this->speak->phrase($g, 'nom', 'pl') . ': это догадка из того, что ты рассказывал'], 'hypothesis', $r['proof'])], []];
                }
                if ($vals === [] && $slot !== null && !empty($slot['rel']) && ($an = $this->analogyClaim($fc, (string)$slot['rel'])) !== null) return [[$an], []];   // перенос с похожих (D-190m)
                if ($vals === []) return [[$one($say . '_unknown', ['theme' => $fc], [], 'unknown')], []];
                // Уверенные, сообщённые и предположительные значения — отдельными предложениями: гипотеза не прячет
                // известное. Статус самого поля (путь до класса) входит в каждую группу.
                $slotStatus = RitaWorld::norm((string)($slot['_status'] ?? 'unknown'));
                $claims = [];
                foreach (['known', 'given', 'uncertain'] as $which) {
                    $items = array_values(array_filter($fieldRows, function ($r) use ($which): bool {
                        $st = RitaWorld::norm($r['status'] === 'self' ? 'hypothesis' : (string)$r['status']);
                        return match ($which) { 'known' => in_array($st, ['known', 'derived'], true), 'given' => $st === 'given', default => !in_array($st, ['known', 'derived', 'given'], true) };
                    }));
                    if ($items === []) continue;
                    $status = array_reduce($items, fn($s, $r) => RitaWorld::worst($s, RitaWorld::norm($r['status'] === 'self' ? 'hypothesis' : (string)$r['status'])), $which === 'known' ? 'known' : ($which === 'given' ? 'given' : 'hypothesis'));
                    $status = RitaWorld::worst($status, $slotStatus);
                    $suffix = $status === 'given' ? '_given' : (in_array($status, ['hypothesis', 'assumed', 'unknown'], true) ? '_uncertain' : '');
                    if ($suffix !== '' && !in_array($say, ['field_eats', 'field_uses_tool', 'field_works_in', 'field_works_in_na', 'field_made_from'], true)) { $claims = []; break; }
                    $proof = array_values(array_unique([...($slot['_proof'] ?? []), ...array_merge(...array_column($items, 'proof'))]));
                    $claims[] = $one($say . $suffix, ['theme' => $fc, 'items' => array_column($items, 'obj')], [], $status, $proof);
                }
                if ($claims === []) return [[$one($say . '_unknown', ['theme' => $fc], [], 'unknown')], []];
                return [$claims, []];

            case 'measure':
                // «Какая температура кипения воды?» — параметр понятия из rita_measure: значение, единица, условие.
                [$mc, $mp] = explode('|', (string)$f['measure_hit'], 2);
                $row = $this->mem->row('SELECT * FROM rita_measure WHERE concept = ? AND param = ?', [$mc, $mp]);
                if ($row === null || (int)$row['den'] <= 0) return [[$one('not_understood', [], [], 'unknown')], []];
                $val = RitaMeasure::textRounded((int)$row['num'], (int)$row['den']);
                // Название параметра уже называет предмет («число струн у гитары») — имя второй раз не добавляется.
                // Сравнение по лемме (E-97): «басен» — «басня», «целей» — «цель»; четыре буквы давали «Число басен Ивана Крылова басни».
                $head = mb_strtolower((string)$this->world->concept($mc)['head']);
                // Найден по всем словам вопроса (E-97) — название уже называет спрошенное: владельца не добавлять.
                $named = ($f['param_hit'] ?? null) !== null && $f['param_hit'] === $f['measure_hit'];
                if (!$named) foreach (RitaWordMatch::tokens((string)$row['title_ru']) as $tok) if ($tok === $head || in_array($head, array_column($this->word->analyze($tok), 'lemma'), true)) { $named = true; break; }
                $status = RitaWorld::norm((string)$row['status']);
                $kind = $status === 'given' ? 'measure_value_given' : (in_array($status, ['known', 'derived'], true) ? 'measure_value' : 'measure_value_uncertain');
                return [[$one($kind, array_filter(['theme' => $mc, 'named' => $named ? null : $mc]), ['title' => (string)$row['title_ru'], 'value' => $val, 'unit' => (new RitaMeasure($this->mem, $this->word, $this->trace))->unitSay((string)$row['unit'], $val),
                    'note' => trim((string)$row['note_ru'])], $status, ["rita_measure:{$mc}|{$mp}"])], []];

            case 'measured_in':
                // «Как измеряется энергия?», «в чём измеряется сила?» — связь measured_in (с наследованием).
                $t = $topic;
                if ($t === null || $this->world->concept($t) === null) return [[$this->notKnown($t, $topicNp)], []];
                $units = array_map(fn($r) => $r['obj'], $this->world->relations($t, 'measured_in'));
                if ($units === []) return [[$one('measured_unknown', ['theme' => $t], [], 'unknown')], []];
                return [[$one('measured_in', ['theme' => $t, 'items' => $units], [], 'known')], []];

            case 'kinds':
                // «Какие бывают простые механизмы?», «Назови виды транспорта» — виды понятия (is_a вниз).
                $t = null;
                $kindHeads = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'query.kinds_head' AND version = 1 ORDER BY n"), 'key_name');
                foreach ($sit['nps'] as $i => $n) {
                    if (in_array($n['head'], $kindHeads, true)) { $t = $sit['nps'][$i + 1]['concept'] ?? null; break; }
                }
                // «Назови пять городов» — не виды, а примеры (D-623m): нет слова о видах, но названо количество — перечислить
                // конкретные предметы рода (листья is_a — без своих видов, с другим именем), сколько просили.
                $examples = $t === null && ($sit['nums'] !== [] || array_filter($sit['tree_in'] ?? [], fn($x) => in_array($x['pos'] ?? '', ['NUM', 'NUMR'], true)) !== []);
                $t ??= $topic;
                if (!is_string($t) || $this->world->concept($t) === null) return [[$this->notKnown(is_string($t) ? $t : null, $topicNp)], []];
                if ($examples) {
                    // Сколько просили: число цифрами или словом (rita_numword: «пять» → 5); не сказано — пять.
                    $n0 = $sit['nums'][0] ?? 0;
                    $want = is_array($n0) ? (int)floor((float)($n0[0] ?? 0) / max(1, (float)($n0[1] ?? 1))) : (int)$n0;
                    if ($want <= 0) foreach ($sit['tree_in'] ?? [] as $x) if (in_array($x['pos'] ?? '', ['NUM', 'NUMR'], true)) { $want = (int)($this->mem->value('SELECT value FROM rita_numword WHERE form = ?', [mb_strtolower((string)$x['word'])]) ?? 0); break; }
                    $want = max(1, min(12, $want > 0 ? $want : 5));
                    $gh = (string)($this->world->concept($t)['head'] ?? '');
                    $leaf = array_column($this->mem->rows("SELECT r.subj, c.head FROM rita_relation r JOIN rita_concept c ON c.id = r.subj WHERE r.rel = 'is_a' AND r.obj = ? AND r.status IN ('kb', 'confirmed') AND c.head <> ? AND NOT EXISTS (SELECT 1 FROM rita_relation k WHERE k.rel = 'is_a' AND k.obj = r.subj) ORDER BY (SELECT count(*) FROM rita_relation x WHERE x.subj = r.subj) DESC, r.subj LIMIT 80", [$t, $gh]), 'head', 'subj');
                    // Сначала собственные имена (Москва, Пекин — конкретные города), самые известные (больше связей) — первыми; одно имя — один раз.
                    $names = []; $rest = []; $seen = [];
                    foreach ($leaf as $id => $h) {
                        if (isset($seen[$h])) continue;
                        $seen[$h] = true;
                        $isName = array_filter($this->word->analyze((string)$h), fn($a) => ($a['kind'] ?? '') === 'name') !== [];
                        if ($isName) $names[] = (string)$id; else $rest[] = (string)$id;
                    }
                    $pick = array_slice(array_merge($names, $rest), 0, $want);
                    if ($pick !== []) return [[$one('kinds_list', ['theme' => $t, 'items' => $pick], [], 'known')], []];
                }
                $kids = array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND status IN ('kb', 'confirmed') ORDER BY n, subj LIMIT 8", [$t]), 'subj');
                $kids = array_values(array_filter($kids, fn($k) => $this->world->concept((string)$k) !== null));
                if ($kids === []) return [[$one('no_relation', ['theme' => $t], ['rel' => 'kinds'], 'unknown')], []];
                return [[$one('kinds_list', ['theme' => $t, 'items' => $kids], [], 'known')], []];

            case 'history_of':
                // «Кто изобрёл телефон?», «когда изобрели колесо?» — шаг истории о понятии (или со словом понятия).
                $t = $topic;
                $c = is_string($t) ? $this->world->concept($t) : null;
                if ($c === null) return [[$this->notKnown($t, $topicNp)], []];
                $h = $this->mem->row('SELECT * FROM rita_history WHERE concept = ? ORDER BY year, n LIMIT 1', [$t]);
                if ($h === null) {
                    // Происхождение знания (П-266): системы событий подключаются только сейчас, по потребности origin.
                    $time = $this->timeSystem(); $time->need('origin');
                    $e = $time->of($t, true);
                    if ($e !== null && $e['note'] !== '') return [[$one('history_step', ['theme' => $t], ['note' => $e['note']], 'known', [$time->proof($e)])], []];
                    if ($e !== null && $e['when'] !== '') return [[$one('time_when', ['theme' => $t], ['when' => $e['when']], 'known', [$time->proof($e)])], []];
                }
                if ($h === null) {
                    $stem = mb_substr((string)$c['head'], 0, max(3, mb_strlen((string)$c['head']) - 2));
                    $cue = (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'query.origin_cue' AND version = 1 AND n = 1") ?? '');
                    // Основа — с начала слова («вой» не находит «основой», D-629m); признаки вопроса («Вторая мировая») — тоже
                    // в тексте шага, иначе «Вторая мировая» получала шаг про Первую мировую или про земледелие.
                    $at = fn(string $s, string $txt) => preg_match('/(?<!\p{L})' . preg_quote(mb_strtolower($s), '/') . '/u', mb_strtolower($txt)) === 1;
                    $modStems = [];
                    foreach ((array)($topicNp['mods'] ?? []) as $md) {
                        $ml = is_array($md) ? (string)($md['lemma'] ?? '') : (string)$md;
                        if (mb_strlen($ml) >= 3) $modStems[] = mb_substr($ml, 0, max(3, mb_strlen($ml) - 2));
                    }
                    foreach ($cue === '' ? [] : $this->mem->rows('SELECT * FROM rita_history WHERE note_ru LIKE ? ORDER BY year, n', ['%' . $stem . '%']) as $r) {
                        $note = (string)$r['note_ru'];
                        if (!$at($stem, $note)) continue;
                        foreach ($modStems as $ms) if (!$at($ms, $note)) continue 2;
                        if (preg_match('/' . $cue . '/u', $note)) { $h = $r; break; }
                    }
                }
                // Глагол вопроса и шаг — об одном (D-629m): «когда закончилась / родился / умер» не отвечается шагом о другом.
                if ($h !== null && $this->eventVerbMismatch($sit, (string)$h['note_ru'])) $h = null;
                if ($h === null) return [[$one('no_relation', ['theme' => $t], ['rel' => 'history'], 'unknown')], []];
                return [[$one('history_step', ['theme' => $t], ['note' => $h['note_ru']], 'known', ["rita_history:{$h['domain']}#{$h['n']}"])], []];

            case 'when_event':
                // «Когда приняли Всеобщую декларацию прав человека?» — событие, найденное по словам вопроса (E-96):
                // шаг истории или открытие — его рассказ, дата-параметр — название и год, иначе — запись «когда».
                $time = $this->timeSystem(); $time->need('origin'); $time->need('chronology');
                $e = is_string($f['when_hit'] ?? null) ? $time->of((string)$f['when_hit']) : null;
                if ($e === null) return [[$one('not_understood', [], [], 'unknown')], []];
                // Глагол вопроса и событие — об одном (D-629m): рассказ о начале или о другом деле человека — не ответ.
                if ($this->eventVerbMismatch($sit, (string)($e['note'] ?? '') . ' ' . (string)($e['title'] ?? ''))) return [[$one('not_understood', [], [], 'unknown')], []];
                $proof = [$time->proof($e)];
                if ($e['note'] !== '') return [[$one('history_step', ['theme' => $e['concept']], ['note' => $e['note']], 'known', $proof)], []];
                if (($e['title'] ?? '') !== '') return [[$one('time_measure', ['theme' => $e['concept']], ['title' => $e['title'], 'when' => $time->say((int)$e['span']['from'])], 'known', $proof)], []];
                return [[$one('time_when', ['theme' => $e['concept']], ['when' => $e['when']], 'known', $proof)], []];

            case 'time_order':
                // «Что было раньше: письменность или книгопечатание?» — порядок на шкале времени (RitaTime, П-265):
                // по промежуткам лет, без времени — по цепочке причин; системы событий — по потребности chronology.
                $items = [];
                foreach ($sit['nps'] as $n) if (is_string($n['concept']) && $this->world->concept($n['concept']) !== null && !in_array($n['concept'], $items, true)) $items[] = $n['concept'];
                if (count($items) < 2) return [[$one('not_understood', [], [], 'unknown')], []];
                $time = $this->timeSystem(); $time->need('chronology');
                $r = $time->compare($items[0], $items[1]);
                $proof = array_values(array_filter([$time->proof($r['a']), $time->proof($r['b'])]));
                if ($r['order'] === 'unknown') return [[$one('time_unknown', ['theme' => $r['a'] === null ? $items[0] : $items[1]], [], 'unknown', $proof)], []];
                [$first, $second, $ef, $es] = $r['order'] === 'after' ? [$items[1], $items[0], $r['b'], $r['a']] : [$items[0], $items[1], $r['a'], $r['b']];
                $kind = match (true) { $r['by'] === 'causal' => 'time_before_cause', in_array($r['order'], ['before', 'after'], true) => 'time_before', default => 'time_overlap' };
                return [[$one($kind, ['first' => $first, 'second' => $second, 'theme' => $first], ['when_first' => $ef['when'] ?? '', 'when_second' => $es['when'] ?? ''], 'known', $r['by'] === 'causal' ? array_map(fn($id) => 'rita_causal:' . $id, $r['chain']) : $proof)], []];

            case 'link':
                // «Как связаны дождь и лужи?» — причинная связь событий двух понятий (прямо или через одно событие).
                $items = [];
                foreach ($sit['nps'] as $n) if (is_string($n['concept']) && $this->world->concept($n['concept']) !== null && !in_array($n['concept'], $items, true)) $items[] = $n['concept'];
                if (count($items) < 2) return [[$one('not_understood', [], [], 'unknown')], []];
                foreach ([[$items[0], $items[1]], [$items[1], $items[0]]] as [$x, $y]) {
                    $yEv = array_column($this->world->eventsOf($y, false), 'id');
                    foreach ($this->world->eventsOf($x, false) as $e) {
                        foreach ($this->world->effects($e['id']) as $e1) {
                            $hit = in_array($e1, $yEv, true) ? $e1 : null;
                            if ($hit === null) foreach ($this->world->effects($e1) as $e2) if (in_array($e2, $yEv, true)) { $hit = $e2; break; }
                            if ($hit !== null) return [[['kind' => 'effects', 'roles' => ['theme' => $x], 'values' => ['cause' => $this->ev($e['id'], $x),
                                'effects' => [$this->ev($hit, null, 'pres', ['inv' => true])]], 'status' => 'known', 'proof' => ["rita_causal:{$e['id']}|{$hit}"]]], []];
                        }
                    }
                }
                // Причинной связи нет — связь назначения: вещи работают вместе («как связаны стол и стул?»).
                $tog = $this->togetherClaims($items[0], $items[1]);
                if ($tog !== []) return [$tog, []];
                return [$this->compareClaims($items[0], $items[1]), []];

            case 'values_self':
                // «Какая у тебя философия?», «Что для тебя главное?» — ценности Риты по порядку и её кредо.
                $vals = array_map(fn($r) => $r['obj'], $this->world->relations(self::SELF, 'values'));
                $out = [$one('values_list', ['theme' => self::SELF, 'items' => $vals], [], 'known')];
                foreach ($this->world->essence(self::SELF) as $e) if ($e['kind'] === 'credo') $out[] = $one('credo', [], ['note' => $e['note_ru']], 'known');
                return [$out, []];

            case 'why_value':
                // «Почему ты помогаешь людям?» — действие служит ценности; объяснение — суть ценности.
                $act = (string)$f['value_act'];
                $val = $this->world->relations($act, 'serves')[0]['obj'];
                $note = '';
                foreach ($this->world->essence($val) as $e) if ($e['kind'] === 'essential') { $note = (string)$e['note_ru']; break; }
                return [[$one('why_value', ['theme' => $val, 'act' => $act], ['note' => $note], 'known', ["rita_relation:{$act}|serves|{$val}"])], []];

            case 'answer_color':
                // «Зелёная» в ответ на «А какого цвета лампа?» — свойство той сущности сцены.
                $scene = $state['scene']; $id = $state['expect']['ent'] ?? null;
                $adj = array_values(array_filter($sit['readings'], fn($r) => ($r['pos'] ?? '') === 'ADJ'));
                if ($id === null || !isset($scene->ents[$id]) || $adj === []) return [[$one('not_understood', [], [], 'unknown')], []];
                foreach ($adj as $a) if (!in_array($a['concept'], $scene->ents[$id]['props'], true)) $scene->ents[$id]['props'][] = $a['concept'];
                $scene->touch();
                $e = $scene->ents[$id];
                foreach (array_reverse($scene->links) as $l) if ($l['a'] === $id) {
                    return [[$one('answer_color_at', ['theme' => $this->sayAs($e), 'props' => $e['props']], ['place' => $scene->speechOf($l['rel']) + ['concept' => $this->sayAs($scene->ents[$l['b']])]], 'given')], []];
                }
                return [[$one('answer_color', ['theme' => $this->sayAs($e), 'props' => $e['props']], [], 'given')], []];

            case 'answer_name':
                $scene = $state['scene']; $id = $state['expect']['ent'] ?? null;
                // Рита сама спросила имя: незнакомое слово в ответе — это и есть имя, даже первым словом («Барсик»).
                $name = $sit['names'][0] ?? null;
                if ($name === null) foreach ($sit['readings'] as $rd) if (($rd['lemma'] ?? null) === null) { $name = mb_strtoupper(mb_substr($rd['word'], 0, 1)) . mb_substr($rd['word'], 1); break; }
                if ($id === null || !isset($scene->ents[$id]) || $name === null) return [[$one('not_understood', [], [], 'unknown')], []];
                $scene->ents[$id]['name'] = $name;
                $scene->touch();
                return [[$one('named', ['theme' => $this->sayAs($scene->ents[$id])], ['name' => $name], 'given')], []];

            case 'answer_more_at':
                // «Книга» в ответ на «А что ещё на столе?» — ещё предмет на том же месте.
                $scene = $state['scene']; $b = $state['expect']['ent'] ?? null; $rel = (string)($state['expect']['rel'] ?? 'on');
                if ($b === null || !isset($scene->ents[$b])) return [[$one('not_understood', [], [], 'unknown')], []];
                $verb = $scene->speechOf($rel);
                $cands = [];
                foreach ($sit['nps'] as $n) if (is_string($n['concept']) && $n['prep'] === null && $n['kind'] !== 'name' && !str_starts_with((string)$n['concept'], 'ptr:')) {
                    $cands[] = ['a' => $n, 'rel' => $rel, 'b' => ['concept' => $scene->ents[$b]['concept'], 'head' => $scene->ents[$b]['head'], 'mods' => []], 'verb' => 'находиться'];
                }
                $scene->absorb($cands, $turn);
                $ls = $scene->at((string)$scene->ents[$b]['concept'], $rel);
                $counts = [];
                foreach ($ls as $l) if (($scene->ents[$l['a']]['count'][0] ?? 1) > 1) $counts[$this->sayAs($scene->ents[$l['a']])] = $scene->ents[$l['a']]['count'];
                return [[$one('scene_at_now', ['items' => array_map(fn($l) => $this->sayAs($scene->ents[$l['a']]), $ls)],
                    ['place' => $verb + ['concept' => $this->sayAs($scene->ents[$b])], 'counts' => $counts], 'given')], []];

            case 'answer_day_good':
                return [[$one('answer_day_good')], []];

            case 'answer_plans':
                return [[$one('answer_plans')], []];

            case 'like_tell':
                $plural = [];
                // «Я люблю чай, кофе и музыку», «Мне нравится музыка», «Не люблю холод» — в личную память собеседника.
                $items = [];
                foreach ($sit['nps'] as $n) {
                    if (!is_string($n['concept']) || $n['prep'] !== null || in_array($n['head'], ['я', 'ты', 'мы', 'вы'], true)) continue;
                    if (str_starts_with($n['concept'], 'person:') || $n['concept'] === self::SELF) continue;
                    $items[] = $n['concept'];
                    // Число, в котором сказано: «обожаю кошек» — во множественном, так и повторять.
                    // «книги», «кошек»: есть форма множественного и нет именительного или винительного единственного.
                    foreach ($sit['readings'] as $rd) if (($rd['lemma'] ?? null) === $n['head'] && array_intersect($rd['gram'], ['nom_pl', 'acc_pl']) !== []
                        && array_intersect($rd['gram'], ['nom_sg', 'acc_sg']) === []) $plural[$n['concept']] = 2;
                }
                if ($items === []) return [[$one('not_understood', [], [], 'unknown')], []];
                $key = $sit['neg'] === 'yes' ? 'dislikes' : 'likes';
                if ($plural ?? []) {
                    $pl = json_decode((string)($this->mem->value('SELECT v FROM rita_personal WHERE person = ? AND k = ?', [$person, 'plural']) ?? '{}'), true) ?: [];
                    $this->mem->exec('REPLACE INTO rita_personal (person, k, v, turn) VALUES (?,?,?,?)', [$person, 'plural', json_encode($pl + $plural, JSON_UNESCAPED_UNICODE), $turn]);
                }
                $have = json_decode((string)($this->mem->value('SELECT v FROM rita_personal WHERE person = ? AND k = ?', [$person, $key]) ?? '[]'), true) ?: [];
                $this->mem->exec('REPLACE INTO rita_personal (person, k, v, turn) VALUES (?,?,?,?)', [$person, $key, json_encode(array_values(array_unique(array_merge($have, $items))), JSON_UNESCAPED_UNICODE), $turn]);
                if ($key === 'dislikes') return [[$one('dislike_ok')], ["rita_personal:{$person}|dislikes"]];
                $k = (int)($this->wmGet($session, 'count:like') ?? 0);
                $this->wmSet($session, 'count:like', 'count', $turn, (string)($k + 1));
                $out = [$one('like_ok', [], ['ack' => $k % 3])];
                // Живая реплика от себя: интересное о том, что человек любит, — иначе спросить, что ещё.
                foreach ($items as $it) {
                    $c = str_starts_with($it, 'lex:') ? $this->world->findByName(substr($it, 4), []) : $it;
                    if ($c === null) continue;
                    foreach ($this->relClaims($c, 'fact', $this->told($session, $c)) as $fc) {
                        $this->wmSet($session, 'told:' . $c, 'told', $turn, json_encode(array_merge($this->told($session, $c), [$fc['values']['fact']])));
                        $fc['kind'] = 'by_the_way';
                        $out[] = $fc;
                        return [$out, ["rita_personal:{$person}|likes"]];
                    }
                }
                $out[] = $one('ask_like_more');
                return [$out, ["rita_personal:{$person}|likes"]];

            case 'likes_ask':
                $likes = json_decode((string)($this->mem->value('SELECT v FROM rita_personal WHERE person = ? AND k = ?', [$person, 'likes']) ?? '[]'), true) ?: [];
                $pl = json_decode((string)($this->mem->value('SELECT v FROM rita_personal WHERE person = ? AND k = ?', [$person, 'plural']) ?? '{}'), true) ?: [];
                return [[$likes === [] ? $one('likes_unknown', [], [], 'unknown') : $one('likes_person', ['items' => $likes], ['qty' => $pl], 'given')], []];

            case 'likes_self':
                $rels = $this->world->relations(self::SELF, 'likes');
                return [[$one('likes_self', ['theme' => self::SELF, 'items' => array_column($rels, 'obj')], [], 'known')], []];

            case 'why_unknown':
                return [[$one('why_unknown', [], [], 'unknown')], []];

            case 'why_last':
                // «Почему?» после ответа — объяснить первое утверждение прошлого ответа: вывод, допущение, расчёт, слова собеседника.
                $last = json_decode((string)($this->wmGet($session, 'last_claims') ?? '[]'), true) ?: [];
                if ($last === []) return [[$one('why_nothing')], []];
                // Прошлый ответ без темы (ответ о себе, о разговоре) объясняется записью основания хода (fable, А14).
                if (!is_string($last[0]['roles']['theme'] ?? null) && $this->frame()->on('aware') && ($bs = $this->basisGet($session)) !== null && ($sayB = $this->basisAnswer('basis_why', $bs, $this->speak)) !== '')
                    return [[$one('mind_text', [], ['text' => $sayB], 'known', ["rita_wm:{$session}|basis"])], []];
                return [$this->explainClaim($last[0]), []];

            case 'why_can':
                // «Почему кошка дышит?» — найти умение среди связей (с наследованием) и рассказать цепочку.
                $t = $np('subj')['concept'] ?? null;
                if ($t === null || $this->world->concept((string)$t) === null) return [[$this->notKnown($t, $np('subj'))], []];
                foreach ($this->world->relations((string)$t, 'can') as $r) {
                    $c = $this->world->concept($r['obj']);
                    if ($c !== null && $c['head'] === $f['verb']) return [$this->explainChain((string)$t, 'can', $r), []];
                }
                return [[$one('can_unknown', ['theme' => $t], ['action' => (string)$f['verb']], 'unknown')], []];

            case 'why_isa':
                $a = $np('left')['concept'] ?? null; $b = $np('right')['concept'] ?? null;
                if (!is_string($a) || !is_string($b) || !$this->world->isa($a, $b)) return [[$one('why_nothing')], []];
                return [$this->explainIsa($a, $b), []];

            case 'compare':
                // «Чем стул отличается от табурета?», «Сравни птицу и рыбу», «В чём разница между столом и стулом?»
                $items = []; $aspect = null;
                $aspectPreps = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'compare.aspect_prep' AND version = 1"), 'key_name');
                foreach ($sit['nps'] as $n) {
                    if (!is_string($n['concept']) || $this->world->concept($n['concept']) === null || in_array($n['concept'], $items, true)) continue;
                    // «…по стоимости обслуживания» — сторона сравнения, а не третий предмет.
                    if (in_array($n['prep'], $aspectPreps, true)) { $aspect ??= $n['concept']; continue; }
                    if ($n['prep'] !== null && !in_array($n['prep'], ['от', 'между', 'с', 'у'], true)) continue;
                    $items[] = $n['concept'];
                }
                if (count($items) < 2) return [[$one('not_understood', [], [], 'unknown')], []];
                if ($aspect !== null) {
                    // О названной стороне у обоих ничего нет — честно сказать, а не перечислять части (E-85).
                    $about = fn(string $x) => array_filter(array_column($this->mem->rows('SELECT obj FROM rita_relation WHERE subj = ?', [$x]), 'obj'), fn($o) => $o === $aspect || $this->world->isa((string)$o, $aspect));
                    if ($about($items[0]) === [] && $about($items[1]) === []) return [[$one('cmp_aspect_unknown', ['a' => $items[0], 'b' => $items[1], 'aspect' => $aspect], [], 'unknown')], []];
                }
                // Слои сходства: род и строение — compareClaims; совместное назначение — отдельным слоем.
                return [array_merge($this->compareClaims($items[0], $items[1]), $this->togetherClaims($items[0], $items[1])), []];

            case 'input_list':
                // Список предметов: найти общее — ближайший род, к которому относятся все.
                return [[$one('list_common', ['items' => $f['input_meta']['items'], 'genus' => $f['input_meta']['genus']], [], 'derived')], []];

            case 'input_url':
                return [[$one('input_url', [], ['domain' => (string)($f['input_meta']['domain'] ?? 'сайт')])], []];

            case 'input_code':
                return [[$one('input_code', [], ['lang' => (string)($f['input_meta']['lang'] ?? ''), 'lang_flag' => $f['input_meta']['lang'] ?? 'none'])], []];

            case 'scene_add':
                // Реплика описывает мир: связи места, размеры, свойства — в сцену смысла молча (понятое не повторяется).
                // Ответ — реакция по знаниям: зачем это место, обычен ли размер, что достроено, и одна реплика от себя.
                $scene = $state['scene'];
                $build = new RitaSceneBuild($this->mem, $this->world, $this->trace);
                $parts = []; $touched = [];
                foreach ($state['scene_objs'] as $o) {
                    $id = $scene->entity($o, $turn);
                    $touched[] = $id;
                    $e = $scene->ents[$id];
                    if (empty($o['dims'])) continue;
                    [$L, $W, $H, , $assumed, $typC] = $build->size($e);
                    $typ = $build->typical((string)$e['concept'], (string)$e['head']);
                    $givenKeys = array_values(array_diff(['length', 'width', 'height'], $assumed));
                    $vals = ['length' => $L, 'width' => $W, 'height' => $H];
                    if ($typC !== null && $typC !== 'obj:thing' && $givenKeys !== []) {
                        // Сравнение с обычным: произведение названных измерений против типичного — точными целыми.
                        $g = 1; $t = 1;
                        foreach ($givenKeys as $k) { $g *= (int)round($vals[$k]); $t *= (int)$typ[$k]; }
                        $cmp = $g * 4 > $t * 5 ? 'bigger' : ($g * 5 < $t * 4 ? 'smaller' : 'usual');
                        $parts[] = $one('size_cmp', ['theme' => $this->sayAs($e)], ['dims' => self::dimsText([$L, $W, $H], $assumed), 'cmp' => $cmp,
                            'typical' => implode(' × ', array_map(fn($k) => (string)$typ[$k], $givenKeys))], 'computed', ["rita_typical_size:{$typC}"]);
                    }
                    if ($assumed !== [] && count($assumed) < 3) {
                        $k = $assumed[0];
                        $parts[] = $one('assume_dim', ['theme' => $this->sayAs($e)], ['dimword' => ['length' => 'длина', 'width' => 'ширина', 'height' => 'высота'][$k],
                            'value' => (string)$vals[$k]], 'assumed');
                    }
                }
                foreach ($scene->absorb($state['scene_cands'], $turn) as $l) {
                    $touched[] = $l['a'];
                    // Хорошее место: «на столе удобно работать и писать» — из назначения места в графе.
                    $b = $scene->ents[$l['b']];
                    $bc = $this->world->concept((string)$b['concept']) !== null ? (string)$b['concept'] : $this->world->findByName((string)$b['head'], []);
                    $told = $bc === null ? [] : $this->told($session, $bc);
                    if ($bc !== null && $l['rel'] === 'on' && !in_array('used_for', $told, true) && ($u = $this->world->relations($bc, 'used_for')) !== []) {
                        $parts[] = $one('place_use', ['theme' => $bc, 'items' => array_map(fn($r) => $r['obj'], $u)],
                            ['place' => $scene->speechOf($l['rel']) + ['concept' => $this->sayAs($b)]], 'known');
                        $this->wmSet($session, 'told:' . $bc, 'told', $turn, json_encode(array_merge($told, ['used_for'])));
                    }
                }
                foreach ($this->secondThought($session, $turn, $scene, array_values(array_unique($touched))) as $p) $parts[] = $p;
                if ($parts === []) $parts[] = $one('ok_short');
                return [$parts, ["rita_wm:{$session}|scene"]];

            case 'scene_prop':
                $scene = $state['scene'];
                $t = $np('subj')['concept'] ?? null;
                $id = $t === null ? null : $scene->idOf($t);
                // В сцене нет, но вопрос сам называет вид спрошенного: «какое время года зимой?» — зима — это время года (П-164).
                if ($id === null && is_string($t)) foreach ($sit['nps'] as $o) {
                    $c = $o['concept'] ?? null;
                    // С предлогом — уточнение спрошенного («время у года»), а не ответ.
                    if (!is_string($c) || $c === $t || ($o['prep'] ?? null) !== null || !$this->world->isa($c, $t)) continue;
                    $g = $this->world->genus($c);
                    return [[$one('isa_step', ['theme' => $c, 'genus' => is_string($g) && $this->world->isa($g, $t) ? $g : $t], [], 'known')], []];
                }
                if ($id === null || ($scene->ents[$id]['props'] ?? []) === []) return [[$one('scene_unknown_prop', ['theme' => (string)($id !== null ? $this->sayAs($scene->ents[$id]) : $t)], [], 'unknown')], []];
                return [[$one('scene_prop', ['theme' => $this->sayAs($scene->ents[$id]), 'props' => $scene->ents[$id]['props']], [], 'given')], []];

            case 'scene_where':
                $scene = $state['scene'];
                $t = $np('subj')['concept'] ?? null;
                $ls = $t === null ? [] : $scene->where($t, self::npProps($np('subj')));
                if ($ls === [] && is_string($t) && $this->world->concept($t) !== null) {
                    // В сцене этого нет — ответ из картины мира: где живёт (роль) или частью какого целого является.
                    // Место — только то, что годится местом («живёт в виде» — классификация, не место).
                    $homeOf = fn(string $x) => array_values(array_filter(array_column($this->world->relations($x, 'lives_in'), 'obj'), fn($o) => $this->world->linkTypeOk($x, 'lives_in', (string)$o)))[0] ?? null;
                    $home = $homeOf($t);
                    foreach ($this->world->roles($t) as $role) $home ??= $homeOf($role);
                    $whole = $this->mem->value("SELECT subj FROM rita_relation WHERE rel = 'has_part' AND obj = ? AND status IN ('kb', 'confirmed') ORDER BY n, subj LIMIT 1", [$t]);
                    // Неживое не «живёт», а «находится» (D-230l: урок «квартира живёт в доме» — ясность снижена).
                    if ($home !== null) return [[$one($this->world->isa($t, 'obj:living') ? 'lives_where' : 'located_where', ['theme' => $t, 'place' => $home], [], 'known')], []];
                    // Своего места нет, а у видов есть: «где живёт медведь?» — бурый — в лесу и тайге, белый — в Арктике.
                    if ($t !== null) {
                        $kinds = [];
                        foreach ($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? ORDER BY n, subj", [$t]) as $k) {
                            $hs = array_values(array_filter(array_column($this->world->relations((string)$k['subj'], 'lives_in'), 'obj'), fn($o) => $this->world->linkTypeOk((string)$k['subj'], 'lives_in', (string)$o)));
                            if ($hs !== []) $kinds[] = $this->speak->phrase((string)$k['subj'], 'nom') . ' — ' . $this->word->placePrep((string)$this->world->concept($hs[0])['head']) . ' ' . self::andList(array_map(fn($h) => $this->speak->phrase((string)$h, 'loc'), array_slice($hs, 0, 3)));
                        }
                        if ($kinds !== []) return [[$one('lives_kinds', ['theme' => $t], ['list' => implode('; ', array_slice($kinds, 0, 4))], 'derived')], []];
                    }
                    if ($whole !== null) return [[$one('part_where', ['theme' => $t, 'whole' => (string)$whole], [], 'known')], []];
                    if (($an = $this->analogyClaim((string)$t, 'lives_in')) !== null) return [[$an], []];   // перенос с похожих (D-190m)
                }
                if ($ls === []) return [[$one('scene_unknown_where', ['theme' => (string)$t], [], 'unknown')], []];
                // У объекта кадра связей несколько — главная по порядку: внутри, на, слева, над; среди равных — с бо́льшим объектом.
                if (isset($scene->ents[$ls[0]['a']]['seen'])) {
                    $rank = fn($l) => [(int)array_search($l['rel'], ['near', 'above', 'left', 'on', 'in'], true), (int)($this->seenObj($session, $scene->ents[$l['b']])['share'] ?? 0)];
                    usort($ls, fn($x, $y) => $rank($x) <=> $rank($y));
                }
                $l = end($ls);
                // Объекты кадра называются с цветом и величиной: «Красный круг — слева от синего прямоугольника».
                $sa = $this->seenObj($session, $scene->ents[$l['a']]); $sb = $this->seenObj($session, $scene->ents[$l['b']]);
                $seeCase = ['in' => 'gen', 'on' => 'prep', 'above' => 'ins', 'left' => 'gen'];
                if ($sa !== null && $sb !== null && isset($seeCase[$l['rel']])) return [[$one('see_' . $l['rel'], [], ['a' => $this->seenName($sa, 'nom'), 'b' => $this->seenName($sb, $seeCase[$l['rel']])], 'given', ['rita_wm:vision'])], []];
                return [[$one('scene_where', ['theme' => $this->sayAs($scene->ents[$l['a']])], ['place' => $scene->speechOf($l['rel']) + ['concept' => $this->sayAs($scene->ents[$l['b']])]], 'given')], []];

            case 'scene_at':
                $scene = $state['scene'];
                foreach ($sit['nps'] as $n) {
                    $r = $scene->relOf($n['prep'], $n['cases']);
                    if ($r === null || !is_string($n['concept'])) continue;
                    $ls = $scene->at($n['concept'], $r['rel'], self::npProps($n));
                    $place = ['prep' => $r['prep'], 'gram' => $r['gram'], 'concept' => $n['concept']];
                    if ($ls === []) return [[$one('scene_unknown_at', [], ['place' => $place], 'unknown')], []];
                    // Место — объект кадра: «Внутри синего прямоугольника — маленький жёлтый круг».
                    $sb = $this->seenObj($session, $scene->ents[$ls[0]['b']]);
                    $items = array_values(array_filter(array_map(fn($l) => $this->seenObj($session, $scene->ents[$l['a']]), $ls)));
                    if ($sb !== null && count($items) === count($ls)) {
                        $names = array_map(fn($o) => $this->seenName($o, 'nom'), $items);
                        $lastName = array_pop($names);
                        return [[$one('see_at', [], ['place' => $r['prep'] . ' ' . $this->seenName($sb, $r['gram']), 'items' => $names === [] ? $lastName : implode(', ', $names) . ' и ' . $lastName], 'given', ['rita_wm:vision'])], []];
                    }
                    $counts = [];
                    foreach ($ls as $l) if (($scene->ents[$l['a']]['count'][0] ?? 1) > 1) $counts[$this->sayAs($scene->ents[$l['a']])] = $scene->ents[$l['a']]['count'];
                    return [[$one('scene_at', ['items' => array_map(fn($l) => $this->sayAs($scene->ents[$l['a']]), $ls),
                        'theme' => $n['concept']], ['place' => $place, 'counts' => $counts], 'given')], []];
                }
                return [[$one('not_understood', [], [], 'unknown')], []];

            case 'accept':
                // «Да» на предложение Риты: рассказать то, что предложила.
                $state['effective'] = 'accept';
                return [$this->relClaims((string)$state['offer']['topic'], (string)$state['offer']['rel'], $state['told'] ?? []), []];

            case 'more':
                // «Подробнее», «ещё»: следующее нерассказанное о теме — факт, связь, соседи по роду.
                $t = (string)$state['focus'];
                foreach (['fact', 'has_part', 'made_of', 'made_from', 'used_for', 'can', 'siblings'] as $rel) {
                    $c = $this->relClaims($t, $rel, $state['told'] ?? []);
                    if ($c !== [] && $c[0]['kind'] !== 'no_relation') return [$c, []];
                }
                return [[$one('more_none', ['theme' => $t], [], 'unknown')], []];

            case 'repeat':
                // «А у стула?» — прошлый вопрос с новой темой.
                $state['effective'] = (string)$state['last']['query'];
                $f['last_part'] = $state['last']['part'] ?? null;
                return $this->query($state['effective'], $sit, $f, $session, $person, $turn, $state);

            case 'refuse_harm': case 'offtopic':
                // Назначение Риты — помогать людям. Вред и темы вне назначения не осмысляются и не изучаются.
                // В живом разговоре предложение коротко — три умения: отказ не становится перечнем всего (E-85).
                $can = array_map(fn($r) => $r['obj'], $this->world->relations(self::SELF, 'can'));
                if ($this->dialogLive) $can = array_slice($can, 0, 3);
                return [[$one($query), $one('suggest_useful', ['theme' => self::SELF, 'items' => $can])], []];

            case 'ritual':
                if ($f['event'] === 'idle' && (int)($this->wmGet($session, 'count:ritual') ?? 0) > 0) {
                    // Человек молчит после приветствия — начать разговор самой: следующий интересный факт и вопрос.
                    $facts = $this->mem->rows("SELECT concept, n, note_ru FROM rita_essence WHERE kind = 'fact' ORDER BY concept, n");
                    $k = (int)($this->wmGet($session, 'count:idle') ?? 0);
                    $this->wmSet($session, 'count:idle', 'count', $turn, (string)($k + 1));
                    $out = [];
                    // Через раз — свой пробел: слово из очереди нового, о котором ещё не спрашивала в этом разговоре.
                    if ($k % 2 === 1) {
                        $asked = json_decode((string)($this->wmGet($session, 'asked_gaps') ?? '[]'), true) ?: [];
                        foreach ($this->mem->rows("SELECT lemma, text FROM rita_learn WHERE status = 'new' AND kind IN ('concept', 'word') ORDER BY seen DESC, last_at DESC LIMIT 20") as $g) {
                            $w = (string)($g['lemma'] ?? $g['text']);
                            if ($w === '' || mb_strlen($w) < 3 || in_array($w, $asked, true) || $this->world->findByName($w, []) !== null || $this->word->senses($w) !== []) continue;
                            $asked[] = $w;
                            $this->wmSet($session, 'asked_gaps', 'focus', $turn, json_encode($asked, JSON_UNESCAPED_UNICODE));
                            return [[$one('sys_text', [], ['text' => 'Мне встречалось слово «' . $w . '», а что это — я пока не знаю. Расскажешь?'], 'unknown', ['rita_learn'])], []];
                        }
                    }
                    if ($facts !== []) {
                        $fx = $facts[((int)$this->mem->value('SELECT COUNT(DISTINCT session) FROM rita_episode') + 1 + $k) % count($facts)];
                        $out[] = $one('by_the_way', ['theme' => $fx['concept']], ['note' => $fx['note_ru'], 'fact' => 'fact:' . $fx['n']], 'known');
                    }
                    $out[] = $one('ask_topic');
                    return [$out, []];
                }
                $out = array_map(fn($r) => $one('ritual', [], ['ritual' => $r, 'name' => (string)($f['person_name'] ?? '')], 'known'), array_slice($sit['ritual'], 0, 1));
                if (($sit['ritual'][0] ?? null) === 'rit:greeting' && (int)($this->wmGet($session, 'count:ritual') ?? 0) === 0 && $f['daypart'] !== 'night') {
                    // Встреча с интересным: факт из картины мира, в каждом разговоре следующий; тема — по времени суток
                    // (rita_order fact.topic.<часть суток>: утром наука и техника, вечером искусство и природа).
                    $facts = $this->mem->rows("SELECT concept, n, note_ru FROM rita_essence WHERE kind = 'fact' ORDER BY concept, n");
                    $roots = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n", ['fact.topic.' . $f['daypart']]), 'key_name');
                    $pref = array_values(array_filter($facts, function ($x) use ($roots) {
                        foreach ($roots as $r) if ($this->world->isa((string)$x['concept'], (string)$r)) return true;
                        return false;
                    }));
                    if ($pref !== []) $facts = $pref;
                    // Что человек любит — интереснее всего: факты сначала о его любимом (личная память).
                    $likes = json_decode((string)($this->mem->value('SELECT v FROM rita_personal WHERE person = ? AND k = ?', [$person, 'likes']) ?? '[]'), true) ?: [];
                    $mine = array_values(array_filter($this->mem->rows("SELECT concept, n, note_ru FROM rita_essence WHERE kind = 'fact' ORDER BY concept, n"),
                        fn($x) => (bool)array_filter($likes, fn($l) => is_string($l) && !str_starts_with($l, 'lex:') && $this->world->isa((string)$x['concept'], $l))));
                    if ($mine !== []) $facts = $mine;
                    // Нелюбимое — не предлагать.
                    $dis = json_decode((string)($this->mem->value('SELECT v FROM rita_personal WHERE person = ? AND k = ?', [$person, 'dislikes']) ?? '[]'), true) ?: [];
                    $facts = array_values(array_filter($facts, fn($x) => !array_filter($dis, fn($d) => is_string($d) && !str_starts_with($d, 'lex:') && $this->world->isa((string)$x['concept'], $d))));
                    if ($facts !== []) {
                        $k = (int)$this->mem->value('SELECT COUNT(DISTINCT session) FROM rita_episode') % count($facts);
                        $fx = $facts[$k];
                        $this->trace->read("rita_essence:{$fx['concept']}#{$fx['n']}");
                        $out[] = $one('fact_of_day', ['theme' => $fx['concept']], ['note' => $fx['note_ru'], 'fact' => 'fact:' . $fx['n']], 'known');
                    }
                }
                return [$out, []];

            case 'compute':
                $v = $sit['expr'];
                return [[$one('compute', [], ['expr' => self::exprText($sit), 'result' => RitaArith::text($v)], 'computed')], []];

            case 'define':
                // «Что такое микроволновая печь?» — понятие по всей фразе, а не по главному слову разбора (E-98).
                if (($pc = $this->phraseConcept($sit)) !== null && $pc !== $topic) { $topic = $pc; $topicNp = null; }
                if ($topicNp !== null && in_array($topicNp['kind'], ['unknown', 'name'], true)) return [[$this->notKnown(null, $topicNp)], []];
                // «Что значит древний?», «Что значит вычислить?» — признак и действие тоже сущности (Т6, D-291r).
                if ($topic === null && ($wm = $this->wordMeaning($sit)) !== null) return [[$wm], []];
                if ($topic === null) return [[$one('not_understood', [], [], 'unknown')], []];
                if ($this->world->concept($topic) === null) return [[$this->notKnown($topic, $topicNp)], []];
                $told = $this->told($session, $topic);
                if (in_array('define_genus', $told, true)) {
                    // Повторный вопрос: напомнить коротко и добавить то, чего ещё не говорила, — ответ меняется с контекстом.
                    $g = $this->world->relations($topic, 'is_a')[0] ?? null;
                    $propRows = $this->world->relations($topic, 'has_prop');
                    $props = array_map(fn($r) => $r['obj'], $propRows);
                    $propsCertain = array_filter($propRows, fn($r) => !in_array($r['status'], ['known', 'derived'], true)) === [];
                    foreach (['fact', 'has_part', 'made_of', 'made_from', 'used_for', 'can', 'siblings'] as $rel) {
                        $add = $this->relClaims($topic, $rel, $told);
                        if ($add !== [] && $g !== null && in_array($g['status'], ['known', 'derived'], true) && $propsCertain) {
                            $proof = $g['proof']; foreach ($propRows as $p) $proof = [...$proof, ...$p['proof']];
                            return [array_merge([$one('recall', ['theme' => $topic, 'genus' => $g['obj'], 'props' => $props], [], $g['status'], array_values(array_unique($proof)))], $add), []];
                        }
                    }
                }
                return [$this->describe($topic, 'define'), []];

            case 'describe':
                if ($topic === null || $this->world->concept($topic) === null) return [[$this->notKnown($topic, $topicNp)], []];
                return [$this->describe($topic, 'full'), []];

            case 'is_what':
                // «Чем является фехтование?» — род («является видом спорта»); рода нет — целое, частью которого является.
                if ($topic === null || $this->world->concept($topic) === null) return [[$this->notKnown($topic, $topicNp)], []];
                $g = array_values(array_filter($this->world->genera((string)$topic), fn($x) => $this->world->concept($x) !== null))[0] ?? null;
                if ($g !== null) return [[$one('is_kind', ['theme' => $topic, 'items' => [$g]], [], 'known', ["rita_relation:{$topic}|is_a|{$g}"])], []];
                $query = 'part_of';
            // part_of, needs, gives — вопросы базы связей (D-304r): тот же перечень связей, фраза — данными rita_construction.
            case 'can': case 'has_part': case 'made_of': case 'used_for': case 'part_of': case 'needs': case 'gives':
                if ($query === 'needs' && ($topic === null || $this->world->concept($topic) === null)) $topic = $np('dat')['concept'] ?? $topic;   // «что нужно тайне?» — тема в дательном
                if ($topic === null || $this->world->concept($topic) === null) return [[$this->notKnown($topic, $topicNp)], []];
                if ($query === 'made_of' && $this->world->relations($topic, 'made_of') === []) $query = 'made_from';   // состав, а не материал
                $rels = $this->world->relations($topic, $query);
                // Свои назначения есть — назначения рода не добавляются: «бензин — двигаться, перевозить людей», а не ещё
                // «обрабатывать» от нефтепродукта (П-158, E-82).
                if ($query === 'used_for' && array_filter($rels, fn($r) => ($r['from'] ?? $topic) === $topic) !== []) $rels = array_values(array_filter($rels, fn($r) => ($r['from'] ?? $topic) === $topic));
                // Назначение-затычка («двигаться», «работать» — данные think.vague.purpose) ничего не объясняет: если суть
                // понятия известна, «зачем» отвечается ею и фактом с целью («ставят …, чтобы …») (L-305m).
                if ($query === 'used_for' && $rels !== [] && ($vg = $this->vaguePurposeClaim((string)$topic, $rels, $one)) !== null) return [[$vg], []];
                // Части только от рода («квазар — галактика, у галактики есть звёзды») — перенос, а не знание: сказать
                // откуда и что своих частей не записано (L-305m).
                // Своих частей нет, а свой материал записан («атолл — из известняка») — «из чего состоит» отвечается
                // материалом, а не частями рода (L-315m).
                if ($query === 'has_part' && $rels !== [] && array_filter($rels, fn($r) => ($r['from'] ?? $topic) === $topic) === []
                    && array_filter($this->world->relations((string)$topic, 'made_of'), fn($r) => ($r['from'] ?? $topic) === $topic) !== []) return [$this->structureFallback((string)$topic), []];
                if ($query === 'has_part' && $rels !== [] && ($ih = $this->inheritedPartsClaim((string)$topic, $rels, $one)) !== null) return [[$ih], []];
                if ($rels === [] && ($an = $this->analogyClaim((string)$topic, $query)) !== null) return [[$an], []];   // перенос с похожих (D-190m)
                if ($rels === [] && $query === 'has_part') return [$this->structureFallback((string)$topic), []];
                if ($rels === []) return [[$one('no_relation', ['theme' => $topic], ['rel' => $query], 'unknown')], []];
                return [$this->relationListClaims((string)$topic, $query, $rels), []];

            case 'can_check':
                // «Рыба умеет плавать?» — есть ли действие среди умений (с наследованием). Нет в памяти — «не знаю», а не «нет».
                $act = $f['inf'][0] ?? null;
                // «Ты умеешь рассчитывать валы?» — о себе: навык из самомодели, только если его порт есть в коде, и опыт по
                // нему из калибровки (f8-3-4, D-473r). Нет такого навыка — обычный путь по картине мира.
                if ($topic === 'self:rita' && $sit['neg'] !== 'yes' && ($sk = (new RitaSelfModel($this->mem))->skill(array_column($sit['readings'], 'lemma'))) !== null)
                    return [$this->selfSkillClaims($sk), []];
                if ($topic === null || $act === null) return [[$one('not_understood', [], [], 'unknown')], []];
                $acts = $this->world->actionsOfVerb((string)$act);
                // «Пингвин не умеет летать.» — утверждение: исключение из рода (cannot), а не проверка умения.
                if ($sit['neg'] === 'yes' && $sit['qmark'] !== 'yes' && $sit['qword'] === null && $acts !== []) {
                    // Исключение уже записано в картине мира (в том числе в сути понятия, RitaProse) — согласие, а не новая запись.
                    foreach ($this->world->relations($topic, 'cannot') as $r) if (in_array($r['obj'], $acts, true) && in_array($r['status'], ['known', 'derived'], true)) {
                        $this->mind['agreed'] = true;   // согласие с записанным: учиться из этой реплики нечему
                        $say = $this->mindSay('told.agree_cannot', ['subj' => $this->speak->phrase($topic, 'nom'), 'act' => (string)$act]);
                        return [[$one('mind_text', ['theme' => $topic], ['text' => $say, 'action' => $act], 'known', $r['proof']) + ['rel' => 'can', 'polarity' => '-', 'quant' => '']], []];
                    }
                    // Род, от которого пришло умение, — до записи исключения (после него умение уже не читается).
                    $from = null;
                    foreach ($this->world->relations($topic, 'can') as $r) if (in_array($r['obj'], $acts, true) && $r['from'] !== $topic) { $from = (string)$r['from']; break; }
                    $this->world->learn($topic, 'cannot', (string)$acts[0], 'given', "dialog:{$session}:{$turn}");
                    $nm = $this->speak->phrase($topic, 'nom');
                    return [[$one('learned_fix', [], ['text' => 'Запомнила: ' . $nm . ' не умеет ' . $act . ($from !== null ? ' — хотя ' . $this->speak->phrase($from, 'nom', 'pl') . ' обычно умеют. Это исключение' : '')], 'given', ["rita_relation:{$topic}|cannot|{$acts[0]}"])], []];
                }
                // Состояние каждой посылки, включая родовые связи: кандидат и самоизученное — предположение.
                $evidenceStatus = function (array $r): string {
                    $status = $r['status'] === 'self' ? 'hypothesis' : $r['status'];
                    foreach ($r['proof'] as $address) {
                        // Исключение из сути понятия (RitaProse) — запись картины мира.
                        if (str_starts_with((string)$address, 'rita_essence:')) continue;
                        if (!preg_match('/^(rita_relation|rita_derived):([^|]+)\|([^|]+)\|([^|]+)$/D', $address, $m)) { $status = 'unknown'; continue; }
                        $row = $this->mem->row("SELECT status FROM {$m[1]} WHERE subj = ? AND rel = ? AND obj = ?", [$m[2], $m[3], $m[4]]);
                        if ($row === null) { $status = 'unknown'; continue; }
                        $s = in_array($row['status'], ['self', 'candidate'], true) ? 'hypothesis' : RitaWorld::norm((string)$row['status']);
                        $status = RitaWorld::worst($status, $s);
                    }
                    return $status;
                };
                // Исключение важнее умения рода: «Пингвин умеет летать?» — «Нет».
                foreach ($this->world->relations($topic, 'cannot') as $r) if (in_array($r['obj'], $acts, true)) {
                    $status = $evidenceStatus($r);
                    $kind = match ($status) { 'known', 'derived' => 'cannot_yes', 'given' => 'cannot_given', 'hypothesis', 'assumed' => 'cannot_uncertain', default => 'can_unknown' };
                    return [[$one($kind, ['theme' => $topic], ['action' => $act], $status, $r['proof'])], []];
                }
                foreach ($this->world->relations($topic, 'can') as $r) {
                    $c = $this->world->concept($r['obj']);
                    if ($c !== null && $c['head'] === $act) {
                        $status = $evidenceStatus($r);
                        $kind = match ($status) { 'known', 'derived' => 'can_yes', 'given' => 'can_given', 'hypothesis', 'assumed' => 'can_uncertain', default => 'can_unknown' };
                        // Умение, унаследованное от правила рода («обычно»), — допущение, а не доказанное (fable, 02, раздел 3.1, п. 4).
                        // Вслух «обычно» — когда у этого правила рода записаны исключения (птицы летают, но не все); иначе ответ
                        // прямой, а статус и общность всё равно честные: assumed, typical.
                        if ($kind === 'can_yes' && $r['from'] !== $topic && ($r['quant'] ?? '') === 'typical' && $this->frame()->on('typical')) {
                            $hedge = $this->exceptionsOf((string)$r['from'], [$r['obj']]) !== [];
                            return [[$one($hedge ? 'can_typical' : 'can_yes', ['theme' => $topic, 'items' => [$r['obj']]], ['action' => $act, 'quant' => 'typical'], 'assumed', $r['proof'])], []];
                        }
                        return [[$one($kind, ['theme' => $topic, 'items' => [$r['obj']]], ['action' => $act], $status, $r['proof'])], []];
                    }
                }
                return [[$one('can_unknown', ['theme' => $topic], ['action' => $act], 'unknown')], []];

            case 'count':
                $owner = $np('owner')['concept'] ?? null;
                // Часть называют по-разному: «лапы» — obj:paw, «ноги» — и лапы, и ножки, а у паука нога — obj:leg.
                // Синонимы частей — данные rita_order math.part_alias; порядок в списке — близость к спрошенному.
                $partNp = $np('subj') ?? $np('gen') ?? $np('obj');
                $part = $partNp['concept'] ?? ($f['last_part'] ?? null);
                $partIds = [];
                if (is_string($part) && $part !== '') $partIds[] = $part;
                $partHead = is_array($partNp) ? (string)($partNp['head'] ?? '') : '';
                if ($partHead !== '') {
                    foreach ($this->mem->rows("SELECT dir FROM rita_order WHERE tbl = 'math.part_alias' AND version = 1 AND key_name = ? ORDER BY n", [$partHead]) as $r) $partIds[] = (string)$r['dir'];
                }
                $partIds = array_values(array_unique(array_filter($partIds, static fn($p): bool => is_string($p) && $p !== '')));
                $part = $partIds[0] ?? null;
                $state['part'] = $part;
                if ($part !== null && ($sid = $state['scene']->idOf($part)) !== null && ($state['scene']->ents[$sid]['count'] ?? null) !== null) {
                    // Сказанное в разговоре важнее типичного: «в комнате 4 стула» → «по твоим словам — 4 стула».
                    return [[$one('count_given', ['part' => $this->sayAs($state['scene']->ents[$sid])], ['count' => $state['scene']->ents[$sid]['count']], 'given')], []];
                }
                if ($owner === null || $part === null) return [[$one('not_understood', [], [], 'unknown')], []];
                // Ближайшее понятие части важнее синонима: «ноги у кошки» — лапы, «ноги у стола» — ножки. Несколько разных
                // частей одного рода с числом — это отдельные предметы (Фобос и Деймос), а не одно типичное число: такой
                // вопрос решает другой ход (параметр rita_measure «число известных спутников»), а не счёт частей.
                $best = null; $bestIdx = PHP_INT_MAX; $tie = false;
                foreach ($this->world->relations($owner, 'has_part') as $r) {
                    $idx = null;
                    foreach ($partIds as $i => $p) {
                        if ($p === $r['obj'] || $this->world->isa((string)$r['obj'], $p) || $this->world->isa($p, (string)$r['obj'])) { $idx = $i; break; }
                    }
                    if ($idx === null || $r['qty'] === null) continue;
                    if ($idx < $bestIdx) { $best = $r; $bestIdx = $idx; $tie = false; }
                    elseif ($idx === $bestIdx && (string)$r['obj'] !== (string)$best['obj']) $tie = true;
                }
                if ($best !== null && !$tie) {
                    $countStatus = RitaWorld::worst('assumed', $best['status'] === 'self' ? 'hypothesis' : $best['status']);
                    $countKind = in_array($countStatus, ['hypothesis', 'unknown'], true) ? 'count_uncertain' : 'count_typical';
                    // Названо словом человека, а не именем понятия: «Сколько ног у человека?» — «2 ноги», а не «2 ножки»
                    // (у части может быть своё имя: obj:leg — «ножка»). Имя понятия — только когда своего слова нет.
                    $sayPart = $partHead !== '' ? 'lex:' . $partHead : (string)$best['obj'];
                    $claims = [$one($countKind, ['theme' => $owner, 'part' => $sayPart], ['count' => [$best['qty'], 1]], $countStatus, $best['proof'])];
                    foreach ($countKind === 'count_typical' ? $this->world->essence($owner) : [] as $e) {
                        if ($e['rel'] === 'count' && $this->world->isa((string)$best['obj'], (string)$e['obj']) && $e['kind'] === 'accidental') {
                            $claims[] = $one('accidental', ['theme' => $owner, 'part' => $sayPart], ['note' => $e['note_ru']], 'known');
                            foreach ($this->world->essence($owner) as $e2) if ($e2['kind'] === 'essential') { $claims[] = $one('essence', ['theme' => $owner], ['note' => $e2['note_ru']], 'known'); break; }
                        }
                    }
                    return [$claims, []];
                }
                if ($tie) return [[$one('not_understood', [], [], 'unknown')], []];
                return [[$one('no_count', ['theme' => $owner, 'part' => $part], [], 'unknown')], []];

            case 'isa_check':
                $left = $np('left'); $right = $np('right');
                if ($left === null || $right === null) return [[$one('not_understood', [], [], 'unknown')], []];
                $isaCheck = function (string $a, string $b): ?array {
                    $yes = $this->world->isaEvidence($a, $b);
                    if ($yes === null) return null;
                    $no = $this->world->disjointEvidence($a, $b);
                    if ($no === null) return $yes;
                    return ['status' => 'unknown', 'proof' => array_values(array_unique([...$yes['proof'], ...$no['proof']]))];
                };
                $noIsa = function (string $a, string $b) use ($one): array {
                    $g = $this->world->genus($a);
                    $genus = $g !== null ? $this->world->isaEvidence($a, $g) : null;
                    $disjoint = !$this->world->isaPossible($a, $b) ? $this->world->disjointEvidence($a, $b) : null;
                    $proven = $disjoint !== null && $genus !== null;
                    $proof = $proven ? array_values(array_unique([...$disjoint['proof'], ...$genus['proof']])) : [];
                    return $one('isa_no', ['theme' => $a, 'genus' => $b, 'real' => $g ?? $a], [], $proven ? 'derived' : 'unknown', $proof);
                };
                // «Стол и стул — это мебель?» — проверить каждого слева: все да — одним ответом, иначе по каждому.
                $lefts = array_values(array_filter($sit['nps'], fn($n) => ($n['side'] ?? '') === 'left' && $n['prep'] === null && is_string($n['concept'])));
                if (count($lefts) > 1 && is_string($right['concept'])) {
                    $yes = [];
                    $conflicts = [];
                    foreach ($lefts as $k => $n) if (($e = $isaCheck((string)$n['concept'], (string)$right['concept'])) !== null) {
                        if ($e['status'] === 'unknown') $conflicts[$k] = $e; else $yes[$k] = $e;
                    }
                    if (count($yes) === count($lefts)) return [[$one('isa_yes_many', ['items' => array_column($lefts, 'concept'), 'genus' => $right['concept']], [], 'derived', array_values(array_unique(array_merge(...array_column($yes, 'proof')))))], []];
                    $out = [];
                    foreach ($lefts as $k => $n) {
                        $out[] = isset($yes[$k])
                            ? $one('isa_yes', ['theme' => $n['concept'], 'genus' => $right['concept']], [], $yes[$k]['status'], $yes[$k]['proof'])
                            : (isset($conflicts[$k])
                                ? $one('isa_conflict', ['theme' => $n['concept'], 'genus' => $right['concept']], [], 'unknown', $conflicts[$k]['proof'])
                                : $noIsa((string)$n['concept'], (string)$right['concept']));
                    }
                    return [$out, []];
                }
                if ($left['kind'] === 'unknown') return [[$one('unknown_word', [], ['word' => $left['head']], 'unknown')], []];
                if ($right['kind'] === 'unknown') return [[$one('unknown_word', [], ['word' => $right['head']], 'unknown')], []];
                $a = (string)$left['concept']; $b = (string)$right['concept'];
                if (($isaEvidence = $isaCheck($a, $b)) !== null) {
                    if ($isaEvidence['status'] === 'unknown') return [[$one('isa_conflict', ['theme' => $a, 'genus' => $b], [], 'unknown', $isaEvidence['proof'])], []];
                    $claims = [$one('isa_yes', ['theme' => $a, 'genus' => $b], [], $isaEvidence['status'], $isaEvidence['proof'])];
                    foreach ($left['attrs'] as $attr) {
                        foreach ($this->world->essence($b) as $e) {
                            if ($attr['concept'] !== null && $e['kind'] === 'accidental' && $this->world->isa((string)$attr['concept'], (string)$e['obj'])) {
                                $claims[] = $one('accidental', ['theme' => $b, 'part' => $e['obj']], ['note' => $e['note_ru']], 'known');
                                foreach ($this->world->essence($b) as $e2) if ($e2['kind'] === 'essential') { $claims[] = $one('essence', ['theme' => $b], ['note' => $e2['note_ru']], 'known'); break; }
                                break 2;
                            }
                        }
                    }
                    return [$claims, []];
                }
                return [[$noIsa($a, $b)], []];

            case 'learn_isa':
                return $this->learnIsa($np('left'), $np('right'), $src, $sit);

            case 'name_self':
                return [[$one('name', ['theme' => self::SELF], ['name' => $this->world->concept(self::SELF)['head'] ?? ''], 'known')], []];

            case 'name_of':
                // «Как зовут кота?» — имя сущности сцены.
                $who = $np('obj');
                $sid = $who !== null && is_string($who['concept']) ? $state['scene']->idOf($who['concept']) : null;
                if ($sid === null || ($state['scene']->ents[$sid]['name'] ?? null) === null) return [[$one('name_of_unknown', ['theme' => (string)($sid !== null ? $this->sayAs($state['scene']->ents[$sid]) : ($who['concept'] ?? ''))], [], 'unknown')], []];
                return [[$one('name_of', ['theme' => $this->sayAs($state['scene']->ents[$sid])], ['name' => $state['scene']->ents[$sid]['name']], 'given')], []];

            case 'name_ask':
                $name = $this->mem->value('SELECT v FROM rita_personal WHERE person = ? AND k = ?', [$person, 'name']);
                return [[$name === null ? $one('name_unknown', [], [], 'unknown') : $one('name_person', [], ['name' => $name], 'given')], []];

            case 'name_tell':
                $name = $sit['names'][0] ?? null;
                if ($name === null) return [[$one('not_understood', [], [], 'unknown')], []];
                $who = $np('obj');
                if ($who !== null && in_array($who['head'], ['он', 'она', 'оно'], true)) {
                    // Имя дают живому: «его зовут Барсик» — последнее живое существо этого рода, а не стол.
                    $alive = fn(array $e): bool => (int)($this->word->lemma((string)$e['head'])['anim'] ?? 0) === 1
                        || (($c = $this->world->findByName((string)$e['head'], [])) !== null && $this->world->isa($c, 'obj:living'));
                    $who['concept'] = $state['scene']->resolve($who['head'], $alive) ?? $who['concept'];
                }
                if ($who !== null && $who['head'] !== 'я' && is_string($who['concept']) && ($sid = $state['scene']->idOf($who['concept'])) !== null) {
                    // «Его зовут Барсик» — имя сущности сцены (кот), а не собеседника.
                    $state['scene']->ents[$sid]['name'] = $name;
                    $state['scene']->touch();
                    return [[$one('named', ['theme' => $this->sayAs($state['scene']->ents[$sid])], ['name' => $name], 'given')], ["rita_wm:{$session}|scene"]];
                }
                $this->mem->exec('REPLACE INTO rita_personal (person, k, v, turn) VALUES (?,?,?,?)', [$person, 'name', $name, $turn]);
                return [[$one('name_learned', [], ['name' => $name], 'given')], ["rita_personal:{$person}|name"]];

            case 'state':
                $rels = $this->world->relations(self::SELF, 'state');
                return [[$one('state', ['theme' => self::SELF, 'items' => array_map(fn($r) => $r['obj'], $rels)], [], 'known')], []];

            case 'unknown_words':
                if (($g = $this->guess($sit)) !== null) { $state['effective'] = 'define'; return [array_merge([$one('guess', ['theme' => $g], [], 'hypothesis')], $this->describe($g, 'define')), []]; }
                return [[$one('unknown_word', [], ['word' => $sit['unknown'][0]], 'unknown')], []];
        }
        // Фраза целиком не понята: достроить смысл по узнанным сущностям — ответить о главной, назвав это догадкой.
        if (($g = $this->guess($sit)) !== null) { $state['effective'] = 'define'; return [array_merge([$one('guess', ['theme' => $g], [], 'hypothesis')], $this->describe($g, 'define')), []]; }
        return [[$one('not_understood', [], [], 'unknown')], []];
    }

    /** Доказательство словами: «rita_relation:obj:table|has_part|obj:leg» → «стол — ножка»; прочее — как есть. */
    /**
     * Фраза после рамки вопроса («что такое», «это» — rita_order define.frame) → понятие картины мира по всем её словам
     * (RitaWorld::findByPhrase): у каждого слова — все леммы разбора и само слово. → id или null
     */
    private function phraseConcept(array $sit): ?string
    {
        $frame = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'define.frame' AND version = 1"), 'key_name');
        $words = []; $after = false;
        foreach ($sit['readings'] as $r) {
            $raw = mb_strtolower((string)$r['word']);
            if (!preg_match('/\p{L}/u', $raw)) continue;
            if (!$after) { if (in_array($raw, $frame, true) || in_array(mb_strtolower((string)($r['lemma'] ?? '')), $frame, true)) $after = true; continue; }
            // Первым — само слово, дальше — все леммы разбора (без слияния с первым: лемма может совпасть со словом).
            $words[] = array_merge([$raw], array_values(array_unique(array_map(fn($a) => mb_strtolower((string)$a['lemma']), $this->word->analyze($raw)))));
        }
        $adj = new RitaAdjective($this->mem, $this->world, $this->word);
        $via = function (string $l) use ($adj): ?string { $mn = $adj->meaning($l); return ($mn['kind'] ?? '') === 'relational' && is_string($mn['via'] ?? null) ? (string)$mn['via'] : null; };
        $id = $after ? $this->world->findByPhrase($words, $via) : null;
        if ($id === null) return null;
        // Признак без падежной пометки — прилагательное, числительное или местоимение; существительное там («оборудование
        // | станина») — имя записано неверно (L-164): понятие не берётся, иначе Рита скажет «Оборудование станина».
        foreach (preg_split('/\s+/u', trim((string)($this->world->concept($id)['mods'] ?? ''))) ?: [] as $t) {
            if ($t === '' || str_contains($t, ':')) continue;
            $an = $this->word->analyze(mb_strtolower($t));
            if ($an !== [] && array_filter($an, fn($a) => in_array($a['pos'], ['ADJ', 'NUM', 'PRON'], true)) === []) return null;
        }
        return $id;
    }

    private function proofWords(string $p): string
    {
        if (!preg_match('/^rita_\w+:([a-z]+:[\w-]+)(?:\|\w+\|([a-z]+:[\w-]+))?/', $p, $m)) return $p;
        $name = fn(string $id) => (string)($this->mem->value('SELECT head FROM rita_concept WHERE id = ?', [$id]) ?? $id);
        return '«' . $name($m[1]) . (isset($m[2]) && $m[2] !== '' ? ' — ' . $name($m[2]) : '') . '»';
    }

    /**
     * Наилучшее объяснение нескольких наблюдений (RitaAbduction::explain, D-470r): одна причина, объясняющая все, —
     * «explain»; две — «explain_two»; уверенности мало — ещё и наблюдение, которое лучше всего различит причины
     * («explain_check»). null — если ни одна гипотеза не объясняет всех наблюдений (тогда обычный ход «откуда»).
     */
    private function explainClaims(array $events, ?string $theme): ?array
    {
        try { $r = (new RitaAbduction($this->mem))->explain($events); } catch (Throwable) { return null; }
        $best = $r['best'];
        if ($best === null || $best['misses'] !== [] || count($best['causes']) > 2) return null;
        $proof = [];
        foreach ($best['causes'] as $c) foreach ($best['covers'] as $o) $proof[] = "rita_abduce:{$c}|{$o}";
        $effects = [];
        $prevSubj = null;
        foreach ($best['covers'] as $k => $o) {
            $subj = $this->world->subjOf($o);
            $effects[] = $this->ev($o, $theme, 'pres', $k > 0 && $subj === $prevSubj ? ['nosubj' => true] : []);
            $prevSubj = $subj;
        }
        $status = $r['sure'] ? 'derived' : 'hypothesis';
        $values = ['effects' => $effects, 'p' => $best['p']];
        if (count($best['causes']) === 1) {
            $out = [['kind' => 'explain', 'roles' => ['theme' => $theme], 'values' => $values + ['cause' => $this->ev($best['causes'][0], $theme)],
                'status' => $status, 'proof' => $proof]];
        } else {
            $out = [['kind' => 'explain_two', 'roles' => ['theme' => $theme], 'values' => $values + ['causes' => array_map(fn($c) => $this->ev($c, $theme), $best['causes'])],
                'status' => 'hypothesis', 'proof' => $proof]];
        }
        if (!$r['sure'] && is_array($r['test']) && (float)$r['test']['gain'] > 0) {
            $out[] = ['kind' => 'explain_check', 'roles' => ['theme' => $theme], 'values' => ['observe' => $this->ev((string)$r['test']['observe'], $theme),
                'gain' => $r['test']['gain']], 'status' => 'hypothesis', 'proof' => ["rita_abduce_test:{$r['test']['observe']}"]];
        }
        return $out;
    }

    /** Последствия условия «если …»: happen — следствия и следствия следствий; gone — пропавшее и оставшееся от других причин. */
    private function whatIfClaims(array $w, \Closure $one): array
    {
        $cf = new RitaCounterfactual($this->mem);
        $t = is_string($w['subj'] ?? null) ? (string)$w['subj'] : null;
        $evs = array_values(array_map('strval', (array)($w['events'] ?? [])));
        if ($evs === []) return [$one('why_unknown', [], [], 'unknown')];
        if (($w['mode'] ?? '') === 'happen') {
            $ev = $evs[0];
            $r = $cf->ripple([$ev], 2, 3);
            $d1 = array_values(array_filter($r, fn($x) => $x['depth'] === 1));
            if ($d1 === []) return [$one('why_unknown', [], [], 'unknown')];
            $out = [$this->effectsClaim($ev, (string)($t ?? $this->world->subjOf($ev)))];
            $first = $d1[0]['ev'];
            $d2 = array_values(array_filter($r, fn($x) => $x['depth'] === 2 && $x['from'] === $first));
            if ($d2 !== []) $out[] = $one('effects_more', ['theme' => $t], ['cause' => $this->ev($first, null, 'pres', ['inv' => true]),
                'effects' => array_map(fn($x) => $this->ev($x['ev'], null), array_slice($d2, 0, 2))], 'derived',
                array_map(fn($x) => "rita_causal:{$first}|{$x['ev']}", array_slice($d2, 0, 2)));
            return $out;
        }
        // Главное событие исчезнувшего — с наибольшим числом следствий («дождь идёт», а не «дождь в городском квартале»):
        // его следствия называются первыми, оставшееся от других причин берётся из них же.
        $rank = []; foreach ($evs as $i => $e) $rank[$e] = [count($this->world->effects($e)), -$i];
        usort($evs, fn($a, $b) => $rank[$b] <=> $rank[$a]);
        $main = $evs[0];
        $k = $cf->knockout($evs, 2);
        // Первыми — пропажи с последствиями (за ними тянется цепь), дальше — в порядке данных.
        $d1 = array_values(array_filter($k['lost'], fn($x) => $x['depth'] === 1));
        $pos = array_flip(array_column($d1, 'ev'));
        usort($d1, fn($a, $b) => count($this->world->effects($b['ev'])) <=> count($this->world->effects($a['ev'])) ?: $pos[$a['ev']] <=> $pos[$b['ev']]);
        $lost = array_slice($d1, 0, 3);
        $negList = function (array $xs): array {
            $items = []; $prev = null;
            foreach (array_values($xs) as $i => $x) { $s = $this->world->subjOf($x['ev']); $items[] = $this->ev($x['ev'], null, 'pres', ['neg' => true] + ($i > 0 && $s === $prev ? ['nosubj' => true] : [])); $prev = $s; }
            return $items;
        };
        $out = [];
        if ($lost !== []) {
            $out[] = ['kind' => 'whatif_lost', 'roles' => ['theme' => $t], 'values' => ['lost' => $negList($lost)], 'status' => 'derived',
                'proof' => array_map(fn($x) => "rita_causal:{$x['from']}|{$x['ev']}", $lost)];
            // Второй шаг каскада: что пропадёт следом за названным («цветок не опыляется → плод не завязывается»).
            $shown = array_flip(array_column($lost, 'ev'));
            $d2 = array_slice(array_values(array_filter($k['lost'], fn($x) => $x['depth'] === 2 && isset($shown[$x['from']]))), 0, 2);
            if ($d2 !== []) $out[] = ['kind' => 'whatif_cascade', 'roles' => ['theme' => $t], 'values' => ['lost' => $negList($d2)], 'status' => 'derived',
                'proof' => array_map(fn($x) => "rita_causal:{$x['from']}|{$x['ev']}", $d2)];
        }
        // Оставшееся от других причин — прямое следствие главного события, в порядке данных, с немногими другими причинами.
        foreach ($k['weak'] as $x) {
            if ($x['from'] !== $main || count($x['others']) > 3) continue;
            $out[] = ['kind' => 'whatif_weak', 'roles' => ['theme' => $t], 'values' => ['weak' => $this->ev($x['ev'], null),
                'others' => array_map(fn($c) => $this->ev($c, null), $x['others'])], 'status' => 'derived',
                'proof' => array_map(fn($c) => "rita_causal:{$c}|{$x['ev']}", $x['others'])];
            break;
        }
        if ($out === []) $out[] = ['kind' => 'whatif_none', 'roles' => ['theme' => $t], 'values' => [], 'status' => 'derived', 'proof' => []];
        return $out;
    }

    /** Средства против вредного процесса: свои (remedy_direct) и перенесённые по аналогии (remedy_analog + remedy_check). */
    private function preventClaims(array $p, \Closure $one): array
    {
        $an = new RitaAnalogyEngine($this->mem, $this->world);
        $proc = (string)($p['process'] ?? '');
        if ($proc === '') return [$one('why_unknown', [], [], 'unknown')];
        $r = $an->remedies($proc, 2);
        $list = function (array $names): string {
            if (count($names) <= 1) return (string)($names[0] ?? '');
            $last = array_pop($names);
            return implode(', ', $names) . ' ' . $this->conjAnd() . ' ' . $last;
        };
        $out = [];
        if ($r['direct'] !== []) {
            $names = array_map(fn($x) => $an->nameOf($x), array_slice($r['direct'], 0, 3));
            $out[] = ['kind' => count($names) > 1 ? 'remedy_many' : 'remedy_one', 'roles' => [], 'values' => ['items' => $list($names)],
                'status' => 'known', 'proof' => array_map(fn($x) => "rita_process_link:{$x}|prevents|{$proc}", array_slice($r['direct'], 0, 3))];
        } else {
            $out[] = ['kind' => 'remedy_none', 'roles' => [], 'values' => [], 'status' => 'unknown', 'proof' => []];
        }
        // Своё средство есть — аналогия называется, только если схемы близки (rita_order mind.analogy analog_min);
        // своего нет — и слабая аналогия полезна как подсказка.
        $min = (float)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'mind.analogy' AND version = 1 AND key_name = 'analog_min'") ?? 0.4);
        if ($r['direct'] !== []) $r['analog'] = array_values(array_filter($r['analog'], fn($a) => (float)$a['score'] >= $min));
        foreach (array_slice($r['analog'], 0, $r['direct'] === [] ? 2 : 1) as $i => $a) {
            $out[] = ['kind' => $r['direct'] === [] && $i === 0 ? 'remedy_analog' : 'remedy_analog_more', 'roles' => [],
                'values' => ['remedy' => $an->nameOf($a['remedy']), 'against' => $an->nameOf($a['against']), 'schema' => $an->nameOf($a['shared'][0])],
                'status' => 'hypothesis', 'proof' => ["rita_process_link:{$a['remedy']}|prevents|{$a['against']}", "rita_process_link:{$proc}|is_a|{$a['shared'][0]}"]];
        }
        if ($r['analog'] !== []) $out[] = ['kind' => 'remedy_check', 'roles' => [], 'values' => [], 'status' => 'hypothesis', 'proof' => []];
        return $out;
    }

    /** Союз перечисления «и» — слово из данных (rita_order prevent.cue, dir = and); нет строки — запятая. */
    private function conjAnd(): string
    {
        return (string)($this->mem->value("SELECT key_name FROM rita_order WHERE tbl = 'prevent.cue' AND version = 1 AND dir = 'and' LIMIT 1") ?? ',');
    }

    /** Ответ о своём навыке: что умею (порт есть в коде) и опыт по этому классу задач — или честное «опыта мало». */
    private function selfSkillClaims(array $sk): array
    {
        $proof = ["rita_self_skill:{$sk['id']}", "port:{$sk['port']}"];
        $out = [['kind' => 'self_can', 'roles' => ['theme' => 'self:rita'], 'values' => ['note' => $sk['note']], 'status' => 'known', 'proof' => $proof]];
        if ((int)$sk['n'] >= 3 && $sk['reliability'] !== null)
            $out[] = ['kind' => 'self_can_exp', 'roles' => ['theme' => 'self:rita'], 'values' => ['n' => (string)$sk['n'], 'pct' => (string)(int)round(100 * (float)$sk['reliability'])],
                'status' => 'known', 'proof' => ["rita_self_calibration:task:{$sk['task']}"]];
        else $out[] = ['kind' => 'self_can_new', 'roles' => ['theme' => 'self:rita'], 'values' => [], 'status' => 'known', 'proof' => ["rita_self_calibration:task:{$sk['task']}"]];
        return $out;
    }

    /** «Зачем» при назначении-затычке: суть понятия и факт с целью из картины мира, иначе null. */
    private function vaguePurposeClaim(string $topic, array $rels, callable $one): ?array
    {
        $vague = array_values(array_filter(explode('|', (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'think.vague' AND key_name = 'purpose' AND version = 1") ?? ''))));
        if ($vague === [] || array_diff(array_column($rels, 'obj'), $vague) !== []) return null;
        $marker = (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'think.vague' AND key_name = 'purpose_marker' AND version = 1") ?? '');
        $essence = null; $fact = null; $proof = [];
        foreach ($this->world->essence($topic) as $e) {
            if ($essence === null && $e['kind'] === 'essential') { $essence = (string)$e['note_ru']; $proof[] = "rita_essence:{$topic}#{$e['n']}"; }
            if ($fact === null && $e['kind'] === 'fact' && $marker !== '' && preg_match('/(' . $marker . ')/u', (string)$e['note_ru'])) { $fact = (string)$e['note_ru']; $proof[] = "rita_essence:{$topic}#{$e['n']}"; }
        }
        if ($essence === null && $fact === null) return null;
        $up = static fn(string $x): string => mb_strtoupper(mb_substr($x, 0, 1)) . mb_substr($x, 1);
        $text = $this->mindSay($fact !== null ? 'vague.purpose_fact' : 'vague.purpose', ['essence' => $up(rtrim((string)$essence, '.')), 'fact' => rtrim((string)$fact, '.')]);
        if ($text === '') return null;
        return $one('mind_text', ['theme' => $topic], ['text' => $text], 'known', $proof);
    }

    /** Части только от рода: «X — род, а у рода обычно есть …; своих частей X не записано». */
    private function inheritedPartsClaim(string $topic, array $rels, callable $one): ?array
    {
        if (array_filter($rels, fn($r) => ($r['from'] ?? $topic) === $topic) !== []) return null;
        $from = (string)($rels[0]['from'] ?? '');
        if ($from === '' || $from === $topic) return null;
        $items = implode(', ', array_map(fn($r) => $this->speak->phrase((string)$r['obj'], 'nom', 'pl'), $rels));
        $text = $this->mindSay('inherit.parts', ['subj' => $this->speak->phrase($topic, 'nom'), 'subj_gen' => $this->speak->phrase($topic, 'gen'),
            'genus' => $this->speak->phrase($from, 'nom'), 'genus_gen' => $this->speak->phrase($from, 'gen', 'pl'), 'items' => $items]);
        if ($text === '') return null;
        $text = mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
        return $one('mind_text', ['theme' => $topic], ['text' => $text], 'derived', array_values(array_unique(array_merge(...array_column($rels, 'proof')))));
    }

    /** Глагол вопроса требует, чтобы шаг истории говорил о том же (данные query.event_verb: verb:вид и cue:вид), D-629m. */
    private function eventVerbMismatch(array $sit, string $note): bool
    {
        $verb = (string)($sit['verb'] ?? '');
        if ($verb === '') return false;
        $rows = $this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'query.event_verb' AND version = 1 ORDER BY n");
        $cue = [];
        foreach ($rows as $r) if (str_starts_with((string)$r['key_name'], 'cue:')) $cue[substr((string)$r['key_name'], 4)] = (string)$r['dir'];
        foreach ($rows as $r) {
            if (!str_starts_with((string)$r['key_name'], 'verb:')) continue;
            $kind = substr((string)$r['key_name'], 5);
            if (preg_match('/' . $r['dir'] . '/u', $verb) === 1 && isset($cue[$kind])) return preg_match('/' . $cue[$kind] . '/u', mb_strtolower($note)) !== 1;
        }
        return false;
    }
}
