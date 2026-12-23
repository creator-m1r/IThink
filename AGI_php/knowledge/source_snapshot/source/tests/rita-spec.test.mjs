import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;
const hasNode = spawnSync('node', ['-v'], { encoding: 'utf8' }).status === 0;
const PHRASES = [
  'Редуктор с 1500 на 300, 5,5 кВт',
  'Бункер на 20 т/ч, объём 3 м3',
  'Наклон питателя 15 градусов, длина 2000 мм',
  'Питатель на 20 т/ч, длина 3000',
  'Бункер 5 м3 и питатель длиной 2 м',
];

function phpSpec() {
  const memDir = path.join(os.tmpdir(), `rita-spec-${process.pid}-${Date.now()}`);
  const code = `
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/competences/engineering/spec/RitaSpec.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $spec = new RitaSpec($mem);
    $out = [];
    foreach (json_decode(getenv('PHRASES'), true) as $q) $out[] = $spec->understand($q);
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, PHRASES: JSON.stringify(PHRASES) }, timeout: 120000,
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

function runPhp2() {
  const memDir = path.join(os.tmpdir(), `rita-spec2-${process.pid}-${Date.now()}`);
  const phrases = ['Питатель длиной до 2 м', 'Питатель длиной 2000 мм', 'Питатель на не менее 20 т/ч', 'Наклон питателя не более 15 градусов', 'Питатель длиной от 2 до 3 м'];
  const code = `
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/competences/engineering/spec/RitaSpec.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $spec = new RitaSpec($mem);
    $out = [];
    foreach (json_decode(getenv('PHRASES'), true) as $q) $out[] = ['q' => $q, 'u' => $spec->understand($q)];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, PHRASES: JSON.stringify(phrases) }, timeout: 120000,
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

function jsSpec() {
  const code = `
    import { loadSnapshot } from './Rita/tools/eval.mjs';
    import { createDesigner } from './Rita/js/rita-designer.mjs';
    const d = createDesigner(loadSnapshot());
    const out = JSON.parse(process.env.PHRASES).map((q) => d.understand(q));
    console.log(JSON.stringify(out));
  `;
  const r = spawnSync('node', ['--input-type=module', '-e', code], { cwd: process.cwd(), encoding: 'utf8', env: { ...process.env, PHRASES: JSON.stringify(PHRASES) }, timeout: 120000 });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

const near = (a, b) => Math.abs(Number(a) - Number(b)) <= 1e-6 * Math.max(1, Math.abs(Number(a)), Math.abs(Number(b)));

test('понимание ТЗ в PHP: область, величины и совпадение с общим кодом страницы', { skip: !hasPhp || !hasNode }, () => {
  const php = phpSpec();
  const js = jsSpec();
  // 1. Известные случаи: область и ключевые величины.
  assert.equal(php[0].domain, 'gearbox_cyl');
  assert.equal(php[0].given.rpm_in, 1500);
  assert.equal(php[0].given.rpm_out, 300);
  assert.equal(php[0].given.power, 5.5);
  assert.equal(php[1].domain, 'hopper');
  assert.equal(php[1].given.volume, 3);
  assert.equal(php[2].domain, 'feeder');
  assert.equal(php[2].given.inclination, 15);
  assert.equal(php[2].given.length, 2000);

  // 2. Совпадение с JS на всех фразах: одна база — один ответ.
  for (let i = 0; i < PHRASES.length; i++) {
    assert.equal(php[i]?.domain ?? null, js[i]?.domain ?? null, `область: ${PHRASES[i]}`);
    const a = php[i]?.given ?? {}, b = js[i]?.given ?? {};
    assert.deepEqual(Object.keys(a).sort(), Object.keys(b).sort(), `величины: ${PHRASES[i]}`);
    for (const k of Object.keys(a)) assert.ok(near(a[k], b[k]), `${PHRASES[i]}: ${k} — ${a[k]} и ${b[k]}`);
  }

  // 3. Границы: «до» и «не менее» — предел, а не точное значение; точное число остаётся в given.
  const bounds = runPhp2();
  assert.deepEqual(bounds.map((x) => [x.u.domain, x.u.bounds.map((b) => [b.var, b.op, b.value]).sort()]), [
    ['feeder', [['length', '<=', 2000]]],
    ['feeder', []],
    ['feeder', [['capacity', '>=', 20000]]],
    ['feeder', [['inclination', '<=', 15]]],
    ['feeder', [['length', '<=', 3000], ['length', '>=', 2000]]],
  ]);
  assert.equal(bounds[4].u.bounds.length, 2, 'пара «от A до B» — ровно две границы, без дублей');
  assert.deepEqual(bounds[1].u.given, { length: 2000 }, 'точное число — в given, не в bounds');
});
