<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/**
 * Фразы развёрнутого решения (задача f5-4-4, подорожка Ф5-L4): подсказки «реши сам», названия этапов хода мысли,
 * служебные слова algoritма и ответов текстовых задач. Закон Риты «код — порядок, слова — SQL»: шаблоны лежат
 * строками rita_solution_phrase, здесь только загрузка, кэш по поколению таблицы и подстановка мест {имя}.
 *
 * Место в шаблоне — фигурные скобки вокруг имени: {title}, {n}, {law}. say() отдаёт готовую строку, list() — список
 * строк, разделённых вертикальной чертой (для перечислений слов). Кэш привязан к RitaMemory::tableGen, чтобы
 * выученное между репликами было видно и время реплики не росло.
 */
final class RitaSolutionPhrases
{
    /** @var array<string, string> ключ → шаблон */
    private array $tpl = [];
    private ?string $gen = null;

    public function __construct(private RitaMemory $mem) {}

    /** Готовая фраза по ключу с подстановкой мест; неизвестный ключ — пустая строка, а не выдумка. */
    public function say(string $key, array $args = []): string
    {
        $this->load();
        return $this->fill($this->tpl[$key] ?? '', $args);
    }

    /** Есть ли фраза с таким ключом (для проверки приёмки и обратной сверки). */
    public function has(string $key): bool
    {
        $this->load();
        return isset($this->tpl[$key]);
    }

    /**
     * Список фраз по ключу: шаблон хранит строки через «|».
     * @return list<string>
     */
    public function list(string $key, array $args = []): array
    {
        $this->load();
        $tpl = $this->tpl[$key] ?? '';
        if ($tpl === '') return [];
        return array_values(array_map(fn(string $s): string => $this->fill($s, $args), explode('|', $tpl)));
    }

    /** Число доступных фраз — для отчёта и теста, что таблица загрузилась не пустой. */
    public function count(): int
    {
        $this->load();
        return count($this->tpl);
    }

    private function fill(string $tpl, array $args): string
    {
        if ($args === [] || $tpl === '' || !str_contains($tpl, '{')) return $tpl;
        $map = [];
        foreach ($args as $k => $v) $map['{' . $k . '}'] = (string)$v;
        return strtr($tpl, $map);
    }

    private function load(): void
    {
        $gen = $this->mem->tableGen('rita_solution_phrase');
        if ($this->gen === $gen) return;
        $this->tpl = [];
        foreach ($this->mem->rows('SELECT key_name, template FROM rita_solution_phrase') as $r) {
            $this->tpl[(string)$r['key_name']] = (string)$r['template'];
        }
        $this->gen = $gen;
    }
}
