-- Чтение источников через браузер и шлюз (Rita/ai-engineer/37 §2, Ф10-L2 f10-2-2): словари вида чтения,
-- причины недоступности страницы, вида текста и вида связи «перепечатка». Значения и русские подписи — данные.
-- Идемпотентно для SQLite и MySQL: CREATE TABLE IF NOT EXISTS и REPLACE INTO, без условной вставки.

-- Порядковые словари чтения: ключ — значение, dir — русская подпись, note_ru — пояснение.
DELETE FROM rita_order WHERE version = 1 AND tbl IN
  ('research.read.status', 'research.read.reason', 'research.read.format', 'research.read.limit');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('research.read.format', 1, 10, 'html', 'разметка', 'записанная страница браузера, разметка снимается'),
  ('research.read.format', 1, 20, 'text', 'простой текст', 'текст без разметки'),
  ('research.read.status', 1, 10, 'fixture', 'записанная страница', 'страница прочитана из записанной страницы браузера'),
  ('research.read.status', 1, 20, 'live', 'живая сеть', 'страница получена из сети при RITA_NET=on'),
  ('research.read.status', 1, 30, 'unavailable', 'недоступна', 'записи нет, а живая сеть выключена'),
  ('research.read.reason', 1, 10, 'bad-locator', 'пустой адрес', 'у результата поиска нет местоположения'),
  ('research.read.reason', 1, 20, 'page-unavailable', 'страница не записана', 'нет записанной страницы и нет живой сети'),
  -- Пределы одного чтения: сколько страниц, как долго ждать сеть и как представиться источнику.
  ('research.read.limit', 1, 10, 'max_pages', '24', 'предел числа страниц одного чтения'),
  ('research.read.limit', 1, 20, 'http_timeout_s', '8', 'предел ожидания ответа сети, секунды'),
  ('research.read.limit', 1, 30, 'user_agent', 'MIR-Rita/1.0 (research)', 'представление при обращении к открытому источнику'),
  ('research.read.limit', 1, 40, 'excerpt_chars', '500', 'длина выписки страницы в ответе'),
  -- Вид связи источников «перепечатка»: одинаковый нормализованный текст — один информационный поток,
  -- а не два независимых подтверждения (30 §6.2). Дополняет словарь research.dependency.
  ('research.dependency', 1, 50, 'reprint', 'перепечатка', 'одинаковый нормализованный текст — один и тот же поток, не независимые');
