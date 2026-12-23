// Этап 19: сквозное моделирование повреждения зеркала знания и версии алгоритма.
// Проверяются настоящие изолированные хранилища: снимок SQLite, зеркало снимка, manifest
// алгоритмов, два зеркала артефактов, карантин конфликтов. Повреждение одной записи и одного
// артефакта обнаруживается и восстанавливается; две повреждённые копии, устаревшее зеркало и
// конфликт не разрешаются автоматическим выбором «правды».
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { DatabaseSync } from 'node:sqlite';
import * as sqlite from 'node:sqlite';
import { compareKnowledgeState } from '../../Rita/mirror/drill.mjs';
import { runDrill } from '../../Rita/tools/mirror-drill-store.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const CLI = path.join(ROOT, 'Rita/tools/mirror-drill.mjs');
const CLOCK = () => new Date('2026-10-29T12:00:00.000Z');
const temp = (prefix) => fs.mkdtempSync(path.join(os.tmpdir(), prefix));

const byId = (checks) => Object.fromEntries(checks.map((check) => [check.id, check]));

test('правила сравнения копий: устаревание и конфликт не выбирают «правду» автоматически', () => {
  const base = {
    sourceId: 'desktop-experience', scope: 'desktop-memory', epoch: 'e1',
    sequence: '3', manifestHash: `sha256:${'a'.repeat(64)}`,
  };
  const synced = compareKnowledgeState({ primary: base, mirror: { ...base } });
  assert.equal(synced.code, 'in-sync');
  assert.equal(synced.sameContent, true);
  assert.equal(synced.autoChosen, null);
  assert.equal(synced.usableAsTruth, false, 'совпадение хешей не выдаётся за истинность');

  const stale = compareKnowledgeState({ primary: { ...base, sequence: '4' }, mirror: base });
  assert.equal(stale.code, 'mirror-stale');
  assert.equal(stale.stale, true);
  assert.equal(stale.lag, '1');
  assert.equal(stale.autoChosen, null);
  assert.equal(stale.usableAsTruth, false);

  const conflict = compareKnowledgeState({
    primary: { ...base, manifestHash: `sha256:${'b'.repeat(64)}` }, mirror: base,
  });
  assert.equal(conflict.code, 'same-sequence-conflict');
  assert.equal(conflict.requiresHuman, true);
  assert.equal(conflict.autoChosen, null);

  const otherEpoch = compareKnowledgeState({ primary: { ...base, epoch: 'e2' }, mirror: base });
  assert.equal(otherEpoch.code, 'unknown-epoch');
  assert.equal(otherEpoch.comparable, false);
  assert.equal(otherEpoch.autoChosen, null);

  const otherChain = compareKnowledgeState({ primary: { ...base, sourceId: 'other' }, mirror: base });
  assert.equal(otherChain.code, 'different-chain');
  assert.equal(otherChain.comparable, false);
  assert.equal(otherChain.autoChosen, null);
});

test('сквозное учение: одна запись и один артефакт испорчены, обнаружены и восстановлены', () => {
  const root = temp('rita-drill-');
  try {
    const result = runDrill({ root, sqlite, clock: CLOCK, confirm: true });
    assert.equal(result.ok, true, JSON.stringify(result.checks?.filter((check) => !check.ok), null, 2));
    assert.equal(result.schema, 'rita-mirror-drill/1');
    assert.equal(result.passed, true);
    assert.equal(result.isolation.root, path.resolve(root));

    const checks = byId(result.checks);
    assert.equal(checks['knowledge-damage.detected'].ok, true);
    assert.equal(checks['knowledge-damage.mirror-intact'].ok, true);
    assert.equal(checks['knowledge-damage.restored'].ok, true);
    assert.equal(checks['knowledge-damage.bytes-match'].ok, true);
    assert.equal(checks['knowledge-damage.copy-retained'].ok, true);

    const knowledge = result.scenarios['knowledge-damage'];
    assert.equal(knowledge.primary.ok, false, 'повреждённый снимок не признаётся целым');
    assert.equal(knowledge.primary.code, 'payload-hash-mismatch');
    assert.equal(knowledge.mirror.ok, true, 'зеркало остаётся проверенным');
    assert.equal(knowledge.restore.ok, true);
    assert.equal(knowledge.restore.code, 'restored');
    assert.equal(knowledge.restore.rows.find((row) => row.id === 1).fact, 'толщина 12');
    assert.equal(knowledge.independence.independence, 'same-device',
      'в тестовом каталоге носитель один, и это показано честно');
    assert.match(knowledge.independence.description, /не защита от отказа диска/);

    assert.equal(checks['algorithm-damage.detected'].ok, true);
    assert.equal(checks['algorithm-damage.corrupt-copy-refused'].ok, true);
    assert.equal(checks['algorithm-damage.corrupt-copy-not-activated'].ok, true);
    assert.equal(checks['algorithm-damage.second-mirror-intact'].ok, true);
    assert.equal(checks['algorithm-damage.restored'].ok, true);
    assert.equal(checks['algorithm-damage.bytes-match'].ok, true);
    const algorithm = result.scenarios['algorithm-damage'];
    assert.equal(algorithm.first.ok, false);
    assert.equal(algorithm.first.artifactHashMismatch, true);
    assert.equal(algorithm.corrupted.sizeKept, true, 'повреждение не меняет размер, обнаружение идёт по хешу');
    assert.equal(algorithm.second.ok, true);
    assert.equal(algorithm.refused.ok, false, 'повреждённая копия не выдаётся за проверенную');
    assert.equal(algorithm.refusedActivation.ok, false, 'активация повреждённой копии запрещена');
    assert.equal(algorithm.activation.ok, true);
    assert.equal(algorithm.activation.code, 'activated');
  } finally {
    fs.rmSync(root, { recursive: true, force: true });
  }
});

test('негативные сценарии: обе копии, устаревшее зеркало и конфликт не разрешаются сами', () => {
  const root = temp('rita-drill-negative-');
  try {
    const result = runDrill({ root, sqlite, clock: CLOCK, confirm: true });
    const checks = byId(result.checks);

    assert.equal(checks['knowledge-both.detected-primary'].ok, true);
    assert.equal(checks['knowledge-both.detected-mirror'].ok, true);
    assert.equal(checks['knowledge-both.no-auto-recovery'].ok, true);
    assert.equal(checks['knowledge-both.no-target'].ok, true);
    assert.equal(checks['knowledge-both.no-auto-choice'].ok, true);
    const both = result.scenarios['knowledge-both-corrupted'];
    assert.equal(both.primary.ok, false);
    assert.equal(both.mirror.ok, false);
    assert.equal(both.restore.ok, false);
    assert.equal(both.restore.code, 'no-verified-snapshot');
    assert.equal(both.comparison.autoChosen, null);

    assert.equal(checks['algorithm-both.detected-first'].ok, true);
    assert.equal(checks['algorithm-both.detected-second'].ok, true);
    assert.equal(checks['algorithm-both.no-auto-recovery'].ok, true);
    assert.equal(checks['algorithm-both.no-target'].ok, true);
    assert.equal(result.scenarios['algorithm-both-corrupted'].activation.autoChosen, null);

    assert.equal(checks['knowledge-stale.detected'].ok, true);
    assert.equal(checks['knowledge-stale.lag'].ok, true);
    assert.equal(checks['knowledge-stale.no-auto-promotion'].ok, true);
    assert.equal(checks['knowledge-stale.old-copy-intact'].ok, true);
    const stale = result.scenarios['knowledge-stale'];
    assert.equal(stale.comparison.code, 'mirror-stale');
    assert.equal(stale.comparison.lag, '1');
    assert.equal(stale.comparison.usableAsTruth, false);
    assert.equal(stale.comparison.autoChosen, null);

    assert.equal(checks['algorithm-stale.detected'].ok, true);
    assert.equal(checks['algorithm-stale.has-changes'].ok, true);
    assert.equal(checks['algorithm-stale.no-auto-update'].ok, true);
    assert.equal(result.scenarios['algorithm-stale'].stale, true);
    assert.equal(result.scenarios['algorithm-stale'].autoChosen, null);

    assert.equal(checks['conflict.quarantined'].ok, true);
    assert.equal(checks['conflict.no-auto-choice'].ok, true);
    assert.equal(checks['conflict.both-copies-kept'].ok, true);
    assert.equal(checks['conflict.explicit-required'].ok, true);
    assert.equal(checks['conflict.explicit-choice-applied'].ok, true);
    const conflict = result.scenarios.conflict;
    assert.equal(conflict.quarantine.code, 'same-sequence-hash-mismatch');
    assert.equal(conflict.autoChosen, null);
    assert.equal(conflict.copies.length, 2);
    assert.equal(conflict.withoutChoice.ok, false);
    assert.equal(conflict.explicit.ok, true);
    assert.equal(conflict.explicit.winner, 'rev-2');
  } finally {
    fs.rmSync(root, { recursive: true, force: true });
  }
});

test('учение не пишет без подтверждения и не трогает непустой каталог', () => {
  const root = temp('rita-drill-guard-');
  try {
    const refused = runDrill({ root, sqlite, clock: CLOCK });
    assert.equal(refused.ok, false);
    assert.equal(refused.code, 'confirmation-required');
    assert.deepEqual(fs.readdirSync(root), [], 'без подтверждения каталог остаётся пустым');

    const sentinel = path.join(root, 'sentinel.txt');
    fs.writeFileSync(sentinel, 'не трогать');
    const blocked = runDrill({ root, sqlite, clock: CLOCK, confirm: true });
    assert.equal(blocked.ok, false);
    assert.equal(blocked.code, 'root-not-empty');
    assert.equal(fs.readFileSync(sentinel, 'utf8'), 'не трогать');
    assert.deepEqual(fs.readdirSync(root), ['sentinel.txt']);
  } finally {
    fs.rmSync(root, { recursive: true, force: true });
  }
});

test('CLI учения на настоящем пути возвращает отчёт и код 0', () => {
  const root = temp('rita-drill-cli-');
  const unconfirmedRoot = temp('rita-drill-cli-no-');
  try {
    const run = spawnSync(process.execPath, [CLI, 'run', '--root', root, '--confirm', '--json'], {
      encoding: 'utf8',
    });
    assert.equal(run.status, 0, run.stderr);
    const report = JSON.parse(run.stdout);
    assert.equal(report.passed, true);
    assert.equal(report.scenarios['knowledge-damage'].restore.rows[0].fact, 'толщина 12');
    assert.equal(report.scenarios['algorithm-damage'].activation.ok, true);
    assert.ok(report.checks.every((check) => check.ok === true));

    const unconfirmed = spawnSync(process.execPath, [CLI, 'run', '--root', unconfirmedRoot, '--json'], {
      encoding: 'utf8',
    });
    assert.equal(unconfirmed.status, 3);
    const refused = JSON.parse(unconfirmed.stdout);
    assert.equal(refused.code, 'confirmation-required');
  } finally {
    fs.rmSync(root, { recursive: true, force: true });
    fs.rmSync(unconfirmedRoot, { recursive: true, force: true });
  }
});

test('снимок знания действительно в WAL, а восстановленная база читается отдельно', () => {
  const root = temp('rita-drill-wal-');
  try {
    const result = runDrill({ root, sqlite, clock: CLOCK, confirm: true });
    const sourceDb = path.join(root, 'knowledge-damage', 'source', 'knowledge.sqlite');
    const live = new DatabaseSync(sourceDb, { readOnly: true });
    try {
      assert.equal(live.prepare('PRAGMA journal_mode').get().journal_mode, 'wal');
      assert.equal(live.prepare('SELECT COUNT(*) AS n FROM knowledge').get().n, 3);
    } finally {
      live.close();
    }
    const restoredFile = path.join(result.scenarios['knowledge-damage'].restore.target, 'experience.sqlite');
    assert.equal(fs.existsSync(restoredFile), true);
    const restored = new DatabaseSync(restoredFile, { readOnly: true });
    try {
      assert.equal(restored.prepare('PRAGMA integrity_check').get().integrity_check, 'ok');
      assert.deepEqual(restored.prepare('SELECT fact FROM knowledge ORDER BY id').all().map((row) => row.fact),
        ['толщина 12', 'диаметр 9', 'алюминий']);
    } finally {
      restored.close();
    }
  } finally {
    fs.rmSync(root, { recursive: true, force: true });
  }
});
