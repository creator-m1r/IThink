#!/usr/bin/env node
// Обёртка базы сомнений для исполнителей конвейера (им разрешён только node):
//   node Rita/tools/doubts.mjs [--status=open] [--md] | --check
// Сама работа — Rita/tools/doubts.php (Rita/docs/DOUBTS.md).
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const r = spawnSync('php', ['-d', 'memory_limit=2G', path.join(here, 'doubts.php'), ...process.argv.slice(2)], { stdio: 'inherit' });
process.exit(r.status ?? 1);
