#!/usr/bin/env python3
"""Архитектуры-варианты учёта записей (D-563m): из ролей «записи» (модель, хранилище, служба, командный интерфейс, тесты)
строятся другие архитектуры той же модели сущностей — перестроение одной командой.

  python3 Rita/tools/code/arch-variants.py Rita/var/brain.sqlite > Rita/brain/competences/code/kb/76-arch-variants.sql

crud — простой CRUD одним модулем (модель, хранилище и действия в одном файле) для небольших задач;
hexagonal — порты и адаптеры: ядро ({{Entity}}Core) не знает о хранилище, хранилище — адаптер ({{Entity}}StoreAdapter),
командная строка — входной адаптер. Шаблоны выводятся детерминированно (переименование ролей), поэтому повторяют все
возможности учёта записей (поля, поиск, правка, отметка) и проверяются теми же тестами.
"""
import re, sqlite3, sys
db = sqlite3.connect(sys.argv[1])
rows = {r[0]: r for r in db.execute("SELECT role, n, file, needs, entity, about_ru, body FROM rc_code_part WHERE arch = 'records' AND role IN ('model','repository','service','cli','tests')")}
q = lambda s: "'" + (s or '').replace("'", "''") + "'"
out = ["-- Архитектуры-варианты учёта записей (D-563m): выведены из ролей «records» инструментом Rita/tools/code/arch-variants.py.",
       "-- Не править руками — менять шаблоны «records» и запускать инструмент заново.",
       "DELETE FROM rc_code_part WHERE arch IN ('crud', 'hexagonal');",
       "DELETE FROM rc_code_arch_probe WHERE arch IN ('crud', 'hexagonal');",
       "REPLACE INTO rc_code_arch (id, entity, title_ru, about_ru) VALUES",
       "  ('crud', 'c:architecture', 'Простой CRUD одним модулем', 'Модель, хранилище и действия — в одном модуле, командный интерфейс — отдельно. Для небольшой задачи (до четырёх действий без правил): меньше файлов, проще читать. Когда появятся правила и смена хранилища — перестроить в слоистую или порты и адаптеры.'),",
       "  ('hexagonal', 'c:architecture', 'Порты и адаптеры', 'Ядро с правилами не знает, где лежат записи: хранилище и командная строка — адаптеры, подключаемые к ядру. Для задач, где хранилище или интерфейс будут меняться (файл → база → сеть).');",
       ""]
parts = []
# crud: одно «приложение» из модели, хранилища и службы.
app = '\n\n'.join(rows[r][6] for r in ('model', 'repository', 'service'))
parts.append(('crud', 'module', 1, '{{entity}}_app', '', 'c:layer.service', 'Модуль приложения: запись «{{label}}», хранилище в памяти и файле JSON и действия — вместе.', app))
cli = rows['cli']
parts.append(('crud', 'cli', 2, 'main', '{{entity}}_app:parse_bool,{{Entity}}Repository,{{Entity}}Service', 'c:layer.cli', cli[5], cli[6]))
t = rows['tests']
parts.append(('crud', 'tests', 3, '{{entity}}_app', '', 'c:test', t[5], t[6]))
# hexagonal: переименование ролей.
def hexa(s):
    s = s.replace('{{Entity}}Repository', '{{Entity}}StoreAdapter').replace('{{Entity}}Service', '{{Entity}}Core')
    s = s.replace('{{entity}}_repository', '{{entity}}_store_adapter').replace('{{entity}}_service', '{{entity}}_core')
    return re.sub(r'\brepo\b', 'store', s)
names = {'model': ('model', 'Модель: запись «{{label}}» — поля и перевод в таблицу и обратно.'),
         'repository': ('store_adapter', 'Адаптер хранилища (исходящий порт): записи в памяти и файле JSON; ядро о нём не знает.'),
         'service': ('core', 'Ядро: правила и действия над записями; хранилище приходит снаружи через порт.'),
         'cli': ('cli', 'Входной адаптер: командная строка → действия ядра → ответ текстом.'),
         'tests': ('tests', 'Тесты ядра на временном адаптере хранилища.')}
for role in ('model', 'repository', 'service', 'cli', 'tests'):
    r = rows[role]
    parts.append(('hexagonal', names[role][0], r[1], hexa(r[2]), hexa(r[3]), r[4], names[role][1], hexa(r[6])))
out.append("REPLACE INTO rc_code_part (arch, role, n, file, needs, entity, about_ru, body) VALUES")
out.append(',\n'.join('(' + ', '.join([q(p[0]), q(p[1]), str(p[2]), q(p[3]), q(p[4]), q(p[5]), q(p[6]), q(p[7])]) + ')' for p in parts) + ';')
out += ["",
"REPLACE INTO rc_code_word (stem, kind, target, type, weight, source, label) VALUES",
"  ('одним модул', 'arch', 'crud', NULL, 10, 'kb', 'одним модулем'), ('одном файл', 'arch', 'crud', NULL, 10, 'kb', 'в одном файле'),",
"  ('crud', 'arch', 'crud', NULL, 10, 'kb', 'CRUD'), ('круд', 'arch', 'crud', NULL, 10, 'kb', 'CRUD'), ('прост', 'arch', 'crud', NULL, 4, 'kb', 'простой'),",
"  ('порт', 'arch', 'hexagonal', NULL, 10, 'kb', 'порты'), ('адаптер', 'arch', 'hexagonal', NULL, 10, 'kb', 'адаптеры'),",
"  ('гексагон', 'arch', 'hexagonal', NULL, 10, 'kb', 'гексагональная'), ('hexagonal', 'arch', 'hexagonal', NULL, 10, 'kb', 'hexagonal'),",
"  ('слоист', 'arch', 'records', NULL, 10, 'kb', 'слоистая'), ('слоям', 'arch', 'records', NULL, 8, 'kb', 'по слоям');",
"",
"REPLACE INTO rc_code_rule (id, n, cond, decide, reason_ru) VALUES",
"  ('hexagonal', 26, 'arch:hexagonal entity', 'arch=hexagonal', 'Просят порты и адаптеры — ядро с правилами отдельно, хранилище и командная строка подключаются адаптерами: их можно менять, не трогая ядро.'),",
"  ('crud', 27, 'arch:crud entity !arch:hexagonal', 'arch=crud', 'Просят простой CRUD — модель, хранилище и действия в одном модуле: для небольшой задачи меньше файлов.');",
"",
"REPLACE INTO rc_code_arch_probe (arch, n, request, langs) VALUES",
"  ('crud', 1, 'простой учёт книг одним модулем: название, автор', 'python,javascript,php'),",
"  ('hexagonal', 1, 'учёт книг на портах и адаптерах: название, автор, прочитана', 'python,javascript,php');",
""]
print('\n'.join(out))
