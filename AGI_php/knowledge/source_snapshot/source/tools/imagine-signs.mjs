#!/usr/bin/env node
// Подписи силуэтов образов (Rita/docs/30-IMAGINATION.md, раздел 8; D-231m): Рита «рассматривает» свои каркасы — для
// каждой строки rita_wireframe строит силуэт сбоку, спереди и сверху и считает его признаки тем же кодом, что зрение
// считает объекты кадра. Результат — Rita/kb/99-brain-imagine-signs.sql (таблица rita_wireframe_sign), по нему мозг
// сверяет увиденное с воображаемым (mind/RitaRecognize.php).
//   node Rita/tools/imagine-signs.mjs           — пересчитать и записать
//   node Rita/tools/imagine-signs.mjs --check   — код 1, если файл устарел (каркасы менялись)
import { execFileSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync, writeFileSync, existsSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { signature, VIEWS } from '../js/rita-imagine-sight.mjs';

const ROOT = path.resolve(path.dirname(decodeURIComponent(new URL(import.meta.url).pathname)), '..', '..');
const OUT = path.join(ROOT, 'Rita/kb/99-brain-imagine-signs.sql');
const FIELDS = ['aspect', 'extent', 'circularity', 'convexity', 'elongation', 'holes', 'corners', 'symmetry'];

/** Каркасы из памяти: развернуть kb во временную SQLite и прочитать rita_wireframe и rita_wireframe_part. */
export function loadFrames() {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-signs-'));
  try {
    const code = `require '${ROOT}/Rita/brain/infra/RitaMemory.php'; $m = RitaMemory::open('${dir}/b.sqlite'); $m->deploy(null, '${dir}/memory');
      echo json_encode(['frames' => $m->rows('SELECT concept, frame, length, width, height FROM rita_wireframe ORDER BY concept'),
        'parts' => $m->rows('SELECT * FROM rita_wireframe_part ORDER BY frame, n')], JSON_UNESCAPED_UNICODE);`;
    return JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8', maxBuffer: 64 << 20 }));
  } finally { rmSync(dir, { recursive: true, force: true }); }
}

export function build({ frames, parts }) {
  const byFrame = new Map();
  for (const p of parts) {
    if (!byFrame.has(p.frame)) byFrame.set(p.frame, []);
    byFrame.get(p.frame).push({ part: p.part, prim: p.prim, c: [+p.cx, +p.cy, +p.cz], s: [+p.sx, +p.sy, +p.sz], joint: p.joint, concept: p.concept });
  }
  const rows = [];
  for (const f of frames) {
    const sig = signature(byFrame.get(f.frame) ?? [], [+f.length, +f.width, +f.height]);
    for (const view of VIEWS) {
      const s = sig[view];
      if (!s) continue;
      rows.push(`  ('${f.concept}', '${view}', ${FIELDS.map((k) => (k === 'holes' || k === 'corners' ? s[k] : Math.round(s[k] * 100))).join(', ')})`);
    }
  }
  return `-- Сгенерировано: node Rita/tools/imagine-signs.mjs (не править вручную). Подписи силуэтов образов — признаки силуэта
-- каркаса (Rita/js/rita-imagine-sight.mjs) в трёх видах, тем же кодом, что зрение (Rita/js/rita-see.mjs); доли ×100,
-- holes и corners — штуки. Сверка увиденного с воображаемым — mind/RitaRecognize.php (D-231m).
CREATE TABLE IF NOT EXISTS rita_wireframe_sign (
  concept     VARCHAR(60) NOT NULL,
  view        VARCHAR(8) NOT NULL,
  aspect      INTEGER NOT NULL,
  extent      INTEGER NOT NULL,
  circularity INTEGER NOT NULL,
  convexity   INTEGER NOT NULL,
  elongation  INTEGER NOT NULL,
  holes       INTEGER NOT NULL,
  corners     INTEGER NOT NULL,
  symmetry    INTEGER NOT NULL,
  PRIMARY KEY (concept, view)
);
DELETE FROM rita_wireframe_sign;
REPLACE INTO rita_wireframe_sign (concept, view, ${FIELDS.join(', ')}) VALUES
${rows.join(',\n')};
`;
}

if (import.meta.url === `file://${process.argv[1]}`) {
  const sql = build(loadFrames());
  if (process.argv.includes('--check')) {
    const same = existsSync(OUT) && readFileSync(OUT, 'utf8') === sql;
    if (!same) { console.error('Подписи силуэтов устарели: node Rita/tools/imagine-signs.mjs'); process.exit(1); }
    console.log('подписи силуэтов в порядке');
  } else {
    writeFileSync(OUT, sql);
    console.log(`${OUT}: ${sql.split('\n').filter((l) => l.startsWith("  ('")).length} подписей`);
  }
}
