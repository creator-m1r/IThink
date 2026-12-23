// Спецификация ГОСТ 2.106 (RitaBomBuilder, ai-engineer/06 раздел 2.5, ai-engineer/17 раздел 4, CODEBASE-BLUEPRINT-40K
// №58): разделы документация → сборочные единицы → детали → стандартные изделия → материалы, номера позиций,
// масса основной надписи и сверка масс с телами B-Rep ΣρV. Настоящий вход — порт eng.eskd.
// Запуск: node --test Rita/tests/rita-eskd-release.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdirSync, rmSync } from 'node:fs';
import { createHash } from 'node:crypto';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { readPdf } from '../js/rita-pdf.mjs';
import { docxToText } from '../js/rita-docx.mjs';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

/** Запустить PHP с развёрнутой картиной мира; в $in — изделие, в результате — ответ $body. */
function phpRun(body, input) {
  const memDir = path.join(os.tmpdir(), `rita-eskd-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      $root = getcwd();
      require_once $root . '/Rita/brain/infra/RitaMemory.php';
      require_once $root . '/Rita/brain/competences/engineering/eskd/RitaBomBuilder.php';
      require_once $root . '/Rita/brain/competences/engineering/eskd/RitaCalcNote.php';
      require_once $root . '/Rita/brain/competences/engineering/eskd/RitaEskdRelease.php';
      require_once $root . '/Rita/brain/core/think/RitaThink.php';
      require_once $root . '/Rita/brain/ports/RitaPorts.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $in = json_decode(stream_get_contents(STDIN), true);
      $builder = new RitaBomBuilder($m);
      $ports = new RitaPorts($m);
      $out = null;
      ${body}
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root,
      input: JSON.stringify(input ?? null),
      encoding: 'utf8',
      maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_CONTRACTS: 'strict', RITA_MEMORY_DIR: memDir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

function near(actual, expected, tol, message) {
  assert.ok(Math.abs(actual - expected) <= tol, `${message}: получено ${actual}, ждали ${expected}`);
}

const RHO_STEEL = 7850;
const RHO_ALLOY = 7820;

/** Эталонное изделие: сборочный чертёж, стойка, ось и балка, подшипник и болты, электроды. */
const CRANE = {
  designation: 'КРН.00.000',
  name: 'Кран-укосина поворотная',
  mass_kg: 13.266,
  items: [
    { kind: 'document', designation: 'КРН.00.000 СБ', name: 'Сборочный чертёж', format: 'A1' },
    { kind: 'assembly', designation: 'КРН.01.000', name: 'Стойка поворотная' },
    { kind: 'part', designation: 'КРН.02.001', name: 'Ось шарнира', qty: 2, material: 'mat:40kh', bodies: [{ volume_mm3: 200000 }] },
    { kind: 'part', designation: 'КРН.02.002', name: 'Балка стрелы', qty: 1, material: 'mat:st3sp', bodies: [{ volume_mm3: 1000000 }] },
    { kind: 'standard', std_id: 'std:brg_6207', name: 'Подшипник ГОСТ 8338-75', qty: 2 },
    { kind: 'standard', std_id: 'std:bolt_m12x40_88', name: 'Болт ГОСТ 7798-70', qty: 8 },
    { kind: 'material', designation: 'Электроды Э42 ГОСТ 9467-75', name: 'Электроды Э42 ГОСТ 9467-75', mass_kg: 1.2 },
  ],
};

test('разделы: состав разложен по ГОСТ 2.106, позиции сквозные, материалы и документация без номера', { skip }, () => {
  const out = phpRun('$out = $builder->build($in);', CRANE);
  assert.equal(out.schema, 'rita-bom/1');
  assert.equal(out.designation, 'КРН.00.000');
  // Порядок и названия разделов — данные rita_draw_rule (bom.sections, bom.section.*).
  assert.deepEqual(out.sections.map((s) => s.code), ['documentation', 'assemblies', 'parts', 'standard', 'materials']);
  assert.deepEqual(out.sections.map((s) => s.title), ['документация', 'сборочные единицы', 'детали', 'стандартные изделия', 'материалы']);

  const pos = (d) => out.bom_rows.find((r) => r.designation === d).position;
  assert.equal(pos('КРН.00.000 СБ'), null, 'документация без номера позиции');
  assert.equal(pos('КРН.01.000'), 1, 'сборочная единица — позиция 1');
  assert.equal(pos('КРН.02.001'), 2);
  assert.equal(pos('КРН.02.002'), 3);
  // Покупные изделия: болт раньше подшипника (по алфавиту наименований), номера продолжаются.
  const bolts = out.bom_rows.filter((r) => r.section === 'standard').map((r) => r.position);
  assert.deepEqual(bolts, [4, 5]);
  assert.equal(out.bom_rows.find((r) => r.section === 'materials').position, null, 'материалы без номера позиции');
  assert.equal(out.bom_rows.length, 7, 'одна строка на часть');
  assert.equal(out.bom_rows.find((r) => r.designation === 'КРН.02.001').qty, 2);
  assert.equal(out.bom_rows.find((r) => r.section === 'standard' && r.name.startsWith('Болт')).standard, 'GOST 7798-70', 'стандарт покупного — из справочника');
});

test('массы: деталь — из тела B-Rep ΣρV, покупное — из справочника, сумма в основную надпись', { skip }, () => {
  const out = phpRun('$out = $builder->build($in);', CRANE);
  const axis = RHO_ALLOY * 200000 * 1e-9;   // ось: объём 200 000 мм³, сталь 40Х (7820 кг/м³) → 1,564 кг
  const beam = RHO_STEEL * 1000000 * 1e-9;  // балка: 1 000 000 мм³ → 7,85 кг
  near(out.mass.parts_kg, axis * 2 + beam, 1e-6, 'масса деталей');
  near(out.mass.standard_kg, 0.288 * 2 + 0.064 * 8, 1e-6, 'масса покупных из справочника');
  near(out.mass.materials_kg, 1.2, 1e-9, 'масса материалов');
  near(out.mass.brep_kg, axis * 2 + beam, 1e-6, 'масса тел B-Rep');
  near(out.mass.title_block_kg, axis * 2 + beam + 0.288 * 2 + 0.064 * 8 + 1.2, 1e-6, 'масса основной надписи');
  near(out.mass_check.declared_kg, 13.266, 1e-9, 'заявленная масса изделия из ТЗ');
  near(out.mass_check.deviation_pct, 0, 1e-6, 'заявленная масса совпала с расчётом');
  assert.equal(out.mass_check.ok, true, JSON.stringify(out.mass_check.offenders));
  assert.deepEqual(out.mass_check.offenders, []);

  const row = (d) => out.bom_rows.find((r) => r.designation === d);
  near(row('КРН.02.001').mass_kg, axis, 1e-6, 'масса оси в графе спецификации');
  near(row('КРН.02.002').mass_kg, beam, 1e-6, 'масса балки в графе спецификации');
  near(row('КРН.02.001').mass_kg * row('КРН.02.001').qty, axis * 2, 1e-6, 'масса оси по количеству');
});

test('сверка: заявленная масса детали расходится с телом B-Rep — нарушитель назван', { skip }, () => {
  const bad = JSON.parse(JSON.stringify(CRANE));
  bad.items = bad.items.map((i) => (i.designation === 'КРН.02.002' ? { ...i, mass_kg: 9.0 } : i));
  const out = phpRun('$out = $builder->build($in);', bad);
  assert.equal(out.mass_check.ok, false, 'расхождение сверх нормы не проходит');
  assert.equal(out.mass_check.offenders.length, 1);
  const o = out.mass_check.offenders[0];
  assert.equal(o.ref, 'КРН.02.002');
  near(o.brep_kg, RHO_STEEL * 1000000 * 1e-9, 1e-6, 'опорная масса — тело B-Rep');
  near(o.declared_kg, 9.0, 1e-9, 'заявленная масса детали');
  near(o.deviation_pct, Math.abs(9.0 - 7.85) / 7.85 * 100, 1e-3, 'расхождение в процентах');
  assert.ok(o.deviation_pct > out.mass_check.tolerance_pct, 'нарушитель выше нормы');
});

test('сверка: масса основной надписи против заявленной массы изделия', { skip }, () => {
  const bad = JSON.parse(JSON.stringify(CRANE));
  bad.mass_kg = 11.0; // заниженная масса изделия
  const out = phpRun('$out = $builder->build($in);', bad);
  assert.equal(out.mass_check.ok, false);
  assert.ok(out.mass_check.deviation_pct > out.mass_check.tolerance_pct, `расхождение ${out.mass_check.deviation_pct}`);
  assert.ok(out.issues.some((i) => i.code === 'total_mass_mismatch'), JSON.stringify(out.issues));
});

test('порядок покупных: по наименованию, затем по размеру; одинаковые обозначения сливаются', { skip }, () => {
  const asm = {
    designation: 'СБ.00.001',
    items: [
      { kind: 'standard', std_id: 'std:bolt_m12x40_88', name: 'Болт ГОСТ 7798-70', qty: 3 },
      { kind: 'standard', std_id: 'std:bolt_m8x30_88', name: 'Болт ГОСТ 7798-70', qty: 2 },
      { kind: 'standard', std_id: 'std:bolt_m8x30_88', name: 'Болт ГОСТ 7798-70', qty: 1 },
    ],
  };
  const out = phpRun('$out = $builder->build($in);', asm);
  const std = out.bom_rows.filter((r) => r.section === 'standard');
  assert.equal(std.length, 2, 'два разных типоразмера болтов');
  assert.deepEqual(std.map((r) => r.qty), [3, 3], 'М8: 2+1=3, М12: 3');
  assert.deepEqual(std.map((r) => r.position), [1, 2]);
  assert.deepEqual(std.map((r) => r.designation), ['', ''], 'у стандартного изделия графа обозначения пуста (ГОСТ 2.106)');
  assert.deepEqual(std.map((r) => r.standard), ['GOST 7798-70', 'GOST 7798-70'], 'стандарт из справочника');
  // М8 (посадочный размер 8) идёт раньше М12 (12) при равных наименовании и стандарте.
  near(std[0].mass_kg, 0.018, 1e-9, 'масса М8');
  near(std[1].mass_kg, 0.064, 1e-9, 'масса М12');
});

test('недостающие данные названы замечаниями, а не проглочены', { skip }, () => {
  const asm = {
    designation: 'СБ.00.002',
    items: [
      { kind: 'part', designation: 'СБ.05.001', name: 'Пластина без тела', qty: 1, material: 'mat:st3sp' },
      { kind: 'part', designation: 'СБ.05.002', name: 'Деталь из неизвестного', qty: 1, material: 'mat:nope', bodies: [{ volume_mm3: 1000 }] },
      { kind: 'standard', std_id: 'std:nope', name: 'Неизвестное изделие', qty: 1 },
    ],
  };
  const out = phpRun('$out = $builder->build($in);', asm);
  const codes = new Set(out.issues.map((i) => i.code));
  for (const c of ['part_without_brep', 'material_unknown', 'std_part_unknown']) assert.ok(codes.has(c), `нет замечания ${c}: ${[...codes]}`);
  assert.ok(out.issues.some((i) => i.code === 'material_unknown' && i.severity === 'error'), 'неизвестный материал — ошибка');
  assert.equal(out.mass_check.ok, false, 'без тела массу не подтвердить');
});

test('порт eng.eskd: настоящий вход ядра отдаёт rita-bom/1 по контракту', { skip }, () => {
  const out = phpRun('$out = $ports->port("eng.eskd")->call(["bom_items" => $in]);', CRANE);
  assert.equal(out.schema, 'rita-bom/1');
  assert.equal(out.sections.length, 5);
  assert.equal(out.mass_check.ok, true, JSON.stringify(out.mass_check));
  // Контракт в строгом режиме проверен самим портом (RITA_CONTRACTS=strict) — выход дошёл разобранным.
  assert.ok(out.bom_rows.length === 7 && out.bom_rows[0].section === 'documentation');
});

test('устойчивость: тот же состав даёт ту же спецификацию', { skip }, () => {
  const a = phpRun('$out = $builder->build($in);', CRANE);
  const b = phpRun('$out = $builder->build($in);', CRANE);
  assert.deepEqual(a.bom_rows, b.bom_rows, 'строки спецификации детерминированы');
  assert.deepEqual(a.sections.map((s) => s.code), b.sections.map((s) => s.code));
});

// Расчётно-пояснительная записка (RitaCalcNote, ai-engineer/06 §3, ai-engineer/17 §4, CODEBASE-BLUEPRINT-40K №59):
// rita-calc-note/1 — разделы, формулы с подстановками, эпюры inline-SVG и сводка норм. Настоящий вход — порт eng.eskd.

/** Задание с мощностью и высотой подъёма, выбранный вариант и расчёт рамы с двумя проверками и эпюрами вала. */
const NOTE = {
  assembly: { designation: 'КРН.00.000', name: 'Кран-укосина поворотная', mass_kg: 13.266 },
  bom: { designation: 'КРН.00.000', name: 'Кран-укосина поворотная', mass: { title_block_kg: 13.266 }, mass_check: { ok: true, deviation_pct: 0 } },
  spec: { spec: {
    targets: [
      { concept: 'obj:power', sym: 'P', val_si: 5500, unit: 'W', raw: '5,5 кВт', status: 'given' },
      { concept: 'obj:lift_height', sym: 'H', val_si: 2.2, unit: 'm', raw: '2,2 м', status: 'assumed' },
    ],
    bounds: [{ concept: 'obj:lift_height', op: '<=', val_si: 2.4, unit: 'm', raw: 'до 2,4 м' }],
  } },
  candidate: { candidates: [
    { id: 'B2', title: 'двутавр с подкосом', score: 0.82, why: 'меньше прогиб' },
    { id: 'B1', title: 'швеллер', score: 0.61, why: 'тяжелее' },
  ] },
  solver_results: [{
    checks: [
      { id: 'frame_deflection', kind: 'deflection', target_ref: 'frame', have: 3.2, limit: 5.0,
        safety_factor: 1.5625, required_safety: 1.0, passed: true, standard: 'sp20.13330.2016', formula_tex: 'delta_max <= [delta]' },
      { id: 'elem_0_mises', kind: 'stress_mises', target_ref: 'frame.element_0', have: 120.0, limit: 200.0,
        safety_factor: 1.6667, required_safety: 1.0, passed: false, standard: 'sp16.13330.2017/8.2.1', formula_tex: 'sigma_eq <= R_y gamma_c' },
    ],
    diagrams: { stations: [0, 100, 200], Mz: [0, 5000, 0], My: [], T: [30, 30, 30] },
  }],
};

test('записка: rita-calc-note/1 — разделы из данных, формулы с подстановками, нормы', { skip }, () => {
  const out = phpRun('$out = (new RitaCalcNote($m))->build($in);', NOTE);
  assert.equal(out.schema, 'rita-calc-note/1');
  assert.equal(out.designation, 'КРН.00.000');
  // Порядок и названия разделов — данные rita_draw_rule (calc.section.*).
  assert.deepEqual(out.sections.map((s) => s.code), ['input', 'scheme', 'energy', 'strength', 'chains', 'appendix']);
  assert.equal(out.sections[0].title, 'Техническое задание и исходные данные');
  assert.equal(out.sections[3].title, 'Прочностные, жёсткостные и ресурсные расчёты');
  assert.equal(out.sections[5].title, 'Сводная ведомость нормативных документов');

  // Формулы: исходный закон, подстановка с единицами и числом, запас, норма.
  const defl = out.formulas.find((f) => f.check_kind === 'deflection');
  assert.equal(defl.id, 'F1');
  assert.equal(defl.formula_tex, 'delta_max <= [delta]');
  assert.equal(defl.substitution, '5 мм / 3.2 мм = 1.5625', 'подстановка прогиба с единицами');
  assert.equal(defl.passed, true);
  assert.equal(defl.standard, 'sp20.13330.2016');
  const mises = out.formulas.find((f) => f.check_kind === 'stress_mises');
  assert.equal(mises.id, 'F2');
  assert.equal(mises.substitution, '200 МПа / 120 МПа = 1.6667', 'подстановка по Мизесу с единицами');
  assert.equal(mises.passed, false);

  // Сводка проверок: две проверки, одна пройдена, минимальный запас — прогиб.
  assert.deepEqual(out.checks_summary, { total: 2, passed: 1, failed: 1, min_safety: 1.5625 });
  assert.ok(out.issues.some((i) => i.code === 'check_failed' && i.severity === 'error' && i.ref === 'F2'), JSON.stringify(out.issues));

  // Разделы: исходные данные (2 величины + граница + масса), 2 варианта, энергетическая величина P.
  const input = out.sections[0].blocks.find((b) => b.kind === 'table');
  assert.equal(input.rows.length, 4, 'targets + bounds + масса');
  assert.deepEqual(input.columns, ['Величина', 'Значение', 'Единица', 'Источник']);
  const scheme = out.sections[1].blocks.find((b) => b.kind === 'table');
  assert.equal(scheme.rows.length, 2, 'два варианта');
  assert.equal(scheme.rows[0][0], 'двутавр с подкосом');
  const energy = out.sections[2].blocks.find((b) => b.kind === 'table');
  assert.deepEqual(energy.rows.map((r) => r[0]), ['P'], 'мощность — энергетическая величина');
  const assumption = out.sections[0].blocks.find((b) => b.kind === 'list');
  assert.ok(assumption.items.some((s) => s.startsWith('H = 2.2 m') && s.includes('принято допущением')), JSON.stringify(assumption.items));

  // Прочность: блоки расчёта ссылаются на формулы, эпюры Mz и T — inline-SVG.
  const strength = out.sections[3];
  assert.deepEqual(strength.blocks.filter((b) => b.kind === 'calc').map((b) => b.formula_id), ['F1', 'F2']);
  assert.equal(out.diagrams.length, 2, 'Mz и T');
  assert.deepEqual(out.diagrams.map((d) => d.kind), ['calc.diagram.mz', 'calc.diagram.t']);
  for (const d of out.diagrams) {
    assert.ok(d.svg.startsWith('<svg') && d.svg.includes('<polyline') && d.svg.endsWith('</svg>'), 'эпюра — inline-SVG');
  }
  assert.equal((out.diagrams[0].svg.match(/<circle/g) || []).length, 3, 'три точки эпюры Mz');

  // Приложение А: сводная ведомость — нормы записки и проверок.
  const stds = out.norms.map((n) => n.standard);
  assert.ok(stds.includes('ГОСТ 2.105-95'), 'норма записки');
  assert.ok(stds.includes('sp20.13330.2016'), 'норма проверки прогиба');
  assert.ok(stds.includes('sp16.13330.2017/8.2.1'), 'норма проверки прочности');
  assert.ok(typeof out.md === 'string' && out.md.includes('## Прочностные') && out.md.includes('<svg'), 'текст записки собран');
});

test('записка приходит через порт eng.eskd вместе со спецификацией', { skip }, () => {
  const portIn = { bom_items: CRANE, spec: NOTE.spec, candidate: NOTE.candidate, solver_results: NOTE.solver_results };
  const out = phpRun('$out = $ports->port("eng.eskd")->call(["bom_items" => $in["bom_items"], "spec" => $in["spec"], "candidate" => $in["candidate"], "solver_results" => $in["solver_results"]]);', portIn);
  assert.equal(out.schema, 'rita-bom/1');
  assert.ok(out.calc_note, 'записка встроена в выпуск');
  assert.equal(out.calc_note.schema, 'rita-calc-note/1');
  assert.equal(out.calc_note.sections.length, 6);
  assert.equal(out.calc_note.checks_summary.total, 2);
  assert.ok(typeof out.calc_note_md === 'string' && out.calc_note_md.includes('## Техническое задание'), 'текст записки отдан');
});

test('записка: без задания и расчёта недостающее названо замечаниями, а не проглочено', { skip }, () => {
  const bare = { assembly: { designation: 'СБ.00.003' }, bom: {} };
  const out = phpRun('$out = (new RitaCalcNote($m))->build($in);', bare);
  const codes = new Set(out.issues.map((i) => i.code));
  for (const c of ['spec_missing', 'candidate_missing', 'no_checks', 'energy_empty']) assert.ok(codes.has(c), `нет замечания ${c}: ${[...codes]}`);
  assert.equal(out.formulas.length, 0);
  assert.equal(out.diagrams.length, 0);
  assert.deepEqual(out.checks_summary, { total: 0, passed: 0, failed: 0, min_safety: null });
  assert.equal(out.sections.length, 6, 'структура записки сохраняется без данных');
  const strength = out.sections[3].blocks.find((b) => b.kind === 'text');
  assert.equal(strength.text, 'Расчёты не выполнялись');
});

test('устойчивость: та же записка собирается одинаково', { skip }, () => {
  const a = phpRun('$out = (new RitaCalcNote($m))->build($in);', NOTE);
  const b = phpRun('$out = (new RitaCalcNote($m))->build($in);', NOTE);
  assert.deepEqual(a.formulas, b.formulas);
  assert.deepEqual(a.diagrams, b.diagrams);
  assert.equal(a.md, b.md);
});

test('эпюра рамы: из усилий стержней собирается ступенчатая эпюра моментов', { skip }, () => {
  const frame = { assembly: { designation: 'РМА.00.001' }, solver_results: [{
    forces: [{ N: 10, M: [0, 100, 0], Q: [0, 0, 0] }, { N: -5, M: [0, 50, 0], Q: [0, 0, 0] }],
  }] };
  const out = phpRun('$out = (new RitaCalcNote($m))->build($in);', frame);
  assert.equal(out.diagrams.length, 1, 'одна эпюра моментов рамы');
  assert.equal(out.diagrams[0].kind, 'calc.diagram.m');
  assert.equal(out.diagrams[0].title, 'Эпюра изгибающих моментов');
  assert.equal((out.diagrams[0].svg.match(/<circle/g) || []).length, 2, 'по одной точке на стержень');
});

// Комплект выпуска (RitaEskdRelease, ai-engineer/06 §2.5, ai-engineer/17 §4, CODEBASE-BLUEPRINT-40K №58–59):
// чертёжный план и выгрузка ПЗ + СП + чертежей в PDF, DOCX, DXF и SVG. Настоящий вход — порт eng.eskd.

const RELEASE_BODY = `
  $bom = (new RitaBomBuilder($m))->build($in['bom_items']);
  $note = (new RitaCalcNote($m))->build(['assembly' => $in['bom_items'], 'bom' => $bom, 'spec' => $in['spec'] ?? null, 'candidate' => $in['candidate'] ?? null, 'solver_results' => $in['solver_results'] ?? null]);
  $out = (new RitaEskdRelease($m))->build(['bom' => $bom, 'calc_note' => $note, 'drawings' => $in['drawings'] ?? []]);`;

const RELEASE_IN = { bom_items: CRANE, spec: NOTE.spec, solver_results: NOTE.solver_results };

const rawBytes = (f) => (f.encoding === 'base64' ? Buffer.from(f.content, 'base64') : Buffer.from(f.content, 'utf8'));
const fileOf = (rel, doc, format) => rel.files.find((f) => f.doc_code === doc && f.format === format);
const pdfText = async (f) => {
  const r = await readPdf(rawBytes(f));
  return r.pages.map((p) => p.items.map((i) => i.str).join('')).join('\n');
};

test('комплект: чертёжный план из спецификации — сборочный и детальные листы, позиции, форматы', { skip }, () => {
  const rel = phpRun(RELEASE_BODY, RELEASE_IN);
  assert.equal(rel.schema, 'rita-eskd-release/1');
  assert.equal(rel.designation, 'КРН.00.000');
  // Название комплекта — данные rita_draw_rule (release.kit.title), а не строка PHP.
  assert.equal(rel.title, 'Комплект конструкторской документации');
  assert.deepEqual(rel.plan.map((s) => s.kind), ['assembly', 'part', 'part']);
  // Названия листов — данные release.doc.*.
  assert.equal(rel.plan[0].title, 'Сборочный чертёж');
  assert.equal(rel.plan[1].title, 'Чертёж детали');
  assert.equal(rel.plan[0].format, 'A1', 'сборочный — A1 по умолчанию');
  assert.deepEqual(rel.plan[0].positions, [1, 2, 3, 4, 5], 'позиции сборочного листа — из спецификации');
  assert.deepEqual(rel.plan.slice(1).map((s) => s.designation), ['КРН.02.001', 'КРН.02.002']);
  assert.deepEqual(rel.plan.slice(1).map((s) => s.format), ['A4', 'A4']);
  assert.deepEqual(rel.plan.map((s) => s.sheet), [1, 2, 3]);
  assert.equal(rel.plan[1].material, 'mat:40kh');
  near(rel.plan[1].mass_kg, RHO_ALLOY * 200000 * 1e-9, 1e-6, 'масса детали на листе');
  // Документы комплекта: два чертежа деталей, сборочный, спецификация и записка.
  assert.deepEqual(rel.documents.map((d) => d.code), ['assembly_drawing', 'detail_drawing', 'detail_drawing', 'specification', 'calc_note']);
  assert.equal(rel.documents[3].title, 'Спецификация');
  assert.equal(rel.documents[4].title, 'Пояснительная записка');
  assert.deepEqual(rel.totals, { drawings: 3, documents: 5, files: 13, sheets: 3, bytes: rel.totals.bytes });
  assert.ok(rel.totals.bytes > 0);
  // Непройденная проверка записки поднимается в комплект, остальных замечаний нет.
  assert.deepEqual(rel.issues.map((i) => i.code), ['note_checks_failed']);
});

test('комплект: файлы выгружены — чертежи SVG/DXF, СП и ПЗ в PDF/DOCX/HTML, отпечаток и размер', { skip }, () => {
  const rel = phpRun(RELEASE_BODY, RELEASE_IN);
  const formats = rel.files.map((f) => f.format);
  for (const fmt of ['svg', 'dxf', 'pdf', 'docx', 'html', 'md']) assert.ok(formats.includes(fmt), `нет выгрузки ${fmt}`);
  // Чертежи: по два файла на лист.
  assert.equal(rel.files.filter((f) => f.kind === 'drawing').length, 6);
  const svg = fileOf(rel, 'КРН.02.001-DET', 'svg');
  assert.ok(svg.content.startsWith('<svg') && svg.content.endsWith('</svg>'), 'чертёж — SVG');
  assert.ok(svg.content.includes('КРН.02.001') && svg.content.includes('Масса'), 'основная надпись заполнена');
  const dxf = fileOf(rel, 'КРН.02.001-DET', 'dxf');
  assert.ok(dxf.content.includes('$ACADVER') && dxf.content.includes('AC1009'), 'DXF R12');
  assert.ok(dxf.content.includes('ENTITIES') && dxf.content.includes('\nEOF'), 'секции DXF на месте');
  // Спецификация и записка: три и четыре файла.
  const spec = rel.files.filter((f) => f.doc_code === 'specification').map((f) => f.format);
  assert.deepEqual(spec, ['html', 'docx', 'pdf']);
  const note = rel.files.filter((f) => f.doc_code === 'calc_note').map((f) => f.format);
  assert.deepEqual(note, ['md', 'html', 'docx', 'pdf']);
  assert.ok(rawBytes(fileOf(rel, 'specification', 'pdf')).slice(0, 5).toString('latin1') === '%PDF-', 'заголовок PDF');
  assert.ok(rawBytes(fileOf(rel, 'specification', 'docx')).slice(0, 2).toString('latin1') === 'PK', 'DOCX — ZIP');
  // Размер и отпечаток каждого файла сходятся с содержимым.
  for (const f of rel.files) {
    const raw = rawBytes(f);
    assert.equal(f.bytes, raw.length, `размер ${f.name}`);
    assert.equal(f.sha256, createHash('sha256').update(raw).digest('hex'), `отпечаток ${f.name}`);
    assert.match(f.sha256, /^[0-9a-f]{64}$/);
  }
});

test('PDF комплекта читается обратно читателем PDF: обозначение и разделы без искажений', { skip }, async () => {
  const rel = phpRun(RELEASE_BODY, RELEASE_IN);
  const spec = await pdfText(fileOf(rel, 'specification', 'pdf'));
  assert.ok(spec.includes('КРН.00.000'), 'обозначение изделия');
  assert.ok(spec.includes('Спецификация'), 'название документа');
  assert.ok(spec.includes('документация') && spec.includes('стандартные изделия'), 'разделы спецификации');
  assert.ok(spec.includes('Обозначение') && spec.includes('Кол.'), 'графы таблицы');
  assert.ok(!/\uFFFD/.test(spec), 'нет символа замены');
  const note = await pdfText(fileOf(rel, 'calc_note', 'pdf'));
  assert.ok(note.includes('Пояснительная записка'), 'название записки');
  assert.ok(note.includes('Техническое задание и исходные данные'), 'раздел записки');
  assert.ok(note.includes('Формула') && note.includes('delta_max <= [delta]'), 'строка формулы-проверки');
});

test('DOCX комплекта читается обратно: текст спецификации и записки без искажений', { skip }, async () => {
  const rel = phpRun(RELEASE_BODY, RELEASE_IN);
  const spec = await docxToText(rawBytes(fileOf(rel, 'specification', 'docx')));
  assert.ok(spec.includes('КРН.00.000 Спецификация'), 'заголовок спецификации');
  assert.ok(spec.includes('документация') && spec.includes('стандартные изделия'), 'разделы');
  assert.ok(spec.includes('КРН.02.001') && spec.includes('Ось шарнира'), 'строка спецификации');
  const note = await docxToText(rawBytes(fileOf(rel, 'calc_note', 'docx')));
  assert.ok(note.includes('Пояснительная записка'), 'заголовок записки');
  assert.ok(note.includes('Прочностные, жёсткостные и ресурсные расчёты'), 'раздел прочности');
});

test('DXF чертежа: R12, слои ЕСКД и графика листа, позиции сборочного', { skip }, () => {
  const rel = phpRun(RELEASE_BODY, RELEASE_IN);
  const asm = fileOf(rel, 'КРН.00.000-SB', 'dxf').content;
  assert.ok(asm.startsWith('0\nSECTION\n2\nHEADER'), 'начало DXF');
  assert.ok(asm.includes('\nFRAME\n') && asm.includes('\nTITLE\n') && asm.includes('\nDIM\n'), 'слои ЕСКД');
  // Рамка листа: внешняя и внутренняя — 8 линий; позиции — по окружности на каждую.
  assert.equal((asm.match(/\nCIRCLE\n/g) || []).length, 5, 'окружности позиций');
  assert.ok(asm.includes('Сборочный чертёж'), 'в основную надпись попал вид листа');
});

test('комплект заданными листами: план и графика берутся как есть', { skip }, () => {
  const drawings = [{
    kind: 'part', designation: 'СБ.05.001', name: 'Ось', format: 'A3', scale: '1:2', material: 'mat:40kh', mass_kg: 1.5,
    entities: [{ type: 'circle', cx: 50, cy: 50, r: 10 }, { type: 'line', x1: 10, y1: 10, x2: 90, y2: 10 }, { type: 'text', x: 10, y: 40, h: 5, value: 'D20' }],
  }];
  const rel = phpRun(RELEASE_BODY, { bom_items: CRANE, drawings });
  assert.equal(rel.plan.length, 1, 'план — один заданный лист');
  assert.equal(rel.plan[0].format, 'A3');
  assert.equal(rel.plan[0].scale, '1:2');
  assert.equal(rel.plan[0].sheet, 1);
  const svg = fileOf(rel, 'СБ.05.001-DET', 'svg').content;
  assert.ok(svg.includes('cx="50"') && svg.includes('D20'), 'графика листа выгружена');
  const dxf = fileOf(rel, 'СБ.05.001-DET', 'dxf').content;
  assert.equal((dxf.match(/\nCIRCLE\n/g) || []).length, 1, 'окружность заданной графики');
});

test('комплект: неизвестный вид листа назван замечанием, план берётся из спецификации', { skip }, () => {
  const rel = phpRun(RELEASE_BODY, { bom_items: CRANE, drawings: [{ kind: 'bogus', designation: 'X' }] });
  assert.ok(rel.issues.some((i) => i.code === 'sheet_kind_unknown' && i.ref === 'X'), JSON.stringify(rel.issues));
  assert.deepEqual(rel.plan.map((s) => s.kind), ['assembly', 'part', 'part'], 'план из спецификации');
});

test('комплект устойчив: тот же выпуск даёт те же отпечатки файлов', { skip }, () => {
  const a = phpRun(RELEASE_BODY, RELEASE_IN);
  const b = phpRun(RELEASE_BODY, RELEASE_IN);
  assert.deepEqual(a.files.map((f) => f.sha256), b.files.map((f) => f.sha256));
  assert.deepEqual(a.files.map((f) => f.name), b.files.map((f) => f.name));
});

test('порт eng.eskd: запрошенный выпуск отдаёт комплект по контракту', { skip }, () => {
  const portIn = { bom_items: CRANE, spec: NOTE.spec, solver_results: NOTE.solver_results, release: { drawings: [] } };
  const out = phpRun('$out = $ports->port("eng.eskd")->call(["bom_items" => $in["bom_items"], "spec" => $in["spec"], "solver_results" => $in["solver_results"], "release" => $in["release"]]);', portIn);
  assert.equal(out.schema, 'rita-bom/1');
  assert.ok(out.release, 'комплект встроен в выпуск');
  assert.equal(out.release.schema, 'rita-eskd-release/1');
  assert.equal(out.release.totals.documents, 5);
  assert.equal(out.release.plan.length, 3);
  // Строгий режим контракта пройден самим портом (RITA_CONTRACTS=strict) — форма выпуска верна.
});

test('комплект: без спецификации и записки пробелы названы замечаниями, а не проглочены', { skip }, () => {
  const bare = phpRun(`$out = (new RitaEskdRelease($m))->build($in);`, { bom: {}, drawings: [] });
  const codes = new Set(bare.issues.map((i) => i.code));
  for (const c of ['no_drawings', 'bom_missing', 'spec_missing', 'calc_note_missing']) assert.ok(codes.has(c), `нет замечания ${c}: ${[...codes]}`);
  assert.equal(bare.plan.length, 0);
  assert.equal(bare.files.length, 0);
  assert.deepEqual(bare.totals, { drawings: 0, documents: 0, files: 0, sheets: 0, bytes: 0 });
  assert.equal(bare.title, 'Комплект конструкторской документации', 'структура комплекта сохраняется без данных');

  // Спецификация без записки: выгружается только СП.
  const noNote = phpRun(`$bom = (new RitaBomBuilder($m))->build($in['bom_items']); $out = (new RitaEskdRelease($m))->build(['bom' => $bom]);`, { bom_items: CRANE });
  assert.deepEqual(noNote.plan.map((s) => s.kind), ['assembly', 'part', 'part']);
  assert.equal(noNote.files.filter((f) => f.format === 'pdf').length, 1, 'только спецификация без записки');
  assert.ok(noNote.issues.some((i) => i.code === 'calc_note_missing' && i.severity === 'warn'));
});

// Приёмка комплекта ЕСКД (RitaEskdAcceptance, ai-engineer/06 §4, ai-engineer/17 §3–4, CODEBASE-BLUEPRINT-40K №58–59):
// контролёр листа и комплекта — документы, целостность файлов, позиции 1-в-1, масса ΣρV, наложения подписей,
// разомкнутость размерных цепей и нормы записки. Настоящий вход — порт eng.eskd.

const ACCEPT_BODY = `
  $bom = (new RitaBomBuilder($m))->build($in['bom_items']);
  $note = (new RitaCalcNote($m))->build(['assembly' => $in['bom_items'], 'bom' => $bom, 'spec' => $in['spec'] ?? null, 'solver_results' => $in['solver_results'] ?? null]);
  $bom['calc_note'] = $note;
  $release = (new RitaEskdRelease($m))->build(['bom' => $bom, 'calc_note' => $note, 'drawings' => $in['drawings'] ?? [], 'dimensions' => $in['dimensions'] ?? []]);
  $out = ['bom' => $bom, 'release' => $release, 'acceptance' => (new RitaEskdAcceptance($m))->check($bom, $release)];`;

const PASSING_CHECKS = [
  { id: 'F1', kind: 'deflection', target_ref: 'frame', have: 2.5, limit: 5.0, safety_factor: 2.0, required_safety: 1.0, passed: true, standard: 'sp20.13330.2016', formula_tex: 'delta_max <= [delta]' },
  { id: 'F2', kind: 'stress_mises', target_ref: 'frame.element_0', have: 100.0, limit: 200.0, safety_factor: 2.0, required_safety: 1.0, passed: true, standard: 'sp16.13330.2017/8.2.1', formula_tex: 'sigma_eq <= R_y gamma_c' },
];

const RHO = { 'mat:st3sp': 7850, 'mat:40kh': 7820, 'mat:20kh': 7850, 'mat:30khgsa': 7850, 'mat:20': 7850, 'mat:45': 7850, 'mat:d16t': 2800, 'mat:12kh18n10t': 7900, 'mat:amg6': 2640, 'mat:sch20': 7300, 'mat:sch25': 7300, 'mat:sch30': 7300 };
const STD_KG = { 'std:bolt_m8x30_88': 0.018, 'std:bolt_m10x40_88': 0.040, 'std:bolt_m12x40_88': 0.064, 'std:bolt_m16x50_88': 0.132, 'std:nut_m8_8': 0.006, 'std:nut_m10_8': 0.012, 'std:nut_m12_8': 0.018, 'std:washer_m8': 0.003, 'std:washer_m10': 0.006, 'std:washer_m12': 0.010, 'std:brg_6204': 0.106, 'std:brg_6205': 0.128, 'std:brg_6207': 0.288, 'std:key_14x9x45': 0.042, 'std:motor_air80a2': 20.0, 'std:motor_air90l4': 29.0 };

// Пятнадцать разных сборочных единиц: кран, редуктор, тележка, кантователь, конвейер, пресс, вентилятор, насос,
// рама, стенд, захват, поворотный стол, траверса, кронштейн, опора. Детали — с телами B-Rep, покупные — из
// справочника, материалы — с массой.
const FLEET = [
  { code: 'КРН.10.000', name: 'Кран-укосина поворотная', parts: [['КРН.10.001', 'Ось шарнира', 'mat:40kh', 120000, 2], ['КРН.10.002', 'Балка стрелы', 'mat:st3sp', 800000, 1]], std: [['std:brg_6207', 'Подшипник ГОСТ 8338-75', 2], ['std:bolt_m12x40_88', 'Болт ГОСТ 7798-70', 8]], mat: [['Электроды Э42 ГОСТ 9467-75', 1.2]] },
  { code: 'РДК.20.000', name: 'Редуктор цилиндрический', parts: [['РДК.20.001', 'Вал ведущий', 'mat:40kh', 150000, 1], ['РДК.20.002', 'Колесо зубчатое', 'mat:20kh', 90000, 1], ['РДК.20.003', 'Корпус', 'mat:sch20', 300000, 1]], std: [['std:brg_6207', 'Подшипник ГОСТ 8338-75', 2], ['std:key_14x9x45', 'Шпонка ГОСТ 23360-78', 1]], mat: [['Масло индустриальное', 0.4]] },
  { code: 'ТЛЖ.30.000', name: 'Тележка грузовая', parts: [['ТЛЖ.30.001', 'Рама', 'mat:st3sp', 400000, 1], ['ТЛЖ.30.002', 'Колесо', 'mat:45', 120000, 4]], std: [['std:brg_6204', 'Подшипник ГОСТ 8338-75', 4], ['std:bolt_m10x40_88', 'Болт ГОСТ 7798-70', 8], ['std:nut_m10_8', 'Гайка ГОСТ 5915-70', 8], ['std:washer_m10', 'Шайба ГОСТ 11371-78', 8]], mat: [['Грунт антикоррозийный', 0.6]] },
  { code: 'КНТ.40.000', name: 'Кантователь сборочный', parts: [['КНТ.40.001', 'Цапфа', 'mat:30khgsa', 200000, 1], ['КНТ.40.002', 'Станина', 'mat:st3sp', 500000, 1]], std: [['std:motor_air80a2', 'Электродвигатель АИР80А2', 1], ['std:bolt_m16x50_88', 'Болт ГОСТ 7798-70', 4]], mat: [['Смазка литиевая', 2.0]] },
  { code: 'КНВ.50.000', name: 'Конвейер ленточный', parts: [['КНВ.50.001', 'Станина', 'mat:st3sp', 600000, 1], ['КНВ.50.002', 'Ролик', 'mat:20', 150000, 6]], std: [['std:brg_6205', 'Подшипник ГОСТ 8338-75', 6], ['std:bolt_m8x30_88', 'Болт ГОСТ 7798-70', 12]], mat: [['Лента конвейерная', 0.9]] },
  { code: 'ПРС.60.000', name: 'Пресс гидравлический', parts: [['ПРС.60.001', 'Колонна', 'mat:40kh', 300000, 1], ['ПРС.60.002', 'Стол', 'mat:sch25', 700000, 1]], std: [['std:nut_m12_8', 'Гайка ГОСТ 5915-70', 4], ['std:washer_m12', 'Шайба ГОСТ 11371-78', 4]], mat: [['Масло гидравлическое', 1.5]] },
  { code: 'ВНТ.70.000', name: 'Вентилятор осевой', parts: [['ВНТ.70.001', 'Лопатка', 'mat:d16t', 80000, 3], ['ВНТ.70.002', 'Обечайка', 'mat:st3sp', 200000, 1]], std: [['std:motor_air90l4', 'Электродвигатель АИР90L4', 1], ['std:bolt_m8x30_88', 'Болт ГОСТ 7798-70', 8]], mat: [['Краска порошковая', 0.3]] },
  { code: 'НСН.80.000', name: 'Насос центробежный', parts: [['НСН.80.001', 'Корпус', 'mat:12kh18n10t', 100000, 1], ['НСН.80.002', 'Крышка', 'mat:sch20', 250000, 1]], std: [['std:brg_6204', 'Подшипник ГОСТ 8338-75', 2], ['std:key_14x9x45', 'Шпонка ГОСТ 23360-78', 1]], mat: [['Прокладка паронитовая', 0.5]] },
  { code: 'РМА.90.000', name: 'Рама привода', parts: [['РМА.90.001', 'Балка продольная', 'mat:st3sp', 900000, 1], ['РМА.90.002', 'Стойка', 'mat:st3sp', 250000, 2]], std: [['std:bolt_m16x50_88', 'Болт ГОСТ 7798-70', 12], ['std:nut_m12_8', 'Гайка ГОСТ 5915-70', 12], ['std:washer_m12', 'Шайба ГОСТ 11371-78', 12]], mat: [['Электроды сварочные', 2.5]] },
  { code: 'СТД.11.000', name: 'Стенд испытательный', parts: [['СТД.11.001', 'Плита', 'mat:45', 180000, 1], ['СТД.11.002', 'Кронштейн', 'mat:amg6', 60000, 1]], std: [['std:bolt_m10x40_88', 'Болт ГОСТ 7798-70', 6]], mat: [['Анкер химический', 0.8]] },
  { code: 'ЗХВ.12.000', name: 'Захват клещевой', parts: [['ЗХВ.12.001', 'Щека', 'mat:40kh', 60000, 2], ['ЗХВ.12.002', 'Палец', 'mat:d16t', 40000, 1]], std: [['std:bolt_m8x30_88', 'Болт ГОСТ 7798-70', 8], ['std:nut_m8_8', 'Гайка ГОСТ 5915-70', 8], ['std:washer_m8', 'Шайба ГОСТ 11371-78', 8]], mat: [['Смазка графитовая', 0.2]] },
  { code: 'СТЛ.13.000', name: 'Стол поворотный', parts: [['СТЛ.13.001', 'Основание', 'mat:sch30', 500000, 1], ['СТЛ.13.002', 'Червяк', 'mat:40kh', 110000, 1]], std: [['std:brg_6207', 'Подшипник ГОСТ 8338-75', 2], ['std:bolt_m12x40_88', 'Болт ГОСТ 7798-70', 8]], mat: [['Масло редукторное', 1.0]] },
  { code: 'ТРВ.14.000', name: 'Траверса грузозахватная', parts: [['ТРВ.14.001', 'Балка', 'mat:st3sp', 300000, 1], ['ТРВ.14.002', 'Проушина', 'mat:30khgsa', 90000, 2]], std: [['std:bolt_m16x50_88', 'Болт ГОСТ 7798-70', 4]], mat: [['Краска сигнальная', 1.1]] },
  { code: 'КРН.15.000', name: 'Кронштейн опорный', parts: [['КРН.15.001', 'Плита', 'mat:st3sp', 150000, 1], ['КРН.15.002', 'Ребро', 'mat:20', 50000, 2]], std: [['std:bolt_m10x40_88', 'Болт ГОСТ 7798-70', 4]], mat: [['Грунт эпоксидный', 0.3]] },
  { code: 'ОПР.16.000', name: 'Опора катковая', parts: [['ОПР.16.001', 'Корпус', 'mat:sch20', 350000, 1], ['ОПР.16.002', 'Ролик', 'mat:45', 80000, 2]], std: [['std:bolt_m12x40_88', 'Болт ГОСТ 7798-70', 6], ['std:nut_m12_8', 'Гайка ГОСТ 5915-70', 6]], mat: [['Смазка консистентная', 0.7]] },
];

/** Изделие флота: детали с телами, покупные из справочника, материалы; масса изделия — сумма расчётных масс. */
function fleetAssembly(p) {
  const items = [];
  let mass = 0;
  for (const [designation, name, material, volume, qty] of p.parts) {
    items.push({ kind: 'part', designation, name, qty, material, bodies: [{ volume_mm3: volume }] });
    mass += RHO[material] * volume * 1e-9 * qty;
  }
  for (const [std_id, name, qty] of p.std) {
    items.push({ kind: 'standard', std_id, name, qty });
    mass += STD_KG[std_id] * qty;
  }
  for (const [name, kg] of p.mat) {
    items.push({ kind: 'material', designation: name, name, mass_kg: kg });
    mass += kg;
  }
  return { designation: p.code, name: p.name, mass_kg: Number(mass.toFixed(6)), items };
}

/** Открытые размерные цепи каждого чертежа детали: дерево из двух рёбер на трёх торцах. */
function fleetDimensions(p) {
  const map = {};
  for (const [designation] of p.parts) {
    map[designation] = [{ from: 'n0', to: 'n1', value: 100 }, { from: 'n1', to: 'n2', value: 60 }];
  }
  return map;
}

test('приёмка: комплект по контракту полон — документы, файлы, позиции, масса, листы, цепи, нормы', { skip }, () => {
  const out = phpRun(ACCEPT_BODY, {
    bom_items: CRANE,
    spec: NOTE.spec,
    solver_results: [{ checks: PASSING_CHECKS, diagrams: { stations: [0, 100, 200], Mz: [0, 5000, 0], T: [30, 30, 30] } }],
    dimensions: { 'КРН.02.001': [{ from: 'n0', to: 'n1', value: 120 }, { from: 'n1', to: 'n2', value: 80 }] },
  });
  const acc = out.acceptance;
  assert.equal(acc.schema, 'rita-eskd-acceptance/1');
  assert.equal(acc.designation, 'КРН.00.000');
  assert.equal(acc.passed, true, JSON.stringify(acc.issues));
  assert.equal(acc.verdict, 'Комплект принят');
  assert.equal(acc.summary.checks, 7);
  assert.equal(acc.summary.failed, 0);
  assert.equal(acc.summary.errors, 0);
  assert.equal(acc.summary.warnings, 0);
  assert.deepEqual(acc.checks.map((c) => c.code), ['package', 'integrity', 'positions', 'mass', 'layout', 'chains', 'norms']);
  for (const c of acc.checks) assert.equal(c.ok, true, `${c.code}: ${JSON.stringify(c.issues)}`);
  // Проверено по существу, а не «на глаз»: 13 файлов, 3 листа, 5 позиций, 2 ребра размерной цепи.
  assert.equal(acc.summary.sheets, 3);
  assert.equal(acc.summary.files, 13);
  assert.equal(acc.summary.positions, 5);
  const byCode = Object.fromEntries(acc.checks.map((c) => [c.code, c]));
  assert.equal(byCode.integrity.checked, 13);
  assert.equal(byCode.layout.checked, 3);
  assert.equal(byCode.chains.checked, 2);
  assert.equal(byCode.chains.applicable, true);
  assert.equal(byCode.norms.checked, 2);
  assert.deepEqual(acc.issues, []);
});

test('приёмка: замкнутая размерная цепь, подменённый файл и потерянная позиция названы', { skip }, () => {
  const tamper = `
    $bom = (new RitaBomBuilder($m))->build($in['bom_items']);
    $release = (new RitaEskdRelease($m))->build(['bom' => $bom, 'dimensions' => $in['dimensions'] ?? []]);
    $release['plan'][0]['positions'] = array_values(array_filter($release['plan'][0]['positions'], fn($p) => $p !== 3));
    $release['files'][0]['sha256'] = str_repeat('0', 64);
    $out = (new RitaEskdAcceptance($m))->check($bom, $release);`;
  const closed = [{ from: 'n0', to: 'n1', value: 10 }, { from: 'n1', to: 'n2', value: 20 }, { from: 'n2', to: 'n0', value: 30 }];
  const acc = phpRun(tamper, { bom_items: CRANE, dimensions: { 'КРН.02.001': closed } });
  assert.equal(acc.passed, false);
  assert.equal(acc.verdict, 'Комплект не принят');
  const codes = new Set(acc.issues.map((i) => i.code));
  for (const c of ['closed_chain', 'file_corrupt', 'position_missing']) assert.ok(codes.has(c), `нет замечания ${c}: ${[...codes]}`);
  assert.ok(acc.summary.errors >= 3, JSON.stringify(acc.summary));
  const closedIssue = acc.issues.find((i) => i.code === 'closed_chain');
  assert.equal(closedIssue.severity, 'error');
  assert.equal(closedIssue.ref, 'КРН.02.001-DET');
  assert.equal(closedIssue.message, 'Размерная цепь замкнута');
  const missing = acc.issues.find((i) => i.code === 'position_missing');
  assert.equal(missing.ref, 'КРН.02.002', 'потеряна позиция 3 — балка стрелы');
  assert.equal(missing.detail.position, 3);
});

test('приёмка: порт eng.eskd при запросе выпуска отдаёт приёмку комплекта', { skip }, () => {
  const portIn = { bom_items: CRANE, spec: NOTE.spec, solver_results: [{ checks: PASSING_CHECKS }], release: { drawings: [] } };
  const out = phpRun('$out = $ports->port("eng.eskd")->call(["bom_items" => $in["bom_items"], "spec" => $in["spec"], "solver_results" => $in["solver_results"], "release" => $in["release"]]);', portIn);
  assert.equal(out.release.acceptance.schema, 'rita-eskd-acceptance/1');
  assert.equal(out.release.acceptance.passed, true, JSON.stringify(out.release.acceptance.issues));
  assert.equal(out.release.acceptance.summary.failed, 0);
});

test('полная приёмка комплекта ЕСКД на 15 сборочных единицах: 15 из 15 приняты', { skip }, () => {
  const inputs = FLEET.map((p, i) => ({
    bom_items: fleetAssembly(p),
    spec: { spec: { targets: [{ concept: 'obj:power', sym: 'P', val_si: 2000 + i * 300, unit: 'W', raw: `${(2000 + i * 300) / 1000} kW`, status: 'given' }], bounds: [] } },
    solver_results: [{ checks: PASSING_CHECKS, diagrams: { stations: [0, 100, 200], Mz: [0, 1000 + i * 100, 0], T: [10, 10, 10] } }],
    release: { drawings: [], dimensions: fleetDimensions(p) },
  }));
  const results = phpRun(`
    $out = [];
    foreach ($in as $one) {
      $r = $ports->port("eng.eskd")->call([
        "bom_items" => $one["bom_items"],
        "spec" => $one["spec"],
        "solver_results" => $one["solver_results"],
        "release" => $one["release"],
      ]);
      $out[] = ["designation" => $one["bom_items"]["designation"], "acceptance" => $r["release"]["acceptance"]];
    }`, inputs);

  assert.equal(results.length, 15, 'проверены все пятнадцать сборочных единиц');
  let sheets = 0, files = 0, positions = 0, chainEdges = 0;
  for (const { designation, acceptance: acc } of results) {
    assert.equal(acc.passed, true, `${designation}: ${JSON.stringify(acc.issues)}`);
    assert.equal(acc.summary.checks, 7, `${designation}: семь проверок`);
    assert.equal(acc.summary.failed, 0, `${designation}: провалов нет`);
    assert.equal(acc.summary.errors, 0, `${designation}: ошибок нет`);
    assert.equal(acc.summary.warnings, 0, `${designation}: предупреждений нет`);
    for (const c of acc.checks) assert.equal(c.ok, true, `${designation}/${c.code}: ${JSON.stringify(c.issues)}`);
    const byCode = Object.fromEntries(acc.checks.map((c) => [c.code, c]));
    assert.equal(byCode.positions.checked >= 2, true, `${designation}: позиции проверены`);
    assert.equal(byCode.layout.checked, acc.summary.sheets, `${designation}: каждый лист проверен на наложения`);
    assert.equal(byCode.chains.applicable, true, `${designation}: цепи проверены`);
    sheets += acc.summary.sheets;
    files += acc.summary.files;
    positions += acc.summary.positions;
    chainEdges += byCode.chains.checked;
  }
  // Пятнадцать комплектов вместе: у каждого сборочный лист A1, листы деталей A4, СП и ПЗ.
  assert.equal(results.map((r) => r.acceptance.summary.sheets).every((n) => n >= 3), true);
  assert.ok(sheets >= 45 && files >= 195 && positions >= 50, `сводно: листов ${sheets}, файлов ${files}, позиций ${positions}`);
  assert.equal(chainEdges, FLEET.reduce((n, p) => n + p.parts.length * 2, 0), 'по два ребра цепи на каждую деталь');

  // Устойчивость: повторная приёмка того же флота даёт те же приговоры и сводку.
  const again = phpRun(`
    $out = [];
    foreach ($in as $one) {
      $r = $ports->port("eng.eskd")->call([
        "bom_items" => $one["bom_items"],
        "spec" => $one["spec"],
        "solver_results" => $one["solver_results"],
        "release" => $one["release"],
      ]);
      $out[] = $r["release"]["acceptance"]["summary"];
    }`, inputs);
  assert.deepEqual(again, results.map((r) => r.acceptance.summary));
});

