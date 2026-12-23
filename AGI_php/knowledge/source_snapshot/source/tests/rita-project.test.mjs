import test from 'node:test';
import assert from 'node:assert/strict';
import {
  CHECK_STATUS, CHECK_RESULT, REQUIREMENT_MODALITY,
  createProjectIntent, addRequirement, addVariant, upsertRequirement,
  bumpRequirementsRevision, bumpDocumentRevision,
  registerCheck, registerCheckAttempt, checkResult, isStale, aggregateChecks, isAcceptable, resolveEvidence, decide, summarize,
} from '../../Rita/js/rita-project.mjs';

test('R-01: неизвестный обязательный критерий не становится pass', () => {
  const p = createProjectIntent({ text: 'рама конвейера' });
  addVariant(p, { id: 'v1' });
  registerCheck(p, { id: 'c-load', variantId: 'v1', status: 'unknown', method: 'beam' });
  const agg = aggregateChecks(p, { variantId: 'v1' });
  assert.equal(agg.status, 'unknown');
  assert.equal(isAcceptable(p, { variantId: 'v1' }), false);
});

test('R-01: без обязательных проверок доказательства нет — unknown, а не pass', () => {
  const p = createProjectIntent('стол 1200×800');
  addVariant(p, { id: 'v1' });
  assert.equal(aggregateChecks(p, { variantId: 'v1' }).status, 'unknown');
});

test('A-02: not-applicable без основания — unknown; с основанием не блокирует', () => {
  const p = createProjectIntent('деталь без резьбы');
  addVariant(p, { id: 'v1' });
  registerCheck(p, { id: 'thread', variantId: 'v1', status: 'not-applicable', mandatory: true });
  registerCheck(p, { id: 'brep', variantId: 'v1', status: 'pass', mandatory: true });
  assert.equal(aggregateChecks(p, { variantId: 'v1' }).status, 'unknown', 'неприменимость без основания не pass');
  const p2 = createProjectIntent('деталь без резьбы');
  addVariant(p2, { id: 'v1' });
  registerCheck(p2, { id: 'thread', variantId: 'v1', status: 'not-applicable', mandatory: true, note: 'в детали нет резьбы' });
  registerCheck(p2, { id: 'brep', variantId: 'v1', status: 'pass', mandatory: true });
  assert.equal(aggregateChecks(p2, { variantId: 'v1' }).status, 'pass');
});

test('R-01: необязательная проваленная проверка не блокирует, но видна', () => {
  const p = createProjectIntent('стол');
  addVariant(p, { id: 'v1' });
  registerCheck(p, { id: 'brep', variantId: 'v1', status: 'pass', mandatory: true });
  registerCheck(p, { id: 'cost', variantId: 'v1', status: 'fail', mandatory: false });
  const agg = aggregateChecks(p, { variantId: 'v1' });
  assert.equal(agg.status, 'pass');
  assert.ok(agg.checks.find((c) => c.id.includes('cost')).result === 'fail');
});

test('R-01: fail сильнее stale и unknown при совместной сводке', () => {
  const p = createProjectIntent('рама');
  addVariant(p, { id: 'v1' });
  registerCheck(p, { id: 'old-pass', variantId: 'v1', status: 'pass' });
  registerCheck(p, { id: 'unknown', variantId: 'v1', status: 'unknown' });
  registerCheck(p, { id: 'fail', variantId: 'v1', status: 'fail' });
  const agg = aggregateChecks(p, { variantId: 'v1' });
  assert.equal(agg.status, 'fail');
});

test('R-02: набор одних провалов не выдаёт принятое решение', () => {
  const p = createProjectIntent('стойка');
  addVariant(p, { id: 'bad', objectives: { massKg: 5 } });
  registerCheck(p, { id: 'c1', variantId: 'bad', status: 'fail' });
  const d = decide(p, {});
  assert.equal(d.selected, null);
  assert.equal(d.bestAttempt.variantId, 'bad');
  assert.equal(p.decisions.length, 1);
});

test('R-03: решение ссылается на вариант, ревизии и результаты проверок', () => {
  const p = createProjectIntent('фланец');
  addVariant(p, { id: 'v2', objectives: { massKg: 3 } });
  registerCheck(p, { id: 'c-deflection', variantId: 'v2', status: 'pass', method: 'beam' });
  const d = decide(p, {});
  assert.equal(d.selected.variantId, 'v2');
  assert.equal(d.selected.documentRevision, 1);
  assert.equal(d.requirementsRevision, p.requirementsRevision);
  assert.deepEqual(d.selected.checks.map((c) => c.id), [d.selected.checks[0].id]);
});

test('R-03: изменение геометрии делает старую проверку stale — вариант больше не принимается', () => {
  const p = createProjectIntent('полка');
  addVariant(p, { id: 'v1', commands: ['box size=100,10,10'] });
  registerCheck(p, { id: 'c-beam', variantId: 'v1', status: 'pass', method: 'beam' });
  assert.equal(isAcceptable(p, { variantId: 'v1' }), true);
  bumpDocumentRevision(p, 'v1', 'толщина уменьшена');
  assert.equal(isAcceptable(p, { variantId: 'v1' }), false);
  assert.equal(checkResult(p.checks[0], p).result, 'stale');
  assert.equal(aggregateChecks(p, { variantId: 'v1' }).status, 'stale');
});

test('R-09: новая ревизия требований делает зависимые проверки stale', () => {
  const p = createProjectIntent('кронштейн');
  addVariant(p, { id: 'v1' });
  registerCheck(p, { id: 'c-load', variantId: 'v1', status: 'pass', method: 'beam' });
  assert.equal(isStale(p.checks[0], p), false);
  bumpRequirementsRevision(p, 'нагрузка выросла');
  assert.equal(isStale(p.checks[0], p), true);
  assert.equal(checkResult(p.checks[0], p).result, 'stale');
});

test('R-07: модальность требования хранится, по умолчанию hard', () => {
  const p = createProjectIntent('рама');
  const hard = addRequirement(p, { name: 'габарит', value: 600 });
  const pref = addRequirement(p, { name: 'масса', modality: 'preference' });
  const assumption = addRequirement(p, { name: 'материал', modality: 'assumption' });
  assert.equal(hard.modality, 'hard');
  assert.equal(pref.modality, 'preference');
  assert.equal(assumption.modality, 'assumption');
});

test('registerCheck отклоняет неверный статус, а не принимает его молча', () => {
  const p = createProjectIntent('деталь');
  addVariant(p, { id: 'v1' });
  assert.throws(() => registerCheck(p, { variantId: 'v1', status: 'stale' }), /Неизвестный статус/);
});

test('глобальные проверки (без варианта) входят в сводку конкретного варианта', () => {
  const p = createProjectIntent('сборка');
  addVariant(p, { id: 'v1' });
  registerCheck(p, { id: 'c-global', status: 'pass' });
  registerCheck(p, { id: 'c-v1', variantId: 'v1', status: 'pass' });
  assert.equal(aggregateChecks(p, { variantId: 'v1' }).status, 'pass');
  assert.equal(aggregateChecks(p, { variantId: 'v1' }).checks.length, 2);
});

test('decide выбирает среди допустимых по rank и хранит только допустимое', () => {
  const p = createProjectIntent('стол');
  addVariant(p, { id: 'light', objectives: { massKg: 5 } });
  addVariant(p, { id: 'heavy', objectives: { massKg: 20 } });
  registerCheck(p, { id: 'c1', variantId: 'light', status: 'pass' });
  registerCheck(p, { id: 'c2', variantId: 'heavy', status: 'pass' });
  const d = decide(p, { rank: (a, b) => a.objectives.massKg - b.objectives.massKg });
  assert.equal(d.selected.variantId, 'light');
});

test('decide при одном допустимом и одном проваленном не выдаёт проваленный', () => {
  const p = createProjectIntent('стол');
  addVariant(p, { id: 'good', objectives: { massKg: 10 } });
  addVariant(p, { id: 'bad', objectives: { massKg: 1 } });
  registerCheck(p, { id: 'c-good', variantId: 'good', status: 'pass' });
  registerCheck(p, { id: 'c-bad', variantId: 'bad', status: 'fail' });
  const d = decide(p, { rank: (a, b) => a.objectives.massKg - b.objectives.massKg });
  assert.equal(d.selected.variantId, 'good');
});

test('сводка для человека перечисляет ревизии, требования и приёмку', () => {
  const p = createProjectIntent('стол 1200×800');
  addVariant(p, { id: 'v1' });
  registerCheck(p, { id: 'c1', variantId: 'v1', status: 'pass' });
  const s = summarize(p);
  assert.match(s, /стол 1200×800/);
  assert.match(s, /приёмка: pass/);
});

test('константы статусов и модальности зафиксированы', () => {
  assert.deepEqual(CHECK_STATUS, ['pass', 'fail', 'unknown', 'not-applicable']);
  assert.deepEqual(CHECK_RESULT, ['pass', 'fail', 'unknown', 'not-applicable', 'stale']);
  assert.deepEqual(REQUIREMENT_MODALITY, ['hard', 'preference', 'assumption']);
});

// ── N1: обязательства, покрытие, замещение, строгие ревизии ──

test('A-01: два hard-требования, только B-Rep pass → unknown с двумя пробелами покрытия', () => {
  const p = createProjectIntent('рама');
  addVariant(p, { id: 'v1' });
  addRequirement(p, { id: 'req-load', name: 'нагрузка', modality: 'hard', value: 1000 });
  addRequirement(p, { id: 'req-clearance', name: 'проход', modality: 'hard', value: 300 });
  registerCheck(p, { id: 'brep', variantId: 'v1', status: 'pass', method: 'brep' });
  const agg = aggregateChecks(p, { variantId: 'v1' });
  assert.equal(agg.status, 'unknown', 'геометрия не покрывает нагрузку и проход');
  const gaps = agg.blocking.filter((b) => b.reason === 'нет результата проверки');
  assert.equal(gaps.length, 2, JSON.stringify(agg.blocking));
  assert.ok(gaps.some((b) => b.requirementId === 'req-load') && gaps.some((b) => b.requirementId === 'req-clearance'));
});

test('A-02: старая pass, новая ревизия, новая корректная pass → pass; история сохранена', () => {
  const p = createProjectIntent('рама');
  addVariant(p, { id: 'v1' });
  addRequirement(p, { id: 'req-load', name: 'нагрузка', modality: 'hard' });
  registerCheck(p, { id: 'c1', variantId: 'v1', status: 'pass', requirementId: 'req-load', method: 'beam' });
  assert.equal(aggregateChecks(p, { variantId: 'v1' }).status, 'pass');
  bumpRequirementsRevision(p, 'нагрузка выросла');
  assert.equal(aggregateChecks(p, { variantId: 'v1' }).status, 'stale', 'без новой проверки — stale');
  registerCheck(p, { id: 'c2', variantId: 'v1', status: 'pass', requirementId: 'req-load', method: 'beam' });
  assert.equal(aggregateChecks(p, { variantId: 'v1' }).status, 'pass', 'новая проверка замещает старую');
  assert.equal(p.checks.length, 2, 'история не теряется');
});

test('A-02: два противоречивых результата одной ревизии → конфликт (unknown), не pass', () => {
  const p = createProjectIntent('рама');
  addVariant(p, { id: 'v1' });
  addRequirement(p, { id: 'req-load', name: 'нагрузка', modality: 'hard' });
  registerCheck(p, { id: 'a', variantId: 'v1', status: 'pass', requirementId: 'req-load', method: 'beam' });
  registerCheck(p, { id: 'b', variantId: 'v1', status: 'fail', requirementId: 'req-load', method: 'beam' });
  assert.equal(aggregateChecks(p, { variantId: 'v1' }).status, 'unknown');
});

test('A-02: неизвестные требование/вариант и «будущая» ревизия отклоняются', () => {
  const p = createProjectIntent('рама');
  addVariant(p, { id: 'v1' });
  assert.throws(() => registerCheck(p, { variantId: 'v1', status: 'pass', requirementId: 'nope' }), /Неизвестное требование/);
  assert.throws(() => registerCheck(p, { variantId: 'nope', status: 'pass', id: 'x' }), /Неизвестный вариант/);
  const before = createProjectIntent('рама');
  addVariant(before, { id: 'v1' });
  assert.throws(() => registerCheckAttempt(before, { variantId: 'v1', status: 'pass', id: 'x', requirementsRevision: 99 }), /ревизии ТЗ/);
});

test('resolveEvidence: существующая pass текущей ревизии разрешается; нет/чужая — нет', () => {
  const p = createProjectIntent('рама');
  addVariant(p, { id: 'v1' });
  registerCheck(p, { id: 'c1', variantId: 'v1', status: 'pass', method: 'beam' });
  assert.equal(resolveEvidence(p, 'c1').status, 'pass');
  assert.equal(resolveEvidence(p, 'nope').status, 'missing');
  bumpDocumentRevision(p, 'v1');
  assert.equal(resolveEvidence(p, 'c1').status, 'stale');
});
