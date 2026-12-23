// Рита ищет знания сама (Rita/js/rita-research.mjs, 15.11): источник (Википедия через API — здесь поддельная
// сеть, без интернета) → чтение статьи → «на что похоже», размеры, детали, цитата → предложение с источником; учится
// только после подтверждения — и с источником; в задаче вопрос приходит уже с найденным.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { objectWord } from '../../Rita/js/rita-mind.mjs';
import { wikipediaSource, pageSource, extractKnowledge, research, cleanSource, researchStandards } from '../../Rita/js/rita-research.mjs';
import { createMemoryTaskStore, newTask, runTask, answerTask } from '../../Rita/js/rita-auto.mjs';
import { resolveProduct } from '../../Rita/js/rita-engineer.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { dryRunPlan, describeModel } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';

const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
// Статьи — свои слова (не копия энциклопедии), устроены как статья: определение, размеры, разделы.
const PUF = 'Пуф — низкое мягкое сиденье без спинки, разновидность табурета. Обычно пуф стоит на коротких ножках; высота пуфа 40–45 см.\n\n== Применение ==\nПуфы ставят в прихожей и у туалетного столика.';
const DISAMBIG = 'Пуф может означать: сиденье; звук; город.';

/** Поддельный API Википедии: поиск и тексты статей; запросы записываются. */
function fakeWiki(pages) {
  const calls = [];
  const fetchImpl = async (url, init) => {
    const u = new URL(url);
    calls.push({ url: u, init });
    const q = Object.fromEntries(u.searchParams);
    const term = String(q.srsearch ?? '').replace(/^intitle:/, '').toLowerCase();
    if (q.list === 'search') return { ok: true, json: async () => ({ query: { search: Object.keys(pages).filter((t) => t.toLowerCase().includes(term)).map((title) => ({ title, snippet: '<span>…</span>' })) } }) };
    if (q.prop === 'extracts') return { ok: true, json: async () => ({ query: { pages: { 1: { title: q.titles, extract: pages[q.titles] ?? '' } } } }) };
    return { ok: false, status: 400, json: async () => ({}) };
  };
  return { fetchImpl, calls };
}

test('Википедия через API: поиск и текст статьи; в браузере — без своих заголовков (без предзапроса CORS)', async () => {
  const { fetchImpl, calls } = fakeWiki({ 'Пуф (значения)': DISAMBIG, 'Пуф': PUF });
  const src = wikipediaSource({ fetchImpl });
  const hits = await src.search('пуф');
  assert.deepEqual(hits.map((h) => h.title), ['Пуф (значения)', 'Пуф'], 'поиск по названию и по тексту — без повторов');
  assert.deepEqual(calls.filter((c) => c.url.searchParams.get('list') === 'search').map((c) => c.url.searchParams.get('srsearch')), ['intitle:пуф', 'пуф']);
  assert.equal(hits[1].url, 'https://ru.wikipedia.org/wiki/%D0%9F%D1%83%D1%84');
  assert.equal(hits[0].snippet, '…');
  const page = await src.read(hits[1]);
  assert.match(page.text, /разновидность табурета/);
  assert.equal(calls[0].url.searchParams.get('origin'), '*');
  // Просят подождать (429) — один повтор.
  let n = 0;
  const busy = wikipediaSource({ fetchImpl: async (url, init) => (++n === 1 ? { ok: false, status: 429, headers: { get: () => '1' } } : fetchImpl(url, init)) });
  assert.equal((await busy.search('пуф')).length, 2);
  const tooBusy = wikipediaSource({ fetchImpl: async () => ({ ok: false, status: 429, headers: { get: () => '1' } }) });
  await assert.rejects(tooBusy.search('пуф'), /просит подождать/);
  assert.equal(calls[0].init, undefined, 'без заголовков');
  const node = wikipediaSource({ fetchImpl, headers: { 'User-Agent': 'test' } });
  await node.search('пуф');
  assert.equal(calls.at(-1).init.headers['User-Agent'], 'test');
});

test('библиотека стандартов: карточка с актуальностью, выдержкой и официальной ссылкой; ничего не учится', async () => {
  const calls = [];
  const fetchImpl = async (url, init) => {
    calls.push({ url: String(url), init });
    if (String(url).includes('/search?')) return { ok: true, json: async () => ({ total: 1, items: [{ id: 'gost-7798-70', designation: 'ГОСТ 7798-70', title: 'Болты с шестигранной головкой', status: 'Действует', href: 'standards.html?id=gost-7798-70' }] }) };
    return { ok: true, json: async () => ({ document: { id: 'gost-7798-70', designation: 'ГОСТ 7798-70', title: 'Болты с шестигранной головкой', status: 'Действует', effective: '1971-01-01', replaces: null,
      scope: 'Размеры болтов с шестигранной головкой.', keyPoints: ['Размер под ключ указан в таблице.'], sources: [{ label: 'ФГБУ Институт стандартизации', url: 'https://www.gostinfo.ru/catalog/gost/7798-70' }], verifiedAt: '2026-10-12' }, seeAlso: [], related: [] }) };
  };
  const out = await researchStandards('болт с шестигранной головкой', { fetchImpl, base: 'https://mir.test/api/v1/standards' });
  assert.equal(out.ok, true);
  assert.equal(out.learned, false);
  assert.equal(out.items[0].status, 'Действует');
  assert.deepEqual(out.items[0].keyPoints, ['Размер под ключ указан в таблице.']);
  assert.equal(out.items[0].sourceLinks[0].url, 'https://www.gostinfo.ru/catalog/gost/7798-70');
  assert.equal(calls.length, 2);
  assert.equal(calls[0].init.credentials, 'same-origin');
});

test('стандарты: права доступа объясняются, запрос не превращается в факт', async () => {
  const out = await researchStandards('резьба', { fetchImpl: async () => ({ ok: false, status: 403, json: async () => ({}) }) });
  assert.equal(out.ok, false);
  assert.match(out.error, /исполнителям/);
  assert.deepEqual(out.items, []);
});

test('порядок чтения: слово, затем слово с уточнением про вещь, «(значения)» — последней; пустая статья — дальше', async () => {
  const r1 = createRita(loadSnapshot());
  const { fetchImpl } = fakeWiki({ 'Пуф (значения)': DISAMBIG, 'Пуф (биология)': 'Пуф — вздутие хромосомы.', 'Пуф': 'Пуф — город.', 'Пуф (мебельное изделие)': PUF });
  const order = [];
  const r = await research('пуф', { kb: r1.kb, sources: [wikipediaSource({ fetchImpl })], onEvent: (e) => { if (e.type === 'read') order.push(e.title); } });
  assert.deepEqual(order, ['Пуф', 'Пуф (мебельное изделие)']);
  assert.equal(r.source.title, 'Пуф (мебельное изделие)');
});

test('поиск: статья с названием-словом — первой, «(значения)» — последней; найдено — предложение с источником и цитатой', async () => {
  const r1 = createRita(loadSnapshot());
  assert.equal(objectWord('Пуф 400×400×450', r1.kb).known, false, 'пуф Рите незнаком');
  const { fetchImpl } = fakeWiki({ 'Пуф (значения)': DISAMBIG, 'Пуф': PUF });
  const events = [];
  const r = await research('пуф', { kb: r1.kb, sources: [wikipediaSource({ fetchImpl })], onEvent: (e) => events.push(e.type === 'read' ? `read:${e.title}` : e.type) });
  assert.equal(r.ok, true);
  assert.deepEqual(events, ['search', 'read:Пуф', 'found']);
  assert.equal(r.proposal.like, 'табурет');
  assert.equal(r.proposal.dims.H, 425, 'диапазон 40–45 см — середина в мм');
  assert.equal(r.proposal.answer, 'как табурет, высота 425');
  assert.equal(r.proposal.confidence, 'high');
  assert.equal(r.source.name, 'Википедия');
  assert.match(r.source.url, /^https:\/\/ru\.wikipedia\.org\/wiki\//);
  assert.match(r.source.quote, /^Пуф — низкое мягкое сиденье/);
  assert.equal(r1.kb.tables.product.some((p) => p.name === 'пуф'), false, 'поиск ничего не учит');
  // Нет сети — не найдено, без ошибки.
  const off = await research('пуф', { kb: r1.kb, sources: [wikipediaSource({ fetchImpl: async () => { throw new Error('нет связи'); } })] });
  assert.equal(off.ok, false);
  assert.match(off.read[0].error, /нет связи/);
});

test('выписка: габарит числами, «от … до …», ширина и глубина шкафа, детали; не на что похоже — ничего', () => {
  const r1 = createRita(loadSnapshot());
  const kb = r1.kb;
  const a = extractKnowledge('кушетка', { text: 'Кушетка — узкая лежанка, похожая на кровать без спинки. Обычный размер кушетки 190×70×45 см.' }, kb);
  assert.equal(a.like, 'кровать');
  assert.deepEqual(a.dims, { L: 1900, W: 700, H: 450 });
  assert.equal(a.answer, 'как кровать, 1900×700×450');
  const b = extractKnowledge('секретер', { text: 'Секретер — шкаф с откидной крышкой для письма. Высота секретера от 120 до 160 см, ширина 80 см, глубина 40 см.' }, kb);
  assert.equal(b.dims.H, 1400);
  assert.equal(b.dims.L, 800, 'ширина шкафа рядом с глубиной — вдоль стены');
  assert.equal(b.dims.W, 400);
  assert.equal(extractKnowledge('кварк', { text: 'Кварк — фундаментальная частица в Стандартной модели.' }, kb), null);
  // Ударение статьи не рвёт слово; происхождение в скобках не в счёт; род «ложе» — кровать (rita_genus).
  const d = extractKnowledge('кушетка', { text: 'Куше́тка (фр. couchette, от couche — ложе, постель) — изделие, предмет мебели, ложе на невысоких ножках.\nВ отличие от дивана не имеет спинки.' }, kb);
  assert.equal(d.like, 'кровать');
  assert.match(d.quote, /^Куше́тка \(фр\. couchette/, 'сокращение «фр.» не обрывает цитату');
  assert.equal(extractKnowledge('пуф', { text: '' }, kb), null);
  const c = extractKnowledge('пуф', { text: PUF }, kb);
  assert.ok(Array.isArray(c.parts));
});

test('источник: только http(s), короткие поля; страница агента — Рита только читает её', async () => {
  assert.equal(cleanSource({ url: 'javascript:alert(1)' }), null);
  assert.equal(cleanSource(null), null);
  const s = cleanSource({ url: 'https://example.org/x', title: 'T'.repeat(500), quote: 'q'.repeat(900) });
  assert.equal(s.title.length, 300);
  assert.equal(s.quote.length, 600);
  const r1 = createRita(loadSnapshot());
  const r = await r1.research('пуф', { sources: [pageSource({ url: 'https://example.org/puf', title: 'Пуф', text: PUF }, 'страница агента')] });
  assert.equal(r.source.name, 'страница агента');
  assert.equal(r.source.url, 'https://example.org/puf');
});

test('подтверждение: изделие выучено с источником, строится; без подтверждения — ничего', async () => {
  const r1 = createRita(loadSnapshot());
  const r = await r1.research('пуф', { sources: [pageSource({ url: 'https://example.org/puf', title: 'Пуф', text: PUF })] });
  const x = r1.answer({ kind: 'unknown_product', subject: 'пуф' }, r.proposal.answer, { source: r.source });
  assert.equal(x.kind.base, 'табурет');
  assert.equal(x.source.url, 'https://example.org/puf');
  assert.match(x.product.help_ru, /по статье «Пуф», страница\)$/);
  assert.equal(r1.kb.learnedProducts().find((p) => p.product.name === 'пуф').source.title, 'Пуф');
  const p = r1.product('Пуф');
  assert.equal(p.params.H, 425);
  assert.equal(dryRunPlan(prepare(r1.compile(p.commands).operations)).ok, true);
  // Источник-мусор не сохраняется, ответ — как обычно.
  const y = r1.answer({ kind: 'unknown_product', subject: 'банкетка' }, 'как скамья', { source: { url: 'ftp://x' } });
  assert.equal(y.source, undefined);
});

test('задача: незнакомое без модели — Рита ищет сама, вопрос с найденным; подтверждение — выучено с источником, задача доделана', async () => {
  const rita = createRita(loadSnapshot());
  const env = { rita, store: createMemoryTaskStore(), prepare, dryRun: dryRunPlan, describe: describeModel, resolveParams: (n) => resolveProduct(n, rita.kb)?.params ?? [],
    research: (s) => rita.research(s, { sources: [pageSource({ url: 'https://example.org/puf', title: 'Пуф', text: PUF }, 'Википедия')] }) };
  const t = await env.store.create(newTask('Пуф 400×400×450', { limits: { variants: 4 } }));
  assert.equal((await runTask(t.id, env)).status, 'waiting');
  const q = (await env.store.get(t.id)).nodes.find((n) => n.kind === 'question');
  assert.match(q.title, /^Нашла, что такое «пуф»: как табурет, высота 425 \(Википедия: «Пуф»\)\. Подтвердить\?$/);
  assert.equal(q.data.source.url, 'https://example.org/puf');
  assert.equal(rita.kb.tables.product.some((p) => p.name === 'пуф'), false, 'до подтверждения не выучено');
  const a = await answerTask(t.id, q.data.proposal.answer, env, { source: q.data.source });
  assert.equal(a.product, 'пуф');
  // Доделывает другой исполнитель (свежая Рита): ответ проигрывается из дерева — с источником.
  const other = createRita(loadSnapshot());
  assert.equal((await runTask(t.id, { ...env, rita: other })).status, 'done');
  assert.equal(other.kb.learnedProducts().find((p) => p.product.name === 'пуф')?.source?.url, 'https://example.org/puf');
  const g = await env.store.get(t.id);
  const note = g.nodes.find((n) => n.kind === 'note');
  assert.match(note.title, /^подтверждено найденное/);
  assert.equal(note.data.source.url, 'https://example.org/puf');
  assert.match(g.task.result.rcl, /box/);
});
