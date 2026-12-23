<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCode.php';

/**
 * Студия Риты для ручного режима МИР Код (Rita/docs/48-COMPETENCES.md, раздел 16): человек выбирает архитектуру, язык и
 * параметры из того, что навык умеет, и кладёт блоки-сущности в сцену по одному; каждый блок виден тремя видами — функции
 * (сигнатуры), язык сущностей, код языка; сборка — те же план, запись и проверка, что у понимания словами.
 *
 * Архитектуры студии: library (блоки — алгоритмы и структуры), records (блоки — слои и действия учёта записей),
 * game3d и model3d (блоки — модули 3D, параметры руководителя).
 */
final class RitaCodeStudio
{
    /** Блоки учёта записей: слои (обязательные и нет) и действия службы. */
    private const RECORD_BLOCKS = [
        ['id' => 'model', 'kind' => 'layer', 'title' => 'Модель записи', 'required' => true, 'entity' => 'c:layer.model'],
        ['id' => 'repository', 'kind' => 'layer', 'title' => 'Хранилище (JSON или SQLite)', 'required' => true, 'entity' => 'c:layer.repository'],
        ['id' => 'service', 'kind' => 'layer', 'title' => 'Служба: действия над записями', 'required' => true, 'entity' => 'c:layer.service'],
        ['id' => 'cli', 'kind' => 'layer', 'title' => 'Командный интерфейс', 'required' => false, 'entity' => 'c:layer.cli'],
        ['id' => 'sql', 'kind' => 'layer', 'title' => 'SQL: схема MySQL и SQLite, запросы, тест', 'required' => false, 'entity' => 'c:lang.sql'],
        ['id' => 'op:find', 'kind' => 'action', 'title' => 'Поиск по тексту', 'required' => false, 'entity' => 'c:search'],
        ['id' => 'op:update', 'kind' => 'action', 'title' => 'Изменение поля', 'required' => false, 'entity' => 'c:assignment'],
        ['id' => 'op:flag', 'kind' => 'action', 'title' => 'Отметка да/нет', 'required' => false, 'entity' => 'c:bool'],
        ['id' => 'op:sort', 'kind' => 'action', 'title' => 'Упорядочение по полю (вставками)', 'required' => false, 'entity' => 'c:sort'],
    ];

    public function __construct(private RitaCode $code) {}

    /** Что можно выбрать: языки, архитектуры с параметрами и блоками, опыт навыка по блокам и языкам. */
    public function catalog(): array
    {
        $mem = $this->code->mem;
        // Порядок языков: сначала самые простые для чтения, строгие — после.
        $order = ['python' => 1, 'javascript' => 2, 'php' => 3, 'cpp' => 4, 'swift' => 5, 'c' => 6, 'ritami' => 7];
        $langs = $mem->rows('SELECT id, title, ext, note_ru FROM rc_code_lang');
        usort($langs, fn($a, $b) => ($order[$a['id']] ?? 9) <=> ($order[$b['id']] ?? 9));
        $skills = [];
        foreach ($mem->rows('SELECT item, lang, status, ok, fail FROM rc_code_skill') as $s) $skills[$s['item']][$s['lang']] = $s['status'];
        $mods = [];
        foreach ($mem->rows('SELECT * FROM rc_code_module') as $m) $mods[$m['kind']] = $m['title_ru'];
        $algos = [];
        foreach ($mem->rows('SELECT id, kind, entity, title_ru, complexity, needs, about_ru, status FROM rc_code_algo ORDER BY kind, title_ru') as $a) {
            $k = $a['status'] === 'legacy' ? 'legacy' : $a['kind'];
            $algos[] = ['id' => $a['id'], 'group' => $mods[$k] ?? $k, 'title' => $a['title_ru'], 'entity' => $a['entity'], 'complexity' => $a['complexity'],
                'needs' => array_values(array_filter(preg_split('/[\s,]+/', trim($a['needs'])) ?: [])), 'about' => $a['about_ru'], 'skill' => $skills[$a['id']] ?? new stdClass()];
        }
        $graphicsParts = fn(string $arch) => array_map(fn($p) => ['id' => $p['role'] . '@' . $p['arch'], 'kind' => $p['entity'] === 'c:test' ? 'test' : 'module',
            'title' => $p['about_ru'], 'file' => $p['file'], 'entity' => $p['entity'], 'required' => true],
            array_merge($mem->rows("SELECT arch, role, file, entity, about_ru FROM rc_code_part WHERE arch = 'graphics' ORDER BY n"), $mem->rows('SELECT arch, role, file, entity, about_ru FROM rc_code_part WHERE arch = ? ORDER BY n', [$arch])));
        $archs = [
            ['id' => 'library', 'title' => 'Библиотека алгоритмов и структур', 'about' => 'Блоки — алгоритмы и структуры данных; модули по семействам, у каждого — тесты.',
                'langs' => array_column($langs, 'id'), 'params' => [], 'blocks' => $algos],
            ['id' => 'records', 'title' => 'Учёт записей', 'about' => (string)$mem->value("SELECT about_ru FROM rc_code_arch WHERE id = 'records'"),
                'langs' => ['python', 'javascript', 'php'], 'params' => [
                    ['name' => 'entity', 'type' => 'str', 'def' => 'book', 'about_ru' => 'Предмет учёта латиницей: book, task, contact…'],
                    ['name' => 'label', 'type' => 'str', 'def' => 'книга', 'about_ru' => 'Как его зовут по-русски.'],
                    ['name' => 'fields', 'type' => 'fields', 'def' => '[{"name":"title","type":"str","label":"название"},{"name":"year","type":"int","label":"год"}]', 'about_ru' => 'Поля записи: имя, тип (str, int, float, bool), подпись.'],
                    ['name' => 'store', 'type' => 'enum', 'def' => 'json|sql', 'about_ru' => 'Где хранить: файл JSON или база SQLite.'],
                ], 'blocks' => self::RECORD_BLOCKS],
        ];
        foreach (['game3d', 'model3d'] as $a) {
            $r = $mem->row('SELECT * FROM rc_code_arch WHERE id = ?', [$a]);
            $archs[] = ['id' => $a, 'title' => $r['title_ru'], 'about' => $r['about_ru'], 'langs' => ['javascript'],
                'params' => $mem->rows('SELECT name, type, min, max, def, about_ru FROM rc_code_arch_param WHERE arch = ? ORDER BY name', [$a]), 'blocks' => $graphicsParts($a)];
        }
        return ['langs' => $langs, 'archs' => $archs, 'jailed' => RitaCodeCheck::jailed(), 'competence' => RitaCode::ID];
    }

    /**
     * Один блок тремя видами: функции (сигнатуры и поля), язык сущностей, код языка. Для блоков учёта и 3D — из плана с
     * подставленными параметрами. → { id, title, entity, functions, rita, code, errors }
     */
    public function block(string $arch, string $lang, string $id, array $params = []): array
    {
        if ($arch === 'library') {
            $row = $this->code->mem->row('SELECT * FROM rc_code_algo WHERE id = ?', [$id]) ?? throw new InvalidArgumentException("Нет блока {$id}");
            $src = $row['body'];
            $e = new RitaCodeEmit($this->code->mem, $lang);
            foreach (RitaCodeProject::library($this->code->mem, [$id]) as $m) if (!in_array($id, $m['items'], true)) $e->know(RitaCodeLang::parse($m['src']));
            $text = $this->emitSafe($e, $src);
            return ['id' => $id, 'title' => $row['title_ru'], 'entity' => $row['entity'], 'functions' => self::functions($src), 'rita' => $src, 'tests' => $row['tests'],
                'code' => $text, 'errors' => $e->errors()];
        }
        $plan = $this->plan($arch, $lang, $params, [$id]);
        if ($plan['errors'] ?? []) return ['id' => $id, 'title' => $id, 'entity' => null, 'functions' => [], 'rita' => '', 'code' => '', 'errors' => $plan['errors']];
        $want = $this->moduleFor($arch, $id, $plan);
        if ($want === null) {
            $static = $this->staticFor($arch, $id, $plan);
            return ['id' => $id, 'title' => $id, 'entity' => null, 'functions' => [], 'rita' => '', 'code' => $static, 'errors' => []];
        }
        $e = new RitaCodeEmit($this->code->mem, $lang);
        foreach ($plan['modules'] as $m) if ($m['name'] !== $want['name']) $e->know(RitaCodeLang::parse($m['src']));
        $text = $this->emitSafe($e, $want['src'], ['esm' => !empty($plan['esm']), 'externals' => $plan['externals'] ?? [], 'docs' => $want['docs'] ?? []]);
        return ['id' => $id, 'title' => $want['title'], 'entity' => $want['entity'] ?? null, 'functions' => self::functions($want['src']), 'rita' => $want['src'],
            'tests' => $want['tests'] ?? '', 'code' => $text, 'errors' => $e->errors()];
    }

    /**
     * Сборка сцены: план по выбранным блокам → проект → (проверка в защищённой среде) → файлы с текстом.
     * → { name, lang, files: [{path, text}], reasons, check|null, errors }
     */
    public function build(string $arch, string $lang, array $params, array $blocks, bool $check): array
    {
        $plan = $this->plan($arch, $lang, $params, $blocks);
        if ($plan['errors'] ?? []) return ['name' => $plan['name'] ?? $arch, 'lang' => $lang, 'files' => [], 'reasons' => [], 'check' => null, 'errors' => $plan['errors']];
        $dir = RitaCodeProject::sandbox('studio-' . bin2hex(random_bytes(4)), $lang);
        $b = RitaCodeProject::build($this->code->mem, $plan + ['lang' => $lang, 'readme' => RitaCodePlan::readme($this->code->mem, $plan, $lang)], $dir);
        $c = $check ? RitaCodeCheck::run($this->code->mem, $lang, $dir, $b['files']) : null;
        if ($c !== null) RitaCodeCheck::learn($this->code->mem, $lang, $plan['skills'], $c);
        $files = [];
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) {
            $rel = substr($f->getPathname(), strlen($dir) + 1);
            if (str_starts_with($rel, '.build') || str_starts_with($rel, '.cache') || str_ends_with($rel, '.sqlite') || $f->getSize() > 512 * 1024) continue;
            $files[] = ['path' => $rel, 'text' => (string)file_get_contents($f->getPathname())];
        }
        usort($files, fn($a, $b) => strcmp($a['path'], $b['path']));
        self::remove(dirname($dir));
        return ['name' => $plan['name'], 'lang' => $lang, 'files' => $files, 'reasons' => $plan['reasons'], 'check' => $c, 'errors' => $b['errors'],
            'modules' => array_map(fn($m) => ['name' => $m['name'], 'title' => $m['title'], 'items' => $m['items'] ?? []], $plan['modules'])];
    }

    /** Описание словами → заполненная форма студии (понимание навыка): архитектура, язык, параметры, блоки, вопросы. */
    public function understand(string $text): array
    {
        $t = $this->code->think($text);
        $u = $t['understood']; $p = $t['plan'];
        $lang = $p['langs'][0] ?? 'python';
        if ($u['entity'] !== null) {
            $blocks = ['model', 'repository', 'service', 'cli', 'sql'];
            foreach (['find', 'update', 'flag', 'sort'] as $o) if (in_array($o, $p['ops'], true)) $blocks[] = "op:{$o}";
            return ['arch' => 'records', 'lang' => $lang, 'params' => ['entity' => $u['entity']['id'], 'label' => $u['entity']['label'],
                'fields' => array_map(fn($f) => ['name' => $f['name'], 'type' => $f['type'], 'label' => $f['label']], $p['fields']), 'store' => $p['store'] === 'sql' ? 'sql' : 'json'],
                'blocks' => $blocks, 'trace' => $u['trace'], 'reasons' => $p['reasons'], 'questions' => $p['questions']];
        }
        return ['arch' => 'library', 'lang' => $lang, 'params' => [], 'blocks' => $p['algos'], 'trace' => $u['trace'], 'reasons' => $p['reasons'], 'questions' => $p['questions']];
    }

    /**
     * Свой блок человека: запись на языке сущностей (функции или класс) и её тесты. Рита разбирает запись, собирает блок
     * на выбранном языке и гоняет тесты в защищённой среде; прошло — блок ложится в память навыка (status learned,
     * группа «Свои блоки») и в палитру. Без защищённой среды проверить негде — блок не принимается.
     * → { ok, id, check, errors }
     */
    public function custom(string $title, string $body, string $tests, string $lang): array
    {
        $mem = $this->code->mem;
        try {
            $prog = RitaCodeLang::parse($body);
            $t = RitaCodeLang::parse($tests);
        } catch (Throwable $e) {
            return ['ok' => false, 'id' => null, 'check' => null, 'errors' => ['запись не разобрана: ' . $e->getMessage()]];
        }
        $name = $prog['fns'][0]['name'] ?? (isset($prog['classes'][0]) ? strtolower((string)preg_replace('/(?<!^)[A-Z]/', '_$0', $prog['classes'][0]['name'])) : null);
        if ($name === null) return ['ok' => false, 'id' => null, 'check' => null, 'errors' => ['в блоке нет ни функции, ни класса']];
        if ($t['tests'] === []) return ['ok' => false, 'id' => null, 'check' => null, 'errors' => ['нужен хотя бы один тест: test "…" { assert_eq(…) }']];
        $old = $mem->row('SELECT status FROM rc_code_algo WHERE id = ?', [$name]);
        if ($old !== null && $old['status'] !== 'learned') return ['ok' => false, 'id' => $name, 'check' => null, 'errors' => ["блок «{$name}» уже есть в знаниях Риты — назови по-другому"]];
        if (!RitaCodeCheck::jailed() && getenv('MIR_RITA_CODE_CHECK') !== '1') return ['ok' => false, 'id' => $name, 'check' => null, 'errors' => ['проверить блок негде: на этом сервере нет защищённой среды']];
        $row = [$name, 'custom', 'c:algorithm', trim($title) !== '' ? trim($title) : $name, mb_strtolower($title), '', '', $body, $tests, 'Свой блок, написан в студии МИР Код и проверен тестами.', 'learned'];
        // Сначала — во временную проверку: блок попадает в память, только если его тесты прошли.
        $mem->exec('REPLACE INTO rc_code_algo (id, kind, entity, title_ru, words, complexity, needs, body, tests, about_ru, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', $row);
        $r = $this->build('library', $lang, [], [$name], true);
        $ok = $r['errors'] === [] && $r['check'] !== null && $r['check']['syntax_ok'] && $r['check']['tests_ok'];
        if (!$ok) {
            if ($old === null) $mem->exec('DELETE FROM rc_code_algo WHERE id = ?', [$name]);
            return ['ok' => false, 'id' => $name, 'check' => $r['check'], 'errors' => $r['errors'] ?: ['тесты блока не прошли']];
        }
        return ['ok' => true, 'id' => $name, 'check' => $r['check'], 'errors' => []];
    }

    /** Связи сцены: какой блок вызывает функции и создаёт объекты каких блоков. → list<{from, to, names}> */
    public function links(string $arch, string $lang, array $params, array $blocks): array
    {
        $defs = []; $uses = [];
        foreach ($blocks as $id) {
            $src = $arch === 'library' ? (string)$this->code->mem->value('SELECT body FROM rc_code_algo WHERE id = ?', [$id]) : ($this->block($arch, $lang, $id, $params)['rita'] ?? '');
            try { $p = RitaCodeLang::parse($src); } catch (Throwable) { continue; }
            foreach ($p['fns'] as $f) $defs[$f['name']] = $id;
            foreach ($p['classes'] as $c) { $defs[$c['name']] = $id; foreach ($c['methods'] as $m) $defs[$c['name'] . '.' . $m['name']] = $id; }
            $uses[$id] = self::calls($p);
        }
        $out = [];
        foreach ($uses as $from => $names) {
            $to = [];
            foreach ($names as $n) if (isset($defs[$n]) && $defs[$n] !== $from) $to[$defs[$n]][] = $n;
            foreach ($to as $target => $ns) $out[] = ['from' => $from, 'to' => $target, 'names' => array_values(array_unique($ns))];
        }
        return $out;
    }

    /** Имена, которые программа вызывает (функции) и создаёт (классы). */
    private static function calls(array $prog): array
    {
        $names = [];
        $walk = function ($node) use (&$walk, &$names): void {
            if (!is_array($node)) return;
            if (($node['k'] ?? null) === 'call') $names[] = $node['f'];
            if (($node['k'] ?? null) === 'new') $names[] = preg_replace('/<.*$/', '', $node['cls']);
            foreach ($node as $v) if (is_array($v)) $walk($v);
        };
        $walk(array_merge($prog['fns'], $prog['classes'], $prog['stmts']));
        return array_values(array_unique($names));
    }

    // ── план ──────────────────────────────────────────────────────────────────────────────────────────────

    private function plan(string $arch, string $lang, array $params, array $blocks): array
    {
        $mem = $this->code->mem;
        if (!in_array($lang, array_column($mem->rows('SELECT id FROM rc_code_lang'), 'id'), true)) return ['errors' => ["язык {$lang} навыку не знаком"]];
        if ($arch === 'library') {
            $ids = array_values(array_filter($blocks, fn($b) => $mem->value('SELECT id FROM rc_code_algo WHERE id = ?', [$b]) !== null));
            if ($ids === []) return ['errors' => ['в сцене нет ни одного блока-алгоритма']];
            $mods = RitaCodeProject::library($mem, $ids);
            $skills = [];
            foreach ($mods as $m) foreach ($m['items'] as $id) $skills[$id] = RitaCodeCheck::testTitles((string)$mem->value('SELECT tests FROM rc_code_algo WHERE id = ?', [$id]));
            return ['name' => count($ids) === 1 ? str_replace('_', '-', $ids[0]) : 'algorithms', 'title' => 'Библиотека', 'langs' => [$lang], 'arch' => ['library'],
                'modules' => array_map(fn($m) => $m + ['role' => 'library'], $mods), 'skills' => $skills, 'reasons' => [['rule' => 'studio', 'text' => 'Блоки выбраны вручную в студии МИР Код.']],
                'questions' => [], 'fields' => [], 'entities' => [], 'store' => null, 'errors' => []];
        }
        if ($arch === 'records') {
            $fields = $params['fields'] ?? [];
            if (is_string($fields)) $fields = json_decode($fields, true) ?: [];
            $fields = array_values(array_filter(array_map(fn($f) => ['name' => strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', (string)($f['name'] ?? ''))), 'type' => in_array($f['type'] ?? '', ['str', 'int', 'float', 'bool'], true) ? $f['type'] : 'str',
                'label' => trim((string)($f['label'] ?? $f['name'] ?? '')), 'known' => true], is_array($fields) ? $fields : []), fn($f) => preg_match('/^[a-z][a-z0-9_]*$/', $f['name'])));
            $entity = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', (string)($params['entity'] ?? 'item'))) ?: 'item';
            if (!preg_match('/^[a-z][a-z0-9_]*$/', $entity)) return ['errors' => ['предмет учёта — латиницей с буквы: book, task']];
            $ops = [];
            foreach ($blocks as $b) if (str_starts_with($b, 'op:')) $ops[] = substr($b, 3);
            $label = trim((string)($params['label'] ?? $entity)) ?: $entity;
            $u = ['langs' => [$lang], 'entity' => ['id' => $entity, 'label' => $label, 'plural' => RitaCodeUnderstand::plural($entity), 'phrase' => 'учёт: ' . $label],
                'fields' => $fields, 'ops' => $ops === [] ? ['add', 'list', 'remove'] : $ops, 'storage' => ($params['store'] ?? 'json') === 'sql' ? 'sql' : 'json', 'iface' => 'cli',
                'algos' => [], 'structs' => [], 'families' => [], 'all' => false, 'unknown_fields' => [], 'arch' => ['records'], 'trace' => []];
            $plan = RitaCodePlan::make($mem, $u);
            $plan['langs'] = [$lang];
            if (!in_array('cli', $blocks, true)) $plan['modules'] = array_values(array_filter($plan['modules'], fn($m) => ($m['role'] ?? '') !== 'cli'));
            if (!in_array('sql', $blocks, true)) $plan['static'] = array_filter($plan['static'] ?? [], fn($k) => !str_starts_with($k, 'sql/') && $k !== 'tests/test.sql', ARRAY_FILTER_USE_KEY);
            if (!in_array('sql', $blocks, true)) unset($plan['skills']['records.sql']);
            $plan['errors'] = [];
            return $plan;
        }
        if ($arch === 'game3d' || $arch === 'model3d') {
            if ($lang !== 'javascript') return ['errors' => ['3D в браузере пишется на JavaScript (WebGL)']];
            $spec = [];
            foreach ($params as $k => $v) if ($v !== '' && $v !== null) $spec[$k] = $v;
            return RitaCodePlan::game($mem, $spec, $arch);
        }
        return ['errors' => ["архитектура {$arch} студии не знакома"]];
    }

    private function moduleFor(string $arch, string $id, array $plan): ?array
    {
        if ($arch === 'records') {
            $role = str_starts_with($id, 'op:') ? 'service' : $id;
            foreach ($plan['modules'] as $m) if (($m['role'] ?? '') === $role || ($role === 'repository' && ($m['role'] ?? '') === 'repository_sql')) return $m;
            return null;
        }
        [$role, $from] = array_pad(explode('@', $id, 2), 2, '');
        $file = (string)$this->code->mem->value('SELECT file FROM rc_code_part WHERE arch = ? AND role = ?', [$from, $role]);
        foreach ($plan['modules'] as $m) if ($m['name'] === $file) return str_ends_with($role, '_tests') ? ['name' => $m['name'], 'title' => 'Тесты: ' . $m['title'], 'src' => $m['tests'], 'entity' => 'c:test', 'docs' => []] : $m;
        return null;
    }

    private function staticFor(string $arch, string $id, array $plan): string
    {
        if ($arch === 'records' && $id === 'sql') return implode("\n", array_map(fn($k, $v) => "-- {$k}\n{$v}", array_keys($plan['static'] ?? []), $plan['static'] ?? []));
        [$role, $from] = array_pad(explode('@', $id, 2), 2, '');
        $file = (string)$this->code->mem->value('SELECT file FROM rc_code_part WHERE arch = ? AND role = ?', [$from, $role]);
        return (string)($plan['static'][$file] ?? '');
    }

    private function emitSafe(RitaCodeEmit $e, string $src, array $opt = []): string
    {
        try {
            $prog = RitaCodeLang::parse($src);
            if ($prog['tests'] !== [] && $prog['fns'] === [] && $prog['classes'] === []) $opt['test'] = true;
            return $e->module($prog, $opt);
        } catch (Throwable $x) {
            return '# ' . $x->getMessage();
        }
    }

    /** Функциональный вид: функции и классы с параметрами, типами и результатом — без тел. */
    public static function functions(string $src): array
    {
        try { $p = RitaCodeLang::parse($src); } catch (Throwable) { return []; }
        $sig = fn($f) => ['name' => $f['name'], 'params' => array_map(fn($x) => ['name' => $x['name'], 'type' => $x['type'] ?? 'any'], $f['params']), 'ret' => $f['ret'], 'static' => $f['static']];
        $out = [];
        foreach ($p['classes'] as $c) $out[] = ['kind' => 'class', 'name' => $c['name'], 'tparams' => $c['tparams'] ?? [], 'fields' => array_map(fn($f) => ['name' => $f['name'], 'type' => $f['type']], $c['fields']),
            'methods' => array_map($sig, $c['methods'])];
        foreach ($p['fns'] as $f) $out[] = ['kind' => 'fn'] + $sig($f);
        foreach ($p['tests'] as $t) $out[] = ['kind' => 'test', 'name' => $t['name']];
        return $out;
    }

    private static function remove(string $dir): void
    {
        $root = realpath(getenv('RITA_CODE_SANDBOX') ?: dirname(__DIR__, 4) . '/var/code');
        $real = realpath($dir);
        if ($root === false || $real === false || !str_starts_with($real, $root . '/') || !str_contains(basename($real), 'studio-')) return;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($real, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) {
            $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
        }
        @rmdir($real);
    }
}
