// Дуэль Алисы и Риты по математике (Rita/docs/32-MATH-COACH.md, режим duel; D-237p): обе стороны задают задачи, решают их по
// очереди и проверяют друг друга; верный ответ всегда считает не модель, а генератор или формула. Модуль чистый: Риту,
// Алису и журнал ему передают снаружи (math-coach.mjs подключает настоящих, тесты — заглушки).
//
// Раунд:
//   А. Рита задаёт — задача из генератора (верный ответ известен). Решают обе: Рита (ответ и словесный ход) и Алиса
//      (число). Затем Алиса проверяет ход Риты («верно / неверно»), и её вердикт сверяется с истиной: так видно, можно ли
//      доверять Алисе как проверяющей.
//   Б. Алиса задаёт — шаблон задачи с формулой (math-gen.fill, пример сверяется с формулой). Решает Рита; верный ответ — по формуле.
// Шаблон Алисы, на котором обе сошлись против её же формулы, считается ошибкой шаблона, а не Риты.
// Итог раунда — счёт обеих сторон, согласие ответов и точность проверки; всё, где Рита не решила, — в набор неудач тренера.
import { calc, fill, rng } from './math-gen.mjs';
import { judge } from './math-coach-core.mjs';

/**
 * @param {object} o
 * @param {Array<{id: string}>} o.kinds                      виды задач для хода Риты
 * @param {(kindId: string, seed: number) => {q: string, a: number}} o.makeTask
 * @param {(q: string, expect: number, sid: string) => Promise<{reply: string, verdict: string, got: number|null}>} o.rita
 * @param {{solve: (q: string) => Promise<number|null>, review: (q: string, reply: string) => Promise<'ok'|'wrong'|null>, propose: (topic: string) => Promise<object|null>}} o.alice
 * @param {number} o.cycle  @param {number} o.n  задач в части А   @param {number} o.per  вариантов шаблона Алисы
 * @param {string[]} o.topics темы для шаблонов Алисы
 */
export async function duelRound({ kinds, makeTask, rita, alice, cycle, n = 6, per = 3, topics = [], seedOf }) {
  const stat = { rita: { set: 0, ok: 0 }, alice: { set: 0, ok: 0 }, agree: 0, agreeOf: 0, review: { all: 0, right: 0 }, templates: 0, rejected: 0, suspect: [], fails: [] };
  // А. Рита задаёт.
  for (let i = 0; i < n && kinds.length; i++) {
    const kind = kinds[(cycle * 7 + i) % kinds.length];
    const t = makeTask(kind.id, seedOf(kind.id, cycle, i));
    const r = await rita(t.q, t.a, `duel-${cycle}-a${i}`);
    stat.rita.set++; if (r.verdict === 'ok') stat.rita.ok++;
    const al = await alice.solve(t.q);
    stat.alice.set++; if (al !== null && Math.abs(al - t.a) < 1e-9) stat.alice.ok++;
    if (r.got !== null && al !== null) { stat.agreeOf++; if (Math.abs(r.got - al) < 1e-9) stat.agree++; }
    const rv = await alice.review(t.q, r.reply);
    if (rv !== null) { stat.review.all++; if ((rv === 'ok') === (r.verdict === 'ok')) stat.review.right++; }
    if (r.verdict !== 'ok') stat.fails.push({ kind: kind.id, q: t.q, expect: t.a, verdict: r.verdict, reply: r.reply, got: r.got, by: 'rita-set', alice: al });
  }
  // Б. Алиса задаёт.
  for (const [ti, topic] of topics.entries()) {
    const resp = await alice.propose(topic);
    for (const [k, tpl] of (resp?.tasks ?? []).entries()) {
      const ex = tpl?.example ?? {};
      const exp = calc(String(tpl?.formula ?? ''), ex);
      // Алиса сверена с собой: пример не сходится с её же формулой — шаблон отброшен.
      if (exp === null || !Number.isFinite(ex.answer) || Math.abs(exp - ex.answer) > 1e-9) { stat.rejected++; continue; }
      stat.templates++;
      const r = rng(cycle * 997 + ti * 131 + k * 31 + String(tpl.text).length);
      let made = 0;
      for (let tries = 0; made < per && tries < per * 5; tries++) {
        const v = fill(tpl, r);
        if (!v) continue;
        made++;
        const res = await rita(v.q, v.a, `duel-${cycle}-b${ti}-${k}-${made}`);
        if (res.verdict !== 'ok' && res.got !== null) {
          // Рита и Алиса, решая сами, сошлись на другом числе, чем формула шаблона: подозрение на шаблон, а не на Риту
          // («разделила на 6 группы» с формулой a * b). Такой вариант в счёт Риты не идёт, но виден отдельно.
          const al = await alice.solve(v.q);
          if (al !== null && Math.abs(al - res.got) < 1e-9) { stat.suspect.push({ q: v.q, formula: tpl.formula, formulaAnswer: v.a, both: al }); continue; }
        }
        stat.rita.set++; if (res.verdict === 'ok') stat.rita.ok++;
        else stat.fails.push({ kind: `alice:${topic}`, q: v.q, expect: v.a, verdict: res.verdict, reply: res.reply, got: res.got, by: 'alice-set', formula: tpl.formula });
      }
    }
  }
  return stat;
}

/** Строка итога раунда для ленты и отчёта. */
export function duelLine(stat) {
  const p = (a, b) => (b ? `${a}/${b} (${Math.round((100 * a) / b)}%)` : '—');
  return `Рита ${p(stat.rita.ok, stat.rita.set)}; Алиса ${p(stat.alice.ok, stat.alice.set)}; ответы совпали ${p(stat.agree, stat.agreeOf)}; Алиса-проверяющая права ${p(stat.review.right, stat.review.all)}; шаблонов Алисы ${stat.templates}, отброшено ${stat.rejected}, под подозрением (обе сошлись против формулы) ${stat.suspect.length}`;
}

export { judge };
