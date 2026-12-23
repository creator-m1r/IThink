-- Материаловедение: волокнистые материалы, пористые структуры, дефекты и поверхностная обработка.
-- Метка строк — source = 'world:materials/170'. Источники: Большая российская энциклопедия,
-- статьи «Композиционные материалы», «Керамика», «Термическая обработка металлов» и
-- «Химико-термическая обработка»; учебник материаловедения для технических вузов.

DELETE FROM rita_concept WHERE source = 'world:materials/170';
DELETE FROM rita_relation WHERE source = 'world:materials/170';
DELETE FROM rita_essence WHERE source = 'world:materials/170';
DELETE FROM rita_domain_member WHERE source = 'world:materials/170';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:glass_fiber', 'object', 'волокно', 'стеклянный', '', 'n', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:fiber_composite', 'object', 'композит', 'волокнистый', '', 'm', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:elastomer', 'object', 'полимер', 'эластомерный', '', 'm', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:rubber_material', 'object', 'резина', '', '', 'f', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:ceramic_material', 'object', 'материал', 'керамический', '', 'm', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:glass_material', 'object', 'материал', 'стеклянный', '', 'm', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:metal_foam', 'object', 'материал', 'пенометаллический', '', 'm', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:grain_size_distribution', 'object', 'распределение', '', 'размер:gen_pl зерно:gen_pl', 'n', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:crystal_defect', 'object', 'дефект', 'кристаллический', '', 'm', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:intermetallic_compound', 'object', 'соединение', 'интерметаллический', '', 'n', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:phase_fraction', 'object', 'доля', 'фазовый', '', 'f', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:macrostructure', 'object', 'макроструктура', '', '', 'f', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:surface_treatment', 'object', 'обработка', 'поверхностный', '', 'f', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:diffusion_coating', 'object', 'покрытие', 'диффузионный', '', 'n', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:shot_peening', 'object', 'упрочнение', 'дробеструйный', '', 'n', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:carburizing', 'object', 'цементация', '', '', 'f', 'kb', 'world:materials/170', 'kb', NULL),
  ('obj:nitriding', 'object', 'азотирование', '', '', 'n', 'kb', 'world:materials/170', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:glass_fiber', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:fiber_composite', 'is_a', 'obj:composite', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:elastomer', 'is_a', 'obj:polymer', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:rubber_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:ceramic_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:glass_material', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:metal_foam', 'is_a', 'obj:material', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:grain_size_distribution', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:crystal_defect', 'is_a', 'obj:material_defect', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:intermetallic_compound', 'is_a', 'obj:substance', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:phase_fraction', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:macrostructure', 'is_a', 'obj:material_structure', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:surface_treatment', 'is_a', 'obj:processing', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:diffusion_coating', 'is_a', 'obj:material_coating', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:shot_peening', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:carburizing', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:nitriding', 'is_a', 'obj:activity', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:fiber_composite', 'has_part', 'obj:glass_fiber', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:surface_treatment', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:diffusion_coating', 'used_for', 'act:make_things', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:shot_peening', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:carburizing', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/170', 'kb'),
  ('obj:nitriding', 'used_for', 'act:process', NULL, 1, 'kb', 'world:materials/170', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:glass_fiber', 1, 'essential', 'is_a', 'obj:material', 'стеклянное волокно — тонкое волокно из стекла, применяемое как армирующий материал', 'world:materials/170'),
  ('obj:glass_fiber', 2, 'fact', 'fact', '', 'Стеклянные волокна используют для армирования полимерных композитов.', 'world:materials/170'),
  ('obj:fiber_composite', 1, 'essential', 'is_a', 'obj:composite', 'волокнистый композит — композит, в котором армирующим компонентом служат волокна', 'world:materials/170'),
  ('obj:fiber_composite', 2, 'fact', 'fact', '', 'Свойства волокнистого композита зависят от направления волокон.', 'world:materials/170'),
  ('obj:elastomer', 1, 'essential', 'is_a', 'obj:polymer', 'эластомерный полимер — полимер, способный к большим обратимым деформациям', 'world:materials/170'),
  ('obj:rubber_material', 1, 'essential', 'is_a', 'obj:material', 'резина — эластичный материал на основе вулканизированного каучука', 'world:materials/170'),
  ('obj:ceramic_material', 1, 'essential', 'is_a', 'obj:material', 'керамический материал — неорганический материал, полученный формованием и термической обработкой минерального сырья', 'world:materials/170'),
  ('obj:glass_material', 1, 'essential', 'is_a', 'obj:material', 'стеклянный материал — неорганический материал в основном аморфного строения, полученный охлаждением расплава', 'world:materials/170'),
  ('obj:metal_foam', 1, 'essential', 'is_a', 'obj:material', 'пенометаллический материал — металлический материал с системой пор, заполненных газом', 'world:materials/170'),
  ('obj:grain_size_distribution', 1, 'essential', 'is_a', 'obj:physical_quantity', 'распределение размеров зёрен — описание долей зёрен разных размеров в поликристаллическом материале', 'world:materials/170'),
  ('obj:crystal_defect', 1, 'essential', 'is_a', 'obj:material_defect', 'кристаллический дефект — отклонение строения кристаллической решётки от идеального порядка', 'world:materials/170'),
  ('obj:intermetallic_compound', 1, 'essential', 'is_a', 'obj:substance', 'интерметаллическое соединение — химическое соединение двух или нескольких металлов с упорядоченной структурой', 'world:materials/170'),
  ('obj:phase_fraction', 1, 'essential', 'is_a', 'obj:physical_quantity', 'фазовая доля — доля материала, приходящаяся на определённую фазу', 'world:materials/170'),
  ('obj:macrostructure', 1, 'essential', 'is_a', 'obj:material_structure', 'макроструктура — строение материала, различимое без увеличения или при малом увеличении', 'world:materials/170'),
  ('obj:surface_treatment', 1, 'essential', 'is_a', 'obj:processing', 'поверхностная обработка — изменение состава, структуры или свойств поверхностного слоя материала', 'world:materials/170'),
  ('obj:diffusion_coating', 1, 'essential', 'is_a', 'obj:material_coating', 'диффузионное покрытие — поверхностный слой, образованный диффузионным внедрением другого элемента в материал', 'world:materials/170'),
  ('obj:shot_peening', 1, 'essential', 'is_a', 'obj:activity', 'дробеструйное упрочнение — обработка поверхности ударами мелких металлических или керамических частиц', 'world:materials/170'),
  ('obj:carburizing', 1, 'essential', 'is_a', 'obj:activity', 'цементация — насыщение поверхностного слоя стали углеродом при нагреве', 'world:materials/170'),
  ('obj:nitriding', 1, 'essential', 'is_a', 'obj:activity', 'азотирование — насыщение поверхностного слоя стали азотом для повышения его твёрдости и износостойкости', 'world:materials/170');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.materials', 'obj:glass_fiber', 'world:materials/170'),
  ('dom:technology.materials', 'obj:fiber_composite', 'world:materials/170'),
  ('dom:technology.materials', 'obj:elastomer', 'world:materials/170'),
  ('dom:technology.materials', 'obj:rubber_material', 'world:materials/170'),
  ('dom:technology.materials', 'obj:ceramic_material', 'world:materials/170'),
  ('dom:technology.materials', 'obj:glass_material', 'world:materials/170'),
  ('dom:technology.materials', 'obj:metal_foam', 'world:materials/170'),
  ('dom:technology.materials', 'obj:grain_size_distribution', 'world:materials/170'),
  ('dom:technology.materials', 'obj:crystal_defect', 'world:materials/170'),
  ('dom:technology.materials', 'obj:intermetallic_compound', 'world:materials/170'),
  ('dom:technology.materials', 'obj:phase_fraction', 'world:materials/170'),
  ('dom:technology.materials', 'obj:macrostructure', 'world:materials/170'),
  ('dom:technology.materials', 'obj:surface_treatment', 'world:materials/170'),
  ('dom:technology.materials', 'obj:diffusion_coating', 'world:materials/170'),
  ('dom:technology.materials', 'obj:shot_peening', 'world:materials/170'),
  ('dom:technology.materials', 'obj:carburizing', 'world:materials/170'),
  ('dom:technology.materials', 'obj:nitriding', 'world:materials/170');
