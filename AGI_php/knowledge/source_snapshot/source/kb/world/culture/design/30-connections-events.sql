-- Дизайн и стили: события и причины — эргономика улучшает форму, удобная форма облегчает пользование вещью;
-- контрастный цвет делает надпись заметнее; простая форма снижает стоимость изделия и товар дешевеет;
-- дизайнер рисует логотип, логотип обозначает организацию и её узнают; крупный шрифт облегчает чтение;
-- композиция направляет взгляд на главное; цвет влияет на настроение; дизайн интерьера учитывает освещение.
-- Метка строк — source = 'world:design/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Дизайн», «Эргономика», «Композиция», «Цвет»,
-- «Логотип», «Шрифт»; учебник технологии (влияние простой формы на стоимость изделия).

DELETE FROM rita_event WHERE source = 'world:design/30';
DELETE FROM rita_causal WHERE source = 'world:design/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:design_ergonomics_considers_human', 'obj:kitchen_ergonomics', 'sg', 'учитывать/учесть', 'возможность:acc_pl человек:gen_sg', 0, NULL, 'world:design/30'),
  ('ev:design_form_convenient', 'obj:form_design', 'sg', 'становиться/стать', 'удобный:ins_sg_f', 0, 'удобный', 'world:design/30'),
  ('ev:design_human_uses_thing_easily', 'obj:human', 'sg', 'пользоваться', 'вещь:ins_sg легче', 0, NULL, 'world:design/30'),
  ('ev:design_contrast_color_chosen', 'word:кто-то', 'sg', 'выбирать/выбрать', 'контрастный:acc_sg_m цвет:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_inscription_noticeable', 'word:надпись', 'sg', 'становиться/стать', 'заметный:ins_sg_f', 0, 'заметный', 'world:design/30'),
  ('ev:design_human_reads_inscription_easily', 'obj:human', 'sg', 'читать/прочитать', 'надпись:acc_sg легче', 0, NULL, 'world:design/30'),
  ('ev:design_industrial_design_simplifies_form', 'obj:industrial_design', 'sg', 'упрощать/упростить', 'форма:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_form_simple', 'obj:form_design', 'sg', 'становиться/стать', 'простой:ins_sg_f', 0, 'простой', 'world:design/30'),
  ('ev:design_simple_form_lowers_cost', 'obj:form_design', 'sg', 'снижать/снизить', 'стоимость:acc_sg изделие:gen_sg', 0, NULL, 'world:design/30'),
  ('ev:design_goods_cheaper', 'obj:goods', 'sg', 'дешеветь/подешеветь', '', 0, 'дешёвый', 'world:design/30'),
  ('ev:design_buyer_chooses_goods', 'obj:human', 'sg', 'покупать/купить', 'товар:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_designer_draws_logo', 'word:дизайнер', 'sg', 'рисовать/нарисовать', 'логотип:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_logo_marks_organization', 'obj:logo', 'sg', 'обозначать/обозначить', 'организация:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_buyer_recognizes_organization', 'obj:human', 'sg', 'узнавать/узнать', 'организация:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_large_font_chosen', 'word:кто-то', 'sg', 'выбирать/выбрать', 'крупный:acc_sg_m шрифт:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_text_readable', 'obj:text', 'sg', 'читаться', 'легче', 0, NULL, 'world:design/30'),
  ('ev:design_human_reads_text_easily', 'obj:human', 'sg', 'читать/прочитать', 'текст:acc_sg легче', 0, NULL, 'world:design/30'),
  ('ev:design_composition_guides_eye', 'obj:composition', 'sg', 'направлять/направить', 'взгляд:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_human_notices_main', 'obj:human', 'sg', 'замечать/заметить', 'главное', 0, NULL, 'world:design/30'),
  ('ev:design_color_influences_mood', 'obj:color', 'sg', 'влиять/повлиять', 'на настроение:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_mood_changes', 'obj:mood_state', 'sg', 'меняться', '', 0, NULL, 'world:design/30'),
  ('ev:design_interior_plans_light', 'obj:interior_design', 'sg', 'учитывать/учесть', 'освещение:acc_sg', 0, NULL, 'world:design/30'),
  ('ev:design_room_comfortable', 'obj:room', 'sg', 'становиться/стать', 'удобный:ins_sg_f', 0, 'удобный', 'world:design/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:design_ergonomics_considers_human', 'ev:design_form_convenient', 1, 'world:design/30'),
  ('ev:design_form_convenient', 'ev:design_human_uses_thing_easily', 1, 'world:design/30'),
  ('ev:design_contrast_color_chosen', 'ev:design_inscription_noticeable', 1, 'world:design/30'),
  ('ev:design_inscription_noticeable', 'ev:design_human_reads_inscription_easily', 1, 'world:design/30'),
  ('ev:design_industrial_design_simplifies_form', 'ev:design_form_simple', 1, 'world:design/30'),
  ('ev:design_form_simple', 'ev:design_simple_form_lowers_cost', 1, 'world:design/30'),
  ('ev:design_simple_form_lowers_cost', 'ev:design_goods_cheaper', 1, 'world:design/30'),
  ('ev:design_goods_cheaper', 'ev:design_buyer_chooses_goods', 1, 'world:design/30'),
  ('ev:design_designer_draws_logo', 'ev:design_logo_marks_organization', 1, 'world:design/30'),
  ('ev:design_logo_marks_organization', 'ev:design_buyer_recognizes_organization', 1, 'world:design/30'),
  ('ev:design_large_font_chosen', 'ev:design_text_readable', 1, 'world:design/30'),
  ('ev:design_text_readable', 'ev:design_human_reads_text_easily', 1, 'world:design/30'),
  ('ev:design_composition_guides_eye', 'ev:design_human_notices_main', 1, 'world:design/30'),
  ('ev:design_color_influences_mood', 'ev:design_mood_changes', 1, 'world:design/30'),
  ('ev:design_interior_plans_light', 'ev:design_room_comfortable', 1, 'world:design/30');
