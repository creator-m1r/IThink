/**
 * Рита — дообучение весов по примерам (перцептрон). Пример — фраза и верные команды RCL: из базы (rita_example),
 * из журнала опыта (человек поправил или подтвердил разбор), от агента. Учатся только поправки весов
 * (rita_weight_learn): ручные веса и словарь не меняются, каждое изменение записывается с примером и причиной.
 *
 *   выбрана не та команда       → признакам участка (cmd:, part:, val:, cue:, w:<основа> — и новым словам модели)
 *                                  + к верной команде, − к выбранной;
 *   лишняя команда              → − к выбранной;
 *   число ушло не в тот параметр → словам рядом с числом (prev:, next:) + к верному параметру, − к выбранному;
 *   новая деталь не узнана       → слово из фразы с той же основой, что имя в верной команде («лист»), — в словарь
 *                                  (part:<имя>) и вес «деталь → команда».
 *
 * learnExamples(kb, examples, { epochs, rate }) → { before, after, epochs, updates: [{ example, feature, target, delta, why }] }
 */
import { sortText } from './rita-sort.mjs';
import { parseRcl, sameCommands, formatValue } from './rita-rcl.mjs';
import { tokenize, splitClauses, stem } from './rita-text.mjs';

function score(kb, examples) {
  let ok = 0;
  for (const ex of examples) {
    const want = parseRcl(String(ex.expect).split(' ; ').join('\n'), kb).commands;
    if (sameCommands(sortText(ex.text, kb).commands, want, kb).ok) ok++;
  }
  return { ok, total: examples.length };
}

export function learnExamples(kb, examples, { epochs = kb.param('learn_epochs', 8), rate = kb.param('learn_rate', 0.5) } = {}) {
  const updates = [], words = [];
  const step = (example, feature, target, delta, why) => { kb.learn(feature, target, delta); updates.push({ example, feature, target, delta: Math.round(delta * 1e4) / 1e4, why }); };
  const before = score(kb, examples);
  // Новые названия деталей: имя верной команды, которого нет в словаре, но есть во фразе (той же основой).
  for (const ex of examples) {
    const want = parseRcl(String(ex.expect).split(' ; ').join('\n'), kb).commands;
    const toks = splitClauses(ex.text).flatMap((c) => tokenize(c.text, kb)).filter((t) => t.kind === 'w');
    for (const c of want) {
      const name = c.args?.name;
      if (!name || kb.commands.get(c.cmd)?.kind !== 'create' || /[\s_]/.test(name)) continue;
      const t = toks.find((x) => x.stem === stem(name));
      if (!t || kb.lookup(t).some((e) => e.kind === 'part' || e.kind === 'cmd')) continue;
      const lx = { form: name, concept: `part:${name}`, w: 1, mode: 'stem', lang: /[а-я]/.test(name) ? 'ru' : 'en' };
      kb.addLexeme(lx); words.push({ ...lx, example: ex.id });
      step(ex.id, `part:${name}`, `cmd:${c.cmd}`, 2.5, `новая деталь «${name}» — ${c.cmd}`);
    }
  }
  let used = 0;
  for (let e = 0; e < epochs; e++) {
    used = e + 1;
    let errors = 0;
    for (const ex of examples) {
      const want = parseRcl(String(ex.expect).split(' ; ').join('\n'), kb).commands.filter((c) => c.cmd !== 'none');
      const got = sortText(ex.text, kb).commands;
      if (sameCommands(got, want, kb).ok) continue;
      errors++;
      got.forEach((g, i) => {
        const w = want[i];
        if (!w) { for (const [f, v] of g.feats) step(ex.id, f, `cmd:${g.cmd}`, -rate * v, `лишняя команда ${g.cmd}`); return; }
        if (w.cmd !== g.cmd) {
          for (const [f, v] of g.feats) { step(ex.id, f, `cmd:${w.cmd}`, rate * v, `${g.cmd} вместо ${w.cmd}`); step(ex.id, f, `cmd:${g.cmd}`, -rate * v, `${g.cmd} вместо ${w.cmd}`); }
          return;
        }
        // Та же команда — числа по параметрам: где у выбранного параметра другое значение, учим слова рядом с числом.
        const C = kb.commands.get(g.cmd);
        for (const [f, target] of g.slotFeats ?? []) {
          const slot = target.split('.')[1];
          const s = C.slot.get(slot);
          const gv = formatValue(s.type, g.args[slot]);
          if (w.args[slot] !== undefined && formatValue(s.type, w.args[slot]) === gv) continue;
          const right = C.slots.find((x) => w.args[x.slot] !== undefined && formatValue(x.type, w.args[x.slot]) === gv);
          step(ex.id, f, target, -rate, `число ${gv} не в ${slot}`);
          if (right) step(ex.id, f, `slot:${g.cmd}.${right.slot}`, rate, `число ${gv} — это ${right.slot}`);
        }
      });
    }
    if (!errors) break;
  }
  return { before, after: score(kb, examples), epochs: used, updates, words };
}
