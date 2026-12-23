#!/usr/bin/env node
// Обёртка истории догадок для исполнителей конвейера (им разрешён только node):
//   node Rita/tools/guess.mjs --list | --propose=rel | --history=s,rel,v
// Сама работа — Rita/tools/guess.php (Rita/docs/57-ENTITY-TRANSFORMER.md, Т4).
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const r = spawnSync('php', ['-d', 'memory_limit=2G', path.join(here, 'guess.php'), ...process.argv.slice(2)], { stdio: 'inherit' });
process.exit(r.status ?? 1);
