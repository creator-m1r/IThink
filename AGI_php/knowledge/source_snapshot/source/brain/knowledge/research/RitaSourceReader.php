<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaMemory.php';
require_once __DIR__ . '/RitaSourceGateway.php';

/**
 * Чтение источников через браузер и шлюз (Rita/ai-engineer/37 §2, Ф10-L2 f10-2-2).
 *
 * Поиск даёт местоположения (locator). Этот модуль берёт записанные страницы браузера источников
 * (Rita/exam/fixtures/research/pages, форма ответа rita-source-browser: requestedUrl, finalUrl, body) и
 * отдаёт их в RitaSourceGateway: нормализация, две контрольные суммы, карантин. Содержимое всегда только
 * данные: сценарии не исполняются, указания внутри текста остаются текстом и помечаются угрозой.
 *
 * Независимость источников: одинаковый нормализованный текст — перепечатка, один информационный поток, а
 * не два подтверждения. Связи пишутся в rita_research_source_link, число независимых источников считается
 * по связным группам (union-find), а не по числу строк.
 *
 * Локатор цитаты: точное место цитаты в нормализованном тексте (начало, конец, строка, абзац, окружение) —
 * без него цитата недоказуема. Слова, знаки, виды чтения и пределы — строки данных research.read.*; в PHP
 * только порядок чтения, связывания и поиска места.
 */
final class RitaSourceReader
{
    public function __construct(private RitaMemory $mem, private ?RitaSourceGateway $gateway = null)
    {
        $this->gateway ??= new RitaSourceGateway($mem);
    }

    /** Записанные страницы браузера, ключ — адрес: точный и приведённый. */
    private ?array $pageIndex = null;

    /**
     * Прочитать источники поиска: результаты (или адреса) → записанные страницы → доказательный пакет.
     * Цитаты из входа (если даны) получают место в тексте. Возвращает source-read/1.
     */
    public function read(array $in): array
    {
        $gapId = (string)($in['gap_id'] ?? '');
        $at = (string)($in['retrieved_at'] ?? self::now());
        $license = trim((string)($in['license_status'] ?? ''));
        $quotes = (array)($in['quotes'] ?? []);
        $limits = $this->order('research.read.limit');
        $maxPages = max(1, (int)($limits['max_pages'] ?? 24));

        $pages = [];
        $seen = [];
        foreach ($this->wanted($in) as $wanted) {
            if (!is_array($wanted)) continue;
            if (count($pages) >= $maxPages) break;
            $locator = trim((string)($wanted['locator'] ?? $wanted['url'] ?? ''));
            if ($locator === '') {
                $pages[] = ['locator' => '', 'available' => false, 'status' => 'unavailable',
                    'reason' => 'bad-locator', 'quarantine_status' => 'clean', 'threats' => []];
                continue;
            }
            $key = self::normUrl($locator);
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $pages[] = $this->readOne($wanted, $locator, $gapId, $at, $license, $quotes);
        }

        $documents = [];
        $threats = [];
        $quarantined = false;
        foreach ($pages as $i => $p) {
            if (isset($p['document'])) { $documents[] = $p['document']; unset($pages[$i]['document']); }
            foreach ((array)($p['threats'] ?? []) as $t) $threats[(string)$t] = true;
            if (($p['quarantine_status'] ?? 'clean') !== 'clean') $quarantined = true;
        }
        foreach ($documents as $d) if (($d['quarantine_status'] ?? 'clean') !== 'clean') $quarantined = true;

        $independence = $documents === []
            ? ['schema' => 'source-independence/1', 'total' => 0, 'independent_sources' => 0, 'links' => [], 'groups' => []]
            : $this->independence(['sources' => $documents]);

        return ['schema' => 'source-read/1', 'id' => self::id('rsrd'), 'gap_id' => $gapId, 'at' => $at,
            'pages' => array_values($pages), 'documents' => $documents, 'independence' => $independence,
            'found' => count(array_filter($pages, static fn(array $p): bool => !empty($p['available']))),
            'unavailable' => count(array_filter($pages, static fn(array $p): bool => empty($p['available']))),
            'quarantine_status' => $quarantined ? 'quarantined' : 'clean',
            'threats' => array_keys($threats),
            'budget' => ['pages' => count($pages), 'documents' => count($documents),
                'chars' => array_sum(array_map(static fn(array $d): int => (int)($d['chars'] ?? 0), $documents))]];
    }

    /** Что читать: результаты поиска, список адресов или одна страница. */
    private function wanted(array $in): array
    {
        $out = [];
        foreach ((array)($in['results'] ?? []) as $r) if (is_array($r)) $out[] = $r;
        if ($out === []) foreach ((array)($in['locators'] ?? []) as $l) if (is_string($l) || is_numeric($l)) $out[] = ['locator' => (string)$l];
        if (isset($in['page']) && is_array($in['page'])) $out[] = $in['page'];
        return $out;
    }

    /** Одна страница: записанная или живая; нормализация, карантин, место цитат. */
    private function readOne(array $wanted, string $locator, string $gapId, string $at, string $license, array $quotes): array
    {
        $sourceId = trim((string)($wanted['source_id'] ?? ''));
        if ($sourceId === '') $sourceId = 'src-' . substr(hash('sha1', self::normUrl($locator)), 0, 16);
        $kind = (string)($wanted['kind'] ?? '');
        $title = (string)($wanted['title'] ?? '');
        $page = $this->pageFor($locator);
        if ($page === null) $page = $this->livePage($locator);
        if ($page === null) {
            return ['locator' => $locator, 'final_url' => $locator, 'source_id' => $sourceId, 'title' => $title, 'kind' => $kind,
                'available' => false, 'status' => 'unavailable', 'reason' => 'page-unavailable',
                'quarantine_status' => 'clean', 'threats' => [], 'located' => []];
        }

        $body = (string)($page['body'] ?? '');
        $status = (string)($page['status_kind'] ?? 'fixture');
        $format = (string)($page['format'] ?? 'html');
        $norm = $this->gateway->normalize($body);
        $docIn = ['gap_id' => $gapId, 'locator' => $locator, 'source_id' => $sourceId, 'kind' => $kind,
            'title' => $title !== '' ? $title : (string)($page['title'] ?? ''), 'author' => (string)($page['author'] ?? ''),
            'format' => $format, 'content' => $body, 'origin_kind' => (string)($wanted['origin_kind'] ?? 'secondary'),
            'retrieved_at' => $at];
        if ($license !== '') $docIn['license_status'] = $license;
        $package = $this->gateway->document($docIn);
        $doc = (array)($package['documents'][0] ?? []);

        $located = [];
        foreach ($quotes as $q) {
            if (!is_array($q)) continue;
            $quoteSource = trim((string)($q['source_id'] ?? ''));
            if ($quoteSource !== '' && $quoteSource !== $sourceId) continue;
            $hit = $this->locate(['text' => $norm['text'], 'quote' => (string)($q['quote'] ?? ''), 'normalized' => true]);
            $hit['source_id'] = $sourceId;
            $located[] = $hit;
        }

        return ['locator' => $locator, 'final_url' => (string)($page['finalUrl'] ?? $locator), 'source_id' => $sourceId,
            'title' => (string)($page['title'] ?? $title), 'kind' => $kind, 'available' => true, 'status' => $status,
            'format' => $format, 'chars' => (int)$norm['chars'], 'content_hash' => hash('sha256', (string)$norm['text']),
            'threats' => $norm['threats'], 'text' => (string)$norm['text'],
            'quarantine_status' => (string)($doc['quarantine_status'] ?? ($norm['threats'] === [] ? 'clean' : 'quarantined')),
            'excerpt' => (string)($doc['excerpt'] ?? mb_substr((string)$norm['text'], 0, 500)),
            'located' => $located, 'document' => $doc];
    }

    /**
     * Место цитаты в тексте: начало, конец, строка, абзац, число вхождений, окружение. Поиск без учёта
     * регистра и различий пробелов; текст по умолчанию нормализуется, как в шлюзе. quote-locate/1.
     */
    public function locate(array $in): array
    {
        $quote = (string)($in['quote'] ?? '');
        $normalized = !empty($in['normalized']);
        $raw = (string)($in['text'] ?? $in['content'] ?? '');
        $text = $normalized ? $raw : (string)$this->gateway->normalize($raw)['text'];
        $out = ['schema' => 'quote-locate/1', 'quote' => $quote, 'found' => false, 'count' => 0,
            'start' => null, 'end' => null, 'line' => null, 'paragraph' => null, 'text_length' => mb_strlen($text)];
        $flatQuote = trim(self::flatten($quote)[0]);
        if ($flatQuote === '') { $out['reason'] = 'empty-quote'; return $out; }
        [$flatText, $map] = self::flatten($text);
        $hay = mb_strtolower($flatText, 'UTF-8');
        $needle = mb_strtolower($flatQuote, 'UTF-8');
        $positions = [];
        $from = 0;
        while (($pos = mb_strpos($hay, $needle, $from)) !== false) {
            $positions[] = $pos;
            $from = $pos + max(1, mb_strlen($needle));
            if (count($positions) >= 1000) break;
        }
        if ($positions === []) { $out['reason'] = 'not-found'; return $out; }
        $first = $positions[0];
        $start = (int)($map[$first] ?? 0);
        $end = (int)($map[$first + mb_strlen($needle) - 1] ?? $start) + 1;
        $out['found'] = true;
        $out['count'] = count($positions);
        $out['start'] = $start;
        $out['end'] = $end;
        $out['line'] = substr_count(mb_substr($text, 0, $start), "\n") + 1;
        $out['paragraph'] = substr_count(mb_substr($text, 0, $start), "\n\n") + 1;
        $out['before'] = mb_substr($text, max(0, $start - 40), min(40, $start));
        $out['after'] = mb_substr($text, $end, 40);
        return $out;
    }

    /**
     * Независимость источников: явные связи плюс выведенные перепечатки (одинаковый нормализованный текст).
     * Число независимых — по связным группам (union-find); связи пишутся в rita_research_source_link.
     */
    public function independence(array $in): array
    {
        $sources = [];
        foreach ((array)($in['sources'] ?? []) as $s) {
            if (!is_array($s)) continue;
            $id = trim((string)($s['source_id'] ?? $s['id'] ?? ''));
            if ($id === '') continue;
            $hash = (string)($s['content_hash'] ?? '');
            if ($hash === '' && isset($s['content'])) $hash = hash('sha256', (string)$this->gateway->normalize((string)$s['content'])['text']);
            $sources[$id] = ['source_id' => $id, 'content_hash' => $hash];
        }
        $ids = array_keys($sources);
        $links = [];
        $seen = [];
        foreach ((array)($in['source_dependencies'] ?? []) as $d) {
            if (!is_array($d)) continue;
            $a = (string)($d['source_a'] ?? ''); $b = (string)($d['source_b'] ?? ''); $k = (string)($d['kind'] ?? '');
            if ($a === '' || $b === '' || $k === '' || $a === $b) continue;
            [$x, $y] = self::pair($a, $b);
            $key = $x . "\n" . $y . "\n" . $k;
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $links[] = ['source_a' => $x, 'source_b' => $y, 'kind' => $k];
        }
        for ($i = 0; $i < count($ids); $i++) for ($j = $i + 1; $j < count($ids); $j++) {
            $ha = $sources[$ids[$i]]['content_hash'];
            if ($ha === '' || $ha !== $sources[$ids[$j]]['content_hash']) continue;
            [$x, $y] = self::pair($ids[$i], $ids[$j]);
            $key = $x . "\n" . $y . "\nreprint";
            if (isset($seen[$key])) continue;
            $seen[$key] = true;
            $links[] = ['source_a' => $x, 'source_b' => $y, 'kind' => 'reprint'];
        }
        $parent = array_combine($ids ?: [''], $ids ?: ['']) ?: [];
        $find = function (string $x) use (&$find, &$parent): string {
            while (($parent[$x] ?? $x) !== $x) { $parent[$x] = $parent[$parent[$x]] ?? $parent[$x]; $x = $parent[$x]; }
            return $x;
        };
        foreach ($links as $l) {
            $ra = $find($l['source_a']); $rb = $find($l['source_b']);
            if ($ra !== $rb) $parent[$rb] = $ra;
        }
        $groups = [];
        foreach ($ids as $id) $groups[$find($id)][] = $id;
        foreach ($links as $l)
            $this->mem->exec('REPLACE INTO rita_research_source_link (source_a, source_b, kind, why_ru, source) VALUES (?, ?, ?, NULL, ?)',
                [$l['source_a'], $l['source_b'], $l['kind'], 'research-reader']);

        return ['schema' => 'source-independence/1', 'total' => count($ids), 'independent_sources' => count($groups),
            'links' => $links, 'groups' => array_values($groups)];
    }

    /** Записанные страницы браузера: адрес — точный и приведённый. */
    private function pageIndex(): array
    {
        if ($this->pageIndex !== null) return $this->pageIndex;
        $out = [];
        foreach (glob(self::fixturesDir() . '/*.json') ?: [] as $f) {
            $doc = json_decode((string)file_get_contents($f), true);
            if (!is_array($doc) || !isset($doc['body'])) continue;
            foreach ([$doc['requestedUrl'] ?? null, $doc['finalUrl'] ?? null] as $url) {
                if (!is_string($url) || $url === '') continue;
                $out[$url] = $doc;
                $out[self::normUrl($url)] = $doc;
            }
        }
        return $this->pageIndex = $out;
    }

    /** Записанная страница по адресу или отсутствие. */
    private function pageFor(string $locator): ?array
    {
        $idx = $this->pageIndex();
        return $idx[$locator] ?? $idx[self::normUrl($locator)] ?? null;
    }

    /** Живая страница: только при RITA_NET=on; иначе чтение честно уступает место фикстуре. */
    private function livePage(string $locator): ?array
    {
        if (strtolower((string)getenv('RITA_NET')) !== 'on' || !preg_match('#^https?://#i', $locator)) return null;
        $limits = $this->order('research.read.limit');
        $timeout = max(1, (int)($limits['http_timeout_s'] ?? 8));
        $ua = (string)($limits['user_agent'] ?? 'MIR-Rita/1.0 (research)');
        $ctx = stream_context_create(['http' => ['method' => 'GET', 'timeout' => $timeout,
            'header' => "User-Agent: {$ua}\r\nAccept: text/html, application/json\r\n"]]);
        $raw = @file_get_contents($locator, false, $ctx);
        if (!is_string($raw)) return null;
        return ['requestedUrl' => $locator, 'finalUrl' => $locator, 'status_kind' => 'live', 'format' => 'html',
            'title' => '', 'body' => $raw];
    }

    /** Текст без лишних пробелов и карта «знак свёрнутого текста → знак исходного». */
    private static function flatten(string $s): array
    {
        $flat = '';
        $map = [];
        $prevWs = false;
        $len = mb_strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $ch = mb_substr($s, $i, 1);
            if (preg_match('/\s/u', $ch) === 1) {
                if (!$prevWs) { $flat .= ' '; $map[] = $i; $prevWs = true; }
            } else { $flat .= $ch; $map[] = $i; $prevWs = false; }
        }
        return [$flat, $map];
    }

    /** Пара адресов в устойчивом порядке. */
    private static function pair(string $a, string $b): array
    {
        return $a <= $b ? [$a, $b] : [$b, $a];
    }

    /** Приведённый адрес: схема и узел строчными, без метки и хвостовой черты. */
    private static function normUrl(string $url): string
    {
        $url = trim($url);
        $p = parse_url($url);
        if (!is_array($p) || !isset($p['host'])) return $url;
        $scheme = strtolower((string)($p['scheme'] ?? 'https'));
        $path = rtrim((string)($p['path'] ?? ''), '/');
        return $scheme . '://' . strtolower((string)$p['host']) . $path;
    }

    /** Строки-данные одного словаря: значение → подпись, в порядке n. */
    private function order(string $tbl): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]) as $r)
            $out[(string)$r['key_name']] = (string)$r['dir'];
        return $out;
    }

    private static function fixturesDir(): string
    {
        return dirname(__DIR__, 3) . '/exam/fixtures/research/pages';
    }

    private static function id(string $prefix): string
    {
        return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4));
    }

    private static function now(): string
    {
        return gmdate('Y-m-d\TH:i:s\Z');
    }
}
