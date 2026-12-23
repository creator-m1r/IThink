import test from 'node:test';
import assert from 'node:assert/strict';
import { migrateDesignEmit, migrateDesignRows, DESIGN_DOMAINS } from '../../assets/js/cad/dfm/cad-design-migration.mjs';
import { parseElement } from '../js/rita-rcl-v2.mjs';

test('f4-4-3: registry covers 33 design areas and emits unique RCL-2 hollow bodies', () => {
  assert.equal(new Set(DESIGN_DOMAINS).size, 33);
  const out = migrateDesignEmit('belt_conveyor', [
    'box name=натяжная_рама size=100,40,80 at=0,0,0',
    'box name=натяжная_рама size=100,40,100 at=0,0,0',
    'tube name=ролик d=60 id=48 h=40 axis=y at=0,0,100',
  ]);
  assert.equal(out.duplicates.length, 1);
  assert.equal(new Set(out.rcl.map((line) => line.match(/name=([^ ]+)/)[1])).size, out.rcl.length);
  assert.equal(out.rcl.length, 2);
  assert.ok(out.rcl.every((line) => parseElement(line).element));
  assert.equal(out.rcl[0].startsWith('shell_housing'), true);
});

test('f4-4-3: hollow tube and stepped shaft retain dimensions and become typed RCL-2', () => {
  const out = migrateDesignEmit('gearbox_cyl', [
    'tube name=корпус d=120 id=100 h=80 at=0,0,0',
    'shaft name=вал steps=20:30;30:50 axis=y at=10,20,30',
    'gear name=шестерня m=2 z=20 b=18 d=30 axis=y at=0,0,0',
  ]);
  assert.deepEqual(out.rcl.map((line) => line.split(' ')[0]), ['flange_joint', 'stepped_shaft', 'gear_wheel']);
  assert.match(out.rcl[0], /dn=100 d=120 thickness=80/);
  assert.match(out.rcl[1], /steps=20:30;30:50/);
  assert.match(out.rcl[2], /module=2 teeth=20 width=18 bore=30/);
  assert.equal(out.skipped.length, 0);
});

test('f4-4-3: strict clash gate distinguishes separated and intersecting bodies', () => {
  const clean = migrateDesignEmit('equipment_frame', [
    'box name=a size=10,10,10 at=0,0,0',
    'box name=b size=10,10,10 at=20,0,0',
  ], { strict: true });
  assert.equal(clean.clash, 0);
  assert.equal(clean.ok, true);
  const bad = migrateDesignEmit('equipment_frame', [
    'box name=a size=10,10,10 at=0,0,0',
    'box name=b size=10,10,10 at=5,0,0',
  ], { strict: true });
  assert.equal(bad.clash, 1);
  assert.equal(bad.clashPairs[0].join(':'), 'a:b');
  assert.equal(bad.ok, false);
});

test('f4-4-3: grouped rows are independent and unresolved expressions are reported', () => {
  const out = migrateDesignRows([
    { domain: 'joint_key', line: 'cylinder name=shaft d=20 h=40' },
    { domain: 'joint_lap', line: 'box name=plate size={L},20,2' },
  ]);
  assert.equal(out.length, 2);
  assert.equal(out[0].rcl.length, 1);
  assert.equal(out[1].rcl.length, 0);
  assert.equal(out[1].skipped[0].reason, 'unsupported-or-unresolved');
});
