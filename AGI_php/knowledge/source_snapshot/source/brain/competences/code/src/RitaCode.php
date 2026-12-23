<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/core/RitaCompetence.php';
require_once __DIR__ . '/RitaCodeCheck.php';
require_once __DIR__ . '/RitaCodeLegacy.php';
require_once __DIR__ . '/RitaCodeMethods.php';
require_once __DIR__ . '/RitaCodeUnderstand.php';
require_once __DIR__ . '/RitaCodePlan.php';

/**
 * Компетенция «Программирование» (code.program): вход навыка. Стадии — из строки реестра rita_competence:
 * понять просьбу → план (архитектура, модули, сущности, причины) → собрать проект на языке → проверить и запомнить опыт.
 */
final class RitaCode
{
    public const ID = 'code.program';

    public function __construct(public readonly RitaMemory $mem)
    {
        RitaCompetence::deploy($mem, self::ID);
        RitaCodeLegacy::import($mem);
        RitaCodeMethods::sync($mem);
    }

    /** Языки, которые знает навык. */
    public function langs(): array { return array_column($this->mem->rows('SELECT id FROM rc_code_lang ORDER BY id'), 'id'); }

    /** Просьба → понимание и план без записи файлов. */
    public function think(string $ask, ?string $lang = null): array
    {
        $u = RitaCodeUnderstand::read($this->mem, $ask);
        if ($lang !== null) { $u['langs'] = [$lang]; }
        return ['understood' => $u, 'plan' => RitaCodePlan::make($this->mem, $u)];
    }

    /**
     * Просьба → проект на каждом языке в песочнице → проверка → опыт. Не поняла — вопросы, файлов нет.
     * → { understood, plan, projects: [{ lang, dir, files, errors, check }], questions }
     */
    public function make(string $ask, ?string $lang = null, ?string $out = null): array
    {
        $t = $this->think($ask, $lang);
        $plan = $t['plan'];
        $res = ['understood' => $t['understood'], 'plan' => self::planView($plan), 'projects' => [], 'questions' => $plan['questions']];
        if ($plan['modules'] === []) return $res;
        foreach ($plan['langs'] as $l) {
            $dir = $out !== null ? rtrim($out, '/') . (count($plan['langs']) > 1 ? "/{$l}" : '') : RitaCodeProject::sandbox($plan['name'], $l);
            $b = RitaCodeProject::build($this->mem, $plan + ['lang' => $l, 'readme' => RitaCodePlan::readme($this->mem, $plan, $l)], $dir);
            $c = RitaCodeCheck::run($this->mem, $l, $dir, $b['files']);
            RitaCodeCheck::learn($this->mem, $l, $plan['skills'], $c);
            $this->mem->exec('REPLACE INTO rc_code_run (id, project, lang, ask, files, syntax_ok, tests_ok, report, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [substr($plan['name'], 0, 20) . '-' . $l . '-' . date('YmdHis'), $plan['name'], $l, $ask, count($b['files']), (int)$c['syntax_ok'], (int)$c['tests_ok'],
                    json_encode(['passed' => $c['passed'], 'failed' => $c['failed'], 'errors' => $b['errors']], JSON_UNESCAPED_UNICODE), date('Y-m-d H:i:s')]);
            $res['projects'][] = ['lang' => $l, 'dir' => $dir, 'files' => array_column($b['files'], 'path'), 'errors' => $b['errors'], 'check' => $c];
        }
        return $res;
    }

    /**
     * Игра по параметрам руководителя (архитектура game3d): план → проект в песочнице → синтаксис и тесты в защищённой
     * среде → опыт. Параметры вне пределов — отказ с перечнем, без файлов.
     */
    public function game(array $spec, ?string $out = null, string $arch = 'game3d'): array
    {
        $plan = RitaCodePlan::game($this->mem, $spec, $arch);
        $res = ['plan' => self::planView($plan), 'errors' => $plan['errors'], 'project' => null, 'jailed' => RitaCodeCheck::jailed()];
        if ($plan['errors'] !== []) return $res;
        $dir = $out ?? RitaCodeProject::sandbox($plan['name'], 'javascript');
        $b = RitaCodeProject::build($this->mem, $plan + ['lang' => 'javascript', 'readme' => RitaCodePlan::readme($this->mem, $plan, 'javascript')], $dir);
        $c = RitaCodeCheck::run($this->mem, 'javascript', $dir, $b['files']);
        RitaCodeCheck::learn($this->mem, 'javascript', $plan['skills'], $c);
        $res['project'] = ['dir' => $dir, 'files' => array_column($b['files'], 'path'), 'errors' => $b['errors'], 'check' => $c];
        return $res;
    }

    /**
     * Сверка указаний руководителя с его же словами и с картиной: цвет, названный словом, — в параметре, к которому
     * относится предложение (основной, акцент, земля, зенит, горизонт); «дом с деревьями» — сцена; небо в зените
     * темнее, чем у горизонта. → list<{ param, value (предложение), text, swap? }>
     */
    public function reviewSpec(string $text, array $spec, string $arch = 'model3d'): array
    {
        $words = $this->mem->rows("SELECT * FROM rc_code_word WHERE kind IN ('color', 'object3d') ORDER BY weight DESC, LENGTH(stem) DESC");
        $notes = [];
        $roles = ['color' => ['основн', 'стен', 'корпус', 'кузов'], 'accent' => ['акцент', 'крыш', 'обтекател'], 'ground' => ['земл', 'площадк', 'трав'],
            'sky_top' => ['зенит'], 'sky_horizon' => ['горизонт']];
        foreach (preg_split('/[.;!?\n]+|,\s+(?=[а-яё]+\s*[—:-])/u', mb_strtolower($text)) ?: [] as $sent) {
            $tokens = RitaCodeUnderstand::tokens($sent);
            foreach ($roles as $param => $stems) {
                if (!isset($spec[$param]) || !is_array($spec[$param])) continue;
                $at = null;
                foreach ($stems as $st) if (($i = RitaCodeUnderstand::match($st, $tokens)) !== null) { $at = $i; break; }
                if ($at === null) continue;
                // Цветовое слово, ближайшее к названию части в этом предложении.
                $best = null; $bestD = 99;
                foreach ($words as $w) {
                    if ($w['kind'] !== 'color') continue;
                    $stem = rtrim($w['stem'], '=');
                    foreach ($tokens as $j => $t) {
                        // «светло-голубой»: основа цвета — после дефиса; оттенок — приставка.
                        $hit = str_starts_with($t, $stem) || str_contains($t, '-' . $stem);
                        // Ближайшее слово цвета; при равенстве — стоящее перед названием части («синий в зените»).
                        $d = abs($j - $at) + ($j > $at ? 0.5 : 0.0);
                        if ($hit && $d < $bestD) { $best = $w + ['shade' => str_starts_with($t, 'светло') ? 'light' : ((str_starts_with($t, 'тёмно') || str_starts_with($t, 'темно')) ? 'dark' : '')]; $bestD = $d; }
                    }
                }
                if ($best === null || $bestD > 6) continue;
                $want = array_map('floatval', explode(',', $best['target']));
                if ($best['shade'] === 'light' && !str_starts_with($best['label'], 'светло')) { $want = array_map(fn($x) => round($x + (1 - $x) * 0.5, 2), $want); $best['label'] = 'светло-' . $best['label']; }
                if ($best['shade'] === 'dark') { $want = array_map(fn($x) => round($x * 0.55, 2), $want); $best['label'] = 'тёмно-' . $best['label']; }
                $d = sqrt(array_sum(array_map(fn($a, $b) => ($a - $b) ** 2, $want, $spec[$param])));
                $bad = array_filter($spec[$param], fn($x) => !is_numeric($x) || $x < 0 || $x > 1) !== [];
                if ($d > 0.45 || $bad) $notes[] = ['param' => $param, 'value' => $want, 'text' => "ты назвала {$param} «{$best['label']}», а дала " . json_encode($spec[$param]) . ($bad ? ' — числа цвета должны быть от 0 до 1' : ' — это другой цвет') . '; предлагаю [' . implode(', ', $want) . ']'];
            }
        }
        $low = mb_strtolower($text);
        if (($spec['object'] ?? null) === 'house' && preg_match('/дом[а-я]*\s+(с|среди|в)\s+(деревь|лес|ёлк)/u', $low)) $notes[] = ['param' => 'object', 'value' => 'scene', 'text' => 'ты описала дом с деревьями, а object = house — это дом без деревьев; для дома с деревьями нужно object = scene'];
        foreach (['car', 'rocket', 'tree'] as $kind) {
            foreach ($words as $w) if ($w['kind'] === 'object3d' && $w['target'] === $kind && $w['weight'] >= 10 && RitaCodeUnderstand::match($w['stem'], RitaCodeUnderstand::tokens($low)) !== null
                && ($spec['object'] ?? $kind) !== $kind && !str_contains($low, 'дом')) $notes[] = ['param' => 'object', 'value' => $kind, 'text' => "ты пишешь про «{$w['label']}», а object = " . ($spec['object'] ?? '—')];
        }
        if (is_array($spec['sky_top'] ?? null) && is_array($spec['sky_horizon'] ?? null) && array_sum($spec['sky_top']) > array_sum($spec['sky_horizon']) + 0.05) {
            $notes[] = ['param' => 'sky_top', 'value' => $spec['sky_horizon'], 'swap' => 'sky_horizon',
                'text' => 'небо в зените у тебя светлее, чем у горизонта, а в мире наоборот: у горизонта свет рассеивается в толще воздуха — горизонт светлее и бледнее; поменяй sky_top и sky_horizon местами'];
        }
        // Одно замечание на параметр: первое.
        $seen = [];
        return array_values(array_filter($notes, function ($n) use (&$seen) { if (isset($seen[$n['param']])) return false; $seen[$n['param']] = true; return true; }));
    }

    /** Что можно заказать у архитектуры: параметры с пределами и значениями по умолчанию, модули, библиотеки. */
    public function catalog(string $arch = 'game3d'): array
    {
        return ['arch' => $this->mem->row('SELECT * FROM rc_code_arch WHERE id = ?', [$arch]),
            'params' => $this->mem->rows('SELECT name, type, min, max, def, about_ru FROM rc_code_arch_param WHERE arch = ? ORDER BY name', [$arch]),
            'modules' => $this->mem->rows("SELECT file, about_ru FROM rc_code_part WHERE arch IN (?, 'graphics') AND entity <> 'c:test' ORDER BY n", [$arch]),
            'libs' => $this->mem->rows("SELECT id, name, local, about_ru, when_ru FROM rc_code_lib WHERE lang = 'javascript' AND kind IN ('3d', 'web', 'physics') ORDER BY local DESC, id")];
    }

    /**
     * Экзамен: все алгоритмы и структуры (и прежние из RCX) на каждом языке — сборка, синтаксис, тесты; опыт в
     * rc_code_skill. → { lang → { syntax_ok, tests_ok, passed, failed, errors } }
     */
    public function exam(?array $langs = null, ?array $ids = null): array
    {
        $ids ??= array_column($this->mem->rows("SELECT id FROM rc_code_algo ORDER BY kind, id"), 'id');
        $out = [];
        foreach ($langs ?? $this->langs() as $l) {
            // Сначала — что язык записать не может: эти сущности не собираются, а отмечаются в опыте с причиной.
            $skip = RitaCodeProject::unsupported($this->mem, $l, $ids);
            foreach ($skip as $id => $why) {
                $this->mem->exec('REPLACE INTO rc_code_skill (item, lang, ok, fail, status, last_error, at) VALUES (?, ?, 0, 0, ?, ?, ?)',
                    [$id, $l, 'unsupported', implode('; ', $why), date('Y-m-d H:i:s')]);
            }
            $use = array_values(array_diff($ids, array_keys($skip)));
            // Сущность нельзя собрать без той, что не записалась (merge_sort без merge_sorted), — тоже пропуск.
            $use = array_values(array_filter($use, fn($id) => array_intersect(array_column(RitaCodeProject::library($this->mem, [$id]), 'items')[0] ?? [], array_keys($skip)) === []));
            $mods = RitaCodeProject::library($this->mem, $use);
            $dir = RitaCodeProject::sandbox('exam', $l);
            $b = RitaCodeProject::build($this->mem, ['name' => 'exam', 'lang' => $l, 'title' => 'Экзамен', 'modules' => $mods], $dir);
            $c = RitaCodeCheck::run($this->mem, $l, $dir, $b['files']);
            $items = [];
            foreach ($this->mem->rows('SELECT id, tests FROM rc_code_algo') as $r) if (in_array($r['id'], $use, true)) $items[$r['id']] = RitaCodeCheck::testTitles($r['tests']);
            RitaCodeCheck::learn($this->mem, $l, $items, $c);
            $out[$l] = ['written' => count($use), 'unsupported' => array_map(fn($w) => $w[0], $skip), 'dir' => $dir, 'syntax_ok' => $c['syntax_ok'], 'tests_ok' => $c['tests_ok'], 'passed' => $c['passed'], 'failed' => $c['failed'],
                'syntax' => array_values(array_filter($c['syntax'], fn($s) => !$s['ok'])), 'errors' => $b['errors'], 'out' => $c['tests_ok'] ? '' : $c['out']];
        }
        return $out;
    }

    /** Один алгоритм или структура на языке — текст модуля (для показа и разговора). */
    public function show(string $id, string $lang): string
    {
        $mods = RitaCodeProject::library($this->mem, [$id]);
        $m = null;
        foreach ($mods as $x) if (in_array($id, $x['items'], true)) $m = $x;
        $e = new RitaCodeEmit($this->mem, $lang);
        foreach ($mods as $x) if ($x !== $m) $e->know(RitaCodeLang::parse($x['src']));
        $prog = RitaCodeLang::parse($this->mem->value('SELECT body FROM rc_code_algo WHERE id = ?', [$id]));
        return $e->module($prog, ['docs' => $m['docs']]);
    }

    /**
     * Контейнер сущности навыка: что это, вид и роды, из чего состоит и частью чего является, куда и откуда идут данные,
     * чем пользуется, параметры, ответы «зачем / почему / как / где», понятие картины мира. Ищет по id или названию.
     */
    public function know(string $what): ?array
    {
        // Сравнение имён — в PHP: LOWER в SQLite не знает кириллицы.
        $q = mb_strtolower(trim($what));
        $e = $this->mem->row('SELECT * FROM rc_code_entity WHERE id = ?', [$what]);
        $all = $e === null ? $this->mem->rows('SELECT * FROM rc_code_entity') : [];
        foreach ($all as $x) if ($e === null && mb_strtolower($x['name_ru']) === $q) $e = $x;
        usort($all, fn($a, $b) => mb_strlen($a['name_ru']) <=> mb_strlen($b['name_ru']));
        foreach ($all as $x) if ($e === null && $q !== '' && str_starts_with(mb_strtolower($x['name_ru']), $q)) $e = $x;
        if ($e === null) return null;
        $id = $e['id'];
        $name = fn(string $x) => $this->mem->value('SELECT name_ru FROM rc_code_entity WHERE id = ?', [$x]) ?? $x;
        $out = fn(string $rel) => array_map(fn($r) => $name($r['obj']) . ($r['note'] ? " ({$r['note']})" : ''), $this->mem->rows('SELECT obj, note FROM rc_code_rel WHERE subj = ? AND rel = ? ORDER BY obj', [$id, $rel]));
        $in = fn(string $rel) => array_map(fn($r) => $name($r['subj']) . ($r['note'] ? " ({$r['note']})" : ''), $this->mem->rows('SELECT subj, note FROM rc_code_rel WHERE obj = ? AND rel = ? ORDER BY subj', [$id, $rel]));
        $genus = [];
        for ($x = $id, $i = 0; $i < 8 && ($p = $this->mem->value("SELECT obj FROM rc_code_rel WHERE subj = ? AND rel = 'is_a'", [$x])) !== null; $i++) { $genus[] = $name($p); $x = $p; }
        $facts = [];
        foreach ($this->mem->rows('SELECT aspect, text_ru FROM rc_code_fact WHERE entity = ? ORDER BY aspect, n', [$id]) as $f) $facts[$f['aspect']][] = $f['text_ru'];
        $world = [];
        foreach ($this->mem->rows('SELECT world_id, rel FROM rc_code_world WHERE entity = ?', [$id]) as $w) {
            $head = null;
            try { $head = $this->mem->value('SELECT head FROM rita_concept WHERE id = ?', [$w['world_id']]); } catch (PDOException) {}
            $world[] = ['id' => $w['world_id'], 'rel' => $w['rel'], 'found' => $head !== null, 'name' => $head];
        }
        return ['id' => $id, 'kind' => $e['kind'], 'name' => $e['name_ru'], 'form' => $e['form'], 'about' => $e['about_ru'], 'genus' => $genus,
            'kinds' => $in('is_a'), 'parts' => $out('has_part'), 'part_of' => $in('has_part'), 'flows_to' => $out('flows_to'), 'flows_from' => $in('flows_to'),
            'uses' => array_merge($out('uses'), $out('runs_on'), $out('written_in'), $out('talks_to')), 'used_by' => array_merge($in('uses'), $in('runs_on')),
            'stores' => $out('stores'), 'converts_to' => $out('converts_to'), 'converts_from' => $in('converts_to'), 'controls' => $out('controls'), 'implements' => $out('implements'),
            'params' => $this->mem->rows('SELECT name, name_ru, type, unit, value, about_ru FROM rc_code_param WHERE entity = ? ORDER BY name', [$id]),
            'facts' => $facts, 'world' => $world];
    }

    /** Мост к картине мира: какие связи с общей картиной найдены в этой памяти, каких понятий там нет. */
    public function worldLinks(): array
    {
        $out = ['found' => 0, 'missing' => []];
        foreach ($this->mem->rows('SELECT entity, world_id FROM rc_code_world ORDER BY entity') as $w) {
            $ok = false;
            try { $ok = $this->mem->value('SELECT id FROM rita_concept WHERE id = ?', [$w['world_id']]) !== null; } catch (PDOException) {}
            if ($ok) $out['found']++; else $out['missing'][] = "{$w['entity']} → {$w['world_id']}";
        }
        return $out;
    }

    /** Что Рита умеет и насколько уверена: опыт по сущностям и языкам. */
    public function skills(): array
    {
        return $this->mem->rows('SELECT s.item, s.lang, s.ok, s.fail, s.status, s.last_error, a.title_ru FROM rc_code_skill s LEFT JOIN rc_code_algo a ON a.id = s.item ORDER BY s.status, s.item, s.lang');
    }

    /** План для ответа: без текстов модулей. */
    public static function planView(array $plan): array
    {
        $v = $plan;
        $v['modules'] = array_map(fn($m) => ['name' => $m['name'], 'title' => $m['title'], 'role' => $m['role'] ?? 'library', 'entity' => $m['entity'] ?? null,
            'items' => $m['items'] ?? [], 'uses' => array_keys($m['uses'])], $plan['modules']);
        return $v;
    }
}
