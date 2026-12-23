-- Ботаника: дополнительные структуры, методы и явления.
-- Метка строк — source = 'world:botany/620'.

DELETE FROM rita_concept WHERE source = 'world:botany/620';
DELETE FROM rita_relation WHERE source = 'world:botany/620';
DELETE FROM rita_essence WHERE source = 'world:botany/620';
DELETE FROM rita_domain_member WHERE source = 'world:botany/620';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:trichome', 'object', 'волосок', 'растительный', '', 'm', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:cuticle', 'object', 'кутикула', '', '', 'f', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:collenchyma', 'object', 'колленхима', '', '', 'f', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:sclerenchyma', 'object', 'склеренхима', '', '', 'f', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:senescence', 'object', 'старение', '', 'растение:gen_sg', 'n', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:abscission', 'object', 'опадение', '', 'лист:gen_sg', 'n', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:apomixis', 'object', 'апомиксис', '', '', 'm', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:vernalization', 'object', 'яровизация', '', '', 'f', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:etiolation', 'object', 'изменение', 'световой', '', 'n', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:thigmotropism', 'object', 'рост', 'контактный', '', 'm', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:allelopathy', 'object', 'влияние', 'химический', '', 'n', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:herbarium', 'object', 'гербарий', '', '', 'm', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:plant_press', 'object', 'пресс', 'гербарный', '', 'm', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:botanical_garden', 'object', 'сад', 'ботанический', '', 'm', 'kb', 'world:botany/620', 'kb', NULL),
  ('obj:root_pressure', 'object', 'давление', 'корневой', '', 'n', 'kb', 'world:botany/620', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:trichome', 'is_a', 'obj:plant_organ', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:cuticle', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:collenchyma', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:sclerenchyma', 'is_a', 'obj:tissue', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:senescence', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:abscission', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:apomixis', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:vernalization', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:etiolation', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:thigmotropism', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:allelopathy', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:herbarium', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:plant_press', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:botanical_garden', 'is_a', 'obj:place', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:root_pressure', 'is_a', 'obj:natural_phenomenon', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:trichome', 'part_of', 'obj:epidermis', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:cuticle', 'part_of', 'obj:epidermis', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:collenchyma', 'part_of', 'obj:plant', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:sclerenchyma', 'part_of', 'obj:plant', NULL, 1, 'kb', 'world:botany/620', 'kb'),
  ('obj:plant_press', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:botany/620', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:trichome', 1, 'essential', 'is_a', 'obj:plant_organ', 'растительный волосок — вырост покровной ткани растения, выполняющий защитную или выделительную функцию', 'world:botany/620'),
  ('obj:cuticle', 1, 'essential', 'is_a', 'obj:tissue', 'кутикула — непроницаемый слой на наружной поверхности покровной ткани растения, уменьшающий потерю воды', 'world:botany/620'),
  ('obj:collenchyma', 1, 'essential', 'is_a', 'obj:tissue', 'колленхима — живая механическая ткань растения с неравномерно утолщёнными стенками клеток', 'world:botany/620'),
  ('obj:sclerenchyma', 1, 'essential', 'is_a', 'obj:tissue', 'склеренхима — механическая ткань растения с толстыми одревесневшими стенками клеток', 'world:botany/620'),
  ('obj:senescence', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'старение растения — природное явление постепенного снижения функций клеток и органов растения в конце их развития', 'world:botany/620'),
  ('obj:abscission', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'опадение листа — природное явление отделения листа от побега в специальной зоне', 'world:botany/620'),
  ('obj:apomixis', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'апомиксис — природное явление образования семени без обычного оплодотворения', 'world:botany/620'),
  ('obj:vernalization', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'яровизация — природное явление ускорения цветения растения после воздействия пониженной температуры', 'world:botany/620'),
  ('obj:etiolation', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'световое изменение — изменение развития растения при недостатке света, сопровождаемое вытягиванием побега и ослаблением окраски', 'world:botany/620'),
  ('obj:thigmotropism', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'контактный рост — природное явление направленного роста органа растения в ответ на прикосновение', 'world:botany/620'),
  ('obj:allelopathy', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'химическое влияние — природное явление влияния химических веществ одного растения на другое', 'world:botany/620'),
  ('obj:herbarium', 1, 'essential', 'is_a', 'obj:place', 'гербарий — собрание высушенных образцов растений, сохраняемых для изучения и сравнения', 'world:botany/620'),
  ('obj:plant_press', 1, 'essential', 'is_a', 'obj:device', 'гербарный пресс — устройство для распрямления и высушивания растения между листами материала', 'world:botany/620'),
  ('obj:botanical_garden', 1, 'essential', 'is_a', 'obj:place', 'ботанический сад — место, где выращивают, изучают и сохраняют коллекции растений', 'world:botany/620'),
  ('obj:root_pressure', 1, 'essential', 'is_a', 'obj:natural_phenomenon', 'корневое давление — природное явление, при котором давление в проводящей системе корня способствует подъёму воды в растении', 'world:botany/620');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:trichome', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:cuticle', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:collenchyma', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:sclerenchyma', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:senescence', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:abscission', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:apomixis', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:vernalization', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:etiolation', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:thigmotropism', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:allelopathy', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:herbarium', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:plant_press', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:botanical_garden', 'world:botany/620'),
  ('dom:science.biology.botany', 'obj:root_pressure', 'world:botany/620');
