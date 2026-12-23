-- Архитектуры-варианты учёта записей (D-563m): выведены из ролей «records» инструментом Rita/tools/code/arch-variants.py.
-- Не править руками — менять шаблоны «records» и запускать инструмент заново.
DELETE FROM rc_code_part WHERE arch IN ('crud', 'hexagonal');
DELETE FROM rc_code_arch_probe WHERE arch IN ('crud', 'hexagonal');
REPLACE INTO rc_code_arch (id, entity, title_ru, about_ru) VALUES
  ('crud', 'c:architecture', 'Простой CRUD одним модулем', 'Модель, хранилище и действия — в одном модуле, командный интерфейс — отдельно. Для небольшой задачи (до четырёх действий без правил): меньше файлов, проще читать. Когда появятся правила и смена хранилища — перестроить в слоистую или порты и адаптеры.'),
  ('hexagonal', 'c:architecture', 'Порты и адаптеры', 'Ядро с правилами не знает, где лежат записи: хранилище и командная строка — адаптеры, подключаемые к ядру. Для задач, где хранилище или интерфейс будут меняться (файл → база → сеть).');

REPLACE INTO rc_code_part (arch, role, n, file, needs, entity, about_ru, body) VALUES
('crud', 'module', 1, '{{entity}}_app', '', 'c:layer.service', 'Модуль приложения: запись «{{label}}», хранилище в памяти и файле JSON и действия — вместе.', 'class {{Entity}} {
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

  # Строка базы: числа и признаки приходят числами — приводятся к типам полей.
  static fn from_row(r: map<str,any>) -> {{Entity}} {
    return new {{Entity}}(int(r["id"]), {{#fields}}{{from_row}}{{sep:, }}{{/fields}})
  }

  static fn less(a: {{Entity}}, b: {{Entity}}, field: str) -> bool {
    return a.to_map()[field] < b.to_map()[field]
  }

  fn describe() -> str {
    return "#" + str(self.id){{#fields}} + " | {{label}}: " + {{show}}{{/fields}}
  }
}

fn parse_bool(s: str) -> bool {
  t = s.trim().lower()
  return t == "да" || t == "true" || t == "1" || t == "yes"
}

fn bool_int(v: bool) -> int {
  if v { return 1 }
  return 0
}

fn yes_no(v: bool) -> str {
  if v { return "да" }
  return "нет"
}

class {{Entity}}Repository {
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

  fn update(item: {{Entity}}) { self.save() }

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
}

class {{Entity}}Service {
  repo: {{Entity}}Repository? = nil

  fn init(repo: {{Entity}}Repository) { self.repo = repo }

  fn add({{#fields}}{{name}}: {{type}}{{sep:, }}{{/fields}}) -> {{Entity}} {
    if {{key}}.trim() == "" { throw "пустое поле: {{key_label}}" }
    return self.repo.add(new {{Entity}}(0, {{#fields}}{{name}}{{sep:, }}{{/fields}}))
  }

  fn list_all() -> list<{{Entity}}> { return self.repo.list_all() }

  fn get(id: int) -> {{Entity}}? { return self.repo.get(id) }
{{?find}}
  fn find(text: str) -> list<{{Entity}}> {
    q = text.lower()
    out = []
    for it in self.repo.list_all() {
      if {{#text_fields}}it.{{name}}.lower().has(q){{sep: || }}{{/text_fields}} { out.push(it) }
    }
    return out
  }
{{/find}}{{?update}}
  fn update(id: int, field: str, raw: str) -> bool {
    it = self.repo.get(id)
    if it == nil { return false }
{{#fields}}    if field == "{{name}}" {
      it.{{name}} = {{parse}}
      self.repo.update(it)
      return true
    }
{{/fields}}    throw "нет поля " + field
  }
{{/update}}{{?flag}}
  fn mark(id: int, value: bool) -> bool {
    it = self.repo.get(id)
    if it == nil { return false }
    it.{{flag}} = value
    self.repo.update(it)
    return true
  }
{{/flag}}{{?sort}}
  # Сортировка вставками из библиотеки (insertion_sort): устойчива — записи с равным полем не меняют порядок.
  fn sorted_by(field: str) -> list<{{Entity}}> {
    items = self.repo.list_all()
    for i in 1..items.len {
      cur = items[i]
      j = i - 1
      while j >= 0 && {{Entity}}.less(cur, items[j], field) {
        items[j + 1] = items[j]
        j -= 1
      }
      items[j + 1] = cur
    }
    return items
  }
{{/sort}}
  fn remove(id: int) -> bool { return self.repo.remove(id) }
}'),
('crud', 'cli', 2, 'main', '{{entity}}_app:parse_bool,{{Entity}}Repository,{{Entity}}Service', 'c:layer.cli', 'Командный интерфейс: команды человека → действия службы → ответ текстом.', 'fn parse_pairs(items: list<str>) -> map<str,str> {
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
  print("{{title}}. Команды:")
  print("  add {{#fields}}{{name}}=…{{sep: }}{{/fields}}  — добавить ({{#fields}}{{name}} — {{label}}{{sep:, }}{{/fields}})")
  print("  list  — все записи"){{?find}}
  print("  find <текст>  — найти"){{/find}}{{?update}}
  print("  set <номер> <поле> <значение>  — изменить поле"){{/update}}{{?flag}}
  print("  done <номер> | undone <номер>  — отметить {{flag_label}}"){{/flag}}{{?sort}}
  print("  sort <поле>  — по порядку поля"){{/sort}}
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
  } else if cmd == "list" {
    for it in service.list_all() { print(it.describe()) }
  }{{?find}} else if cmd == "find" && args.len > 1 {
    for it in service.find(args[1]) { print(it.describe()) }
  }{{/find}}{{?update}} else if cmd == "set" && args.len > 3 {
    if service.update(int(args[1]), args[2], args[3]) { print("изменено") } else { print("нет записи " + args[1]) }
  }{{/update}}{{?flag}} else if (cmd == "done" || cmd == "undone") && args.len > 1 {
    if service.mark(int(args[1]), cmd == "done") { print("отмечено") } else { print("нет записи " + args[1]) }
  }{{/flag}}{{?sort}} else if cmd == "sort" && args.len > 1 {
    for it in service.sorted_by(args[1]) { print(it.describe()) }
  }{{/sort}} else if cmd == "remove" && args.len > 1 {
    if service.remove(int(args[1])) { print("удалено") } else { print("нет записи " + args[1]) }
  } else {
    print_help()
  }
}'),
('crud', 'tests', 3, '{{entity}}_app', '', 'c:test', 'Тесты службы: каждое действие проверяется на временном хранилище.', 'test "добавление и список" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  b = s.add({{#fields}}{{sample2}}{{sep:, }}{{/fields}})
  assert_eq(s.list_all().len, 2)
  assert_eq(a.id, 1)
  assert_eq(b.id, 2)
}

{{?find}}
test "поиск без учёта регистра" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  s.add({{#fields}}{{sample2}}{{sep:, }}{{/fields}})
  assert_eq(s.find("альф").len, 1)
  assert_eq(s.find("нет такого").len, 0)
}
{{/find}}{{?update}}
test "изменение поля" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  assert_true(s.update(a.id, "{{key}}", "Гамма"))
  assert_eq(s.get(a.id).{{key}}, "Гамма")
  assert_eq(s.update(99, "{{key}}", "x"), false)
}
{{/update}}{{?flag}}
test "отметка {{flag_label}}" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  assert_true(s.mark(a.id, true))
  assert_eq(s.get(a.id).{{flag}}, true)
}
{{/flag}}{{?sort}}
test "упорядочение по полю" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  s.add({{#fields}}{{sample2}}{{sep:, }}{{/fields}})
  assert_eq(s.sorted_by("{{sort_field}}")[0].id, {{sort_first}})
}
{{/sort}}
test "удаление" {
  s = new {{Entity}}Service(new {{Entity}}Repository(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  assert_true(s.remove(a.id))
  assert_eq(s.list_all().len, 0)
  assert_eq(s.remove(a.id), false)
}

test "хранение в файле переживает перезапуск" {
  path = "{{test_store}}"
  if file_exists(path) { remove_file(path) }
  s = new {{Entity}}Service(new {{Entity}}Repository(path))
  s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  again = new {{Entity}}Service(new {{Entity}}Repository(path))
  assert_eq(again.list_all().len, 1)
  assert_eq(again.list_all()[0].{{key}}, {{key_sample}})
  remove_file(path)
}'),
('hexagonal', 'model', 1, '{{entity}}', '', 'c:layer.model', 'Модель: запись «{{label}}» — поля и перевод в таблицу и обратно.', 'class {{Entity}} {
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

  # Строка базы: числа и признаки приходят числами — приводятся к типам полей.
  static fn from_row(r: map<str,any>) -> {{Entity}} {
    return new {{Entity}}(int(r["id"]), {{#fields}}{{from_row}}{{sep:, }}{{/fields}})
  }

  static fn less(a: {{Entity}}, b: {{Entity}}, field: str) -> bool {
    return a.to_map()[field] < b.to_map()[field]
  }

  fn describe() -> str {
    return "#" + str(self.id){{#fields}} + " | {{label}}: " + {{show}}{{/fields}}
  }
}

fn parse_bool(s: str) -> bool {
  t = s.trim().lower()
  return t == "да" || t == "true" || t == "1" || t == "yes"
}

fn bool_int(v: bool) -> int {
  if v { return 1 }
  return 0
}

fn yes_no(v: bool) -> str {
  if v { return "да" }
  return "нет"
}'),
('hexagonal', 'store_adapter', 2, '{{entity}}_store_adapter', '{{entity}}:{{Entity}}', 'c:layer.repository', 'Адаптер хранилища (исходящий порт): записи в памяти и файле JSON; ядро о нём не знает.', 'class {{Entity}}StoreAdapter {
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

  fn update(item: {{Entity}}) { self.save() }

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
('hexagonal', 'core', 3, '{{entity}}_core', '{{entity}}:{{Entity}},parse_bool {{entity}}_store_adapter:{{Entity}}StoreAdapter', 'c:layer.service', 'Ядро: правила и действия над записями; хранилище приходит снаружи через порт.', 'class {{Entity}}Core {
  store: {{Entity}}StoreAdapter? = nil

  fn init(store: {{Entity}}StoreAdapter) { self.store = store }

  fn add({{#fields}}{{name}}: {{type}}{{sep:, }}{{/fields}}) -> {{Entity}} {
    if {{key}}.trim() == "" { throw "пустое поле: {{key_label}}" }
    return self.store.add(new {{Entity}}(0, {{#fields}}{{name}}{{sep:, }}{{/fields}}))
  }

  fn list_all() -> list<{{Entity}}> { return self.store.list_all() }

  fn get(id: int) -> {{Entity}}? { return self.store.get(id) }
{{?find}}
  fn find(text: str) -> list<{{Entity}}> {
    q = text.lower()
    out = []
    for it in self.store.list_all() {
      if {{#text_fields}}it.{{name}}.lower().has(q){{sep: || }}{{/text_fields}} { out.push(it) }
    }
    return out
  }
{{/find}}{{?update}}
  fn update(id: int, field: str, raw: str) -> bool {
    it = self.store.get(id)
    if it == nil { return false }
{{#fields}}    if field == "{{name}}" {
      it.{{name}} = {{parse}}
      self.store.update(it)
      return true
    }
{{/fields}}    throw "нет поля " + field
  }
{{/update}}{{?flag}}
  fn mark(id: int, value: bool) -> bool {
    it = self.store.get(id)
    if it == nil { return false }
    it.{{flag}} = value
    self.store.update(it)
    return true
  }
{{/flag}}{{?sort}}
  # Сортировка вставками из библиотеки (insertion_sort): устойчива — записи с равным полем не меняют порядок.
  fn sorted_by(field: str) -> list<{{Entity}}> {
    items = self.store.list_all()
    for i in 1..items.len {
      cur = items[i]
      j = i - 1
      while j >= 0 && {{Entity}}.less(cur, items[j], field) {
        items[j + 1] = items[j]
        j -= 1
      }
      items[j + 1] = cur
    }
    return items
  }
{{/sort}}
  fn remove(id: int) -> bool { return self.store.remove(id) }
}'),
('hexagonal', 'cli', 4, 'main', '{{entity}}:parse_bool {{entity}}_store_adapter:{{Entity}}StoreAdapter {{entity}}_core:{{Entity}}Core', 'c:layer.cli', 'Входной адаптер: командная строка → действия ядра → ответ текстом.', 'fn parse_pairs(items: list<str>) -> map<str,str> {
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
  print("{{title}}. Команды:")
  print("  add {{#fields}}{{name}}=…{{sep: }}{{/fields}}  — добавить ({{#fields}}{{name}} — {{label}}{{sep:, }}{{/fields}})")
  print("  list  — все записи"){{?find}}
  print("  find <текст>  — найти"){{/find}}{{?update}}
  print("  set <номер> <поле> <значение>  — изменить поле"){{/update}}{{?flag}}
  print("  done <номер> | undone <номер>  — отметить {{flag_label}}"){{/flag}}{{?sort}}
  print("  sort <поле>  — по порядку поля"){{/sort}}
  print("  remove <номер>  — удалить")
}

fn main(args: list<str>) {
  service = new {{Entity}}Core(new {{Entity}}StoreAdapter("{{store}}"))
  if args.len == 0 {
    print_help()
    return
  }
  cmd = args[0]
  if cmd == "add" {
    values = parse_pairs(args.slice(1, args.len))
    item = service.add({{#fields}}{{parse_arg}}{{sep:, }}{{/fields}})
    print("добавлено: " + item.describe())
  } else if cmd == "list" {
    for it in service.list_all() { print(it.describe()) }
  }{{?find}} else if cmd == "find" && args.len > 1 {
    for it in service.find(args[1]) { print(it.describe()) }
  }{{/find}}{{?update}} else if cmd == "set" && args.len > 3 {
    if service.update(int(args[1]), args[2], args[3]) { print("изменено") } else { print("нет записи " + args[1]) }
  }{{/update}}{{?flag}} else if (cmd == "done" || cmd == "undone") && args.len > 1 {
    if service.mark(int(args[1]), cmd == "done") { print("отмечено") } else { print("нет записи " + args[1]) }
  }{{/flag}}{{?sort}} else if cmd == "sort" && args.len > 1 {
    for it in service.sorted_by(args[1]) { print(it.describe()) }
  }{{/sort}} else if cmd == "remove" && args.len > 1 {
    if service.remove(int(args[1])) { print("удалено") } else { print("нет записи " + args[1]) }
  } else {
    print_help()
  }
}'),
('hexagonal', 'tests', 5, '{{entity}}_core', '', 'c:test', 'Тесты ядра на временном адаптере хранилища.', 'test "добавление и список" {
  s = new {{Entity}}Core(new {{Entity}}StoreAdapter(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  b = s.add({{#fields}}{{sample2}}{{sep:, }}{{/fields}})
  assert_eq(s.list_all().len, 2)
  assert_eq(a.id, 1)
  assert_eq(b.id, 2)
}

{{?find}}
test "поиск без учёта регистра" {
  s = new {{Entity}}Core(new {{Entity}}StoreAdapter(""))
  s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  s.add({{#fields}}{{sample2}}{{sep:, }}{{/fields}})
  assert_eq(s.find("альф").len, 1)
  assert_eq(s.find("нет такого").len, 0)
}
{{/find}}{{?update}}
test "изменение поля" {
  s = new {{Entity}}Core(new {{Entity}}StoreAdapter(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  assert_true(s.update(a.id, "{{key}}", "Гамма"))
  assert_eq(s.get(a.id).{{key}}, "Гамма")
  assert_eq(s.update(99, "{{key}}", "x"), false)
}
{{/update}}{{?flag}}
test "отметка {{flag_label}}" {
  s = new {{Entity}}Core(new {{Entity}}StoreAdapter(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  assert_true(s.mark(a.id, true))
  assert_eq(s.get(a.id).{{flag}}, true)
}
{{/flag}}{{?sort}}
test "упорядочение по полю" {
  s = new {{Entity}}Core(new {{Entity}}StoreAdapter(""))
  s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  s.add({{#fields}}{{sample2}}{{sep:, }}{{/fields}})
  assert_eq(s.sorted_by("{{sort_field}}")[0].id, {{sort_first}})
}
{{/sort}}
test "удаление" {
  s = new {{Entity}}Core(new {{Entity}}StoreAdapter(""))
  a = s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  assert_true(s.remove(a.id))
  assert_eq(s.list_all().len, 0)
  assert_eq(s.remove(a.id), false)
}

test "хранение в файле переживает перезапуск" {
  path = "{{test_store}}"
  if file_exists(path) { remove_file(path) }
  s = new {{Entity}}Core(new {{Entity}}StoreAdapter(path))
  s.add({{#fields}}{{sample1}}{{sep:, }}{{/fields}})
  again = new {{Entity}}Core(new {{Entity}}StoreAdapter(path))
  assert_eq(again.list_all().len, 1)
  assert_eq(again.list_all()[0].{{key}}, {{key_sample}})
  remove_file(path)
}');

REPLACE INTO rc_code_word (stem, kind, target, type, weight, source, label) VALUES
  ('одним модул', 'arch', 'crud', NULL, 10, 'kb', 'одним модулем'), ('одном файл', 'arch', 'crud', NULL, 10, 'kb', 'в одном файле'),
  ('crud', 'arch', 'crud', NULL, 10, 'kb', 'CRUD'), ('круд', 'arch', 'crud', NULL, 10, 'kb', 'CRUD'), ('прост', 'arch', 'crud', NULL, 4, 'kb', 'простой'),
  ('порт', 'arch', 'hexagonal', NULL, 10, 'kb', 'порты'), ('адаптер', 'arch', 'hexagonal', NULL, 10, 'kb', 'адаптеры'),
  ('гексагон', 'arch', 'hexagonal', NULL, 10, 'kb', 'гексагональная'), ('hexagonal', 'arch', 'hexagonal', NULL, 10, 'kb', 'hexagonal'),
  ('слоист', 'arch', 'records', NULL, 10, 'kb', 'слоистая'), ('слоям', 'arch', 'records', NULL, 8, 'kb', 'по слоям');

REPLACE INTO rc_code_rule (id, n, cond, decide, reason_ru) VALUES
  ('hexagonal', 26, 'arch:hexagonal entity', 'arch=hexagonal', 'Просят порты и адаптеры — ядро с правилами отдельно, хранилище и командная строка подключаются адаптерами: их можно менять, не трогая ядро.'),
  ('crud', 27, 'arch:crud entity !arch:hexagonal', 'arch=crud', 'Просят простой CRUD — модель, хранилище и действия в одном модуле: для небольшой задачи меньше файлов.');

REPLACE INTO rc_code_arch_probe (arch, n, request, langs) VALUES
  ('crud', 1, 'простой учёт книг одним модулем: название, автор', 'python,javascript,php'),
  ('hexagonal', 1, 'учёт книг на портах и адаптерах: название, автор, прочитана', 'python,javascript,php');

