/**
 * Лаборатория «Рита изнутри» (web/rita-lab.html): как фраза превращается в команды ядра — слова и основы, найденные
 * понятия, опоры и признаки, счёт команд, раскладка чисел по параметрам с причинами, итог RCL и операции ядра;
 * точность на примерах базы; обучение примерами (выученное — на этом устройстве). Исследовательский инструмент:
 * видно, почему Рита решила именно так, и что дописать в базу знаний.
 */
import { loadRita } from './rita.mjs';
import { sameCommands } from './rita-rcl.mjs';

const $ = (s, r = document) => r.querySelector(s);
const h = (tag, attrs = {}, ...kids) => {
  const e = document.createElement(tag);
  for (const [k, v] of Object.entries(attrs)) { if (v === null || v === undefined || v === false) continue; if (k === 'text') e.textContent = v; else if (k.startsWith('on')) e.addEventListener(k.slice(2), v); else e.setAttribute(k, v === true ? '' : v); }
  e.append(...kids.flat().filter((x) => x !== null && x !== undefined && x !== false));
  return e;
};
const desktop = /^http:\/\/127\.0\.0\.1:/.test(location.origin);
const LEARNED = 'mir.rita.learned';

async function learnedOverlay() {
  try {
    if (desktop) { const r = await fetch('/__rita/rita/learned', { credentials: 'same-origin' }); if (r.ok) return r.json(); }
    return JSON.parse(localStorage.getItem(LEARNED) || '{}');
  } catch { return {}; }
}
async function saveLearned(r1) {
  const data = { learned: r1.kb.learned(), lexemes: r1.kb.learnedLexemes() };
  if (desktop) await fetch('/__rita/rita/learned', { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) }).catch(() => {});
  else try { localStorage.setItem(LEARNED, JSON.stringify(data)); } catch { /* без хранилища */ }
}

/** replaceChildren без пустых (null) — иначе они становятся текстом «null». */
const fill = (node, ...kids) => node.replaceChildren(...kids.flat().filter((x) => x !== null && x !== undefined && x !== false));
const kindClass = (concept) => `chip chip--${String(concept).split(':')[0]}`;
const table = (head, rows) => h('table', {}, h('thead', {}, h('tr', {}, ...head.map((x) => h('th', { text: x })))), h('tbody', {}, ...rows.map((r) => h('tr', {}, ...r.map((c) => h('td', {}, c instanceof Node ? c : String(c ?? '')))))));

function renderSort(r1) {
  const text = $('[data-lab-input]').value;
  const t0 = performance.now();
  const u = r1.understand(text, { trace: true });
  const ms = (performance.now() - t0).toFixed(1);
  fill($('[data-lab-result]'),
    h('pre', { text: u.rcl || '— (нет команд построения)' }),
    h('p', {}, h('span', { class: u.confident ? 'ok' : 'bad', text: u.confident ? 'Уверенно: Рита построит сама, без языковой модели.' : 'Не уверена — нужна рассуждающая модель:' }),
      ` ${u.reasons.join('; ')}`, h('span', { class: 'muted', text: ` · ${ms} мс` })),
    u.unknown.length ? h('p', { class: 'muted', text: `Непонятые слова (кандидаты в словарь): ${u.unknown.join(', ')}` }) : null,
    u.unusedValues.length ? h('p', { class: 'bad', text: `Числа без места: ${u.unusedValues.map((v) => v.text).join(', ')}` }) : null);
  $('[data-lab-clauses]').replaceChildren(...(u.trace ?? []).map((cl) => h('section', {},
    h('h2', { text: `Участок: «${cl.text}»` }),
    h('div', { class: 'grid2' },
      h('div', {}, h('h3', { text: '1. Слова и основы · числа' }),
        h('div', {}, ...cl.tokens.filter((t) => t.kind !== 's').map((t) => h('span', { class: 'chip', title: t.kind === 'w' ? `основа: ${t.stem}` : 'число', text: t.val !== undefined ? `[${t.form}]` : t.form }))),
        h('h3', { text: 'Значения' }), table(['вид', 'числа', 'текст'], cl.values.map((v) => [v.kind, JSON.stringify(v.nums), v.text]))),
      h('div', {}, h('h3', { text: '2. Словарь: слово → понятие (вес)' }),
        h('div', {}, ...cl.hits.map((x) => h('span', { class: kindClass(x.concept), title: `${x.mode}${x.prep ? `, предлог: ${x.prep}` : ''}`, text: `${x.form} → ${x.concept} ${x.w}` }))))),
    ...cl.groups.map((g) => h('div', {},
      h('h3', { text: `3. Опора «${g.words.join(' ')}» · участок: ${g.text}${g.dropped ? ' — отброшена (низкий счёт)' : ''}` }),
      h('div', { class: 'grid2' },
        h('div', {}, h('h3', { text: 'Признаки участка' }), table(['признак', 'значение'], g.features.map(([f, v]) => [f, v]))),
        h('div', {}, h('h3', { text: '4. Счёт команд (Σ признак × вес)' }),
          table(['команда', 'счёт', ''], g.scores.map((s) => [s.cmd, s.score, h('div', { class: 'bar', style: `width:${Math.max(2, Math.min(220, s.score * 8))}px` })])),
          h('h3', { text: '5. Полнота: счёт + полнота − недостающее' }),
          table(['команда', 'итог', 'не хватает', 'параметры'], g.evals.map((e) => [h('b', { class: e.cmd === g.chosen ? 'ok' : '', text: e.cmd }), e.total, e.missing.join(', '), JSON.stringify(e.args)])),
          h('p', {}, 'Выбрано: ', h('b', { text: g.chosen ?? '—' }), g.margin !== null ? ` (запас ${g.margin})` : ''))))))));
  // Причины раскладки параметров — у итоговых команд.
  const why = u.commands.map((c) => h('div', {}, h('h3', { text: `${c.cmd}: почему так` }), table(['параметр', 'значение', 'почему'], Object.entries(c.args).map(([k, v]) => [k, JSON.stringify(v), c.why?.[k] ?? '']))));
  $('[data-lab-clauses]').append(h('section', {}, h('h2', { text: '6. Раскладка значений по параметрам' }), ...why));
  const comp = r1.compile(u.commands, {});
  fill($('[data-lab-ops]'),
    comp.errors.length ? h('p', { class: 'bad', text: comp.errors.map((e) => `${e.cmd}: ${e.message}`).join('; ') }) : null,
    table(['id', 'операция', 'подпись', 'параметры'], comp.operations.map((o) => [o.id, o.operation, o.note ?? '', h('code', { text: JSON.stringify(o.parameters) })])));
}

function renderExamples(r1) {
  const ex = r1.kb.tables.example ?? [];
  let ok = 0;
  const fails = [];
  for (const e of ex) {
    const got = r1.sort(e.text).commands;
    const want = r1.parse(String(e.expect).split(' ; ').join('\n')).commands;
    const cmp = sameCommands(got, want, r1.kb);
    if (cmp.ok) ok++; else fails.push([e.id, e.text, r1.format(got).replace(/\n/g, ' ; '), e.expect, cmp.diff.join('; ')]);
  }
  $('[data-lab-score]').replaceChildren(h('b', { class: fails.length ? 'bad' : 'ok', text: `${ok} из ${ex.length}` }), ` (${Math.round((ok / Math.max(1, ex.length)) * 100)} %)`);
  $('[data-lab-fails]').replaceChildren(fails.length ? table(['пример', 'фраза', 'получено', 'ожидалось', 'разница'], fails) : h('p', { class: 'ok', text: 'Все примеры разобраны верно.' }));
}

async function renderTeach(r1) {
  const lines = $('[data-lab-teach]').value.split('\n').map((l) => l.trim()).filter(Boolean);
  const examples = lines.map((l, i) => { const [text, expect] = l.split('=>').map((x) => x?.trim()); return { id: `lab-${i}`, text, expect }; }).filter((e) => e.text && e.expect);
  if (!examples.length) { $('[data-lab-learned]').textContent = 'Нет примеров «фраза => команды».'; return; }
  const res = r1.learn(examples);
  await saveLearned(r1);
  $('[data-lab-learned]').replaceChildren(`Точность на этих примерах: ${res.before.ok}/${res.before.total} → `, h('b', { class: 'ok', text: `${res.after.ok}/${res.after.total}` }),
    `, проходов ${res.epochs}, новых слов: ${res.words.map((w) => w.form).join(', ') || 'нет'}`);
  $('[data-lab-updates]').replaceChildren(table(['пример', 'признак', 'цель', 'поправка', 'почему'], res.updates.slice(0, 200).map((u) => [u.example, u.feature, u.target, u.delta, u.why])));
}

function renderKb(r1) {
  const T = r1.kb.tables;
  $('[data-lab-stages]').replaceChildren(table(['№', 'стадия', 'что делает'], T.stage.map((s) => [s.seq, s.name, s.note_ru])));
  $('[data-lab-commands]').replaceChildren(table(['команда', 'что', 'параметры'], [...r1.kb.commands.values()].sort((a, b) => a.ord - b.ord)
    .map((c) => [c.name, `${c.title_ru} — ${c.help_ru}`, c.slots.map((s) => `${s.slot}${s.need ? '*' : ''}:${s.type}${s.dflt ? `=${s.dflt}` : ''}`).join(' ')])));
  $('[data-lab-params]').replaceChildren(table(['настройка', 'значение', 'смысл'], T.param.map((p) => [p.k, p.v, p.note_ru])));
}

async function main() {
  const overlay = await learnedOverlay();
  const r1 = await loadRita({ urls: desktop ? ['/Rita/snapshot/kb.json'] : ['/api/v1/rita/kb', '../Rita/snapshot/kb.json', '/Rita/snapshot/kb.json'], learned: overlay.learned ?? [] });
  for (const lx of overlay.lexemes ?? []) r1.kb.addLexeme(lx);
  const T = r1.kb.tables;
  $('[data-lab-version]').textContent = `база ${r1.version}: ${T.lexeme.length} слов, ${T.weight.length} весов, ${T.example.length} примеров; выучено на устройстве: ${r1.kb.learned().length} поправок, ${r1.kb.learnedLexemes().length} слов`;
  let timer = 0;
  $('[data-lab-input]').addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => renderSort(r1), 120); });
  $('[data-lab-run]').addEventListener('click', () => renderExamples(r1));
  $('[data-lab-learn]').addEventListener('click', () => void renderTeach(r1));
  document.querySelectorAll('[data-lab-tab]').forEach((b) => b.addEventListener('click', () => {
    document.querySelectorAll('[data-lab-tab]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
    document.querySelectorAll('[data-lab-panel]').forEach((p) => { p.hidden = p.dataset.labPanel !== b.dataset.labTab; });
    if (b.dataset.labTab === 'kb') renderKb(r1);
    if (b.dataset.labTab === 'examples') renderExamples(r1);
  }));
  renderSort(r1);
}

main().catch((err) => { $('[data-lab-version]').textContent = `База знаний Риты не загрузилась: ${err.message}`; });
