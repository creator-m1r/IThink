#!/usr/bin/env node
// Обёртка проверки задач уроков для исполнителей конвейера (им разрешён только node): node Rita/tools/teach-tasks.mjs [--from=1000]
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const r = spawnSync('php', ['-d', 'memory_limit=2G', path.join(here, 'teach-tasks.php'), ...process.argv.slice(2)], { stdio: 'inherit' });
process.exit(r.status ?? 1);
