<?php
declare(strict_types=1);

require_once __DIR__ . '/../mind/RitaArbitrator.php';
require_once __DIR__ . '/../../../language/understanding/RitaHomonymSense.php';
require_once __DIR__ . '/../../../reasoning/RitaVerifyClaim.php';
require_once __DIR__ . '/../../../reasoning/RitaDeduceFrames.php';
require_once __DIR__ . '/../../../language/understanding/RitaContextLink.php';
require_once __DIR__ . '/../../../language/understanding/RitaDialogueRoute.php';

/**
 * Часть цикла мышления RitaThink: Вход цикла: реплика целиком → части → ответ; решение задачи текста пониманием.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkEntry
{
    /**
     * Подумать над вводом. Первый слой (RitaInput) решает, что пришло: одно предложение, несколько, список, составной
     * вопрос, ссылка, код. Части проходят цикл по очереди с общим состоянием разговора — «его» во второй части
     * относится к теме первой, — а ответ собирается один: предложения продолжить и реплики от себя остаются только у
     * последней части, факт дня — только если часть одна, повторы убираются.
     * → { reply, act, query, move, claims, plan, trace, revision, turn, defects, parts }
     * @param array{person?: string, now?: string, event?: string, depth?: string} $opts  depth — глубина размышлений
     */
    public function think(string $session, string $text, array $opts = []): array
    {
        // Команда «напиши код» (D-492m) — навык программирования до разбора речи: код возвращается как есть, речевая
        // обработка (числа словами, склейка строк) его бы испортила.
        // Функция по примерам («… по примерам: 3, 4 -> 7; …», D-559m) — не заготовка навыка кода, а синтез модулем synth.
        // ТЗ из нескольких шагов (D-603m) — исполнителю ТЗ (модуль task), а не навыку кода целиком: ворота — данные rita_mind_gate.
        $taskGate = '';
        try { $taskGate = (string)($this->mem->value("SELECT gate FROM rita_mind_gate WHERE id = 'task'") ?? ''); } catch (Throwable) {}
        $isTask = $taskGate !== '' && @preg_match('~' . str_replace('~', '\\~', $taskGate) . '~iu', trim($text)) === 1;
        if (!$isTask && !in_array($opts['event'] ?? null, ['typing'], true) && !preg_match('/по (примерам|образцам|частям)\s*:/u', $text) && ($code = $this->codeGate(trim($text))) !== null && $code !== '') {
            // Последняя просьба о программе — для перестроения в другую архитектуру модулем arch (D-563m).
            try { $this->mem->exec('CREATE TABLE IF NOT EXISTS rita_talk_code (session TEXT PRIMARY KEY, request TEXT, at TEXT)');
                $this->mem->exec("REPLACE INTO rita_talk_code (session, request, at) VALUES (?, ?, datetime('now'))", [$session, trim($text)]); } catch (Throwable) {}
            return ['solution' => null, 'reply' => $code, 'act' => 'request', 'competence' => 'code', 'query' => 'code', 'move' => 'answer',
                'claims' => [['kind' => 'mind_text', 'roles' => ['theme' => 'code'], 'values' => ['text' => $code], 'rel' => null, 'polarity' => '+',
                    'quant' => '', 'status' => 'known', 'proof' => ['rita_code']]], 'plan' => [], 'learned' => [], 'defects' => [], 'turn' => 0, 'values' => [], 'domain' => []];
        }
        // Модули мышления стадии input (D-519m): исправить текст до разбора — опечатки, раскладка.
        $text = $this->mindInput($session, $text);
        $previousHistoryTurn = $this->dialogHistoryTurn;
        $this->dialogHistoryTurn = (int)$this->mem->value('SELECT COALESCE(MAX(turn), 0) FROM rita_episode WHERE session = ?', [$session]);
        try { $r = $this->thinkGuarded($session, $text, $opts); }
        finally { $this->dialogHistoryTurn = $previousHistoryTurn; }
        // Сторожа выпуска (fable-vsemogushchiy, С1-1, С5-6): у ответа шлюза есть утверждение со статусом; повтор слова убран.
        if (trim((string)($r['reply'] ?? '')) !== '' && ($r['claims'] ?? null) === [] && $this->frame()->on('basis')) {
            $kind = (string)($r['query'] ?? 'gate');
            $status = (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'claim.gate' AND version = 1 AND ? LIKE key_name ORDER BY n LIMIT 1", [$kind]) ?? 'known');
            $r['claims'] = [['kind' => 'gate_' . $kind, 'roles' => [], 'values' => [], 'rel' => null, 'polarity' => '+', 'quant' => '', 'status' => $status,
                'proof' => ["rita_episode:{$session}|" . (int)($r['turn'] ?? 0)]]];
        }
        // Модули мышления, написанные Ритой по шифрам (D-518m): стадия reply — последней, после сверки речи с планом
        // (иначе сверка дописывает обратно заменённое утверждение «не знаю», D-528m).
        $r = $this->mindHooks($session, $text, $this->speechCheck($r, $session));
        // Алиса — источник дополнительных знаний (D-676m): последней, когда ответ Риты уже окончательный.
        return $this->aliceReply($session, $text, $r);
    }

    private function aliceReply(string $session, string $text, array $r): array
    {
        require_once dirname(__DIR__, 3) . '/learning/RitaAliceReply.php';
        try {
            $a = new RitaAliceReply($this->mem, $this->word, $this->world, $this->sentence);
            if (!$a->on()) return $r;
            return $a->apply($session, $text, $r, fn(array $p) => (array)$this->portCall('research.search', ['action' => 'ask', 'payload' => $p]), $this->trace);
        } catch (Throwable) { return $r; }
    }

    private function mindInput(string $session, string $text): string
    {
        require_once dirname(__DIR__) . '/mind/RitaMindHooks.php';
        $c = RitaMindHooks::run($this->mem, 'input', ['session' => $session, 'text' => $text, 'db' => $this->mem->file()]);
        return isset($c['text']) && trim((string)$c['text']) !== '' ? (string)$c['text'] : $text;
    }

    private function mindHooks(string $session, string $text, array $r): array
    {
        require_once dirname(__DIR__) . '/mind/RitaMindHooks.php';
        $c = RitaMindHooks::run($this->mem, 'reply', ['session' => $session, 'text' => $text, 'reply' => (string)($r['reply'] ?? ''),
            'query' => (string)($r['query'] ?? ''), 'act' => (string)($r['act'] ?? ''), 'turn' => (int)($r['turn'] ?? 0), 'db' => $this->mem->file(),
            // Решённое ядром не перебивается (D-606m): статусы утверждений ответа — модули стадии reply видят, твёрд ли ответ.
            'core_status' => array_values(array_map(fn($c) => (string)($c['status'] ?? ''), (array)($r['claims'] ?? [])))]);
        if (isset($c['reply']) && (string)$c['reply'] !== (string)($r['reply'] ?? '')) {
            $r['reply'] = (string)$c['reply'];
            // Память разговора — то, что Рита сказала на самом деле (D-539m): эпизод пишется до модулей, иначе «да»,
            // «продолжай» и «Как я уже говорила» опираются на ответ ядра, которого человек не слышал.
            if (!empty($r['turn'])) $this->mem->exec('UPDATE rita_episode SET reply = ? WHERE session = ? AND turn = ?', [$r['reply'], $session, (int)$r['turn']]);
        }
        if (!empty($c['hook_errors'])) $r['hook_errors'] = $c['hook_errors'];
        return $r;
    }

    private function thinkGuarded(string $session, string $text, array $opts = []): array
    {
        // Лист разбора реплики (RitaBoard): текст разбирается один раз, все модули читают разобранное из листа; в конце
        // реплики разбор и выводы блоков сохраняются в базу на всё время переписки.
        if (in_array($opts['event'] ?? null, ['typing'], true)) return $this->thinkReply($session, $text, $opts);
        // Номер листа — следующий за последним в базе собеседника: каждая реплика — свой лист, прошлые не затираются
        // (ответы памяти, задачи того же вида и смена масштаба эпизода не создают).
        $turn = max((int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]), RitaBoard::lastTurn($this->mem, $session)) + 1;
        // Картина мира и разборщик — свежие, до первой записи в лист: выученное прошлой репликой («пекарь») уже известно,
        // иначе в лист попал бы разбор старой картины мира и его прочли бы все модули.
        $this->world = new RitaWorld($this->mem, $this->trace);
        $this->branch->setIsa(fn(string $a, string $b): bool => $this->world->isa($a, $b));
        $this->sentence = new RitaSentence($this->word, $this->mem, $this->trace,
            fn(string $lemma): bool => $this->word->senses($lemma) !== [] || $this->world->findByName($lemma, []) !== null || $this->world->hasHead($lemma));
        $this->comp = null; $this->scaleMod = null;
        $this->board = new RitaBoard($this->mem, $session, $turn);
        $this->comprehension()->useBoard($this->board, $this->sentence);
        $this->solved = [];
        $consent = new RitaConsent($this->mem);
        try {
            // Согласие на память о человеке (D-261r): выбор уровня, «не запоминай меня», «забудь всё обо мне».
            $pending = $consent->asked($session) && $consent->level($session) === null;
            if (($choice = $consent->parse($text, $pending)) !== null) {
                if ($choice['do'] === 'set') { $consent->set($session, $choice['level']); $msg = $consent->say('set.' . $choice['level']); }
                elseif ($choice['do'] === 'forget') { $consent->forget($session); $msg = $consent->say('forgot'); }
                else { $consent->markAsked($session); $msg = $consent->say('ask'); }
                $this->board = null;
                return ['reply' => $msg, 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'memory_' . $choice['do'], 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => 'memory', 'text' => $msg]],
                    'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'memory', 'depth' => 'normal', 'imagine' => null,
                    'memory_level' => $consent->level($session)];
            }
            if (!isset($opts['event']) && ($answered = (new RitaConversationQuestions($this->mem))->resolve($session, $text)) !== null) {
                $reply = (string)$this->mem->value('SELECT say FROM rita_mind_say WHERE key_name = ? AND n = 1', ['question.' . $answered['kind'] . '.reply']);
                $reply = strtr($reply, ['{answer}' => $answered['answer']]);
                return ['reply' => $reply, 'act' => 'answer', 'competence' => 'talk.answer', 'query' => 'question_response', 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => 'question_response', 'text' => $reply]],
                    'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'question_response', 'depth' => 'normal', 'imagine' => null, 'question' => $answered];
            }
            // Оболочка просьбы снята до соревнования чтений: шлюзам текста, осознанности, разговора и произведения нужна
            // одна и та же форма реплики; командам процесса и базы знаний остаётся исходная реплика.
            $rawText = $text;
            // Закон 1 арбитра: на вопросе не учиться (повествование перед вопросом — его посылка, а не знание мира).
            // Точное решение по разбору (вопросительное слово без знака) принимает арбитр ниже.
            $this->learningAllowed = !str_contains($rawText, '?') && !str_contains($text, '?');
            $this->learnBlocked = [];
            $this->dialogLive = !empty($opts['live_speech']);
            if (!isset($opts['event'])) { $this->dialogBrief = false; $text = $this->dialogCore($text); [$text, $shapeAsk] = $this->shapeStrip($text); $this->replySense = (new RitaReplySense($this->mem, $this->sentence))->read($text); $this->dialogueRoute = $this->semanticRoute($text); }
            // Сказанное собеседником — в разговорную память до соревнования чтений: что человек сказал, не зависит от
            // того, какой шлюз ответит. Иначе ответ на утверждение (сверка, осознанность) уводил реплику раньше
            // разговорной памяти, и «Пингвин не летает. Он летает?» терял сказанное (E-205m).
            if (!isset($opts['event'])) $this->dialogRemember($session);
            // Предел ввода — до соревнования чтений: длинная реплика не должна получить ответ шлюза раньше отказа.
            if (!isset($opts['event']) && mb_strlen($text) > 2000) throw new InvalidArgumentException('Текст длиннее 2000 знаков. Пожалуйста, сократи его.');
            $this->assumed = null;
            // Арбитр прочтений (f2-1-2): первые семь смысловых шлюзов входа соревнуются по покрытию содержательных
            // слов; проба откатывается, исполняется только победитель. Отрицательное чтение процесса и базы знаний
            // ничего не пишет, поэтому при уже проведённом соревновании их прежний вызов не повторяется (L-263a).
            $decision = !isset($opts['event']) ? $this->arbitrateReading($session, $text, $rawText, $turn) : ['result' => null, 'ran' => false];
            if (($decision['result'] ?? null) !== null) {
                // An arbitrated winner returns before the common board save. Persist the winning
                // gate's board entries, including conversation causes, before releasing the board.
                if ($this->board !== null) {
                    $this->board->save((new RitaConsent($this->mem))->effective($session));
                }
                $this->board = null;
                return $decision['result'];
            }
            $probed = (bool)($decision['ran'] ?? false);
            // «Что будет, если …?», «Разбери процесс: …» — процесс из слоёв смысла и его исход (RitaProcessScene, D-294r).
            if (!$probed && ($ps = $this->processSceneCommand($rawText) ?? $this->sceneFollowup($session, $rawText)) !== null) {
                if (isset($ps['scene']['id'])) $this->wmSet($session, 'pscene', 'scene', $turn, (string)$ps['scene']['id']);
                $this->board = null;
                return ['reply' => $ps['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'process_scene', 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => 'process_scene', 'text' => $ps['reply']]],
                    'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text', 'depth' => 'normal', 'imagine' => null,
                    'scene' => $ps['scene']];
            }
            // Смысл текста в разговоре (D-392p): «Прочитай текст: …», рассказ и вопрос о нём, вопросы о прочитанном по ролям.
            // Разговор по базе знаний (D-394p): до слоя текста — карточка, путь, суть идеи; после — годы, место, открытие.
            $tx = null;
            if (!isset($opts['event'])) {
                if ($probed) {
                    // Повтор шлюза текста — только для его записи рассказа без вопроса; победителем он уже не стал.
                    $tx = $this->textGate($session, $rawText, $turn);
                    if ($tx !== null) $tx = ['reply' => $tx['reply'], 'intent' => (string)($tx['intent'] ?? '')];
                } else {
                    foreach (['early', 'text', 'late'] as $step) {
                        $tx = $step === 'text' ? $this->textGate($session, $rawText, $turn) : (($kn = $this->knowGate($session, $rawText, $turn, $step)) !== null ? ['reply' => $kn['reply'], 'intent' => 'know_' . $kn['intent']] : null);
                        // Слой текста честно не нашёл факта — последнее слово за базой знаний: она помнит и другие тексты.
                        if ($tx !== null && $step === 'text' && $tx['reply'] === (string)$this->mem->value("SELECT say FROM rita_mind_say WHERE key_name = 'text.no_fact' AND n = 1") && ($kn = $this->knowGate($session, $rawText, $turn, 'late')) !== null) $tx = ['reply' => $kn['reply'], 'intent' => 'know_' . $kn['intent']];
                        if ($tx !== null) break;
                    }
                }
            }
            if ($tx !== null) {
                $this->board = null;
                return ['reply' => $tx['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'text_' . $tx['intent'], 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => 'text', 'text' => $tx['reply']]],
                    'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text', 'depth' => 'normal', 'imagine' => null];
            }
            // Осознанность (fable-vsemogushchiy, С6): вопрос об основании прошлого ответа, операция над ним, вопрос о себе.
            // После соревнования повтор нужен и сам по себе: он ждёт основания для вложенного утверждения (awarePending).
            if (!isset($opts['event']) && ($aw = $this->awareGate($session, $text)) !== null) { $this->board = null; return $aw + ['sense' => $this->replySense]; }
            // Живой разговор (D-349r): повтор сохраняет сказанное о собеседнике, даже когда ответа у шлюза нет.
            if (!isset($opts['event']) && ($dg = $this->dialogGate($session, $text)) !== null) { $this->board = null; return ($this->dialogBrief ? $this->dialogClean($dg, '', '') : $dg) + ['sense' => $this->replySense]; }
            // База смысла произведений (D-295r): свободная речь — «перескажи книгу», «о чём она?», «кто там герой?», «зачем он поехал?».
            if (!$probed && ($gt = $this->gistTalk($session, $text)) !== null) {
                if (isset($gt['work'])) $this->wmSet($session, 'gist_work', 'work', $turn, (string)$gt['work']);
                $this->board = null;
                // Намерение подсказал нейросетевой слой (каркас подтвердило ядро) — честно: «предполагаю».
                if ($this->assumed !== null) $gt['reply'] = sprintf((string)$this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'neural.say' AND version = 1 AND key_name = 'assumed'"), $this->assumed['value']) . ' ' . $gt['reply'];
                return ['reply' => $gt['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'gist', 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => 'gist', 'text' => $gt['reply']]],
                    'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text', 'depth' => 'normal', 'imagine' => null];
            }
            // Процессы и абстракция (D-295r): «Что общего у …», «Что бывает с …», «К чему приводит …», «Проиграй …».
            if (($ab = $this->abstractCommand($text)) !== null) {
                $this->board = null;
                return ['reply' => $ab['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'process_abstract', 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => 'process_abstract', 'text' => $ab['reply']]],
                    'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text', 'depth' => 'normal', 'imagine' => $ab['imagine'] ?? null];
            }
            // «Разбери текст: …» — готовый результат чтения (Т6, D-291r): сущности, их свойства, кто что делает, чего не знаю.
            if (($read = $this->readTextCommand($text)) !== null) {
                $this->board = null;
                return ['reply' => $read['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'text_read', 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => 'text_read', 'text' => $read['reply']]],
                    'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text', 'depth' => 'normal', 'imagine' => null,
                    'entities' => $read['entities']];
            }
            $r = $this->thinkReply($session, $text, $opts);
            $r = $this->awareAfter($session, $r);
            $r = $this->shapeApply($r, $shapeAsk ?? []);
            $r = $this->dialogClean($r, $session, $text) + ['sense' => $this->replySense];
            $r = $this->inScale($session, $r);
            // Первое знакомство в чате (onboard): предупреждение о памяти и выбор уровня — после ответа на первую реплику.
            if (!empty($opts['onboard']) && $consent->level($session) === null && !$consent->asked($session)) {
                $ask = $consent->say('ask');
                if ($ask !== '') { $r['reply'] = rtrim((string)$r['reply']) . "\n\n" . $ask; $r['plan'][] = ['kind' => 'memory_ask', 'text' => $ask]; $consent->markAsked($session); $r['memory_ask'] = true; }
            }
            $level = $consent->effective($session);
            $r['memory_level'] = $consent->level($session);
            // Связь с прежними репликами (f9-2-3): местоимения, эллипсис, тема и рема, веса альтернатив чтения.
            $ctx = $this->contextLink($session, $turn, $text);
            if ($ctx !== null) {
                $r['context'] = $ctx;
                $this->board->conclude('context', ['best' => $ctx['best'], 'topic' => $ctx['theme']['topic'] ?? null,
                    'given' => $ctx['theme']['given'] ?? [], 'new' => $ctx['theme']['new'] ?? [],
                    'pronouns' => $ctx['pronouns'], 'ellipsis' => $ctx['ellipsis'] !== null, 'scale' => $ctx['scale']['value'] ?? null,
                    'readings' => $ctx['readings']], $text);
            }
            $this->board->conclude('answer', ['reply' => mb_substr((string)$r['reply'], 0, 1000), 'act' => $r['act'] ?? null, 'query' => $r['query'] ?? null,
                'move' => $r['move'] ?? null, 'intents' => $r['intents'] ?? null, 'solver' => $r['solution']['solver'] ?? null], $text);
            // Смысловой маршрут реплики (f9-2-4): вид хода по проверенным правилам виден в следе рядом с ответом.
            if ($this->dialogueRoute !== null) {
                $this->board->conclude('dialogue_route', ['route' => $this->dialogueRoute['route'], 'kind' => $this->dialogueRoute['kind'],
                    'rule' => $this->dialogueRoute['rule'], 'act' => $this->dialogueRoute['act'], 'facts' => $this->dialogueRoute['facts'],
                    'alternatives' => $this->dialogueRoute['alternatives']], $text);
            }
            $this->board->save($level);
            // Минимальный уровень и «ничего» — личное (имя, сказанное о себе) не хранится.
            if (in_array($level, ['minimal', 'none'], true)) $consent->deletePersonal($session);
            return $r + ['board' => $this->board->stats()] + ($this->dialogueRoute !== null ? ['dialogue_route' => $this->dialogueRoute] : []);
        } finally { $this->board = null; }
    }

    /**
     * Смысловой маршрут реплики (f9-2-4): признаки из живой реплики → проверенные правила вида (RitaDialogueRoute).
     * Старый разбор остаётся источником ответа, маршрут виден в ответе и в листе разбора как запасной путь выбора.
     */
    private function semanticRoute(string $text): ?array
    {
        if (trim($text) === '') return null;
        try { return (new RitaDialogueRoute($this->mem, $this->sentence))->route($text); }
        catch (Throwable) { return null; }
    }

    /** Связь с контекстом прежних реплик (f9-2-3): местоимения, эллипсис, тема и рема, веса альтернатив чтения. */
    private function contextLink(string $session, int $turn, string $text): ?array
    {
        if ($turn < 2 || trim($text) === '') return null;
        try {
            $ctx = (new RitaContextLink($this->mem, $this->word, $this->sentence))->resolve($session, $turn, $text);
        } catch (Throwable) { return null; }
        return ($ctx['previous'] === null && $ctx['scale'] === null) ? null : $ctx;
    }

    /**
     * Шлюз масштаба (f9-2-3): короткая реплика с оборотом «в два раза больше» после числового ответа — новый ответ
     * получается пересчётом прежнего. Числа самой реплики не нужны: основа — последнее решение разговора.
     */
    private function contextScale(string $session, string $text, int $turn): ?array
    {
        if ($turn < 2 || mb_strlen($text) > 160 || preg_match('/\d/u', $text)) return null;
        try {
            $ctx = (new RitaContextLink($this->mem, $this->word, $this->sentence))->resolve($session, $turn, $text);
        } catch (Throwable) { return null; }
        $sc = $ctx['scale'];
        if ($sc === null || !isset($sc['value'])) return null;
        $what = (string)$sc['what'];
        $say = (string)$this->mem->value('SELECT say FROM rita_mind_say WHERE key_name = ? AND n = ?', ['context.scale', $what === '' ? 2 : 1]);
        if ($say === '') return null;
        $v = (float)$sc['value'];
        $vs = abs($v - round($v)) < 1e-9 ? (string)(int)round($v) : rtrim(rtrim(number_format($v, 3, '.', ''), '0'), '.');
        $reply = strtr($say, ['{what}' => $what, '{value}' => str_replace('.', ',', $vs)]);
        // Ответ пересчёта — тоже число разговора: следующее «а если прибавить…» продолжает его, а не прежнее (E-186r).
        $this->wmSet($session, 'last_num', 'math', $turn, $this->numSay($v));
        $this->board?->conclude('context', ['best' => 'scale', 'scale' => $sc['value'], 'base' => $sc['base'],
            'factor' => $sc['factor'], 'phrase' => $sc['phrase'], 'readings' => $ctx['readings']], $text);
        $this->trace->step('think', 'context.scale@1', sprintf('base %s x %s -> %s', $this->numSay((float)$sc['base']), $this->numSay((float)$sc['factor']), $this->numSay($v)));
        return ['reply' => $reply, 'act' => 'answer', 'competence' => 'talk.answer', 'query' => 'context_scale', 'move' => 'answer',
            'claims' => [], 'plan' => [['kind' => 'context_scale', 'text' => $reply]], 'learned' => [], 'defects' => [],
            'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1,
            'input_kind' => 'context', 'depth' => 'normal', 'imagine' => null, 'context' => $ctx];
    }

    private function numSay(float $v): string
    {
        return abs($v - round($v)) < 1e-9 ? (string)(int)round($v) : rtrim(rtrim(number_format($v, 3, '.', ''), '0'), '.');
    }

    private function thinkReply(string $session, string $text, array $opts = []): array
    {
        // Событие typing (21-AUTONOMY-LAB, раздел 1): человек ещё печатает — интуиция по готовым словам. Это не реплика:
        // ответа нет, опыт не пишется, догадка остаётся hypothesis (mind/RitaIntuition, D-240k).
        if (($opts['event'] ?? null) === 'typing') {
            $trace = new RitaTrace();
            // Картина мира уже загружена циклом мышления — второй раз её не читаем: typing должен быть быстрым.
            $g = (new RitaIntuition($this->mem, $this->word, fn() => $this->world, $trace))->guess($text, $session);
            $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]) + 1;
            return ['reply' => '', 'act' => 'typing', 'competence' => 'intuition', 'query' => 'intuition', 'move' => 'wait',
                'claims' => [], 'plan' => [], 'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(),
                'trace' => $trace->steps(), 'trace_text' => $trace->text(), 'parts' => 0, 'input_kind' => 'typing',
                'depth' => 'fast', 'imagine' => null, 'intuition' => $g];
        }
        // План сложной задачи (RitaPlanner, Rita/docs/31-DEDUCE.md): только реплики с признаком плана — порядок, цель через
        // двоеточие, цикл. Вопросы и условные выводы («Если…, то…» без порядка) сюда не попадают: их разбирает RitaDeduce.
        if (!str_contains($text, '?') && ($planned = $this->planTask($session, $text)) !== null) return $planned;
        // Молчание человека — свободное время: новых задач нет и последнее решение уверенное — рефлексия, карта человека
        // по всей переписке (RitaPersonMap). В чат она не пишет.
        $reflection = null;
        if (($opts['event'] ?? null) === 'idle') {
            $pm = new RitaPersonMap($this->mem, $this->world);
            [$go, $why] = $pm->ready($session);
            if ($go) $reflection = ['why' => $why, 'map' => $pm->reflect($session)];
        }
        // Открытие и молчание не являются обращением: чат отвечает только на запрос человека.
        if (in_array($opts['event'] ?? null, ['open', 'idle'], true)) {
            return ['reply' => '', 'act' => (string)$opts['event'], 'competence' => 'talk', 'query' => 'wait', 'move' => 'wait',
                'claims' => [], 'plan' => [], 'learned' => [], 'defects' => [], 'turn' => (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]),
                'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 0, 'input_kind' => (string)$opts['event'], 'depth' => 'normal', 'imagine' => null]
                + ($reflection !== null ? ['reflection' => $reflection] : []);
        }
        if (isset($opts['event'])) return $this->thinkOne($session, $text, $opts);
        if (mb_strlen($text) > 2000) throw new InvalidArgumentException('Текст длиннее 2000 знаков. Пожалуйста, сократи его.');
        // Отзыв о последнем решении (D-250r): «неверно» — алгоритм помечен ошибочным для этой конструкции, задача
        // перерешивается без него (самоисправление); «верно» — пометка снимается.
        if (($verdict = $this->verdict($text)) !== null && ($ls = json_decode((string)($this->wmGet($session, 'last_solution') ?? ''), true)) && isset($ls['text'], $ls['sig'], $ls['solver'])) {
            $this->comprehension()->feedback((string)$ls['sig'], (string)$ls['solver'], $verdict === 'right');
            if ($verdict === 'wrong') {
                $this->solved = [];
                $r = $this->thinkOne($session, (string)$ls['text'], $opts + ['input' => ['kind' => 'math'], 'recheck' => true]);
                return $r + ['parts' => 1, 'input_kind' => 'recheck'];
            }
            // «Верно» — способ подтверждён: ответ из конструкции, без нового решения.
            $reply = (new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace()))->realize('math_confirmed', ['kind' => 'math_confirmed', 'roles' => [], 'values' => []], []);
            $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]);
            return ['reply' => $reply, 'act' => 'agreement', 'competence' => 'talk.answer', 'query' => 'math_confirmed', 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => 'math_confirmed', 'text' => $reply]],
                'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'verdict', 'depth' => 'normal', 'imagine' => null];
        }
        // Задача того же вида и проверка ответа человека (D-253r): «дай ещё такую задачу» — конструкция последней решённой
        // задачи с новыми условиями; число в ответ на неё — проверка.
        // Обучение (RitaTeach, D-269r): карта знаний, курс, урок частями, вопросы ученику — раньше задачи того же вида:
        // число в ответ на вопрос урока — ответ ученику, а не задача. На вопросе шлюз записи арбитром отвергнут (закон 1).
        if (!in_array('teach', $this->learnBlocked, true) && ($tc = $this->teach($session, $text)) !== null) return $tc;
        if (($q = $this->quiz($session, $text)) !== null) return $q;
        // «Что ты обо мне знаешь?» — о собеседнике: ответ из карты человека (рефлексия по всей переписке).
        if (($pk = $this->aboutPerson($session, $text)) !== null) return $pk;
        // Причины из разговора (связность текста): объяснение человека запоминается, «почему …?» ищется в его же словах.
        if (($cz = $this->causeMemory($session, $text)) !== null) return $cz;
        // Связь с контекстом (f9-2-3): короткий оборот «а если в два раза больше?» пересчитывает прежний числовой ответ.
        if (($cs = $this->contextScale($session, $text, $this->board?->turn() ?? 1)) !== null) return $cs;
        // Слой масштаба контекста (RitaScale): «посмотри под микроскопом», «в масштабе космоса», «приблизь» — слой меняется;
        // реплика только о слое — ответ о новом слое, иначе слой меняется и реплика думается в нём.
        if (($sc = $this->scaleShift($session, $text)) !== null && $sc['only']) {
            $reply = (new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace()))->realize('scale_set', ['kind' => 'scale_set', 'roles' => [], 'values' => ['title' => $sc['title'], 'tool' => $sc['tool']]], []) . '.';
            $turn = (int)$this->mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]);
            $this->board?->conclude('scale', ['scale' => $sc['scale'], 'title' => $sc['title']], $text);
            return ['reply' => $reply, 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'scale_set', 'move' => 'answer', 'claims' => [], 'plan' => [['kind' => 'scale_set', 'text' => $reply]],
                'learned' => [], 'defects' => [], 'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'scale', 'depth' => 'normal', 'imagine' => null, 'scale' => $sc['scale']];
        }
        $in = (new RitaInput($this->mem, $this->branch, $this->word, new RitaTrace()))->classify($text);
        // Одинокий вопрос на условиях, сказанных раньше в этом сеансе (D-235p): «А Платон смертен?» — одна часть, поэтому до
        // общего шлюза ниже он не дошёл бы.
        if (!in_array($in['kind'], ['url', 'code'], true) && count($in['parts']) <= 1) {
            $d1 = new RitaDeduce($this->mem, $this->word, fn() => new RitaWorld($this->mem, new RitaTrace()));
            $c1 = $d1->context($session);
            if ($c1 !== [] && $d1->looks($text, true) && ($this->deduced = $d1->solve($text, $c1)) !== null) {
                try { $r = $this->thinkOne($session, $text, $opts + ['input' => ['kind' => 'deduce']]); }
                finally { $this->deduced = null; }
                return $r + ['parts' => 1, 'input_kind' => 'deduce'];
            }
            $this->deduced = null;
        }
        if (in_array($in['kind'], ['url', 'code'], true) || count($in['parts']) <= 1) {
            $r = $this->thinkOne($session, $in['parts'][0] ?? $text, $opts + ['input' => $in]);
            return $r + ['parts' => 1, 'input_kind' => $in['kind']];
        }
        // Реплика живого общения целиком (D-228l): «Спасибо, пока!», «Ну ладно, а что ты сейчас делаешь?» — по частям первая
        // часть отвечалась бы отдельно («Обращайся», «Не поняла»).
        $t0 = new RitaTrace(); $w0 = new RitaWorld($this->mem, $t0); $b0 = new RitaBranch($this->mem, $t0);
        if ((new RitaLive($this->mem, $w0, $this->word, new RitaSpeak($this->word, $w0, $b0, $this->mem, $t0)))->detect($text) !== null) {
            $r = $this->thinkOne($session, $text, $opts + ['input' => ['kind' => 'live']]);
            return $r + ['parts' => 1, 'input_kind' => 'live'];
        }
        // Многоуровневое понимание (RitaComprehend::segments, D-250r): части сообщения — намерения по устройству; условия
        // задачи собираются с её вопросом (по частям вопрос «Сколько осталось?» теряет условие), приветствие, вопрос о мире
        // и задача отвечаются каждый своим модулем, ответ — один, по уровням.
        $segments = $this->comprehension()->segments($in['parts']);
        $tasks = array_values(array_filter($segments, fn($sg) => $sg['kind'] === 'task' && $this->solveText($sg['text']) !== null));
        if ($tasks !== [] && count($segments) === 1) {
            $r = $this->thinkOne($session, $segments[0]['text'], $opts + ['input' => ['kind' => 'math']]);
            return $r + ['parts' => 1, 'input_kind' => 'math', 'intents' => ['task']];
        }
        if ($tasks !== []) return $this->thinkSegments($session, $segments, $opts, $in);
        // Рассуждение по условиям реплики (D-235p): «Все люди смертны. Сократ — человек. Смертен ли Сократ?» — условия и
        // вопрос — одно целое: по частям каждое условие выучилось бы как факт, а вопрос потерял бы их.
        $deduce = new RitaDeduce($this->mem, $this->word, fn() => new RitaWorld($this->mem, new RitaTrace()));
        $dctx = $deduce->context($session);
        if ($deduce->looks($text, $dctx !== []) && ($this->deduced = $deduce->solve($text, $dctx)) !== null) {
            try { $r = $this->thinkOne($session, $text, $opts + ['input' => ['kind' => 'deduce']]); }
            finally { $this->deduced = null; }
            return $r + ['parts' => 1, 'input_kind' => 'deduce'];
        }
        $this->deduced = null;
        // Вопрос без частицы: вывод принимается, только если дал да или нет; иначе реплика идёт обычным путём.
        foreach ($deduce->rewrites($text) as $tx) {
            if (!$deduce->looks($tx, $dctx !== []) || ($this->deduced = $deduce->solve($tx, $dctx)) === null) continue;
            if (!in_array($this->deduced['kind'], ['yes', 'no'], true)) { $this->deduced = null; continue; }
            try { $r = $this->thinkOne($session, $tx, $opts + ['input' => ['kind' => 'deduce']]); }
            finally { $this->deduced = null; }
            return $r + ['parts' => 1, 'input_kind' => 'deduce'];
        }
        if ($in['kind'] === 'list' && ($common = $this->listCommon($in['parts'])) !== null) {
            $r = $this->thinkOne($session, $in['parts'][0], $opts + ['input' => ['kind' => 'list', 'meta' => $common]]);
            return $r + ['parts' => count($in['parts']), 'input_kind' => 'list'];
        }
        $results = [];
        foreach ($in['parts'] as $p) $results[] = $this->thinkOne($session, $p, $opts);
        $hasAsk = array_filter($in['parts'], fn($p) => str_contains((string)$p, '?')) !== [];
        $last = count($results) - 1;
        $tail = ['offer', 'by_the_way', 'ask_color', 'ask_pet_name', 'ask_more', 'ok_short'];
        $texts = []; $plan = []; $claims = []; $learned = []; $defects = []; $trace = [];
        foreach ($results as $k => $r) {
            foreach ($r['plan'] as $item) {
                if ($k !== $last && in_array($item['kind'], $tail, true)) continue;   // продолжение — только в конце
                // Главное в реплике — вопрос: утверждение рядом с ним запоминается, но своего рассказа не даёт (L-141).
                if ($hasAsk && !str_contains((string)$in['parts'][$k], '?') && !self::dialogAside((string)$item['kind']) && !$this->dialogNotTold((string)$in['parts'][$k])) continue;
                if ($item['kind'] === 'fact_of_day') continue;                         // в длинном вводе — без факта дня
                if ($item['kind'] === 'ritual' && $k > 0) continue;                   // поздороваться один раз
                $t = preg_match('/[.!?…]$/u', $item['text']) ? $item['text'] : $item['text'] . '.';
                if (in_array($t, $texts, true)) continue;
                $texts[] = $t; $plan[] = $item;
            }
            $claims = array_merge($claims, $r['claims']);
            $learned = array_merge($learned, $r['learned']);
            $defects = array_merge($defects, $r['defects']);
            $trace[] = '— часть ' . ($k + 1) . ': ' . $in['parts'][$k] . "\n" . $r['trace_text'];
        }
        [$texts, $plan] = self::dropFiller($texts, $plan);
        $r = $results[$last];
        return ['reply' => implode(' ', $texts), 'act' => $r['act'], 'competence' => $r['competence'],
            'query' => implode('+', array_column($results, 'query')), 'move' => $r['move'], 'claims' => $claims, 'plan' => $plan,
            'learned' => $learned, 'defects' => $defects, 'turn' => $r['turn'], 'revision' => $results[0]['revision'],
            'trace' => array_merge(...array_column($results, 'trace')), 'trace_text' => implode("\n", $trace),
            'parts' => count($results), 'input_kind' => $in['kind'], 'depth' => $r['depth'],
            'imagine' => array_values(array_filter(array_column($results, 'imagine')))[0] ?? null];
    }

    public function comprehension(): RitaComprehend
    {
        return $this->comp ??= RitaComprehend::make($this->mem, $this->word, $this->world);
    }

    /** Решение задачи текста пониманием — один раз на текст. */
    public function solveText(string $text): ?array
    {
        // Ключ — ревизия памяти и текст: выученное между репликами («яблоко — фрукт») меняет решение того же вопроса.
        $k = $this->mem->revision() . '|' . trim($text);
        if (!array_key_exists($k, $this->solved)) {
            try { $this->solved[$k] = $this->comprehension()->solve(trim($text)); } catch (Throwable) { $this->solved[$k] = null; }
            if ($this->board !== null && $this->solved[$k] !== null) {
                $m = $this->solved[$k];
                $this->board->put('solution', RitaBoard::textKey($text), ['answer' => $m['answer'], 'ok' => $m['ok'], 'solver' => $m['solver'], 'steps' => $m['steps'], 'understood' => $m['understood']], $text);
            }
            if (count($this->solved) > 32) array_shift($this->solved);
        }
        return $this->solved[$k];
    }

    /**
     * Многоуровневый ответ: каждое намерение сообщения — своим модулем (задача — математикой понимания, приветствие —
     * ритуалом, вопрос — графом мира), ответы — по порядку намерений, у задачи — ход решения и как понято.
     */
    private function thinkSegments(string $session, array $segments, array $opts, array $in): array
    {
        $results = [];
        foreach ($segments as $sg) $results[] = $this->thinkOne($session, $sg['text'], $opts + ($sg['kind'] === 'task' ? ['input' => ['kind' => 'math']] : []));
        $last = count($results) - 1;
        $tail = ['offer', 'by_the_way', 'ask_color', 'ask_pet_name', 'ask_more', 'ok_short', 'fact_of_day'];
        $texts = []; $plan = []; $claims = []; $learned = []; $defects = []; $trace = []; $levels = [];
        foreach ($results as $k => $r) {
            $level = [];
            foreach ($r['plan'] as $item) {
                if (in_array($item['kind'], $tail, true) && ($k !== $last || $segments[$k]['kind'] === 'task')) continue;
                $t = preg_match('/[.!?…]$/u', $item['text']) ? $item['text'] : $item['text'] . '.';
                if (in_array($t, $texts, true)) continue;
                $texts[] = $t; $plan[] = $item; $level[] = $t;
            }
            $levels[] = ['intent' => $segments[$k]['kind'], 'text' => $segments[$k]['text'], 'reply' => implode(' ', $level), 'query' => $r['query']];
            $claims = array_merge($claims, $r['claims']);
            $learned = array_merge($learned, $r['learned']);
            $defects = array_merge($defects, $r['defects']);
            $trace[] = '— намерение ' . ($k + 1) . ' (' . $segments[$k]['kind'] . '): ' . $segments[$k]['text'] . "\n" . $r['trace_text'];
        }
        [$texts, $plan] = self::dropFiller($texts, $plan);
        $r = $results[$last];
        return ['reply' => implode(' ', $texts), 'act' => $r['act'], 'competence' => $r['competence'],
            'query' => implode('+', array_column($results, 'query')), 'move' => $r['move'], 'claims' => $claims, 'plan' => $plan,
            'learned' => $learned, 'defects' => $defects, 'turn' => $r['turn'], 'revision' => $results[0]['revision'],
            'trace' => array_merge(...array_column($results, 'trace')), 'trace_text' => implode("\n", $trace),
            'parts' => count($results), 'input_kind' => 'intents', 'depth' => $r['depth'], 'intents' => array_column($segments, 'kind'), 'levels' => $levels,
            'solution' => array_values(array_filter(array_column($results, 'solution')))[0] ?? null,
            'imagine' => array_values(array_filter(array_column($results, 'imagine')))[0] ?? null];
    }

    /**
     * Арбитр прочтений (Rita/ai-engineer/02-TZ-UNDERSTANDING-AND-DIALOGUE.md, раздел 1; 13-IMPL-LANGUAGE-AND-SPEC-ENGINE.md,
     * раздел 1): все смысловые шлюзы входа — процесс, база знаний (ранний и поздний), текст, осознанность, живой
     * разговор, произведение, абстракция, разбор текста, план, обучение, человек, причина, масштаб, живое общение,
     * рассуждение — соревнуются по покрытию содержательных слов реплики. Проба каждого шлюза откатывается (записи базы
     * и лист разбора), действие исполняется только для победителя. На вопросе шлюз обучения главным ответом не бывает
     * (закон 1): соревнование уступает его обычному пути мышления без обучения.
     *
     * → {result: ?array — ответ победителя, ran: bool — соревнование было проведено (шлюзы пробованы)}
     * @return array{result:?array, ran:bool}
     */
    private function arbitrateReading(string $session, string $text, string $rawText, int $turn): array
    {
        if (!$this->frame()->on('arbitrator')) return ['result' => null, 'ran' => false];
        $sit = $this->sentence->understand((new RitaPerceive())->units($text));
        $content = $this->frame()->content($sit);
        $hasQuestion = ($sit['qword'] ?? null) !== null || str_contains($text, '?');
        $arb = new RitaArbitrator($this->mem);
        $gate = static fn(string $name, \Closure $propose, \Closure $execute): RitaReadingGate => new RitaReadingGate($propose, $execute, $name);
        $arb->add($gate('homonym',
            fn(RitaBoard $b): ?array => $this->readingProposeHomonym($text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteHomonym($p, $session, $turn)));
        $arb->add($gate('verify',
            fn(RitaBoard $b): ?array => $this->readingProposeVerify($text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteVerify($p, $session, $turn)));
        $arb->add($gate('hypo',
            fn(RitaBoard $b): ?array => $this->readingProposeHypo($text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteHypo($p, $session, $turn)));
        $arb->add($gate('frames',
            fn(RitaBoard $b): ?array => $this->readingProposeFrames($text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteFrames($p, $session, $turn)));
        $arb->add($gate('process_scene',
            fn(RitaBoard $b): ?array => $this->readingProposeProcessScene($session, $rawText, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteProcessScene($p, $session, $turn)));
        $arb->add($gate('know_early',
            fn(RitaBoard $b): ?array => $this->readingProposeKnow($session, $rawText, $turn, 'early', $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteKnow($p, $session, $turn, 'early')));
        $arb->add($gate('text',
            fn(RitaBoard $b): ?array => $this->readingProposeText($session, $rawText, $turn, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteText($p, $session, $turn)));
        $arb->add($gate('know_late',
            fn(RitaBoard $b): ?array => $this->readingProposeKnow($session, $rawText, $turn, 'late', $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteKnow($p, $session, $turn, 'late')));
        $arb->add($gate('aware',
            fn(RitaBoard $b): ?array => $this->readingProposeAware($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteAware($p, $session, $turn)));
        $arb->add($gate('dialog',
            fn(RitaBoard $b): ?array => $this->readingProposeDialog($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteDialog($p, $session, $turn)));
        $arb->add($gate('gist',
            fn(RitaBoard $b): ?array => $this->readingProposeGist($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteGist($p, $session, $turn)));
        $arb->add($gate('abstract',
            fn(RitaBoard $b): ?array => $this->readingProposeAbstract($text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteAbstract($p, $session, $turn)));
        $arb->add($gate('text_read',
            fn(RitaBoard $b): ?array => $this->readingProposeTextRead($text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteTextRead($p, $session, $turn)));
        $arb->add($gate('plan',
            fn(RitaBoard $b): ?array => $this->readingProposePlan($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecutePlan($p, $session, $turn)));
        $arb->add($gate('teach',
            fn(RitaBoard $b): ?array => $this->readingProposeTeach($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteTeach($p, $session, $turn)));
        $arb->add($gate('person',
            fn(RitaBoard $b): ?array => $this->readingProposePerson($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecutePerson($p, $session, $turn)));
        $arb->add($gate('cause',
            fn(RitaBoard $b): ?array => $this->readingProposeCause($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteCause($p, $session, $turn)));
        $arb->add($gate('scale',
            fn(RitaBoard $b): ?array => $this->readingProposeScale($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteScale($p, $session, $turn)));
        $arb->add($gate('live',
            fn(RitaBoard $b): ?array => $this->readingProposeLive($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteLive($p, $session, $turn)));
        $arb->add($gate('deduce',
            fn(RitaBoard $b): ?array => $this->readingProposeDeduce($session, $text, $content),
            fn(RitaBoard $b, mixed $p): array => $this->readingExecuteDeduce($p, $session, $turn)));
        if (!$arb->has()) return ['result' => null, 'ran' => false];
        $board = $this->board ?? new RitaBoard($this->mem, $session, $turn);
        $this->learningAllowed = !$hasQuestion;
        $decision = $arb->decide($board, $content, $hasQuestion);
        // Пробы откатаны вместе со своими записями в лист (block:solve, solution), а решения в кэше остались бы:
        // тогда настоящий путь взял бы готовое и ничего не записал («Дай ещё такую задачу» не нашла бы задачу).
        $this->solved = [];
        // Честная неоднозначность двух смыслов (закон 4) и запрет обучения на вопросе (закон 1): ответа арбитра нет,
        // обычный путь мышления решает дальше — но уже без обучения.
        if ($decision === null) return ['result' => null, 'ran' => true];
        $this->learnBlocked = (array)($decision['learn_blocked'] ?? []);
        if (!empty($decision['ambiguous']) || (int)($decision['winner'] ?? -1) < 0) return ['result' => null, 'ran' => true];
        return ['result' => $arb->commit($board, $decision) + ['reading' => [
            'gate' => $decision['proposal']['gate'], 'score' => $decision['score'], 'count' => $arb->count(),
            'probed' => $decision['probed'] ?? null,
            'coverage' => $decision['coverage'][$decision['winner']] ?? null,
            'unexplained' => $decision['unexplained'][$decision['winner']] ?? [],
        ]], 'ran' => true];
    }

    /**
     * Чтение шлюза. Старый шлюз признаёт реплику своей целиком и не сообщает, какие слова он разобрал, поэтому его
     * чтение заявляет полное покрытие содержательных слов, а вид и точность предметной рамки берутся из данных
     * arbitrator.gate (нормализация арбитра). Равное покрытие разрешает точнее рамка — так первые семь шлюзов
     * сохраняют прежний порядок журнала, пока каждый из них не начнёт называть объяснённые слова сам (f2-1-3 и далее).
     */
    private function readingProposal(string $gate, array $content, array $payload): array
    {
        return ['gate' => $gate, 'act' => 'tell', 'explained_tokens' => array_map(static fn($w) => (int)$w['i'], $content),
            'unexplained_serious' => [], 'payload' => $payload];
    }

    /** Проба омонимов: контрастные клаузы одного слова и вопрос о смысле (RitaHomonymSense, С4-7). */
    private function readingProposeHomonym(string $text, array $content): ?array
    {
        $h = $this->homonym($text);
        if ($h === null || ($h['answer'] ?? null) === null) return null;
        return ['gate' => 'homonym', 'act' => 'tell', 'explained_tokens' => array_map(static fn($w) => (int)$w['i'], $content),
            'unexplained_serious' => [], 'specificity' => 0.9, 'spec' => 'deduce', 'payload' => ['text' => $text]];
    }

    /** Исполнение омонимов: честный ответ с обоими смыслами, выбранным случаем или развилкой уточнения. */
    private function readingExecuteHomonym(mixed $payload, string $session, int $turn): array
    {
        $h = $this->homonym((string)($payload['text'] ?? ''));
        if ($h === null || ($h['answer'] ?? null) === null) return [];
        $status = (string)($h['status'] ?? 'known');
        return ['reply' => (string)$h['answer'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'homonym', 'move' => 'answer',
            'claims' => [['kind' => 'homonym_' . (string)($h['kind'] ?? 'diff'), 'roles' => [], 'values' => [], 'rel' => null, 'polarity' => '+', 'quant' => '',
                'status' => $status, 'proof' => (array)($h['proof'] ?? [])]],
            'plan' => [['kind' => 'homonym', 'text' => (string)$h['answer']]], 'learned' => [], 'defects' => [], 'turn' => $turn,
            'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text',
            'depth' => 'normal', 'imagine' => null, 'homonym' => $h];
    }

    /** Омонимы между клаузами — только чтение картины мира, без записи. */
    private function homonym(string $text): ?array
    {
        return (new RitaHomonymSense($this->mem, $this->world, $this->word, $this->trace))->detect($text);
    }

    /**
     * Проба сверки утверждения: сравнение величин, фазовые точки и закон сохранения энергии (RitaVerifyClaim).
     * Родовое согласие («заяц — животное») оставляем шлюзу обучения; возражение по роду и остальные слои — здесь.
     */
    private function readingProposeVerify(string $text, array $content): ?array
    {
        $v = $this->verifyClaim($text);
        if ($v === null || ($v['kind'] === 'isa' && $v['verdict'] !== 'object')) return null;
        $spec = ['law' => 0.97, 'phase' => 0.94, 'measure' => 0.9, 'isa' => 0.85][(string)$v['kind']] ?? 0.8;
        return ['gate' => 'verify', 'act' => 'tell', 'explained_tokens' => array_map(static fn($w) => (int)$w['i'], $content),
            'unexplained_serious' => [], 'specificity' => $spec, 'spec' => 'deduce', 'payload' => ['text' => $text]];
    }

    /** Исполнение сверки: согласие или доказательное возражение с адресами записей картины мира. */
    private function readingExecuteVerify(mixed $payload, string $session, int $turn): array
    {
        $v = $this->verifyClaim((string)($payload['text'] ?? ''));
        if ($v === null || ($v['kind'] === 'isa' && $v['verdict'] !== 'object') || ($v['answer'] ?? null) === null) return [];
        return ['reply' => (string)$v['answer'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'verify', 'move' => 'answer',
            'claims' => [['kind' => 'verify_' . (string)$v['kind'], 'roles' => [], 'values' => (array)($v['values'] ?? []), 'rel' => null, 'polarity' => '+', 'quant' => '',
                'status' => 'known', 'proof' => (array)($v['proof'] ?? [])]],
            'plan' => [['kind' => 'verify', 'text' => (string)$v['answer']]], 'learned' => [], 'defects' => [], 'turn' => $turn,
            'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text',
            'depth' => 'normal', 'imagine' => null, 'verify' => $v];
    }

    /** Сверка утверждения с картиной мира — только чтение, без записи (RitaVerifyClaim). */
    private function verifyClaim(string $text): ?array
    {
        return (new RitaVerifyClaim($this->mem, $this->world, $this->word, $this->trace))->verify($text);
    }

    /**
     * Проба контрфактики: «Что будет, если съесть луну?» — проверка возможности действия по роду предмета
     * (RitaVerifyClaim::hypothetical, данные hypo.*). Определение слова на такой вопрос не отвечает.
     */
    private function readingProposeHypo(string $text, array $content): ?array
    {
        $h = $this->hypothetical($text);
        // Берём только невозможное действие: где действие возможно или знакомо, обычный ход мышления (процесс,
        // рамки, удаление части) отвечает содержательнее — «нагреть лёд» и «убрать ножки» он знает.
        if ($h === null || ($h['answer'] ?? null) === null || ($h['verdict'] ?? '') !== 'impossible') return null;
        $spec = 0.93;
        return ['gate' => 'hypo', 'act' => 'tell', 'explained_tokens' => array_map(static fn($w) => (int)$w['i'], $content),
            'unexplained_serious' => [], 'specificity' => $spec, 'spec' => 'deduce', 'payload' => ['text' => $text]];
    }

    /** Исполнение контрфактики: невозможно (род не тот), возможно или честный отказ — с основанием. */
    private function readingExecuteHypo(mixed $payload, string $session, int $turn): array
    {
        $h = $this->hypothetical((string)($payload['text'] ?? ''));
        if ($h === null || ($h['answer'] ?? null) === null) return [];
        return ['reply' => (string)$h['answer'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'hypo', 'move' => 'answer',
            'claims' => [['kind' => 'hypo_' . (string)$h['verdict'], 'roles' => [], 'values' => (array)($h['values'] ?? []), 'rel' => null, 'polarity' => '+', 'quant' => '',
                'status' => 'known', 'proof' => (array)($h['proof'] ?? [])]],
            'plan' => [['kind' => 'hypo', 'text' => (string)$h['answer']]], 'learned' => [], 'defects' => [], 'turn' => $turn,
            'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text',
            'depth' => 'normal', 'imagine' => null, 'hypo' => $h];
    }

    /** Контрфактический вопрос с картиной мира — только чтение, без записи (RitaVerifyClaim::hypothetical). */
    private function hypothetical(string $text): ?array
    {
        return (new RitaVerifyClaim($this->mem, $this->world, $this->word, $this->trace))->hypothetical($text);
    }

    /** Проба рамок: шкала агрегатных состояний и числовой признак рода (RitaDeduceFrames, модуль 12). */
    private function readingProposeFrames(string $text, array $content): ?array
    {
        $f = $this->frames($text);
        if ($f === null || ($f['answer'] ?? null) === null) return null;
        return ['gate' => 'frames', 'act' => 'tell', 'explained_tokens' => array_map(static fn($w) => (int)$w['i'], $content),
            'unexplained_serious' => [], 'specificity' => 0.95, 'spec' => 'deduce', 'payload' => ['text' => $text]];
    }

    /** Исполнение рамок: ответ о состоянии вещества или числе сторон рода. */
    private function readingExecuteFrames(mixed $payload, string $session, int $turn): array
    {
        $f = $this->frames((string)($payload['text'] ?? ''));
        if ($f === null || ($f['answer'] ?? null) === null) return [];
        return ['reply' => (string)$f['answer'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'frames', 'move' => 'answer',
            'claims' => [['kind' => 'frames_' . (string)($f['kind'] ?? 'state'), 'roles' => [], 'values' => (array)($f['values'] ?? []), 'rel' => null, 'polarity' => '+', 'quant' => '',
                'status' => 'known', 'proof' => (array)($f['proof'] ?? [])]],
            'plan' => [['kind' => 'frames', 'text' => (string)$f['answer']]], 'learned' => [], 'defects' => [], 'turn' => $turn,
            'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text',
            'depth' => 'normal', 'imagine' => null, 'frames' => $f];
    }

    /** Рамки состояния и признака — только чтение картины мира, без записи (RitaDeduceFrames). */
    private function frames(string $text): ?array
    {
        return (new RitaDeduceFrames($this->mem, $this->world, $this->word, $this->trace))->solve($text);
    }

    /** Проба процесса: команда сцены или продолжение сцены прошлого хода. */
    private function readingProposeProcessScene(string $session, string $rawText, array $content): ?array
    {
        $ps = $this->processSceneCommand($rawText) ?? $this->sceneFollowup($session, $rawText);
        return $ps === null ? null : $this->readingProposal('process_scene', $content, ['raw' => $rawText]);
    }

    /** Исполнение процесса: та же сцена, что на пробе, и её постоянные записи. */
    private function readingExecuteProcessScene(mixed $payload, string $session, int $turn): array
    {
        $raw = (string)($payload['raw'] ?? '');
        $ps = $this->processSceneCommand($raw) ?? $this->sceneFollowup($session, $raw);
        if ($ps === null) return [];
        if (isset($ps['scene']['id'])) $this->wmSet($session, 'pscene', 'scene', $turn, (string)$ps['scene']['id']);
        return ['reply' => $ps['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'process_scene', 'move' => 'answer',
            'claims' => [], 'plan' => [['kind' => 'process_scene', 'text' => $ps['reply']]], 'learned' => [], 'defects' => [],
            'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text',
            'depth' => 'normal', 'imagine' => null, 'scene' => $ps['scene']];
    }

    /** Проба базы знаний: ранний ответ по прочитанному или поздний по спору источников и чужой теме. */
    private function readingProposeKnow(string $session, string $rawText, int $turn, string $stage, array $content): ?array
    {
        $kn = $this->knowGate($session, $rawText, $turn, $stage);
        if ($kn === null) return null;
        return $this->readingProposal($stage === 'early' ? 'know_early' : 'know_late', $content,
            ['raw' => $rawText, 'stage' => $stage, 'intent' => (string)$kn['intent']]);
    }

    /** Исполнение базы знаний: ответ и запись предмета разговора. */
    private function readingExecuteKnow(mixed $payload, string $session, int $turn, string $stage): array
    {
        $raw = (string)($payload['raw'] ?? '');
        $kn = $this->knowGate($session, $raw, $turn, $stage);
        if ($kn === null) return [];
        $intent = 'know_' . $kn['intent'];
        return ['reply' => $kn['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'text_' . $intent, 'move' => 'answer',
            'claims' => [], 'plan' => [['kind' => 'text', 'text' => $kn['reply']]], 'learned' => [], 'defects' => [],
            'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text',
            'depth' => 'normal', 'imagine' => null];
    }

    /** Проба слоя смысла текста: текст рассказа, вопрос о прочитанном по ролям. */
    private function readingProposeText(string $session, string $rawText, int $turn, array $content): ?array
    {
        $tx = $this->textGate($session, $rawText, $turn);
        if ($tx === null) return null;
        return $this->readingProposal('text', $content, ['raw' => $rawText, 'intent' => (string)($tx['intent'] ?? '')]);
    }

    /** Исполнение слоя текста: ответ по роли и запись прочитанного. */
    private function readingExecuteText(mixed $payload, string $session, int $turn): array
    {
        $raw = (string)($payload['raw'] ?? '');
        $tx = $this->textGate($session, $raw, $turn);
        if ($tx === null) return [];
        return ['reply' => $tx['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'text_' . (string)($tx['intent'] ?? ''), 'move' => 'answer',
            'claims' => [], 'plan' => [['kind' => 'text', 'text' => $tx['reply']]], 'learned' => [], 'defects' => [],
            'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text',
            'depth' => 'normal', 'imagine' => null];
    }

    /** Проба осознанности: основание прошлого ответа, операция над ним, вопрос о себе. */
    private function readingProposeAware(string $session, string $text, array $content): ?array
    {
        $aw = $this->awareGate($session, $text);
        return $aw === null ? null : $this->readingProposal('aware', $content, ['text' => $text]);
    }

    /** Исполнение осознанности: ответ, основание хода и память об ожидании вложенного утверждения. */
    private function readingExecuteAware(mixed $payload, string $session, int $turn): array
    {
        $aw = $this->awareGate($session, (string)($payload['text'] ?? ''));
        if ($aw === null) return [];
        return $aw + ['sense' => $this->replySense];
    }

    /** Проба живого разговора: сказанное о собеседнике, просьба, отказ, разговорная реплика. */
    private function readingProposeDialog(string $session, string $text, array $content): ?array
    {
        $dg = $this->dialogGate($session, $text);
        return $dg === null ? null : $this->readingProposal('dialog', $content, ['text' => $text]);
    }

    /** Исполнение живого разговора: ответ и запись сказанного о собеседнике. */
    private function readingExecuteDialog(mixed $payload, string $session, int $turn): array
    {
        $dg = $this->dialogGate($session, (string)($payload['text'] ?? ''));
        if ($dg === null) return [];
        return ($this->dialogBrief ? $this->dialogClean($dg, '', '') : $dg) + ['sense' => $this->replySense];
    }

    /** Проба базы смысла произведения: свободная речь о книге, её герое, месте, цели. */
    private function readingProposeGist(string $session, string $text, array $content): ?array
    {
        $this->assumed = null;
        $gt = $this->gistTalk($session, $text);
        return $gt === null ? null : $this->readingProposal('gist', $content, ['text' => $text]);
    }

    /** Исполнение базы смысла произведения: ответ, предмет разговора и поправка нейросетевого слоя. */
    private function readingExecuteGist(mixed $payload, string $session, int $turn): array
    {
        $this->assumed = null;
        $gt = $this->gistTalk($session, (string)($payload['text'] ?? ''));
        if ($gt === null) return [];
        if (isset($gt['work'])) $this->wmSet($session, 'gist_work', 'work', $turn, (string)$gt['work']);
        if ($this->assumed !== null) $gt['reply'] = sprintf((string)$this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'neural.say' AND version = 1 AND key_name = 'assumed'"), $this->assumed['value']) . ' ' . $gt['reply'];
        return ['reply' => $gt['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'gist', 'move' => 'answer',
            'claims' => [], 'plan' => [['kind' => 'gist', 'text' => $gt['reply']]], 'learned' => [], 'defects' => [],
            'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text',
            'depth' => 'normal', 'imagine' => null];
    }

    /** Проба чтения текста: явная команда «разбери текст» объясняет всю реплику целиком; иначе — не её. */
    private function readingProposeTextRead(string $text, array $content): ?array
    {
        $read = $this->readTextCommand($text);
        if ($read === null) return null;
        return ['gate' => 'text_read', 'act' => 'tell',
            'explained_tokens' => array_map(static fn($w) => (int)$w['i'], $content),
            'unexplained_serious' => [], 'specificity' => 0.6, 'spec' => 'world', 'payload' => $read];
    }

    /** Исполнение чтения текста: ответ хода тем же составом, что и раньше у отдельного шлюза. */
    private function readingExecuteTextRead(mixed $payload, string $session, int $turn): array
    {
        $read = (array)$payload;
        return ['reply' => $read['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'text_read', 'move' => 'answer',
            'claims' => [], 'plan' => [['kind' => 'text_read', 'text' => $read['reply']]], 'learned' => [], 'defects' => [],
            'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1,
            'input_kind' => 'text', 'depth' => 'normal', 'imagine' => null, 'entities' => $read['entities']];
    }

    /**
     * Проба абстракции (процессы как система систем): «Что общего у …», «Что бывает с …», «К чему приводит …»,
     * «Проиграй …» — команда из данных abstract.cmd.
     */
    private function readingProposeAbstract(string $text, array $content): ?array
    {
        return $this->abstractCommand($text) === null ? null : $this->readingProposal('abstract', $content, ['text' => $text]);
    }

    /** Исполнение абстракции: тот же разбор команды, ответ хода и сцена воображения плеера. */
    private function readingExecuteAbstract(mixed $payload, string $session, int $turn): array
    {
        $ab = $this->abstractCommand((string)($payload['text'] ?? ''));
        if ($ab === null) return [];
        return ['reply' => $ab['reply'], 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'process_abstract', 'move' => 'answer',
            'claims' => [], 'plan' => [['kind' => 'process_abstract', 'text' => $ab['reply']]], 'learned' => [], 'defects' => [],
            'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'text',
            'depth' => 'normal', 'imagine' => $ab['imagine'] ?? null];
    }

    /** Проба плана: реплика с признаком порядка и цели (вопросы сюда не попадают — их разбирает рассуждение). */
    private function readingProposePlan(string $session, string $text, array $content): ?array
    {
        if (str_contains($text, '?')) return null;
        return $this->planTask($session, $text) === null ? null : $this->readingProposal('plan', $content, ['text' => $text]);
    }

    /** Исполнение плана: шаги, их действия и вопросы человека. */
    private function readingExecutePlan(mixed $payload, string $session, int $turn): array
    {
        return $this->planTask($session, (string)($payload['text'] ?? '')) ?? [];
    }

    /** Проба обучения: просьба учить, ход урока, ответ на вопрос урока. Шлюз записи (arbitrator.learn_gate). */
    private function readingProposeTeach(string $session, string $text, array $content): ?array
    {
        return $this->teach($session, $text) === null ? null : $this->readingProposal('teach', $content, ['text' => $text]);
    }

    /** Исполнение обучения: ответ урока и состояние урока в рабочей памяти собеседника. */
    private function readingExecuteTeach(mixed $payload, string $session, int $turn): array
    {
        return $this->teach($session, (string)($payload['text'] ?? '')) ?? [];
    }

    /** Проба вопроса о собеседнике: «что ты обо мне знаешь?», «о чём говорили?» — из карты человека. */
    private function readingProposePerson(string $session, string $text, array $content): ?array
    {
        return $this->aboutPerson($session, $text) === null ? null : $this->readingProposal('person', $content, ['text' => $text]);
    }

    /** Исполнение ответа о собеседнике: факты из переписки и вывод блока в лист разбора. */
    private function readingExecutePerson(mixed $payload, string $session, int $turn): array
    {
        return $this->aboutPerson($session, (string)($payload['text'] ?? '')) ?? [];
    }

    /** Проба памяти причин: объяснение человека («…, потому что …») или вопрос «почему …?» о сказанном раньше. */
    private function readingProposeCause(string $session, string $text, array $content): ?array
    {
        return $this->causeMemory($session, $text) === null ? null : $this->readingProposal('cause', $content, ['text' => $text]);
    }

    /** Исполнение памяти причин: причина запоминается в лист разбора или ответ берётся из сказанного раньше. */
    private function readingExecuteCause(mixed $payload, string $session, int $turn): array
    {
        return $this->causeMemory($session, (string)($payload['text'] ?? '')) ?? [];
    }

    /** Проба смены слоя масштаба: реплика только о слое («посмотри под микроскопом») — ответ о новом слое. */
    private function readingProposeScale(string $session, string $text, array $content): ?array
    {
        $sc = $this->scaleShift($session, $text);
        return $sc === null || empty($sc['only']) ? null : $this->readingProposal('scale', $content, ['text' => $text]);
    }

    /** Исполнение смены слоя: новый слой, его название и прибор; слой записан в рабочую память. */
    private function readingExecuteScale(mixed $payload, string $session, int $turn): array
    {
        $sc = $this->scaleShift($session, (string)($payload['text'] ?? ''));
        if ($sc === null || empty($sc['only'])) return [];
        $reply = (new RitaSpeak($this->word, $this->world, $this->branch, $this->mem, new RitaTrace()))->realize('scale_set',
            ['kind' => 'scale_set', 'roles' => [], 'values' => ['title' => $sc['title'], 'tool' => $sc['tool']]], []) . '.';
        $this->board?->conclude('scale', ['scale' => $sc['scale'], 'title' => $sc['title']], (string)($payload['text'] ?? ''));
        return ['reply' => $reply, 'act' => 'request', 'competence' => 'talk.answer', 'query' => 'scale_set', 'move' => 'answer',
            'claims' => [], 'plan' => [['kind' => 'scale_set', 'text' => $reply]], 'learned' => [], 'defects' => [],
            'turn' => $turn, 'revision' => $this->mem->revision(), 'trace' => [], 'trace_text' => '', 'parts' => 1, 'input_kind' => 'scale',
            'depth' => 'normal', 'imagine' => null, 'scale' => $sc['scale']];
    }

    /** Проба живого общения: прощание, благодарность, «что ты сейчас делаешь?», вопрос о самой Рите. */
    private function readingProposeLive(string $session, string $text, array $content): ?array
    {
        return $this->liveReader()->detect($text) === null ? null : $this->readingProposal('live', $content, ['text' => $text]);
    }

    /** Исполнение живого общения: ответ хода тем же путём, что и у отдельного шлюза. */
    private function readingExecuteLive(mixed $payload, string $session, int $turn): array
    {
        $text = (string)($payload['text'] ?? '');
        if ($this->liveReader()->detect($text) === null) return [];
        return $this->thinkOne($session, $text, ['input' => ['kind' => 'live']]) + ['parts' => 1, 'input_kind' => 'live'];
    }

    /** Чтец живого общения на картине мира этой реплики (как в прежнем раннем выходе). */
    private function liveReader(): RitaLive
    {
        return new RitaLive($this->mem, $this->world, $this->word, $this->speak);
    }

    /**
     * Проба рассуждения по посылкам: условия реплики и вопрос — одно целое; вопросы с частицей «ли» и без неё,
     * задачи и списки идут своим путём (их решает понимание задач), поэтому проба их не берёт.
     */
    private function readingProposeDeduce(string $session, string $text, array $content): ?array
    {
        $in = (new RitaInput($this->mem, $this->branch, $this->word, new RitaTrace()))->classify($text);
        if (in_array($in['kind'], ['url', 'code', 'list'], true)) return null;
        if (count($in['parts']) > 1) {
            foreach ($this->comprehension()->segments($in['parts']) as $sg)
                if ($sg['kind'] === 'task' && $this->solveText($sg['text']) !== null) return null;
        }
        $deduce = new RitaDeduce($this->mem, $this->word, fn() => $this->world);
        $ctx = $deduce->context($session);
        $sol = $deduce->looks($text, $ctx !== []) ? $deduce->solve($text, $ctx) : null;
        $proved = $text;
        if ($sol === null) {
            foreach ($deduce->rewrites($text) as $tx) {
                if (!$deduce->looks($tx, $ctx !== [])) continue;
                $s2 = $deduce->solve($tx, $ctx);
                if ($s2 !== null && in_array($s2['kind'], ['yes', 'no'], true)) { $sol = $s2; $proved = $tx; break; }
            }
        }
        return $sol === null ? null : $this->readingProposal('deduce', $content, ['text' => $proved, 'solution' => $sol]);
    }

    /** Исполнение рассуждения: готовый вывод — вход хода (задача, доказательство, да/нет). */
    private function readingExecuteDeduce(mixed $payload, string $session, int $turn): array
    {
        if (!is_array($payload['solution'] ?? null)) return [];
        $this->deduced = $payload['solution'];
        try { $r = $this->thinkOne($session, (string)($payload['text'] ?? ''), ['input' => ['kind' => 'deduce']]); }
        finally { $this->deduced = null; }
        return $r + ['parts' => 1, 'input_kind' => 'deduce'];
    }

    private function utterance(): RitaUtterance
    {
        if ($this->utter === null || $this->utterWorld !== $this->world) { $this->utter = new RitaUtterance($this->mem, $this->world, $this->branch); $this->utterWorld = $this->world; }
        return $this->utter;
    }
}
