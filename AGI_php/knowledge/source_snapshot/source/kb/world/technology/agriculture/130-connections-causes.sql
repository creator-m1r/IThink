-- Сельское хозяйство: связи производственного цикла и причины изменений почвы,
-- растений, урожая и продукции после уборки.
-- Метка строк — source = 'world:agriculture/130'.
-- Источники сведений: Большая российская энциклопедия, статьи «Растениеводство»,
-- «Плодородие почвы», «Урожайность», «Элеватор», «Севооборот»; учебник
-- «Технология сельскохозяйственного производства».

DELETE FROM rita_relation WHERE source = 'world:agriculture/130';
DELETE FROM rita_event WHERE source = 'world:agriculture/130';
DELETE FROM rita_causal WHERE source = 'world:agriculture/130';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:agriculture_ind', 'has_part', 'obj:agricultural_land', NULL, 5, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:crop_farming', 'has_part', 'obj:agri_crop', NULL, 5, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:agri_crop', 'has_part', 'obj:seed', NULL, 1, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:grain_crop', 'has_part', 'obj:agri_grain', NULL, 1, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:agricultural_land', 'has_part', 'obj:field', NULL, 1, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:soil', 'has_quality', 'obj:soil_fertility', NULL, 1, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:harvest', 'has_quality', 'obj:crop_yield', NULL, 1, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:agricultural_product', 'has_part', 'obj:agri_grain', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:crop_farming', 'used_for', 'act:grow', NULL, 1, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:soil_tillage', 'used_for', 'act:process', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:fertilization', 'used_for', 'act:process', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:weed_control', 'used_for', 'act:process', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:harvesting', 'used_for', 'act:carry_cargo', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:grain_bin', 'used_for', 'act:store', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:grain_dryer', 'used_for', 'act:process', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:manure_storage', 'used_for', 'act:store', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:manure', 'used_for', 'act:grow', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:pasture_rotation', 'part_of', 'obj:livestock_farming', NULL, 2, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:crop_rotation', 'part_of', 'obj:crop_farming', NULL, 5, 'kb', 'world:agriculture/130', 'kb'),
  ('obj:agri_grain', 'part_of', 'obj:agricultural_product', NULL, 1, 'kb', 'world:agriculture/130', 'kb');

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:agri130_fertilization_enriches_soil', 'obj:fertilization', 'sg', 'обогащать/обогатить', 'почва:acc_sg', 0, NULL, 'world:agriculture/130'),
  ('ev:agri130_rotation_restores_soil', 'obj:crop_rotation', 'sg', 'восстанавливать/восстановить', 'плодородие:acc_sg почва:gen_sg', 0, NULL, 'world:agriculture/130'),
  ('ev:agri130_weed_control_reduces_weeds', 'obj:weed_control', 'sg', 'уменьшать/уменьшить', 'сорняк:acc_pl', 0, NULL, 'world:agriculture/130'),
  ('ev:agri130_drip_irrigation_waters_field', 'obj:drip_irrigation', 'sg', 'орошать/оросить', 'поле:acc_sg', 0, NULL, 'world:agriculture/130'),
  ('ev:agri130_crop_monitoring_observes_crop', 'obj:crop_monitoring', 'sg', 'наблюдать', 'посев:acc_sg', 0, NULL, 'world:agriculture/130'),
  ('ev:agri130_harvesting_collects_grain', 'obj:harvesting', 'sg', 'собирать/собрать', 'зерно:acc_sg', 0, NULL, 'world:agriculture/130'),
  ('ev:agri130_grain_dryer_dries_grain', 'obj:grain_dryer', 'sg', 'сушить/высушить', 'зерно:acc_sg', 0, NULL, 'world:agriculture/130'),
  ('ev:agri130_grain_bin_stores_grain', 'obj:grain_bin', 'sg', 'хранить/сохранить', 'зерно:acc_sg', 0, NULL, 'world:agriculture/130'),
  ('ev:agri130_manure_storage_stores_manure', 'obj:manure_storage', 'sg', 'хранить/сохранить', 'навоз:acc_sg', 0, NULL, 'world:agriculture/130'),
  ('ev:agri130_pasture_rotation_restores_pasture', 'obj:pasture_rotation', 'sg', 'восстанавливать/восстановить', 'пастбище:acc_sg', 0, NULL, 'world:agriculture/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:agri130_fertilization_enriches_soil', 'ev:agri_fertilizer_feeds', 1, 'world:agriculture/130'),
  ('ev:agri130_rotation_restores_soil', 'ev:agri_farm_grows', 2, 'world:agriculture/130'),
  ('ev:agri130_weed_control_reduces_weeds', 'ev:agri_farm_grows', 3, 'world:agriculture/130'),
  ('ev:agri130_drip_irrigation_waters_field', 'ev:agri_seedlings_emerge', 1, 'world:agriculture/130'),
  ('ev:agri130_crop_monitoring_observes_crop', 'ev:agri_farm_grows', 4, 'world:agriculture/130'),
  ('ev:agri130_harvesting_collects_grain', 'ev:agri_elevator_receives', 2, 'world:agriculture/130'),
  ('ev:agri130_grain_dryer_dries_grain', 'ev:agri_elevator_stores', 2, 'world:agriculture/130'),
  ('ev:agri130_grain_bin_stores_grain', 'ev:agri_tractor_carries_to_mill', 2, 'world:agriculture/130'),
  ('ev:agri130_manure_storage_stores_manure', 'ev:agri_fertilizer_feeds', 2, 'world:agriculture/130'),
  ('ev:agri130_pasture_rotation_restores_pasture', 'ev:agri_cow_rests', 2, 'world:agriculture/130');
