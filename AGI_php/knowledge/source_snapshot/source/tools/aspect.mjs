#!/usr/bin/env node
// Обёртка сторон явления для исполнителей конвейера (им разрешён только node):
//   node Rita/tools/aspect.mjs --report --layer=science.physics | --check --source=world:cross/aspect | --of=obj:…
// Сама работа — Rita/tools/aspect.php (Rita/docs/53-ASPECTS.md).
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const r = spawnSync('php', ['-d', 'memory_limit=2G', path.join(here, 'aspect.php'), ...process.argv.slice(2)], { stdio: 'inherit' });
process.exit(r.status ?? 1);
