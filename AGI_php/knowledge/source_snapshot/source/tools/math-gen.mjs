// Генератор вариантов задач по математике (D-222a): один вид задачи — много вариантов с другими числами, именами и
// предметами; верный ответ считает генератор, а не модель. Им проверяется, что Рита решает сама, а не помнит эталон:
// тест Rita/tests/rita-math.test.mjs, курс Алисы Rita/tools/alice-math.mjs (шаблоны Алисы — тем же подстановщиком).
//
//   import { KINDS, variants, numWords, fill, answerOf } from './math-gen.mjs';

/** Детерминированный генератор случайных чисел (повторяемые прогоны): mulberry32. */
export function rng(seed) {
  let a = seed >>> 0;
  return () => { a = (a + 0x6D2B79F5) >>> 0; let t = a; t = Math.imul(t ^ (t >>> 15), t | 1); t ^= t + Math.imul(t ^ (t >>> 7), t | 61); return ((t ^ (t >>> 14)) >>> 0) / 4294967296; };
}
const int = (r, lo, hi) => lo + Math.floor(r() * (hi - lo + 1));
const pick = (r, xs) => xs[Math.floor(r() * xs.length)];

const ONES = ['ноль', 'один', 'два', 'три', 'четыре', 'пять', 'шесть', 'семь', 'восемь', 'девять', 'десять', 'одиннадцать', 'двенадцать', 'тринадцать',
  'четырнадцать', 'пятнадцать', 'шестнадцать', 'семнадцать', 'восемнадцать', 'девятнадцать'];
const TENS = ['', '', 'двадцать', 'тридцать', 'сорок', 'пятьдесят', 'шестьдесят', 'семьдесят', 'восемьдесят', 'девяносто'];
const HUNDREDS = ['', 'сто', 'двести', 'триста', 'четыреста', 'пятьсот', 'шестьсот', 'семьсот', 'восемьсот', 'девятьсот'];

/** Число словами в именительном (до миллиона): 253 → «двести пятьдесят три»; fem — «одна», «две». */
export function numWords(n, fem = false) {
  if (n === 0) return 'ноль';
  const part = (x, f) => {
    const out = [];
    if (x >= 100) { out.push(HUNDREDS[Math.floor(x / 100)]); x %= 100; }
    if (x >= 20) { out.push(TENS[Math.floor(x / 10)]); x %= 10; }
    if (x > 0) out.push(f && x === 1 ? 'одна' : f && x === 2 ? 'две' : ONES[x]);
    return out;
  };
  const th = Math.floor(n / 1000), rest = n % 1000, out = [];
  if (th) { const k = th % 100, d = th % 10; out.push(...part(th, true), (k >= 11 && k <= 14) ? 'тысяч' : d === 1 ? 'тысяча' : (d >= 2 && d <= 4) ? 'тысячи' : 'тысяч'); }
  out.push(...part(rest, fem));
  return out.join(' ');
}

/** Форма существительного после числа: forms = [1, 2–4, 5+] — «яблоко», «яблока», «яблок». */
export const agree = (n, forms) => { const k = n % 100, d = n % 10; return (k >= 11 && k <= 14) ? forms[2] : d === 1 ? forms[0] : (d >= 2 && d <= 4) ? forms[1] : forms[2]; };

// Предметы: формы после числа и родительный множественного (в вопросе «сколько …»).
const THINGS = [
  { forms: ['яблоко', 'яблока', 'яблок'], gen: 'яблок' }, { forms: ['груша', 'груши', 'груш'], gen: 'груш' },
  { forms: ['конфета', 'конфеты', 'конфет'], gen: 'конфет' }, { forms: ['карандаш', 'карандаша', 'карандашей'], gen: 'карандашей' },
  { forms: ['марка', 'марки', 'марок'], gen: 'марок' }, { forms: ['орех', 'ореха', 'орехов'], gen: 'орехов' },
  { forms: ['книга', 'книги', 'книг'], gen: 'книг' }, { forms: ['мяч', 'мяча', 'мячей'], gen: 'мячей' }];
const PEOPLE = [
  { nom: 'Маша', gen: 'Маши', dat: 'Маше', f: true }, { nom: 'Оля', gen: 'Оли', dat: 'Оле', f: true }, { nom: 'Аня', gen: 'Ани', dat: 'Ане', f: true },
  { nom: 'Петя', gen: 'Пети', dat: 'Пете', f: false }, { nom: 'Коля', gen: 'Коли', dat: 'Коле', f: false }, { nom: 'Ваня', gen: 'Вани', dat: 'Ване', f: false }];
const V = (p, m, f) => p.f ? f : m;
const ANIMALS = [{ gen: ['кошки', 'кошек', 'кошек'], legs: 4 }, { gen: ['собаки', 'собак', 'собак'], legs: 4 }];

/**
 * Виды задач: id, тема курса, построитель варианта (r) → {q, a} — вопрос и верный ответ (число).
 * Числа — в «школьных» пределах, деление — нацело, ответ — неотрицательный.
 */
export const KINDS = [
  { id: 'add_words', topic: 'сложение', make: (r) => { const a = int(r, 2, 300), b = int(r, 2, 300); return { q: `Сколько будет ${numWords(a)} плюс ${numWords(b)}?`, a: a + b }; } },
  { id: 'sub_words', topic: 'вычитание', make: (r) => { const a = int(r, 10, 500), b = int(r, 1, a); return { q: `Сколько будет ${numWords(a)} минус ${numWords(b)}?`, a: a - b }; } },
  { id: 'mul_words', topic: 'умножение', make: (r) => { const a = int(r, 2, 12), b = int(r, 2, 12); return { q: `Сколько будет ${numWords(a)} умножить на ${numWords(b)}?`, a: a * b }; } },
  { id: 'div_words', topic: 'деление', make: (r) => { const b = int(r, 2, 12), c = int(r, 2, 12); return { q: `Сколько будет ${numWords(b * c)} разделить на ${numWords(b)}?`, a: c }; } },
  { id: 'from_sub', topic: 'вычитание', make: (r) => { const a = int(r, 10, 99), b = int(r, 1, a); return { q: `Из ${a} вычесть ${b}. Сколько получится?`, a: a - b }; } },
  { id: 'to_add', topic: 'сложение', make: (r) => { const a = int(r, 1, 99), b = int(r, 1, 99); return { q: `К ${a} прибавить ${b} — сколько будет?`, a: a + b }; } },
  { id: 'sum_of', topic: 'сложение', make: (r) => { const a = int(r, 1, 99), b = int(r, 1, 99); return { q: `Чему равна сумма ${a} и ${b}?`, a: a + b }; } },
  { id: 'prod_of', topic: 'умножение', make: (r) => { const a = int(r, 2, 15), b = int(r, 2, 15); return { q: `Найди произведение ${a} и ${b}.`, a: a * b }; } },
  { id: 'square', topic: 'степень и корень', make: (r) => { const a = int(r, 2, 25); return { q: `Сколько будет ${a} в квадрате?`, a: a * a }; } },
  { id: 'root', topic: 'степень и корень', make: (r) => { const a = int(r, 2, 30); return { q: `Чему равен корень из ${a * a}?`, a }; } },
  { id: 'percent', topic: 'проценты', make: (r) => { const p = pick(r, [10, 20, 25, 50, 75]), b = int(r, 1, 20) * 20; return { q: `Найди ${p} процентов от ${b}.`, a: (p * b) / 100 }; } },
  { id: 'eq1', topic: 'уравнения', make: (r) => { const x = int(r, -9, 20), a = int(r, 2, 9), b = int(r, 1, 30); return { q: `Реши уравнение ${a}x + ${b} = ${a * x + b}`, a: x }; } },
  { id: 'eq2', topic: 'уравнения', make: (r) => { const x = int(r, 1, 15), a = int(r, 3, 9), c = int(r, 1, a - 1), b = int(r, 1, 20), d = (a - c) * x - b; return { q: `Реши: ${a}x - ${b} = ${c}x + ${d}`, a: x }; } },
  { id: 'change_loss', topic: 'задачи: убыль', make: (r) => { const p = pick(r, PEOPLE), t = pick(r, THINGS), a = int(r, 5, 40), b = int(r, 1, a); return { q: `У ${p.gen} было ${a} ${agree(a, t.forms)}. ${V(p, 'Он', 'Она')} ${V(p, pick(r, ['отдал', 'съел', 'потерял']), pick(r, ['отдала', 'съела', 'потеряла']))} ${b}. Сколько ${t.gen} осталось у ${p.gen}?`, a: a - b }; } },
  { id: 'change_gain', topic: 'задачи: прибавление', make: (r) => { const p = pick(r, PEOPLE), t = pick(r, THINGS), a = int(r, 1, 40), b = int(r, 1, 40); return { q: `У ${p.gen} было ${a} ${agree(a, t.forms)}. ${V(p, 'Он', 'Она')} ${V(p, 'купил', 'купила')} ещё ${b}. Сколько ${t.gen} стало у ${p.gen}?`, a: a + b }; } },
  { id: 'transfer', topic: 'задачи: передача', make: (r) => { const [p, s] = [PEOPLE[int(r, 0, 2)], PEOPLE[int(r, 3, 5)]], t = pick(r, THINGS), a = int(r, 5, 30), b = int(r, 1, a); return { q: `У ${p.gen} было ${a} ${agree(a, t.forms)}. ${p.nom} ${V(p, 'отдал', 'отдала')} ${s.dat} ${b} ${agree(b, t.forms)}. Сколько ${t.gen} осталось у ${p.gen}?`, a: a - b }; } },
  { id: 'compare_more', topic: 'задачи: сравнение', make: (r) => { const [p, s] = [PEOPLE[int(r, 0, 2)], PEOPLE[int(r, 3, 5)]], t = pick(r, THINGS), a = int(r, 1, 40), b = int(r, 1, 20); return { q: `У ${p.gen} ${a} ${agree(a, t.forms)}, а у ${s.gen} на ${b} больше. Сколько ${t.gen} у ${s.gen}?`, a: a + b }; } },
  { id: 'compare_less', topic: 'задачи: сравнение', make: (r) => { const [p, s] = [PEOPLE[int(r, 0, 2)], PEOPLE[int(r, 3, 5)]], t = pick(r, THINGS), b = int(r, 1, 20), a = b + int(r, 1, 30); return { q: `У ${p.gen} ${a} ${agree(a, t.forms)}, а у ${s.gen} на ${b} меньше. Сколько ${t.gen} у ${s.gen}?`, a: a - b }; } },
  { id: 'times_more', topic: 'задачи: сравнение', make: (r) => { const [p, s] = [PEOPLE[int(r, 0, 2)], PEOPLE[int(r, 3, 5)]], t = pick(r, THINGS), a = int(r, 1, 15), k = int(r, 2, 5); return { q: `У ${p.gen} ${a} ${agree(a, t.forms)}, а у ${s.gen} в ${k} раза больше. Сколько ${t.gen} у ${s.gen}?`, a: a * k }; } },
  { id: 'diff', topic: 'задачи: сравнение', make: (r) => { const [p, s] = [PEOPLE[int(r, 0, 2)], PEOPLE[int(r, 3, 5)]], t = pick(r, THINGS), a = int(r, 1, 40), b = int(r, 1, 40); return { q: `У ${p.gen} ${a} ${agree(a, t.forms)}, а у ${s.gen} ${b} ${agree(b, t.forms)}. На сколько больше ${t.gen} у того, у кого их больше?`, a: Math.abs(a - b) }; } },
  { id: 'total', topic: 'задачи: всего', make: (r) => { const [p, s] = [PEOPLE[int(r, 0, 2)], PEOPLE[int(r, 3, 5)]], t = pick(r, THINGS), a = int(r, 1, 40), b = int(r, 1, 40); return { q: `У ${p.gen} ${a} ${agree(a, t.forms)}, а у ${s.gen} ${b} ${agree(b, t.forms)}. Сколько ${t.gen} у них всего?`, a: a + b }; } },
  { id: 'groups', topic: 'задачи: группы', make: (r) => { const n = int(r, 2, 9), m = int(r, 2, 12), t = pick(r, THINGS); return { q: `В ${n} коробках по ${m} ${agree(m, t.forms)}. Сколько всего ${t.gen}?`, a: n * m }; } },
  { id: 'share', topic: 'задачи: поровну', make: (r) => { const m = int(r, 2, 9), e = int(r, 2, 12), t = pick(r, THINGS); return { q: `${m * e} ${agree(m * e, t.forms)} разделили поровну между ${m} детьми. Сколько ${t.gen} получил каждый?`, a: e }; } },
  { id: 'price', topic: 'задачи: цена', make: (r) => { const p = int(r, 2, 50), n = int(r, 2, 12); return { q: `Одна тетрадь стоит ${p} ${agree(p, ['рубль', 'рубля', 'рублей'])}. Сколько стоят ${n} ${agree(n, ['тетрадь', 'тетради', 'тетрадей'])}?`, a: p * n }; } },
  { id: 'parts', topic: 'картина мира: части', make: (r) => { const an = pick(r, ANIMALS), n = int(r, 2, 12); return { q: `Сколько лап у ${n} ${agree(n, an.gen)}?`, a: n * an.legs }; } },
];

/** n вариантов вида задачи (повторяемо по seed). */
export function variants(kind, n, seed = 1) { const r = rng(seed * 7919 + kind.id.length); return Array.from({ length: n }, () => kind.make(r)); }

/**
 * Число-ответ из ответа Риты: последнее число первого предложения («Осталось 3 яблока.», «7 · 8 = 56.», «Ответ: x = 4.»);
 * служебные поправки чтения в начале («Читаю «килограммов» как «килограммом».») пропускаются.
 */
export function answerOf(reply) {
  const sents = String(reply || '').split(/(?<=[.!?])\s+(?=[А-ЯЁA-Z0-9(√-])/u);
  const first = sents.find((x) => !/^Читаю «/u.test(x)) ?? '';
  const nums = [...first.matchAll(/-?\d+(?:[.,]\d+)?(?:\/\d+)?/g)].map((m) => m[0]);
  if (!nums.length) return null;
  const s = nums.at(-1).replace(',', '.');
  if (s.includes('/')) { const [p, q] = s.split('/').map(Number); return p / q; }
  return Number(s);
}

/**
 * Шаблон Алисы — вариант: «У {имя} было {a} …», vars {a: [5, 30], b: [1, "a"]}, formula «a - b». Подстановщик берёт
 * числа в пределах (предел может ссылаться на уже выбранную переменную), формулу считает сам — только числа, + − * / и
 * скобки, без eval. → {q, a} или null (формула не считается, ответ не целый или отрицательный).
 */
export function fill(tpl, r) {
  const vals = {};
  for (const [k, [lo, hi]] of Object.entries(tpl.vars || {})) {
    const L = typeof lo === 'string' ? vals[lo] : lo, H = typeof hi === 'string' ? vals[hi] : hi;
    if (!Number.isFinite(L) || !Number.isFinite(H) || H < L) return null;
    vals[k] = int(r, L, H);
  }
  const a = calc(tpl.formula, vals);
  if (a === null || !Number.isFinite(a) || a < 0 || Math.abs(a - Math.round(a)) > 1e-9) return null;
  const q = String(tpl.text).replace(/\{(\w+)\}/g, (_, k) => (k in vals ? String(vals[k]) : `{${k}}`));
  if (/\{\w+\}/.test(q)) return null;
  return { q, a: Math.round(a), vals };
}

/** Формула шаблона: числа, имена переменных, + − * / и скобки. Разбор вручную — eval не используется. */
export function calc(formula, vals) {
  const t = String(formula).replace(/\s+/g, '').match(/\d+(?:\.\d+)?|[a-zA-Z_]\w*|[-+*/()]/g);
  if (!t || t.join('') !== String(formula).replace(/\s+/g, '').replace(/×/g, '*').replace(/:/g, '/')) {
    if (!t) return null;
  }
  let i = 0;
  const atom = () => {
    const x = t[i++];
    if (x === '(') { const v = sum(); if (t[i++] !== ')') throw new Error('скобка'); return v; }
    if (x === '-') return -atom();
    if (/^\d/.test(x)) return Number(x);
    if (x in vals) return vals[x];
    throw new Error(`нет переменной ${x}`);
  };
  const prod = () => { let v = atom(); while (t[i] === '*' || t[i] === '/') { const op = t[i++]; const b = atom(); v = op === '*' ? v * b : v / b; } return v; };
  const sum = () => { let v = prod(); while (t[i] === '+' || t[i] === '-') { const op = t[i++]; const b = prod(); v = op === '+' ? v + b : v - b; } return v; };
  try { const v = sum(); return i === t.length ? v : null; } catch { return null; }
}
