// Решатель проектирования (D-327r): один движок для узла, соединения, машины и линии; вопрос вместо выдумки, перестройка при смене выбора,
// весь диапазон вариантов, нарушение называется законом. Запуск: node --test Rita/tests/rita-design.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('проектирование по контракту', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 180000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-design-'));
  const env = { ...process.env, RITA_AUTOSYNC: 'off' };
  const run = (...a) => JSON.parse(execFileSync('php', ['-d', 'memory_limit=1G', 'Rita/tools/design.php', ...a, `--db=${path.join(dir, 'b.sqlite')}`], { encoding: 'utf8', env }));
  try {
    const asked = run('solve', 'gearbox_cyl', '--rpm_in=1500');
    assert.equal(asked.state, 'ask', 'не хватает выбора человека — спрашивает');
    assert.deepEqual(asked.ask.map((a) => a.var).filter((v) => !/^(s|h)\d/.test(v) && v !== 'stages'), ['rpm_out', 'power']);

    const g = run('solve', 'gearbox_cyl', '--rpm_in=1500', '--rpm_out=300', '--power=5.5');
    assert.equal(g.state, 'done');
    assert.equal(g.values.s1_aw, 140, 'межосевое из прочности и по ряду');
    assert.equal(g.values.stages, 1, 'число ступеней — по передаточному числу');
    assert.equal(g.values.h1_d, 36);
    assert.equal(g.values.h1_bo, 80, 'подшипник 208 из таблицы ГОСТ');
    assert.ok(g.rcl.some((l) => l.startsWith('shell body=корпус')) && g.rcl.some((l) => l.includes('name=крышка_корпуса')), 'есть корпус с крышкой');
    assert.ok(g.assumed.includes('sigma'), 'допущение названо');
    assert.ok(g.trace.some((t) => t.var === 's1_aw_calc' && t.source.includes('Дунаев')), 'у решения есть источник');
    assert.ok(g.rcl.some((l) => l.startsWith('gear name=колесо_1 m=2.5 z=93')), 'выпуск — команды САПР');

    assert.equal(run('solve', 'gearbox_cyl', '--rpm_in=3000', '--rpm_out=100', '--power=5.5', '--stages=1').state, 'violated', 'передаточное 30 одной ступени нельзя');
    assert.equal(run('solve', 'gearbox_cyl', '--rpm_in=3000', '--rpm_out=100', '--power=5.5').values.stages, 2, 'правило выбрало две ступени');
    const range = run('options', 'gearbox_cyl', 'stages', '--rpm_in=1500', '--rpm_out=50', '--power=5.5');
    assert.deepEqual(range.filter((o) => o.state === 'done').map((o) => o.option).sort(), ['2', '3', '4'], 'весь диапазон годных конструкций');

    const bolt = run('solve', 'joint_lap', '--L=200', '--W=120', '--t=6', '--joint=bolt');
    const weld = run('solve', 'joint_lap', '--L=200', '--W=120', '--t=6', '--joint=weld');
    assert.ok(bolt.rcl.some((l) => l.startsWith('hole ')), 'болты: отверстия в листах');
    assert.ok(!weld.rcl.some((l) => l.startsWith('hole ')), 'смена на сварку: отверстий нет, детали перестроены');
    assert.notEqual(bolt.values.overlap, weld.values.overlap, 'нахлёст перестроен');

    const opts = run('options', 'joint_lap', 'joint', '--L=200', '--W=120', '--t=6');
    assert.deepEqual(opts.map((o) => o.option).sort(), ['bolt', 'rivet', 'weld'], 'весь диапазон');
    const narrow = run('options', 'joint_lap', 'joint', '--L=200', '--W=40', '--t=6');
    assert.equal(narrow.find((o) => o.option === 'bolt').state, 'violated', 'узкий лист: болтам места нет, причина названа');
    assert.equal(narrow[0].state, 'done', 'годные варианты впереди');

    const line = run('solve', 'mix_line', '--capacity=1200', '--density=1100', '--batch_min=20');
    assert.equal(line.state, 'done');
    assert.equal(line.values.mix_D, 900, 'производительность задала габарит бака');
    assert.equal(run('solve', 'mix_line', '--capacity=4000', '--density=1100', '--batch_min=20').values.mix_D, 1200, 'выросла производительность — вырос бак');
    // Части линии выпускают свои подробности (бак, муфта и конвейер); проверяется состав и отсутствие повторов (E-61).
    assert.ok(line.rcl.some((l) => l.includes('name=бак ')) && line.rcl.some((l) => l.includes('name=конвейер ')), 'линия собрана из частей');
    assert.equal(new Set(line.rcl).size, line.rcl.length, 'одно тело не выпускается дважды');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
