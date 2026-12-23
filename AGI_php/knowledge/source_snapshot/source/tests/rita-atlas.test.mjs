// Рита учится по атласу чертежей (D-308r): признаки листа → шаги навыков → построение на ядре → опыт с пробелами.
// Запуск: node --test Rita/tests/rita-atlas.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { readFileSync, mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { stepOf, sizeMatch, tryDrawing, openExperience } from '../tools/atlas-run.mjs';
import { createRita } from '../js/rita.mjs';
import { stripOf } from '../js/rita-compile.mjs';
import { loadSnapshot } from '../tools/eval.mjs';

const skills = JSON.parse(readFileSync('Rita/kb/atlas/skills.json', 'utf8')).skills;

test('атлас: навык даёт шаг, нехватка поля — пробел', () => {
  assert.equal(stepOf(skills.plate, { L: 10, W: 20, t: 3 }, 'плита').step, 'box name=плита size=10,20,3');
  assert.equal(stepOf(skills.plate, { L: 10, W: 20 }, 'плита').missing, 't');
  assert.equal(sizeMatch([130, 84, 15], [84, 130, 15]), true, 'габарит сверяется без учёта порядка сторон');
  assert.equal(sizeMatch([84, 130, 3], [84, 130, 15]), false);
});

test('атлас: деталь строится шаг за шагом, не вышедшее — пробел, опыт пишется', { timeout: 300000 }, async () => {
  const rita = createRita(loadSnapshot());
  const t = await tryDrawing({ id: 't1', name: 'плита', features: [
    { kind: 'plate', L: 100, W: 60, t: 4 },
    { kind: 'holes', d: 8, n: 2, points: '20,30;80,30' },
    { kind: 'unknown_bend' },
  ], expect: { size: [100, 60, 4] } }, { rita, skills });
  assert.deepEqual(t.steps.map((s) => s.status), ['built', 'built', 'no_skill']);
  assert.equal(t.sizeOk, true);
  assert.equal(t.gaps[0].feature, 'unknown_bend');
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-atlas-'));
  try {
    const db = openExperience(path.join(dir, 'e.sqlite'));
    assert.ok(db.prepare("SELECT name FROM sqlite_master WHERE name IN ('tries', 'gaps')").all().length === 2);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('атлас: сечение гнутого листа — полоса вокруг средней линии, стыки «в ус»', () => {
  const s = stripOf([[0, 0], [30, 0], [30, 20]], 2);
  assert.equal(s.length, 6);
  const area = Math.abs(s.reduce((a, p, i) => { const q = s[(i + 1) % s.length]; return a + p[0] * q[1] - q[0] * p[1]; }, 0)) / 2;
  assert.ok(Math.abs(area - 50 * 2) < 1e-9, `площадь сечения = длина средней линии × толщина: ${area}`);
});

test('атлас: гнутый профиль и кольцевой сектор строятся навыками', { timeout: 300000 }, async () => {
  const rita = createRita(loadSnapshot());
  const p = await tryDrawing({ id: 't2', name: 'деталь_а', features: [{ kind: 'bent_profile', path: '1,1;1,39;39,39', t: 2, length: 100 }], expect: { size: [39, 39, 100] } }, { rita, skills });
  assert.deepEqual([p.score, p.sizeOk], [1, true]);
  assert.ok(Math.abs(p.volume - 76 * 2 * 100) < 1e-6, `объём уголка ${p.volume}`);
  const r = await tryDrawing({ id: 't3', name: 'кольцо', features: [{ kind: 'ring_sector', r_in: 50, r_out: 100, angle: 90, t: 3 }], expect: { size: [100, 100, 3] } }, { rita, skills });
  assert.deepEqual([r.score, r.sizeOk], [1, true]);
});
