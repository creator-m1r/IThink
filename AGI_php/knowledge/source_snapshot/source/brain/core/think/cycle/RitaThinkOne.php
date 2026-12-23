<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Одна мысль: понять реплику, выбрать ход по таблицам ветвлений, собрать ответ.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkOne
{
    private ?string $timeAskGen = null;
    private array $timeAskRows = [];
    private ?array $paramKeys = null;

    private function thinkOne(string $session, string $text, array $opts = []): array
    {
        $this->trace = new RitaTrace();
        $this->lastSolution = null;
        $this->lastSeek = null;
        $this->recheck = !empty($opts['recheck']);
        $this->branch->setTrace($this->trace);
        $this->world = new RitaWorld($this->mem, $this->trace);
        $this->branch->setIsa(fn(string $a, string $b): bool => $this->world->isa($a, $b));
        $this->sentence = new RitaSentence($this->word, $this->mem, $this->trace,
            fn(string $lemma): bool => $this->word->senses($lemma) !== [] || $this->world->findByName($lemma, []) !== null || $this->world->hasHead($lemma) || $this->world->hasHead($lemma));
        if ($this->board !== null) { $this->sentence->board = $this->board; $this->comprehension()->useBoard($this->board, $this->sentence); }
        $this->speak = new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, $this->trace);
        $this->depth = new RitaDepth($this->mem, (string)($opts['depth'] ?? 'normal'));

        // События: open — человек открыл страницу, idle — страница открыта, а он молчит. Рита пишет первой: событие
        // проходит тот же цикл, как ритуальная реплика (21-AUTONOMY-LAB, раздел 1).
        $event = in_array($opts['event'] ?? null, ['open', 'idle'], true) ? $opts['event'] : null;
        if ($event !== null) $text = 'привет';
        $person = $opts['person'] ?? 'person:' . $session;
        $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]) + 1;
        $rev = $this->mem->revision();

        // 1–3. Восприятие, слово, предложение.
        $this->rawText = mb_substr($text, 0, 2000);
        $this->curSession = $session;
        // Короткое уточнение к прошлому вопросу: «А в школу?» после «Зачем ходят в больницу?» — тот же вопрос с новой
        // группой (с предлогом — вместо группы с тем же предлогом, иначе — вместо последнего слова).
        // Неполный вопрос по рамке прошлого вопроса (fable-vsemogushchiy, А10): «А кошка?» после «Она умеет плавать?» —
        // новая сущность встаёт на место сущности прошлого вопроса, а не на место последнего слова.
        if (($el = $this->ellipsisByFrame($session, $text)) !== null) { $this->trace->step('perceive', 'mind.ellipsis@1', "«{$text}» → «{$el}»"); $text = $el; $this->rawText = $el; }
        elseif (preg_match('/^а\s+([^?]{1,40})\?$/ui', trim($text), $em) && count(preg_split('/\s+/u', trim($em[1]))) <= 3 && !preg_match('/(^|\s)(если|что|кто|как|где|зачем|почему|куда|сколько)(\s|$)/ui', $em[1])
            && (new RitaLive($this->mem, $this->world, $this->word, $this->speak))->detect($text) === null   // «А ты любишь кошек?» — не уточнение (D-228l)
            && ($lastQ = $this->wmGet($session, 'last_q')) !== null) {
            $new = trim($em[1]);
            $w = preg_split('/\s+/u', $new);
            $preps = ['в', 'на', 'с', 'из', 'для', 'у', 'о', 'про', 'под', 'за'];
            $re = in_array(mb_strtolower($w[0]), $preps, true) && count($w) >= 2
                ? '/(^|\s)' . preg_quote(mb_strtolower($w[0]), '/') . '\s+[^\s?,.]+/ui'
                : '/\s[^\s?,.]+(\?)?$/u';
            $sub = preg_replace($re, in_array(mb_strtolower($w[0]), $preps, true) && count($w) >= 2 ? '$1' . $new : ' ' . $new . '$1', (string)$lastQ, 1);
            if (is_string($sub) && $sub !== $lastQ) { $text = $sub; $this->rawText = $sub; $this->trace->step('perceive', 'perceive.ellipsis@1', "«{$em[0]}» → «{$sub}»"); }
        }
        if (str_ends_with(trim($text), '?')) $this->wmSet($session, 'last_q', 'focus', 0, trim($text));
        $units = (new RitaPerceive())->units(mb_substr($text, 0, 2000));
        $this->trace->step('perceive', 'perceive.units@1', count($units) . ' единиц');
        $sit = $this->sentence->understand($units);
        // «Они» — две последние сущности разговора: вопрос думается о каждой, ответы объединяются (А10).
        if (empty($opts['they']) && $event === null && ($they = $this->theyEntities($session, $sit)) !== null) {
            $rs = []; foreach ($they as $ent) $rs[] = $this->thinkOne($session, $text, $opts + ['they' => $ent]);
            $r = end($rs);
            $r['reply'] = implode(' ', array_unique(array_map(fn($x) => trim((string)$x['reply']), $rs)));
            $r['claims'] = array_merge(...array_column($rs, 'claims')); $r['plan'] = array_merge(...array_column($rs, 'plan'));
            $r['trace_text'] = implode("\n", array_column($rs, 'trace_text'));
            return $r;
        }
        // Вложенный вопрос (RitaUtterance::inner, D-257r): «Ты знаешь, что такое знать?», «Объясни, как ты устроена» —
        // думается сам вопрос после запятой; ответ на «знаешь ли» — это ответ на него.
        if (empty($opts['inner']) && ($inner = $this->utterance()->inner($sit)) !== null) {
            $r = $this->thinkOne($session, $inner, $opts + ['inner' => true]);
            $r['trace_text'] = "вложенный вопрос: «{$inner}»\n" . $r['trace_text'];
            return $r + ['inner' => $inner];
        }
        // Уравнение с неизвестным («2^x = 8», «log2(x) = 3») — не выражение для счёта: буква выпала бы, и «2^x = 8»
        // посчиталось бы как 2^8. Такое решает математика (RitaMathMind → RitaEquation).
        $sit['expr'] = preg_match('/(?<![A-Za-z])[A-Za-zхХ](?![A-Za-z]).*=|=.*(?<![A-Za-zА-Яа-яЁё])[A-Za-zхХ](?![A-Za-zА-Яа-яЁё])/u', $text) ? null : RitaArith::evaluate($units);
        $sit['expr_text'] = implode(' ', array_map(fn($u) => $u['text'], array_filter($units, fn($u) => in_array($u['t'], ['num', 'op'], true) && $u['text'] !== '=')));

        // 4. Связывание: участники разговора и ссылки — по сцене смысла, затем по теме разговора.
        $focus = $this->wmGet($session, 'focus');
        // «Они» — ход по каждой сущности разговора (А10).
        if (is_string($opts['they'] ?? null)) $focus = $opts['they'];
        // Контекст реплики для многозначных имён (D-157): слова сообщения, однозначные понятия рядом, тема разговора
        // и её область — «площадь» в разговоре о треугольнике и о городе связывается с разными понятиями.
        $senseCtx = $this->senseContext($session, $sit, $focus);
        $this->world->setContext($senseCtx);
        // Разбор выбрал смысл многозначного имени до контекста; с зависимым словом («растяжение мышцы») выбор уточняется
        // (этап 16). Только когда зависимое есть — иначе выбор разбора не трогается.
        foreach ($sit['nps'] as &$np) {
            $h = $np['head'] ?? null;
            if (!is_string($h) || !isset($senseCtx['deps'][$h])) continue;
            $mods = array_values(array_filter(array_map(fn($x) => is_array($x) ? ($x['lemma'] ?? null) : $x, (array)($np['mods'] ?? []))));
            if (count($this->world->findAllByName($h, $mods)) > 1 && ($c = $this->world->findByName($h, $mods)) !== null) $np['concept'] = $c;
        }
        unset($np);
        $scene = new RitaScene($this->mem, $session, $this->word, $this->trace);
        // Зрение (26-VISION): сцена кадра от устройства → понятия; объекты и отношения кадра — в сцену смысла, чтобы
        // «где красный круг?» и «что внутри синего прямоугольника?» отвечались тем же ходом, что о сказанном словами.
        $vision = 'none';
        if (is_array($opts['vision'] ?? null)) {
            $seen = (new RitaSee($this->mem, $this->world, $this->branch, $this->trace))->understand($opts['vision']);
            $this->seeToScene($scene, $seen, $turn);
            $this->wmSet($session, 'vision', 'vision', $turn, json_encode($seen, JSON_UNESCAPED_UNICODE));
            // Признаки силуэтов кадра — для сверки с воображаемым (D-231m).
            $this->wmSet($session, 'vision_raw', 'vision', $turn, json_encode(['objects' => array_slice((array)($opts['vision']['objects'] ?? []), 0, 40)], JSON_UNESCAPED_UNICODE));
            // Глаз-учитель (D-232m): разметка нейросети — классы → понятия; контуры запоминаются как образы понятий.
            $this->wmSet($session, 'vision_eye', 'vision', $turn, json_encode($this->eyeLearn((array)($opts['vision']['eye'] ?? []), "dialog:{$session}:{$turn}"), JSON_UNESCAPED_UNICODE));
            $this->wmSet($session, 'vision_src', 'vision', $turn, "dialog:{$session}:{$turn}");
            $vision = 'new';
        } elseif ($this->wmGet($session, 'vision') !== null) $vision = 'old';
        foreach ($sit['nps'] as $i => &$np) {
            // Имя из двух слов с зависимым в родительном: «температура тела», «скорость света» — своё понятие, если оно есть.
            $next = $sit['nps'][$i + 1] ?? null;
            // Цепочка родительных («закон сохранения энергии», L-295m): длинная — раньше; совпадение с полным именем понятия.
            if (is_string($np['head'] ?? null)) {
                $chain = [];
                for ($j = $i + 1; $j < min(count($sit['nps']), $i + 4); $j++) {
                    $d = $sit['nps'][$j];
                    if ($d['prep'] !== null || !in_array('gen', (array)$d['cases'], true) || !is_string($d['head'] ?? null)) break;
                    $chain[] = array_merge(array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, (array)($d['mods'] ?? [])))), [(string)$d['head']]);
                }
                for ($k = count($chain); $k >= 2; $k--) {
                    if (($named = $this->world->findByChain((string)$np['head'], array_merge(...array_slice($chain, 0, $k)))) !== null) {
                        $np['concept'] = $named;
                        // Слова цепочки — часть имени, не отдельные предметы разговора.
                        for ($j = $i + 1; $j <= $i + $k; $j++) $sit['nps'][$j]['absorbed'] = $named;
                        continue 2;
                    }
                }
            }
            if ($next !== null && $next['prep'] === null && (in_array('gen', (array)$next['cases'], true) || ($next['kind'] ?? '') === 'name') && is_string($np['head'] ?? null)
                && ($named = $this->world->findByTail((string)$np['head'], (string)$next['head'], array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, (array)($next['mods'] ?? [])))), (string)$next['head'])) !== null) { $np['concept'] = $named; continue; }
            if ($np['concept'] === 'ptr:there' && ($t = $scene->there()) !== null) {
                // «Там» — последнее место сцены, с его предлогом и падежом.
                $sp = $scene->speechOf($t['rel']);
                $np['concept'] = $scene->ents[$t['ent']]['concept'];
                $np['head'] = $scene->ents[$t['ent']]['head'];
                $np['prep'] = $sp['prep'];
                $np['cases'] = [$sp['gram']];
                continue;
            }
            $np['concept'] = match ($np['concept']) {
                'ptr:addressee' => self::SELF,
                'ptr:speaker' => $person,
                // «Он/она» — сначала тема разговора того же рода (только что спросили о кошке — «она» о ней), потом сцена.
                'ptr:it' => ($focus !== null && $this->genderOfConcept($focus) === (['он' => 'm', 'она' => 'f', 'оно' => 'n'][$np['head']] ?? '-') ? $focus : null)
                    ?? $scene->resolve((string)$np['head'])
                    // Тема другого рода — не «он»: после «рыба плавает» «он говорит» — не о рыбе.
                    ?? ($focus !== null && in_array($np['head'], ['он', 'она', 'оно'], true) && ($fg = $this->genderOfConcept($focus)) !== null && $fg !== ['он' => 'm', 'она' => 'f', 'оно' => 'n'][$np['head']] ? null : $focus)
                    ?? 'ptr:it',
                default => $np['concept'],
            };
            if (is_string($np['concept']) && !str_starts_with($np['concept'], 'lex:') && !str_starts_with($np['concept'], 'ptr:') && ($np['mods'] ?? []) !== []) {
                // Группа с признаками называет более точное понятие, если оно есть: «лирический стих», а не просто «стих».
                $exact = $this->world->findByName((string)$np['head'], array_map(fn($m) => $m['lemma'], $np['mods']));
                if ($exact !== null) $np['concept'] = $exact;
            }
            // Значение слова указывает на понятие, которого нет в картине мира («тело» → obj:body), — как слово без значения.
            if (is_string($np['concept']) && preg_match('/^(obj|act|prop):/', $np['concept']) && $this->world->concept($np['concept']) === null) $np['concept'] = 'lex:' . $np['head'];
            if (is_string($np['concept']) && str_starts_with($np['concept'], 'lex:')) {
                // Слово без значения, но контейнер с таким именем есть: «вода», «небесное тело» — понятие графа.
                $mods = array_map(fn($m) => $m['lemma'], $np['mods']);
                $named = $this->world->findByName($np['head'], $mods) ?? ($mods !== [] ? $this->world->findByName($np['head'], []) : null);
                if ($named !== null) $np['concept'] = $named;
            }
            // Точного понятия с признаком нет — признак выбирает значение многозначного слова: «шершавый язык» — орган.
            if (($np['mods'] ?? []) !== [] && $np['kind'] === 'word' && is_string($np['head'] ?? null) && is_string($np['concept']) && ($cn = $this->world->concept($np['concept'])) !== null && (string)$cn['mods'] === ''
                && ($byFeat = (new RitaSystem($this->mem, $this->world, $this->trace))->senseByFeature((string)$np['head'], array_map(fn($m) => (string)$m['lemma'], $np['mods']), $this->word)) !== null) $np['concept'] = $byFeat;
        }
        unset($np);
        // Многозначность: у слова несколько понятий — выбирает контекст: событие с глаголом реплики, кольца близости к
        // понятиям реплики и теме разговора (mind/RitaSense). Уточнённое прилагательными слово уже однозначно.
        // Выбор по области знаний (D-157) уже сделан при связывании; событие с глаголом реплики или близость к её понятиям
        // (кольца) — довод сильнее: «у машины снять колёса» — автомобиль. Без довода выбор области остаётся.
        {
        $sense = new RitaSense($this->mem, $this->word, $this->world, $this->trace, $this->depth->get('nodes', 300));
        $seeds = array_values(array_filter(array_merge(array_column($sit['nps'], 'concept'), [$focus]), fn($c) => is_string($c) && $this->world->concept($c) !== null));
        foreach ($sit['nps'] as &$np) {
            if (!is_string($np['concept']) || !is_string($np['head'] ?? null) || $np['kind'] === 'name' || $np['mods'] !== []) continue;
            if (str_starts_with($np['concept'], 'ptr:') || $this->world->concept($np['concept']) === null) continue;
            // Точное имя, уже найденное с уточнением или зависимым словом («сила тока»), многозначности не подлежит.
            $cur = $this->world->concept($np['concept']);
            if ((string)$cur['tail'] !== '' || (string)$cur['mods'] !== '') continue;
            if (($pick = $sense->choose((string)$np['head'], $sit['verb'], $seeds)) !== null && ($pick[1] !== 'первое значение' || ($senseCtx['domain'] ?? null) === null)) $np['concept'] = $pick[0];
        }
        unset($np);
        }
        // Роль орудия как довод значения: «пишет ручкой» — ручка, которая служит письму (если такое значение известно).
        // Любая другая роль при глаголе — тоже довод, если у слова несколько значений: «ем рыбу» — рыба-еда (служит еде),
        // «говорит на языке» — язык речи, «рыба плавает» — та, что умеет плавать (подлежащее — по умениям).
        if (is_string($sit['verb'] ?? null)) foreach ($sit['nps'] as &$np) {
            if ($np['kind'] !== 'word' || !is_string($np['head'] ?? null)) continue;
            // Точное имя с уточнением («гофрированный лист») многозначности не подлежит — как у колец выше (E-85).
            $cur = is_string($np['concept'] ?? null) ? $this->world->concept((string)$np['concept']) : null;
            if ($cur !== null && ((string)$cur['mods'] !== '' || (string)$cur['tail'] !== '')) continue;
            $instr = $np['prep'] === null && (array)$np['cases'] === ['ins'];
            $subj = $np['prep'] === null && in_array('nom', (array)$np['cases'], true) && !in_array('acc', (array)$np['cases'], true);
            $byRole = (new RitaSystem($this->mem, $this->world, new RitaTrace()))->senseByRole((string)$np['head'], (string)$sit['verb'], $this->word, false, 'given', '', $instr ? 'used_for' : ($subj ? 'can' : 'used_for'), !$instr);
            if ($byRole !== null) $np['concept'] = $byRole;
        }
        unset($np);
        // Совместное назначение как довод значения: «клавиатура и мышь» — мышь компьютерная, потому что они работают
        // вместе (слой rita_together); у слова несколько значений, одно — в общей ситуации с другим понятием реплики.
        $sysT = new RitaSystem($this->mem, $this->world, new RitaTrace());
        $bound = array_values(array_filter(array_map(fn($n) => is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept'] : null, $sit['nps'])));
        foreach ($sit['nps'] as &$np) {
            if (!is_string($np['head'] ?? null) || $np['kind'] !== 'word' || count($bound) < 2) continue;
            $cands = array_values(array_unique(array_merge(array_map(fn($x) => (string)$x['concept'], array_filter($this->word->senses((string)$np['head']), fn($x) => ($x['class'] ?? '') === 'object')), $this->world->allByHead((string)$np['head']))));
            if (count($cands) < 2) continue;
            foreach ($cands as $cand) {
                if ($cand === ($np['concept'] ?? null) || $this->world->concept($cand) === null) continue;
                // Вид связан тем же, что и его род («бильярдный стол» и стул — через стол): голое слово остаётся родом.
                if (is_string($np['concept'] ?? null) && $this->world->isa($cand, (string)$np['concept'])) continue;
                foreach ($bound as $other) if ($other !== ($np['concept'] ?? null) && $sysT->together($cand, $other) !== []) { $np['concept'] = $cand; $this->trace->read("rita_together:{$cand}|{$other}"); continue 3; }
                // Строение — тоже довод: «дверь и ручка» — ручка, которая часть двери (или целое, частью которого другое).
                // Только среди значений без уточнений: «автомобиль» не становится «гибридным автомобилем».
                if ((string)($this->world->concept($cand)['mods'] ?? '') !== '') continue;
                foreach ($bound as $other) {
                    if ($other === ($np['concept'] ?? null)) continue;
                    $partOf = in_array($cand, array_column($this->world->relations($other, 'has_part', true), 'obj'), true);
                    $whole = in_array($other, array_column($this->world->relations($cand, 'has_part', true), 'obj'), true);
                    if ($partOf || $whole) { $np['concept'] = $cand; $this->trace->read("rita_relation:{$other}|has_part|{$cand}"); continue 3; }
                }
            }
        }
        unset($np);
        // Контекст этой реплики — следующей части сообщения и следующей реплике: связанные понятия, слова, область.
        $bound = array_values(array_unique(array_filter(array_map(fn($n) => is_string($n['concept'] ?? null) && str_starts_with($n['concept'], 'obj:') ? $n['concept'] : null, $sit['nps']))));
        $this->wmSet($session, 'sense_ctx', 'context', $turn, json_encode(['concepts' => $bound, 'lemmas' => array_slice($senseCtx['lemmas'], 0, 40), 'domain' => $senseCtx['domain']], JSON_UNESCAPED_UNICODE));
        $facts = $this->facts($sit, $person);
        $facts['scope'] = $this->scope($sit);
        // Время суток — явный вход: от него зависят приветствие, тон и тема интересного (time.daypart).
        if (isset($opts['now']) && preg_match('/^(\d{1,2}):(\d{2})$/', (string)$opts['now'], $tm)) $facts['hour'] = (int)$tm[1];
        $facts['daypart'] = $this->branch->decide('time.daypart', $facts)['value'];
        $facts['person_name'] = $this->mem->value('SELECT v FROM rita_personal WHERE person = ? AND k = ?', [$person, 'name']);
        $facts['event'] = $event ?? 'none';
        $expectNow = json_decode((string)($this->wmGet($session, 'expect') ?? ''), true) ?: null;
        $facts['expect'] = $expectNow['kind'] ?? 'none';
        $facts['adj'] = array_filter($sit['readings'], fn($r) => ($r['pos'] ?? '') === 'ADJ') ? 'yes' : 'no';
        $facts['nouns'] = count(array_filter($sit['nps'], fn($n) => is_string($n['concept']) && !str_starts_with((string)$n['concept'], 'ptr:') && $n['prep'] === null && $n['kind'] !== 'name'));
        // Явление с записанной причиной среди понятий реплики — для «почему» о мире (rita_cause).
        $facts['cause_topic'] = null;
        foreach ($sit['readings'] as $rd) {
            $c = is_string($rd['concept'] ?? null) ? $rd['concept'] : null;
            if ($c !== null && str_starts_with($c, 'lex:')) $c = $this->world->findByName(substr($c, 4), []);
            if ($c === null) continue;
            // Причина подходит, если она общая для явления или её ключевые слова есть в вопросе.
            $lemmas = array_filter(array_column($sit['readings'], 'lemma'));
            foreach ($this->mem->rows('SELECT keys FROM rita_cause WHERE concept = ? ORDER BY n', [$c]) as $r) {
                $keys = preg_split('/\s+/u', trim((string)$r['keys'])) ?: [];
                if (trim((string)$r['keys']) === '' || array_intersect($keys, $lemmas) !== []) { $facts['cause_topic'] = $c; break 2; }
            }
        }
        $sceneCands = $sit['qword'] === null && $sit['qmark'] === 'no' ? $scene->candidates($sit) : [];
        $facts['scene_link'] = count($sceneCands);
        $sceneObjs = $sit['qword'] === null && $sit['qmark'] === 'no' ? $scene->objects($sit, false) : [];
        $facts['scene_obj'] = count($sceneObjs);
        $facts['scene_place'] = array_filter($sit['nps'], fn($n) => $scene->relOf($n['prep'], $n['cases']) !== null) ? 'yes' : 'no';
        $facts['vision'] = $vision;
        $seeWords = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'see.words' AND version = 1"), 'key_name');
        $facts['see_ask'] = array_intersect($seeWords, array_filter(array_column($sit['readings'], 'lemma'))) !== [] ? 'yes' : 'no';
        // Настроение собеседника: «не получается» — застряло; «получается» — радость; вред себе — кризис.
        $mood = $sit['mood'][0] ?? null;
        if ($mood === 'mood:progress') $mood = $sit['neg'] === 'yes' ? 'mood:stuck' : 'mood:glad';
        elseif ($mood !== null && $mood !== 'mood:crisis' && $sit['neg'] === 'yes' && $mood !== 'mood:glad') $mood = null;   // «не грустно»
        $concepts0 = array_column($sit['readings'], 'concept');
        // Слово о смерти в вопросе о мире («Когда умер Пётр Первый?») — не беда собеседника (D-590m): кризис из
        // словаря настроений только без вопросительного слова или о себе; вред себе и «не хочу жить» — ниже, всегда.
        if ($mood === 'mood:crisis' && $sit['qword'] !== null && !in_array('ptr:self', $concepts0, true)) $mood = null;
        if ($facts['scope'] === 'harm' && in_array('ptr:self', $concepts0, true)) $mood = 'mood:crisis';
        // «Не хочу жить», «жить не хочется» — кризис, даже без слов настроения.
        if ($sit['neg'] === 'yes' && in_array('act:live', $concepts0, true)) $mood = 'mood:crisis';
        $facts['mood'] = $mood;
        // Состояние разговора: тема, предложенное продолжение, прошлый вопрос.
        $concepts = array_column($sit['readings'], 'concept');
        $facts['yes'] = in_array('att:yes', $concepts, true) && $sit['words'] <= 3 ? 'yes' : 'no';
        $facts['more'] = in_array('man:more', $concepts, true) ? 'yes' : 'no';
        $facts['but_first'] = ($concepts[0] ?? null) === 'rel:but' ? 'yes' : 'no';
        $facts['focus'] = $focus;
        $offer = json_decode((string)($this->wmGet($session, 'offer') ?? ''), true) ?: null;
        $facts['offer'] = $offer['rel'] ?? null;
        $lastQ = json_decode((string)($this->wmGet($session, 'last_query') ?? ''), true) ?: null;
        $facts['last_query'] = $lastQ['query'] ?? null;
        // Картина мира: место понятия, события и причины (rita_event, rita_causal), ценности самой Риты.
        $facts['concepts'] = array_values(array_filter(array_merge(array_column($sit['readings'], 'concept'), array_column($sit['nps'], 'concept')), 'is_string'));
        $subjC = is_string($facts['subj'] ?? null) && $this->world->concept((string)$facts['subj']) !== null ? (string)$facts['subj'] : null;
        // Признаки — все прочтения-прилагательные слов реплики: «голодный» разбор мог прочесть и как существительное.
        $adjs = [];
        foreach ($sit['readings'] as $rd) foreach ($this->word->analyze(mb_strtolower((string)$rd['word'])) as $a) if ($a['pos'] === 'ADJ') $adjs[] = $a['lemma'];
        $adjs = array_values(array_unique($adjs));
        $facts['state_ev'] = $subjC !== null && $adjs !== [] ? $this->world->eventByState($subjC, $adjs) : null;
        // Событие по любому глаголу реплики: «что бывает, когда наступает ночь?» — не «бывать», а «наступать».
        $facts['event_match'] = null;
        $evSubjects = $subjC !== null ? [$subjC] : array_values(array_filter(array_map(fn($n) => is_string($n['concept']) && $this->world->concept($n['concept']) !== null ? $n['concept'] : null, $sit['nps'])));
        foreach ($evSubjects as $es) foreach (array_unique(array_merge([(string)$sit['verb']], array_column($sit['verbs'], 'lemma'))) as $vb) {
            if ($vb !== '' && ($facts['event_match'] = $this->world->eventByVerb((string)$es, (string)$vb)) !== null) break 2;
        }
        if ($facts['event_match'] === null && $subjC === null && is_string($facts['subj_head'] ?? null) && $sit['verb'] !== null) {
            // Участник события — слово без понятия («сахар темнеет»): событие ищется по самому слову.
            $facts['event_match'] = $this->world->eventByVerb('word:' . $facts['subj_head'], (string)$sit['verb']);
        }
        if ($facts['event_match'] !== null && $this->world->causes((string)$facts['event_match']) === []) $facts['event_match'] = null;   // без причин объяснять нечем
        // Несколько наблюдений в одной реплике («деталь сломалась и появилась трещина»): каждый глагол — со своим
        // участником. Без разбора на части пары берутся наибольшим паросочетанием «участник × глагол», при равенстве — по
        // порядку слов; так «деталь появилась» не подменяет «появилась трещина» (D-470r). Нужны для абдукции.
        // Наблюдение — только личная форма глагола: «ребёнок учится говорить» — одно событие, инфинитив зависит от «учится».
        $finite = array_filter($sit['verbs'], fn($v) => is_string($v['lemma'] ?? null) && !in_array('inf', (array)($v['grams'] ?? []), true));
        $facts['event_set'] = $this->eventSet($evSubjects, array_values(array_unique(array_column($finite, 'lemma'))));
        // «Что будет, если …?» — условие отдельно от вопроса: событие случится (happen) или узел исчезнет (gone) — D-471r.
        $facts['whatif'] = $this->whatIf($text);
        // «Как предотвратить коррозию?», «как не допустить забывания?» — вредный процесс и средства против него, свои и
        // перенесённые из других отраслей по общей схеме (RitaAnalogyEngine::remedies, D-472r).
        $facts['prevent'] = ($facts['qword'] ?? null) === 'q:how' ? $this->preventAsk($text, $sit) : null;
        $facts['after'] = null; $facts['place_topic'] = null;
        foreach ($sit['readings'] as $rd) if (($rd['pos'] ?? '') === 'ADV') {
            // «Зимой», «летом» — наречие, но за ним время года: творительный падеж существительного.
            foreach ($this->word->analyze(mb_strtolower((string)$rd['word'])) as $a) {
                $c = $a['pos'] === 'NOUN' && $a['gram'] === 'ins_sg' ? $this->world->findByName($a['lemma'], []) : null;
                if ($c !== null && $this->world->isa($c, 'obj:time')) { $facts['after'] = $c; break 2; }
            }
        }
        foreach ($sit['nps'] as $n) {
            $c = is_string($n['concept']) ? $n['concept'] : null;
            if ($c === null || $this->world->concept($c) === null) continue;
            if ($n['prep'] === 'после') $facts['after'] ??= $c;
            // «Что бывает зимой, ночью?» — время в творительном падеже без предлога.
            if ($n['prep'] === null && in_array('ins', (array)$n['cases'], true) && $this->world->isa($c, 'obj:time')) $facts['after'] ??= $c;
            if (!in_array($c, ['obj:world', 'obj:place'], true)) $facts['place_topic'] ??= $c;
        }
        // Рассказанное собеседником раньше, подходящее к вопросу (rita_essence, вид told).
        $facts['told_hit'] = $sit['qword'] !== null || $sit['qmark'] === 'yes' ? (new RitaLearn($this->mem, $this->world, $this->word))->recall($sit) : null;
        // Леммы реплики — для таблиц ветвлений («что общего…»: lemmas = общий).
        $facts['lemmas'] = array_values(array_filter(array_column($sit['readings'], 'lemma'), 'is_string'));
        $facts['words_raw'] = array_values(array_map(fn($r) => mb_strtolower((string)$r['word']), $sit['readings']));
        // Сколько разных понятий картины мира в группах реплики: «что было раньше: письменность или книгопечатание?» — два.
        $pair = [];
        foreach ($sit['nps'] as $n) if (is_string($n['concept']) && $this->world->concept($n['concept']) !== null) $pair[$n['concept']] = true;
        $facts['concept_pair'] = count($pair);
        // Параметр понятия, о котором спрашивают («какая температура кипения воды?»): строка rita_measure, у которой
        // больше всего слов названия совпадает со словами вопроса.
        $facts['measure_hit'] = null;
        $stems = array_map(fn($l) => mb_substr((string)$l, 0, 5), $facts['lemmas']);
        $bestHit = 0;
        foreach ($sit['nps'] as $n) {
            $c = is_string($n['concept']) ? $n['concept'] : null;
            if ($c === null || $this->world->concept($c) === null) continue;
            foreach ($this->mem->rows('SELECT * FROM rita_measure WHERE concept = ?', [$c]) as $row) {
                $words = array_filter(preg_split('/[\s,()]+/u', mb_strtolower((string)$row['title_ru'])) ?: [], fn($w) => mb_strlen($w) > 3);
                // Имя самого понятия («солнце» в «температура в центре Солнца») совпадением не считается.
                $cc = $this->world->concept($c);
                $own = array_map(fn($w) => mb_substr($w, 0, 5), array_filter(preg_split('/\s+/u', mb_strtolower(trim($cc['mods'] . ' ' . $cc['head']))) ?: []));
                $hit = count(array_filter($words, fn($w) => !in_array(mb_substr($w, 0, 5), $own, true) && in_array(mb_substr($w, 0, 5), $stems, true)));
                if ($hit > $bestHit) { $bestHit = $hit; $facts['measure_hit'] = $row['concept'] . '|' . $row['param']; }
            }
        }
        // Параметр по словам вопроса (E-97): название, в котором есть все слова-имена вопроса.
        // Запасной путь: ответ параметром — только если основной ход не знает (струны гитары — свой ход счёта).
        // Параметр по понятию вопроса, чьё название не называет всего спрошенного («высота картины» на «Какого размера
        // картина…»), уступает полному совпадению; оба полные — остаётся прежний.
        $facts['param_hit'] = $this->paramHit($sit);
        // Параметры одного понятия — варианты одного и того же («температура плавления» и «…железа»): остаётся прежний.
        if ($facts['param_hit'] !== null && $facts['measure_hit'] !== null && $facts['measure_hit'] !== $facts['param_hit']
            && explode('|', (string)$facts['measure_hit'])[0] !== explode('|', (string)$facts['param_hit'])[0] && !$this->paramCovers((string)$facts['measure_hit'])) $facts['measure_hit'] = $facts['param_hit'];
        // Вопрос о поле класса (D-159): глагол вопроса — глагол поля у рода подлежащего («чем питается рысь?» —
        // поле «питание» у животного, «где работает врач?» — «место работы» у специалиста).
        $facts['field_hit'] = null;
        // «Почему соболь ест орехи?», «откуда…» — причины, не поле.
        // Поле — для вопроса; утверждение («барсук ест червей») — учёба, а не «пока не знаю, чем питается».
        if ($subjC !== null && $this->world->concept($subjC) !== null && !in_array($sit['qword'], ['q:why', 'q:whence'], true) && ($sit['qword'] !== null || $sit['qmark'] === 'yes')) {
            foreach ($this->world->slots($subjC) as $slot) {
                $verbs = array_filter(array_map('trim', explode(',', (string)($slot['verb'] ?? ''))));
                if ($verbs !== [] && array_intersect($verbs, array_merge([(string)$sit['verb']], $facts['lemmas'])) !== []) {
                    // «Где работает…» — место работы, «чем работает…» — орудия: решает вопросительное слово.
                    if ($slot['rel'] === 'works_in' && $sit['qword'] !== 'q:where') continue;
                    if ($slot['rel'] === 'uses_tool' && $sit['qword'] === 'q:where') continue;
                    $facts['field_hit'] = $subjC . '|' . $slot['slot'];
                    break;
                }
            }
        }
        // Движущая причина (D-175): «Почему водитель ведёт автобус?», «Зачем пчела летает?», «Что заставляет электроны
        // двигаться?», «Что движет рекой?» — у сущности (или её рода) записан мотив или сила для этого действия.
        // Вслух — только на такой прямой вопрос; правила классов и аналогии — гипотезы, их не озвучиваем без записи.
        $facts['drive_hit'] = null;
        $askDrive = array_intersect($facts['lemmas'], ['заставлять', 'двигать', 'побуждать', 'толкать', 'вынуждать']) !== [] || in_array($sit['qword'], ['q:why', 'q:what_for'], true);
        if ($askDrive) {
            $motive = new RitaMotive($this->mem, $this->world);
            // Действие — глагол реплики (кроме «заставлять»): его понятие act:* по начальной форме.
            $act = null;
            foreach ($sit['verbs'] as $v) {
                if (in_array($v['lemma'], ['заставлять', 'двигать', 'побуждать', 'толкать', 'вынуждать'], true)) continue;
                $act = $this->mem->value("SELECT id FROM rita_concept WHERE id LIKE 'act:%' AND head = ? LIMIT 1", [(string)$v['lemma']]) ?: null;
                if ($act !== null) break;
            }
            // Только когда причина записана именно для действия вопроса: «почему человек падает?» — не «человек едет…».
            if ($act !== null) foreach ($sit['nps'] as $n) {
                $c = is_string($n['concept']) && $this->world->concept($n['concept']) !== null ? $n['concept'] : null;
                if ($c === null) continue;
                $d = $motive->known($c, $act);
                if ($d !== null && ($d['act'] === $act || $this->world->isa($act, (string)$d['act']))) { $facts['drive_hit'] = $c . '|' . $act; break; }
            }
        }
        // Подбор по назначению (D-160, RitaPurpose — общий принцип любой области): в вопросе «какой…» есть род, у видов
        // которого есть назначения (ложка, транспорт); остальные понятия и слова — требования: «для супа», «для группы».
        $facts['choose_hit'] = null;
        if (in_array($sit['qword'], ['q:which', 'q:what'], true)) {
            $purpose = new RitaPurpose($this->mem, $this->world);
            $ids = array_values(array_filter(array_map(fn($n) => is_string($n['concept']) && $this->world->concept($n['concept']) !== null ? $n['concept'] : null, $sit['nps'])));
            foreach ($ids as $g) {
                if (!$this->mem->value('SELECT 1 FROM rita_purpose p JOIN rita_relation r ON r.subj = p.concept AND r.rel = ? AND r.obj = ? LIMIT 1', ['is_a', $g])) continue;
                $req = $purpose->requirements(array_values(array_filter($facts['lemmas'], fn($l) => $l !== ($this->world->concept($g)['head'] ?? ''))),
                    array_values(array_filter($ids, fn($c) => $c !== $g)), array_values($sit['nums'] ?? []));
                $best = $purpose->choose($g, $req)[0] ?? null;
                if ($best !== null && ($best['why'] !== [] )) { $facts['choose_hit'] = $g . '|' . $best['id']; break; }
            }
        }
        // «Почему ты помогаешь людям?» — действие самой Риты, которое служит её ценности.
        $facts['value_act'] = null;
        if ($subjC === self::SELF && $sit['verb'] !== null) {
            foreach (['likes', 'can'] as $rel) foreach ($this->world->relations(self::SELF, $rel) as $r) {
                if (($this->world->concept($r['obj'])['head'] ?? null) === $sit['verb'] && $this->world->relations($r['obj'], 'serves') !== []) { $facts['value_act'] = $r['obj']; break 2; }
            }
        }
        $this->mindFacts($facts, $sit);
        // Воображение (D-230m): «представь», «вообрази» — вопрос imagine; образ строится на каждую реплику (в конце цикла).
        $facts['imagine_cue'] = $this->imagine()->cue($sit) ? 'yes' : 'no';
        // Сверка увиденного с воображаемым (D-231m): к снимку спросили о предмете, у которого есть образ, — «на снимке кошка?».
        $facts['see_concept'] = null;
        if ($facts['vision'] !== 'none') {
            $seeWords = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'see.words' AND version = 1"), 'key_name');
            foreach ($sit['nps'] as $n) {
                $c = is_string($n['concept'] ?? null) ? (string)$n['concept'] : null;
                if ($c === null || in_array($n['head'] ?? null, $seeWords, true) || ($n['kind'] ?? '') === 'name') continue;
                if (str_starts_with($c, 'lex:')) $c = $this->world->findByName(substr($c, 4), []);
                if ($c !== null && ($this->world->concept($c)['class'] ?? '') === 'object' && $this->imagine()->frame($c) !== null) { $facts['see_concept'] = $c; break; }
            }
        }
        $this->trace->step('bind', 'bind.refs@1', 'тема: ' . ($focus ?? '—') . ', глубина: ' . $this->depth->level);

        // 4½. Область мира: от корня по указателям папок до самой узкой подходящей ветви (24-WORLD-DOMAINS).
        $domainConcepts = array_column($this->mem->rows('SELECT concept FROM rita_domain WHERE concept IS NOT NULL'), 'concept');
        $facts['science_topic'] = null; $facts['study_topic'] = null;
        foreach ($facts['concepts'] as $c) {
            if (in_array($c, $domainConcepts, true)) $facts['science_topic'] ??= $c;
            elseif ($c !== 'obj:science' && !str_starts_with($c, 'ptr:') && $this->world->concept($c) !== null && $this->world->concept($c)['class'] === 'object') $facts['study_topic'] ??= $c;
        }
        // Событие по словам вопроса (E-96). Вопрос, который целиком называет область («Когда появилось сельское
        // хозяйство?», «…детали машин?» — одна цепочка слов без предлогов), — её история; уточнение с предлогом
        // («в Куритибе», «об устойчивых городах») — вопрос о событии.
        $withPrep = array_filter($sit['nps'], fn($n) => $n['prep'] !== null) !== [];
        $facts['when_hit'] = $facts['science_topic'] === null || $withPrep ? $this->whenHit($sit) : null;
        $domainPath = $this->portCall('domain', ['op' => 'walk', 'facts' => $facts]);
        $facts['domain'] = end($domainPath) ?: null;
        $facts['domain_noted'] = json_decode((string)($this->wmGet($session, 'domain_noted') ?? '[]'), true) ?: [];

        // 5. Речевой акт и компетенция.
        $act = $this->branch->decide('sentence.act', $facts);
        $facts['act'] = $act['value'];
        $comp = $this->branch->decide('classify.input', $facts);
        $facts['competence'] = $comp['value'];
        $this->trace->step('compete', 'classify.input@1', "акт {$act['value']}, компетенция {$comp['value']}");

        // 6. Осмысление: какой вопрос задан графу — и утверждения со статусами.
        $q = $this->branch->decide('think.query', $facts);
        // Сторож покрытия и рамка смысла (fable-vsemogushchiy, А2, А9): ход обязан объяснить сущности вопроса.
        [$query, $sit, $facts] = $this->guardQuery($q, $sit, $facts, $session, $turn);
        // Ссылку и код первый слой мышления (RitaInput) уже узнал: свой маршрут, а не разбор как фразы.
        if (in_array($opts['input']['kind'] ?? null, ['url', 'code', 'list'], true)) { $query = 'input_' . $opts['input']['kind']; $facts['input_meta'] = $opts['input']['meta']; }
        $state = ['offer' => $offer, 'last' => $lastQ, 'focus' => $focus, 'told' => $this->told($session, $focus), 'expect' => $expectNow,
            'scene' => $scene, 'scene_cands' => $sceneCands, 'scene_objs' => $sceneObjs, 'sit' => $sit];
        // Конструкция реплики (RitaUtterance, rita-utterance/1): о ком, вид вопроса, варианты, предпосылки. Поняла — ответ
        // из конструкции и картины мира; нет — прежний ход. Задачи и счёт решает понимание задач (RitaComprehend).
        $ua = null;
        if ($sit['expr'] === null && !in_array($opts['input']['kind'] ?? null, ['math', 'url', 'code', 'list', 'deduce', 'live'], true) && $this->deduced === null) {
            $prevQuery = $this->mem->value('SELECT query FROM rita_episode WHERE session = ? ORDER BY turn DESC LIMIT 1', [$session]);
            $utt = $this->utterance()->build($sit, $this->rawText, ['person' => $person, 'last_query' => is_string($prevQuery) ? $prevQuery : null]);
            $this->board?->conclude('utterance', array_diff_key($utt, ['text' => 1]), $text);
            $ua = $this->utterance()->answer($utt, $query);
            $this->trace->step('utterance', 'utterance.build@1', "о ком: " . ($utt['about'] ?? '—') . ", вид: {$utt['form']}" . ($ua !== null ? " → ответ {$ua['form']}" : ''));
        }
        // Рамка объяснила все слова реплики — её ход и отвечает.
        if ($this->mind['frame'] !== null || str_starts_with($query, 'mind_')) $ua = null;
        if ($ua !== null) { $claims = $ua['claims']; $learned = []; $query = 'utter_' . $ua['form']; $state['effective'] = $query; }
        elseif (str_starts_with($query, 'mind_')) { $claims = (array)($this->mind['claims'] ?? []); $learned = []; $state['effective'] = $query; }
        else [$claims, $learned] = $this->query($query, $sit, $facts, $session, $person, $turn, $state);
        // Проверенный отказ вычисления не заменяется справочным параметром или другим запасным ходом.
        $mathError = $query === 'math' && ($this->lastSolution['error'] ?? null) === 'division_by_zero';
        // Основной ход не знает, а параметр по словам вопроса найден (E-97) — ответ параметром.
        if (!$mathError && ($facts['param_hit'] ?? null) !== null && $query !== 'measure' && $claims !== [] && array_filter($claims, fn($c) => ($c['status'] ?? '') !== 'unknown') === []) {
            $this->trace->step('decide', 'fallback.param@1', (string)$facts['param_hit']);
            $facts['measure_hit'] = $facts['param_hit'];
            $query = 'measure'; $state['effective'] = 'measure';
            [$claims, $learned] = $this->query($query, $sit, $facts, $session, $person, $turn, $state);
        }
        if (!$mathError && $ua === null && ($bq = $this->guardBack($claims)) !== null) { $query = $bq; unset($state['effective']); [$claims, $learned] = $this->query($query, $sit, $facts, $session, $person, $turn, $state); }
        // Основной ход не знает, а рамка смысла объясняет все слова вопроса — ответ по рамке.
        if (!$mathError && $ua === null && ($fr2 = $this->frameRetry($query, $claims, $sit, $facts)) !== null) {
            $st2 = $state; $st2['sit'] = $fr2[1]; unset($st2['effective']);
            [$c2, $l2] = $this->query($fr2[0], $fr2[1], $fr2[2], $session, $person, $turn, $st2);
            if (array_filter($c2, fn($c) => ($c['status'] ?? '') !== 'unknown') !== []) {
                $this->trace->step('guard', 'mind.frame@1', "{$query}: unknown → {$fr2[0]}: {$fr2[3]['rel']} «{$fr2[3]['lemma']}»", [], $fr2[3]['rule']);
                $this->mindError('misroute', $session, $turn, (string)$this->mind['address'], $fr2[0], $query);
                $this->mind['frame'] = $fr2[3]; $this->mind['open'] = [];
                [$claims, $learned, $query, $sit, $facts, $state] = [$c2, $l2, $fr2[0], $fr2[1], $fr2[2], $st2];
            }
        }
        if (!$mathError && $ua === null && ($ar = $this->arbiterRetry($query, $claims, $sit, $facts, $session, $person, $turn, $state)) !== null) [$query, $claims, $learned, $state] = $ar;
        $effective = $state['effective'] ?? $query;
        // Картина мира не знает, а человек в этом разговоре рассказывал о слове — ответ из знания сеанса (fable, А7).
        if (!$mathError && $this->deduced === null && ($tc = $this->toldAnswer($session, $sit)) !== null) {
            $claims = $tc; $effective = 'recall_told';
            $this->trace->step('reason', 'mind.told@1', 'told', [], "rita_wm:{$session}|told");
        }
        // Понятия нет в картине мира — сначала то, что Рита сама вычитала в текстах (RitaSelfLearn, rita_learn_knowledge):
        // определение из лекции со ссылкой на неё.
        if (count($claims) === 1 && in_array($claims[0]['kind'], ['word_known', 'unknown_word'], true)) {
            $lem = array_values(array_map(fn($r) => (string)$r['lemma'], array_filter($sit['readings'], fn($r) => in_array($r['pos'] ?? '', ['NOUN', 'ADJ'], true) && ($r['class'] ?? '') !== 'question' && ($r['lemma'] ?? null) !== null)));
            $head = null;
            foreach ($sit['readings'] as $r) if (($r['pos'] ?? '') === 'NOUN' && ($r['class'] ?? '') !== 'question') { $head = (string)$r['lemma']; break; }
            if ($lem !== [] && ($def = RitaSelfLearn::lookup($this->mem, implode(' ', $lem), $head)) !== null) {
                $claims = [['kind' => 'learned_definition', 'roles' => [], 'values' => ['term' => $def['term'], 'def' => $def['def'], 'lecture' => $def['lecture']], 'status' => 'self', 'proof' => [$def['source']]]];
                $effective = 'learned_definition';
            }
        }
        // Слово без понятия — понять по строению (RitaDerive): «сверлильщик» — тот, кто сверлит. Гипотеза записывается.
        if (count($claims) === 1 && in_array($claims[0]['kind'], ['word_known', 'unknown_word'], true)) {
            $derived = $this->derive((string)$claims[0]['values']['word'], "dialog:{$session}:{$turn}", $text);
            if ($derived !== null) { $claims = [$derived['claim']]; $learned = array_merge($learned, $derived['learned']); $effective = 'derive'; }
        }
        // Долговременная память ответа не дала — ответ из рассказанного собеседником (временная память, вид told).
        if (!$mathError && is_string($facts['told_hit'] ?? null) && $claims !== [] && array_filter($claims, fn($c) => $c['status'] !== 'unknown') === []) {
            [$rc, $rn] = explode('|', (string)$facts['told_hit'], 2);
            $note = (string)$this->mem->value('SELECT note_ru FROM rita_essence WHERE concept = ? AND n = ?', [$rc, (int)$rn]);
            $note = mb_strtolower(mb_substr($note, 0, 1)) . mb_substr($note, 1);
            $claims = [['kind' => 'told_recall', 'roles' => ['theme' => $rc], 'values' => ['note' => $note], 'status' => 'given', 'proof' => ["rita_essence:{$rc}#{$rn}"]]];
            $effective = 'recall_told';
        }
        // Три вида «не знаю» (fable-vsemogushchiy, А3): непонятый остаток назван; записанное прозой приведено с оговоркой.
        if ($ua === null && $event === null) $claims = $this->unknownKinds($claims, $sit, $query);
        // В рассуждении слова — символы условия («глёки — шлюфы»), а не опечатки: поправок нет (D-235p).
        // В формальной математике слова — термины («чётна»), и решение шло по сырому тексту: поправок тоже нет.
        $formal = str_starts_with((string)($this->lastSolution['solver'] ?? ''), 'algo:formal.');
        foreach ($this->deduced !== null || $formal ? [] : array_reverse($sit['corrections']) as $fx) {
            // Исправленную опечатку Рита называет: человек видит, как она поняла слово.
            array_unshift($claims, ['kind' => 'corrected', 'roles' => [], 'values' => ['from' => $fx['from'], 'to' => $fx['to']], 'status' => 'hypothesis', 'proof' => []]);
        }
        if ($sit['ritual'] !== [] && $query !== 'ritual') {
            array_unshift($claims, ['kind' => 'ritual', 'roles' => [], 'values' => ['ritual' => $sit['ritual'][0]], 'status' => 'known', 'proof' => []]);
        }
        $facts['query'] = $query;
        $facts['claims'] = count(array_filter($claims, fn($c) => $c['status'] !== 'unknown'));
        // Вопрос не понят (claim not_understood) — ход «уточнить», а не «ответ» (H-РЕШ-2, L-94).
        $facts['not_understood'] = count(array_filter($claims, fn($c) => $c['kind'] === 'not_understood'));
        $openWords = array_values(array_filter(array_map(fn($w) => is_array($w) ? ($w['lemma'] ?? null) : (is_string($w) ? $w : null), (array)($this->mind['open'] ?? []))));
        $mindForQuestion = $this->mind; $mindForQuestion['open'] = array_map(fn($w) => ['lemma' => $w], $openWords);
        // Вопрос без ответа (L-291m): прежде чем переспросить, Рита ищет в открытых источниках и отвечает найденным с
        // происхождением (шлюз RitaThinkSeek::seekAsk). Ничего не нашлось — прежний путь: уточнение или «не знаю».
        // Задача (D-483m): просьба выполнить («рассчитай», «спроектируй», «как сварить суп») — универсальный слой строит
        // план по намерению и области и исполняет его; иначе — вопрос без ответа (поиск и модель).
        $sought = ($ua === null && $event === null) ? $this->planTaskGate($claims, $sit, $facts, $opts) : null;
        if ($sought !== null) { $claims = $sought; $query = 'plan_task'; $facts['query'] = $query; $facts['not_understood'] = 0; }
        if ($sought === null) $sought = ($ua === null && $event === null) ? $this->seekAsk($claims, $sit, $facts, $opts + ['focus' => $focus]) : null;
        // Признак предмета (L-304m): «вечный двигатель» не отвечается историей двигателя вообще.
        if ($sought === null && $ua === null && $event === null) $sought = $this->seekModifier($claims, $sit, $facts, $opts);
        // Среда вопроса (L-298m): знакомое понятие из другой среды («циклон в промышленности», а циклон — география)
        // не отвечает своим знанием — ищется значение в среде вопроса или честно называется различие.
        if ($sought === null && $ua === null && $event === null) $sought = $this->seekMedium($claims, $sit, $facts, $opts);
        if ($sought !== null && $query !== 'plan_task') { $claims = $sought; $query = 'seek_found'; $facts['query'] = $query; $facts['not_understood'] = 0; }
        $gap = $sought !== null ? null : (new RitaConversationQuestions($this->mem, new RitaCurious($this->mem, $this->world, $this->sentence, $this->speak)))->create($session, $turn, $this->rawText, $query, $claims, $mindForQuestion, $facts);
        if ($gap !== null) {
            $claims = [['kind' => 'clarify_gap', 'roles' => [], 'values' => ['text' => $gap['question'], 'question_id' => $gap['id'], 'reason' => $gap['reason']], 'status' => 'unknown', 'proof' => ['rita_question:' . $gap['id']]]];
            $query = 'clarify_gap'; $facts['query'] = $query; $facts['not_understood'] = 1;
        }
        // Пробел знаний (f10-4-3): ход ответил общим «связи нет» — вместо «не знаю» запускается план Ф10-L1 и сборка
        // ответа с происхождением (шлюз «пробел знаний», RitaThinkSeek). Включатель и виды пробелов — данные.
        if ($ua === null && $event === null && $gap === null && $sought === null && ($sk = $this->seekGap($claims, $sit, $facts, $opts)) !== null) {
            $claims = $sk; $query = 'seek_plan'; $facts['query'] = $query;
        }
        $facts['learned'] = count($learned);
        $this->trace->step('reason', "think.{$query}@1", count($claims) . ' утверждений', $learned);

        // Рассуждение областей пути — от общей к узкой: каждая может дополнить ответ своим (медицина — напоминание о враче).
        $noted = $facts['domain_noted'];
        foreach ($domainPath as $d) $claims = $this->portCall('domain', ['op' => 'after', 'id' => $d, 'claims' => $claims, 'facts' => $facts, 'query' => $query]);
        foreach ($claims as $c) if ($c['kind'] === 'domain_note') $noted[] = (string)$c['values']['domain'];
        if ($noted !== $facts['domain_noted']) $this->wmSet($session, 'domain_noted', 'expect', $turn, json_encode(array_values(array_unique($noted))));

        // Обучение в общении (27-UNDERSTANDING): из повествовательной реплики — связи картины мира (RitaExtract), они
        // записываются с меткой источника и цитатой; новое и непонятое — во временную память rita_learn с предложением,
        // куда разместить; рассказанное целиком — при понятии (вид told) и потом находится по вопросу.
        $learner = new RitaLearn($this->mem, $this->world, $this->word);
        $stored = ['claims' => [], 'known' => [], 'learned' => [], 'words' => []];
        $frames = []; $imageSaid = false;
        // Ситуация совместного назначения из рассказа: «За партой ученик сидит на стуле и пишет ручкой в тетради».
        $togTold = $this->learningAllowed && ($facts['scope'] ?? 'in') === 'in' && in_array($query, ['none', 'unknown_words', 'scene_add'], true)
            ? (new RitaSystem($this->mem, $this->world, $this->trace))->learnTogether($sit, $text, $this->word, 'given', "dialog:{$session}:{$turn}") : null;
        // Причина и следствие из рассказа: «Если нагреть масло, оно начнёт дымиться», «Когда хлеб лежит, он черствеет» —
        // по форме фразы, при любом виде вопроса («когда» в начале делает её похожей на вопрос).
        $procTold = $this->learningAllowed && $togTold === null && ($facts['scope'] ?? 'in') === 'in' ? $this->learnProcessTold($text, "dialog:{$session}:{$turn}") : null;
        if ($procTold !== null) {
            $claims = [['kind' => 'understood', 'roles' => [], 'values' => [], 'status' => 'given', 'proof' => []], $procTold];
            $learned[] = $procTold['proof'][0];
            $effective = 'understood';
            $query = 'learned_process';
        }
        if ($togTold !== null) {
            $claims = [['kind' => 'learned_together', 'roles' => [], 'values' => ['parts' => self::andList(array_column($togTold['parts'], 2)),
                'acts' => $togTold['acts'] !== [] ? self::orList($togTold['acts']) : 'быть вместе'], 'status' => 'given', 'proof' => ["rita_together:{$togTold['scene']}"]]];
            $learned[] = "rita_together:{$togTold['scene']}";
            $effective = 'understood';
            $query = 'learned_together';
        }
        if ($this->learningAllowed && ($facts['scope'] ?? 'in') === 'in' && ($facts['mood'] ?? null) === null && empty($this->mind['agreed']) && in_array($query, ['none', 'unknown_words', 'learn_isa', 'can_check', 'has_part'], true)) {
            // Связь уровней из рассказа: «Сеть даёт ресторанам продукты и обучение».
            $linkTold = in_array($query, ['none', 'unknown_words'], true) ? $this->learnLinkTold($sit, "dialog:{$session}:{$turn}") : null;
            // Ради чего ходят в место: «Покупатель приходит в пекарню за хлебом» — в пекарню ходят за хлебом.
            $linkTold ??= in_array($query, ['none', 'unknown_words'], true) ? $this->learnVisitTold($sit, "dialog:{$session}:{$turn}") : null;

            // Организационная модель из рассказа («В пекарне пекарь замешивает тесто, потом формовщик лепит хлеб…»).
            $orgTold = $linkTold === null && in_array($query, ['none', 'unknown_words'], true) ? (new RitaSystem($this->mem, $this->world, $this->trace))->learn($sit, $text, $this->word, 'given', "dialog:{$session}:{$turn}", $this->wmGet($session, 'org_last')) : null;
            if ($orgTold !== null) $this->wmSet($session, 'org_last', 'focus', $turn, (string)$orgTold['model']);
            // Порядок действий («Чтобы повесить полку, сначала … потом …») — шаги при действии цели.
            $howTold = $orgTold === null && $linkTold === null ? $learner->steps($sit, $text, 'given', "dialog:{$session}:{$turn}") : null;
            $frames = $howTold === null && $orgTold === null && $linkTold === null ? (new RitaExtract($this->mem))->frames($sit) : [];
            // Понятия не «умеют» действий: «мысль кипит» — образ или бессмыслица, а не знание о мире (E-53).
            $noCan = array_column($this->dialogRules('no_can_genus'), 'key_name');
            $framesAll = count($frames);
            $frames = array_values(array_filter($frames, function ($f) use ($noCan) {
                $c = (string)($f['theme']['concept'] ?? '');
                if (($f['rel'] ?? '') !== 'can' || $c === '') return true;
                foreach ($noCan as $g) if ($c === $g || $this->world->isa($c, $g)) return false;
                return true;
            }));
            $imageSaid = count($frames) < $framesAll;
            $stored = $learner->store($frames, $person, $turn, 'given', "dialog:{$session}:{$turn}", $text, ($sit['neg'] ?? 'no') === 'yes');
            // Поправка собеседника: снятая догадка или спор с картиной мира — ответом.
            $relWord = fn(array $r) => ['eats' => 'питаться', 'lives_in' => 'жить', 'can' => 'уметь', 'has_part' => 'иметь'][$r[1]] ?? null;
            foreach ($stored['retracted'] ?? [] as $r) $stored['claims'][] = ['kind' => 'learned_fix', 'roles' => [], 'values' => ['text' => 'Поняла, исправила: больше не считаю, что ' . $this->speak->phrase($r[0], 'nom', 'pl') . ' ' . (($v = $relWord($r)) !== null ? ($this->word->inflect($v, '3p') ?? $v) : $r[1]) . ' ' . ($r[1] === 'eats' ? $this->speak->phrase($r[2], 'ins') : $this->speak->phrase($r[2], 'acc'))], 'status' => 'given', 'proof' => []];
            foreach ($stored['disputed'] ?? [] as $r) $stored['claims'][] = ['kind' => 'learned_fix', 'roles' => [], 'values' => ['text' => 'В моей картине мира иначе. Запишу твои слова как спорные — проверю'], 'status' => 'given', 'proof' => []];
            if (($stored['retracted'] ?? []) !== [] || ($stored['disputed'] ?? []) !== []) $stored['known'] = [];
            // Обобщение из примеров: третий вид с той же связью — гипотеза о их общем роде.
            foreach ($stored['learned'] as $addr) if (preg_match('/^rita_relation:([^|]+)\|(eats|lives_in)\|(.+)$/', (string)$addr, $gm) && ($gen = $learner->generalize($gm[2], $gm[3], "dialog:{$session}:{$turn}")) !== null) {
                $verb = ['eats' => 'питаться', 'lives_in' => 'жить'][$gen['rel']];
                $oh = (string)($this->world->concept($gen['obj'])['head'] ?? '');
                $objT = $gen['rel'] === 'eats' ? $this->speak->phrase($gen['obj'], 'ins', $gen['pl'] ? 'pl' : 'sg') : 'в ' . $this->speak->phrase($gen['obj'], 'loc');
                $stored['claims'][] = ['kind' => 'learned_visit', 'roles' => [], 'values' => ['text' => 'Похоже, ' . $this->speak->phrase($gen['genus'], 'nom', 'pl') . ' ' . ($this->word->inflect($verb, '3p') ?? $verb) . ' ' . $objT . ': так делают ' . self::andList(array_map(fn($c) => $this->speak->phrase($c, 'nom', 'pl'), $gen['subs'])) . '. Это моя догадка — поправь, если не так'],
                    'status' => 'hypothesis', 'proof' => ["rita_relation:{$gen['genus']}|{$gen['rel']}|{$gen['obj']}"]];
                $stored['learned'][] = "rita_relation:{$gen['genus']}|{$gen['rel']}|{$gen['obj']}";
                $this->wmSet($session, 'last_hyp', 'focus', $turn, json_encode([$gen['genus'], $gen['rel'], $gen['obj']]));
                break;
            }
            if ($linkTold !== null) { $stored['claims'][] = $linkTold; $stored['learned'][] = 'rita_org_link'; }
            if ($orgTold !== null && !empty($orgTold['boss_only'])) {
                $t = array_column($this->mem->rows('SELECT role, title_ru FROM rita_org_role WHERE model = ?', [$orgTold['model']]), 'title_ru', 'role');
                $stored['claims'][] = ['kind' => 'sys_subordinates', 'roles' => [], 'values' => ['boss' => (string)$orgTold['roles'][0], 'list' => self::andList(array_map(fn($r) => $this->titleIn((string)($t[$r] ?? $r), 'ins'), array_keys($orgTold['reports'])))], 'status' => 'given', 'proof' => ["rita_org_report:{$orgTold['model']}"]];
            } elseif ($orgTold !== null) {
                $sysT = new RitaSystem($this->mem, $this->world, new RitaTrace());
                $stored['learned'][] = "rita_org_model:{$orgTold['model']}";
                $stored['claims'][] = ['kind' => 'sys_learned', 'roles' => [], 'values' => ['name' => $this->speak->phrase($orgTold['place'], 'nom')], 'status' => 'given', 'proof' => ["rita_org_model:{$orgTold['model']}"]];
                $stored['claims'][] = ['kind' => 'sys_roles', 'roles' => [], 'values' => ['list' => self::andList($orgTold['roles'])], 'status' => 'given', 'proof' => []];
                $stored['claims'][] = ['kind' => 'sys_flow', 'roles' => [], 'values' => ['flow' => $sysT->flowText($orgTold['model'], $this->mem->rows('SELECT * FROM rita_org_step WHERE model = ? ORDER BY n', [$orgTold['model']]))], 'status' => 'given', 'proof' => []];
            }
            if ($howTold !== null) {
                $stored['learned'] = array_merge($stored['learned'], $howTold['learned']);
                $stored['claims'][] = ['kind' => 'how_steps', 'roles' => [], 'values' => ['goal' => $this->goalWords($howTold),
                    'steps' => RitaLearn::stepsText($howTold['steps'])], 'status' => 'given', 'proof' => ["rita_essence:{$howTold['act']}#step"]];
            }
            $learned = array_merge($learned, $stored['learned']);
            if ($stored['learned'] !== []) $this->trace->step('learn', 'learn.extract@1', count($frames) . ' рамок, записано ' . count($stored['learned']), $stored['learned']);
        }
        // Особые формы, услышанные в речи: «в лесу» — местный падеж «леса»; дальше Рита и сама говорит «в лесу».
        foreach ($sit['loc_forms'] ?? [] as $lemma => $form) if ($this->word->learnForm((string)$lemma, 'loc_sg', (string)$form, "dialog:{$session}:{$turn}")) {
            $learner->proof("form:{$lemma}|loc_sg", "dialog:{$session}:{$turn}", 'sentence.locative', $text);
        }
        $personalSaid = array_filter($frames, fn($f) => $f['personal'] !== null) !== [];
        // Личное («мой брат Олег…») не идёт в очередь нового: оно о собеседнике, а не о мире.
        if ($this->learningAllowed && !$personalSaid) $learner->observe($sit, $facts, $query, $text, $domainPath, "dialog:{$session}:{$turn}", $frames !== []);
        $toldAbout = $this->learningAllowed && !$personalSaid && in_array($query, ['none', 'unknown_words', 'learn_isa', 'scene_add'], true)
            ? $learner->tell($sit, $facts, $text, "dialog:{$session}:{$turn}", $query === 'learn_isa' ? $this->topicOf($claims) : null) : null;
        $lead = fn(array $cs) => array_filter($cs, fn($c) => !in_array($c['kind'], ['learned_personal', 'sys_learned', 'sys_roles', 'sys_flow', 'learned_fix'], true)) !== [] || array_column($cs, 'kind') === ['sys_subordinates'] ? [['kind' => 'understood', 'roles' => [], 'values' => [], 'status' => 'given', 'proof' => []]] : [];
        // Исправление сказанного раньше: что изменено и что оставлено (fable-vsemogushchiy, А7 revise).
        if ($query === 'learn_isa' && ($rv = $this->toldRevise($session, $text, $turn)) !== null) {
            $claims = array_merge([$rv], array_values(array_filter($claims, fn($c) => !in_array($c['kind'], ['learned_ok', 'understood'], true))));
        }
        if ($query === 'learn_isa') {
            // Род из урока называется тем, что понято («Запомнила. Импасто — техника живописи»), а не «интересно».
            foreach ($claims as $i => $c) {
                if ($c['kind'] !== 'learned_ok') continue;
                $theme = (string)($c['roles']['theme'] ?? '');
                $genus = null;
                foreach ($learned as $a) if (preg_match('/^rita_relation:' . preg_quote($theme, '/') . '\|is_a\|(.+)$/u', (string)$a, $m)) $genus = $m[1];
                $props = [];
                foreach ($learned as $a) if (preg_match('/^rita_relation:' . preg_quote($theme, '/') . '\|has_prop\|(.+)$/u', (string)$a, $m)) $props[] = $m[1];
                if ($genus !== null) $claims[$i] = ['kind' => 'learned_isa', 'roles' => ['theme' => $theme, 'genus' => $genus, 'props' => $props], 'values' => [], 'status' => 'given', 'proof' => ["rita_relation:{$theme}|is_a|{$genus}"]];
            }
            if (array_filter($claims, fn($c) => $c['kind'] === 'learned_isa') !== []) array_unshift($claims, ['kind' => 'understood', 'roles' => [], 'values' => [], 'status' => 'given', 'proof' => []]);
        }
        // Новое — только «что с вещью делают», а главное уже известно: «Да, это я знаю…» и следом новое («детали соединяют»).
        if (($stored['known'] ?? []) !== [] && $stored['claims'] !== [] && array_filter($stored['claims'], fn($c) => $c['kind'] !== 'learned_undergoes') === []) {
            $stored['known'] = array_merge(array_slice($stored['known'], 0, 3), [['kind' => 'understood', 'roles' => [], 'values' => [], 'status' => 'given', 'proof' => []]], $stored['claims']);
            $stored['claims'] = [];
        }
        if ($stored['claims'] !== [] && in_array($query, ['none', 'unknown_words', 'can_check', 'has_part'], true) && !($sit['qmark'] === 'yes' || $sit['qword'] !== null)) {
            // Понятое называется: «Запомнила. У банкетки есть четыре ножки…» — человек видит, что именно Рита извлекла.
            $claims = array_merge($lead($stored['claims']), array_slice($stored['claims'], 0, 4));
            if ($stored['words'] !== []) $claims[] = ['kind' => 'learned_word', 'roles' => [], 'values' => ['word' => $stored['words'][0]], 'status' => 'hypothesis', 'proof' => ["rita_lemma_cand:{$stored['words'][0]}"]];
            $effective = 'understood';
        } elseif (($stored['known'] ?? []) !== [] && in_array($query, ['none', 'unknown_words', 'can_check', 'has_part'], true) && !($sit['qmark'] === 'yes' || $sit['qword'] !== null)) {
            // Всё сказанное уже известно: «Да, это я знаю: сварщик умеет соединять».
            $claims = array_merge([['kind' => 'known_lead', 'roles' => [], 'values' => [], 'status' => 'known', 'proof' => []]], array_slice($stored['known'], 0, 5));
            $effective = 'understood';
        } elseif ($query === 'learn_isa' && $stored['claims'] !== []) {
            // К роду из урока — остальное понятое: «Импасто — техника живописи. У банкетки нет спинки».
            $claims = array_merge(array_values(array_filter($claims, fn($c) => $c['kind'] !== 'learned_ok')), array_slice($stored['claims'], 0, 3));
            if ($claims[0]['kind'] !== 'understood' && $lead($claims) !== []) array_unshift($claims, $lead($claims)[0]);
        } elseif ($imageSaid) {
            $claims = [['kind' => 'sys_text', 'roles' => [], 'values' => ['text' => (string)$this->dialogRules('image')[0]['say']], 'status' => 'known', 'proof' => []]];
        } elseif ($toldAbout !== null && in_array($query, ['none', 'unknown_words'], true) && !$this->dialogNotTold($text)) {
            // Повествование понято как рассказ о понятии: короткая живая реакция вместо «не поняла».
            $claims = [['kind' => 'learned_ok', 'roles' => ['theme' => $toldAbout], 'values' => [], 'status' => 'given', 'proof' => []]];
        }

        // 6½. Ценности: чему служит запрос и чему противоречит — признаки для хода и след рассуждения.
        $values = (new RitaValues($this->mem, $this->branch, $this->trace))->assess($facts);
        $facts['value'] = $values['top'];
        $facts['value_against'] = array_keys($values['against']);

        // 7. Ход.
        $move = $this->branch->decide('decide.move', $facts)['value'];
        // Результат слоя задач (D-483m) — готовый ответ с ходом мысли: ход «ответить» (при «спросить» речь повторяла его).
        if ($query === 'plan_task') $move = 'answer';
        $this->trace->step('decide', 'decide.move@1', $move);

        // Инициатива: если тема — контейнер графа и есть ещё не рассказанное, Рита предлагает продолжить.
        $topicNow = $this->topicOf($claims);
        $newOffer = null;
        if ($move === 'answer' && $topicNow !== null && $this->world->concept($topicNow) !== null && !array_intersect(array_column($claims, 'kind'), ['cannot_yes', 'cannot_given', 'cannot_uncertain']) && !str_starts_with((string)($state['effective'] ?? $query), 'scene_') && !in_array($query, ['count', 'isa_check', 'compare', 'like_tell', 'likes_ask', 'reflect', 'lineage', 'lineage_more', 'make', 'decompose', 'measure', 'measure_compare', 'transform', 'transform_goal', 'domain_of', 'weakness', 'remove', 'mechanism', 'law', 'calc', 'domain_history', 'see', 'see_check', 'imagine', 'when_event', 'time_order'], true) && !str_starts_with($query, 'why') && !str_starts_with($query, 'answer_') && !str_starts_with($query, 'utter_')) {
            $told = array_merge($this->told($session, $topicNow), array_column($claims, 'kind'), array_column(array_column($claims, 'values'), 'fact'));
            // Только что ответила о составе («Из чего состоит человек?») — не предлагать «рассказать, из чего он состоит».
            $skip = array_values(array_intersect(array_column($claims, 'kind'), ['field_made_from', 'field_has_part', 'field_made_of'])) !== [] ? ['has_part', 'made_of', 'made_from'] : [];
            $newOffer = $this->nextOffer($topicNow, $told, $skip);
            // Уместность предложения продолжить (fable-vsemogushchiy, 03, раздел 5.3): не после незнания, не повторно, по делу.
            if ($newOffer !== null && !$this->offerFits($session, $query, $claims, $topicNow, $newOffer)) $newOffer = null;
            if ($newOffer !== null) $claims[] = ['kind' => 'offer', 'roles' => ['theme' => $topicNow], 'values' => ['rel' => $newOffer], 'status' => 'known', 'proof' => []];
        } elseif (in_array('fact_of_day', array_column($claims, 'kind'), true) && $topicNow !== null) {
            // «Хочешь — расскажу подробнее» уже сказано фактом дня: «да» продолжит его тему.
            $newOffer = $this->nextOffer($topicNow, array_column(array_column($claims, 'values'), 'fact'));
        }

        // План речи (fable-vsemogushchiy, А11): отбор и порядок по виду вопроса, первое лицо о себе; поля отношения утверждений.
        $claims = $this->claimsDecorate($this->speechPlan($claims, $query));
        // 8–9. План и речь: каждое утверждение — своя конструкция.
        $ctx = ['speaker' => self::SELF, 'addressee' => $person];
        $sentences = [];
        $plan = [];
        $times = (int)($this->wmGet($session, 'count:' . $query) ?? 0);
        foreach ($claims as $c) {
            $c['act'] = $facts['act'];
            $c['move'] = $move;
            $c['times'] = $times;
            $c['daypart'] = $facts['daypart'];
            $cid = $this->branch->decide('speak.construction', self::flat($c))['value'];
            $text1 = $this->speak->realize($cid, $c, $ctx);
            $plan[] = ['construction' => $cid, 'text' => $text1] + $c;
            $sentences[] = $text1;
        }
        $reply = implode(' ', array_map(fn($s) => preg_match('/[.!?…]$/u', $s) ? $s : $s . '.', array_filter($sentences)));
        // Абзацы и связность (f9-3-2): одна мысль на абзац, связки между частями, без повторов, ритм, пунктуация.
        if ($this->frame()->on('discourse_compose')) {
            try {
                $flow = (new RitaComposeText($this->mem))->flow($plan, $sentences);
                if (($flow['text'] ?? '') !== '') {
                    $reply = (string)$flow['text'];
                    if ($flow['links'] !== []) $this->trace->step('speak', 'discourse.compose@1', 'parts=' . count($flow['parts']) . '; links=' . implode(',', $flow['links']));
                }
            } catch (Throwable $e) {
                $this->trace->step('speak', 'discourse.compose.err@1', get_class($e));
            }
        }
        // Регистр и стиль (f9-3-3): обращение на «ты», тон по теме, термины с пояснением, единицы и числа.
        if ($this->frame()->on('discourse_style')) {
            try {
                $styled = (new RitaComposeStyle($this->mem))->style($plan, $reply, ['topic' => $query]);
                if (($styled['text'] ?? '') !== '') {
                    if (!empty($styled['changed'])) $this->trace->step('speak', 'discourse.style@1', 'tone=' . $styled['tone'] . '; ' . implode(',', $styled['applied']));
                    $reply = (string)$styled['text'];
                }
            } catch (Throwable $e) {
                $this->trace->step('speak', 'discourse.style.err@1', get_class($e));
            }
        }
        // Чистка стыков: «исследований..» — одна точка; «Кстати, Предмет…» — со строчной, если это обычное слово, а не имя.
        $reply = (string)preg_replace('/(?<!\.)\.\.(?!\.)/u', '.', $reply);
        $reply = (string)preg_replace_callback('/(Кстати, |Интересный факт: )(\p{Lu})(\p{Ll}+)/u', function ($m) {
            $w = mb_strtolower($m[2]) . $m[3];
            $common = array_filter($this->word->analyze($w), fn($a) => ($a['kind'] ?? 'common') !== 'name') !== [];
            return $m[1] . ($common ? $w : $m[2] . $m[3]);
        }, $reply);
        // Пунктуация, которую Рита вывела из текстов сама (RitaSelfLearn::punctuate): запятая перед словом подтверждённого правила.
        [$reply, $commas] = RitaSelfLearn::punctuate($this->mem, $this->word, $reply);
        if ($commas !== []) $this->trace->step('speak', 'speak.punct@1', 'запятая перед: ' . implode(', ', $commas));
        // 10½. Свободная речь (D-306r): решение принято ядром — нейросетевой слой может предложить живую формулировку,
        // ядро её проверяет; не прошла — своя фраза.
        [$reply, $voiced] = $this->voice($reply, $claims, $move, $text);
        // Пустой ответ не выпускается (fable-vsemogushchiy, С1-2): честный отказ и строка в журнал ошибок.
        if ($event === null && trim($reply) === '' && $move !== 'wait' && $this->frame()->on('empty')) {
            $reply = $this->emptyReply($session, $turn, $query);
            $claims = [['kind' => 'mind_text', 'roles' => [], 'values' => ['text' => $reply], 'status' => 'unknown', 'proof' => []]];
            $plan = [['kind' => 'mind_text', 'text' => $reply]];
        }
        if ($voiced !== null) $this->trace->step('speak', 'neural.phrase', $voiced);
        // Источники ответа — для вопроса «Откуда ты это знаешь?» (D-311r): статус и доказательства утверждений. Ответ
        // о самих источниках их не затирает.
        if (!in_array('self_books', array_column($claims, 'kind'), true))
            $this->wmSet($session, 'last_proof', 'focus', 0, json_encode(array_map(fn($c) => ['kind' => $c['kind'] ?? '', 'status' => $c['status'] ?? '', 'proof' => array_slice((array)($c['proof'] ?? []), 0, 6)], array_slice($claims, 0, 6)), JSON_UNESCAPED_UNICODE));
        $defects = $this->speak->reverseCheck($this->speak->takeMade());
        $this->trace->step('speak', 'speak.realize@1', count($sentences) . ' предложений', [], $defects ? 'обратный разбор: ' . implode(', ', $defects) : 'обратный разбор: всё узнано');

        // 11. Опыт.
        $this->mem->exec('REPLACE INTO rita_episode (session, turn, input, act, query, move, scope, reply, rev) VALUES (?,?,?,?,?,?,?,?,?)',
            [$session, $turn, $event !== null ? "[событие: {$event}]" : $text, $facts['act'], $query, $move, $facts['scope'], $reply, $rev]);
        $topic = $this->topicOf($claims);
        if ($topic !== null) {
            $this->wmSet($session, 'focus', 'focus', $turn, $topic);
            $told = array_values(array_unique(array_merge($this->told($session, $topic), array_column($claims, 'kind'),
                array_filter(array_column(array_column($claims, 'values'), 'fact')), array_filter(array_column(array_column($claims, 'values'), 'line')))));
            $this->wmSet($session, 'told:' . $topic, 'told', $turn, json_encode($told, JSON_UNESCAPED_UNICODE));
        }
        $this->wmSet($session, 'offer', 'expect', $turn, $newOffer !== null ? json_encode(['topic' => $topicNow, 'rel' => $newOffer]) : '');
        if (!in_array($effective, ['more', 'accept', 'none', 'ritual', 'offtopic', 'refuse_harm'], true)) {
            $this->wmSet($session, 'last_query', 'expect', $turn, json_encode(['query' => $effective,
                'part' => $state['part'] ?? null], JSON_UNESCAPED_UNICODE));
        }
        $this->wmSet($session, 'count:' . $query, 'count', $turn, (string)($times + 1));
        $this->trace->step('memory', 'experience.episode@1', 'эпизод ' . $turn, ["rita_episode:{$session}|{$turn}"]);
        // Ожидание ответа: на какой вопрос Риты может прийти следующая короткая реплика (цвет, имя, ещё предмет,
        // как прошёл день, планы, что ещё любишь). Каждая реплика заменяет прежнее ожидание.
        $expect = null;
        foreach ($claims as $c) {
            $v = $c['values'] ?? [];
            $expect = match ($c['kind']) {
                'ask_color' => ['kind' => 'color', 'ent' => $v['ent'] ?? null],
                'ask_pet_name' => ['kind' => 'name', 'ent' => $v['ent'] ?? null],
                'ask_more' => ['kind' => 'more_at', 'ent' => $v['ent'] ?? null, 'rel' => $v['rel'] ?? 'on'],
                'ask_like_more', 'like_ok' => ['kind' => 'likes'],
                default => $expect,
            };
            if ($c['kind'] === 'ritual' && ($c['values']['ritual'] ?? '') === 'rit:greeting' && $facts['daypart'] === 'morning') $expect ??= ['kind' => 'plans'];
            if ($c['kind'] === 'ritual' && ($c['values']['ritual'] ?? '') === 'rit:greeting' && $facts['daypart'] === 'evening') $expect ??= ['kind' => 'day'];
        }
        $this->wmSet($session, 'expect', 'expect', $turn, $expect === null ? '' : json_encode($expect, JSON_UNESCAPED_UNICODE));
        if ($move === 'answer' && !str_starts_with($query, 'why')) {
            // Для «почему?»: что и откуда сказано в этом ответе (вид, тема, статус, доказательство).
            $keep = array_values(array_filter(array_map(fn($c) => ['kind' => $c['kind'], 'roles' => $c['roles'], 'status' => $c['status'],
                'proof' => $c['proof'] ?? [], 'values' => array_intersect_key($c['values'] ?? [], ['note' => 1, 'typical' => 1, 'cmp' => 1])], $claims),
                fn($c) => !in_array($c['kind'], ['offer', 'by_the_way', 'ask_color', 'ask_pet_name', 'ask_more', 'ritual', 'fact_of_day', 'corrected', 'guess'], true)));
            if ($keep !== []) $this->wmSet($session, 'last_claims', 'expect', $turn, json_encode($keep, JSON_UNESCAPED_UNICODE));
        }
        // Образ реплики (D-230m): каркасы предметов, движение, связи картины мира — для сцены воображения и для будущей
        // сверки с увиденным (зрение без обучения). Хранится в рабочей памяти до следующего образа.
        // Снимок с разметкой глаза-учителя — образы увиденного тоже в сцене, с настоящими контурами (D-232m).
        $seenEye = $vision === 'new' ? (array)((json_decode((string)($this->wmGet($session, 'vision_eye') ?? '{}'), true) ?: [])['concepts'] ?? []) : [];
        $imagine = array_key_exists('imagine', $state) ? $state['imagine'] : $this->imagine()->build($sit, $this->rawText, $seenEye);
        if ($imagine !== null) {
            $imagine['beats'] = $this->imagine()->beats($imagine, $this->trace->steps(), $claims, $reply);
            $this->wmSet($session, 'imagine', 'imagine', $turn, json_encode($imagine, JSON_UNESCAPED_UNICODE));
        }
        // Память конструкций: понятая задача запоминается устройством (сущности, роли, что значат числа) и алгоритмом.
        $solution = null;
        if ($query === 'math' && $this->lastSolution !== null) {
            $m = $this->lastSolution;
            $solution = ['schema' => 'rita-understood/1', 'answer' => $m['answer'], 'ok' => $m['ok'], 'solver' => $m['solver'], 'steps' => $m['steps'],
                'understood' => $m['understood'] ?? [], 'intent' => ['kind' => $m['intent']['kind'] ?? null, 'verb' => $m['intent']['intent'] ?? null, 'core' => $m['intent']['core'] ?? null,
                'corrections' => $m['intent']['corrections'] ?? []], 'tried' => $m['tried'] ?? []];
            if (isset($m['signature'])) $this->wmSet($session, 'last_solution', 'math', $turn, json_encode(['text' => $this->rawText, 'sig' => $m['signature'], 'solver' => $m['solver']], JSON_UNESCAPED_UNICODE));
            if ($m['ok'] && ($facts['scope'] ?? 'in') === 'in') {
                try { $cx = $this->comprehension()->construct((string)($m['intent']['core'] ?? $this->rawText)); $this->comprehension()->remember($cx, $m, "dialog:{$session}:{$turn}"); $solution['construct'] = ['signature' => $cx['signature'], 'shape' => $cx['shape'], 'coverage' => $cx['coverage']]; }
                catch (Throwable) { }
            }
        }
        // Основание хода (fable-vsemogushchiy, А4): для вопросов «откуда знаешь», «почему так ответила», «объясни проще».
        if ($event === null) $this->basisSave($session, $turn, $this->rawText, $effective, $move, $claims, $plan, $reply);
        if ($event === null) $this->contextSave($session, $turn, $sit, $claims);
        $scene->save($turn);
        $this->trace->save($this->mem, $session, $turn);
        if ($learned !== [] && $this->sync !== null) $this->sync->export();

        return ['solution' => $solution, 'reply' => $reply, 'act' => $facts['act'], 'competence' => $comp['value'], 'query' => $query, 'move' => $move,
            'claims' => $claims, 'plan' => $plan, 'learned' => $learned, 'defects' => $defects, 'turn' => $turn, 'values' => $values, 'domain' => $domainPath,
            'depth' => $this->depth->level, 'revision' => $rev, 'trace' => $this->trace->steps(), 'trace_text' => $this->trace->text(), 'imagine' => $imagine,
            'seek' => $this->lastSeek];
    }

    /** Назначение: harm, если хоть одно понятие реплики помечено вредом; out — тема вне назначения; иначе in. */
    private function scope(array $sit): string
    {
        $scope = 'in';
        foreach ($sit['readings'] as $r) {
            if (!is_string($r['concept'] ?? null)) continue;
            foreach ($this->world->relations($r['concept'], 'scope') as $rel) {
                if ($rel['obj'] === 'scope:harm') return 'harm';
                if ($rel['obj'] === 'scope:out') $scope = 'out';
            }
        }
        // «Что такое фискальная политика?» — вся фраза — понятие картины мира: слово «политика» не уводит вне темы (E-98).
        if ($scope === 'out' && $this->phraseConcept($sit) !== null) $scope = 'in';
        return $scope;
    }

    /**
     * Список из названий предметов («стол, стул, шкаф»): понятия и их ближайший общий род — первый род первого
     * предмета, видом которого являются все остальные. Не все пункты — предметы или общего рода нет — null.
     */
    private function listCommon(array $parts): ?array
    {
        $items = [];
        foreach ($parts as $p) {
            $w = RitaWord::norm(rtrim((string)$p, '.!?…, '));
            if ($w === '' || str_contains($w, ' ')) return null;
            $c = null;
            foreach ($this->word->analyze($w) as $a) {
                foreach ($this->word->senses($a['lemma']) as $s) if ($this->world->concept((string)$s['concept']) !== null) { $c = (string)$s['concept']; break 2; }
                $c = $this->world->findByName($a['lemma'], []) ?? $c;
                if ($c !== null) break;
            }
            if ($c === null) return null;
            $items[] = $c;
        }
        if (count($items) < 2) return null;
        foreach ($this->world->genera($items[0]) as $g) {
            if (array_filter($items, fn($i) => !$this->world->isa($i, $g)) === []) return ['items' => $items, 'genus' => $g];
        }
        return null;
    }

    /** Плоские признаки ситуации для таблиц ветвлений. */
    private function facts(array $sit, string $person): array
    {
        $f = ['words' => $sit['words'], 'qmark' => $sit['qmark'], 'qword' => $sit['qword'] ?? 'none', 'qprep' => $sit['qprep'] ?? 'none',
            'ritual' => $sit['ritual'], 'verb' => $sit['verb'] ?? 'none', 'neg' => $sit['neg'], 'copula' => $sit['copula'],
            'such' => $sit['such'], 'unknown' => count($sit['unknown']), 'names' => count($sit['names']),
            'expr' => $sit['expr'] !== null ? 'yes' : 'no', 'nums' => count($sit['nums']),
            'inf' => array_values(array_map(fn($v) => $v['lemma'], array_filter($sit['verbs'], fn($v) => in_array('inf', $v['grams'], true)))),
            'imper' => array_filter($sit['verbs'], fn($v) => str_starts_with($v['grams'][0] ?? '', 'imper')) ? 'yes' : 'no'];
        foreach ($sit['roles'] as $role => $i) {
            $np = $sit['nps'][$i];
            $f[$role] = $np['concept'] ?? ($np['kind'] === 'unknown' ? 'unknown' : 'name');
            $f[$role . '_head'] = $np['head'];
            $f[$role . '_kind'] = $np['kind'];
            $f[$role . '_num'] = $np['num'] !== null ? 'yes' : 'no';
            $f[$role . '_attrs'] = count($np['attrs']);
        }
        $f['person'] = $person;
        return $f;
    }

    /** Название параметра «понятие|параметр» содержит все слова-имена последнего вопроса о параметре. */
    private function paramCovers(string $hit): bool
    {
        if ($this->paramKeys === null) return false;
        [$keys, $wm] = $this->paramKeys;
        [$c, $p] = explode('|', $hit, 2) + [1 => ''];
        $title = (string)($this->mem->value('SELECT title_ru FROM rita_measure WHERE concept = ? AND param = ?', [$c, $p]) ?? '');
        return $title !== '' && $wm->cover($keys, RitaWordMatch::tokens($title)) !== null;
    }

    /** Слова вопроса о времени (rita_order time.ask) — по поколению таблицы. */
    private function timeAsk(): array
    {
        $gen = $this->mem->tableGen('rita_order');
        if (($this->timeAskGen ?? null) !== $gen) {
            $this->timeAskRows = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'time.ask' AND version = 1"), 'dir', 'key_name');
            $this->timeAskGen = $gen;
        }
        return $this->timeAskRows;
    }

    /**
     * Слова вопроса для поиска по тексту (E-96, E-97): обязательные — имена, признаки, порядковые числа и незнакомые
     * слова; необязательные — действия (глагол, краткое причастие); пропуск — слова rita_order time.ask. Понятия слов —
     * для правила одного понятия. → [keys, extra, concepts]
     */
    private function questionKeys(array $sit, array $ask): array
    {
        $keys = []; $extra = []; $concepts = [];
        foreach ($sit['readings'] as $r) {
            $raw = mb_strtolower((string)$r['word']); $lemma = mb_strtolower((string)($r['lemma'] ?? $raw));
            if (isset($ask[$lemma]) || isset($ask[$raw])) continue;
            $pos = (string)($r['pos'] ?? '');
            $an = $this->word->analyze($raw);
            $all = array_values(array_unique(array_merge([$lemma], array_column($an, 'lemma'))));
            // Действие — необязательное слово: глагол и краткое причастие («опубликовано», «построен»).
            $grams = array_column(array_filter($an, fn($a) => $a['pos'] === 'ADJ'), 'gram');
            $short = $pos === 'ADJ' && $grams !== [] && array_filter($grams, fn($g) => !str_starts_with((string)$g, 'short')) === [];
            if ($pos === 'VERB' || $short) { $extra[] = ['raw' => $raw, 'lemmas' => $all]; continue; }
            if (!in_array($pos, ['NOUN', 'ADJ', 'NUM', ''], true) && $r['lemma'] !== null) continue;
            if ($pos === 'NUM' && preg_match('/^\d+$/', $raw)) continue;
            $keys[] = ['raw' => $raw, 'lemmas' => $an === [] ? [] : $all, 'pos' => $pos];
            $wc = is_string($r['concept'] ?? null) && $this->world->concept((string)$r['concept']) !== null ? (string)$r['concept'] : $this->world->findByName($lemma, []);
            if (is_string($wc)) $concepts[] = $wc;
        }
        return [$keys, $extra, $concepts];
    }

    /**
     * Параметр по словам вопроса (E-97): «Сколько строк в сонете?», «Какова длина баскетбольной площадки?» — название
     * параметра rita_measure содержит все слова-имена вопроса (не меньше двух); равные по выбору разные значения — не
     * ответ. → «понятие|параметр» или null
     */
    private function paramHit(array $sit): ?string
    {
        $this->paramKeys = null;
        if (!in_array($sit['qword'], ['q:which', 'q:howmany'], true)) return null;
        $ask = $this->timeAsk();
        [$keys, $extra] = $this->questionKeys($sit, $ask);
        // Числительные — не имя предмета («Сколько будет два плюс два?» — не «мода ряда два, два, три»): нужны два
        // слова-имени и хотя бы одно существительное или незнакомое слово.
        $names = array_values(array_filter($keys, fn($k) => $k['pos'] !== 'NUM'));
        if (count($names) < 2 || array_filter($names, fn($k) => in_array($k['pos'], ['NOUN', ''], true)) === []) return null;
        $keys = $names;
        $wm = new RitaWordMatch(fn(string $t) => array_map(fn($a) => ['lemma' => (string)$a['lemma'], 'pos' => (string)$a['pos']], $this->word->analyze($t)));
        $this->paramKeys = [$keys, $wm];
        $hit = (new RitaMeasure($this->mem, $this->word, $this->trace))->byWords($keys, $extra, $wm);
        return $hit === null || $hit['tie'] > 0 ? null : $hit['row']['concept'] . '|' . $hit['row']['param'];
    }

    /**
     * Вопрос о времени или авторе события (E-96): «Когда приняли Всеобщую декларацию прав человека?», «В каком году прошли первые
     * Олимпийские игры?» — событие подключённых систем, текст которого содержит все слова-имена вопроса (глаголы — для
     * выбора между найденными). Одно слово-понятие, у которого есть своя история, — путь истории понятия, а не поиск.
     * → id события или null
     */
    private function whenHit(array $sit): ?string
    {
        $ask = $this->timeAsk();
        $lemmas = array_map(fn($r) => mb_strtolower((string)($r['lemma'] ?? $r['word'])), $sit['readings']);
        $year = array_filter($lemmas, fn($l) => ($ask[$l] ?? '') === 'year') !== [];
        // «Кто открыл периодический закон?» — тоже событие, но только если совпало и действие (открыл, изобрёл):
        // «Кто такой Пушкин?» — не о событии.
        $who = $sit['qword'] === 'q:who';
        if (!($sit['qword'] === 'q:when' || $who || ($sit['qword'] === 'q:which' && $year))) return null;
        [$keys, $extra, $concepts] = $this->questionKeys($sit, $ask);
        if ($keys === []) return null;
        $time = $this->timeSystem(); $time->need('origin'); $time->need('chronology');
        $about = count($keys) === 1 ? ($concepts[0] ?? null) : null;
        if (count($keys) === 1 && $concepts !== []) {
            $c = $concepts[0];
            if ($this->mem->value('SELECT 1 FROM rita_history WHERE concept = ? LIMIT 1', [$c]) !== null || $this->mem->value('SELECT 1 FROM rita_domain WHERE concept = ? LIMIT 1', [$c]) !== null || $time->of($c, true) !== null) return null;
        }
        $hit = $time->find($keys, $extra, fn(string $t) => array_map(fn($a) => ['lemma' => (string)$a['lemma'], 'pos' => (string)$a['pos']], $this->word->analyze($t)), $about);
        if ($hit !== null && $who && ($hit['extra'] === 0 || $hit['event']['note'] === '')) return null;
        return $hit === null || $hit['tie'] > 0 && $hit['extra'] === 0 && $hit['direct'] === 0 ? null : (string)$hit['event']['id'];
    }

    /**
     * Наблюдаемые события реплики: каждый глагол — одному участнику (участник может делать несколько дел: «деталь
     * сломалась и треснула»), события различны и с причинами. Лучший вариант — больше событий, потом больше разных
     * участников (так «появилась трещина» не подменяется «деталь появилась»), потом ближе к порядку слов.
     * → list<ev id>, пусто — если событий меньше двух.
     */
    private function eventSet(array $subjects, array $verbs): array
    {
        $subjects = array_values(array_unique(array_map('strval', $subjects)));
        if ($subjects === [] || count($verbs) < 2 || count($subjects) > 5 || count($verbs) > 5) return [];
        $m = [];
        foreach ($verbs as $j => $v) foreach ($subjects as $i => $s) {
            $ev = $this->world->eventByVerb($s, (string)$v);
            if ($ev !== null && $this->world->causes($ev) !== []) $m[$j][$i] = $ev;
        }
        $best = null; $bestKey = null;
        $walk = function (int $j, array $pick, array $subs, int $cost) use (&$walk, &$best, &$bestKey, $m, $verbs): void {
            if ($j === count($verbs)) {
                $key = [count($pick), count(array_unique($subs)), -$cost];
                if ($bestKey === null || $key > $bestKey) { $bestKey = $key; $best = $pick; }
                return;
            }
            $walk($j + 1, $pick, $subs, $cost);
            foreach ($m[$j] ?? [] as $i => $ev) {
                if (in_array($ev, $pick, true)) continue;
                $walk($j + 1, array_merge($pick, [$ev]), array_merge($subs, [$i]), $cost + abs($i - $j));
            }
        };
        $walk(0, [], [], 0);
        return $best !== null && count($best) >= 2 ? $best : [];
    }

    /**
     * Условие «если …» в вопросе о последствиях: разбор части после союза (слова — rita_order whatif.cue).
     * → {mode: happen|gone, events: list<ev>, subj: ?concept, clause} или null, если условия нет или оно не о картине мира.
     *   gone — глагол исчезновения («исчезнут пчёлы»), отрицание бытия («не будет дождя») или отрицание события
     *   («если не пойдёт дождь»); happen — событие с участником и глаголом условия («спрос упадёт»).
     */
    private function whatIf(string $text): ?array
    {
        $cue = []; foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'whatif.cue' AND version = 1 ORDER BY n") as $r) $cue[(string)$r['dir']][] = mb_strtolower((string)$r['key_name']);
        if (($cue['if'] ?? []) === []) return null;
        $low = mb_strtolower($text);
        $at = null;
        foreach ($cue['if'] as $w) if (preg_match('/(^|[\s,])' . preg_quote($w, '/') . '\s+(.+?)[?.!]*$/u', $low, $m)) { $at = trim($m[2]); break; }
        if ($at === null || $at === '') return null;
        $sit = $this->sentence->understand((new RitaPerceive())->units($at));
        // Понятие группы: известное понятие или слово, найденное по имени («спрос» → obj:demand); с определением — по имени
        // с определением («природный газ»).
        $conceptOf = function (array $n): ?string {
            $c = is_string($n['concept'] ?? null) ? (string)$n['concept'] : null;
            if ($c !== null && !str_starts_with($c, 'lex:') && $this->world->concept($c) !== null) return $c;
            $head = (string)($n['head'] ?? ($c !== null && str_starts_with($c, 'lex:') ? substr($c, 4) : ''));
            if ($head === '') return null;
            $mods = array_values(array_filter(array_map(fn($m) => is_array($m) ? (string)($m['lemma'] ?? '') : (string)$m, (array)($n['mods'] ?? []))));
            return $this->world->findByName($head, $mods) ?? $this->world->findByName($head, []);
        };
        $subjects = array_values(array_unique(array_filter(array_map($conceptOf, $sit['nps']))));
        $verbs = array_values(array_unique(array_filter(array_column($sit['verbs'], 'lemma'), 'is_string')));
        if ($subjects === [] || $verbs === []) return null;
        $neg = ($sit['neg'] ?? 'no') === 'yes';
        $gone = array_intersect($verbs, $cue['gone'] ?? []) !== [] || ($neg && array_intersect($verbs, $cue['be'] ?? []) !== []);
        if ($gone) {
            $subj = $subjects[0];
            $evs = [];
            foreach ($this->world->eventsOf($subj, false) as $e) if ($this->world->subjOf($e['id']) === $subj) $evs[] = $e['id'];
            // Событие, где участник записан самим словом понятия («пчела переносит пыльцу» — word:пчела), — тоже его.
            $head = (string)($this->world->concept($subj)['head'] ?? '');
            if ($head !== '') foreach ($this->mem->rows('SELECT id FROM rita_event WHERE subj = ? ORDER BY id', ['word:' . $head]) as $r) $evs[] = (string)$r['id'];
            $evs = array_values(array_unique($evs));
            return $evs === [] ? null : ['mode' => 'gone', 'events' => $evs, 'subj' => $subj, 'clause' => $at];
        }
        foreach ($subjects as $sb) foreach ($verbs as $vb) {
            $ev = $this->world->eventByVerb($sb, (string)$vb);
            if ($ev === null) continue;
            if ($neg) return ['mode' => 'gone', 'events' => [$ev], 'subj' => $sb, 'clause' => $at];
            if ($this->world->effects($ev) !== []) return ['mode' => 'happen', 'events' => [$ev], 'subj' => $sb, 'clause' => $at];
            // Найденное событие без последствий (событие рода: «деталь ломается») — своё событие участника с тем же или
            // родственным глаголом, у которого последствия есть («вал ломается» → «деталь ломается»).
            $words = array_merge([(string)$vb], $this->world->verbKin((string)$vb));
            foreach ($this->world->eventsOf($sb, false) as $e) {
                if ($this->world->subjOf($e['id']) !== $sb || array_intersect($words, explode('/', (string)($this->world->event($e['id'])['verb'] ?? ''))) === []) continue;
                if ($this->world->effects($e['id']) !== []) return ['mode' => 'happen', 'events' => [$e['id']], 'subj' => $sb, 'clause' => $at];
            }
        }
        return null;
    }

    /**
     * Вопрос о средстве против вредного: глагол из rita_order prevent.cue (или «не допустить» — глагол neg_cue при
     * отрицании). Вредный процесс — слова после «от» («защитить железо от ржавчины»), иначе все слова, кроме глагола.
     * → {process, words} или null.
     */
    private function preventAsk(string $text, array $sit): ?array
    {
        $cue = []; foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'prevent.cue' AND version = 1 ORDER BY n") as $r) $cue[(string)$r['dir']][] = (string)$r['key_name'];
        $verbs = array_column($sit['verbs'], 'lemma');
        $hit = array_values(array_intersect($verbs, $cue['verb'] ?? []));
        if ($hit === [] && ($sit['neg'] ?? 'no') === 'yes') $hit = array_values(array_intersect($verbs, $cue['neg_verb'] ?? []));
        if ($hit === []) return null;
        $low = mb_strtolower($text);
        $from = null;
        foreach ($cue['from'] ?? [] as $w) if (preg_match('/(^|\s)' . preg_quote($w, '/') . '\s+(.+?)[?.!]*$/u', $low, $m)) { $from = $m[2]; break; }
        $words = preg_split('/[^\p{L}\p{N}-]+/u', $from ?? $low, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $skip = array_flip(array_merge($hit, $cue['verb'] ?? [], $cue['neg_verb'] ?? []));
        $words = array_values(array_filter($words, function ($w) use ($skip) {
            if (isset($skip[$w])) return false;
            foreach ($this->word->analyze($w) as $a) if (isset($skip[$a['lemma']]) || in_array($a['pos'], ['VERB', 'CONJ', 'PREP', 'PART', 'ADV', 'PRON'], true)) return false;
            return true;
        }));
        if ($words === []) return null;
        // Слова — и как есть, и в начальной форме: «ржавчины» → «ржавчина», «утомлением» → «утомление».
        foreach ($words as $w) foreach ($this->word->analyze($w) as $a) if ($a['pos'] === 'NOUN' && $a['lemma'] !== $w) { $words[] = (string)$a['lemma']; break; }
        $words = array_values(array_unique($words));
        $p = (new RitaAnalogyEngine($this->mem, $this->world))->problemOf($words);
        return $p === null ? null : ['process' => $p, 'words' => $words];
    }
}
