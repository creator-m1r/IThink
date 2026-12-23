<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaPort.php';
foreach (glob(__DIR__ . '/*Port.php') ?: [] as $f) if (basename($f) !== 'RitaPort.php') require_once $f;

/**
 * Реестр портов и общий контекст модулей одной Риты: память, морфологическое ядро, картина мира, разборщик предложения,
 * лист разбора. Модуль получает соседа по имени порта: $ctx->port('sentence')->call(['text' => …]).
 */
final class RitaPorts
{
    /** имя порта → класс */
    public const MAP = [
        'word' => WordPort::class, 'morph' => MorphPort::class, 'sentence' => SentencePort::class, 'syntax' => SyntaxPort::class,
        'formula' => FormulaPort::class, 'problem' => ProblemPort::class, 'solver.algo' => AlgoSolverPort::class, 'solver.mind' => MindSolverPort::class, 'solver.formal' => FormalSolverPort::class,
        'intent' => IntentPort::class, 'segments' => SegmentsPort::class, 'construct' => ConstructPort::class, 'solve' => SolvePort::class,
        'scale' => ScalePort::class, 'compose' => ComposePort::class, 'stage' => StagePort::class, 'teach' => TeachPort::class, 'cross' => CrossPort::class, 'evidence' => EvidencePort::class, 'vector' => VectorPort::class, 'aspect' => AspectPort::class, 'mask' => MaskPort::class, 'person' => PersonMapPort::class, 'think' => ThinkPort::class,
        'utterance' => UtterancePort::class, 'learn' => LearnPort::class, 'games' => GamesPort::class, 'code' => CodePort::class, 'answer' => AnswerPort::class,
        'quality' => QualityPort::class, 'neural' => NeuralPort::class, 'time' => TimePort::class, 'eng.spec' => EngSpecPort::class, 'eng.synth' => EngSynthPort::class, 'solver.frame' => FrameSolverPort::class, 'solver.frame3d' => Frame3DSolverPort::class,
        'solver.shaft' => ShaftSolverPort::class, 'solver.section' => SectionSolverPort::class, 'solver.joint' => JointSolverPort::class, 'solver.vessel' => VesselSolverPort::class, 'solver.flow' => FlowThermalPort::class, 'solver.tol' => TolerancePort::class,
        'eng.eskd' => EngEskdPort::class, 'eng.council' => EngCouncilPort::class, 'eng.repair' => EngRepairPort::class, 'math' => MathPort::class, 'domain' => DomainPort::class,
        'research' => ResearchPort::class,
        'research.search' => ResearchSearchPort::class,
        'see' => SeePort::class,
    ];

    private array $ports = [];
    private ?RitaWorld $world = null;
    private ?RitaSentence $sentence = null;
    private ?RitaComprehend $comp = null;
    private ?RitaThink $think = null;

    public function __construct(public readonly RitaMemory $mem, private ?RitaWord $word = null, ?RitaWorld $world = null) { $this->world = $world; }

    public function port(string $name): RitaPort
    {
        $cls = self::MAP[$name] ?? throw new InvalidArgumentException("Нет порта {$name}");
        return $this->ports[$name] ??= new $cls($this);
    }

    public function word(): RitaWord { return $this->word ??= new RitaWord($this->mem); }
    public function world(): RitaWorld { return $this->world ??= new RitaWorld($this->mem, new RitaTrace()); }
    public function sentence(): RitaSentence
    {
        $w = $this->world(); $word = $this->word();
        return $this->sentence ??= new RitaSentence($word, $this->mem, new RitaTrace(), fn(string $l): bool => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
    }
    public function comprehend(): RitaComprehend { return $this->comp ??= new RitaComprehend($this->mem, $this->word(), $this->world(), $this->sentence(), new RitaTrace()); }
    public function think(): RitaThink { return $this->think ??= new RitaThink($this->mem, null); }

    /** Паспорта всех портов. */
    public static function passports(): array
    {
        $out = [];
        foreach (self::MAP as $name => $cls) $out[$name] = $cls::passport();
        return $out;
    }
}
