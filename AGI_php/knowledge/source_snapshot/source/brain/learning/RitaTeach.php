<?php
declare(strict_types=1);

/**
 * Компетенция «Обучение» (Rita/docs/49-TEACHING.md, D-269r): Рита учит человека из своей памяти.
 *   карта знаний — «какие науки ты знаешь?»: группы дисциплин (rita_discipline) с глубиной знания, посчитанной по
 *     числу понятий ветви картины мира;
 *   курс — «научи меня ботанике»: план тем области (сначала роды, потом виды; богаче знанием — раньше) и урок по первой;
 *   урок — «объясни, что такое дробь»: части по порядку teach.lesson из памяти (место в карте, суть, что знать прежде,
 *     факты, строение, назначение, пример решения своим решателем, числа, история, виды, соседи по роду); первая
 *     порция сразу, остальные — на «дальше»;
 *   проверка — «проверь меня»: вопросы teach.quiz только с ответом из памяти; ответ ученика сверяется по леммам или
 *     числам; итог и слабые места.
 * Правила (что считать просьбой, порядок урока, речь) — данные rita_order teach.*; здесь только порядок действий.
 * Состояние урока — в рабочей памяти собеседника (rita_wm, id teach): «забудь всё обо мне» стирает и его.
 */
final class RitaTeach
{
    private RitaSpeak $speak;
    private array $say;
    private array $method;
    private array $tables = [];
    private ?RitaCross $cross = null;

    /** @param Closure(string): string $solve задача → ответ решателя Риты с ходом решения */
    public function __construct(private RitaMemory $mem, private RitaWord $word, private RitaWorld $world, private RitaSentence $sentence,
        private Closure $solve)
    {
        $this->speak = new RitaSpeak($word, $world, new RitaBranch($mem, new RitaTrace()), $mem, new RitaTrace());
        $this->say = array_column($this->mem->rows("SELECT key_name, note_ru FROM rita_order WHERE tbl = 'teach.say' AND version = 1"), 'note_ru', 'key_name');
        $this->method = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'teach.method' AND version = 1"), 'dir', 'key_name');
    }

    /** Реплика человека → ['reply', 'state', 'kind'] или null — это не про обучение. */
    public function handle(string $text, ?array $state): ?array
    {
        if ($this->say === []) return null;
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        $lemmas = [];
        foreach ($sit['readings'] as $r) if (($r['lemma'] ?? null) !== null) $lemmas[(string)$r['lemma']] = (string)($r['pos'] ?? '');
        // И сами слова: «дальше» разбор сводит к «далеко», а в данных хода урока — слово как есть.
        foreach (preg_split('/[^\p{L}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w) $lemmas[$w] ??= '';
        $do = $this->request(['text' => $text] + $sit, $lemmas);
        // Ответ на вопрос урока: всё, что не новая просьба учить.
        if ($do === null && ($state['mode'] ?? null) === 'quiz' && isset($state['q'])) {
            // «Хватит» посреди проверки — конец проверки; «нет» — может быть ответом, его не трогаем.
            if (array_diff_key(array_intersect_key($lemmas, $this->table('teach.stop')), ['нет' => 1]) !== [])
                return $this->out('stop', $this->line('quiz.end', ['right' => (string)$state['right'], 'all' => (string)$state['all']]) . ' ' . $this->line('stop'), ['mode' => 'done', 'offer' => 'quiz', 'topics' => $state['topics']]);
            // Встречный вопрос или новая задача — не ответ ученика: проверка кончается, реплика думается как обычно (E-53).
            if (str_contains($text, '?') || (preg_match('/\d/u', $text) && preg_match_all('/\p{L}{2,}/u', $text) > 4)) return $this->out('left', '', null);
            return $this->answer($text, $lemmas, $state);
        }
        if ($do === null && $state !== null && isset($state['offer'])) {
            if (str_contains($text, '?')) return $this->out('left', '', null);
            $step = $this->step($lemmas);
            if ($step === 'next') return $state['offer'] === 'quiz' ? $this->quizStart($state['topics'] ?? [], $state) : $this->next($state);
            if ($step === 'stop') return $this->out('stop', $this->line('stop'), ['offer' => $state['offer']] + $state);
            return null;
        }
        if ($do === null) return null;
        [$what, $topic] = $do;
        return match ($what) {
            'map' => $this->map(),
            'quiz' => $topic !== null ? $this->quizStart($this->quizTopics($topic, $state ?? []), $state ?? []) :
                ($state !== null && ($state['topics'] ?? []) !== [] ? $this->quizStart($state['topics'], $state) : $this->out('quiz_what', $this->line('quiz.what'), $state)),
            'course' => $topic === null ? $this->map() : ($this->domainOf($topic) !== null ? $this->course($topic) : $this->lesson($topic, [])),
            default => $topic === null ? null : $this->lesson($topic, []),
        };
    }

    // ── Просьба ────────────────────────────────────────────────────────────────────────────────────────────────

    /** Что просит человек: [действие, тема|null] или null. Тема — понятие картины мира или ['name' => …] незнакомого. */
    private function request(array $sit, array $lemmas): ?array
    {
        $verbs = $this->table('teach.verb');
        $acts = [];
        foreach ($lemmas as $l => $pos) if ($pos === 'VERB' && isset($verbs[$l])) $acts[] = $verbs[$l];
        $topic = $this->topic($sit);
        $mapWords = $this->table('teach.map');
        $mapWord = array_intersect_key($lemmas, $mapWords) !== [];
        // «Какие науки ты знаешь?», «чему ты можешь научить?»: вопрос без темы со словом карты или с глаголом учить.
        // Только о самой Рите: «какая наука изучает атомы?» — вопрос мышлению, а не карта.
        $toMe = array_filter($sit['nps'], fn($n) => ($n['concept'] ?? null) === 'ptr:addressee') !== [];
        if ($toMe && ($sit['qword'] ?? null) !== null && ($mapWord || in_array('course', $acts, true)) && ($topic === null || $this->isMapConcept($topic))) return ['map', null];
        if ($acts === []) return null;
        // Просьба учить — одно предложение: «Привет! Как дела? Реши задачу…» — разговор и задача, а не урок.
        if (count(preg_split('/[.!?…]+\s+(?=\S)/u', trim($sit['text'] ?? '')) ?: []) > 1) return null;
        // «Объясни, почему небо голубое», «объясни, как ты устроен» — вопрос мышлению; урок — без вопроса или «что такое».
        $q = $sit['qword'] ?? null;
        if ($q !== null && $q !== 'q:what' && !in_array('howto', $acts, true)) return null;
        if (in_array('quiz', $acts, true)) return ['quiz', $topic];
        if (in_array('course', $acts, true)) return ['course', $topic];
        if (in_array('lesson', $acts, true)) return ['lesson', $topic];
        // «Как решать квадратные уравнения?» — урок с примером; «расскажи подробно» — урок, иначе короткий ответ мышления.
        if (in_array('howto', $acts, true) && ($sit['qword'] ?? null) === 'q:how' && $topic !== null) return ['lesson', $topic];
        if (in_array('deep', $acts, true) && array_intersect_key($lemmas, $this->table('teach.deep')) !== [] && $topic !== null) return ['lesson', $topic];
        return null;
    }

    /** Тема просьбы: первое имя, которое не собеседник и не слово карты/урока. */
    private function topic(array $sit): ?array
    {
        // Слово в кавычках и есть тема: «объясни, что значит «иронизировать»» — не про «слово» и не про «значение».
        if (preg_match('/«([\p{L}-]+)»/u', (string)($sit['text'] ?? ''), $qm)) {
            $l = mb_strtolower($qm[1]);
            foreach ($this->word->analyze($l) as $a) if (($c = $this->world->findByName((string)$a['lemma'], [])) !== null) return ['id' => $c, 'name' => (string)$a['lemma']];
            return ['id' => null, 'name' => $l];
        }
        $skip = $this->table('teach.deep');
        foreach ($sit['nps'] as $n) {
            $head = $n['head'] ?? null;
            if (!is_string($head) || str_starts_with((string)($n['concept'] ?? ''), 'ptr:') || isset($skip[$head])) continue;
            // «Простыми словами», «в двух предложениях» — как объяснять, а не о чём.
            if ($n['prep'] === null && (array)($n['cases'] ?? []) === ['ins']) continue;
            $mods = array_values(array_filter(array_map(fn($m) => is_array($m) ? ($m['lemma'] ?? null) : $m, $n['mods'] ?? [])));
            $c = $this->world->findByName($head, $mods) ?? $this->world->findByName($head, []);
            if ($c === null && str_starts_with((string)($n['concept'] ?? ''), 'obj:')) $c = (string)$n['concept'];
            return $c !== null ? ['id' => $c, 'name' => trim(implode(' ', $mods) . ' ' . $head)] : ['id' => null, 'name' => trim(implode(' ', $mods) . ' ' . $head)];
        }
        return null;
    }

    /** «Науки», «области», «знания» — понятие самой карты, а не тема. */
    private function isMapConcept(array $topic): bool
    {
        $head = (string)(($topic['id'] !== null ? $this->world->concept($topic['id'])['head'] ?? null : null) ?? $topic['name']);
        return isset($this->table('teach.map')[$head]);
    }

    /** Ход урока: next | stop | null. «Не знаю» — не «нет». */
    private function step(array $lemmas): ?string
    {
        if (isset($lemmas['не'])) return isset($lemmas['знать']) || isset($lemmas['помнить']) ? null : 'stop';
        if (array_intersect_key($lemmas, $this->table('teach.stop')) !== []) return 'stop';
        if (array_intersect_key($lemmas, $this->table('teach.next')) !== []) return 'next';
        return null;
    }

    // ── Карта знаний ───────────────────────────────────────────────────────────────────────────────────────────

    private function map(): array
    {
        $rows = $this->mem->rows('SELECT * FROM rita_discipline ORDER BY parent, n');
        $groups = array_filter($rows, fn($r) => $r['parent'] === '');
        usort($groups, fn($a, $b) => $a['n'] <=> $b['n']);
        $lines = [$this->line('map.head')];
        foreach ($groups as $g) {
            $items = [];
            foreach ($rows as $d) if ($d['parent'] === $g['id']) $items[] = $d['title_ru'] . ' (' . $this->line('depth.' . $this->depth((string)$d['domain'])) . ')';
            $lines[] = $this->line('map.group', ['group' => $g['title_ru'], 'list' => implode(', ', $items)]);
        }
        $lines[] = $this->line('map.tail');
        return $this->out('map', implode("\n", $lines), null);
    }

    /** Глубина знания ветви: число понятий ветви и подветвей против порогов методики. */
    private function depth(string $domain): string
    {
        if ($domain === '') return 'none';
        $n = (int)$this->mem->value("SELECT COUNT(DISTINCT m.concept) FROM rita_domain_member m JOIN rita_domain d ON d.id = m.domain WHERE d.id = ? OR d.id LIKE ?", [$domain, $domain . '.%']);
        return $n >= (int)($this->method['know_well'] ?? 80) ? 'well' : ($n >= (int)($this->method['know_basics'] ?? 20) ? 'basics' : ($n > 0 ? 'little' : 'none'));
    }

    // ── Курс ───────────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Ветвь картины мира темы: понятие области (ботаника → dom:science.biology.botany) или название дисциплины карты
     * знаний («экономика» — хозяйство, а ветвь — экономическая наука: учить просят дисциплине).
     */
    private function domainOf(array $topic): ?string
    {
        $name = mb_strtolower(trim((string)($topic['name'] ?? '')));
        if ($name !== '' && ($d = $this->mem->value("SELECT domain FROM rita_discipline WHERE title_ru = ? AND domain <> '' ORDER BY n LIMIT 1", [$name])) !== null) return (string)$d;
        if ($topic['id'] === null) return null;
        $d = $this->mem->value('SELECT id FROM rita_domain WHERE concept = ? ORDER BY LENGTH(id) LIMIT 1', [$topic['id']]);
        return $d === null ? null : (string)$d;
    }

    private function course(array $topic): array
    {
        $dom = (string)$this->domainOf($topic);
        $topic['id'] = (string)($this->mem->value('SELECT concept FROM rita_domain WHERE id = ?', [$dom]) ?? $topic['id']);
        $members = array_column($this->mem->rows('SELECT DISTINCT m.concept FROM rita_domain_member m WHERE m.domain = ? OR m.domain LIKE ?', [$dom, $dom . '.%']), 'concept');
        $set = array_flip($members);
        $score = [];
        foreach ($members as $c) {
            if ($c === $topic['id'] || $this->world->concept($c) === null) continue;
            $ess = (int)$this->mem->value("SELECT COUNT(*) FROM rita_essence WHERE concept = ? AND kind IN ('essential', 'fact')", [$c]);
            if ($ess === 0) continue;   // учить нечему — в план не идёт
            $rel = (int)$this->mem->value('SELECT COUNT(*) FROM rita_relation WHERE subj = ?', [$c]);
            $kids = (int)$this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE rel = 'is_a' AND obj = ?", [$c]);
            // Сначала роды: тема, род которой тоже в области, идёт после него; затем — богаче знанием.
            $root = ($g = $this->world->genus($c)) === null || !isset($set[$g]) ? 1 : 0;
            $score[$c] = [$root, $kids, $ess + $rel];
        }
        uksort($score, fn($a, $b) => [$score[$b], $a] <=> [$score[$a], $b]);
        $plan = array_slice(array_keys($score), 0, (int)($this->method['course_topics'] ?? 6));
        $name = $this->mem->value("SELECT title_ru FROM rita_discipline WHERE domain = ? ORDER BY n LIMIT 1", [$dom]) ?? $this->speak->phrase($topic['id'], 'nom');
        if ($plan === []) return $this->out('course_empty', $this->line('course.empty', ['x' => $name]), null);
        $head = $this->line('course.head', ['x' => $this->cap($name), 'list' => implode(', ', array_map(fn($c) => $this->speak->phrase($c, 'nom'), $plan))]) . ' ' . $this->line('course.start');
        $first = $this->lesson(['id' => $plan[0], 'name' => $this->speak->phrase($plan[0], 'nom')], ['course' => $topic['id'], 'plan' => $plan, 'i' => 0]);
        $first['reply'] = $head . "\n\n" . $first['reply'];
        $first['kind'] = 'course';
        return $first;
    }

    // ── Урок ───────────────────────────────────────────────────────────────────────────────────────────────────

    private function lesson(array $topic, array $course): array
    {
        if ($topic['id'] === null || $this->world->concept($topic['id']) === null) return $this->out('unknown', $this->line('unknown', ['x' => $topic['name']]), null);
        $c = $topic['id'];
        $parts = [];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'teach.lesson' AND version = 1 ORDER BY n") as $p) {
            $text = $this->part((string)$p['key_name'], $c);
            if ($text !== '') $parts[] = ['part' => (string)$p['key_name'], 'when' => (string)$p['dir'], 'text' => $text];
        }
        $first = array_values(array_filter($parts, fn($p) => $p['when'] === 'first'));
        $rest = array_values(array_filter($parts, fn($p) => $p['when'] !== 'first'));
        // Порции: части подряд, пока порция не наберёт portion знаков, — не по строчке на каждое «дальше».
        $chunks = [];
        foreach ($rest as $p) {
            $k = count($chunks) - 1;
            if ($k >= 0 && mb_strlen($chunks[$k]) < (int)($this->method['portion'] ?? 300)) $chunks[$k] .= "\n" . $p['text'];
            else $chunks[] = $p['text'];
        }
        $state = $course + ['mode' => 'lesson', 'topic' => $c, 'rest' => $chunks, 'topics' => array_values(array_unique(array_merge($course['done'] ?? [], [$c])))];
        $reply = $this->line('lesson.head', ['x' => $this->cap($this->speak->phrase($c, 'nom'))]) . "\n" . implode(' ', array_column($first, 'text'));
        return $this->more($reply, $state, 'lesson');
    }

    /** Следующая порция урока, следующая тема курса или предложение проверки. */
    private function next(array $state): array
    {
        if (($state['rest'] ?? []) !== []) {
            $text = array_shift($state['rest']);
            return $this->more($text, $state, 'lesson');
        }
        if (isset($state['plan']) && $state['i'] + 1 < count($state['plan'])) {
            $i = $state['i'] + 1; $c = $state['plan'][$i];
            $r = $this->lesson(['id' => $c, 'name' => ''], ['course' => $state['course'], 'plan' => $state['plan'], 'i' => $i, 'done' => $state['topics'] ?? []]);
            $r['reply'] = $this->line('next.topic') . "\n\n" . $r['reply'];
            return $r;
        }
        return $this->out('lesson_end', $this->line(isset($state['plan']) ? 'course.end' : 'lesson.end'), ['offer' => 'quiz'] + $state);
    }

    /** Порция с хвостом «дальше?» или конец урока с предложением проверки. */
    private function more(string $reply, array $state, string $kind): array
    {
        if (($state['rest'] ?? []) !== [] || (isset($state['plan']) && $state['i'] + 1 < count($state['plan']))) return $this->out($kind, $reply . "\n\n" . $this->line('more'), ['offer' => 'next'] + $state);
        return $this->out($kind, $reply . "\n\n" . $this->line(isset($state['plan']) ? 'course.end' : 'lesson.end'), ['offer' => 'quiz'] + $state);
    }

    /** Часть урока из памяти; пусто — части нет. */
    private function part(string $part, string $c): string
    {
        $max = (int)($this->method['list_max'] ?? 6);
        $names = fn(array $ids) => implode(', ', array_slice(array_values(array_unique(array_filter(array_map(fn($x) => $this->name($x), $ids)))), 0, $max));
        switch ($part) {
            case 'place':
                $dom = $this->mem->value('SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY LENGTH(domain) DESC LIMIT 1', [$c]) ?? $this->domainOf(['id' => $c]);
                if ($dom === null) return '';
                $path = [];
                for ($d = (string)$dom; $d !== '' && count($path) < 6; ) {
                    $row = $this->mem->row('SELECT parent, concept FROM rita_domain WHERE id = ?', [$d]);
                    if ($row === null) break;
                    if ($row['parent'] !== null && $row['parent'] !== '' && ($row['concept'] ?? '') !== '' && $row['concept'] !== $c) array_unshift($path, $this->name((string)$row['concept']));
                    $d = (string)($row['parent'] ?? '');
                }
                $path = array_values(array_filter($path));
                return $path === [] ? '' : $this->line('place', ['path' => $this->cap(implode(' → ', $path))]);
            case 'essence':
                $rows = $this->mem->rows("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'essential' ORDER BY n LIMIT 2", [$c]);
                return implode(' ', array_map(fn($r) => $this->sentenceOf((string)$r['note_ru']), $rows));
            case 'need':
                $g = $this->world->genus($c);
                if ($g === null || $this->mem->value("SELECT COUNT(*) FROM rita_essence WHERE concept = ? AND kind = 'essential'", [$g]) == 0) return '';
                return $this->line('need', ['x' => $this->name($g)]);
            case 'facts':
                $rows = $this->mem->rows("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'fact' ORDER BY n LIMIT 3", [$c]);
                return implode(' ', array_map(fn($r) => $this->sentenceOf((string)$r['note_ru']), $rows));
            case 'parts':
                $l = $names(array_column($this->world->relations($c, 'has_part'), 'obj'));
                return $l === '' ? '' : $this->line('parts', ['list' => $l]);
            case 'purpose':
                $use = $names(array_column($this->world->relations($c, 'used_for'), 'obj'));
                $can = $names(array_column($this->world->relations($c, 'can'), 'obj'));
                return trim(($use !== '' ? $this->line('purpose', ['list' => $use]) : '') . ' ' . ($can !== '' ? $this->line('can', ['list' => $can]) : ''));
            case 'example':
                $out = [];
                foreach ($this->tasks($c, 'example') as $task) {
                    $sol = trim(($this->solve)($task));
                    if ($sol !== '' && preg_match('/\d/u', $sol)) $out[] = $this->line('example', ['task' => $task, 'solution' => $sol]);
                }
                return implode("\n", array_slice($out, 0, 2));
            case 'numbers':
                $rows = $this->mem->rows('SELECT title_ru, num, den, unit FROM rita_measure WHERE concept = ? ORDER BY param LIMIT 4', [$c]);
                return $rows === [] ? '' : $this->line('numbers', ['list' => implode('; ', array_map(fn($r) => "{$r['title_ru']} — " . $this->num((int)$r['num'], (int)$r['den']) . " {$r['unit']}", $rows))]);
            case 'history':
                $rows = $this->mem->rows('SELECT note_ru FROM rita_history WHERE concept = ? ORDER BY year, n LIMIT 3', [$c]);
                if ($rows === [] && ($d = $this->domainOf(['id' => $c])) !== null) $rows = $this->mem->rows('SELECT note_ru FROM rita_history WHERE domain = ? ORDER BY year, n LIMIT 3', [$d]);
                return $rows === [] ? '' : $this->line('history', ['list' => implode(' ', array_map(fn($r) => $this->sentenceOf((string)$r['note_ru']), $rows))]);
            case 'senses':
            case 'analogy':
                // Перекрёстные связи (RitaCross): смыслы слова в других слоях и одинаково устроенные явления других наук.
                $this->cross ??= new RitaCross($this->mem, $this->world);
                $want = $part === 'senses' ? 'family' : 'analogy';
                foreach ($this->cross->of($c) as $g) {
                    if ($g['kind'] !== $want) continue;
                    $items = array_map(function ($m) {
                        $ess = $this->mem->value("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'essential' ORDER BY n LIMIT 1", [$m['concept']]);
                        // Слой — названием дисциплины карты знаний («материаловедение»), иначе понятием области.
                        $where = (string)($this->mem->value('SELECT title_ru FROM rita_discipline WHERE domain = ? ORDER BY n LIMIT 1', ['dom:' . $m['layer']]) ?? '');
                        if ($where === '' && ($dom = $this->mem->value('SELECT concept FROM rita_domain WHERE id = ?', ['dom:' . $m['layer']])) !== null) $where = $this->name((string)$dom);
                        return ($where !== '' ? $where . ' — ' : '') . ($ess !== null ? rtrim((string)$ess, '.') : $this->name((string)$m['concept']));
                    }, array_slice($g['members'], 0, $max));
                    return $this->line($part, ['list' => implode('; ', $items), 'core' => $g['core']]);
                }
                return '';
            case 'kinds':
                $l = $names(array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND status IN ('kb', 'confirmed') ORDER BY n, subj LIMIT 12", [$c]), 'subj'));
                return $l === '' ? '' : $this->line('kinds', ['list' => $l]);
            case 'related':
                $l = $names($this->world->siblings($c, 4));
                return $l === '' ? '' : $this->line('related', ['list' => $l]);
        }
        return '';
    }

    // ── Проверка ───────────────────────────────────────────────────────────────────────────────────────────────

    /** Темы проверки: область — изученные в ней темы, затем самые богатые знанием; понятие — оно само. */
    private function quizTopics(array $topic, array $state = []): array
    {
        if ($topic['id'] === null) return [];
        if (($dom = $this->domainOf($topic)) === null) return [$topic['id']];
        $members = array_flip(array_column($this->mem->rows('SELECT DISTINCT concept FROM rita_domain_member WHERE domain = ? OR domain LIKE ?', [$dom, $dom . '.%']), 'concept'));
        $studied = array_values(array_filter($state['topics'] ?? [], fn($c) => isset($members[$c])));
        $rich = array_column($this->mem->rows("SELECT m.concept, COUNT(r.obj) k FROM rita_domain_member m JOIN rita_relation r ON r.subj = m.concept AND r.rel IN ('has_part', 'used_for', 'is_a')
            WHERE m.domain = ? OR m.domain LIKE ? GROUP BY m.concept ORDER BY k DESC, m.concept LIMIT 8", [$dom, $dom . '.%']), 'concept');
        return array_values(array_unique(array_merge($studied, $rich))) ?: [$topic['id']];
    }

    private function quizStart(array $topics, array $state): array
    {
        $qs = [];
        $kinds = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'teach.quiz' AND version = 1 ORDER BY n"), 'key_name');
        $len = (int)($this->method['quiz_len'] ?? 3);
        // Одна тема — вопросы разных видов по порядку teach.quiz; несколько — по вопросу на тему, вид по кругу.
        if (count($topics) === 1) {
            foreach ($kinds as $k) if (count($qs) < $len && ($q = $this->question($k, (string)$topics[0])) !== null) $qs[] = $q;
        } else foreach (array_values($topics) as $i => $c) {
            if (count($qs) >= $len) break;
            for ($j = 0; $j < count($kinds); $j++) if (($q = $this->question($kinds[($i + $j) % count($kinds)], (string)$c)) !== null) { $qs[] = $q; break; }
        }
        if ($qs === []) return $this->out('quiz_none', $this->line('quiz.none'), null);
        $q = array_shift($qs);
        return $this->out('quiz', $q['ask'], ['mode' => 'quiz', 'q' => $q, 'queue' => $qs, 'right' => 0, 'all' => 0, 'weak' => [], 'topics' => $topics]);
    }

    /** Вопрос вида $kind по понятию: текст, ожидаемые леммы или числа, ответ словами. */
    private function question(string $kind, string $c): ?array
    {
        $x = $this->name($c);
        $heads = fn(array $ids) => array_values(array_filter(array_map(fn($id) => $this->world->concept($id)['head'] ?? null, $ids)));
        switch ($kind) {
            case 'practice':
                foreach ($this->tasks($c, 'practice') as $task) {
                    $sol = ($this->solve)($task);
                    $nums = $this->answerNumbers($sol);
                    if ($nums !== []) return ['kind' => $kind, 'topic' => $c, 'ask' => $this->line('q.practice', ['task' => $task]), 'nums' => $nums, 'answer' => $sol];
                }
                return null;
            case 'genus':
                $g = $this->world->genus($c);
                if ($g === null) return null;
                $ess = $this->mem->value("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'essential' ORDER BY n LIMIT 1", [$c]);
                // Верно и главное слово определения: «уравнение — равенство с неизвестной…» → «равенство».
                $def = [];
                if ($ess !== null && preg_match('/—\s*(\p{L}+)/u', (string)$ess, $m)) foreach ($this->word->analyze(mb_strtolower($m[1])) as $a) if (($a['pos'] ?? '') === 'NOUN') $def[] = (string)$a['lemma'];
                return ['kind' => $kind, 'topic' => $c, 'ask' => $this->line('q.genus', ['x' => $x]), 'lemmas' => array_values(array_unique(array_merge($heads(array_slice($this->world->genera($c), 0, 2)), $def))),
                    'answer' => $ess !== null ? $this->sentenceOf((string)$ess) : $this->cap($x) . ' — ' . $this->name($g) . '.'];
            case 'part':
                $ids = array_column($this->world->relations($c, 'has_part'), 'obj');
                return $ids === [] ? null : ['kind' => $kind, 'topic' => $c, 'ask' => $this->line('q.part', ['x' => $x]), 'lemmas' => $heads($ids),
                    'answer' => $this->line('parts', ['list' => implode(', ', array_slice(array_filter(array_map(fn($i) => $this->name($i), $ids)), 0, 6))])];
            case 'purpose':
                $ids = array_column($this->world->relations($c, 'used_for'), 'obj');
                return $ids === [] ? null : ['kind' => $kind, 'topic' => $c, 'ask' => $this->line('q.purpose', ['x' => $x]), 'lemmas' => $heads($ids),
                    'answer' => $this->line('purpose', ['list' => implode(', ', array_slice(array_filter(array_map(fn($i) => $this->name($i), $ids)), 0, 6))])];
            case 'number':
                $r = $this->mem->row('SELECT title_ru, num, den, unit FROM rita_measure WHERE concept = ? ORDER BY param LIMIT 1', [$c]);
                return $r === null ? null : ['kind' => $kind, 'topic' => $c, 'ask' => $this->line('q.number', ['title' => $this->cap((string)$r['title_ru'])]),
                    'nums' => [(float)$r['num'] / max(1, (int)$r['den'])], 'answer' => $this->cap((string)$r['title_ru']) . ' — ' . $this->num((int)$r['num'], (int)$r['den']) . " {$r['unit']}."];
            case 'kind':
                $ids = array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND status IN ('kb', 'confirmed') ORDER BY n, subj LIMIT 12", [$c]), 'subj');
                return $ids === [] ? null : ['kind' => $kind, 'topic' => $c, 'ask' => $this->line('q.kind', ['x' => $x]), 'lemmas' => $heads($ids),
                    'answer' => $this->line('kinds', ['list' => implode(', ', array_slice(array_filter(array_map(fn($i) => $this->name($i), $ids)), 0, 6))])];
        }
        return null;
    }

    /** Ответ ученика: верно — по общей лемме или по всем числам ответа; «не знаю» — ответ из памяти. */
    private function answer(string $text, array $lemmas, array $state): array
    {
        $q = $state['q'];
        if (isset($lemmas['не']) && (isset($lemmas['знать']) || isset($lemmas['помнить'])) || array_intersect_key($lemmas, ['сдаваться' => 1]) !== []) $verdict = 'dunno';
        elseif (isset($q['nums'])) $verdict = $this->numbersMatch($text, $q['nums']) ? 'right' : 'wrong';
        else $verdict = array_intersect_key($lemmas, array_flip($q['lemmas'])) !== [] ? 'right' : 'wrong';
        $state['all']++;
        if ($verdict === 'right') $state['right']++;
        else $state['weak'][] = $q['topic'];
        $reply = $this->line($verdict, ['answer' => $q['answer']]);
        if ($state['queue'] !== []) {
            $state['q'] = array_shift($state['queue']);
            return $this->out('quiz', $reply . "\n\n" . $state['q']['ask'], $state);
        }
        $end = $this->line('quiz.end', ['right' => (string)$state['right'], 'all' => (string)$state['all']]);
        $weak = array_values(array_unique($state['weak']));
        $end .= ' ' . ($weak === [] ? $this->line('quiz.good') : $this->line('quiz.weak', ['list' => implode(', ', array_map(fn($c) => $this->name($c), $weak)), 'x' => $this->name($weak[0])]));
        return $this->out('quiz_end', $reply . "\n\n" . $end, ['mode' => 'done', 'topics' => $state['topics'], 'score' => [$state['right'], $state['all']], 'weak' => $weak]);
    }

    /** Числа ответа решателя: «x = 2; x = 3» → [2, 3]; «= 30» → [30]; дробь «5/6» — одно число. */
    private function answerNumbers(string $sol): array
    {
        $head = preg_match('/^Ответ:\s*([^.]+?)(?:\s—|\.\s|$)/u', $sol, $m) ? $m[1] : (preg_match('/=\s*([^.]+?)(?:\.|$)/u', $sol, $m2) ? $m2[1] : '');
        return $this->numbers($head);
    }

    private function numbers(string $s): array
    {
        $s = str_replace(['−', ','], ['-', '.'], $s);
        preg_match_all('/-?\d+(?:\.\d+)?(?:\s*\/\s*\d+)?/u', $s, $m);
        return array_map(function ($x) { if (str_contains($x, '/')) { [$a, $b] = array_map('floatval', explode('/', $x)); return $b != 0.0 ? $a / $b : $a; } return (float)$x; }, $m[0]);
    }

    private function numbersMatch(string $text, array $want): bool
    {
        $got = $this->numbers($text);
        $tol = (float)($this->method['number_tolerance'] ?? 0.05);
        foreach ($want as $w) {
            $ok = false;
            foreach ($got as $g) if (abs($g - $w) <= max(1e-9, abs($w) * $tol)) { $ok = true; break; }
            if (!$ok) return false;
        }
        return $want !== [];
    }

    // ── Общее ──────────────────────────────────────────────────────────────────────────────────────────────────

    /** Задачи по теме и её родам (математика — пример решателя). */
    private function tasks(string $c, string $kind): array
    {
        foreach (array_merge([$c], $this->world->genera($c)) as $x) {
            $rows = array_column($this->mem->rows("SELECT note_ru FROM rita_order WHERE tbl = 'teach.task' AND version = 1 AND key_name = ? AND dir = ? ORDER BY n", [$x, $kind]), 'note_ru');
            if ($rows !== []) return $rows;
        }
        return [];
    }

    private function name(string $id): string
    {
        if ($this->world->concept($id) === null) return '';
        try { return $this->speak->phrase($id, 'nom'); } catch (Throwable) { return (string)($this->world->concept($id)['head'] ?? ''); }
    }

    private function table(string $tbl): array
    {
        return $this->tables[$tbl] ??= array_column($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1', [$tbl]), 'dir', 'key_name');
    }

    private function line(string $key, array $v = []): string
    {
        $t = (string)($this->say[$key] ?? '');
        foreach ($v as $k => $x) $t = str_replace('{' . $k . '}', (string)$x, $t);
        return $t;
    }

    private function sentenceOf(string $s): string
    {
        $s = $this->cap(trim($s));
        return preg_match('/[.!?…]$/u', $s) ? $s : $s . '.';
    }

    private function cap(string $s): string { return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1); }

    private function num(int $num, int $den): string
    {
        $v = $den > 1 ? $num / $den : $num;
        return str_replace('.', ',', rtrim(rtrim(number_format($v, 4, '.', ' '), '0'), '.'));
    }

    private function out(string $kind, string $reply, ?array $state): array { return ['reply' => $reply, 'state' => $state, 'kind' => $kind]; }
}
