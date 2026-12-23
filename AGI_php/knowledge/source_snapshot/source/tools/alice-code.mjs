// Алиса руководит, Рита пишет код (Rita/docs/48-COMPETENCES.md, раздел 11; D-267v).
//
//   node Rita/tools/alice-code.mjs [--arch=game3d|model3d] [--task="…"] [--rounds=3] [--model=alice] [--host=http://127.0.0.1:11435]
//
// Алиса — локальная модель (Ollama). Она не пишет и не запускает код: получает задачу и каталог того, что Рита умеет
// (параметры архитектуры с пределами, модули, библиотеки), отвечает параметрами и требованиями (JSON по схеме из
// каталога), читает отчёт Риты (файлы, синтаксис, тесты, отказы) и принимает работу или просит правки. Рита проверяет
// каждое указание по пределам (`code.php game`), пишет проект в песочницу Rita/var/code и тестирует его в защищённой
// среде (sandbox-exec: без сети, запись только в папку проекта). Ход разговора — rita/dialog.md в проекте.
// Модель Алисы: --model/--host; по умолчанию — «alice» на Ollama владельца (11435), если её нет — первая модель
// Ollama песочницы (11434), и это пишется в журнал.
import { execFileSync } from 'node:child_process';
import { writeFileSync, mkdirSync, readFileSync } from 'node:fs';
import { join } from 'node:path';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const ARCH = arg('arch', 'game3d');
const TASKS = {
  game3d: 'Написать браузерную 3D-игру — гонку: автомобили (игрок и соперники), дорога, небо, деревья. Чтобы всё было чётко и красиво, играть интересно.',
  model3d: 'Создать 3D-модель в браузере: красивую, чёткую, чтобы её можно было вращать мышью и рассматривать со всех сторон.',
};
const TASK = arg('task', TASKS[ARCH] || TASKS.game3d);
const ROUNDS = Number(arg('rounds', '4'));
const ROOT = new URL('../..', import.meta.url).pathname;
const SANDBOX = process.env.RITA_CODE_SANDBOX || join(ROOT, 'Rita/var/code');
const rita = (...a) => execFileSync('php', [join(ROOT, 'Rita/tools/code.php'), ...a], { encoding: 'utf8', maxBuffer: 1 << 26, timeout: 300000 });

async function pickModel() {
  const want = [[arg('host', ''), arg('model', '')], ['http://127.0.0.1:11435', 'alice'], [process.env.OLLAMA_HOST || 'http://127.0.0.1:11434', null]];
  for (const [host, model] of want) {
    if (!host) continue;
    try {
      const tags = await (await fetch(`${host}/api/tags`, { signal: AbortSignal.timeout(3000) })).json();
      const names = tags.models.map((m) => m.name);
      const m = model ? names.find((n) => n === model || n.startsWith(`${model}:`)) : names[0];
      if (m) return { host, model: m, stand_in: model !== 'alice' && !arg('model', '') };
    } catch { /* сервер не отвечает — следующий */ }
  }
  throw new Error('Нет ни одной локальной модели Ollama: Алисе не на чем думать');
}

async function ask(llm, messages, schema) {
  const r = await fetch(`${llm.host}/api/chat`, { method: 'POST', headers: { 'content-type': 'application/json' },
    body: JSON.stringify({ model: llm.model, stream: false, format: schema, options: { temperature: 0.3, num_ctx: 8192 }, messages }) });
  const j = await r.json();
  const text = j.message?.content ?? '';
  try { return { text, data: JSON.parse(text) }; } catch { return { text, data: null }; }
}

/** Схема ответа Алисы из каталога Риты: только параметры, которые Рита умеет, с типами. */
function specSchema(catalog) {
  const props = {};
  for (const p of catalog.params) {
    if (p.type === 'int') props[p.name] = { type: 'integer', minimum: p.min, maximum: p.max };
    else if (p.type === 'float') props[p.name] = { type: 'number', minimum: p.min, maximum: p.max };
    else if (p.type === 'color') props[p.name] = { type: 'array', items: { type: 'number' }, minItems: 3, maxItems: 3 };
    else if (p.type === 'colors') props[p.name] = { type: 'array', items: { type: 'array', items: { type: 'number' }, minItems: 3, maxItems: 3 } };
    else if (p.type === 'enum') props[p.name] = { type: 'string', enum: p.def.split('|') };
    else props[p.name] = { type: 'string' };
  }
  return { type: 'object', properties: { plan_ru: { type: 'array', items: { type: 'string' } }, spec: { type: 'object', properties: props, additionalProperties: false }, why_ru: { type: 'string' } },
    required: ['plan_ru', 'spec', 'why_ru'] };
}

function reviewSchema(catalog) {
  const s = specSchema(catalog).properties.spec;
  return { type: 'object', properties: { accept: { type: 'boolean' }, changes: s, note_ru: { type: 'string' } }, required: ['accept', 'changes', 'note_ru'] };
}

const log = [];
const say = (who, text) => { log.push(`**${who}:** ${text}`); console.log(`\n${who}: ${text}`); };

const llm = await pickModel();
say('Система', `Алиса думает моделью ${llm.model} (${llm.host})${llm.stand_in ? ' — заместительница: сервер модели «alice» владельца не отвечает' : ''}. Рита пишет код; проверки — в защищённой среде.`);
const catalog = JSON.parse(rita('catalog', ARCH));
// Значения по умолчанию Алисе не показываются: решения — её (иначе маленькая модель их просто повторяет).
const card = catalog.params.map((p) => `- ${p.name} (${p.type === 'enum' ? `одно из: ${p.def.split('|').join(', ')}` : p.type}${p.min != null ? `, от ${p.min} до ${p.max}` : ''}): ${p.about_ru}`).join('\n');
const mods = catalog.modules.map((m) => `- ${m.file}: ${m.about_ru}`).join('\n');
const libs = catalog.libs.map((l) => `- ${l.name}${l.local ? ' (есть без загрузки)' : ' (нужна загрузка)'}: ${l.about_ru}`).join('\n');

say('Человек', TASK);
const system = { role: 'system', content: `Ты — Алиса, руководитель проекта. Исполнитель — Рита, думающая машина: она пишет код сама, но только из своих знаний.
Рита умеет архитектуру «${catalog.arch.title_ru}»: ${catalog.arch.about_ru}
Модули, которые она пишет:
${mods}
Библиотеки, которые она знает:
${libs}
Параметры, которые ты задаёшь (только эти, в пределах):
${card}
Цвета — три числа от 0 до 1 (r, g, b). Отвечай только JSON по схеме, по-русски.` };

const first = await ask(llm, [system, { role: 'user', content: `Задача от человека: ${TASK}\nПридумай замысел (${ARCH === 'game3d' ? 'время суток, местность, сложность' : 'что за предмет, его цвета, настроение сцены'}), составь план работ (plan_ru — шаги для Риты), выбери ВСЕ параметры игры под этот характер сама (spec) и объясни выбор (why_ru).` }], specSchema(catalog));
if (!first.data) throw new Error(`Алиса ответила не по схеме: ${first.text.slice(0, 300)}`);
say('Алиса', `План: ${first.data.plan_ru.map((s, i) => `${i + 1}) ${s}`).join(' ')}\nПараметры: ${JSON.stringify(first.data.spec)}\nПочему: ${first.data.why_ru}`);

let spec = { ...first.data.spec };
// Слова Алисы — замысел, по которому Рита сверяет её параметры.
let idea = `${first.data.plan_ru.join(' ')} ${first.data.why_ru}`;
let result = null;
const history = [system, { role: 'user', content: `Задача: ${TASK}` }, { role: 'assistant', content: first.text }];
mkdirSync(SANDBOX, { recursive: true });
for (let round = 1; round <= ROUNDS; round++) {
  const specFile = join(SANDBOX, `${ARCH}-spec-${round}.json`);
  writeFileSync(specFile, JSON.stringify(spec, null, 2));
  result = JSON.parse(rita('game', `--spec=${specFile}`, `--arch=${ARCH}`, '--json'));
  let report;
  if (result.errors.length) {
    report = `Не сделала: ${result.errors.join('; ')}. Исправь эти параметры.`;
  } else {
    const c = result.project.check;
    report = `Проект: ${result.project.dir}. Файлов ${result.project.files.length}: ${result.project.files.join(', ')}. ` +
      `Синтаксис ${c.syntax_ok ? 'верен' : 'с ошибками'}; тесты ${c.tests_ok ? `прошли (${c.passed})` : `не прошли: ${c.failed.join('; ')}`}; среда ${result.jailed ? 'защищённая' : 'обычная'}. ` +
      `Решения: ${result.plan.reasons.map((r) => r.text).join(' | ')}`;
  }
  // Рита сверяет указания со словами Алисы и с картиной мира — замечания идут в отчёт.
  const specNow = join(SANDBOX, `${ARCH}-spec-now.json`);
  writeFileSync(specNow, JSON.stringify(spec));
  const notes = JSON.parse(rita('review', idea, `--spec=${specNow}`, `--arch=${ARCH}`));
  if (notes.length) report += ` Замечания Риты: ${notes.map((n, i) => `${i + 1}) ${n.text}`).join('; ')}.`;
  say('Рита', report);
  history.push({ role: 'user', content: `Отчёт Риты, круг ${round}: ${report}\nПроверь по задаче человека и по своему замыслу. ${ARCH === 'game3d' ? 'Подумай как игрок: не слишком ли легко или трудно, хватает ли соперников, кругов, деревьев, различимы ли цвета машин и дороги.' : 'Подумай как зритель: та ли модель, хорошо ли различимы цвета модели, неба и площадки, удобна ли скорость поворота.'} Замечания Риты обязательно разбери: согласна — внеси правку в changes, не согласна — объясни в note_ru. Если всё хорошо — accept: true и changes: {}. Если нет — accept: false и в changes только параметры, которые надо поменять; note_ru — что и почему.` });
  const rev = await ask(llm, history, reviewSchema(catalog));
  history.push({ role: 'assistant', content: rev.text });
  if (!rev.data) { say('Система', `Алиса ответила не по схеме — работа принята как есть: ${rev.text.slice(0, 200)}`); break; }
  say('Алиса', `${rev.data.accept ? 'Принимаю.' : 'Правки:'} ${rev.data.note_ru}${Object.keys(rev.data.changes || {}).length ? ` ${JSON.stringify(rev.data.changes)}` : ''}`);
  const changes = { ...(rev.data.changes || {}) };
  // Руководитель согласился с замечанием Риты (назвал параметр), но правку не внёс — Рита вносит своё предложение.
  const said = `${rev.data.note_ru} ${JSON.stringify(rev.data.changes || {})}`;
  const applied = [];
  for (const n of notes) {
    if (n.param in changes || !said.includes(n.param)) continue;
    changes[n.param] = n.value;
    if (n.swap) changes[n.swap] = spec[n.param];
    applied.push(`${n.param} = ${JSON.stringify(n.value)}`);
  }
  if (applied.length) say('Рита', `Ты согласилась с замечаниями, но не внесла их — вношу сама: ${applied.join('; ')}.`);
  if (rev.data.note_ru) idea += ` ${rev.data.note_ru}`;
  if ((rev.data.accept && !result.errors.length && !notes.length) || !Object.keys(changes).length) {
    if (result.errors.length || notes.length) say('Система', 'Замечания остались неразобранными — работа остаётся как есть, это видно в журнале.');
    if (!rev.data.accept && !result.errors.length) say('Система', 'Алиса не назвала ни одной правки — работа остаётся как есть.');
    break;
  }
  spec = { ...spec, ...changes };
}

if (result?.project) {
  const dir = result.project.dir;
  writeFileSync(join(dir, 'rita/dialog.md'), `# Алиса и Рита: ${spec.title || ARCH}\n\n${log.join('\n\n')}\n`);
  writeFileSync(join(dir, 'rita/spec.json'), JSON.stringify(spec, null, 2) + '\n');
  console.log(`\nГотово: ${dir}/index.html (журнал — rita/dialog.md)`);
}
