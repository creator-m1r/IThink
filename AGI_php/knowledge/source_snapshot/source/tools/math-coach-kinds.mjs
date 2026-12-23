// Виды задач повышенной сложности для тренера математики (Rita/docs/32-MATH-COACH.md): базовые виды math-gen.mjs Рита уже решает
// без единой ошибки, поэтому тренеру нужны задачи, где она может ошибаться, — порядок действий, несколько шагов, дроби,
// единицы, среднее, движение, площадь. Верный ответ считает генератор; вид — {id, topic, level: 'advanced', make(r) → {q, a}}.
// Новая задача — одна строка: так тренер находит дефекты разбора и счёта, а не подтверждает уже сделанное.
import { agree, numWords, rng } from './math-gen.mjs';

const int = (r, lo, hi) => lo + Math.floor(r() * (hi - lo + 1));
const pick = (r, xs) => xs[Math.floor(r() * xs.length)];
const gcd = (a, b) => (b ? gcd(b, a % b) : a);

export const ADVANCED = [
  { id: 'order_ops', topic: 'порядок действий', make: (r) => { const a = int(r, 2, 20), b = int(r, 2, 9), c = int(r, 2, 9); return { q: `Сколько будет ${a} + ${b} * ${c}?`, a: a + b * c }; } },
  { id: 'brackets', topic: 'порядок действий', make: (r) => { const a = int(r, 2, 20), b = int(r, 2, 20), c = int(r, 2, 9); return { q: `Вычисли (${a} + ${b}) * ${c}`, a: (a + b) * c }; } },
  { id: 'two_step', topic: 'задачи в два действия', make: (r) => { const a = int(r, 20, 60), b = int(r, 2, 9), c = int(r, 2, 9), d = int(r, 1, 20);
    return { q: `В магазин привезли ${a} ящиков, в каждом по ${b} ${agree(b, ['яблоко', 'яблока', 'яблок'])}. Продали ${a * b - d} яблок. Сколько яблок осталось?`, a: d }; } },
  { id: 'average', topic: 'среднее', make: (r) => { const m = int(r, 4, 30), d = int(r, 1, 5); return { q: `Найди среднее арифметическое чисел ${m - d}, ${m} и ${m + d}.`, a: m }; } },
  { id: 'speed_dist', topic: 'движение', make: (r) => { const v = int(r, 20, 90), t = int(r, 2, 9); return { q: `Машина едет со скоростью ${v} километров в час. Сколько километров она проедет за ${t} ${agree(t, ['час', 'часа', 'часов'])}?`, a: v * t }; } },
  { id: 'speed_time', topic: 'движение', make: (r) => { const v = int(r, 20, 90), t = int(r, 2, 9); return { q: `За сколько часов поезд проедет ${v * t} километров, если его скорость ${v} километров в час?`, a: t }; } },
  { id: 'area_rect', topic: 'геометрия', make: (r) => { const a = int(r, 2, 30), b = int(r, 2, 30); return { q: `Найди площадь прямоугольника со сторонами ${a} и ${b}.`, a: a * b }; } },
  { id: 'perimeter', topic: 'геометрия', make: (r) => { const a = int(r, 2, 40), b = int(r, 2, 40); return { q: `Чему равен периметр прямоугольника со сторонами ${a} и ${b}?`, a: 2 * (a + b) }; } },
  { id: 'units_m_cm', topic: 'единицы', make: (r) => { const m = int(r, 2, 40); return { q: `Сколько сантиметров в ${m} ${agree(m, ['метре', 'метрах', 'метрах'])}?`, a: m * 100 }; } },
  { id: 'units_kg_g', topic: 'единицы', make: (r) => { const k = int(r, 2, 30); return { q: `Сколько граммов в ${k} килограммах?`, a: k * 1000 }; } },
  { id: 'units_h_min', topic: 'единицы', make: (r) => { const h = int(r, 2, 12); return { q: `Сколько минут в ${h} часах?`, a: h * 60 }; } },
  { id: 'fraction_of', topic: 'дроби', make: (r) => { const d = pick(r, [2, 3, 4, 5, 10]), n = int(r, 1, d - 1), k = int(r, 2, 12); return { q: `Найди ${n}/${d} от ${d * k}.`, a: n * k }; } },
  { id: 'fraction_sum', topic: 'дроби', make: (r) => { const d = pick(r, [4, 5, 6, 8, 10]), a = int(r, 1, d - 1), b = int(r, 1, d - 1); return { q: `Сколько будет ${a}/${d} + ${b}/${d}?`, a: (a + b) / d }; } },
  { id: 'decimal_add', topic: 'десятичные дроби', make: (r) => { const a = int(r, 11, 99) / 10, b = int(r, 11, 99) / 10; return { q: `Сколько будет ${String(a).replace('.', ',')} + ${String(b).replace('.', ',')}?`, a: Math.round((a + b) * 10) / 10 }; } },
  { id: 'negative', topic: 'отрицательные числа', make: (r) => { const a = int(r, 2, 20), b = int(r, a + 1, a + 20); return { q: `Сколько будет ${a} - ${b}?`, a: a - b }; } },
  { id: 'percent_up', topic: 'проценты', make: (r) => { const b = int(r, 2, 20) * 20, p = pick(r, [10, 20, 25, 50]); return { q: `Цена ${b} рублей выросла на ${p} процентов. Сколько стала стоить?`, a: b + (b * p) / 100 }; } },
  { id: 'ratio_part', topic: 'отношения', make: (r) => { const a = int(r, 2, 5), b = int(r, 2, 5), k = int(r, 2, 9); return { q: `Конфеты разделили в отношении ${a} к ${b}. Всего ${(a + b) * k} конфет. Сколько получила первая часть?`, a: a * k }; } },
  { id: 'gcd', topic: 'делимость', make: (r) => { const g = int(r, 2, 12), a = g * int(r, 2, 9), b = g * int(r, 2, 9); return { q: `Найди наибольший общий делитель чисел ${a} и ${b}.`, a: gcd(a, b) }; } },
  { id: 'big_words', topic: 'большие числа', make: (r) => { const a = int(r, 1000, 99000), b = int(r, 100, 9000); return { q: `Сколько будет ${numWords(a)} плюс ${numWords(b)}?`, a: a + b }; } },
].map((k) => ({ ...k, level: 'advanced' }));

export { rng };
