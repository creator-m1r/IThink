import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { existsSync, readFileSync, readdirSync, rmSync } from 'node:fs';
import { spawnSync } from 'node:child_process';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function runPhp(code) {
  const memDir = path.join(os.tmpdir(), `rita-audit-core-${process.pid}-${Date.now()}`);
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8',
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

test('спецификации Rita/ai-engineer на месте и все внутренние ссылки ведут на существующие файлы', () => {
  const dir = 'Rita/ai-engineer';
  const expected = [
    'README.md',
    '00-DIAGNOSIS-AND-TARGET.md',
    '01-DATA-GATES-AND-MEMORY.md',
    '02-TZ-UNDERSTANDING-AND-DIALOGUE.md',
    '03-GENERATIVE-SYNTHESIS.md',
    '04-UNIVERSAL-PHYSICS-SOLVERS.md',
    '05-SPATIAL-3D-ASSEMBLY-AND-DFM.md',
    '06-STANDARDS-AND-ESKD-RELEASE.md',
    '07-CHIEF-ENGINEER-LOOP.md',
    '08-BENCHMARKS-AND-ACCEPTANCE.md',
    '09-ALGORITHMS-AND-MATH-CORE.md',
    '10-DATABASE-AND-CONTRACTS-SCHEMA.md',
    '11-CODEBASE-BLUEPRINT-40K.md',
    '12-ROADMAP-AND-CONVEYOR-SPECS.md',
    '13-IMPL-LANGUAGE-AND-SPEC-ENGINE.md',
    '14-IMPL-SYNTHESIS-AND-SUPERPOSITION.md',
    '15-IMPL-PHYSICS-SOLVERS-COOKBOOK.md',
    '16-IMPL-BREP-CAD-AND-DFM-HANDS.md',
    '17-IMPL-ESKD-DRAWINGS-AND-REPORTS.md',
    '18-IMPL-CONVEYOR-PLAYBOOK-AND-TRAPS.md',
    '19-IMPL-SELF-LEARNING-BOOKS-AND-REVERSE.md',
    '20-IMPL-UI-MCP-AND-LIVE-UX.md',
    '21-IMPL-PERFORMANCE-DB-AND-PORTABILITY.md',
    '22-WORKED-EXAMPLES-END-TO-END.md',
    '23-FULL-PHASE-TASKS-CATALOGUE-F2-F7.md',
    '24-MIND-UPGRADE-ARCHITECTURE.md',
    '25-CONSCIOUSNESS-V2-GLOBAL-WORKSPACE.md',
    '26-AUTONOMOUS-DECISION-MAKING.md',
    '27-DIGITAL-LAB-AND-THOUGHT-EXPERIMENTS.md',
    '28-IMPL-CONSCIOUSNESS-AND-DECISION-CODE.md',
    '29-MASTER-MAP-OF-DEVELOPMENT.md',
  ];
  for (const f of expected) assert.ok(existsSync(path.join(dir, f)), `Отсутствует ${dir}/${f}`);
  const index = readFileSync(path.join(dir, 'README.md'), 'utf8');
  for (const f of expected.slice(1)) assert.ok(index.includes(`(${f})`), `README без ссылки на ${f}`);

  for (const f of readdirSync(dir).filter((x) => x.endsWith('.md'))) {
    const file = path.join(dir, f);
    const clean = readFileSync(file, 'utf8').replace(/```[\s\S]*?```/g, '');
    for (const m of clean.matchAll(/\]\(([^)\s]+)\)/g)) {
      const href = m[1].split('#')[0];
      if (!href || /^[a-z]+:/i.test(href)) continue;
      const target = path.normalize(path.join(dir, href));
      assert.ok(existsSync(target), `${file}: битая ссылка ${m[1]} → ${target}`);
    }
  }
});

test('аудит D-422m: формальная математика, единицы со степенью м^2, словарные существительные и однородные даты в RitaKnow', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/think/RitaThink.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $t = new RitaThink($m);
    $res = [];
    foreach ([
      ['s1', 'Докажи или опровергни: сумма двух нечётных чисел делится на 2.'],
      ['s1', 'Верно ли, что любое простое число нечётно?'],
      ['s1', 'Какое давление оказывает сила 600 Н на площадь 0,2 м^2?'],
      ['s1', 'Что такое пищевая реторта?'],
      ['s2', 'Прочитай текст: Христиан Гюйгенс родился в Гааге в 1629 году и умер в 1695 году. Нидерландский физик и математик изобрёл маятниковые часы в 1656 году и сформулировал волновой принцип света.'],
      ['s2', 'Сколько лет прожил Христиан Гюйгенс?'],
      ['s2', 'Прочитай текст: Роберт Гук родился в 1635 году и умер в 1703 году. Английский естествоиспытатель открыл закон упругости.'],
      ['s2', 'Были ли Христиан Гюйгенс и Роберт Гук современниками?'],
      ['s2', 'Прочитай текст: Христиан Гюйгенс родился в 1631 году. Сколько лет прожил Христиан Гюйгенс?'],
    ] as [$s, $q]) {
      $res[] = $t->think($s, $q)['reply'];
    }
    $w = new RitaWorld($m, new RitaTrace());
    $toiletPart = array_column($w->relations('obj:public_toilet', 'part_of', true), 'obj');
    $humanParts = array_column($w->relations('obj:human', 'has_part', true), 'obj');
    echo json_encode([
      'replies' => $res,
      'toiletPartOfBuilding' => in_array('obj:building', $toiletPart, true),
      'studentPartOfHuman' => in_array('obj:student', $humanParts, true),
    ], JSON_UNESCAPED_UNICODE);
  `);

  assert.match(out.replies[0], /^Верно: доказано перебором всех остатков\./);
  assert.match(out.replies[1], /^Неверно\. Контрпример: p = 2/);
  assert.match(out.replies[2], /3000 Па/);
  assert.doesNotMatch(out.replies[3], /ретортна/i);
  assert.match(out.replies[4], /умер в 1695 году/);
  assert.match(out.replies[4], /физик сформулировал волновой принцип света/);
  assert.match(out.replies[5], /66 лет/);
  assert.match(out.replies[7], /современники: годы жизни пересекаются/);
  assert.match(out.replies[8], /источники расходятся — год рождения/);
  assert.equal(out.toiletPartOfBuilding, false, 'вид здания не должен возвращаться как часть здания');
  assert.equal(out.studentPartOfHuman, false, 'вид человека не должен возвращаться как часть человека');
});
