<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';

/**
 * Коннектор декодирования файлов (D-311r, Rita/docs/66-BOOKS-SELF-LEARNING.md, п. 7): книга, PDF, скан, картинка →
 * текст по страницам с отметкой, как он получен (текстовый слой или распознавание) и с уверенностью.
 *
 * Поставщики — данные rita_order decode.provider (по порядку; dir — команда с {file}, {from}, {pages}); переменная
 * RITA_DECODE_<ИМЯ> заменяет команду. Контракт поставщика: stdout — {"provider","pages":[{"page","text","source","conf"}]}.
 * Сейчас — бесплатные модули macOS (PDFKit, Vision: Rita/tools/decode/mac-decode.swift). Собственный модуль зрения
 * Риты встанет на тот же контракт строкой данных — чтение книг и опыт менять не нужно.
 * txt, md, fb2, epub — null: их разбирает чтение книг само.
 */
final class RitaDecode
{
    public function __construct(private RitaMemory $mem) {}

    /** Файл → книга в виде RitaRead::extract: { title, chapters: [[название, текст]], provider, pages: [{page, source, conf}] }. */
    public function extract(string $path, int $from = 1, int $pages = 50): ?array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        // Текстовые книги (txt, md, fb2, epub) разбирает чтение книг само — коннектор для них не нужен (null).
        if (in_array($ext, ['txt', 'md', 'fb2', 'epub'], true)) return null;
        foreach ($this->providers() as $id => $cmd) {
            $out = $this->run($cmd, $path, $from, $pages);
            if ($out === null || !is_array($out['pages'] ?? null) || $out['pages'] === []) continue;
            $chapters = []; $meta = [];
            foreach ($out['pages'] as $p) {
                $chapters[] = [(string)(int)$p['page'], (string)($p['text'] ?? '')]; // глава — номер страницы
                $meta[] = ['page' => (int)$p['page'], 'source' => (string)($p['source'] ?? ''), 'conf' => round((float)($p['conf'] ?? 0), 3)];
            }
            return ['title' => pathinfo($path, PATHINFO_FILENAME), 'chapters' => $chapters, 'provider' => (string)($out['provider'] ?? $id), 'pages' => $meta];
        }
        return ['title' => pathinfo($path, PATHINFO_FILENAME), 'chapters' => [], 'provider' => null, 'pages' => []];
    }

    /** @return array<string,string> имя → команда */
    private function providers(): array
    {
        $out = [];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'decode.provider' AND version = 1 ORDER BY n") as $r)
            $out[(string)$r['key_name']] = getenv('RITA_DECODE_' . strtoupper((string)$r['key_name'])) ?: (string)$r['dir'];
        return $out;
    }

    private function run(string $cmd, string $path, int $from, int $pages): ?array
    {
        $root = dirname(__DIR__, 3);
        $bin = $root . '/Rita/var/decode/mac-decode';
        // Поставщик macOS собирается при первом вызове (swiftc есть на любой машине с инструментами Xcode).
        if (str_contains($cmd, '{mac}') && !is_file($bin)) {
            @mkdir(dirname($bin), 0777, true);
            exec('swiftc -O ' . escapeshellarg($root . '/Rita/tools/decode/mac-decode.swift') . ' -o ' . escapeshellarg($bin) . ' 2>/dev/null', $_, $code);
            if ($code !== 0) return null;
        }
        $line = strtr($cmd, ['{mac}' => escapeshellarg($bin), '{file}' => escapeshellarg($path), '{from}' => (string)$from, '{pages}' => (string)$pages]);
        $json = shell_exec($line . ' 2>/dev/null');
        $j = is_string($json) ? json_decode($json, true) : null;
        return is_array($j) ? $j : null;
    }
}
