// Стандартные изделия САПР МИР 4D для Риты (D-500m): встроенная библиотека assets/js/cad/library — параметрические модели.
//   node Rita/tools/lib-items.mjs sql            — каталог → Rita/kb/99-lib-items.sql (знание: id, название, материал, огибающая)
//   node Rita/tools/lib-items.mjs ops <json>     — [{id, key, at:[x,y,z] (мм, Z вверх), rotateDeg, orient}] → операции ядра и тела
import { catalogEntries, buildCatalogItem, instantiate } from '../../assets/js/cad/library/lib-core.mjs';
import { writeFileSync, readFileSync } from 'node:fs';
const mode = process.argv[2];
if (mode === 'sql') {
  const q = (s) => "'" + String(s ?? '').replace(/'/g, "''") + "'";
  const rows = [];
  for (const e of catalogEntries()) {
    let it; try { it = buildCatalogItem(e.id); } catch { continue; }
    const b = it.bbox; if (!b) continue;
    rows.push(`  (${q(e.id)}, ${q(e.family)}, ${q(e.size)}, ${q(it.name || e.title)}, ${q(e.standard || '')}, ${q(it.material || e.material || '')}, ${b.min.join(', ')}, ${b.max.join(', ')}, ${Number(it.massKg || 0).toFixed(3)})`);
  }
  const head = `-- Стандартные и покупные изделия САПР МИР 4D (D-500m): каталог встроенной библиотеки (assets/js/cad/library), выгружен
-- node Rita/tools/lib-items.mjs sql. Огибающая — в осях изделия (мм, Z вверх, точка вставки — 0,0,0); модель строит САПР.
CREATE TABLE IF NOT EXISTS rita_lib_item (
  id VARCHAR(60) NOT NULL PRIMARY KEY, family VARCHAR(30) NOT NULL, size VARCHAR(60) NOT NULL, title TEXT NOT NULL, standard TEXT,
  material VARCHAR(20), x0 REAL, y0 REAL, z0 REAL, x1 REAL, y1 REAL, z1 REAL, mass_kg REAL
);
`;
  const body = [];
  for (let i = 0; i < rows.length; i += 100) body.push('REPLACE INTO rita_lib_item (id, family, size, title, standard, material, x0, y0, z0, x1, y1, z1, mass_kg) VALUES\n' + rows.slice(i, i + 100).join(',\n') + ';');
  writeFileSync(new URL('../kb/99-lib-items.sql', import.meta.url), head + body.join('\n') + '\n');
  console.log('изделий ' + rows.length);
} else if (mode === 'ops') {
  const list = JSON.parse(readFileSync(process.argv[3], 'utf8'));
  const out = { ops: [], bodies: [] };
  for (const p of list) {
    const it = buildCatalogItem(p.key);
    const r = instantiate(it, { prefix: p.id, at: p.at, rotateDeg: p.rotateDeg || 0, orient: p.orient || '+z' });
    out.ops.push(...r.ops);
    for (const rt of r.roots) out.bodies.push({ body: rt.rootOp, final: rt.finalOp, title: (p.title ? p.title + ': ' : '') + rt.title, material: rt.material, key: p.key });
  }
  process.stdout.write(JSON.stringify(out));
}
