// Рита — свободное общение (Rita/js/rita-talk.mjs, Rita/kb/02-talk-schema.sql, 78-talk.sql):
// виды реплик и маршрут «разговор / построение», приветствие по времени суток и имени, знания базы (изделия,
// параметры, правила), сцена, книги, объяснение последнего решения, память темы разговора и отсутствие выдуманных
// чисел. База — настоящий снимок Rita/kb/*.sql (createRita(loadSnapshot())).
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { dialogAct, routeUtterance, createTalk } from '../../Rita/js/rita-talk.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';

const fresh = () => createRita(loadSnapshot());
const talkOf = (r1 = fresh(), seed = 1) => createTalk({ kb: r1.kb, rita: r1, seed });

test('знания разговора: все виды реплик из задания и по нескольку ответов на каждый', () => {
  const kb = fresh().kb;
  const acts = new Set(kb.tables.talk_act.map((x) => x.act));
  for (const act of ['greeting', 'farewell', 'thanks', 'praise', 'complaint', 'smalltalk', 'about_self', 'capabilities',
    'question_knowledge', 'question_scene', 'question_book', 'why', 'command', 'design_task', 'unknown']) {
    assert.ok(acts.has(act), `нет вида реплики ${act}`);
    assert.ok(kb.tables.talk_reply.filter((x) => x.act === act).length >= 2, `мало вариантов ответа для ${act}`);
  }
  assert.ok(kb.tables.self.some((x) => x.k === 'name'));
  assert.ok(kb.tables.self.filter((x) => /^skill/.test(x.k)).length >= 4);
});

test('маршрут: разговор отдельно, команды и задачи на проектирование — в построение', () => {
  const r1 = fresh();
  const cases = [
    ['Привет', 'talk'], ['стол 1200×800', 'build'], ['сделай стеллаж', 'build'],
    ['покрась основание в красный', 'build'], ['что такое рольганг?', 'talk'], ['почему ножки 50?', 'talk'],
    ['box size=10,10,10', 'build'], ['спасибо!', 'talk'],
  ];
  for (const [text, want] of cases) assert.equal(routeUtterance(text, { rita: r1, kb: r1.kb }), want, text);
  // Мягкая просьба — разговор с предложением постройки, а не немедленная постройка.
  const soft = talkOf(r1).reply('а можно сделать стол короче?', {});
  assert.equal(soft.route, 'talk');
  assert.ok(soft.actions.some((a) => a.kind === 'build' && a.args.text.includes('стол')));
});

test('dialogAct: вид реплики и тема (изделие базы или слово после «что такое»)', () => {
  const kb = fresh().kb;
  assert.deepEqual(dialogAct('Привет', kb), { act: 'greeting', score: 4, topic: null, isQuestion: false });
  assert.equal(dialogAct('что такое рольганг?', kb).topic, 'рольганг');
  assert.equal(dialogAct('что такое банкетка?', kb).topic, 'банкетка');
  assert.equal(dialogAct('сколько тел в сцене', kb).act, 'question_scene');
  assert.equal(dialogAct('спасибо!', kb).act, 'thanks');
});

test('приветствие: утро и имя человека', () => {
  const r = talkOf().reply('Привет', { name: 'Аня', now: new Date(2026, 9, 27, 8, 0, 0) });
  assert.equal(r.act, 'greeting');
  assert.equal(r.route, 'talk');
  assert.match(r.reply, /Аня/);
  assert.match(r.reply.toLowerCase(), /доброе утро/);
  const night = talkOf().reply('Привет', { now: new Date(2026, 9, 27, 2, 0, 0) });
  assert.match(night.reply.toLowerCase(), /ноч/);
});

test('«что ты умеешь»: умения из rita_self и число изделий базы', () => {
  const r1 = fresh();
  const r = talkOf(r1).reply('что ты умеешь', {});
  assert.equal(r.act, 'capabilities');
  assert.ok(r.reply.includes(String(r1.kb.tables.product.length)), 'нет числа изделий базы');
  for (const row of r1.kb.tables.self.filter((x) => /^skill/.test(x.k))) {
    assert.ok(r.reply.includes(row.v), `в ответе нет умения: ${row.v}`);
  }
});

test('«что такое рольганг»: назначение из базы фактом и предложение постройки', () => {
  const r1 = fresh();
  const kind = r1.kb.tables.product_kind.find((x) => x.name === 'рольганг');
  const r = talkOf(r1).reply('что такое рольганг?', {});
  assert.equal(r.act, 'question_knowledge');
  assert.ok(r.reply.includes(kind.purpose), 'нет назначения из rita_product_kind.purpose');
  assert.deepEqual(r.facts.find((f) => f.source === 'kb' && f.text === kind.purpose), { kind: 'kb', text: kind.purpose, source: 'kb' });
  assert.ok(r.actions.some((a) => a.kind === 'build' && a.args.product === 'рольганг'));
});

test('«что такое банкетка»: незнакомое — честное «не знаю» и поиск самой', () => {
  const r = talkOf().reply('что такое банкетка?', { ask: () => 'подскажи' });
  assert.equal(r.act, 'unknown');
  assert.match(r.reply.toLowerCase(), /не знаю/);
  assert.ok(r.actions.some((a) => a.kind === 'research' && a.args.subject === 'банкетка'));
  assert.equal(r.needsModel, true);
  assert.ok(r.prompt.length > 0 && r.prompt.length <= 1500);
});

test('сцена: число тел из ctx.scene, без сцены — пусто', () => {
  const scene = { bodies: [
    { name: 'плита', kind: 'box', size: [200, 150, 12], massKg: 3.6 },
    { name: 'стойка', kind: 'cylinder', size: [50, 50, 150], massKg: 1.2 },
  ], massKg: 4.8 };
  const r = talkOf().reply('сколько тел в сцене', { scene });
  assert.equal(r.act, 'question_scene');
  assert.match(r.reply, /(^|[^0-9])2([^0-9]|$)/);
  assert.ok(r.facts.some((f) => f.kind === 'scene' && f.text.includes('2')));
  const empty = talkOf().reply('сколько тел в сцене', {});
  assert.match(empty.reply.toLowerCase(), /пуст/);
});

test('«почему толщина 37»: объяснение по last.fixed с правилом базы', () => {
  const r1 = fresh();
  const r = talkOf(r1).reply('почему толщина 37', { last: { product: 'стол', fixed: [{ param: 't', value: 37, rule: 'top-sag' }] } });
  assert.equal(r.act, 'why');
  assert.match(r.reply, /37/);
  assert.match(r.reply, /top-sag|прогиб/);
  assert.ok(r.facts.some((f) => f.kind === 'last' && f.source === 'last'));
});

test('книги: поиск в библиотеке — название и страница', () => {
  const searches = [];
  const library = { search(query) { searches.push(query); return [{ title: 'Конвейеры и рольганги', page: 42, text: 'Шаг роликов выбирают по грузу.' }]; } };
  const r = talkOf().reply('что в книге про ролики', { library });
  assert.deepEqual(searches, ['ролики']);
  assert.match(r.reply, /Конвейеры и рольганги/);
  assert.match(r.reply, /42/);
  assert.ok(r.facts.some((f) => f.kind === 'book'));
  assert.ok(r.actions.some((a) => a.kind === 'open-book' && a.args.page === 42));
  // Библиотеки нет — ответ говорит, как добавить книгу.
  const none = talkOf().reply('что в книге про ролики', {});
  assert.match(none.reply.toLowerCase(), /библиотек|книг/);
});

test('память темы: «а какая у него высота?» после «что такое стол» — высота стола из базы', () => {
  const r1 = fresh();
  const talk = talkOf(r1);
  talk.reply('что такое стол', {});
  const r = talk.reply('а какая у него высота?', {});
  assert.equal(r.act, 'question_knowledge');
  assert.match(r.reply, /(^|[^0-9])750([^0-9]|$)/);
  assert.ok(r.facts.some((f) => f.kind === 'kb' && /750/.test(f.text)));
});

test('параметр изделия: «какой шаг роликов у конвейера» — значение по умолчанию с единицами', () => {
  const r1 = fresh();
  const r = talkOf(r1).reply('какой шаг роликов у конвейера', {});
  // dr=60, шаг = round(min(500, max(150, dr*4))) = 240 мм — ручной расчёт по rita_product.defaults.
  assert.match(r.reply, /шаг роликов/);
  assert.match(r.reply, /(^|[^0-9])240([^0-9]|$)/);
  assert.match(r.reply, /мм/);
});

test('числа не выдумываются: в приветствии, благодарности, разговоре и замечании нет цифр', () => {
  for (const text of ['Привет', 'спасибо!', 'как дела', 'не то']) {
    const r = talkOf().reply(text, { name: 'Аня', now: new Date(2026, 9, 27, 8, 0, 0) });
    assert.deepEqual(r.reply.match(/[0-9]+/g) ?? [], [], `${text}: ${r.reply}`);
  }
});

test('история разговора: последние двадцать реплик с видом и темой', () => {
  const talk = talkOf();
  for (let i = 0; i < 15; i++) talk.reply('спасибо!', {});
  assert.ok(talk.history.length <= 20);
  assert.equal(talk.history.length, 20);
  for (const h of talk.history) {
    assert.ok(['user', 'rita'].includes(h.who));
    assert.equal(typeof h.text, 'string');
    assert.ok(h.act);
    assert.ok('topic' in h);
  }
});
