/**
 * Оценка работы Риты под её ответом в чате — опыт для Риты и для разбора человеком и агентом:
 *   «Верно» / «Не то» — оценка эпизода (score +1 / −1);
 *   «Комментарий»      — текстом или голосом (панель голоса Риты): что не так, как надо;
 *   «Исправить»        — верные команды RCL (их видно и можно поправить): станут примером для дообучения Риты;
 *   «Снимок»           — снимок сцены к эпизоду;
 *   «Ссылка»           — материал (статья, чертёж, видео) — хранится до разбора.
 * Всё уходит в базу опыта (в приложении — оболочка: /__rita/rate, /__rita/note; на сайте — сервер или localStorage).
 *
 * feedbackBar({ el, episodeAt, request, rcl, send(route, body), snapshot(), voice: { open({ onSend, title }) }, toast,
 *   question: { ask, options, onAnswer(option) → текст итога } — вопрос Риты под ответом (самообучение) })
 *   → элемент панели (DOM).
 */
export function feedbackBar({ el, episodeAt = null, request = '', rcl = '', send, snapshot = null, voice = null, toast = () => {}, question = null }) {
  const bar = el('div', { class: 'cad-rita-feedback', role: 'group', 'aria-label': 'Оценка работы Риты' });
  const status = el('span', { class: 'cad-rita-feedback__status', role: 'status' });
  const done = (text) => { status.textContent = text; };
  // Вопрос Риты (самообучение): «Запомнить, как устроен …?» — кнопки ответа; ответ обрабатывает question.onAnswer.
  if (question?.ask) {
    const q = el('div', { class: 'cad-rita-feedback__question' }, el('span', { text: question.ask }));
    for (const opt of question.options ?? []) {
      q.append(el('button', { type: 'button', class: 'button button--secondary button--small', text: opt, onclick: async () => {
        q.querySelectorAll('button').forEach((b) => { b.disabled = true; });
        try { done(await question.onAnswer(opt) ?? ''); } catch (err) { done(`Не получилось: ${err?.message ?? err}`); }
      } }));
    }
    bar.append(q);
  }
  const rate = async (score, extra = {}) => {
    const ok = await send('rate', { episodeAt, request, score, ...extra });
    done(ok ? (score > 0 ? 'Спасибо — записала как верное.' : 'Записала. Разберём и научимся.') : 'Не записалось — попробуйте ещё раз.');
  };
  const note = async (kind, body) => { const ok = await send('note', { kind, episodeAt, ...body }); done(ok ? 'Сохранила в опыт Риты.' : 'Не сохранилось.'); };
  const form = el('div', { class: 'cad-rita-feedback__form', hidden: true });
  const open = (children) => { form.replaceChildren(...children); form.hidden = false; };
  const btn = (text, title, onclick) => el('button', { type: 'button', class: 'button button--tertiary button--small', text, title, onclick });

  bar.append(
    btn('Верно', 'Рита поняла и построила верно', () => rate(1)),
    btn('Не то', 'Рита поняла неверно — скажите, что не так', () => {
      const comment = el('textarea', { rows: '2', placeholder: 'Что не так и как надо…', 'aria-label': 'Комментарий' });
      const fix = el('textarea', { rows: '3', 'aria-label': 'Верные команды RCL', value: rcl });
      fix.value = rcl;
      open([el('label', { text: 'Что не так' }), comment,
        el('label', { text: 'Верные команды Риты (если знаете — поправьте; станут примером для обучения)' }), fix,
        el('div', { class: 'cad-rita-feedback__row' },
          btn('Отправить', 'Записать оценку и исправление', async () => { await rate(-1, { comment: comment.value.trim() || null, correction: fix.value.trim() && fix.value.trim() !== rcl ? fix.value.trim() : null }); form.hidden = true; }),
          voice ? btn('Голосом', 'Надиктовать комментарий', () => voice.open({ title: 'Комментарий к работе Риты', onSend: (t) => { comment.value = `${comment.value} ${t}`.trim(); } })) : null)]);
    }),
    voice ? btn('Комментарий', 'Надиктовать комментарий к тому, что происходит', () => voice.open({ title: 'Комментарий к работе Риты', onSend: (t) => note('voice', { text: t }) })) : null,
    snapshot ? btn('Снимок', 'Сохранить снимок сцены к этому эпизоду', async () => {
      const image = await snapshot();
      if (!image) { toast('Снимок не сделан: сцена ещё не отрисована.', true); return; }
      await note('screenshot', { image, text: request });
    }) : null,
    btn('Ссылка', 'Приложить материал (статья, чертёж, видео)', () => {
      const url = el('input', { type: 'url', placeholder: 'https://…', 'aria-label': 'Ссылка' });
      const text = el('input', { type: 'text', placeholder: 'К чему это (необязательно)', 'aria-label': 'Описание' });
      open([url, text, el('div', { class: 'cad-rita-feedback__row' }, btn('Сохранить', 'Сохранить ссылку в опыт Риты', async () => {
        if (!/^https?:\/\//.test(url.value.trim())) { toast('Нужна ссылка http(s)://', true); return; }
        await note('link', { url: url.value.trim(), text: text.value.trim() || null }); form.hidden = true;
      }))]);
    }),
    status, form);
  return bar;
}

/** Отправка оценок и заметок: в приложении — оболочке, на сайте — серверу (а без него — в localStorage). */
export function feedbackTransport({ platform, fetchImpl = globalThis.fetch?.bind(globalThis), storage = globalThis.localStorage } = {}) {
  return async (route, body) => {
    const post = (url) => fetchImpl(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' }, body: JSON.stringify(body) });
    try {
      if (platform === 'desktop') return (await post(`/__rita/${route}`)).ok;
      const r = await post(`/api/v1/rita/${route === 'rate' ? 'rating' : 'note'}`).catch(() => null);
      if (r?.ok) return true;
    } catch { /* сеть — в localStorage */ }
    try {
      const list = JSON.parse(storage?.getItem('mir.rita.feedback') || '[]');
      list.push({ route, at: new Date().toISOString(), ...body, image: body.image ? '(снимок не хранится в браузере)' : undefined });
      storage?.setItem('mir.rita.feedback', JSON.stringify(list.slice(-200)));
      return true;
    } catch { return false; }
  };
}
