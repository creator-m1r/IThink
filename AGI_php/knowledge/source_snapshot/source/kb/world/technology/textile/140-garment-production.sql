-- Текстиль и одежда: базовые понятия проектирования, изготовления и обращения со швейными изделиями.
-- Метка строк — source = 'world:textile/140'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники сведений: учебник «Технология обработки текстильных материалов» и учебник
-- «Материаловедение швейного производства».

DELETE FROM rita_concept WHERE source = 'world:textile/140';
DELETE FROM rita_relation WHERE source = 'world:textile/140';
DELETE FROM rita_essence WHERE source = 'world:textile/140';
DELETE FROM rita_domain_member WHERE source = 'world:textile/140';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:sewn_garment', 'object', 'изделие', 'швейный', '', 'n', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:garment_construction', 'object', 'конструирование', '', 'одежда:gen_sg', 'n', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:garment_modeling', 'object', 'моделирование', '', 'одежда:gen_sg', 'n', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:garment_fitting', 'object', 'примерка', '', 'одежда:gen_sg', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:garment_fit', 'object', 'посадка', '', 'одежда:gen_sg', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:garment_size', 'object', 'размер', '', 'одежда:gen_sg', 'm', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:dart', 'object', 'вытачка', '', '', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:garment_pleat', 'object', 'складка', '', 'одежда:gen_sg', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:hem', 'object', 'подгибка', '', '', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:seam_allowance', 'object', 'припуск', '', 'на шов:acc_sg', 'm', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:grainline', 'object', 'нить', 'долевой', '', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:overlock_machine', 'object', 'машина', 'обмёточный', '', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:pressing', 'object', 'глажение', '', '', 'n', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:wet_heat_treatment', 'object', 'термообработка', '', 'текстиль:gen_sg', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:textile_marking', 'object', 'разметка', 'текстильный', '', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:textile_quality_control', 'object', 'контроль', '', 'качество:gen_sg текстиль:gen_sg', 'm', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:textile_recycling', 'object', 'переработка', '', 'текстиль:gen_sg', 'f', 'kb', 'world:textile/140', 'kb', NULL),
  ('obj:garment_production', 'object', 'производство', 'швейный', '', 'n', 'kb', 'world:textile/140', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:sewn_garment', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_construction', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_modeling', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_fitting', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_fit', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_size', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:dart', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_pleat', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:hem', 'is_a', 'obj:part', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:seam_allowance', 'is_a', 'obj:feature', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:grainline', 'is_a', 'obj:textile_thread', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:overlock_machine', 'is_a', 'obj:machine', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:pressing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:wet_heat_treatment', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:textile_marking', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:textile_quality_control', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:textile_recycling', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_production', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:sewn_garment', 'made_from', 'obj:fabric', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:sewn_garment', 'has_part', 'obj:seam', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:sewn_garment', 'has_part', 'obj:dart', NULL, 2, 'kb', 'world:textile/140', 'kb'),
  ('obj:sewn_garment', 'has_part', 'obj:hem', NULL, 3, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_construction', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_modeling', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_fitting', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:overlock_machine', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:pressing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:wet_heat_treatment', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:textile_marking', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:textile_quality_control', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:textile_recycling', 'used_for', 'act:process', NULL, 1, 'kb', 'world:textile/140', 'kb'),
  ('obj:garment_production', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:textile/140', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:sewn_garment', 1, 'essential', 'is_a', 'obj:artifact', 'швейное изделие — изделие из текстильного материала, детали которого соединены швами', 'world:textile/140'),
  ('obj:garment_construction', 1, 'essential', 'is_a', 'obj:activity', 'конструирование одежды — разработка формы и чертежей деталей будущего изделия', 'world:textile/140'),
  ('obj:garment_modeling', 1, 'essential', 'is_a', 'obj:activity', 'моделирование одежды — разработка внешнего вида изделия на основе его конструкции', 'world:textile/140'),
  ('obj:garment_fitting', 1, 'essential', 'is_a', 'obj:activity', 'примерка одежды — проверка изделия на человеке для уточнения размера и формы', 'world:textile/140'),
  ('obj:garment_fit', 1, 'essential', 'is_a', 'obj:feature', 'посадка одежды — соответствие формы изделия размерам и форме тела', 'world:textile/140'),
  ('obj:garment_size', 1, 'essential', 'is_a', 'obj:feature', 'размер одежды — условное обозначение размеров тела, которым соответствует изделие', 'world:textile/140'),
  ('obj:dart', 1, 'essential', 'is_a', 'obj:part', 'вытачка — клиновидный шов или складка, формирующая объём детали одежды', 'world:textile/140'),
  ('obj:garment_pleat', 1, 'essential', 'is_a', 'obj:part', 'складка одежды — сложенный участок материала, создающий форму или декоративный рельеф', 'world:textile/140'),
  ('obj:hem', 1, 'essential', 'is_a', 'obj:part', 'подгибка — загнутый и закреплённый край детали текстильного изделия', 'world:textile/140'),
  ('obj:seam_allowance', 1, 'essential', 'is_a', 'obj:feature', 'припуск на шов — часть материала за линией шва, оставляемая для соединения и обработки деталей', 'world:textile/140'),
  ('obj:grainline', 1, 'essential', 'is_a', 'obj:textile_thread', 'долевая нить — нить ткани, идущая вдоль основы полотна', 'world:textile/140'),
  ('obj:overlock_machine', 1, 'essential', 'is_a', 'obj:machine', 'обмёточная машина — машина для обрезания и обмётывания края текстильной детали', 'world:textile/140'),
  ('obj:pressing', 1, 'essential', 'is_a', 'obj:activity', 'глажение — обработка материала давлением и теплом для разглаживания или формования', 'world:textile/140'),
  ('obj:wet_heat_treatment', 1, 'essential', 'is_a', 'obj:activity', 'термообработка текстиля — воздействие тепла, влаги и давления для придания материалу формы', 'world:textile/140'),
  ('obj:textile_marking', 1, 'essential', 'is_a', 'obj:activity', 'текстильная разметка — нанесение линий и знаков на материал перед раскроем или шитьём', 'world:textile/140'),
  ('obj:textile_quality_control', 1, 'essential', 'is_a', 'obj:activity', 'контроль качества текстиля — проверка материала и изделия на соответствие установленным требованиям', 'world:textile/140'),
  ('obj:textile_recycling', 1, 'essential', 'is_a', 'obj:activity', 'переработка текстиля — получение материалов для повторного использования из текстильных отходов', 'world:textile/140'),
  ('obj:garment_production', 1, 'essential', 'is_a', 'obj:activity', 'швейное производство — изготовление одежды и других изделий из текстильных материалов', 'world:textile/140'),
  ('obj:sewn_garment', 2, 'fact', 'fact', '', 'Швейное изделие проходит проектирование, раскрой, соединение деталей и отделку.', 'world:textile/140'),
  ('obj:garment_fitting', 2, 'fact', 'fact', '', 'Примерку выполняют до окончательной обработки изделия, чтобы исправить форму и размер.', 'world:textile/140'),
  ('obj:overlock_machine', 2, 'fact', 'fact', '', 'Оверлочная машина одновременно обмётывает край и предотвращает осыпание ткани.', 'world:textile/140'),
  ('obj:wet_heat_treatment', 2, 'fact', 'fact', '', 'Влажно-тепловую обработку применяют при формовании деталей и окончательной отделке одежды.', 'world:textile/140'),
  ('obj:textile_recycling', 2, 'fact', 'fact', '', 'При переработке текстильные отходы сортируют по составу и виду материала.', 'world:textile/140');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.textile', 'obj:sewn_garment', 'world:textile/140'),
  ('dom:technology.textile', 'obj:garment_construction', 'world:textile/140'),
  ('dom:technology.textile', 'obj:garment_modeling', 'world:textile/140'),
  ('dom:technology.textile', 'obj:garment_fitting', 'world:textile/140'),
  ('dom:technology.textile', 'obj:garment_fit', 'world:textile/140'),
  ('dom:technology.textile', 'obj:garment_size', 'world:textile/140'),
  ('dom:technology.textile', 'obj:dart', 'world:textile/140'),
  ('dom:technology.textile', 'obj:garment_pleat', 'world:textile/140'),
  ('dom:technology.textile', 'obj:hem', 'world:textile/140'),
  ('dom:technology.textile', 'obj:seam_allowance', 'world:textile/140'),
  ('dom:technology.textile', 'obj:grainline', 'world:textile/140'),
  ('dom:technology.textile', 'obj:overlock_machine', 'world:textile/140'),
  ('dom:technology.textile', 'obj:pressing', 'world:textile/140'),
  ('dom:technology.textile', 'obj:wet_heat_treatment', 'world:textile/140'),
  ('dom:technology.textile', 'obj:textile_marking', 'world:textile/140'),
  ('dom:technology.textile', 'obj:textile_quality_control', 'world:textile/140'),
  ('dom:technology.textile', 'obj:textile_recycling', 'world:textile/140'),
  ('dom:technology.textile', 'obj:garment_production', 'world:textile/140');
