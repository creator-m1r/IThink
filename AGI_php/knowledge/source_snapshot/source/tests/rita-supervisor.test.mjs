// Временная память и супервизор (П-246, L-150, D-371r): всё собранное Ритой остаётся на её машине; в общую память
// переносит только владелец или Claude, с записью «кто, когда, откуда, почему».
import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync, spawnSync } from 'node:child_process';
import { existsSync, mkdirSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const skip = spawnSync('php', ['-v']).status === 0 ? false : 'нет php';

// Запуск на одной «машине»: своя база, общий корень памяти Rita/memory.
const machine = (dir, name, code) => {
  const root = path.join(dir, 'root');
  mkdirSync(root, { recursive: true });
  const php = `require 'Rita/brain/core/think/RitaThink.php';
    $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
    $w = new RitaWorld($m, new RitaTrace()); $self = new RitaSelf($m, $w); ${code}`;
  return execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, path.join(dir, `${name}.sqlite`), root],
    { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_MACHINE: name, RITA_MEMORY_ROOT: root, RITA_MEMORY_DIR: '', RITA_AUTOSYNC: '1' } });
};
const file = (dir, name, f) => { const p = path.join(dir, 'root', name, f); return existsSync(p) ? readFileSync(p, 'utf8') : ''; };

const gather = `
  $w->newConcept('new:книжное', 'object', 'книжное', '', 'n', 'self', 'self:book:b:1');
  $w->learn('new:книжное', 'is_a', 'obj:thing', 'self', 'self:book:b:1');
  $w->newConcept('new:учительское', 'object', 'учительское', '', 'n', 'given', 'teacher:alice:r1');
  $w->learn('new:учительское', 'is_a', 'obj:thing', 'given', 'teacher:alice:r1');
  $w->newConcept('new:сказанное', 'object', 'сказанное', '', 'n', 'given', 'dialog:s:1');
  $w->newConcept('new:догадка', 'object', 'догадка', '', 'n', 'hypothesis', 'dialog:s:2');
  RitaLearned::of($m, 'self')->write("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES ('obj:thing', 5001, 'told', 'told', '', 'Рассказ из книги.', 'self:book:b:2')");
  RitaLearned::of($m, 'told')->write("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES ('obj:thing', 5002, 'told', 'told', '', 'Рассказ собеседника.', 'dialog:s:3')");
  RitaLearned::of($m, 'stage')->write("INSERT INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES ('obj:thing', 5003, 'told', 'told', '', 'Рассказ учителя.', 'teacher:alice:r1')");
`;
const seen = "echo json_encode([(int)$m->value(\"SELECT COUNT(*) FROM rita_concept WHERE id LIKE 'new:%'\"), (int)$m->value(\"SELECT COUNT(*) FROM rita_essence WHERE concept = 'obj:thing' AND n > 5000\")]);";

test('собранное без супервизора остаётся на своей машине и не уходит в общие файлы', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-sup-'));
  try {
    machine(dir, 'm-a', gather);
    const temp = file(dir, 'm-a', '25-session.sql');
    for (const x of ['книжное', 'учительское', 'сказанное', 'догадка', 'Рассказ из книги', 'Рассказ собеседника', 'Рассказ учителя']) assert.match(temp, new RegExp(x), `${x} — во временной памяти`);
    const shared = file(dir, 'm-a', '20-learned-world.sql') + file(dir, 'm-a', '30-learned-text.sql');
    for (const x of ['книжное', 'учительское', 'сказанное', 'догадка', 'Рассказ']) assert.doesNotMatch(shared, new RegExp(x), `${x} — не в общей памяти`);
    assert.deepEqual(JSON.parse(machine(dir, 'm-a', seen)), [4, 3], 'своя машина помнит всё');
    assert.deepEqual(JSON.parse(machine(dir, 'm-b', seen)), [0, 0], 'другая машина не получает ничего');
    assert.equal(JSON.parse(file(dir, 'm-a', 'MANIFEST.json')).files['25-session.sql'], undefined, 'в паспорт общей памяти не входит');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('автоматика только предлагает; супервизор переносит и оставляет запись, связь — вместе с понятием', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-sup-'));
  try {
    const o = JSON.parse(machine(dir, 'm-a', `${gather}
      $rel = 'rel:new:книжное|is_a|obj:thing';
      $st = fn() => [$m->value("SELECT status FROM rita_relation WHERE subj = 'new:книжное' AND rel = 'is_a'"), $m->value("SELECT status FROM rita_concept WHERE id = 'new:книжное'")];
      $out = ['auto' => $self->approve($rel, 'auto:alice-parse'), 'teacher' => $self->approve($rel, 'alice'), 'empty' => $self->approve($rel, ''), 'afterAuto' => $st(),
        'marks' => array_column($m->rows("SELECT action FROM rita_self_mark WHERE item = ?", [$rel]), 'action')];
      $out['claude'] = $self->approve($rel, 'claude', 'проверено по книге');
      $out['after'] = $st();
      $out['told'] = $self->approve('told:obj:thing|5001', 'owner', 'верно');
      $out['toldAgain'] = $self->approve('told:obj:thing|5001', 'owner', 'верно');
      $out['toldSource'] = $m->value("SELECT source FROM rita_essence WHERE concept = 'obj:thing' AND n = 5001");
      $out['mark'] = $m->row("SELECT by_whom, what, at FROM rita_self_mark WHERE item = ? AND action = 'approve'", [$rel]);
      $out['origin'] = RitaSelf::origin((string)$out['toldSource']);
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`));
    assert.deepEqual([o.auto, o.teacher, o.empty], [false, false, false], 'не супервизор не переносит');
    assert.deepEqual(o.afterAuto, ['self', 'self'], 'статус не изменился');
    assert.deepEqual(o.marks, ['propose', 'propose', 'propose'], 'предложение видно в журнале');
    assert.equal(o.claude, true);
    assert.deepEqual(o.after, ['confirmed', 'confirmed'], 'понятие на конце связи перенесено с ней');
    assert.equal(o.told, true);
    assert.equal(o.toldAgain, true, 'повторный перенос не портит источник');
    assert.equal(o.toldSource, 'approved:self:book:b:2');
    assert.equal(o.origin, 'книга');
    assert.equal(o.mark.by_whom, 'claude');
    assert.ok(o.mark.at);
    const what = JSON.parse(o.mark.what);
    assert.equal(what.why, 'проверено по книге');
    assert.equal(what.was.source, 'self:book:b:1', 'откуда — исходная строка');
    assert.match(file(dir, 'm-a', '20-learned-world.sql'), /книжное/);
    assert.doesNotMatch(file(dir, 'm-a', '20-learned-world.sql'), /учительское/);
    assert.match(file(dir, 'm-a', '30-learned-text.sql'), /Рассказ из книги/);
    assert.deepEqual(JSON.parse(machine(dir, 'm-b', seen)), [1, 1], 'другая машина получила только перенесённое');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('гипотезы по аналогии (L-133): отдельная таблица, в выгрузку и в чтение мышления не попадает', { skip }, () => {
  const sync = readFileSync('Rita/brain/infra/RitaSync.php', 'utf8');
  assert.doesNotMatch(sync, /rita_mask_hypothesis/, 'в общую память не выгружается');
  const grep = spawnSync('grep', ['-rl', 'rita_mask_hypothesis', 'Rita/brain'], { encoding: 'utf8' }).stdout.trim().split('\n').sort();
  assert.deepEqual(grep, ['Rita/brain/knowledge/weights/RitaGuess.php', 'Rita/brain/knowledge/weights/RitaMask.php'], 'читают только догадки');
});
