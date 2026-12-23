#!/usr/bin/env node
// Обёртка проверки дерева областей для исполнителей конвейера (им разрешён только node):
//   node Rita/tools/world-check.mjs [Rita/kb/world/science/physics] [--probes] [--json]
// Сама проверка — Rita/tools/world-check.php (Rita/docs/24-WORLD-DOMAINS.md, раздел 7).
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const r = spawnSync('php', [path.join(here, 'world-check.php'), ...process.argv.slice(2)], { stdio: 'inherit' });
process.exit(r.status ?? 1);
