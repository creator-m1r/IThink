const finite = (v) => {
  if (typeof v !== 'number' || !Number.isFinite(v)) throw new TypeError('Требуется конечное число.');
  return v;
};

const math = {
  percent(input) {
    const result = 'n' in input || 'p' in input
      ? finite(input.n) * finite(input.p) / 100
      : finite(input.part) / finite(input.whole) * 100;
    return { result: finite(result) };
  },
  stats(input) {
    const values = Array.isArray(input) ? input : input.values;
    if (!Array.isArray(values) || !values.length) throw new TypeError('Требуется непустой список чисел.');
    const sorted = values.map(finite).sort((a, b) => a - b);
    const sum = finite(sorted.reduce((a, b) => a + b, 0));
    const count = sorted.length, mid = Math.floor(count / 2);
    return { sum, count, mean: finite(sum / count), median: count % 2 ? sorted[mid] : finite(sorted[mid - 1] / 2 + sorted[mid] / 2), range: finite(sorted[count - 1] - sorted[0]) };
  },
  probability({ favorable, total }) {
    finite(favorable); finite(total);
    if (!Number.isInteger(favorable) || !Number.isInteger(total) || total <= 0 || favorable < 0 || favorable > total) throw new TypeError('Недопустимое число исходов.');
    const fraction = favorable / total;
    return { fraction, percent: fraction * 100 };
  },
  truth(expr, vars) {
    const names = Object.keys(vars);
    const priority = { implies: 1, or: 2, xor: 3, and: 4 };
    if (names.length > 10 || names.some(name => !/^[a-zA-Z_][a-zA-Z0-9_]*$/.test(name) || ['and', 'or', 'xor', 'not', 'implies'].includes(name) || typeof vars[name] !== 'boolean')) throw new TypeError('Недопустимые переменные.');
    const tokens = expr.match(/[a-zA-Z_][a-zA-Z0-9_]*|[()]|[^\s]/g) ?? [];
    let pos = 0;
    function parse(min) {
      const token = tokens[pos++];
      let left;
      if (token === 'not') left = ['not', parse(5)];
      else if (token === '(') {
        left = parse(1);
        if (tokens[pos++] !== ')') throw new SyntaxError('Ожидалась закрывающая скобка.');
      } else if (Object.hasOwn(vars, token)) left = ['var', token];
      else throw new SyntaxError('Неизвестная переменная или ошибка выражения.');
      while (Object.hasOwn(priority, tokens[pos]) && priority[tokens[pos]] >= min) {
        const op = tokens[pos++];
        left = [op, left, parse(priority[op] + (op === 'implies' ? 0 : 1))];
      }
      return left;
    }
    const tree = parse(1);
    if (pos !== tokens.length) throw new SyntaxError('Лишние символы в выражении.');
    function evaluate(node, values) {
      if (node[0] === 'var') return values[node[1]];
      const a = evaluate(node[1], values);
      if (node[0] === 'not') return !a;
      const b = evaluate(node[2], values);
      return node[0] === 'and' ? a && b : node[0] === 'or' ? a || b : node[0] === 'xor' ? a !== b : !a || b;
    }
    const table = Array.from({ length: 2 ** names.length }, (_, i) => {
      const values = Object.fromEntries(names.map((name, j) => [name, Boolean(i & (1 << (names.length - j - 1)))]));
      return { vars: values, result: evaluate(tree, values) };
    });
    return { result: evaluate(tree, vars), table };
  },
};

export function createReason(snapshot) {
  const { entity: entities = [], link: links = [], fact: facts = [], answer_tpl: templates = [], lemma: lemmas = [], ending: endings = [] } = snapshot?.tables ?? {};
  const byId = new Map(entities.map(item => [item.id, item]));
  const get = id => { if (!byId.has(id)) throw new Error('Сущность не найдена: ' + id); return byId.get(id); };
  const name = value => byId.get(value)?.title_ru ?? value;
  function bornForm(item) {
    const gram = item.number === 'pl' || item.gender === 'pl' ? 'past_pl' : ['m', 'f', 'n'].includes(item.gender) ? `past_${item.gender}` : null;
    if (!gram) return null;
    const lemma = lemmas.find(l => l.lemma === 'родиться' && l.paradigm);
    if (lemma) {
      const inf = endings.find(e => e.paradigm === lemma.paradigm && e.gram === 'inf')?.ending;
      const stem = lemma.stem || (inf && lemma.lemma.endsWith(inf) ? lemma.lemma.slice(0, -inf.length) : '');
      const ending = endings.find(e => e.paradigm === lemma.paradigm && e.gram === gram)?.ending;
      if (stem && typeof ending === 'string') {
        const form = stem + ending;
        return /(?:ся|сь)$/.test(form) ? form : form + (gram === 'past_m' ? 'ся' : 'сь');
      }
    }
    return { past_m: 'родился', past_f: 'родилась', past_n: 'родилось', past_pl: 'родились' }[gram];
  }
  const render = (id, fallback, fields) => (templates.find(t => t.id === id)?.template ?? fallback).replace(/\{(\w+)\}/g, (whole, key) => fields[key] ?? whole);
  function deduce(entity, rel) {
    const seen = new Set([entity]), queue = [entity], reachable = [];
    for (let i = 0; i < queue.length; i++) {
      const targets = links.filter(l => l.from_id === queue[i] && l.rel === rel).map(l => l.to_id).sort();
      for (const target of targets) if (!seen.has(target)) { seen.add(target); queue.push(target); reachable.push(target); }
    }
    return { entity, rel, reachable };
  }
  function qa(question) {
    const type = Object.entries({ when: 'когда', where: 'где', capital: 'столиц', who: 'кто', what: 'что', why: 'почему' }).find(([, word]) => new RegExp('(?<![\\p{L}])' + word, 'iu').test(question))?.[0] ?? null;
    const candidates = entities.filter(item => {
      const words = item.title_ru?.match(/[\p{L}\p{N}]+/gu) ?? [];
      return words.length && words.every(word => new RegExp('(?<![\\p{L}\\p{N}])' + Array.from(word).slice(0, 4).join(''), 'iu').test(question));
    }).sort((a, b) => b.title_ru.length - a.title_ru.length);
    const item = candidates[0], unknown = { type, entity: item?.id ?? null, answer: 'Не знаю ответа на этот вопрос.' };
    if (!item || !type) return unknown;
    const predicates = { when: ['year', 'born'], where: ['located_in', 'part_of'], capital: ['capital'], who: ['discovered', 'author', 'creator'], what: ['definition', 'description'], why: ['cause', 'reason'] }[type];
    const fact = facts.find(f => f.subject === item.id && predicates.includes(f.predicate) && f.object);
    const link = !fact && links.find(l => l[type === 'who' ? 'to_id' : 'from_id'] === item.id && predicates.includes(l.rel) && byId.has(l[type === 'who' ? 'from_id' : 'to_id']));
    if (!fact && !link) return unknown;
    const object = name(fact ? fact.object : link[type === 'who' ? 'from_id' : 'to_id']);
    if (fact?.predicate === 'born' && bornForm(item)) return { type, entity: item.id, answer: `${item.title_ru} ${bornForm(item)}: ${object}.` };
    return { type, entity: item.id, answer: render(type === 'capital' ? 'definition' : type, '{title}: {object}.', { title: item.title_ru, predicate: fact?.predicate ?? link.rel, object, fact_line: object }) };
  }
  function explain(entity) {
    const item = get(entity), selectedFacts = facts.filter(f => f.subject === entity), selectedLinks = links.filter(l => l.from_id === entity && ['part_of', 'is_a', 'located_in'].includes(l.rel));
    const kinds = { organ: 'орган', country: 'страна', scientist: 'учёный', person: 'человек', system: 'система', organism: 'организм', kingdom: 'царство', class: 'класс', continent: 'материк', ocean: 'океан', river: 'река', mountain: 'гора' };
    const labels = { function: 'функция', capital: 'столица', field: 'область', country: 'страна', born: 'год рождения', died: 'год смерти', population: 'население', area: 'площадь' };
    const relations = { part_of: 'часть', is_a: 'относится к', located_in: 'находится в' };
    const details = [...selectedFacts.filter(f => f.object).flatMap(f => [`${labels[f.predicate] ?? f.predicate}: ${name(f.object)}`, ...(f.predicate === 'born' && bornForm(item) ? [`${bornForm(item)}: ${f.object}`] : [])]), ...selectedLinks.map(l => `${relations[l.rel]}: ${name(l.to_id)}`)].join('; ');
    return { entity, text: render('definition', '{title} — это {object} ({predicate}).', { title: item.title_ru ?? entity, object: kinds[item.kind] ?? 'понятие', predicate: details || 'нет дополнительных данных', fact_line: details }), facts: selectedFacts, links: selectedLinks };
  }
  function compare(a, b) {
    get(a); get(b);
    const collect = id => {
      const values = { kind: {}, link: {}, fact: {} };
      const add = (source, key, value) => (values[source][key] ??= []).push(value);
      if (get(id).kind) add('kind', 'kind', get(id).kind);
      for (const l of links) if (l.from_id === id) add('link', l.rel, l.to_id);
      for (const f of facts) if (f.subject === id) add('fact', f.predicate, f.object);
      return values;
    };
    const left = collect(a), right = collect(b), common = [], different = [];
    for (const source of ['kind', 'link', 'fact']) for (const predicate of [...new Set([...Object.keys(left[source]), ...Object.keys(right[source])])].sort()) {
      const x = [...new Set(left[source][predicate] ?? [])].sort(), y = [...new Set(right[source][predicate] ?? [])].sort();
      const shared = x.filter(v => y.includes(v)), onlyA = x.filter(v => !y.includes(v)), onlyB = y.filter(v => !x.includes(v));
      if (shared.length) common.push({ source, predicate, values: shared });
      if (onlyA.length || onlyB.length) different.push({ source, predicate, a: onlyA, b: onlyB });
    }
    const display = (items, diff) => items.map(item => diff ? `${item.predicate}: ${get(a).title_ru} — ${item.a.map(name).join(', ') || 'нет данных'}; ${get(b).title_ru} — ${item.b.map(name).join(', ') || 'нет данных'}` : `${item.predicate}: ${item.values.map(name).join(', ')}`).join('; ') || 'нет данных';
    return { a, b, common, different, text: render('compare', '{common}. {different}.', { common: display(common, false), different: display(different, true) }) };
  }
  function analogy(entity, limit = 5) {
    const item = get(entity);
    const features = (id, source) => new Set(source === 'link' ? links.filter(l => l.from_id === id && l.rel).map(l => l.rel) : facts.filter(f => f.subject === id && f.predicate).map(f => f.predicate));
    return entities.filter(other => other.kind === item.kind).map(other => {
      const common = [];
      for (const source of ['link', 'fact']) {
        const theirs = features(other.id, source);
        for (const predicate of [...features(entity, source)].filter(p => theirs.has(p)).sort()) common.push({ source, predicate });
      }
      return { id: other.id, title: other.title_ru ?? '', score: common.length, common };
    }).sort((a, b) => b.score - a.score || Number(b.id === entity) - Number(a.id === entity) || (a.id < b.id ? -1 : a.id > b.id ? 1 : 0)).slice(0, Math.max(0, limit));
  }
  return { deduce, qa, compare, analogy, explain, math };
}
