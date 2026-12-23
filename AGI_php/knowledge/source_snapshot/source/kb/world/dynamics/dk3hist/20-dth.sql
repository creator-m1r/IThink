-- История: динамика общественных переворотов, реформ, войны, мира и колонизации.
-- Качественные процессы описаны стадиями и связями; численные правила не заданы.
-- Метка строк: world:dynamics/dk3hist/20.

DELETE FROM rita_process WHERE source = 'world:dynamics/dk3hist/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk3hist/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk3hist/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk3hist/20';
DELETE FROM rita_concept WHERE source = 'world:dynamics/dk3hist/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk3hist/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk3hist/20';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk3hist/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:revolution', 'proc:revolution_cause', 'proc:revolution_beginning',
  'proc:revolution_course', 'proc:revolution_outcome',
  'proc:reform', 'proc:reform_cause', 'proc:reform_beginning',
  'proc:reform_course', 'proc:reform_outcome',
  'proc:war', 'proc:war_cause', 'proc:war_beginning',
  'proc:war_course', 'proc:war_outcome',
  'proc:peace', 'proc:peace_cause', 'proc:peace_beginning',
  'proc:peace_course', 'proc:peace_outcome', 'proc:colonization'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:revolution', 'proc:reform', 'proc:war', 'proc:peace', 'proc:colonization'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:historical_peace', 'object', 'мир', 'исторический', '', 'm', 'kb', 'world:dynamics/dk3hist/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:historical_peace', 'is_a', 'obj:historical_process', NULL, 1, 'kb', 'world:dynamics/dk3hist/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:historical_peace', 1, 'essential', 'is_a', 'obj:historical_process', 'исторический мир — состояние и процесс прекращения вооружённого противоборства между сторонами и восстановления мирного взаимодействия', 'world:dynamics/dk3hist/20 — Большая российская энциклопедия, статья «Мир»');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.history', 'obj:historical_peace', 'world:dynamics/dk3hist/20');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:revolution', 'революция', 'social', 'общество быстро и глубоко меняет общественный строй и основные отношения; процесс проходит от причин к началу, ходу и итогу', 'world:dynamics/dk3hist/20'),
  ('proc:revolution_cause', 'причины революции', 'social', 'накапливаются противоречия и условия, которые делают революционное изменение возможным', 'world:dynamics/dk3hist/20'),
  ('proc:revolution_beginning', 'начало революции', 'social', 'общественное выступление переводит революционное изменение из предпосылки в открытое действие', 'world:dynamics/dk3hist/20'),
  ('proc:revolution_course', 'ход революции', 'social', 'участники революции меняют институты власти и общественные отношения в ходе противостояния', 'world:dynamics/dk3hist/20'),
  ('proc:revolution_outcome', 'итог революции', 'social', 'революция приводит к новому устройству власти и общества либо к иному закреплённому результату', 'world:dynamics/dk3hist/20'),
  ('proc:reform', 'реформа', 'social', 'власть и общество преобразуют отдельные стороны жизни без полного разрушения существующего порядка; процесс проходит четыре стадии', 'world:dynamics/dk3hist/20'),
  ('proc:reform_cause', 'причины реформы', 'social', 'проблемы и потребности общества создают необходимость изменить отдельные правила или институты', 'world:dynamics/dk3hist/20'),
  ('proc:reform_beginning', 'начало реформы', 'social', 'власть или общественные участники принимают решение о подготовке преобразований', 'world:dynamics/dk3hist/20'),
  ('proc:reform_course', 'ход реформы', 'social', 'изменения последовательно вводятся в отдельных сферах общественной жизни', 'world:dynamics/dk3hist/20'),
  ('proc:reform_outcome', 'итог реформы', 'social', 'изменённые правила или институты закрепляются, частично меняются или прекращаются', 'world:dynamics/dk3hist/20'),
  ('proc:war', 'война', 'social', 'государства или организованные группы ведут вооружённое противоборство; процесс проходит от причин к началу, ходу и итогу', 'world:dynamics/dk3hist/20'),
  ('proc:war_cause', 'причины войны', 'social', 'несовместимые интересы, цели или претензии сторон создают предпосылки вооружённого противоборства', 'world:dynamics/dk3hist/20'),
  ('proc:war_beginning', 'начало войны', 'social', 'стороны переходят от напряжённости или угроз к организованным вооружённым действиям', 'world:dynamics/dk3hist/20'),
  ('proc:war_course', 'ход войны', 'social', 'стороны ведут вооружённые действия и изменяют положение людей, территорий и государств', 'world:dynamics/dk3hist/20'),
  ('proc:war_outcome', 'итог войны', 'social', 'вооружённое противоборство прекращается через соглашение, победу, поражение или иной результат', 'world:dynamics/dk3hist/20'),
  ('proc:peace', 'мир', 'social', 'стороны прекращают вооружённое противоборство и устанавливают мирное взаимодействие; процесс проходит четыре стадии', 'world:dynamics/dk3hist/20'),
  ('proc:peace_cause', 'причины мира', 'social', 'истощение противоборства или изменение интересов создаёт возможность прекратить войну', 'world:dynamics/dk3hist/20'),
  ('proc:peace_beginning', 'начало мира', 'social', 'стороны прекращают вооружённые действия и начинают согласовывать условия прекращения войны', 'world:dynamics/dk3hist/20'),
  ('proc:peace_course', 'ход мира', 'social', 'стороны выполняют договорённости, восстанавливают связи и устраняют последствия противоборства', 'world:dynamics/dk3hist/20'),
  ('proc:peace_outcome', 'итог мира', 'social', 'вооружённое противоборство прекращено, а отношения сторон переведены в мирный порядок', 'world:dynamics/dk3hist/20'),
  ('proc:colonization', 'колонизация', 'social', 'государство или переселенцы устанавливают контроль над чужой территорией и её населением, изменяя хозяйственные, политические и культурные отношения', 'world:dynamics/dk3hist/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:revolution', 'agent', 'obj:group_people', 'участники общественного изменения'), ('proc:revolution', 'object', 'obj:political_revolution', 'революционное изменение'), ('proc:revolution', 'medium', 'obj:society', 'общество'),
  ('proc:revolution_cause', 'agent', 'obj:society', 'общество'), ('proc:revolution_cause', 'object', 'obj:political_revolution', 'назревающая революция'),
  ('proc:revolution_beginning', 'agent', 'obj:group_people', 'выступающие участники'), ('proc:revolution_beginning', 'object', 'obj:political_revolution', 'начинающаяся революция'),
  ('proc:revolution_course', 'agent', 'obj:group_people', 'участники революции'), ('proc:revolution_course', 'object', 'obj:political_revolution', 'идущая революция'),
  ('proc:revolution_outcome', 'agent', 'obj:group_people', 'участники революции'), ('proc:revolution_outcome', 'object', 'obj:political_revolution', 'завершившаяся революция'),
  ('proc:reform', 'agent', 'obj:government', 'проводящая реформу власть'), ('proc:reform', 'object', 'obj:historical_reform', 'реформа'), ('proc:reform', 'medium', 'obj:society', 'общество'),
  ('proc:reform_cause', 'agent', 'obj:society', 'общество'), ('proc:reform_cause', 'object', 'obj:historical_reform', 'назревающая реформа'),
  ('proc:reform_beginning', 'agent', 'obj:government', 'инициатор реформы'), ('proc:reform_beginning', 'object', 'obj:historical_reform', 'начинающаяся реформа'),
  ('proc:reform_course', 'agent', 'obj:government', 'проводящая реформу власть'), ('proc:reform_course', 'object', 'obj:historical_reform', 'идущая реформа'),
  ('proc:reform_outcome', 'agent', 'obj:government', 'закрепляющая изменения власть'), ('proc:reform_outcome', 'object', 'obj:historical_reform', 'завершившаяся реформа'),
  ('proc:war', 'agent', 'obj:state', 'воюющее государство'), ('proc:war', 'object', 'obj:historical_war', 'война'), ('proc:war', 'medium', 'obj:territory', 'территория'),
  ('proc:war_cause', 'agent', 'obj:state', 'сторона конфликта'), ('proc:war_cause', 'object', 'obj:historical_war', 'назревающая война'),
  ('proc:war_beginning', 'agent', 'obj:state', 'начинающая войну сторона'), ('proc:war_beginning', 'object', 'obj:historical_war', 'начинающаяся война'),
  ('proc:war_course', 'agent', 'obj:state', 'воюющая сторона'), ('proc:war_course', 'object', 'obj:historical_war', 'идущая война'),
  ('proc:war_outcome', 'agent', 'obj:state', 'сторона войны'), ('proc:war_outcome', 'object', 'obj:historical_war', 'завершившаяся война'),
  ('proc:peace', 'agent', 'obj:state', 'стороны мира'), ('proc:peace', 'object', 'obj:historical_peace', 'мир'), ('proc:peace', 'medium', 'obj:society', 'общество'),
  ('proc:peace_cause', 'agent', 'obj:state', 'стороны противоборства'), ('proc:peace_cause', 'object', 'obj:historical_peace', 'назревающий мир'),
  ('proc:peace_beginning', 'agent', 'obj:state', 'договаривающиеся стороны'), ('proc:peace_beginning', 'object', 'obj:historical_peace', 'начинающийся мир'),
  ('proc:peace_course', 'agent', 'obj:state', 'стороны мира'), ('proc:peace_course', 'object', 'obj:historical_peace', 'устанавливающийся мир'),
  ('proc:peace_outcome', 'agent', 'obj:state', 'стороны мира'), ('proc:peace_outcome', 'object', 'obj:historical_peace', 'завершившийся мир'),
  ('proc:colonization', 'agent', 'obj:state', 'колонизирующее государство'), ('proc:colonization', 'object', 'obj:colonization', 'колонизация'), ('proc:colonization', 'medium', 'obj:territory', 'колонизируемая территория');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:revolution', 'is_a', 'proc:a_transformation', 'революция преобразует общественный строй', 'world:dynamics/dk3hist/20'),
  ('proc:revolution', 'is_a', 'proc:a_interaction', 'революция развивается через противодействие общественных сил', 'world:dynamics/dk3hist/20'),
  ('proc:revolution', 'concept', 'obj:historical_revolution', NULL, 'world:dynamics/dk3hist/20'),
  ('proc:revolution_cause', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dk3hist/20'), ('proc:revolution_cause', 'part_of', 'proc:revolution', 'стадия причин', 'world:dynamics/dk3hist/20'),
  ('proc:revolution_beginning', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk3hist/20'), ('proc:revolution_beginning', 'part_of', 'proc:revolution', 'стадия начала', 'world:dynamics/dk3hist/20'),
  ('proc:revolution_course', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk3hist/20'), ('proc:revolution_course', 'part_of', 'proc:revolution', 'стадия хода', 'world:dynamics/dk3hist/20'),
  ('proc:revolution_outcome', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/20'), ('proc:revolution_outcome', 'part_of', 'proc:revolution', 'стадия итога', 'world:dynamics/dk3hist/20'),
  ('proc:revolution_cause', 'causes', 'proc:revolution_beginning', NULL, 'world:dynamics/dk3hist/20'), ('proc:revolution_beginning', 'causes', 'proc:revolution_course', NULL, 'world:dynamics/dk3hist/20'), ('proc:revolution_course', 'causes', 'proc:revolution_outcome', NULL, 'world:dynamics/dk3hist/20'),
  ('proc:revolution', 'causes', 'proc:state_decline', 'революционное противостояние может ослабить прежнее государственное устройство', 'world:dynamics/dk3hist/20'),
  ('proc:reform', 'is_a', 'proc:a_transformation', 'реформа преобразует отдельные стороны общественной жизни', 'world:dynamics/dk3hist/20'), ('proc:reform', 'concept', 'obj:historical_reform', NULL, 'world:dynamics/dk3hist/20'),
  ('proc:reform_cause', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dk3hist/20'), ('proc:reform_cause', 'part_of', 'proc:reform', 'стадия причин', 'world:dynamics/dk3hist/20'),
  ('proc:reform_beginning', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/20'), ('proc:reform_beginning', 'part_of', 'proc:reform', 'стадия начала', 'world:dynamics/dk3hist/20'),
  ('proc:reform_course', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/20'), ('proc:reform_course', 'part_of', 'proc:reform', 'стадия хода', 'world:dynamics/dk3hist/20'),
  ('proc:reform_outcome', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/20'), ('proc:reform_outcome', 'part_of', 'proc:reform', 'стадия итога', 'world:dynamics/dk3hist/20'),
  ('proc:reform_cause', 'causes', 'proc:reform_beginning', NULL, 'world:dynamics/dk3hist/20'), ('proc:reform_beginning', 'causes', 'proc:reform_course', NULL, 'world:dynamics/dk3hist/20'), ('proc:reform_course', 'causes', 'proc:reform_outcome', NULL, 'world:dynamics/dk3hist/20'),
  ('proc:reform', 'enables', 'proc:law_adoption', 'реформа создаёт условия для изменения обязательных правил', 'world:dynamics/dk3hist/20'), ('proc:reform', 'enables', 'proc:cooperation', 'согласованные преобразования поддерживают сотрудничество', 'world:dynamics/dk3hist/20'),
  ('proc:war', 'is_a', 'proc:a_interaction', 'война является вооружённым взаимодействием сторон', 'world:dynamics/dk3hist/20'), ('proc:war', 'is_a', 'proc:a_transformation', 'война меняет положение обществ и государств', 'world:dynamics/dk3hist/20'), ('proc:war', 'concept', 'obj:historical_war', NULL, 'world:dynamics/dk3hist/20'),
  ('proc:war_cause', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dk3hist/20'), ('proc:war_cause', 'part_of', 'proc:war', 'стадия причин', 'world:dynamics/dk3hist/20'),
  ('proc:war_beginning', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk3hist/20'), ('proc:war_beginning', 'part_of', 'proc:war', 'стадия начала', 'world:dynamics/dk3hist/20'),
  ('proc:war_course', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk3hist/20'), ('proc:war_course', 'part_of', 'proc:war', 'стадия хода', 'world:dynamics/dk3hist/20'),
  ('proc:war_outcome', 'is_a', 'proc:a_transformation', NULL, 'world:dynamics/dk3hist/20'), ('proc:war_outcome', 'part_of', 'proc:war', 'стадия итога', 'world:dynamics/dk3hist/20'),
  ('proc:war_cause', 'causes', 'proc:war_beginning', NULL, 'world:dynamics/dk3hist/20'), ('proc:war_beginning', 'causes', 'proc:war_course', NULL, 'world:dynamics/dk3hist/20'), ('proc:war_course', 'causes', 'proc:war_outcome', NULL, 'world:dynamics/dk3hist/20'),
  ('proc:war', 'causes', 'proc:conflict', 'война является формой вооружённого конфликта', 'world:dynamics/dk3hist/20'), ('proc:war', 'causes', 'proc:state_decline', 'война может ослаблять государство и общество', 'world:dynamics/dk3hist/20'),
  ('proc:peace', 'is_a', 'proc:a_equilibrium', 'мир уменьшает противостояние и устанавливает устойчивое взаимодействие', 'world:dynamics/dk3hist/20'), ('proc:peace', 'is_a', 'proc:a_interaction', 'мир сохраняет взаимодействие сторон без вооружённой борьбы', 'world:dynamics/dk3hist/20'), ('proc:peace', 'concept', 'obj:historical_peace', NULL, 'world:dynamics/dk3hist/20'),
  ('proc:peace_cause', 'is_a', 'proc:a_change', NULL, 'world:dynamics/dk3hist/20'), ('proc:peace_cause', 'part_of', 'proc:peace', 'стадия причин', 'world:dynamics/dk3hist/20'),
  ('proc:peace_beginning', 'is_a', 'proc:a_equilibrium', NULL, 'world:dynamics/dk3hist/20'), ('proc:peace_beginning', 'part_of', 'proc:peace', 'стадия начала', 'world:dynamics/dk3hist/20'),
  ('proc:peace_course', 'is_a', 'proc:a_equilibrium', NULL, 'world:dynamics/dk3hist/20'), ('proc:peace_course', 'part_of', 'proc:peace', 'стадия хода', 'world:dynamics/dk3hist/20'),
  ('proc:peace_outcome', 'is_a', 'proc:a_equilibrium', NULL, 'world:dynamics/dk3hist/20'), ('proc:peace_outcome', 'part_of', 'proc:peace', 'стадия итога', 'world:dynamics/dk3hist/20'),
  ('proc:peace_cause', 'causes', 'proc:peace_beginning', NULL, 'world:dynamics/dk3hist/20'), ('proc:peace_beginning', 'causes', 'proc:peace_course', NULL, 'world:dynamics/dk3hist/20'), ('proc:peace_course', 'causes', 'proc:peace_outcome', NULL, 'world:dynamics/dk3hist/20'),
  ('proc:peace', 'opposite', 'proc:war', 'мир прекращает вооружённое противоборство', 'world:dynamics/dk3hist/20'), ('proc:peace', 'prevents', 'proc:conflict', 'мир предотвращает возобновление вооружённого конфликта', 'world:dynamics/dk3hist/20'),
  ('proc:war', 'opposite', 'proc:peace', 'война противоположна установлению мира', 'world:dynamics/dk3hist/20'),
  ('proc:colonization', 'is_a', 'proc:a_transformation', 'колонизация преобразует политические и хозяйственные отношения территории', 'world:dynamics/dk3hist/20'), ('proc:colonization', 'is_a', 'proc:a_interaction', 'колонизация устанавливает отношения контроля между обществами', 'world:dynamics/dk3hist/20'), ('proc:colonization', 'concept', 'obj:colonization', NULL, 'world:dynamics/dk3hist/20'),
  ('proc:colonization', 'causes', 'proc:conflict', 'установление внешнего контроля может вызывать сопротивление и конфликт', 'world:dynamics/dk3hist/20'), ('proc:colonization', 'causes', 'proc:migration', 'колонизация изменяет расселение и перемещение населения', 'world:dynamics/dk3hist/20'), ('proc:colonization', 'enables', 'proc:trade_exchange', 'колониальный контроль создаёт условия для обмена между территориями на неравных условиях', 'world:dynamics/dk3hist/20');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:political_revolution', 'назревающая', 'начавшаяся', 'proc:revolution_beginning', 'общественное выступление перешло в открытое революционное действие', '', 0, 'world:dynamics/dk3hist/20'),
  ('obj:political_revolution', 'начавшаяся', 'завершившаяся', 'proc:revolution_outcome', 'новое устройство власти и общества закрепилось или революционное противостояние прекратилось', '', 1, 'world:dynamics/dk3hist/20'),
  ('obj:historical_reform', 'назревающая', 'проводимая', 'proc:reform_beginning', 'власть начала проводить намеченные преобразования', '', 1, 'world:dynamics/dk3hist/20'),
  ('obj:historical_reform', 'проводимая', 'завершённая', 'proc:reform_outcome', 'изменённые правила или институты закрепились', '', 1, 'world:dynamics/dk3hist/20'),
  ('obj:historical_war', 'назревающая', 'начавшаяся', 'proc:war_beginning', 'стороны перешли к организованным вооружённым действиям', '', 0, 'world:dynamics/dk3hist/20'),
  ('obj:historical_war', 'начавшаяся', 'завершённая', 'proc:war_outcome', 'вооружённое противоборство прекратилось', '', 1, 'world:dynamics/dk3hist/20'),
  ('obj:historical_peace', 'назревающий', 'устанавливающийся', 'proc:peace_beginning', 'стороны прекратили вооружённые действия и согласуют условия мира', '', 1, 'world:dynamics/dk3hist/20'),
  ('obj:historical_peace', 'устанавливающийся', 'установленный', 'proc:peace_outcome', 'стороны выполнили договорённости и перевели отношения в мирный порядок', '', 1, 'world:dynamics/dk3hist/20'),
  ('obj:colonization', 'независимая территория', 'колониальная зависимость', 'proc:colonization', 'внешняя власть установила контроль над территорией и её населением', '', 1, 'world:dynamics/dk3hist/20');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:revolution', 'революционизировать'), ('proc:revolution', 'восставать'),
  ('proc:reform', 'реформировать'), ('proc:reform', 'изменять'),
  ('proc:war', 'воевать'), ('proc:war', 'сражаться'),
  ('proc:peace', 'мириться'), ('proc:peace', 'примиряться'),
  ('proc:colonization', 'колонизировать'), ('proc:colonization', 'колонизовать');
