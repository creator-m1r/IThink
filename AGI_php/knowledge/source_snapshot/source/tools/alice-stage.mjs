// Алиса пишет в песочницу учителя (Rita/docs/45-TEACHER-STAGE.md, D-262r): по плану тем — понятия с родом из картины
// мира, определением и связями, и правила области. Перед каждой темой Алиса видит, что картина мира уже знает
// (stage.php context), — и классифицирует по существующему. Записанное проверяется сразу (stage.php put-*), переносится
// после проверки (stage.php review, transfer). Работает в фоне и продолжает с того места после перезапуска.
//
//   node Rita/tools/alice-stage.mjs [--plan=Rita/tools/alice-stage-plan.json] [--area=programming.syntax] [--model=alice]
//                                    [--db=Rita/var/lab/brain.sqlite] [--limit=N]
//   в фоне: nohup node Rita/tools/alice-stage.mjs > Rita/var/lab/stage/alice.log 2>&1 &
// Нужен локальный сервер моделей (Ollama, OLLAMA_HOST, по умолчанию http://127.0.0.1:11434) с моделью Алисы.
// Журнал — Rita/var/lab/stage/<запуск>.jsonl; сделанные темы — Rita/var/lab/stage/done.txt.
import { execFileSync } from 'node:child_process';
import { appendFileSync, mkdirSync, readFileSync, existsSync } from 'node:fs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const PLAN = JSON.parse(readFileSync(arg('plan', 'Rita/tools/alice-stage-plan.json'), 'utf8'));
const ONLY = arg('area', null);
const LIMIT = Number(arg('limit', '0'));
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
const RUN = new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19);
const DIR = 'Rita/var/lab/stage';
mkdirSync(DIR, { recursive: true });
const done = new Set(existsSync(`${DIR}/done.txt`) ? readFileSync(`${DIR}/done.txt`, 'utf8').split('\n').filter(Boolean) : []);
const log = (x) => appendFileSync(`${DIR}/${RUN}.jsonl`, JSON.stringify({ at: new Date().toISOString(), ...x }) + '\n');

const stage = (cmd, payload) => {
  const out = execFileSync('php', ['Rita/tools/stage.php', cmd, payload === undefined ? '' : (typeof payload === 'string' ? payload : '-'), `--db=${DB}`],
    { encoding: 'utf8', input: typeof payload === 'object' ? JSON.stringify(payload) : undefined, maxBuffer: 1 << 24 });
  return JSON.parse(out.trim().split('\n').pop());
};

// Ответ модели — строго по схеме: понятия и правила.
const SCHEMA = {
  type: 'object', required: ['concepts', 'rules'],
  properties: {
    concepts: { type: 'array', items: { type: 'object', required: ['name', 'genus', 'definition'], properties: {
      name: { type: 'string' }, genus: { type: 'string' }, definition: { type: 'string' },
      relations: { type: 'array', items: { type: 'object', required: ['rel', 'obj'], properties: { rel: { type: 'string' }, obj: { type: 'string' } } } } } } },
    rules: { type: 'array', items: { type: 'object', required: ['kind', 'title', 'body'], properties: {
      kind: { type: 'string' }, title: { type: 'string' }, body: { type: 'string' }, example: { type: 'string' } } } },
  },
};
const RELS = 'is_a (вид чего), has_part (состоит из), part_of (часть чего), used_for (для чего), can (что умеет), needs (что нужно), causes (к чему ведёт), opposite_of (противоположность), example_of (пример чего), uses_tool (чем пользуется)';

async function ask(topic, area, ctx) {
  const known = ctx.known.map((k) => `${k.name}: род — ${k.genera.join(' → ') || 'нет'}; рядом — ${k.siblings.join(', ') || 'нет'}`).join('\n') || 'ничего';
  const prompt = `Ты учитель Риты. Тема: «${topic}» (раздел ${area.id}).\nЧто Рита уже знает об этом слове:\n${known}\n\n`
    + `Задание: 1) понятие «${topic}» и до трёх связанных понятий, которых Рите не хватает для темы: у каждого — род одним словом или сочетанием `
    + `(по возможности то, что Рита уже знает), определение одним-двумя предложениями по-русски («X — это …»), связи из списка: ${RELS}; `
    + `значения связей — существительные или глаголы по-русски в начальной форме. 2) одно-три правила раздела видов ${area.kinds.join(', ')}: `
    + `заголовок, правило понятными словами, короткий пример. Никаких выдумок: только общепринятое знание.`;
  const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(600000),
    body: JSON.stringify({ model: MODEL, stream: false, format: SCHEMA, options: { temperature: 0.2, num_ctx: 8192 }, messages: [{ role: 'user', content: prompt }] }) });
  if (!r.ok) throw new Error(`модель: ${r.status}`);
  return JSON.parse((await r.json()).message.content);
}

// Рита возражает против рода (самопроверка T1–T10, RitaTeacherCheck): учитель один раз получает её замечание и кандидатов
// — слово из своего определения и его роды по картине мира — и выбирает род заново; выбор проверяется снова.
const GENUS_NOTE = /T1:|T2:|T3:|T4:|T10:|рода «/;
async function correct(c, res) {
  if (res.status !== 'check' || !GENUS_NOTE.test(res.note || '')) return res;
  const word = (res.note.match(/в определении род «([^»]+)»/) || [])[1];
  const cands = [...new Set([word, ...(word ? stage('context', word).result.known.flatMap((k) => [k.name, ...k.genera]) : [])].filter(Boolean))].slice(0, 8);
  if (!cands.length) return res;
  const prompt = `Ты учитель Риты. Понятие «${c.name}»: ${c.definition}\nТы записала род «${c.genus}». Рита возражает: ${res.note}.\n`
    + `Выбери ближайший род — то, видом чего является «${c.name}»:\n${cands.map((x, k) => `${k + 1}. ${x}`).join('\n')}\n0. Род записан верно\nОтветь только числом.`;
  const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000),
    body: JSON.stringify({ model: MODEL, stream: false, options: { temperature: 0 }, messages: [{ role: 'user', content: prompt }] }) }).then((x) => x.json());
  const k = Number((String(r?.message?.content || '').match(/\d+/) || ['0'])[0]);
  if (!(k >= 1 && k <= cands.length)) return res;
  return { ...stage('regenus', { id: res.id, genus: cands[k - 1] }).result, corrected: `${c.genus} → ${cands[k - 1]}` };
}

let n = 0;
for (const area of PLAN.areas) {
  if (ONLY && area.id !== ONLY) continue;
  for (const topic of area.topics) {
    const key = `${area.id}|${topic}`;
    if (done.has(key)) continue;
    if (LIMIT && n >= LIMIT) process.exit(0);
    n++;
    try {
      const ctx = stage('context', topic).result;
      const ans = await ask(topic, area, ctx);
      const put = { concepts: [], rules: [] };
      for (const c of ans.concepts ?? []) put.concepts.push(await correct(c, stage('put-concept', { ...c, domain: area.domain, teacher: 'alice', run: RUN }).result));
      for (const r of ans.rules ?? []) {
        const kind = area.kinds.includes(r.kind) ? r.kind : area.kinds[area.kinds.length - 1];
        put.rules.push(stage('put-rule', { ...r, kind, domain: area.domain, teacher: 'alice', run: RUN }).result);
      }
      log({ topic, area: area.id, put });
      appendFileSync(`${DIR}/done.txt`, key + '\n');
      console.log(`${topic}: понятий ${put.concepts.length} (ok ${put.concepts.filter((x) => x.status === 'ok').length}, исправлено ${put.concepts.filter((x) => x.corrected).length}), правил ${put.rules.length} (ok ${put.rules.filter((x) => x.status === 'ok').length})`);
    } catch (e) { log({ topic, area: area.id, error: String(e.message ?? e) }); console.error(`${topic}: ${e.message ?? e}`); }
  }
}
// Перепроверка в конце: темы опираются друг на друга — род, которого не было в начале, мог появиться.
console.log('перепроверка:', JSON.stringify(stage('review').result));
