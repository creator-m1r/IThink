<?php
declare(strict_types=1);

/**
 * Разум Риты на сервере (D-32, docs/ai-cad/autonomous/16-RITA.md, «Самообучение»): знания, которых нет в базе,
 * Рита получает сама — из построек людей и агентов, из ответов на свои вопросы — и сама оценивает их опытом всех
 * пользователей. Проверенное уходит в снимок базы знаний всем (RitaEngine::snapshot), отклонённое — нет.
 * То же правило оценки — в браузере и приложении (Rita/js/rita-mind.mjs, reflect).
 *
 *   learnProduct(uid, admin, in)  — изделие из постройки или ответа { product, kind, src, source? }: проверка схемы
 *                                   (команды языка, выражения без кода), то же изделие от другого человека —
 *                                   подтверждение; source — откуда знание (статья, найденная Ритой, D-34)
 *   answer(uid, in)               — ответ на вопрос «что это»: «как табурет, высота 420» → изделие-потомок
 *   ask(in)                       — вопрос Риты (пробел в знаниях); одинаковые копятся
 *   reflect()                     — оценка опыта: «верно» / «не то» по запросам с выученными изделиями → доверить всем
 *                                   или отклонить; запросы «не то» без исправления → вопросы; итог — в журнал разума
 *   reflectIfDue(seconds)         — то же не чаще раза в seconds (фоновый обработчик scripts/worker.php)
 *   trustedProducts()             — проверенные изделия для снимка: [{ product, kind }]
 *   summary()                     — состояние разума: изделия по статусам, открытые вопросы, журнал
 */
final class RitaMind
{
    private const STATUSES = ['new', 'trusted', 'rejected'];
    private const FAMILIES = ['legs', 'carcass', 'bench', 'box', 'frame', 'round', 'form', 'machine', 'bed', 'fastener', 'learned'];

    public function __construct(private PDO $pdo) {}

    private static function id(string $prefix): string { return $prefix . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(4)); }
    private static function key(string $s): string { return trim(preg_replace('/\s+/u', ' ', str_replace(['ё', '_'], ['е', ' '], mb_strtolower($s)))); }
    private static function bad(string $msg): never { throw new MirProblem(422, 'VALIDATION_ERROR', $msg); }

    private function log(string $action, ?string $subject, mixed $detail = null): void
    {
        $this->pdo->prepare('INSERT INTO rita_mind_log (id, at, action, subject, detail) VALUES (:id, :at, :a, :s, :d)')
            ->execute(['id' => self::id('mind'), 'at' => gmdate('c'), 'a' => $action, 's' => $subject !== null ? mb_substr($subject, 0, 160) : null,
                'd' => $detail === null ? null : (is_string($detail) ? $detail : json_encode($detail, JSON_UNESCAPED_UNICODE))]);
    }

    private function one(string $sql, array $args = []): ?array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        return $r === false ? null : $r;
    }

    private function all(string $sql, array $args = []): array
    {
        $s = $this->pdo->prepare($sql);
        $s->execute($args);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Источник знания { name, title, url, quote } (D-34): только http(s), короткие поля; иначе null. */
    private static function source(mixed $s): ?array
    {
        if (!is_array($s) || !preg_match('#^https?://\S+$#u', (string)($s['url'] ?? ''))) return null;
        return ['name' => mb_substr((string)($s['name'] ?? 'источник'), 0, 80), 'title' => mb_substr((string)($s['title'] ?? ''), 0, 300),
            'url' => mb_substr((string)$s['url'], 0, 1000), 'quote' => mb_substr((string)($s['quote'] ?? ''), 0, 600)];
    }

    private function saveSource(string $kind, string $name, ?array $src, ?string $uid): void
    {
        if ($src === null) return;
        $this->pdo->prepare('DELETE FROM rita_knowledge_source WHERE kind = :k AND name = :n')->execute(['k' => $kind, 'n' => $name]);
        $this->pdo->prepare('INSERT INTO rita_knowledge_source (kind, name, source_name, title, url, quote, author, at) VALUES (:k, :n, :sn, :t, :u, :q, :a, :at)')
            ->execute(['k' => $kind, 'n' => $name, 'sn' => $src['name'], 't' => $src['title'], 'u' => $src['url'], 'q' => $src['quote'], 'a' => $uid, 'at' => gmdate('c')]);
    }

    /** Источники знаний вида kind: имя → { name, title, url, quote, at }. */
    private function sourcesOf(string $kind): array
    {
        $out = [];
        foreach ($this->all('SELECT * FROM rita_knowledge_source WHERE kind = :k', ['k' => $kind]) as $r) {
            $out[$r['name']] = ['name' => $r['source_name'], 'title' => $r['title'], 'url' => $r['url'], 'quote' => $r['quote'], 'at' => $r['at']];
        }
        return $out;
    }

    /** Команды языка RCL (rita_command) — схема изделия пишется только ими. */
    private function commands(): array
    {
        static $cache = null;
        return $cache ??= array_column($this->all('SELECT name FROM rita_command'), 'name');
    }

    /** Изделие есть в базе знаний или среди выученных (родитель потомка). */
    private function productExists(string $name): bool
    {
        return $this->one('SELECT name FROM rita_product WHERE name = :n', ['n' => $name]) !== null
            || $this->one("SELECT name FROM rita_product_learn WHERE name = :n AND status <> 'rejected'", ['n' => $name]) !== null;
    }

    /**
     * Проверка изделия: имя и слова — буквы; размеры — латинские имена параметров; значения по умолчанию — «k=выражение»
     * (числа, параметры, + − × ÷, скобки, функции); схема — строки команд RCL с {выражениями}, «?{условие}», «@k=a..b»,
     * «...» — схема родителя. Код и разметка не проходят. → нормализованная строка.
     */
    public function validateProduct(array $p, array $k = []): array
    {
        $name = self::key((string)($p['name'] ?? ''));
        if (!preg_match('/^[а-яa-z][а-яa-z0-9 -]{1,38}$/u', $name)) self::bad('name: слово или два, до 40 букв');
        $words = array_values(array_unique(array_filter(array_map(fn($w) => self::key($w), explode(',', (string)($p['words'] ?? $name))))));
        if (!$words || count($words) > 40) self::bad('words: формы слова через запятую, до 40');
        foreach ($words as $w) if (!preg_match('/^[а-яa-z0-9 -]{2,60}$/u', $w)) self::bad("words: «{$w}» — только буквы");
        $dims = (string)($p['dims'] ?? 'L,W,H');
        if (!preg_match('/^[A-Za-z]{1,3}(,[A-Za-z]{1,3}){0,3}$/', $dims)) self::bad('dims: L,W,H');
        $defaults = trim((string)($p['defaults'] ?? ''));
        if (mb_strlen($defaults) > 2000) self::bad('defaults: длиннее 2000');
        foreach (array_filter(array_map('trim', explode(';', $defaults))) as $kv) {
            if (!preg_match('/^[A-Za-z_]\w{0,11}=[0-9A-Za-z_+\-*\/(). ,]{1,200}$/', $kv)) self::bad("defaults: «{$kv}» — нужно k=выражение");
        }
        $template = trim(str_replace("\r", '', (string)($p['template'] ?? '')));
        $base = isset($k['base']) && $k['base'] !== '' && $k['base'] !== null ? self::key((string)$k['base']) : null;
        if ($template === '' && $base === null) self::bad('template: схема изделия (команды RCL) или base — родитель');
        $lines = $template === '' ? [] : explode("\n", $template);
        if (count($lines) > 80 || mb_strlen($template) > 8000) self::bad('template: до 80 строк и 8000 знаков');
        $cmds = $this->commands();
        foreach ($lines as $line) {
            $l = trim($line);
            if ($l === '' || $l === '...') continue;
            $l = preg_replace('/^\?\{[^}]{1,200}\}\s+/u', '', $l);
            $head = strtok($l, ' ');
            if (!in_array($head, $cmds, true)) self::bad("template: «{$head}» — не команда языка RCL");
            // Параметры «имя=значение» или флаги; значения — буквы, числа, {выражения}; кавычки, < > $ \ и ` — нет.
            foreach (array_slice(preg_split('/\s+/u', $l), 1) as $tok) {
                if (!preg_match('/^(@k=[^\s<>"\'`$\\\\]+|[a-z][a-z0-9]*(=[^\s<>"\'`$\\\\]+)?)$/u', $tok)) self::bad("template: «" . mb_substr($tok, 0, 40) . "» в строке «" . mb_substr($l, 0, 60) . "» — не параметр RCL");
            }
        }
        if ($base !== null && !$this->productExists($base)) self::bad("base: изделия «{$base}» нет в базе");
        if ($base === null && in_array('...', array_map('trim', $lines), true)) self::bad('template: «...» без родителя');
        $family = isset($k['family']) && in_array($k['family'], self::FAMILIES, true) ? $k['family'] : null;
        return ['name' => $name, 'title_ru' => mb_substr(trim((string)($p['title_ru'] ?? '')) ?: mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1), 0, 80),
            'words' => implode(',', $words), 'dims' => $dims, 'defaults' => $defaults, 'template' => $template === '' ? '...' : $template,
            'help_ru' => mb_substr(trim((string)($p['help_ru'] ?? '')), 0, 400) ?: null, 'base' => $base, 'family' => $family,
            'purpose' => isset($k['purpose']) && $k['purpose'] ? mb_substr(self::key((string)$k['purpose']), 0, 400) : null];
    }

    /**
     * Выучить изделие { product, kind, src, trust }. Новое — status new. То же изделие с той же схемой от другого
     * человека — подтверждение (confirms + 1); другая схема — заменяет только автор или администратор.
     * → { ok, name, status, confirms, action }
     */
    public function learnProduct(?string $uid, bool $admin, array $in): array
    {
        if ($uid === null) throw new MirProblem(401, 'UNAUTHORIZED', 'Учить Риту изделиям могут вошедшие.');
        $row = $this->validateProduct(is_array($in['product'] ?? null) ? $in['product'] : [], is_array($in['kind'] ?? null) ? $in['kind'] : []);
        $src = in_array($in['src'] ?? 'user', ['user', 'agent', 'answer', 'model', 'web'], true) ? $in['src'] : 'user';
        $source = self::source($in['source'] ?? null);
        if ($this->one('SELECT name FROM rita_product WHERE name = :n', ['n' => $row['name']])) self::bad("«{$row['name']}» уже есть в базе знаний — поправьте его там (Rita/kb/*.sql)");
        $have = $this->one('SELECT * FROM rita_product_learn WHERE name = :n', ['n' => $row['name']]);
        $status = $admin && !empty($in['trust']) ? 'trusted' : 'new';
        if ($have === null) {
            $this->pdo->prepare('INSERT INTO rita_product_learn (name, title_ru, words, dims, defaults, template, help_ru, base, family, purpose, src, author, at, status)
                VALUES (:name, :title_ru, :words, :dims, :defaults, :template, :help_ru, :base, :family, :purpose, :src, :author, :at, :status)')
                ->execute([...$row, 'src' => $src, 'author' => $uid, 'at' => gmdate('c'), 'status' => $status]);
            $this->saveSource('product', $row['name'], $source, $uid);
            $this->log('learn', $row['name'], ['src' => $src, 'base' => $row['base'], 'by' => $uid, 'source' => $source['url'] ?? null]);
            return ['ok' => true, 'name' => $row['name'], 'status' => $status, 'confirms' => 1, 'action' => 'learned'];
        }
        $same = $have['template'] === $row['template'] && $have['defaults'] === $row['defaults'] && ($have['base'] ?? null) === $row['base'];
        if ($same || ($have['author'] !== $uid && !$admin)) {
            // Другой человек учит то же изделие — подтверждение; другую схему чужого изделия не принимаем.
            if (!$same) return ['ok' => false, 'name' => $row['name'], 'status' => $have['status'], 'confirms' => (int)$have['confirms'], 'action' => 'conflict',
                'error' => 'У этого изделия уже есть другая схема — её оценивает опыт; заменить может автор или администратор.'];
            if ($have['author'] !== $uid) {
                $this->pdo->prepare('UPDATE rita_product_learn SET confirms = confirms + 1 WHERE name = :n')->execute(['n' => $row['name']]);
                $this->log('confirm', $row['name'], ['by' => $uid]);
            }
            $n = (int)$have['confirms'] + ($have['author'] !== $uid ? 1 : 0);
            return ['ok' => true, 'name' => $row['name'], 'status' => $have['status'], 'confirms' => $n, 'action' => 'confirmed'];
        }
        $this->pdo->prepare('UPDATE rita_product_learn SET title_ru = :title_ru, words = :words, dims = :dims, defaults = :defaults, template = :template, help_ru = :help_ru,
            base = :base, family = :family, purpose = :purpose, src = :src, at = :at, good = 0, bad = 0, status = :status WHERE name = :name')
            ->execute([...$row, 'src' => $src, 'at' => gmdate('c'), 'status' => $status]);
        $this->saveSource('product', $row['name'], $source, $uid);
        $this->log('learn', $row['name'], ['src' => $src, 'replaced' => true, 'by' => $uid, 'source' => $source['url'] ?? null]);
        return ['ok' => true, 'name' => $row['name'], 'status' => $status, 'confirms' => (int)$have['confirms'], 'action' => 'replaced'];
    }

    public function listProducts(?string $status = null, int $limit = 200): array
    {
        $limit = max(1, min(1000, $limit));
        $rows = $status !== null && in_array($status, self::STATUSES, true)
            ? $this->all("SELECT * FROM rita_product_learn WHERE status = :s ORDER BY at DESC LIMIT {$limit}", ['s' => $status])
            : $this->all("SELECT * FROM rita_product_learn ORDER BY at DESC LIMIT {$limit}");
        $sources = $this->sourcesOf('product');
        return ['products' => array_map(fn($r) => [...$r, 'good' => (int)$r['good'], 'bad' => (int)$r['bad'], 'confirms' => (int)$r['confirms'], 'source' => $sources[$r['name']] ?? null], $rows)];
    }

    public function markProduct(string $name, string $status): array
    {
        if (!in_array($status, self::STATUSES, true)) self::bad('status: new | trusted | rejected');
        $n = self::key($name);
        $s = $this->pdo->prepare('UPDATE rita_product_learn SET status = :s WHERE name = :n');
        $s->execute(['s' => $status, 'n' => $n]);
        if (!$s->rowCount() && !$this->one('SELECT name FROM rita_product_learn WHERE name = :n', ['n' => $n])) throw new MirProblem(404, 'NOT_FOUND', 'Такого выученного изделия нет.');
        $this->log($status === 'trusted' ? 'trust' : ($status === 'rejected' ? 'reject' : 'reset'), $n, ['by' => 'admin']);
        return ['ok' => true, 'name' => $n, 'status' => $status];
    }

    /** Проверенные изделия для снимка базы: [{ product, kind }] — ядро JavaScript добавляет их к своим. */
    public function trustedProducts(): array
    {
        $sources = $this->sourcesOf('product');
        return array_map(fn($r) => [
            'product' => ['name' => $r['name'], 'title_ru' => $r['title_ru'], 'words' => $r['words'], 'dims' => $r['dims'], 'defaults' => $r['defaults'], 'template' => $r['template'], 'help_ru' => $r['help_ru']],
            'kind' => ['base' => $r['base'], 'family' => $r['family'], 'purpose' => $r['purpose']],
            ...(isset($sources[$r['name']]) ? ['source' => $sources[$r['name']]] : []),
        ], $this->all("SELECT * FROM rita_product_learn WHERE status = 'trusted' ORDER BY name"));
    }

    /** Вопрос Риты { kind, subject, ask, options, request }: одинаковый (kind:subject) копится — n + 1. */
    public function ask(array $in): array
    {
        $kind = (string)($in['kind'] ?? '');
        if (!in_array($kind, ['unknown_product', 'unknown_word', 'failed', 'size'], true)) self::bad('kind: unknown_product | unknown_word | failed | size');
        $subject = mb_substr(self::key((string)($in['subject'] ?? '')), 0, 160);
        $askRu = mb_substr(trim((string)($in['ask'] ?? '')), 0, 600);
        if ($subject === '' || $askRu === '') self::bad('нужны subject и ask');
        $id = mb_substr("{$kind}:{$subject}", 0, 80);
        $options = is_array($in['options'] ?? null) ? json_encode(array_slice(array_map(fn($o) => mb_substr((string)$o, 0, 80), $in['options']), 0, 8), JSON_UNESCAPED_UNICODE) : null;
        $request = isset($in['request']) ? mb_substr((string)$in['request'], 0, 1000) : null;
        if ($this->one('SELECT id FROM rita_question WHERE id = :id', ['id' => $id])) {
            $this->pdo->prepare("UPDATE rita_question SET n = n + 1, request = COALESCE(:r, request), at = :at WHERE id = :id")->execute(['r' => $request, 'at' => gmdate('c'), 'id' => $id]);
        } else {
            $this->pdo->prepare('INSERT INTO rita_question (id, at, kind, subject, ask_ru, options, request) VALUES (:id, :at, :k, :s, :a, :o, :r)')
                ->execute(['id' => $id, 'at' => gmdate('c'), 'k' => $kind, 's' => $subject, 'a' => $askRu, 'o' => $options, 'r' => $request]);
            $this->log('ask', $subject, ['kind' => $kind]);
        }
        $q = $this->one('SELECT n, status FROM rita_question WHERE id = :id', ['id' => $id]);
        return ['ok' => true, 'id' => $id, 'n' => (int)$q['n'], 'status' => $q['status']];
    }

    /** Вопросы Риты (пробелы в знаниях): чаще задаваемые — первыми. Без личных данных — видны всем. */
    public function questions(string $status = 'open', int $limit = 50): array
    {
        $limit = max(1, min(200, $limit));
        $status = in_array($status, ['open', 'answered', 'closed'], true) ? $status : 'open';
        $rows = $this->all("SELECT id, at, kind, subject, ask_ru, options, n, answer, status FROM rita_question WHERE status = :s ORDER BY n DESC, at DESC LIMIT {$limit}", ['s' => $status]);
        return ['questions' => array_map(fn($r) => [...$r, 'n' => (int)$r['n'], 'options' => $r['options'] ? json_decode($r['options'], true) : []], $rows)];
    }

    /**
     * Ответ «что это» → изделие-потомок: в ответе — изделие базы (по его словам: «как табурет», «похоже на тумбу»), размеры
     * «A×B×C» и «высота N» → свои значения. Как answerToProduct в rita-mind.mjs. → строки { product, kind } или null.
     */
    public function productFromAnswer(string $subject, string $answer): ?array
    {
        $a = ' ' . trim(preg_replace('/[^a-zа-я0-9×x.\- ]+/u', ' ', self::key($answer))) . ' ';
        $a = preg_replace('/\s+/u', ' ', $a);
        $best = null; $at = PHP_INT_MAX;
        $rows = [...$this->all('SELECT name, title_ru, words, dims FROM rita_product'), ...$this->all("SELECT name, title_ru, words, dims FROM rita_product_learn WHERE status <> 'rejected'")];
        foreach ($rows as $p) {
            foreach ([$p['name'], ...explode(',', (string)$p['words'])] as $f) {
                $f = self::key($f);
                if ($f === '') continue;
                $i = mb_strpos($a, " {$f} ");
                if ($i !== false && ($i < $at || ($i === $at && mb_strlen($f) > ($best['len'] ?? 0)))) { $best = ['p' => $p, 'len' => mb_strlen($f)]; $at = $i; }
            }
        }
        if ($best === null) return null;
        $p = $best['p'];
        $dims = explode(',', (string)$p['dims']);
        $defaults = [];
        if (preg_match('/(\d+(?:\.\d+)?)\s*[×x*]\s*(\d+(?:\.\d+)?)(?:\s*[×x*]\s*(\d+(?:\.\d+)?))?/u', $a, $m)) {
            foreach (array_slice($m, 1) as $i => $v) if ($v !== '' && isset($dims[$i])) $defaults[$dims[$i]] = $v + 0;
        }
        foreach (['L' => 'длин', 'W' => '(?:ширин|глубин)', 'H' => 'высот', 'D' => 'диаметр'] as $k => $re) {
            if (isset($defaults[$k]) || !in_array($k, $dims, true)) continue;
            if (preg_match("/{$re}\\S*\\s+(\\d+(?:\\.\\d+)?)/u", $a, $m)) $defaults[$k] = $m[1] + 0;
        }
        $name = self::key($subject);
        $kind = $this->one('SELECT family FROM rita_product_kind WHERE name = :n', ['n' => $p['name']]) ?? $this->one('SELECT family FROM rita_product_learn WHERE name = :n', ['n' => $p['name']]);
        return [
            'product' => ['name' => $name, 'title_ru' => mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1), 'words' => implode(',', self::wordForms($name)), 'dims' => $p['dims'],
                'defaults' => implode(';', array_map(fn($k, $v) => "{$k}={$v}", array_keys($defaults), $defaults)), 'template' => '...',
                'help_ru' => 'Как ' . mb_strtolower($p['title_ru']) . ' (выучено из ответа: «' . mb_substr(trim($answer), 0, 80) . '»)'],
            'kind' => ['base' => $p['name'], 'family' => $kind['family'] ?? null, 'purpose' => null],
        ];
    }

    /** Падежные формы для узнавания изделия по слову (как wordForms в rita-mind.mjs). */
    public static function wordForms(string $word): array
    {
        $parts = explode(' ', self::key($word));
        $head = array_shift($parts);
        $tail = $parts ? ' ' . implode(' ', $parts) : '';
        $s = mb_substr($head, 0, -1);
        $last = mb_substr($head, -1);
        $yi = fn(string $stem) => preg_match('/[гкхжшчщ]$/u', $stem) ? 'и' : 'ы';
        if ($last === 'а') $forms = [$head, "{$s}у", $s . $yi($s), "{$s}ой", "{$s}е"];
        elseif ($last === 'я') $forms = [$head, "{$s}ю", "{$s}и", "{$s}ей", "{$s}е"];
        elseif ($last === 'ь') $forms = [$head, "{$s}я", "{$s}ю", "{$s}ем", "{$s}и"];
        elseif ($last === 'й') $forms = [$head, "{$s}я", "{$s}ю", "{$s}ем", "{$s}и"];
        elseif (in_array($last, ['о', 'е', 'ё'], true)) $forms = [$head];
        else $forms = [$head, "{$head}а", "{$head}у", "{$head}ом", $head . $yi($head), "{$head}е"];
        return array_values(array_unique(array_map(fn($f) => $f . $tail, $forms)));
    }

    /** Ответ на вопрос { id, answer, product? }. «Что это» — изделие-потомок из ответа (или присланное ядром JavaScript). */
    public function answer(?string $uid, bool $admin, array $in): array
    {
        if ($uid === null) throw new MirProblem(401, 'UNAUTHORIZED', 'Отвечать Рите могут вошедшие.');
        $id = (string)($in['id'] ?? '');
        $q = $this->one('SELECT * FROM rita_question WHERE id = :id', ['id' => $id]);
        if ($q === null) throw new MirProblem(404, 'NOT_FOUND', 'Такого вопроса нет.');
        $text = mb_substr(trim((string)($in['answer'] ?? '')), 0, 2000);
        if ($text === '') self::bad('answer: нужен ответ');
        $learned = null;
        if ($q['kind'] === 'unknown_product') {
            $rows = is_array($in['product'] ?? null) ? $in : $this->productFromAnswer($q['subject'], $text);
            // Ответ из найденного Ритой (статья, D-34) — с источником; без него — ответ человека.
            $source = self::source($in['source'] ?? null);
            if ($rows !== null) $learned = $this->learnProduct($uid, $admin, [...$rows, 'src' => $source ? 'web' : 'answer', 'source' => $source]);
        }
        $this->pdo->prepare("UPDATE rita_question SET answer = :a, answered_by = :u, answered_at = :at, status = 'answered' WHERE id = :id")
            ->execute(['a' => $text, 'u' => $uid, 'at' => gmdate('c'), 'id' => $id]);
        $this->log('answer', $q['subject'], ['kind' => $q['kind'], 'learned' => $learned['name'] ?? null]);
        return ['ok' => true, 'id' => $id, 'learned' => $learned];
    }

    /**
     * Оценка опыта. Оценки сайта (rita_feedback, kind = rating): запрос, где названо выученное изделие (слово целиком),
     * — «верно» (score > 0) или «не то» (score < 0) этому изделию; счёт — заново по последней оценке каждого человека.
     * Вердикт — как reflect в rita-mind.mjs: trusted — «верно» от 2 и вдвое больше «не то» (или 3 подтверждения без
     * «не то»); rejected — «не то» от 3 и больше «верно»; иначе статус не меняется (решение администратора — в силе,
     * пока опыт не скажет обратное). Запросы «не то» без исправления — вопросы «failed». → отчёт.
     */
    public function reflect(): array
    {
        $ratings = $this->all("SELECT id, user_id, request, score, correction FROM rita_feedback WHERE kind = 'rating' AND request IS NOT NULL ORDER BY at DESC, id DESC");
        $products = $this->all('SELECT name, words, good, bad, confirms, status FROM rita_product_learn');
        $report = ['ratings' => count($ratings), 'trusted' => [], 'rejected' => [], 'questions' => 0, 'examples' => 0];
        $this->pdo->beginTransaction();
        try {
            foreach ($products as $p) {
                $forms = array_filter(array_map(fn($w) => self::key($w), explode(',', (string)$p['words'])));
                $votes = [];
                foreach ($ratings as $r) {
                    $req = ' ' . preg_replace('/[^a-zа-я0-9 ]+/u', ' ', self::key((string)$r['request'])) . ' ';
                    $hit = false;
                    foreach ($forms as $f) if (mb_strpos($req, " {$f} ") !== false) { $hit = true; break; }
                    if (!$hit) continue;
                    // Учитываем последнее мнение одного человека один раз: многократные клики не могут доверить
                    // знание всем или отклонить его в одиночку. У анонимной старой записи свой id оценки.
                    $voter = $r['user_id'] !== null && $r['user_id'] !== '' ? 'user:' . $r['user_id'] : 'rating:' . $r['id'];
                    $votes[$voter] ??= (int)$r['score'];
                }
                $good = count(array_filter($votes, fn($v) => $v > 0));
                $bad = count(array_filter($votes, fn($v) => $v < 0));
                $confirms = (int)$p['confirms'];
                $verdict = ($good >= 2 && $good >= 2 * $bad) || ($confirms >= 3 && $bad === 0) ? 'trusted' : (($bad >= 3 && $bad > $good) ? 'rejected' : null);
                $status = $verdict ?? $p['status'];
                if ($status !== $p['status']) {
                    $report[$status][] = $p['name'];
                    $this->log($status === 'trusted' ? 'trust' : 'reject', $p['name'], ['good' => $good, 'bad' => $bad, 'confirms' => $confirms, 'by' => 'опыт']);
                }
                $this->pdo->prepare('UPDATE rita_product_learn SET good = :g, bad = :b, status = :s WHERE name = :n')->execute(['g' => $good, 'b' => $bad, 's' => $status, 'n' => $p['name']]);
            }
            $this->pdo->commit();
        } catch (Throwable $e) { $this->pdo->rollBack(); throw $e; }
        foreach ($ratings as $r) {
            if ((int)$r['score'] < 0 && ($r['correction'] ?? null) === null) {
                $this->pdo->beginTransaction();
                try {
                    if ($this->one('SELECT feedback_id FROM rita_feedback_reflection WHERE feedback_id = :id', ['id' => $r['id']])) {
                        $this->pdo->commit();
                        continue;
                    }
                    $subject = mb_substr(self::key((string)$r['request']), 0, 120);
                    $this->ask(['kind' => 'failed', 'subject' => $subject, 'ask' => "Запрос «{$subject}» построен не так. Как правильно — из каких деталей или какими командами?", 'request' => $r['request']]);
                    $this->pdo->prepare('INSERT INTO rita_feedback_reflection (feedback_id, processed_at, action) VALUES (:id, :at, :action)')
                        ->execute(['id' => $r['id'], 'at' => gmdate('c'), 'action' => 'question']);
                    $this->pdo->commit();
                    $report['questions']++;
                } catch (Throwable $e) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $e; }
            } elseif (($r['correction'] ?? null) !== null) $report['examples']++;
        }
        $this->pdo->prepare('REPLACE INTO rita_meta (k, v) VALUES (:k, :v)')->execute(['k' => 'mind_at', 'v' => gmdate('c')]);
        $this->log('reflect', null, $report);
        return $report;
    }

    /** reflect не чаще раза в $seconds (фоновый обработчик). → отчёт или null. */
    public function reflectIfDue(int $seconds = 3600): ?array
    {
        $at = $this->one("SELECT v FROM rita_meta WHERE k = 'mind_at'")['v'] ?? null;
        if ($at !== null && strtotime($at) > time() - $seconds) return null;
        return $this->reflect();
    }

    /** Состояние разума: выученные изделия по статусам, частые вопросы, журнал решений. */
    public function summary(int $limit = 50): array
    {
        $limit = max(1, min(500, $limit));
        $counts = [];
        foreach ($this->all('SELECT status, COUNT(*) AS n FROM rita_product_learn GROUP BY status') as $r) $counts[$r['status']] = (int)$r['n'];
        return ['products' => $counts, 'questions' => $this->questions('open', 20)['questions'],
            'log' => array_map(fn($r) => [...$r, 'detail' => $r['detail'] && str_starts_with($r['detail'], '{') ? json_decode($r['detail'], true) : $r['detail']],
                $this->all("SELECT at, action, subject, detail FROM rita_mind_log ORDER BY at DESC, id DESC LIMIT {$limit}")),
            'reflected_at' => $this->one("SELECT v FROM rita_meta WHERE k = 'mind_at'")['v'] ?? null];
    }
}
