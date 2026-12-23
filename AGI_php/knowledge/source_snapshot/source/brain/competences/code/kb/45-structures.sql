-- Структуры данных компетенции: классы в языке сущностей с тестами (kind = struct). Тело — один или несколько классов.
-- Хранилища значений обобщены (Stack<T>): строгие языки пишут шаблон C++ и обобщённый класс Swift.
REPLACE INTO rc_code_algo (id, kind, entity, title_ru, words, complexity, needs, body, tests, about_ru, status) VALUES
('stack', 'struct', 'c:stack', 'Стек', 'стек lifo', 'положить и взять — O(1)', '',
'class Stack<T> {
  items: list<T> = []
  fn push(x: T) { self.items.push(x) }
  fn pop() -> T {
    if self.items.empty { throw "стек пуст" }
    return self.items.pop()
  }
  fn peek() -> T {
    if self.items.empty { throw "стек пуст" }
    return self.items[self.items.len - 1]
  }
  fn size() -> int { return self.items.len }
  fn is_empty() -> bool { return self.items.empty }
}',
'test "стек: последним положен — первым взят" { s = new Stack<int>()
  s.push(1)
  s.push(2)
  assert_eq(s.peek(), 2)
  assert_eq(s.pop(), 2)
  assert_eq(s.size(), 1)
  assert_eq(s.is_empty(), false) }',
'Элементы в списке; верх стека — конец списка, поэтому оба действия O(1).', 'kb'),

('queue', 'struct', 'c:queue', 'Очередь', 'очеред fifo', 'поставить и взять — O(1) в среднем', '',
'class Queue<T> {
  items: list<T> = []
  head: int = 0
  fn enqueue(x: T) { self.items.push(x) }
  fn dequeue() -> T {
    if self.head >= self.items.len { throw "очередь пуста" }
    x = self.items[self.head]
    self.head += 1
    if self.head > 16 && self.head * 2 > self.items.len {
      self.items = self.items.slice(self.head, self.items.len)
      self.head = 0
    }
    return x
  }
  fn size() -> int { return self.items.len - self.head }
  fn is_empty() -> bool { return self.size() == 0 }
}',
'test "очередь: первым пришёл — первым ушёл" { q = new Queue<str>()
  q.enqueue("a")
  q.enqueue("b")
  assert_eq(q.dequeue(), "a")
  assert_eq(q.size(), 1) }
test "очередь: много элементов" { q = new Queue<int>()
  for i in 0..100 { q.enqueue(i) }
  for i in 0..60 { q.dequeue() }
  assert_eq(q.dequeue(), 60)
  assert_eq(q.size(), 39) }',
'Номер головы вместо сдвига списка: взять — O(1); пройденная часть отрезается, когда её больше половины.', 'kb'),

('linked_list', 'struct', 'c:linked_list', 'Связный список', 'связн узел список', 'в начало — O(1), поиск — O(n)', '',
'class ListNode<T> {
  value: T
  next_node: ListNode<T>? = nil
  fn init(value: T) { self.value = value }
}

class LinkedList<T> {
  head: ListNode<T>? = nil
  count: int = 0
  fn push_front(value: T) {
    node = new ListNode<T>(value)
    node.next_node = self.head
    self.head = node
    self.count += 1
  }
  fn push_back(value: T) {
    node = new ListNode<T>(value)
    if self.head == nil {
      self.head = node
    } else {
      cur = self.head
      while cur.next_node != nil { cur = cur.next_node }
      cur.next_node = node
    }
    self.count += 1
  }
  fn contains(value: T) -> bool {
    cur = self.head
    while cur != nil {
      if cur.value == value { return true }
      cur = cur.next_node
    }
    return false
  }
  fn remove(value: T) -> bool {
    if self.head == nil { return false }
    if self.head.value == value {
      self.head = self.head.next_node
      self.count -= 1
      return true
    }
    cur = self.head
    while cur.next_node != nil {
      if cur.next_node.value == value {
        cur.next_node = cur.next_node.next_node
        self.count -= 1
        return true
      }
      cur = cur.next_node
    }
    return false
  }
  fn to_list() -> list<T> {
    out = []
    cur = self.head
    while cur != nil {
      out.push(cur.value)
      cur = cur.next_node
    }
    return out
  }
  fn size() -> int { return self.count }
}',
'test "связный список" { l = new LinkedList<int>()
  l.push_back(2)
  l.push_front(1)
  l.push_back(3)
  assert_eq(l.to_list(), [1, 2, 3])
  assert_true(l.remove(2))
  assert_eq(l.to_list(), [1, 3])
  assert_eq(l.contains(2), false)
  assert_eq(l.size(), 2) }',
'Узел знает только следующего; вставка в начало не сдвигает остальные.', 'kb'),

('bst', 'struct', 'c:bst', 'Двоичное дерево поиска', 'дерев поиск двоичн bst', 'вставка и поиск — O(log n) на сбалансированном', '',
'class TreeNode {
  value: int = 0
  left: TreeNode? = nil
  right: TreeNode? = nil
  fn init(value: int) { self.value = value }
}

class BinarySearchTree {
  root: TreeNode? = nil
  count: int = 0
  fn insert(value: int) {
    node = new TreeNode(value)
    if self.root == nil {
      self.root = node
      self.count += 1
      return
    }
    cur = self.root
    while true {
      if value < cur.value {
        if cur.left == nil {
          cur.left = node
          break
        }
        cur = cur.left
      } else if value > cur.value {
        if cur.right == nil {
          cur.right = node
          break
        }
        cur = cur.right
      } else {
        return
      }
    }
    self.count += 1
  }
  fn contains(value: int) -> bool {
    cur = self.root
    while cur != nil {
      if value == cur.value { return true }
      if value < cur.value { cur = cur.left } else { cur = cur.right }
    }
    return false
  }
  fn in_order() -> list<int> {
    out = []
    stack = []
    cur = self.root
    while cur != nil || stack.len > 0 {
      while cur != nil {
        stack.push(cur)
        cur = cur.left
      }
      cur = stack.pop()
      out.push(cur.value)
      cur = cur.right
    }
    return out
  }
  fn size() -> int { return self.count }
}',
'test "дерево поиска" { t = new BinarySearchTree()
  for x in [5, 3, 8, 1, 4, 8] { t.insert(x) }
  assert_eq(t.in_order(), [1, 3, 4, 5, 8])
  assert_true(t.contains(4))
  assert_eq(t.contains(7), false)
  assert_eq(t.size(), 5) }',
'Слева меньшее, справа большее: обход «левое — узел — правое» даёт упорядоченный список; повтор не вставляется.', 'kb'),

('min_heap', 'struct', 'c:heap', 'Куча (очередь с приоритетом)', 'куч heap приоритет', 'положить и взять наименьший — O(log n)', '',
'class MinHeap {
  items: list<int> = []
  fn push(x: int) {
    self.items.push(x)
    i = self.items.len - 1
    while i > 0 {
      parent = (i - 1) // 2
      if self.items[parent] <= self.items[i] { break }
      t = self.items[parent]
      self.items[parent] = self.items[i]
      self.items[i] = t
      i = parent
    }
  }
  fn pop() -> int {
    if self.items.empty { throw "куча пуста" }
    top = self.items[0]
    last = self.items.pop()
    if self.items.len > 0 {
      self.items[0] = last
      i = 0
      n = self.items.len
      while true {
        l = 2 * i + 1
        r = l + 1
        m = i
        if l < n && self.items[l] < self.items[m] { m = l }
        if r < n && self.items[r] < self.items[m] { m = r }
        if m == i { break }
        t = self.items[m]
        self.items[m] = self.items[i]
        self.items[i] = t
        i = m
      }
    }
    return top
  }
  fn peek() -> int {
    if self.items.empty { throw "куча пуста" }
    return self.items[0]
  }
  fn size() -> int { return self.items.len }
}',
'test "куча отдаёт по возрастанию" { h = new MinHeap()
  for x in [5, 1, 8, 3, 2] { h.push(x) }
  out = []
  while h.size() > 0 { out.push(h.pop()) }
  assert_eq(out, [1, 2, 3, 5, 8]) }',
'Дерево в массиве: потомки i — 2i+1 и 2i+2; новый поднимается, вершина после изъятия опускается.', 'kb'),

('graph', 'struct', 'c:graph', 'Граф (списки смежности)', 'граф вершин ребр смежн', 'добавить ребро — O(1)', 'bfs',
'class Graph {
  adj: map<str,list<str>> = {}
  fn add_node(name: str) {
    if !self.adj.has(name) { self.adj[name] = [] }
  }
  fn add_edge(a: str, b: str) {
    self.add_node(a)
    self.add_node(b)
    self.adj[a].push(b)
  }
  fn neighbors(name: str) -> list<str> {
    if self.adj.has(name) { return self.adj[name].copy() }
    return []
  }
  fn has_path(a: str, b: str) -> bool { return bfs(self.adj, a).has(b) }
}',
'test "граф: рёбра и путь" { g = new Graph()
  g.add_edge("a", "b")
  g.add_edge("b", "c")
  g.add_node("x")
  assert_eq(g.neighbors("a"), ["b"])
  assert_true(g.has_path("a", "c"))
  assert_eq(g.has_path("a", "x"), false) }',
'Таблица «вершина → соседи»; путь ищется обходом в ширину из библиотеки графов.', 'kb');
