<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCodeEmit.php';

/**
 * Сборка проекта (Rita/docs/48-COMPETENCES.md, раздел 6): план модулей в языке сущностей → файлы на выбранном языке.
 * Каждый модуль — файл src/<модуль>, его тесты — tests/<…>; рядом — rita/<модуль>.rita (тот же модуль в языке сущностей:
 * по нему проект строится на любом языке заново) и README.md с объяснением, что и почему сделано.
 *
 * План: { name, lang, title, modules: [{ name, title, src, tests, uses: {модуль: [имена]}, docs: {имя: текст}, main }], readme }
 */
final class RitaCodeProject
{
    /** Модули библиотеки из алгоритмов и структур (с тем, без чего они не работают). → list<модуль плана> */
    public static function library(RitaMemory $mem, array $ids): array
    {
        $rows = [];
        $add = function (string $id) use (&$add, &$rows, $mem): void {
            if (isset($rows[$id])) return;
            $r = $mem->row('SELECT * FROM rc_code_algo WHERE id = ?', [$id]) ?? throw new InvalidArgumentException("Не знаю алгоритма {$id}");
            $rows[$id] = $r;
            foreach (preg_split('/[\s,]+/', trim((string)$r['needs'])) ?: [] as $n) if ($n !== '') $add($n);
        };
        foreach ($ids as $id) $add($id);
        $mods = [];
        foreach ($mem->rows('SELECT * FROM rc_code_module') as $m) $mods[$m['kind']] = $m;
        $out = [];
        foreach ($rows as $id => $r) {
            $kind = $r['status'] === 'legacy' ? 'legacy' : $r['kind'];
            $m = $mods[$kind] ?? ['module' => $kind, 'title_ru' => $kind];
            $name = $m['module'];
            $out[$name] ??= ['name' => $name, 'title' => $m['title_ru'], 'src' => '', 'tests' => '', 'uses' => [], 'docs' => [], 'items' => [], 'main' => false];
            $out[$name]['src'] .= ($out[$name]['src'] === '' ? '' : "\n\n") . $r['body'];
            $out[$name]['tests'] .= ($out[$name]['tests'] === '' ? '' : "\n") . $r['tests'];
            $out[$name]['items'][] = $id;
            $prog = RitaCodeLang::parse($r['body']);
            $doc = $r['title_ru'] . '. ' . $r['about_ru'] . ($r['complexity'] !== '' ? ' Сложность: ' . $r['complexity'] . '.' : '');
            foreach ($prog['fns'] as $f) $out[$name]['docs'][$f['name']] = $doc;
            // Описание — главному классу сущности (последнему); вспомогательные классы (узел) — без него.
            if ($prog['classes'] !== []) $out[$name]['docs'][end($prog['classes'])['name']] ??= $doc;
            foreach (preg_split('/[\s,]+/', trim((string)$r['needs'])) ?: [] as $n) {
                if ($n === '') continue;
                $nk = $rows[$n]['status'] === 'legacy' ? 'legacy' : $rows[$n]['kind'];
                $nm = ($mods[$nk]['module'] ?? $nk);
                if ($nm === $name) continue;
                foreach (RitaCodeLang::parse($rows[$n]['body'])['fns'] as $f) $out[$name]['uses'][$nm][] = $f['name'];
                foreach (RitaCodeLang::parse($rows[$n]['body'])['classes'] as $c) $out[$name]['uses'][$nm][] = $c['name'];
            }
        }
        foreach ($out as &$m) foreach ($m['uses'] as &$u) $u = array_values(array_unique($u));
        unset($m, $u);
        return array_values($out);
    }

    /**
     * Записать проект в папку: файлы языка, модули в языке сущностей, README. Модули идут в порядке зависимостей.
     * → { dir, files: [{ path, role, module }], errors: [строки — чего язык не смог записать] }
     */
    public static function build(RitaMemory $mem, array $plan, string $dir): array
    {
        $lang = $plan['lang'];
        $L = new RitaCodeEmit($mem, $lang);
        $ext = $L->L['ext'];
        $progs = [];
        foreach ($plan['modules'] as $m) $progs[$m['name']] = RitaCodeLang::parse($m['src']);
        $emitOpt = ['esm' => !empty($plan['esm']), 'externals' => $plan['externals'] ?? []];
        if (is_dir($dir)) self::clear($dir);
        foreach (['src', 'tests', 'rita'] as $d) @mkdir("{$dir}/{$d}", 0775, true);
        $files = []; $errors = [];
        if ($L->has('runtime_file')) {
            // Опора языка (функции, которых нет одной строкой в стандартной библиотеке) — рядом с модулями.
            file_put_contents("{$dir}/src/" . $L->syntax('runtime_file'), $L->syntax('runtime') . "\n");
            $files[] = ['path' => 'src/' . $L->syntax('runtime_file'), 'role' => 'module', 'module' => 'runtime'];
        }
        foreach ($plan['modules'] as $m) {
            $e = new RitaCodeEmit($mem, $lang);
            foreach (array_keys($m['uses']) as $dep) if (isset($progs[$dep])) $e->know($progs[$dep]);
            $uses = [];
            foreach ($m['uses'] as $dep => $names) $uses[] = [$dep, $names];
            $text = $e->module($progs[$m['name']], ['docs' => $m['docs'] ?? [], 'uses' => $uses, 'exports' => true, 'main' => !empty($m['main'])] + $emitOpt);
            $path = "src/{$m['name']}.{$ext}";
            file_put_contents("{$dir}/{$path}", $text);
            $files[] = ['path' => $path, 'role' => 'module', 'module' => $m['name']];
            foreach ($e->errors() as $x) $errors[] = "{$path}: {$x}";
            file_put_contents("{$dir}/rita/{$m['name']}.rita", "# {$m['title']} — язык сущностей Риты\n\n" . $m['src'] . ($m['tests'] !== '' ? "\n\n" . $m['tests'] : '') . "\n");
            if (trim((string)$m['tests']) === '') continue;
            $t = RitaCodeLang::parse($m['tests']);
            $te = new RitaCodeEmit($mem, $lang);
            $te->know($progs[$m['name']]);
            foreach (array_keys($m['uses']) as $dep) if (isset($progs[$dep])) $te->know($progs[$dep]);
            $symbols = array_merge(array_map(fn($c) => $c['name'], $progs[$m['name']]['classes']), array_map(fn($f) => $f['name'], $progs[$m['name']]['fns']));
            // Тесты видят свой модуль и то, что подключает он сам (служба — хранилище и модель).
            $tuses = [[$m['name'], $symbols]];
            foreach ($m['uses'] as $dep => $names) $tuses[] = [$dep, $names];
            $ttext = $te->module($t, ['test' => true, 'uses' => $tuses] + $emitOpt);
            $tpath = 'tests/' . strtr($te->syntax('test_file'), ['{module}' => $m['name']]) . ".{$ext}";
            file_put_contents("{$dir}/{$tpath}", $ttext);
            $files[] = ['path' => $tpath, 'role' => 'test', 'module' => $m['name']];
            foreach ($te->errors() as $x) $errors[] = "{$tpath}: {$x}";
        }
        foreach ($plan['static'] ?? [] as $path => $content) {
            if (!is_dir(dirname("{$dir}/{$path}"))) mkdir(dirname("{$dir}/{$path}"), 0775, true);
            file_put_contents("{$dir}/{$path}", $content);
            $files[] = ['path' => $path, 'role' => 'static', 'module' => ''];
        }
        if (!empty($plan['readme'])) {
            file_put_contents("{$dir}/README.md", $plan['readme']);
            $files[] = ['path' => 'README.md', 'role' => 'readme', 'module' => ''];
        }
        file_put_contents("{$dir}/rita/plan.json", json_encode(array_diff_key($plan, ['modules' => 1]) + ['modules' => array_map(fn($m) => array_diff_key($m, ['src' => 1, 'tests' => 1]), $plan['modules'])],
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
        return ['dir' => $dir, 'files' => $files, 'errors' => $errors];
    }

    /**
     * Что язык записать не может: каждая сущность пробуется отдельно (без файлов); ошибки записи (тип any в строгом
     * языке, нет операции) — причина. → { id → [ошибки] }
     */
    public static function unsupported(RitaMemory $mem, string $lang, array $ids): array
    {
        $out = [];
        foreach ($ids as $id) {
            $mods = self::library($mem, [$id]);
            $progs = [];
            foreach ($mods as $m) $progs[$m['name']] = RitaCodeLang::parse($m['src']);
            $errs = [];
            foreach ($mods as $m) {
                $e = new RitaCodeEmit($mem, $lang);
                foreach ($progs as $n => $p) if ($n !== $m['name']) $e->know($p);
                try {
                    $e->module($progs[$m['name']], ['docs' => []]);
                    if (trim($m['tests']) !== '') { $te = new RitaCodeEmit($mem, $lang); foreach ($progs as $p) $te->know($p); $te->module(RitaCodeLang::parse($m['tests']), ['test' => true]); $errs = array_merge($errs, $te->errors()); }
                } catch (Throwable $x) {
                    $errs[] = $x->getMessage();
                }
                $errs = array_merge($errs, $e->errors());
            }
            if ($errs !== []) $out[$id] = array_values(array_unique($errs));
        }
        return $out;
    }

    /** Песочница: проекты пишутся только сюда (Rita/var/code), чтобы проверка не задела чужие файлы. */
    public static function sandbox(string $name, string $lang): string
    {
        $root = getenv('RITA_CODE_SANDBOX') ?: dirname(__DIR__, 4) . '/var/code';
        $slug = trim((string)preg_replace('/[^a-z0-9_-]+/', '-', strtolower($name)), '-') ?: 'project';
        return rtrim($root, '/') . "/{$slug}/{$lang}";
    }

    private static function clear(string $dir): void
    {
        $root = realpath(getenv('RITA_CODE_SANDBOX') ?: dirname(__DIR__, 4) . '/var/code');
        $real = realpath($dir);
        // Стирать можно только внутри песочницы.
        if ($root === false || $real === false || !str_starts_with($real, $root . '/')) return;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($real, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) {
            $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
        }
    }
}
