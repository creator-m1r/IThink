-- Искусственный интеллект и роботы: параметры области — число промышленных роботов в мире и год установки первого
-- промышленного робота, год победы компьютера над чемпионом мира по шахматам, число параметров языковой модели GPT-3,
-- число классов в наборе ImageNet для соревнования, размеры обучающей и проверочной частей набора MNIST, число людей,
-- пользующихся интернетом, типичное число осей манипулятора, число нейронов в мозге человека, год выпуска голосового
-- помощника Siri. Новых понятий нет: параметр относится к уже созданному понятию ветви или картины мира.
-- Метка строк — source = 'world:computing/150'. Договор данных — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: International Federation of Robotics, World Robotics 2024; Большая российская энциклопедия, статьи
-- «Робот», «Манипулятор»; Encyclopaedia Britannica, статья «Unimate»; IBM, сообщение о матче Deep Blue и Гарри
-- Каспарова; Brown et al., «Language Models are Few-Shot Learners», 2020; описание соревнования ImageNet Large
-- Scale Visual Recognition Challenge; LeCun, Cortes, Burges, «The MNIST Database of Handwritten Digits»;
-- International Telecommunication Union, Facts and Figures 2024; Azevedo et al., Journal of Comparative Neurology,
-- 2009; Apple, сообщение о смартфоне iPhone 4S и помощнике Siri.

DELETE FROM rita_measure WHERE source LIKE 'world:computing/150%';

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:industrial_robot', 'worldwide_installations_2023', 'число промышленных роботов, установленных в мире за год', 541302, 1, 'шт.', 'по данным Международной федерации робототехники за 2023 год', 'kb', 'world:computing/150 — International Federation of Robotics, World Robotics 2024, раздел о промышленных роботах'),
  ('obj:industrial_robot', 'worldwide_stock_2023', 'число промышленных роботов, работающих в мире', 4281585, 1, 'шт.', 'действующий парк промышленных роботов в 2023 году по данным Международной федерации робототехники', 'kb', 'world:computing/150 — International Federation of Robotics, World Robotics 2024, раздел о промышленных роботах'),
  ('obj:industrial_robot', 'first_installation_year', 'год установки первого промышленного робота', 1961, 1, 'год', 'робот Unimate начал работать на заводе фирмы General Motors в 1961 году', 'kb', 'world:computing/150 — Большая российская энциклопедия, статья «Робот»; Encyclopaedia Britannica, статья «Unimate»'),
  ('obj:artificial_intelligence', 'deep_blue_win_year', 'год победы компьютера над чемпионом мира по шахматам', 1997, 1, 'год', 'компьютер Deep Blue победил Гарри Каспарова в матче из шести партий в 1997 году', 'kb', 'world:computing/150 — IBM, сообщение о матче Deep Blue и Гарри Каспарова, 1997'),
  ('obj:language_model', 'gpt3_parameter_count', 'число параметров языковой модели GPT-3', 175000000000, 1, 'шт.', 'модель GPT-3, описанная в 2020 году', 'kb', 'world:computing/150 — Brown et al., «Language Models are Few-Shot Learners», 2020'),
  ('obj:pattern_recognition', 'imagenet_class_count', 'число классов изображений в наборе ImageNet для соревнования', 1000, 1, 'шт.', 'в соревновании по набору ImageNet оценивают тысячу классов изображений; полный набор содержит больше классов', 'kb', 'world:computing/150 — ImageNet Large Scale Visual Recognition Challenge, описание набора и классов'),
  ('obj:training_set', 'mnist_train_images', 'число изображений в обучающей части набора MNIST', 60000, 1, 'шт.', 'набор рукописных цифр MNIST, обучающая часть', 'kb', 'world:computing/150 — LeCun, Cortes, Burges, «The MNIST Database of Handwritten Digits»'),
  ('obj:training_set', 'mnist_test_images', 'число изображений в проверочной части набора MNIST', 10000, 1, 'шт.', 'набор рукописных цифр MNIST, проверочная часть', 'kb', 'world:computing/150 — LeCun, Cortes, Burges, «The MNIST Database of Handwritten Digits»'),
  ('obj:internet', 'users_worldwide_2024', 'число людей, пользующихся интернетом', 5500000000, 1, 'человек', 'оценка Международного союза электросвязи за 2024 год', 'kb', 'world:computing/150 — International Telecommunication Union, Facts and Figures 2024'),
  ('obj:manipulator', 'typical_axis_count', 'типичное число осей промышленного манипулятора', 6, 1, 'шт.', 'у промышленного манипулятора обычно шесть степеней подвижности', 'kb', 'world:computing/150 — Большая российская энциклопедия, статья «Манипулятор»'),
  ('obj:brain', 'neuron_count', 'число нейронов в головном мозге человека', 86000000000, 1, 'шт.', 'примерная оценка по подсчёту клеток; число индивидуально', 'kb', 'world:computing/150 — Azevedo et al., «Equal numbers of neuronal and nonneuronal cells make the human brain an isometrically scaled-up primate brain», Journal of Comparative Neurology, 2009'),
  ('obj:voice_assistant', 'siri_release_year', 'год выпуска голосового помощника Siri', 2011, 1, 'год', 'помощник Siri появился в смартфоне iPhone 4S в 2011 году', 'kb', 'world:computing/150 — Apple, сообщение о смартфоне iPhone 4S и помощнике Siri, 2011');
