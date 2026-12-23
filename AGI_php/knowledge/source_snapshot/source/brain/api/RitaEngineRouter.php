<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaEngine.php';
require_once __DIR__ . '/../knowledge/lexicon/RitaMorph.php';
require_once __DIR__ . '/RitaTasks.php';
require_once __DIR__ . '/../knowledge/world/RitaGraph.php';
require_once __DIR__ . '/../competences/math/RitaSolve.php';
require_once __DIR__ . '/../language/speech/RitaStory.php';
require_once __DIR__ . '/../reasoning/RitaReason.php';
require_once __DIR__ . '/../competences/math/RitaMath.php';
require_once __DIR__ . '/../knowledge/registry/RitaAlgorithmCatalog.php';
require_once __DIR__ . '/../reasoning/RitaChain.php';
require_once __DIR__ . '/../knowledge/registry/RitaAlgorithms.php';
require_once __DIR__ . '/../knowledge/rules/RitaInference.php';
require_once __DIR__ . '/../reasoning/RitaAssociation.php';
require_once __DIR__ . '/../language/understanding/RitaAmbiguity.php';
require_once __DIR__ . '/../reasoning/RitaCreation.php';
require_once __DIR__ . '/../reasoning/RitaDialogue.php';
require_once __DIR__ . '/../knowledge/registry/RitaDependencyGraph.php';
require_once __DIR__ . '/../knowledge/registry/RitaExamples.php';
require_once __DIR__ . '/RitaHandlers.php';
require_once __DIR__ . '/../infra/RitaAccess.php';
require_once __DIR__ . '/../infra/RitaErrors.php';
require_once __DIR__ . '/../ports/RitaPorts.php';
require_once __DIR__ . '/RitaApi.php';

/**
 * /api/v1/rita и /api/v2/rita — Рита на сервере (знания, опыт и структурированная инженерная проверка).
 * Версия API: адрес /api/v1/rita и прежний /api/rita — версия 1, /api/v2/rita — версия 2; без номера версию
 * можно назвать заголовком X-Rita-Api-Version. Новое только дополняет ответ, поэтому старые клиенты не ломаются:
 *   GET  /rita/api                   описание версий, маршрутов реестра, полей и кодов (администратору)
 *   GET  /rita/kb                    снимок базы знаний и общие выученные веса (публично, кэшируется)
 *   GET  /rita/know?q=               поиск сущностей; /know/{id} — факты и связи; /know/{id}/neighbors — соседи
 *   POST /rita/story                 рассказ о сущности { entity }
 *   POST /rita/story/book            описание книги { book }
 *   POST /rita/story/journal         описание журнала или статьи { journal }
 *   POST /rita/engineer              проверка { product, params?, improve? } по общей базе правил (публично)
 *   POST /rita/engineer/beam         расчёт { spanMm, widthMm, heightMm, loadN, material: { E, yield } } (публично)
 *   POST /rita/morph                 разбор словоформы { word } → лемма и признаки (публично, RitaMorph.php)
 *   POST /rita/morph/lemmatize       лемма и часть речи { word } (обёртка над разбором)
 *   POST /rita/morph/inflect         словоизменение { lemma, gram } → { form, gram } или null
 *   POST /rita/morph/agree           согласование { word, gram } → { word, lemma, form, gram } или null
 *   POST /rita/morph/derive          словообразовательный разбор { word } → { word, base, affix, model, root?, derivations }
 *   POST /rita/morph/parse           смысл фразы { text } → { construction, command: { cmd, args }, rcl, roles }
 *   POST /rita/rating                оценка работы Риты { episodeAt, request, score, comment, correction }
 *   POST /rita/note                  заметка { kind: text | voice | screenshot | link, text, url, image, episodeAt }
 *   POST /rita/example               пример для обучения { text, expect }
 *   GET  /rita/feedback?status=new   опыт пользователей на разбор (администратору)
 *   GET  /rita/feedback/{id}/image   снимок к заметке (администратору)
 *   PUT  /rita/feedback/{id}         отметить разобранное { status } (администратору)
 *   PUT  /rita/learned               общие выученные поправки и слова { learned, lexemes } (администратору)
 *   POST /rita/photo                 образец «фото → эскиз» { image, name, summary, params, result, entities } (вошедшим)
 *   GET  /rita/photo?status=new      образцы на разбор (администратору); GET /rita/photo/{id} — целиком с фото
 *   PUT  /rita/photo/{id}            разметка { label, correction, status } (администратору)
 *   POST /rita/product               выученное изделие { product, kind, src, trust? } (вошедшим; trust — администратору)
 *   GET  /rita/products?status=      выученные изделия (администратору); PUT /rita/product { name, status } — решение
 *   POST /rita/question              вопрос Риты { kind, subject, ask, options, request } (всем — пробелы копятся)
 *   GET  /rita/questions?status=open вопросы Риты (всем: ответить может любой вошедший)
 *   POST /rita/answer                ответ { id, answer, product? } (вошедшим) — «как табурет» → изделие
 *   POST /rita/reflect               оценить опыт сейчас (администратору; иначе — фоновый обработчик раз в час)
 *   GET  /rita/mind                  состояние разума: изделия, вопросы, журнал решений (администратору)
 *   GET  /rita/consciousness         состояние своего активного сеанса ?session=… (после входа)
 *   POST /rita/consciousness/start|pause|resume|stop  управление своим сеансом { session } (после входа)
 *   POST /rita/consciousness/dismiss  убрать рассмотренный пункт { session, kind, target } (после входа)
 *   POST /rita/consciousness/compare  сопоставить два представленных отчёта { session, baseline, candidate } (после входа)
 *   POST /rita/solution              развёрнутое решение сразу { text } → { state, answer, solution: rita-solution/1, steps }
 *                                     или { question } — чего не хватает (37-SOLUTION; всем, без записи задачи)
 *   POST /rita/solution/check        «реши сам»: шаг человека { text, method, step, answer } → { verdict, note, final }
 *   POST /rita/solution/review       разбор чужого решения { text, work } → { lines, first_error, final, summary }
 *   POST /rita/consciousness/goal     поставить задачу { session, text } — план шагов, исполнение кругами (после входа)
 *   POST /rita/consciousness/cancel   отменить задачу { session, goal } (после входа)
 *   GET  /rita/access                свои области прав: просмотр, кандидаты, подтверждение, активация, откат
 *   GET  /rita/handlers              инвентаризация публичных методов доверенных классов, кандидаты (администратору)
 *   GET  /rita/versions              реестр версий алгоритмов и настроек, страницами limit/offset (администратору)
 *   POST /rita/versions              новая версия { kind, name, label, state?, hash?, source } (администратору)
 *   GET  /rita/versions/{id}/impact  влияние версии: цепочка зависимых, зависимости, missing, blocking, страницами
 *                                     limit/offset/depth; большой граф ограничен узлами и временем (администратору)
 *   GET  /rita/versions/{id}/log     журнал версии: hash, источник, автор (администратору)
 *   POST /rita/versions/{id}/change  activate | retire | rollback, dryRun, expectedHash (или If-Match); устаревший
 *                                     hash — 409 VERSION_CONFLICT с актуальной версией, без чужой потери;
 *                                     при незакрытой критичной связи — 409
 *   POST /rita/versions/bulk         массовая проверка (mode=validate) или применение (mode=apply) нескольких
 *                                     версий одной транзакцией с отчётом по каждой (администратору)
 *   GET  /rita/audit                 журнал аудита: кто, что, версия, время и основание; фильтры area, action,
 *                                     actor, subject, from, to, q (администратору)
 *   GET  /rita/audit/export          выгрузка журнала аудита (format=json | csv) с теми же фильтрами (администратору)
 *   GET  /rita/registry/export       выгрузка реестра версий, зависимостей и состояний одним JSON (администратору)
 *   POST /rita/registry/import       проверка (mode=validate) или загрузка (mode=apply) файла реестра с
 *                                     проверкой схемы и hash; policy=skip | overwrite (администратору)
 *   GET  /rita/registry/snapshot     версионированный снимок алгоритмов и версий для отдельного зеркала; ETag и
 *                                     If-None-Match, секреты и свободный текст не копируются (администратору)
 *   GET  /rita/registry/health       готовность реестра: хранилище и целостность активных версий; healthy |
 *                                     degraded | unavailable, при недоступном хранилище — 503 (администратору)
 *   GET  /rita/registry/schema       состояние схемы реестра: версия, hash, недостающие таблицы, выученный слой
 *                                     и журнал миграций, без изменений базы (администратору)
 *   POST /rita/registry/schema       безопасно применить недостающие таблицы, колонки и индексы; повтор
 *                                     идемпотентен, данные и выученный слой сохраняются (администратору)
 *   GET  /rita/version-links         реестр связей from → to, страницами limit/offset (администратору)
 *   POST /rita/version-links         связь { from, to, kind?, critical?, state?, note? } (администратору)
 *   PUT  /rita/version-links/{id}    закрыть/открыть связь { state: open | closed, note? } (администратору)
 *   GET  /rita/manifests             manifest доверенных артефактов и их сверка с файлом (администратору)
 *   POST /rita/manifests             зафиксировать manifest { kind?, name, version, file, hash?, state?, source } (администратору)
 *   GET  /rita/drift                 состояние активных manifest: ok | drift с причинами (администратору)
 *   GET  /rita/manifests/{id}        один manifest с проверкой (администратору)
 *   GET  /rita/manifests/{id}/log    журнал manifest: hash, версия, источник, автор (администратору)
 *   POST /rita/manifests/{id}/activate   активация только при совпадении; при drift — 409 (администратору)
 *   POST /rita/manifests/{id}/rebaseline явно принять текущий файл как новую версию (администратору)
 *   POST /rita/manifests/{id}/retire     отозвать доверие (администратору)
 *   POST /rita/integrity/check       прогон проверки целостности { scope?, runKey?, source? } (администратору)
 *   GET  /rita/integrity/runs        записанные прогоны и их статусы match | drift | missing (администратору)
 *   GET  /rita/integrity/runs/{id}   прогон с проверенными записями (администратору)
 *   GET  /rita/integrity/schedules   расписания проверки, срок и последний прогон (администратору)
 *   POST /rita/integrity/schedules   расписание { name, intervalMinutes, scope?, enabled?, nextDueAt? }
 *   PUT  /rita/integrity/schedules/{id} изменить расписание (администратору)
 *   POST /rita/integrity/due         выполнить наступившие расписания; фонового процесса нет (администратору)
 *   POST  /rita/tasks                задача автономной работы { text, limits, project } (вошедшим; RitaTasks.php)
 *   GET   /rita/tasks?status=&all=    задачи человека (all — администратору: все)
 *   POST  /rita/tasks/claim           исполнителю: своя начатая или первая в очереди { executor, all? } (нет — 204)
 *   GET   /rita/tasks/{id}            задача и дерево хода; PATCH — пауза, продолжение, остановка, состояние исполнителя
 *   POST  /rita/tasks/{id}/nodes      узлы дерева от исполнителя { nodes }
 *   POST  /rita/think                мозг Риты (Rita/brain): { text? | event: open|idle|typing, session, now?: ЧЧ:ММ, depth?: fast|normal|deep|max, vision?: rita-vision-scene/1 }
 *                                    → { reply, act, query, move, turn, revision, answer: rita-answer/1 } — всем; след — администратору (trace: true)
 *   GET   /rita/cell?address=        режим редактирования (Rita/docs/15-TRACE.md, раздел 6): строка ячейки из следа, кто её
 *                                    читал, где она в SQL-ветке (право «Просмотр»); GET /rita/cell/log?address= — журнал правок
 *   POST  /rita/cell/edit            { address, set, reason, replay? } — правка живой памяти (право «Активация»)
 *   POST  /rita/cell/undo            { rev, replay? } — отмена правки новой записью журнала (право «Откат»)
 *   GET   /rita/machine              активные программы минимальной машины (Rita/docs/03-MACHINE.md): id, вход, выход
 *   POST  /rita/machine/run          { prog, input, maxSteps?, trace? } → rita-machine/1 и прочитанные ячейки памяти;
 *                                    бюджет шагов: гостю до 100 000, вошедшему до 1 000 000, администратору — бюджет программы
 * Оценки и заметки принимаются и от гостей (опыт копится), снимки — только от вошедших.
 */
final class RitaEngineRouter
{
    private const ADMIN_ROLES = ['ADMIN', 'SUPER_ADMIN', 'CENTER_DIRECTOR'];

    public function __construct(private RitaEngine $service) {}

    public static function canHandle(string $path): bool { return (bool)preg_match('#^/api(?:/v[0-9]+)?/rita(?:/|$)#', $path); }

    /**
     * Ошибка базы внутри реестра — тот же код DATABASE_UNAVAILABLE, что и при недоступной базе на входе, а не
     * безымянная 500: администратор видит, что данные не изменены и повторить можно позже.
     */
    public function dispatch(RequestContext $ctx, string $method, string $path, array $query, ?array $body): array
    {
        $parsed = RitaApi::parse($path);
        try {
            $version = RitaApi::negotiate($parsed, $ctx->headers);
            $result = $this->route($ctx, $method, $parsed['path'], $query, $body, $version);
            // Версия видна в заголовке на каждом ответе, добавки версии 2 — только рядом со старыми полями.
            $result['headers'] = array_merge($result['headers'] ?? ['Cache-Control' => 'no-store'], RitaApi::headers($version));
            if (empty($result['raw'])) $result['body'] = RitaApi::shape($version, $parsed['path'], $result['body'] ?? null);
            return $result;
        } catch (PDOException $e) {
            throw RitaErrors::problem('DATABASE_UNAVAILABLE', null, ['driver' => $e->getCode()]);
        }
    }

    private function route(RequestContext $ctx, string $method, string $p, array $query, ?array $body, string $version): array
    {
        $uid = $ctx->isAuthenticated() ? $ctx->getUserId() : null;
        $roles = array_map('strtoupper', $ctx->getRoles());
        $admin = $uid !== null && (bool)array_intersect($roles, self::ADMIN_ROLES);
        $needAdmin = function () use ($admin): void { if (!$admin) throw RitaErrors::problem('FORBIDDEN', 'Только администратору.'); };
        // Область прав проверяется только после действующей проверки ADMIN_ROLES: обойти её нельзя.
        $need = function (string $area) use ($admin, $roles): void {
            if (!$admin) throw RitaErrors::problem('FORBIDDEN', 'Только администратору.');
            if (!RitaAccess::allows($roles, $area)) {
                throw RitaErrors::problem('PERMISSION_DENIED',
                    'Недостаточно прав: нужна область «' . RitaAccess::label($area) . '».',
                    ['required' => $area, 'permissions' => RitaAccess::permissions($roles)]);
            }
        };
        $ok = fn(array $b, int $status = 200, array $headers = ['Cache-Control' => 'no-store']) => ['status' => $status, 'body' => $b, 'headers' => $headers];
        $in = $body ?? [];
        $s = $this->service;

        // Описание версий и совместимости маршрутов реестра: тот же контракт видят клиент и поддержка.
        if ($method === 'GET' && $p === '/api') {
            $need('view');
            return $ok(RitaApi::describe($version));
        }

        // Свои области прав: только вошедшему, без данных реестра. Нужно панели, чтобы не показывать чужие кнопки.
        if ($method === 'GET' && $p === '/access') {
            if ($uid === null) throw RitaErrors::problem('UNAUTHORIZED', 'Права видны после входа.');
            return $ok(RitaAccess::summary($roles, $admin));
        }

        // Единый набор кодов ошибок реестра: тот же, что применяют проверки ниже. Нужен панели и поддержке,
        // чтобы код в ответе расшифровывался одинаково. Только просмотр, без данных реестра.
        if ($method === 'GET' && $p === '/error-codes') {
            $need('view');
            return $ok(['format' => 'rita-error-codes/1', 'codes' => RitaErrors::catalog()]);
        }

        if ($method === 'GET' && $p === '/kb') return $ok($s->snapshot(), 200, ['Cache-Control' => 'public, max-age=300']);
        if ($method === 'POST' && $p === '/story') return $ok((new RitaStory($s->snapshot()))->story(is_string($in['entity'] ?? null) ? $in['entity'] : ''));
        if ($method === 'POST' && $p === '/story/book') return $ok((new RitaStory($s->snapshot()))->bookSummary(is_string($in['book'] ?? null) ? $in['book'] : ''));
        if ($method === 'POST' && $p === '/story/journal') return $ok((new RitaStory($s->snapshot()))->journalSummary(is_string($in['journal'] ?? null) ? $in['journal'] : ''));
        if ($method === 'POST' && $p === '/solve') {
            $solve = new RitaSolve($s->snapshot());
            return $ok(match ($in['kind'] ?? null) {
                'arithmetic' => $solve->arithmetic(is_string($in['expr'] ?? null) ? $in['expr'] : ''),
                'equation' => $solve->equation($in),
                'geometry' => $solve->geometry($in),
                'physics' => $solve->physics($in),
                'chemistry' => $solve->chemistry($in),
                'formula' => $solve->formula(is_string($in['id'] ?? null) ? $in['id'] : '', is_array($in['vars'] ?? null) ? $in['vars'] : []),
                default => throw new MirProblem(422, 'VALIDATION_ERROR', 'Неизвестный вид задачи.'),
            });
        }
        if ($method === 'GET' && $p === '/know') return $ok((new RitaGraph($s->snapshot()))->search(is_string($query['q'] ?? null) ? $query['q'] : ''));
        if ($method === 'GET' && preg_match('#^/know/([A-Za-z0-9_-]+)(/neighbors)?$#', $p, $x)) {
            $graph = new RitaGraph($s->snapshot());
            if (!empty($x[2])) return $ok($graph->neighbors($x[1]));
            $entity = $graph->entity($x[1]);
            if ($entity === null) throw new MirProblem(404, 'NOT_FOUND', 'Сущность не найдена.');
            return $ok($entity);
        }
        if ($method === 'POST' && preg_match('#^/math/(percent|proportion|stats|probability|truth|syllogism|sets)$#', $p, $math)) {
            try {
                if ($math[1] === 'truth') {
                    if (!is_string($in['expr'] ?? null) || !is_array($in['vars'] ?? null)) throw new InvalidArgumentException('Укажите выражение и переменные.');
                    return $ok(RitaMath::truth($in['expr'], $in['vars']));
                }
                if ($math[1] === 'sets') {
                    if (!is_array($in['a'] ?? null) || !is_array($in['b'] ?? null) || !is_string($in['op'] ?? null)) throw new InvalidArgumentException('Укажите два списка и операцию.');
                    return $ok(RitaMath::sets($in['a'], $in['b'], $in['op']));
                }
                if ($math[1] === 'stats') {
                    if (!isset($in['values']) || !is_array($in['values'])) throw new InvalidArgumentException('Укажите список values.');
                    return $ok(RitaMath::stats($in['values']));
                }
                return $ok(RitaMath::{$math[1]}($in));
            } catch (InvalidArgumentException $e) {
                throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage());
            }
        }
        if ($method === 'POST' && $p === '/reason/dialogue') {
            if (!isset($in['state']) || !is_array($in['state']) || !isset($in['text']) || !is_string($in['text']) || trim($in['text']) === '') {
                throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите состояние диалога и текст.');
            }
            return $ok((new RitaReason($s->snapshot()))->dialogue($in['state'], $in['text']));
        }
        if ($method === 'POST' && $p === '/reason/explain') {
            if (!isset($in['entity']) || !is_string($in['entity']) || trim($in['entity']) === '') throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите сущность.');
            return $ok((new RitaReason($s->snapshot()))->explain($in['entity']));
        }
        if ($method === 'POST' && $p === '/reason/analogy') {
            if (!isset($in['entity']) || !is_string($in['entity']) || trim($in['entity']) === '' ||
                (array_key_exists('limit', $in) && (!is_int($in['limit']) || $in['limit'] < 1))) {
                throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите сущность и положительный целый предел.');
            }
            return $ok((new RitaReason($s->snapshot()))->analogy($in['entity'], $in['limit'] ?? 5));
        }
        if ($method === 'POST' && $p === '/reason/compare') {
            foreach (['a', 'b'] as $key) {
                if (!isset($in[$key]) || !is_string($in[$key]) || trim($in[$key]) === '') throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите две сущности.');
            }
            return $ok((new RitaReason($s->snapshot()))->compare($in['a'], $in['b']));
        }
        if ($method === 'POST' && $p === '/reason/qa') {
            if (!isset($in['question']) || !is_string($in['question']) || trim($in['question']) === '') {
                throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите вопрос.');
            }
            return $ok((new RitaReason($s->snapshot()))->qa($in['question']));
        }
        if ($method === 'POST' && ($p === '/reason/deduce' || $p === '/reason/infer')) {
            if (!isset($in['entity']) || !is_string($in['entity']) || trim($in['entity']) === '' ||
                ($p === '/reason/deduce' && (!isset($in['rel']) || !is_string($in['rel']) || trim($in['rel']) === ''))) {
                throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите сущность и связь.');
            }
            $reason = new RitaReason($s->snapshot());
            return $ok($p === '/reason/deduce' ? $reason->deduce($in['entity'], $in['rel']) : $reason->infer($in['entity']));
        }
        if ($method === 'POST' && $p === '/reason') {
            try { return $ok((new RitaInference($s->snapshot()))->run($in)); }
            catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage()); }
        }
        if ($method === 'POST' && $p === '/explain') {
            $entity = is_string($in['entity'] ?? null) ? trim($in['entity']) : '';
            if ($entity === '') throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите сущность.');
            $graph = new RitaGraph($s->snapshot());
            $card = $graph->entity($entity);
            if ($card === null) throw new MirProblem(404, 'NOT_FOUND', 'Сущность не найдена.');
            $snapshot = $s->snapshot();
            $base = (new RitaReason($snapshot))->explain($entity);
            try {
                $reasoning = (new RitaInference($snapshot))->run(['entity' => $entity,
                    'limits' => ['maxDepth' => 8, 'maxSteps' => 200, 'maxMillis' => 1500]]);
            } catch (InvalidArgumentException $e) {
                throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage());
            }
            return $ok(['format' => 'rita-explain/1',
                'snapshot' => is_string($snapshot['version'] ?? null) ? $snapshot['version'] : null,
                'entity' => $entity, 'title' => $card['title_ru'] ?? $entity, 'kind' => $card['kind'] ?? null,
                'text' => $base['text'], 'facts' => $base['facts'], 'links' => $base['links'],
                'evidence' => array_values(array_map(static fn($fact) => (string)($fact['id'] ?? ''), $base['facts'])),
                'reasoning' => ['steps' => $reasoning['steps'], 'proof' => $reasoning['proof'], 'partial' => $reasoning['partial'],
                    'stop' => $reasoning['stop'], 'limits' => $reasoning['limits'], 'used' => $reasoning['used']]]);
        }
        if ($method === 'POST' && $p === '/analogy') {
            try { return $ok((new RitaAssociation($s->snapshot()))->run($in)); }
            catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage()); }
        }
        if ($method === 'POST' && $p === '/eye') {
            // Пакетное обучение образам (Rita/docs/30-IMAGINATION.md, раздел 10; D-233m): разметка глаза-учителя многих
            // снимков → контуры и ядро образов. Пишет в память — только администратор.
            $needAdmin();
            $items = $in['items'] ?? null;
            if (!is_array($items) || count($items) < 1 || count($items) > 50 || strlen((string)json_encode($items)) > 2_000_000) throw new MirProblem(422, 'VALIDATION_ERROR', 'items: от 1 до 50 разметок rita-eye/1, до 2 МБ.');
            require_once __DIR__ . '/../core/think/RitaThink.php';
            $mem = RitaMemory::open();
            $mem->deploy();
            $rita = new RitaThink($mem, new RitaSync($mem));
            $done = [];
            foreach ($items as $k => $it) {
                if (!is_array($it) || ($it['format'] ?? null) !== 'rita-eye/1') continue;
                $done[] = $rita->learnEye($it, 'eye-batch:' . ($uid ?? 'admin') . ':' . mb_substr((string)($it['name'] ?? $k), 0, 60));
            }
            $core = $mem->rows('SELECT concept, view, pose, n FROM rita_shape_core ORDER BY concept, view, pose');
            return $ok(['learned' => count($done), 'concepts' => array_values(array_unique(array_merge(...array_map(fn($d) => $d['concepts'], $done ?: [['concepts' => []]])))), 'core' => $core]);
        }
        if ($method === 'POST' && ($p === '/solution' || $p === '/solution/check' || $p === '/solution/review')) {
            // Развёрнутое решение (Rita/docs/37-SOLUTION.md): ядро ставит задачу, сердце проходит план сразу, ход решения
            // и ход мысли — в ответе. Ничего не записывается, кроме проверенных рецептов пути.
            $text = is_string($in['text'] ?? null) ? trim($in['text']) : '';
            if ($text === '' || mb_strlen($text) > 2000) throw new MirProblem(422, 'VALIDATION_ERROR', 'text: от 1 до 2000 знаков.');
            require_once __DIR__ . '/../core/RitaConsciousness.php';
            $mem = RitaMemory::open(); $mem->deploy();
            $brain = null;
            $think = static function (string $t, string $s) use ($mem, &$brain): array {
                require_once __DIR__ . '/../core/think/RitaThink.php';
                $brain ??= new RitaThink($mem, new RitaSync($mem));
                return $brain->think($s, $t, ['person' => 'person:' . $s, 'live_speech' => true]);
            };
            $heart = new RitaHeart($mem, null, $think);
            try { $plan = $heart->core->plan($text); } catch (InvalidArgumentException $e) { return $ok(['question' => $e->getMessage()]); }
            try { $run = $heart->run($plan['steps']); } catch (InvalidArgumentException $e) { return $ok(['question' => $e->getMessage()]); }
            if ($p === '/solution') return $ok($run);
            // Рита проверяет человека (37-SOLUTION, разделы 12–13): тем же решением, что показала бы.
            require_once __DIR__ . '/../competences/math/RitaReview.php';
            $review = new RitaReview($heart->core->problems());
            $results = []; foreach ($run['steps'] as $k => $st) $results[$k] = $st['result'];
            if ($p === '/solution/check') {
                $answer = is_string($in['answer'] ?? null) ? mb_substr($in['answer'], 0, 200) : '';
                return $ok($review->check($plan['steps'], $results, (array)$run['solution'], is_int($in['method'] ?? null) ? $in['method'] : 0, is_int($in['step'] ?? null) ? $in['step'] : 0, $answer));
            }
            $work = is_string($in['work'] ?? null) ? $in['work'] : '';
            if ($work === '' || mb_strlen($work) > 5000) throw new MirProblem(422, 'VALIDATION_ERROR', 'work: решение человека, от 1 до 5000 знаков.');
            return $ok($review->review($plan['steps'], $results, $work));
        }
        if ($p === '/consciousness' || str_starts_with($p, '/consciousness/')) {
            if ($uid === null) throw RitaErrors::problem('UNAUTHORIZED', 'Сознание Риты доступно после входа.');
            $op = $p === '/consciousness' ? 'status' : substr($p, strlen('/consciousness/'));
            if (($op === 'status' && $method !== 'GET') || ($op !== 'status' && $method !== 'POST')
                || !in_array($op, ['status', 'start', 'pause', 'resume', 'stop', 'dismiss', 'goal', 'cancel', 'compare', 'decision'], true)) {
                throw new MirProblem(405, 'METHOD_NOT_ALLOWED', 'Доступны status, start, pause, resume, stop, dismiss, goal, cancel, compare и decision.');
            }
            $session = $op === 'status' ? ($query['session'] ?? null) : ($in['session'] ?? null);
            if (!is_string($session) || !preg_match('/^[A-Za-z0-9_-]{1,40}$/D', $session)) throw new MirProblem(422, 'VALIDATION_ERROR', 'session: от 1 до 40 латинских букв, цифр, - и _.');
            require_once __DIR__ . '/../core/RitaConsciousness.php';
            $mem = RitaMemory::open(); $mem->deploy();
            $consciousness = new RitaConsciousness($mem);
            try {
                $owner = 'user:' . $uid;
                $r = match ($op) {
                    'start' => $consciousness->start($session, $owner),
                    'status' => $consciousness->status($session, $owner),
                    'dismiss' => $consciousness->dismiss($session, $owner, is_string($in['kind'] ?? null) ? $in['kind'] : '', is_string($in['target'] ?? null) ? $in['target'] : ''),
                    'compare' => $consciousness->submitComparison($session, $owner, is_array($in['baseline'] ?? null) ? $in['baseline'] : [], is_array($in['candidate'] ?? null) ? $in['candidate'] : []),
                    'decision' => (function () use ($consciousness, $session, $owner, $in, $mem) {
                        $decision = is_array($in['decision'] ?? null) ? $in['decision'] : [];
                        if (!array_key_exists('chosen', $decision)) throw new InvalidArgumentException('decision.chosen is required');
                        $result = $consciousness->weighDecision($session, $owner, $decision);
                        $old = filter_var($in['replace_seq'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                        if ($old !== false && $old !== null) {
                            require_once __DIR__ . '/../core/conscious/RitaDecisionAuthority.php';
                            (new RitaDecisionAuthority($mem, $session))->supersede((int)$old, (int)$result['seq']);
                        }
                        return ['decision' => $result, 'status' => $consciousness->status($session, $owner)];
                    })(),
                    'goal' => $consciousness->addGoal($session, $owner, is_string($in['text'] ?? null) ? $in['text'] : ''),
                    'cancel' => $consciousness->cancelGoal($session, $owner, is_int($in['goal'] ?? null) ? $in['goal'] : 0),
                    default => $consciousness->command($session, $owner, $op),
                };
                return $ok($r);
            } catch (InvalidArgumentException $e) {
                throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage());
            }
        }
        if (($method === 'GET' && $p === '/brain') || ($method === 'POST' && $p === '/brain/retrieve')) {
            // Карта мозга Риты и детерминированный поиск (Rita/docs/46-BRAIN-MAP.md, D-263r): устройство из реестра портов,
            // таблиц памяти и цикла; что Рита достаёт из памяти по тексту — без языковой модели.
            require_once __DIR__ . '/../core/RitaBrainMap.php';
            $mem = RitaMemory::open(); $mem->deploy();
            $bm = new RitaBrainMap($mem);
            if ($p === '/brain') return $ok($bm->map());
            $text = is_string($in['text'] ?? null) ? trim($in['text']) : '';
            if ($text === '' || mb_strlen($text) > 2000) throw new MirProblem(422, 'VALIDATION_ERROR', 'text: от 1 до 2000 знаков.');
            return $ok($bm->retrieve($text));
        }
        if ($method === 'POST' && $p === '/think') {
            // Мозг Риты на PHP (Rita/docs/20-PHP-BRAIN.md): своя память — SQLite Rita/var/brain.sqlite или RITA_DB_DSN.
            $session = is_string($in['session'] ?? null) ? $in['session'] : '';
            if (!preg_match('/^[A-Za-z0-9_-]{1,40}$/', $session)) throw new MirProblem(422, 'VALIDATION_ERROR', 'session: от 1 до 40 латинских букв, цифр, - и _.');
            $event = $in['event'] ?? null;
            if ($event !== null && !in_array($event, ['open', 'idle', 'typing'], true)) throw new MirProblem(422, 'VALIDATION_ERROR', 'event: open, idle или typing.');
            $text = is_string($in['text'] ?? null) ? trim($in['text']) : '';
            if ($event === null && ($text === '' || mb_strlen($text) > 2000)) throw new MirProblem(422, 'VALIDATION_ERROR', 'text: от 1 до 2000 знаков.');
            $now = is_string($in['now'] ?? null) && preg_match('/^\d{1,2}:\d{2}$/', $in['now']) ? $in['now'] : null;
            // Глубина размышлений (Rita/docs/20-PHP-BRAIN.md, раздел 6.10): fast | normal | deep | max; бюджеты — в памяти.
            $depth = $in['depth'] ?? null;
            if ($depth !== null && !in_array($depth, ['fast', 'normal', 'deep', 'max'], true)) throw new MirProblem(422, 'VALIDATION_ERROR', 'depth: fast, normal, deep или max.');
            // Зрение (Rita/docs/26-VISION.md): сцена кадра rita-vision-scene/1 — числа признаков, посчитанные на устройстве.
            $vision = $in['vision'] ?? null;
            if ($vision !== null && (!is_array($vision) || ($vision['format'] ?? null) !== 'rita-vision-scene/1' || !is_array($vision['objects'] ?? null)
                || count($vision['objects']) > 40 || strlen((string)json_encode($vision)) > 65536)) throw new MirProblem(422, 'VALIDATION_ERROR', 'vision: сцена rita-vision-scene/1, не больше 40 объектов и 64 КБ.');
            require_once __DIR__ . '/../core/think/RitaThink.php';
            // Чат с людьми — без обучения (D-611m): своя копия памяти, выученное не выгружается.
            $mem = RitaMemory::openChat();
            $mem->deploy();
            // Зарегистрированный сеанс принадлежит владельцу и в разговорном маршруте тоже.
            $consciousSession = $mem->row('SELECT owner_id FROM rita_conscious_session WHERE id = ?', [$session]);
            if ($consciousSession !== null && ($uid === null || $consciousSession['owner_id'] !== 'user:' . $uid)) throw new MirProblem(404, 'NOT_FOUND', 'Сеанс не найден.');
            // Сеанс с сознанием (35-CONSCIOUSNESS, раздел 17): ядро решает, что это — задача из нескольких действий берётся
            // в работу и решается ударами сердца в фоне; вопрос о задачах получает отчёт. Выбор — таблица consciousness.chat, иначе обычное мышление.
            if ($consciousSession !== null && $event === null && $vision === null) {
                require_once __DIR__ . '/../core/RitaConsciousness.php';
                $consciousness = new RitaConsciousness($mem); $core = $consciousness->core; $owner = 'user:' . $uid;
                $route = (new RitaBranch($mem, new RitaTrace()))->decide('consciousness.chat', ['task' => $core->isTask($text) ? 'yes' : null,
                    'goals' => $mem->value('SELECT 1 FROM rita_conscious_goal WHERE session_id = ? LIMIT 1', [$session]) !== null ? 'yes' : null,
                    'stem' => RitaCore::stems($text)]);
                if ($route['value'] !== 'brain') {
                    try {
                        if ($route['value'] === 'goal') {
                            $g = $consciousness->addGoal($session, $owner, $text)['goal'];
                            $names = ['solve' => 'решить уравнение', 'table' => 'построить график', 'minimize' => 'найти наименьшее', 'maximize' => 'найти наибольшее', 'think' => 'обдумать',
                                'system' => 'решить систему уравнений', 'inequality' => 'решить неравенство', 'percent' => 'решить задачу на проценты'];
                            $laws = count(array_filter($g['steps'], static fn($st) => $st['op'] === 'law'));
                            $reply = $g['steps'][0]['op'] === 'model'
                                // Исследование (36-RESEARCH): постановка, путь по законам, проверка, исследование, ответ.
                                ? "Взяла задачу №{$g['goal']}: поставила условие, нашла путь из {$laws} шаг(ов) по законам, дальше — проверка, исследование и ответ."
                                : "Взяла задачу №{$g['goal']}, шаги: " . implode(', ', array_map(static fn($st) => $names[$st['op']] ?? $st['op'], $g['steps'])) . '.';
                            $reply .= ' Работаю сама; ход и итог — в панели «Сознание» (там же «Развернуть ход решения»), можно спросить «как задача?».';
                        } else $reply = $consciousness->goalReport($session, $owner);
                    } catch (InvalidArgumentException $e) { $reply = $e->getMessage(); }
                    return $ok(['reply' => $reply, 'act' => 'request', 'query' => $route['value'], 'move' => 'answer', 'branch' => $route['address'],
                        'turn' => (int)$mem->value('SELECT COUNT(*) FROM rita_episode WHERE session = ?', [$session]), 'depth' => $depth ?? 'normal', 'revision' => $mem->revision()]);
                }
            }
            $r = (new RitaThink($mem, new RitaSync($mem)))->think($session, $text, ['live_speech' => true] + array_filter([
                'person' => $uid !== null ? 'user:' . $uid : 'person:' . $session, 'now' => $now, 'event' => $event, 'depth' => $depth, 'vision' => $vision,
                // Первое знакомство: предупреждение о памяти и выбор уровня (RitaConsent, D-261r) — по флагу чата.
                'onboard' => ($in['onboard'] ?? false) === true]));
            $out = ['reply' => $r['reply'], 'act' => $r['act'], 'query' => $r['query'], 'move' => $r['move'], 'turn' => $r['turn'], 'depth' => $r['depth'] ?? 'normal', 'revision' => $r['revision'],
                'memory_level' => $r['memory_level'] ?? null] + (!empty($r['memory_ask']) ? ['memory_ask' => true] : []);
            // Образ реплики — сцена воображения rita-imagine/1 (Rita/docs/30-IMAGINATION.md): каркасы, движение, связи.
            if (($r['imagine'] ?? null) !== null) $out['imagine'] = $r['imagine'];
            // Интуиция события typing (Rita/docs/34-INTUITION.md): вероятная тема и вопрос, догадка со статусом hypothesis.
            if (($r['intuition'] ?? null) !== null) $out['intuition'] = $r['intuition'];
            if ($admin && ($in['trace'] ?? false) === true) $out['trace'] = $r['trace_text'];
            // Богатый ответ rita-answer/1 (Rita/ai-engineer/36 §4; подорожка Ф9-L4, задача f9-4-3): блоки для страницы
            // /rita и МИР 4D. Собирает порт answer из того же результата мышления; ответ только дополняется, старые
            // клиенты читают reply, как прежде.
            $out['answer'] = (new RitaPorts($mem))->port('answer')->call(['think' => $r]);
            return $ok($out);
        }
        if ($p === '/cell' || str_starts_with($p, '/cell/')) {
            // Режим редактирования (Rita/docs/15-TRACE.md, раздел 6; D-239q): ячейка памяти мозга по адресу из следа.
            $route = ['GET /cell' => 'view', 'GET /cell/log' => 'view', 'POST /cell/edit' => 'activate', 'POST /cell/undo' => 'rollback'][$method . ' ' . $p] ?? null;
            if ($route === null) throw new MirProblem(405, 'METHOD_NOT_ALLOWED', 'GET /cell, GET /cell/log, POST /cell/edit, POST /cell/undo.');
            $need($route);
            require_once __DIR__ . '/../core/RitaCell.php';
            require_once __DIR__ . '/../infra/RitaSync.php';
            $mem = RitaMemory::open();
            $mem->deploy();
            $cell = new RitaCell($mem);
            $author = 'user:' . $uid;
            $replay = static function (array $readers) use ($cell): array {
                $done = [];
                foreach (array_slice($readers, 0, 5) as $r) {
                    $x = $cell->replay($r['session'], $r['turn']);
                    unset($x['trace']);
                    $done[] = $x;
                }
                return $done;
            };
            try {
                if ($p === '/cell') {
                    $address = is_string($query['address'] ?? null) ? $query['address'] : '';
                    $c = $cell->resolve($address);
                    return $ok(['format' => 'rita-cell/1', 'address' => $address, 'table' => $c['table'], 'key' => $c['key'], 'row' => $c['row'],
                        'fields' => $c['fields'], 'readers' => $cell->readers($address), 'sources' => $cell->sources($address)]);
                }
                if ($p === '/cell/log') {
                    $address = is_string($query['address'] ?? null) && $query['address'] !== '' ? $query['address'] : null;
                    return $ok(['format' => 'rita-cell-log/1', 'changes' => $cell->log($address, (int)($query['limit'] ?? 50))]);
                }
                if ($p === '/cell/edit') {
                    $address = is_string($in['address'] ?? null) ? $in['address'] : '';
                    $set = is_array($in['set'] ?? null) ? $in['set'] : [];
                    $readers = ($in['replay'] ?? false) === true ? $cell->readers($address) : [];
                    $r = $cell->edit($address, $set, $author, is_string($in['reason'] ?? null) ? $in['reason'] : '');
                    (new RitaSync($mem))->export();             // правка — в выгрузку памяти машины (Rita/memory)
                    $r['sources'] = $cell->sources($address);
                    if ($readers !== []) $r['replay'] = $replay($readers);
                    return $ok($r);
                }
                $rev = is_string($in['rev'] ?? null) ? $in['rev'] : '';
                $address = (string)($mem->value('SELECT address FROM rita_change WHERE rev = ? LIMIT 1', [$rev]) ?? '');
                $readers = ($in['replay'] ?? false) === true && $address !== '' ? $cell->readers($address) : [];
                $r = $cell->undo($rev, $author);
                (new RitaSync($mem))->export();
                if ($readers !== []) $r['replay'] = $replay($readers);
                return $ok($r);
            } catch (InvalidArgumentException $e) {
                throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage());
            }
        }
        if ($p === '/machine' || $p === '/machine/run') {
            // Минимальная машина (Rita/docs/03-MACHINE.md): программы-данные из памяти мозга, только активные версии,
            // память — только на чтение и без личных таблиц (RitaMachineDb). Исполняются команды закрытого набора.
            if ($method !== ($p === '/machine' ? 'GET' : 'POST')) throw new MirProblem(405, 'METHOD_NOT_ALLOWED', 'GET /machine, POST /machine/run.');
            require_once __DIR__ . '/../knowledge/rules/RitaMachineDb.php';
            $mem = RitaMemory::open();
            $mem->deploy();
            $programs = RitaMachine::programsFrom($mem);
            if ($p === '/machine') {
                $decl = static fn(array $l) => array_map(static fn($d) => $d['name'] . ':' . $d['type'], $l);
                return $ok(['format' => 'rita-machine-programs/1', 'programs' => array_map(static fn($x) => ['id' => $x['id'], 'version' => $x['version'],
                    'kind' => $x['kind'], 'title' => $x['title'], 'inputs' => $decl($x['inputs']), 'outputs' => $decl($x['outputs']),
                    'budget' => $x['budget']], $programs)]);
            }
            $prog = is_string($in['prog'] ?? null) ? $in['prog'] : '';
            if (!preg_match('/^[a-z][a-z0-9_]*(\.[a-z0-9_]+)*(@[1-9][0-9]*)?$/', $prog) || strlen($prog) > 90) throw new MirProblem(422, 'VALIDATION_ERROR', 'prog: имя программы, например speak.count_noun или math.gcd@1.');
            $input = $in['input'] ?? [];
            if (!is_array($input) || strlen((string)json_encode($input)) > 65536) throw new MirProblem(422, 'VALIDATION_ERROR', 'input: объект входов программы до 64 КБ.');
            $cap = $admin ? null : ($uid !== null ? 1_000_000 : 100_000);
            $max = is_int($in['maxSteps'] ?? null) && $in['maxSteps'] > 0 ? $in['maxSteps'] : null;
            if ($cap !== null) $max = min($max ?? $cap, $cap);
            $trace = new RitaTrace();
            $r = (new RitaMachine($programs, new RitaMachineDb($mem, $trace)))->run($prog, $input,
                array_filter(['maxSteps' => $max, 'trace' => ($in['trace'] ?? false) === true]));
            $trace->step('machine', $prog, $r['status']);
            $r['reads'] = $trace->steps()[0]['reads'];
            return $ok($r);
        }
        if ($method === 'POST' && $p === '/dialogue') {
            if (!array_key_exists('useModel', $in)) $in['useModel'] = $uid !== null;
            if ($in['useModel'] === true && $uid === null) throw new MirProblem(403, 'FORBIDDEN', 'Свободная беглость доступна после входа; символический ответ — без входа.');
            try { return $ok((new RitaDialogue($s->snapshot()))->run($in)); }
            catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage()); }
        }
        if ($method === 'POST' && $p === '/ambiguous') {
            try { return $ok((new RitaAmbiguity($s->snapshot()))->run($in)); }
            catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage()); }
        }
        if ($method === 'POST' && $p === '/create') {
            try { return $ok((new RitaCreation($s->snapshot()))->run($in)); }
            catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage()); }
        }
        if ($method === 'POST' && $p === '/chain') {
            if (!isset($in['steps']) || !is_array($in['steps'])) throw new MirProblem(422, 'VALIDATION_ERROR', 'Нужен непустой список шагов steps.');
            if (isset($in['resume']) && !is_array($in['resume'])) throw new MirProblem(422, 'VALIDATION_ERROR', 'resume должен быть объектом.');
            if (isset($in['cancel']) && !is_bool($in['cancel'])) throw new MirProblem(422, 'VALIDATION_ERROR', 'cancel — логическое значение.');
            try { return $ok((new RitaChain())->run($in, $in['resume'] ?? null, $in['cancel'] ?? false)); }
            catch (InvalidArgumentException $e) { throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage()); }
        }
        if ($method === 'GET' && $p === '/chain/algorithms') {
            $needAdmin();
            return $ok(RitaChain::registry());
        }
        if ($method === 'POST' && $p === '/chain/run') {
            if (!isset($in['steps']) || !is_array($in['steps'])) {
                throw new MirProblem(422, 'VALIDATION_ERROR', 'Нужен непустой список шагов steps.');
            }
            if (isset($in['resume']) && !is_array($in['resume'])) throw new MirProblem(422, 'VALIDATION_ERROR', 'resume должен быть объектом.');
            if (isset($in['cancel']) && !is_bool($in['cancel'])) throw new MirProblem(422, 'VALIDATION_ERROR', 'cancel — логическое значение.');
            $spec = ['steps' => $in['steps']];
            if (array_key_exists('limits', $in)) $spec['limits'] = $in['limits'];
            try {
                return $ok((new RitaChain())->run($spec, $in['resume'] ?? null, $in['cancel'] ?? false));
            } catch (InvalidArgumentException $e) {
                throw new MirProblem(422, 'VALIDATION_ERROR', $e->getMessage());
            }
        }
        if ($method === 'POST' && $p === '/engineer') return $ok($s->engineer($in));
        if ($method === 'POST' && $p === '/engineer/beam') return $ok($s->beam($in));
        if ($method === 'POST' && $p === '/morph') {
            $word = is_string($in['word'] ?? null) ? trim($in['word']) : '';
            if ($word === '') throw new MirProblem(422, 'VALIDATION_ERROR', 'word: непустая словоформа.');
            return $ok((new RitaMorph($s->snapshot()))->analyze($word));
        }
        if ($method === 'POST' && $p === '/morph/lemmatize') {
            $word = is_string($in['word'] ?? null) ? trim($in['word']) : '';
            if ($word === '') throw new MirProblem(422, 'VALIDATION_ERROR', 'word: непустая словоформа.');
            return $ok((new RitaMorph($s->snapshot()))->lemmatize($word));
        }
        if ($method === 'POST' && $p === '/morph/inflect') {
            $lemma = is_string($in['lemma'] ?? null) ? trim($in['lemma']) : '';
            $gram = is_string($in['gram'] ?? null) ? trim($in['gram']) : '';
            if ($lemma === '' || $gram === '') throw new MirProblem(422, 'VALIDATION_ERROR', 'lemma и gram: непустые значения.');
            $r = (new RitaMorph($s->snapshot()))->inflect($lemma, $gram);
            return $r === null ? ['status' => 200, 'body' => null, 'headers' => ['Cache-Control' => 'no-store']] : $ok($r);
        }
        if ($method === 'POST' && $p === '/morph/agree') {
            $word = is_string($in['word'] ?? null) ? trim($in['word']) : '';
            $gram = is_string($in['gram'] ?? null) ? trim($in['gram']) : '';
            if ($word === '' || $gram === '') throw new MirProblem(422, 'VALIDATION_ERROR', 'word и gram: непустые значения.');
            $r = (new RitaMorph($s->snapshot()))->agree($word, $gram);
            return $r === null ? ['status' => 200, 'body' => null, 'headers' => ['Cache-Control' => 'no-store']] : $ok($r);
        }
        if ($method === 'POST' && $p === '/morph/derive') {
            $word = is_string($in['word'] ?? null) ? trim($in['word']) : '';
            if ($word === '') throw new MirProblem(422, 'VALIDATION_ERROR', 'word: непустая словоформа.');
            return $ok((new RitaMorph($s->snapshot()))->derive($word));
        }
        if ($method === 'POST' && $p === '/morph/parse') {
            $text = is_string($in['text'] ?? null) ? trim($in['text']) : '';
            if ($text === '') throw new MirProblem(422, 'VALIDATION_ERROR', 'text: непустая фраза.');
            return $ok((new RitaMorph($s->snapshot()))->parse($text));
        }
        if ($method === 'POST' && $p === '/rating') return $ok($s->feedback($uid, 'rating', $in));
        if ($method === 'POST' && $p === '/note') {
            if (isset($in['image']) && $uid === null) throw RitaErrors::problem('UNAUTHORIZED', 'Снимки сцены принимаются от вошедших.');
            return $ok($s->feedback($uid, 'note', $in));
        }
        if ($method === 'POST' && $p === '/example') return $ok($s->feedback($uid, 'example', $in));
        if ($method === 'GET' && $p === '/feedback') { $needAdmin(); return $ok($s->listFeedback((int)($query['limit'] ?? 100), isset($query['status']) ? (string)$query['status'] : null)); }
        if (preg_match('#^/feedback/([A-Za-z0-9-]{6,60})(/image)?$#', $p, $x)) {
            $needAdmin();
            if (!empty($x[2]) && $method === 'GET') { $img = $s->feedbackImage($x[1]); if ($img === null) throw RitaErrors::problem('NOT_FOUND', 'Снимка нет.'); return $ok(['image' => $img]); }
            if (empty($x[2]) && $method === 'PUT') return $ok($s->markFeedback($x[1], (string)($in['status'] ?? '')));
        }
        if ($method === 'PUT' && $p === '/learned') { $needAdmin(); return $ok($s->saveLearned($in)); }
        if ($method === 'POST' && $p === '/photo') {
            if ($uid === null) throw RitaErrors::problem('UNAUTHORIZED', 'Образцы фото принимаются от вошедших.');
            return $ok($s->photo($uid, $in));
        }
        if ($method === 'GET' && $p === '/photo') { $needAdmin(); return $ok($s->listPhotos((int)($query['limit'] ?? 100), isset($query['status']) ? (string)$query['status'] : null)); }
        if (preg_match('#^/photo/([A-Za-z0-9-]{6,60})$#', $p, $x)) {
            $needAdmin();
            if ($method === 'GET') { $r = $s->photoSample($x[1]); if ($r === null) throw RitaErrors::problem('NOT_FOUND', 'Образца нет.'); return $ok($r); }
            if ($method === 'PUT') return $ok($s->markPhoto($x[1], $in));
        }
        // Разум Риты (RitaMind.php): выученные изделия, вопросы, оценка опыта.
        if ($method === 'POST' && $p === '/product') return $ok($s->mind()->learnProduct($uid, $admin, $in));
        if ($method === 'GET' && $p === '/products') { $needAdmin(); return $ok($s->mind()->listProducts(isset($query['status']) ? (string)$query['status'] : null, (int)($query['limit'] ?? 200))); }
        if ($method === 'PUT' && $p === '/product') { $needAdmin(); return $ok($s->mind()->markProduct((string)($in['name'] ?? ''), (string)($in['status'] ?? ''))); }
        if ($method === 'POST' && $p === '/question') return $ok($s->mind()->ask($in));
        if ($method === 'GET' && $p === '/questions') return $ok($s->mind()->questions((string)($query['status'] ?? 'open'), (int)($query['limit'] ?? 50)));
        if ($method === 'POST' && $p === '/answer') return $ok($s->mind()->answer($uid, $admin, $in));
        if ($method === 'POST' && $p === '/reflect') { $needAdmin(); return $ok($s->mind()->reflect()); }
        if ($method === 'GET' && $p === '/mind') { $needAdmin(); return $ok($s->mind()->summary((int)($query['limit'] ?? 50))); }
        // Реестр алгоритмов: только чтение публичных методов доверенных классов; найденное — кандидаты, не публикуется.
        if ($method === 'GET' && $p === '/handlers') { $need('view'); return $ok(RitaHandlers::inventory()); }
        // Реестр версий и связей: влияние считается по таблицам реестра, не по догадкам.
        if ($method === 'GET' && $p === '/versions') {
            $need('view');
            return $ok($s->versions()->listVersions(
                isset($query['kind']) ? (string)$query['kind'] : null,
                isset($query['state']) ? (string)$query['state'] : null,
                (int)($query['limit'] ?? 200),
                (int)($query['offset'] ?? 0)
            ));
        }
        if ($method === 'POST' && $p === '/versions') {
            // Черновик — кандидат; сразу действующая или отозванная версия — это уже смена живого состояния.
            $state = strtolower(trim((string)($in['state'] ?? 'draft')));
            $need($state === '' || $state === 'draft' ? 'candidate.create' : 'activate');
            return $ok($s->versions()->create($in, (string)$uid), 201);
        }
        if ($method === 'POST' && $p === '/versions/bulk') {
            $mode = strtolower(trim((string)($in['mode'] ?? 'validate')));
            $action = strtolower(trim((string)($in['action'] ?? '')));
            if ($mode === 'apply') $need($action === 'rollback' ? 'rollback' : 'activate');
            else $need('view');
            return $ok($s->bulk()->versions($in, (string)$uid));
        }
        // Журнал аудита: только чтение настоящих журналов реестра и manifest; данные — только администратору.
        if ($method === 'GET' && $p === '/audit') {
            $need('view');
            return $ok($s->audit()->list($query, (int)($query['limit'] ?? 200), (int)($query['offset'] ?? 0)));
        }
        if ($method === 'GET' && $p === '/audit/export') {
            $need('view');
            $e = $s->audit()->export($query, (string)($query['format'] ?? 'json'));
            $headers = ['Cache-Control' => 'no-store', 'Content-Type' => $e['contentType'],
                'Content-Disposition' => 'attachment; filename="' . $e['filename'] . '"'];
            if ($e['format'] === 'csv') return ['status' => 200, 'raw' => true, 'body' => $e['body'], 'headers' => $headers];
            return ['status' => 200, 'body' => $e['body'], 'headers' => $headers];
        }
        // Перенос реестра: файл версионирован, hash проверяется при импорте; новые данные не перезаписываются молча.
        if ($method === 'GET' && $p === '/registry/export') {
            $need('view');
            return ['status' => 200, 'body' => $s->transfer()->export(), 'headers' => [
                'Cache-Control' => 'no-store',
                'Content-Disposition' => 'attachment; filename="rita-registry.json"',
            ]];
        }
        if ($method === 'POST' && $p === '/registry/import') {
            $mode = strtolower(trim((string)($in['mode'] ?? 'validate')));
            if ($mode === 'apply') {
                $need('confirm');
                // Файл с активными версиями меняет живое состояние — это активация, а не только подтверждение.
                if (RitaAccess::importTouchesActive($in)) $need('activate');
            } else {
                $need('view');
            }
            $r = $s->transfer()->import($in, (string)$uid);
            return $ok($r, $r['applied'] ? 201 : 200);
        }
        // Снимок для зеркала: детерминированный файл и ETag. Совпавший If-None-Match — 304 без тела, поэтому
        // зеркало забирает файл только при изменении реестра.
        if ($method === 'GET' && $p === '/registry/snapshot') {
            $need('view');
            $snapshot = $s->registrySnapshot()->build();
            $etag = RitaSnapshot::etag($snapshot['hash']);
            if (RitaSnapshot::notModified($ctx->ifNoneMatch, $etag)) {
                return ['status' => 304, 'raw' => true, 'body' => null, 'headers' => [
                    'Cache-Control' => 'no-cache',
                    'ETag' => $etag,
                    'X-Rita-Snapshot-Hash' => $snapshot['hash'],
                ]];
            }
            return ['status' => 200, 'body' => $snapshot, 'headers' => [
                'Cache-Control' => 'no-cache',
                'ETag' => $etag,
                'X-Rita-Snapshot-Hash' => $snapshot['hash'],
                'X-Rita-Snapshot-At' => gmdate('c'),
                'Content-Disposition' => 'attachment; filename="rita-snapshot.json"',
            ]];
        }
        // Готовность реестра для отказоустойчивости: отдельный опрос хранилища и активных версий. Ответ 503 только
        // при недоступном хранилище; degraded (нет действующей версии или нарушена её целостность) остаётся 200.
        if ($method === 'GET' && $p === '/registry/health') {
            $need('view');
            $health = $s->registryHealth()->check();
            return ['status' => $health['ready'] ? 200 : 503, 'body' => $health,
                'headers' => ['Cache-Control' => 'no-store']];
        }
        // Схема реестра: чтение состояния и безопасное применение недостающего. Миграция ничего не удаляет,
        // поэтому для неё достаточно подтверждения (confirm), а не активации версии.
        if ($method === 'GET' && $p === '/registry/schema') {
            $need('view');
            return $ok($s->registrySchema()->status());
        }
        if ($method === 'POST' && $p === '/registry/schema') {
            $need('confirm');
            $report = $s->registrySchema()->migrate((string)$uid);
            return $ok($report, $report['changed'] ? 201 : 200);
        }
        if (preg_match('#^/versions/([A-Za-z0-9_-]{6,60})/(impact|change|log)$#', $p, $x)) {
            if ($x[2] === 'impact' && $method === 'GET') {
                $need('view');
                return $ok($s->versions()->impact($x[1], [
                    'limit' => (int)($query['limit'] ?? 200),
                    'offset' => (int)($query['offset'] ?? 0),
                    'depth' => (int)($query['depth'] ?? 32),
                ]));
            }
            if ($x[2] === 'log' && $method === 'GET') { $need('view'); return $ok($s->versions()->history($x[1], (int)($query['limit'] ?? 100))); }
            if ($x[2] === 'change' && $method === 'POST') {
                $action = strtolower(trim((string)($in['action'] ?? '')));
                // dryRun только показывает анализ и ничего не пишет — достаточно просмотра.
                $need(!empty($in['dryRun']) ? 'view' : ($action === 'rollback' ? 'rollback' : 'activate'));
                return $ok($s->versions()->change($x[1], $in, (string)$uid, $ctx->ifMatch));
            }
        }
        if ($method === 'GET' && $p === '/version-links') {
            $need('view');
            return $ok($s->versions()->listLinks(
                isset($query['from']) ? (string)$query['from'] : null,
                isset($query['to']) ? (string)$query['to'] : null,
                (int)($query['limit'] ?? 500),
                (int)($query['offset'] ?? 0)
            ));
        }
        if ($method === 'POST' && $p === '/version-links') { $need('candidate.create'); return $ok($s->versions()->link($in, (string)$uid), 201); }
        if (preg_match('#^/version-links/([A-Za-z0-9_-]{6,60})$#', $p, $x) && $method === 'PUT') {
            $need('confirm');
            return $ok($s->versions()->updateLink($x[1], $in, (string)$uid));
        }
        // Manifest доверенных артефактов: сверка hash/версии/файла; расхождение — drift без молчаливой активации.
        if ($method === 'GET' && $p === '/manifests') {
            $need('view');
            return $ok($s->drift()->listManifests(
                isset($query['kind']) ? (string)$query['kind'] : null,
                isset($query['state']) ? (string)$query['state'] : null,
                (int)($query['limit'] ?? 200)
            ));
        }
        if ($method === 'POST' && $p === '/manifests') {
            $state = strtolower(trim((string)($in['state'] ?? 'draft')));
            $need($state === '' || $state === 'draft' ? 'candidate.create' : 'activate');
            return $ok($s->drift()->register($in, (string)$uid), 201);
        }
        if ($method === 'GET' && $p === '/drift') {
            $need('view');
            return $ok($s->drift()->report(isset($query['state']) ? (string)$query['state'] : 'active'));
        }
        if (preg_match('#^/manifests/([A-Za-z0-9_-]{6,60})(?:/(log|activate|rebaseline|retire))?$#', $p, $x)) {
            $tail = $x[2] ?? '';
            if ($tail === '' && $method === 'GET') { $need('view'); return $ok($s->drift()->one($x[1])); }
            if ($tail === 'log' && $method === 'GET') { $need('view'); return $ok($s->drift()->history($x[1], (int)($query['limit'] ?? 100))); }
            if ($tail === 'activate' && $method === 'POST') { $need('activate'); return $ok($s->drift()->activate($x[1], (string)$uid)); }
            if ($tail === 'rebaseline' && $method === 'POST') { $need('activate'); return $ok($s->drift()->rebaseline($x[1], $in, (string)$uid)); }
            if ($tail === 'retire' && $method === 'POST') { $need('activate'); return $ok($s->drift()->retire($x[1], (string)$uid)); }
        }
        // Плановые проверки целостности: прогон запускает вызывающий (человек или cron); сервер фон не поднимает.
        if ($method === 'GET' && $p === '/integrity/runs') {
            $need('view');
            return $ok($s->integrity()->listRuns((int)($query['limit'] ?? 100),
                isset($query['scope']) ? (string)$query['scope'] : null));
        }
        if ($method === 'POST' && $p === '/integrity/check') {
            $need('confirm');
            $r = $s->integrity()->check($in, (string)$uid);
            return $ok($r, $r['reused'] ? 200 : 201);
        }
        if ($method === 'POST' && $p === '/integrity/due') {
            $need('confirm');
            return $ok($s->integrity()->due(isset($in['now']) ? (string)$in['now'] : null, (string)$uid));
        }
        if ($method === 'GET' && $p === '/integrity/schedules') { $need('view'); return $ok($s->integrity()->listSchedules()); }
        if ($method === 'POST' && $p === '/integrity/schedules') { $need('confirm'); return $ok($s->integrity()->createSchedule($in, (string)$uid), 201); }
        if ($method === 'PUT' && preg_match('#^/integrity/schedules/([A-Za-z0-9_-]{6,60})$#', $p, $x)) {
            $need('confirm');
            return $ok($s->integrity()->updateSchedule($x[1], $in, (string)$uid));
        }
        if ($method === 'GET' && preg_match('#^/integrity/runs/([A-Za-z0-9_-]{6,60})$#', $p, $x)) {
            $need('view');
            return $ok($s->integrity()->oneRun($x[1]));
        }
        // Автономная работа: задачи и дерево хода (исполняют страница и Rita/tools/worker.mjs).
        if (preg_match('#^/tasks(?:/([A-Za-z0-9_-]{6,60}))?(/nodes|/claim)?$#', $p, $x)) {
            if ($uid === null) throw RitaErrors::problem('UNAUTHORIZED', 'Задачи Риты — после входа.');
            $tasks = $s->tasks();
            $id = $x[1] ?? ''; $tail = $x[2] ?? '';
            if ($id === '' && $tail === '/claim' && $method === 'POST') { $r = $tasks->claim($uid, (string)($in['executor'] ?? ''), $admin && !empty($in['all'])); return $r ? $ok($r) : ['status' => 204, 'body' => null, 'headers' => ['Cache-Control' => 'no-store']]; }
            if ($id === '' && $tail === '' && $method === 'POST') return $ok($tasks->create($uid, $in), 201);
            if ($id === '' && $tail === '' && $method === 'GET') return $ok($tasks->list($uid, isset($query['status']) ? (string)$query['status'] : null, (int)($query['limit'] ?? 50), $admin && !empty($query['all'])));
            if ($id !== '' && $tail === '' && $method === 'GET') return $ok($tasks->get($uid, $id, $admin, in_array($query['nodes'] ?? '', ['none', 'notes'], true) ? (string)$query['nodes'] : 'all'));
            if ($id !== '' && $tail === '' && ($method === 'PATCH' || $method === 'PUT')) return $ok($tasks->update($uid, $id, $in, $admin));
            if ($id !== '' && $tail === '/nodes' && $method === 'POST') return $ok($tasks->addNodes($uid, $id, is_array($in['nodes'] ?? null) ? $in['nodes'] : [], $admin, is_string($in['executorToken'] ?? null) ? $in['executorToken'] : null));
        }
        if ($method === 'POST' && preg_match('#^/algorithms/([^/]+)/variants/([^/]+)/prepare$#', $p, $match)) {
            $needAdmin();
            return $ok($s->registry()->prepare($match[1], $match[2], $in, $uid));
        }
        if ($method === 'POST' && preg_match('#^/algorithms/([^/]+)/variants/([^/]+)/approve$#', $p, $match)) {
            $needAdmin();
            return $ok($s->registry()->approve($match[1], $match[2], $in, $uid));
        }
        if ($method === 'POST' && preg_match('#^/algorithms/([^/]+)/variants/([^/]+)/publish$#', $p, $match)) {
            $needAdmin();
            return $ok($s->registry()->publish($match[1], $match[2], $in, $uid));
        }
        if ($method === 'POST' && preg_match('#^/algorithms/([^/]+)/variants/([^/]+)/activate$#', $p, $match)) {
            $needAdmin();
            return $ok($s->registry()->activate($match[1], $match[2], $in, $uid));
        }
        if ($method === 'GET' && preg_match('#^/algorithms/([^/]+)/active$#', $p, $match)) {
            $needAdmin();
            return $ok($s->registry()->active($match[1]));
        }
        if ($method === 'POST' && preg_match('#^/algorithms/([^/]+)/active/run$#', $p, $match)) {
            $needAdmin();
            return $ok($s->registry()->runActive($match[1], $in));
        }
        if ($method === 'GET' && preg_match('#^/algorithms/([^/]+)/versions$#', $p, $match)) {
            $needAdmin();
            return $ok($s->registry()->versions($match[1]));
        }
        if ($method === 'GET' && preg_match('#^/algorithms/([^/]+)/history$#', $p, $match)) {
            $needAdmin();
            if (array_key_exists('limit', $query) && (!is_string($query['limit']) || !preg_match('/^(0|[1-9][0-9]{0,3})$/D', $query['limit']))) {
                throw new MirProblem(422, 'VALIDATION_ERROR', 'Некорректный размер журнала.');
            }
            $limit = (int)($query['limit'] ?? 100);
            if ($limit < 1 || $limit > 200) throw new MirProblem(422, 'VALIDATION_ERROR', 'Размер журнала должен быть от 1 до 200.');
            return $ok($s->registry()->history($match[1], $limit));
        }
        if ($method === 'POST' && preg_match('#^/algorithms/([^/]+)/rollback$#', $p, $match)) {
            $needAdmin();
            return $ok($s->registry()->rollback($match[1], $in, $uid));
        }
        if ($method === 'POST' && preg_match('#^/algorithms/([^/]+)/variants/([^/]+)/test$#', $p, $match)) {
            $needAdmin();
            return $ok($s->examples()->run($match[1], $match[2], $in, $uid));
        }
        if ($method === 'POST' && preg_match('#^/algorithms/([^/]+)/variants/([^/]+)/validate$#', $p, $match)) {
            $needAdmin();
            return $ok($s->drafts()->validate($match[1], $match[2], $in));
        }
        if ($method === 'POST' && preg_match('#^/algorithms/([^/]+)/variants$#', $p, $match)) {
            $needAdmin();
            return $ok($s->drafts()->create($match[1], $in, $uid), 201);
        }

        if ($method === 'GET' && $p === '/algorithms') {
            $needAdmin();
            $items = RitaAlgorithmCatalog::all();
            $registry = RitaAlgorithms::registry();
            if (!array_key_exists('limit', $query) && !array_key_exists('offset', $query)) return $ok(['items' => $items] + $registry);
            foreach (['limit', 'offset'] as $key) {
                if (array_key_exists($key, $query) && (!is_string($query[$key]) || !preg_match('/^(0|[1-9][0-9]{0,5})$/D', $query[$key]))) {
                    throw new MirProblem(422, 'VALIDATION_ERROR', 'Некорректные параметры страницы.');
                }
            }
            $limit = (int)($query['limit'] ?? 50); $offset = (int)($query['offset'] ?? 0);
            if ($limit < 1 || $limit > 100) throw new MirProblem(422, 'VALIDATION_ERROR', 'Размер страницы должен быть от 1 до 100.');
            return $ok(['items' => array_slice($items, $offset, $limit), 'total' => count($items), 'limit' => $limit, 'offset' => $offset]);
        }
        if ($method === 'GET' && preg_match('#^/algorithms/([^/]+)$#', $p, $match)) {
            $needAdmin();
            try { return $ok(RitaAlgorithmCatalog::get($match[1])); }
            catch (InvalidArgumentException $e) { throw new MirProblem(404, 'NOT_FOUND', 'Алгоритм не найден.'); }
        }
        if ($method === 'GET' && $p === '/dependencies') {
            $needAdmin();
            if (isset($query['id']) && (!is_string($query['id']) || $query['id'] === '')) throw new MirProblem(422, 'VALIDATION_ERROR', 'Укажите идентификатор узла.');
            try { return $ok(RitaDependencyGraph::build(RitaAlgorithmCatalog::all(), $s->settings()->all(), $query['id'] ?? null)); }
            catch (InvalidArgumentException $e) { throw new MirProblem(404, 'NOT_FOUND', $e->getMessage()); }
        }
        if ($method === 'GET' && $p === '/settings') { $needAdmin(); return $ok(['items' => $s->settings()->all()]); }
        if ($method === 'PUT' && $p === '/settings') { $needAdmin(); return $ok($s->settings()->save($in, $uid)); }
        // Адрес вида /versions/<id>, /manifests/<id> и т. п. с испорченным идентификатором — отдельный код:
        // администратору важно отличать «такой записи нет» (404 NOT_FOUND) от «идентификатор неверный» (422).
        if (preg_match('#^/(versions|manifests|version-links|integrity/runs|integrity/schedules)/([^/]+)#', $p, $x)
            && !preg_match('/^[A-Za-z0-9_-]{6,60}$/', $x[2])) {
            throw RitaErrors::problem('INVALID_ID', 'Некорректный идентификатор: ' . $x[2],
                ['resource' => $x[1], 'id' => $x[2]]);
        }
        throw RitaErrors::problem('NOT_FOUND', 'Маршрут не найден.');
    }
}
