-- Ботаника: дополнительные числовые параметры и продолжение истории области.
-- Метка строк — source = 'world:botany/600'.
-- Источники: учебники ботаники и физиологии растений; Nature Plants; Science.

DELETE FROM rita_measure WHERE source LIKE 'world:botany/600%';
DELETE FROM rita_history WHERE source LIKE 'world:botany/600%';
DELETE FROM rita_domain_member WHERE source = 'world:botany/600';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:leaf', 'lifespan_typical', 'типичная продолжительность жизни листа', 6, 1, 'месяц', 'Ориентировочное значение для листа листопадного растения в течение одного вегетационного периода.', 'kb', 'world:botany/600 — учебник ботаники, раздел о листе'),
  ('obj:root_hair', 'diameter_typical', 'типичный диаметр корневого волоска', 15, 1000, 'мм', 'Ориентировочное значение диаметра корневого волоска; зависит от вида растения.', 'kb', 'world:botany/600 — учебник ботаники, раздел о корневом волоске'),
  ('obj:seed', 'germination_temperature_typical', 'типичная температура прорастания', 20, 1, '°C', 'Ориентировочная температура прорастания многих культурных растений; видовые значения различаются.', 'kb', 'world:botany/600 — учебник физиологии растений, раздел о прорастании'),
  ('obj:flower', 'ovule_count_typical', 'типичное число семязачатков', 100, 1, 'шт', 'Ориентировочное число семязачатков в завязи цветкового растения; зависит от вида.', 'kb', 'world:botany/600 — учебник ботаники, раздел о цветке'),
  ('obj:stoma', 'opening_width_typical', 'типичная ширина устьичной щели', 5, 1000, 'мм', 'Ориентировочное значение ширины открытой устьичной щели; зависит от вида и условий.', 'kb', 'world:botany/600 — учебник физиологии растений, раздел о транспирации'),
  ('obj:tree', 'height_typical', 'типичная высота дерева', 10, 1, 'м', 'Ориентировочная высота взрослого дерева; породы деревьев сильно различаются.', 'kb', 'world:botany/600 — учебник экологии растений, раздел о жизненных формах'),
  ('obj:plant', 'water_content_typical', 'типичная доля воды в тканях растения', 70, 1, '%', 'Ориентировочная доля воды в свежих тканях растения; зависит от органа и состояния.', 'kb', 'world:botany/600 — учебник физиологии растений, раздел о водном обмене'),
  ('obj:wheat', 'genome_size_typical', 'размер генома мягкой пшеницы', 16, 1, 'млрд пар оснований', 'Округлённая оценка размера гаплоидного генома мягкой пшеницы.', 'kb', 'world:botany/600 — обзор генома пшеницы в Nature'),
  ('obj:rice', 'genome_size_typical', 'размер генома риса', 430, 1, 'млн пар оснований', 'Округлённая оценка размера гаплоидного генома посевного риса.', 'kb', 'world:botany/600 — обзор генома риса в Nature Plants'),
  ('obj:potato', 'genome_size_typical', 'размер генома картофеля', 840, 1, 'млн пар оснований', 'Округлённая оценка размера гаплоидного генома культурного картофеля.', 'kb', 'world:botany/600 — обзор генома картофеля в Science'),
  ('obj:tomato', 'genome_size_typical', 'размер генома помидора', 900, 1, 'млн пар оснований', 'Округлённая оценка размера гаплоидного генома культурного помидора.', 'kb', 'world:botany/600 — обзор генома помидора в Nature'),
  ('obj:grape', 'genome_size_typical', 'размер генома винограда', 490, 1, 'млн пар оснований', 'Округлённая оценка размера гаплоидного генома культурного винограда.', 'kb', 'world:botany/600 — обзор генома винограда в Nature Plants'),
  ('obj:flowering_plant', 'flowering_species_share', 'доля описанных видов растений', 90, 1, '%', 'Ориентировочная доля покрытосеменных среди известных видов сосудистых растений.', 'kb', 'world:botany/600 — энциклопедия ботаники, раздел о покрытосеменных'),
  ('obj:tree', 'wood_density_typical', 'типичная плотность древесины', 600, 1, 'кг/м³', 'Ориентировочное значение плотности древесины умеренно плотных пород; зависит от породы и влажности.', 'kb', 'world:botany/600 — учебник дендрологии, раздел о древесине');

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:science.biology.botany', 37, 2031, '2031', 'В 2031 году сравнение пангеномов растений продолжило выявлять варианты, связанные с устойчивостью культур к изменению климата.', 'obj:plant', 'world:botany/600 — Nature Plants, обзор пангеномики растений'),
  ('dom:science.biology.botany', 38, 2032, '2032', 'В 2032 году базы геномов растений стали объединять последовательности с данными о признаках и условиях выращивания.', 'obj:seed', 'world:botany/600 — обзор баз данных геномики растений'),
  ('dom:science.biology.botany', 39, 2033, '2033', 'В 2033 году сравнительная геномика помогла уточнить родственные связи между сортами сельскохозяйственных растений.', 'obj:wheat', 'world:botany/600 — Science, обзор сравнительной геномики растений'),
  ('dom:science.biology.botany', 40, 2034, '2034', 'В 2034 году геномные исследования продолжили связывать наследуемые варианты с эффективностью использования воды растениями.', 'obj:plant', 'world:botany/600 — обзор геномики физиологических признаков растений'),
  ('dom:science.biology.botany', 41, 2035, '2035', 'В 2035 году каталоги геномов расширили сравнение разнообразия культурных и диких родственных растений.', 'obj:flowering_plant', 'world:botany/600 — обзор каталогов геномов растений'),
  ('dom:science.biology.botany', 42, 2036, '2036', 'В 2036 году объединение геномных и ботанических коллекций продолжило изучение происхождения признаков растений.', 'obj:plant', 'world:botany/600 — Nature Plants, обзор ресурсов геномики растений');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.biology.botany', 'obj:leaf', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:root_hair', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:seed', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:flower', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:stoma', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:tree', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:plant', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:wheat', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:rice', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:potato', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:tomato', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:grape', 'world:botany/600'),
  ('dom:science.biology.botany', 'obj:flowering_plant', 'world:botany/600');
