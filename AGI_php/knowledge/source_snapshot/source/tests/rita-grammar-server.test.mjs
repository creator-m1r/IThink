// Рита: морфологический анализатор на PHP (Rita/brain/knowledge/lexicon/RitaMorph.php) через HTTP. Словоформа → лемма и
// грамматические признаки по таблицам rita_lemma + rita_paradigm + rita_ending из снимка базы знаний.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => {
  const l = net.createServer();
  l.listen(0, '127.0.0.1');
  await once(l, 'listening');
  const p = l.address().port;
  await new Promise((r) => l.close(r));
  return p;
};

test('Рита: морфология формы → лемма, признаки и альтернативы', { timeout: 120000 }, async (t) => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-morph-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort();
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));

    const morph = async (word) => {
      const r = await fetch(base + '/api/v1/rita/morph', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' }, body: JSON.stringify({ word }) });
      return { status: r.status, body: await r.json().catch(() => null) };
    };
    const morphPost = async (action, payload) => {
      const r = await fetch(base + '/api/v1/rita/morph/' + action, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' }, body: JSON.stringify(payload) });
      return { status: r.status, body: await r.json().catch(() => null) };
    };

    // Точные разборы из задания: основа леммы + окончание парадигмы.
    const cases = [
      { word: 'полками', lemma: 'полка', pos: 'NOUN', paradigm: 'noun_f', gram: 'ins_pl', grammemes: { case: 'ins', number: 'pl' } },
      { word: 'стола', lemma: 'стол', pos: 'NOUN', paradigm: 'noun_m', gram: 'gen_sg', grammemes: { case: 'gen', number: 'sg' } },
      { word: 'сверлим', lemma: 'сверлить', pos: 'VERB', paradigm: 'verb2', gram: '1p', grammemes: { person: '1', number: 'pl' } },
      { word: 'читаю', lemma: 'читать', pos: 'VERB', paradigm: 'verb1', gram: '1s', grammemes: { person: '1', number: 'sg' } },
    ];
    for (const c of cases) {
      const r = await morph(c.word);
      assert.equal(r.status, 200, `${c.word}: статус`);
      assert.equal(r.body.word, c.word);
      for (const k of ['lemma', 'pos', 'paradigm', 'gram']) assert.equal(r.body[k], c[k], `${c.word}: ${k}`);
      assert.deepEqual(r.body.grammemes, c.grammemes, `${c.word}: признаки`);
      assert.ok(r.body.alternatives.some((a) => a.lemma === c.lemma && a.gram === c.gram), `${c.word}: разбор есть в alternatives`);
    }

    // «меня» — супплетивная форма личного местоимения: основа пустая, форма задана окончанием целиком.
    const menya = await morph('меня');
    assert.equal(menya.status, 200);
    assert.equal(menya.body.lemma, 'я');
    assert.equal(menya.body.pos, 'PRON');
    assert.equal(menya.body.paradigm, 'pron_ya');
    assert.ok(['gen_sg', 'acc_sg'].includes(menya.body.gram), 'меня: родительный или винительный');
    assert.ok(menya.body.alternatives.some((a) => a.gram === 'gen_sg'), 'меня: родительный в alternatives');
    assert.ok(menya.body.alternatives.some((a) => a.gram === 'acc_sg'), 'меня: винительный в alternatives');

    // Несклоняемое слово: все формы совпадают с леммой (парадигма indecl из базы).
    const kofe = await morph('кофе');
    assert.equal(kofe.status, 200);
    assert.equal(kofe.body.lemma, 'кофе');
    assert.equal(kofe.body.paradigm, 'indecl');
    assert.equal(kofe.body.gram, 'nom_sg');
    assert.equal(kofe.body.alternatives.length, 12, 'indecl: двенадцать совпадающих форм');

    // Незнакомая форма — не ошибка: 200, пустой разбор.
    const unknown = await morph('ъъъъъ');
    assert.equal(unknown.status, 200);
    assert.equal(unknown.body.word, 'ъъъъъ');
    assert.equal(unknown.body.lemma, null);
    assert.deepEqual(unknown.body.alternatives, []);
    assert.equal((await morph('   ')).status, 422, 'пустое слово — ошибка запроса');

    await t.test('пальто → пальто, paradigm indecl', async () => {
      const r = await morph('пальто');
      assert.equal(r.status, 200);
      assert.equal(r.body.lemma, 'пальто');
      assert.equal(r.body.paradigm, 'indecl');
    });

    // Обратное направление: лемма → форма (inflect) и согласование слова с граммемой (agree).
    const lem = await morphPost('lemmatize', { word: 'полками' });
    assert.equal(lem.status, 200);
    assert.equal(lem.body.word, 'полками');
    assert.equal(lem.body.lemma, 'полка', 'lemmatize: полками → полка');
    assert.equal(lem.body.pos, 'NOUN');

    const inflectCases = [
      { lemma: 'полка', gram: 'ins_pl', form: 'полками' },
      { lemma: 'читать', gram: 'past_f', form: 'читала' },
      { lemma: 'большой', gram: 'nom_sg_f', form: 'большая' },
      { lemma: 'стол', gram: 'nom_pl', form: 'столы' },
    ];
    for (const c of inflectCases) {
      const r = await morphPost('inflect', { lemma: c.lemma, gram: c.gram });
      assert.equal(r.status, 200, `${c.lemma}/${c.gram}: статус`);
      assert.equal(r.body.form, c.form, `${c.lemma}/${c.gram}: форма`);
      assert.equal(r.body.gram, c.gram, `${c.lemma}/${c.gram}: граммема`);
    }

    const agreeCases = [
      { word: 'большой', gram: 'nom_pl', form: 'большие', lemma: 'большой' },
      { word: 'полка', gram: 'ins_pl', form: 'полками', lemma: 'полка' },
    ];
    for (const c of agreeCases) {
      const r = await morphPost('agree', { word: c.word, gram: c.gram });
      assert.equal(r.status, 200, `${c.word}/${c.gram}: статус`);
      assert.equal(r.body.word, c.word);
      assert.equal(r.body.lemma, c.lemma, `${c.word}/${c.gram}: лемма`);
      assert.equal(r.body.form, c.form, `${c.word}/${c.gram}: форма`);
      assert.equal(r.body.gram, c.gram, `${c.word}/${c.gram}: граммема`);
    }

    // Словообразовательный разбор: производное → производящая основа, аффикс и способ (rita_deriv/rita_affix).
    const deriveCases = [
      { word: 'рассверлить', base: 'сверлить', affix: 'рас-', model: 'prefixal', root: 'сверл-' },
      { word: 'сверление', base: 'сверлить', affixes: ['-ение', '-ние'], model: 'suffixal', root: 'сверл-' },
      { word: 'толщина', base: 'толстый', affix: '-ин-', model: 'suffixal', root: 'толст-' },
      { word: 'прочитать', base: 'читать', affix: 'про-', model: 'prefixal', root: 'чит-' },
      { word: 'крепёжный', bases: ['крепить', 'крепёж'], model: 'suffixal', root: 'креп-' },
    ];
    for (const c of deriveCases) {
      const r = await morphPost('derive', { word: c.word });
      assert.equal(r.status, 200, `${c.word}: статус разбора`);
      assert.equal(r.body.word, c.word);
      if (c.bases) assert.ok(c.bases.includes(r.body.base), `${c.word}: основа ${r.body.base}`);
      else assert.equal(r.body.base, c.base, `${c.word}: производящая основа`);
      if (c.affixes) assert.ok(c.affixes.includes(r.body.affix), `${c.word}: аффикс ${r.body.affix}`);
      else if (c.affix) assert.equal(r.body.affix, c.affix, `${c.word}: аффикс`);
      assert.equal(r.body.model, c.model, `${c.word}: способ словообразования`);
      if (c.root) assert.equal(r.body.root, c.root, `${c.word}: корень`);
      assert.ok(Array.isArray(r.body.derivations), `${c.word}: derivations — массив`);
    }

    // Сложение даёт две связи: основная — первая, вторая остаётся в derivations.
    const parohod = await morphPost('derive', { word: 'пароход' });
    assert.equal(parohod.status, 200, 'пароход: статус');
    assert.equal(parohod.body.base, 'пар', 'пароход: основная основа');
    assert.equal(parohod.body.model, 'compound');
    assert.ok(parohod.body.derivations.some((d) => d.base === 'ходить' && d.model === 'compound'),
      'пароход: вторая основа в derivations');

    // Нет прямой связи в rita_deriv — разбор по аффиксам: приставка недо- и суффикс -ение.
    const fallbackCases = [
      { word: 'недочитать', base: 'читать', affix: 'недо-', model: 'prefixal' },
      { word: 'точение', base: 'точить', affix: '-ение', model: 'suffixal' },
    ];
    for (const c of fallbackCases) {
      const r = await morphPost('derive', { word: c.word });
      assert.equal(r.status, 200, `${c.word}: статус разбора по аффиксам`);
      assert.equal(r.body.base, c.base, `${c.word}: основа по аффиксу`);
      assert.equal(r.body.affix, c.affix, `${c.word}: аффикс`);
      assert.equal(r.body.model, c.model, `${c.word}: способ`);
    }

    // Незнакомое слово — не ошибка: пустой разбор; пустое слово — ошибка запроса.
    const unknownDerive = await morphPost('derive', { word: 'ъъъъъ' });
    assert.equal(unknownDerive.status, 200);
    assert.equal(unknownDerive.body.base, null);
    assert.deepEqual(unknownDerive.body.derivations, []);
    assert.equal((await morphPost('derive', { word: '   ' })).status, 422, 'пустое слово — ошибка запроса');

    // Нет такой граммемы у парадигмы / незнакомое слово — не ошибка, ответ null.
    assert.equal((await morphPost('inflect', { lemma: 'стол', gram: 'nom_sg_f' })).body, null, 'у noun_m нет nom_sg_f');
    assert.equal((await morphPost('inflect', { lemma: 'ъъъъъ', gram: 'nom_sg' })).body, null, 'незнакомая лемма');
    assert.equal((await morphPost('agree', { word: 'ъъъъъ', gram: 'nom_sg' })).body, null, 'незнакомое слово');
    assert.equal((await morphPost('inflect', { lemma: 'стол' })).status, 422, 'без gram — ошибка запроса');
    assert.equal((await morphPost('agree', { word: 'стол' })).status, 422, 'без gram — ошибка запроса');
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});

// Семантический разбор (этап 18): предложение → роли → конструкция → команда. Алгоритм — RitaMorph::parse:
// словарь понятий (exact → prefix → stem), подсказки ролей, конструкция rita_pattern, фрейм команды и cue_slot.
test('Рита: семантический разбор фразы → роли, конструкция и команда', { timeout: 120000 }, async (t) => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-parse-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort();
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));

    const parse = async (text) => {
      const r = await fetch(base + '/api/v1/rita/morph/parse', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' }, body: JSON.stringify({ text }) });
      return { status: r.status, body: await r.json().catch(() => null) };
    };

    const cases = [
      { text: 'сделай брус 200 на 150 на 12', cmd: 'box', args: { size: [200, 150, 12] }, rcl: 'box size=200,150,12' },
      { text: 'сверли отверстие диаметром 10', cmd: 'hole', args: { d: 10 }, rcl: 'hole d=10' },
      { text: 'скругли рёбра радиусом 3', cmd: 'fillet', args: { r: 3 }, rcl: 'fillet r=3' },
      { text: 'цилиндр стойка диаметром 40 высотой 120', cmd: 'cylinder', args: { d: 40, h: 120 }, rcl: 'cylinder d=40 h=120' },
      { text: 'отверстие 4 штуки диаметром 9', cmd: 'hole', args: { count: 4, d: 9 }, rcl: 'hole count=4 d=9' },
    ];
    for (const c of cases) {
      const r = await parse(c.text);
      assert.equal(r.status, 200, `${c.text}: статус`);
      assert.equal(r.body.construction, 'imper_create', `${c.text}: конструкция`);
      assert.equal(r.body.command.cmd, c.cmd, `${c.text}: команда`);
      for (const [k, v] of Object.entries(c.args)) assert.deepEqual(r.body.command.args[k], v, `${c.text}: ${k}`);
      assert.equal(r.body.rcl, c.rcl, `${c.text}: запись RCL`);
      assert.ok(Array.isArray(r.body.roles) && r.body.roles.length > 0, `${c.text}: роли`);
      assert.ok(r.body.roles.some((x) => x.role === 'action'), `${c.text}: роль действия`);
      const produced = r.body.roles.filter((x) => x.role === 'action').map((x) => x.concept);
      assert.ok(produced.every((x) => x === `cmd:${c.cmd}`), `${c.text}: действие указывает на команду`);
    }

    // Числа и размеры — значения: «200×150×12» и «Ø10» (знак размера и Ø не мешают команде).
    const dims = (await parse('сделай брус 200×150×12')).body;
    assert.equal(dims.command.cmd, 'box', 'брус 200×150×12: команда');
    assert.deepEqual(dims.command.args.size, [200, 150, 12], 'брус 200×150×12: размеры');
    const diameter = (await parse('сверли отверстие Ø10')).body;
    assert.equal(diameter.command.cmd, 'hole', 'Ø10: команда');
    assert.equal(diameter.command.args.d, 10, 'Ø10: диаметр');

    // Роли на слове и на числе: «диаметром» — подсказка параметра, 10 — значение в слоте d.
    const hole = (await parse('сверли отверстие диаметром 10')).body;
    assert.ok(hole.roles.some((x) => x.token === 'диаметром' && x.role === 'param'), 'подсказка диаметра — параметр');
    assert.ok(hole.roles.some((x) => x.token === '10' && x.value === 10 && x.slot === 'd' && x.role === 'param'),
      'число после подсказки — значение слота d');

    // Подсказка радиуса ведёт число в слот r, а «рёбра» — стоп-форма (рёбра тела, не деталь «ребро»).
    const fillet = (await parse('скругли рёбра радиусом 3')).body;
    assert.ok(fillet.roles.some((x) => x.concept === 'cue:rad' && x.role === 'param'), 'радиус — параметр');
    assert.ok(fillet.roles.some((x) => x.token === '3' && x.value === 3 && x.slot === 'r'), '3 — значение слота r');
    assert.ok(!fillet.roles.some((x) => x.token === 'ребра'), 'рёбра — стоп-форма, роли не получают');

    // Пустая фраза — ошибка запроса; без понятной команды разбор не падает.
    assert.equal((await parse('   ')).status, 422, 'пустая фраза');
    const unknown = await parse('что-то непонятное 5');
    assert.equal(unknown.status, 200, 'непонятная фраза — не ошибка');
    assert.equal(unknown.body.command.cmd, null, 'команды нет');
    assert.equal(unknown.body.rcl, '', 'пустая запись RCL');

    // Вложенные и длинные фразы (две команды в предложении, придаточные) пока не разбираются: одна конструкция и
    // одна команда на фразу. Тест оставлен todo, чтобы этап 18 не выдавал ложную уверенность.
    await t.test('вложенная фраза: две команды в одном предложении', { todo: 'parse разбирает одну конструкцию и одну команду на фразу; вложенность — следующий этап' }, async () => {
      const r = await parse('сделай брус 200 на 150 на 12 и просверли отверстие диаметром 10');
      assert.equal(r.body.command.cmd, 'box');
    });
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
