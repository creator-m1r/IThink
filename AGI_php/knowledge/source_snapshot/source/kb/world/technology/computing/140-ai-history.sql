-- Искусственный интеллект и роботы: поздняя история вычислительной техники после 2023 года и вехи более ранней
-- истории ИИ, которые нельзя записать шагами (годы шагов не убывают), — они даны фактами к уже созданным понятиям.
-- Новых понятий и событий нет: шаги продолжают нумерацию dom:technology.computing (последний записанный шаг —
-- 2023 год, n = 29) и используют уже созданные понятия ветви. Метка строк — source = 'world:computing/140'.
-- Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: сообщения фирм OpenAI, Anthropic, Meta, Google DeepMind, Figure, Tesla и DeepSeek; пресс-релизы
-- Европейского парламента; сообщения Нобелевского комитета; сообщения информационных агентств о соревнованиях роботов;
-- статьи А. Тьюринга, Ф. Розенблатта и предложение Дартмутского семинара; сообщение фирмы IBM о матче Deep Blue.

DELETE FROM rita_history WHERE source = 'world:computing/140';
DELETE FROM rita_essence WHERE source = 'world:computing/140';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.computing', 30, 2024, '2024', 'В 2024 году фирма OpenAI показала модель Sora, которая создаёт короткие видео по текстовому описанию.', 'obj:artificial_intelligence', 'world:computing/140 — OpenAI, сообщение о модели Sora, 2024'),
  ('dom:technology.computing', 31, 2024, '2024', 'В 2024 году фирма Anthropic представила семейство языковых моделей Claude 3, которые работают с текстом и изображениями.', 'obj:language_model', 'world:computing/140 — Anthropic, сообщение о моделях Claude 3, 2024'),
  ('dom:technology.computing', 32, 2024, '2024', 'В 2024 году Европейский парламент принял Регламент об искусственном интеллекте — первый сводный закон об искусственном интеллекте, который вступил в силу в августе того же года.', 'obj:artificial_intelligence', 'world:computing/140 — Европейский парламент, пресс-релиз о Регламенте об искусственном интеллекте, 2024'),
  ('dom:technology.computing', 33, 2024, '2024', 'В 2024 году фирма Meta выпустила открытую языковую модель Llama 3, которую можно запускать на собственных серверах.', 'obj:language_model', 'world:computing/140 — Meta, сообщение о модели Llama 3, 2024'),
  ('dom:technology.computing', 34, 2024, '2024', 'В 2024 году фирма OpenAI представила модель GPT-4o, которая принимает и порождает текст, звук и изображения.', 'obj:language_model', 'world:computing/140 — OpenAI, сообщение о модели GPT-4o, 2024'),
  ('dom:technology.computing', 35, 2024, '2024', 'В 2024 году фирма Google DeepMind представила модель AlphaFold 3, которая предсказывает строение белков и их комплексов с другими молекулами.', 'obj:artificial_intelligence', 'world:computing/140 — Google DeepMind, сообщение о модели AlphaFold 3, 2024'),
  ('dom:technology.computing', 36, 2024, '2024', 'В 2024 году фирма Figure представила человекоподобного робота Figure 02, предназначенного для работы на заводах и складах.', 'obj:humanoid_robot', 'world:computing/140 — Figure, сообщение о роботе Figure 02, 2024'),
  ('dom:technology.computing', 37, 2024, '2024', 'В 2024 году Нобелевскую премию по физике присудили Джону Хопфилду и Джеффри Хинтону за открытия, которые позволили создать машинное обучение на искусственных нейронных сетях.', 'obj:neural_network', 'world:computing/140 — Нобелевский комитет, пресс-релиз о премии по физике, 2024'),
  ('dom:technology.computing', 38, 2024, '2024', 'В 2024 году Нобелевскую премию по химии присудили Дэвиду Бейкеру, Демису Хассабису и Джону Джамперу за работы по предсказанию и созданию белков.', 'obj:artificial_intelligence', 'world:computing/140 — Нобелевский комитет, пресс-релиз о премии по химии, 2024'),
  ('dom:technology.computing', 39, 2024, '2024', 'В 2024 году фирма Tesla показала беспилотное такси Cybercab без руля и педалей.', 'obj:self_driving_car', 'world:computing/140 — Tesla, сообщение о такси Cybercab, 2024'),
  ('dom:technology.computing', 40, 2025, '2025', 'В 2025 году китайская фирма DeepSeek выпустила открытую модель DeepSeek-R1, которая рассуждает над задачей по шагам.', 'obj:language_model', 'world:computing/140 — DeepSeek, сообщение о модели DeepSeek-R1, 2025'),
  ('dom:technology.computing', 41, 2025, '2025', 'В 2025 году в Пекине прошёл первый полумарафон среди человекоподобных роботов.', 'obj:humanoid_robot', 'world:computing/140 — агентство Синьхуа, сообщение о полумарафоне человекоподобных роботов, 2025'),
  ('dom:technology.computing', 42, 2025, '2025', 'В 2025 году фирма Tesla начала в Остине перевозить пассажиров на беспилотных такси.', 'obj:self_driving_car', 'world:computing/140 — Tesla, сообщение о запуске беспилотного такси в Остине, 2025'),
  ('dom:technology.computing', 43, 2025, '2025', 'В 2025 году фирма OpenAI представила языковую модель GPT-5, которая решает задачи на тексте, изображениях и в программировании.', 'obj:language_model', 'world:computing/140 — OpenAI, сообщение о модели GPT-5, 2025');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:artificial_intelligence', 3, 'fact', 'fact', '', 'В 1950 году Алан Тьюринг опубликовал статью «Вычислительные машины и разум», в которой предложил проверку способности машины вести разговор, позже названную тестом Тьюринга.', 'world:computing/140 — А. М. Тьюринг, «Computing Machinery and Intelligence», журнал Mind, 1950'),
  ('obj:artificial_intelligence', 4, 'fact', 'fact', '', 'В 1956 году на летнем семинаре в Дартмутском колледже Джон Маккарти, Марвин Минский, Натаниэль Рочестер и Клод Шеннон заложили основы исследований искусственного интеллекта как отдельной области, и там утвердилось само это название.', 'world:computing/140 — J. McCarthy, M. L. Minsky, N. Rochester, C. E. Shannon, «A Proposal for the Dartmouth Summer Research Project on Artificial Intelligence», 1955'),
  ('obj:computer', 1, 'fact', 'fact', '', 'В 1997 году компьютер Deep Blue фирмы IBM выиграл матч у чемпиона мира по шахматам Гарри Каспарова.', 'world:computing/140 — IBM, сообщение о матче Deep Blue и Гарри Каспарова, 1997'),
  ('obj:neural_network', 3, 'fact', 'fact', '', 'В 1958 году Фрэнк Розенблатт построил перцептрон — модель нейронной сети, которая училась распознавать простые образы на примерах.', 'world:computing/140 — F. Rosenblatt, «The Perceptron: A Probabilistic Model for Information Storage and Organization in the Brain», Psychological Review, 1958'),
  ('obj:industrial_robot', 3, 'fact', 'fact', '', 'В 1961 году на заводе фирмы General Motors в США начал работать промышленный робот «Юнимейт», созданный Джорджем Деволом, — первый промышленный робот.', 'world:computing/140 — Encyclopaedia Britannica, статья «Unimate»');
