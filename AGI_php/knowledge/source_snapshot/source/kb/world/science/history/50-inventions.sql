-- История: изобретения как причины изменений быта (source = 'world:history/50'). Колесо ведёт к повозке и развитию
-- транспорта; письменность и книгопечатание — к книгам и росту знаний; телефон, радио, телевидение, компьютер и
-- интернет связывают людей и разносят сведения. Новые понятия ветви: радио, телевидение, повозка; остальные понятия
-- уже есть в картине мира. События связаны с существующими событиями транспорта, чтения и знаний. Договор данных —
-- Rita/docs/24-WORLD-DOMAINS.md, раздел 7.

DELETE FROM rita_concept WHERE source = 'world:history/50';
DELETE FROM rita_relation WHERE source = 'world:history/50';
DELETE FROM rita_essence WHERE source = 'world:history/50';
DELETE FROM rita_domain_member WHERE source = 'world:history/50';
DELETE FROM rita_event WHERE source = 'world:history/50';
DELETE FROM rita_causal WHERE source = 'world:history/50';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:cart', 'object', 'повозка', '', '', 'f', 'kb', 'world:history/50', 'kb', NULL),
  ('obj:radio', 'object', 'радио', '', '', 'n', 'kb', 'world:history/50', 'kb', NULL),
  ('obj:television', 'object', 'телевидение', '', '', 'n', 'kb', 'world:history/50', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:cart', 'is_a', 'obj:vehicle', NULL, 1, 'kb', 'world:history/50', 'kb'),
  ('obj:cart', 'used_for', 'act:carry_cargo', NULL, 1, 'kb', 'world:history/50', 'kb'),
  ('obj:cart', 'used_for', 'act:carry_people', NULL, 2, 'kb', 'world:history/50', 'kb'),
  ('obj:radio', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:history/50', 'kb'),
  ('obj:radio', 'used_for', 'act:learn_new', NULL, 1, 'kb', 'world:history/50', 'kb'),
  ('obj:television', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:history/50', 'kb'),
  ('obj:wheel', 'used_for', 'act:move', NULL, 1, 'kb', 'world:history/50', 'kb'),
  ('obj:phone', 'used_for', 'act:talk', NULL, 3, 'kb', 'world:history/50', 'kb'),
  ('obj:computer', 'used_for', 'act:work', NULL, 1, 'kb', 'world:history/50', 'kb'),
  ('obj:computer', 'used_for', 'act:learn_new', NULL, 2, 'kb', 'world:history/50', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:wheel', 1, 'essential', 'is_a', 'obj:part', 'колесо — круглая деталь, которая вращается вокруг оси и может служить для движения', 'world:history/50'),
  ('obj:cart', 1, 'essential', 'is_a', 'obj:vehicle', 'повозка — средство передвижения на колёсах, которое везут животные или люди', 'world:history/50'),
  ('obj:radio', 1, 'essential', 'is_a', 'obj:device', 'радио — устройство, которое принимает радиоволны и превращает их в звук', 'world:history/50'),
  ('obj:television', 1, 'essential', 'is_a', 'obj:activity', 'телевидение — передача движущегося изображения и звука на расстояние с помощью электрических сигналов', 'world:history/50');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:cart', 'world:history/50'),
  ('dom:science.history', 'obj:radio', 'world:history/50'),
  ('dom:science.history', 'obj:television', 'world:history/50'),
  ('dom:science.history', 'obj:wheel', 'world:history/50'),
  ('dom:science.history', 'obj:book', 'world:history/50'),
  ('dom:science.history', 'obj:phone', 'world:history/50'),
  ('dom:science.history', 'obj:computer', 'world:history/50');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:wheel_invented', 'obj:wheel', 'sg', 'появляться', '', 0, NULL, 'world:history/50'),
  ('ev:cart_built', 'obj:cart', 'sg', 'появляться', '', 0, NULL, 'world:history/50'),
  ('ev:transport_develops', 'obj:vehicle', 'sg', 'развиваться', '', 0, NULL, 'world:history/50'),
  ('ev:books_appear', 'obj:book', 'pl', 'появляться', '', 0, NULL, 'world:history/50'),
  ('ev:telephone_appears', 'obj:phone', 'sg', 'появляться', '', 0, NULL, 'world:history/50'),
  ('ev:radio_appears', 'obj:radio', 'sg', 'появляться', '', 0, NULL, 'world:history/50'),
  ('ev:radio_broadcasts', 'obj:radio', 'sg', 'передавать', 'звук:acc_sg', 0, NULL, 'world:history/50'),
  ('ev:television_appears', 'obj:television', 'sg', 'появляться', '', 0, NULL, 'world:history/50'),
  ('ev:television_shows', 'obj:television', 'sg', 'показывать', 'изображение:acc_sg', 0, NULL, 'world:history/50'),
  ('ev:computer_helps', 'obj:computer', 'sg', 'помогать', 'человек:dat_sg', 0, NULL, 'world:history/50'),
  ('ev:internet_connects_people', 'obj:internet', 'sg', 'соединять', 'человек:acc_pl', 0, NULL, 'world:history/50');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:wheel_invented', 'ev:cart_built', 1, 'world:history/50'),
  ('ev:cart_built', 'ev:transport_develops', 2, 'world:history/50'),
  ('ev:cart_built', 'ev:wheels_turn', 3, 'world:history/50'),
  ('ev:wheel_invented', 'ev:bicycle_goes', 4, 'world:history/50'),
  ('ev:writing_appears', 'ev:books_appear', 5, 'world:history/50'),
  ('ev:printing_appears', 'ev:printing_books', 6, 'world:history/50'),
  ('ev:books_appear', 'ev:human_reads', 7, 'world:history/50'),
  ('ev:telephone_appears', 'ev:phone_talk', 8, 'world:history/50'),
  ('ev:radio_appears', 'ev:radio_broadcasts', 9, 'world:history/50'),
  ('ev:radio_broadcasts', 'ev:human_learns_new', 10, 'world:history/50'),
  ('ev:television_appears', 'ev:television_shows', 11, 'world:history/50'),
  ('ev:television_shows', 'ev:human_learns_new', 12, 'world:history/50'),
  ('ev:computers_appear', 'ev:computer_helps', 13, 'world:history/50'),
  ('ev:computer_helps', 'ev:tasks_solved', 14, 'world:history/50'),
  ('ev:internet_appears', 'ev:internet_connects_people', 15, 'world:history/50'),
  ('ev:internet_connects_people', 'ev:human_talks', 16, 'world:history/50');
