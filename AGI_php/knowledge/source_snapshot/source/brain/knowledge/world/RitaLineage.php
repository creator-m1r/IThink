<?php
declare(strict_types=1);

/**
 * Родословная понятия (Rita/docs/24-WORLD-DOMAINS.md, раздел 3; Rita/docs/20-PHP-BRAIN.md, раздел 6.11): откуда оно
 * взялось — цепочка причин назад, через стыки ветвей, до самых истоков. Молоток ← собирают из детали и рукоятки ←
 * точат деталь ← заготовка ← сталь ← чугун ← руда ← люди научились плавить железо ← … ← Земля ← звёзды ← Большой взрыв.
 *
 * Событие появления понятия: его собственное событие с глаголом появления (rita_order lineage.verbs) или событие
 * изготовления (глагол из lineage.make_verbs), где оно — то, что делают («собирать молоток»).
 * материала: молоток делают из стали, а у стали родословная есть. Назад на каждом шаге берётся причина с самой длинной
 * собственной родословной — так цепочка через стыки ветвей доходит до истоков, а не обрывается на боковой линии. Длина рассказа — бюджет
 * глубины размышлений (RitaDepth: chain): из длинной цепочки берутся ключевые звенья — первое, последнее и равномерно
 * между ними.
 */
final class RitaLineage
{
    /** @var array<string, int> глубина родословной события — на одну реплику */
    private array $depth = [];
    /** @var ?array<string, string> подлежащее → событие появления */
    private ?array $bySubj = null;
    /** @var ?array<string, string> главное слово изделия → событие изготовления */
    private ?array $byMade = null;

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaTrace $trace) {}

    /**
     * → { origin: ?string, via: ?string, chain: list<string> (от истоков к понятию), shown: list<string>, cut: bool }
     */
    public function run(string $topic, int $limit): array
    {
        $via = null; $viaKind = null;
        $origin = $this->originOf($topic);
        if ($origin === null) {
            // Своего события нет — родословная своего материала: «молоток делают из стали».
            foreach (['made_of', 'made_from'] as $rel) foreach ($this->world->relations($topic, $rel) as $r) {
                if ($r['from'] === $topic && ($origin = $this->originOf($r['obj'])) !== null) { $via = $r['obj']; $viaKind = 'material'; break 2; }
            }
        }
        // Своё событие начала (lineage.begin_verbs) с причиной важнее пути рода: «промышленная революция начинается, когда
        // появляется паровая машина» —
        // это скажет ход «откуда», родословная рода здесь не нужна.
        $begin = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'lineage.begin_verbs' AND version = 1"), 'key_name');
        if ($origin === null) foreach ($this->world->eventsOf($topic, false) as $e) {
            $v = explode('/', (string)$this->world->event($e['id'])['verb'])[0];
            if ($this->world->subjOf($e['id']) === $topic && in_array($v, $begin, true) && $this->world->causes($e['id']) !== []) return ['origin' => null, 'via' => null, 'via_kind' => null, 'chain' => [], 'shown' => [], 'cut' => false];
        }
        if ($origin === null) {
            // Нет и у материала — родословная рода: «кошка — это животное, а путь животных начинается очень давно».
            foreach ($this->world->genera($topic) as $g) if (($origin = $this->originOf($g)) !== null) { $via = $g; $viaKind = 'genus'; break; }
        }
        if ($origin === null) return ['origin' => null, 'via' => null, 'via_kind' => null, 'chain' => [], 'shown' => [], 'cut' => false];
        $chain = [$origin];
        $seen = [$origin => true];
        for ($cur = $origin; ($c = $this->bestCause($cur, $seen)) !== null; $cur = $c) { array_unshift($chain, $c); $seen[$c] = true; }
        $shown = self::keyLinks($chain, $limit);
        $this->trace->step('mind', 'mind.lineage@1', count($chain) . ' звеньев родословной' . ($via !== null ? " через {$via}" : '') . ', сказано ' . count($shown));
        return ['origin' => $origin, 'via' => $via, 'via_kind' => $viaKind, 'chain' => $chain, 'shown' => $shown, 'cut' => count($shown) < count($chain)];
    }

    /** Событие, которым понятие появляется или которым его делают. */
    public function originOf(string $c): ?string
    {
        $head = (string)($this->world->concept($c)['head'] ?? '');
        if ($head === '') return null;
        $this->index();
        $id = $this->bySubj[$c] ?? $this->byMade[$head] ?? null;
        if ($id !== null) $this->trace->read("rita_event:{$id}");
        return $id;
    }

    /**
     * Указатель событий с причинами — один раз на экземпляр (раньше — перебор всех событий с запросом причин на каждое
     * понятие и каждый его род: карта покрытия по всей картине мира шла полчаса). Первое по id событие появления
     * подлежащего (lineage.verbs) и первое событие изготовления (lineage.make_verbs: «собирать молоток» — по первому
     * зависимому в винительном).
     */
    private function index(): void
    {
        if ($this->bySubj !== null) return;
        $this->bySubj = []; $this->byMade = [];
        $verbs = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'lineage.verbs' AND version = 1 ORDER BY n"), 'key_name');
        $make = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'lineage.make_verbs' AND version = 1 ORDER BY n"), 'key_name');
        $caused = array_flip(array_column($this->mem->rows('SELECT DISTINCT effect FROM rita_causal'), 'effect'));
        foreach ($this->mem->rows('SELECT id, subj, verb, tail FROM rita_event ORDER BY id') as $e) {
            $id = (string)$e['id'];
            if (!isset($caused[$id])) continue;
            $vPres = explode('/', (string)$e['verb'])[0];
            if (in_array($vPres, $verbs, true)) $this->bySubj[(string)$e['subj']] ??= $id;
            $first = explode(' ', trim((string)$e['tail']))[0] ?? '';
            if (in_array($vPres, $make, true) && preg_match('/^(.+):acc_(sg|pl)$/u', $first, $m)) $this->byMade[$m[1]] ??= $id;
        }
    }

    /**
     * Причина с самой длинной собственной родословной — путь к истокам; при равенстве — первая по n. Глубина каждого
     * события считается один раз за реплику; цикл в данных обрывается, не зацикливая обход.
     */
    private function bestCause(string $ev, array $seen): ?string
    {
        $best = null; $bestD = -1;
        foreach ($this->world->causes($ev) as $c) {
            if (isset($seen[$c])) continue;
            $d = $this->depthOf($c, []);
            if ($d > $bestD) { $best = $c; $bestD = $d; }
        }
        return $best;
    }

    private function depthOf(string $ev, array $path): int
    {
        if (isset($this->depth[$ev])) return $this->depth[$ev];
        if (isset($path[$ev]) || count($path) > 500) return 0;
        $path[$ev] = true;
        $d = 0;
        foreach ($this->world->causes($ev) as $c) $d = max($d, 1 + $this->depthOf($c, $path));
        return $this->depth[$ev] = $d;
    }

    /** Ключевые звенья: первое, последнее и равномерно между ними — не больше limit. */
    public static function keyLinks(array $chain, int $limit): array
    {
        $n = count($chain);
        if ($n <= $limit || $limit < 2) return $chain;
        $out = [];
        for ($i = 0; $i < $limit; $i++) $out[] = $chain[intdiv($i * ($n - 1), $limit - 1)];
        return array_values(array_unique($out));
    }
}
