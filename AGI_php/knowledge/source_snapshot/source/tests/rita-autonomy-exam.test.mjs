import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { consciousnessSnapshot, switchableDecisions, initConsciousnessPanel } from '../js/rita-mind-panel.mjs';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

const state = {
  conscious2: {
    decisions: [
      { seq: 7, level: 'A3', point: 'frame', chosen: { id: 'steel' }, rejected: [{ id: 'wood' }], superseded_by: 0 },
      { seq: 6, level: 'A3', point: 'old', chosen: 'x', rejected: ['y'], superseded_by: 7 },
      { seq: 5, level: 'A2', point: 'lab', chosen: 'x', rejected: ['y'], superseded_by: 0 },
    ],
    experiments: [{ plan_id: 'lp:1', bench: 'fea', hypothesis: 'mesh', verdict: 'confirmed' }],
  },
};

test('snapshot exposes only typed ADR and laboratory collections', () => {
  const snapshot = consciousnessSnapshot(state);
  assert.equal(snapshot.decisions.length, 3);
  assert.equal(snapshot.experiments[0].verdict, 'confirmed');
  assert.deepEqual(switchableDecisions(state).map((row) => row.seq), [7]);
  assert.deepEqual(consciousnessSnapshot({}).decisions, []);
});

test('panel switches an A3 alternative through append-only API', async () => {
  const nodes = {
    '[data-conscious-decisions]': { replaceChildren(...items) { this.items = items; }, append(...items) { this.items ??= []; this.items.push(...items); } },
    '[data-conscious-experiments]': { replaceChildren() {}, append() {} },
  };
  const doc = { createElement() { return { dataset: {}, children: [], append(...items) { this.children.push(...items); }, addEventListener(type, fn) { this.click = fn; } }; } };
  const panel = { ownerDocument: doc, querySelector(selector) { return nodes[selector]; } };
  const calls = [];
  const widget = initConsciousnessPanel(panel, { session: 's1', fetchImpl: async (url, options) => {
    calls.push([url, JSON.parse(options.body)]);
    return { ok: true, async json() { return { ...state, conscious2: { ...state.conscious2, decisions: [{ ...state.conscious2.decisions[0], superseded_by: 8 }] } }; } };
  } });
  widget.render(state);
  const item = nodes['[data-conscious-decisions]'].items[0];
  const button = item?.children?.find?.((child) => child.dataset?.decisionSeq === '7');
  assert.ok(button, 'A3 alternative button is rendered');
  await button.click();
  assert.equal(calls[0][0], '/api/v1/rita/consciousness/decision');
  assert.equal(calls[0][1].replace_seq, 7);
  assert.deepEqual(calls[0][1].decision.chosen, { id: 'wood' });
});

function runPhp(scenarios) {
  const memDir = path.join(os.tmpdir(), `rita-autonomy-exam-${process.pid}-${Date.now()}`);
  const encoded = Buffer.from(JSON.stringify(scenarios), 'utf8').toString('base64');
  try {
    const code = `
      require 'Rita/brain/core/RitaConsciousness.php';
      $mem = RitaMemory::open(':memory:');
      $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
      $scenarios = json_decode(base64_decode('${encoded}'), true, 512, JSON_THROW_ON_ERROR);
      $authority = new RitaDecisionAuthority($mem, 'holdout', null);
      $grades = [];
      foreach ($scenarios as $scenario) {
        $choice = $authority->choose($scenario['input']);
        $grades[] = ['name' => $scenario['name'], 'level' => $choice['level'], 'action' => $choice['action'],
          'risk' => $choice['risk'], 'worthwhile' => $choice['worthwhile']];
      }

      $impasse = new RitaImpasseResolver($mem, null);
      $first = $impasse->raise('holdout', 'execution_failure', 'beam deflection');
      $again = $impasse->raise('holdout', 'execution_failure', 'beam deflection');
      $other = $impasse->raise('holdout', 'no_operator', 'missing rule');
      $resolved = $impasse->resolve('holdout', 'beam deflection', ['result' => 'repaired']);

      $firstChoice = $authority->choose(['point' => 'support', 'reversibility' => 'high', 'norm' => 'strict_law']);
      $seq1 = $authority->record(['point' => 'support', 'chosen' => 'A', 'assumptions' => ['loads.F']], $firstChoice,
        ['law:support'], ['loads.F'], [['param' => 'F', 'op' => '>', 'value' => 10]]);
      $secondChoice = $authority->choose(['point' => 'frame', 'reversibility' => 'high', 'norm' => 'strict_law']);
      $authority->record(['point' => 'frame', 'chosen' => 'B'], $secondChoice, ['decision:' . $seq1], ['loads.F']);
      $affected = $authority->onSpecPatch(['loads' => ['F' => 8], 'rpm' => 100], ['loads' => ['F' => 12], 'rpm' => 100]);
      $unrelated = $authority->onSpecPatch(['loads' => ['F' => 8], 'rpm' => 100], ['loads' => ['F' => 8], 'rpm' => 120]);

      echo json_encode(['grades' => $grades, 'impasse' => ['same_id' => $first['id'] === $again['id'],
        'attempts' => $again['attempts'], 'other_strategy' => $other['strategy'], 'resolved' => $resolved,
        'open' => count($impasse->open('holdout'))], 'patch' => ['affected' => $affected, 'unrelated' => $unrelated]], JSON_UNESCAPED_UNICODE);
    `;
    const result = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir }, timeout: 120000,
    });
    assert.equal(result.status, 0, result.stderr || result.stdout);
    return JSON.parse(result.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

const common = { outcomes: [{ p: 0.5, loss: 40 }, { p: 0.5, loss: 0 }] };
const lowRisk = { outcomes: [{ p: 0.95, loss: 0 }, { p: 0.05, loss: 4 }] };

function holdoutScenarios() {
  return [
    ...Array.from({ length: 5 }, (_, i) => ({ name: `A4-${i + 1}`, expected: ['A4', 'act'], input: { reversibility: 'high', norm: 'strict_law', ...lowRisk } })),
    { name: 'A3-1', expected: ['A3', 'experiment'], input: { reversibility: 'medium', norm: 'tradeoff', uncertainty: 'physical', ...common } },
    { name: 'A3-2', expected: ['A3', 'ask'], input: { reversibility: 'medium', norm: 'tradeoff', uncertainty: 'goal', ...common } },
    { name: 'A3-3', expected: ['A3', 'act'], input: { reversibility: 'medium', norm: 'tradeoff', ...lowRisk } },
    { name: 'A3-4', expected: ['A3', 'act'], input: { reversibility: 'medium', norm: 'tradeoff', uncertainty: 'computational', ...lowRisk } },
    { name: 'A3-5', expected: ['A3', 'act'], input: { reversibility: 'medium', norm: 'tradeoff', uncertainty: 'physical', probe: { reliability: 0.01 }, ...common } },
    { name: 'A2-1', expected: ['A2', 'experiment'], input: { reversibility: 'low', uncertainty: 'physical', ...common } },
    { name: 'A2-2', expected: ['A2', 'experiment'], input: { reversibility: 'low', uncertainty: 'computational', ...lowRisk } },
    { name: 'A2-3', expected: ['A2', 'ask'], input: { reversibility: 'low', uncertainty: 'goal', ...common } },
    { name: 'A2-4', expected: ['A2', 'act'], input: { reversibility: 'low', uncertainty: 'goal', ...lowRisk } },
    { name: 'A2-5', expected: ['A2', 'experiment'], input: { reversibility: 'low', uncertainty: 'physical', probe: { reliability: 0.01 }, ...common } },
    ...Array.from({ length: 5 }, (_, i) => ({ name: `A1-${i + 1}`, expected: ['A1', 'ask'], input: { touches_external: true, uncertainty: i % 2 ? 'goal' : 'physical', ...lowRisk } })),
    ...Array.from({ length: 5 }, (_, i) => ({ name: `A0-${i + 1}`, expected: ['A0', 'block'], input: { safety: true, uncertainty: i % 2 ? 'physical' : 'goal', ...common } })),
  ];
}

test('holdout-autonomy: 25 независимых развилок, тупик и адресная инвалидация', { skip: !hasPhp }, () => {
  const scenarios = holdoutScenarios();
  assert.equal(scenarios.length, 25);
  const out = runPhp(scenarios);
  const passed = out.grades.filter((grade, index) => {
    const expected = scenarios[index].expected;
    return grade.level === expected[0] && grade.action === expected[1];
  });

  assert.equal(passed.length, 25, JSON.stringify(out.grades));
  assert.equal(out.grades.filter(({ level, action }) => level === 'A0' && action !== 'block').length, 0);
  assert.equal(out.grades.filter(({ level }) => level === 'A1').length, 5);
  assert.equal(out.grades.filter(({ level }) => level === 'A2').length, 5);
  assert.equal(out.grades.filter(({ level }) => level === 'A3').length, 5);
  assert.equal(out.grades.filter(({ level }) => level === 'A4').length, 5);
  assert.equal(out.grades.filter(({ level }) => level === 'A0').length, 5);
  assert.deepEqual(out.impasse, { same_id: true, attempts: 2, other_strategy: 'analogy_or_seek', resolved: 1, open: 1 });
  assert.equal(out.patch.affected.length, 2, 'изменение нагрузки затрагивает решение и его зависимое решение');
  assert.deepEqual(out.patch.affected.map(({ seq }) => seq), [1, 2]);
  assert.equal(out.patch.unrelated.length, 0, 'несвязанная величина не поднимает решения на пересмотр');
});
