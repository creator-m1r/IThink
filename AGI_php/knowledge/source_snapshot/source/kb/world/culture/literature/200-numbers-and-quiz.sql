-- Литература: числовые параметры произведений и структурные связи для проверки ученика.
-- Новых понятий нет: используются сущности литературы из предыдущих задач.
-- Метка строк — source = 'world:literature/200'.
-- Сведения: Большая российская энциклопедия, статьи «Илиада», «Калевала»,
-- «Слово о полку Игореве», «Махабхарата», «Рамаяна», «Беовульф»,
-- «Песнь о Роланде», «Песнь о Нибелунгах», «Частушка».

DELETE FROM rita_relation WHERE source = 'world:literature/200';
DELETE FROM rita_measure WHERE source = 'world:literature/200';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:literature', 'has_part', 'obj:literary_genre', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:poetry', 'has_part', 'obj:rhyme', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:novel', 'has_part', 'obj:plot', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:story', 'has_part', 'obj:plot', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:novelette', 'has_part', 'obj:plot', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:drama', 'has_part', 'obj:literary_dialogue', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:comedy', 'has_part', 'obj:literary_dialogue', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:tragedy', 'has_part', 'obj:literary_dialogue', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:fairy_tale', 'has_part', 'obj:plot', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:fable', 'has_part', 'obj:plot', NULL, 10, 'kb', 'world:literature/200', 'kb'),
  ('obj:ballad', 'has_part', 'obj:plot', NULL, 10, 'kb', 'world:literature/200', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:iliad', 'trojan_war_year', 'год Троянской войны, описанный в «Илиаде»', 10, 1, 'год', 'поэма сосредоточена на событиях десятого года Троянской войны', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Илиада»'),
  ('obj:iliad', 'song_count', 'число песен в «Илиаде»', 24, 1, 'песня', 'поэма разделена на двадцать четыре песни', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Илиада»'),
  ('obj:kalevala', 'first_edition_year', 'год первого издания «Калевалы»', 1835, 1, 'год', 'первое издание эпоса вышло в тысяча восемьсот тридцать пятом году', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Калевала»'),
  ('obj:kalevala', 'final_edition_year', 'год окончательной редакции «Калевалы»', 1849, 1, 'год', 'окончательная редакция эпоса вышла в тысяча восемьсот сорок девятом году', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Калевала»'),
  ('obj:tale_of_igor', 'campaign_year', 'год похода князя Игоря в «Слове о полку Игореве»', 1185, 1, 'год', 'произведение рассказывает о походе князя Игоря тысяча сто восемьдесят пятого года', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Слово о полку Игореве»'),
  ('obj:mahabharata', 'couplet_count', 'число двустиший в «Махабхарате»', 100000, 1, 'двустишие', 'объём эпоса оценивают примерно в сто тысяч двустиший', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Махабхарата»'),
  ('obj:ramayana', 'verse_count', 'число стихов в «Рамаяне»', 24000, 1, 'стих', 'традиционно эпосу приписывают около двадцати четырёх тысяч стихов', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Рамаяна»'),
  ('obj:beowulf', 'verse_count', 'число стихов в «Беовульфе»', 3182, 1, 'стих', 'сохранившийся текст поэмы содержит три тысячи сто восемьдесят два стиха', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Беовульф»'),
  ('obj:song_of_roland', 'verse_count', 'число стихов в «Песни о Роланде»', 4002, 1, 'стих', 'старофранцузский текст поэмы содержит четыре тысячи два стиха', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Песнь о Роланде»'),
  ('obj:song_of_nibelungs', 'adventure_count', 'число частей в «Песни о Нибелунгах»', 39, 1, 'часть', 'поэма разделена на тридцать девять частей, называемых авентюрами', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Песнь о Нибелунгах»'),
  ('obj:chastushka', 'line_count', 'число строк в частушке', 4, 1, 'строка', 'классическая частушка состоит из четырёх строк', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Частушка»'),
  ('obj:literature', 'genus_count', 'число родов литературы', 3, 1, 'род', 'основные роды литературы — эпос, лирика и драма', 'kb', 'world:literature/200 — Большая российская энциклопедия, статья «Литература»');
