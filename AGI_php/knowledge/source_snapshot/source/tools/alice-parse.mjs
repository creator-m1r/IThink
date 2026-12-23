// Разбор рассказов и быстрое утверждение (D-183m). По очереди два шага:
//   разбор — Алиса раскладывает свой рассказ о понятии в псевдокод («Пекарь.работает_в = пекарня»), Рита разбирает
//     его своим чтением, сравнивает и составляет третий вариант (оба / Алиса / моё), Алиса проверяет по строкам
//     («3: нет — где и почему»), Рита пишет верное с утверждением, ошибки — уроками, исправления Алисы применяет;
//   проверка — двадцать старых самоизученных связей псевдокодом с ловушками (ложными строками): «да» — утвердить,
//     «нет» — замечание, второе «нет» — извлечь; приняла ловушку — пакету не верим. Нарушения правил — извлекаются сразу.
// Останов — файл parse/stop (кнопка лаборатории «Разбор»).
//
//   node Rita/tools/alice-parse.mjs [--rounds=0] [--model=alice] [--db=Rita/var/lab/brain.sqlite]
import { appendFileSync, existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fillHelper } from './fill-client.mjs';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const MODEL = arg('model', 'alice');
const DB = arg('db', 'Rita/var/lab/brain.sqlite');
const ROUNDS = Number(arg('rounds', 0));
const LAB = path.dirname(DB);
const FILL = path.join(LAB, 'fill');
const PDIR = path.join(LAB, 'parse');
const LIVE = path.join(FILL, 'live.jsonl');
const RUN = `parse-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}`;
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';
mkdirSync(FILL, { recursive: true }); mkdirSync(PDIR, { recursive: true });
const env = { ...process.env, RITA_MEMORY_DIR: process.env.RITA_MEMORY_DIR || path.join(LAB, 'memory') };
const helper = fillHelper(DB, env);
const stopped = () => existsSync(path.join(PDIR, 'stop'));
const live = (concept, who, text, kind = 'say') => appendFileSync(LIVE, JSON.stringify({ at: new Date().toISOString(), run: RUN, concept, who, kind, text: String(text) }) + '\n');
const FIELDS = 'род, часть, материал, состав, назначение, место, умеет, ест, работает_в, использует, входит_в, свойство';
// Названия областей картины мира — для шифра незнакомых понятий.
let DOMAINS = 'биология, техника, быт…';

async function ask(prompt) {
  for (let i = 0; i < 6 && !stopped(); i++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', signal: AbortSignal.timeout(300000), body: JSON.stringify({ model: MODEL, stream: false, options: { temperature: 0.2, num_ctx: 4096 },
        messages: [{ role: 'system', content: 'Ты — Алиса, учитель Риты. Ты разбираешь тексты в строгий псевдокод и проверяешь разбор Риты. Пиши по-русски, коротко и точно.' }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
      if (r.message?.content) return String(r.message.content).trim();
    } catch {}
    await new Promise((ok) => setTimeout(ok, 3000 * (i + 1)));
  }
  return '';
}

let st = { parsed: 0, written: 0, wrong: 0, fixed: 0, origin: {}, verified: 0, approved: 0, flagged: 0, removed: 0, ruled: 0, distrusted: 0, batches: 0 };
try { st = { ...st, ...JSON.parse(readFileSync(path.join(PDIR, 'state.json'), 'utf8')).total }; } catch {}
const save = () => writeFileSync(path.join(PDIR, 'state.json'), JSON.stringify({ run: RUN, updated: new Date().toISOString(), total: st }));

async function parseOne() {
  const p = await helper('parse_pick', {});
  if (!p.concept) return false;
  const C = `разбор: ${p.name}`;
  // 1. Алиса — псевдокод своего рассказа.
  const code = await ask(`Разбери рассказ о понятии «${p.name}» в псевдокод — как программист описывает объект.\nКаждая строка: ${p.name}.поле = значение (или другой предмет из рассказа вместо «${p.name}»). Поля: ${FIELDS}.\nЗначение — одно-два слова в именительном падеже; назначение и умеет — глагол в неопределённой форме (резать, перевозить). Несколько значений — через запятую. Только то, что прямо сказано в тексте; поле, о котором текст молчит, не пиши. Без пояснений.\nОбразец для «нож»:\nнож.род = инструмент\nнож.часть = лезвие, рукоять\nнож.назначение = резать\n\nРассказ: ${p.text}`);
  if (!code) return true;
  live(C, 'Алиса', code, 'say');
  // 2–3. Рита — свой разбор, сравнение, третий вариант.
  let cmp = await helper('parse_compare', { concept: p.concept, text: p.text, code });
  // Незнакомые значения — Алиса даёт шифр места (род, область, связи), Рита заводит понятия и разбирает заново.
  const unknown = [...new Set(cmp.unbound.map((u) => u.value).filter(Boolean))].slice(0, 6);
  if (unknown.length) {
    const ciphers = await ask(`Рите незнакомы понятия: ${unknown.join(', ')}. Для каждого напиши шифр — куда его поместить в картину мира:\nшифр: понятие | род: более общее понятие | область: ${DOMAINS} | связи: поле = значение; поле = значение\nПоля связей: ${FIELDS}. Род — простое общее слово (инструмент, вещество, животное, деталь). Если это не предмет, а признак или действие — не пиши шифр.\nОбразец: шифр: лезвие | род: деталь | область: техника | связи: материал = сталь; входит_в = нож\n\nРассказ, где они встретились: ${p.text}`);
    if (ciphers) {
      const made = await helper('parse_cipher', { concept: p.concept, reply: ciphers, run: RUN });
      live(C, 'Алиса', ciphers, 'say');
      live(C, 'Рита', `По шифру завела: ${made.made.length ? made.made.map((x) => `${x.name} (род — ${x.genus})`).join(', ') : 'ничего'}${made.failed.length ? `; не завела: ${made.failed.slice(0, 4).map((x) => `${x.name} — ${x.why}`).join('; ')}` : ''}`, made.made.length ? 'self' : 'check');
      st.ciphers = (st.ciphers || 0) + made.made.length;
      if (made.made.length) cmp = await helper('parse_compare', { concept: p.concept, text: p.text, code });
    }
  }
  live(C, 'Рита', `Мой разбор: ${cmp.rita.length ? cmp.rita.join('; ') : 'ничего не выделила'}. Совпало ${cmp.both}, только у Алисы ${cmp.alice_only}, только у меня ${cmp.rita_only}${cmp.unbound.length ? `; не привязала: ${cmp.unbound.slice(0, 4).map((u) => u.line).join('; ')}` : ''}${cmp.rejected.length ? `; отклонила по правилам: ${cmp.rejected.slice(0, 3).map((u) => `${u.line} (${u.why})`).join('; ')}` : ''}`, 'check');
  if (!cmp.third.length) { await helper('parse_apply', { concept: p.concept, run: RUN, text: p.text, code, rita: cmp.rita, third: [], reply: '', both: 0, alice_only: cmp.alice_only, rita_only: cmp.rita_only }); st.parsed++; return true; }
  const lines = cmp.third.map((t, i) => `${i + 1}. ${t[3]}`).join('\n');
  live(C, 'Рита', `Третий вариант:\n${lines}`, 'ask');
  // 4. Алиса проверяет по строкам.
  const reply = await ask(`Рита разобрала рассказ о «${p.name}» так:\n${lines}\n\nРассказ: ${p.text}\n\nПроверь каждую строку по смыслу. Ответ — по строке на номер: «1: да» или «1: нет — где ошибка и почему; верно: Предмет.поле = значение». Без других слов.`);
  live(C, 'Алиса', reply || '(нет ответа)', 'say');
  // 5–6. Рита записывает верное, учится на ошибках, применяет исправления.
  const r = await helper('parse_apply', { concept: p.concept, run: RUN, text: p.text, code, rita: cmp.rita, third: cmp.third, reply, both: cmp.both, alice_only: cmp.alice_only, rita_only: cmp.rita_only });
  if (!r.trusted) { st.distrusted++; live(C, 'Рита', `Алиса приняла ложную строку-ловушку — разбору не верю, ничего не записываю (ловушек ${r.decoys}, поймано ${r.decoys_caught})`, 'check'); }
  st.parsed++; st.written += r.written + r.confirmed; st.wrong += r.wrong; st.fixed += r.fixed;
  for (const [k, v] of Object.entries(r.by_origin || {})) { st.origin[k] ??= { ok: 0, no: 0 }; st.origin[k].ok += v.ok; st.origin[k].no += v.no; }
  // Журнал слабых мест: пропуски — сами (что Алиса выделила, а Рита — нет); ошибки — Алиса называет вид и слабое место.
  const weak = [];
  if (r.trusted && cmp.alice_only > 0 && cmp.third.some((t) => t[4] === 'Алиса')) weak.push({ kind: 'пропуск', example: cmp.third.filter((t) => t[4] === 'Алиса').slice(0, 3).map((t) => t[3]).join('; '), note: `не выделила из текста ${cmp.alice_only} из ${cmp.both + cmp.alice_only}`, concept: p.concept });
  const mine = r.trusted ? r.lessons.filter((l) => l.from !== 'Алиса') : [];
  if (mine.length) {
    const list = mine.map((l, i) => `${i + 1}. ${l.line} — ${l.why || 'неверно'}`).join('\n');
    const kinds = await ask(`Вот ошибки Риты при разборе рассказа о «${p.name}»:\n${list}\n\nДля каждой назови вид ошибки из списка: местоимение (не к тому отнесла «он», «она», «это»), значение слова (взяла не то значение), вид связи (перепутала поле), род, лишнее (этого нет в тексте), форма слова, нелепость. И одной фразой — какое слабое место мышления Риты за этим стоит. Ответ — по строке: «1: вид — слабое место».`);
    for (const l of kinds.split('\n')) { const m = l.match(/^\s*(\d+)\s*[.:)]\s*([^—–-]+?)\s*[—–-]\s*(.+)$/); if (m && mine[+m[1] - 1]) weak.push({ kind: m[2], example: mine[+m[1] - 1].line, note: m[3].trim(), concept: p.concept }); }
    if (kinds) live('журнал слабых мест', 'Алиса', kinds, 'check');
  }
  if (weak.length) await helper('weak_save', { items: weak, source: `alice:parse:${RUN}` });
  st.recheck = (st.recheck || 0) + (r.recheck || 0);
  live(C, 'Рита', `Записала ${r.written + r.confirmed} (утвердила ${r.written + r.confirmed - (r.recheck || 0)}, на перепроверку ${r.recheck || 0}), ошибок ${r.wrong}${r.fixed ? `, исправила по Алисе ${r.fixed}` : ''}${r.lessons.length ? `. Урок: ${r.lessons.slice(0, 2).map((l) => `${l.line} — ${l.why || 'неверно'}`).join('; ')}` : ''}`, r.wrong ? 'check' : 'self');
  return true;
}

async function verifyBatch() {
  const b = await helper('verify_pick', { limit: 20, decoys: 4 });
  st.ruled += b.removed_by_rules;
  if (!b.items.length) return false;
  const lines = b.items.map((it, i) => `${i + 1}. ${it.line}`).join('\n');
  const reply = await ask(`Проверь строки о мире. Поля: ${FIELDS}.\n${lines}\n\nОтвет — по строке на номер: «1: да», если верно по смыслу, или «1: нет — почему», если неверно или бессмысленно. Без других слов.`);
  if (!reply) return true;
  const r = await helper('verify_apply', { items: b.items, reply });
  st.batches++; st.verified += b.items.filter((x) => !x.decoy).length; st.approved += r.approved; st.flagged += r.flagged; st.removed += r.removed; if (!r.trusted) st.distrusted++;
  live('проверка знаний', 'Рита', `Проверка пакета: утверждено ${r.approved}, замечаний ${r.flagged}, извлечено ${r.removed}${b.removed_by_rules ? `, по правилам извлечено ${b.removed_by_rules}` : ''}; ловушек поймано ${r.decoys_caught} из ${b.items.filter((x) => x.decoy).length}${r.trusted ? '' : ' — Алиса приняла ловушку, пакету не верю'}. Осталось самоизученных: ${b.left}.`, r.trusted ? 'self' : 'check');
  return true;
}

try { DOMAINS = [...new Set((await helper('domains', {})).map((d) => d.name).filter((x) => x && !x.startsWith('dom:')))].join(', '); } catch {}
live('разбор', 'система', 'Разбор рассказов в три варианта и проверка самоизученного', 'topic');
for (let round = 1; (ROUNDS === 0 || round <= ROUNDS) && !stopped(); round++) {
  try {
    const a = await parseOne();
    const b = stopped() ? false : await verifyBatch();
    save();
    if (!a && !b) { live('разбор', 'система', 'Рассказов и непроверенного нет — жду', 'topic'); await new Promise((r) => setTimeout(r, 60000)); }
  } catch (e) { live('разбор', 'система', `Разбор: сбой (${String(e.message || e).slice(0, 150)}) — продолжаю`, 'topic'); await new Promise((r) => setTimeout(r, 15000)); }
}
save();
helper.close();
