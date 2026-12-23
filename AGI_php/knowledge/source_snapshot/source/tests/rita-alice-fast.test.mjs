// Ускоренное обучение Алисой (Rita/tools/alice-fast.mjs, D-221a): два запроса к модели на понятие, область — по роду,
// сверка рода словом и по меню, снежный ком в очередь. Модель — поддельная (Ollama /api/chat), база — своя SQLite.
// Запуск: node --test Rita/tests/rita-alice-fast.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawn, spawnSync } from 'node:child_process';
import http from 'node:http';
import { once } from 'node:events';
import { mkdtempSync, readFileSync, readdirSync, rmSync, existsSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

/** Поддельная Алиса: карточка — по понятию из подсказки, приговор — первые варианты, связи — 0. */
function fakeAlice(cards, pick = {}) {
  const seen = [];
  const srv = http.createServer((req, res) => {
    let s = ''; req.on('data', (c) => { s += c; });
    req.on('end', () => {
      const b = JSON.parse(s || '{}');
      const prompt = b.messages.at(-1).content; const props = b.format?.properties || {};
      seen.push({ prompt, schema: Object.keys(props) });
      let out = {};
      if (props.text) { const name = prompt.match(/^Понятие «([^»]+)»/)[1]; out = cards[name] || { text: `${name} — это вещь.`, genus: 'вещь', en: 'thing' }; }
      else if (props.genus) out = { genus: pick.genus || 1, domain: 1, ...(props.links ? { links: Array(props.links.minItems).fill(0) } : {}) };
      else if (props.links) out = { links: Array(props.links.minItems).fill(0) };
      else if (props.names) out = { names: [] };
      res.writeHead(200, { 'Content-Type': 'application/json' });
      res.end(JSON.stringify({ model: b.model, message: { role: 'assistant', content: JSON.stringify(out) }, done: true }));
    });
  });
  return { srv, seen };
}

async function run(names, cards, pick) {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-alice-fast-'));
  const { srv, seen } = fakeAlice(cards, pick);
  srv.listen(0, '127.0.0.1'); await once(srv, 'listening');
  const p = spawn('node', ['Rita/tools/alice-fast.mjs', `--names=${names.join(',')}`, '--lanes=2', `--db=${path.join(dir, 'brain.sqlite')}`],
    { env: { ...process.env, OLLAMA_HOST: `http://127.0.0.1:${srv.address().port}`, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
  let out = ''; p.stdout.on('data', (c) => { out += c; }); p.stderr.on('data', (c) => { out += c; });
  const [code] = await once(p, 'exit');
  srv.close();
  const fill = path.join(dir, 'fill');
  const log = readdirSync(fill).filter((f) => /^fast-.*\.jsonl$/.test(f)).flatMap((f) => readFileSync(path.join(fill, f), 'utf8').split('\n').filter(Boolean).map((l) => JSON.parse(l)));
  const queue = existsSync(path.join(fill, 'queue.txt')) ? readFileSync(path.join(fill, 'queue.txt'), 'utf8') : '';
  return { code, out, log, seen, queue, done: () => rmSync(dir, { recursive: true, force: true }) };
}

test('ускоренно: новое понятие записано за два запроса, область — по роду', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, async () => {
  const r = await run(['квазар'], { квазар: { text: 'Квазар — это очень яркое небесное тело. Он находится в центре далёкой галактики. Квазар излучает много света.', genus: 'небесное тело', en: 'quasar' } });
  try {
    assert.equal(r.code, 0, r.out);
    const rec = r.log.find((x) => x.name === 'квазар');
    assert.ok(rec.result?.ok, `не записано: ${JSON.stringify(rec.result)}\n${r.out}`);
    assert.equal(rec.result.id, 'obj:quasar');
    assert.equal(rec.genus, 'obj:celestial_body');
    assert.equal(rec.domain, 'dom:science.astronomy');
    assert.equal(r.seen.length, 2, 'ровно два запроса к модели');
    assert.deepEqual(r.seen.map((x) => x.schema[0]), ['text', 'genus']);
  } finally { r.done(); }
});

const STOOL = { табуретка: { text: 'Табуретка — это мебель для сидения без спинки. У табуретки есть сиденье и ножки.', genus: 'мебель', en: 'stool_small' } };
/** Номер рода в меню приговора по имени (меню — из последней подсказки с родом). */
const genusNo = (seen, re) => { const p = seen.find((x) => x.schema[0] === 'genus').prompt; return Number(p.split('\n').find((l) => re.test(l)).match(/^(\d+)\./)[1]); };

test('ускоренно: выбран более общий род — остаётся точный, названный словом', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, async () => {
  // Меню: 1 — мебель (род словом), 2 — предмет (род мебели).
  const r = await run(['табуретка'], STOOL, { genus: 2 });
  try {
    assert.equal(r.code, 0, r.out);
    assert.equal(genusNo(r.seen, /^\d+\. предмет(\s|$)/), 2);
    const rec = r.log.find((x) => x.name === 'табуретка');
    assert.ok(rec.result?.ok, JSON.stringify(rec.result));
    assert.equal(rec.genus, 'obj:furniture');
    assert.equal(rec.domain, 'dom:technology.furniture');
  } finally { r.done(); }
});

test('ускоренно: род из другой цепочки — на проверку, не пишется', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, async () => {
  // Меню мебельной области: «материал» — вещество, не мебель (раньше брали «станок»; после раунда Luna 21 меню из десяти
  // родов заполнено мебелью, и станок в него не попадает).
  const probe = await run(['табуретка'], STOOL); const no = genusNo(probe.seen, /^\d+\. материал(\s|$)/); probe.done();
  const r = await run(['табуретка'], STOOL, { genus: no });
  try {
    assert.equal(r.code, 0, r.out);
    const rec = r.log.find((x) => x.name === 'табуретка');
    assert.ok(!rec.result?.ok);
    assert.match(String(rec.result), /на проверку: род словом «мебель» и выбранный «материал» расходятся/);
  } finally { r.done(); }
});

test('ускоренно: незнакомые понятия рассказа встают в очередь; известное — дополняется одним запросом', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, async () => {
  const r = await run(['комета'], { комета: { text: 'Комета — это небольшое небесное тело из льда и пыли. Рядом с Солнцем у кометы виден хвост, а в ядре бывает квазар.', genus: 'небесное тело', en: 'comet' } });
  try {
    assert.equal(r.code, 0, r.out);
    const rec = r.log.find((x) => x.name === 'комета');
    assert.equal(rec.mode, 'enrich');
    assert.ok(rec.result?.ok, JSON.stringify(rec.result));
    assert.ok(r.seen.length <= 2, 'дополнение — карточка и, если есть кандидаты, приговор связей');
    assert.match(r.queue, /квазар/);
  } finally { r.done(); }
});
