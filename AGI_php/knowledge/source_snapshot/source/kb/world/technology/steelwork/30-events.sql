-- Металлоконструкции: события отказа, их причины и способы усиления.
-- Метка строк — source = 'world:steelwork/30'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: СП 16.13330.2017 «Стальные конструкции»; ГОСТ 9.402-2004; учебник «Металлические конструкции».

DELETE FROM rita_event WHERE source = 'world:steelwork/30';
DELETE FROM rita_causal WHERE source = 'world:steelwork/30';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:steelwork_wet', 'obj:steelwork', 'sg', 'намокать/намокнуть', '', 0, 'мокрый', 'world:steelwork/30'),
  ('ev:steelwork_coating_missing', 'obj:steelwork', 'sg', 'оставаться/остаться', 'без окраска:gen_sg', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_rusts', 'obj:steelwork', 'sg', 'ржаветь', '', 0, 'ржавый', 'world:steelwork/30'),
  ('ev:steelwork_section_thins', 'obj:steelwork', 'sg', 'уменьшаться/уменьшиться', 'сечение:nom_sg', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_strength_falls', 'obj:strength', 'sg', 'снижаться/снизиться', '', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_weld_incomplete', 'obj:welded_structure', 'sg', 'содержать', 'непровар:acc_sg', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_crack_load', 'obj:part', 'sg', 'трескаться/треснуть', 'под нагрузка:ins_sg', 0, 'треснувший', 'world:steelwork/30'),
  ('ev:steelwork_upright_compressed', 'obj:steel_upright', 'sg', 'сжиматься/сжаться', '', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_upright_buckles', 'obj:steel_upright', 'sg', 'изгибаться/изогнуться', '', 0, 'изогнутый', 'world:steelwork/30'),
  ('ev:steelwork_bolts_loose', 'obj:anchor_bolt', 'pl', 'ослабевать/ослабеть', '', 0, 'слабый', 'world:steelwork/30'),
  ('ev:steelwork_joint_shakes', 'obj:joint', 'sg', 'расшатываться/расшататься', '', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_welding_heats', 'word:сварка', 'sg', 'нагревать/нагреть', 'металл:acc_sg', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_distorts', 'obj:welded_structure', 'sg', 'коробиться/покоробиться', '', 0, 'покоробленный', 'world:steelwork/30'),
  ('ev:steelwork_load_exceeds', 'obj:load', 'sg', 'превышать/превысить', 'предел:acc_sg', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_part_breaks', 'obj:part', 'sg', 'ломаться/сломаться', '', 0, 'сломанный', 'world:steelwork/30'),
  ('ev:steelwork_coating_applied', 'word:кто-то', 'sg', 'наносить/нанести', 'окраска:acc_sg', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_corrosion_slows', 'obj:anticorrosive_paint', 'sg', 'замедлять/замедлить', 'коррозия:acc_sg', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_brace_fitted', 'word:кто-то', 'sg', 'устанавливать/установить', 'связь:acc_sg', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_joint_tightened', 'word:кто-то', 'sg', 'затягивать/затянуть', 'анкерный:acc_pl болт:acc_pl', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_stiffener_fitted', 'word:кто-то', 'sg', 'ставить/поставить', 'ребро:acc_sg жёсткость:gen_sg', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_stability_increases', 'obj:steel_upright', 'sg', 'повышаться/повыситься', '', 0, NULL, 'world:steelwork/30'),
  ('ev:steelwork_joint_strengthens', 'obj:joint', 'sg', 'укрепляться/укрепиться', '', 0, 'крепкий', 'world:steelwork/30');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:steelwork_wet', 'ev:steelwork_coating_missing', 1, 'world:steelwork/30'),
  ('ev:steelwork_coating_missing', 'ev:steelwork_rusts', 2, 'world:steelwork/30'),
  ('ev:steelwork_rusts', 'ev:iron_rusts', 3, 'world:steelwork/30'),
  ('ev:iron_rusts', 'ev:steelwork_section_thins', 4, 'world:steelwork/30'),
  ('ev:steelwork_section_thins', 'ev:steelwork_strength_falls', 5, 'world:steelwork/30'),
  ('ev:steelwork_strength_falls', 'ev:steelwork_part_breaks', 6, 'world:steelwork/30'),
  ('ev:steelwork_weld_incomplete', 'ev:steelwork_crack_load', 1, 'world:steelwork/30'),
  ('ev:steelwork_crack_load', 'ev:steelwork_part_breaks', 2, 'world:steelwork/30'),
  ('ev:steelwork_upright_compressed', 'ev:steelwork_upright_buckles', 1, 'world:steelwork/30'),
  ('ev:steelwork_upright_buckles', 'ev:steelwork_strength_falls', 2, 'world:steelwork/30'),
  ('ev:steelwork_bolts_loose', 'ev:steelwork_joint_shakes', 1, 'world:steelwork/30'),
  ('ev:steelwork_joint_shakes', 'ev:steelwork_part_breaks', 2, 'world:steelwork/30'),
  ('ev:steelwork_welding_heats', 'ev:steelwork_distorts', 1, 'world:steelwork/30'),
  ('ev:steelwork_distorts', 'ev:steelwork_strength_falls', 2, 'world:steelwork/30'),
  ('ev:steelwork_load_exceeds', 'ev:steelwork_part_breaks', 1, 'world:steelwork/30'),
  ('ev:steelwork_coating_applied', 'ev:steelwork_corrosion_slows', 3, 'world:steelwork/30'),
  ('ev:steelwork_brace_fitted', 'ev:steelwork_stability_increases', 3, 'world:steelwork/30'),
  ('ev:steelwork_joint_tightened', 'ev:steelwork_joint_strengthens', 3, 'world:steelwork/30'),
  ('ev:steelwork_stiffener_fitted', 'ev:steelwork_stability_increases', 4, 'world:steelwork/30');
