<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Системы: из чего состоит, что нужно для цели, что будет без элемента.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkSystems
{
    private function systemAsk(array $sit): ?array
    {
        $sys = new RitaSystem($this->mem, $this->world, new RitaTrace());
        $words = array_merge(array_filter(array_column($sit['readings'], 'lemma')), array_map(fn($r) => mb_strtolower((string)$r['word']), $sit['readings']));
        $has = function (string $kind) use ($words): bool {
            $keys = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = ? AND version = 1", ['sys.ask.' . $kind]), 'key_name');
            return array_intersect($keys, $words) !== [];
        };
        $topics = [];
        // Группы и вложенные в них признаки-места («похож на город» — «на город» внутри группы).
        $all = [];
        foreach ($sit['nps'] as $n) { $all[] = $n; foreach ($n['attrs'] ?? [] as $a) $all[] = $a; }
        // «Операционная система», «нервная система», «солнечная система» — имя вещи, а не вопрос о системе;
        // «что такое X в Y» — определение.
        foreach ($all as $n) if (($n['head'] ?? '') === 'система' && ($n['mods'] ?? []) !== []) return null;
        if (preg_match('/(^|\s)что\s+так(ое|ой|ая)(\s|$)/u', mb_strtolower($this->rawText))) return null;
        foreach ($all as $n) {
            if (($n['head'] ?? '') === 'система') continue;   // «в какую систему входит» — слово вопроса, не тема
            $c = is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept'] : null;
            // Слово без значения, но с понятием картины мира («на город»).
            if ($c === null && is_string($n['head'] ?? null) && $n['kind'] === 'word') $c = $this->world->findByName((string)$n['head'], []) ?? $this->world->anyByHead((string)$n['head']);
            if ($c === null || $c === 'obj:system') continue;
            if (($m = $sys->modelOf($c)) !== null && !in_array($c, array_column($topics, 1), true)) $topics[] = [$m[0], $c, (string)$n['head']];
        }
        // Имя учреждения в тексте («Макдональдс») — модель по имени.
        if (($m = $sys->modelOf(null, $this->rawText)) !== null && !in_array($m[0], array_column($topics, 0), true)) {
            $alias = (string)$this->mem->value("SELECT genus FROM rita_org_applies WHERE model = ? AND genus LIKE 'name:%'", [$m[0]]);
            array_unshift($topics, [$m[0], null, mb_strtoupper(mb_substr(substr($alias, 5), 0, 1)) . mb_substr(substr($alias, 5), 1)]);
        }
        // Роль модели по слову («кому подчиняется кассир?») — тема — модель этой роли.
        $lem = array_values(array_unique(array_merge(array_filter(array_column($sit['readings'], 'lemma')), array_map(fn($r) => mb_strtolower((string)$r['word']), $sit['readings']))));
        // Сначала — модель темы, затем последняя выученная в разговоре, затем любая.
        $roleHit = $sys->roleByWord($lem, $topics[0][0] ?? $this->wmGet($this->curSession, 'org_last'));
        // Рост числа: «что будет, если волков станет больше / волки размножатся?» — обратное рассуждение по пищевым связям.
        $surge = ($sit['qword'] !== null || $sit['qmark'] === 'yes') && $has('surge');
        $loss = ($sit['qword'] !== null || $sit['qmark'] === 'yes') && ($has('loss') || $surge || ($sit['neg'] === 'yes' && in_array('быть', $words, true)));
        $roleWhy = $sit['qword'] === 'q:what_for' && $roleHit !== null;
        $flowQ = $roleHit !== null && ($has('add') || (($has('after') || $has('before')) && ($sit['qword'] === 'q:who' || in_array($sit['verb'] ?? '', ['работать', 'идти', 'следовать', 'стоять'], true))) || ($sit['qword'] === 'q:why' && is_string($sit['verb'] ?? null)
            && array_filter($this->mem->rows('SELECT action_ru FROM rita_org_step WHERE model = ? AND role = ?', [$roleHit[0], $roleHit[1]]),
                fn($st) => array_filter($this->word->analyze(explode(' ', (string)$st['action_ru'])[0]), fn($a) => $a['lemma'] === $sit['verb']) !== []) !== []));
        if ($topics === [] && $roleHit !== null && ($has('boss') || $has('bottleneck') || $loss || $roleWhy || $flowQ)) $topics[] = [$roleHit[0], null, ''];
        if ($topics === []) return null;
        // «Что будет без пекаря?» — тема «пекарь» (человек — организм) — это сама роль: модель роли, а не организма.
        if (($loss || $roleWhy || $flowQ) && $roleHit !== null && $roleHit[0] !== $topics[0][0]) {
            $rw = explode(' ', (string)$this->mem->value('SELECT title_ru FROM rita_org_role WHERE model = ? AND role = ?', [$roleHit[0], $roleHit[1]]))[0];
            $rest = array_values(array_filter($topics, fn($t) => !($t[1] !== null && (string)($this->world->concept((string)$t[1])['head'] ?? '') === $rw)));
            if ($rest === [] || $rest[0][0] === $roleHit[0]) $topics = array_merge([[$roleHit[0], null, '']], $rest);
        }
        // Потеря: «что будет, если не будет печника / кассир заболеет / в лесу исчезнут грибы?» — роль модели темы: по
        // слову роли или по части, которая её заполняет (грибы — разрушители в экосистеме).
        $target = null;
        if ($loss || $roleWhy) {
            if ($roleHit !== null && $roleHit[0] === $topics[0][0]) $target = [$roleHit[1], null];
            else foreach ($all as $n) {
                $c = is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept'] : (is_string($n['head'] ?? null) ? ($this->world->findByName((string)$n['head'], []) ?? $this->world->anyByHead((string)$n['head'])) : null);
                if ($c === null || $c === $topics[0][1]) continue;
                foreach ($this->mem->rows('SELECT part, role FROM rita_org_part WHERE model = ?', [(string)$topics[0][0]]) as $pr) if ($c === $pr['part'] || $this->world->isa($c, (string)$pr['part'])) {
                    $pl = array_filter($sit['readings'], fn($r) => ($r['lemma'] ?? null) === ($n['head'] ?? '') && array_filter((array)$r['gram'], fn($g) => str_ends_with((string)$g, '_pl')) !== []) !== [];
                    $target = [(string)$pr['role'], [$c, $pl ? 'pl' : 'sg']];
                    break 2;
                }
            }
        }
        $two = count($topics) >= 2;
        $asked = $sit['qword'] !== null || $sit['qmark'] === 'yes';
        // Место для синтеза: «в Казани» (имя — город), «в городе», «в деревне».
        $place = null;
        foreach ($all as $n) {
            if (!in_array($n['prep'] ?? null, ['в', 'на'], true)) continue;
            if ($n['kind'] === 'name') { $place = ['obj:city', (string)$n['head']]; break; }
            $pc = is_string($n['concept'] ?? null) && $this->world->concept((string)$n['concept']) !== null ? (string)$n['concept'] : $this->world->findByName((string)$n['head'], []);
            if ($pc !== null && ($this->world->isa($pc, 'obj:settlement') || $this->world->isa($pc, 'obj:country'))) { $place = [$pc, '']; break; }
        }
        // Поток: «почему пекарь замешивает тесто?» — шаг роли и что он даёт дальше; «кто работает после пекаря?»;
        // «сколько ролей в пекарне?».
        // «Почему» о шаге — только если глагол вопроса — глагол шага роли («замешивает»), а не «почему память улучшается».
        $stepWhy = $sit['qword'] === 'q:why' && $roleHit !== null && $roleHit[0] === $topics[0][0] && is_string($sit['verb'] ?? null)
            && array_filter($this->mem->rows('SELECT action_ru FROM rita_org_step WHERE model = ? AND role = ?', [$roleHit[0], $roleHit[1]]),
                fn($st) => array_filter($this->word->analyze(explode(' ', (string)$st['action_ru'])[0]), fn($a) => $a['lemma'] === $sit['verb']) !== []) !== [];
        // Сосед в потоке — «кто работает после пекаря?», «что идёт после…»; «почему после сна…» — не о потоке.
        $nextRole = ($has('after') || $has('before')) && $roleHit !== null && $roleHit[0] === $topics[0][0]
            && ($sit['qword'] === 'q:who' || in_array($sit['verb'] ?? '', ['работать', 'идти', 'следовать', 'стоять'], true));
        // Число ролей — только у учреждения: у него записаны роли людей. «Сколько ног у человека?» — не о ролях,
        // хотя слово «человек» есть (L-309m).
        $countRoles = $has('count') && $this->mem->value("SELECT 1 FROM rita_org_role WHERE model = ? AND performer = 'obj:human' LIMIT 1", [(string)$topics[0][0]]) !== null
            && (in_array('роль', $words, true) || in_array('работник', $words, true) || in_array('человек', $words, true));
        // «Сколько бургеров сделает Макдональдс за 2 часа?» — пропускная способность по узкому месту.
        $span = null;
        foreach (['час' => 3600, 'минута' => 60, 'день' => 86400] as $u => $sec) if (in_array($u, $words, true)) { $nv = $sit['nums'][0] ?? 1; $n = (int)(is_array($nv) ? intdiv((int)$nv[0], max(1, (int)($nv[1] ?? 1))) : $nv); $span = [$n > 0 ? $n : 1, $u, $sec]; break; }
        $throughput = $has('count') && $span !== null && !$countRoles && $sys->timing((string)$topics[0][0]) !== null;
        // «Что будет, если поставить второго кассира?» — пересчёт узкого места при удвоении роли.
        $addRole = $has('add') && $roleHit !== null && $roleHit[0] === $topics[0][0] && $sys->timing((string)$topics[0][0]) !== null;
        // «Кто важнее в пекарне?», «какая роль главная в Макдональдсе?» — значимость ролей учреждения.
        $importance = $has('importance') && ($sit['qword'] !== null || $sit['qmark'] === 'yes') && $this->mem->value('SELECT 1 FROM rita_org_part WHERE model = ? LIMIT 1', [(string)$topics[0][0]]) === null;
        $kind = match (true) {
            $stepWhy => 'step_why',
            $nextRole => $has('after') ? 'next_role' : 'prev_role',
            $addRole => 'add_role',
            $throughput => 'throughput',
            $countRoles => 'count_roles',
            $importance => 'importance',
            $target !== null && $roleWhy => 'role_why',
            $target !== null => 'loss',
            // «Такой же … в другой стране» — перенос модели; синтез — когда место названо («в Казани», «в городе»).
            $asked && $has('synth') && $place !== null && !($place[1] === '' && preg_match('/(^|\s)друг(ой|ая|ую|ом|ое)\s/u', mb_strtolower($this->rawText))) => 'synth',
            $asked && $has('boss') && $roleHit !== null => 'boss',
            $asked && $has('bottleneck') => 'bottleneck',
            $two && $has('repurpose') => 'repurpose',
            ($has('transfer') || preg_match('/(^|\s)так(ой|ая|ое|ую|ие|ого|их)\s+же(\s|$)/u', mb_strtolower($this->rawText))) && ($sit['qword'] !== null || $sit['qmark'] === 'yes') => 'transfer',
            // Сходство по функциям — у систем разных моделей (организм и город) или когда спросили «как системы».
            $two && $has('analogy') && ($topics[0][0] !== $topics[1][0] || in_array('система', $words, true)) => 'analogy',
            // Отличие систем — у двух учреждений или когда сказано «система»; «разница между столом и кошкой» — сравнение вещей.
            $two && $has('differ') && $topics[0][0] !== $topics[1][0] && (in_array('система', $words, true)
                || ($this->mem->value('SELECT 1 FROM rita_org_part WHERE model = ? LIMIT 1', [(string)$topics[0][0]]) === null && $this->mem->value('SELECT 1 FROM rita_org_part WHERE model = ? LIMIT 1', [(string)$topics[1][0]]) === null)) => 'differ',
            $has('control') => 'control',
            $has('complete') => 'complete',
            // «В какую систему входит колесо?», «во что входит колесо?» — а «какие органы входят в организм» — о составе.
            $has('super') && (in_array('система', $words, true) || in_array('надсистема', $words, true) || str_contains(mb_strtolower($this->rawText), 'во что входит')) => 'super',
            $has('view') && ($sit['qword'] !== null || $sit['qmark'] === 'yes' || in_array('рассмотреть', $words, true) || in_array('система', $words, true)) => 'view',
            default => null,
        };
        // «Как работает» — общий взгляд только у учреждений (у машин — механизм, mind/RitaMechanism).
        if ($kind === 'view' && !$has('system_strict') && in_array('работать', $words, true) && !in_array('система', $words, true) && $topics[0][1] !== null
            && (int)$this->mem->value('SELECT COUNT(*) FROM rita_org_part WHERE model = ?', [$topics[0][0]]) > 0) $kind = null;
        // «Сеть Макдональдс» — система уровнем выше ресторана: модель-объединение без своего рода места.
        if ($has('network') && $topics !== []) foreach ($sys->outer((string)$topics[0][0]) as $o) if (!$o[2]) {
            $low0 = $topics[0];
            $topics[0] = [$o[0], null, $topics[0][2] !== '' ? 'сеть ' . $topics[0][2] : ''];
            // «Что сеть даёт ресторану?» — обе системы: сеть и ресторан в ней.
            if ($asked && $has('link')) { $topics[1] = $low0; $kind = 'link'; }
            if ($asked) $kind ??= 'view';
            break;
        }
        if ($kind === 'link' || ($asked && $has('link') && count($topics) >= 2 && ($sys->contains((string)$topics[0][0], (string)$topics[1][0]) || $sys->contains((string)$topics[1][0], (string)$topics[0][0])))) {
            // Кто получает — группа в дательном («ресторану», «сети», «городу»): получает нижняя — вниз, верхняя — вверх.
            [$up, $dn] = $sys->contains((string)$topics[0][0], (string)$topics[1][0]) ? [$topics[0], $topics[1]] : [$topics[1], $topics[0]];
            $dir = 'both';
            foreach ($all as $n) {
                if (!in_array('dat', (array)$n['cases'], true) || ($n['prep'] ?? null) !== null) continue;
                if (($n['head'] ?? '') === 'сеть') { $dir = 'up'; break; }
                $nc = is_string($n['concept'] ?? null) ? (string)$n['concept'] : $this->world->findByName((string)$n['head'], []);
                $nm = $nc !== null ? $sys->modelOf($nc) : null;
                if ($nm !== null && $nm[0] === $dn[0]) { $dir = 'down'; break; }
                if ($nm !== null && $nm[0] === $up[0]) { $dir = 'up'; break; }
            }
            return ['kind' => 'link', 'topics' => [$up, $dn], 'dir' => $dir, 'role' => null, 'place' => null];
        }
        // Место — не тема системы: «Макдональдс в Казани» — модель ресторана, город — основа.
        if ($kind === 'synth') $topics = array_values(array_filter($topics, fn($t) => $t[1] === null || !($this->world->isa((string)$t[1], 'obj:settlement') || $this->world->isa((string)$t[1], 'obj:country'))));
        if ($kind === 'synth' && $topics === []) $kind = null;
        // Что считают — существительное после «сколько» в форме вопроса («бургеров»).
        $what = null;
        foreach ($sit['readings'] as $i => $r) if (mb_strtolower((string)($r['word'] ?? '')) === 'сколько' && isset($sit['readings'][$i + 1]) && ($sit['readings'][$i + 1]['pos'] ?? '') === 'NOUN') { $what = (string)$sit['readings'][$i + 1]['word']; break; }
        return $kind === null ? null : ['kind' => $kind, 'topics' => $topics, 'role' => $roleHit, 'place' => $place, 'target' => $target, 'surge' => $surge, 'span' => $span, 'what' => $what];
    }

    /** Имя темы системы: понятие — словом картины мира, иначе имя модели («ресторан быстрого питания»). */
    private function sysName(array $t, string $case = 'nom'): string
    {
        if ($t[1] !== null) return $this->speak->phrase((string)$t[1], $case);
        return ($t[2] ?? '') !== '' ? (string)$t[2] : (string)(new RitaSystem($this->mem, $this->world, new RitaTrace()))->model((string)$t[0])['title_ru'];
    }

    /** Ответ о системе по виду вопроса. */
    private function systemAnswer(array $q): array
    {
        $one = fn(string $kind, array $roles = [], array $values = [], string $status = 'derived', array $proof = []) =>
            ['kind' => $kind, 'roles' => $roles, 'values' => $values, 'status' => $status, 'proof' => $proof];
        $sys = new RitaSystem($this->mem, $this->world, $this->trace);
        [$model, $concept] = $q['topics'][0];
        $name = $this->sysName($q['topics'][0]);
        $v = $sys->view($model, $concept);
        $proof = ["rita_org_model:{$model}"];
        $filled = array_filter($v['roles'], fn($r) => $r['items'] !== []);
        switch ($q['kind']) {
            case 'link':
                // Связи уровней: что выше даёт нижней и что получает назад.
                [$up, $dn] = $q['topics'];
                $upT = (string)$sys->model((string)$up[0])['title_ru']; $dnT = (string)$sys->model((string)$dn[0])['title_ru'];
                $out = [];
                foreach (($q['dir'] === 'both' ? ['down', 'up'] : [$q['dir']]) as $d) {
                    $l = $sys->links((string)$up[0], (string)$dn[0], $d);
                    if ($l === []) continue;
                    $out[] = $one('sys_link', [], $d === 'down' ? ['giver' => $upT, 'receiver' => $this->titleIn($dnT, 'dat'), 'list' => self::andList($l)]
                        : ['giver' => $dnT, 'receiver' => $this->titleIn($upT, 'dat'), 'list' => self::andList($l)], 'known', ["rita_org_link:{$up[0]}|{$dn[0]}|{$d}"]);
                }
                return $out !== [] ? $out : [$one('sys_inner', [], ['list' => $dnT], 'known', $proof)];
            case 'add_role':
                // Удвоить роль: её время на проход — пополам; новое узкое место и поток в час.
                $role = (string)$q['role'][1];
                $rows = $this->mem->rows('SELECT s.role, t.seconds FROM rita_org_step s JOIN rita_org_time t ON t.model = s.model AND t.n = s.n WHERE s.model = ?', [$model]);
                $title = array_column($this->mem->rows('SELECT role, title_ru FROM rita_org_role WHERE model = ?', [$model]), 'title_ru', 'role');
                $by = [];
                foreach ($rows as $r) $by[$r['role']] = ($by[$r['role']] ?? 0) + (int)$r['seconds'];
                if (!isset($by[$role])) return [$one('sys_text', [], ['text' => 'У роли «' . ($title[$role] ?? $role) . '» нет шагов со временем — поток от второго человека не ускорится.'], 'known')];
                $before = max($by); $hotBefore = array_search($before, $by, true);
                $by2 = $by; $by2[$role] = (int)ceil($by[$role] / 2);
                $after = max($by2); $hotAfter = array_search($after, $by2, true);
                $sec = fn(int $x) => $x >= 120 ? intdiv($x, 60) . ' мин' : $x . ' с';
                $t = [];
                $t[] = 'Двое на роли «' . ($title[$role] ?? $role) . '» — по ' . $sec($by2[$role]) . ' на проход вместо ' . $sec($by[$role]) . '.';
                if ($hotBefore !== $role) $t[] = 'Но узкое место — не здесь, а у роли «' . ($title[$hotBefore] ?? $hotBefore) . '» (' . $sec($before) . '): поток почти не вырастет.';
                elseif ($hotAfter === $role) $t[] = 'Поток вырастет с ' . intdiv(3600, max(1, $before)) . ' до ' . intdiv(3600, max(1, $after)) . ' проходов в час.';
                else $t[] = 'Узким местом станет «' . ($title[$hotAfter] ?? $hotAfter) . '» (' . $sec($after) . '): поток вырастет с ' . intdiv(3600, max(1, $before)) . ' до ' . intdiv(3600, max(1, $after)) . ' проходов в час.';
                return array_map(fn($x) => $one('sys_text', [], ['text' => $x], 'derived', ["rita_org_time:{$model}"]), $t);

            case 'throughput':
                // Пропускная способность: один проход потока ограничен узким местом — сколько проходов за время.
                $tm = $sys->timing($model);
                [$n, $u, $sec] = $q['span'];
                $count = intdiv($n * $sec, max(1, (int)$tm['seconds']));
                $unitW = $this->word->inflect($u, $n % 10 === 1 && $n % 100 !== 11 ? 'acc_sg' : ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14) ? 'gen_sg' : 'gen_pl')) ?? $u;
                $whatW = $q['what'] ?? 'проходов потока';
                // Вещественное слово в род. ед. («хлеба») — «выпусков хлеба», а не «12 хлеба».
                $gr = array_column($this->word->analyze(mb_strtolower($whatW)), 'gram');
                if ($q['what'] !== null && in_array('gen_sg', $gr, true) && !in_array('gen_pl', $gr, true)) {
                    $whatW = ($count % 10 === 1 && $count % 100 !== 11 ? 'выпуск' : ($count % 10 >= 2 && $count % 10 <= 4 && ($count % 100 < 12 || $count % 100 > 14) ? 'выпуска' : 'выпусков')) . ' ' . mb_strtolower($whatW);
                }
                $dur = (int)$tm['seconds'] >= 120 ? intdiv((int)$tm['seconds'], 60) . ' мин' : $tm['seconds'] . ' с';
                $t1 = 'За ' . ($n === 1 ? '' : $n . ' ') . $unitW . ' — около ' . $count . ' ' . mb_strtolower($whatW) . ': узкое место — ' . $tm['role'] . ', на один проход у него уходит ' . $dur . '.';
                return [$one('sys_text', [], ['text' => trim(preg_replace('/\s+/u', ' ', $t1))], 'derived', ["rita_org_time:{$model}"]),
                    $one('sys_text', [], ['text' => 'Чтобы успевать больше, разгрузить узкое место: второй человек на роль «' . $tm['role'] . '» почти удвоит поток, пока узким не станет следующий шаг.'], 'derived')];

            case 'importance':
                // Значимость роли: сколько шагов от неё зависит (её первый шаг и всё после), сколькими руководит, узкое ли
                // место по времени, одна ли её функция в модели. Вывод: важнее всех — …, но лишних ролей в потоке нет.
                $title = array_map(fn($t) => explode(' — ', (string)$t)[0], array_column($this->mem->rows("SELECT role, title_ru FROM rita_org_role WHERE model = ? AND performer = 'obj:human'", [$model]), 'title_ru', 'role'));
                $funcs = array_column($this->mem->rows('SELECT role, func FROM rita_org_role WHERE model = ?', [$model]), 'func', 'role');
                $steps = $this->mem->rows('SELECT * FROM rita_org_step WHERE model = ? ORDER BY n', [$model]);
                $times = array_column($this->mem->rows('SELECT n, seconds FROM rita_org_time WHERE model = ?', [$model]), 'seconds', 'n');
                $score = []; $why = [];
                foreach ($title as $r => $t) {
                    $idx = array_keys(array_filter($steps, fn($x) => $x['role'] === $r));
                    $dep = $idx === [] ? 0 : count($steps) - $idx[0];
                    $subs = count($sys->subordinates($model, $r));
                    $time = 0; foreach ($idx as $i) $time += (int)($times[(int)$steps[$i]['n']] ?? 0);
                    $only = count(array_keys($funcs, $funcs[$r] ?? '', true)) === 1;
                    $score[$r] = $dep * 2 + $subs * 2 + ($time > 0 ? 1 : 0) + ($only ? 1 : 0);
                    $why[$r] = array_values(array_filter([
                        $dep === count($steps) && $dep > 0 ? 'с этой роли начинается весь поток' : ($dep > 0 ? 'от этой роли зависят ' . $dep . ' ' . ($dep === 1 ? 'шаг' : ($dep < 5 ? 'шага' : 'шагов')) . ' потока' : ''),
                        $subs > 0 ? 'этой роли подчиняются ' . $subs . ' ' . ($subs === 1 ? 'роль' : ($subs < 5 ? 'роли' : 'ролей')) : '',
                        $only ? 'функцию «' . (string)($this->mem->value('SELECT title_ru FROM rita_sys_func WHERE func = ?', [$funcs[$r] ?? '']) ?? '') . '» больше никто не выполняет' : '',
                    ]));
                }
                if ($score === []) return [$one('sys_text', [], ['text' => 'В этой модели нет ролей людей.'], 'known')];
                // «Главный» — тот, кто руководит и сам никому не подчиняется.
                if (in_array('главный', array_filter(array_column($this->lastSit['readings'] ?? [], 'lemma')), true)) foreach (array_keys($title) as $r) {
                    $subsR = array_values(array_filter($sys->subordinates($model, $r), fn($x) => isset($title[$x])));   // только люди
                    if ($subsR !== [] && $sys->bossOf($model, $r) === null) {
                        $all = array_column($this->mem->rows('SELECT role, title_ru FROM rita_org_role WHERE model = ?', [$model]), 'title_ru', 'role');
                        return [$one('sys_text', [], ['text' => 'Главный — ' . $title[$r] . ': руководит ' . self::andList(array_map(fn($x) => $this->titleIn(explode(' — ', (string)($all[$x] ?? $x))[0], 'ins'), $subsR)) . '.'], 'known', ["rita_org_report:{$model}|{$r}"])];
                    }
                }
                arsort($score);
                $top = array_key_first($score);
                $t = 'Важнее всех — ' . $title[$top] . ($why[$top] !== [] ? ': ' . implode(', ', array_slice($why[$top], 0, 2)) : '') . '.';
                return [$one('sys_text', [], ['text' => $t], 'derived', ["rita_org_model:{$model}"]),
                    $one('sys_text', [], ['text' => 'Но лишних ролей в потоке нет: без любой из них поток встанет на её шаге.'], 'derived')];

            case 'step_why':
            case 'next_role':
            case 'prev_role':
            case 'count_roles':
                // Поток учреждения: причина шага — то, что он даёт следующему; соседи роли; число ролей-людей.
                $title = array_map(fn($t) => explode(' — ', (string)$t)[0], array_column($this->mem->rows('SELECT role, title_ru FROM rita_org_role WHERE model = ?', [$model]), 'title_ru', 'role'));
                $steps = $this->mem->rows('SELECT * FROM rita_org_step WHERE model = ? ORDER BY n', [$model]);
                $proof = ["rita_org_model:{$model}"];
                $st = fn(array $x) => ($title[$x['role']] ?? $x['role']) . ' ' . $x['action_ru'];
                $cap = fn(string $t) => mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1);
                if ($q['kind'] === 'count_roles') {
                    $people = array_column($this->mem->rows("SELECT title_ru FROM rita_org_role WHERE model = ? AND performer = 'obj:human' ORDER BY ord", [$model]), 'title_ru');
                    $n = count($people);
                    // Место — как сказано («в пекарне», «в Макдональдсе»).
                    $whereW = $name;
                    $rd = $this->lastSit['readings'] ?? [];
                    foreach ($rd as $k => $r) if (mb_strtolower((string)($r['word'] ?? '')) === 'в' && isset($rd[$k + 1])) { $whereW = (string)$rd[$k + 1]['word']; break; }
                    return [$one('sys_text', [], ['text' => 'В ' . $whereW . ' ' . $n . ' ' . ($n % 10 === 1 && $n % 100 !== 11 ? 'роль' : ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14) ? 'роли' : 'ролей')) . ' людей: ' . self::andList($people) . '.'], 'known', $proof)];
                }
                $role = (string)$q['role'][1];
                $idx = array_keys(array_filter($steps, fn($x) => $x['role'] === $role));
                if ($idx === []) return [$one('sys_text', [], ['text' => $cap((string)($title[$role] ?? $role)) . ' в потоке шагов не делает.'], 'known', $proof)];
                if ($q['kind'] === 'step_why') {
                    // Спрошенный шаг — по глаголу вопроса («почему кассир принимает заказ?» — первый шаг кассира).
                    $i = $idx[0];
                    foreach ($idx as $k) foreach ($this->word->analyze(explode(' ', (string)$steps[$k]['action_ru'])[0]) as $a) if ($a['lemma'] === ($this->rawVerb ?? '')) { $i = $k; break 2; }
                    $next = $steps[$i + 1] ?? null;
                    $t = $cap($st($steps[$i])) . ': ' . ($next !== null ? 'это нужно следующему шагу — ' . $st($next) : 'это последний шаг, им поток отдаёт результат') . '.';
                    return [$one('sys_text', [], ['text' => $t], 'derived', $proof)];
                }
                $j = $q['kind'] === 'next_role' ? (int)end($idx) + 1 : $idx[0] - 1;
                $nb = $steps[$j] ?? null;
                $rt = (string)($title[$role] ?? $role);
                if ($nb === null) return [$one('sys_text', [], ['text' => $q['kind'] === 'next_role' ? $cap($rt) . ' — последний в потоке: после него результат уходит наружу.' : $cap($rt) . ' — первый в потоке: с него всё начинается.'], 'known', $proof)];
                return [$one('sys_text', [], ['text' => ($q['kind'] === 'next_role' ? 'После ' . $this->titleIn($rt, 'gen') : 'Перед ' . $this->titleIn($rt, 'ins')) . ' работает ' . ($title[$nb['role']] ?? $nb['role']) . ': ' . $nb['action_ru'] . '.'], 'known', $proof)];

            case 'loss':
            case 'role_why':
                // Потеря роли: какие шаги выпадут, что встанет дальше, кем некому руководить, какая функция пропадёт и
                // что делать. «Зачем роль?» — её шаги и место в потоке.
                [$role, $part] = $q['target'];
                $title = array_column($this->mem->rows('SELECT role, title_ru FROM rita_org_role WHERE model = ?', [$model]), 'title_ru', 'role');
                $roleRow = $this->mem->row('SELECT * FROM rita_org_role WHERE model = ? AND role = ?', [$model, $role]) ?? [];
                $title = array_map(fn($t) => explode(' — ', (string)$t)[0], $title);   // «разрушители — грибы и бактерии» → «разрушители»
                $rt = (string)($title[$role] ?? $role);
                $steps = $this->mem->rows('SELECT * FROM rita_org_step WHERE model = ? ORDER BY n', [$model]);
                $mineIdx = array_keys(array_filter($steps, fn($st) => $st['role'] === $role));
                $stepText = fn(array $st) => '«' . ($title[$st['role']] ?? $st['role']) . ' ' . $st['action_ru'] . '»';
                $who = $part !== null ? $this->speak->phrase((string)$part[0], 'gen', $part[1]) : $this->titleIn($rt, 'gen');
                $txt = [];
                $proof = ["rita_org_role:{$model}|{$role}"];
                // Один вид среди многих исполнителей роли (волк — одно из животных): роль не выпадет — рассуждать по
                // пищевым связям в два шага: добычи станет больше, её корма — меньше; тем, кто ест этот вид, не хватит еды.
                $roleParts = array_column($this->mem->rows('SELECT part FROM rita_org_part WHERE model = ? AND role = ?', [$model, $role]), 'part');
                if ($q['kind'] === 'loss' && $part !== null && !in_array((string)$part[0], $roleParts, true)) {
                    $x = (string)$part[0];
                    $gp = fn(array $cs) => self::andList(array_map(fn($c) => $this->speak->phrase((string)$c, 'gen', 'pl'), array_slice(array_values(array_unique($cs)), 0, 3)));
                    $np = fn(array $cs) => self::andList(array_map(fn($c) => $this->speak->phrase((string)$c, 'nom', 'pl'), array_slice(array_values(array_unique($cs)), 0, 3)));
                    $prey = array_values(array_filter(array_column($this->world->relations($x, 'eats'), 'obj'), fn($c) => $this->world->isa((string)$c, 'obj:animal')));
                    $food = array_column($this->world->relations($x, 'eats'), 'obj');
                    $preds = array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'eats' AND obj = ?", [$x]), 'subj');
                    if (!empty($q['surge'])) {
                        // Больше вида — добычи меньше, её корма больше; хищникам вида — больше еды.
                        $up = [];
                        if ($prey !== []) {
                            $up[] = 'Если ' . $gp([$x]) . ' станет больше, ' . $gp($prey) . ' станет меньше: их будут есть чаще.';
                            $preyFood = [];
                            foreach ($prey as $p) foreach ($this->world->relations((string)$p, 'eats') as $r) $preyFood[] = (string)$r['obj'];
                            if ($preyFood !== []) $up[] = 'Зато ' . $gp($preyFood) . ' станет больше: есть их будет некому.';
                            $others = [];
                            foreach ($prey as $p) foreach ($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'eats' AND obj = ? AND subj <> ?", [(string)$p, $x]) as $o) $others[] = (string)$o['subj'];
                            if ($others !== []) $up[] = ucfirst('') . mb_strtoupper(mb_substr($np($others), 0, 1)) . mb_substr($np($others), 1) . ' останутся без части добычи.';
                        } elseif ($food !== []) $up[] = 'Если ' . $gp([$x]) . ' станет больше, ' . $gp($food) . ' станет меньше: их будут есть больше.';
                        if ($preds !== []) $up[] = mb_strtoupper(mb_substr($np($preds), 0, 1)) . mb_substr($np($preds), 1) . ' получат больше еды.';
                        if ($up !== []) { $up[] = $prey !== [] ? 'Потом равновесие начнёт возвращаться: когда добычи мало, хищников тоже становится меньше.' : 'Потом хищников станет больше — и ' . $gp([$x]) . ' снова станет меньше: так равновесие возвращается.'; return array_map(fn($t) => $one('sys_text', [], ['text' => $t], 'derived', $proof), $up); }
                    }
                    if ($prey !== []) {
                        // Другие хищники той же добычи — «есть их будут только лисы и рыси».
                        $others = [];
                        foreach ($prey as $p) foreach ($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'eats' AND obj = ? AND subj <> ?", [(string)$p, $x]) as $o) $others[] = (string)$o['subj'];
                        $txt[] = 'Без ' . $who . ' ' . $gp($prey) . ' станет больше: ' . ($others !== [] ? 'есть их будут только ' . $np($others) : 'их будет некому есть') . '.';
                        $preyFood = [];
                        foreach ($prey as $p) foreach ($this->world->relations((string)$p, 'eats') as $r) $preyFood[] = (string)$r['obj'];
                        if ($preyFood !== []) $txt[] = 'А им понадобится больше корма — ' . $gp($preyFood) . ' станет меньше.';
                    }
                    if ($preds !== []) $txt[] = ($prey === [] ? 'Без ' . $who . ' ' : 'А ') . $np($preds) . ' останутся без части еды: им придётся искать другую.';
                    if ($prey === [] && $preds === [] && $food !== []) $txt[] = 'Без ' . $who . ' останется больше ' . $gp($food) . ': их некому будет есть.';
                    if ($txt !== []) {
                        $txt[] = 'Равновесие нарушится: в экосистеме каждый вид держит в меру других.';
                        return array_map(fn($t) => $one('sys_text', [], ['text' => $t], 'derived', $proof), $txt);
                    }
                }
                if ($q['kind'] === 'role_why') {
                    if ($mineIdx === []) return [$one('sys_text', [], ['text' => mb_strtoupper(mb_substr($rt, 0, 1)) . mb_substr($rt, 1) . ' в потоке ' . $name . ' шагов не делает.'], 'known', $proof)];
                    $acts = self::andList(array_map(fn($i) => (string)$steps[$i]['action_ru'], $mineIdx));
                    $first = $mineIdx[0]; $last = end($mineIdx);
                    $pos = match (true) {
                        $first === 0 && $last === count($steps) - 1 => 'с этого начинается и этим кончается поток',
                        $first === 0 => 'с этого начинается поток, дальше работа идёт к ' . $this->titleIn((string)($title[$steps[$first + 1]['role']] ?? ''), 'dat'),
                        $last === count($steps) - 1 => 'это последний шаг: им поток отдаёт результат',
                        default => 'это середина потока: работа приходит от ' . $this->titleIn((string)($title[$steps[$first - 1]['role']] ?? ''), 'gen') . ' и уходит к ' . $this->titleIn((string)($title[$steps[$last + 1]['role']] ?? ''), 'dat'),
                    };
                    $txt[] = mb_strtoupper(mb_substr($rt, 0, 1)) . mb_substr($rt, 1) . ' ' . $acts . ' — ' . $pos . '.';
                    $txt[] = 'Без ' . $who . ' поток встанет на этом шаге.';
                    return array_map(fn($t) => $one('sys_text', [], ['text' => $t], 'derived', $proof), $txt);
                }
                if ($mineIdx !== []) {
                    $txt[] = 'Без ' . $who . ' ' . (count($mineIdx) > 1 ? 'выпадут шаги: ' : 'выпадет шаг ') . implode(', ', array_map(fn($i) => $stepText($steps[$i]), $mineIdx)) . '.';
                    $after = array_values(array_filter(array_slice($steps, (int)$mineIdx[0] + 1), fn($st) => $st['role'] !== $role));
                    if ($mineIdx[0] === 0 && count($steps) > 1) $txt[] = 'Поток не начнётся: это его первый шаг, и остальным ' . ($after !== [] ? '(' . $stepText($after[0]) . ' и дальше) ' : '') . 'нечего будет делать.';
                    elseif ($after !== []) $txt[] = 'Дальше поток встанет: шаг ' . $stepText($after[0]) . ' останется без того, что ему передают.';
                    elseif ((int)end($mineIdx) === count($steps) - 1 && count($steps) > 1) $txt[] = 'Работа дойдёт до конца, но результат не выйдет наружу.';
                }
                $perf = array_column($this->mem->rows('SELECT role, performer FROM rita_org_role WHERE model = ?', [$model]), 'performer', 'role');
                $subs = array_values(array_filter($sys->subordinates($model, $role), fn($r) => in_array($perf[$r] ?? '', ['obj:human', 'obj:client'], true)));
                if ($subs !== []) $txt[] = 'Некому будет руководить: ' . self::andList(array_map(fn($r) => $this->titleIn((string)($title[$r] ?? $r), 'ins'), $subs)) . '.';
                $fn = (string)($this->mem->value('SELECT title_ru FROM rita_sys_func WHERE func = ?', [(string)($roleRow['func'] ?? '')]) ?? '');
                if ($fn !== '') $txt[] = 'Система потеряет функцию «' . $fn . '».';
                // Что делать: другие исполнители той же роли (части) — на них ляжет работа; у людей — новый человек.
                $others = array_values(array_filter(array_column($this->mem->rows('SELECT part FROM rita_org_part WHERE model = ? AND role = ?', [$model, $role]), 'part'), fn($p) => $part === null || $p !== $part[0] && !$this->world->isa((string)$part[0], (string)$p)));
                if ($others !== []) $txt[] = 'Что делать: работу роли «' . $rt . '» возьмут на себя ' . self::andList(array_map(fn($p) => $this->speak->phrase((string)$p, 'nom', 'pl'), array_slice($others, 0, 3))) . ' — их нужно беречь, пока ' . $this->speak->phrase((string)($part[0] ?? ''), 'nom', $part[1] ?? 'sg') . ' не вернутся.';
                elseif (($roleRow['performer'] ?? '') === 'obj:human' && $mineIdx !== []) $txt[] = 'Что делать: поставить на роль «' . $rt . '» другого человека и обучить его по инструкции роли — ' . self::andList(array_map(fn($i) => (string)$steps[$i]['action_ru'], $mineIdx)) . '.';
                elseif (($roleRow['performer'] ?? '') === 'obj:human' && $subs !== []) $txt[] = 'Что делать: назначить на роль «' . $rt . '» другого человека; пока его нет, поток держится на инструкциях, но спорное и новое решать некому.';
                if ($txt === []) $txt[] = 'Роль «' . $rt . '» в потоке ' . $name . ' шагов не делает — поток не встанет.';
                return array_map(fn($t) => $one('sys_text', [], ['text' => $t], 'derived', $proof), $txt);

            case 'boss':
                // «Кому подчиняется кассир?» — начальник роли; «кто руководит сборщиками?» — подчинённые.
                [$m, $role] = $q['role'];
                $title = array_column($this->mem->rows('SELECT role, title_ru FROM rita_org_role WHERE model = ?', [$m]), 'title_ru', 'role');
                $boss = $sys->bossOf($m, $role);
                if ($boss !== null) {
                    // Несколько ролей с тем же словом и тем же начальником («сборщики») — во множественном.
                    $w0 = explode(' ', (string)$title[$role])[0];
                    $same = array_filter($title, fn($t, $r) => explode(' ', (string)$t)[0] === $w0 && $sys->bossOf($m, (string)$r) === $boss, ARRAY_FILTER_USE_BOTH);
                    $who = count($same) > 1 ? $this->speak->phrase('lex:' . $w0, 'ins', 'pl') : $this->titleIn((string)$title[$role], 'ins');
                    return [$one('sys_boss', [], ['role' => $who, 'boss' => (string)($title[$boss] ?? $boss)], 'known', ["rita_org_report:{$m}|{$role}"])];
                }
                $subs = $sys->subordinates($m, $role);
                // Спросили о подчинённых («кто руководит сборщиками?») — начальник всех ролей с этим словом.
                if ($subs === []) {
                    $word0 = explode(' ', (string)$title[$role])[0];
                    foreach ($title as $r => $t) if (explode(' ', (string)$t)[0] === $word0 && ($b = $sys->bossOf($m, (string)$r)) !== null) { $subs = $sys->subordinates($m, $b); $role = $b; break; }
                }
                if ($subs === []) return [$one('sys_roles', [], ['list' => 'над ролью «' . $title[$role] . '» в модели никого нет'], 'known', $proof)];
                return [$one('sys_subordinates', [], ['boss' => (string)$title[$role], 'list' => self::andList(array_map(fn($r) => $this->titleIn((string)($title[$r] ?? $r), 'ins'), $subs))], 'known', ["rita_org_report:{$m}"])];
            case 'synth':
                // «Открой Макдональдс в Казани»: модель переносится, основа — из того, что есть у места.
                [$pc, $pname] = $q['place'];
                $sy = $sys->synth($model, $pc);
                $where = $pname !== '' ? 'в ' . $this->titleIn($pname, 'prep') : 'на месте';
                if ($pname !== '' && ($lw = $this->word->analyze(mb_strtolower($pname))) === []) $where = 'в городе ' . $pname;
                $pairs = array_map(fn($f) => $f[0] . ' — ' . implode(', ', array_map(fn($c) => $c === 'people' ? 'жители' : $this->speak->phrase((string)$c, 'nom'), $f[1])), $sy['found']);
                $title = mb_strtolower($name) === mb_strtolower((string)$v['model']['title_ru']) ? 'система со своей организационной моделью' : (string)$v['model']['title_ru'];
                $out = [$one('sys_kind', [], ['name' => $name, 'title' => $title], 'derived', $proof),
                    $one('sys_transfer', [], ['what' => 'роли, порядок передачи работы, инструкции и стандарты, цель'], 'derived', $proof)];
                if ($pairs !== []) $out[] = $one('sys_synth', [], ['where' => $where, 'pairs' => implode('; ', $pairs)], 'derived', $proof);
                if ($sy['missing'] !== []) $out[] = $one('sys_synth_missing', [], ['list' => self::andList($sy['missing'])], 'unknown', $proof);
                return $out;
            case 'bottleneck':
                // Узкое место: по времени шагов, если оно известно, и по устройству потока.
                $b = $sys->bottleneck($model);
                $out = [];
                if (($tm = $sys->timing($model)) !== null) {
                    // Время — секундами до двух минут, дальше минутами; за час — с согласованием («1 раз», «72 раза»).
                    $t = fn(int $s) => $s < 120 ? $s . ' с' : (intdiv($s, 60) . ' мин' . ($s % 60 ? ' ' . ($s % 60) . ' с' : ''));
                    $cnt = fn(int $n, array $f) => $n . ' ' . ($n % 10 === 1 && $n % 100 !== 11 ? $f[0] : ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 10 || $n % 100 >= 20) ? $f[1] : $f[2]));
                    $parts = array_map(fn($s) => $s[0] . ' — ' . $t($s[1]), $tm['steps']);
                    $rate = $tm['per_hour'] >= 1 ? 'не больше ' . $cnt($tm['per_hour'], ['раза', 'раз', 'раз']) . ' в час' : 'меньше одного раза в час';
                    $out[] = $one('sys_timing', [], ['what' => $tm['role'] . ': ' . $t($tm['seconds']) . ' за один проход потока (' . implode(', ', $parts) . '). Один исполнитель успевает ' . $rate . ', весь путь — ' . $t($tm['total'])], 'computed', ["rita_org_time:{$model}"]);
                    $out[] = $one('sys_speedup', [], ['how' => count($tm['steps']) > 1 ? 'разделить шаги роли «' . $tm['role'] . '» между двумя людьми или поставить второго такого исполнителя' : 'поставить второго исполнителя на роль «' . $tm['role'] . '»'], 'derived', $proof);
                    if ($b['bosses'] !== []) $out[] = $one('sys_spof', [], ['what' => $b['bosses'][0]['role'] . ' — под ним ' . $cnt($b['bosses'][0]['under'], ['роль', 'роли', 'ролей']) . ', а замены в модели нет'], 'derived', $proof);
                    return $out;
                }
                $cnt = fn(int $n, array $f) => $n . ' ' . ($n % 10 === 1 && $n % 100 !== 11 ? $f[0] : ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 10 || $n % 100 >= 20) ? $f[1] : $f[2]));
                if ($b['hot'] !== null) $out[] = $one('sys_bottleneck', [], ['role' => $b['hot']['role'], 'why' => 'на этой роли ' . $cnt(count($b['hot']['actions']), ['шаг', 'шага', 'шагов']) . ' потока — ' . self::andList($b['hot']['actions'])], 'derived', $proof);
                if ($b['serial'] > 2) $out[] = $one('sys_serial', [], ['count' => $cnt($b['serial'], ['шаг', 'шага', 'шагов'])], 'derived', $proof);
                if ($b['bosses'] !== []) $out[] = $one('sys_spof', [], ['what' => $b['bosses'][0]['role'] . ' — под ним ' . $cnt($b['bosses'][0]['under'], ['роль', 'роли', 'ролей']) . ', а замены в модели нет'], 'derived', $proof);
                return $out !== [] ? $out : [$one('sys_kind', [], ['name' => $name, 'title' => (string)$v['model']['title_ru']], 'derived', $proof)];
            case 'repurpose':
                // Та же основа — другая модель: «как превратить ресторан в суд?».
                [$to] = $q['topics'][1];
                $keep = $concept !== null ? array_map(fn($p) => $this->speak->phrase((string)$p, 'nom'), array_column($this->world->relations($concept, 'has_part'), 'obj')) : [];
                $keep[] = 'люди';
                $r = $sys->repurpose($model, (string)$to, $keep);
                return [$one('sys_repurpose', [], ['keep' => self::andList($r['keep']), 'from' => self::andList($r['from']), 'to' => self::andList($r['to'])], 'derived', $proof),
                    $one('sys_flow', [], ['flow' => $sys->flowText((string)$to, $r['steps'])], 'derived', ["rita_org_model:{$to}"])];
            case 'transfer':
                // Перенос модели: роли, поток, инструкции — переносятся; здание, оборудование, люди, снабжение — на месте.
                $t = $sys->transfer($model, $concept ?? $sys->baseConcept($model));
                $inner = $sys->inner($model);
                $local = array_map(fn($p) => $this->speak->phrase((string)$p, 'acc'), $t['local']);
                if ($t['people']) $local[] = 'людей на роли';
                $local[] = 'продукты и материалы у местных поставщиков';
                $title = mb_strtolower($name) === mb_strtolower((string)$v['model']['title_ru']) ? 'система со своей организационной моделью' : (string)$v['model']['title_ru'];
                return [$one('sys_kind', [], ['name' => $name, 'title' => $title], 'derived', $proof),
                    $one('sys_transfer', [], ['what' => 'роли (' . implode(', ', array_column($t['roles'], 'title_ru')) . '), порядок передачи работы от исполнителя к исполнителю, инструкции и стандарты, цель'
                        . ($inner !== [] ? '; внутри — ' . implode(', ', array_map(fn($i) => 'модель «' . $i[1] . '»' . ($i[2] ? ' — повторяется в каждом новом месте' : ''), $inner)) : '')], 'derived', $proof),
                    $one('sys_local', [], ['what' => self::andList($local)], 'derived', $proof)];
            case 'analogy':
                // Сходство систем по универсальным функциям: что у одной делает то же, что у другой.
                [$m2, $c2] = $q['topics'][1];
                $v2 = $sys->view((string)$m2, $c2);
                $pairs = $sys->analogy($v, $v2);
                // Сторона пары — части, которые исполняют функцию; частей не названо — имя роли («питание»).
                $items = fn(array $rs) => array_merge(...array_map(fn($r) => $r['items'], $rs));
                $say = fn(array $rs) => $items($rs) !== [] ? implode(', ', array_map(fn($i) => $this->speak->phrase((string)$i, 'nom'), $items($rs))) : self::andList(array_unique(array_column($rs, 'title_ru')));
                $out = [$one('sys_analogy', [], ['a' => $name, 'b' => $this->sysName($q['topics'][1])], 'derived', $proof)];
                $n = 0;
                // Два учреждения (роли — люди, частей нет): пары — по названиям ролей («продавец — кассир»).
                $inst = $this->mem->value('SELECT 1 FROM rita_org_part WHERE model = ? LIMIT 1', [$model]) === null && $this->mem->value('SELECT 1 FROM rita_org_part WHERE model = ? LIMIT 1', [(string)$m2]) === null;
                foreach ($pairs as $p) {
                    // Обе стороны без частей — пара ничего не говорит («управление — управление»), кроме учреждений.
                    if ($items($p['a']) === [] && $items($p['b']) === [] && !$inst) continue;
                    if ($inst && (array_column($p['a'], 'title_ru') === [] || array_column($p['b'], 'title_ru') === [])) continue;
                    if ($n++ >= 5) break;
                    $out[] = $one('sys_pair', [], ['func' => $p['func'], 'x' => $say($p['a']), 'y' => $say($p['b'])], 'derived', $proof);
                }
                return $out;
            case 'differ':
                // Отличие систем: функции, которые есть только у одной; длина потока; руководитель. Имена — в именительном
                // (имя заведения не склоняется: «Макдональдс — 6 шагов, пекарня — 3»).
                [$m2] = $q['topics'][1];
                $na = $name; $nb = $this->sysName($q['topics'][1]);
                $cap = fn(string $t) => mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1);
                $fa = array_values(array_unique(array_column($this->mem->rows('SELECT func FROM rita_org_role WHERE model = ?', [$model]), 'func')));
                $fb = array_values(array_unique(array_column($this->mem->rows('SELECT func FROM rita_org_role WHERE model = ?', [(string)$m2]), 'func')));
                $ft = fn(array $fs) => self::andList(array_map(fn($f) => '«' . (string)($this->mem->value('SELECT title_ru FROM rita_sys_func WHERE func = ?', [$f]) ?? $f) . '»', $fs));
                $out = [];
                $onlyA = array_values(array_diff($fa, $fb)); $onlyB = array_values(array_diff($fb, $fa));
                if ($onlyA !== []) $out[] = 'Только у одной — ' . $na . ' — есть ' . $ft($onlyA) . '.';
                if ($onlyB !== []) $out[] = 'Только у одной — ' . $nb . ' — есть ' . $ft($onlyB) . '.';
                $sa = (int)$this->mem->value('SELECT COUNT(*) FROM rita_org_step WHERE model = ?', [$model]); $sb = (int)$this->mem->value('SELECT COUNT(*) FROM rita_org_step WHERE model = ?', [(string)$m2]);
                if ($sa !== $sb && $sa > 0 && $sb > 0) $out[] = 'Шагов в потоке: ' . $na . ' — ' . $sa . ', ' . $nb . ' — ' . $sb . '.';
                $ba = (bool)$this->mem->value('SELECT 1 FROM rita_org_report WHERE model = ? LIMIT 1', [$model]); $bb = (bool)$this->mem->value('SELECT 1 FROM rita_org_report WHERE model = ? LIMIT 1', [(string)$m2]);
                if ($ba !== $bb) $out[] = 'Руководитель есть только в одной: ' . ($ba ? $na : $nb) . '.';
                if ($out === []) $out[] = 'Устроены одинаково: те же функции и такой же поток.';
                $out[] = 'А сходство — в том, что обе по шагам превращают работу на входе в результат наружу.';
                return array_map(fn($t) => $one('sys_text', [], ['text' => $t], 'derived', $proof), $out);

            case 'control':
                $ctl = [];
                foreach ($v['roles'] as $r) if ($r['func'] === 'control') $ctl = array_merge($ctl, $r['items']);
                if ($ctl === [] || $concept === null) {
                    $titles = array_column(array_filter($v['roles'], fn($r) => $r['func'] === 'control'), 'title_ru');
                    // Управление учреждения — роли модели («управляющий»), а не части основы.
                    return [$one('sys_kind', [], ['name' => $name, 'title' => (string)$v['model']['title_ru']], 'derived', $proof),
                        $one('sys_roles', [], ['list' => 'управление — ' . self::andList($titles)], 'known', $proof)];
                }
                return [$one('sys_control', ['theme' => $concept, 'items' => $ctl], [], 'derived', $proof)];
            case 'complete':
                if ($v['missing'] === []) return [$one('sys_kind', [], ['name' => $name, 'title' => $v['model']['title_ru'] . ', все обязательные роли заполнены'], 'derived', $proof)];
                return [$one('sys_kind', [], ['name' => $name, 'title' => (string)$v['model']['title_ru']], 'derived', $proof), $one('sys_missing', [], ['list' => self::andList($v['missing'])], 'unknown', $proof)];
            case 'super':
                if ($concept === null || $v['super'] === []) return [$one('sys_kind', [], ['name' => $name, 'title' => (string)$v['model']['title_ru']], 'derived', $proof)];
                // Все целые первого уровня, затем выше — по первому: «колесо входит в велосипед и автомобиль, а тот — в …».
                $first = array_map(fn($w) => $this->speak->phrase((string)$w, 'acc'), $sys->wholes($concept));
                $up = array_map(fn($w) => $this->speak->phrase((string)$w, 'acc'), array_slice($v['super'], 1));
                return [$one('sys_super', ['theme' => $concept], ['chain' => self::andList($first) . ($up !== [] ? ', а выше — в ' . implode(', затем в ', $up) : '')], 'known', $proof)];
            default:
                // Общий взгляд: что за система, цель, роли и чем заполнены, поток, свойство целого, чего не хватает.
                $title = mb_strtolower($name) === mb_strtolower((string)$v['model']['title_ru']) ? 'система со своей организационной моделью' : (string)$v['model']['title_ru'];
                $out = [$one('sys_kind', [], ['name' => $name, 'title' => $title], 'derived', $proof)];
                if ((string)$v['model']['goal_ru'] !== '') $out[] = $one('sys_goal', [], ['goal' => (string)$v['model']['goal_ru']], 'known', $proof);
                if ($filled !== []) foreach (array_slice($filled, 0, 6) as $r) $out[] = $one('sys_role', ['items' => $r['items']], ['role' => (string)$r['title_ru']], 'derived', array_map(fn($i) => "rita_org_part:{$model}|{$i}", $r['items']));
                elseif ($v['steps'] !== []) $out[] = $one('sys_roles', [], ['list' => self::andList(array_column($v['roles'], 'title_ru'))], 'known', $proof);
                if ($v['steps'] !== [] && $filled === []) $out[] = $one('sys_flow', [], ['flow' => $sys->flowText($model, $v['steps'])], 'known', $proof);
                if ($v['whole'] !== []) $out[] = $one('sys_whole', ['theme' => $concept, 'items' => $v['whole']], [], 'derived', $proof);
                // Уровни: что внутри (системы ниже) и что выше.
                $inner = $sys->inner($model);
                if ($inner !== []) $out[] = $one('sys_inner', [], ['list' => self::andList(array_map(fn($i) => $i[1] . ($i[2] ? ' (повторяется многократно)' : ''), $inner))], 'known', $proof);
                $outer = $sys->outer($model);
                if ($outer !== []) $out[] = $one('sys_outer', [], ['list' => self::andList(array_column($outer, 1))], 'known', $proof);
                if ($v['missing'] !== []) $out[] = $one('sys_missing', [], ['list' => self::andList($v['missing'])], 'unknown', $proof);
                return $out;
        }
    }

    /** Имя роли в падеже: первое слово склоняется, остальное как есть — «сборщиком низа булочки». */
    private function titleIn(string $title, string $case): string
    {
        $w = explode(' ', $title);
        // Первое слово — по разбору: «рестораны» — лемма «ресторан», множественное число.
        $num = 'sg'; $lemma = $w[0];
        foreach ($this->word->analyze($w[0]) as $a) if (in_array($a['gram'], ['nom_sg', 'nom_pl', 'nom_sg_m'], true)) { $lemma = (string)$a['lemma']; $num = $a['gram'] === 'nom_pl' ? 'pl' : 'sg'; break; }
        $first = $this->word->lemma($lemma) !== null || $this->word->analyze($lemma) !== [] ? $this->speak->phrase('lex:' . $lemma, $case, $num) : $w[0];
        return trim($first . ' ' . implode(' ', array_slice($w, 1)));
    }

    /** «а, б или в». */
    private static function orList(array $xs): string
    {
        if (count($xs) <= 1) return (string)($xs[0] ?? '');
        $last = array_pop($xs);
        return implode(', ', $xs) . ' или ' . $last;
    }

    /** «а, б и в». */
    private static function andList(array $xs): string
    {
        $xs = array_values(array_filter(array_map('strval', $xs), fn($x) => $x !== ''));
        if (count($xs) <= 1) return $xs[0] ?? '';
        $last = array_pop($xs);
        return implode(', ', $xs) . ' и ' . $last;
    }

    /** Число нужного, как его рассказали: «дюбели» — qty 2 у связи used_for. → [понятие => 2] */
    private function needQty(array $items, string $act): array
    {
        $qty = [];
        foreach ($items as $i) if ((int)$this->mem->value("SELECT qty FROM rita_relation WHERE subj = ? AND rel = 'used_for' AND obj = ?", [$i, $act]) > 1) $qty[$i] = 2;
        return $qty;
    }

    /** Цель словами вопроса: «повесить полку» (глагол и дополнение с его признаками, как сказал человек). */
    private function goalWords(array $n): string
    {
        $obj = $n['obj'];
        return $this->word->inflect((string)$n['verb'], 'inf') . ($obj !== null
            ? ' ' . $this->speak->phrase('lex:' . $obj['head'], 'acc', 'sg', array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $obj['mods'] ?? [])))) : '')
            . (($n['manner'] ?? null) !== null ? ' ' . $n['manner'] : '');
    }

    /** «Нужен», «нужна», «нужно», «нужны» — по числу и роду того, что нужно. */
    private function needWord(array $items): string
    {
        if (count($items) > 1) return 'нужны';
        $g = $this->word->lemma((string)($this->world->concept((string)($items[0] ?? ''))['head'] ?? ''))['gender'] ?? $this->world->concept((string)($items[0] ?? ''))['gender'] ?? 'm';
        return ['f' => 'нужна', 'n' => 'нужно', 'pl' => 'нужны'][$g] ?? 'нужен';
    }
}
