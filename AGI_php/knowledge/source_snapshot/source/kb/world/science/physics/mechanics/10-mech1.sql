-- Теоретическая механика: основы и статика — понятия, связи, законы и параметры.
-- Источники: Тарг, «Краткий курс теоретической механики»; Бутенин, «Теоретическая механика»;
-- Большая российская энциклопедия, статьи «Механика», «Статика».
-- Метка строк — source = 'world:mech1/10'.

DELETE FROM rita_concept WHERE source = 'world:mech1/10';
DELETE FROM rita_relation WHERE source = 'world:mech1/10';
DELETE FROM rita_essence WHERE source = 'world:mech1/10';
DELETE FROM rita_domain_member WHERE source = 'world:mech1/10';
DELETE FROM rita_law_term WHERE source = 'world:mech1/10';
DELETE FROM rita_law WHERE source = 'world:mech1/10';
DELETE FROM rita_measure WHERE source = 'world:mech1/10';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:mechanics', 'object', 'механика', '', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:material_point', 'object', 'точка', 'материальный', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:rigid_body', 'object', 'тело', 'абсолютно твёрдый', '', 'n', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:statics', 'object', 'статика', '', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:dynamics_mech', 'object', 'динамика', '', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:kinematics', 'object', 'кинематика', '', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:force_system', 'object', 'система', '', 'сила:gen_pl', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:resultant_force', 'object', 'сила', 'равнодействующий', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:moment_force', 'object', 'момент', '', 'сила:gen_sg', 'm', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:force_couple', 'object', 'пара', '', 'сила:gen_pl', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:constraint', 'object', 'связь', '', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:constraint_reaction', 'object', 'реакция', '', 'связь:gen_sg', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:equilibrium_mech', 'object', 'равновесие', 'механический', '', 'n', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:center_of_mass', 'object', 'центр', '', 'масса:gen_pl', 'm', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:force_arm', 'object', 'плечо', '', 'сила:gen_sg', 'n', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:force_line', 'object', 'линия', '', 'действие:gen_sg сила:gen_sg', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:free_body_diagram', 'object', 'схема', 'расчётный', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:support_reaction', 'object', 'сила', '', 'реакция:gen_sg опора:gen_sg', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:external_force', 'object', 'сила', 'внешний', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:internal_force', 'object', 'сила', 'внутренний', '', 'f', 'kb', 'world:mech1/10', 'kb', NULL),
  ('obj:statics_axiom', 'object', 'аксиома', '', 'статика:gen_sg', 'f', 'kb', 'world:mech1/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:mechanics', 'is_a', 'obj:science', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:material_point', 'is_a', 'obj:body', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:rigid_body', 'is_a', 'obj:body', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:statics', 'is_a', 'obj:mechanics', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:dynamics_mech', 'is_a', 'obj:mechanics', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:kinematics', 'is_a', 'obj:mechanics', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:force_system', 'is_a', 'obj:concept', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:resultant_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:moment_force', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:force_couple', 'is_a', 'obj:force_system', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:constraint', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:constraint_reaction', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:equilibrium_mech', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:center_of_mass', 'is_a', 'obj:point', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:force_arm', 'is_a', 'obj:physical_quantity', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:force_line', 'is_a', 'obj:line', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:free_body_diagram', 'is_a', 'obj:notion', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:support_reaction', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:external_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:internal_force', 'is_a', 'obj:force', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:statics_axiom', 'is_a', 'obj:axiom', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:mechanics', 'has_part', 'obj:force_system', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:mechanics', 'has_part', 'obj:statics_axiom', NULL, 2, 'kb', 'world:mech1/10', 'kb'),
  ('obj:force_system', 'has_part', 'obj:force', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:force_system', 'has_quality', 'obj:resultant_force', NULL, 2, 'kb', 'world:mech1/10', 'kb'),
  ('obj:resultant_force', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:rigid_body', 'made_of', 'obj:matter', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:rigid_body', 'has_quality', 'obj:center_of_mass', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:moment_force', 'made_of', 'obj:force', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:force_arm', 'measured_in', 'obj:meter', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:force_couple', 'has_part', 'obj:force', 2, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:constraint', 'has_quality', 'obj:constraint_reaction', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:constraint_reaction', 'has_quality', 'obj:support_reaction', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:external_force', 'has_quality', 'obj:force_line', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:free_body_diagram', 'has_part', 'obj:external_force', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:free_body_diagram', 'used_for', 'act:solve_tasks', NULL, 2, 'kb', 'world:mech1/10', 'kb'),
  ('obj:statics', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:mech1/10', 'kb'),
  ('obj:equilibrium_mech', 'has_quality', 'obj:force', NULL, 1, 'kb', 'world:mech1/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:mechanics', 1, 'essential', 'is_a', 'obj:science', 'механика — раздел физики, изучающий движение тел, их взаимодействие и условия равновесия', 'world:mech1/10'),
  ('obj:material_point', 1, 'essential', 'is_a', 'obj:body', 'материальная точка — тело, размерами которого в рассматриваемой задаче можно пренебречь', 'world:mech1/10'),
  ('obj:rigid_body', 1, 'essential', 'is_a', 'obj:body', 'абсолютно твёрдое тело — тело, расстояние между любыми двумя точками которого не изменяется', 'world:mech1/10'),
  ('obj:statics', 1, 'essential', 'is_a', 'obj:physics', 'статика — раздел механики, изучающий равновесие тел под действием сил', 'world:mech1/10'),
  ('obj:dynamics_mech', 1, 'essential', 'is_a', 'obj:physics', 'динамика — раздел механики, изучающий движение тел под действием сил', 'world:mech1/10'),
  ('obj:kinematics', 1, 'essential', 'is_a', 'obj:physics', 'кинематика — раздел механики, описывающий движение тел без рассмотрения его причин', 'world:mech1/10'),
  ('obj:force_system', 1, 'essential', 'is_a', 'obj:concept', 'система сил — совокупность сил, одновременно действующих на одно тело или систему тел', 'world:mech1/10'),
  ('obj:resultant_force', 1, 'essential', 'is_a', 'obj:force', 'равнодействующая сила — сила, действие которой на тело эквивалентно действию данной системы сил', 'world:mech1/10'),
  ('obj:moment_force', 1, 'essential', 'is_a', 'obj:physical_quantity', 'момент силы — мера вращательного действия силы относительно точки или оси', 'world:mech1/10'),
  ('obj:force_couple', 1, 'essential', 'is_a', 'obj:force_system', 'пара сил — система двух равных по модулю, параллельных и противоположно направленных сил', 'world:mech1/10'),
  ('obj:constraint', 1, 'essential', 'is_a', 'obj:notion', 'связь — ограничение, препятствующее некоторым перемещениям тела и задающее взаимодействие с другими телами', 'world:mech1/10'),
  ('obj:constraint_reaction', 1, 'essential', 'is_a', 'obj:force', 'реакция связи — сила или система сил, с которой связь действует на тело', 'world:mech1/10'),
  ('obj:equilibrium_mech', 1, 'essential', 'is_a', 'obj:notion', 'механическое равновесие — состояние тела, при котором оно сохраняет покой или равномерное прямолинейное движение', 'world:mech1/10'),
  ('obj:center_of_mass', 1, 'essential', 'is_a', 'obj:point', 'центр масс — точка, положение которой определяется распределением массы тела или системы тел', 'world:mech1/10'),
  ('obj:force_arm', 1, 'essential', 'is_a', 'obj:physical_quantity', 'плечо силы — кратчайшее расстояние от точки или оси до линии действия силы', 'world:mech1/10'),
  ('obj:force_line', 1, 'essential', 'is_a', 'obj:line', 'линия действия силы — прямая, проходящая через вектор силы', 'world:mech1/10'),
  ('obj:free_body_diagram', 1, 'essential', 'is_a', 'obj:notion', 'расчётная схема — упрощённое изображение тела, его связей и действующих сил', 'world:mech1/10'),
  ('obj:support_reaction', 1, 'essential', 'is_a', 'obj:force', 'сила реакции опоры — сила, с которой опора действует на поддерживаемое тело', 'world:mech1/10'),
  ('obj:external_force', 1, 'essential', 'is_a', 'obj:force', 'внешняя сила — сила, действующая на рассматриваемое тело со стороны тел, не входящих в него', 'world:mech1/10'),
  ('obj:internal_force', 1, 'essential', 'is_a', 'obj:force', 'внутренняя сила — сила взаимодействия между частями рассматриваемого тела или системы', 'world:mech1/10'),
  ('obj:statics_axiom', 1, 'essential', 'is_a', 'obj:axiom', 'аксиома статики — исходное утверждение, принимаемое без доказательства в теории равновесия тел', 'world:mech1/10');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.physics.mechanics', 'obj:mechanics', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:material_point', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:rigid_body', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:statics', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:dynamics_mech', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:kinematics', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:force_system', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:resultant_force', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:moment_force', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:force_couple', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:constraint', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:constraint_reaction', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:equilibrium_mech', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:center_of_mass', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:force_arm', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:force_line', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:free_body_diagram', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:support_reaction', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:external_force', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:internal_force', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:statics_axiom', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:force', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:mass', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:acceleration', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:gravity', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:inertia', 'world:mech1/10'),
  ('dom:science.physics.mechanics', 'obj:friction', 'world:mech1/10');

REPLACE INTO rita_law (id, name_ru, expr, note_ru, source) VALUES
  ('law:mech1_force_moment', 'момент силы', 'M = F*l', 'модуль момента силы равен произведению модуля силы на её плечо', 'world:mech1/10'),
  ('law:mech1_force_equilibrium', 'условие равновесия сил', 'ΣF = 0', 'для равновесия тела в поступательном движении векторная сумма внешних сил должна быть равна нулю', 'world:mech1/10'),
  ('law:mech1_moment_equilibrium', 'условие равновесия моментов', 'ΣM = 0', 'для равновесия твёрдого тела сумма моментов внешних сил относительно любой точки должна быть равна нулю', 'world:mech1/10'),
  ('law:mech1_couple_moment', 'момент пары сил', 'M = F*d', 'момент пары сил равен произведению одной из сил на плечо пары', 'world:mech1/10');

REPLACE INTO rita_law_term (law, n, concept, symbol, unit, source) VALUES
  ('law:mech1_force_moment', 1, 'obj:moment_force', 'M', 'Н·м', 'world:mech1/10'),
  ('law:mech1_force_moment', 2, 'obj:force', 'F', 'Н', 'world:mech1/10'),
  ('law:mech1_force_moment', 3, 'obj:force_arm', 'l', 'м', 'world:mech1/10'),
  ('law:mech1_force_equilibrium', 1, 'obj:force', 'ΣF', 'Н', 'world:mech1/10'),
  ('law:mech1_moment_equilibrium', 1, 'obj:moment_force', 'ΣM', 'Н·м', 'world:mech1/10'),
  ('law:mech1_couple_moment', 1, 'obj:moment_force', 'M', 'Н·м', 'world:mech1/10'),
  ('law:mech1_couple_moment', 2, 'obj:force', 'F', 'Н', 'world:mech1/10'),
  ('law:mech1_couple_moment', 3, 'obj:force_arm', 'd', 'м', 'world:mech1/10');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:acceleration', 'earth_free_fall', 'ускорение свободного падения у поверхности Земли', 981, 100, 'м/с²', 'среднее приближённое значение; зависит от географической широты и высоты', 'kb', 'world:mech1/10 — Тарг, «Краткий курс теоретической механики», раздел о силе тяжести'),
  ('obj:force', 'newton_definition', 'единица силы в Международной системе единиц', 1, 1, 'Н', 'один ньютон сообщает телу массой один килограмм ускорение один метр на секунду за секунду', 'kb', 'world:mech1/10 — Бутенин, «Теоретическая механика», раздел о единицах силы'),
  ('obj:moment_force', 'unit_moment', 'единица момента силы', 1, 1, 'Н·м', 'момент силы с модулем один ньютон и плечом один метр', 'kb', 'world:mech1/10 — Тарг, «Краткий курс теоретической механики», раздел о моменте силы');
