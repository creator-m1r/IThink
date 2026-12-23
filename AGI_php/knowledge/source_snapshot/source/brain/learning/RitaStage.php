<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';
require_once __DIR__ . '/../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../infra/RitaTrace.php';
require_once __DIR__ . '/../language/understanding/RitaParse.php';
require_once __DIR__ . '/RitaTeacherCheck.php';
require_once __DIR__ . '/../knowledge/world/RitaLearned.php';

/**
 * Песочница учителя (Rita/docs/45-TEACHER-STAGE.md, D-262r): отдельная область памяти, куда учитель (Алиса, другая
 * модель, человек) пишет понятия, определения, связи и правила напрямую — не трогая картину мира. Оттуда записанное
 * проверяется и переносится.
 *
 *   context(имя)   что картина мира уже знает: понятия с этим именем, их род и цепочка родов, соседи, области — чтобы
 *                  учитель классифицировал по существующему, а не придумывал новое;
 *   domains()      дерево областей с понятиями-примерами;
 *   putConcept     понятие: имя, род словом, область, определение, связи; род и значения связей привязываются к
 *                  картине мира; проверки (RitaVerify::sanity, род не общий, дубль) — сразу, итог — в строке;
 *   putRule        правило области: вид (definition, inference, syntax, algorithm, design, architecture, word, style),
 *                  область, заголовок, правило, пример;
 *   regenus        учитель исправляет род по замечанию самопроверки (RitaTeacherCheck, D-264m);
 *   reject         отклонить строки с причиной (после просмотра человеком; опыт доверия учителю T9);
 *   review         повторная проверка всего ожидающего (картина мира могла вырасти);
 *   transfer       принятое — во временную память машины (понятия и связи — статус given, источник teacher:<учитель>:<запуск>;
 *                  в общую память переносит супервизор, П-246),
 *                  правила — в книгу правил rita_rule_book; статус строки песочницы — transferred.
 *
 * Статусы строки: pending (ждёт), ok (проверки прошли), check (нужен человек: причина в note), rejected, transferred.
 */
final class RitaStage
{
    public const RULE_KINDS = ['definition', 'inference', 'syntax', 'algorithm', 'design', 'architecture', 'word', 'style', 'fact'];
    public const RELS = ['is_a', 'has_part', 'part_of', 'made_of', 'used_for', 'can', 'lives_in', 'needs', 'gives', 'measured_in', 'uses_tool', 'has_quality', 'causes', 'opposite_of', 'example_of'];

    private RitaWorld $world;
    private RitaWord $word;
    private RitaVerify $verify;
    private RitaTeacherCheck $self;

    public function __construct(private RitaMemory $mem)
    {
        $this->world = new RitaWorld($mem, new RitaTrace());
        $this->word = new RitaWord($mem);
        $this->verify = new RitaVerify($mem, $this->world);
        $this->self = new RitaTeacherCheck($mem, $this->world, $this->word);
    }

    // ── Что уже знает картина мира ────────────────────────────────────────────────────────────────────────────────

    /** Понятие по имени: точное, по лемме слова, по главному слову. → id или null */
    public function find(string $name): ?string
    {
        $name = trim(mb_strtolower($name));
        if ($name === '') return null;
        if (str_contains($name, ':') && $this->world->concept($name) !== null) return $name;
        $words = preg_split('/\s+/u', $name) ?: [];
        $head = (string)end($words); $mods = array_slice($words, 0, -1);
        foreach ([$head, ...array_map(fn($a) => (string)$a['lemma'], $this->word->analyze($head))] as $h) {
            if (($c = $this->world->findByName($h, $mods)) !== null) return $c;
            if ($mods === [] && ($c = $this->world->anyByHead($h)) !== null) return $c;
        }
        return null;
    }

    /** Что картина мира знает о слове: понятия, роды, соседи, области, связи. */
    public function context(string $name): array
    {
        $out = ['name' => $name, 'known' => []];
        $words = preg_split('/\s+/u', trim(mb_strtolower($name))) ?: [];
        $heads = array_values(array_unique([(string)end($words), ...array_map(fn($a) => (string)$a['lemma'], $this->word->analyze((string)end($words)))]));
        $ids = [];
        foreach ($heads as $h) foreach ($this->world->allByHead($h) as $c) $ids[$c] = true;
        if (($f = $this->find($name)) !== null) $ids[$f] = true;
        foreach (array_keys($ids) as $id) {
            $rels = [];
            foreach ($this->mem->rows('SELECT rel, obj FROM rita_relation WHERE subj = ? AND rel <> ? LIMIT 12', [$id, 'is_a']) as $r) $rels[] = [$r['rel'], $this->name((string)$r['obj'])];
            $out['known'][] = ['id' => $id, 'name' => $this->name($id), 'genera' => array_map(fn($g) => $this->name($g), $this->world->genera($id)),
                'siblings' => array_map(fn($s) => $this->name(is_array($s) ? (string)$s['id'] : (string)$s), $this->world->siblings($id, 6)),
                'domains' => array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ? LIMIT 5', [$id]), 'domain'), 'relations' => $rels];
        }
        $out['staged'] = $this->mem->rows("SELECT id, name, genus_text, status FROM rita_stage_concept WHERE name = ? ORDER BY id DESC LIMIT 5", [mb_strtolower(trim($name))]);
        return $out;
    }

    /** Дерево областей: id, родитель, понятие области, до трёх понятий-примеров. */
    public function domains(): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT id, parent, concept FROM rita_domain ORDER BY parent, n, id') as $d) {
            $ex = array_map(fn($r) => $this->name((string)$r['concept']), $this->mem->rows('SELECT concept FROM rita_domain_member WHERE domain = ? LIMIT 3', [$d['id']]));
            $out[] = ['id' => $d['id'], 'parent' => $d['parent'], 'concept' => $d['concept'] !== null ? $this->name((string)$d['concept']) : null, 'examples' => $ex];
        }
        return $out;
    }

    // ── Запись в песочницу ────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Понятие в песочницу. $c: { name, genus, domain?, definition, relations?: [{rel, obj}], teacher?, run? }.
     * → { id, status, genus_id, note, relations: [{rel, obj, obj_id, note}] }
     */
    public function putConcept(array $c): array
    {
        $name = trim(mb_strtolower((string)($c['name'] ?? '')));
        $genus = trim(mb_strtolower((string)($c['genus'] ?? '')));
        $def = trim((string)($c['definition'] ?? ''));
        if ($name === '' || $def === '') throw new InvalidArgumentException('нужны name и definition');
        $teacher = (string)($c['teacher'] ?? 'alice'); $run = (string)($c['run'] ?? gmdate('Ymd'));
        $now = gmdate('Y-m-d H:i:s');
        $this->mem->exec('INSERT INTO rita_stage_concept (name, genus_text, domain, definition, teacher, run, status, at) VALUES (?,?,?,?,?,?,?,?)',
            [$name, $genus, (string)($c['domain'] ?? ''), $def, $teacher, $run, 'pending', $now]);
        $id = (int)$this->mem->value('SELECT MAX(id) FROM rita_stage_concept');
        foreach ((array)($c['relations'] ?? []) as $r) {
            if (!is_array($r) || !isset($r['rel'], $r['obj'])) continue;
            $this->mem->exec('INSERT INTO rita_stage_relation (concept_id, rel, obj_text, status, at) VALUES (?,?,?,?,?)', [$id, (string)$r['rel'], mb_strtolower(trim((string)$r['obj'])), 'pending', $now]);
        }
        return $this->check($id);
    }

    /** Правило в песочницу. $r: { kind, domain, title, body, example?, teacher?, run? } → { id, status, note } */
    public function putRule(array $r): array
    {
        $kind = (string)($r['kind'] ?? '');
        if (!in_array($kind, self::RULE_KINDS, true)) throw new InvalidArgumentException('kind: ' . implode(', ', self::RULE_KINDS));
        $title = trim((string)($r['title'] ?? '')); $body = trim((string)($r['body'] ?? ''));
        if ($title === '' || $body === '') throw new InvalidArgumentException('нужны title и body');
        $dup = $this->mem->value("SELECT id FROM rita_stage_rule WHERE title = ? AND domain = ? AND status <> 'rejected'", [$title, (string)($r['domain'] ?? '')]);
        $notes = array_values(array_filter([$dup !== null ? "повтор правила #{$dup}" : null, mb_strlen($body) < 20 ? 'правило слишком короткое' : null]));
        $notes = [...$notes, ...$this->self->rule($r + ['body' => $body])];
        $status = $notes === [] ? 'ok' : 'check';
        $note = $notes === [] ? null : implode('; ', $notes);
        $this->mem->exec('INSERT INTO rita_stage_rule (kind, domain, title, body, example, teacher, run, status, note, at) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [$kind, (string)($r['domain'] ?? ''), $title, $body, (string)($r['example'] ?? ''), (string)($r['teacher'] ?? 'alice'), (string)($r['run'] ?? gmdate('Ymd')), $status, $note, gmdate('Y-m-d H:i:s')]);
        return ['id' => (int)$this->mem->value('SELECT MAX(id) FROM rita_stage_rule'), 'status' => $status, 'note' => $note];
    }

    // ── Проверка ──────────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Проверка строки понятия: род привязан к картине мира и не слишком общий; понятие с этим именем уже есть — запись
     * станет дополнением; связи привязаны и не нарушают правил (RitaVerify::sanity). → итог с причинами
     */
    public function check(int $id): array
    {
        $row = $this->mem->row('SELECT * FROM rita_stage_concept WHERE id = ?', [$id]) ?? throw new InvalidArgumentException("нет понятия #{$id}");
        $notes = [];
        $genusId = $row['genus_text'] !== '' ? $this->find((string)$row['genus_text']) : null;
        $existing = $this->find((string)$row['name']);
        if ($row['genus_text'] === '') $notes[] = 'род не назван';
        elseif ($genusId === null) $notes[] = "рода «{$row['genus_text']}» нет в картине мира — сначала его";
        elseif ($existing !== null && $genusId !== null && ($bad = $this->verify->sanity($existing, 'is_a', $genusId)) !== null) $notes[] = "род: {$bad}";
        if (mb_strlen((string)$row['definition']) < 15) $notes[] = 'определение слишком короткое';
        // Самопроверка учителя: правила Риты T1–T9 (RitaTeacherCheck, D-264m).
        $notes = [...$notes, ...$this->self->concept($row, $genusId, $existing)];
        $rels = [];
        foreach ($this->mem->rows('SELECT * FROM rita_stage_relation WHERE concept_id = ?', [$id]) as $r) {
            $objId = $this->find((string)$r['obj_text']);
            $note = !in_array((string)$r['rel'], self::RELS, true) ? 'связь не из списка' : ($objId === null ? 'значения нет в картине мира' : ($existing !== null ? $this->verify->sanity($existing, (string)$r['rel'], $objId) : null));
            $note ??= $this->self->relation($row, $existing, (string)$r['rel'], $objId);
            $this->mem->exec('UPDATE rita_stage_relation SET obj_id = ?, status = ?, note = ? WHERE id = ?', [$objId, $note === null ? 'ok' : 'check', $note, $r['id']]);
            $rels[] = ['rel' => $r['rel'], 'obj' => $r['obj_text'], 'obj_id' => $objId, 'note' => $note];
        }
        $status = $notes === [] ? 'ok' : 'check';
        $this->mem->exec('UPDATE rita_stage_concept SET genus_id = ?, existing_id = ?, status = ?, note = ? WHERE id = ?',
            [$genusId, $existing, $status, $notes === [] ? null : implode('; ', $notes), $id]);
        return ['id' => $id, 'status' => $status, 'genus_id' => $genusId, 'existing' => $existing, 'note' => $notes === [] ? null : implode('; ', $notes), 'relations' => $rels];
    }

    /**
     * Учитель исправляет род по замечанию Риты (самопроверка T1–T10): род заменяется, прежний — в причине, строка
     * проверяется снова. → итог проверки, как у check
     */
    public function regenus(int $id, string $genus): array
    {
        $row = $this->mem->row('SELECT genus_text FROM rita_stage_concept WHERE id = ?', [$id]) ?? throw new InvalidArgumentException("нет понятия #{$id}");
        $this->mem->exec('UPDATE rita_stage_concept SET genus_text = ? WHERE id = ?', [trim(mb_strtolower($genus)), $id]);
        $out = $this->check($id);
        $was = 'род исправлен учителем, было «' . $row['genus_text'] . '»';
        $this->mem->exec('UPDATE rita_stage_concept SET note = ? WHERE id = ?', [$out['note'] === null ? $was : $out['note'] . '; ' . $was, $id]);
        return $out + ['was' => $row['genus_text']];
    }

    /**
     * Отклонить строки песочницы с причиной (человек или руководитель после просмотра): понятия — вместе с их связями,
     * правила — по номерам с префиксом r («r12»). Отклонения — опыт доверия учителю (RitaTeacherCheck, T9). → сколько
     */
    public function reject(array $ids, string $why): array
    {
        $n = ['concepts' => 0, 'rules' => 0];
        foreach ($ids as $x) {
            $x = (string)$x; $rule = str_starts_with($x, 'r'); $id = (int)ltrim($x, 'r');
            $t = $rule ? 'rita_stage_rule' : 'rita_stage_concept';
            if ($this->mem->value("SELECT 1 FROM {$t} WHERE id = ? AND status <> 'transferred'", [$id]) === null) continue;
            $this->mem->exec("UPDATE {$t} SET status = 'rejected', note = ? WHERE id = ?", ['отклонено: ' . $why, $id]);
            if (!$rule) $this->mem->exec("UPDATE rita_stage_relation SET status = 'rejected' WHERE concept_id = ? AND status <> 'transferred'", [$id]);
            $n[$rule ? 'rules' : 'concepts']++;
        }
        return $n;
    }

    /** Перепроверить всё ожидающее и требующее проверки (картина мира могла вырасти). → сколько стало ok */
    public function review(): array
    {
        $ok = 0; $n = 0;
        foreach ($this->mem->rows("SELECT id FROM rita_stage_concept WHERE status IN ('pending', 'check')") as $r) { $n++; if ($this->check((int)$r['id'])['status'] === 'ok') $ok++; }
        return ['checked' => $n, 'ok' => $ok];
    }

    // ── Перенос ───────────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Перенести принятое (status ok) в картину мира. Понятие — новый контейнер с родом и определением (рассказ при
     * понятии), уже существующее — только дополнение связями; связи — со статусом given; правила — в rita_rule_book.
     * $only — номера строк (пусто — всё ok). → { concepts, relations, rules }
     */
    public function transfer(array $only = []): array
    {
        $done = ['concepts' => 0, 'relations' => 0, 'rules' => 0];
        $where = "status = 'ok'" . ($only !== [] ? ' AND id IN (' . implode(',', array_map('intval', $only)) . ')' : '');
        foreach ($this->mem->rows("SELECT * FROM rita_stage_concept WHERE {$where}") as $c) {
            $src = "teacher:{$c['teacher']}:{$c['run']}";
            $id = $c['existing_id'] ?: null;
            if ($id === null) {
                $words = preg_split('/\s+/u', (string)$c['name']) ?: [(string)$c['name']];
                $head = (string)end($words); $mods = implode(' ', array_slice($words, 0, -1));
                $id = 'obj:t' . substr(sha1((string)$c['name']), 0, 10);
                $this->world->newConcept($id, 'object', $head, $mods, null, 'given', $src);
                if ($c['genus_id']) $this->world->learn($id, 'is_a', (string)$c['genus_id'], 'given', $src);
                $done['concepts']++;
            }
            // Определение — рассказ при понятии (как «рассказанное» в разговоре, RitaLearn::tell).
            try { $n = (int)$this->mem->value('SELECT COALESCE(MAX(n), 0) + 1 FROM rita_essence WHERE concept = ?', [$id]);
                RitaLearned::of($this->mem, 'stage')->write("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES (?, ?, 'told', 'told', '', ?, ?)", [$id, $n, (string)$c['definition'], $src]); }
            catch (Throwable) { }
            foreach ($this->mem->rows("SELECT * FROM rita_stage_relation WHERE concept_id = ? AND status = 'ok'", [$c['id']]) as $r) {
                $this->world->learn($id, (string)$r['rel'], (string)$r['obj_id'], 'given', $src);
                $this->mem->exec("UPDATE rita_stage_relation SET status = 'transferred' WHERE id = ?", [$r['id']]);
                $done['relations']++;
            }
            if ($c['domain'] !== '' && $this->mem->value('SELECT 1 FROM rita_domain WHERE id = ?', [$c['domain']]) !== null)
                RitaLearned::of($this->mem, 'stage')->write('REPLACE INTO rita_domain_member (domain, concept, source) VALUES (?,?,?)', [$c['domain'], $id, $src]);
            $this->mem->exec("UPDATE rita_stage_concept SET status = 'transferred', concept_id = ? WHERE id = ?", [$id, $c['id']]);
        }
        foreach ($this->mem->rows("SELECT * FROM rita_stage_rule WHERE status = 'ok'") as $r) {
            $this->mem->exec('INSERT INTO rita_rule_book (kind, domain, title, body, example, status, source) VALUES (?,?,?,?,?,?,?)',
                [$r['kind'], $r['domain'], $r['title'], $r['body'], $r['example'], 'given', "teacher:{$r['teacher']}:{$r['run']}"]);
            $this->mem->exec("UPDATE rita_stage_rule SET status = 'transferred' WHERE id = ?", [$r['id']]);
            $done['rules']++;
        }
        $this->mem->touch();
        return $done;
    }

    /** Сводка песочницы: сколько по статусам, последние строки с причинами. */
    public function summary(int $limit = 20): array
    {
        $count = fn(string $t) => array_column($this->mem->rows("SELECT status, COUNT(*) n FROM {$t} GROUP BY status"), 'n', 'status');
        return ['concepts' => $count('rita_stage_concept'), 'relations' => $count('rita_stage_relation'), 'rules' => $count('rita_stage_rule'),
            'check' => $this->mem->rows("SELECT id, name, genus_text, note FROM rita_stage_concept WHERE status = 'check' ORDER BY id DESC LIMIT " . max(1, $limit))];
    }

    private function name(string $c): string
    {
        $x = $this->world->concept($c);
        return $x !== null ? trim(($x['mods'] ? $x['mods'] . ' ' : '') . $x['head']) : $c;
    }
}
