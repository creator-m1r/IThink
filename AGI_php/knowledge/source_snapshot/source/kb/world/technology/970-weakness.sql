-- Техника: слабые места изделий и материалов и чем их усилить (Rita/docs/24-WORLD-DOMAINS.md, раздел 4;
-- Rita/docs/25-MIND.md, раздел 4.8). Слабое место — часть или материал, вид отказа и событие-причина; средство —
-- по виду отказа и тому, к чему оно применимо. Материал сильнее Рита ищет сама по rita_measure.
-- Метка строк — source = 'world:technology/970'. Источники: Большая российская энциклопедия, статьи «Износ»,
-- «Коррозия металлов», «Гниение древесины»; ГОСТ 19917-2014 «Мебель для сидения и лежания. Общие технические
-- условия» (испытания на прочность соединений); USDA Forest Products Laboratory, Wood Handbook, глава 14.

DELETE FROM rita_concept WHERE source = 'world:technology/970';
DELETE FROM rita_relation WHERE source = 'world:technology/970';
DELETE FROM rita_essence WHERE source = 'world:technology/970';
DELETE FROM rita_domain_member WHERE source = 'world:technology/970';
DELETE FROM rita_event WHERE source = 'world:technology/970';
DELETE FROM rita_causal WHERE source = 'world:technology/970';
DELETE FROM rita_weakness WHERE source LIKE 'world:technology/970%';
DELETE FROM rita_remedy WHERE source LIKE 'world:technology/970%';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:loosening', 'object', 'расшатывание', '', '', 'n', 'kb', 'world:technology/970', 'kb', NULL),
  ('obj:rot', 'object', 'гниение', '', '', 'n', 'kb', 'world:technology/970', 'kb', NULL),
  ('obj:apron_rail', 'object', 'царга', '', '', 'f', 'kb', 'world:technology/970', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:loosening', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:technology/970', 'kb'),
  ('obj:rot', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:technology/970', 'kb'),
  ('obj:apron_rail', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:technology/970', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:loosening', 1, 'essential', 'is_a', 'obj:feature', 'расшатывание — появление люфта в соединении деталей от повторяющейся нагрузки', 'world:technology/970'),
  ('obj:rot', 1, 'essential', 'is_a', 'obj:feature', 'гниение — разрушение древесины грибами, которое начинается от сырости', 'world:technology/970'),
  ('obj:apron_rail', 1, 'essential', 'is_a', 'obj:part', 'царга — брусок-перемычка, который соединяет ножки мебели под столешницей или сиденьем в жёсткую раму', 'world:technology/970');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology', 'obj:loosening', 'world:technology/970'),
  ('dom:technology', 'obj:rot', 'world:technology/970'),
  ('dom:technology', 'obj:apron_rail', 'world:technology/970');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:wood_gets_wet', 'obj:wood', 'sg', 'намокать/намокнуть', '', 0, NULL, 'world:technology/970'),
  ('ev:wood_rots', 'obj:wood', 'sg', 'гнить/сгнить', '', 0, NULL, 'world:technology/970');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:wood_gets_wet', 'ev:wood_rots', 1, 'world:technology/970');

REPLACE INTO rita_weakness (concept, n, part, failure, cause_ev, note_ru, source) VALUES
  ('obj:table', 1, 'obj:leg', 'obj:loosening', 'ev:repeated_load', 'ножки расшатываются там, где крепятся к столешнице: каждая нагрузка сбоку давит на это соединение, как на рычаг', 'world:technology/970'),
  ('obj:chair', 1, 'obj:leg', 'obj:loosening', 'ev:repeated_load', 'ножки расшатываются в местах соединения с сиденьем, особенно когда на стуле качаются', 'world:technology/970'),
  ('obj:chair', 2, 'obj:back', 'obj:fracture', 'ev:load_exceeds_strength', 'спинка ломается у основания, когда на неё сильно откидываются', 'world:technology/970'),
  ('obj:hammer', 1, 'obj:handle', 'obj:fracture', 'ev:load_exceeds_strength', 'рукоятка ломается у бойка от ударов вскользь', 'world:technology/970'),
  ('obj:hammer', 2, 'obj:hammer_head', 'obj:loosening', 'ev:repeated_load', 'боёк расшатывается на рукоятке, когда дерево рассыхается', 'world:technology/970'),
  ('obj:wood', 1, '', 'obj:rot', 'ev:wood_gets_wet', 'дерево гниёт и коробится от сырости', 'world:technology/970'),
  ('obj:steel', 1, '', 'obj:corrosion', 'ev:water_on_iron', 'сталь ржавеет во влажном воздухе и в воде', 'world:technology/970'),
  ('obj:iron', 1, '', 'obj:corrosion', 'ev:water_on_iron', 'железо ржавеет во влажном воздухе и в воде', 'world:technology/970'),
  ('obj:knife', 1, '', 'obj:wear', 'ev:knife_cuts', 'лезвие тупится от трения о разрезаемый материал', 'world:technology/970');

REPLACE INTO rita_remedy (failure, n, target, kind, obj, note_ru, source) VALUES
  ('obj:loosening', 1, 'obj:leg', 'joint', 'obj:apron_rail', 'соединить ножки царгами — перемычками под столешницей или сиденьем: они держат ножки жёсткой рамой', 'world:technology/970'),
  ('obj:loosening', 2, 'obj:hammer_head', 'joint', '', 'расклинить боёк металлическим клином и хранить молоток вдали от батареи', 'world:technology/970'),
  ('obj:loosening', 3, '*', 'joint', '', 'собирать соединения на клей и стяжки и подтягивать их, когда разболтаются', 'world:technology/970'),
  ('obj:fracture', 1, '*', 'form', '', 'сделать сечение толще и убрать резкие переходы: трещины начинаются именно там', 'world:technology/970'),
  ('obj:fracture', 2, '*', 'material', '', 'взять материал прочнее', 'world:technology/970'),
  ('obj:corrosion', 1, 'obj:iron', 'coating', '', 'покрыть краской или цинком либо взять нержавеющую сталь', 'world:technology/970'),
  ('obj:corrosion', 2, '*', 'coating', '', 'защитить покрытием и держать сухим', 'world:technology/970'),
  ('obj:rot', 1, 'obj:wood', 'coating', '', 'пропитать антисептиком, покрыть лаком или маслом и беречь от сырости', 'world:technology/970'),
  ('obj:wear', 1, 'obj:knife', 'process', '', 'закалить рабочую кромку и вовремя затачивать', 'world:technology/970');
