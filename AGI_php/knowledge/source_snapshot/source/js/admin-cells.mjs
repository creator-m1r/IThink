/**
 * Ячейки памяти Риты — раздел панели администратора (Rita/docs/15-TRACE.md, раздел 6): режим редактирования.
 *
 * Нашли ошибку в ответе — взяли из следа адрес ячейки (rita_relation:obj:table|has_part|obj:leg) — увидели строку,
 * ответы, которые её читали, и где она в SQL-ветке — исправили поле с причиной — сразу посмотрели, как изменились те
 * ответы (повтор на исправленной памяти, без записи в память) — при нужде отменили правку из журнала.
 *
 * Все решения — на сервере (Rita/brain/core/RitaCell.php, маршруты /api/v1/rita/cell*): права, отказы на личных
 * таблицах и полях ключа, журнал. Экран только показывает и отправляет. Без права «Просмотр» раздел скрыт.
 *
 *   mountCells({ doc, fetchImpl })  — подключить раздел; → { show, loadLog, edit, undo } (для проверок)
 */
export const API = {
  cell: '/api/v1/rita/cell',
  log: '/api/v1/rita/cell/log',
  edit: '/api/v1/rita/cell/edit',
  undo: '/api/v1/rita/cell/undo',
};

/** Текст поля формы → значение: целое — числом, null — пусто, остальное — строкой (так же, как rita-cell.php). */
export function parseValue(text) {
  const t = String(text ?? '').trim();
  if (t === 'null') return null;
  if (/^-?[0-9]{1,15}$/.test(t)) return Number(t);
  return String(text ?? '');
}

export function valueText(v) {
  if (v === null || v === undefined) return 'пусто';
  return typeof v === 'string' ? `«${v}»` : String(v);
}

/** «qty: 4 → 3» по каждому полю правки. */
export function changeText(change) {
  return (change?.fields ?? []).map((f) => `${f.field}: ${valueText(f.before)} → ${valueText(f.after)}`).join('; ');
}

export function replaySummary(items) {
  const list = items ?? [];
  if (list.length === 0) return 'Ответов, которые читали эту ячейку, нет — повторять нечего.';
  const changed = list.filter((x) => !x.same).length;
  return changed === 0 ? `Повторено ответов: ${list.length}, ни один не изменился.` : `Повторено ответов: ${list.length}, изменилось: ${changed}.`;
}

export function mountCells({ doc = globalThis.document, fetchImpl = globalThis.fetch } = {}) {
  const $ = (id) => doc.getElementById(id);
  const panel = $('admCells');
  if (!panel) return null;
  const nav = doc.querySelector('[data-adm-view="cells"]');
  const findForm = $('admCellsFind');
  const address = $('admCellsAddress');
  const msg = $('admCellsMsg');
  const card = $('admCellsCard');
  const editForm = $('admCellsEdit');
  const field = $('admCellsField');
  const value = $('admCellsValue');
  const reason = $('admCellsReason');
  const replay = $('admCellsReplay');
  const result = $('admCellsResult');
  const log = $('admCellsLog');
  let current = null;

  const node = (tag, text, className) => {
    const n = doc.createElement(tag);
    if (text !== undefined) n.textContent = text;
    if (className) n.className = className;
    return n;
  };
  const say = (text) => { if (msg) msg.textContent = text; };
  const visible = (on) => { panel.hidden = !on; if (nav) nav.hidden = !on; };

  async function request(path, { method = 'GET', body } = {}) {
    const response = await fetchImpl(path, {
      method,
      credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-Requested-With': 'MIRApi', ...(body ? { 'Content-Type': 'application/json' } : {}) },
      ...(body ? { body: JSON.stringify(body) } : {}),
    });
    const data = await response.json().catch(() => null);
    if (!response.ok) {
      const error = new Error(data?.detail || data?.message || `Сервер ответил ${response.status}.`);
      error.status = response.status;
      throw error;
    }
    return data;
  }

  function renderCard(c) {
    card.replaceChildren();
    card.append(node('h3', `${c.table} · ${Object.values(c.key).join(' · ')}`));
    const table = node('table', undefined, 'adm-table');
    for (const [k, v] of Object.entries(c.row)) {
      const tr = node('tr');
      tr.append(node('th', k), node('td', valueText(v)));
      table.append(tr);
    }
    card.append(table);
    card.append(node('h4', 'Кто читал эту ячейку'));
    const readers = node('ul');
    if ((c.readers ?? []).length === 0) readers.append(node('li', 'Сохранённых ответов, читавших ячейку, нет.', 'adm-muted'));
    for (const r of c.readers ?? []) readers.append(node('li', `${r.session} · реплика ${r.turn}: «${r.input ?? ''}» → ${r.reply ?? ''}`));
    card.append(readers);
    card.append(node('h4', 'Где записана в SQL-ветке'));
    const sources = node('ul');
    if ((c.sources ?? []).length === 0) sources.append(node('li', 'В файлах SQL-ветки строки нет — она выучена или добавлена правкой.', 'adm-muted'));
    for (const s of c.sources ?? []) sources.append(node('li', s));
    card.append(sources);
    card.append(node('p', 'Правка живая: чтобы она пережила развёртывание SQL-ветки, её переносят в файл выше.', 'adm-muted'));
  }

  function renderOutcome(title, r) {
    result.replaceChildren();
    result.append(node('h4', title));
    if (r.before && r.after) {
      result.append(node('p', Object.keys(r.after).map((f) => `${f}: ${valueText(r.before[f])} → ${valueText(r.after[f])}`).join('; ')));
    } else if (r.after) {
      result.append(node('p', Object.entries(r.after).map(([f, v]) => `${f}: ${valueText(v)}`).join('; ')));
    }
    if (r.replay) {
      result.append(node('p', replaySummary(r.replay)));
      const list = node('ul');
      for (const x of r.replay) {
        const li = node('li', undefined, x.same ? 'adm-muted' : '');
        li.append(node('div', `«${x.input}»`), node('div', `было: ${x.before}`), node('div', `стало: ${x.after}`));
        list.append(li);
      }
      result.append(list);
    }
  }

  async function show(addr) {
    say('Ищем ячейку…');
    try {
      const c = await request(`${API.cell}?address=${encodeURIComponent(addr)}`);
      current = c;
      renderCard(c);
      field.replaceChildren();
      for (const f of c.fields) { const o = node('option', f); o.value = f; field.append(o); }
      field.value = c.fields[0] ?? '';
      value.value = c.fields[0] !== undefined && c.row[c.fields[0]] !== null && c.row[c.fields[0]] !== undefined ? String(c.row[c.fields[0]]) : '';
      editForm.hidden = false;
      say(`Ячейка ${c.address} найдена.`);
      return c;
    } catch (error) {
      current = null;
      card.replaceChildren();
      editForm.hidden = true;
      say(error.message);
      return null;
    }
  }

  async function loadLog() {
    try {
      const data = await request(API.log);
      visible(true);
      log.replaceChildren();
      if (data.changes.length === 0) log.append(node('li', 'Правок пока не было.', 'adm-muted'));
      for (const ch of data.changes) {
        const li = node('li');
        li.append(node('div', `${ch.at} · ${ch.author} · ${ch.address}`), node('div', changeText(ch)), node('div', ch.undo_of ? `отмена ${ch.undo_of}` : `причина: ${ch.reason}`, 'adm-muted'));
        if (!ch.undone && !ch.undo_of) {
          const b = node('button', 'Отменить', 'button button--tertiary button--small');
          b.type = 'button';
          b.dataset.rev = ch.rev;
          b.addEventListener('click', () => undo(ch.rev));
          li.append(b);
        } else if (ch.undone) li.append(node('div', 'отменена', 'adm-muted'));
        log.append(li);
      }
      return data;
    } catch (error) {
      if (error.status === 401 || error.status === 403) { visible(false); return null; }
      visible(true);
      say(error.message);
      return null;
    }
  }

  async function edit() {
    if (!current) { say('Сначала найдите ячейку.'); return null; }
    say('Правим и повторяем ответы…');
    try {
      const r = await request(API.edit, { method: 'POST', body: {
        address: current.address, set: { [field.value]: parseValue(value.value) }, reason: reason.value, replay: replay.checked === true } });
      renderOutcome(`Правка ${r.rev}`, r);
      say('Ячейка исправлена.');
      await show(current.address);
      await loadLog();
      return r;
    } catch (error) {
      say(error.message);
      return null;
    }
  }

  async function undo(rev) {
    say('Отменяем правку…');
    try {
      const r = await request(API.undo, { method: 'POST', body: { rev, replay: true } });
      renderOutcome(`Отмена ${r.undone}`, r);
      say('Правка отменена.');
      if (current && current.address === r.address) await show(current.address);
      await loadLog();
      return r;
    } catch (error) {
      say(error.message);
      return null;
    }
  }

  findForm?.addEventListener('submit', (e) => { e.preventDefault(); show(address.value.trim()); });
  editForm?.addEventListener('submit', (e) => { e.preventDefault(); edit(); });
  field?.addEventListener('change', () => {
    const v = current?.row?.[field.value];
    value.value = v === null || v === undefined ? '' : String(v);
  });
  loadLog();
  return { show, loadLog, edit, undo };
}

if (typeof document !== 'undefined' && typeof document.getElementById === 'function') {
  const start = () => { if (document.getElementById('admCells')) mountCells(); };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
  else start();
}
