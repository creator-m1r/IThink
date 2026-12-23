// Таксономии машинного зрения в картине мира (Rita/docs/24-WORLD-DOMAINS.md, раздел 13; D-243v): таблица
// Rita/kb/taxonomy/vision.tsv и собранный из неё SQL совпадают, каждый класс COCO и ImageNet ведёт к понятию.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';

const hasPhp = spawnSync('php', ['-v']).status === 0;

test('таксономия: SQL собран из таблицы, классы COCO и ImageNet отнесены к понятиям', { skip: !hasPhp && 'нет php', timeout: 120000 }, () => {
  const r = spawnSync('php', ['Rita/tools/world-taxonomy.php', '--check'], { encoding: 'utf8' });
  assert.equal(r.status, 0, r.stderr);
  assert.match(r.stdout, /классов COCO 80, ImageNet 1000/);
  const eye = fs.readFileSync('Rita/kb/99-eye-taxonomy.sql', 'utf8');
  assert.match(eye, /\('coco', 'dining table', 'obj:table', NULL\)/);
  assert.match(eye, /\('imagenet', 'beagle', 'obj:beagle', 'n02088364 — Beagle'\)/);
  assert.match(eye, /\('imagenet', 'crane \(bird\)', 'obj:crane_bird'/, 'омонимы ImageNet — по простому названию');
});
