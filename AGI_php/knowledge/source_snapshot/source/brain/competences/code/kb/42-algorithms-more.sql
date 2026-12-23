-- Алгоритмы, порция 2: строки (КМП, анаграммы, римские числа, скобки, двоичная запись), списки (префиксные суммы,
-- скользящее окно, слияние отрезков, нижняя граница), числа и матрицы, перебор (ферзи, перестановки), графы (Беллман —
-- Форд, Краскал, путь по сетке, острова). Язык сущностей; тесты — на всех языках экзаменом.
REPLACE INTO rc_code_module (kind, module, title_ru) VALUES
  ('combo', 'combinatorics', 'Перебор и комбинаторика'),
  ('matrix', 'matrices', 'Матрицы');

REPLACE INTO rc_code_algo (id, kind, entity, title_ru, words, complexity, needs, body, tests, about_ru, status) VALUES
('kmp_search', 'string', 'c:string_algo', 'Поиск подстроки (Кнут — Моррис — Пратт)', 'кмп кнут моррис пратт подстрок', 'O(n + m)', '',
'fn kmp_search(text: str, pat: str) -> int {
  if pat.len == 0 { return 0 }
  lps = [0]
  k = 0
  for i in 1..pat.len {
    while k > 0 && pat[i] != pat[k] { k = lps[k - 1] }
    if pat[i] == pat[k] { k += 1 }
    lps.push(k)
  }
  j = 0
  for i in 0..text.len {
    while j > 0 && text[i] != pat[j] { j = lps[j - 1] }
    if text[i] == pat[j] { j += 1 }
    if j == pat.len { return i - j + 1 }
  }
  return -1
}',
'test "КМП находит" { assert_eq(kmp_search("абракадабра", "када"), 4) }
test "КМП: нет" { assert_eq(kmp_search("abc", "d"), -1) }',
'Таблица префикс-функции говорит, на сколько сдвинуться при несовпадении, — текст не перечитывается назад.', 'kb'),

('is_anagram', 'string', 'c:string_algo', 'Проверка анаграммы', 'анаграмм', 'O(n)', '',
'fn is_anagram(a: str, b: str) -> bool {
  counts = {}
  for ch in a.lower() {
    if counts.has(ch) { counts[ch] += 1 } else { counts[ch] = 1 }
  }
  for ch in b.lower() {
    if !counts.has(ch) { return false }
    counts[ch] -= 1
  }
  for k in counts.keys {
    if counts[k] != 0 { return false }
  }
  return true
}',
'test "листок и столик" { assert_true(is_anagram("Листок", "Столик")) }
test "кот и кит — нет" { assert_eq(is_anagram("кот", "кит"), false) }',
'Таблица «буква → сколько»: первое слово прибавляет, второе отнимает, в конце всё по нулям.', 'kb'),

('roman_to_int', 'string', 'c:string_algo', 'Римское число в обычное', 'римск', 'O(n)', '',
'fn roman_to_int(s: str) -> int {
  values = {"I": 1, "V": 5, "X": 10, "L": 50, "C": 100, "D": 500, "M": 1000}
  total = 0
  for i in 0..s.len {
    v = values[s[i]]
    if i + 1 < s.len && v < values[s[i + 1]] { total -= v } else { total += v }
  }
  return total
}',
'test "1994" { assert_eq(roman_to_int("MCMXCIV"), 1994) }
test "3" { assert_eq(roman_to_int("III"), 3) }',
'Меньшая цифра перед большей вычитается (IV = 4), иначе — прибавляется.', 'kb'),

('balanced_brackets', 'string', 'c:string_algo', 'Проверка скобок', 'скоб баланс', 'O(n)', '',
'fn balanced_brackets(s: str) -> bool {
  pairs = {")": "(", "]": "[", "}": "{"}
  stack = []
  for ch in s {
    if ch == "(" || ch == "[" || ch == "{" {
      stack.push(ch)
    } else if pairs.has(ch) {
      if stack.empty { return false }
      if stack.pop() != pairs[ch] { return false }
    }
  }
  return stack.empty
}',
'test "скобки сбалансированы" { assert_true(balanced_brackets("f(a[1]){x}")) }
test "скобки нет" { assert_eq(balanced_brackets("(]"), false)
  assert_eq(balanced_brackets("(("), false) }',
'Стек открытых скобок: закрывающая снимает свою пару с верха — LIFO.', 'kb'),

('to_binary', 'string', 'c:math_algo', 'Число в двоичную запись', 'двоичн запис перев систем', 'O(log n)', '',
'fn to_binary(n: int) -> str {
  if n == 0 { return "0" }
  s = ""
  while n > 0 {
    s = str(n % 2) + s
    n = n // 2
  }
  return s
}

fn from_binary(s: str) -> int {
  v = 0
  for ch in s {
    v = v * 2
    if ch == "1" { v += 1 }
  }
  return v
}',
'test "10 = 1010" { assert_eq(to_binary(10), "1010")
  assert_eq(from_binary("1010"), 10)
  assert_eq(to_binary(0), "0") }',
'Остатки от деления на 2 — разряды справа налево; обратно — умножение на 2 и прибавление разряда.', 'kb'),

('prefix_sums', 'array', 'c:array_algo', 'Префиксные суммы', 'префиксн накоплен сумм отрез', 'O(n), сумма отрезка — O(1)', '',
'fn prefix_sums(items: list<int>) -> list<int> {
  out = [0]
  for x in items { out.push(out[out.len - 1] + x) }
  return out
}',
'test "префиксные суммы" { p = prefix_sums([1, 2, 3, 4])
  assert_eq(p, [0, 1, 3, 6, 10])
  assert_eq(p[4] - p[1], 9) }',
'Сумма отрезка [a, b) = p[b] − p[a]: один проход — и любые суммы сразу.', 'kb'),

('sliding_max_sum', 'array', 'c:array_algo', 'Наибольшая сумма окна', 'окн скользящ', 'O(n)', '',
'fn sliding_max_sum(items: list<int>, k: int) -> int {
  if k > items.len || k <= 0 { throw "окно больше списка" }
  sum = 0
  for i in 0..k { sum += items[i] }
  best = sum
  for i in k..items.len {
    sum += items[i] - items[i - k]
    best = max(best, sum)
  }
  return best
}',
'test "окно из 4" { assert_eq(sliding_max_sum([1, 4, 2, 10, 2, 3, 1, 0, 20], 4), 24) }',
'Окно сдвигается на один: прибавить вошедший, вычесть вышедший — без пересчёта всего окна.', 'kb'),

('merge_intervals', 'array', 'c:array_algo', 'Слияние отрезков', 'отрезк интервал слиян пересеч', 'O(n²) вставками, O(n log n) с быстрой сортировкой', '',
'fn merge_intervals(items: list<list<int>>) -> list<list<int>> {
  a = items.copy()
  for i in 1..a.len {
    cur = a[i]
    j = i - 1
    while j >= 0 && a[j][0] > cur[0] {
      a[j + 1] = a[j]
      j -= 1
    }
    a[j + 1] = cur
  }
  out = []
  for iv in a {
    if out.len > 0 && iv[0] <= out[out.len - 1][1] {
      last = out[out.len - 1]
      out[out.len - 1] = [last[0], max(last[1], iv[1])]
    } else {
      out.push([iv[0], iv[1]])
    }
  }
  return out
}',
'test "слияние отрезков" { assert_eq(merge_intervals([[1, 3], [8, 10], [2, 6], [15, 18]]), [[1, 6], [8, 10], [15, 18]]) }',
'Отрезки по началу; следующий, начавшийся до конца последнего, продлевает его.', 'kb'),

('lower_bound', 'search', 'c:search', 'Нижняя граница (место вставки)', 'нижн границ мест вставк', 'O(log n)', '',
'fn lower_bound(items: list<int>, target: int) -> int {
  lo = 0
  hi = items.len
  while lo < hi {
    mid = (lo + hi) // 2
    if items[mid] < target { lo = mid + 1 } else { hi = mid }
  }
  return lo
}',
'test "нижняя граница" { assert_eq(lower_bound([1, 3, 3, 5], 3), 1)
  assert_eq(lower_bound([1, 3], 4), 2) }',
'Первое место, куда можно вставить, не нарушив порядок; двоичный поиск по полуинтервалу [lo, hi).', 'kb'),

('matrix_multiply', 'matrix', 'c:math_algo', 'Умножение матриц', 'матриц умнож', 'O(n·m·k)', '',
'fn matrix_multiply(a: list<list<int>>, b: list<list<int>>) -> list<list<int>> {
  out = []
  for i in 0..a.len {
    row = []
    for j in 0..b[0].len {
      s = 0
      for t in 0..b.len { s += a[i][t] * b[t][j] }
      row.push(s)
    }
    out.push(row)
  }
  return out
}

fn transpose(a: list<list<int>>) -> list<list<int>> {
  out = []
  for j in 0..a[0].len {
    row = []
    for i in 0..a.len { row.push(a[i][j]) }
    out.push(row)
  }
  return out
}',
'test "умножение 2×2" { assert_eq(matrix_multiply([[1, 2], [3, 4]], [[5, 6], [7, 8]]), [[19, 22], [43, 50]]) }
test "транспонирование" { assert_eq(transpose([[1, 2, 3], [4, 5, 6]]), [[1, 4], [2, 5], [3, 6]]) }',
'Элемент (i, j) — скалярное произведение строки i на столбец j; основа преобразований 3D (g:matrix).', 'kb'),

('collatz_steps', 'math', 'c:math_algo', 'Шаги Коллатца', 'коллатц', 'неизвестно (гипотеза)', '',
'fn collatz_steps(n: int) -> int {
  steps = 0
  while n != 1 {
    if n % 2 == 0 { n = n // 2 } else { n = 3 * n + 1 }
    steps += 1
  }
  return steps
}',
'test "Коллатц 6" { assert_eq(collatz_steps(6), 8) }',
'Чётное — пополам, нечётное — 3n + 1; что любое число дойдёт до 1, не доказано.', 'kb'),

('fizzbuzz', 'math', 'c:math_algo', 'FizzBuzz', 'fizzbuzz физзбазз', 'O(n)', '',
'fn fizzbuzz(n: int) -> list<str> {
  out = []
  for i in 1..n + 1 {
    if i % 15 == 0 {
      out.push("FizzBuzz")
    } else if i % 3 == 0 {
      out.push("Fizz")
    } else if i % 5 == 0 {
      out.push("Buzz")
    } else {
      out.push(str(i))
    }
  }
  return out
}',
'test "fizzbuzz 15" { r = fizzbuzz(15)
  assert_eq(r[2], "Fizz")
  assert_eq(r[4], "Buzz")
  assert_eq(r[14], "FizzBuzz")
  assert_eq(r[0], "1") }',
'Самое частое упражнение на ветвление: сначала самое частное условие (кратно 15).', 'kb'),

('n_queens', 'combo', 'c:algorithm', 'Расстановки ферзей', 'ферз шахмат расстанов', 'O(n!) с отсечением', '',
'fn queens_from(n: int, cols: list<int>) -> int {
  row = cols.len
  if row == n { return 1 }
  total = 0
  for c in 0..n {
    ok = true
    for r in 0..row {
      if cols[r] == c || abs(cols[r] - c) == row - r { ok = false }
    }
    if ok {
      next_cols = cols.copy()
      next_cols.push(c)
      total += queens_from(n, next_cols)
    }
  }
  return total
}

fn n_queens(n: int) -> int { return queens_from(n, []) }',
'test "ферзи 6 и 8" { assert_eq(n_queens(6), 4)
  assert_eq(n_queens(8), 92) }',
'Перебор с возвратом: ферзь ставится в строку, если столбец и диагонали свободны; тупик — назад.', 'kb'),

('permutations', 'combo', 'c:algorithm', 'Все перестановки (Хип)', 'перестановк хип', 'O(n!)', '',
'fn permutations(items: list<int>) -> list<list<int>> {
  a = items.copy()
  out = [a.copy()]
  c = []
  for i in 0..a.len { c.push(0) }
  i = 1
  while i < a.len {
    if c[i] < i {
      if i % 2 == 0 {
        t = a[0]
        a[0] = a[i]
        a[i] = t
      } else {
        t = a[c[i]]
        a[c[i]] = a[i]
        a[i] = t
      }
      out.push(a.copy())
      c[i] += 1
      i = 1
    } else {
      c[i] = 0
      i += 1
    }
  }
  return out
}',
'test "перестановки трёх" { p = permutations([1, 2, 3])
  assert_eq(p.len, 6)
  assert_eq(p[0], [1, 2, 3]) }',
'Алгоритм Хипа: каждая следующая перестановка — один обмен; без рекурсии, счётчики c[i].', 'kb'),

('bellman_ford', 'graph', 'c:graph_algo', 'Кратчайшие пути (Беллман — Форд)', 'беллман форд отрицательн вес', 'O(V·E)', '',
'fn bellman_ford(n: int, edges: list<list<int>>, src: int) -> list<int> {
  inf = 1000000000
  dist = []
  for i in 0..n { dist.push(inf) }
  dist[src] = 0
  for pass_no in 0..n - 1 {
    for e in edges {
      if dist[e[0]] != inf && dist[e[0]] + e[2] < dist[e[1]] { dist[e[1]] = dist[e[0]] + e[2] }
    }
  }
  for e in edges {
    if dist[e[0]] != inf && dist[e[0]] + e[2] < dist[e[1]] { throw "отрицательный цикл" }
  }
  return dist
}',
'test "Беллман — Форд с отрицательными весами" { assert_eq(bellman_ford(5, [[0, 1, 6], [0, 2, 7], [1, 2, 8], [1, 3, 5], [1, 4, -4], [2, 3, -3], [2, 4, 9], [3, 1, -2], [4, 3, 7]], 0), [0, 2, 7, 4, -2]) }',
'V−1 проходов ослабления рёбер; отрицательные веса допустимы, цикл отрицательного веса — ошибка.', 'kb'),

('kruskal', 'graph', 'c:graph_algo', 'Остовное дерево (Краскал)', 'краскал остов дерев минимальн', 'O(E log E)', '',
'fn uf_root(parent: list<int>, x: int) -> int {
  while parent[x] != x { x = parent[x] }
  return x
}

fn kruskal(n: int, edges: list<list<int>>) -> int {
  e = edges.copy()
  for i in 1..e.len {
    cur = e[i]
    j = i - 1
    while j >= 0 && e[j][2] > cur[2] {
      e[j + 1] = e[j]
      j -= 1
    }
    e[j + 1] = cur
  }
  parent = []
  for i in 0..n { parent.push(i) }
  total = 0
  for ed in e {
    a = uf_root(parent, ed[0])
    b = uf_root(parent, ed[1])
    if a != b {
      parent[a] = b
      total += ed[2]
    }
  }
  return total
}',
'test "вес остова" { assert_eq(kruskal(4, [[0, 1, 10], [0, 2, 6], [0, 3, 5], [1, 3, 15], [2, 3, 4]]), 19) }',
'Рёбра по возрастанию веса; ребро берётся, если соединяет разные деревья (система непересекающихся множеств).', 'kb'),

('grid_path', 'graph', 'c:graph_algo', 'Кратчайший путь по сетке', 'сетк клетк лабиринт путь', 'O(h·w)', '',
'fn grid_path(grid: list<str>) -> int {
  h = grid.len
  if h == 0 { return -1 }
  w = grid[0].len
  if grid[0][0] != "." { return -1 }
  dist = []
  for i in 0..h * w { dist.push(-1) }
  dist[0] = 0
  queue = [0]
  head = 0
  while head < queue.len {
    cell = queue[head]
    head += 1
    r = cell // w
    c = cell % w
    if r == h - 1 && c == w - 1 { return dist[cell] }
    for d in [[1, 0], [-1, 0], [0, 1], [0, -1]] {
      nr = r + d[0]
      nc = c + d[1]
      if nr >= 0 && nr < h && nc >= 0 && nc < w && grid[nr][nc] == "." && dist[nr * w + nc] < 0 {
        dist[nr * w + nc] = dist[cell] + 1
        queue.push(nr * w + nc)
      }
    }
  }
  return -1
}',
'test "путь по сетке" { assert_eq(grid_path(["..#", "#..", "#.."]), 4) }
test "пути нет" { assert_eq(grid_path([".#", "#."]), -1) }',
'Обход в ширину по клеткам: первая встреча с целью — кратчайший путь.', 'kb'),

('count_islands', 'graph', 'c:graph_algo', 'Число островов на сетке', 'остров заливк област связн', 'O(h·w)', '',
'fn count_islands(grid: list<str>) -> int {
  h = grid.len
  if h == 0 { return 0 }
  w = grid[0].len
  seen = []
  for i in 0..h * w { seen.push(false) }
  count = 0
  for start in 0..h * w {
    if seen[start] || grid[start // w][start % w] != "#" { continue }
    count += 1
    stack = [start]
    seen[start] = true
    while stack.len > 0 {
      cell = stack.pop()
      r = cell // w
      c = cell % w
      for d in [[1, 0], [-1, 0], [0, 1], [0, -1]] {
        nr = r + d[0]
        nc = c + d[1]
        if nr >= 0 && nr < h && nc >= 0 && nc < w && !seen[nr * w + nc] && grid[nr][nc] == "#" {
          seen[nr * w + nc] = true
          stack.push(nr * w + nc)
        }
      }
    }
  }
  return count
}',
'test "два острова" { assert_eq(count_islands(["##..", "#...", "..##", "...#"]), 2) }',
'Заливка: каждый не отмеченный кусок суши — новый остров, заливка стеком отмечает его целиком.', 'kb');
