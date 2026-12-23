-- Программирование и данные: сеть и безопасность — новые понятия ветви и связи между ними. Создаются резервная
-- копия, компьютерный вирус, антивирус, облачное хранилище, ключ шифрования, электронная почта, веб-страница,
-- доменное имя, маршрутизатор, локальная сеть, беспроводная сеть, электронная подпись, межсетевой экран.
-- Существующие понятия (протокол, браузер, сервер, пароль, шифрование, сеть, интернет, сайт) не повторяются:
-- сюда добавлены только связи. Метка строк — source = 'world:computing/70'. Договор данных —
-- Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Сведения: Большая российская энциклопедия, статьи «Компьютерный вирус», «Антивирусная программа», «Облачное
-- хранилище данных», «Электронная почта», «Гиперссылка», «Доменное имя», «Маршрутизатор», «Локальная
-- вычислительная сеть», «Электронная подпись», «Межсетевой экран», «Резервное копирование»; школьные учебники
-- информатики.

DELETE FROM rita_concept WHERE source = 'world:computing/70';
DELETE FROM rita_relation WHERE source = 'world:computing/70';
DELETE FROM rita_essence WHERE source = 'world:computing/70';
DELETE FROM rita_domain_member WHERE source = 'world:computing/70';

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('obj:backup_copy', 'object', 'копия', 'резервный', '', 'f', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:computer_virus', 'object', 'вирус', 'компьютерный', '', 'm', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:antivirus', 'object', 'антивирус', '', '', 'm', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:cloud_storage', 'object', 'хранилище', 'облачный', '', 'n', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:encryption_key', 'object', 'ключ', '', 'шифрование:gen_sg', 'm', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:email', 'object', 'почта', 'электронный', '', 'f', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:webpage', 'object', 'веб-страница', '', '', 'f', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:domain_name', 'object', 'имя', 'доменный', '', 'n', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:router', 'object', 'маршрутизатор', '', '', 'm', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:local_network', 'object', 'сеть', 'локальный', '', 'f', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:wireless_network', 'object', 'сеть', 'беспроводный', '', 'f', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:digital_signature', 'object', 'подпись', 'электронный', '', 'f', 'kb', 'world:computing/70', 'kb', NULL),
  ('obj:firewall', 'object', 'экран', 'межсетевой', '', 'm', 'kb', 'world:computing/70', 'kb', NULL);

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:backup_copy', 'is_a', 'obj:data', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:computer_virus', 'is_a', 'obj:program', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:antivirus', 'is_a', 'obj:program', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:cloud_storage', 'is_a', 'obj:service', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:encryption_key', 'is_a', 'obj:data', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:email', 'is_a', 'obj:service', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:webpage', 'is_a', 'obj:artifact', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:domain_name', 'is_a', 'obj:data', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:router', 'is_a', 'obj:device', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:local_network', 'is_a', 'obj:network', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:wireless_network', 'is_a', 'obj:network', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:digital_signature', 'is_a', 'obj:data', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:firewall', 'is_a', 'obj:program', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:webpage', 'part_of', 'obj:website', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:backup_copy', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:antivirus', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:cloud_storage', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:encryption_key', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:email', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:webpage', 'used_for', 'act:read', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:domain_name', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:router', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:local_network', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:wireless_network', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:digital_signature', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:firewall', 'used_for', 'act:work', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:website', 'has_part', 'obj:webpage', 1, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:network', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:computing/70', 'kb'),
  ('obj:server', 'used_for', 'act:talk', NULL, 1, 'kb', 'world:computing/70', 'kb');

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('obj:backup_copy', 1, 'essential', 'is_a', 'obj:data', 'резервная копия — сохранённая отдельно копия данных, из которой можно восстановить сведения при их потере или повреждении', 'world:computing/70'),
  ('obj:backup_copy', 2, 'fact', 'fact', '', 'Резервную копию хранят отдельно от основных данных, чтобы восстановить их после сбоя.', 'world:computing/70'),
  ('obj:computer_virus', 1, 'essential', 'is_a', 'obj:program', 'компьютерный вирус — программа, которая самопроизвольно размножается, встраивается в другие программы и нарушает работу компьютера', 'world:computing/70'),
  ('obj:computer_virus', 2, 'fact', 'fact', '', 'Компьютерный вирус распространяется вместе с файлами и программами и может повредить данные.', 'world:computing/70'),
  ('obj:antivirus', 1, 'essential', 'is_a', 'obj:program', 'антивирус — программа, которая находит и удаляет компьютерные вирусы и защищает от них компьютер', 'world:computing/70'),
  ('obj:antivirus', 2, 'fact', 'fact', '', 'Антивирус сравнивает файлы с базой известных вирусов и проверяет подозрительные программы.', 'world:computing/70'),
  ('obj:cloud_storage', 1, 'essential', 'is_a', 'obj:service', 'облачное хранилище — услуга, при которой данные хранят на серверах в сети и получают к ним доступ через интернет', 'world:computing/70'),
  ('obj:cloud_storage', 2, 'fact', 'fact', '', 'Облачное хранилище позволяет получать свои файлы с любого устройства через интернет.', 'world:computing/70'),
  ('obj:encryption_key', 1, 'essential', 'is_a', 'obj:data', 'ключ шифрования — данные в виде набора знаков, которыми шифруют и расшифровывают сообщения', 'world:computing/70'),
  ('obj:encryption_key', 2, 'fact', 'fact', '', 'При шифровании сообщение и ключ обрабатывают по общему правилу, а без ключа прочитать сообщение трудно.', 'world:computing/70'),
  ('obj:email', 1, 'essential', 'is_a', 'obj:service', 'электронная почта — услуга пересылки сообщений между компьютерами по сети', 'world:computing/70'),
  ('obj:email', 2, 'fact', 'fact', '', 'Сообщение электронной почты доставляется на сервер почтовой службы и хранится там до получения.', 'world:computing/70'),
  ('obj:webpage', 1, 'essential', 'is_a', 'obj:artifact', 'веб-страница — документ в сети, который браузер показывает на экране', 'world:computing/70'),
  ('obj:webpage', 2, 'fact', 'fact', '', 'Веб-страница может содержать текст, изображения и ссылки на другие страницы.', 'world:computing/70'),
  ('obj:domain_name', 1, 'essential', 'is_a', 'obj:data', 'доменное имя — данные в виде имени сайта, по которому компьютер находит его в сети', 'world:computing/70'),
  ('obj:domain_name', 2, 'fact', 'fact', '', 'Доменные имена состоят из частей, разделённых точками; в них используют буквы, цифры и дефис.', 'world:computing/70'),
  ('obj:router', 1, 'essential', 'is_a', 'obj:device', 'маршрутизатор — устройство, которое выбирает путь и передаёт данные между сетями', 'world:computing/70'),
  ('obj:router', 2, 'fact', 'fact', '', 'Маршрутизатор соединяет домашнюю или рабочую сеть с сетью провайдера.', 'world:computing/70'),
  ('obj:local_network', 1, 'essential', 'is_a', 'obj:network', 'локальная сеть — компьютерная сеть в пределах одного здания или помещения', 'world:computing/70'),
  ('obj:local_network', 2, 'fact', 'fact', '', 'В локальной сети компьютеры обмениваются файлами и пользуются общим принтером.', 'world:computing/70'),
  ('obj:wireless_network', 1, 'essential', 'is_a', 'obj:network', 'беспроводная сеть — компьютерная сеть, в которой устройства соединяются радиоволнами без проводов', 'world:computing/70'),
  ('obj:wireless_network', 2, 'fact', 'fact', '', 'Беспроводную сеть строят на радиоволнах и точках доступа.', 'world:computing/70'),
  ('obj:digital_signature', 1, 'essential', 'is_a', 'obj:data', 'электронная подпись — данные, прикреплённые к документу, которые подтверждают целостность документа и позволяют проверить его происхождение', 'world:computing/70'),
  ('obj:digital_signature', 2, 'fact', 'fact', '', 'Электронную подпись проверяют с помощью открытого ключа.', 'world:computing/70'),
  ('obj:firewall', 1, 'essential', 'is_a', 'obj:program', 'межсетевой экран — программа, которая проверяет сетевой обмен и блокирует нежелательный доступ', 'world:computing/70'),
  ('obj:firewall', 2, 'fact', 'fact', '', 'Межсетевой экран пропускает разрешённые соединения и отклоняет запрещённые.', 'world:computing/70');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:technology.computing', 'obj:backup_copy', 'world:computing/70'),
  ('dom:technology.computing', 'obj:computer_virus', 'world:computing/70'),
  ('dom:technology.computing', 'obj:antivirus', 'world:computing/70'),
  ('dom:technology.computing', 'obj:cloud_storage', 'world:computing/70'),
  ('dom:technology.computing', 'obj:encryption_key', 'world:computing/70'),
  ('dom:technology.computing', 'obj:email', 'world:computing/70'),
  ('dom:technology.computing', 'obj:webpage', 'world:computing/70'),
  ('dom:technology.computing', 'obj:domain_name', 'world:computing/70'),
  ('dom:technology.computing', 'obj:router', 'world:computing/70'),
  ('dom:technology.computing', 'obj:local_network', 'world:computing/70'),
  ('dom:technology.computing', 'obj:wireless_network', 'world:computing/70'),
  ('dom:technology.computing', 'obj:digital_signature', 'world:computing/70'),
  ('dom:technology.computing', 'obj:firewall', 'world:computing/70');
