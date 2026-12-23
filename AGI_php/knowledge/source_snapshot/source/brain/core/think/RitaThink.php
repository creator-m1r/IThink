<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../infra/RitaTrace.php';
require_once __DIR__ . '/../../knowledge/rules/RitaBranch.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../../perception/RitaPerceive.php';
require_once __DIR__ . '/../../language/understanding/RitaSentence.php';
require_once __DIR__ . '/../../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaAdjective.php';
require_once __DIR__ . '/../../language/understanding/RitaTextEntities.php';
require_once __DIR__ . '/../../imagination/RitaDynamics.php';
require_once __DIR__ . '/../../imagination/RitaProcessScene.php';
require_once __DIR__ . '/../../knowledge/world/RitaProcessAbstract.php';
require_once __DIR__ . '/../../language/understanding/RitaGist.php';
require_once __DIR__ . '/../../language/understanding/RitaKnow.php';
require_once __DIR__ . '/../../language/understanding/RitaKnowBase.php';
require_once __DIR__ . '/../../language/understanding/RitaIntentCode.php';
require_once __DIR__ . '/../../language/understanding/RitaReplySense.php';
require_once __DIR__ . '/../../language/understanding/RitaTalkGraph.php';
require_once __DIR__ . '/commands/RitaThinkGist.php';
require_once __DIR__ . '/../../language/speech/RitaSpeak.php';
require_once __DIR__ . '/../../language/speech/RitaSpeechPlan.php';
require_once __DIR__ . '/../../language/speech/RitaDiscoursePlan.php';
require_once __DIR__ . '/../../language/speech/RitaComposeText.php';
require_once __DIR__ . '/../../language/speech/RitaComposeStyle.php';
require_once __DIR__ . '/../../language/speech/RitaReverseVerify.php';
require_once __DIR__ . '/../../language/speech/RitaComposeVerify.php';
require_once __DIR__ . '/../../language/speech/RitaDiscourse.php';
require_once __DIR__ . '/../../infra/RitaSync.php';
require_once __DIR__ . '/../../imagination/RitaScene.php';
require_once __DIR__ . '/../../imagination/RitaSceneBuild.php';
require_once __DIR__ . '/../../perception/RitaInput.php';
require_once __DIR__ . '/../../reasoning/RitaPlanner.php';
require_once __DIR__ . '/../../knowledge/world/RitaValues.php';
require_once __DIR__ . '/../../learning/RitaLearn.php';
require_once __DIR__ . '/../../language/understanding/RitaExtract.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaDerive.php';
require_once __DIR__ . '/../../learning/RitaSort.php';
require_once __DIR__ . '/../../learning/RitaRead.php';
require_once __DIR__ . '/../../knowledge/world/RitaSelf.php';
require_once __DIR__ . '/../../knowledge/world/RitaArch.php';
require_once __DIR__ . '/../../reasoning/RitaPurpose.php';
require_once __DIR__ . '/../../competences/games/RitaCrossword.php';
require_once __DIR__ . '/../../knowledge/world/RitaCross.php';
require_once __DIR__ . '/../../knowledge/world/RitaAspect.php';
require_once __DIR__ . '/../../knowledge/weights/RitaIntent.php';
require_once __DIR__ . '/../../knowledge/weights/RitaEvidence.php';
require_once __DIR__ . '/../../knowledge/weights/RitaVector.php';
require_once __DIR__ . '/../../knowledge/weights/RitaLearnStep.php';
require_once __DIR__ . '/../../knowledge/weights/RitaMask.php';
require_once __DIR__ . '/../../knowledge/world/RitaRepr.php';
require_once __DIR__ . '/../../knowledge/weights/RitaPredict.php';
require_once __DIR__ . '/../../knowledge/rules/RitaRuleChain.php';
require_once __DIR__ . '/../../knowledge/weights/RitaGuess.php';
require_once __DIR__ . '/../../reasoning/RitaMotive.php';
require_once __DIR__ . '/../../learning/RitaCurious.php';
require_once __DIR__ . '/../../learning/RitaConversationQuestions.php';
require_once __DIR__ . '/../../language/speech/RitaAsk.php';
require_once __DIR__ . '/../../learning/RitaQuiz.php';
require_once __DIR__ . '/../../language/understanding/RitaParse.php';
require_once __DIR__ . '/../../ports/RitaPorts.php';
require_once __DIR__ . '/../../reasoning/RitaDepth.php';
require_once __DIR__ . '/../../learning/RitaTeach.php';
require_once __DIR__ . '/../../knowledge/world/RitaRings.php';
require_once __DIR__ . '/../../reasoning/RitaDecompose.php';
require_once __DIR__ . '/../../knowledge/world/RitaLineage.php';
require_once __DIR__ . '/../../knowledge/world/RitaMeasure.php';
require_once __DIR__ . '/../../reasoning/RitaReflect.php';
require_once __DIR__ . '/../../imagination/RitaTransform.php';
require_once __DIR__ . '/../../language/understanding/RitaSense.php';
require_once __DIR__ . '/../../reasoning/RitaWeakness.php';
require_once __DIR__ . '/../../reasoning/RitaRemove.php';
require_once __DIR__ . '/../../reasoning/RitaMechanism.php';
require_once __DIR__ . '/../../reasoning/RitaDeduce.php';
require_once __DIR__ . '/../../reasoning/RitaIntuition.php';
require_once __DIR__ . '/../../knowledge/rules/RitaInfer.php';
require_once __DIR__ . '/../RitaLive.php';
require_once __DIR__ . '/../../perception/RitaSee.php';
require_once __DIR__ . '/../../language/understanding/RitaRoles.php';
require_once __DIR__ . '/../../reasoning/RitaSystem.php';
require_once __DIR__ . '/../../imagination/RitaImagine.php';
require_once __DIR__ . '/../../imagination/RitaPlayer.php';
require_once __DIR__ . '/../../language/understanding/RitaComprehend.php';
require_once __DIR__ . '/../../reasoning/RitaPersonMap.php';
require_once __DIR__ . '/../../language/understanding/RitaScale.php';
require_once __DIR__ . '/../../infra/RitaConsent.php';
require_once __DIR__ . '/../../language/speech/RitaUtterance.php';
require_once __DIR__ . '/../../learning/RitaSelfLearn.php';
require_once __DIR__ . '/../../perception/RitaRecognize.php';
require_once __DIR__ . '/../../imagination/RitaShapeCore.php';

require_once __DIR__ . '/cycle/RitaThinkEntry.php';
require_once __DIR__ . '/cycle/RitaThinkOne.php';
require_once __DIR__ . '/memory/RitaThinkMemory.php';
require_once __DIR__ . '/memory/RitaThinkDialog.php';
require_once __DIR__ . '/answer/RitaThinkQuery.php';
require_once __DIR__ . '/answer/RitaThinkDescribe.php';
require_once __DIR__ . '/answer/RitaThinkExplain.php';
require_once __DIR__ . '/reasoning/RitaThinkMind.php';
require_once __DIR__ . '/reasoning/RitaThinkSystems.php';
require_once __DIR__ . '/reasoning/RitaThinkPlan.php';
require_once __DIR__ . '/reasoning/RitaThinkPlaces.php';
require_once __DIR__ . '/learning/RitaThinkLearn.php';
require_once __DIR__ . '/perception/RitaThinkVision.php';
require_once __DIR__ . '/perception/RitaThinkScale.php';
require_once __DIR__ . '/commands/RitaThinkCommands.php';
require_once __DIR__ . '/speech/RitaThinkVoice.php';
require_once __DIR__ . '/../../infra/RitaErrorLog.php';
require_once __DIR__ . '/../../language/understanding/RitaFrame.php';
require_once __DIR__ . '/mind/RitaThinkGuard.php';
require_once __DIR__ . '/mind/RitaThinkAware.php';
require_once __DIR__ . '/mind/RitaThinkTold.php';
require_once __DIR__ . '/mind/RitaThinkText.php';
require_once __DIR__ . '/mind/RitaThinkKnow.php';
require_once __DIR__ . '/mind/RitaThinkSeekAnswer.php';
require_once __DIR__ . '/mind/RitaThinkSeek.php';
require_once __DIR__ . '/plan/RitaThinkPlanGate.php';
require_once __DIR__ . '/plan/RitaThinkPlanTask.php';
require_once __DIR__ . '/plan/RitaThinkCode.php';
require_once __DIR__ . '/../../reasoning/RitaKnowInfer.php';

/**
 * Цикл мышления Риты (07-THINKING): одна точка входа для любой реплики.
 *
 *   1 восприятие → 2 слово → 3 предложение → 4 связывание (ты → Рита, я → собеседник, он/это → тема разговора)
 *   → 5 компетенция (classify.input) → 6 осмысление: вопрос к графу (think.query) и утверждения со статусом знания
 *   → 4½ область мира: указатели дерева областей ведут реплику в нужную ветвь (наука → химия)
 *   → 6½ ценности: запрос оценивается философией Риты (rita_value_rule)
 *   Модули мышления (mind/): кольца близости, разложение до неделимого, родословная, параметры, размышление, трансформ —
 *   с бюджетом глубины размышлений (RitaDepth: fast, normal, deep, max).
 *   → 7 ход (decide.move) → 8 смысловой план → 9 порождение (speak.construction, обратная проверка)
 *   → 11 опыт: эпизод, след, рабочая память, выученное — в базу и в SQL-ветку Rita/memory.
 *
 * Все выборы делают таблицы ветвлений из памяти. В этом классе нет ни одного факта о мире и ни одной готовой фразы:
 * PHP — порядок стадий и исполнение алгоритмов, данные — в базе. Одинаковые ревизия памяти, вход и состояние сеанса
 * дают одинаковый ответ и след.
 */
final class RitaThink
{
    use RitaThinkEntry;  // Вход цикла: реплика целиком → части → ответ; решение задачи текста пониманием
    use RitaThinkOne;  // Одна мысль: понять реплику, выбрать ход по таблицам ветвлений, собрать ответ
    use RitaThinkMemory;  // Рабочая память разговора: что сказано, о ком, оценка человека, причины
    use RitaThinkDialog;  // Живой разговор: что собеседник сказал о себе, поставить задачу, открытый вывод, честный отказ
    use RitaThinkQuery;  // Ответ на вопрос по графу мира: вид вопроса → утверждения
    use RitaThinkDescribe;  // Что это такое и как сказать: определение, место, связи, перечни, события
    use RitaThinkExplain;  // Почему и чем похожи: объяснение, цепочка родов, сравнение, аналогия, догадка, второе мнение
    use RitaThinkMind;  // Размышление: «что ты думаешь о…» — факты, связи, вывод
    use RitaThinkSystems;  // Системы: из чего состоит, что нужно для цели, что будет без элемента
    use RitaThinkPlan;  // Задачи и процессы: план шагов, что с предметом делают, последствия действия, варианты
    use RitaThinkPlaces;  // Места и цели: кто где бывает, зачем ходят, роли учреждения
    use RitaThinkLearn;  // Обучение в разговоре: «X — это Y», связи со слов человека, тест, урок, глаз
    use RitaThinkVision;  // Зрение и образ: кадр → сцена смысла, ядро образов, воображение
    use RitaThinkScale;  // Масштаб и смысл слова: слой собеседника, та же величина, контекст значения
    use RitaThinkCommands;  // Команды: сцена процесса, абстракция и плеер, продолжение сцены, чтение текста
    use RitaThinkVoice;  // Свободная речь: живая формулировка от советчика под проверкой ядра (D-306r)
    use RitaThinkGuard;  // Сторожа понимания: покрытие слов вопроса, рамка смысла, три вида «не знаю», основание хода
    use RitaThinkAware;  // Осознанность: запись основания хода, вопросы о нём, операции над своим ответом, ответы о себе
    use RitaThinkKnow;  // Разговор по базе знаний из прочитанного: карточка, путь к знанию, суть идеи, годы (D-394p)
    use RitaThinkSeek;  // Ответ с происхождением из графа утверждений исследования: главное по (s, c), оговорки, источники (f10-4-1)
    use RitaThinkCode;      // Команда «напиши код» → навык программирования (D-492m)
    use RitaThinkPlanTask;  // Универсальный слой задач: намерение × область → план, вложенные планы, общая доска (D-483m)
    use RitaThinkPlanGate;  // План мысли rita-plan/1: виды шагов и шаблоны из данных, заготовка плана и проверка контрактом (f10-1-1)
    use RitaThinkText;  // Смысл текста в разговоре: текст → база смысла → ответы о нём по ролям (D-392p)
    use RitaThinkTold;  // Знание сеанса со слов человека: связи о незнакомом слове, ответ из них, пересмотр с отчётом
    use RitaThinkGist;  // Разговор о произведении и советчик — нейросетевой слой

    public const SELF = 'self:rita';

    private RitaTrace $trace;
    private RitaBranch $branch;
    private RitaWord $word;
    private RitaWorld $world;
    private RitaSentence $sentence;
    private RitaSpeak $speak;
    private RitaDepth $depth;
    /** Реплика как написана — для вычислений с единицами («2 м²», «60 км/ч»), которые разбор слов не хранит. */
    private string $rawText = '';
    /** Живой разговор: реплика для журнала и просьба ответить коротко. */
    private string $dialogSaid = '';
    private ?int $dialogHistoryTurn = null;
    private bool $dialogBrief = false;
    /** Живой разговор с человеком: связная речь; пробы и проверки данных идут без неё (точные фразы). */
    private bool $dialogLive = false;
    /** Смысловой разбор текущей реплики (RitaReplySense): виден в ответе и следе. */
    private ?array $replySense = null;
    /** Смысловой маршрут реплики (f9-2-4, RitaDialogueRoute): вид хода по проверенным правилам; виден в ответе. */
    private ?array $dialogueRoute = null;
    /** Разговорная память текущего разговора (RitaTalkGraph). */
    private ?array $talkGraph = null;
    /** Сеанс текущей реплики — для рабочей памяти в разборе (последняя выученная модель). */
    private string $curSession = '';
    /** Роли вопроса этой реплики (mind/RitaRoles) — посчитаны с признаками, нужны ходу ask_role. */
    private ?array $askRole = null;
    /** Вопрос о нужном этой реплики (mind/RitaRoles::need). */
    private ?array $needAsk = null;
    /** Вопрос о порядке действий этой реплики (mind/RitaRoles::how). */
    private ?array $howAsk = null;
    /** Вопрос о системе этой реплики: вид и темы с моделями. */
    private ?array $sysAsk = null;
    private ?array $undAsk = null;
    private ?array $optAsk = null;
    private ?array $procAsk = null;
    private ?array $probAsk = null;
    private ?string $rawVerb = null;
    private array $lastSit = [];
    /** Вывод по условиям реплики (mind/RitaDeduce): считается один раз в think() и живёт, пока идёт эта реплика. */
    private ?array $deduced = null;

    /** Понимание как конструкция (RitaComprehend): решение задачи реплики считается один раз на текст. */
    private ?RitaComprehend $comp = null;
    private ?RitaBoard $board = null;
    private ?RitaScale $scaleMod = null;
    private ?array $lastSolution = null;
    private bool $recheck = false;
    /** Учить ли из этой реплики (закон 1 арбитра: на вопросе — нет, повествование перед вопросом — посылка). */
    private bool $learningAllowed = true;
    /** Шлюзы записи, отвергнутые арбитром на вопросе: их действие в запасном пути не повторяется. */
    private array $learnBlocked = [];
    /** @var array<string, ?array> текст → решение */
    private array $solved = [];
    private ?RitaPorts $ports = null;

    public function __construct(private RitaMemory $mem, private ?RitaSync $sync = null)
    {
        $this->trace = new RitaTrace();
        $this->branch = new RitaBranch($mem, $this->trace);
        $this->word = new RitaWord($mem);
        $this->world = new RitaWorld($mem, $this->trace);
        $this->branch->setIsa(fn(string $a, string $b): bool => $this->world->isa($a, $b));
        $this->sentence = new RitaSentence($this->word, $mem, $this->trace);
        $this->speak = new RitaSpeak($this->word, $this->world, $this->branch, $mem, $this->trace);
    }

    private function portCall(string $port, array $in): mixed { return ($this->ports ??= new RitaPorts($this->mem, $this->word, $this->world))->port($port)->call($in); }

    /**
     * Вопрос о самом собеседнике: вопросительное слово, глагол знания (rita_order person.ask_verb: знать, помнить) и
     * «я» с предлогом «о», «об», «про». Ответ — из карты человека, собранной рефлексией сейчас же: что известно о нём
     * (rita_personal), чем он занимался, о чём говорили, когда приходит. Фразы разделов — rita_order person.say.
     */

    /**
     * Подумать над репликой. → { reply, act, query, move, claims, plan, trace, revision, turn, defects }
     * @param array{person?: string, now?: string} $opts  now — местное время собеседника «ЧЧ:ММ» (явный вход: мышление
     *                                                  не читает системные часы, поэтому след повторяем)
     */
    /** Конструкция реплики (RitaUtterance) над картиной мира этой реплики: мир новый на каждую реплику — модуль тоже. */
    private ?RitaUtterance $utter = null;
    private ?RitaWorld $utterWorld = null;

    /**
     * «Из чего состоит X?», а своих частей у X нет. Мысль не останавливается: (1) разбор вглубь — части и материал рода
     * («кресло — из…»); (2) на чём понятие держится — его needs («дружба держится на доверии, уважении и времени»);
     * (3) не вещь (не вид корней вещественного мира, rita_order decompose.material_roots) — честно: «Частей, как у
     * предмета, у осени нет: это время года»; (4) иначе — «пока не знаю».
     */
    /**
     * Перенос с похожих (D-190m): о понятии этого не записано — что известно (проверенным) у видов того же рода и рода
     * выше, то, наверное, верно и для него. Значение — у не меньше двух соседей и трети тех, у кого это поле известно;
     * ответ — с оговоркой и с тем, у кого так. → claim sys_text со статусом hypothesis или null
     */
    /** Порог переноса с похожих: сколько соседей и какая доля голосов (подобраны по точности догадок на экзамене). */
    private const ANALOGY_VOTES = 3;
    private const ANALOGY_SHARE = 0.4;

    /** Как назвать сущность сцены: словом собеседника, если оно не главное слово понятия («кот», а не «кошка»). */

    /**
     * Вопрос о системе: вид (смена модели, перенос, сходство, управление, полнота, надсистема, общий взгляд — по словам
     * rita_order sys.ask.*) и темы — понятия реплики или имена, у которых есть организационная модель.
     * → {kind, topics: list<[модель, понятие|null, имя]>} или null
     */

    private ?RitaAspect $aspect = null;

}
