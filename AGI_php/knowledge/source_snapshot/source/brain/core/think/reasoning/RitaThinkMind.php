<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Размышление: «что ты думаешь о…» — факты, связи, вывод.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkMind
{
    /**
     * Признаки для модулей мышления: параметр вопроса (measure_hit), сравнение по параметру (measure_cmp), пара для
     * трансформа (transform_pair: основа и донор), разбор «до …» (deep), глубина размышлений (depth).
     */
    private function mindFacts(array &$facts, array $sit): void
    {
        $known = [];
        foreach ($facts['concepts'] as $c) {
            if (str_starts_with($c, 'lex:')) $c = $this->world->findByName(substr($c, 4), []) ?? $c;
            if ($this->world->concept($c) !== null) $known[] = $c;
        }
        $known = array_values(array_unique($known));
        // Для сравнения — и другие значения того же слова: «прочнее ли дерево» — древесина, а не растение.
        $alts = [];
        foreach ($known as $c) foreach ($this->world->allByHead((string)($this->world->concept($c)['head'] ?? '')) as $o) if ($o !== $c) $alts[$c][] = $o;
        $lemmas = array_values(array_filter(array_column($sit['readings'], 'lemma'), 'is_string'));
        foreach ($sit['readings'] as $rd) foreach ($this->word->analyze(mb_strtolower((string)$rd['word'])) as $a) $lemmas[] = (string)$a['lemma'];
        $words = array_map(fn($r) => mb_strtolower((string)$r['word']), $sit['readings']);
        $measure = new RitaMeasure($this->mem, $this->word, $this->trace);
        // Параметр одного понятия (measure_hit) находит общий разбор признаков; здесь — сравнение двух понятий.
        $cmp = $measure->compare($known, $words);
        if ($cmp === null && $alts !== []) {
            // Заменить понятие без параметра другим значением слова — по одному.
            foreach ($alts as $c => $os) foreach ($os as $o) { $try = array_map(fn($x) => $x === $c ? $o : $x, $known); if (($cmp = $measure->compare($try, $words)) !== null) break 2; }
        }
        $facts['measure_cmp'] = $cmp === null ? null : $cmp['a'] . '|' . $cmp['b'];
        // Трансформ: основа — первое понятие-предмет без предлога, донор — после «с» или второе.
        $base = null; $donor = null;
        foreach ($sit['nps'] as $n) {
            $c = is_string($n['concept'] ?? null) ? (string)$n['concept'] : null;
            // Слово без своего понятия — понятие с тем же главным словом («полка» → мебельная полка).
            if ($c !== null && str_starts_with($c, 'lex:')) $c = $this->world->findByName(substr($c, 4), []) ?? $this->world->anyByHead(substr($c, 4));
            if ($c === null || ($this->world->concept($c)['class'] ?? '') !== 'object') continue;
            if ($n['prep'] === 'с') $donor ??= $c;
            elseif ($n['prep'] === null) { if ($base === null) $base = $c; elseif ($c !== $base) $donor ??= $c; }
        }
        $facts['transform_pair'] = $base !== null && $donor !== null ? "{$base}|{$donor}" : null;
        // Трансформ по цели: действие-инфинитив реплики, которому что-то в картине мира служит (used_for), и основа.
        $facts['goal_pair'] = null;
        if ($base !== null) foreach ((array)$facts['inf'] as $l) foreach ($this->world->actionsByHead((string)$l) as $act) {
            if ($this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE rel = 'used_for' AND obj = ?", [$act]) > 0) { $facts['goal_pair'] = "{$base}|{$act}"; break 2; }
        }
        // «От чего зависит давление?», «Как связаны сила и масса?» — величина, которая входит в закон.
        $facts['law_topic'] = null; $facts['law_pair'] = null;
        $inLaw = [];
        // Сначала понятия групп («сила тока»), потом отдельных слов («сила»).
        $byGroup = array_values(array_unique(array_merge(array_filter(array_column($sit['nps'], 'concept'), fn($c) => is_string($c) && $this->world->concept($c) !== null), $known)));
        foreach ($byGroup as $c) if ($this->mem->value('SELECT COUNT(*) FROM rita_law_term WHERE concept = ?', [$c]) > 0) $inLaw[] = $c;
        if ($inLaw !== []) $facts['law_topic'] = $inLaw[0];
        if (count($inLaw) >= 2) $facts['law_pair'] = $inLaw[0] . '|' . $inLaw[1];
        // «Какое давление, если сила 100 Н, а площадь 2 м²?» — есть число и величина закона без числа.
        $facts['calc'] = null; $calc = null;
        if ($sit['nums'] !== [] && $facts['law_topic'] !== null) {
            $calc = $this->portCall('math', ['op' => 'calc.solve', 'text' => $this->rawText]);
            if ($calc !== null) $facts['calc'] = $calc['ok'] ? 'ready' : 'missing';
        }
        // Математика (D-222a): числа словами, уравнения, текстовые задачи с опорой на картину мира. Выражение цифрами
        // («2 + 2 * 3») по-прежнему считает восприятие (compute), закон с величинами — RitaCalc.
        $facts['math'] = null;
        // Рассуждение по условиям реплики (D-235p): вывод уже посчитан в think().
        $facts['deduce'] = $this->deduced !== null ? 'ready' : null;
        // Живое общение (D-228l): «расскажи что-нибудь интересное», «ты любишь кошек?», «что ты делаешь?», прощание.
        $facts['live'] = null;
        if (($la = (new RitaLive($this->mem, $this->world, $this->word, $this->speak))->detect($this->rawText)) !== null) $facts['live'] = $la['act'];
        // Уравнение («6x + 18 = -18») восприятие считает выражением без неизвестного — его решает математика.
        $equation = str_contains($this->rawText, '=') && preg_match('/(^|[\d\s(*+\/-])[xyzхуXYZХУ]($|[\s)=*+\/-])/u', $this->rawText);
        // Распознанная рамка задачи (RitaMathAlgo, D-237p: единицы, геометрия, среднее, проценты, движение) важнее закона физики
        // и общего разбора выражения: «скорость 20 километров в час, за 2 часа» — путь, а не закон; «периметр прямоугольника» — задача.
        // Понимание (RitaComprehend, D-250r): все решатели над конструкцией реплики, выбран объяснивший больше чисел условия.
        // Рамка задачи и сеть законов важнее закона физики RitaCalc и счёта выражения восприятием; простое выражение цифрами
        // («2 + 2 * 3») по-прежнему считает восприятие.
        $sol = $this->solveText($this->rawText);
        if ($sol !== null) {
            $solver = (string)$sol['solver'];
            // Рамка и правило картины мира важнее закона RitaCalc; сеть законов — только когда RitaCalc не решил.
            $framed = str_starts_with($solver, 'algo:') || str_starts_with($solver, 'rule:');
            $plainExpr = $sit['expr'] !== null && !$equation && $solver === 'mind:expr';
            // Решённое математикой важнее закона физики, которому не хватает данных («площадь треугольника со сторонами
            // 3, 4 и 5» — Герон, а не «нужны давление и сила», D-242l).
            if (!$framed && $sol['ok'] && $facts['calc'] === 'missing') $facts['calc'] = null;
            // Решатель с проверкой (физика цепочкой законов, D-244l) важнее закона RitaCalc, когда тот отвечает о другой
            // величине («сила трения» — RitaCalc считал «силу»): искомое физики — не главное слово искомого RitaCalc.
            if (!$framed && $sol['ok'] && $facts['calc'] === 'ready' && $solver === 'mind:physics' && isset($calc['target'])
                && preg_match('/^Ответ:\s+(.+?)\s+(?:≈\s*)?[−\d]/u', (string)$sol['answer'], $pm)
                && !$this->sameQuantity(trim($pm[1]), (string)$calc['target'])) $facts['calc'] = null;
            if ($framed) { $facts['calc'] = null; $facts['math'] = $sol['ok'] ? 'ready' : 'missing'; }
            elseif ($facts['calc'] === null && !$plainExpr && ($sol['ok'] || str_starts_with($solver, 'mind'))) $facts['math'] = $sol['ok'] ? 'ready' : 'missing';
            elseif ($facts['calc'] !== null) $facts['math'] = null;
        }
        // «Как работает велосипед?» — первое понятие-предмет, у которого записан механизм (цепь событий частей).
        $facts['mech_topic'] = null;
        if (($sit['qword'] ?? null) === 'q:how') {
            $mech = new RitaMechanism($this->mem, $this->world, new RitaTrace());
            foreach ($sit['nps'] as $n) {
                // «Как работает машина?» — из значений слова то, чей механизм подробнее (автомобиль, а не машина вообще).
                $cands = [is_string($n['concept'] ?? null) ? (string)$n['concept'] : null];
                if (is_string($n['head'] ?? null)) foreach ($this->word->senses((string)$n['head']) as $sn) $cands[] = (string)$sn['concept'];
                $bestLen = 0;
                foreach (array_values(array_unique(array_filter($cands))) as $c) {
                    if (($this->world->concept($c)['class'] ?? '') !== 'object') continue;
                    $len = count($mech->run($c));
                    if ($len > $bestLen) { $facts['mech_topic'] = $c; $bestLen = $len; }
                }
                if ($facts['mech_topic'] !== null) break;
            }
        }
        // «Что будет, если у стула убрать спинку?» — целое (у / с / из) и убираемая часть (без предлога).
        $facts['remove_pair'] = null;
        $whole = null; $part = null;
        foreach ($sit['nps'] as $n) {
            $c = is_string($n['concept'] ?? null) ? (string)$n['concept'] : null;
            if ($c !== null && str_starts_with($c, 'lex:')) $c = $this->world->findByName(substr($c, 4), []);
            if ($c === null || ($this->world->concept($c)['class'] ?? '') !== 'object') continue;
            if (in_array($n['prep'], ['у', 'с', 'из'], true)) $whole ??= $c;
            elseif ($n['prep'] === null) $part ??= $c;
        }
        // Часть, названная одним словом («снять цепь» у велосипеда), — та часть целого, чьё главное слово совпадает.
        if ($whole !== null && $part === null) foreach ($sit['nps'] as $n) {
            if ($n['prep'] !== null || !is_string($n['head'] ?? null)) continue;
            foreach ($this->world->relations($whole, 'has_part', true) as $hp) if (($this->world->concept($hp['obj'])['head'] ?? null) === $n['head']) { $part = $hp['obj']; break 2; }
        }
        if ($whole !== null && $part !== null && $whole !== $part) $facts['remove_pair'] = "{$whole}|{$part}";
        $facts['transform_with'] = array_filter($sit['nps'], fn($n) => $n['prep'] === 'с') !== [] ? 'yes' : 'no';
        // Тема «в чём …?» — понятие картины мира («смысл жизни»), а не слово без понятия («в чём разница …?»).
        $facts['subj_known'] = is_string($facts['subj'] ?? null) && $this->world->concept((string)$facts['subj']) !== null ? 'yes' : 'no';
        // Слабые места: слово из rita_order weakness.words в реплике; тема — первое понятие-предмет со слабостями.
        $wwords = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'weakness.words' AND version = 1"), 'key_name');
        $facts['weak_topic'] = null;
        if (array_intersect($wwords, $lemmas) !== []) {
            $wk = new RitaWeakness($this->mem, $this->world, new RitaTrace());
            foreach ($sit['nps'] as $n) {
                $c = is_string($n['concept'] ?? null) ? (string)$n['concept'] : null;
                if ($c !== null && ($this->world->concept($c)['class'] ?? '') === 'object' && $wk->run($c) !== []) { $facts['weak_topic'] = $c; break; }
            }
        }
        // Роли вопроса: «чем режут хлеб?» — спрошено орудие действия; ответ — из картины мира (mind/RitaRoles).
        $this->askRole = (new RitaRoles($this->mem, $this->world, new RitaTrace()))->ask($sit);
        $facts['ask_role'] = $this->askRole['role'] ?? null;
        // Нужное: «что нужно, чтобы повесить полку?», «кому нужен молоток?», «какие инструменты нужны строителю?».
        $this->needAsk = (new RitaRoles($this->mem, $this->world, new RitaTrace()))->need($sit);
        $facts['need_ask'] = $this->needAsk['kind'] ?? null;
        // Порядок действий: «как повесить полку?».
        $this->howAsk = (new RitaRoles($this->mem, $this->world, new RitaTrace()))->how($sit);
        $facts['how_ask'] = $this->howAsk !== null ? 'yes' : null;
        // Системы и организационные модели: «как устроен ресторан?», «как открыть такой же в другой стране?»,
        // «как превратить ресторан в суд?», «чем организм похож на город?» (mind/RitaSystem).
        $this->rawVerb = $sit['verb'] ?? null;
        $this->lastSit = $sit;
        $this->sysAsk = $this->systemAsk($sit);
        $facts['sys_ask'] = $this->sysAsk['kind'] ?? null;
        // Вопрос о потоке учреждения («кто работает после пекаря?») — не роль действия «работать».
        if (in_array($facts['sys_ask'], ['next_role', 'prev_role', 'step_why', 'count_roles', 'loss', 'role_why'], true)) { $this->askRole = null; $facts['ask_role'] = null; }
        // Что с вещью делают (связь undergoes): «что жарят?», «что можно резать?», «что делают с рыбой?».
        // «Бонсай — это маленькое дерево в горшке» — новое понятие через «это»: урок рода раньше сцены («в горшке» —
        // признак, а не расстановка вещей).
        $leftNp = $sit['nps'][0] ?? null;
        $facts['isa_new'] = ($sit['copula'] ?? 'no') === 'yes' && $sit['qword'] === null && $sit['qmark'] !== 'yes' && preg_match('/(^|\s)это(\s|$)/ui', $this->rawText)
            && $leftNp !== null && $leftNp['prep'] === null && (!is_string($leftNp['concept'] ?? null) || str_starts_with((string)$leftNp['concept'], 'lex:') || str_starts_with((string)$leftNp['concept'], 'new:') || $leftNp['kind'] === 'unknown')
            && count($sit['nps']) >= 2 ? 'yes' : null;
        // Короткая поправка последней догадки: «Неправда», «Нет, это не так».
        $facts['fix_last'] = preg_match('/^\s*(нет[,.!\s]*)?(это\s+)?(не\s+так|неправда|неверно|ошибаешься|ошибка)[.!\s]*$/ui', $this->rawText) && (string)($this->wmGet($this->curSession, 'last_hyp') ?? '') !== '' ? 'yes' : null;
        // О себе: «чему ты хочешь научиться?», «чего ты не знаешь?» — из своей очереди нового; «что ты будешь делать,
        // если не знаешь ответа?» — свой способ действовать.
        $facts['self_gap'] = null;
        $toMe = in_array(self::SELF, array_column($sit['nps'], 'concept'), true);
        $vl = array_column($sit['verbs'], 'lemma');
        if ($toMe && ($sit['qword'] !== null || $sit['qmark'] === 'yes')) {
            if (in_array('если', array_map(fn($r) => mb_strtolower((string)($r['word'] ?? '')), $sit['readings']), true) && in_array('знать', $vl, true) && $sit['neg'] === 'yes') $facts['self_gap'] = 'strategy';
            elseif (array_intersect($vl, ['научиться', 'учиться', 'узнать', 'изучить', 'понять']) !== [] || (in_array('знать', $vl, true) && $sit['neg'] === 'yes')) $facts['self_gap'] = 'gaps';
        }
        // О прочитанном (D-311r): «что ты прочитала?» — полка книг, «откуда ты это знаешь?» — источники прошлого ответа.
        // Слова-признаки — данные rita_order self.books (слово → books | source).
        $facts['self_books'] = null;
        if ($toMe && ($sit['qword'] !== null || $sit['qmark'] === 'yes')) {
            $words = [...$vl, ...array_map(fn($r) => mb_strtolower((string)($r['word'] ?? '')), $sit['readings'])];
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'self.books' AND version = 1 ORDER BY n") as $r)
                if (in_array($r['key_name'], $words, true)) { $facts['self_books'] = (string)$r['dir']; break; }
        }
        // Выбор из вариантов: «что лучше для резки хлеба: нож или пила?» (цель — действие, варианты — по обе стороны «или»).
        $this->optAsk = $this->optionsAsk($sit);
        $facts['opt_ask'] = $this->optAsk !== null ? 'yes' : null;
        // Процесс: «что будет, если нагреть лёд?» — события вещи, вызванные действием этого семейства.
        $this->procAsk = $this->optAsk === null ? $this->processAsk($sit) : null;
        $facts['proc_ask'] = $this->procAsk !== null ? 'yes' : null;
        // Задача и решение: «у меня сломался стул», «мне холодно», «хочу есть», «что делать?» (после задачи).
        $this->probAsk = $this->optAsk === null && $this->procAsk === null ? $this->problemAsk($sit) : null;
        $facts['prob_ask'] = $this->probAsk !== null ? 'yes' : null;
        // Выученное правило («если скучно, надо почитать книгу») — ответ «запомнила» раньше разговора о настроении.
        $facts['sol_told'] = $this->probAsk !== null && array_key_exists('problem', $this->probAsk) && $this->probAsk['problem'] === null ? 'yes' : null;
        // «Кто работает в суде?» — вопрос о месте сильнее вопроса о системе «суд».
        if (($pw = $this->placeWho($sit)) !== null) { $this->sysAsk = null; $facts['sys_ask'] = null; }
        $this->undAsk = $pw ?? ($this->sysAsk === null ? $this->undergoAsk($sit) : null);
        $facts['und_ask'] = $this->undAsk['kind'] ?? null;
        // «Кто работает в больнице?» — о месте, а не роль действия «работать» («спортсмен работает»).
        if ($facts['und_ask'] === 'dwellers') { $this->askRole = null; $facts['ask_role'] = null; }
        // «Как открыть такой же ресторан?», «как превратить ресторан в суд?» — это о модели, а не о шагах действия.
        if (in_array($facts['sys_ask'], ['transfer', 'repurpose', 'synth', 'bottleneck'], true)) { $this->howAsk = null; $facts['how_ask'] = null; }
        $facts['deep'] = array_filter($sit['nps'], fn($n) => $n['prep'] === 'до') !== [] ? 'yes' : 'no';
        $facts['depth'] = $this->depth->level;
    }

    /**
     * Модули мышления (mind/): размышление, родословная, как делают, разложение до неделимого, параметры, сравнение,
     * трансформ. Бюджеты — глубина размышлений; «подробнее» после родословной или разбора — до конца.
     * @return ?array{0: list<array<string, mixed>>, 1: list<string>} null — у понятия нет родословной (для «откуда»)
     */
    private function mind(string $query, array $f, ?string $topic, ?array $topicNp, string $session, int $turn, array &$state): ?array
    {
        $one = fn(string $kind, array $roles = [], array $values = [], string $status = 'known', array $proof = []) =>
            ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => $proof];
        if ($topic !== null && str_starts_with($topic, 'lex:')) $topic = $this->world->findByName(substr($topic, 4), []) ?? $topic;
        // «Подробнее» или «да» на предложение продолжить — та же тема, что в прошлый раз.
        $more = $f['more'] === 'yes' || ($f['yes'] === 'yes' && in_array($query, ['decompose', 'lineage_more'], true));
        if ($more) {
            // «Подробнее» — та же тема, без бюджета: по всем шагам.
            $topic = $this->wmGet($session, 'mind_topic') ?? $topic;
            $this->depth = new RitaDepth($this->mem, 'max');
        }
        $need = fn() => $topic === null || $this->world->concept($topic) === null;
        switch ($query) {
            case 'measure_compare':
                $words = array_map(fn($r) => mb_strtolower((string)$r['word']), $state['sit']['readings'] ?? []);
                $cmp = (new RitaMeasure($this->mem, $this->word, $this->trace))->compare(explode('|', (string)$f['measure_cmp']), $words);
                if ($cmp === null) return [[$one('not_understood', [], [], 'unknown')], []];
                [$w, $l] = $cmp['win'] === 'b' ? ['b', 'a'] : ['a', 'b'];
                $v = fn(array $m) => RitaMeasure::text((int)$m['num'], (int)$m['den']);
                $proof = ["rita_measure:{$cmp['a']}|{$cmp['ma']['param']}", "rita_measure:{$cmp['b']}|{$cmp['mb']['param']}"];
                // Единица словами по своему числу (E-103): «у стали — 400 мегапаскалей, у алюминия — 90 мегапаскалей».
                $ms = new RitaMeasure($this->mem, $this->word, $this->trace); $u = (string)$cmp['ma']['unit'];
                $vals = ['word' => $cmp['word'], 'title' => (string)$cmp['m' . $w]['title_ru'], 'vw' => $v($cmp['m' . $w]), 'vl' => $v($cmp['m' . $l]),
                    'unit' => $ms->unitSay($u, $v($cmp['m' . $w])), 'unit_w' => $ms->unitSay($u, $v($cmp['m' . $w])), 'unit_l' => $ms->unitSay($u, $v($cmp['m' . $l]))];
                // Оговорка — по роду: у живого значения средние, у материала — справочные по марке и партии.
                $alive = $this->world->isa((string)$cmp['a'], 'obj:living') || $this->world->isa((string)$cmp['b'], 'obj:living');
                $status = RitaWorld::worst(RitaWorld::norm((string)$cmp['ma']['status']), RitaWorld::norm((string)$cmp['mb']['status']));
                $kind = $cmp['win'] === null ? 'measure_equal' : 'measure_compare';
                if ($status === 'given') $kind .= '_given';
                elseif (!in_array($status, ['known', 'derived'], true)) $kind .= '_uncertain';
                $out = [$one($kind, ['win' => $cmp[$w], 'lose' => $cmp[$l]], $vals, $status, $proof)];
                if (in_array($status, ['known', 'derived'], true)) $out[] = $alive ? $one('sys_text', [], ['text' => 'Это средние значения для взрослых особей: у каждого животного они свои.'], 'known') : $one('measure_caveat');
                return [$out, []];

            case 'reflect':
                if ($need()) return [[$this->notKnown($topic, $topicNp)], []];
                $times = (int)($this->wmGet($session, 'count:reflect:' . $topic) ?? 0);
                $this->wmSet($session, 'count:reflect:' . $topic, 'count', $turn, (string)($times + 1));
                $rings = new RitaRings($this->mem, $this->trace, $this->depth->get('nodes', 300));
                $claims = (new RitaReflect($this->mem, $this->world, $rings, $this->trace))->run((string)$topic, $this->told($session, $topic),
                    $this->depth->get('lines', 4), $this->depth->get('ring', 2), $times);
                return [$claims === [] ? [$this->notKnown($topic, $topicNp)] : $claims, []];

            case 'lineage': case 'lineage_more': case 'make':
                if ($need()) return [[$this->notKnown($topic, $topicNp)], []];
                $this->wmSet($session, 'mind_topic', 'focus', $turn, (string)$topic);
                $lin = new RitaLineage($this->mem, $this->world, $this->trace);
                $r = $lin->run((string)$topic, $query === 'make' ? PHP_INT_MAX >> 1 : $this->depth->get('chain', 6));
                if ($r['origin'] === null) return $query === 'lineage' ? null : [[$one('lineage_unknown', ['theme' => $topic], [], 'unknown')], []];
                $shown = $query === 'make' ? array_slice($r['chain'], -min(count($r['chain']), $this->depth->get('make', 5))) : $r['shown'];
                $out = [];
                // Сначала — ближайшая причина, если понятие само участник события появления: «Город появляется, когда
                // возникает земледелие». Потом — путь к истокам, если он длиннее этого шага.
                if ($query === 'lineage' && $r['via'] === null && $this->world->subjOf($r['origin']) === $topic) {
                    $out[] = $this->whenceClaim($r['origin'], $topic);
                    $shown = array_values(array_filter($shown, fn($e) => $e !== $r['origin'] && !in_array($e, $this->world->causes($r['origin']), true)));
                    if (count($shown) < 2) return [$out, []];
                    $out[] = $one('lineage_roots', ['theme' => $topic]);
                }
                // «Путь животных» — во множественном, «путь времени» — в числе события появления рода.
                elseif ($r['via'] !== null && $r['via_kind'] === 'genus') $out[] = $one('lineage_genus', ['theme' => $topic, 'via' => $r['via']],
                    ['count' => [($this->world->event((string)$r['origin'])['num'] ?? 'pl') === 'sg' ? 1 : 2, 1]], 'derived', ["rita_relation:{$topic}|is_a|{$r['via']}"]);
                elseif ($r['via'] !== null) $out[] = $one('lineage_via', ['theme' => $topic, 'via' => $r['via']], [], 'known', ["rita_relation:{$topic}|made_of|{$r['via']}"]);
                elseif ($query !== 'make' && count($shown) > 2) $out[] = $one('lineage_intro', ['theme' => $topic]);
                elseif ($query === 'make') $out[] = $one('make_intro', ['theme' => $topic]);
                $last = count($shown) - 1;
                foreach ($shown as $k => $ev) {
                    // В «корнях» рассказ кончается уже сказанной ближайшей причиной — последнее звено не «и наконец».
                    $roots = in_array('lineage_roots', array_column($out, 'kind'), true);
                    $kind = $k === 0 ? 'lineage_first' : ($k === $last && !$roots ? 'lineage_last' : 'lineage_step');
                    if ($last === 0) $kind = 'lineage_step';
                    $out[] = $one($kind, ['theme' => $topic], ['ev' => ['ev' => $ev, 'theme' => null, 'tense' => 'pres', 'impers' => true]], 'known', ["rita_event:{$ev}"]);
                }
                if ($query === 'lineage' && $r['cut']) $out[] = $one('lineage_more', ['theme' => $topic], ['n' => (string)count($r['chain'])]);
                return [$out, []];

            case 'decompose':
                if ($need()) return [[$this->notKnown($topic, $topicNp)], []];
                $this->wmSet($session, 'mind_topic', 'focus', $turn, (string)$topic);
                $budget = $this->depth->get('decomp', 6);
                if ($f['deep'] === 'yes') $budget = max($budget, (new RitaDepth($this->mem, 'deep'))->get('decomp', 12));
                $r = (new RitaDecompose($this->mem, $this->world, $this->trace))->run((string)$topic, $budget);
                if ($r['steps'] === []) return [[$one('no_relation', ['theme' => $topic], ['rel' => 'has_part'], 'unknown')], []];
                $plural = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'decompose.plural' AND version = 1 ORDER BY n"), 'key_name');
                $out = [];
                // Шаги с одинаковым составом — одним предложением: «железо и углерод — из атомов».
                $groups = [];
                foreach ($r['steps'] as $st) {
                    $key = implode(',', $st['items']);
                    if (isset($groups[$key])) { $groups[$key]['wholes'][] = $st['whole']; continue; }
                    $groups[$key] = $st + ['wholes' => [$st['whole']]];
                }
                foreach ($groups as $st) {
                    $qty = [];
                    foreach ($st['items'] as $i) {
                        // Число частей записано — по нему; не записано, а часть — из множества (частицы, клетки) — множественное.
                        $q = $st['qty'][$i] ?? null;
                        if ($q === null) foreach ($plural as $g) if ($this->world->isa($i, (string)$g)) $q = 2;
                        $qty[$i] = $q ?? 1;
                    }
                    $out[] = $one($st['rel'] === 'made_of_any' ? 'decomp_any' : 'decomp_step', ['theme' => $st['whole'], 'wholes' => $st['wholes'], 'items' => $st['items']], ['qty' => $qty, 'rel' => $st['rel']], 'known',
                        array_map(fn($i) => "rita_relation:{$st['whole']}|{$st['rel']}|{$i}", $st['items']));
                }
                $out[0]['roles']['theme'] = $topic;
                if ($r['cut']) $out[] = $one('decomp_more', ['theme' => $topic]);
                elseif ($r['indivisible'] !== []) $out[] = $one('decomp_end', ['items' => $r['indivisible']], [], 'known');
                elseif ($r['unknown'] !== []) $out[] = $one('decomp_unknown', ['items' => array_slice($r['unknown'], 0, 2)], [], 'unknown');
                return [$out, []];

            case 'live':
                // Живое общение (RitaLive): отклик из памяти Риты; рассказанные факты в разговоре не повторяются.
                $lv = new RitaLive($this->mem, $this->world, $this->word, $this->speak);
                $la = $lv->detect($this->rawText);
                $told = json_decode((string)($this->wmGet($session, 'live_told') ?? '[]'), true) ?: [];
                $ans = $la !== null ? $lv->answer($la, $turn, $told) : null;
                if ($ans === null) return [[$one('not_understood', [], [], 'unknown')], []];
                if (isset($ans['fact'])) $this->wmSet($session, 'live_told', 'live', $turn, json_encode([...$told, $ans['fact']], JSON_UNESCAPED_UNICODE));
                return [[$one('live_say', [], ['text' => $ans['text']], $ans['status'])], []];

            case 'deduce':
                // Рассуждение по условиям реплики (RitaDeduce, D-235p): ответ выведен из сказанного, цепочка посылок — вслед;
                // не вывелось — «из сказанного это не следует», непонятое условие названо вслух.
                $d = $this->deduced;
                if ($d === null) return [[$one('not_understood', [], [], 'unknown')], []];
                // Посылки прошлых реплик сеанса — по адресам тех реплик; свои — по номеру в этой.
                $proof = [...array_map(fn($i) => $d['addrs'][$i] ?? "dialog:{$session}:{$turn}#p" . ($i - $d['ctx']), $d['used']), ...$d['worldProof']];
                (new RitaDeduce($this->mem, $this->word))->remember($session, $turn, $d);
                $known = in_array($d['kind'], ['yes', 'no', 'value'], true);
                $out = [$one('deduce_' . $d['kind'], [], ['answer' => $d['answer'], 'premises' => $d['premises']], $known || $d['kind'] === 'conflict' ? 'derived' : 'unknown', $proof)];
                if ($known && $d['used'] !== [] && !$d['trivial']) $out[] = $one('deduce_how', [], ['premises' => $d['premises'], 'conclusion' => $d['conclusion']], 'derived', $proof);
                if ($d['differs'] !== null) $out[] = $one('deduce_differs', [], ['fact' => $d['differs']], 'derived', $d['worldProof']);
                foreach ($d['unparsed'] as $u) $out[] = $one('deduce_unparsed', [], ['text' => $u], 'unknown');
                return [$out, []];

            case 'math':
                // Арифметика словами, уравнение, текстовая задача (RitaMathMind): ответ и ход решения по шагам; не хватает
                // знания картины мира (сколько лап у курицы) — честно, что именно.
                // Сначала цепочка алгоритмов по рамкам задач (RitaMathAlgo, D-237p: единицы, геометрия, среднее, проценты, движение …),
                // не узнала вид — прежний разбор (арифметика, уравнения, задачи о предметах).
                // Решение понимания (RitaComprehend): намерение, конструкция, выбранный алгоритм, шаги и как понято.
                 $algo = null;
                $mm = $this->solveText($this->rawText);
                 $why = $mm !== null && str_starts_with((string)$mm['solver'], 'algo:') && $this->portCall('solver.algo', ['op' => 'wants_why', 'text' => $this->rawText]);
                if ($mm === null) return [[$one('not_understood', [], [], 'unknown')], []];
                foreach ($mm['tried'] ?? [] as $tr) $this->trace->step('think', 'comprehend.try@1', "{$tr['id']}: " . ($tr['ok'] ? '' : 'не решено: ') . $tr['answer'] . " (чисел {$tr['used']})");
                $this->trace->step('think', 'comprehend.choose@1', (string)$mm['solver']);
                $this->lastSolution = $mm;
                if (!$mm['ok']) return [[$one('math_missing', [], ['text' => $mm['answer']], 'unknown')], []];
                $out = $this->recheck ? [$one('math_recheck', [], [], 'computed')] : [];
                $out[] = $one('math_result', [], ['answer' => $mm['answer']], 'computed');
                if ($mm['steps'] !== []) $out[] = $one('math_how', [], ['steps' => implode('; ', $mm['steps'])], 'computed');
                // Ход рамки — в следе мышления (распознавание, классификация, алгоритм), как у прежней математики.
                 if (str_starts_with((string)$mm['solver'], 'algo:')) $this->portCall('solver.algo', ['op' => 'solve_core', 'text' => (string)($mm['intent']['core'] ?? $this->rawText)]);
                // «Как поняла» — только когда понимание сообщает новое: оболочку, исправления, величины, картину мира,
                // чтение формулы, отвергнутое и сомнения; «все числа учтены» само по себе не говорится.
                $how = array_values(array_filter($mm['understood'] ?? [], fn($u) => !str_starts_with($u, 'объяснено чисел')));
                $how = array_values(array_filter(array_map(fn($u) => str_starts_with($u, 'проверила:') ? (preg_replace('/^проверила: (все числа условия учтены(; )?|другой способ даёт тот же ответ(; )?)+/u', 'проверила: ', $u) ?? $u) : $u, $how),
                    fn($u) => trim($u) !== 'проверила:' && trim($u) !== 'проверила: '));
                if ($how !== []) $out[] = $one('math_understood', [], ['text' => implode('; ', $how)], 'computed');
                if ($why && ($mm['cause'] ?? '') !== '') $out[] = $one('math_why', [], ['cause' => $mm['cause'], 'effect' => $mm['effect']], 'computed');
                return [$out, []];

            case 'calc':
                // «Какое давление, если сила 100 Н, а площадь 2 м²?» — закон, решённый относительно искомого, точными дробями.
                 $c = $this->portCall('math', ['op' => 'calc.solve', 'text' => $this->rawText]);
                if ($c === null) return [[$one('not_understood', [], [], 'unknown')], []];
                if (isset($c['unit_issue'])) return [[$one($c['unit_issue']['kind'] === 'unknown' ? 'calc_unit_unknown' : 'calc_unit_incompatible', [], ['unit' => $c['unit_issue']['unit']], 'unknown')], []];
                if ($c['law'] === null) return [[$one('not_understood', [], [], 'unknown')], []];
                $note = (string)$c['law']['note_ru'];
                if (!$c['ok']) {
                    $miss = array_values(array_filter($c['missing'], fn($m) => str_starts_with($m, 'obj:')));
                    if ($miss === []) return [[$one('calc_cannot', ['theme' => $c['target']], ['note' => $note, 'name' => (string)$c['law']['name_ru']], 'unknown')], []];
                    return [[$one('calc_missing', ['theme' => $c['target'], 'items' => $miss], ['note' => $note], 'known', ["rita_law:{$c['law']['id']}"])], []];
                }
                // Точное значение — дробью; если десятичная запись бесконечна, рядом — приближённое (только для чтения).
                $exact = RitaArith::text($c['value']);
                $approx = str_contains($exact, '/') ? str_replace('.', ',', rtrim(rtrim(number_format($c['value'][0] / $c['value'][1], 2, '.', ''), '0'), '.')) : '';
                $calcKind = fn(string $base, string $status): string => $base . ($status === 'given' ? '_given' : (in_array($status, ['hypothesis', 'unknown'], true) ? '_uncertain' : ''));
                $out = [$one($calcKind('calc_result', $c['status']), ['theme' => $c['target']], ['value' => $exact, 'unit' => $c['unit'], 'approx' => $approx], $c['status'], $c['proof'])];
                // Каждый шаг вывода — закон и действие: «Сила равна…: 2 кг × 9,80665 м/с² = 19,6133 Н».
                foreach ($c['steps'] as $st) $out[] = $one($calcKind('calc_how', $st['status']), ['theme' => $st['concept']], ['note' => (string)$st['law']['note_ru'], 'steps' => $st['text'],
                    'name' => (string)$st['law']['name_ru']], $st['status'], $st['proof']);
                foreach ($c['consts'] ?? [] as $k) {
                    $param = (string)$this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'calc.const' AND version = 1 AND key_name = ?", [$k]);
                    $m = $this->mem->row('SELECT * FROM rita_measure WHERE concept = ? AND param = ?', [$k, $param]);
                    if ($m !== null) {
                        $status = RitaWorld::norm((string)$m['status']);
                        $out[] = $one($calcKind('calc_const', $status), [], ['title' => (string)$m['title_ru'], 'value' => RitaArith::text([(int)$m['num'], (int)$m['den']]), 'unit' => (string)$m['unit']],
                            $status, ["rita_measure:{$k}|{$param}"]);
                    }
                }
                if ($c['assumed'] !== []) $out[] = $one('calc_assumed', ['items' => $c['assumed']], [], 'assumed');
                return [$out, []];

            case 'law':
                // «От чего зависит давление?» — закон, где величина выражается через другие; «Как связаны сила и масса?» —
                // закон, в котором есть обе.
                $pair = $f['law_pair'] !== null ? explode('|', (string)$f['law_pair']) : null;
                $t = (string)$f['law_topic'];
                $law = null;
                if ($pair !== null) $law = $this->mem->row('SELECT l.* FROM rita_law l WHERE EXISTS (SELECT 1 FROM rita_law_term a WHERE a.law = l.id AND a.concept = ?) AND EXISTS (SELECT 1 FROM rita_law_term b WHERE b.law = l.id AND b.concept = ?) ORDER BY CASE WHEN l.source LIKE \'world:quantities%\' THEN 0 ELSE 1 END, l.id', $pair);
                // Законы без справочных констант — раньше: «как связаны сила и масса» — второй закон Ньютона, а не сила тяжести.
                $noConst = "NOT EXISTS (SELECT 1 FROM rita_law_term k JOIN rita_order o ON o.key_name = k.concept AND o.tbl = 'calc.const' WHERE k.law = l.id)";
                if ($pair !== null && $law !== null && !$this->mem->value("SELECT 1 FROM rita_law l WHERE l.id = ? AND {$noConst}", [$law['id']])) {
                    $law = $this->mem->row("SELECT l.* FROM rita_law l WHERE EXISTS (SELECT 1 FROM rita_law_term a WHERE a.law = l.id AND a.concept = ?) AND EXISTS (SELECT 1 FROM rita_law_term b WHERE b.law = l.id AND b.concept = ?) AND {$noConst} ORDER BY CASE WHEN l.source LIKE 'world:quantities%' THEN 0 ELSE 1 END, l.id", $pair) ?? $law;
                }
                // Законы основ — раньше узких: давление — это сила на площадь, а не закон Паскаля (L-144).
                $law ??= $this->mem->row("SELECT l.* FROM rita_law l JOIN rita_law_term t ON t.law = l.id WHERE t.concept = ? AND {$noConst} ORDER BY CASE WHEN l.source LIKE 'world:quantities%' THEN 0 ELSE 1 END, t.n, l.id", [$t])
                    ?? $this->mem->row("SELECT l.* FROM rita_law l JOIN rita_law_term t ON t.law = l.id WHERE t.concept = ? ORDER BY CASE WHEN l.source LIKE 'world:quantities%' THEN 0 ELSE 1 END, t.n, l.id", [$t]);
                if ($law === null) return [[$one('law_unknown', ['theme' => $t], [], 'unknown')], []];
                $lead = (string)$this->mem->value('SELECT concept FROM rita_law_term WHERE law = ? AND n = 1', [$law['id']]);
                $others = array_column($this->mem->rows('SELECT concept FROM rita_law_term WHERE law = ? AND n > 1 ORDER BY n', [$law['id']]), 'concept');
                return [[$one('law_depends', ['theme' => $lead, 'items' => $others], ['note' => (string)$law['note_ru'], 'name' => (string)$law['name_ru']], 'known', ["rita_law:{$law['id']}"])], []];

            case 'mechanism':
                // «Как работает велосипед?» — цепь передачи действия от элемента к элементу.
                $t = (string)$f['mech_topic'];
                $chain = (new RitaMechanism($this->mem, $this->world, $this->trace))->run($t);
                $out = [$one('mech_intro', ['theme' => $t])];
                $last = count($chain) - 1;
                foreach ($chain as $k => $ev) $out[] = $one($k === 0 ? 'lineage_first' : ($k === $last ? 'lineage_last' : 'lineage_step'), ['theme' => $t],
                    ['ev' => ['ev' => $ev, 'theme' => null, 'tense' => 'pres']], 'known', ["rita_event:{$ev}"]);
                return [$out, []];

            case 'remove':
                // «Что будет, если у стула убрать спинку?» — по сущности: держится ли она на части, чем станет остаток.
                [$w, $p] = explode('|', (string)$f['remove_pair']);
                $r = (new RitaRemove($this->world, $this->trace, new RitaMechanism($this->mem, $this->world, $this->trace)))->run($w, $p);
                if (!$r['part_of']) return [[$one('remove_notpart', ['whole' => $w, 'part' => $p], [], 'unknown')], []];
                if ($r['broken'] && $r['to'] !== null) return [[$one('remove_to', ['whole' => $w, 'to' => $r['to'], 'theme' => $w], ['note' => (string)$r['to_note']], 'derived')], []];
                if ($r['broken']) {
                    $out = [$one('remove_broken', ['whole' => $w, 'theme' => $w], ['note' => (string)$r['broken_note']], 'derived')];
                    if ($r['remain'] !== []) $out[] = $one('remove_remain', ['items' => $r['remain']], [], 'derived');
                    return [$out, []];
                }
                $out = [$one('remove_kept', ['whole' => $w, 'theme' => $w], [], 'derived')];
                // Число — по данным целого: «без колёс» (их 4), «без двигателя» (он один).
                $q = 1;
                foreach ($this->world->relations($w, 'has_part', true) as $hp) if ($hp['obj'] === $p) $q = $hp['qty'] ?? 1;
                if ($r['breaks'] !== null) {
                    $out[] = $one('remove_breaks', ['part' => $p], ['ev' => ['ev' => $r['breaks'], 'theme' => null, 'tense' => 'pres', 'neg' => true],
                        'note' => (string)$r['part_note'], 'count' => [$q > 1 ? 2 : 1, 1]], 'derived', ["rita_event:{$r['breaks']}"]);
                    return [$out, []];
                }
                if ($r['lost'] !== []) $out[] = $one('remove_lost', ['part' => $p, 'items' => $r['lost']], ['count' => [$q > 1 ? 2 : 1, 1]], 'derived');
                return [$out, []];

            case 'weakness':
                // «Где слабое место стола?» — слабые места с причиной и средствами; материал сильнее — по параметрам.
                $t = (string)$f['weak_topic'];
                $ws = (new RitaWeakness($this->mem, $this->world, $this->trace))->run($t);
                if ($ws === []) return [[$one('weak_none', ['theme' => $t], [], 'unknown')], []];
                $detail = max(1, intdiv($this->depth->get('lines', 4) + 1, 2));
                // Повторный вопрос — следующие слабые места: уже рассказанные (told: weak:<где>) уходят в конец.
                $told = $this->told($session, $t);
                $fresh = array_values(array_filter($ws, fn($w) => !in_array('weak:' . $w['where'], $told, true)));
                if ($fresh === []) return [[$one('weak_recall', ['theme' => $t, 'items' => array_values(array_unique(array_column($ws, 'where')))],
                    ['qty' => array_column($this->world->relations($t, 'has_part'), 'qty', 'obj')], 'known')], []];
                $ws = array_merge($fresh, array_values(array_filter($ws, fn($w) => in_array('weak:' . $w['where'], $told, true))));
                $out = [];
                foreach (array_slice($ws, 0, $detail) as $k => $w) {
                    $qty = null;
                    foreach ($this->world->relations($w['owner'], 'has_part') as $r) if ($r['obj'] === $w['part']) $qty = $r['qty'];
                    $kind = $w['genus'] && $w['part'] === '' ? 'weak_genus' : ($k === 0 ? 'weak_main' : 'weak_also');
                    $out[] = $one($kind, ['theme' => $t, 'where' => $w['where'], 'failure' => $w['failure']],
                        ['note' => $w['note'], 'count' => [($qty ?? 1) > 1 ? 2 : 1, 1], 'line' => 'weak:' . $w['where']], 'known', [$w['addr']]);
                    if ($w['cause'] !== '' && $this->world->event($w['cause']) !== null) $out[] = $one('weak_cause', ['theme' => $t], ['cause' => ['ev' => $w['cause'], 'theme' => null, 'tense' => 'pres', 'impers' => true]], 'known', ["rita_event:{$w['cause']}"]);
                    $notes = array_column(array_filter($w['remedies'], fn($r) => !($r['kind'] === 'material' && $w['alt'] !== null)), 'note_ru');
                    if ($notes !== []) $out[] = $one('weak_remedy', ['theme' => $t], ['note' => implode('; ', array_slice($notes, 0, 2))], 'known',
                        array_map(fn($r) => "rita_remedy:{$r['failure']}#{$r['n']}", array_slice($w['remedies'], 0, 2)));
                    if ($w['alt'] !== null) {
                        $a = $w['alt'];
                        $out[] = $one('weak_alt', ['alt' => $a['alt'], 'mat' => $a['mat']], ['title' => $a['title'], 'unit' => $a['unit'],
                            'va' => RitaMeasure::text($a['v_alt'][0], $a['v_alt'][1]), 'vm' => RitaMeasure::text($a['v_mat'][0], $a['v_mat'][1])], 'derived',
                            ["rita_measure:{$a['alt']}", "rita_measure:{$a['mat']}"]);
                    }
                }
                $rest = array_values(array_unique(array_column(array_slice($ws, $detail), 'where')));
                if ($rest !== []) $out[] = $one('weak_list', ['theme' => $t, 'items' => $rest], [], 'known');
                return [$out, []];

            case 'transform_goal':
                // «Придумай стол, где хранить вещи» — донора называет не человек, а цель: понятия, которые служат ей
                // (used_for), упорядочены по близости к основе в кольцах; ближайший становится донором.
                [$b, $goal] = explode('|', (string)$f['goal_pair']);
                $rings = (new RitaRings($this->mem, $this->trace, $this->depth->get('nodes', 300)))->around([$b], max(3, $this->depth->get('ring', 2)));
                $cands = [];
                foreach ($this->mem->rows("SELECT subj, n FROM rita_relation WHERE rel = 'used_for' AND obj = ? ORDER BY n, subj", [$goal]) as $k => $row) {
                    $c = (string)$row['subj'];
                    if ($c === $b || $this->world->concept($c) === null || $this->world->isa($b, $c)) continue;
                    // Донор — из той же ветви мира, что и основа: к столу — вещь, а не деятельность («электрификация»).
                    $root = fn(string $x) => ($g = $this->world->genera($x)) === [] ? $x : end($g);
                    if ($root($c) !== $root($b)) continue;
                    // Общая область с основой — первой: к столу — мебельная полка, а не гидравлический аккумулятор, который
                    // кольца находят через общее «работать» (П-163: обход колец ограничен узлами, а у дерева и работы тысячи соседей).
                    $dom = fn(string $x) => array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$x]), 'domain');
                    // Кольцо, до которого обход не дошёл, — по общему соседу (из чего сделано, для чего служит): полка и стол — из дерева.
                    $near = fn(string $x) => array_map(fn($r) => $r['rel'] . '|' . $r['obj'], $this->mem->rows("SELECT rel, obj FROM rita_relation WHERE subj = ? AND rel IN ('made_of', 'used_for', 'part_of')", [$x]));
                    $shared = count(array_intersect($near($b), $near($c)));
                    $cands[$c] = [-count(array_intersect($dom($b), $dom($c))), $rings[$c]['ring'] ?? ($shared > 0 ? 2 : 9), -$shared, $k];
                }
                // Деталь вне своей системы не работает: если кандидат — часть другого кандидата (нить накала — часть лампы),
                // донором становится целое.
                foreach (array_keys($cands) as $c) foreach (array_keys($cands) as $o) {
                    if ($c !== $o && in_array($c, array_column($this->world->relations($o, 'has_part'), 'obj'), true)) { unset($cands[$c]); break; }
                }
                if ($cands === []) return [[$one('transform_no_donor', ['base' => $b, 'goal' => [$goal]], [], 'unknown')], []];
                asort($cands);
                $order = array_keys($cands);
                $d = $order[0];
                $this->trace->step('mind', 'mind.transform_goal@1', "цель {$goal}: доноры " . implode(', ', $order) . " → {$d}");
                $why = '';
                foreach ($this->world->essence($d) as $e) if ($e['kind'] === 'essential') { $why = (string)$e['note_ru']; break; }
                $pre = [$one('transform_goal', ['donor' => $d, 'goal' => [$goal]], ['note' => $why], 'derived', ["rita_relation:{$d}|used_for|{$goal}"])];
                $alts = array_slice($order, 1, 2);
                $f['transform_with'] = 'yes';
                // нет break: дальше — тот же трансформ
            case 'transform':
                if ($query === 'transform') [$b, $d] = explode('|', (string)$f['transform_pair']);
                $r = (new RitaTransform($this->world, $this->trace))->run($b, $d);
                if (!$r['ok']) return [[$one('transform_' . $r['reason'], ['base' => $b, 'donor' => $d], [], 'known')], []];
                // «Стол с полкой» — имя по словам собеседника; «соедини стул и стремянку» — сочетание двух сущностей.
                if ($f['transform_with'] === 'yes') $r['both'] = false;
                $name = $r['both'] ? $this->world->concept($b)['head'] . '-' . $this->world->concept($d)['head'] : null;
                $out = [$r['both'] ? $one('transform_both', ['theme' => $b, 'base' => $b, 'donor' => $d], ['name' => (string)$name], 'hypothesis')
                    : $one('transform_with', ['theme' => $b, 'base' => $b, 'donor' => $d], [], 'hypothesis')];
                if ($r['kept'] !== null) $out[] = $one('transform_kept', ['base' => $b], ['note' => $r['kept']], 'derived');
                if ($r['self_part'] && !$r['both']) $out[] = $one('transform_selfpart', ['base' => $b, 'donor' => $d], [], 'hypothesis');
                elseif ($r['parts'] !== []) $out[] = $one('transform_parts', ['donor' => $d, 'items' => $r['parts']], [], 'hypothesis');
                if ($r['uses'] !== []) $out[] = $one('transform_uses', ['items' => $r['uses']], [], 'hypothesis');
                if (!empty($alts)) $out[] = $one('transform_alt', ['items' => $alts], [], 'derived');
                $out[] = $one('transform_hyp');
                if (!empty($pre)) $out = array_merge($pre, $out);
                // Новое понятие — гипотеза в рабочей памяти: его можно проверить и только потом нести в долговременную.
                $n = (int)($this->wmGet($session, 'count:idea') ?? 0) + 1;
                $this->wmSet($session, 'count:idea', 'count', $turn, (string)$n);
                $this->wmSet($session, 'idea:' . $n, 'idea', $turn, json_encode(['base' => $b, 'donor' => $d, 'name' => $name, 'parts' => $r['parts'],
                    'uses' => $r['uses'], 'both' => $r['both'], 'status' => 'hypothesis'], JSON_UNESCAPED_UNICODE));
                return [$out, ["rita_wm:{$session}|idea:{$n}"]];
        }
        return [[$one('not_understood', [], [], 'unknown')], []];
    }
}
