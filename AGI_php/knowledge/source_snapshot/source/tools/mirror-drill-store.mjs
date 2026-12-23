/**
 * Сквозное моделирование повреждения зеркала памяти и алгоритмов в изолированном каталоге.
 *
 * Учение само создаёт тестовые хранилища: пишет знание в SQLite, делает согласованный снимок,
 * копирует его в отдельное зеркало, публикует версию алгоритма и переносит артефакты в зеркало.
 * Затем портит одну запись и один артефакт, проверяет обнаружение и безопасно восстанавливает.
 * Отдельно проверяются обе повреждённые копии, устаревшее зеркало и конфликт: ни в одном случае
 * система не выбирает «правду» молча.
 *
 * Учение ничего не трогает за пределами указанного пустого каталога. Уровень независимости
 * носителей показывается по `st_dev`; два каталога на одном диске защитой от его отказа не считаются.
 */
import fs from 'node:fs';
import path from 'node:path';
import { createHash } from 'node:crypto';
import {
  DRILL_SCHEMA, compareKnowledgeState, detectionCode, summarizeDrill,
} from '../mirror/drill.mjs';
import { DB_OBJECT, openSnapshotStore } from '../mirror/sqlite-snapshot.mjs';
import { openStore as openAlgorithmStore } from './mirror-algorithms-store.mjs';
import { openArtifactMirror } from './mirror-artifacts-store.mjs';
import { openStore as openQuarantineStore } from './mirror-quarantine-store.mjs';

const digest = (bytes) => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;
const sameRows = (left, right) => JSON.stringify(left) === JSON.stringify(right);

function deviceOf(dir) {
  try { return String(fs.statSync(dir).dev); } catch { return null; }
}

function describePairIndependence(leftDir, rightDir) {
  const left = deviceOf(leftDir);
  const right = deviceOf(rightDir);
  if (left !== null && right !== null && left === right) {
    return {
      independence: 'same-device',
      primaryDevice: left,
      mirrorDevice: right,
      description: 'Один и тот же носитель (st_dev совпадает) — это не защита от отказа диска',
    };
  }
  if (left !== null && right !== null) {
    return {
      independence: 'unknown',
      primaryDevice: left,
      mirrorDevice: right,
      description: 'st_dev различается, но физическая независимость носителей этим не доказана',
    };
  }
  return {
    independence: 'unknown',
    primaryDevice: left,
    mirrorDevice: right,
    description: 'Независимость носителя не проверена',
  };
}

function createKnowledgeDatabase(file, sqlite, rows) {
  fs.mkdirSync(path.dirname(file), { recursive: true });
  const db = new sqlite.DatabaseSync(file);
  try {
    db.exec('PRAGMA journal_mode = WAL');
    db.exec('CREATE TABLE knowledge (id INTEGER PRIMARY KEY, topic TEXT NOT NULL, fact TEXT NOT NULL)');
    const insert = db.prepare('INSERT INTO knowledge (id, topic, fact) VALUES (?, ?, ?)');
    for (const row of rows) insert.run(row.id, row.topic, row.fact);
  } finally {
    db.close();
  }
}

function readKnowledge(file, sqlite) {
  const db = new sqlite.DatabaseSync(file, { readOnly: true });
  try {
    return db.prepare('SELECT id, topic, fact FROM knowledge ORDER BY id').all()
      .map((row) => ({ id: Number(row.id), topic: String(row.topic), fact: String(row.fact) }));
  } finally {
    db.close();
  }
}

function corruptKnowledgeSnapshot(store, snapshotId, sqlite, fact) {
  const file = path.join(store.snapshotsDir, snapshotId, DB_OBJECT);
  const db = new sqlite.DatabaseSync(file);
  try {
    try { db.exec('PRAGMA journal_mode = DELETE'); } catch {}
    db.prepare('UPDATE knowledge SET fact = ? WHERE id = 1').run(fact);
  } finally {
    db.close();
  }
  for (const suffix of ['-wal', '-shm', '-journal']) {
    try { fs.rmSync(`${file}${suffix}`, { force: true }); } catch {}
  }
  return { file, fact };
}

function setupKnowledgePair(dir, { sqlite, clock, stamp, rows }) {
  const dbFile = path.join(dir, 'source', 'knowledge.sqlite');
  createKnowledgeDatabase(dbFile, sqlite, rows);
  const primaryRoot = path.join(dir, 'primary');
  const mirrorRoot = path.join(dir, 'mirror');
  const primary = openSnapshotStore(primaryRoot, { sqlite, clock });
  const created = primary.create({
    sourcePath: dbFile,
    sourceId: 'drill-knowledge',
    scope: 'desktop-memory',
    timestamp: stamp(0),
    actorId: 'drill',
    reason: 'сквозное моделирование повреждения',
  });
  if (!created.ok) throw new Error(`Не удалось создать снимок знания: ${created.code}`);
  const snapshotId = created.snapshotId;
  const mirrorTarget = path.join(mirrorRoot, 'snapshots', snapshotId);
  fs.mkdirSync(path.dirname(mirrorTarget), { recursive: true });
  fs.cpSync(path.join(primary.snapshotsDir, snapshotId), mirrorTarget, { recursive: true });
  const mirror = openSnapshotStore(mirrorRoot, { sqlite, clock });
  const mirrorCheck = mirror.verify({ snapshotId });
  if (!mirrorCheck.ok) throw new Error(`Зеркало снимка не прошло проверку: ${mirrorCheck.code}`);
  return {
    dir,
    dbFile,
    primary,
    mirror,
    snapshotId,
    created,
    independence: describePairIndependence(primaryRoot, mirrorRoot),
  };
}

function detectOf(check) {
  const result = Array.isArray(check?.results) ? check.results[0] : check;
  return {
    ok: check?.ok === true,
    code: result?.code ?? check?.code ?? 'unknown',
    reason: result?.reason ?? check?.reason ?? null,
  };
}

function knowledgeDamageScenario(root, { sqlite, clock, stamp }) {
  const base = path.join(root, 'knowledge-damage');
  const rows = [
    { id: 1, topic: 'основание', fact: 'толщина 12' },
    { id: 2, topic: 'отверстие', fact: 'диаметр 9' },
    { id: 3, topic: 'материал', fact: 'алюминий' },
  ];
  const pair = setupKnowledgePair(base, { sqlite, clock, stamp, rows });
  const original = readKnowledge(pair.dbFile, sqlite);
  const corrupted = corruptKnowledgeSnapshot(pair.primary, pair.snapshotId, sqlite, 'ИСКАЖЕНО');
  const primaryCheck = detectOf(pair.primary.verify({ snapshotId: pair.snapshotId }));
  const mirrorCheck = detectOf(pair.mirror.verify({ snapshotId: pair.snapshotId }));
  const target = path.join(base, 'restored');
  const restore = pair.mirror.restore({
    snapshotId: pair.snapshotId,
    targetDir: target,
    actorId: 'drill',
    reason: 'восстановление после повреждения записи',
    confirm: true,
  });
  const restored = restore.ok ? readKnowledge(path.join(target, DB_OBJECT), sqlite) : null;
  const checks = [
    { id: 'knowledge-damage.detected', ok: !primaryCheck.ok && detectionCode(primaryCheck.code), detail: primaryCheck },
    { id: 'knowledge-damage.code-known', ok: primaryCheck.code !== 'unknown', detail: primaryCheck.code },
    { id: 'knowledge-damage.mirror-intact', ok: mirrorCheck.ok === true, detail: mirrorCheck },
    { id: 'knowledge-damage.restored', ok: restore.ok === true && restore.code === 'restored', detail: restore.code },
    { id: 'knowledge-damage.bytes-match', ok: restored !== null && sameRows(restored, original), detail: { restored, original } },
    { id: 'knowledge-damage.copy-retained', ok: fs.existsSync(corrupted.file), detail: corrupted.file },
    { id: 'knowledge-damage.independence-stated', ok: pair.independence.independence !== null, detail: pair.independence },
  ];
  return {
    id: 'knowledge-damage',
    independence: pair.independence,
    original,
    corrupted,
    primary: primaryCheck,
    mirror: mirrorCheck,
    restore: {
      ok: restore.ok === true,
      code: restore.code,
      snapshotId: restore.snapshotId ?? null,
      target: restore.ok ? restore.target : null,
      rows: restored,
    },
    checks,
  };
}

function knowledgeBothCorruptedScenario(root, { sqlite, clock, stamp }) {
  const base = path.join(root, 'knowledge-both-corrupted');
  const rows = [
    { id: 1, topic: 'основание', fact: 'толщина 12' },
    { id: 2, topic: 'отверстие', fact: 'диаметр 9' },
  ];
  const pair = setupKnowledgePair(base, { sqlite, clock, stamp, rows });
  corruptKnowledgeSnapshot(pair.primary, pair.snapshotId, sqlite, 'ИСКАЖЕНО-1');
  corruptKnowledgeSnapshot(pair.mirror, pair.snapshotId, sqlite, 'ИСКАЖЕНО-2');
  const primaryCheck = detectOf(pair.primary.verify({ snapshotId: pair.snapshotId }));
  const mirrorCheck = detectOf(pair.mirror.verify({ snapshotId: pair.snapshotId }));
  const target = path.join(base, 'restored');
  const restore = pair.mirror.restore({
    snapshotId: pair.snapshotId,
    targetDir: target,
    actorId: 'drill',
    reason: 'попытка восстановления при двух повреждённых копиях',
    confirm: true,
  });
  const comparison = compareKnowledgeState({
    primary: pair.primary.list()[0],
    mirror: pair.mirror.list()[0],
  });
  const checks = [
    { id: 'knowledge-both.detected-primary', ok: !primaryCheck.ok && detectionCode(primaryCheck.code), detail: primaryCheck },
    { id: 'knowledge-both.detected-mirror', ok: !mirrorCheck.ok && detectionCode(mirrorCheck.code), detail: mirrorCheck },
    { id: 'knowledge-both.no-auto-recovery', ok: restore.ok === false && restore.code === 'no-verified-snapshot', detail: restore.code },
    { id: 'knowledge-both.no-target', ok: !fs.existsSync(target), detail: target },
    { id: 'knowledge-both.no-auto-choice', ok: comparison.autoChosen === null && comparison.usableAsTruth === false, detail: comparison },
  ];
  return {
    id: 'knowledge-both-corrupted',
    primary: primaryCheck,
    mirror: mirrorCheck,
    restore: { ok: restore.ok === true, code: restore.code, reason: restore.reason ?? null },
    comparison,
    checks,
  };
}

function knowledgeStaleScenario(root, { sqlite, clock, stamp }) {
  const base = path.join(root, 'knowledge-stale');
  const rows = [
    { id: 1, topic: 'основание', fact: 'толщина 12' },
    { id: 2, topic: 'отверстие', fact: 'диаметр 9' },
    { id: 3, topic: 'материал', fact: 'алюминий' },
  ];
  const pair = setupKnowledgePair(base, { sqlite, clock, stamp, rows });
  const db = new sqlite.DatabaseSync(pair.dbFile);
  try {
    db.prepare('INSERT INTO knowledge (id, topic, fact) VALUES (?, ?, ?)').run(4, 'покрытие', 'анодирование');
  } finally {
    db.close();
  }
  const newer = pair.primary.create({
    sourcePath: pair.dbFile,
    sourceId: 'drill-knowledge',
    scope: 'desktop-memory',
    timestamp: stamp(60),
    actorId: 'drill',
    reason: 'источник ушёл вперёд после зеркалирования',
  });
  if (!newer.ok) throw new Error(`Не удалось создать новый снимок: ${newer.code}`);
  const primaryLatest = pair.primary.list()[0];
  const mirrorLatest = pair.mirror.list()[0];
  const comparison = compareKnowledgeState({ primary: primaryLatest, mirror: mirrorLatest });
  const mirrorCheck = detectOf(pair.mirror.verify({ snapshotId: mirrorLatest.id }));
  const checks = [
    { id: 'knowledge-stale.detected', ok: comparison.code === 'mirror-stale' && comparison.stale === true, detail: comparison },
    { id: 'knowledge-stale.lag', ok: comparison.lag === '1', detail: comparison.lag },
    { id: 'knowledge-stale.no-auto-promotion', ok: comparison.usableAsTruth === false && comparison.autoChosen === null, detail: comparison },
    { id: 'knowledge-stale.old-copy-intact', ok: mirrorCheck.ok === true, detail: mirrorCheck },
    { id: 'knowledge-stale.newer-source', ok: primaryLatest.id !== mirrorLatest.id, detail: { primary: primaryLatest.id, mirror: mirrorLatest.id } },
  ];
  return {
    id: 'knowledge-stale',
    primary: { id: primaryLatest.id, sequence: primaryLatest.sequence, manifestHash: primaryLatest.manifestHash },
    mirror: { id: mirrorLatest.id, sequence: mirrorLatest.sequence, manifestHash: mirrorLatest.manifestHash },
    comparison,
    mirrorVerify: mirrorCheck,
    checks,
  };
}

const ALGORITHM_FILES = {
  'code/a.mjs': "import { b } from './b.mjs';\nexport const a = b + 1;\n",
  'code/b.mjs': 'export const b = 1;\n',
};

const ALGORITHM_REGISTRY = {
  schemaVersion: 'rita-algorithms-registry/1',
  version: '1.0.0',
  roots: [{ id: 'code', path: 'code', language: 'js', extensions: ['.mjs'] }],
  files: [],
  excluded: [{ id: 'kb-sql', kind: 'knowledge', path: 'kb', reason: 'SQL-данные, а не алгоритм' }],
};

function writeAlgorithmRepository(dir, files = ALGORITHM_FILES) {
  for (const [file, text] of Object.entries(files)) {
    const target = path.join(dir, file);
    fs.mkdirSync(path.dirname(target), { recursive: true });
    fs.writeFileSync(target, text);
  }
  return dir;
}

function openMirror(base, tier, { algorithmsStoreDir, repository, clock }) {
  const destinationRoot = path.join(base, 'destination');
  return openArtifactMirror({
    algorithmsStoreDir,
    repository,
    destinationRoot,
    mirrorRoot: path.join(destinationRoot, 'mirror'),
    activationRoot: path.join(destinationRoot, 'deploy'),
    tier,
    clock,
  });
}

function setupAlgorithmMirrors(base, { clock, stamp, files = ALGORITHM_FILES }) {
  const repository = writeAlgorithmRepository(path.join(base, 'repo'), files);
  const algorithmsStoreDir = path.join(base, 'algorithms-store');
  const algorithms = openAlgorithmStore(algorithmsStoreDir, {
    root: repository,
    runtime: { node: null },
    clock,
  });
  const published = algorithms.publish({ registry: ALGORITHM_REGISTRY, timestamp: stamp(0) });
  if (!published.ok) throw new Error(`Не удалось опубликовать manifest алгоритмов: ${published.code}`);
  const first = openMirror(path.join(base, 'a'), 'algorithms', { algorithmsStoreDir, repository, clock });
  const second = openMirror(path.join(base, 'b'), 'algorithms-copy', { algorithmsStoreDir, repository, clock });
  const firstMirror = first.mirror({ actorId: 'drill', reason: 'первое зеркало', timestamp: stamp(10) });
  const secondMirror = second.mirror({ actorId: 'drill', reason: 'второе зеркало', timestamp: stamp(11) });
  if (!firstMirror.ok) throw new Error(`Первое зеркало не создано: ${firstMirror.code}`);
  if (!secondMirror.ok) throw new Error(`Второе зеркало не создано: ${secondMirror.code}`);
  return {
    base,
    repository,
    algorithmsStoreDir,
    algorithms,
    published,
    first,
    second,
    firstMirror,
    secondMirror,
    independence: describePairIndependence(path.join(base, 'a', 'destination', 'mirror'),
      path.join(base, 'b', 'destination', 'mirror')),
  };
}

function corruptArtifact(mirrorRoot, tier, backupId, artifactId) {
  const file = path.join(mirrorRoot, 'backups', tier, backupId, 'objects', artifactId);
  const before = fs.readFileSync(file);
  const after = Buffer.from(before);
  after[0] = after[0] === 0x61 ? 0x62 : 0x61;
  fs.writeFileSync(file, after);
  return { file, artifactId, sizeKept: before.length === after.length, beforeHash: digest(before), afterHash: digest(after) };
}

function detectAlgorithm(mirror, record) {
  const check = mirror.verify({ backupId: record.backupId, tier: record.tier });
  const issues = check.issues ?? check.results?.[0]?.issues ?? [];
  return {
    ok: check.ok === true,
    code: check.code ?? 'unknown',
    issues,
    artifactHashMismatch: issues.some((issue) => issue.code === 'artifact-hash-mismatch'),
  };
}

function algorithmDamageScenario(root, { clock, stamp }) {
  const base = path.join(root, 'algorithm-damage');
  const setup = setupAlgorithmMirrors(base, { clock, stamp });
  const reference = fs.readFileSync(path.join(setup.repository, 'code/b.mjs'));
  const corrupted = corruptArtifact(setup.first.mirrorRoot, setup.firstMirror.tier, setup.firstMirror.backupId, 'code.b');
  const firstCheck = detectAlgorithm(setup.first, setup.firstMirror);
  const secondCheck = detectAlgorithm(setup.second, setup.secondMirror);
  const refused = setup.first.readVerifiedCopy({
    backupId: setup.firstMirror.backupId,
    tier: setup.firstMirror.tier,
  });
  const refusedTarget = path.join(base, 'a', 'destination', 'deploy', 'release');
  const refusedActivation = setup.first.activate({
    target: refusedTarget,
    confirm: true,
    actorId: 'drill',
    reason: 'попытка активации повреждённой копии',
    backupId: setup.firstMirror.backupId,
    tier: setup.firstMirror.tier,
    timestamp: stamp(20),
  });
  const deployTarget = path.join(base, 'b', 'destination', 'deploy', 'release');
  const activation = setup.second.activate({
    target: deployTarget,
    confirm: true,
    actorId: 'drill',
    reason: 'восстановление из целого зеркала',
    backupId: setup.secondMirror.backupId,
    tier: setup.secondMirror.tier,
    timestamp: stamp(21),
  });
  const deployed = activation.ok ? fs.readFileSync(path.join(deployTarget, 'code/b.mjs')) : null;
  const checks = [
    { id: 'algorithm-damage.detected', ok: !firstCheck.ok && firstCheck.artifactHashMismatch, detail: firstCheck },
    { id: 'algorithm-damage.corrupt-copy-refused', ok: refused.ok === false, detail: refused.code },
    { id: 'algorithm-damage.corrupt-copy-not-activated', ok: refusedActivation.ok === false, detail: refusedActivation.code },
    { id: 'algorithm-damage.second-mirror-intact', ok: secondCheck.ok === true, detail: secondCheck },
    { id: 'algorithm-damage.restored', ok: activation.ok === true && activation.code === 'activated', detail: activation.code },
    { id: 'algorithm-damage.bytes-match', ok: deployed !== null && digest(deployed) === digest(reference), detail: activation.code },
    { id: 'algorithm-damage.independence-stated', ok: setup.independence.independence !== null, detail: setup.independence },
  ];
  return {
    id: 'algorithm-damage',
    independence: setup.independence,
    corrupted,
    first: firstCheck,
    second: secondCheck,
    refused: { ok: refused.ok === true, code: refused.code },
    refusedActivation: { ok: refusedActivation.ok === true, code: refusedActivation.code },
    activation: { ok: activation.ok === true, code: activation.code, target: activation.ok ? activation.target : null },
    checks,
  };
}

function algorithmBothCorruptedScenario(root, { clock, stamp }) {
  const base = path.join(root, 'algorithm-both-corrupted');
  const setup = setupAlgorithmMirrors(base, { clock, stamp });
  corruptArtifact(setup.first.mirrorRoot, setup.firstMirror.tier, setup.firstMirror.backupId, 'code.b');
  corruptArtifact(setup.second.mirrorRoot, setup.secondMirror.tier, setup.secondMirror.backupId, 'code.a');
  const firstCheck = detectAlgorithm(setup.first, setup.firstMirror);
  const secondCheck = detectAlgorithm(setup.second, setup.secondMirror);
  const firstTarget = path.join(base, 'a', 'destination', 'deploy', 'release');
  const secondTarget = path.join(base, 'b', 'destination', 'deploy', 'release');
  const firstActivation = setup.first.activate({
    target: firstTarget, confirm: true, actorId: 'drill', reason: 'проверка двух повреждённых копий',
    backupId: setup.firstMirror.backupId, tier: setup.firstMirror.tier, timestamp: stamp(20),
  });
  const secondActivation = setup.second.activate({
    target: secondTarget, confirm: true, actorId: 'drill', reason: 'проверка двух повреждённых копий',
    backupId: setup.secondMirror.backupId, tier: setup.secondMirror.tier, timestamp: stamp(21),
  });
  const checks = [
    { id: 'algorithm-both.detected-first', ok: !firstCheck.ok && firstCheck.artifactHashMismatch, detail: firstCheck },
    { id: 'algorithm-both.detected-second', ok: !secondCheck.ok && secondCheck.artifactHashMismatch, detail: secondCheck },
    { id: 'algorithm-both.no-auto-recovery', ok: firstActivation.ok === false && secondActivation.ok === false, detail: { first: firstActivation.code, second: secondActivation.code } },
    { id: 'algorithm-both.no-target', ok: !fs.existsSync(firstTarget) && !fs.existsSync(secondTarget), detail: { firstTarget, secondTarget } },
  ];
  return {
    id: 'algorithm-both-corrupted',
    first: firstCheck,
    second: secondCheck,
    activation: { first: firstActivation.code, second: secondActivation.code, autoChosen: null },
    checks,
  };
}

function algorithmStaleScenario(root, { clock, stamp }) {
  const base = path.join(root, 'algorithm-stale');
  const setup = setupAlgorithmMirrors(base, { clock, stamp });
  fs.writeFileSync(path.join(setup.repository, 'code/a.mjs'),
    "import { b } from './b.mjs';\nexport const a = b + 2;\n");
  const republished = setup.algorithms.publish({ registry: ALGORITHM_REGISTRY, timestamp: stamp(60) });
  if (!republished.ok) throw new Error(`Не удалось опубликовать новую версию: ${republished.code}`);
  const status = setup.first.status({ tier: 'algorithms' });
  const checks = [
    { id: 'algorithm-stale.detected', ok: status.stale === true, detail: status.stale },
    { id: 'algorithm-stale.has-changes', ok: Array.isArray(status.changes) && status.changes.length > 0, detail: status.changes },
    { id: 'algorithm-stale.no-auto-update', ok: status.stale === true && status.latest?.verified === true, detail: status.latest },
    { id: 'algorithm-stale.source-current', ok: status.current?.manifestHash === republished.manifest.hash, detail: status.current },
  ];
  return {
    id: 'algorithm-stale',
    stale: status.stale === true,
    changes: status.changes,
    current: status.current,
    latest: status.latest,
    autoChosen: null,
    checks,
  };
}

function event(revisionId, sequence, hash) {
  return {
    sourceId: 'drill-knowledge',
    scope: 'knowledge',
    epoch: 'epoch-drill',
    version: 'v1',
    revisionId,
    sequence,
    manifestHash: hash,
  };
}

function conflictScenario(root, { clock }) {
  const base = path.join(root, 'conflict');
  const store = openQuarantineStore(base, { clock });
  const hashA = `sha256:${'a'.repeat(64)}`;
  const hashB = `sha256:${'b'.repeat(64)}`;
  const hashC = `sha256:${'c'.repeat(64)}`;
  const first = store.record(event('rev-1', '1', hashA), Buffer.from('{"fact":"толщина 12"}'));
  const second = store.record(event('rev-2', '2', hashB), Buffer.from('{"fact":"толщина 14"}'));
  const incoming = store.record(event('rev-2b', '2', hashC), Buffer.from('{"fact":"толщина 16"}'));
  const before = store.inspect();
  const conflict = before.conflicts.find((item) => item.id === incoming.record?.id) ?? before.conflicts[0] ?? null;
  const withoutChoice = store.resolve({
    conflictId: conflict?.id,
    actorId: 'drill',
    reason: 'попытка разрешить без выбора',
  });
  const afterRefusal = store.inspect();
  const explicit = store.resolve({
    conflictId: conflict?.id,
    choiceRevisionId: 'rev-2',
    actorId: 'drill',
    reason: 'явный выбор проверенной ревизии',
  });
  const after = store.inspect();
  const resolved = after.conflicts.find((item) => item.id === conflict?.id) ?? null;
  const checks = [
    { id: 'conflict.quarantined', ok: incoming.action === 'quarantine' && incoming.code === 'same-sequence-hash-mismatch', detail: { action: incoming.action, code: incoming.code } },
    { id: 'conflict.no-auto-choice', ok: before.chains[0]?.applied?.revisionId === 'rev-2' && before.blocked.length > 0, detail: before.chains[0]?.applied ?? null },
    { id: 'conflict.both-copies-kept', ok: Array.isArray(conflict?.copies) && conflict.copies.length === 2, detail: conflict?.copies ?? [] },
    { id: 'conflict.explicit-required', ok: withoutChoice.ok === false && afterRefusal.conflicts.some((item) => item.id === conflict?.id && item.status === 'open'), detail: withoutChoice.code },
    { id: 'conflict.explicit-choice-applied', ok: explicit.ok === true && resolved?.status === 'resolved' && resolved?.chosenRevision === 'rev-2', detail: explicit },
    { id: 'conflict.initial-applied', ok: first.action === 'apply' && second.action === 'apply', detail: { first: first.action, second: second.action } },
  ];
  return {
    id: 'conflict',
    quarantine: { action: incoming.action, code: incoming.code, conflictId: conflict?.id ?? null },
    appliedBefore: before.chains[0]?.applied ?? null,
    copies: conflict?.copies ?? [],
    withoutChoice: { ok: withoutChoice.ok === true, code: withoutChoice.code },
    explicit: { ok: explicit.ok === true, winner: explicit.winner?.revisionId ?? null },
    autoChosen: null,
    checks,
  };
}

/**
 * Прогнать все сценарии учения. Каталог обязан быть пустым: учение не перезаписывает
 * пользовательские данные и не убирает существующие копии.
 */
export function runDrill({ root, sqlite = null, clock = () => new Date(), confirm = false } = {}) {
  if (typeof root !== 'string' || root.length === 0) {
    return { ok: false, code: 'root-required', reason: 'Нужен каталог для изолированных тестовых хранилищ' };
  }
  if (!sqlite?.DatabaseSync) {
    return { ok: false, code: 'sqlite-unavailable', reason: 'node:sqlite недоступен' };
  }
  if (confirm !== true) {
    return { ok: false, code: 'confirmation-required', reason: 'Учение пишет тестовые хранилища; нужно явное подтверждение' };
  }
  const rootDir = path.resolve(root);
  if (fs.existsSync(rootDir)) {
    const entries = fs.readdirSync(rootDir);
    if (entries.length > 0) {
      return { ok: false, code: 'root-not-empty', reason: 'Каталог учения должен быть пустым: чужие копии не перезаписываются' };
    }
  } else {
    fs.mkdirSync(rootDir, { recursive: true, mode: 0o700 });
  }

  const start = clock();
  const stamp = (seconds) => new Date(start.getTime() + seconds * 1000).toISOString();
  const options = { sqlite, clock, stamp };

  const scenarios = {
    'knowledge-damage': knowledgeDamageScenario(rootDir, options),
    'knowledge-both-corrupted': knowledgeBothCorruptedScenario(rootDir, options),
    'knowledge-stale': knowledgeStaleScenario(rootDir, options),
    'algorithm-damage': algorithmDamageScenario(rootDir, options),
    'algorithm-both-corrupted': algorithmBothCorruptedScenario(rootDir, options),
    'algorithm-stale': algorithmStaleScenario(rootDir, options),
    'conflict': conflictScenario(rootDir, { clock }),
  };
  const summary = summarizeDrill({ scenarios });
  return {
    ok: summary.passed,
    code: summary.passed ? 'ok' : 'drill-failed',
    schema: DRILL_SCHEMA,
    root: rootDir,
    isolation: {
      root: rootDir,
      note: 'Все сценарии пишут только в этот каталог; рабочие хранилища не читаются и не изменяются',
    },
    scenarios,
    checks: summary.checks,
    passed: summary.passed,
  };
}
