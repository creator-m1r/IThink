#!/usr/bin/env node
// Обёртка перекрёстных связей для исполнителей конвейера (им разрешён только node):
//   node Rita/tools/cross.mjs --candidates --layer=science | --check --source=world:cross/ | --report --layer=… | --build
// Сама работа — Rita/tools/cross.php (Rita/docs/50-CROSS-LINKS.md).
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const r = spawnSync('php', ['-d', 'memory_limit=2G', path.join(here, 'cross.php'), ...process.argv.slice(2)], { stdio: 'inherit' });
process.exit(r.status ?? 1);
