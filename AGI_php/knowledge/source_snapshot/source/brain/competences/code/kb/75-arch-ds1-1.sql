-- Архитектура «очередь с приоритетом» (D-295r, задание конвейера ds1-1).
-- Записи с важностью и сроком: добавить, взять следующую (самая важная; при равной важности — раньше добавленная),
-- посмотреть очередь, удалить. Части — те же слои, что у учёта записей, но служба хранит правила очереди.
DELETE FROM rc_code_part WHERE arch = 'queue';
DELETE FROM rc_code_arch_probe WHERE arch = 'queue';
DELETE FROM rc_code_arch WHERE id = 'queue';
DELETE FROM rc_code_rule WHERE id = 'queue';
DELETE FROM rc_code_word WHERE (stem = 'очеред' AND kind = 'arch' AND target = 'queue')
  OR (stem = 'важн' AND kind = 'field' AND target = 'priority')
  OR (stem IN ('взят', 'доста', 'извлеч') AND kind = 'op' AND target = 'take')
  OR (stem = 'следующ' AND kind = 'op' AND target = 'next');

REPLACE INTO rc_code_arch (id, entity, title_ru, about_ru) VALUES
  ('queue', 'c:architecture', 'Очередь с приоритетом: записи с важностью и сроком',
   'Записи ждут своей очереди: у каждой важность и срок. Взять следующую — значит взять самую важную; если важность равна, берётся та, что добавлена раньше. Слои те же, что у учёта записей, но служба добавляет правила порядка, запрет пустого названия и границы пустой очереди.');

REPLACE INTO rc_code_part (arch, role, n, file, needs, entity, about_ru, body) VALUES
('queue', 'model', 1, '{{entity}}', '', 'c:layer.model', 'Модель: запись «{{label}}» — номер, поля и перевод в таблицу и обратно.',
'class {{Entity}} {
  id: int = 0
{{#fields}}  {{name}}: {{type}} = {{default}}
{{/fields}}
  fn init(id: int, {{#fields}}{{name}}: {{type}}{{sep:, }}{{/fields}}) {
    self.id = id
{{#fields}}    self.{{name}} = {{name}}
{{/fields}}  }

  fn to_map() -> map<str,any> {
    return {"id": self.id, {{#fields}}"{{name}}": self.{{name}}{{sep:, }}{{/fields}}}
  }

  static fn from_map(m: map<str,any>) -> {{Entity}} {
    return new {{Entity}}(m["id"], {{#fields}}m["{{name}}"]{{sep:, }}{{/fields}})
  }

  fn describe() -> str {
    return "#" + str(self.id){{#fields}} + " | {{label}}: " + {{show}}{{/fields}}
  }
}'),

('queue', 'repository', 2, '{{entity}}_repository', '{{entity}}:{{Entity}}', 'c:layer.repository', 'Хранилище: записи в памяти и в файле JSON (если путь задан); номера выдаются по порядку добавления.',
'class {{Entity}}Repository {
  items: list<{{Entity}}> = []
  next_id: int = 1
  path: str = ""

  fn init(path: str) {
    self.path = path
    self.load()
  }

  fn load() {
    if self.path == "" || !file_exists(self.path) { return }
    data = json_decode(read_text(self.path))
    for m in data["items"] { self.items.push({{Entity}}.from_map(m)) }
    self.next_id = data["next_id"]
  }

  fn save() {
    if self.path == "" { return }
    rows = []
    for it in self.items { rows.push(it.to_map()) }
    write_text(self.path, json_encode({"next_id": self.next_id, "items": rows}))
  }

  fn add(item: {{Entity}}) -> {{Entity}} {
    item.id = self.next_id
    self.next_id += 1
    self.items.push(item)
    self.save()
    return item
  }

  fn list_all() -> list<{{Entity}}> { return self.items.copy() }

  fn get(id: int) -> {{Entity}}? {
    for it in self.items {
      if it.id == id { return it }
    }
    return nil
  }

  fn remove(id: int) -> bool {
    for i in 0..self.items.len {
      if self.items[i].id == id {
        self.items.remove(i)
        self.save()
        return true
      }
    }
    return false
  }
}'),

('queue', 'service', 3, '{{entity}}_service', '{{entity}}:{{Entity}} {{entity}}_repository:{{Entity}}Repository', 'c:layer.service', 'Служба: правила очереди — пустое название не принимается, следующая берётся по важности, при равенстве по порядку добавления, пустая очередь отвечает nil.',
'class {{Entity}}Service {
  repo: {{Entity}}Repository? = nil

  fn init(repo: {{Entity}}Repository) { self.repo = repo }

  fn add({{#fields}}{{name}}: {{type}}{{sep:, }}{{/fields}}) -> {{Entity}} {
    if {{key}}.trim() == "" { throw "пустое поле: {{key_label}}" }
    return self.repo.add(new {{Entity}}(0, {{#fields}}{{name}}{{sep:, }}{{/fields}}))
  }

  fn size() -> int { return self.repo.list_all().len }

  fn peek() -> {{Entity}}? { return self.best() }

  fn take_next() -> {{Entity}} {
    best = self.best()
    if best == nil { throw "очередь пуста" }
    self.repo.remove(best.id)
    return best
  }

  fn best() -> {{Entity}}? {
    items = self.repo.list_all()
    if items.empty { return nil }
    best = items[0]
    for i in 1..items.len {
      it = items[i]
      if it.priority > best.priority { best = it }
      else if it.priority == best.priority && it.id < best.id { best = it }
    }
    return best
  }

  fn before(a: {{Entity}}, b: {{Entity}}) -> bool {
    if a.priority != b.priority { return a.priority > b.priority }
    return a.id < b.id
  }

  fn list_ordered() -> list<{{Entity}}> {
    items = self.repo.list_all()
    for i in 1..items.len {
      cur = items[i]
      j = i - 1
      while j >= 0 && self.before(cur, items[j]) {
        items[j + 1] = items[j]
        j -= 1
      }
      items[j + 1] = cur
    }
    return items
  }

  fn list_all() -> list<{{Entity}}> { return self.list_ordered() }

  fn get(id: int) -> {{Entity}}? { return self.repo.get(id) }

  fn remove(id: int) -> bool { return self.repo.remove(id) }
}'),

('queue', 'cli', 4, 'main', '{{entity}}:{{Entity}} {{entity}}_repository:{{Entity}}Repository {{entity}}_service:{{Entity}}Service', 'c:layer.cli', 'Командный интерфейс: добавить, взять следующую, посмотреть следующую, показать очередь, удалить.',
'fn parse_pairs(items: list<str>) -> map<str,str> {
  out = {}
  for a in items {
    p = a.index("=")
    if p > 0 { out[a.slice(0, p)] = a.slice(p + 1, a.len) }
  }
  return out
}

fn pick(values: map<str,str>, key: str, fallback: str) -> str {
  if values.has(key) { return values[key] }
  return fallback
}

fn print_help() {
  print("{{title}}. Очередь с приоритетом: сначала самая важная, при равенстве — раньше добавленная.")
  print("  add {{#fields}}{{name}}=…{{sep: }}{{/fields}}  — добавить ({{#fields}}{{name}} — {{label}}{{sep:, }}{{/fields}})")
  print("  next  — взять следующую")
  print("  peek  — посмотреть следующую")
  print("  list  — очередь по порядку")
  print("  remove <номер>  — удалить")
}

fn main(args: list<str>) {
  service = new {{Entity}}Service(new {{Entity}}Repository("{{store}}"))
  if args.len == 0 {
    print_help()
    return
  }
  cmd = args[0]
  if cmd == "add" {
    values = parse_pairs(args.slice(1, args.len))
    item = service.add({{#fields}}{{parse_arg}}{{sep:, }}{{/fields}})
    print("добавлено: " + item.describe())
  } else if cmd == "next" || cmd == "take" {
    if service.size() == 0 { print("очередь пуста") } else {
      item = service.take_next()
      print("взято: " + item.describe())
    }
  } else if cmd == "peek" {
    item = service.peek()
    if item == nil { print("очередь пуста") } else { print("следующая: " + item.describe()) }
  } else if cmd == "list" {
    for it in service.list_all() { print(it.describe()) }
  } else if cmd == "remove" && args.len > 1 {
    if service.remove(int(args[1])) { print("удалено") } else { print("нет записи " + args[1]) }
  } else {
    print_help()
  }
}'),

('queue', 'tests', 5, '{{entity}}_service', '', 'c:test', 'Тесты правил очереди: порядок по важности, равенство важности по времени добавления, взятие убирает запись, пустая очередь, удаление, сохранение в файле.',
'test "важность выше — берётся раньше" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  a = s.add({{#fields}}{{sample2}}{{sep:, }}{{/fields}})
  b = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  assert_eq(s.list_all().len, 2)
  assert_eq(s.list_all()[0].id, b.id)
  assert_eq(s.peek().id, b.id)
}

test "при равной важности — раньше добавленная" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  b = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  assert_eq(s.peek().id, a.id)
  assert_eq(s.take_next().id, a.id)
  assert_eq(s.peek().id, b.id)
}

test "взятая запись уходит из очереди" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  taken = s.take_next()
  assert_eq(taken.id, a.id)
  assert_eq(s.size(), 0)
  assert_eq(s.peek(), nil)
}

test "пустая очередь" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  assert_eq(s.size(), 0)
  assert_eq(s.peek(), nil)
}

test "удаление по номеру" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  assert_true(s.remove(a.id))
  assert_eq(s.size(), 0)
  assert_eq(s.remove(a.id), false)
}

test "очередь переживает перезапуск" {
  path = "{{test_store}}"
  if file_exists(path) { remove_file(path) }
  s = new {{Entity}}Service(new {{Entity}}Repository(path))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  again = new {{Entity}}Service(new {{Entity}}Repository(path))
  assert_eq(again.size(), 1)
  assert_eq(again.peek().id, a.id)
  remove_file(path)
}');

REPLACE INTO rc_code_word (stem, kind, target, type, weight, source, label) VALUES
  ('очеред', 'arch', 'queue', NULL, 10, 'kb', 'очередь'),
  ('важн', 'field', 'priority', 'int', 10, 'kb', 'важность'),
  ('взят', 'op', 'take', NULL, 10, 'kb', 'взять'),
  ('доста', 'op', 'take', NULL, 9, 'kb', 'достать'),
  ('извлеч', 'op', 'take', NULL, 9, 'kb', 'извлечь'),
  ('следующ', 'op', 'next', NULL, 8, 'kb', 'следующая');

REPLACE INTO rc_code_rule (id, n, cond, decide, reason_ru) VALUES
  ('queue', 25, 'arch:queue entity', 'arch=queue field+=priority:int:важность',
   'Просят очередь с приоритетом — записи ждут порядка: берётся самая важная, а при равной важности та, что добавлена раньше. Важность — числовое поле priority, если его не назвали, добавляю его.');

REPLACE INTO rc_code_arch_probe (arch, n, request, langs) VALUES
  ('queue', 1, 'очередь задач: название, важность, срок; взять следующую', 'python,javascript,php'),
  ('queue', 2, 'очередь заказов: важность, срок; достать самую важную', 'python,javascript,php'),
  ('queue', 3, 'очередь событий: название, срок, приоритет; извлечь следующее', 'python,javascript,php');
