// Петля «Рита-ученица» (Rita/docs/90, D-508m): Рита пишет код петли из шифров и учится по главам механики у учителя-заглушки.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync, spawn, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

function loop(dir, teacher) {
  const out = execFileSync('php', ['-d', 'memory_limit=3072M', 'Rita/tools/learn-loop.php', '--rounds=1', `--base=${dir}/b.sqlite`, `--out=${dir}/out`, `--work=${dir}/work-${teacher.split(':').pop().split('/')[0]}`],
    { cwd: ROOT, env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_TEACHER_URL: teacher, RITA_TEACHER_TIMEOUT: '20' }, encoding: 'utf8', maxBuffer: 64 << 20, stdio: ['ignore', 'pipe', 'ignore'] });
  const m = out.match(/train ([\d.]+) -> ([\d.]+); exam ([\d.]+) -> ([\d.]+); control ([\d.]+) -> ([\d.]+); learned rows (\d+)/);
  assert.ok(m, out);
  return m.slice(1).map(Number);
}

test('Рита учится по главам: экзамен растёт, контроль не падает, без учителя — ничего не выдумывает', { skip: !hasPhp, timeout: 600000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-learn-'));
  const port = 18100 + Math.floor(Math.random() * 800);
  const stub = spawn('php', ['-S', `127.0.0.1:${port}`, 'Rita/tests/fixtures/learn/teacher-stub.php'], { cwd: ROOT, stdio: 'ignore' });
  try {
    // Ученица, которая главы ещё не знает: выученное прежде и перенесённое в постоянную память (99-physics-learned) убрано.
    execFileSync('php', ['-d', 'memory_limit=2048M', '-r', `putenv('RITA_AUTOSYNC=off'); require 'Rita/brain/core/think/RitaThink.php'; $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem'); foreach (['rita_phys_qty', 'rita_phys_unit', 'rita_phys_law', 'rita_phys_material'] as $t) $m->exec("DELETE FROM $t WHERE source LIKE 'learn:%'");`, dir], { cwd: ROOT, stdio: 'ignore' });
    await new Promise((r) => setTimeout(r, 800));
    const [trainA, trainB, examA, examB, ctrlA, ctrlB, rows] = loop(dir, `http://127.0.0.1:${port}/v1`);
    assert.ok(examB >= examA + 0.5, `экзамен ${examA} → ${examB}`);
    assert.ok(trainB > trainA, `учебные ${trainA} → ${trainB}`);
    assert.equal(ctrlB, ctrlA, 'контроль не сломан');
    assert.ok(rows >= 4, 'выученное выгружено для супервизора');
    const off = loop(dir, 'http://127.0.0.1:9/v1');
    assert.equal(off[1], off[0], 'без учителя учебные не меняются');
    assert.equal(off[6], 0, 'без учителя ничего не выучено');
  } finally { stub.kill(); rmSync(dir, { recursive: true, force: true }); }
});

test('Рита учится картине мира по главам: новые понятия отвечают на другие вопросы о них, контроль цел (раздел 4б)', { skip: !hasPhp, timeout: 600000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-learn-w-'));
  const port = 18100 + Math.floor(Math.random() * 800);
  const stub = spawn('php', ['-S', `127.0.0.1:${port}`, 'Rita/tests/fixtures/learn/teacher-stub.php'], { cwd: ROOT, stdio: 'ignore' });
  try {
    execFileSync('php', ['-d', 'memory_limit=2048M', '-r', `putenv('RITA_AUTOSYNC=off'); require 'Rita/brain/core/think/RitaThink.php'; $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem'); foreach (['rita_concept' => 'source', 'rita_essence' => 'source', 'rita_relation' => 'source', 'rita_domain_member' => 'source'] as $t => $c) $m->exec("DELETE FROM $t WHERE $c = 'world:geography/200'");`, dir], { cwd: ROOT, stdio: 'ignore' });
    // Ученица без перенесённого прежде (200-learned-landforms): иначе учить нечего.
    await new Promise((r) => setTimeout(r, 800));
    for (const mode of [['--kind=world', '--book=Rita/learn/geo'], ['--library=Rita/learn/geo']]) {
    // Второй проход — книга без задачника: вопросы составляет учитель, Рита отбирает и делит (D-512m).
    const out = execFileSync('php', ['-d', 'memory_limit=4096M', 'Rita/tools/learn-loop.php', ...mode, '--rounds=1', `--base=${dir}/b.sqlite`, `--out=${dir}/out`, `--work=${dir}/work${mode.length}`],
      { cwd: ROOT, env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_TEACHER_URL: `http://127.0.0.1:${port}/v1`, RITA_TEACHER_TIMEOUT: '20' }, encoding: 'utf8', maxBuffer: 64 << 20, stdio: ['ignore', 'pipe', 'ignore'] });
    const m = out.match(/train ([\d.]+) -> ([\d.]+); exam ([\d.]+) -> ([\d.]+); control ([\d.]+) -> ([\d.]+); learned (\d+)/);
    assert.ok(m, out);
    const [trainA, trainB, examA, examB, ctrlA, ctrlB, n] = m.slice(1).map(Number);
    assert.ok(trainB > trainA && examB >= examA + 0.6, `учебные ${trainA} → ${trainB}, экзамен ${examA} → ${examB}`);
    assert.equal(ctrlB, ctrlA, 'контроль не сломан');
    assert.ok(n >= 4, 'выученные понятия выгружены');
    }
  } finally { stub.kill(); rmSync(dir, { recursive: true, force: true }); }
});
