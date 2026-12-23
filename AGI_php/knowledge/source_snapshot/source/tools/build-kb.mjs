#!/usr/bin/env node
/**
 * Сборка снимка базы знаний Риты: SQL-файлы Rita/kb/*.sql (тот же SQL, что сервер загружает в MySQL) → SQLite в
 * памяти (node:sqlite) → Rita/snapshot/kb.json — все таблицы, которые читает ядро JavaScript (Rita/js/).
 * Снимок встроен в сайт, приложение и мобильную сборку: Рита работает и без сервера. На сайте свежие веса (общие
 * выученные поправки) отдаёт сервер — GET /api/v1/rita/kb.
 *
 *   node Rita/tools/build-kb.mjs           — собрать
 *   node Rita/tools/build-kb.mjs --check   — снимок совпадает с SQL (для run-all)
 */
import { DatabaseSync } from 'node:sqlite';
import fs from 'node:fs';
import path from 'node:path';
import { createHash } from 'node:crypto';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const KB_DIR = path.join(ROOT, 'Rita', 'kb');
const OUT = path.join(ROOT, 'Rita', 'snapshot', 'kb.json');
const CATALOG_DIR = path.join(ROOT, 'Rita', 'snapshot', 'catalogs');

/** Таблицы снимка: имя → столбцы (порядок строк — по первичному ключу, чтобы снимок не менялся без причины). */
export const SNAPSHOT_TABLES = Object.freeze({
  meta: 'k', command: 'ord, name', value_type: 'name', slot: 'command, ord, slot', enum_value: 'enum, value',
  slot_combo: 'command, val_kind', type_fit: 'val_kind, type', lexeme: 'form, concept', cue_slot: 'cue, command, slot',
  enum_map: 'concept, enum', const: 'concept, slot', ref_role: 'command, prep, slot', weight: 'feature, target', stage: 'seq', param: 'k',
  material: 'name', thread: 'size', unit: 'form', numword: 'form', example: 'id',
  part_role: 'part', product: 'name', product_param: 'product, param', product_kind: 'name', option: 'scope, name', rule: 'id', rule_fix: 'id', genus: 'word, product',
  // два режима — переходные (Rita/docs/16-CURRENT-STATE.md)
  mode: 'k', funnel_alias: 'kind, from_value', requirement: 'name', dialog_rule: 'id', decision_criterion: 'name',
  // свободное общение (02-talk-schema.sql, 78-talk.sql)
  talk_act: 'id', talk_reply: 'act, ord, id', self: 'k',
  // грамматика и смысл (03-grammar-schema.sql)
  pos: 'code', grammeme: 'code', paradigm: 'id', ending: 'paradigm, gram', lemma: 'lemma', affix: 'affix', root: 'root',
  wf_model: 'id', deriv: 'derived, base, affix', role: 'code', pattern: 'id', frame: 'command, role, slot', role_hint: 'concept, role',
  // знания и связи (20-knowledge-schema.sql)
  entity: 'id', link: 'from_id, to_id, rel', fact: 'id', story_tpl: 'id', book: 'id', formula: 'id', solver: 'id',
  // рассуждение (30-reason-schema.sql)
  reason: 'id', answer_tpl: 'id',
  // проектирование (99-design-00-schema.sql, 99-draw-00-schema.sql): контракт и правила — решатель Rita/js/rita-designer.mjs
  design_domain: 'domain', design_var: 'domain, var', design_calc: 'domain, n, id', design_limit: 'domain, id', design_child: 'domain, n', design_emit: 'domain, n',
  draw_rule: 'id', design_norm: 'domain, n', design_norm_value: 'id',
  // единицы для разговора с решателем (П-48): формы СИ и записи единиц областей
  si_unit: 'form', unit_alias: 'form',
  // Engineering hot data: large dimensional catalogs stay in lazy files.
  eng_material: 'id', eng_material_temp: 'material_id, T_c', eng_func: 'id', eng_principle: 'func_id, n', eng_port: 'concept, port_name',
  eng_factor_curve: 'factor_kind, feature, x, id', eng_allowable: 'material_id, load_kind, temp_min_c, id',
  eng_friction: 'joint_kind, surface, condition, id',
});

/** Large engineering tables are loaded only when a design needs them. */
export const CATALOG_TABLES = Object.freeze({
  profiles: ['eng_profile'],
  fasteners: ['eng_std_part'],
  'bearings-seals': ['eng_std_part'],
  'drives-motors': ['eng_std_part', 'eng_cable', 'eng_drive_rule'],
  'piping-flanges': ['eng_std_part'],
  tolerances: ['eng_tolerance_range', 'eng_tolerance_grade', 'eng_deviation', 'eng_fit'],
  'shaft-joints': ['eng_factor_curve', 'eng_allowable', 'eng_friction'],
  joints: ['eng_weld_resistance', 'eng_weld_factor', 'eng_bolt_class', 'eng_thread_area'],
  'vessels-fluids': ['eng_vessel_factor', 'eng_local_loss', 'eng_roughness', 'eng_fluid_property'],
  effects: ['eng_effect'],
  dfm: ['eng_dfm_rule'],
  repair: ['repair_topology'],
  transmissions: ['eng_gear_module', 'eng_ratio_series', 'eng_belt_section', 'eng_chain'],
  'pneumo-hydraulic': ['eng_cylinder', 'eng_cylinder_stroke', 'eng_gear_pump', 'eng_hydraulic_pipe', 'eng_flow_rule'],
});

const CATALOG_FILTERS = Object.freeze({
  profiles: null,
  fasteners: "kind IN ('bolt', 'nut', 'washer', 'key')",
  'bearings-seals': "kind IN ('bearing_ball', 'bearing_taper', 'bearing_spherical', 'bearing_thrust', 'seal')",
  'drives-motors': "kind IN ('motor', 'coupling', 'coupling_muvp', 'coupling_jaw', 'coupling_gear', 'coupling_rigid')",
  'piping-flanges': "kind IN ('pipe', 'flange', 'valve')",
  tolerances: null,
  'shaft-joints': null,
  joints: null,
  'vessels-fluids': null,
  effects: null,
  dfm: null,
  transmissions: null,
  'pneumo-hydraulic': null,
});
const CATALOG_ORDER = Object.freeze({
  eng_profile: 'id',
  eng_std_part: 'kind, key_size_mm, id',
  eng_cable: 'material, install_method, section_mm2, id',
  eng_drive_rule: 'kind, value, id',
  eng_tolerance_range: 'id',
  eng_tolerance_grade: 'range_id, grade',
  eng_deviation: 'element, letter',
  eng_fit: 'designation',
  eng_factor_curve: 'factor_kind, feature, x, id',
  eng_allowable: 'material_id, load_kind, temp_min_c, id',
  eng_friction: 'joint_kind, surface, condition, id',
  eng_weld_resistance: 'steel_group, thickness_min, id',
  eng_weld_factor: 'process, weld_kind, id',
  eng_bolt_class: 'class_name',
  eng_thread_area: 'nominal_mm, pitch_mm, designation',
  eng_vessel_factor: 'factor_kind, feature, id',
  eng_local_loss: 'component, state, id',
  eng_roughness: 'material, roughness_mm, id',
  eng_fluid_property: 'fluid, property, temperature_c, id',
  eng_effect: 'func_id, n',
  eng_dfm_rule: 'process, feature, metric, id',
  repair_topology: 'failure_kind, op_code, id',
  eng_gear_module: 'module_mm, id',
  eng_ratio_series: 'u, id',
  eng_belt_section: 'rated_power_kw, section, id',
  eng_chain: 'pitch_mm, id',
  eng_cylinder: 'bore_mm, id',
  eng_cylinder_stroke: 'stroke_mm, id',
  eng_gear_pump: 'displacement_cm3_rev, id',
  eng_hydraulic_pipe: 'outer_diameter_mm, wall_mm, id',
  eng_flow_rule: 'domain, formula_code, id',
});
const OPTIONAL_SNAPSHOT_TABLES = new Set(['eng_func', 'eng_principle', 'eng_port']);

/** SQL-файлы базы по порядку. */
export function kbFiles(dir = KB_DIR) {
  return fs.readdirSync(dir).filter((f) => f.endsWith('.sql')).sort().map((f) => path.join(dir, f));
}

/** Загрузить базу в SQLite (в памяти по умолчанию). */
/** Файлы картины мира, нужные снимку: формы единиц rita_si_unit (94 очищает таблицу, 95 дописывает) — для разговора с решателем. */
export const SNAPSHOT_WORLD = ['94-quantities-time.sql', '95-problems.sql'].map((f) => path.join(KB_DIR, 'world', f));

export function loadKb(files = [...kbFiles(), ...SNAPSHOT_WORLD], file = ':memory:') {
  const db = new DatabaseSync(file);
  for (const f of files) {
    try { db.exec(fs.readFileSync(f, 'utf8')); } catch (err) { throw new Error(`${path.basename(f)}: ${err.message}`); }
  }
  return db;
}

/** Снимок: { version, tables: { имя: [строки] } }. version — хеш содержимого. */
export function snapshot(db) {
  const tables = {};
  for (const [name, order] of Object.entries(SNAPSHOT_TABLES)) {
    if (OPTIONAL_SNAPSHOT_TABLES.has(name) && !db.prepare("SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = ?").get(`rita_${name}`)) continue;
    tables[name] = db.prepare(`SELECT * FROM rita_${name} ORDER BY ${order}`).all().map((r) => ({ ...r }));
  }
  const version = createHash('sha256').update(JSON.stringify(tables)).digest('hex').slice(0, 12);
  return { format: 'rita-kb/1', version, tables };
}

/** Build one deterministic lazy catalog payload without loading other catalogs. */
export function catalogSnapshot(db, name) {
  if (!Object.hasOwn(CATALOG_TABLES, name)) throw new Error(`Unknown catalog: ${name}`);
  const tables = {};
  for (const table of CATALOG_TABLES[name]) {
    const where = CATALOG_FILTERS[name];
    const query = `SELECT * FROM rita_${table}${where && table === 'eng_std_part' ? ` WHERE ${where}` : ''} ORDER BY ${CATALOG_ORDER[table] ?? 'id'}`;
    tables[table] = db.prepare(query).all().map((r) => ({ ...r }));
  }
  const version = createHash('sha256').update(JSON.stringify(tables)).digest('hex').slice(0, 12);
  return { format: 'rita-kb-catalog/1', catalog: name, version, tables };
}

function catalogText(db, name) { return JSON.stringify(catalogSnapshot(db, name)) + '\n'; }

function checkCatalogs(db) {
  for (const name of Object.keys(CATALOG_TABLES)) {
    const out = path.join(CATALOG_DIR, `${name}.json`);
    if (!fs.existsSync(out) || fs.readFileSync(out, 'utf8') !== catalogText(db, name)) return false;
  }
  return true;
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const snap = snapshot(loadKb());
  const text = JSON.stringify(snap) + '\n';
  if (process.argv.includes('--check')) {
    const cur = fs.existsSync(OUT) ? fs.readFileSync(OUT, 'utf8') : '';
    if (cur !== text || !checkCatalogs(loadKb())) { console.error('Rita snapshots are stale: run node Rita/tools/build-kb.mjs'); process.exit(1); }
    console.log(`Rita snapshot ${snap.version} and engineering catalogs match Rita/kb/*.sql`);
  } else {
    fs.mkdirSync(path.dirname(OUT), { recursive: true });
    fs.writeFileSync(OUT, text);
    fs.mkdirSync(CATALOG_DIR, { recursive: true });
    for (const name of Object.keys(CATALOG_TABLES)) fs.writeFileSync(path.join(CATALOG_DIR, `${name}.json`), catalogText(loadKb(), name));
    const n = Object.fromEntries(Object.entries(snap.tables).map(([k, v]) => [k, v.length]));
    console.log(`Рита: ${path.relative(ROOT, OUT)} ${snap.version}, ${(text.length / 1024).toFixed(0)} КБ`, JSON.stringify(n));
  }
}
