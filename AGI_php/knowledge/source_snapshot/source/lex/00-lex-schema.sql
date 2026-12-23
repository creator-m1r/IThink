-- Рита: схема большого словаря (раздел L, Rita/docs/19-DATABASE.md, раздел 4.4). Данные — 10…60-lex-*.sql,
-- выгрузка Rita/tools/lex-import.py из OpenCorpora (CC BY-SA 3.0). Один SQL для MySQL и SQLite.
-- Ключи устроены для поиска без вторичных индексов: форма слова = основа + окончание, поэтому разбор ищет
-- окончание по началу ключа rita_lex_ending, а основу — по началу ключа rita_lex.

-- Парадигма большого словаря: набор окончаний по граммемам Риты.
CREATE TABLE IF NOT EXISTS rita_lex_paradigm (
  id    VARCHAR(16) PRIMARY KEY,      -- lx_<хеш набора окончаний>
  pos   VARCHAR(8) NOT NULL
);

-- Окончание: ключ начинается с окончания — разбор находит все парадигмы с таким окончанием.
CREATE TABLE IF NOT EXISTS rita_lex_ending (
  ending   VARCHAR(40) NOT NULL,
  paradigm VARCHAR(16) NOT NULL,
  gram     VARCHAR(20) NOT NULL,      -- nom_sg … prep_pl, nom_sg_m … , inf, 1s … 3p, past_*, imper_*, inv
  PRIMARY KEY (ending, paradigm, gram)
);

-- Лемма: ключ начинается с основы без ё — разбор находит лемму по основе формы.
CREATE TABLE IF NOT EXISTS rita_lex (
  stem_n   VARCHAR(60) NOT NULL,      -- основа, ё → е
  lemma    VARCHAR(60) NOT NULL,
  paradigm VARCHAR(16) NOT NULL,
  stem     VARCHAR(60) NOT NULL,      -- основа как пишется
  pos      VARCHAR(8) NOT NULL,       -- NOUN ADJ VERB ADV PREP CONJ PART INTJ
  gender   VARCHAR(4),
  anim     INTEGER,
  aspect   VARCHAR(8),
  trans    INTEGER,
  kind     VARCHAR(8) NOT NULL,       -- common | name (имена, места, организации)
  PRIMARY KEY (stem_n, lemma, paradigm)
);
