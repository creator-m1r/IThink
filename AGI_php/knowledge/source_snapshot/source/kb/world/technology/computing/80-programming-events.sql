-- Программирование и данные: события и причины — что происходит с программой, кодом, данными и сетью и почему.
-- Цепочки: программист пишет программу → программа выполняется; ошибка в программе → программа прекращает работу →
-- отладка находит ошибку → программист исправляет; тест находит ошибку → программист исправляет; простой пароль →
-- пароль подбирают → данные теряются; резервная копия → данные восстанавливаются; вирус заражает компьютер → данные
-- повреждаются → антивирус находит и удаляет вирус; кто-то открывает сайт → браузер запрашивает страницу → сервер
-- отправляет данные → маршрутизатор передаёт данные → сайт загружается. Новых понятий нет: все участники созданы в файлах
-- 10, 60 и 70 этой ветви или в картине мира. Метка строк — source = 'world:computing/80'. Договор данных —
-- Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: школьные учебники информатики, разделы «Алгоритмы и программы», «Обработка данных», «Компьютерные
-- сети»; Большая российская энциклопедия, статьи «Программное обеспечение», «База данных», «Компьютерный вирус»,
-- «Резервное копирование», «Шифрование».

DELETE FROM rita_event WHERE source = 'world:computing/80';
DELETE FROM rita_causal WHERE source = 'world:computing/80';

REPLACE INTO rita_event (id, subj, num, verb, tail, vfirst, state, source) VALUES
  ('ev:comp_writes_code', 'obj:programmer', 'sg', 'писать/написать', 'код:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_code_error', 'obj:program', 'sg', 'содержать/содержать', 'ошибка:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_program_crashes', 'obj:program', 'sg', 'прекращать/прекратить', 'работа:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_programmer_tests', 'obj:programmer', 'sg', 'проверять/проверить', 'программа:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_test_finds_error', 'obj:program_test', 'sg', 'находить/найти', 'ошибка:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_debugging_finds_error', 'obj:debugging', 'sg', 'находить/найти', 'ошибка:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_programmer_fixes', 'obj:programmer', 'sg', 'исправлять/исправить', 'ошибка:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_password_simple', 'obj:password', 'sg', 'становиться/стать', 'простой:ins_sg_m', 0, 'простой', 'world:computing/80'),
  ('ev:comp_password_guessed', 'word:кто-то', 'sg', 'подбирать/подобрать', 'пароль:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_data_lost', 'obj:data', 'pl', 'теряться/потеряться', '', 0, 'потерянный', 'world:computing/80'),
  ('ev:comp_backup_made', 'obj:backup_copy', 'sg', 'создаваться/создаться', '', 0, NULL, 'world:computing/80'),
  ('ev:comp_data_restored', 'obj:data', 'pl', 'восстанавливаться/восстановиться', 'из копия:gen_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_virus_infects', 'obj:computer_virus', 'sg', 'заражать/заразить', 'компьютер:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_data_damaged', 'obj:data', 'pl', 'повреждаться/повредиться', '', 0, NULL, 'world:computing/80'),
  ('ev:comp_antivirus_finds', 'obj:antivirus', 'sg', 'находить/найти', 'вирус:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_antivirus_removes', 'obj:antivirus', 'sg', 'удалять/удалить', 'вирус:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_user_opens_site', 'word:кто-то', 'sg', 'открывать/открыть', 'сайт:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_browser_requests', 'obj:browser', 'sg', 'запрашивать/запросить', 'страница:acc_sg', 0, NULL, 'world:computing/80'),
  ('ev:comp_server_sends', 'obj:server', 'sg', 'отправлять/отправить', 'данные:acc_pl', 0, NULL, 'world:computing/80'),
  ('ev:comp_router_transmits', 'obj:router', 'sg', 'передавать/передать', 'данные:acc_pl', 0, NULL, 'world:computing/80'),
  ('ev:comp_encryption_protects', 'obj:encryption', 'sg', 'защищать/защитить', 'данные:acc_pl', 0, NULL, 'world:computing/80'),
  ('ev:comp_file_stores', 'obj:file', 'sg', 'хранить/сохранить', 'данные:acc_pl', 0, NULL, 'world:computing/80'),
  ('ev:comp_database_stores', 'obj:database', 'sg', 'хранить/сохранить', 'запись:acc_pl', 0, NULL, 'world:computing/80'),
  ('ev:comp_table_stores', 'obj:data_table', 'sg', 'хранить/сохранить', 'запись:acc_pl', 0, NULL, 'world:computing/80'),
  ('ev:comp_data_kept', 'obj:data', 'pl', 'сохраняться/сохраниться', '', 0, 'целый', 'world:computing/80');

REPLACE INTO rita_causal (cause, effect, n, source) VALUES
  ('ev:comp_writes_code', 'ev:program_runs', 1, 'world:computing/80'),
  ('ev:program_runs', 'ev:computer_counts', 1, 'world:computing/80'),
  ('ev:comp_code_error', 'ev:comp_program_crashes', 1, 'world:computing/80'),
  ('ev:comp_writes_code', 'ev:comp_programmer_tests', 2, 'world:computing/80'),
  ('ev:comp_programmer_tests', 'ev:comp_test_finds_error', 1, 'world:computing/80'),
  ('ev:comp_test_finds_error', 'ev:comp_programmer_fixes', 1, 'world:computing/80'),
  ('ev:comp_programmer_fixes', 'ev:program_runs', 2, 'world:computing/80'),
  ('ev:comp_program_crashes', 'ev:comp_debugging_finds_error', 1, 'world:computing/80'),
  ('ev:comp_debugging_finds_error', 'ev:comp_programmer_fixes', 2, 'world:computing/80'),
  ('ev:comp_password_simple', 'ev:comp_password_guessed', 1, 'world:computing/80'),
  ('ev:comp_password_guessed', 'ev:comp_data_lost', 1, 'world:computing/80'),
  ('ev:comp_data_lost', 'ev:comp_data_restored', 1, 'world:computing/80'),
  ('ev:comp_backup_made', 'ev:comp_data_restored', 2, 'world:computing/80'),
  ('ev:comp_backup_made', 'ev:comp_data_kept', 1, 'world:computing/80'),
  ('ev:comp_virus_infects', 'ev:comp_data_damaged', 1, 'world:computing/80'),
  ('ev:comp_data_damaged', 'ev:comp_antivirus_finds', 1, 'world:computing/80'),
  ('ev:comp_antivirus_finds', 'ev:comp_antivirus_removes', 1, 'world:computing/80'),
  ('ev:comp_antivirus_removes', 'ev:comp_data_kept', 2, 'world:computing/80'),
  ('ev:comp_data_damaged', 'ev:comp_data_lost', 2, 'world:computing/80'),
  ('ev:comp_user_opens_site', 'ev:comp_browser_requests', 1, 'world:computing/80'),
  ('ev:comp_browser_requests', 'ev:website_loads', 1, 'world:computing/80'),
  ('ev:comp_browser_requests', 'ev:comp_server_sends', 2, 'world:computing/80'),
  ('ev:comp_server_sends', 'ev:comp_router_transmits', 1, 'world:computing/80'),
  ('ev:comp_router_transmits', 'ev:website_loads', 2, 'world:computing/80'),
  ('ev:comp_encryption_protects', 'ev:comp_data_kept', 3, 'world:computing/80'),
  ('ev:comp_file_stores', 'ev:comp_data_kept', 4, 'world:computing/80'),
  ('ev:comp_database_stores', 'ev:comp_data_kept', 5, 'world:computing/80'),
  ('ev:comp_table_stores', 'ev:comp_database_stores', 1, 'world:computing/80');
