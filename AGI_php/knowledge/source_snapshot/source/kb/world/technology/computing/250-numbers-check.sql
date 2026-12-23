-- Информатика и вычислительная техника: числа и связи для проверки ученика, задача 250.
-- Новых понятий нет: используются понятия предыдущих файлов ветви.
-- Метка строк — source = 'world:computing/250'.
-- Источники: школьный учебник информатики; ГОСТ 8.417-2002; реестр IANA;
-- FIPS PUB 197; Intel 64 and IA-32 Architectures Software Developer's Manual.

DELETE FROM rita_relation WHERE source = 'world:computing/250';
DELETE FROM rita_measure WHERE source = 'world:computing/250';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:motherboard', 'has_part', 'obj:central_processor', 1, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:computer_memory', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:central_processor', 'used_for', 'act:solve_tasks', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:random_access_memory', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:solid_state_drive', 'used_for', 'act:read', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:graphics_processor', 'used_for', 'act:design', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:input_device', 'used_for', 'act:write', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:output_device', 'used_for', 'act:read', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:storage_device', 'used_for', 'act:read', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:network_card', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:computer_architecture', 'used_for', 'act:design', NULL, 1, 'kb', 'world:computing/250', 'kb'),
  ('obj:data_encoding', 'used_for', 'act:write', NULL, 1, 'kb', 'world:computing/250', 'kb');

REPLACE INTO rita_measure (concept, param, title_ru, num, den, unit, note_ru, status, source) VALUES
  ('obj:binary_digit', 'possible_values', 'число возможных значений двоичного разряда', 2, 1, 'значение', 'двоичный разряд принимает ноль или один', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Системы счисления»'),
  ('obj:byte', 'binary_digits_count', 'число двоичных разрядов в байте', 8, 1, 'бит', 'в одном байте восемь двоичных разрядов', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Измерение информации»'),
  ('obj:byte', 'possible_values', 'число значений, представимых одним байтом', 256, 1, 'значение', 'восемь битов дают 2 в восьмой степени вариантов', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Измерение информации»'),
  ('obj:binary_number', 'base', 'основание двоичной системы счисления', 2, 1, 'единица', 'в двоичной системе используют два знака: ноль и один', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Системы счисления»'),
  ('obj:data', 'binary_kilobyte_bytes', 'число байтов в двоичном килобайте', 1024, 1, 'байт', 'двоичный килобайт равен 2 в десятой степени байтов', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Измерение информации»'),
  ('obj:data', 'binary_megabyte_bytes', 'число байтов в двоичном мегабайте', 1048576, 1, 'байт', 'двоичный мегабайт равен 2 в двадцатой степени байтов', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Измерение информации»'),
  ('obj:data', 'binary_gigabyte_bytes', 'число байтов в двоичном гигабайте', 1073741824, 1, 'байт', 'двоичный гигабайт равен 2 в тридцатой степени байтов', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Измерение информации»'),
  ('obj:data', 'binary_terabyte_bytes', 'число байтов в двоичном терабайте', 1099511627776, 1, 'байт', 'двоичный терабайт равен 2 в сороковой степени байтов', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Измерение информации»'),
  ('obj:computer', 'processor_count_typical', 'число центральных процессоров в персональном компьютере', 1, 1, 'шт.', 'обычный персональный компьютер работает с одним установленным центральным процессором', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Устройство компьютера»'),
  ('obj:processor', 'address_width_common', 'распространённая разрядность адреса процессора', 64, 1, 'бит', 'архитектуры x86-64 используют адресацию и регистры шириной 64 бита', 'kb', 'world:computing/250 — Intel, «Intel 64 and IA-32 Architectures Software Developer’s Manual»'),
  ('obj:protocol', 'tcp_port', 'стандартный номер порта протокола TCP', 6, 1, 'номер', 'номер порта TCP закреплён за протоколом передачи данных TCP', 'kb', 'world:computing/250 — IANA, Service Name and Transport Protocol Port Number Registry'),
  ('obj:protocol', 'dns_port', 'стандартный номер порта службы DNS', 53, 1, 'номер', 'служба доменных имён DNS использует порт 53 для TCP и UDP', 'kb', 'world:computing/250 — IANA, Service Name and Transport Protocol Port Number Registry'),
  ('obj:encryption', 'aes_block_length', 'длина блока шифрования AES', 128, 1, 'бит', 'стандарт AES обрабатывает блоки длиной 128 бит', 'kb', 'world:computing/250 — NIST FIPS PUB 197, Advanced Encryption Standard'),
  ('obj:central_processor', 'common_core_count', 'типичное число ядер центрального процессора', 8, 1, 'шт.', 'в современных настольных процессорах часто встречается конфигурация из восьми ядер; модель может отличаться', 'kb', 'world:computing/250 — справочники процессоров Intel и AMD, типичные конфигурации настольных процессоров'),
  ('obj:computer_memory', 'address_unit_bits', 'размер адресуемого слова оперативной памяти', 8, 1, 'бит', 'в учебной модели информатики минимально адресуемой единицей памяти считают один байт', 'kb', 'world:computing/250 — школьный учебник информатики, раздел «Память компьютера»');
