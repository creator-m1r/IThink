-- Структуры данных, порция 2: префиксное дерево, система непересекающихся множеств, кэш LRU.
REPLACE INTO rc_code_entity (id, kind, name_ru, form, about_ru) VALUES
  ('c:trie', 'data', 'префиксное дерево', 'Trie', 'Дерево по буквам: путь от корня — слово; общие начала слов хранятся один раз. Подсказки ввода, словари.'),
  ('c:union_find', 'data', 'система непересекающихся множеств', 'UnionFind', 'Кто с кем в одной группе: объединить две группы и спросить «вместе ли» — почти за O(1) (сжатие путей и ранги).'),
  ('c:lru_cache', 'data', 'кэш LRU', 'LRUCache', 'Хранит ограниченное число последних значений; при переполнении выбрасывается давно не нужное.');
REPLACE INTO rc_code_rel (subj, rel, obj, note) VALUES
  ('c:trie', 'is_a', 'c:tree', NULL), ('c:trie', 'uses', 'c:map', 'буква → потомок'), ('c:union_find', 'is_a', 'c:data_structure', NULL),
  ('c:union_find', 'uses', 'c:list', 'родитель и ранг'), ('c:lru_cache', 'is_a', 'c:data_structure', NULL), ('c:lru_cache', 'uses', 'c:map', NULL),
  ('c:lru_cache', 'uses', 'c:list', 'порядок использования'), ('c:lru_cache', 'implements', 'c:cache', 'программный кэш');

REPLACE INTO rc_code_algo (id, kind, entity, title_ru, words, complexity, needs, body, tests, about_ru, status) VALUES
('trie', 'struct', 'c:trie', 'Префиксное дерево', 'префиксн trie бор подсказ', 'вставка и поиск — O(длина слова)', '',
'class TrieNode {
  children: map<str,TrieNode> = {}
  end: bool = false
}

class Trie {
  root: TrieNode = new TrieNode()
  count: int = 0
  fn insert(word: str) {
    cur = self.root
    for ch in word {
      if !cur.children.has(ch) { cur.children[ch] = new TrieNode() }
      cur = cur.children[ch]
    }
    if !cur.end {
      cur.end = true
      self.count += 1
    }
  }
  fn find(prefix: str) -> TrieNode? {
    cur = self.root
    for ch in prefix {
      if !cur.children.has(ch) { return nil }
      cur = cur.children[ch]
    }
    return cur
  }
  fn contains(word: str) -> bool {
    node = self.find(word)
    return node != nil && node.end
  }
  fn starts_with(prefix: str) -> bool { return self.find(prefix) != nil }
  fn size() -> int { return self.count }
}',
'test "префиксное дерево" { t = new Trie()
  t.insert("мир")
  t.insert("мираж")
  t.insert("мир")
  assert_true(t.contains("мир"))
  assert_eq(t.contains("ми"), false)
  assert_true(t.starts_with("мира"))
  assert_eq(t.starts_with("мы"), false)
  assert_eq(t.size(), 2) }',
'Узел — таблица «буква → потомок» и признак конца слова; повтор не считается.', 'kb'),

('union_find', 'struct', 'c:union_find', 'Система непересекающихся множеств', 'непересекающ множеств union find групп', 'почти O(1) на действие', '',
'class UnionFind {
  parent: list<int> = []
  rank: list<int> = []
  groups: int = 0
  fn init(n: int) {
    for i in 0..n {
      self.parent.push(i)
      self.rank.push(0)
    }
    self.groups = n
  }
  fn find(x: int) -> int {
    root = x
    while self.parent[root] != root { root = self.parent[root] }
    while self.parent[x] != root {
      up = self.parent[x]
      self.parent[x] = root
      x = up
    }
    return root
  }
  fn unite(a: int, b: int) -> bool {
    ra = self.find(a)
    rb = self.find(b)
    if ra == rb { return false }
    if self.rank[ra] < self.rank[rb] {
      self.parent[ra] = rb
    } else if self.rank[ra] > self.rank[rb] {
      self.parent[rb] = ra
    } else {
      self.parent[rb] = ra
      self.rank[ra] += 1
    }
    self.groups -= 1
    return true
  }
  fn connected(a: int, b: int) -> bool { return self.find(a) == self.find(b) }
  fn count() -> int { return self.groups }
}',
'test "группы" { u = new UnionFind(5)
  assert_true(u.unite(0, 1))
  assert_true(u.unite(3, 4))
  assert_eq(u.unite(1, 0), false)
  assert_true(u.connected(0, 1))
  assert_eq(u.connected(1, 3), false)
  assert_eq(u.count(), 3) }',
'Каждая группа — дерево; корень — её имя. Сжатие путей и объединение по рангу держат деревья низкими.', 'kb'),

('lru_cache', 'struct', 'c:lru_cache', 'Кэш LRU', 'кэш lru вытеснен', 'get и put — O(n) с порядком в списке, O(1) со связным списком', '',
'class LRUCache {
  capacity: int = 0
  order: list<str> = []
  data: map<str,int> = {}
  fn init(capacity: int) { self.capacity = capacity }
  fn touch(key: str) {
    i = self.order.index(key)
    self.order.remove(i)
    self.order.push(key)
  }
  fn get(key: str) -> int {
    if !self.data.has(key) { return -1 }
    self.touch(key)
    return self.data[key]
  }
  fn put(key: str, value: int) {
    if self.data.has(key) {
      self.touch(key)
    } else {
      if self.order.len == self.capacity {
        old = self.order.shift()
        self.data.del(old)
      }
      self.order.push(key)
    }
    self.data[key] = value
  }
  fn size() -> int { return self.order.len }
}',
'test "кэш вытесняет давнее" { c = new LRUCache(2)
  c.put("a", 1)
  c.put("b", 2)
  assert_eq(c.get("a"), 1)
  c.put("c", 3)
  assert_eq(c.get("b"), -1)
  assert_eq(c.get("c"), 3)
  assert_eq(c.size(), 2) }',
'Порядок использования — список: тронутый ключ уходит в конец, при переполнении выбрасывается первый.', 'kb');
