-- Прилагательное — сущность-свойство (Т6 трансформера на сущностях, Rita/docs/57-ENTITY-TRANSFORMER.md, D-291r;
-- код — Rita/brain/knowledge/lexicon/RitaAdjective.php). Качественное прилагательное — ось свойства и полюс (+1 больше, −1 меньше,
-- 0 — значение на оси без меры: «квадратный» на оси формы). Ось — понятие картины мира (obj:*) или ось без понятия (axis:*,
-- пока понятия нет: кандидат в картину мира). Относительное прилагательное — по основе (word.adj_base).
CREATE TABLE IF NOT EXISTS rita_adj_axis (
  lemma   VARCHAR(40) PRIMARY KEY,
  axis    VARCHAR(60) NOT NULL,
  pole    INTEGER NOT NULL DEFAULT 0,
  note_ru TEXT,
  source  VARCHAR(80) NOT NULL DEFAULT 'kb'
);
DELETE FROM rita_adj_axis WHERE source = 'kb:99-adjective';
REPLACE INTO rita_adj_axis (lemma, axis, pole, note_ru, source) VALUES
  ('большой', 'obj:quantity', 1, 'величина', 'kb:99-adjective'), ('огромный', 'obj:quantity', 1, NULL, 'kb:99-adjective'),
  ('великий', 'obj:quantity', 1, 'и значимость', 'kb:99-adjective'), ('громадный', 'obj:quantity', 1, NULL, 'kb:99-adjective'),
  ('крупный', 'obj:quantity', 1, NULL, 'kb:99-adjective'), ('гигантский', 'obj:quantity', 1, NULL, 'kb:99-adjective'),
  ('маленький', 'obj:quantity', -1, NULL, 'kb:99-adjective'), ('небольшой', 'obj:quantity', -1, NULL, 'kb:99-adjective'),
  ('малый', 'obj:quantity', -1, NULL, 'kb:99-adjective'), ('мелкий', 'obj:quantity', -1, NULL, 'kb:99-adjective'),
  ('крошечный', 'obj:quantity', -1, NULL, 'kb:99-adjective'), ('ничтожный', 'obj:quantity', -1, NULL, 'kb:99-adjective'),
  ('длинный', 'obj:length', 1, NULL, 'kb:99-adjective'), ('короткий', 'obj:length', -1, NULL, 'kb:99-adjective'),
  ('высокий', 'obj:height', 1, NULL, 'kb:99-adjective'), ('низкий', 'obj:height', -1, NULL, 'kb:99-adjective'),
  ('широкий', 'obj:width', 1, NULL, 'kb:99-adjective'), ('узкий', 'obj:width', -1, NULL, 'kb:99-adjective'),
  ('глубокий', 'obj:depth', 1, NULL, 'kb:99-adjective'), ('мелководный', 'obj:depth', -1, NULL, 'kb:99-adjective'),
  ('толстый', 'axis:thickness', 1, 'толщина', 'kb:99-adjective'), ('тонкий', 'axis:thickness', -1, NULL, 'kb:99-adjective'),
  ('далёкий', 'obj:distance', 1, NULL, 'kb:99-adjective'), ('дальний', 'obj:distance', 1, NULL, 'kb:99-adjective'),
  ('близкий', 'obj:distance', -1, NULL, 'kb:99-adjective'), ('ближний', 'obj:distance', -1, NULL, 'kb:99-adjective'),
  ('тяжёлый', 'obj:mass', 1, NULL, 'kb:99-adjective'), ('лёгкий', 'obj:mass', -1, 'и простота — второй смысл', 'kb:99-adjective'),
  ('быстрый', 'obj:speed', 1, NULL, 'kb:99-adjective'), ('медленный', 'obj:speed', -1, NULL, 'kb:99-adjective'),
  ('скорый', 'obj:speed', 1, NULL, 'kb:99-adjective'),
  ('горячий', 'obj:temperature', 1, NULL, 'kb:99-adjective'), ('тёплый', 'obj:temperature', 1, NULL, 'kb:99-adjective'),
  ('холодный', 'obj:temperature', -1, NULL, 'kb:99-adjective'), ('прохладный', 'obj:temperature', -1, NULL, 'kb:99-adjective'),
  ('твёрдый', 'obj:hardness', 1, NULL, 'kb:99-adjective'), ('мягкий', 'obj:hardness', -1, NULL, 'kb:99-adjective'),
  ('прочный', 'obj:strength', 1, NULL, 'kb:99-adjective'), ('крепкий', 'obj:strength', 1, NULL, 'kb:99-adjective'),
  ('хрупкий', 'obj:strength', -1, NULL, 'kb:99-adjective'), ('слабый', 'obj:strength', -1, NULL, 'kb:99-adjective'),
  ('сильный', 'obj:force', 1, NULL, 'kb:99-adjective'), ('мощный', 'obj:force', 1, NULL, 'kb:99-adjective'),
  ('плотный', 'obj:density', 1, NULL, 'kb:99-adjective'), ('редкий', 'obj:frequency', -1, 'и плотность', 'kb:99-adjective'),
  ('частый', 'obj:frequency', 1, NULL, 'kb:99-adjective'),
  ('громкий', 'obj:loudness', 1, NULL, 'kb:99-adjective'), ('тихий', 'obj:loudness', -1, NULL, 'kb:99-adjective'),
  ('новый', 'obj:age', -1, 'возраст: недавно появился', 'kb:99-adjective'), ('молодой', 'obj:age', -1, NULL, 'kb:99-adjective'),
  ('старый', 'obj:age', 1, NULL, 'kb:99-adjective'), ('древний', 'obj:age', 1, NULL, 'kb:99-adjective'),
  ('старинный', 'obj:age', 1, NULL, 'kb:99-adjective'), ('современный', 'obj:age', -1, NULL, 'kb:99-adjective'),
  ('давний', 'obj:age', 1, NULL, 'kb:99-adjective'), ('недавний', 'obj:age', -1, NULL, 'kb:99-adjective'),
  ('ранний', 'obj:time', -1, 'время: раньше', 'kb:99-adjective'), ('поздний', 'obj:time', 1, NULL, 'kb:99-adjective'),
  ('прежний', 'obj:time', -1, NULL, 'kb:99-adjective'), ('будущий', 'obj:time', 1, NULL, 'kb:99-adjective'),
  ('первый', 'obj:order', -1, 'порядок', 'kb:99-adjective'), ('последний', 'obj:order', 1, NULL, 'kb:99-adjective'),
  ('следующий', 'obj:order', 1, NULL, 'kb:99-adjective'), ('предыдущий', 'obj:order', -1, NULL, 'kb:99-adjective'),
  ('очередной', 'obj:order', 1, NULL, 'kb:99-adjective'), ('начальный', 'obj:order', -1, NULL, 'kb:99-adjective'),
  ('конечный', 'obj:order', 1, 'и ограниченность', 'kb:99-adjective'), ('главный', 'axis:importance', 1, 'важность', 'kb:99-adjective'),
  ('важный', 'axis:importance', 1, NULL, 'kb:99-adjective'), ('основной', 'axis:importance', 1, NULL, 'kb:99-adjective'),
  ('второстепенный', 'axis:importance', -1, NULL, 'kb:99-adjective'), ('особый', 'axis:importance', 1, 'и отличие', 'kb:99-adjective'),
  ('простой', 'axis:complexity', -1, 'сложность; у числа — «простое» (делится на себя и единицу) — смысл в картине мира', 'kb:99-adjective'),
  ('сложный', 'axis:complexity', 1, NULL, 'kb:99-adjective'), ('трудный', 'axis:complexity', 1, NULL, 'kb:99-adjective'),
  ('лёгонький', 'axis:complexity', -1, NULL, 'kb:99-adjective'),
  ('одинаковый', 'obj:similarity', 1, 'сходство', 'kb:99-adjective'), ('похожий', 'obj:similarity', 1, NULL, 'kb:99-adjective'),
  ('подобный', 'obj:similarity', 1, NULL, 'kb:99-adjective'), ('равный', 'obj:similarity', 1, 'и равенство величин', 'kb:99-adjective'),
  ('разный', 'obj:similarity', -1, NULL, 'kb:99-adjective'), ('различный', 'obj:similarity', -1, NULL, 'kb:99-adjective'),
  ('иной', 'obj:similarity', -1, NULL, 'kb:99-adjective'), ('отдельный', 'obj:similarity', -1, 'обособленность', 'kb:99-adjective'),
  ('общий', 'axis:generality', 1, 'общность', 'kb:99-adjective'), ('всеобщий', 'axis:generality', 1, NULL, 'kb:99-adjective'),
  ('частный', 'axis:generality', -1, NULL, 'kb:99-adjective'), ('единственный', 'axis:generality', -1, NULL, 'kb:99-adjective'),
  ('целый', 'axis:completeness', 1, 'полнота', 'kb:99-adjective'), ('полный', 'axis:completeness', 1, NULL, 'kb:99-adjective'),
  ('цельный', 'axis:completeness', 1, NULL, 'kb:99-adjective'), ('неполный', 'axis:completeness', -1, NULL, 'kb:99-adjective'),
  ('лишний', 'axis:completeness', 1, 'сверх нужного', 'kb:99-adjective'), ('нужный', 'axis:importance', 1, 'надобность', 'kb:99-adjective'),
  ('точный', 'obj:measurement_accuracy', 1, 'точность', 'kb:99-adjective'), ('приближённый', 'obj:measurement_accuracy', -1, NULL, 'kb:99-adjective'),
  ('верный', 'axis:truth', 1, 'истинность', 'kb:99-adjective'), ('правильный', 'axis:truth', 1, NULL, 'kb:99-adjective'),
  ('неверный', 'axis:truth', -1, NULL, 'kb:99-adjective'), ('ложный', 'axis:truth', -1, NULL, 'kb:99-adjective'),
  ('истинный', 'axis:truth', 1, NULL, 'kb:99-adjective'), ('ошибочный', 'axis:truth', -1, NULL, 'kb:99-adjective'),
  ('известный', 'axis:fame', 1, 'известность', 'kb:99-adjective'), ('знаменитый', 'axis:fame', 1, NULL, 'kb:99-adjective'),
  ('неизвестный', 'axis:fame', -1, 'и незнание', 'kb:99-adjective'), ('знакомый', 'axis:fame', 1, NULL, 'kb:99-adjective'),
  ('прямой', 'axis:shape', 0, 'форма: прямая', 'kb:99-adjective'), ('кривой', 'axis:shape', 0, NULL, 'kb:99-adjective'),
  ('квадратный', 'axis:shape', 0, NULL, 'kb:99-adjective'), ('круглый', 'axis:shape', 0, NULL, 'kb:99-adjective'),
  ('треугольный', 'axis:shape', 0, NULL, 'kb:99-adjective'), ('плоский', 'axis:shape', 0, NULL, 'kb:99-adjective'),
  ('ровный', 'axis:shape', 0, NULL, 'kb:99-adjective'),
  ('красный', 'obj:color', 0, 'цвет', 'kb:99-adjective'), ('синий', 'obj:color', 0, NULL, 'kb:99-adjective'),
  ('зелёный', 'obj:color', 0, NULL, 'kb:99-adjective'), ('жёлтый', 'obj:color', 0, NULL, 'kb:99-adjective'),
  ('белый', 'obj:color', 0, NULL, 'kb:99-adjective'), ('чёрный', 'obj:color', 0, NULL, 'kb:99-adjective'),
  ('серый', 'obj:color', 0, NULL, 'kb:99-adjective'), ('голубой', 'obj:color', 0, NULL, 'kb:99-adjective'),
  ('коричневый', 'obj:color', 0, NULL, 'kb:99-adjective'), ('оранжевый', 'obj:color', 0, NULL, 'kb:99-adjective'),
  ('фиолетовый', 'obj:color', 0, NULL, 'kb:99-adjective'), ('розовый', 'obj:color', 0, NULL, 'kb:99-adjective'),
  ('яркий', 'axis:brightness', 1, 'яркость', 'kb:99-adjective'), ('тёмный', 'axis:brightness', -1, NULL, 'kb:99-adjective'),
  ('светлый', 'axis:brightness', 1, NULL, 'kb:99-adjective'),
  ('хороший', 'obj:value', 1, 'оценка', 'kb:99-adjective'), ('плохой', 'obj:value', -1, NULL, 'kb:99-adjective'),
  ('лучший', 'obj:value', 1, NULL, 'kb:99-adjective'), ('худший', 'obj:value', -1, NULL, 'kb:99-adjective'),
  ('красивый', 'obj:value', 1, 'и красота', 'kb:99-adjective'), ('удивительный', 'obj:value', 1, 'и удивление', 'kb:99-adjective'),
  ('замечательный', 'obj:value', 1, NULL, 'kb:99-adjective'), ('ценный', 'obj:value', 1, NULL, 'kb:99-adjective'),
  ('богатый', 'obj:amount', 1, 'количество имущества', 'kb:99-adjective'), ('бедный', 'obj:amount', -1, NULL, 'kb:99-adjective'),
  ('многочисленный', 'obj:amount', 1, NULL, 'kb:99-adjective'), ('бесчисленный', 'obj:amount', 1, NULL, 'kb:99-adjective'),
  ('живой', 'axis:life', 1, 'жизнь', 'kb:99-adjective'), ('мёртвый', 'axis:life', -1, NULL, 'kb:99-adjective'),
  ('возможный', 'axis:possibility', 1, 'возможность', 'kb:99-adjective'), ('невозможный', 'axis:possibility', -1, NULL, 'kb:99-adjective'),
  ('настоящий', 'axis:truth', 1, 'подлинность; и время «сейчас»', 'kb:99-adjective'), ('реальный', 'axis:truth', 1, NULL, 'kb:99-adjective'),
  ('воображаемый', 'axis:truth', -1, 'существует в мысли', 'kb:99-adjective'), ('мнимый', 'axis:truth', -1, NULL, 'kb:99-adjective'),
  ('бесконечный', 'axis:finiteness', 1, 'конечность', 'kb:99-adjective'), ('безграничный', 'axis:finiteness', 1, NULL, 'kb:99-adjective'),
  ('определённый', 'axis:certainty', 1, 'определённость', 'kb:99-adjective'), ('неопределённый', 'axis:certainty', -1, NULL, 'kb:99-adjective'),
  ('ясный', 'axis:certainty', 1, NULL, 'kb:99-adjective'), ('понятный', 'axis:certainty', 1, NULL, 'kb:99-adjective'),
  ('странный', 'axis:certainty', -1, 'необычность', 'kb:99-adjective'), ('обычный', 'axis:generality', 1, 'обычность', 'kb:99-adjective'),
  ('необычный', 'axis:generality', -1, NULL, 'kb:99-adjective'), ('привычный', 'axis:generality', 1, NULL, 'kb:99-adjective'),
  ('свободный', 'axis:freedom', 1, 'свобода', 'kb:99-adjective'), ('открытый', 'axis:freedom', 1, NULL, 'kb:99-adjective'),
  ('закрытый', 'axis:freedom', -1, NULL, 'kb:99-adjective'), ('тайный', 'axis:freedom', -1, 'скрытость', 'kb:99-adjective'),
  ('чистый', 'axis:purity', 1, 'чистота', 'kb:99-adjective'), ('грязный', 'axis:purity', -1, NULL, 'kb:99-adjective'),
  ('целочисленный', 'axis:shape', 0, 'вид числа', 'kb:99-adjective'), ('отрицательный', 'axis:sign', -1, 'знак величины', 'kb:99-adjective'),
  ('положительный', 'axis:sign', 1, NULL, 'kb:99-adjective'), ('чётный', 'axis:parity', 0, 'чётность', 'kb:99-adjective'),
  ('нечётный', 'axis:parity', 0, NULL, 'kb:99-adjective'), ('дробный', 'axis:shape', 0, 'вид числа', 'kb:99-adjective'),
  ('счастливый', 'axis:mood', 1, 'настроение', 'kb:99-adjective'), ('грустный', 'axis:mood', -1, NULL, 'kb:99-adjective'),
  ('умный', 'axis:mind', 1, 'ум', 'kb:99-adjective'), ('глупый', 'axis:mind', -1, NULL, 'kb:99-adjective'),
  ('мудрый', 'axis:mind', 1, NULL, 'kb:99-adjective'), ('талантливый', 'axis:mind', 1, NULL, 'kb:99-adjective'),
  ('бедственный', 'obj:value', -1, NULL, 'kb:99-adjective'), ('опасный', 'axis:danger', 1, 'опасность', 'kb:99-adjective'),
  ('безопасный', 'axis:danger', -1, NULL, 'kb:99-adjective'), ('надёжный', 'axis:danger', -1, NULL, 'kb:99-adjective'),
  ('сей', 'axis:deixis', 0, 'указание (книжное «этот»)', 'kb:99-adjective'), ('данный', 'axis:deixis', 0, 'указание', 'kb:99-adjective');

-- Относительное прилагательное → понятие-основа (RitaAdjective, порядок — от длинного конца): конец прилагательного →
-- концы существительного через |. «Математический» — математика, «индийский» — Индия, «египетский» — Египет,
-- «бесконечный» — бесконечность, «каменный» — камень.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.adj_base';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.adj_base', 1, 1, 'ический', 'ика|ия|ик|изм', 'математический, исторический, химический'),
  ('word.adj_base', 1, 2, 'ийский', 'ия', 'индийский, английский'), ('word.adj_base', 1, 3, 'ейский', 'ея|ей|ейцы', 'европейский'),
  ('word.adj_base', 1, 4, 'анский', 'а|ания|ан', 'американский — нет; римский — см. ский'), ('word.adj_base', 1, 5, 'ецкий', 'ец|ция|ция', 'немецкий, греческий — нет'),
  ('word.adj_base', 1, 6, 'еческий', 'еция|ек|ечество', 'греческий'), ('word.adj_base', 1, 7, 'ский', '|ия|а|ь|ы', 'египетский, арабский, русский'),
  ('word.adj_base', 1, 8, 'цкий', 'к|ки|ция', NULL), ('word.adj_base', 1, 9, 'альный', 'ал|аль|ало|ала', 'горизонтальный'),
  ('word.adj_base', 1, 10, 'онный', 'ия|он', 'революционный'), ('word.adj_base', 1, 11, 'енный', 'ь|ение|енность|ество|я', 'каменный — нет; временный'),
  ('word.adj_base', 1, 12, 'ный', '|а|о|ь|ность|я|ие|ия|е', 'бесконечный, водный, звёздный'),
  ('word.adj_base', 1, 13, 'овый', '|а|о|ь', 'поршневой — нет; садовый'), ('word.adj_base', 1, 14, 'евый', 'ь|я|е|й', NULL),
  ('word.adj_base', 1, 15, 'овой', '|а|ь', 'пищевой — нет; речевой'), ('word.adj_base', 1, 16, 'евой', 'ь|я|а', 'поршневой'),
  ('word.adj_base', 1, 17, 'ой', 'а|о|', 'земной — нет; береговой'), ('word.adj_base', 1, 18, 'ий', 'ь|а', 'волчий — нет'),
  ('word.adj_base', 1, 19, 'ческий', 'ка|чество', NULL), ('word.adj_base', 1, 20, 'ительный', 'ить|ение', 'вычислительный'),
  ('word.adj_base', 1, 21, 'тельный', 'ть|ние', NULL), ('word.adj_base', 1, 22, 'ичный', 'ица|ика|ия', 'единичный'),
  ('word.adj_base', 1, 23, 'ический', 'ика', NULL), ('word.adj_base', 1, 24, 'истый', 'ь|а|о', 'каменистый');

REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.adj_base', 1, 25, 'яный', 'а|я', 'глиняный'), ('word.adj_base', 1, 26, 'янный', 'о|а|я', 'стеклянный, деревянный — нет'),
  ('word.adj_base', 1, 27, 'ской', '|а', 'городской'), ('word.adj_base', 1, 28, 'ний', '|ня|нь|на', 'соседний, весенний'),
  ('word.adj_base', 1, 29, 'ейский', 'а|ея', 'европейский'), ('word.adj_base', 1, 30, 'ной', 'ля|я|а|о', 'земной'),
  ('word.adj_base', 1, 31, 'овый', 'овье|овья', 'средневековый'), ('word.adj_base', 1, 32, 'инский', 'ынь|ина|ин', 'латинский');

-- Существительное-число (Т6): «тысяча», «половина», «четверть» — сущность-число, а не предмет. dir — значение (дробь — a/b).
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.number_noun';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.number_noun', 1, 1, 'тысяча', '1000', NULL), ('word.number_noun', 1, 2, 'миллион', '1000000', NULL),
  ('word.number_noun', 1, 3, 'миллиард', '1000000000', NULL), ('word.number_noun', 1, 4, 'сотня', '100', NULL),
  ('word.number_noun', 1, 5, 'десяток', '10', NULL), ('word.number_noun', 1, 6, 'дюжина', '12', NULL),
  ('word.number_noun', 1, 7, 'половина', '1/2', NULL), ('word.number_noun', 1, 8, 'треть', '1/3', NULL),
  ('word.number_noun', 1, 9, 'четверть', '1/4', NULL), ('word.number_noun', 1, 10, 'двойка', '2', 'цифра или оценка'),
  ('word.number_noun', 1, 11, 'тройка', '3', NULL), ('word.number_noun', 1, 12, 'четвёрка', '4', NULL),
  ('word.number_noun', 1, 13, 'пятёрка', '5', NULL), ('word.number_noun', 1, 14, 'шестёрка', '6', NULL),
  ('word.number_noun', 1, 15, 'семёрка', '7', NULL), ('word.number_noun', 1, 16, 'восьмёрка', '8', NULL),
  ('word.number_noun', 1, 17, 'девятка', '9', NULL), ('word.number_noun', 1, 18, 'десятка', '10', NULL),
  ('word.number_noun', 1, 19, 'единица', '1', 'и единица измерения — смысл по контексту'), ('word.number_noun', 1, 20, 'ноль', '0', NULL),
  ('word.number_noun', 1, 21, 'нуль', '0', NULL), ('word.number_noun', 1, 22, 'сотая', '1/100', NULL),
  ('word.number_noun', 1, 23, 'десятая', '1/10', NULL), ('word.number_noun', 1, 24, 'тысячная', '1/1000', NULL),
  ('word.number_noun', 1, 25, 'полтора', '3/2', NULL), ('word.number_noun', 1, 26, 'пятая', '1/5', NULL);

-- Устойчивые обороты (Т6): предлог + слово (+ определитель) — не сущность, а обстоятельство. key — «предлог слово»,
-- dir — смысл (time, cause, manner, sum).
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.idiom';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.idiom', 1, 1, 'до пора', 'time', 'до сих пор'), ('word.idiom', 1, 2, 'с пора', 'time', 'с тех пор'),
  ('word.idiom', 1, 3, 'в конец', 'sum', 'в конце концов — только при «концов»'), ('word.idiom', 1, 4, 'на дело', 'manner', 'на самом деле'),
  ('word.idiom', 1, 5, 'в время', 'time', 'в то время'), ('word.idiom', 1, 6, 'в случай', 'cause', 'в случае'),
  ('word.idiom', 1, 7, 'на пример', 'manner', NULL), ('word.idiom', 1, 8, 'в итог', 'sum', 'в итоге'),
  ('word.idiom', 1, 9, 'с помощь', 'manner', 'с помощью'), ('word.idiom', 1, 10, 'в отличие', 'manner', 'в отличие от'),
  ('word.idiom', 1, 11, 'в течение', 'time', NULL), ('word.idiom', 1, 12, 'в результат', 'cause', 'в результате'),
  ('word.idiom', 1, 13, 'по мера', 'manner', 'по мере'), ('word.idiom', 1, 14, 'в сила', 'cause', 'в силу'),
  ('word.idiom', 1, 15, 'в вид', 'manner', 'в виде'), ('word.idiom', 1, 16, 'на основа', 'cause', 'на основе'),
  ('word.idiom', 1, 17, 'с точка', 'manner', 'с точки зрения');

-- Вторая партия (по мерилу text-coverage --engine=entities): оси и основы.
REPLACE INTO rita_adj_axis (lemma, axis, pole, note_ru, source) VALUES
  ('средний', 'obj:order', 0, 'середина', 'kb:99-adjective'), ('строгий', 'axis:certainty', 1, 'строгость', 'kb:99-adjective'),
  ('долгий', 'obj:time', 1, 'длительность', 'kb:99-adjective'), ('пустой', 'axis:completeness', -1, NULL, 'kb:99-adjective'),
  ('единый', 'axis:generality', 1, NULL, 'kb:99-adjective'), ('всемирный', 'axis:generality', 1, NULL, 'kb:99-adjective'),
  ('нынешний', 'obj:time', 0, 'сейчас', 'kb:99-adjective'), ('смелый', 'axis:mind', 1, 'смелость', 'kb:99-adjective'),
  ('острый', 'axis:shape', 0, 'и угол меньше прямого', 'kb:99-adjective'), ('тупой', 'axis:shape', 0, NULL, 'kb:99-adjective'),
  ('грубый', 'obj:measurement_accuracy', -1, NULL, 'kb:99-adjective'), ('старший', 'obj:age', 1, NULL, 'kb:99-adjective'),
  ('младший', 'obj:age', -1, NULL, 'kb:99-adjective'), ('больший', 'obj:quantity', 1, NULL, 'kb:99-adjective'),
  ('меньший', 'obj:quantity', -1, NULL, 'kb:99-adjective'), ('хитрый', 'axis:mind', 1, NULL, 'kb:99-adjective'),
  ('внутренний', 'obj:distance', -1, 'внутри', 'kb:99-adjective'), ('внешний', 'obj:distance', 1, 'снаружи', 'kb:99-adjective'),
  ('двойной', 'obj:amount', 1, 'вдвое', 'kb:99-adjective'), ('тройной', 'obj:amount', 1, NULL, 'kb:99-adjective'),
  ('неделимый', 'axis:completeness', 1, NULL, 'kb:99-adjective'), ('несоизмеримый', 'obj:similarity', -1, 'нет общей меры', 'kb:99-adjective'),
  ('вытянутый', 'axis:shape', 0, NULL, 'kb:99-adjective'), ('натянутый', 'axis:shape', 0, NULL, 'kb:99-adjective'),
  ('решающий', 'axis:importance', 1, NULL, 'kb:99-adjective'), ('видимый', 'axis:truth', 1, 'видно', 'kb:99-adjective'),
  ('домашний', 'obj:distance', -1, 'дома', 'kb:99-adjective'), ('местный', 'obj:distance', -1, NULL, 'kb:99-adjective'),
  ('дорогой', 'obj:value', 1, 'цена', 'kb:99-adjective'), ('дешёвый', 'obj:value', -1, NULL, 'kb:99-adjective'),
  ('свежий', 'obj:age', -1, NULL, 'kb:99-adjective'), ('вечный', 'obj:time', 1, NULL, 'kb:99-adjective'),
  ('мгновенный', 'obj:time', -1, NULL, 'kb:99-adjective'), ('постоянный', 'obj:time', 1, 'неизменность', 'kb:99-adjective'),
  ('переменный', 'obj:time', 0, 'изменчивость', 'kb:99-adjective'), ('главнейший', 'axis:importance', 1, NULL, 'kb:99-adjective'),
  ('величайший', 'obj:quantity', 1, NULL, 'kb:99-adjective'), ('крупнейший', 'obj:quantity', 1, NULL, 'kb:99-adjective'),
  ('древнейший', 'obj:age', 1, NULL, 'kb:99-adjective'), ('сильнейший', 'obj:force', 1, NULL, 'kb:99-adjective');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.adj_base', 1, 33, 'янский', 'ия|ь', 'итальянский — Италия'), ('word.adj_base', 1, 34, 'овский', '|а', 'банковский — банк'),
  ('word.adj_base', 1, 35, 'аический', 'а|ра', 'алгебраический — алгебра'), ('word.adj_base', 1, 36, 'есный', 'о', 'небесный — небо'),
  ('word.adj_base', 1, 37, 'ашний', '', 'домашний — дом'), ('word.adj_base', 1, 38, 'ичный', 'ок|ь', 'десятичный — десяток'),
  ('word.adj_base', 1, 39, 'овой', 'о|а', 'числовой — число'), ('word.adj_base', 1, 40, 'ейский', '', 'пифагорейский — Пифагор'),
  ('word.adj_base', 1, 41, 'анский', 'ин|анин|ане', 'мусульманский — мусульманин'), ('word.adj_base', 1, 42, 'ианский', 'ий|ия', 'григорианский'),
  ('word.adj_base', 1, 43, 'енный', 'ь|о|е', 'буквенный — буква — нет; хозяйственный'), ('word.adj_base', 1, 44, 'ический', 'ос', 'космический — космос');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.determiner', 1, 27, 'каков', 'question', 'какова сумма'), ('word.determiner', 1, 28, 'остальной', 'quantifier', NULL),
  ('word.determiner', 1, 29, 'немногий', 'quantifier', NULL), ('word.determiner', 1, 30, 'какой-нибудь', 'identity', NULL),
  ('word.determiner', 1, 31, 'какой-то', 'identity', NULL), ('word.determiner', 1, 32, 'любой', 'quantifier', NULL);
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.determiner', 1, 33, 'какова', 'question', NULL), ('word.determiner', 1, 34, 'каково', 'question', NULL), ('word.determiner', 1, 35, 'каковы', 'question', NULL);

-- Имена осей без понятия в картине мира (для речи: «признак: сложность»).
DELETE FROM rita_order WHERE version = 1 AND tbl = 'adj.axis_name';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('adj.axis_name', 1, 1, 'axis:thickness', 'толщина', NULL), ('adj.axis_name', 1, 2, 'axis:importance', 'важность', NULL),
  ('adj.axis_name', 1, 3, 'axis:complexity', 'сложность', NULL), ('adj.axis_name', 1, 4, 'axis:generality', 'общность', NULL),
  ('adj.axis_name', 1, 5, 'axis:completeness', 'полнота', NULL), ('adj.axis_name', 1, 6, 'axis:truth', 'истинность', NULL),
  ('adj.axis_name', 1, 7, 'axis:fame', 'известность', NULL), ('adj.axis_name', 1, 8, 'axis:shape', 'форма', NULL),
  ('adj.axis_name', 1, 9, 'axis:brightness', 'яркость', NULL), ('adj.axis_name', 1, 10, 'axis:life', 'жизнь', NULL),
  ('adj.axis_name', 1, 11, 'axis:possibility', 'возможность', NULL), ('adj.axis_name', 1, 12, 'axis:finiteness', 'конечность', NULL),
  ('adj.axis_name', 1, 13, 'axis:certainty', 'определённость', NULL), ('adj.axis_name', 1, 14, 'axis:freedom', 'свобода', NULL),
  ('adj.axis_name', 1, 15, 'axis:purity', 'чистота', NULL), ('adj.axis_name', 1, 16, 'axis:sign', 'знак величины', NULL),
  ('adj.axis_name', 1, 17, 'axis:parity', 'чётность', NULL), ('adj.axis_name', 1, 18, 'axis:mood', 'настроение', NULL),
  ('adj.axis_name', 1, 19, 'axis:mind', 'ум', NULL), ('adj.axis_name', 1, 20, 'axis:danger', 'опасность', NULL),
  ('adj.axis_name', 1, 21, 'axis:deixis', 'указание', NULL);

-- Третья партия (мерило text-coverage --engine=entities, лекции).
REPLACE INTO rita_adj_axis (lemma, axis, pole, note_ru, source) VALUES
  ('левый', 'axis:side', -1, 'сторона', 'kb:99-adjective'), ('правый', 'axis:side', 1, NULL, 'kb:99-adjective'),
  ('гладкий', 'axis:texture', -1, 'шероховатость', 'kb:99-adjective'), ('шершавый', 'axis:texture', 1, NULL, 'kb:99-adjective'),
  ('прекрасный', 'obj:value', 1, NULL, 'kb:99-adjective'), ('выдающийся', 'axis:fame', 1, NULL, 'kb:99-adjective'),
  ('краткий', 'obj:length', -1, NULL, 'kb:99-adjective'), ('нижний', 'obj:height', -1, NULL, 'kb:99-adjective'),
  ('верхний', 'obj:height', 1, NULL, 'kb:99-adjective'), ('восточный', 'axis:direction', 0, 'сторона света', 'kb:99-adjective'),
  ('западный', 'axis:direction', 0, NULL, 'kb:99-adjective'), ('северный', 'axis:direction', 0, NULL, 'kb:99-adjective'),
  ('южный', 'axis:direction', 0, NULL, 'kb:99-adjective'), ('замкнутый', 'axis:shape', 0, NULL, 'kb:99-adjective'),
  ('здравый', 'axis:mind', 1, NULL, 'kb:99-adjective'), ('нелепый', 'axis:mind', -1, NULL, 'kb:99-adjective'),
  ('летний', 'obj:season', 0, 'время года', 'kb:99-adjective'), ('зимний', 'obj:season', 0, NULL, 'kb:99-adjective'),
  ('весенний', 'obj:season', 0, NULL, 'kb:99-adjective'), ('осенний', 'obj:season', 0, NULL, 'kb:99-adjective'),
  ('зубчатый', 'axis:shape', 0, NULL, 'kb:99-adjective'), ('плавный', 'obj:speed', -1, 'без рывков', 'kb:99-adjective'),
  ('дальнейший', 'obj:order', 1, NULL, 'kb:99-adjective'), ('последующий', 'obj:order', 1, NULL, 'kb:99-adjective'),
  ('подходящий', 'axis:importance', 1, 'пригодность', 'kb:99-adjective'), ('такой-то', 'axis:deixis', 0, NULL, 'kb:99-adjective'),
  ('одноразовый', 'obj:amount', -1, 'один раз', 'kb:99-adjective'), ('равновеликий', 'obj:similarity', 1, 'равны по величине', 'kb:99-adjective'),
  ('составной', 'axis:completeness', 0, 'из частей', 'kb:99-adjective'), ('непозиционный', 'axis:shape', 0, 'вид записи числа', 'kb:99-adjective'),
  ('бывший', 'obj:time', -1, 'в прошлом', 'kb:99-adjective'), ('школьный', 'obj:distance', 0, 'по связи со школой', 'kb:99-adjective');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('adj.axis_name', 1, 22, 'axis:side', 'сторона', NULL), ('adj.axis_name', 1, 23, 'axis:texture', 'шероховатость', NULL),
  ('adj.axis_name', 1, 24, 'axis:direction', 'сторона света', NULL),
  ('word.adj_base', 1, 45, 'ьянский', 'ия', 'итальянский — Италия'), ('word.adj_base', 1, 46, 'ерский', 'рия|р', 'венгерский — Венгрия'),
  ('word.adj_base', 1, 47, 'мский', 'мия|м', 'месопотамский'), ('word.adj_base', 1, 48, 'ической', 'ика', NULL),
  ('word.adj_base', 1, 49, 'ической', 'а', NULL), ('word.adj_base', 1, 50, 'ической', 'ия', NULL),
  ('word.adj_base', 1, 51, 'овой', '', 'угловой — угол'), ('word.adj_base', 1, 52, 'ной', 'ь', 'цепной — цепь'),
  ('word.adj_base', 1, 53, 'енный', 'ойна', 'военный — война'), ('word.adj_base', 1, 54, 'альный', 'ать|ание', 'шифровальный');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.number_noun', 1, 27, 'раз', 'times', 'в два раза'), ('word.number_noun', 1, 28, 'тысячелетие', '1000 лет', NULL),
  ('word.number_noun', 1, 29, 'столетие', '100 лет', NULL), ('word.number_noun', 1, 30, 'десятилетие', '10 лет', NULL);

-- Команда чтения текста (Т6, D-291r; RitaThink::readTextCommand): префикс реплики, после него «:» и текст.
DELETE FROM rita_order WHERE version = 1 AND tbl = 'text.read_cmd';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('text.read_cmd', 1, 1, 'разбери текст', 'read', NULL), ('text.read_cmd', 1, 2, 'прочитай и разбери', 'read', NULL),
  ('text.read_cmd', 1, 3, 'что ты поняла из текста', 'read', NULL), ('text.read_cmd', 1, 4, 'пойми текст', 'read', NULL),
  ('text.read_cmd', 1, 5, 'разбери', 'read', 'короткая форма: «Разбери: …»');

-- Житель или последователь (Т6; RitaTextEntities::demonym): суффикс → концы основы (место, народ, учитель).
DELETE FROM rita_order WHERE version = 1 AND tbl = 'word.demonym';
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.demonym', 1, 1, 'янин', '|ия|а', 'египтянин — Египет, вавилонянин — Вавилон'), ('word.demonym', 1, 2, 'анин', '|ия|а', 'римлянин — нет (Рим + лянин)'),
  ('word.demonym', 1, 3, 'еец', '|ия|ея', 'пифагореец — Пифагор, европеец — Европа — нет'), ('word.demonym', 1, 4, 'ец', '|ия|а', 'японец — Япония'),
  ('word.demonym', 1, 5, 'лянин', '', 'римлянин — Рим'), ('word.demonym', 1, 6, 'ка', 'ия|', 'египтянка — нет; итальянка — Италия');
REPLACE INTO rita_order (tbl, version, n, key_name, dir, note_ru) VALUES
  ('word.number_noun', 1, 31, 'несколько', 'some', NULL), ('word.number_noun', 1, 32, 'нескольких', 'some', 'форма вне словаря'),
  ('word.number_noun', 1, 33, 'многие', 'many', NULL), ('word.number_noun', 1, 34, 'многих', 'many', NULL);
