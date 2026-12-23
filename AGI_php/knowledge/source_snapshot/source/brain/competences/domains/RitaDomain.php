<?php
declare(strict_types=1);

/**
 * Область мира (Rita/docs/24-WORLD-DOMAINS.md): узел дерева — папка с указателем index.php и данными
 * Rita/kb/world/<path>/*.sql. Указатель по признакам реплики решает, остаться в этой области или передать запрос
 * дальше — в подпапку. Порядок решения:
 *
 *   1. таблица ветвлений domain.route (признак node — эта область): контекст важнее слов — «лечить» ведёт в
 *      медицину, даже если понятие общее; исход out:stay — остаться, out:members — решать по понятиям, out:dom:… — туда;
 *   2. по понятиям реплики: выигрывает дочерняя область, которой принадлежит больше понятий (сами, их роды по is_a,
 *      их сферы по part_of; членство дочерних областей входит в родительскую), при равенстве — меньший n.
 *
 * Класс области наследует этот договор и добавляет своё рассуждение (after(): дополнить или уточнить утверждения
 * ответа). Данных в PHP нет: понятия, история, параметры — в базе. Указатель — алгоритм, и пишут его люди и агенты;
 * Рита PHP не пишет.
 */
class RitaDomain
{
    /** @var array<string, list<string>> понятия поддерева области — кэш на одну реплику */
    private array $subtree = [];

    public function __construct(protected array $row, protected RitaMemory $mem, protected RitaWorld $world,
        protected RitaBranch $branch, protected RitaTrace $trace) {}

    /** Область по адресу: класс из index.php её папки, если папка есть, иначе — общий договор. */
    public static function load(string $id, RitaMemory $mem, RitaWorld $world, RitaBranch $branch, RitaTrace $trace): ?self
    {
        $row = $mem->row('SELECT * FROM rita_domain WHERE id = ?', [$id]);
        if ($row === null) return null;
        $file = __DIR__ . ($row['path'] === '' ? '' : '/' . $row['path']) . '/index.php';
        if (is_file($file)) require_once $file;
        $class = (string)$row['class'];
        if (!class_exists($class) || !is_subclass_of($class, self::class)) $class = self::class;
        return new $class($row, $mem, $world, $branch, $trace);
    }

    /**
     * Путь от корня до самой узкой области, к которой относится реплика: [dom:world, dom:science, dom:science.chemistry].
     * @param array<string, mixed> $facts признаки реплики; concepts — понятия слов
     */
    public static function walk(array $facts, RitaMemory $mem, RitaWorld $world, RitaBranch $branch, RitaTrace $trace): array
    {
        $path = [];
        $node = self::load('dom:world', $mem, $world, $branch, $trace);
        for ($i = 0; $node !== null && $i < 8; $i++) {
            $path[] = $node->id();
            $next = $node->route($facts);
            $node = $next === null ? null : self::load($next, $mem, $world, $branch, $trace);
        }
        $trace->step('domain', 'domain.route@1', implode(' → ', array_map(fn($d) => substr($d, 4), $path)));
        return $path;
    }

    public function id(): string { return (string)$this->row['id']; }

    public function concept(): ?string { return $this->row['concept'] === null ? null : (string)$this->row['concept']; }

    /** @return list<array<string, mixed>> */
    public function children(): array
    {
        return $this->mem->rows('SELECT * FROM rita_domain WHERE parent = ? ORDER BY n, id', [$this->id()]);
    }

    /** Куда дальше: адрес дочерней области или null — остаться здесь. */
    public function route(array $facts): ?string
    {
        $d = $this->branch->decide('domain.route', $facts + ['node' => $this->id()]);
        if ($d['value'] === 'stay') return null;
        if (str_starts_with($d['value'], 'dom:')) return $d['value'];
        // Больше понятий реплики — сильнее; при равенстве — ближе род (железо → металл ближе, чем → материя); затем n.
        $best = null; $bestKey = null;
        foreach ($this->children() as $ch) {
            $score = 0; $dist = 0;
            foreach (array_unique((array)($facts['concepts'] ?? [])) as $c) {
                $d = is_string($c) ? $this->distance((string)$ch['id'], $c) : null;
                if ($d !== null) { $score++; $dist += $d; }
            }
            if ($score === 0) continue;
            $key = [-$score, $dist];
            if ($bestKey === null || $key < $bestKey) { $best = (string)$ch['id']; $bestKey = $key; }
        }
        return $best;
    }

    /** Принадлежит ли понятие области (с её поддеревом): само, его роды или сферы — среди понятий области. */
    public function owns(string $domain, string $concept): bool { return $this->distance($domain, $concept) !== null; }

    /** Сколько ступеней от понятия до ближайшего понятия области: 0 — само, k — k-й род, дальше — сферы; null — не её. */
    public function distance(string $domain, string $concept): ?int
    {
        $members = $this->subtree[$domain] ??= $this->members($domain);
        if ($members === []) return null;
        $place = $this->world->place($concept);
        foreach (array_merge([$concept], $place['genera'], $place['spheres']) as $k => $c) if (in_array($c, $members, true)) return $k;
        return null;
    }

    /** Понятия области вместе с понятиями всех её потомков и понятиями самих областей. */
    private function members(string $domain): array
    {
        $out = [];
        $queue = [$domain];
        while ($queue !== [] && count($out) < 5000) {
            $d = array_shift($queue);
            foreach ($this->mem->rows('SELECT concept FROM rita_domain_member WHERE domain = ?', [$d]) as $r) $out[] = (string)$r['concept'];
            foreach ($this->mem->rows('SELECT id, concept FROM rita_domain WHERE parent = ? OR id = ?', [$d, $d]) as $r) {
                if ($r['concept'] !== null) $out[] = (string)$r['concept'];
                if ($r['id'] !== $d) $queue[] = (string)$r['id'];
            }
        }
        return array_values(array_unique($out));
    }

    /** История развития области по порядку. @return list<array<string, mixed>> */
    public function history(): array
    {
        $rows = $this->mem->rows('SELECT * FROM rita_history WHERE domain = ? ORDER BY n', [$this->id()]);
        if ($rows !== []) $this->trace->read("rita_history:{$this->id()}");
        return $rows;
    }

    /**
     * Рассуждение области поверх общего ответа: дополнить или уточнить утверждения. По умолчанию — без изменений.
     * @param list<array<string, mixed>> $claims
     * @return list<array<string, mixed>>
     */
    public function after(array $claims, array $facts): array { return $claims; }
}
