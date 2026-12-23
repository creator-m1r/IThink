#!/usr/bin/env node
// Проверка данных общения дорожки конвейера: node Rita/tools/social-check.mjs <задача> (sc1-1). Обёртка над social-check.php:
// исполнителям разрешён запуск node.
import { spawnSync } from 'node:child_process';
const r = spawnSync('php', ['-d', 'memory_limit=1G', 'Rita/tools/social-check.php', ...process.argv.slice(2)], { stdio: 'inherit', env: { ...process.env, RITA_AUTOSYNC: 'off' } });
process.exit(r.status ?? 1);
