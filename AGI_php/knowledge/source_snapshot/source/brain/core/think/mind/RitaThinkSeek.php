<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaThinkSeekAnswer.php';
require_once __DIR__ . '/RitaThinkMedium.php';
require_once dirname(__DIR__, 3) . '/knowledge/research/RitaResearchVerify.php';

/**
 * Часть цикла мышления RitaThink: ответ с происхождением из графа утверждений исследования (Rita/ai-engineer/37 §4;
 * задача f10-4-1) и шлюз «пробел знаний» (задача f10-4-3). Собирает rita-answer/1 по пробелу знания — главное по (s, c),
 * оговорки, альтернативы, блок источников и фразы происхождения; сам алгоритм — в RitaThinkSeekAnswer, здесь точка входа
 * цикла, шлюз и след.
 *
 * Шлюз «пробел знаний»: ход мышления ответил общим «связи нет» (виды пробелов — данные research.seek.gap_kinds), вопрос —
 * о понятии картины мира. Вместо голого «не знаю» шлюз заводит пробел исследования через порт research, собирает ответ
 * rita-answer/1 и запускает план Ф10-L1 (rita-plan/1, шаблон вида задачи research — Rita/brain/core/think/plan): «что я
 * знаю → найти → прочитать → сверить → свести → ответить». Найденное отвечается с происхождением, пустой пробел — планом
 * поиска и проверки, и «не знаю» без варианта и плана не выпускается. Включатель слоя — guard seek; слова и правила —
 * данные Rita/kb/99-research-answer.sql, в PHP только порядок работы. Запуск самого поиска и чтения — Ф10-L2, экзамен
 * «нет не знаю» — f10-4-4.
 */
trait RitaThinkSeek
{
    /** Последний ответ исследования этой реплики: rita-answer/1, план Ф10-L1 rita-plan/1 и паспорт пробела. */
    private ?array $lastSeek = null;

    /** Другие значения слова с последнего поиска: заглавия страниц «X (уточнение)», кроме прочитанной. */
    private array $seekOthers = [];

    /** В последней реплике было угаданное слово (разбор только по правилу, не по словарю): «графен» → «графенный». */
    private bool $seekGuessed = false;

    /**
     * Ответ rita-answer/1 из графа утверждений пробела. Публичная точка входа: цикл мышления, вход api и проверки
     * зовут её по идентификатору пробела; ничего в память не пишется.
     */
    public function seekAnswer(string $gapId, array $opts = []): array
    {
        $answer = (new RitaThinkSeekAnswer($this->mem))->build($gapId, $opts);
        $main = is_array($answer['main'] ?? null) ? $answer['main'] : null;
        $refusal = is_array($answer['refusal'] ?? null) ? $answer['refusal'] : null;
        $this->trace->step('seek', 'seek.answer@1', 'gap=' . $gapId . ' provenance=' . (string)($answer['provenance'] ?? 'none')
            . ' c=' . (string)($answer['confidence'] ?? 0) . ' main=' . ($main === null ? '-' : (string)$main['claim_id'])
            . ' low=' . (($answer['low_confidence'] ?? false) ? '1' : '0') . ' plan=' . count((array)($answer['plan'] ?? []))
            . ' search=' . (($answer['search_allowed'] ?? true) ? '1' : '0') . ' refusal=' . ($refusal === null ? '-' : (string)$refusal['code']));
        return $answer;
    }

    /**
     * Шлюз «пробел знаний» (f10-4-3): ход не знает, а вопрос — общее «связи нет» о понятии картины мира. Вместо «не
     * знаю» заводится пробел исследования, собирается ответ с происхождением и запускается план Ф10-L1. Возвращает
     * список заменяющих утверждений (одно mind_text) или null, если это не пробел знаний (шлюз выключен, вопрос
     * разобран другими ходами, знание есть, тема другая).
     *
     * options: search_allowed (по умолчанию true) и refusal — код отказа искать; их выставляет вызывающая сторона
     * (запрет человека, нет сети, опасный вопрос) и передаёт в сборку ответа.
     */
    private function seekGap(array $claims, array $sit, array $facts, array $opts = []): ?array
    {
        if (!$this->frame()->on('seek')) return null;
        if (($sit['qword'] ?? null) === null && ($sit['qmark'] ?? 'no') !== 'yes') return null;
        // Только общее «связи нет»: у особых ходов (определение, поле, умение, счёт, сцена) своё незнание со своим планом.
        $silent = ['offer', 'ritual', 'corrected', 'not_parsed', 'clarify_gap'];
        $body = [];
        foreach ($claims as $c) if (is_array($c) && !in_array((string)($c['kind'] ?? ''), $silent, true)) $body[] = $c;
        if ($body === []) return null;
        $allowed = $this->seekList('gap_kinds');
        if ($allowed === []) return null;
        foreach ($body as $c) {
            if (!in_array((string)($c['status'] ?? ''), ['unknown', 'hypothesis'], true)) return null;
            if (!in_array((string)($c['kind'] ?? ''), $allowed, true)) return null;
        }
        $subject = null;
        foreach ($body as $c) {
            $t = $c['roles']['theme'] ?? null;
            if (is_string($t) && $t !== '' && $t !== self::SELF && !str_starts_with($t, 'ptr:') && !str_starts_with($t, 'lex:')) { $subject = $t; break; }
        }
        if ($subject === null) return null;
        $gapId = ''; $answer = []; $plan = [];
        try {
            $gap = $this->portCall('research', ['action' => 'intake', 'payload' => [
                'subject' => $subject, 'context' => mb_substr($this->rawText, 0, 400),
                'created_from' => ['kind' => 'think', 'ref' => 'rita_think']]]);
            $gapId = is_array($gap) ? (string)($gap['id'] ?? '') : '';
            if ($gapId === '') return null;
            $plan = $this->seekPlan($subject);
            $word = str_contains($subject, ':') ? ($this->word->lemmaOf($subject) ?? '') : $subject;
            if ($word !== '' && ($opts['search_allowed'] ?? true) !== false) $this->seekRun($gapId, $word, [$word]);
            $answer = (new RitaThinkSeekAnswer($this->mem))->build($gapId, $this->seekOptions($opts) + $this->seekMainKinds());
        } catch (Throwable) {
            // Пробел исследования недоступен (нет таблиц порта) — прежний честный ответ остаётся, шлюз молчит.
            return null;
        }
        $text = $this->seekSpeech($answer, $plan);
        if ($text === '') return null;
        $answer = $this->seekPlanTrace($answer, $plan);
        $this->trace->step('seek', 'seek.gap@1', 'gap=' . $gapId . ' steps=' . count((array)($plan['steps'] ?? []))
            . ' blocks=' . count((array)($answer['blocks'] ?? [])) . ' trace=' . count((array)($answer['trace'] ?? []))
            . ' main=' . (is_array($answer['main'] ?? null) ? '1' : '0'));
        $this->lastSeek = ['schema' => 'rita-answer/1', 'gap_id' => $gapId, 'subject' => $subject, 'plan' => $plan,
            'answer' => $answer, 'trace' => (array)($answer['trace'] ?? [])];
        return [[
            'kind' => 'mind_text', 'roles' => ['theme' => $subject],
            'values' => ['text' => $text, 'seek_gap' => $gapId], 'rel' => null, 'polarity' => '+', 'quant' => '',
            'status' => is_array($answer['main'] ?? null) ? 'hypothesis' : 'unknown', 'proof' => ['rita_research_gap:' . $gapId],
        ]];
    }

    /**
     * Шлюз «вопрос без ответа» (L-291m): вопрос не понят или понят без сведений (незнакомое слово «фуллерен», «не
     * поняла реплику», пустая сцена) — Рита ищет до того, как переспросить. Темы берутся разбором слов реплики
     * (незнакомые слова и существительные; глаголы-намерения добавляют тему по данным: «стоить» → «цена»), поиск
     * идёт по открытым источникам (research.search), из вступлений найденных страниц извлекаются утверждения, они
     * сверяются и собираются в ответ с происхождением. Ничего не найдено — null: остаётся прежний путь (уточнение).
     */
    private function seekAsk(array $claims, array $sit, array $facts, array $opts = []): ?array
    {
        if (!$this->frame()->on('seek') || ($opts['search_allowed'] ?? true) === false) return null;
        $raw = trim($this->rawText);
        if ($raw === '' || !(str_ends_with($raw, '?') || ($sit['qword'] ?? null) !== null)) return null;
        $kinds = $this->seekList('ask_kinds');
        $silent = $this->seekList('ask_silent');
        $body = [];
        foreach ($claims as $c) if (is_array($c) && !in_array((string)($c['kind'] ?? ''), $silent, true)) $body[] = $c;
        $guessProof = $this->seekList('guess_proof');
        $needGuess = false;
        foreach ($body as $c) {
            // Ответ по угаданному слову («графен» разобран правилом как «графенный»): ищем, если слово только угадано.
            if ($this->seekIsGuess($c, $guessProof)) { $needGuess = true; continue; }
            if ((string)($c['status'] ?? '') !== 'unknown' || !in_array((string)($c['kind'] ?? ''), $kinds, true)) return null;
            // Свойство предмета сцены: ищем, только если предмет в сцене не найден (тема пуста), иначе — вопрос о сцене.
            if (str_starts_with((string)$c['kind'], 'scene_') && trim((string)($c['roles']['theme'] ?? '')) !== '') return null;
        }
        $terms = $this->seekTerms($raw);
        // Продолжение о найденном («Из чего он состоит?» после графена, L-301m): своих тем нет — тема разговора,
        // если это слово найденного, а не понятие картины мира.
        $focus = is_string($opts['focus'] ?? null) ? trim((string)$opts['focus']) : '';
        $followUp = false;
        if ($terms === [] && $focus !== '' && !str_contains($focus, ':')) { $terms = [$focus]; $followUp = true; }
        if ($terms === [] || ($needGuess && !$this->seekGuessed)) return null;
        $subject = $terms[0];
        $medium = new RitaThinkMedium($this->mem, $this->word);
        $ctxs = $medium->contexts($raw, $this->seekList('context_preps'), $subject);
        $stems = $medium->stems($ctxs, (int)$this->seekWord('stem_len', '5'));
        $extra = array_values(array_unique(array_map(static fn(array $c): string => (string)$c['lemma'], $ctxs)));
        try {
            $gap = $this->portCall('research', ['action' => 'intake', 'payload' => [
                'subject' => $subject, 'context' => mb_substr($raw, 0, 400), 'created_from' => ['kind' => 'think', 'ref' => 'rita_think']]]);
            $gapId = is_array($gap) ? (string)($gap['id'] ?? '') : '';
            $general = $followUp || !in_array((string)($facts['query'] ?? ''), $this->seekList('define_queries'), true);
            if ($gapId === '' || (($followUp || $this->seekRun($gapId, $subject, $terms, $stems, false, $extra) === 0) && $this->seekModel($gapId, $subject, $raw, $general, $followUp) === 0)) return null;
            $answer = (new RitaThinkSeekAnswer($this->mem))->build($gapId, $this->seekOptions($opts) + $this->seekMainKinds());
        } catch (Throwable $e) {
            $this->trace->step('seek', 'seek.ask@1', 'fail=' . mb_substr($e->getMessage(), 0, 120));
            return null;
        }
        if (!is_array($answer['main'] ?? null)) return null;
        $plan = $this->seekPlan($subject);
        $text = $this->seekSpeech($answer, $plan);
        if ($text === '') return null;
        $text = $this->seekWithOthers(mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1));
        $answer = $this->seekPlanTrace($answer, $plan);
        $this->trace->step('seek', 'seek.ask@1', 'gap=' . $gapId . ' terms=' . implode(',', $terms)
            . ' blocks=' . count((array)($answer['blocks'] ?? [])) . ' c=' . (string)($answer['confidence'] ?? 0));
        $this->lastSeek = ['schema' => 'rita-answer/1', 'gap_id' => $gapId, 'subject' => $subject, 'plan' => $plan,
            'answer' => $answer, 'trace' => (array)($answer['trace'] ?? [])];
        return [[
            // Тема разговора — предмет определения или продолжения; ответ на общий вопрос («почему …») темы не задаёт,
            // иначе следующая реплика («Если знаю, расскажу») привязалась бы к слову вопроса.
            'kind' => 'mind_text', 'roles' => ['theme' => ($general ?? false) && !$followUp ? '' : $subject],
            'values' => ['text' => $text, 'seek_gap' => $gapId], 'rel' => null, 'polarity' => '+', 'quant' => '',
            // Происхождение и уверенность уже сказаны в тексте; статус hypothesis добавил бы речи второе «наверное».
            'status' => 'known', 'proof' => ['rita_research_gap:' . $gapId],
        ]];
    }

    /**
     * Исполнение плана поиска для пробела: search → вступления страниц → извлечение утверждений → сверка. Возвращает
     * число извлечённых утверждений. Найденное живёт во временном контуре исследования (П-246), картина мира не меняется.
     * Страница берётся, только если её заголовок — одна из тем (иначе «Фуллер» ответил бы на «фуллерен», а запись
     * теста «Арматура» — на любой вопрос без сети).
     */
    private function seekRun(string $gapId, string $subject, array $terms, array $stems = [], bool $needMedium = false, array $extra = []): int
    {
        $this->seekOthers = [];
        $providers = $this->seekList('providers');
        $found = $this->portCall('research.search', ['action' => 'search', 'payload' => [
            // Запрос — тема со словами среды («циклон промышленность»): поиск сам выводит страницы нужного значения.
            'frame' => ['subject' => trim($subject . ' ' . implode(' ', $extra)), 'terms' => array_merge([$subject], $extra), 'question' => mb_substr($this->rawText, 0, 400)],
            'providers' => $providers === [] ? ['wikipedia-ru'] : $providers, 'lang' => 'ru',
            'limit' => (int)$this->seekWord('search_limit', '5'), 'max_queries' => (int)$this->seekWord('max_queries', '1')]]);
        $readN = (int)$this->seekWord('read_n', '2');
        $docs = [];
        // Сначала страницы, чей заголовок начинается с темы целиком; по основе — только если точных нет.
        $results = array_values(array_filter((array)($found['results'] ?? []), 'is_array'));
        $pick = array_values(array_filter($results, fn(array $r): bool => $this->seekRelevant((string)($r['title'] ?? ''), $terms, true)));
        if ($pick === []) $pick = array_values(array_filter($results, fn(array $r): bool => $this->seekRelevant((string)($r['title'] ?? ''), $terms, false)));
        $disambig = $this->seekWord('disambig', '');
        $pick = array_values(array_filter($pick, fn(array $r): bool => $disambig === '' || !str_contains(mb_strtolower((string)($r['title'] ?? '')), mb_strtolower($disambig))));
        // Среда вопроса (RitaThinkMedium): вступления кандидатов читаются все, страницы среды — первыми; если среда
        // обязательна (знакомое понятие из другой среды), страницы без слов среды не берутся.
        $cand = [];
        $limit = $stems === [] ? $readN : max($readN, (int)$this->seekWord('search_limit', '5'));
        $introMin = (int)$this->seekWord('intro_min', '40');
        foreach ($pick as $i => $r) {
            if (count($cand) >= $limit) break;
            $intro = $this->portCall('research.search', ['action' => 'intro', 'payload' => ['provider_id' => (string)($r['provider_id'] ?? ''),
                'title' => (string)($r['title'] ?? ''), 'snippet' => (string)($r['snippet'] ?? '')]]);
            $text = trim((string)($intro['text'] ?? ''));
            $loc = (string)($r['locator'] ?? '');
            // Страница-список значений («Пласт:») — не определение.
            if ($text === '' || $loc === '' || mb_strlen($text) < $introMin || str_ends_with($text, ':')) continue;
            $hay = mb_strtolower((string)($r['title'] ?? '') . ' ' . $text);
            $score = 0;
            foreach ($stems as $st) if (str_contains($hay, $st)) $score++;
            if ($needMedium && $score === 0) continue;
            $cand[] = ['score' => $score, 'i' => $i, 'r' => $r, 'text' => $text, 'loc' => $loc];
        }
        usort($cand, static fn(array $a, array $b): int => ($b['score'] <=> $a['score']) ?: ($a['i'] <=> $b['i']));
        foreach (array_slice($cand, 0, $readN) as $c) {
            $r = $c['r'];
            $docs[] = ['source_id' => 'src-' . substr(hash('sha1', $c['loc']), 0, 16), 'locator' => $c['loc'], 'title' => (string)($r['title'] ?? ''),
                'text' => $c['text'], 'source_kind' => (string)($r['kind'] ?? ''), 'origin_kind' => 'secondary'];
        }
        // Другие значения: страницы «X (уточнение)» из найденного, кроме прочитанной первой.
        $read = $docs === [] ? '' : (string)$docs[0]['title'];
        $maxSenses = (int)$this->seekWord('max_senses', '3');
        foreach ($pick as $r) {
            $t = (string)($r['title'] ?? '');
            if ($t === '' || $t === $read || !str_contains($t, '(') || count($this->seekOthers) >= $maxSenses) continue;
            $this->seekOthers[] = $t;
        }
        $this->trace->step('seek', 'seek.search@1', 'found=' . count((array)($found['results'] ?? [])) . ' read=' . count($docs));
        if ($docs === []) return 0;
        $x = $this->portCall('research.search', ['action' => 'extract', 'payload' => ['gap_id' => $gapId, 'subject' => $subject, 'documents' => $docs]]);
        $n = count((array)($x['claims'] ?? []));
        if ($n > 0) {
            try { (new RitaResearchVerify($this->mem))->verify(['gap_id' => $gapId]); }
            catch (Throwable) { /* сверка недоступна — ответ соберётся по свидетельствам без неё */ }
        }
        $this->trace->step('seek', 'seek.extract@1', 'docs=' . count($docs) . ' claims=' . $n);
        return $n;
    }

    /** Темы поиска из реплики: незнакомые слова, затем существительные (леммы), затем темы намерений (данные). */
    private function seekTerms(string $raw): array
    {
        $keep = $this->seekList('term_pos');
        $intent = [];
        foreach ($this->seekList('intent_terms') as $pair) {
            [$verb, $term] = array_pad(explode(':', $pair, 2), 2, '');
            if ($verb !== '' && $term !== '') $intent[$verb] = $term;
        }
        $unknown = []; $nouns = []; $extra = [];
        $this->seekGuessed = false;
        preg_match_all('/[\p{L}]+(?:-[\p{L}]+)*/u', mb_strtolower($raw), $m);
        foreach ($m[0] as $w) {
            if (mb_strlen($w) < 3) continue;
            $an = $this->word->analyze($w);
            if ($an === []) { if (!in_array($w, $unknown, true)) $unknown[] = $w; continue; }
            // Слово разобрано только правилом и в другую лемму («графен» → «графенный»): для поиска оно незнакомое.
            $ruleOnly = true;
            foreach ($an as $a) if ((string)($a['status'] ?? '') !== 'rule' || (string)($a['lemma'] ?? '') === $w) { $ruleOnly = false; break; }
            if ($ruleOnly) { $this->seekGuessed = true; if (!in_array($w, $unknown, true)) $unknown[] = $w; continue; }
            foreach ($an as $a) {
                $lemma = (string)($a['lemma'] ?? '');
                if (isset($intent[$lemma]) && !in_array($intent[$lemma], $extra, true)) $extra[] = $intent[$lemma];
            }
            foreach ($an as $a) {
                if (in_array((string)($a['pos'] ?? ''), $keep === [] ? ['NOUN'] : $keep, true)) {
                    $lemma = (string)$a['lemma'];
                    if (!in_array($lemma, $nouns, true)) $nouns[] = $lemma;
                    break;
                }
            }
        }
        return array_slice(array_values(array_unique(array_merge($unknown, $nouns, $extra))), 0, (int)$this->seekWord('max_terms', '3'));
    }

    /**
     * Заголовок страницы — о теме (без ударений, ё → е). Точно: заголовок начинается с темы целиком на границе слова.
     * По основе: первое слово заголовка и тема имеют общую основу и почти равную длину (форма незнакомого слова).
     */
    private function seekRelevant(string $title, array $terms, bool $exact): bool
    {
        $flat = static fn(string $x): string => str_replace("\u{451}", "\u{435}", mb_strtolower(trim(str_replace(["\u{301}", "\u{300}"], '', $x))));
        $t = $flat($title);
        $stemLen = (int)$this->seekWord('stem_len', '5');
        foreach ($terms as $term) {
            $w = $flat((string)$term);
            if ($w === '') continue;
            $stem = mb_strlen($w) > $stemLen + 1 ? mb_substr($w, 0, $stemLen) : $w;
            if ($exact) {
                // Заголовок — сама тема или тема с уточнением в скобках («Циклон (пылеуловитель)»), не «Циклон Б».
                if (str_starts_with($t, $w)) { $rest = mb_substr($t, mb_strlen($w)); if ($rest === '' || str_starts_with($rest, ' (')) return true; }
                continue;
            }
            $first = (string)(preg_split('/[\s,(]+/u', $t)[0] ?? '');
            if (str_starts_with($first, $stem) && abs(mb_strlen($first) - mb_strlen($w)) <= 2) return true;
        }
        return false;
    }

    /**
     * Шлюз «среда вопроса» (L-298m, D-477m): вопрос о знакомом понятии с уточнением среды («циклон в промышленности»),
     * а среда понятия в картине мира другая (циклон — география, промышленность — изделие). Знание из чужой среды не
     * отвечает: Рита ищет значение в среде вопроса (страница со словами среды), а не найдя — говорит, какое значение
     * знает сама и что спрошенное — другое. Среды пересекаются или уточнения нет — null, ответ остаётся прежним.
     */
    private function seekMedium(array $claims, array $sit, array $facts, array $opts = []): ?array
    {
        if (!$this->frame()->on('seek')) return null;
        $raw = trim($this->rawText);
        if ($raw === '' || !(str_ends_with($raw, '?') || ($sit['qword'] ?? null) !== null)) return null;
        $silent = $this->seekList('ask_silent');
        $concept = null;
        foreach ($claims as $c) {
            if (!is_array($c) || in_array((string)($c['kind'] ?? ''), $silent, true)) continue;
            if ((string)($c['status'] ?? '') !== 'known') return null;
            $t = $c['roles']['theme'] ?? null;
            if (!is_string($t) || !str_starts_with($t, 'obj:')) return null;
            if ($concept !== null && $concept !== $t) return null;
            $concept = $t;
        }
        if ($concept === null) return null;
        $medium = new RitaThinkMedium($this->mem, $this->word);
        $lemma = $this->word->lemmaOf($concept) ?? $medium->conceptName($concept);
        if ($lemma === '') return null;
        $contexts = $medium->contexts($raw, $this->seekList('context_preps'), $lemma);
        if ($contexts === []) return null;
        $own = $medium->narrow($medium->conceptDomains($concept));
        $asked = array_values(array_unique(array_merge(...array_map(static fn(array $c): array => (array)$c['domains'], $contexts))));
        if ($own === [] || $medium->overlap($own, $asked)) return null;
        $ctx = $contexts[0];
        $genus = $medium->genusOf($concept);
        $domC = $medium->domainConcept($own[0]);
        $vars = ['word' => $lemma, 'context' => (string)$ctx['phrase'],
            'genus' => $genus !== null ? $this->speak->phrase($genus, 'nom') : '',
            'domain' => $domC !== null ? $this->speak->phrase($domC, 'nom') : ''];
        $this->trace->step('seek', 'seek.medium@1', 'concept=' . $concept . ' own=' . implode(',', $own) . ' asked=' . implode(',', $asked));
        $gapId = ''; $answer = null;
        if (($opts['search_allowed'] ?? true) !== false) {
            try {
                $gap = $this->portCall('research', ['action' => 'intake', 'payload' => [
                    'subject' => $lemma, 'context' => mb_substr($raw, 0, 400), 'created_from' => ['kind' => 'think', 'ref' => 'rita_think']]]);
                $gapId = is_array($gap) ? (string)($gap['id'] ?? '') : '';
                $stems = $medium->stems($contexts, (int)$this->seekWord('stem_len', '5'));
                if ($gapId !== '' && ($this->seekRun($gapId, $lemma, [$lemma], $stems, true, [(string)$ctx['lemma']]) > 0 || $this->seekModel($gapId, $lemma, $raw, false, false) > 0))
                    $answer = (new RitaThinkSeekAnswer($this->mem))->build($gapId, $this->seekOptions($opts) + $this->seekMainKinds());
            } catch (Throwable $e) {
                $this->trace->step('seek', 'seek.medium@1', 'fail=' . mb_substr($e->getMessage(), 0, 120));
            }
        }
        $found = is_array($answer) && is_array($answer['main'] ?? null) ? $this->seekSpeech($answer, []) : '';
        $lead = $this->seekFill($this->seekWord($found !== '' ? 'medium_split' : 'medium_none', ''), $vars);
        $text = trim($lead . ($found !== '' ? ' ' . mb_strtoupper(mb_substr($found, 0, 1)) . mb_substr($found, 1) : ''));
        if ($text === '') return null;
        $text = mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
        if ($found !== '') {
            $this->lastSeek = ['schema' => 'rita-answer/1', 'gap_id' => $gapId, 'subject' => $lemma, 'plan' => [],
                'answer' => $answer, 'trace' => (array)($answer['trace'] ?? [])];
        }
        return [[
            // Тема — слово, а не понятие чужой среды: иначе ход добавит «Рассказать о нём подробнее?» о другом значении.
            'kind' => 'mind_text', 'roles' => ['theme' => $lemma],
            'values' => ['text' => $text] + ($found !== '' ? ['seek_gap' => $gapId] : []), 'rel' => null, 'polarity' => '+', 'quant' => '',
            'status' => 'known', 'proof' => $found !== '' ? ['rita_research_gap:' . $gapId] : ['rita_domain_member:' . $concept],
        ]];
    }

    /**
     * Спросить локальную модель (Алиса и другие строки rita_search_model из данных research.seek.models), когда
     * источники ничего не дали. Ответ — предложение модели (model_proposal, не доказательство): пишется в граф
     * пробела и произносится «Алиса предполагает, что … — я это не проверяла». Модель сказала «не знаю» — ответа нет.
     * Возвращает число принятых предложений.
     */
    private function seekModel(string $gapId, string $subject, string $question, bool $general = false, bool $followUp = false): int
    {
        $models = $this->seekList('models');
        // Модель в разговоре — только живая (RITA_MODEL=on или RITA_NET=on): запись теста default отвечала бы на любой
        // вопрос («почему трава зелёная?» → «нужны паспортные давление…»).
        $live = strtolower((string)getenv('RITA_NET')) === 'on' || strtolower((string)getenv('RITA_MODEL')) === 'on';
        if ($models === [] || !$live) return 0;
        // Вопрос «что такое» — просьба об определении; любой другой («почему», «сколько», «кто») уходит модели целиком,
        // с просьбой проверить посылку (L-304m, L-306m); продолжение — с предметом разговора.
        $tpl = $followUp ? 'model_prompt_follow' : ($general ? 'model_prompt_q' : 'model_prompt');
        $r = $this->portCall('research.search', ['action' => 'ask', 'payload' => ['gap_id' => $gapId, 'question' => $question,
            'frame' => ['subject' => $subject, 'terms' => [$subject], 'question' => $question], 'models' => $models,
            'prompt' => $this->seekFill($this->seekWord($tpl, $this->seekWord('model_prompt', '{question}')), ['question' => $question, 'subject' => $subject]),
            'system' => $this->seekWord('model_system', '')]]);
        $n = 0;
        $unknown = $this->seekWord('model_unknown', '');
        foreach ((array)($r['answers'] ?? []) as $a) {
            $claim = mb_strtolower((string)($a['claim'] ?? ''));
            if ($claim === '') continue;
            // Голое «не знаю» — предложения нет; «не знаю, так как нужно знать диаметр…» — ответ: чего не хватает (D-479m).
            if ($unknown !== '' && preg_match('/' . $unknown . '/u', $claim) && mb_strlen($claim) <= (int)$this->seekWord('model_unknown_max', '40')) continue;
            $n++;
        }
        $this->trace->step('seek', 'seek.model@1', 'models=' . implode(',', $models) . ' answered=' . (int)($r['answered'] ?? 0) . ' accepted=' . $n
            . ' say=' . mb_substr(str_replace("\n", ' ', (string)($r['answers'][0]['claim'] ?? '')), 0, 160));
        return $n;
    }

    /**
     * Готовый ответ «не знаю» входа диалога (автор книги и др. — данные research.seek.gate_seek): прежде него — поиск и
     * модель. → текст ответа или null (готовая фраза остаётся).
     */
    private function seekGateText(string $kind, string $text): ?string
    {
        if (!in_array($kind, $this->seekList('gate_seek'), true)) return null;
        $prev = $this->rawText;
        $this->rawText = mb_substr($text, 0, 2000);
        try {
            $claims = $this->seekAsk([['kind' => 'gate_' . $kind, 'roles' => [], 'values' => [], 'status' => 'unknown', 'proof' => []]],
                ['qword' => 'who', 'qmark' => str_contains($text, '?') ? 'yes' : 'no'], ['query' => $kind], []);
        } catch (Throwable) { $claims = null; }
        if ($claims === null) { $this->rawText = $prev; return null; }
        return (string)($claims[0]['values']['text'] ?? '') ?: null;
    }

    /**
     * Шлюз «признак предмета» (L-304m): вопрос о предмете с признаком («кто изобрёл вечный двигатель?»), а ответ
     * картины мира — о предмете без признака (двигатель вообще) и такого понятия с признаком нет. Ответ о другом предмете
     * не выпускается: вопрос уходит в поиск и модели целиком. Виды вопросов — данные research.seek.modifier_queries.
     */
    private function seekModifier(array $claims, array $sit, array $facts, array $opts = []): ?array
    {
        if (!$this->frame()->on('seek') || !in_array((string)($facts['query'] ?? ''), $this->seekList('modifier_queries'), true)) return null;
        $concept = null;
        foreach ($claims as $c) {
            $t = is_array($c) ? ($c['roles']['theme'] ?? null) : null;
            if (is_string($t) && str_starts_with($t, 'obj:')) { $concept = $t; break; }
        }
        if ($concept === null) return null;
        $medium = new RitaThinkMedium($this->mem, $this->word);
        $phrase = $medium->modifierMismatch($this->rawText, $concept);
        if ($phrase === null) return null;
        $this->trace->step('seek', 'seek.modifier@1', 'concept=' . $concept . ' asked=' . $phrase);
        try {
            $gap = $this->portCall('research', ['action' => 'intake', 'payload' => [
                'subject' => $phrase, 'context' => mb_substr($this->rawText, 0, 400), 'created_from' => ['kind' => 'think', 'ref' => 'rita_think']]]);
            $gapId = is_array($gap) ? (string)($gap['id'] ?? '') : '';
            if ($gapId === '' || ($this->seekRun($gapId, $phrase, [$phrase]) === 0 && $this->seekModel($gapId, $phrase, $this->rawText, true) === 0)) return null;
            $answer = (new RitaThinkSeekAnswer($this->mem))->build($gapId, $this->seekOptions($opts) + $this->seekMainKinds());
        } catch (Throwable) { return null; }
        if (!is_array($answer['main'] ?? null)) return null;
        $text = $this->seekSpeech($answer, []);
        if ($text === '') return null;
        $this->lastSeek = ['schema' => 'rita-answer/1', 'gap_id' => $gapId, 'subject' => $phrase, 'plan' => [], 'answer' => $answer, 'trace' => (array)($answer['trace'] ?? [])];
        return [['kind' => 'mind_text', 'roles' => ['theme' => $phrase], 'values' => ['text' => mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1), 'seek_gap' => $gapId],
            'rel' => null, 'polarity' => '+', 'quant' => '', 'status' => 'known', 'proof' => ['rita_research_gap:' . $gapId]]];
    }

    /** Утверждение — ответ по угаданному слову (доказательство с приставкой из данных research.seek.guess_proof). */
    private function seekIsGuess(array $c, array $prefixes): bool
    {
        if ($prefixes === [] || (string)($c['status'] ?? '') !== 'derived') return false;
        foreach ((array)($c['proof'] ?? []) as $p) foreach ($prefixes as $x) if (str_starts_with((string)$p, $x)) return true;
        return false;
    }

    /** Ответ с другими значениями слова: «Есть и другие значения: …» (шаблон данных). */
    private function seekWithOthers(string $text): string
    {
        if ($this->seekOthers === []) return $text;
        if (!preg_match('/[.!?]$/u', $text)) $text .= '.';
        $tail = $this->seekFill($this->seekWord('other_senses', ''), ['list' => implode(', ', $this->seekOthers)]);
        return $tail === '' ? $text : trim($text . ' ' . $tail);
    }

    /** Вслух говорятся только утверждения этих видов (определение), не сырые «глыба has_measure 1 м». */
    private function seekMainKinds(): array
    {
        $k = $this->seekList('main_kinds');
        return $k === [] ? [] : ['main_kinds' => $k];
    }

    /** Ответ шлюза (rita-answer/1 и план rita-plan/1) последней реплики — для ответа цикла и проверок. */
    public function lastSeek(): ?array { return $this->lastSeek; }

    /**
     * Живой след хода мысли по плану и свёрнутый блок thought в ответ (задача f10-1-4): шаги плана произносятся
     * человеческими фразами (данные rita_plan_say), блок answer.thought становится свёрнутым ходом мысли по плану,
     * а развёрнутый след уходит полем answer.trace — его видят /rita и МИР 4D. План не исполняется здесь: показываем
     * шаги как задуманы; поток исполнения — RitaThink::planStream, когда порты поиска и чтения на месте.
     */
    private function seekPlanTrace(array $answer, array $plan): array
    {
        if ((array)($plan['steps'] ?? []) === [] || !method_exists($this, 'planThought')) return $answer;
        try { $block = $this->planThought($plan); }
        catch (Throwable) { return $answer; }
        if ((array)($block['steps'] ?? []) === []) return $answer;
        $answer['trace'] = (array)($block['trace'] ?? []);
        unset($block['trace']);   // блок answer.thought держит форму контракта (kind, collapsed, title, steps)
        $blocks = [];
        $replaced = false;
        foreach ((array)($answer['blocks'] ?? []) as $b) {
            if (is_array($b) && ($b['kind'] ?? '') === 'thought' && !$replaced) { $blocks[] = $block; $replaced = true; }
            elseif (is_array($b)) $blocks[] = $b;
        }
        if (!$replaced) $blocks[] = $block;
        $answer['blocks'] = $blocks;
        return $answer;
    }

    /** План Ф10-L1 для пробела: шаблон вида задачи research из данных (RitaThinkPlanGate), иначе — пустой каркас. */
    private function seekPlan(string $subject): array
    {
        $goal = $this->seekFill($this->seekWord('plan_goal', 'learn: {subject}'), ['subject' => $subject]);
        if (method_exists($this, 'planTaskKinds') && in_array('research', $this->planTaskKinds(), true)) {
            try { return $this->planSkeleton('research', trim($goal), ['seconds' => (int)$this->seekWord('plan_seconds', '120')]); }
            catch (Throwable) { /* шаблон недоступен — каркас без шагов */ }
        }
        return ['schema' => 'rita-plan/1', 'goal' => trim($goal), 'task_kind' => 'research', 'steps' => [],
            'budget' => ['seconds' => (int)$this->seekWord('plan_seconds', '120')], 'depth' => 0, 'replan_on' => [], 'source' => 'kb:rita_plan_template'];
    }

    /**
     * Речь шлюза. Есть найденное главное утверждение — говорим его (ответ с происхождением вместо «не знаю»); пусто —
     * называем план Ф10-L1 (шаги вида задачи research) и план проверки из честного ответа. Слова — данные.
     */
    private function seekSpeech(array $answer, array $plan): string
    {
        $refusal = is_array($answer['refusal'] ?? null) ? $answer['refusal'] : null;
        if ($refusal !== null) return trim((string)($refusal['knows'] ?? '') . ' ' . (string)($refusal['why'] ?? '') . ' ' . (string)($refusal['next'] ?? ''));
        $found = '';
        foreach ((array)($answer['blocks'] ?? []) as $b) if (($b['kind'] ?? '') === 'text') { $found = trim((string)($b['md'] ?? '')); break; }
        if (is_array($answer['main'] ?? null) && $found !== '') return $found;
        $titles = $this->seekPlanTitles($plan);
        $text = trim($this->seekFill($this->seekWord('seek_lead', 'plan: {plan}'), ['plan' => $titles]));
        $check = (array)($answer['plan'] ?? []);
        if ($check !== []) {
            $checkText = (new RitaThinkSeekHonest($this->mem))->planText($check);
            if ($checkText !== '') $text = trim($text . ' ' . $this->seekFill($this->seekWord('seek_check', 'check: {check}'), ['check' => $checkText]));
        }
        return $text;
    }

    /** Названия шагов плана в речи: вид шага → название из данных (RitaThinkPlanCatalog), без повторов, не больше предела. */
    private function seekPlanTitles(array $plan): string
    {
        $steps = (array)($plan['steps'] ?? []);
        if ($steps === []) return '';
        $kinds = method_exists($this, 'planKinds') ? $this->planKinds() : [];
        $max = max(1, (int)$this->seekWord('max_plan_show', '7'));
        $out = [];
        foreach ($steps as $s) {
            $k = (string)($s['kind'] ?? '');
            if ($k === '') continue;
            $t = (string)($kinds[$k]['title'] ?? $k);
            if ($t !== '' && !in_array($t, $out, true)) $out[] = $t;
            if (count($out) >= $max) break;
        }
        return implode($this->seekWord('plan_sep', ' > '), $out);
    }

    /** Опции сборки ответа (f10-4-2): передать в rita-answer/1 запрет поиска и причину отказа, если их задал вызывающий. */
    private function seekOptions(array $opts): array
    {
        $o = [];
        if (array_key_exists('search_allowed', $opts)) $o['search_allowed'] = (bool)$opts['search_allowed'];
        if (isset($opts['refusal']) && (string)$opts['refusal'] !== '') $o['refusal'] = (string)$opts['refusal'];
        if (($opts['need_input'] ?? false) === true) $o['need_input'] = true;
        return $o;
    }

    /** Список кодов одного словаря rita_order (research.seek), разделённых чертой. */
    private function seekList(string $key): array
    {
        return array_values(array_filter(explode('|', $this->seekWord($key, '')), static fn(string $x): bool => trim($x) !== ''));
    }

    /** Слово словаря research.seek или запасное ASCII-значение (данные читаются один раз на реплику полем). */
    private function seekWord(string $key, string $fallback): string
    {
        if ($this->seekWords === null) {
            $this->seekWords = [];
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'research.seek' AND version = 1 ORDER BY n") as $r)
                $this->seekWords[(string)$r['key_name']] = (string)$r['dir'];
        }
        return $this->seekWords[$key] ?? $fallback;
    }

    /** Слова словаря research.seek, прочитанные один раз на реплику. */
    private ?array $seekWords = null;

    /** Подстановка {x} в шаблон-строку данных. */
    private function seekFill(string $tpl, array $vars): string
    {
        $search = []; $replace = [];
        foreach ($vars as $k => $v) { $search[] = '{' . $k . '}'; $replace[] = (string)$v; }
        return trim(str_replace($search, $replace, $tpl));
    }
}
