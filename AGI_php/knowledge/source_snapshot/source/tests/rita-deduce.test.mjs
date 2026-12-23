// Рассуждение по сведениям реплики (Rita/brain/reasoning/RitaDeduce.php, Rita/docs/31-DEDUCE.md, D-235p):
// силлогизмы, условия «если … то …», порядок по сравнениям — ответ выводится из сказанного, цепочка посылок названа;
// ошибочные выводы запрещены («мокро — значит, был дождь»), противоречия называются, обычный разговор не перехватывается.
// Запуск: node --test Rita/tests/rita-deduce.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fillHelper } from '../tools/fill-client.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

function brain() {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-deduce-'));
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const h = fillHelper(path.join(dir, 'brain.sqlite'), env);
  let n = 0;
  return {
    dir, env,
    say: async (text, session) => (await h('rita', { text, session: session ?? `s${n++}` })).reply,
    done: () => { h.close(); rmSync(dir, { recursive: true, force: true }); },
  };
}

const NOT_FOLLOWS = 'Из сказанного это не следует.';
const NO_ANSWER = 'Из сказанного ответ не вывести.';

test('классы: силлогизм, свойства по наследству, выдуманные слова, порядок посылок и «е» вместо «ё»', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    assert.equal(await b.say('Все люди смертны. Сократ — человек. Смертен ли Сократ?'),
      'Да, Сократ смертен. Все люди смертны; Сократ — человек; значит, Сократ смертен.');
    assert.equal(await b.say('Все киты — млекопитающие. Млекопитающие дышат лёгкими. Дышит ли кит лёгкими?'),
      'Да, кит дышит лёгкими. Все киты — млекопитающие; млекопитающие дышат лёгкими; значит, кит дышит лёгкими.');
    // Слова условия — символы: выдуманные «глёки» и «шлюфы» рассуждению не мешают, исправления опечаток не лезут в ответ.
    assert.equal(await b.say('Все глёки — шлюфы. Все шлюфы — врумы. Является ли глёк врумом?'),
      'Да, глёк является врумом. Все глёки — шлюфы; все шлюфы — врумы; значит, глёк является врумом.');
    // Порядок посылок не важен.
    assert.equal(await b.say('Сократ — человек. Все люди смертны. Смертен ли Сократ?'),
      'Да, Сократ смертен. Сократ — человек; все люди смертны; значит, Сократ смертен.');
    // «ё» и «е»: слова сводятся к одному ключу.
    assert.match(await b.say('Все киты — млекопитающие. Млекопитающие дышат легкими. Дышит ли кит легкими?'), /^Да, кит дышит легкими\./);
    // Подлежащие через «и»: то же о каждом.
    assert.match(await b.say('Все киты и дельфины — млекопитающие. Млекопитающие дышат лёгкими. Дышат ли дельфины лёгкими?'), /^Да, дельфины дышат лёгкими\./);
    // Противоположные слова: «смертен» и «бессмертен» не бывают вместе.
    assert.match(await b.say('Все люди смертны. Сократ — человек. Бессмертен ли Сократ?'), /^Нет, Сократ не бессмертен\./);
    // Несовместимость классов.
    assert.match(await b.say('Никакие киты не рыбы. Окунь — рыба. Является ли окунь китом?'), /^Нет, окунь не является китом\./);
    // Условия берутся как есть, даже если они расходятся с миром: вывод — из сказанного.
    assert.match(await b.say('Все птицы летают. Пингвин — птица. Летает ли пингвин?'), /^Да, пингвин летает\./);
  } finally { b.done(); }
});

test('условия: прямой вывод, от противного, цепочка, «какая…»', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    assert.equal(await b.say('Если идёт дождь, то земля мокрая. Идёт дождь. Какая земля?'),
      'Земля мокрая. Если идёт дождь, то земля мокрая; идёт дождь; значит, земля мокрая.');
    // От противного: земля сухая (противоположность «мокрой») — значит, дождя нет.
    assert.equal(await b.say('Если идёт дождь, то земля мокрая. Земля сухая. Идёт ли дождь?'),
      'Нет, дождь не идёт. Если идёт дождь, то земля мокрая; земля сухая; значит, дождь не идёт.');
    assert.equal(await b.say('Если идёт дождь, то земля мокрая. Земля не мокрая. Идёт ли дождь?'),
      'Нет, дождь не идёт. Если идёт дождь, то земля мокрая; земля не мокрая; значит, дождь не идёт.');
    // Цепочка правил.
    assert.equal(await b.say('Если идёт дождь, то земля мокрая. Если земля мокрая, то обувь промокнет. Идёт дождь. Промокнет ли обувь?'),
      'Да, обувь промокнет. Если идёт дождь, то земля мокрая; если земля мокрая, то обувь промокнет; идёт дождь; значит, обувь промокнет.');
    // Ответ — прямо сказанное условие: цепочка «X; значит, X» не повторяется.
    assert.equal(await b.say('Если идёт дождь, то земля мокрая. Земля мокрая. Какая земля?'), 'Земля мокрая.');
  } finally { b.done(); }
});

test('«только если» задаёт необходимое условие, а не обратную импликацию', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const rule = 'Земля мокрая только если идёт дождь.';
    assert.match(await b.say(`${rule} Земля мокрая. Идёт ли дождь?`), /^Да, дождь идёт\./);
    assert.equal(await b.say(`${rule} Идёт дождь. Мокрая ли земля?`), NOT_FOLLOWS);
    assert.match(await b.say(`${rule} Дождь не идёт. Мокрая ли земля?`), /^Нет, земля не мокрая\./);
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'only.sqlite')}`, '--session=o1', '--json',
      `${rule} Земля мокрая. Идёт ли дождь?`], { encoding: 'utf8', env: b.env });
    assert.deepEqual(JSON.parse(run.stdout).claims[0].proof, ['dialog:o1:1#p1', 'dialog:o1:1#p2']);
  } finally { b.done(); }
});

test('длинная цепочка правил в обратном порядке доходит до неподвижной точки', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const names = ['бавк', 'бавг', 'бавд', 'бавж', 'бавз', 'бавл', 'бавм', 'бавн', 'бавп', 'бавр', 'бавс', 'бавт', 'бавф', 'бавх', 'бавц', 'бавч', 'бавш', 'бавщ', 'бавб', 'бавв', 'бавй', 'бавкк', 'бавгг', 'бавдд', 'бавжж'];
    const rules = names.slice(0, -1).map((name, i) => `Если фаза ${name}, то фаза ${names[i + 1]}.`).reverse();
    const question = `${rules.join(' ')} Фаза ${names[0]}. Верно ли, что фаза ${names.at(-1)}?`;
    assert.ok(question.length < 2000);
    const answer = await b.say(question);
    assert.match(answer, /^Да, фаза бавжж\./);
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'long.sqlite')}`, '--session=l1', '--json', question], { encoding: 'utf8', env: b.env });
    const claim = JSON.parse(run.stdout).claims[0];
    assert.equal(claim.status, 'derived');
    assert.deepEqual(claim.proof, Array.from({ length: 25 }, (_, i) => `dialog:l1:1#p${i + 1}`));
    assert.equal(await b.say('Если фаза бавк, то фаза бавг. Если фаза бавг, то фаза бавк. Верно ли, что фаза бавк?'), NOT_FOLLOWS);
  } finally { b.done(); }
});

test('составные условия требуют все посылки и допускают ограниченный вывод от противного', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const rule = 'Если идёт дождь и дует ветер, то земля мокрая.';
    assert.match(await b.say(`${rule} Идёт дождь. Дует ветер. Мокрая ли земля?`), /^Да, земля мокрая\..*идёт дождь; дует ветер;/);
    assert.equal(await b.say(`${rule} Идёт дождь. Мокрая ли земля?`), NOT_FOLLOWS);
    assert.equal(await b.say(`${rule} Земля сухая. Идёт ли дождь?`), NOT_FOLLOWS);
    assert.match(await b.say(`${rule} Земля сухая. Дует ветер. Идёт ли дождь?`), /^Нет, дождь не идёт\..*земля сухая; дует ветер;/);
    assert.match(await b.say(`${rule} Идёт дождь. Дует ветер. Если земля мокрая, то обувь промокнет. Промокнет ли обувь?`), /^Да, обувь промокнет\./);
    assert.match(await b.say('Если идёт дождь или дует ветер, то земля мокрая. Идёт дождь. Мокрая ли земля?'), /^Из сказанного это не следует\. Не поняла условие:/);
  } finally { b.done(); }
});

test('составное следствие: отдельные выводы, цепочка и отрицание с доказательством', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const rule = 'Если идёт дождь, то земля мокрая и дует ветер.';
    assert.match(await b.say(`${rule} Идёт дождь. Мокрая ли земля?`), /^Да, земля мокрая\./);
    assert.match(await b.say(`${rule} Идёт дождь. Дует ли ветер?`), /^Да, ветер дует\./);
    assert.match(await b.say(`${rule} Земля сухая. Идёт ли дождь?`), /^Нет, дождь не идёт\./);
    assert.equal(await b.say(`${rule} Дует ветер. Идёт ли дождь?`), NOT_FOLLOWS);
    assert.match(await b.say(`${rule} Идёт дождь. Если дует ветер, то обувь промокнет. Промокнет ли обувь?`), /^Да, обувь промокнет\./);
    const both = 'Если идёт дождь и дует ветер, то земля мокрая и обувь промокнет.';
    assert.match(await b.say(`${both} Идёт дождь. Дует ветер. Промокнет ли обувь?`), /^Да, обувь промокнет\./);
    assert.match(await b.say(`${both} Земля сухая. Дует ветер. Идёт ли дождь?`), /^Нет, дождь не идёт\./);
    assert.equal(await b.say(`${both} Идёт дождь. Промокнет ли обувь?`), NOT_FOLLOWS);
    assert.match(await b.say('Если идёт дождь, то земля мокрая и холодная. Идёт дождь. Холодная ли земля?'), /^Да, земля холодная\./);
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'proof.sqlite')}`, '--session=c1', '--json',
      `${rule} Идёт дождь. Дует ли ветер?`], { encoding: 'utf8', env: b.env });
    const claim = JSON.parse(run.stdout).claims[0];
    assert.equal(claim.status, 'derived');
    assert.deepEqual(claim.proof, ['dialog:c1:1#p1', 'dialog:c1:1#p2']);
  } finally { b.done(); }
});

test('общее подлежащее: отдельные признаки, условия и осторожный отказ от сложных конструкций', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const result = 'Если идёт дождь, то земля мокрая и холодная.';
    assert.match(await b.say(`${result} Идёт дождь. Мокрая ли земля?`), /^Да, земля мокрая\./);
    assert.match(await b.say(`${result} Идёт дождь. Если земля холодная, то обувь промокнет. Промокнет ли обувь?`), /^Да, обувь промокнет\./);
    assert.equal(await b.say(`${result} Земля холодная. Идёт ли дождь?`), NOT_FOLLOWS);
    assert.match(await b.say(`${result} Земля сухая. Идёт ли дождь?`), /^Нет, дождь не идёт\./);
    const condition = 'Если земля мокрая и холодная, то обувь промокнет.';
    assert.match(await b.say(`${condition} Земля мокрая. Земля холодная. Промокнет ли обувь?`), /^Да, обувь промокнет\./);
    assert.equal(await b.say(`${condition} Земля мокрая. Промокнет ли обувь?`), NOT_FOLLOWS);
    assert.match(await b.say('Если идёт дождь, то земля мокрая и ветер дует и холодная. Идёт дождь. Холодная ли земля?'), /^Из сказанного это не следует\. Не поняла условие:/);
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'shared.sqlite')}`, '--session=s1', '--json',
      `${result} Идёт дождь. Холодная ли земля?`], { encoding: 'utf8', env: b.env });
    assert.deepEqual(JSON.parse(run.stdout).claims[0].proof, ['dialog:s1:1#p1', 'dialog:s1:1#p2']);
  } finally { b.done(); }
});

test('составная посылка с общим подлежащим участвует в выводе и сохраняет адрес', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const rule = 'Если земля мокрая и холодная, то обувь промокнет.';
    assert.match(await b.say(`${rule} Земля мокрая и холодная. Промокнет ли обувь?`), /^Да, обувь промокнет\./);
    assert.match(await b.say(`Земля мокрая и холодная. ${rule} Промокнет ли обувь?`), /^Да, обувь промокнет\./);
    assert.equal(await b.say(`${rule} Земля мокрая. Промокнет ли обувь?`), NOT_FOLLOWS);
    assert.match(await b.say(`${rule} Земля мокрая и ветер дует и холодная. Промокнет ли обувь?`), /^Из сказанного это не следует\. Не поняла условие:/);
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'facts.sqlite')}`, '--session=f1', '--json',
      `${rule} Земля мокрая и холодная. Промокнет ли обувь?`], { encoding: 'utf8', env: b.env });
    const claim = JSON.parse(run.stdout).claims[0];
    assert.equal(claim.status, 'derived');
    assert.deepEqual(claim.proof, ['dialog:f1:1#p1', 'dialog:f1:1#p2']);
  } finally { b.done(); }
});


test('порядок: «самый», «выше всех», пара, обратное сравнение, разные меры', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    assert.equal(await b.say('Маша выше Пети, а Петя выше Васи. Кто самый высокий?'),
      'Маша выше всех. Маша выше Пети, а Петя выше Васи; значит, Маша выше всех.');
    assert.match(await b.say('Маша выше Пети, а Петя выше Васи. Кто самый низкий?'), /^Вася ниже всех\./);
    assert.match(await b.say('Вася ниже Пети, Петя ниже Маши. Кто самый высокий?'), /^Маша выше всех\./, '«ниже» читается как обратное «выше»');
    assert.match(await b.say('Маша выше Пети, а Петя выше Васи. Выше ли Маша Васи?'), /^Да, Маша выше Васи\./);
    assert.match(await b.say('Маша выше Пети, а Петя выше Васи. Выше ли Вася Маши?'), /^Нет, Вася ниже Маши\./);
    assert.match(await b.say('Маша выше Пети, а Петя выше Васи. Кто выше: Маша или Вася?'), /^Выше Маша\./);
    assert.match(await b.say('Анна старше Бориса. Борис старше Виктора. Старше ли Анна Виктора?'), /^Да, Анна старше Виктора\./);
    assert.match(await b.say('Слон тяжелее лошади, лошадь тяжелее собаки. Кто самый тяжёлый?'), /^Слон тяжелее всех\./);
  } finally { b.done(); }
});

test('строгий порядок: сравнение предмета с собой и циклы — противоречие', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const q = 'Маша выше Маши. Кто самый высокий?';
    assert.match(await b.say(q), /^Условия противоречат друг другу: Маша выше Маши\./);
    assert.match(await b.say('Маша выше Маши. Выше ли Маша Маши?'), /^Условия противоречат друг другу:/);
    assert.match(await b.say('Маша выше Пети. Петя выше Васи. Вася выше Маши. Кто самый высокий?'), /^Условия противоречат друг другу:/);
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'order.sqlite')}`, '--session=p1', '--json', q], { encoding: 'utf8', env: b.env });
    assert.deepEqual(JSON.parse(run.stdout).claims[0].proof, ['dialog:p1:1#p1']);
  } finally { b.done(); }
});

test('честность: что не следует — не выводится; противоречие называется; непонятое условие названо вслух', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    // Обратное утверждению: «если дождь, то мокро; мокро — значит, был дождь» из условия не следует.
    assert.equal(await b.say('Если идёт дождь, то земля мокрая. Земля мокрая. Идёт ли дождь?'), NOT_FOLLOWS);
    // Отрицание причины: «дождя нет — значит, сухо» тоже не следует.
    assert.equal(await b.say('Если идёт дождь, то земля мокрая. Дождь не идёт. Мокрая ли земля?'), NOT_FOLLOWS);
    // Нераспределённый средний термин: «все кошки — животные, Мурка — животное» ещё не делает Мурку кошкой.
    assert.equal(await b.say('Все кошки — животные. Мурка — животное. Является ли Мурка кошкой?'), NOT_FOLLOWS);
    assert.equal(await b.say('Все кошки — животные. Все собаки — животные. Является ли собака кошкой?'), NOT_FOLLOWS);
    // Несвязанные цепочки — самого высокого не определить.
    assert.equal(await b.say('Маша выше Пети. Вася выше Коли. Кто самый высокий?'), NO_ANSWER);
    // Противоречие в условиях — не «выбрать первое».
    assert.equal(await b.say('Маша выше Пети. Петя выше Маши. Кто самый высокий?'), 'Условия противоречат друг другу: Маша выше Пети; Петя выше Маши.');
    assert.equal(await b.say('Все киты — рыбы. Никакие киты не рыбы. Является ли кит рыбой?'), 'Условия противоречат друг другу: все киты — рыбы; никакие киты не рыбы.');
    // «Некоторые» — не используется для вывода, и Рита говорит об этом, а не молчит.
    assert.equal(await b.say('Некоторые птицы не летают. Все пингвины — птицы. Летают ли пингвины?'),
      `${NOT_FOLLOWS} Не поняла условие: «некоторые птицы не летают».`);
  } finally { b.done(); }
});

test('противоречие между прямой посылкой и условным выводом сохраняет обе цепочки', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const q = 'Если идёт дождь, то земля мокрая. Идёт дождь. Земля сухая. Мокрая ли земля?';
    assert.match(await b.say(q), /^Условия противоречат друг другу:/);
    assert.match(await b.say('Если идёт дождь, то земля сухая. Идёт дождь. Земля мокрая. Мокрая ли земля?'), /^Условия противоречат друг другу:/);
    assert.match(await b.say('Если идёт дождь, то земля мокрая. Идёт дождь. Земля мокрая. Мокрая ли земля?'), /^Да, земля мокрая\./);
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'conflict.sqlite')}`, '--session=x1', '--json', q], { encoding: 'utf8', env: b.env });
    const claim = JSON.parse(run.stdout).claims[0];
    assert.equal(claim.kind, 'deduce_conflict');
    assert.deepEqual(claim.proof, ['dialog:x1:1#p1', 'dialog:x1:1#p2', 'dialog:x1:1#p3']);
  } finally { b.done(); }
});

test('вопрос о признаке не скрывает противоречивые сведения', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const q = 'Если идёт дождь, то земля мокрая. Идёт дождь. Земля сухая. Какая земля?';
    assert.match(await b.say(q), /^Условия противоречат друг другу:/);
    assert.match(await b.say('Если идёт дождь, то земля мокрая. Идёт дождь. Какая земля?'), /^Земля мокрая\./);
    assert.match(await b.say('Если идёт дождь, то земля мокрая. Идёт дождь. Небо светлое. Небо тёмное. Какая земля?'), /^Земля мокрая\./);
    assert.match(await b.say('Если идёт дождь, то земля мокрая. Земля холодная. Идёт дождь. Земля сухая. Какая земля?'), /^Условия противоречат друг другу:/);
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'which.sqlite')}`, '--session=w1', '--json', q], { encoding: 'utf8', env: b.env });
    assert.deepEqual(JSON.parse(run.stdout).claims[0].proof, ['dialog:w1:1#p1', 'dialog:w1:1#p2', 'dialog:w1:1#p3']);
  } finally { b.done(); }
});

test('непонятое условие называется и при выводе, и при противоречии', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const extra = 'Некоторые птицы не летают.';
    const q = `${extra} Все люди смертны. Сократ — человек. Смертен ли Сократ?`;
    const yes = await b.say(q);
    assert.match(yes, /^Да, Сократ смертен\./);
    assert.match(yes, /Не поняла условие: «некоторые птицы не летают»\./);
    const conflict = await b.say(`${extra} Все киты — рыбы. Никакие киты не рыбы. Является ли кит рыбой?`);
    assert.match(conflict, /^Условия противоречат друг другу:/);
    assert.match(conflict, /Не поняла условие: «некоторые птицы не летают»\./);
    const value = await b.say(`${extra} Маша выше Пети. Кто самый высокий?`);
    assert.match(value, /^Маша выше всех\./);
    assert.match(value, /Не поняла условие: «некоторые птицы не летают»\./);
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'unparsed.sqlite')}`, '--session=u1', '--json', q], { encoding: 'utf8', env: b.env });
    const claims = JSON.parse(run.stdout).claims;
    assert.deepEqual(claims[0].proof, ['dialog:u1:1#p2', 'dialog:u1:1#p3']);
    assert.equal(claims.find((c) => c.kind === 'deduce_unparsed')?.status, 'unknown');
  } finally { b.done(); }
});

test('обычный разговор не перехватывается: условия не о вопросе, вопросы «сколько», «имя», «что умеешь»', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const cats = await b.say('Если честно, я устала. Умеют ли кошки мурлыкать?');
    assert.ok(!cats.includes('Из сказанного'), `не рассуждение: ${cats}`);
    assert.match(cats, /мурлыкать/);
    const price = await b.say('Если можно, подскажи. Сколько стоит работа?');
    assert.ok(!price.includes('Из сказанного'), `не рассуждение: ${price}`);
    assert.equal(await b.say('Меня зовут Олег. Как меня зовут?'), 'Очень приятно, Олег! Тебя зовут Олег.');
    assert.match(await b.say('Привет! Что ты умеешь?'), /Я умею общаться/);
    // Математика идёт своим путём, раньше рассуждения.
    assert.match(await b.say('У Пети пять яблок, два он отдал Маше. Сколько яблок осталось у Пети?'), /Осталось у Пети 3 яблока/);
  } finally { b.done(); }
});

test('рассуждение не загрязняет память: условия — контекст реплики, а не выученные факты', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    await b.say('Все глёки — шлюфы. Все шлюфы — врумы. Является ли глёк врумом?', 'ctx');
    const r = await b.say('Что такое шлюф?', 'ctx');
    assert.ok(!/врум/.test(r), `выдуманное условие не стало знанием: ${r}`);
  } finally { b.done(); }
});

test('предел ввода: 2000 знаков принимаются, более длинное не разбирается по частям', { skip, timeout: 300000 }, () => {
  const b = brain();
  try {
    const db = path.join(b.dir, 'limit.sqlite');
    const start = 'Все глёки — шлюфы. Все шлюфы — врумы.';
    const end = ' Является ли глёк врумом?';
    const exact = start + ' '.repeat(2000 - Array.from(start + end).length) + end;
    const chat = (text) => JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${db}`, '--session=limit', '--json', text], { encoding: 'utf8', env: b.env }).stdout);
    assert.match(chat(exact).reply, /^Да, глёк является врумом\./);
    assert.match(chat(exact + ' ').error, /длиннее 2000 знаков/);
    assert.doesNotMatch(chat('Что такое шлюф?').reply, /врум/);
  } finally { b.done(); }
});

test('детерминизм: тот же вопрос — тот же ответ, в другом сеансе и на другой базе', { skip, timeout: 300000 }, async () => {
  const q = 'Если идёт дождь, то земля мокрая. Земля сухая. Идёт ли дождь?';
  const a = brain(); const c = brain();
  try {
    const r1 = await a.say(q, 'x'); const r2 = await a.say(q, 'y'); const r3 = await c.say(q, 'z');
    assert.equal(r1, r2); assert.equal(r1, r3);
  } finally { a.done(); c.done(); }
});

test('утверждение со статусом «выведено» и адресами посылок; дефектов нет', { skip, timeout: 300000 }, () => {
  const b = brain();
  try {
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'j.sqlite')}`, '--session=j1', '--json',
      'Все люди смертны. Сократ — человек. Смертен ли Сократ?'], { encoding: 'utf8', env: b.env });
    const r = JSON.parse(run.stdout);
    assert.equal(r.input_kind, 'deduce');
    assert.equal(r.claims[0].kind, 'deduce_yes');
    assert.equal(r.claims[0].status, 'derived');
    assert.deepEqual(r.claims[0].proof, ['dialog:j1:1#p1', 'dialog:j1:1#p2'], 'у вывода — адреса использованных посылок, не лишних');
    assert.deepEqual(r.defects, []);
    const un = JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'j.sqlite')}`, '--session=j2', '--json',
      'Если идёт дождь, то земля мокрая. Земля мокрая. Идёт ли дождь?'], { encoding: 'utf8', env: b.env }).stdout);
    assert.equal(un.claims[0].kind, 'deduce_unknown');
    assert.equal(un.claims[0].status, 'unknown', 'не следует — это «неизвестно», а не выведенное');
    const compound = JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'j.sqlite')}`, '--session=j3', '--json',
      'Если идёт дождь и дует ветер, то земля мокрая. Идёт дождь. Дует ветер. Мокрая ли земля?'], { encoding: 'utf8', env: b.env }).stdout);
    assert.equal(compound.claims[0].status, 'derived');
    assert.deepEqual(compound.claims[0].proof, ['dialog:j3:1#p1', 'dialog:j3:1#p2', 'dialog:j3:1#p3']);
  } finally { b.done(); }
});

test('несовместимость: доказательство включает путь обеих сторон и адреса исходных реплик', { skip, timeout: 300000 }, () => {
  const b = brain();
  try {
    const chat = (session, text) => JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'proof.sqlite')}`, `--session=${session}`, '--json', text], { encoding: 'utf8', env: b.env }).stdout);
    const r = chat('p1', 'Никакие глёки не шлюфы. Все врумы — шлюфы. Все торпы — врумы. Все кошки — животные. Является ли глёк торпом?');
    assert.equal(r.claims[0].kind, 'deduce_no');
    assert.equal(r.claims[0].status, 'derived');
    assert.deepEqual(r.claims[0].proof, ['dialog:p1:1#p1', 'dialog:p1:1#p2', 'dialog:p1:1#p3']);
    assert.match(r.reply, /все врумы — шлюфы; все торпы — врумы/);
    assert.deepEqual(r.defects, []);
    const conflict = chat('p2', 'Никакие глёки не шлюфы. Все врумы — шлюфы. Все глёки — врумы. Является ли глёк врумом?');
    assert.equal(conflict.claims[0].kind, 'deduce_conflict');
    assert.deepEqual(conflict.claims[0].proof, ['dialog:p2:1#p1', 'dialog:p2:1#p2', 'dialog:p2:1#p3']);
    chat('p3', 'Никакие глёки не шлюфы. Все врумы — шлюфы. Является ли глёк врумом?');
    const next = chat('p3', 'Все торпы — врумы. Является ли глёк торпом?');
    assert.deepEqual(next.claims[0].proof, ['dialog:p3:1#p1', 'dialog:p3:1#p2', 'dialog:p3:2#p1']);
    const unknown = chat('p4', 'Никакие глёки не шлюфы. Все торпы — врумы. Является ли глёк торпом?');
    assert.equal(unknown.claims[0].kind, 'deduce_unknown');
  } finally { b.done(); }
});

test('дизъюнкция в условии не превращается в доказанный факт или правило', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    for (const text of [
      'Все птицы летают или плавают. Пингвин — птица. Летает ли пингвин?',
      'Все глёки — шлюфы или врумы. Торп — глёк. Является ли торп врумом?',
      'Если идёт дождь, то земля мокрая или обувь промокнет. Идёт дождь. Мокрая ли земля?',
      'Маша выше Пети или Петя выше Васи. Выше ли Маша Васи?',
    ]) {
      const reply = await b.say(text);
      assert.ok(!/^Да,|^Нет,/.test(reply), `${text} → ${reply}`);
      assert.match(reply, /Не поняла условие/);
    }
    assert.match(await b.say('Маша выше Пети, а Петя выше Васи. Кто выше: Маша или Вася?'), /^Выше Маша\./);
  } finally { b.done(); }
});

test('устойчивость: мусор с признаками рассуждения не роняет мозг и не даёт бессмысленного вывода', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    for (const t of ['Если? Все?', 'Если , то. Ли?', '— — —. Кто?', 'Все. Никакие. Ли?', 'Если если если. Любой ли?', 'А выше. Кто выше?',
      `Все ${'а'.repeat(300)} — б. Является ли а б?`]) {
      const r = await b.say(t);
      assert.equal(typeof r, 'string'); assert.ok(r.length > 0, t);
      assert.ok(!/Fatal|Warning|Notice|Exception|Stack trace/.test(r), `${t} → ${r}`);
      assert.ok(!/^Да,|^Нет,/.test(r), `без условий — без «да/нет»: ${t} → ${r}`);
    }
  } finally { b.done(); }
});

test('неразобранный вопрос после условий не ломает JSON ответа', { skip, timeout: 300000 }, () => {
  const b = brain();
  try {
    const run = spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'question.sqlite')}`, '--session=badq', '--json',
      'Все кошки — животные. Стол ли?'], { encoding: 'utf8', env: b.env });
    assert.equal(run.status, 0, run.stderr);
    assert.doesNotMatch(run.stderr, /Warning|Fatal|Exception/);
    const r = JSON.parse(run.stdout);
    assert.equal(typeof r.reply, 'string');
    assert.notEqual(r.input_kind, 'deduce');
  } finally { b.done(); }
});

test('гибрид с картиной мира: класс из условий + знание Риты о классе; расхождение с миром названо; чужое знание не подмешивается', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    // Умение класса: «Мурка — кошка» (условие) + «кошка умеет мурлыкать» (мир) → да, и источник каждого шага назван.
    assert.equal(await b.say('Мурка — кошка. Умеет ли Мурка мурлыкать?'),
      'Да, Мурка умеет мурлыкать. Мурка — кошка; по моим знаниям, кошка умеет мурлыкать; значит, Мурка умеет мурлыкать.');
    assert.match(await b.say('Рекс — собака. Лает ли Рекс?'), /^Да, Рекс лает\. Рекс — собака; по моим знаниям, собака умеет лаять;/);
    // Род: кошка — животное (мир).
    assert.match(await b.say('Мурка — кошка. Является ли Мурка животным?'), /^Да, Мурка является животным\. Мурка — кошка; по моим знаниям, кошка — животное;/);
    // Несовместимость классов в мире даёт «нет» (и слово вне словаря — «китом» — находится по основе).
    assert.match(await b.say('Мурка — кошка. Является ли Мурка рыбой?'), /^Нет, Мурка не является рыбой\. Мурка — кошка; по моим знаниям, кошка не рыба;/);
    assert.match(await b.say('Окунь — рыба. Является ли окунь китом?'), /^Нет, окунь не является китом\. Окунь — рыба; по моим знаниям, рыба не кит;/);
    // Условия сильнее мира, но расхождение названо, а не спрятано.
    assert.equal(await b.say('Все киты — рыбы. Лёва — кит. Является ли Лёва рыбой?'),
      'Да, Лёва является рыбой. Все киты — рыбы; Лёва — кит; значит, Лёва является рыбой. Но это расходится с моими знаниями: кит не рыба.');
    assert.match(await b.say('Никакие птицы не летают. Воробей — птица. Летает ли воробей?'), /^Нет, воробей не летает\..*Но это расходится с моими знаниями: птица умеет летать\.$/);
    // Согласие с миром — без лишних слов.
    assert.ok(!/расходится/.test(await b.say('Все птицы летают. Воробей — птица. Летает ли воробей?')));
    // Исключение из сути понятия («Пингвины не летают», RitaProse, D-390p) — расхождение условий с миром названо.
    assert.match(await b.say('Все птицы летают. Пингвин — птица. Летает ли пингвин?'), /^Да, пингвин летает\..*Но это расходится с моими знаниями: пингвин не умеет летать\.$/);
    // Мир молчит — и Рита не угадывает: прежний путь, не «да» из воздуха.
    assert.ok(!/^Да,|^Нет,/.test(await b.say('Мурка — кошка. Умеет ли Мурка летать?')));
    // Знание мира не привязано к условиям — это обычный вопрос, а не рассуждение.
    assert.ok(!/по моим знаниям/.test(await b.say('Сегодня холодно. Умеют ли кошки мурлыкать?')));
    assert.ok(!/по моим знаниям/.test(await b.say('Если честно, я устала. Умеют ли кошки мурлыкать?')));
    // Недоказуемое обратное по-прежнему «не следует»: мир не превращает «кошка — животное» в «животное — кошка».
    assert.ok(!/^Да,/.test(await b.say('Мурка — животное. Является ли Мурка кошкой?')));
  } finally { b.done(); }
});

test('гибрид: утверждение — выведено; адреса — условия и записи мира; расхождение — отдельное утверждение; память не пачкается', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const chat = (session, text) => JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'h.sqlite')}`, `--session=${session}`, '--json', text],
      { encoding: 'utf8', env: b.env }).stdout);
    const r = chat('h1', 'Мурка — кошка. Умеет ли Мурка мурлыкать?');
    assert.equal(r.input_kind, 'deduce');
    assert.equal(r.claims[0].kind, 'deduce_yes');
    assert.equal(r.claims[0].status, 'derived');
    assert.deepEqual(r.claims[0].proof, ['dialog:h1:1#p1', 'rita_relation:obj:cat|can|act:purr'], 'адрес условия и адрес записи мира');
    assert.deepEqual(r.defects, []);
    const d = chat('h2', 'Все киты — рыбы. Лёва — кит. Является ли Лёва рыбой?');
    const diff = d.claims.find((c) => c.kind === 'deduce_differs');
    assert.ok(diff, 'расхождение с миром — отдельное утверждение');
    assert.ok(diff.proof.some((a) => a.startsWith('rita_relation:')), 'у расхождения — адреса записей мира');
    assert.deepEqual(d.defects, []);
    // «Мурка» из условия не стала знанием: на следующем вопросе без условий Рита о ней ничего не знает.
    const after = await b.say('Умеет ли Мурка мурлыкать?', 'h3');
    assert.ok(!/по моим знаниям/.test(after), after);
  } finally { b.done(); }
});

test('гибрид не выдаёт сказанное собеседником умение за подтверждённое знание мира', { skip, timeout: 300000 }, () => {
  const b = brain();
  try {
    const db = path.join(b.dir, 'given-world.sqlite');
    const q = 'Все кошки — животные. Мурка — кошка. Умеет ли Мурка мурлыкать?';
    const chat = (session) => JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${db}`, `--session=${session}`, '--json', q], { encoding: 'utf8', env: b.env }).stdout);
    assert.match(chat('confirmed').reply, /^Да,/);
    const update = spawnSync('php', ['-r', `$p=new PDO('sqlite:'.$argv[1]); $p->exec("UPDATE rita_relation SET status='given' WHERE subj='obj:cat' AND rel='can' AND obj='act:purr'");`, db], { encoding: 'utf8' });
    assert.equal(update.status, 0, update.stderr);
    const given = chat('given');
    assert.notEqual(given.claims[0].status, 'derived');
    assert.doesNotMatch(given.reply, /^Да,.*по моим знаниям/);
    const exception = spawnSync('php', ['-r', `$p=new PDO('sqlite:'.$argv[1]); $p->exec("UPDATE rita_relation SET status='kb' WHERE subj='obj:cat' AND rel='can' AND obj='act:purr'"); $p->exec("INSERT INTO rita_relation (subj,rel,obj,status,source) VALUES ('obj:cat','cannot','act:purr','given','test')");`, db], { encoding: 'utf8' });
    assert.equal(exception.status, 0, exception.stderr);
    const givenException = chat('given-exception');
    assert.notEqual(givenException.claims[0].status, 'derived');
    assert.doesNotMatch(givenException.reply, /^Нет,.*по моим знаниям/);
  } finally { b.done(); }
});

test('условия между репликами: вопрос в том же сеансе решается на запомненных условиях; в другом сеансе их нет; адреса — реплики-источника', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    assert.match(await b.say('Все люди смертны. Сократ — человек. Смертен ли Сократ?', 'c1'), /^Да, Сократ смертен\./);
    // Тот же вопрос одной фразой — на тех же условиях.
    assert.equal(await b.say('Смертен ли Сократ?', 'c1'), 'Да, Сократ смертен. Все люди смертны; Сократ — человек; значит, Сократ смертен.');
    // Новое условие в этой реплике + старое правило прошлой.
    assert.equal(await b.say('Платон — человек. Смертен ли Платон?', 'c1'), 'Да, Платон смертен. Все люди смертны; Платон — человек; значит, Платон смертен.');
    assert.match(await b.say('Смертен ли Платон?', 'c1'), /^Да, Платон смертен\./);
    // Условия сеанса не отвечают за чужие вопросы: нет вывода — прежний путь, не «не следует».
    const other = await b.say('Умеют ли кошки мурлыкать?', 'c1');
    assert.ok(!/Из сказанного/.test(other) && /кошка умеет мурлыкать/.test(other), other);
    // Другой сеанс условий не знает.
    assert.ok(!/^Да, Сократ смертен/.test(await b.say('Смертен ли Сократ?', 'c2')));
    // Адрес посылки — реплика, в которой её сказали, а не текущая.
    const run = (sess, text) => JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'x.sqlite')}`, `--session=${sess}`, '--json', text], { encoding: 'utf8', env: b.env }).stdout);
    run('x1', 'Все люди смертны. Сократ — человек. Смертен ли Сократ?');
    const r = run('x1', 'Платон — человек. Смертен ли Платон?');
    assert.equal(r.claims[0].kind, 'deduce_yes');
    assert.deepEqual(r.claims[0].proof, ['dialog:x1:1#p1', 'dialog:x1:2#p1'], 'правило — из первой реплики, «Платон — человек» — из второй');
    assert.deepEqual(r.defects, []);
  } finally { b.done(); }
});

test('повторённое условие остаётся среди последних условий сеанса', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const session = 'recent';
    assert.match(await b.say('Все люди смертны. Сократ — человек. Смертен ли Сократ?', session), /^Да, Сократ смертен\./);
    const facts = ['бавк', 'бавг', 'бавд', 'бавж', 'бавз', 'бавл', 'бавм', 'бавн', 'бавп', 'бавр', 'бавс']
      .map((x) => `Фаза ${x}.`).join(' ');
    assert.match(await b.say(`${facts} Все люди смертны. Сократ — человек. Смертен ли Сократ?`, session), /^Да, Сократ смертен\./);
    assert.match(await b.say('Смертен ли Сократ?', session), /^Да, Сократ смертен\./);
    const chat = (text) => JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'recent.sqlite')}`, '--session=r1', '--json', text], { encoding: 'utf8', env: b.env }).stdout);
    chat('Все люди смертны. Сократ — человек. Смертен ли Сократ?');
    chat(`${facts} Все люди смертны. Сократ — человек. Смертен ли Сократ?`);
    assert.deepEqual(chat('Смертен ли Сократ?').claims[0].proof, ['dialog:r1:2#p12', 'dialog:r1:2#p13']);
  } finally { b.done(); }
});

test('длинный вопрос не обрезается при добавлении условий сеанса', { skip, timeout: 300000 }, async () => {
  const b = brain();
  try {
    const session = 'long-context';
    await b.say('Все люди смертны. Сократ — человек. Смертен ли Сократ?', session);
    const question = `Смертен${' '.repeat(1950)}ли Сократ?`;
    assert.ok(Array.from(question).length < 2000);
    assert.match(await b.say(question, session), /^Да, Сократ смертен\./);
    const chat = (text) => JSON.parse(spawnSync('php', ['Rita/tools/rita-chat.php', `--db=${path.join(b.dir, 'long-context.sqlite')}`, '--session=lc', '--json', text], { encoding: 'utf8', env: b.env }).stdout);
    chat('Все люди смертны. Сократ — человек. Смертен ли Сократ?');
    assert.deepEqual(chat(question).claims[0].proof, ['dialog:lc:1#p1', 'dialog:lc:1#p2']);
  } finally { b.done(); }
});

test('данные: у каждой конструкции рассуждения есть строка ветвления, номера — с цифрой исполнителя 5, связки и меры заполнены', () => {
  const sql = readFileSync('Rita/kb/99-brain-deduce.sql', 'utf8');
  const ids = [...new Set([...sql.matchAll(/\('ru', '(deduce_[a-z_]+)', \d+,/g)].map((m) => m[1]))];
  assert.ok(ids.length >= 8, `конструкции: ${ids}`);
  for (const id of ids) assert.ok(sql.includes(`'kind = ${id}', 'out:${id}'`), `нет строки speak.construction для ${id}`);
  const ns = [...sql.matchAll(/\('(?:think\.query|speak\.construction)', 1, (\d+),/g)].map((m) => m[1]);
  assert.ok(ns.length >= 9);
  for (const n of ns) assert.ok(n.endsWith('5'), `номер строки ${n} не кончается цифрой исполнителя 5`);
  const count = (tbl) => [...sql.matchAll(new RegExp(`\\('${tbl.replace('.', '\\.')}', 1,`, 'g'))].length;
  assert.ok(count('deduce.word') >= 50 && count('deduce.compare') >= 30 && count('deduce.adj') >= 30 && count('deduce.anti') >= 25);
  // Метка данных — имя файла: удаление строк этого файла не заденет чужие.
  assert.ok(/DELETE FROM rita_order WHERE version = 1 AND tbl IN \('deduce\.word', 'deduce\.compare', 'deduce\.adj', 'deduce\.anti', 'deduce\.verb', 'deduce\.world'\)/.test(sql));
  assert.ok(count('deduce.verb') >= 2 && count('deduce.world') >= 4, 'слова связи с картиной мира заполнены');
});
