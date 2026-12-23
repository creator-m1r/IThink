// Понимание текста и самообучение Риты (Rita/docs/27-UNDERSTANDING.md): из каждой повествовательной реплики —
// связи картины мира, новые слова и личное, с меткой источника и цитатой; выученное переносится SQL-веткой.
// Запуск: node --test Rita/tests/rita-text-learn.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { cpSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v']).status === 0;
const CHAT = 'Rita/tools/rita-chat.php';

function session(name, memory) {
  const dir = mkdtempSync(path.join(tmpdir(), `rita-understand-${name}-`));
  const mem = memory ?? path.join(dir, 'memory');
  const run = (text, extra = []) => execFileSync('php', [CHAT, `--db=${path.join(dir, 'brain.sqlite')}`, `--session=${name}`, '--time=14:00', ...extra, text],
    { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: mem } });
  const php = (code) => execFileSync('php', ['-r', `require 'Rita/brain/core/think/RitaThink.php'; $m = RitaMemory::open('${path.join(dir, 'brain.sqlite')}'); ${code}`], { encoding: 'utf8' });
  return {
    mem,
    reply: (text) => run(text).trim().replace(/^Рита: /, ''),
    json: (text) => JSON.parse(run(text, ['--json'])),
    rows: (sql) => JSON.parse(php(`echo json_encode($m->rows(${JSON.stringify(sql)}), JSON_UNESCAPED_UNICODE);`)),
    done: () => rmSync(dir, { recursive: true, force: true }),
  };
}

test('связи из реплики: состав, отсутствие части, материал, род с зависимым словом', { skip: !hasPhp }, () => {
  const s = session('rel');
  try {
    const a = s.json('Банкетка — это мягкая скамья без спинки.');
    assert.deepEqual(a.defects, [], 'все формы узнаются обратным разбором');
    assert.equal(a.reply, 'Запомнила. Банкетка — мягкая скамья. У банкетки нет спинки.');
    assert.equal(s.reply('У банкетки обычно четыре ножки и мягкое сиденье.'), 'Запомнила. У банкетки есть ножки и сиденье.');
    assert.equal(s.reply('Сколько ножек у банкетки?'), 'Обычно у банкетки 4 ножки.', 'число частей запомнено');
    assert.equal(s.reply('Чего нет у банкетки?'), 'У банкетки нет спинки.');
    assert.match(s.reply('Пуфик делают из поролона и плотной ткани.'), /^Запомнила\. Пуфик делают из поролона (и|или) ткани\.$/, 'однородные члены берут предлог первого');
    assert.equal(s.reply('Импасто — это техника живописи густыми мазками.'), 'Запомнила. Импасто — техника живописи.', '«мазками» — не опечатка «смазками»');
    // Luna внесла импасто в картину мира (живопись, раунд 19) — Рита может предложить рассказать о нём больше.
    assert.match(s.reply('Что такое импасто?'), /^С твоих слов, импасто — это техника живописи\.( Рассказать, для чего его используют\?)?$/);
  } finally { s.done(); }
});

test('«без» отменяет унаследованную часть; умение и орудие из глагола', { skip: !hasPhp }, () => {
  const s = session('verb');
  try {
    assert.equal(s.reply('Козетка — это диван без ножек.'), 'Запомнила. Козетка — диван. У козетки нет ножек.');
    assert.equal(s.reply('Бондарь скрепляет доски с помощью обручей.'), 'Запомнила. Обруч используют, чтобы скреплять. Бондарь умеет скреплять. Доски скрепляют.',
      '«бондарь» — существительное, а не повелительное «бондарить»; оборот «с помощью» — орудие действия');
    assert.equal(s.reply('Зачем нужен обруч?'), 'С твоих слов, обруч используют, чтобы скреплять.');
    assert.match(s.reply('Сварщик соединяет металлические детали с помощью сварки.'), /^Да, это я знаю\. .* Запомнила\. Детали соединяют\.$/, 'известное — «да, это я знаю»; новое о дополнении — отдельно');
    assert.equal(s.reply('Медведь живёт в лесу.'), 'Запомнила. Медведь живёт в лесу.', 'местный падеж: «в лесу», а не «в лесе»');
    assert.equal(s.reply('Где живёт медведь?'), 'Медведь живёт в лесу.');
  } finally { s.done(); }
});

test('новое слово: лемма и склонение по окончаниям словаря, метка гипотезы и источник с цитатой', { skip: !hasPhp }, () => {
  const s = session('word');
  try {
    const a = s.json('У банкетки четыре ножки и мягкое сиденье.');
    assert.match(a.reply, /Новое слово «банкетка» — запомню, как оно склоняется\./);
    const [lemma] = s.rows("SELECT * FROM rita_lemma_cand WHERE lemma = 'банкетка'");
    assert.equal(lemma.status, 'hypothesis');
    assert.equal(lemma.gender, 'f');
    const proof = s.rows("SELECT * FROM rita_learn_proof WHERE addr = 'rel:new:банкетка|has_part|obj:leg'");
    assert.equal(proof.length, 1);
    assert.equal(proof[0].src, 'dialog:word:1');
    assert.equal(proof[0].how, 'extract.owner');
    assert.equal(proof[0].quote, 'У банкетки четыре ножки и мягкое сиденье.');
    // Слово сразу участвует в речи: падежи строятся по угаданной парадигме.
    assert.equal(s.reply('Из чего состоит банкетка?'), 'У банкетки есть ножки и сиденье.');
  } finally { s.done(); }
});

test('личное — о собеседнике, не о мире, и в SQL-ветку не уходит; выученное о мире переносится на другую машину', { skip: !hasPhp }, () => {
  const s = session('pers');
  let t;
  try {
    assert.equal(s.reply('Мой брат Олег работает сварщиком на заводе.'), 'Запомню про тебя: брат — Олег, сварщик, завод.');
    const p = s.rows("SELECT k, v FROM rita_personal WHERE person = 'person:pers' ORDER BY k");
    assert.deepEqual(p.map((r) => `${r.k}=${r.v}`), ['брат.name=Олег', 'брат.place=завод', 'брат.works_as=сварщик']);
    assert.equal(s.rows("SELECT * FROM rita_essence WHERE note_ru LIKE '%Олег%'").length, 0, 'личное не стало рассказом о понятии «брат»');
    s.reply('Козетка — это диван без ножек.');
    const text = readFileSync(path.join(s.mem, '30-learned-text.sql'), 'utf8');
    assert.match(text, /rita_learn_proof/);
    assert.doesNotMatch(text, /Олег/, 'личное в SQL-ветку не выгружается');
    // Другая машина: только SQL-ветка — и Рита знает выученное.
    t = session('other', mkdtempSync(path.join(tmpdir(), 'rita-understand-mem-')));
    cpSync(s.mem, t.mem, { recursive: true });
    // Мебель выросла (Luna, раунд 21) — Рита может предложить рассказать, из чего козетку делают.
    assert.match(t.reply('Чего нет у козетки?'), /^У козетки нет ножек\.( Рассказать, из чего её делают\?)?$/);
  } finally { s.done(); t?.done(); rmSync(t?.mem ?? '/nonexistent', { recursive: true, force: true }); }
});
