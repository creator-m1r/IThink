-- Рита — призма и крепёж (docs/ai-cad/autonomous/16-RITA.md, «Крепёж»): правильный многоугольник по оси Z
-- (шестигранник под ключ) и изделия по пропорциям ISO: болт с шестигранной головкой (ISO 4017), гайка (ISO 4032),
-- шайба (ISO 7089), шестигранная стойка, шпилька. Номинал резьбы — из фразы («болт М10×50»), остальное — от него.

REPLACE INTO rita_command (name, kind, title_ru, help_ru, kernel, ord) VALUES
  ('prism', 'create', 'Призма', 'правильный многоугольник, выдавленный вверх: шестигранник под ключ (головка болта, гайка, стойка), n сторон', 'createExtrude', 18);
UPDATE rita_command SET example_ru = 'Головка — шестигранник под ключ 16 высотой 6.4', example_rcl = 'prism name=головка s=16 h=6.4' WHERE name = 'prism';
REPLACE INTO rita_slot (command, slot, type, need, dflt, ord, title_ru) VALUES
  ('prism', 'name', 'name', NULL, NULL, 0, 'имя'),
  ('prism', 'n', 'int', NULL, '6', 1, 'сторон (6 — шестигранник)'),
  ('prism', 's', 'len', 's', NULL, 2, 'размер под ключ (между гранями)'),
  ('prism', 'd', 'len', 's', NULL, 3, 'диаметр по вершинам'),
  ('prism', 'h', 'len', 'h', NULL, 4, 'высота'),
  ('prism', 'at', 'vec3', NULL, NULL, 5, 'центр низа'),
  ('prism', 'on', 'body', NULL, NULL, 6, 'стоит на теле'),
  ('prism', 'count', 'int', NULL, NULL, 21, 'сколько одинаковых (в точках at)'),
  ('prism', 'color', 'enum:mat', NULL, NULL, 7, 'материал');
REPLACE INTO rita_lexeme (form, concept, w, mode, lang) VALUES
  ('призма', 'cmd:prism', 3, 'stem', 'ru'), ('шестигранник', 'cmd:prism', 3, 'stem', 'ru'), ('шестигранный', 'cmd:prism', 2.5, 'stem', 'ru'),
  ('шестигранная', 'cmd:prism', 2.5, 'exact', 'ru'), ('hex', 'cmd:prism', 2.5, 'exact', 'en'), ('prism', 'cmd:prism', 3, 'stem', 'en'),
  ('под ключ', 'cue:key', 1.2, 'stem', 'ru'), ('граней', 'cue:sides', 1, 'exact', 'ru'), ('сторон', 'cue:sides', 1, 'stem', 'ru');
REPLACE INTO rita_weight (feature, target, w) VALUES ('cmd:prism', 'cmd:prism', 4);
REPLACE INTO rita_cue_slot (cue, command, slot, w) VALUES ('cue:key', 'prism', 's', 4), ('cue:sides', 'prism', 'n', 3), ('cue:height', 'prism', 'h', 3);

REPLACE INTO rita_product (name, title_ru, words, dims, defaults, template, help_ru) VALUES
  ('болт', 'Болт с шестигранной головкой', 'болт,болта,болтом,болты,болтов,винт с шестигранной головкой', 'd,L',
   'd=10;L=round(max(2*d,5*d));s=round(d*1.55+0.5);k=round(d*0.64*10)/10',
   'cylinder name=стержень d={d} h={L}
prism name=головка s={s} h={k} at=0,0,{L}
union body=стержень with=головка',
   'Стержень диаметром резьбы и шестигранная головка под ключ (ISO 4017: под ключ ≈ 1,55 d, головка ≈ 0,64 d) — одно тело'),
  ('гайка', 'Гайка', 'гайка,гайку,гайки,гайкой,гаек,шестигранная гайка,шестигранную гайку', 'd',
   'd=10;s=round(d*1.55+0.5);m=round(d*0.84*10)/10',
   'prism name=гайка s={s} h={m}
hole body=гайка d={d} face=top',
   'Шестигранник под ключ с отверстием диаметром резьбы (ISO 4032: высота ≈ 0,84 d)'),
  ('шайба', 'Шайба', 'шайба,шайбу,шайбы,шайбой,шайб,плоская шайба,плоскую шайбу', 'd',
   'd=10;D=round(d*2+0.5);t=round(max(0.5,d*0.2)*10)/10;di=round(d*1.08*10)/10',
   'tube name=шайба d={D} id={di} h={t}',
   'Плоское кольцо: наружный ≈ 2 d, отверстие с зазором, толщина ≈ 0,2 d (ISO 7089)'),
  ('шестигранная стойка', 'Шестигранная стойка', 'шестигранная стойка,шестигранную стойку,стойка шестигранная,дистанционная стойка,дистанционную стойку,стойка для платы,стойку для платы', 'd,L',
   'd=3;L=10;s=round(d*1.8)',
   'prism name=стойка s={s} h={L}
hole body=стойка d={d*0.85} face=top',
   'Шестигранник под ключ с резьбовым отверстием насквозь — держит плату над корпусом'),
  ('шпилька', 'Шпилька', 'шпилька,шпильку,шпильки,шпилек,резьбовая шпилька,резьбовую шпильку', 'd,L',
   'd=10;L=100',
   'cylinder name=шпилька d={d} h={L}',
   'Стержень диаметром резьбы');

REPLACE INTO rita_product_kind (name, base, family, purpose) VALUES
  ('болт', NULL, 'fastener', 'скрепить детали,стянуть,закрутить в'),
  ('гайка', NULL, 'fastener', 'навернуть на,затянуть болт'),
  ('шайба', NULL, 'fastener', 'под гайку,под болт,подложить под'),
  ('шестигранная стойка', NULL, 'fastener', 'поднять плату,закрепить плату'),
  ('шпилька', NULL, 'fastener', NULL);

REPLACE INTO rita_product_param (product, param, cues, pick, min_v, max_v, title_ru) VALUES
  ('болт', 'd', 'болт,винт,м', 'thread', 1.6, 64, 'резьба'), ('болт', 'L', 'x,длин', 'after', 3, 500, 'длина'),
  ('гайка', 'd', 'гайк,м', 'thread', 1.6, 64, 'резьба'),
  ('шайба', 'd', 'шайб,м', 'thread', 1.6, 64, 'под резьбу'),
  ('шестигранная стойка', 'd', 'стойк,м', 'thread', 1.6, 20, 'резьба'), ('шестигранная стойка', 'L', 'x,длин,высот', 'after', 2, 200, 'длина'),
  ('шпилька', 'd', 'шпильк,м', 'thread', 1.6, 64, 'резьба'), ('шпилька', 'L', 'x,длин', 'after', 5, 3000, 'длина');

REPLACE INTO rita_rule (id, scope, cond, level, msg_ru, advice_ru) VALUES
  ('bolt-short', 'болт', '1.5*d-L', 'warn', 'болт M{d} длиной {L} — короткий, резьба не возьмёт', 'длина от {ceil(1.5*d)} мм'),
  ('bolt-long', 'болт', 'L-20*d', 'warn', 'болт M{d} длиной {L} — длинный и гибкий', 'шпилька с гайками или болт толще');
