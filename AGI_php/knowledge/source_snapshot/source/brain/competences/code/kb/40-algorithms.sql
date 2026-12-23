-- Алгоритмы компетенции в языке сущностей (Rita/brain/competences/code/src/RitaCodeLang.php): тело одно на все языки, синтаксис
-- подставляется из 21–23-*.sql. У каждого — тесты; экзамен `php Rita/tools/code.php exam` гоняет их на всех языках и
-- записывает опыт в rc_code_skill. Прежние алгоритмы RCX (Rita/kb-code/44-algorithms.sql) с теми же смыслами
-- переписаны здесь с тестами; остальные читаются из наследия как есть (status legacy).
REPLACE INTO rc_code_algo (id, kind, entity, title_ru, words, complexity, needs, body, tests, about_ru, status) VALUES
('linear_search', 'search', 'c:search', 'Линейный поиск', 'линейн перебор поиск элемент', 'O(n)', '',
'fn linear_search(items: list<int>, target: int) -> int {
  for i in 0..items.len {
    if items[i] == target { return i }
  }
  return -1
}',
'test "линейный поиск находит номер" { assert_eq(linear_search([4, 2, 7], 7), 2) }
test "линейный поиск: нет — минус один" { assert_eq(linear_search([4, 2, 7], 5), -1) }
test "линейный поиск в пустом" { assert_eq(linear_search([], 1), -1) }',
'Смотрит элементы по порядку; работает и на неотсортированном списке.', 'kb'),

('binary_search', 'search', 'c:search', 'Двоичный поиск', 'двоичн бинарн поиск отсортирован', 'O(log n)', '',
'fn binary_search(items: list<int>, target: int) -> int {
  lo = 0
  hi = items.len - 1
  while lo <= hi {
    mid = (lo + hi) // 2
    if items[mid] == target {
      return mid
    } else if items[mid] < target {
      lo = mid + 1
    } else {
      hi = mid - 1
    }
  }
  return -1
}',
'test "двоичный поиск находит" { assert_eq(binary_search([1, 3, 5, 7, 9], 7), 3) }
test "двоичный поиск: нет" { assert_eq(binary_search([1, 3, 5], 4), -1) }
test "двоичный поиск в пустом" { assert_eq(binary_search([], 4), -1) }',
'Список должен быть отсортирован. Инвариант: искомое, если есть, лежит между lo и hi; каждый шаг делит отрезок пополам.', 'kb'),

('bubble_sort', 'sort', 'c:sort', 'Сортировка пузырьком', 'пузыр обмен сортиров', 'O(n²)', '',
'fn bubble_sort(items: list<int>) -> list<int> {
  a = items.copy()
  n = a.len
  for i in 0..n {
    swapped = false
    for j in 0..n - i - 1 {
      if a[j] > a[j + 1] {
        t = a[j]
        a[j] = a[j + 1]
        a[j + 1] = t
        swapped = true
      }
    }
    if !swapped { break }
  }
  return a
}',
'test "пузырёк сортирует" { assert_eq(bubble_sort([5, 1, 4, 2, 8]), [1, 2, 4, 5, 8]) }
test "пузырёк: исходный список не меняется" { xs = [3, 1, 2]
  bubble_sort(xs)
  assert_eq(xs, [3, 1, 2]) }
test "пузырёк: пустой" { assert_eq(bubble_sort([]), []) }',
'Соседние пары меняются местами, большие всплывают в конец; проход без обменов — список готов.', 'kb'),

('selection_sort', 'sort', 'c:sort', 'Сортировка выбором', 'выбор минимум сортиров', 'O(n²)', '',
'fn selection_sort(items: list<int>) -> list<int> {
  a = items.copy()
  for i in 0..a.len {
    m = i
    for j in i + 1..a.len {
      if a[j] < a[m] { m = j }
    }
    if m != i {
      t = a[i]
      a[i] = a[m]
      a[m] = t
    }
  }
  return a
}',
'test "выбор сортирует" { assert_eq(selection_sort([3, 9, 1, 4, 1]), [1, 1, 3, 4, 9]) }',
'На место i ставится наименьший из оставшихся; обменов не больше n.', 'kb'),

('insertion_sort', 'sort', 'c:sort', 'Сортировка вставками', 'вставк сортиров', 'O(n²), O(n) на почти готовом', '',
'fn insertion_sort(items: list<int>) -> list<int> {
  a = items.copy()
  for i in 1..a.len {
    key = a[i]
    j = i - 1
    while j >= 0 && a[j] > key {
      a[j + 1] = a[j]
      j -= 1
    }
    a[j + 1] = key
  }
  return a
}',
'test "вставки сортируют" { assert_eq(insertion_sort([4, 3, 2, 10, 12, 1]), [1, 2, 3, 4, 10, 12]) }
test "вставки: один элемент" { assert_eq(insertion_sort([7]), [7]) }',
'Каждый следующий элемент вставляется на своё место в уже упорядоченное начало.', 'kb'),

('merge_sorted', 'array', 'c:array_algo', 'Слияние упорядоченных списков', 'слиян упорядочен объедин', 'O(n + m)', '',
'fn merge_sorted(a: list<int>, b: list<int>) -> list<int> {
  out = []
  i = 0
  j = 0
  while i < a.len && j < b.len {
    if a[i] <= b[j] {
      out.push(a[i])
      i += 1
    } else {
      out.push(b[j])
      j += 1
    }
  }
  while i < a.len {
    out.push(a[i])
    i += 1
  }
  while j < b.len {
    out.push(b[j])
    j += 1
  }
  return out
}',
'test "слияние двух упорядоченных" { assert_eq(merge_sorted([1, 4, 9], [2, 3, 10]), [1, 2, 3, 4, 9, 10]) }',
'Два указателя идут по спискам и берут меньший; остаток одного списка дописывается.', 'kb'),

('merge_sort', 'sort', 'c:sort', 'Сортировка слиянием', 'слиян merge сортиров устойчив', 'O(n log n)', 'merge_sorted',
'fn merge_sort(items: list<int>) -> list<int> {
  if items.len <= 1 { return items.copy() }
  mid = items.len // 2
  left = merge_sort(items.slice(0, mid))
  right = merge_sort(items.slice(mid, items.len))
  return merge_sorted(left, right)
}',
'test "слияние сортирует" { assert_eq(merge_sort([38, 27, 43, 3, 9, 82, 10]), [3, 9, 10, 27, 38, 43, 82]) }
test "слияние: пустой" { assert_eq(merge_sort([]), []) }',
'Разделяй и властвуй: половины сортируются отдельно и сливаются; устойчива, время не зависит от входа.', 'kb'),

('quick_sort', 'sort', 'c:sort', 'Быстрая сортировка', 'быстр quick опорн сортиров', 'O(n log n) в среднем, O(n²) в худшем', '',
'fn quick_sort(items: list<int>) -> list<int> {
  if items.len <= 1 { return items.copy() }
  pivot = items[items.len // 2]
  less = []
  equal = []
  greater = []
  for x in items {
    if x < pivot {
      less.push(x)
    } else if x == pivot {
      equal.push(x)
    } else {
      greater.push(x)
    }
  }
  return quick_sort(less) + equal + quick_sort(greater)
}',
'test "быстрая сортирует" { assert_eq(quick_sort([10, 7, 8, 9, 1, 5, 7]), [1, 5, 7, 7, 8, 9, 10]) }',
'Опорный элемент делит список на меньшие, равные и большие; части сортируются тем же способом.', 'kb'),

('gcd', 'math', 'c:math_algo', 'Наибольший общий делитель (Евклид)', 'общ делител нод евклид', 'O(log min(a, b))', '',
'fn gcd(a: int, b: int) -> int {
  while b != 0 {
    t = b
    b = a % b
    a = t
  }
  return a
}',
'test "НОД 48 и 18" { assert_eq(gcd(48, 18), 6) }
test "НОД с нулём" { assert_eq(gcd(7, 0), 7) }',
'НОД(a, b) = НОД(b, остаток a на b); остаток ноль — ответ в a.', 'kb'),

('lcm', 'math', 'c:math_algo', 'Наименьшее общее кратное', 'общ кратн нок', 'O(log min(a, b))', 'gcd',
'fn lcm(a: int, b: int) -> int {
  if a == 0 || b == 0 { return 0 }
  return a // gcd(a, b) * b
}',
'test "НОК 4 и 6" { assert_eq(lcm(4, 6), 12) }',
'НОК = a / НОД(a, b) · b; деление сначала — меньше переполнение.', 'kb'),

('is_prime', 'math', 'c:math_algo', 'Проверка простого числа', 'прост числ провер', 'O(√n)', '',
'fn is_prime(n: int) -> bool {
  if n < 2 { return false }
  i = 2
  while i * i <= n {
    if n % i == 0 { return false }
    i += 1
  }
  return true
}',
'test "простые и составные" { assert_true(is_prime(13))
  assert_eq(is_prime(15), false)
  assert_eq(is_prime(1), false) }',
'Делитель больше √n имеет пару меньше √n — дальше корня искать не нужно.', 'kb'),

('primes_up_to', 'math', 'c:math_algo', 'Решето Эратосфена', 'решет эратосфен прост', 'O(n log log n)', '',
'fn primes_up_to(n: int) -> list<int> {
  marks = []
  for i in 0..n + 1 { marks.push(true) }
  primes = []
  for i in 2..n + 1 {
    if marks[i] {
      primes.push(i)
      j = i * i
      while j <= n {
        marks[j] = false
        j += i
      }
    }
  }
  return primes
}',
'test "простые до 30" { assert_eq(primes_up_to(30), [2, 3, 5, 7, 11, 13, 17, 19, 23, 29]) }',
'Каждое найденное простое вычёркивает свои кратные, начиная с квадрата.', 'kb'),

('factorial', 'math', 'c:math_algo', 'Факториал', 'факториал', 'O(n)', '',
'fn factorial(n: int) -> int {
  result = 1
  for i in 2..n + 1 { result *= i }
  return result
}',
'test "факториал 5" { assert_eq(factorial(5), 120) }
test "факториал 0" { assert_eq(factorial(0), 1) }',
'Произведение чисел от 1 до n; 0! = 1.', 'kb'),

('fibonacci', 'math', 'c:math_algo', 'Число Фибоначчи', 'фибоначчи', 'O(n)', '',
'fn fibonacci(n: int) -> int {
  a = 0
  b = 1
  for i in 0..n {
    t = a + b
    a = b
    b = t
  }
  return a
}',
'test "фибоначчи 10" { assert_eq(fibonacci(10), 55) }
test "фибоначчи 0 и 1" { assert_eq(fibonacci(0), 0)
  assert_eq(fibonacci(1), 1) }',
'Два последних числа в переменных вместо рекурсии: каждое следующее — сумма двух предыдущих.', 'kb'),

('power', 'math', 'c:math_algo', 'Быстрое возведение в степень', 'степен возвед быстр', 'O(log n)', '',
'fn power(base: int, exp: int) -> int {
  result = 1
  while exp > 0 {
    if exp % 2 == 1 { result *= base }
    base *= base
    exp = exp // 2
  }
  return result
}',
'test "2 в 10" { assert_eq(power(2, 10), 1024) }
test "в нулевой" { assert_eq(power(7, 0), 1) }',
'Степень раскладывается по двоичным разрядам: квадрат основания на каждом шаге.', 'kb'),

('sum_digits', 'math', 'c:math_algo', 'Сумма цифр числа', 'сумм цифр', 'O(число цифр)', '',
'fn sum_digits(n: int) -> int {
  n = abs(n)
  s = 0
  while n > 0 {
    s += n % 10
    n = n // 10
  }
  return s
}',
'test "сумма цифр" { assert_eq(sum_digits(9045), 18) }',
'Последняя цифра — остаток от деления на 10; деление нацело отбрасывает её.', 'kb'),

('reverse_string', 'string', 'c:string_algo', 'Строка задом наперёд', 'обрат перевер строк задом', 'O(n)', '',
'fn reverse_string(s: str) -> str {
  out = ""
  for ch in s { out = ch + out }
  return out
}',
'test "обращение строки" { assert_eq(reverse_string("привет"), "тевирп") }',
'Каждый символ ставится в начало результата.', 'kb'),

('is_palindrome', 'string', 'c:string_algo', 'Проверка палиндрома', 'палиндром', 'O(n)', '',
'fn is_palindrome(s: str) -> bool {
  t = s.lower()
  i = 0
  j = t.len - 1
  while i < j {
    if t[i] != t[j] { return false }
    i += 1
    j -= 1
  }
  return true
}',
'test "палиндромы" { assert_true(is_palindrome("Шалаш"))
  assert_eq(is_palindrome("стол"), false) }',
'Два указателя с концов идут навстречу и сравнивают символы.', 'kb'),

('count_words', 'string', 'c:string_algo', 'Подсчёт слов', 'подсч слов частот', 'O(n)', '',
'fn count_words(text: str) -> map<str,int> {
  counts = {}
  for w in text.lower().split(" ") {
    if w == "" { continue }
    if counts.has(w) {
      counts[w] += 1
    } else {
      counts[w] = 1
    }
  }
  return counts
}',
'test "подсчёт слов" { assert_eq(count_words("мир и мир"), {"мир": 2, "и": 1}) }',
'Таблица «слово → сколько раз»: найти и записать по ключу — O(1).', 'kb'),

('sum_list', 'array', 'c:array_algo', 'Сумма списка', 'сумм списк', 'O(n)', '',
'fn sum_list(items: list<int>) -> int {
  total = 0
  for x in items { total += x }
  return total
}',
'test "сумма" { assert_eq(sum_list([1, 2, 3, 4]), 10) }',
'Накопитель проходит по всем элементам.', 'kb'),

('max_of', 'array', 'c:array_algo', 'Наибольший элемент', 'наибольш максимум', 'O(n)', '',
'fn max_of(items: list<int>) -> int {
  if items.empty { throw "список пуст" }
  best = items[0]
  for x in items {
    if x > best { best = x }
  }
  return best
}',
'test "наибольший" { assert_eq(max_of([3, 9, 2]), 9) }',
'У пустого списка наибольшего нет — это ошибка, а не ноль.', 'kb'),

('average', 'array', 'c:array_algo', 'Среднее значение', 'средн арифметич', 'O(n)', 'sum_list',
'fn average(items: list<int>) -> float {
  if items.empty { return 0.0 }
  return sum_list(items) / items.len
}',
'test "среднее" { assert_eq(average([2, 4, 9]), 5) }',
'Сумма, делённая на количество; деление дробное.', 'kb'),

('unique', 'array', 'c:array_algo', 'Уникальные элементы по порядку', 'уникальн повтор дублик', 'O(n)', '',
'fn unique(items: list<int>) -> list<int> {
  seen = {}
  out = []
  for x in items {
    if !seen.has(x) {
      seen[x] = true
      out.push(x)
    }
  }
  return out
}',
'test "уникальные" { assert_eq(unique([3, 1, 3, 2, 1]), [3, 1, 2]) }',
'Таблица увиденного вместо поиска в списке: O(n) вместо O(n²).', 'kb'),

('two_sum', 'array', 'c:array_algo', 'Два числа с заданной суммой', 'двух сумм пар', 'O(n)', '',
'fn two_sum(items: list<int>, target: int) -> list<int> {
  where = {}
  for i in 0..items.len {
    need = target - items[i]
    if where.has(need) { return [where[need], i] }
    where[items[i]] = i
  }
  return []
}',
'test "пара с суммой" { assert_eq(two_sum([2, 7, 11, 15], 9), [0, 1]) }
test "пары нет" { assert_eq(two_sum([1, 2], 7), []) }',
'Для каждого числа ищется уже увиденное дополнение до суммы в таблице «значение → номер».', 'kb'),

('max_subarray', 'array', 'c:array_algo', 'Наибольшая сумма отрезка (Кадане)', 'отрез подмассив кадан наибольш сумм', 'O(n)', '',
'fn max_subarray(items: list<int>) -> int {
  if items.empty { throw "список пуст" }
  best = items[0]
  cur = items[0]
  for i in 1..items.len {
    cur = max(items[i], cur + items[i])
    best = max(best, cur)
  }
  return best
}',
'test "наибольший отрезок" { assert_eq(max_subarray([-2, 1, -3, 4, -1, 2, 1, -5, 4]), 6) }',
'Лучший отрезок, кончающийся здесь: либо продолжить прежний, либо начать заново.', 'kb'),

('knapsack', 'dp', 'c:dp', 'Рюкзак (динамическое программирование)', 'рюкзак knapsack вместим', 'O(n · W)', '',
'fn knapsack(weights: list<int>, values: list<int>, capacity: int) -> int {
  best = []
  for c in 0..capacity + 1 { best.push(0) }
  for i in 0..weights.len {
    c = capacity
    while c >= weights[i] {
      best[c] = max(best[c], best[c - weights[i]] + values[i])
      c -= 1
    }
  }
  return best[capacity]
}',
'test "рюкзак" { assert_eq(knapsack([1, 3, 4, 5], [1, 4, 5, 7], 7), 9) }',
'best[c] — лучшая ценность при вместимости c; вместимость идёт сверху вниз, чтобы каждая вещь бралась один раз.', 'kb'),

('lcs', 'dp', 'c:dp', 'Наибольшая общая подпоследовательность', 'общ подпоследовательн lcs', 'O(n · m)', '',
'fn lcs(a: str, b: str) -> int {
  rows = []
  for i in 0..a.len + 1 {
    row = []
    for j in 0..b.len + 1 { row.push(0) }
    rows.push(row)
  }
  for i in 1..a.len + 1 {
    for j in 1..b.len + 1 {
      if a[i - 1] == b[j - 1] {
        rows[i][j] = rows[i - 1][j - 1] + 1
      } else {
        rows[i][j] = max(rows[i - 1][j], rows[i][j - 1])
      }
    }
  }
  return rows[a.len][b.len]
}',
'test "lcs" { assert_eq(lcs("ABCBDAB", "BDCABA"), 4) }',
'Таблица ответов для всех начал двух строк: совпали последние символы — плюс один, иначе лучшее из соседних.', 'kb'),

('edit_distance', 'dp', 'c:dp', 'Расстояние Левенштейна', 'левенштейн расстоян правок опечат', 'O(n · m)', '',
'fn edit_distance(a: str, b: str) -> int {
  prev = []
  for j in 0..b.len + 1 { prev.push(j) }
  for i in 1..a.len + 1 {
    cur = [i]
    for j in 1..b.len + 1 {
      cost = 1
      if a[i - 1] == b[j - 1] { cost = 0 }
      cur.push(min(min(prev[j] + 1, cur[j - 1] + 1), prev[j - 1] + cost))
    }
    prev = cur
  }
  return prev[b.len]
}',
'test "котик и скотина" { assert_eq(edit_distance("котик", "скотина"), 3) }
test "одинаковые" { assert_eq(edit_distance("мир", "мир"), 0) }',
'Наименьшее число вставок, удалений и замен; хранятся две строки таблицы.', 'kb'),

('coin_change', 'dp', 'c:dp', 'Размен наименьшим числом монет', 'размен монет сдач', 'O(сумма · монеты)', '',
'fn coin_change(coins: list<int>, amount: int) -> int {
  best = [0]
  for s in 1..amount + 1 {
    best.push(-1)
    for c in coins {
      if c <= s && best[s - c] >= 0 {
        if best[s] < 0 || best[s - c] + 1 < best[s] { best[s] = best[s - c] + 1 }
      }
    }
  }
  return best[amount]
}',
'test "размен 11" { assert_eq(coin_change([1, 2, 5], 11), 3) }
test "размен невозможен" { assert_eq(coin_change([2], 3), -1) }',
'best[s] — наименьшее число монет для суммы s, -1 — нельзя; жадный выбор тут неверен, нужна таблица.', 'kb'),

('bfs', 'graph', 'c:graph_algo', 'Обход графа в ширину', 'ширин bfs обход граф', 'O(V + E)', '',
'fn bfs(graph: map<str,list<str>>, start: str) -> list<str> {
  order = []
  seen = {}
  seen[start] = true
  queue = [start]
  head = 0
  while head < queue.len {
    node = queue[head]
    head += 1
    order.push(node)
    if graph.has(node) {
      for nb in graph[node] {
        if !seen.has(nb) {
          seen[nb] = true
          queue.push(nb)
        }
      }
    }
  }
  return order
}',
'test "обход в ширину" { g = {"a": ["b", "c"], "b": ["d"], "c": ["d"], "d": []}
  assert_eq(bfs(g, "a"), ["a", "b", "c", "d"]) }',
'Очередь даёт порядок по расстоянию от начала; отмеченные вершины не берутся дважды.', 'kb'),

('dfs', 'graph', 'c:graph_algo', 'Обход графа в глубину', 'глубин dfs обход граф', 'O(V + E)', '',
'fn dfs(graph: map<str,list<str>>, start: str) -> list<str> {
  order = []
  seen = {}
  stack = [start]
  while stack.len > 0 {
    node = stack.pop()
    if seen.has(node) { continue }
    seen[node] = true
    order.push(node)
    if graph.has(node) {
      nbs = graph[node]
      i = nbs.len - 1
      while i >= 0 {
        if !seen.has(nbs[i]) { stack.push(nbs[i]) }
        i -= 1
      }
    }
  }
  return order
}',
'test "обход в глубину" { g = {"a": ["b", "c"], "b": ["d"], "c": [], "d": []}
  assert_eq(dfs(g, "a"), ["a", "b", "d", "c"]) }',
'Стек вместо рекурсии: соседи кладутся в обратном порядке, чтобы первый сосед шёл первым.', 'kb'),

('dijkstra', 'graph', 'c:graph_algo', 'Кратчайшие пути (Дейкстра)', 'дейкстр кратчайш пут маршрут вес', 'O(V²)', '',
'fn dijkstra(graph: map<str,map<str,int>>, start: str) -> map<str,int> {
  dist = {}
  dist[start] = 0
  done = {}
  while true {
    best = ""
    best_d = -1
    for node in dist.keys {
      if !done.has(node) && (best_d < 0 || dist[node] < best_d) {
        best = node
        best_d = dist[node]
      }
    }
    if best_d < 0 { break }
    done[best] = true
    if graph.has(best) {
      edges = graph[best]
      for to in edges.keys {
        nd = best_d + edges[to]
        if !dist.has(to) || nd < dist[to] { dist[to] = nd }
      }
    }
  }
  return dist
}',
'test "Дейкстра" { g = {"a": {"b": 4, "c": 1}, "c": {"b": 2, "d": 7}, "b": {"d": 1}}
  assert_eq(dijkstra(g, "a"), {"a": 0, "b": 3, "c": 1, "d": 4}) }',
'Жадный выбор ближайшей необработанной вершины верен при неотрицательных весах; без кучи — O(V²).', 'kb'),

('topo_sort', 'graph', 'c:graph_algo', 'Топологическая сортировка (Кан)', 'топологич зависимост порядок', 'O(V + E)', '',
'fn topo_sort(graph: map<str,list<str>>) -> list<str> {
  indeg = {}
  for node in graph.keys {
    if !indeg.has(node) { indeg[node] = 0 }
    for to in graph[node] {
      if indeg.has(to) {
        indeg[to] = indeg[to] + 1
      } else {
        indeg[to] = 1
      }
    }
  }
  queue = []
  for node in indeg.keys {
    if indeg[node] == 0 { queue.push(node) }
  }
  order = []
  head = 0
  while head < queue.len {
    node = queue[head]
    head += 1
    order.push(node)
    if graph.has(node) {
      for to in graph[node] {
        indeg[to] = indeg[to] - 1
        if indeg[to] == 0 { queue.push(to) }
      }
    }
  }
  if order.len != indeg.len { throw "в графе есть цикл" }
  return order
}',
'test "порядок зависимостей" { g = {"a": ["b", "c"], "b": ["d"], "c": ["d"], "d": []}
  assert_eq(topo_sort(g), ["a", "b", "c", "d"]) }',
'Сначала вершины без входящих рёбер; убранная вершина снимает рёбра у соседей. Остались вершины — есть цикл.', 'kb');
