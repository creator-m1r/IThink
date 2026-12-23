-- Архитектуры проектов для Риты (режим «Код»). Скелет — канонический RCX без тел переменной длины;
-- словарь имён — строки легенды. Проверяется tests/code/rcx/kb-architectures.test.mjs.
REPLACE INTO rcx_arch (id,title_ru,intents_ru,intents_en,summary_ru,layers,langs,skeleton,skeleton_names,note_ru) VALUES
('layered','Слоистая: контроллер, служба, хранилище',
 'слоист слой сервис служба контроллер rest api',
 'layered service controller rest api',
 'Запрос проходит границы: контроллер разбирает вход, служба держит правила, хранилище — данные.',
 'controller: приём запроса и ответ; service: правила предметной области; repository: чтение и запись',
 'java,ts,js,php',
 '#rcx 1 p=1 v=1 lv=2 lang=java,ts,js,php
M500 -
T501 r M500
V502 f T501 str
V503 f T501 i32
T504 c M500
V505 f T504 map<str,T501>
F506 m T504 ($1:T501) -> void { V505.set($1.V502, $1) }
T507 c M500
F508 m T507 ($1:str) -> bool { return $1.len > 0 }
',
 '=M500 stock
=T501 item | Товар
=V502 sku | Артикул
=V503 qty | Количество
=T504 stock repository | Хранилище товаров
=V505 items | Товары
=F506 add | Добавить
=F506$1 item | Товар
=T507 stock controller | Контроллер склада
=F508 handle | Принять запрос
=F508$1 action | Действие',
 'Не нужна для утилиты на десятки строк: слои дадут больше файлов, чем пользы.'),
('mvc','Модель — представление — контроллер',
 'mvc модель представление контроллер вид',
 'mvc model view controller',
 'Данные отделены от показа: модель хранит поля, представление строит текст, контроллер связывает их.',
 'model: данные и правила; view: вывод; controller: действия человека',
 'java,ts,js,php',
 '#rcx 1 p=1 v=1 lv=2 lang=java,ts,js,php
M500 -
T501 r M500
V502 f T501 str
T503 c M500
F504 m T503 ($1:str) -> str { return $1 }
T505 c M500
F506 m T505 ($1:str) -> str { return $1 }
',
 '=M500 catalog
=T501 item | Товар
=V502 title | Название
=T503 catalog view | Представление
=F504 render | Показать
=F504$1 text | Текст
=T505 catalog controller | Контроллер
=F506 show | Показать
=F506$1 text | Текст',
 'Для серверного API без экранов представление лишнее — берите слоистую или репозиторий.'),
('hexagonal','Порты и адаптеры',
 'гексагон порт адаптер hexagonal ports adapters',
 'hexagonal port adapter',
 'Ядро не знает о внешнем мире: с ним говорят через порт, а базу, файлы и сеть подключают адаптеры.',
 'domain: правила; port: договор; adapter: связь с хранилищем и внешними системами',
 'java,ts,js,php',
 '#rcx 1 p=1 v=1 lv=2 lang=java,ts,js,php
M500 -
T501 r M500
V502 f T501 str
T503 c M500
V504 f T503 map<str,T501>
F505 m T503 ($1:T501) -> void { V504.set($1.V502, $1) }
T506 c M500
F507 m T506 ($1:str) -> bool { return $1.len > 0 }
',
 '=M500 shop
=T501 item | Товар
=V502 id | Номер
=T503 storage adapter | Адаптер хранилища
=V504 items | Товары
=F505 save | Сохранить
=F505$1 item | Товар
=T506 stock port | Порт склада
=F507 accepts | Принимает
=F507$1 action | Действие',
 'Для небольшого CRUD лишние порты усложняют код; нужна при смене хранилищ и внешних служб.'),
('repository','Репозиторий предметной области',
 'репозитори хранилищ repository',
 'repository store',
 'Доступ к набору объектов спрятан за одним хранилищем: смена базы не трогает правила.',
 'repository: выборка, сохранение, удаление; domain: запись предметной области',
 'java,ts,js,php',
 '#rcx 1 p=1 v=1 lv=2 lang=java,ts,js,php
M500 -
T501 r M500
V502 f T501 str
T503 c M500
V504 f T503 map<str,T501>
F505 m T503 ($1:T501) -> void { V504.set($1.V502, $1) }
F506 m T503 ($1:str) -> bool { return V504.del($1) }
',
 '=M500 library
=T501 book | Книга
=V502 isbn | Номер
=T503 book repository | Хранилище книг
=V504 items | Книги
=F505 save | Сохранить
=F505$1 book | Книга
=F506 remove | Удалить
=F506$1 isbn | Номер',
 'Одному запросу к базе репозиторий не нужен — хватит функции.'),
('event','Событийная: шина и обработчики',
 'событ шина event bus слушател',
 'event bus listener',
 'Изменения публикуются событием, обработчики подписываются и не знают друг о друге.',
 'event: факт; bus: счётчики и доставка; handlers: реакция на событие',
 'java,ts,js,php',
 '#rcx 1 p=1 v=1 lv=2 lang=java,ts,js,php
M500 -
T501 r M500
V502 f T501 str
T503 c M500
V504 f T503 map<str,i32>
F505 m T503 ($1:T501) -> i32 { return V504.len }
',
 '=M500 orders
=T501 order event | Событие заказа
=V502 name | Имя
=T503 event bus | Шина событий
=V504 counters | Счётчики
=F505 publish | Опубликовать
=F505$1 event | Событие',
 'Без нескольких обработчиков шина — лишняя прослойка; в простом CRUD не нужна.'),
('pipeline','Конвейер обработки',
 'конвейер пайплайн pipeline цепочк этап',
 'pipeline chain stage',
 'Данные проходят этапы по порядку; каждый этап — маленькая замена, которую легко проверить.',
 'pipeline: порядок этапов; stage: одна замена; result: итог',
 'java,ts,js,php',
 '#rcx 1 p=1 v=1 lv=2 lang=java,ts,js,php
M500 -
T501 c M500
F502 m T501 ($1:i32) -> i32 { return ($1 + 1) * 2 }
',
 '=M500 pipeline app
=T501 pipeline | Конвейер
=F502 run | Прогнать
=F502$1 value | Значение',
 'Если этап один, конвейер только запутывает; для ветвлений и состояния он неудобен.'),
('cli','Командная утилита',
 'cli командн утилит консол аргумент',
 'cli command line utility console',
 'Небольшая программа: вход — аргументы, выход — результат и код возврата; без сервера.',
 'cli: разбор аргументов и запуск; core: алгоритм; output: печать результата',
 'java,ts,js,php',
 '#rcx 1 p=1 v=1 lv=2 lang=java,ts,js,php
M500 -
T501 c M500
F502 m T501 ($1:list<i32>) -> list<i32> { return $1 }
',
 '=M500 sort tool
=T501 cli | Утилита
=F502 run | Выполнить
=F502$1 values | Значения',
 'Для постоянного сервиса с запросами лучше слоистая архитектура.'),
('crud','Простой CRUD-сервис',
 'crud создать читать обновить удалить create read update delete',
 'crud create read update delete',
 'Четыре действия над записями без лишних слоёв: создать, прочитать, изменить, удалить.',
 'service: четыре действия; repository: набор записей; record: запись',
 'java,ts,js,php',
 '#rcx 1 p=1 v=1 lv=2 lang=java,ts,js,php
M500 -
T501 r M500
V502 f T501 str
T503 c M500
V504 f T503 map<str,T501>
F505 m T503 ($1:T501) -> void { V504.set($1.V502, $1) }
F506 m T503 ($1:str) -> bool { return V504.has($1) }
F507 m T503 ($1:str) -> bool { return V504.del($1) }
',
 '=M500 crud
=T501 note | Заметка
=V502 id | Номер
=T503 note service | Служба заметок
=V504 items | Заметки
=F505 save | Сохранить
=F505$1 note | Заметка
=F506 has | Есть
=F506$1 id | Номер
=F507 remove | Удалить
=F507$1 id | Номер',
 'Если правил больше четырёх действий, нужна слоистая служба с проверками и событиями.');
