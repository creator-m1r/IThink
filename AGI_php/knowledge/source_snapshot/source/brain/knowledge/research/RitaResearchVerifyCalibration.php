<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaResearchIntake.php';
require_once __DIR__ . '/RitaClaimGraph.php';
require_once __DIR__ . '/RitaSourceGateway.php';
require_once __DIR__ . '/RitaResearchVerify.php';

/**
 * Калибровка уверенности исследовательского контура (Rita/ai-engineer/37 §3–4; Ф10-L3, задача f10-3-4).
 *
 * Слова уверенности (f10-3-2) имеют смысл только тогда, когда они верны: если Рита говорит «почти уверена», то
 * ошибок среди таких ответов почти нет. Калибровка прогоняет набор фикстур — утверждений с заранее известным
 * верным значением — через тот же путь сверки, что и живой ответ (пробел → утверждение → свидетельства → слово), и
 * считает, сколько верных среди тех, кому присвоено слово «почти уверена» (код almost_sure, верхний порог
 * rita_confidence_say). Мерило — доля верных среди уверенных не ниже порога calibration_min из данных
 * research.verify.default; набор короче calibration_min_n не считается достаточным.
 *
 * Верность утверждения берётся из фикстуры: там рядом с найденным значением (value) записано верное (truth);
 * модуль сам сравнивает их как числа (или строки), а не доверяет готовому ярлыку. Свидетельства и утверждения
 * живут во временном исследовательском контуре; в постоянную память модуль не пишет, а итог прогона кладёт
 * строкой в append-only rita_research_calibration. Слова, пороги и значения — данные; в PHP только порядок.
 */
final class RitaResearchVerifyCalibration
{
    public const SCHEMA = 'research-verify-calibration/1';

    /** @var list<array{code:string,min:float,say:string}>|null слова уверенности по убыванию порога */
    private ?array $says = null;

    public function __construct(private RitaMemory $mem) {}

    // ── Чтение фикстур ──────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Прочитать фикстуру калибровки из JSON. → {schema, items, sources}. Незнакомую схему отвергаем: фикстура —
     * данные проверки, а не свободный текст.
     * @return array<string,mixed>
     */
    public static function load(string $path): array
    {
        if (!is_file($path)) throw new InvalidArgumentException('calibration: fixture not found');
        $data = json_decode((string)file_get_contents($path), true);
        if (!is_array($data)) throw new InvalidArgumentException('calibration: fixture is not valid json');
        if ((string)($data['schema'] ?? '') !== 'rita-research-calibration/1')
            throw new InvalidArgumentException('calibration: unknown fixture schema');
        if (!is_array($data['items'] ?? null) || $data['items'] === [])
            throw new InvalidArgumentException('calibration: fixture has no items');
        return $data;
    }

    /** Прогон фикстуры по пути. */
    public function run(string $path): array
    {
        $fixture = self::load($path);
        return $this->measure($fixture, pathinfo($path, PATHINFO_FILENAME));
    }

    // ── Прогон и подсчёт ────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Прогнать набор утверждений и посчитать калибровку слов уверенности. Каждое утверждение проходит настоящий
     * путь сверки: свидетельства (фикстуры страниц) → граф → уверенность → слово. Верность — сравнение найденного
     * значения (value) с верным (truth) из фикстуры.
     * @param array<string,mixed> $fixture
     * @return array<string,mixed>
     */
    public function measure(array $fixture, string $fixtureId = ''): array
    {
        $items = array_values(array_filter((array)($fixture['items'] ?? []), 'is_array'));
        if ($items === []) throw new InvalidArgumentException('calibration: fixture has no items');
        $pool = (array)($fixture['sources'] ?? []);
        $intake = new RitaResearchIntake($this->mem);
        $claims = new RitaClaimGraph($this->mem);
        $gateway = new RitaSourceGateway($this->mem, $claims);
        $verify = new RitaResearchVerify($this->mem);
        $gapId = (string)(($intake->open(['subject' => 'obj:research_calibration', 'context' => 'calibration']))['id'] ?? '');

        $rows = [];
        foreach ($items as $it) {
            $id = (string)($it['id'] ?? '');
            $created = $claims->add($gapId, [['subject' => (string)($it['subject'] ?? ''), 'predicate' => (string)($it['predicate'] ?? ''),
                'value' => (string)($it['value'] ?? ''), 'unit' => (string)($it['unit'] ?? ''), 'kind' => (string)($it['kind'] ?? 'measure')]]);
            $claimId = (string)($created[0]['id'] ?? '');
            $this->attach($gateway, $gapId, $pool, $claimId, (array)($it['support'] ?? []), 'support');
            $this->attach($gateway, $gapId, $pool, $claimId, (array)($it['refute'] ?? []), 'refute');
            $conf = $verify->confidence($claimId);
            $value = (string)($it['value'] ?? '');
            $truth = (string)($it['truth'] ?? $value);
            $rows[] = ['id' => $id, 'subject' => (string)($it['subject'] ?? ''), 'predicate' => (string)($it['predicate'] ?? ''),
                'value' => $value, 'truth' => $truth, 'unit' => (string)($it['unit'] ?? ''),
                'correct' => self::same($value, $truth), 'code' => (string)($conf['code'] ?? ''),
                'say' => (string)($conf['say'] ?? ''), 'score' => (float)($conf['score'] ?? 0),
                's' => (float)($conf['s'] ?? 0), 'c' => (float)($conf['c'] ?? 0), 'n' => (float)($conf['n'] ?? 0)];
        }
        $summary = $this->summarize($rows, $fixtureId);
        $summary['run_id'] = $this->record($fixtureId, $summary);
        return $summary;
    }

    /** Привязать источник из пула к утверждению со знаком: одна выписка — один независимый голос (если не зеркало). */
    private function attach(RitaSourceGateway $gateway, string $gapId, array $pool, string $claimId, array $keys, string $sign): void
    {
        $sources = []; $links = [];
        foreach (array_values($keys) as $key) {
            $key = (string)$key;
            if ($key === '' || !isset($pool[$key])) continue;
            $s = (array)$pool[$key];
            $sources[] = ['source_id' => $key, 'locator' => (string)($s['locator'] ?? ''), 'kind' => (string)($s['kind'] ?? ''),
                'title' => (string)($s['title'] ?? ''), 'origin_kind' => (string)($s['origin_kind'] ?? 'primary')];
            $links[] = ['claim_id' => $claimId, 'source_id' => $key, 'sign' => $sign, 'quote' => (string)($s['quote'] ?? '')];
        }
        if ($sources === []) return;
        $gateway->intake(['gap_id' => $gapId, 'sources' => $sources, 'claims' => $links]);
    }

    /**
     * Свод калибровки по строкам: по каждому слову уверенности — сколько ответов, сколько верных и доля верных,
     * и отдельно уверенный блок — доля верных среди «почти уверена» против порога из данных.
     * @param list<array<string,mixed>> $rows
     * @return array<string,mixed>
     */
    private function summarize(array $rows, string $fixtureId): array
    {
        $buckets = [];
        foreach ($this->says() as $s)
            $buckets[$s['code']] = ['code' => $s['code'], 'say' => $s['say'], 'min_score' => $s['min'],
                'n' => 0, 'correct' => 0, 'precision' => 0.0];
        $total = 0; $correct = 0;
        foreach ($rows as $r) {
            $code = (string)$r['code'];
            if (!isset($buckets[$code])) $buckets[$code] = ['code' => $code, 'say' => (string)$r['say'], 'min_score' => 0.0, 'n' => 0, 'correct' => 0, 'precision' => 0.0];
            $buckets[$code]['n']++;
            $total++;
            if ($r['correct']) { $buckets[$code]['correct']++; $correct++; }
        }
        foreach ($buckets as &$b) $b['precision'] = $b['n'] > 0 ? round($b['correct'] / $b['n'], 4) : 0.0;
        unset($b);
        $conf = $buckets['almost_sure'] ?? ['n' => 0, 'correct' => 0, 'precision' => 0.0];
        $threshold = $this->threshold();
        $minN = $this->minN();
        return ['schema' => self::SCHEMA, 'fixture' => $fixtureId, 'total' => $total, 'correct' => $correct,
            'overall' => $total > 0 ? round($correct / $total, 4) : 0.0, 'buckets' => $buckets,
            'confident' => ['code' => 'almost_sure', 'n' => (int)$conf['n'], 'correct' => (int)$conf['correct'],
                'precision' => (float)$conf['precision'], 'threshold' => $threshold, 'min_n' => $minN,
                'passes' => (int)$conf['n'] >= $minN && (float)$conf['precision'] >= $threshold],
            'rows' => $rows, 'at' => self::now()];
    }

    // ── Пороги и слова — данные ────────────────────────────────────────────────────────────────────────────────

    /** Порог доли верных среди уверенных: research.verify.default/calibration_min. */
    private function threshold(): float
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.verify.default' AND version = 1 AND key_name = 'calibration_min'");
        return $v === null || !is_numeric($v) ? 0.9 : (float)$v;
    }

    /** Наименьший достаточный размер набора уверенных: research.verify.default/calibration_min_n. */
    private function minN(): int
    {
        $v = $this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'research.verify.default' AND version = 1 AND key_name = 'calibration_min_n'");
        return $v === null || !is_numeric($v) ? 8 : (int)$v;
    }

    /** Слова уверенности по убыванию порога (rita_confidence_say) — порядок бакетов. */
    private function says(): array
    {
        if ($this->says === null) {
            $this->says = [];
            foreach ($this->mem->rows('SELECT code, min_score, say FROM rita_confidence_say ORDER BY min_score DESC, n') as $r)
                $this->says[] = ['code' => (string)$r['code'], 'min' => (float)$r['min_score'], 'say' => (string)$r['say']];
        }
        return $this->says;
    }

    // ── Хранилище итога прогона (append-only, временный контур) ─────────────────────────────────────────────────

    /** Записать итог прогона калибровки строкой в append-only rita_research_calibration → id. */
    private function record(string $fixtureId, array $summary): string
    {
        $conf = (array)$summary['confident'];
        $id = self::id('rcal');
        $this->mem->exec('INSERT INTO rita_research_calibration (id, fixture, total, confident_n, confident_correct, precision, threshold, min_n, passes, at, source) ' .
            'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$id, $fixtureId, (int)$summary['total'], (int)$conf['n'], (int)$conf['correct'], (float)$conf['precision'],
             (float)$conf['threshold'], (int)$conf['min_n'], !empty($conf['passes']) ? 1 : 0, (string)$summary['at'], 'research-calibration']);
        return $id;
    }

    // ── Сравнение найденного с верным ───────────────────────────────────────────────────────────────────────────

    /** Найденное значение равно верному: как числа (с допуском) или как строки без регистра и пробелов. */
    private static function same(string $value, string $truth): bool
    {
        $a = self::number($value); $b = self::number($truth);
        if ($a !== null && $b !== null) return abs($a - $b) <= 1e-9 * max(1.0, abs($b));
        return mb_strtolower(trim($value)) === mb_strtolower(trim($truth));
    }

    /** Число из записи («16», «0,5») или null, если это не число. */
    private static function number(string $value): ?float
    {
        $value = trim(str_replace([',', ' '], ['.', ''], $value));
        return $value !== '' && preg_match('/^[+-]?\d+(?:\.\d+)?(?:[eE][+-]?\d+)?$/', $value) ? (float)$value : null;
    }

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function now(): string { return gmdate('Y-m-d\TH:i:s\Z'); }
}
