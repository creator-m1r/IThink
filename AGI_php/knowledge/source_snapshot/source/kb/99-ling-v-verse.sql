-- Понимание и сочинение стихов (D-637m): данные слоя; логика — шифр Rita/learn/mind/ling-v-verse.cipher.
-- Источники: Б. Томашевский «Стилистика и стихосложение», М. Гаспаров «Очерк истории русского стиха» (идеи своими словами).

-- Строфа по числу строк.
CREATE TABLE IF NOT EXISTS rita_ling_v_stanza (lines INTEGER PRIMARY KEY, name TEXT NOT NULL);
REPLACE INTO rita_ling_v_stanza (lines, name) VALUES
 (1, 'моностих'), (2, 'двустишие'), (3, 'трёхстишие'), (4, 'четверостишие'), (5, 'пятистишие'), (6, 'шестистишие'),
 (8, 'восьмистишие'), (14, 'четырнадцатистишие');

-- Клаузула — безударные слоги после последнего сильного места строки.
CREATE TABLE IF NOT EXISTS rita_ling_v_clausula (tail INTEGER PRIMARY KEY, name TEXT NOT NULL);
REPLACE INTO rita_ling_v_clausula (tail, name) VALUES (0, 'мужская'), (1, 'женская'), (2, 'дактилическая'), (3, 'гипердактилическая');

-- Схемы рифмовки: буквы — строки с одной рифмой.
CREATE TABLE IF NOT EXISTS rita_ling_v_scheme (scheme TEXT PRIMARY KEY, name TEXT NOT NULL);
REPLACE INTO rita_ling_v_scheme (scheme, name) VALUES
 ('AABB', 'парная'), ('ABAB', 'перекрёстная'), ('ABBA', 'опоясывающая'), ('AABCCB', 'смешанная (хвостовая)'), ('AA', 'парная');

-- Ударения, выученные из стихов: сильное место размера внутри слова с неизвестным ударением (временная память Риты).
CREATE TABLE IF NOT EXISTS rita_ling_v_stress (word TEXT NOT NULL, vowel INTEGER NOT NULL, seen INTEGER NOT NULL DEFAULT 1, source TEXT NOT NULL, PRIMARY KEY (word, vowel));

-- Разобранные стихи и сочинённое.
CREATE TABLE IF NOT EXISTS rita_ling_v_poem (file TEXT PRIMARY KEY, title TEXT NOT NULL, meter TEXT NOT NULL, feet INTEGER NOT NULL, scheme TEXT NOT NULL, clausulas TEXT NOT NULL, stanza TEXT NOT NULL);

CREATE TABLE IF NOT EXISTS rita_ling_v_say (key VARCHAR(40) PRIMARY KEY, text TEXT NOT NULL);
REPLACE INTO rita_ling_v_say (key, text) VALUES
 ('cmd_read', 'разбери стих'), ('cmd_write', 'напиши стих'),
 ('meter', 'Размер'), ('feet', 'стоп'), ('scheme', 'Рифмовка'), ('clausula', 'Клаузулы'), ('stanza', 'Строфа'),
 ('unknown', 'не определён'), ('cant', 'Не нашла строк, которые ложатся в этот размер и рифму.'), ('learned', 'Ударения, выученные из стиха');

REPLACE INTO rita_asm_op (mnem, code, operands, meaning, example) VALUES
 ('RHY', 225, -1, 'рифмовка стиха: схема и её название', 'RHY t1, ABAB, перекрёстная'),
 ('CLA', 226, -1, 'клаузулы строк стиха', 'CLA t1, женская, мужская, женская, мужская');

-- Слишком общие роды: общий род из этого списка не делает два слова близкими по смыслу при замене в строке стиха.
CREATE TABLE IF NOT EXISTS rita_ling_v_generic (genus VARCHAR(60) PRIMARY KEY);
REPLACE INTO rita_ling_v_generic (genus) VALUES
 ('obj:thing'), ('obj:object'), ('obj:notion'), ('obj:part'), ('obj:artifact'), ('obj:taxon'), ('obj:entity'), ('obj:category'),
 ('obj:classification'), ('obj:world'), ('obj:human_world'), ('obj:nature'), ('obj:idea_world'), ('obj:property'), ('obj:process'), ('obj:quality');
REPLACE INTO rita_ling_v_say (key, text) VALUES ('feet_lemma', 'стопа');
