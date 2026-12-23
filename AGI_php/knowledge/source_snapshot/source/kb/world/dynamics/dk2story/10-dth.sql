-- Функции волшебной сказки по В. Я. Проппу как качественные социальные процессы.
-- Источник описаний: В. Я. Пропп, «Морфология сказки», 1928.
-- Метка строк: world:dynamics/dk2story/10.

DELETE FROM rita_concept WHERE source = 'world:dynamics/dk2story/10';
DELETE FROM rita_relation WHERE source = 'world:dynamics/dk2story/10';
DELETE FROM rita_essence WHERE source = 'world:dynamics/dk2story/10';
DELETE FROM rita_process WHERE source = 'world:dynamics/dk2story/10';
DELETE FROM rita_process_link WHERE source = 'world:dynamics/dk2story/10';
DELETE FROM rita_process_map WHERE source = 'world:dynamics/dk2story/10';
DELETE FROM rita_state_trans WHERE source = 'world:dynamics/dk2story/10';
DELETE FROM rita_domain_member WHERE source = 'world:dynamics/dk2story/10';

DELETE FROM rita_process_role WHERE process IN (
  'proc:story_fairy_tale', 'proc:story_absence', 'proc:story_prohibition',
  'proc:story_violation', 'proc:story_villainy', 'proc:story_dispatch',
  'proc:story_test', 'proc:story_magic_aid', 'proc:story_struggle',
  'proc:story_victory', 'proc:story_return', 'proc:story_wedding'
);
DELETE FROM rita_process_rule WHERE process IN (
  'proc:story_fairy_tale', 'proc:story_absence', 'proc:story_prohibition',
  'proc:story_violation', 'proc:story_villainy', 'proc:story_dispatch',
  'proc:story_test', 'proc:story_magic_aid', 'proc:story_struggle',
  'proc:story_victory', 'proc:story_return', 'proc:story_wedding'
);
DELETE FROM rita_process_trigger WHERE process IN (
  'proc:story_fairy_tale', 'proc:story_absence', 'proc:story_prohibition',
  'proc:story_violation', 'proc:story_villainy', 'proc:story_dispatch',
  'proc:story_test', 'proc:story_magic_aid', 'proc:story_struggle',
  'proc:story_victory', 'proc:story_return', 'proc:story_wedding'
);
DELETE FROM rita_process_verb WHERE process IN (
  'proc:story_fairy_tale', 'proc:story_absence', 'proc:story_prohibition',
  'proc:story_violation', 'proc:story_villainy', 'proc:story_dispatch',
  'proc:story_test', 'proc:story_magic_aid', 'proc:story_struggle',
  'proc:story_victory', 'proc:story_return', 'proc:story_wedding'
);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:story_absence', 'object', 'отлучка', '', '', 'f', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL),
  ('obj:story_violation', 'object', 'нарушение', '', '', 'n', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL),
  ('obj:story_villainy', 'object', 'вредительство', '', '', 'n', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL),
  ('obj:story_dispatch', 'object', 'отправка', '', '', 'f', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL),
  ('obj:story_test', 'object', 'испытание', '', '', 'n', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL),
  ('obj:story_magic_aid', 'object', 'получение', '', 'волшебный:gen_sg_m средство:gen_sg', 'n', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL),
  ('obj:story_struggle', 'object', 'борьба', '', '', 'f', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL),
  ('obj:story_return', 'object', 'возвращение', '', '', 'n', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:story_absence', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:story_violation', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:story_villainy', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:story_dispatch', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:story_test', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:story_magic_aid', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:story_struggle', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:story_return', 'is_a', 'obj:process', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:story_absence', 1, 'essential', 'is_a', 'obj:process', 'отлучка — уход персонажа из привычного места или исчезновение близкого лица, открывающее ход сказки', 'world:dynamics/dk2story/10 — В. Я. Пропп, «Морфология сказки»'),
  ('obj:story_violation', 1, 'essential', 'is_a', 'obj:process', 'нарушение — действие, нарушающее установленный в сказке запрет', 'world:dynamics/dk2story/10 — В. Я. Пропп, «Морфология сказки»'),
  ('obj:story_villainy', 1, 'essential', 'is_a', 'obj:process', 'вредительство — действие вредителя, создающее беду или лишение для героя или его близких', 'world:dynamics/dk2story/10 — В. Я. Пропп, «Морфология сказки»'),
  ('obj:story_dispatch', 1, 'essential', 'is_a', 'obj:process', 'отправка — уход героя из дома для устранения беды или выполнения задачи', 'world:dynamics/dk2story/10 — В. Я. Пропп, «Морфология сказки»'),
  ('obj:story_test', 1, 'essential', 'is_a', 'obj:process', 'испытание — проверка героя дарителем перед оказанием помощи', 'world:dynamics/dk2story/10 — В. Я. Пропп, «Морфология сказки»'),
  ('obj:story_magic_aid', 1, 'essential', 'is_a', 'obj:process', 'получение волшебного средства — получение героем средства, помогающего выполнить задачу', 'world:dynamics/dk2story/10 — В. Я. Пропп, «Морфология сказки»'),
  ('obj:story_struggle', 1, 'essential', 'is_a', 'obj:process', 'борьба — противоборство героя с вредителем', 'world:dynamics/dk2story/10 — В. Я. Пропп, «Морфология сказки»'),
  ('obj:story_return', 1, 'essential', 'is_a', 'obj:process', 'возвращение — возвращение героя после выполнения задачи', 'world:dynamics/dk2story/10 — В. Я. Пропп, «Морфология сказки»');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:story_fairy_tale', 'сюжет волшебной сказки', 'social', 'последовательность функций действующих лиц, в которой нарушение равновесия ведёт героя к испытанию, противоборству, победе и восстановлению порядка', 'world:dynamics/dk2story/10'),
  ('proc:story_absence', 'отлучка', 'social', 'герой или близкий ему персонаж уходит из привычного места; начальная функция может быть самостоятельной или предшествовать беде', 'world:dynamics/dk2story/10'),
  ('proc:story_prohibition', 'запрет', 'social', 'персонажу сообщают правило, ограничивающее действие в опасной ситуации', 'world:dynamics/dk2story/10'),
  ('proc:story_violation', 'нарушение', 'social', 'персонаж нарушает ранее установленный запрет, после чего вредитель получает возможность действовать', 'world:dynamics/dk2story/10'),
  ('proc:story_villainy', 'вредительство', 'social', 'вредитель причиняет герою или его близким ущерб, похищает, отнимает или создаёт нужду', 'world:dynamics/dk2story/10'),
  ('proc:story_dispatch', 'отправка', 'social', 'герой отправляется из дома для устранения беды, поиска пропавшего или выполнения задачи', 'world:dynamics/dk2story/10'),
  ('proc:story_test', 'испытание', 'social', 'даритель испытывает героя и выясняет, может ли герой получить помощь', 'world:dynamics/dk2story/10'),
  ('proc:story_magic_aid', 'получение волшебного средства', 'social', 'герой получает от дарителя волшебное средство или способность, необходимые для дальнейшего действия', 'world:dynamics/dk2story/10'),
  ('proc:story_struggle', 'борьба', 'social', 'герой вступает в непосредственное или условное противоборство с вредителем', 'world:dynamics/dk2story/10'),
  ('proc:story_victory', 'победа', 'social', 'герой одерживает верх над вредителем и устраняет непосредственную угрозу', 'world:dynamics/dk2story/10'),
  ('proc:story_return', 'возвращение', 'social', 'герой возвращается после выполнения задачи или освобождения искомого лица', 'world:dynamics/dk2story/10'),
  ('proc:story_wedding', 'свадьба', 'social', 'завершающая функция, устанавливающая новый общественный статус героя через свадьбу, награду или воцарение', 'world:dynamics/dk2story/10');

REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:story_fairy_tale', 'hero', 'obj:personage', 'герой'),
  ('proc:story_fairy_tale', 'villain', 'obj:personage', 'вредитель'),
  ('proc:story_fairy_tale', 'donor', 'obj:personage', 'даритель'),
  ('proc:story_fairy_tale', 'helper', 'obj:personage', 'помощник'),
  ('proc:story_absence', 'hero', 'obj:personage', 'отлучившийся персонаж'),
  ('proc:story_prohibition', 'agent', 'obj:personage', 'сообщающий запрет'),
  ('proc:story_prohibition', 'object', 'obj:personage', 'персонаж под запретом'),
  ('proc:story_violation', 'hero', 'obj:personage', 'нарушивший персонаж'),
  ('proc:story_villainy', 'villain', 'obj:personage', 'вредитель'),
  ('proc:story_villainy', 'object', 'obj:personage', 'пострадавший персонаж'),
  ('proc:story_dispatch', 'hero', 'obj:personage', 'отправляющийся герой'),
  ('proc:story_test', 'donor', 'obj:personage', 'даритель'),
  ('proc:story_test', 'hero', 'obj:personage', 'испытуемый герой'),
  ('proc:story_magic_aid', 'donor', 'obj:personage', 'даритель'),
  ('proc:story_magic_aid', 'hero', 'obj:personage', 'получающий герой'),
  ('proc:story_struggle', 'hero', 'obj:personage', 'герой'),
  ('proc:story_struggle', 'villain', 'obj:personage', 'вредитель'),
  ('proc:story_victory', 'hero', 'obj:personage', 'победивший герой'),
  ('proc:story_victory', 'villain', 'obj:personage', 'побеждённый вредитель'),
  ('proc:story_return', 'hero', 'obj:personage', 'возвращающийся герой'),
  ('proc:story_wedding', 'hero', 'obj:personage', 'герой'),
  ('proc:story_wedding', 'helper', 'obj:personage', 'связанный с героем персонаж');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:story_fairy_tale', 'is_a', 'proc:a_lifecycle', 'сюжет проходит через последовательные стадии возникновения беды, испытания и восстановления порядка', 'world:dynamics/dk2story/10'),
  ('proc:story_fairy_tale', 'concept', 'obj:fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_absence', 'is_a', 'proc:a_lifecycle', 'начальная стадия перехода героя к иной ситуации', 'world:dynamics/dk2story/10'),
  ('proc:story_absence', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_absence', 'concept', 'obj:story_absence', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_prohibition', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_prohibition', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_prohibition', 'concept', 'obj:prohibition', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_violation', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_violation', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_violation', 'concept', 'obj:story_violation', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_villainy', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_villainy', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_villainy', 'concept', 'obj:story_villainy', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_dispatch', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_dispatch', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_dispatch', 'concept', 'obj:story_dispatch', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_test', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_test', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_test', 'concept', 'obj:story_test', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_magic_aid', 'is_a', 'proc:a_transfer', 'даритель передаёт герою средство или способность', 'world:dynamics/dk2story/10'),
  ('proc:story_magic_aid', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_magic_aid', 'concept', 'obj:story_magic_aid', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_struggle', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_struggle', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_struggle', 'concept', 'obj:story_struggle', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_victory', 'is_a', 'proc:a_threshold', 'противоборство переходит порогом в состояние победы', 'world:dynamics/dk2story/10'),
  ('proc:story_victory', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_victory', 'concept', 'obj:victory', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_return', 'is_a', 'proc:a_motion', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_return', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_return', 'concept', 'obj:story_return', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_wedding', 'is_a', 'proc:a_interaction', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_wedding', 'part_of', 'proc:story_fairy_tale', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_wedding', 'concept', 'obj:wedding', NULL, 'world:dynamics/dk2story/10'),
  ('proc:story_absence', 'causes', 'proc:story_prohibition', 'уход создаёт ситуацию, в которой формулируется правило', 'world:dynamics/dk2story/10'),
  ('proc:story_prohibition', 'causes', 'proc:story_violation', 'нарушение является ответом на установленный запрет', 'world:dynamics/dk2story/10'),
  ('proc:story_violation', 'enables', 'proc:story_villainy', 'нарушение открывает вредителю возможность действовать', 'world:dynamics/dk2story/10'),
  ('proc:story_villainy', 'causes', 'proc:story_dispatch', 'беда побуждает героя отправиться', 'world:dynamics/dk2story/10'),
  ('proc:story_dispatch', 'enables', 'proc:story_test', 'путь героя приводит к встрече с дарителем', 'world:dynamics/dk2story/10'),
  ('proc:story_test', 'enables', 'proc:story_magic_aid', 'успешное испытание делает возможной помощь', 'world:dynamics/dk2story/10'),
  ('proc:story_magic_aid', 'enables', 'proc:story_struggle', 'средство позволяет вступить в борьбу', 'world:dynamics/dk2story/10'),
  ('proc:story_struggle', 'causes', 'proc:story_victory', 'итог борьбы — победа героя или её отсутствие', 'world:dynamics/dk2story/10'),
  ('proc:story_victory', 'enables', 'proc:story_return', 'устранение угрозы позволяет герою вернуться', 'world:dynamics/dk2story/10'),
  ('proc:story_return', 'enables', 'proc:story_wedding', 'возвращение создаёт условия для финального признания и свадьбы', 'world:dynamics/dk2story/10'),
  ('proc:story_dispatch', 'opposite', 'proc:story_return', 'уход героя противоположен возвращению', 'world:dynamics/dk2story/10'),
  ('proc:story_return', 'opposite', 'proc:story_dispatch', 'возвращение противоположно отправке', 'world:dynamics/dk2story/10');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:story_absence', 'уйти'), ('proc:story_absence', 'уходить'),
  ('proc:story_prohibition', 'запретить'), ('proc:story_prohibition', 'запрещать'),
  ('proc:story_violation', 'нарушить'), ('proc:story_violation', 'нарушать'),
  ('proc:story_villainy', 'вредить'), ('proc:story_villainy', 'похитить'), ('proc:story_villainy', 'отнять'),
  ('proc:story_dispatch', 'отправиться'), ('proc:story_dispatch', 'отправлять'), ('proc:story_dispatch', 'послать'),
  ('proc:story_test', 'испытать'), ('proc:story_test', 'испытывать'),
  ('proc:story_magic_aid', 'получить'), ('proc:story_magic_aid', 'получать'), ('proc:story_magic_aid', 'одарить'),
  ('proc:story_struggle', 'бороться'), ('proc:story_struggle', 'сражаться'),
  ('proc:story_victory', 'победить'), ('proc:story_victory', 'побеждать'),
  ('proc:story_return', 'вернуться'), ('proc:story_return', 'возвращаться'),
  ('proc:story_wedding', 'жениться'), ('proc:story_wedding', 'выйти');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:personage', 'дома', 'отсутствующий', 'proc:story_absence', 'персонаж ушёл из привычного места', '', 1, 'world:dynamics/dk2story/10'),
  ('obj:personage', 'отсутствующий', 'в пути', 'proc:story_dispatch', 'герой отправился устранять беду или выполнять задачу', '', 1, 'world:dynamics/dk2story/10'),
  ('obj:personage', 'неиспытанный', 'испытанный', 'proc:story_test', 'даритель проверил героя', '', 0, 'world:dynamics/dk2story/10'),
  ('obj:personage', 'без средства', 'получивший средство', 'proc:story_magic_aid', 'герой получил волшебное средство от дарителя', '', 0, 'world:dynamics/dk2story/10'),
  ('obj:personage', 'противостоящий', 'победивший', 'proc:story_victory', 'герой победил вредителя', '', 0, 'world:dynamics/dk2story/10'),
  ('obj:personage', 'в пути', 'вернувшийся', 'proc:story_return', 'герой вернулся после выполнения задачи', '', 1, 'world:dynamics/dk2story/10');

-- Понятия повествования и их качественная динамика.
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:episode', 'object', 'эпизод', '', '', 'm', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL),
  ('obj:helper', 'object', 'помощник', '', '', 'm', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL),
  ('obj:opponent', 'object', 'противник', '', '', 'm', 'kb', 'world:dynamics/dk2story/10', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:episode', 'is_a', 'obj:part_notion', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:helper', 'is_a', 'obj:personage', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:opponent', 'is_a', 'obj:personage', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:plot', 'has_part', 'obj:plot_start', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:plot', 'has_part', 'obj:literary_climax', NULL, 2, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:plot', 'has_part', 'obj:literary_denouement', NULL, 3, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:plot', 'has_part', 'obj:episode', NULL, 4, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:plot', 'has_quality', 'obj:literary_conflict', NULL, 5, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:literary_hero', 'has_quality', 'obj:goal_notion', NULL, 1, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:literary_hero', 'has_part', 'obj:helper', NULL, 2, 'kb', 'world:dynamics/dk2story/10', 'kb'),
  ('obj:literary_hero', 'has_part', 'obj:opponent', NULL, 3, 'kb', 'world:dynamics/dk2story/10', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:episode', 1, 'essential', 'is_a', 'obj:part_notion', 'эпизод — относительно самостоятельная часть повествования, объединённая одним событием или ситуацией', 'world:dynamics/dk2story/10 — учебник литературы, 5–9 класс'),
  ('obj:helper', 1, 'essential', 'is_a', 'obj:personage', 'помощник — персонаж, который содействует герою в достижении цели', 'world:dynamics/dk2story/10 — учебник литературы, 5–9 класс'),
  ('obj:opponent', 1, 'essential', 'is_a', 'obj:personage', 'противник — персонаж или сила, которая противодействует герою в достижении цели', 'world:dynamics/dk2story/10 — учебник литературы, 5–9 класс');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:culture.literature', 'obj:episode', 'world:dynamics/dk2story/10'),
  ('dom:culture.literature', 'obj:helper', 'world:dynamics/dk2story/10'),
  ('dom:culture.literature', 'obj:opponent', 'world:dynamics/dk2story/10');

-- Владелец количественного процесса конфликта — dsoc; здесь только литературная связь.
REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:conflict', 'concept', 'obj:literary_conflict', 'в повествовании конфликт организует столкновение интересов и движет сюжет', 'world:dynamics/dk2story/10');

REPLACE INTO rita_process (id, name_ru, kind, note_ru, source) VALUES
  ('proc:narrative', 'повествование', 'social', 'рассказчик организует последовательность событий, состояний и действий в произведении', 'world:dynamics/dk2story/10'),
  ('proc:plot_arc', 'развитие сюжета', 'social', 'сюжет проходит от завязки через развитие конфликта и кульминацию к развязке', 'world:dynamics/dk2story/10'),
  ('proc:episode_change', 'развитие эпизода', 'social', 'эпизод показывает локальное событие или ситуацию, изменяющую положение персонажей', 'world:dynamics/dk2story/10'),
  ('proc:hero_goal_pursuit', 'достижение цели героя', 'social', 'герой направляет действия к цели, преодолевая препятствие и используя помощь', 'world:dynamics/dk2story/10');

DELETE FROM rita_process_role WHERE process IN ('proc:narrative', 'proc:plot_arc', 'proc:episode_change', 'proc:hero_goal_pursuit');
DELETE FROM rita_process_rule WHERE process IN ('proc:narrative', 'proc:plot_arc', 'proc:episode_change', 'proc:hero_goal_pursuit');
DELETE FROM rita_process_trigger WHERE process IN ('proc:narrative', 'proc:plot_arc', 'proc:episode_change', 'proc:hero_goal_pursuit');
DELETE FROM rita_process_verb WHERE process IN ('proc:narrative', 'proc:plot_arc', 'proc:episode_change', 'proc:hero_goal_pursuit');
REPLACE INTO rita_process_role (process, role, class, title_ru) VALUES
  ('proc:narrative', 'agent', 'obj:narrator', 'рассказчик'),
  ('proc:narrative', 'object', 'obj:plot', 'сюжет'),
  ('proc:plot_arc', 'object', 'obj:plot', 'сюжет'),
  ('proc:plot_arc', 'conflict', 'obj:literary_conflict', 'конфликт'),
  ('proc:episode_change', 'object', 'obj:episode', 'эпизод'),
  ('proc:episode_change', 'personage', 'obj:personage', 'персонаж'),
  ('proc:hero_goal_pursuit', 'hero', 'obj:literary_hero', 'герой'),
  ('proc:hero_goal_pursuit', 'goal', 'obj:goal_notion', 'цель героя'),
  ('proc:hero_goal_pursuit', 'obstacle', 'obj:obstacle', 'препятствие'),
  ('proc:hero_goal_pursuit', 'helper', 'obj:helper', 'помощник'),
  ('proc:hero_goal_pursuit', 'opponent', 'obj:opponent', 'противник');

REPLACE INTO rita_process_link (process, rel, target, note_ru, source) VALUES
  ('proc:narrative', 'is_a', 'proc:a_lifecycle', 'повествование разворачивается последовательностью событий', 'world:dynamics/dk2story/10'),
  ('proc:narrative', 'concept', 'obj:narrator', NULL, 'world:dynamics/dk2story/10'),
  ('proc:plot_arc', 'is_a', 'proc:a_lifecycle', 'части сюжета следуют как стадии одного повествовательного процесса', 'world:dynamics/dk2story/10'),
  ('proc:plot_arc', 'concept', 'obj:plot', NULL, 'world:dynamics/dk2story/10'),
  ('proc:plot_arc', 'part_of', 'proc:narrative', NULL, 'world:dynamics/dk2story/10'),
  ('proc:episode_change', 'is_a', 'proc:a_change', 'эпизод изменяет ситуацию персонажей', 'world:dynamics/dk2story/10'),
  ('proc:episode_change', 'concept', 'obj:episode', NULL, 'world:dynamics/dk2story/10'),
  ('proc:episode_change', 'part_of', 'proc:plot_arc', NULL, 'world:dynamics/dk2story/10'),
  ('proc:hero_goal_pursuit', 'is_a', 'proc:a_interaction', 'достижение цели строится через отношения героя, препятствия, помощника и противника', 'world:dynamics/dk2story/10'),
  ('proc:hero_goal_pursuit', 'concept', 'obj:goal_notion', NULL, 'world:dynamics/dk2story/10'),
  ('proc:hero_goal_pursuit', 'part_of', 'proc:plot_arc', NULL, 'world:dynamics/dk2story/10'),
  ('proc:plot_arc', 'causes', 'proc:episode_change', 'сюжет разворачивается через последовательность эпизодов', 'world:dynamics/dk2story/10'),
  ('proc:episode_change', 'enables', 'proc:hero_goal_pursuit', 'изменение ситуации создаёт очередное действие героя', 'world:dynamics/dk2story/10'),
  ('proc:hero_goal_pursuit', 'causes', 'proc:conflict', 'стремление героя к цели может разворачивать конфликт', 'world:dynamics/dk2story/10'),
  ('proc:plot_arc', 'enables', 'proc:story_return', 'завершённая сюжетная линия может привести к возвращению героя', 'world:dynamics/dk2story/10');

REPLACE INTO rita_state_trans (class, from_state, to_state, process, cond_ru, cond, reversible, source) VALUES
  ('obj:plot', 'исходная ситуация', 'завязка', 'proc:plot_arc', 'в повествовании возникает основное событие или конфликт', '', 0, 'world:dynamics/dk2story/10'),
  ('obj:plot', 'завязка', 'кульминация', 'proc:plot_arc', 'конфликт развивается и достигает наибольшей остроты', '', 0, 'world:dynamics/dk2story/10'),
  ('obj:plot', 'кульминация', 'развязка', 'proc:plot_arc', 'основной конфликт разрешается и действие завершается', '', 0, 'world:dynamics/dk2story/10'),
  ('obj:literary_hero', 'без цели', 'стремящийся к цели', 'proc:hero_goal_pursuit', 'герой принимает цель и направляет к ней действие', '', 1, 'world:dynamics/dk2story/10'),
  ('obj:literary_hero', 'сталкивающийся с препятствием', 'получивший помощь', 'proc:hero_goal_pursuit', 'помощник содействует герою в преодолении препятствия', '', 0, 'world:dynamics/dk2story/10');

REPLACE INTO rita_process_verb (process, verb) VALUES
  ('proc:narrative', 'рассказывать'), ('proc:narrative', 'повествовать'),
  ('proc:plot_arc', 'развиваться'), ('proc:plot_arc', 'завершаться'),
  ('proc:episode_change', 'происходить'), ('proc:episode_change', 'изменять'),
  ('proc:hero_goal_pursuit', 'стремиться'), ('proc:hero_goal_pursuit', 'преодолевать'), ('proc:hero_goal_pursuit', 'помогать');
