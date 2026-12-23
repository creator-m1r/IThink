const container = document.getElementById('admAlgorithmHistory');

const base = '/api/v1/rita';
const STATE_LABELS = {
  draft: 'черновик', prepared: 'подготовлена', approved: 'подтверждена', active: 'активна',
  published: 'опубликована', rejected: 'отклонена',
};
const ACTION_LABELS = { prepare: 'подготовка', approve: 'подтверждение', activate: 'активация', rollback: 'откат' };

const element = (tag, text, className) => {
  const node = document.createElement(tag);
  if (text !== undefined) node.textContent = text;
  if (className) node.className = className;
  return node;
};

const requestJson = async (url, options = {}) => {
  const response = await fetch(url, {
    credentials: 'same-origin',
    ...options,
    headers: {
      Accept: 'application/json', 'X-Requested-With': 'MIRApi',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
      ...(options.headers || {}),
    },
  });
  const body = await response.json().catch(() => null);
  if (!response.ok) throw new Error((body && (body.message || body.detail)) || `Ошибка ${response.status}`);
  return body;
};

const actionDetail = (detail) => {
  if (!detail || typeof detail !== 'object') return '';
  const from = detail.fromVersion ? ` с ${detail.fromVersion}` : '';
  const to = detail.toVersion ? ` на ${detail.toVersion}` : '';
  const generation = detail.generation !== undefined ? `, поколение ${detail.generation}` : '';
  return `${from}${to}${generation}`;
};

let notice = '';

const renderAlgorithm = (item, versions, history) => {
  const section = element('section', undefined, 'adm-algorithm-history');
  section.append(element('h4', `${item.id} — версии`));

  if (!versions.items.length) {
    section.append(element('p', 'Сохранённых версий пока нет.', 'adm-muted'));
  } else {
    const list = element('ol', undefined, 'adm-grants');
    for (const version of versions.items) {
      const marks = [version.active ? 'активна' : '', version.previous ? 'предыдущая' : ''].filter(Boolean).join(', ');
      list.append(element('li',
        `${version.version} · ${STATE_LABELS[version.state] || version.state}${marks ? ` · ${marks}` : ''} · автор: ${version.author}`
        + ` · ${version.createdAt} · SHA-256: ${version.hash} · обработчик: ${version.handlerVersion || '—'}`
        + ` · прогон: ${version.runId || '—'}`));
    }
    section.append(list);
  }

  const button = element('button', 'Откатить к предыдущей активной версии', 'button button--tertiary button--small');
  button.type = 'button';
  button.disabled = !versions.previousVersion;
  const status = element('p', versions.previousVersion
    ? `Предыдущая активная версия: ${versions.previousVersion}. Откат повторно проверит черновик, прогон и доверенный обработчик.`
    : 'Предыдущей активной версии нет — откатывать некуда.', 'adm-muted');

  button.addEventListener('click', async () => {
    const target = versions.items.find((version) => version.version === versions.previousVersion);
    if (!target) {
      status.textContent = 'Предыдущая версия не найдена в списке версий.';
      return;
    }
    button.disabled = true;
    status.textContent = `Откатываем к ${target.version}…`;
    try {
      const result = await requestJson(`${base}/algorithms/${encodeURIComponent(item.id)}/rollback`, {
        method: 'POST', body: JSON.stringify({ hash: target.hash }),
      });
      notice = `Откат выполнен: ${result.version}, поколение ${result.generation}, прежняя версия ${result.previousVersion}.`;
      await load();
    } catch (error) {
      status.textContent = `Откат не выполнен: ${error.message}`;
      button.disabled = false;
    }
  });

  section.append(button, status);

  section.append(element('h4', `Журнал действий (${history.total})`));
  if (!history.items.length) {
    section.append(element('p', 'Записей в журнале пока нет.', 'adm-muted'));
  } else {
    const journal = element('ol');
    for (const event of history.items) {
      journal.append(element('li',
        `${event.occurredAt} · ${ACTION_LABELS[event.action] || event.action} · ${event.version || '—'}`
        + ` · ${event.actor}${actionDetail(event.detail)}`));
    }
    section.append(journal);
  }
  return section;
};

const load = async () => {
  const catalog = await requestJson(`${base}/algorithms`);
  if (!catalog || !Array.isArray(catalog.items)) throw new Error('Каталог недоступен.');
  if (!catalog.items.length) {
    notice = '';
    container.textContent = 'Алгоритмы ещё не зарегистрированы.';
    return;
  }
  const sections = [];
  for (const item of catalog.items) {
    const query = encodeURIComponent(item.id);
    try {
      const [versions, history] = await Promise.all([
        requestJson(`${base}/algorithms/${query}/versions`),
        requestJson(`${base}/algorithms/${query}/history?limit=20`),
      ]);
      sections.push(renderAlgorithm(item, versions, history));
    } catch (error) {
      sections.push(element('p', `${item.id}: ${error.message}`, 'adm-muted'));
    }
  }
  const children = [];
  if (notice) children.push(element('p', notice, 'adm-muted'));
  children.push(...sections);
  container.replaceChildren(...children);
};

if (container) {
  load().catch(() => { container.textContent = 'Не удалось загрузить историю версий и журнал.'; });
}
