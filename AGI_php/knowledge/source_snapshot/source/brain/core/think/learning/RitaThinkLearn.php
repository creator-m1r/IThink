<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Обучение в разговоре: «X — это Y», связи со слов человека, тест, урок, глаз.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkLearn
{
    /**
     * Задача того же вида с другими условиями и проверка ответа. Просьба — леммы rita_order quiz.ask (задача + дать,
     * придумать, составить …). Конструкция последней решённой задачи сеанса (лист разбора, вывод solve) — шаблон с числами-
     * переменными; новые числа подставляются, задача решается тем же путём пониманием и должна решиться тем же
     * алгоритмом с целым ответом. Ответ человека — число на ожидаемую задачу (рабочая память quiz).
     */
    private function quiz(string $session, string $text): ?array
    {
        $say = function (string $kind, array $values) use ($session): array {
            $reply = (new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace()))->realize($kind, ['kind' => $kind, 'roles' => [], 'values' => $values], []);
            $reply = preg_match('/[.!?…]$/u', $reply) ? $reply : $reply . '.';
            $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]);
            $this->board?->conclude('quiz', ['kind' => $kind] + $values);
            return ['reply' => $reply, 'act' => 'request', 'competence' => 'talk.answer', 'query' => $kind, 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => $kind, 'text' => $reply]],
                'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'quiz', 'depth' => 'normal', 'imagine' => null];
        };
        $toks = $this->portCall('solver.mind', ['op' => 'tokens', 'text' => $text]);
        $nums = array_values(array_filter($toks, fn($t) => $t['t'] === 'num'));
        $words = array_values(array_filter($toks, fn($t) => $t['t'] === 'word'));
        // Ответ на заданную задачу: одно число и не больше трёх слов («42», «ответ 42», «получится 42 км»).
        $exp = json_decode((string)($this->wmGet($session, 'quiz') ?? ''), true);
        if (is_array($exp) && count($nums) === 1 && count($words) <= 3) {
            $this->wmSet($session, 'quiz', 'quiz', 0, '');
            $v = $nums[0]['v'][0] / $nums[0]['v'][1];
            return abs($v - (float)$exp['value']) < 1e-9 ? $say('quiz_right', ['answer' => (string)$exp['answer']]) : $say('quiz_wrong', ['answer' => (string)$exp['answer']]);
        }
        $lemmas = [];
        foreach ($words as $w) foreach ($this->word->analyze((string)$w['low']) as $a) $lemmas[(string)$a['lemma']] = true;
        $ask = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'quiz.ask' AND version = 1"), 'dir', 'key_name');
        $need = array_unique(array_values($ask));
        foreach ($need as $role) if (array_filter(array_keys($ask), fn($k) => $ask[$k] === $role && isset($lemmas[$k])) === []) return null;
        if ($nums !== [] || count($words) > 8) return null;
        $last = null;
        foreach (RitaBoard::history($this->mem, $session, 'solve', 20) as $h) if (($h['body']['ok'] ?? false) && preg_match('/\d/u', (string)($h['body']['goal'] ?? ''))) { $last = $h['body']; break; }
        if ($last === null) return $say('quiz_none', []);
        $goal = (string)$last['goal'];
        $family = explode(':', (string)$last['solver'])[0];
        // Номер задачи в сеансе: каждая следующая — с другими условиями.
        $turn = (int)($this->wmGet($session, 'quiz_n') ?? 0) + 1;
        $this->wmSet($session, 'quiz_n', 'quiz', 0, (string)$turn);
        for ($try = 0; $try < 6; $try++) {
            $k = 0;
            // Новые условия: каждое число условия — другое, того же порядка (детерминированно по номеру задачи и попытке);
            // существительное после числа согласуется с новым числом («2 часа» → «5 часов»).
            $new = (string)preg_replace_callback('/(\d+)(\s+)(\p{L}+)?/u', function ($m) use (&$k, $turn, $try) {
                $n = (int)$m[1]; $k++;
                $step = max(1, intdiv($n, 4)) * (1 + ($turn + $try + $k) % 3);
                $v = $n + $step;
                return $v . $m[2] . (isset($m[3]) ? $this->countForm((string)$m[3], $n, $v) : '');
            }, $goal);
            $sol = $this->comprehension()->solve($new);
            if ($sol === null || !$sol['ok'] || explode(':', (string)$sol['solver'])[0] !== $family) continue;
            $val = is_array($sol['value'] ?? null) && $sol['value'][1] != 0 ? $sol['value'][0] / $sol['value'][1] : null;
            if ($val === null) foreach ($this->portCall('solver.mind', ['op' => 'tokens', 'text' => (string)$sol['answer']]) as $t) if ($t['t'] === 'num') { $val = $t['v'][0] / $t['v'][1]; break; }
            if ($val === null || abs($val - round($val)) > 1e-9 || $val < 0) continue;
            $this->wmSet($session, 'quiz', 'quiz', 0, json_encode(['text' => $new, 'value' => $val, 'answer' => $sol['answer']], JSON_UNESCAPED_UNICODE));
            return $say('quiz_task', ['task' => $new]);
        }
        return $say('quiz_none', []);
    }

    /**
     * Форма существительного после нового числа: если слово стояло в счётной форме старого числа (1 — им. ед., 2–4 — род.
     * ед., 5+ — род. мн.), оно ставится в счётную форму нового: «2 часа» → «5 часов», «5 яблок» → «3 яблока».
     */
    private function countForm(string $word, int $old, int $new): string
    {
        $form = fn(int $n) => $n % 10 === 1 && $n % 100 !== 11 ? 'nom_sg' : ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14) ? 'gen_sg' : 'gen_pl');
        $low = mb_strtolower($word);
        foreach ($this->word->analyze($low) as $a) {
            if (($a['pos'] ?? '') !== 'NOUN' || (string)$a['gram'] !== $form($old) && !($form($old) === 'nom_sg' && $a['gram'] === 'acc_sg')) continue;
            $f = $this->word->inflect((string)$a['lemma'], $form($new));
            if ($f !== null && $f !== '') return mb_substr($word, 0, 1) !== mb_substr($low, 0, 1) ? mb_strtoupper(mb_substr($f, 0, 1)) . mb_substr($f, 1) : $f;
        }
        return $word;
    }

    /**
     * Обучение человека (RitaTeach): просьба учить, ход урока или ответ на вопрос урока. Состояние — в рабочей памяти
     * собеседника (rita_wm teach). Примеры и задачи урока решает отдельный цикл мышления под общим сеансом teach:solve —
     * в нём только тексты задач из данных, ничего личного.
     */
    private function teach(string $session, string $text): ?array
    {
        if (mb_strlen($text) > 300) return null;
        $state = json_decode((string)($this->wmGet($session, 'teach') ?? ''), true);
        $solve = function (string $task): string {
            $key = 'task:' . md5($task);
            if (($v = $this->wmGet('teach:solve', $key)) !== null) return $v;
            $reply = (string)((new RitaThink($this->mem, null))->think('teach:solve', $task)['reply'] ?? '');
            $this->wmSet('teach:solve', $key, 'teach', 0, $reply);
            return $reply;
        };
        $r = (new RitaTeach($this->mem, $this->word, $this->world, $this->sentence, $solve))->handle($text, is_array($state) ? $state : null);
        if ($r === null) return null;
        // Человек вышел из проверки встречным вопросом: состояние стёрто, реплика думается как обычно.
        if ($r['kind'] === 'left') { $this->mem->exec('DELETE FROM rita_wm WHERE session = ? AND id = ?', [$session, 'teach']); return null; }
        $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]);
        if ($r['state'] === null) $this->mem->exec('DELETE FROM rita_wm WHERE session = ? AND id = ?', [$session, 'teach']);
        else $this->wmSet($session, 'teach', 'teach', $turn, json_encode($r['state'], JSON_UNESCAPED_UNICODE));
        $this->board?->conclude('teach', ['kind' => $r['kind'], 'topic' => $r['state']['topic'] ?? null], $text);
        return ['reply' => $r['reply'], 'act' => 'request', 'competence' => 'teach', 'query' => 'teach_' . $r['kind'], 'move' => 'answer', 'claims' => [],
            'plan' => [['kind' => 'teach_' . $r['kind'], 'text' => $r['reply']]], 'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(),
            'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'teach', 'depth' => 'normal', 'imagine' => null, 'teach' => ['kind' => $r['kind'], 'state' => $r['state']]];
    }

    /**
     * Связь уровней из рассказа: глагол отдачи (sys.give_verbs), кто даёт — именительный, кому — дательный, что —
     * винительный; обе стороны — модели, одна содержит другую («сеть» — модель над моделью второй стороны).
     * → утверждение «запомнила» или null
     */
    private function learnLinkTold(array $sit, string $src): ?array
    {
        $give = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'sys.give_verbs' AND version = 1"), 'key_name');
        if (!in_array($sit['verb'], $give, true) || $sit['qmark'] === 'yes' || $sit['qword'] !== null) return null;
        $sys = new RitaSystem($this->mem, $this->world, $this->trace);
        $giver = null; $receiver = null; $what = [];
        foreach ($sit['nps'] as $n) {
            if ($n['prep'] !== null) continue;
            $c = (array)$n['cases'];
            if ($giver === null && in_array('nom', $c, true) && !in_array('acc', $c, true) || ($giver === null && $n === $sit['nps'][0])) { $giver = $n; continue; }
            if ($receiver === null && in_array('dat', $c, true)) { $receiver = $n; continue; }
            if (in_array('acc', $c, true)) {
                $pl = false;
                foreach ($sit['readings'] as $rd) if (($rd['lemma'] ?? null) === $n['head'] && $rd['gram'] !== []) { $pl = array_filter($rd['gram'], fn($g) => !str_ends_with((string)$g, '_pl')) === []; break; }
                $what[] = $this->speak->phrase('lex:' . $n['head'], 'nom', $pl ? 'pl' : 'sg', array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $n['mods'] ?? []))));
            }
        }
        if ($giver === null || $receiver === null || $what === []) return null;
        $modelOf = function (array $n) use ($sys): ?string {
            $c = is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept'] : $this->world->findByName((string)$n['head'], []);
            return $c !== null ? ($sys->modelOf($c)[0] ?? null) : null;
        };
        $mg = ($giver['head'] ?? '') === 'сеть' ? null : $modelOf($giver);
        $mr = ($receiver['head'] ?? '') === 'сеть' ? null : $modelOf($receiver);
        // «Сеть» — модель над моделью другой стороны (без своего рода места).
        $net = fn(?string $other) => $other === null ? null : (array_values(array_filter($sys->outer($other), fn($o) => !$o[2]))[0][0] ?? null);
        if ($mg === null) $mg = $net($mr);
        if ($mr === null) $mr = $net($mg);
        if ($mg === null || $mr === null) return null;
        if ($sys->contains($mg, $mr)) { $up = $mg; $dn = $mr; $dir = 'down'; } elseif ($sys->contains($mr, $mg)) { $up = $mr; $dn = $mg; $dir = 'up'; } else return null;
        $sys->learnLink($up, $dn, $dir, $what, $src);
        $gT = (string)$sys->model($dir === 'down' ? $up : $dn)['title_ru']; $rT = (string)$sys->model($dir === 'down' ? $dn : $up)['title_ru'];
        return ['kind' => 'sys_link', 'roles' => [], 'values' => ['giver' => $gT, 'receiver' => $this->titleIn($rT, 'dat'), 'list' => self::andList($sys->links($up, $dn, $dir))], 'status' => 'given', 'proof' => ["rita_org_link:{$up}|{$dn}|{$dir}"]];
    }

    /** «X — это Y»: X незнакомо — новое понятие (слово-кандидат по word.guess), связь is_a со статусом given. */
    private function learnIsa(?array $left, ?array $right, string $src, array $sit = []): array
    {
        // «X — это вид (разновидность, тип) Y» — род X не «вид», а Y: «лирический стих — это вид стихотворной формы».
        $nps = $sit['nps'] ?? [];
        foreach ($nps as $k => $n) {
            if (in_array($n['head'], ['вид', 'разновидность', 'тип', 'сорт', 'подвид'], true) && isset($nps[$k + 1]) && $nps[$k + 1]['prep'] === null) { $right = $nps[$k + 1]; break; }
        }
        if ($left === null || $right === null) return [[['kind' => 'not_understood', 'roles' => [], 'values' => [], 'status' => 'unknown', 'proof' => []]], []];
        if ($right['kind'] === 'unknown' || $right['concept'] === null) {
            return [[['kind' => 'unknown_word', 'roles' => [], 'values' => ['word' => $right['head']], 'status' => 'unknown', 'proof' => []]], []];
        }
        $learned = [];
        $named = $this->world->findByName((string)$right['head'], array_map(fn($m) => $m['lemma'], $right['mods']));
        $right['concept'] = $this->graphConcept($right, $src, $learned);
        if ($named !== null) $right['mods'] = [];   // свойства уже входят в имя контейнера
        // Род с зависимым в родительном: «техника живописи» — не просто «техника», а своё понятие (вид техники).
        $ri = array_search($right, $nps, true);
        foreach ($nps as $k => $n) if ($n['head'] === $right['head'] && ($n['side'] ?? '') === 'right') { $ri = $k; break; }
        $gen = $ri !== false ? ($nps[$ri + 1] ?? null) : null;
        if ($gen !== null && $gen['prep'] === null && in_array('gen', (array)$gen['cases'], true) && $gen['kind'] === 'word') {
            $tailLemma = (string)(is_string($gen['concept']) && ($gc = $this->world->concept((string)$gen['concept'])) !== null ? $gc['head'] : $gen['head']);
            $base = (string)$right['concept'];
            $tid = $this->world->findByTail((string)$right['head'], $tailLemma);
            if ($tid === null) {
                $tid = 'new:' . $right['head'] . '_' . $tailLemma;
                $this->world->newConcept($tid, 'object', (string)$right['head'], '', $this->world->concept($base)['gender'] ?? null, 'given', $src, $tailLemma . ':gen_sg');
                $learned[] = "rita_concept:{$tid}";
                $learned[] = $this->world->learn($tid, 'is_a', $base, 'given', $src);
            }
            $right['concept'] = $tid;
        }
        foreach ($right['mods'] as &$m) $m['concept'] = $this->graphConcept(['head' => $m['lemma'], 'mods' => []] + $m, $src, $learned);
        unset($m);
        // Незнакомое слово с признаками слева («лирический стих», «стиха» в картине мира нет) — новое понятие с признаками в имени.
        $leftModsAll = array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $left['mods'] ?? [])));
        if ($leftModsAll !== [] && is_string($left['concept'] ?? null) && str_starts_with((string)$left['concept'], 'lex:') && $this->world->findByName((string)$left['head'], $leftModsAll) === null) {
            $nid = 'new:' . implode('_', $leftModsAll) . '_' . $left['head'];
            if ($this->world->concept($nid) === null) {
                $this->world->newConcept($nid, 'object', (string)$left['head'], implode(' ', $leftModsAll), $this->word->lemma((string)$left['head'])['gender'] ?? null, 'given', $src);
                $learned[] = "rita_concept:{$nid}";
            }
            $left['concept'] = $nid; $left['mods'] = [];
        }
        $id = $left['kind'] === 'unknown' ? null : $this->graphConcept($left, $src, $learned);
        // Признак слева у известного понятия («лирический стих», а «лирического стиха» в картине мира нет) — новое понятие,
        // разновидность известного: «лирический стих» есть вид «стиха» (вторым родом), а род из урока — первым.
        $leftMods = array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $left['mods'] ?? [])));
        if ($id !== null && $leftMods !== [] && $this->world->findByName((string)$left['head'], $leftMods) === null && $this->world->concept($id) !== null && !str_starts_with($id, 'new:')) {
            $base = $id;
            $id = 'new:' . implode('_', $leftMods) . '_' . $left['head'];
            if ($this->world->concept($id) === null) {
                $this->world->newConcept($id, 'object', (string)$left['head'], implode(' ', $leftMods), $this->world->concept($base)['gender'] ?? null, 'given', $src);
                $learned[] = "rita_concept:{$id}";
            }
            $learned[] = $this->world->learn($id, 'is_a', (string)$right['concept'], 'given', $src);
            if ($right['concept'] !== $base) $learned[] = $this->world->learn($id, 'is_a', $base, 'given', $src);
            return [[['kind' => 'learned_ok', 'roles' => ['theme' => $id], 'values' => [], 'status' => 'given', 'proof' => $learned]], $learned];
        }
        if ($id === null) {
            $lemma = $left['head'];
            $g = $this->word->guessNoun($lemma, $this->branch);
            $this->word->learnLemma($lemma, 'NOUN', $g['paradigm'], $g['gender'], 0, 'hypothesis', 'guess:word.guess#' . $g['row']);
            $id = 'new:' . $lemma;
            $this->world->newConcept($id, 'object', $lemma, '', $g['gender'], 'given', $src);
            $this->word->learnSense($lemma, $id, 'object', 'given', $src);
            $learned[] = "rita_concept:{$id}";
            $learned[] = "rita_lemma_cand:{$lemma}";
        } elseif ($this->world->isa($id, (string)$right['concept'])) {
            return [[['kind' => 'already_known', 'roles' => ['theme' => $id, 'genus' => $right['concept']], 'values' => [], 'status' => 'known', 'proof' => []]], []];
        } elseif ((new RitaLearn($this->mem, $this->world, $this->word))->claim($id, (string)$right['concept'], (string)($left['head'] ?? ''), $src)) {
            // Спорит с долговременной памятью («кошка — это рыба»): не переучиваться — возразить и отметить во временной памяти.
            $real = $this->world->genus($id);
            return [[['kind' => 'isa_no', 'roles' => ['theme' => $id, 'genus' => $right['concept'], 'real' => $real ?? $id], 'values' => [], 'status' => 'known', 'proof' => []]], []];
        }
        $learned[] = $this->world->learn($id, 'is_a', (string)$right['concept'], 'given', $src);
        $props = [];
        foreach ($right['mods'] as $m) {
            if ($m['concept'] === null) continue;
            $learned[] = $this->world->learn($id, 'has_prop', (string)$m['concept'], 'given', $src);
            $props[] = $m['concept'];
        }
        // Понятое не повторяется — из нового знания делается вывод: что унаследовано от рода («значит, у квазара
        // есть звёзды и планеты»). Вывести нечего — короткая живая реакция.
        $out = [];
        foreach (['has_part', 'can'] as $rel) {
            $rels = $this->world->relations($id, $rel);
            if ($rels === []) continue;
            $out[] = ['kind' => 'derived_' . $rel, 'roles' => ['theme' => $id, 'items' => array_map(fn($r) => $r['obj'], $rels)],
                'values' => ['qty' => array_column($rels, 'qty', 'obj')], 'status' => 'derived', 'proof' => array_merge(...array_map(fn($r) => $r['proof'], $rels))];
            break;
        }
        if ($out === []) $out[] = ['kind' => 'learned_ok', 'roles' => ['theme' => $id], 'values' => [], 'status' => 'given', 'proof' => $learned];
        return [$out, $learned];
    }

    /**
     * Пакетное обучение образам (D-233m): разметка глаза-учителя многих снимков без разговора — контуры, признаки и ядро
     * образов. → { concepts, unknown, core: list<{concept, view, pose, n}> }
     */
    public function learnEye(array $eye, string $source): array
    {
        $this->trace = new RitaTrace();
        $this->world = new RitaWorld($this->mem, $this->trace);
        $this->speak ??= new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, $this->trace);
        $r = $this->eyeLearn($eye, $source);
        return ['concepts' => $r['concepts'] ?? [], 'unknown' => $r['unknown'] ?? []];
    }

    /**
     * Разметка глаза-учителя rita-eye/1 → понятия картины мира (rita_eye_class) и память контуров (rita_contour): последние
     * eye.keep контуров понятия. Незнакомые классы — словами учителя. → { model, concepts, unknown }
     */
    private function eyeLearn(array $eye, string $source): array
    {
        if (($eye['format'] ?? null) !== 'rita-eye/1') return [];
        $model = mb_substr((string)($eye['model'] ?? ''), 0, 30);
        $keep = (int)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'eye.keep' AND version = 1 AND key_name = 'contours'") ?? 5);
        $concepts = []; $unknown = []; $silhouettes = [];
        foreach (array_slice((array)($eye['objects'] ?? []), 0, 12) as $o) {
            $f = array_map('floatval', array_filter((array)($o['features'] ?? []), 'is_numeric'));
            if (count($f) >= 8) $silhouettes[] = $f + ['id' => 'eye:' . mb_substr((string)($o['label'] ?? ''), 0, 40)];
            $label = mb_substr((string)($o['label'] ?? ''), 0, 40);
            $c = $this->mem->value('SELECT concept FROM rita_eye_class WHERE model = ? AND label = ?', [$model, $label]);
            if ($c === null || $this->world->concept((string)$c) === null) { if ($label !== '') $unknown[] = $label; continue; }
            $c = (string)$c;
            $this->trace->read("rita_eye_class:{$model}|{$label}");
            $pts = array_values(array_filter((array)($o['contour'] ?? []), fn($p) => is_array($p) && count($p) === 2 && is_numeric($p[0]) && is_numeric($p[1])));
            if (count($pts) >= 3 && count($pts) <= 400) {
                $pts = array_map(fn($p) => [round(max(0, min(1, (float)$p[0])), 3), round(max(0, min(1, (float)$p[1])), 3)], $pts);
                $n = (int)$this->mem->value('SELECT COALESCE(MAX(n), 0) FROM rita_contour WHERE concept = ?', [$c]) + 1;
                $feat = array_intersect_key(array_map('floatval', array_filter((array)($o['features'] ?? []), 'is_numeric')),
                    array_flip(['aspect', 'extent', 'circularity', 'convexity', 'elongation', 'holes', 'corners', 'symmetry']));
                $tex = is_array($o['texture'] ?? null) && strlen((string)($o['texture']['rgba'] ?? '')) <= 40000 ? json_encode(['w' => (int)$o['texture']['w'], 'h' => (int)$o['texture']['h'], 'rgba' => (string)$o['texture']['rgba']]) : null;
                $this->mem->exec('REPLACE INTO rita_contour (concept, n, contour, aspect, share, model, source, features) VALUES (?,?,?,?,?,?,?,?)',
                    [$c, $n, json_encode($pts), max(0.05, min(20, (float)($o['aspect'] ?? 1))), (float)($o['share'] ?? 0), $model, $source, count($feat) === 8 ? json_encode($feat) : null]);
                if ($tex !== null) $this->mem->exec('REPLACE INTO rita_contour_texture (concept, n, texture) VALUES (?,?,?)', [$c, $n, $tex]);
                $this->mem->exec('DELETE FROM rita_contour_texture WHERE concept = ? AND n <= ?', [$c, $n - $keep]);
                $this->mem->exec('DELETE FROM rita_contour WHERE concept = ? AND n <= ?', [$c, $n - $keep]);
            }
            // Ядро образов (D-233m): форма — в среднюю своей стороны и позы.
            $this->shapeCore()->learn($c, $o, $source);
            if (!in_array($c, $concepts, true)) $concepts[] = $c;
        }
        $this->trace->step('perceive', 'perceive.eye@1', 'глаз-учитель: ' . implode(', ', $concepts) . ($unknown ? '; незнакомое: ' . implode(', ', $unknown) : ''), array_map(fn($c) => "rita_contour:{$c}", $concepts));
        return ['model' => $model, 'concepts' => $concepts, 'unknown' => array_values(array_unique($unknown)), 'silhouettes' => $silhouettes];
    }
}
