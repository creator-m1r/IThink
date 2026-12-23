#!/usr/bin/env node
/**
 * Учение «сквозное моделирование повреждения» в изолированном каталоге.
 *   run --root <пустой каталог> --confirm [--json]
 *
 * Коды: 0 — все проверки прошли, 3 — обнаружено расхождение, 2 — ошибка входа.
 * Учение не заменяет настоящую реплику, независимый носитель и проверенное восстановление
 * в рабочей системе: оно показывает, что повреждение одной записи и одного артефакта
 * обнаруживается, а при двух повреждённых копиях, устаревшем зеркале и конфликте
 * система не выбирает «правду» молча.
 */
import path from 'node:path';
import { runDrill } from './mirror-drill-store.mjs';

const usage = 'Использование: node Rita/tools/mirror-drill.mjs run --root <пустой каталог> --confirm [--json]';

function options(argv) {
  const out = {};
  const flags = new Set(['confirm', 'json']);
  for (let index = 0; index < argv.length; index++) {
    const key = argv[index];
    if (!key.startsWith('--')) throw new Error(`Лишний аргумент: ${key}`);
    const name = key.slice(2);
    if (flags.has(name)) { out[name] = true; continue; }
    const value = argv[index + 1];
    if (value === undefined || value.startsWith('--')) throw new Error(`Нет значения для ${key}`);
    out[name] = value;
    index++;
  }
  return out;
}

function printHuman(result) {
  console.log(`Учение зеркала: ${result.passed ? 'пройдено' : 'НЕ пройдено'}`);
  console.log(`Изолированный каталог: ${result.root ?? '—'}`);
  for (const check of result.checks ?? []) {
    console.log(`  ${check.ok ? 'ok  ' : 'FAIL'} ${check.id}`);
  }
  for (const [name, scenario] of Object.entries(result.scenarios ?? {})) {
    const damaged = scenario?.primary?.ok === false || scenario?.first?.ok === false;
    const restored = scenario?.restore?.ok === true || scenario?.activation?.ok === true;
    const stale = scenario?.comparison?.stale === true || scenario?.stale === true;
    const conflict = scenario?.quarantine?.action === 'quarantine';
    const marks = [damaged ? 'повреждение найдено' : null, restored ? 'восстановлено' : null,
      stale ? 'устаревание' : null, conflict ? 'конфликт' : null].filter(Boolean);
    console.log(`  ${name}: ${marks.join(', ') || 'без изменений'}; «правда» автоматически не выбрана`);
    if (scenario?.independence?.description) console.log(`    независимость: ${scenario.independence.description}`);
  }
}

async function main(argv) {
  const [command, ...rest] = argv;
  if (command !== 'run') throw new Error(usage);
  const args = options(rest);
  if (!args.root) throw new Error(usage);
  const sqlite = await import('node:sqlite').catch(() => null);
  const result = runDrill({
    root: args.root,
    sqlite,
    confirm: args.confirm === true,
  });
  if (args.json) console.log(JSON.stringify(result, null, 2));
  else printHuman(result);
  return result.ok === true ? 0 : 3;
}

main(process.argv.slice(2)).then((code) => process.exit(code)).catch((error) => {
  console.error(error.message);
  process.exit(2);
});
