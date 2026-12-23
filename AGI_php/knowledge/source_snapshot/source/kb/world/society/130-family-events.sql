-- Человек, семья и праздники: события области и их причины — день рождения и год за годом,
-- детство и взросление, семейные праздники, Новый год, свадьба, подарки и передача традиций.
-- Метка строк — source = 'world:society/130'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Новых понятий нет: участники заведены в 110-family-and-holidays.sql или в картине мира
-- (obj:human, obj:child, obj:family, obj:birthday, obj:age, obj:holiday, obj:new_year, obj:wedding,
-- obj:relative, obj:grandmother, obj:grandson, obj:old_age; слово — word:гость). Ссылки на уже известные
-- события — ev:friend_comes, ev:human_works, ev:human_glad, ev:joy_appears. Здесь только события и причины.
-- Сведения: Большая российская энциклопедия (статьи «Семья», «Брак», «Праздники», «Новый год»,
-- «Обычай», «Традиция»); толковые словари русского языка; обществознание, 6–8 класс.
-- Связи бытовые и нейтральные, без религиозных и политических оценок (Rita/docs/23-SAFETY.md).

DELETE FROM rita_event WHERE source = 'world:society/130';
DELETE FROM rita_causal WHERE source = 'world:society/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:soc130_birthday_comes', 'obj:birthday', 'sg', 'наступать/наступить', '', 1, NULL, 'world:society/130'),
  ('ev:soc130_age_grows', 'obj:age', 'sg', 'увеличиваться/увеличиться', 'на год:acc_sg', 0, NULL, 'world:society/130'),
  ('ev:soc130_child_grows', 'obj:child', 'sg', 'расти', '', 0, NULL, 'world:society/130'),
  ('ev:soc130_human_grows_up', 'obj:human', 'sg', 'взрослеть', '', 0, 'взрослый', 'world:society/130'),
  ('ev:soc130_holiday_comes', 'obj:holiday', 'sg', 'наступать/наступить', '', 1, NULL, 'world:society/130'),
  ('ev:soc130_people_gather', 'obj:human', 'pl', 'собираться/собраться', 'за стол:ins_sg', 0, NULL, 'world:society/130'),
  ('ev:soc130_newyear_comes', 'obj:new_year', 'sg', 'наступать/наступить', '', 1, NULL, 'world:society/130'),
  ('ev:soc130_people_decorate_home', 'obj:human', 'pl', 'украшать/украсить', 'дом:acc_sg', 0, NULL, 'world:society/130'),
  ('ev:soc130_people_give_gifts', 'obj:human', 'pl', 'дарить/подарить', 'подарок:acc_pl', 0, NULL, 'world:society/130'),
  ('ev:soc130_guests_come', 'obj:human', 'pl', 'приходить/прийти', 'в гости', 0, NULL, 'world:society/130'),
  ('ev:soc130_guest_gives_gift', 'word:гость', 'sg', 'дарить/подарить', 'подарок:acc_sg', 0, NULL, 'world:society/130'),
  ('ev:soc130_people_rejoice', 'obj:human', 'pl', 'веселиться', '', 0, 'весёлый', 'world:society/130'),
  ('ev:soc130_wedding_happens', 'obj:wedding', 'sg', 'происходить/произойти', '', 0, NULL, 'world:society/130'),
  ('ev:soc130_relatives_come', 'obj:relative', 'pl', 'приходить/прийти', 'на свадьба:acc_sg', 0, NULL, 'world:society/130'),
  ('ev:soc130_grandmother_tells_tale', 'obj:grandmother', 'sg', 'рассказывать/рассказать', 'сказка:acc_sg внук:dat_pl', 0, NULL, 'world:society/130'),
  ('ev:soc130_grandchildren_learn_traditions', 'obj:grandson', 'pl', 'узнавать/узнать', 'традиция:acc_pl', 0, NULL, 'world:society/130'),
  ('ev:soc130_family_passes_tradition', 'obj:family', 'sg', 'передавать/передать', 'традиция:acc_sg из поколение:gen_sg в поколение:acc_sg', 0, NULL, 'world:society/130'),
  ('ev:soc130_old_age_comes', 'obj:old_age', 'sg', 'наступать/наступить', '', 1, NULL, 'world:society/130'),
  ('ev:soc130_family_cares_old', 'obj:family', 'sg', 'заботиться', 'о старик:prep_sg', 0, NULL, 'world:society/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  -- День рождения: возраст растёт на год, приходят гости, люди веселятся.
  -- Друга не делаем следствием дня рождения напрямую: у ev:friend_comes тогда появляется причина, и эталонный
  -- диалог («Почему человек весёлый?») добавляет лишнее звено; друг связан с подарком в той же цепочке.
  ('ev:soc130_birthday_comes', 'ev:soc130_age_grows', 1, 'world:society/130'),
  ('ev:soc130_birthday_comes', 'ev:soc130_guests_come', 2, 'world:society/130'),
  ('ev:soc130_birthday_comes', 'ev:soc130_people_rejoice', 3, 'world:society/130'),
  ('ev:soc130_guests_come', 'ev:soc130_guest_gives_gift', 1, 'world:society/130'),
  ('ev:friend_comes', 'ev:soc130_guest_gives_gift', 2, 'world:society/130'),
  ('ev:soc130_guest_gives_gift', 'ev:soc130_people_rejoice', 1, 'world:society/130'),
  -- Человек растёт: ребёнок взрослеет, взрослый начинает работать.
  ('ev:soc130_child_grows', 'ev:soc130_human_grows_up', 1, 'world:society/130'),
  ('ev:soc130_human_grows_up', 'ev:human_works', 1, 'world:society/130'),
  -- Праздник: люди собираются за столом, дарят подарки и радуются.
  ('ev:soc130_holiday_comes', 'ev:soc130_people_gather', 1, 'world:society/130'),
  ('ev:soc130_holiday_comes', 'ev:soc130_people_give_gifts', 2, 'world:society/130'),
  ('ev:soc130_holiday_comes', 'ev:soc130_people_rejoice', 3, 'world:society/130'),
  ('ev:soc130_holiday_comes', 'ev:human_glad', 4, 'world:society/130'),
  ('ev:soc130_people_gather', 'ev:soc130_people_rejoice', 1, 'world:society/130'),
  ('ev:soc130_people_give_gifts', 'ev:soc130_people_rejoice', 1, 'world:society/130'),
  -- Новый год: украшают дом, дарят подарки, появляется радость.
  ('ev:soc130_newyear_comes', 'ev:soc130_people_decorate_home', 1, 'world:society/130'),
  ('ev:soc130_newyear_comes', 'ev:soc130_people_give_gifts', 2, 'world:society/130'),
  ('ev:soc130_people_decorate_home', 'ev:joy_appears', 1, 'world:society/130'),
  -- Свадьба: приезжают родственники, дарят подарки, люди радуются.
  ('ev:soc130_wedding_happens', 'ev:soc130_relatives_come', 1, 'world:society/130'),
  ('ev:soc130_wedding_happens', 'ev:soc130_people_give_gifts', 2, 'world:society/130'),
  ('ev:soc130_wedding_happens', 'ev:soc130_people_rejoice', 3, 'world:society/130'),
  ('ev:soc130_relatives_come', 'ev:soc130_people_rejoice', 1, 'world:society/130'),
  -- Традиции: бабушка рассказывает сказку, семья передаёт обычаи из поколения в поколение.
  ('ev:soc130_grandmother_tells_tale', 'ev:soc130_grandchildren_learn_traditions', 1, 'world:society/130'),
  ('ev:soc130_family_passes_tradition', 'ev:soc130_grandchildren_learn_traditions', 2, 'world:society/130'),
  -- Старость: близкие заботятся о пожилом человеке.
  ('ev:soc130_old_age_comes', 'ev:soc130_family_cares_old', 1, 'world:society/130');
