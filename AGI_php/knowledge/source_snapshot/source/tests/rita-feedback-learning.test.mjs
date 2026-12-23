import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { DatabaseSync } from 'node:sqlite';
import { existsSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { reviewFeedbackRows, trainFeedback } from '../../Rita/tools/learn-feedback.mjs';

test('опыт: только явные исправления; повторы схлопываются, противоречия и плохой RCL не учатся', () => {
  const r = createRita(loadSnapshot()), out = reviewFeedbackRows([
    { request: 'Плита 100×60×8', score: -1, correction: 'box name=плита size=100,60,8' },
    { request: ' плита 100 × 60 × 8 ', score: -1, correction: 'box name=плита size=100,60,8' },
    { request: 'Плита 100×60×8', score: -1, correction: 'cylinder name=плита d=100 h=8' },
    { request: 'Исправить позже', score: -1, correction: 'not-a-command x=2' },
    { request: 'Верно', score: 1, correction: 'box size=1,1,1' },
  ], r);
  assert.equal(out.examples.length, 0); assert.equal(out.conflicts.length, 1); assert.equal(out.duplicates.length, 1); assert.equal(out.rejected.length, 1);
});

test('опыт: обучение на копии не ухудшает отложенный контроль', () => {
  const out = trainFeedback({ rows: [
    { request: 'Отверстие Ø10 на передней грани корпуса', score: -1, correction: 'hole d=10 face=front' },
    { request: 'Плита с 4 отверстиями Ø6 по углам', score: -1, correction: 'holes d=6 layout=corners count=4' },
  ] });
  assert.equal(out.ok, true, out.regressions?.map((x) => x.id).join(', '));
  assert.equal(out.before.passed, out.after.passed); assert.ok(out.learned); assert.equal(out.candidates.examples.length, 2);
});

test('CLI читает журнал только для чтения и записывает отдельный кандидат', () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-feedback-'));
  const dbPath = path.join(dir, 'experience.sqlite'), outPath = path.join(dir, 'candidate.json');
  try {
    const db = new DatabaseSync(dbPath);
    db.exec('CREATE TABLE ratings (id INTEGER PRIMARY KEY, request TEXT, score INTEGER, correction TEXT)');
    db.prepare('INSERT INTO ratings (request, score, correction) VALUES (?, ?, ?)').run('Пластина Ø12 в центре основания', -1, 'hole d=12');
    db.close();
    const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
    const output = execFileSync(process.execPath, ['Rita/tools/learn-feedback.mjs', '--db', dbPath, '--out', outPath], { cwd: root, encoding: 'utf8' });
    assert.equal(JSON.parse(output).ok, true);
    assert.equal(existsSync(outPath), true);
    assert.ok(JSON.parse(readFileSync(outPath, 'utf8')).learned);
    const readBack = new DatabaseSync(dbPath, { readOnly: true });
    assert.equal(readBack.prepare('SELECT COUNT(*) AS n FROM ratings').get().n, 1, 'источник не изменён');
    readBack.close();
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
