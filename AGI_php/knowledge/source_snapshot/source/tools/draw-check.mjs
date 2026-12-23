#!/usr/bin/env node
// Проверка правил инженерной графики одной задачи: node Rita/tools/draw-check.mjs <задача> (dg1-1, связи — dl1-1). Обёртка: исполнителям разрешён node.
import { spawnSync } from 'node:child_process';
const r = spawnSync('php', ['-d', 'memory_limit=1G', 'Rita/tools/draw-check.php', ...process.argv.slice(2)], { stdio: 'inherit', env: { ...process.env, RITA_AUTOSYNC: 'off' } });
process.exit(r.status ?? 1);
