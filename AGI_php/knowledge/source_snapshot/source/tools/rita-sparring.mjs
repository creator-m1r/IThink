#!/usr/bin/env node
// Собеседник Риты на локальной модели (Ollama): разговаривает с Ритой как живой человек и после каждого ответа
// ставит оценку 1–10 с замечаниями; ниже 9 — урок и тот же вопрос снова (до трёх попыток), сложность растёт с успехами. Два режима:
//   tester  — испытатель: короткие вопросы по областям картины мира, ищет ошибки в фактах, формах, связности;
//   teacher — учитель: беседа на тему (живопись, музыка, искусство, наука), на «не знаю, что такое X» объясняет
//             простым определением «X — это Y», чтобы Рита достраивала картину мира (во временную память).
// Рита отвечает своим мозгом (Rita/tools/rita-chat.php), без моделей; общая база лаборатории — Rita/var/lab/brain.sqlite,
// временная память обучения — таблица rita_learn (Rita/docs/24-WORLD-DOMAINS.md, раздел 11).
//
//   node Rita/tools/rita-sparring.mjs [--mode=tester|teacher] [--turns=40] [--model=gpt-oss:20b] [--topic=…] [--run=<id>]
// Журнал хода — Rita/var/lab/runs/<id>.jsonl (строка на ответ Риты), состояние — <id>.json; файл <id>.stop — остановка.
import { execFileSync } from 'node:child_process';
import { mkdirSync, appendFileSync, writeFileSync, existsSync, readFileSync } from 'node:fs';
import path from 'node:path';

const arg = (k, d) => (process.argv.find((a) => a.startsWith(`--${k}=`)) || '').slice(k.length + 3) || d;
const MODE = arg('mode', 'tester');
const TURNS = Number(arg('turns', 40));
const MODEL = arg('model', 'qwen2.5:3b');
const TOPIC = arg('topic', '');
const OLLAMA = process.env.OLLAMA_URL || 'http://127.0.0.1:11434';
const RUN = arg('run', `${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}-${MODEL.replace(/\W+/g, '')}`);

const AREAS = ['физика', 'химия', 'биология и эволюция', 'медицина (справочно)', 'история людей', 'математика', 'астрономия и космос',
  'география и погода', 'ботаника', 'зоология', 'анатомия', 'транспорт', 'компьютеры и программирование', 'материалы', 'быт и кухня',
  'экология', 'язык', 'психология', 'общество', 'культура', 'инженерное проектирование', 'пищевое производство', 'строительство',
  'детали машин', 'мебель', 'металлоконструкции', 'философия', 'причины явлений («почему…?»)', 'что бывает после…', 'место понятия в мире'];
const ARTS = ['живопись и художники', 'музыка и инструменты', 'театр и кино', 'литература и поэзия', 'архитектура', 'скульптура',
  'наука и открытия', 'природа и времена года', 'космос', 'ремёсла и мастерство'];

const lab = path.join('Rita', 'var', 'lab');
const runs = path.join(lab, 'runs');
mkdirSync(runs, { recursive: true });
const log = path.join(runs, `${RUN}.jsonl`);
const state = path.join(runs, `${RUN}.json`);
const stopFile = path.join(runs, `${RUN}.stop`);
const session = `lab${RUN.replace(/\W/g, '').slice(-14)}`;

function rita(text) {
  return execFileSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(lab, 'brain.sqlite')}`, `--session=${session}`, '--time=14:00', text],
    { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(lab, 'memory') } }).trim().replace(/^Рита: /, '');
}

// Потоковый ответ: большая модель думает дольше пяти минут, а обычный запрос обрывается по ожиданию заголовков.
async function model(messages, temperature = 0.8) {
  for (let attempt = 0; attempt < 3; attempt++) {
    try {
      const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ model: MODEL, messages, stream: true, format: 'json', options: { temperature, num_ctx: 8192 } }) });
      let text = '', buf = '';
      for await (const chunk of r.body) {
        buf += Buffer.from(chunk).toString('utf8');
        let i;
        while ((i = buf.indexOf('\n')) >= 0) {
          const line = buf.slice(0, i); buf = buf.slice(i + 1);
          if (line.trim()) { try { text += JSON.parse(line).message?.content || ''; } catch {} }
        }
      }
      try { return JSON.parse(text || '{}'); } catch { return { raw: text }; }
    } catch (e) { if (attempt === 2) return { raw: String(e.message) }; }
  }
}

// Уровни сложности: собеседник начинает с простого и поднимается, когда Рита отвечает хорошо.
const LEVELS = ['', 'простое: «что такое X?», «кто такой…», «где живёт…»',
  'устройство: «из чего состоит X?», «из чего делают…», «для чего нужен…», «что умеет…»',
  'причины: «почему…?», «откуда берётся…?», «что бывает, когда…?», «как развивалась…?»',
  'связи: «чем X отличается от Y?», «к какой науке относится…», «где место X в мире?», «какая связь между X и Y?»',
  'рассуждение в несколько шагов: «что будет с X, если…», «почему X лучше Y для…», «как из руды получают…»'];
const TOPICS = [...AREAS, ...ARTS];
const SCALE = `Оценка по шкале 1–10: 10 — верно, полно, чистый русский; 9 — верно, мелочь; 7–8 — верно, но неполно или с
шероховатостью формы; 5–6 — частично, общими словами или «не знаю» на редкое; 3–4 — не ответила на вопрос (уход в
сторону, повтор, непонятый вопрос, «не знаю» на простое); 1–2 — неверный факт, ошибка в форме слова, бессмыслица.`;
const ABOUT = `Рита — думающая машина МИР, не языковая модель: отвечает из своей картины мира (понятия, роды, части,
свойства, события и причины, история областей) и честно говорит «не знаю». Учится она из утверждений вида «X — это Y»
(понятие и его род), из простых связей и фактов, сказанных одним предложением.`;

// Заданные вопросы помнятся между сессиями — чтобы не повторяться.
const askedFile = path.join(lab, 'asked.json');
let askedAll = []; try { askedAll = JSON.parse(readFileSync(askedFile, 'utf8')); } catch {}
const asked = new Set(askedAll.map((q) => q.toLowerCase()));
const norm = (q) => q.toLowerCase().replace(/[^\p{L}\p{N} ]/gu, '').replace(/\s+/g, ' ').trim();
const askedNorm = new Set(askedAll.map(norm));
const remember = (q) => { asked.add(q.toLowerCase()); askedNorm.add(norm(q)); askedAll.push(q); writeFileSync(askedFile, JSON.stringify(askedAll.slice(-3000))); };

async function ask(topic, level, recent) {
  const style = MODE === 'teacher' ? 'Ты — доброжелательный учитель: можешь начать с короткого интересного факта, затем вопрос.' : 'Ты — любознательный испытатель: задай короткий живой вопрос.';
  for (let k = 0; k < 3; k++) {
    const v = await model([{ role: 'system', content: `${ABOUT}\n${style} Пиши по-русски. Отвечай строго JSON: {"q":"твоя реплика Рите с вопросом"}.` },
      { role: 'user', content: `Тема: ${topic}. Сложность: ${LEVELS[level]}. Не повторяй эти вопросы: ${recent.slice(-15).join(' | ') || 'нет'}.${k ? ' Нужен другой вопрос — этот уже был.' : ''}` }]);
    const q = String(v.q || v.next || '').trim().slice(0, 400);
    if (q && !askedNorm.has(norm(q))) return q;
  }
  return `Что такое ${freshConcept()}?`;
}

// Запасной вопрос — понятие картины мира, о котором ещё не спрашивали.
let pool = null;
function freshConcept() {
  pool ??= JSON.parse(execFileSync('php', ['-r', `$p = new PDO('sqlite:' . $argv[1]); echo json_encode($p->query("SELECT mods || ' ' || head FROM rita_concept WHERE id LIKE 'obj:%' AND status = 'kb' AND tail = ''")->fetchAll(PDO::FETCH_COLUMN), JSON_UNESCAPED_UNICODE);`, path.join(lab, 'brain.sqlite')], { encoding: 'utf8' }) || '[]').map((x) => x.trim());
  for (let k = 0; k < 50; k++) {
    const w = pool[Math.floor(Math.random() * pool.length)];
    if (w && !askedNorm.has(norm(`Что такое ${w}?`))) return w;
  }
  return 'мир';
}

async function grade(q, a) {
  // Предложение продолжить («Рассказать, из чего он состоит?») — не часть ответа: маленькую модель оно сбивает.
  const answer = a.replace(/\s*(Рассказать[^.?!]*\?|Хочешь[^.?!]*\?|О чём поговорим\?)\s*$/u, '').trim() || a;
  const v = await model([{ role: 'system', content: `Ты — экзаменатор ответов Риты. Для ответа реши строго «да» или «нет»:
correct — нет неверных фактов; answers — ответ относится к заданному вопросу; clean — по-русски без ошибок в словах.
Примеры:
Вопрос: «Что такое кошка?» Ответ: «Кошка — это животное. Кошка — домашний зверь, который ловит мышей.» → {"correct":"да","answers":"да","clean":"да"}
Вопрос: «Что такое кит?» Ответ: «Кит — это рыба.» → {"correct":"нет","answers":"да","clean":"да"}
Вопрос: «Почему идёт дождь?» Ответ: «Дождь — это природное явление.» → {"correct":"да","answers":"нет","clean":"да"}
Вопрос: «Что такое энергия?» Ответ: «Похоже, ты спрашиваешь о энергие.» → {"correct":"да","answers":"нет","clean":"нет"}
Отвечай строго JSON: {"correct":"да|нет","answers":"да|нет","clean":"да|нет","issues":["что не так, если есть"]}.` },
    { role: 'user', content: `Вопрос: «${q}» Ответ: «${answer}»` }], 0);
  const yes = (x) => /^да/i.test(String(x || '').trim());
  const dontKnow = /не знаю|не поняла|пока не знаю/i.test(a);
  let score;
  if (dontKnow) score = 3;
  else if (!yes(v.correct)) score = 2;
  else if (!yes(v.answers)) score = 5;
  else score = yes(v.clean) ? 10 : 8;
  const issues = Array.isArray(v.issues) ? v.issues.map(String).filter(Boolean) : [];
  return { score, issues: score >= 9 ? [] : issues, lesson: score < 9 ? await lesson(q) : '' };
}

// Урок — знание о предмете вопроса, а не совет Рите: утверждения «X — это Y», простые факты. Советы отбраковываются.
async function lesson(q) {
  for (let k = 0; k < 3; k++) {
    const v = await model([{ role: 'system', content: `${ABOUT}\nНапиши урок для Риты: одно-два коротких утверждения о предмете вопроса, по которым она сможет ответить. Каждое — вида «X — это Y …» (понятие и его род, затем главное), без обращений к Рите и без советов. Пример: вопрос «Что такое импасто?» — урок «Импасто — это техника живописи густыми мазками краски.». Отвечай строго JSON: {"lesson":"…"}.` },
      { role: 'user', content: `Вопрос: «${q}»` }]);
    const t = String(v.lesson || '').trim().slice(0, 400);
    // Только русский текст: маленькие модели вставляют китайские знаки и латиницу — такой урок Рита не поймёт.
    if (t && / — это /.test(t) && !/(попроб|скажи|ответь|рита|переформул|например)/i.test(t) && !/[^\p{Script=Cyrillic}\p{N}\s.,;:!?«»"()—–\-%°]/u.test(t)) return t;
  }
  return '';
}

const MAXTRY = Number(arg('tries', 3));
const stats = { turns: 0, sum: 0, ok: 0, weak: 0, error: 0, mastered: 0, failed: 0, level: 1 };
const save = (status) => writeFileSync(state, JSON.stringify({ run: RUN, mode: MODE, model: MODEL, topic: TOPIC, turns: TURNS, status,
  done: stats.turns, avg: stats.turns ? Math.round(stats.sum / stats.turns * 10) / 10 : null, ok: stats.ok, weak: stats.weak, error: stats.error,
  mastered: stats.mastered, failed: stats.failed, level: stats.level, updated: new Date().toISOString() }, null, 1));
const write = (rec) => {
  appendFileSync(log, JSON.stringify({ at: new Date().toISOString(), model: MODEL, mode: MODE, ...rec }) + '\n');
  console.log(`#${rec.t} ${rec.kind}${rec.score ? ` [${rec.score}/10]` : ''} ${rec.q}\n   Рита: ${rec.a}${rec.issues?.length ? '\n   ! ' + rec.issues.join('; ') : ''}`);
};
save('running');
const recent = [];
let topic = TOPIC || TOPICS[Math.floor(Math.random() * TOPICS.length)];
let good = 0, bad = 0;

for (let t = 1; t <= TURNS; t++) {
  if (existsSync(stopFile)) { save('stopped'); process.exit(0); }
  if (!TOPIC && t % 3 === 1 && t > 1) topic = TOPICS[Math.floor(Math.random() * TOPICS.length)];   // новая тема каждые три вопроса
  const q = await ask(topic, stats.level, recent);
  remember(q); recent.push(q);
  // Вопрос — ответ — оценка; ниже 9 — урок и тот же вопрос снова, пока не 9–10 или не кончатся попытки.
  for (let attempt = 1; attempt <= MAXTRY + 1; attempt++) {
    if (existsSync(stopFile)) { save('stopped'); process.exit(0); }
    let a; try { a = rita(q); } catch (e) { a = `[сбой Риты: ${String(e.message).slice(0, 200)}]`; }
    const g = await grade(q, a);
    const verdict = g.score >= 8 ? 'ok' : g.score >= 5 ? 'weak' : 'error';
    const last = g.score >= 9 || attempt > MAXTRY;
    write({ t, kind: attempt === 1 ? 'вопрос' : 'повтор', attempt, level: stats.level, topic, q, a, score: g.score, verdict, issues: g.issues,
      mastered: g.score >= 9 ? attempt > 1 : (last ? false : null) });
    stats.turns++; stats.sum += g.score; stats[verdict]++;
    if (g.score >= 9) { if (attempt > 1) stats.mastered++; break; }
    if (attempt > MAXTRY) { stats.failed++; break; }
    if (!g.lesson) break;
    let ta; try { ta = rita(g.lesson); } catch (e) { ta = `[сбой Риты: ${String(e.message).slice(0, 200)}]`; }
    write({ t, kind: 'урок', attempt, level: stats.level, topic, q: g.lesson, a: ta, score: null, verdict: 'lesson', issues: [] });
  }
  // Сложность: четыре хороших ответа подряд — выше, три слабых — ниже.
  const lastScore = JSON.parse(readFileSync(log, 'utf8').trim().split('\n').filter((l) => !l.includes('"kind":"урок"')).pop()).score;
  if (lastScore >= 9) { good++; bad = 0; } else { bad++; good = 0; }
  if (good >= 4 && stats.level < 5) { stats.level++; good = 0; }
  if (bad >= 3 && stats.level > 1) { stats.level--; bad = 0; }
  save('running');
}
save('done');
console.log(`\nЖурнал: ${log}`);
