-- Химия: электрохимия и коррозия, события и причинные цепочки задачи 3.
-- Метка строк: world:chemistry/130. Источники: IUPAC Gold Book, статьи
-- «electrochemistry», «electrolysis», «electrode» и «corrosion»; учебник химии,
-- 9 класс; Большая российская энциклопедия, статьи «Коррозия металлов» и «Хром».

DELETE FROM rita_event WHERE source = 'world:chemistry/130';
DELETE FROM rita_causal WHERE source = 'world:chemistry/130';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:chem_water_wets_iron130', 'obj:water', 'sg', 'смачивать/смочить', 'железо:acc_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_oxygen_reaches_iron130', 'obj:iron', 'sg', 'получать/получить', 'кислород:acc_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_galvanic_pair_forms130', 'obj:galvanic_cell', 'sg', 'образовываться/образоваться', 'на железо:prep_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_iron_electrons_leave130', 'obj:iron', 'sg', 'отдавать/отдать', 'электрон:acc_pl', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_salt_reaches_steel130', 'obj:salt', 'sg', 'попадать/попасть', 'на сталь:acc_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_road_salt_accelerates130', 'obj:salt', 'sg', 'ускорять/ускорить', 'коррозия:acc_sg сталь:gen_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_zinc_oxidizes_first130', 'word:цинк', 'sg', 'окисляться/окислиться', 'раньше железо:gen_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_steel_remains_intact130', 'word:сталь', 'sg', 'сохраняться/сохраниться', 'под цинк:ins_sg', 0, 'целый', 'world:chemistry/130'),
  ('ev:chem_chromium_oxidizes_surface130', 'word:хром', 'sg', 'окисляться/окислиться', 'на поверхность сталь:gen_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_chromium_film_forms130', 'obj:protective_film', 'sg', 'образовываться/образоваться', 'на нержавеющий:prep_sg_f сталь:prep_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_stainless_steel_resists130', 'obj:stainless_steel', 'sg', 'сопротивляться', 'коррозия:dat_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_electrolysis_starts130', 'obj:electrolysis', 'sg', 'начинаться/начаться', 'под действие:ins_sg электричество:gen_sg ток:gen_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_ions_move_electrolyte130', 'obj:electrolyte', 'sg', 'проводить', 'электричество:acc_sg ток:acc_sg ион:ins_pl', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_anode_oxidizes130', 'obj:anode', 'sg', 'окисляться/окислиться', '', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_cathode_reduces130', 'obj:cathode', 'sg', 'восстанавливаться/восстановиться', '', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_galvanic_cell_generates_current130', 'obj:galvanic_cell', 'sg', 'вырабатывать/выработать', 'электричество:acc_sg ток:acc_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_galvanic_coating_forms130', 'obj:galvanics', 'sg', 'наносить/нанести', 'металл:acc_sg покрытие:acc_sg', 0, NULL, 'world:chemistry/130'),
  ('ev:chem_lithium_ions_move130', 'obj:lithium_ion_battery', 'sg', 'перемещать/переместить', 'ион:acc_pl лития:gen_sg', 0, NULL, 'world:chemistry/130');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:chem_water_wets_iron130', 'ev:chem_galvanic_pair_forms130', 1, 'world:chemistry/130'),
  ('ev:chem_oxygen_reaches_iron130', 'ev:chem_galvanic_pair_forms130', 2, 'world:chemistry/130'),
  ('ev:chem_galvanic_pair_forms130', 'ev:chem_iron_oxidizes', 1, 'world:chemistry/130'),
  ('ev:chem_iron_oxidizes', 'ev:iron_rusts', 1, 'world:chemistry/130'),
  ('ev:chem_salt_reaches_steel130', 'ev:chem_road_salt_accelerates130', 1, 'world:chemistry/130'),
  ('ev:chem_road_salt_accelerates130', 'ev:chem_galvanic_corrosion_accelerates', 1, 'world:chemistry/130'),
  ('ev:chem_zinc_oxidizes_first130', 'ev:chem_steel_remains_intact130', 1, 'world:chemistry/130'),
  ('ev:chem_chromium_oxidizes_surface130', 'ev:chem_chromium_film_forms130', 1, 'world:chemistry/130'),
  ('ev:chem_chromium_film_forms130', 'ev:chem_stainless_steel_resists130', 1, 'world:chemistry/130'),
  ('ev:chem_stainless_steel_resists130', 'ev:mat_stainless_resists', 1, 'world:chemistry/130'),
  ('ev:chem_electrolysis_starts130', 'ev:chem_anode_oxidizes130', 1, 'world:chemistry/130'),
  ('ev:chem_electrolysis_starts130', 'ev:chem_cathode_reduces130', 2, 'world:chemistry/130'),
  ('ev:chem_ions_move_electrolyte130', 'ev:chem_electrolysis_starts130', 1, 'world:chemistry/130'),
  ('ev:chem_anode_oxidizes130', 'ev:chem_iron_electrons_leave130', 1, 'world:chemistry/130'),
  ('ev:chem_galvanic_coating_forms130', 'ev:chem_protective_film_slows_corrosion', 1, 'world:chemistry/130'),
  ('ev:chem_lithium_ions_move130', 'ev:chem_galvanic_cell_generates_current130', 2, 'world:chemistry/130'),
  ('ev:chem_zinc_oxidizes_first130', 'ev:chem_steel_remains_intact130', 2, 'world:chemistry/130');
