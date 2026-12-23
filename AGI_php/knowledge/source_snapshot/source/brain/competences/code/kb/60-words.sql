-- Словарь понимания просьбы о программе: основа слова → смысл. Основа сравнивается с началом слова просьбы, поэтому
-- «книг» узнаёт «книга», «книги», «книгами». Запасной словарь имён — rcx_word наследия RCX (русское слово →
-- английское имя). Новое слово человек учит командой `php Rita/tools/code.php teach <слово> <имя> [тип]` (source human).
-- Устаревшая широкая основа даты заменена точными формами; исходная строка и сомнение сохранены в карантине.
DELETE FROM rc_code_word WHERE stem = 'дат' AND kind = 'field' AND target = 'date' AND source = 'kb';
REPLACE INTO rc_code_word (stem, kind, target, type, weight, source) VALUES
  -- Основа с «=» на конце — только целое слово («вес=» — не «весь»); из двух слов — подряд идущие слова.
  -- языки
  ('python', 'lang', 'python', NULL, 10, 'kb'), ('питон', 'lang', 'python', NULL, 10, 'kb'), ('пайтон', 'lang', 'python', NULL, 10, 'kb'),
  ('javascript', 'lang', 'javascript', NULL, 10, 'kb'), ('джаваскрипт', 'lang', 'javascript', NULL, 10, 'kb'), ('js=', 'lang', 'javascript', NULL, 10, 'kb'),
  ('node=', 'lang', 'javascript', NULL, 8, 'kb'), ('nodejs', 'lang', 'javascript', NULL, 8, 'kb'), ('яваскрипт', 'lang', 'javascript', NULL, 10, 'kb'),
  ('php', 'lang', 'php', NULL, 10, 'kb'), ('пхп', 'lang', 'php', NULL, 10, 'kb'), ('пэхапэ', 'lang', 'php', NULL, 10, 'kb'),
  ('всех язык', 'lang', '*', NULL, 10, 'kb'), ('трёх язык', 'lang', '*', NULL, 10, 'kb'), ('трех язык', 'lang', '*', NULL, 10, 'kb'),
  -- вид проекта
  ('учёт', 'arch', 'records', NULL, 10, 'kb'), ('учет', 'arch', 'records', NULL, 10, 'kb'), ('каталог', 'arch', 'records', NULL, 8, 'kb'),
  ('менеджер', 'arch', 'records', NULL, 8, 'kb'), ('журнал', 'arch', 'records', NULL, 6, 'kb'), ('реестр', 'arch', 'records', NULL, 8, 'kb'),
  ('картотек', 'arch', 'records', NULL, 8, 'kb'), ('трекер', 'arch', 'records', NULL, 8, 'kb'), ('органайзер', 'arch', 'records', NULL, 8, 'kb'),
  ('записн', 'arch', 'records', NULL, 8, 'kb'), ('ежедневник', 'arch', 'records', NULL, 8, 'kb'), ('список дел', 'arch', 'records', NULL, 10, 'kb'),
  ('библиотек алгоритм', 'arch', 'library', NULL, 10, 'kb'), ('набор алгоритм', 'arch', 'library', NULL, 10, 'kb'),
  ('все', 'all', '*', NULL, 5, 'kb'), ('всё', 'all', '*', NULL, 5, 'kb'), ('основн', 'all', '*', NULL, 5, 'kb'), ('библиотек', 'all', '*', NULL, 3, 'kb'),
  -- семейства алгоритмов: слово без названия алгоритма
  ('сортиров', 'family', 'sort', NULL, 10, 'kb'), ('сортир', 'family', 'sort', NULL, 10, 'kb'), ('отсортир', 'family', 'sort', NULL, 10, 'kb'), ('упорядоч', 'family', 'sort', NULL, 6, 'kb'), ('поиск', 'family', 'search', NULL, 6, 'kb'),
  ('граф', 'family', 'graph', NULL, 8, 'kb'), ('динамическ', 'family', 'dp', NULL, 10, 'kb'), ('структур данн', 'family', 'struct', NULL, 10, 'kb'),
  ('числов', 'family', 'math', NULL, 6, 'kb'), ('строк', 'family', 'string', NULL, 4, 'kb'),
  -- действия над записями
  ('добав', 'op', 'add', NULL, 10, 'kb'), ('внос', 'op', 'add', NULL, 8, 'kb'),
  ('удал', 'op', 'remove', NULL, 10, 'kb'), ('стира', 'op', 'remove', NULL, 8, 'kb'),
  ('поиск', 'op', 'find', NULL, 10, 'kb'), ('найт', 'op', 'find', NULL, 10, 'kb'), ('наход', 'op', 'find', NULL, 10, 'kb'), ('иск', 'op', 'find', NULL, 6, 'kb'),
  ('измен', 'op', 'update', NULL, 10, 'kb'), ('редакт', 'op', 'update', NULL, 10, 'kb'), ('обнов', 'op', 'update', NULL, 10, 'kb'), ('правк', 'op', 'update', NULL, 8, 'kb'),
  ('отмеч', 'op', 'flag', NULL, 10, 'kb'), ('отмет', 'op', 'flag', NULL, 10, 'kb'), ('помеч', 'op', 'flag', NULL, 8, 'kb'),
  ('сортир', 'op', 'sort', NULL, 10, 'kb'), ('отсортир', 'op', 'sort', NULL, 10, 'kb'), ('упорядоч', 'op', 'sort', NULL, 10, 'kb'),
  ('список', 'op', 'list', NULL, 6, 'kb'), ('показ', 'op', 'list', NULL, 6, 'kb'), ('вывод', 'op', 'list', NULL, 6, 'kb'), ('просмотр', 'op', 'list', NULL, 6, 'kb'),
  -- хранение и интерфейс
  ('json', 'storage', 'json', NULL, 10, 'kb'), ('джейсон', 'storage', 'json', NULL, 10, 'kb'), ('файл', 'storage', 'json', NULL, 8, 'kb'),
  ('сохран', 'storage', 'json', NULL, 8, 'kb'), ('хран', 'storage', 'json', NULL, 4, 'kb'), ('памят', 'storage', 'memory', NULL, 6, 'kb'),
  ('консол', 'iface', 'cli', NULL, 10, 'kb'), ('командн', 'iface', 'cli', NULL, 10, 'kb'), ('терминал', 'iface', 'cli', NULL, 10, 'kb'), ('cli', 'iface', 'cli', NULL, 10, 'kb'),
  -- слова, после которых идёт перечень полей
  ('поле=', 'fields', '*', NULL, 10, 'kb'), ('поля=', 'fields', '*', NULL, 10, 'kb'), ('полями=', 'fields', '*', NULL, 10, 'kb'), ('полях=', 'fields', '*', NULL, 10, 'kb'), ('атрибут', 'fields', '*', NULL, 10, 'kb'), ('свойств', 'fields', '*', NULL, 8, 'kb'),
  ('содерж', 'fields', '*', NULL, 6, 'kb'), ('хранит', 'fields', '*', NULL, 6, 'kb'), ('есть', 'fields', '*', NULL, 4, 'kb'),
  -- поля записей: имя и тип
  ('названи', 'field', 'title', 'str', 10, 'kb'), ('заголов', 'field', 'title', 'str', 10, 'kb'), ('автор', 'field', 'author', 'str', 10, 'kb'),
  ('год', 'field', 'year', 'int', 10, 'kb'), ('цен', 'field', 'price', 'float', 10, 'kb'), ('стоимост', 'field', 'cost', 'float', 10, 'kb'),
  ('количеств', 'field', 'quantity', 'int', 10, 'kb'), ('кол-в', 'field', 'quantity', 'int', 10, 'kb'), ('имя=', 'field', 'name', 'str', 10, 'kb'),
  ('имени=', 'field', 'name', 'str', 8, 'kb'), ('именем=', 'field', 'name', 'str', 8, 'kb'), ('фамили', 'field', 'surname', 'str', 10, 'kb'), ('телефон', 'field', 'phone', 'str', 10, 'kb'),
  ('email', 'field', 'email', 'str', 10, 'kb'), ('почт', 'field', 'email', 'str', 8, 'kb'), ('адрес', 'field', 'address', 'str', 10, 'kb'),
  ('описани', 'field', 'description', 'str', 10, 'kb'), ('дата=', 'field', 'date', 'str', 8, 'kb'), ('даты=', 'field', 'date', 'str', 8, 'kb'), ('дате=', 'field', 'date', 'str', 8, 'kb'), ('дату=', 'field', 'date', 'str', 8, 'kb'), ('датой=', 'field', 'date', 'str', 8, 'kb'), ('датами=', 'field', 'date', 'str', 8, 'kb'), ('датах=', 'field', 'date', 'str', 8, 'kb'), ('дат=', 'field', 'date', 'str', 8, 'kb'), ('срок', 'field', 'deadline', 'str', 10, 'kb'),
  ('датчик', 'field', 'sensor', 'str', 10, 'kb'), ('значени', 'field', 'value', 'float', 10, 'kb'), ('температур', 'field', 'temperature', 'float', 10, 'kb'), ('порог', 'field', 'threshold', 'float', 10, 'kb'),
  ('приоритет', 'field', 'priority', 'int', 10, 'kb'), ('статус', 'field', 'status', 'str', 10, 'kb'), ('выполнен', 'field', 'done', 'bool', 10, 'kb'),
  ('сделан', 'field', 'done', 'bool', 10, 'kb'), ('готов', 'field', 'done', 'bool', 8, 'kb'), ('прочитан', 'field', 'read', 'bool', 10, 'kb'),
  ('просмотрен', 'field', 'watched', 'bool', 10, 'kb'), ('оплачен', 'field', 'paid', 'bool', 10, 'kb'), ('куплен', 'field', 'bought', 'bool', 10, 'kb'),
  ('оценк', 'field', 'rating', 'int', 10, 'kb'), ('рейтинг', 'field', 'rating', 'int', 10, 'kb'), ('жанр', 'field', 'genre', 'str', 10, 'kb'),
  ('категори', 'field', 'category', 'str', 10, 'kb'), ('возраст', 'field', 'age', 'int', 10, 'kb'), ('вес=', 'field', 'weight', 'float', 8, 'kb'), ('веса=', 'field', 'weight', 'float', 8, 'kb'), ('весом=', 'field', 'weight', 'float', 8, 'kb'),
  ('рост', 'field', 'height', 'float', 8, 'kb'), ('сумм', 'field', 'amount', 'float', 8, 'kb'), ('коммент', 'field', 'note', 'str', 10, 'kb'),
  ('примечани', 'field', 'note', 'str', 10, 'kb'), ('город', 'field', 'city', 'str', 10, 'kb'),
  ('стран', 'field', 'country', 'str', 10, 'kb'), ('компани', 'field', 'company', 'str', 10, 'kb'), ('должност', 'field', 'position', 'str', 10, 'kb'),
  ('зарплат', 'field', 'salary', 'float', 10, 'kb'), ('артикул', 'field', 'sku', 'str', 10, 'kb'), ('остат', 'field', 'stock', 'int', 10, 'kb'),
  ('марк', 'field', 'brand', 'str', 8, 'kb'), ('пробег', 'field', 'mileage', 'int', 10, 'kb'), ('цвет', 'field', 'color', 'str', 10, 'kb'),
  ('размер', 'field', 'size', 'str', 8, 'kb'), ('ссылк', 'field', 'url', 'str', 10, 'kb'), ('isbn', 'field', 'isbn', 'str', 10, 'kb'),
  ('страниц', 'field', 'pages', 'int', 10, 'kb'), ('издательств', 'field', 'publisher', 'str', 10, 'kb'), ('режиссёр', 'field', 'director', 'str', 10, 'kb'),
  ('режиссер', 'field', 'director', 'str', 10, 'kb'), ('длительност', 'field', 'duration', 'int', 10, 'kb'), ('групп', 'field', 'group', 'str', 8, 'kb'),
  ('курс', 'field', 'course', 'int', 8, 'kb'), ('балл', 'field', 'score', 'int', 10, 'kb'), ('предмет', 'field', 'subject', 'str', 8, 'kb'),
  ('ингредиент', 'field', 'ingredients', 'str', 10, 'kb'), ('врем', 'field', 'time', 'str', 6, 'kb'), ('мест', 'field', 'place', 'str', 6, 'kb'),
  -- что учитывается: предмет записи
  ('измерени', 'noun', 'measurement', NULL, 10, 'kb'), ('датчик', 'noun', 'sensor', NULL, 10, 'kb'),
  ('книг', 'noun', 'book', NULL, 10, 'kb'), ('задач', 'noun', 'task', NULL, 10, 'kb'), ('дел=', 'noun', 'task', NULL, 6, 'kb'), ('дела=', 'noun', 'task', NULL, 6, 'kb'),
  ('контакт', 'noun', 'contact', NULL, 10, 'kb'), ('товар', 'noun', 'product', NULL, 10, 'kb'), ('заказ', 'noun', 'order', NULL, 10, 'kb'),
  ('студент', 'noun', 'student', NULL, 10, 'kb'), ('сотрудник', 'noun', 'employee', NULL, 10, 'kb'), ('фильм', 'noun', 'movie', NULL, 10, 'kb'),
  ('заметк', 'noun', 'note', NULL, 10, 'kb'), ('покупк', 'noun', 'purchase', NULL, 10, 'kb'), ('расход', 'noun', 'expense', NULL, 10, 'kb'),
  ('клиент', 'noun', 'client', NULL, 10, 'kb'), ('автомобил', 'noun', 'car', NULL, 10, 'kb'), ('машин', 'noun', 'car', NULL, 6, 'kb'),
  ('рецепт', 'noun', 'recipe', NULL, 10, 'kb'), ('событи', 'noun', 'event', NULL, 10, 'kb'), ('проект', 'noun', 'project', NULL, 8, 'kb'),
  ('детал', 'noun', 'part', NULL, 8, 'kb'), ('пользовател', 'noun', 'user', NULL, 10, 'kb'), ('песн', 'noun', 'song', NULL, 10, 'kb'),
  ('игр', 'noun', 'game', NULL, 8, 'kb'), ('оборудовани', 'noun', 'equipment', NULL, 10, 'kb'), ('инструмент', 'noun', 'tool', NULL, 10, 'kb');
