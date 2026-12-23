import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

// Разбор инженерного задания (f2-2-1): таблицы rita_spec_cue и rita_env_requirement, порт eng.spec и его контракт.
const CASES = [
  { text: 'Редуктор с 1500 на 300, 5,5 кВт' },
  { text: 'Насос для воды на улице, подача 15 т/ч' },
  { text: 'Редуктор мощностью 7 кВт', session: 0 },
  { text: 'Питатель длиной до 2 м' },
  { text: 'Насос в морской среде, подача 15 т/ч' },
];

function runPhp(cases) {
  const memDir = path.join(os.tmpdir(), `rita-engspec-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  const code = `
    putenv('RITA_AUTOSYNC=off');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $out = ['counts' => [
      'cue' => (int)$mem->value('SELECT COUNT(*) FROM rita_spec_cue'),
      'env' => (int)$mem->value('SELECT COUNT(*) FROM rita_env_requirement'),
      'exec' => (int)$mem->value("SELECT COUNT(*) FROM rita_exec_env WHERE source = 'f2-2-1'"),
    ]];
    $res = [];
    foreach (json_decode(getenv('CASES'), true) as $i => $c) {
      $in = ['text' => $c['text']];
      if (array_key_exists('session', $c)) $in['session_spec'] = $res[$c['session']]['spec'] ?? null;
      $res[$i] = $ports->port('eng.spec')->call($in);
    }
    $out['res'] = $res;
    $out['contract'] = RitaContract::check('eng.spec', $res[0]);
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, CASES: JSON.stringify(cases) }, timeout: 120000,
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

const near = (a, b) => Math.abs(Number(a) - Number(b)) <= 1e-6 * Math.max(1, Math.abs(Number(a)), Math.abs(Number(b)));
const target = (spec, sym) => (spec.targets || []).find((t) => t.sym === sym);
const bound = (spec, sym, op) => (spec.bounds || []).find((b) => b.sym === sym && b.op === op);

test('движок ТЗ: таблицы, порт eng.spec, rita-spec/1, среда и дополнение сеанса', { skip: !hasPhp }, () => {
  const out = runPhp(CASES);

  // 1. Таблицы-данные развёрнуты: обороты, требования сред и сами среды на месте.
  assert.ok(out.counts.cue >= 20, `rita_spec_cue: ${out.counts.cue}`);
  assert.ok(out.counts.env >= 12, `rita_env_requirement: ${out.counts.env}`);
  assert.ok(out.counts.exec >= 5, `rita_exec_env (f2-2-1): ${out.counts.exec}`);

  // 2. Выход порта держит контракт eng.spec.
  assert.deepEqual(out.contract, []);

  // 3. Редуктор: форма rita-spec/1, область, величины в СИ (кВт → Вт), понятия слотов.
  const r0 = out.res[0];
  assert.equal(r0.spec.schema, 'rita-spec/1');
  assert.equal(r0.spec.domain_match, 'gearbox_cyl');
  assert.equal(target(r0.spec, 'power').concept, 'obj:power');
  assert.ok(near(target(r0.spec, 'power').val_si, 5500), 'кВт переведены в Вт');
  assert.equal(target(r0.spec, 'power').raw, '5.5 кВт');
  assert.equal(target(r0.spec, 'rpm_in').concept, 'obj:rpm');
  assert.ok(near(target(r0.spec, 'rpm_in').val_si, 1500));
  assert.equal(r0.spec.environment, null);
  assert.ok(r0.explained.includes('obj:power'));

  // 4. Среда: «на улице» → exec:outdoor и инженерные требования из rita_env_requirement.
  const r1 = out.res[1];
  assert.equal(r1.spec.environment.id, 'exec:outdoor');
  const ip = r1.spec.environment.derived_reqs.find((q) => q.code === 'ip_rating');
  assert.equal(ip.op, '>=');
  assert.equal(ip.val, 'IP54');
  assert.equal(ip.standard, 'ГОСТ 14254-2015');
  assert.ok(r1.explained.includes('exec:outdoor'));

  // 5. Дополнение сеанса: новая реплика переопределяет мощность, прежние величины остаются.
  const r2 = out.res[2];
  assert.equal(r2.spec.domain_match, 'gearbox_cyl');
  assert.ok(near(target(r2.spec, 'power').val_si, 7000), 'мощность переопределена');
  assert.ok(near(target(r2.spec, 'rpm_in').val_si, 1500), 'прежняя величина сохранена');
  assert.equal((r2.spec.targets || []).filter((t) => t.sym === 'power').length, 1, 'без дублей мощности');

  // 6. Граница: «до 2 м» — предел в СИ (мм → м), а не точная величина.
  const r3 = out.res[3];
  assert.equal(bound(r3.spec, 'length', '<=').concept, 'obj:length');
  assert.ok(near(bound(r3.spec, 'length', '<=').val_si, 2), '2000 мм → 2 м');
  assert.equal(bound(r3.spec, 'length', '<=').hard, true);
  assert.equal((r3.spec.targets || []).length, 0, 'предел не попадает в целевые величины');

  // 7. Вторая среда: морская — требования rita_env_requirement (защита, коррозия, материал) выводятся целиком.
  const r4 = out.res[4];
  assert.equal(r4.spec.domain_match, 'pump_unit');
  assert.equal(r4.spec.environment.id, 'exec:marine');
  const ip4 = r4.spec.environment.derived_reqs.find((q) => q.code === 'ip_rating');
  assert.equal(ip4.op, '>=');
  assert.equal(ip4.val, 'IP56');
  assert.equal(ip4.standard, 'ГОСТ 14254-2015');
  const corr4 = r4.spec.environment.derived_reqs.find((q) => q.code === 'corrosion_group');
  assert.equal(corr4.val, '3');
  assert.equal(r4.spec.environment.derived_reqs.find((q) => q.code === 'material').val, 'mat:12x18n10t');
  assert.ok(r4.explained.includes('exec:marine'));
});

// f2-2-2: величины в СИ по оборотам, границы «от A до B» / «не менее», исходная запись и патч сеанса.
const CASES2 = [
  { text: 'Насос подача 15 т/ч, напор не менее 20 м' },
  { text: 'Питатель длиной от 2 до 5 м' },
  { text: 'Редуктор с 1500 на 300, 5,5 кВт' },
  { text: 'длина не более 6 м', session: 2 },
  { text: 'Насос подача 15 т/ч', session: 2 },
];

test('движок ТЗ: СИ по оборотам, границы и патч сеанса', { skip: !hasPhp }, () => {
  const out = runPhp(CASES2);

  // 1. «подача 15 т/ч» без переменной области: оборот rita_spec_cue даёт величину в СИ (т/ч → кг/с).
  const r0 = out.res[0];
  assert.equal(r0.spec.domain_match, 'pump_unit');
  const flow = target(r0.spec, 'obj:mass_flow');
  assert.ok(flow, 'подача извлечена по обороту');
  assert.ok(near(flow.val_si, 4.166666666666667), '15 т/ч → 4,1667 кг/с');
  assert.equal(flow.unit, 'кг/с');
  assert.equal(flow.raw, '15 т/ч', 'исходная запись сохранена');
  const head = bound(r0.spec, 'obj:head', '>=');
  assert.ok(head, 'напор не менее 20 м — нижняя граница');
  assert.ok(near(head.val_si, 20));
  assert.equal(head.raw, '20 м');

  // 2. Пара «от A до B»: две границы, исходные записи, в целевые величины не попадает.
  const r1 = out.res[1];
  assert.ok(near(bound(r1.spec, 'length', '>=').val_si, 2));
  assert.ok(near(bound(r1.spec, 'length', '<=').val_si, 5));
  assert.equal(bound(r1.spec, 'length', '>=').raw, '2 м');
  assert.equal(bound(r1.spec, 'length', '<=').raw, '5 м');
  assert.equal((r1.spec.targets || []).length, 0);

  // 3. Патч сеанса: новая граница добавляется, прежние величины и цель сохраняются.
  const r3 = out.res[3];
  assert.equal(r3.spec.domain_match, 'gearbox_cyl');
  assert.ok(near(target(r3.spec, 'power').val_si, 5500), 'мощность сохранена');
  assert.ok(near(target(r3.spec, 'rpm_in').val_si, 1500), 'частота сохранена');
  assert.ok(near(bound(r3.spec, 'obj:length', '<=').val_si, 6), 'новая граница длины');
  assert.equal(r3.spec.goal.obj, 'obj:power', 'цель остаётся мощностью');

  // 4. Смена области — новое задание: величины прежней области не переносятся.
  const r4 = out.res[4];
  assert.equal(r4.spec.domain_match, 'pump_unit');
  assert.equal(target(r4.spec, 'power'), undefined, 'мощность редуктора не перенесена');
  assert.equal(target(r4.spec, 'rpm_in'), undefined, 'частота редуктора не перенесена');
  assert.ok(near(target(r4.spec, 'obj:mass_flow').val_si, 4.166666666666667));
});

// f2-2-3: свойства рабочего вещества из rita_measure, пищевой класс, наследование требований среды exec:*.
const CASES3 = [
  { text: 'Питатель для сухого зерна, подача 15 т/ч' },
  { text: 'Насос для воды на улице, подача 15 т/ч' },
  { text: 'Питатель для песка, подача 15 т/ч' },
  { text: 'Питатель для сухого зерна, подача 15 т/ч' },
  { text: 'длина до 6 м', session: 3 },
];

test('движок ТЗ: свойства вещества из rita_measure и требования среды', { skip: !hasPhp }, () => {
  const out = runPhp(CASES3);

  // 1. Зерно: свойства подтянуты из rita_measure точной дробью, с источником-ссылкой.
  const r0 = out.res[0];
  assert.equal(r0.spec.substance, 'obj:grain');
  const bd = r0.spec.substance_props.bulk_density;
  assert.equal(bd.val, 750);
  assert.equal(bd.unit, 'кг/м³');
  assert.equal(bd.source, 'rita_measure:obj:grain|bulk_density');
  assert.equal(r0.spec.substance_props.repose_angle.val, 30);
  assert.equal(r0.spec.substance_props.moisture_storage.val, 14);
  assert.ok(r0.explained.includes('obj:grain'));
  assert.deepEqual(out.contract, [], 'контракт с веществом держится');

  // 2. Пищевое вещество (food_grade): требование нержавеющей стали и санитарных уплотнений.
  assert.equal(r0.spec.environment.id, 'subst:food_grade');
  const mat = r0.spec.environment.derived_reqs.find((q) => q.code === 'material');
  assert.equal(mat.val, 'mat:12x18n10t');
  assert.equal(mat.standard, 'ГОСТ 5632-2014');
  assert.ok(r0.spec.environment.derived_reqs.some((q) => q.code === 'seal' && q.val === 'sanitary'));

  // 3. Вода в среде улицы: свойства воды и требования exec:outdoor с наследованием от поверхности Земли.
  const r1 = out.res[1];
  assert.equal(r1.spec.substance, 'obj:water');
  assert.equal(r1.spec.substance_props.boiling_point.val, 100);
  assert.equal(r1.spec.substance_props.boiling_point.unit, '°C');
  assert.equal(r1.spec.substance_props.dynamic_viscosity.val, 1.002);
  assert.equal(r1.spec.environment.id, 'exec:outdoor');
  assert.equal(r1.spec.environment.derived_reqs.find((q) => q.code === 'ip_rating').val, 'IP54');
  const grav = r1.spec.environment.derived_reqs.find((q) => q.code === 'gravity');
  assert.ok(grav, 'требование родительской среды exec:earth_surface унаследовано');
  assert.equal(grav.val, '9.81');
  assert.ok(r1.explained.includes('obj:water'));

  // 4. Песок без среды: свойства есть, требований нет.
  const r2 = out.res[2];
  assert.equal(r2.spec.substance, 'obj:sand');
  assert.equal(r2.spec.substance_props.bulk_density.val, 1600);
  assert.equal(r2.spec.substance_props.repose_angle.val, 35);
  assert.equal(r2.spec.environment, null);

  // 5. Патч сеанса: новая реплика про длину сохраняет вещество и его свойства.
  const r4 = out.res[4];
  assert.equal(r4.spec.substance, 'obj:grain');
  assert.equal(r4.spec.substance_props.bulk_density.val, 750);
  assert.ok(near(bound(r4.spec, 'obj:length', '<=').val_si, 6));
  assert.equal(r4.spec.environment.id, 'subst:food_grade');
});

// f2-2-4: RitaSpecCheck — геометрические/энергетические противоречия и минимальный умный опрос.
const CASES4 = [
  { text: 'Питатель для зерна, подъём 9 м, длина до 8 м' },
  { text: 'Питатель для зерна, подъём 7 м, длина до 8 м' },
  { text: 'Питатель для песка, подъём 4,5 м, длина до 8 м' },
  { text: 'Питатель для зерна, подача 50 т/ч, подъём 10 м, мощность 1 кВт' },
  { text: 'Питатель, подъём 2,5' },
  { text: 'Редуктор с 1500 на 300, 5,5 кВт' },
];

const conflict = (spec, kind) => (spec.conflicts || []).find((c) => c.kind === kind);
const question = (spec, kind) => (spec.questions || []).find((q) => q.kind === kind);

test('движок ТЗ: противоречия геометрии и энергии и умный опрос (RitaSpecCheck)', { skip: !hasPhp }, () => {
  const out = runPhp(CASES4);

  // 1. Геометрия: высота подъёма больше длины трассы — мгновенное противоречие с советом из данных.
  const r0 = out.res[0];
  const hc = conflict(r0.spec, 'geom.height_length');
  assert.ok(hc, 'высота 9 м > длины 8 м — противоречие геометрии');
  assert.equal(hc.severity, 'conflict');
  assert.equal(hc.concept, 'obj:lift_height');
  assert.ok(hc.text.includes('9') && hc.text.includes('8'), 'обе величины названы в объяснении');
  assert.ok(hc.advise.length > 0);
  assert.equal(out.res[0].spec.conflicts.length, 1, 'только одно противоречие');

  // 2. Наклон круче угла естественного откоса зерна (30°): угол arcsin(7/8) ≈ 61° — груз осыпется.
  const sc = conflict(out.res[1].spec, 'geom.slope');
  assert.ok(sc, 'наклон 61° > откоса 30° — противоречие');
  assert.ok(sc.text.includes('61'), `угол наклона в объяснении: ${sc.text}`);
  assert.ok(sc.text.includes('30'), 'предел осыпания вещества в объяснении');

  // 3. Наклон близок к пределу (песок 35°, наклон ≈ 34°): не противоречие, а уточняющий вопрос с вариантами.
  const r2 = out.res[2];
  assert.equal(conflict(r2.spec, 'geom.slope'), undefined, 'близкий наклон — не противоречие');
  const sq = question(r2.spec, 'geom.slope');
  assert.ok(sq, 'близкий наклон поднимает вопрос');
  assert.equal(sq.severity, 'question');
  assert.ok(Array.isArray(sq.choices) && sq.choices.length >= 2, 'вопрос с готовыми инженерными вариантами');

  // 4. Энергия: полезная мощность подъёма 50 т/ч на 10 м ≈ 1,36 кВт больше допустимой при 1 кВт (КПД 0,95).
  const ec = conflict(out.res[3].spec, 'energy.hoist');
  assert.ok(ec, 'нарушен закон сохранения энергии');
  assert.ok(ec.text.includes('1362') || ec.text.includes('1363'), `полезная мощность в объяснении: ${ec.text}`);
  assert.ok(ec.text.includes('950'), 'допустимая мощность привода с КПД в объяснении');

  // 5. Умный опрос: не хватает длины и расхода при названном подъёме — два вопроса по весу, не анкета.
  const r4 = out.res[4];
  assert.equal((r4.spec.conflicts || []).length, 0, 'геометрии и энергии хватает, противоречий нет');
  const kinds = (r4.spec.questions || []).map((q) => q.kind);
  assert.equal(kinds.length, 2, `не больше двух вопросов: ${kinds.join(', ')}`);
  assert.deepEqual(kinds, ['ask.trace', 'ask.flow'], 'вопросы по весу: длина трассы, затем расход');
  assert.equal(question(r4.spec, 'ask.trace').concept, 'obj:length');
  assert.ok(question(r4.spec, 'ask.trace').choices.length >= 2);

  // 6. Редуктор без подъёма: противоречий нет; вопрос только о ресурсе (названа мощность).
  const r5 = out.res[5];
  assert.equal((r5.spec.conflicts || []).length, 0);
  assert.deepEqual((r5.spec.questions || []).map((q) => q.kind), ['ask.mode']);
});
