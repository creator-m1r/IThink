#!/usr/bin/env node
// Обёртка списка понятий, бедных связями, для исполнителей конвейера (им разрешён только node):
//   node Rita/tools/poor-links.mjs --layer=science.biology [--limit=40] [--offset=0]
// Сама работа — Rita/tools/poor-links.php (задания дорожек «связи»).
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const r = spawnSync('php', ['-d', 'memory_limit=2G', path.join(here, 'poor-links.php'), ...process.argv.slice(2)], { stdio: 'inherit' });
process.exit(r.status ?? 1);
