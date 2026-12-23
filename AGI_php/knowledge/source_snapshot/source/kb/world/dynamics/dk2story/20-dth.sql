-- Путь героя и основные сюжетные схемы как качественные социальные процессы.
-- Источник пути героя: Дж. Кэмпбелл, «Тысячеликий герой», 1949; пять общих
-- названий сюжетов заданы владельцем задачи и используются без количественных законов.
-- Метка строк: world:dynamics/dk2story/20.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2story/20';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2story/20';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2story/20';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2story/20';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2story/20';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2story/20';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2story/20';

DELETE FROM rita_process_role WHERE process IN (
  'proc:story_hero_path', 'proc:story_call', 'proc:story_refusal',
  'proc:story_mentor', 'proc:story_threshold', 'proc:story_trials',
  'proc:story_reward', 'proc:story_quest', 'proc:story_journey_return',
  'proc:story_transformation', 'proc:story_rebellion', 'proc:story_redemption'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:story_hero_path', 'proc:story_call', 'proc:story_refusal',
  'proc:story_mentor', 'proc:story_threshold', 'proc:story_trials',
  'proc:story_reward', 'proc:story_quest', 'proc:story_journey_return',
  'proc:story_transformation', 'proc:story_rebellion', 'proc:story_redemption'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:story_hero_path', 'proc:story_call', 'proc:story_refusal',
  'proc:story_mentor', 'proc:story_threshold', 'proc:story_trials',
  'proc:story_reward', 'proc:story_quest', 'proc:story_journey_return',
  'proc:story_transformation', 'proc:story_rebellion', 'proc:story_redemption'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:story_hero_path', 'proc:story_call', 'proc:story_refusal',
  'proc:story_mentor', 'proc:story_threshold', 'proc:story_trials',
  'proc:story_reward', 'proc:story_quest', 'proc:story_journey_return',
  'proc:story_transformation', 'proc:story_rebellion', 'proc:story_redemption'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:hero_path', 'object', 'путь', '', 'герой:gen_sg', 'm', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_call', 'object', 'зов', '', '', 'm', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_refusal', 'object', 'отказ', '', '', 'm', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_mentor', 'object', 'наставничество', '', '', 'n', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_threshold', 'object', 'порог', '', '', 'm', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_trials', 'object', 'испытание', '', '', 'n', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_reward', 'object', 'награда', '', '', 'f', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_quest', 'object', 'поиск', '', '', 'm', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_journey_return', 'object', 'путешествие', '', '', 'n', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_transformation', 'object', 'превращение', '', '', 'n', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_rebellion', 'object', 'восстание', '', '', 'n', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL),
  ('obj:story_redemption', 'object', 'искупление', '', '', 'n', 'kb', 'world:dynamics/dk2story/20', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:hero_path', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_call', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_refusal', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_mentor', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_threshold', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_trials', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_reward', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_quest', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_journey_return', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_transformation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_rebellion', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb'),
  ('obj:story_redemption', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/20', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:hero_path', 1, 'essential', 'is_a', 'obj:process', 'путь героя — последовательность стадий, в которой персонаж покидает привычный мир, проходит испытания и возвращается изменившимся', 'world:dynamics/dk2story/20 — Дж. Кэмпбелл, «Тысячеликий герой»'),
  ('obj:story_call', 1, 'essential', 'is_a', 'obj:process', 'зов — событие или требование, побуждающее героя покинуть привычный мир и принять задачу', 'world:dynamics/dk2story/20 — Дж. Кэмпбелл, «Тысячеликий герой»'),
  ('obj:story_refusal', 1, 'essential', 'is_a', 'obj:process', 'отказ — первоначальное неприятие героем зова и связанного с ним перехода', 'world:dynamics/dk2story/20 — Дж. Кэмпбелл, «Тысячеликий герой»'),
  ('obj:story_mentor', 1, 'essential', 'is_a', 'obj:process', 'наставничество — передача герою совета, знания или средства перед трудным переходом', 'world:dynamics/dk2story/20 — Дж. Кэмпбелл, «Тысячеликий герой»'),
  ('obj:story_threshold', 1, 'essential', 'is_a', 'obj:process', 'порог — переход героя из привычного мира в область необычных испытаний', 'world:dynamics/dk2story/20 — Дж. Кэмпбелл, «Тысячеликий герой»'),
  ('obj:story_trials', 1, 'essential', 'is_a', 'obj:process', 'испытания — последовательность препятствий, через которые герой приобретает опыт и приближается к цели', 'world:dynamics/dk2story/20 — Дж. Кэмпбелл, «Тысячеликий герой»'),
  ('obj:story_reward', 1, 'essential', 'is_a', 'obj:process', 'награда — получение героем искомого результата после прохождения главного испытания', 'world:dynamics/dk2story/20 — Дж. Кэмпбелл, «Тысячеликий герой»'),
  ('obj:story_quest', 1, 'essential', 'is_a', 'obj:process', 'поиск — сюжет, в котором герой стремится найти человека, предмет, место или знание', 'world:dynamics/dk2story/20 — литературоведческое описание сюжета'),
  ('obj:story_journey_return', 1, 'essential', 'is_a', 'obj:process', 'путешествие и возвращение — сюжет, в котором герой покидает исходный мир, переживает приключения и возвращается', 'world:dynamics/dk2story/20 — литературоведческое описание сюжета'),
  ('obj:story_transformation', 1, 'essential', 'is_a', 'obj:process', 'превращение — сюжет, в котором герой или его положение изменяется в результате событий', 'world:dynamics/dk2story/20 — литературоведческое описание сюжета'),
  ('obj:story_rebellion', 1, 'essential', 'is_a', 'obj:process', 'восстание — сюжет, в котором герой или группа противостоит власти или установленному порядку', 'world:dynamics/dk2story/20 — литературоведческое описание сюжета'),
  ('obj:story_redemption', 1, 'essential', 'is_a', 'obj:process', 'искупление — сюжет, в котором герой исправляет причинённый вред и восстанавливает нарушенную связь или справедливость', 'world:dynamics/dk2story/20 — литературоведческое описание сюжета');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:story_hero_path', 'путь героя', 'social', 'сюжетный процесс перехода героя из привычного мира через зов, испытания и награду к возвращению с изменившимся опытом', 'world:dynamics/dk2story/20'),
  ('proc:story_call', 'зов', 'social', 'событие побуждает героя принять задачу и покинуть привычный мир', 'world:dynamics/dk2story/20'),
  ('proc:story_refusal', 'отказ', 'social', 'герой сначала отвергает зов или избегает связанного с ним перехода', 'world:dynamics/dk2story/20'),
  ('proc:story_mentor', 'наставничество', 'social', 'наставник передаёт герою знание, совет или средство для дальнейшего пути', 'world:dynamics/dk2story/20'),
  ('proc:story_threshold', 'переход порога', 'social', 'герой покидает привычный мир и входит в область необычных правил и испытаний', 'world:dynamics/dk2story/20'),
  ('proc:story_trials', 'испытания пути', 'social', 'герой проходит ряд препятствий и приобретает опыт, необходимый для достижения цели', 'world:dynamics/dk2story/20'),
  ('proc:story_reward', 'награда', 'social', 'герой получает искомое или иное значимое последствие после главного испытания', 'world:dynamics/dk2story/20'),
  ('proc:story_quest', 'поиск', 'social', 'герой движется к найденной цели через поиск человека, предмета, места или знания', 'world:dynamics/dk2story/20'),
  ('proc:story_journey_return', 'путешествие и возвращение', 'social', 'герой покидает исходный мир, проходит приключения и возвращается в него', 'world:dynamics/dk2story/20'),
  ('proc:story_transformation', 'превращение', 'social', 'события изменяют героя или его положение так, что итог отличается от исходного состояния', 'world:dynamics/dk2story/20'),
  ('proc:story_rebellion', 'восстание', 'social', 'герой или группа вступает в противостояние с властью или установленным порядком', 'world:dynamics/dk2story/20'),
  ('proc:story_redemption', 'искупление', 'social', 'герой исправляет причинённый вред и восстанавливает нарушенную связь или справедливость', 'world:dynamics/dk2story/20');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:story_hero_path', 'hero', 'obj:literary_hero', 'герой'), ('proc:story_hero_path', 'mentor', 'obj:personage', 'наставник'),
  ('proc:story_call', 'hero', 'obj:literary_hero', 'герой'),
  ('proc:story_refusal', 'hero', 'obj:literary_hero', 'отказывающийся герой'),
  ('proc:story_mentor', 'mentor', 'obj:personage', 'наставник'), ('proc:story_mentor', 'hero', 'obj:literary_hero', 'ученик'),
  ('proc:story_threshold', 'hero', 'obj:literary_hero', 'переходящий герой'),
  ('proc:story_trials', 'hero', 'obj:literary_hero', 'испытуемый герой'), ('proc:story_trials', 'obstacle', 'obj:personage', 'противодействующий персонаж'),
  ('proc:story_reward', 'hero', 'obj:literary_hero', 'получающий герой'),
  ('proc:story_quest', 'hero', 'obj:literary_hero', 'ищущий герой'), ('proc:story_quest', 'object', 'obj:personage', 'искомое лицо'),
  ('proc:story_journey_return', 'hero', 'obj:literary_hero', 'путешествующий герой'),
  ('proc:story_transformation', 'hero', 'obj:literary_hero', 'изменяющийся герой'),
  ('proc:story_rebellion', 'hero', 'obj:literary_hero', 'восставший герой'), ('proc:story_rebellion', 'authority', 'obj:personage', 'представитель власти'),
  ('proc:story_redemption', 'hero', 'obj:literary_hero', 'искупающий вину герой'), ('proc:story_redemption', 'object', 'obj:personage', 'пострадавший персонаж');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:story_hero_path', 'is_a', 'proc:a_lifecycle', 'путь героя состоит из последовательных стадий перехода и возвращения', 'world:dynamics/dk2story/20'),
  ('proc:story_hero_path', 'concept', 'obj:hero_path', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_call', 'is_a', 'proc:a_interaction', 'зов передаёт герою задачу или требование', 'world:dynamics/dk2story/20'),
  ('proc:story_call', 'part_of', 'proc:story_hero_path', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_call', 'concept', 'obj:story_call', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_refusal', 'is_a', 'proc:a_interaction', 'герой отвечает на зов отказом', 'world:dynamics/dk2story/20'),
  ('proc:story_refusal', 'part_of', 'proc:story_hero_path', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_refusal', 'concept', 'obj:story_refusal', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_mentor', 'is_a', 'proc:a_transfer', 'наставник передаёт герою знание или средство', 'world:dynamics/dk2story/20'),
  ('proc:story_mentor', 'part_of', 'proc:story_hero_path', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_mentor', 'concept', 'obj:story_mentor', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_threshold', 'is_a', 'proc:a_threshold', 'переход в область новых правил является сюжетным порогом', 'world:dynamics/dk2story/20'),
  ('proc:story_threshold', 'part_of', 'proc:story_hero_path', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_threshold', 'concept', 'obj:story_threshold', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_trials', 'is_a', 'proc:a_interaction', 'испытания разворачиваются через противодействие героя и препятствий', 'world:dynamics/dk2story/20'),
  ('proc:story_trials', 'part_of', 'proc:story_hero_path', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_trials', 'concept', 'obj:story_trials', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_reward', 'is_a', 'proc:a_transfer', 'результат испытания переходит к герою', 'world:dynamics/dk2story/20'),
  ('proc:story_reward', 'part_of', 'proc:story_hero_path', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_reward', 'concept', 'obj:story_reward', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_quest', 'is_a', 'proc:a_motion', 'поиск направляет героя к цели', 'world:dynamics/dk2story/20'),
  ('proc:story_quest', 'concept', 'obj:story_quest', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_journey_return', 'is_a', 'proc:a_cycle', 'путешествие возвращает героя в исходный мир после изменения', 'world:dynamics/dk2story/20'),
  ('proc:story_journey_return', 'concept', 'obj:story_journey_return', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_transformation', 'is_a', 'proc:a_transformation', 'исходное состояние героя сменяется новым', 'world:dynamics/dk2story/20'),
  ('proc:story_transformation', 'concept', 'obj:story_transformation', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_rebellion', 'is_a', 'proc:a_interaction', 'герой противостоит представителю власти или порядку', 'world:dynamics/dk2story/20'),
  ('proc:story_rebellion', 'concept', 'obj:story_rebellion', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_redemption', 'is_a', 'proc:a_transformation', 'вред и вина сменяются восстановлением связи или справедливости', 'world:dynamics/dk2story/20'),
  ('proc:story_redemption', 'concept', 'obj:story_redemption', NULL, 'world:dynamics/dk2story/20'),
  ('proc:story_call', 'causes', 'proc:story_refusal', 'зов может вызвать первоначальный отказ героя', 'world:dynamics/dk2story/20'),
  ('proc:story_refusal', 'enables', 'proc:story_mentor', 'отказ создаёт потребность в наставнике или помощи', 'world:dynamics/dk2story/20'),
  ('proc:story_mentor', 'enables', 'proc:story_threshold', 'знание или средство наставника делает переход возможным', 'world:dynamics/dk2story/20'),
  ('proc:story_threshold', 'causes', 'proc:story_trials', 'выход из привычного мира приводит к испытаниям', 'world:dynamics/dk2story/20'),
  ('proc:story_trials', 'enables', 'proc:story_reward', 'пройденные испытания делают награду возможной', 'world:dynamics/dk2story/20'),
  ('proc:story_reward', 'enables', 'proc:story_journey_return', 'получение результата позволяет начать возвращение', 'world:dynamics/dk2story/20'),
  ('proc:story_journey_return', 'causes', 'proc:story_transformation', 'пережитое путешествие приводит к изменению героя', 'world:dynamics/dk2story/20'),
  ('proc:story_quest', 'enables', 'proc:story_reward', 'успешный поиск приводит к получению искомого', 'world:dynamics/dk2story/20'),
  ('proc:story_rebellion', 'causes', 'proc:story_transformation', 'противостояние порядку изменяет положение героя и мира', 'world:dynamics/dk2story/20'),
  ('proc:story_redemption', 'enables', 'proc:story_journey_return', 'исправление вреда создаёт возможность возвращения к восстановленной связи', 'world:dynamics/dk2story/20'),
  ('proc:story_refusal', 'opposite', 'proc:story_call', 'отказ направлен противоположно принятию зова', 'world:dynamics/dk2story/20'),
  ('proc:story_call', 'opposite', 'proc:story_refusal', 'принятие зова противоположно отказу', 'world:dynamics/dk2story/20');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:story_call', 'звать'), ('proc:story_call', 'призывать'), ('proc:story_call', 'призвать'),
  ('proc:story_refusal', 'отказываться'), ('proc:story_refusal', 'отказаться'),
  ('proc:story_mentor', 'наставлять'), ('proc:story_mentor', 'учить'), ('proc:story_mentor', 'советовать'),
  ('proc:story_threshold', 'переступать'), ('proc:story_threshold', 'переступить'), ('proc:story_threshold', 'входить'),
  ('proc:story_trials', 'испытывать'), ('proc:story_trials', 'испытать'), ('proc:story_trials', 'преодолевать'),
  ('proc:story_reward', 'получать'), ('proc:story_reward', 'получить'), ('proc:story_reward', 'обретать'),
  ('proc:story_quest', 'искать'), ('proc:story_quest', 'найти'), ('proc:story_quest', 'разыскивать'),
  ('proc:story_journey_return', 'путешествовать'), ('proc:story_journey_return', 'возвращаться'), ('proc:story_journey_return', 'вернуться'),
  ('proc:story_transformation', 'изменяться'), ('proc:story_transformation', 'измениться'), ('proc:story_transformation', 'превращаться'),
  ('proc:story_rebellion', 'восставать'), ('proc:story_rebellion', 'восстать'), ('proc:story_rebellion', 'бунтовать'),
  ('proc:story_redemption', 'искупать'), ('proc:story_redemption', 'искупить'), ('proc:story_redemption', 'исправлять');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:literary_hero', 'в привычном мире', 'призванный', 'proc:story_call', 'герой услышал зов и получил задачу', '', 1, 'world:dynamics/dk2story/20'),
  ('obj:literary_hero', 'призванный', 'отказывающийся', 'proc:story_refusal', 'герой первоначально отверг зов', '', 1, 'world:dynamics/dk2story/20'),
  ('obj:literary_hero', 'отказывающийся', 'подготовленный', 'proc:story_mentor', 'наставник передал герою совет, знание или средство', '', 0, 'world:dynamics/dk2story/20'),
  ('obj:literary_hero', 'подготовленный', 'за порогом', 'proc:story_threshold', 'герой покинул привычный мир и вошёл в область испытаний', '', 0, 'world:dynamics/dk2story/20'),
  ('obj:literary_hero', 'за порогом', 'испытанный', 'proc:story_trials', 'герой преодолел препятствия пути', '', 0, 'world:dynamics/dk2story/20'),
  ('obj:literary_hero', 'испытанный', 'награждённый', 'proc:story_reward', 'герой получил искомый результат после испытаний', '', 0, 'world:dynamics/dk2story/20'),
  ('obj:literary_hero', 'награждённый', 'вернувшийся', 'proc:story_journey_return', 'герой возвратился в исходный мир после путешествия', '', 1, 'world:dynamics/dk2story/20'),
  ('obj:literary_hero', 'вернувшийся', 'изменившийся', 'proc:story_transformation', 'пережитые события изменили героя или его положение', '', 0, 'world:dynamics/dk2story/20');
