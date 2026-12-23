## i-a2-01 — 2026-11-21

Сделано: добавлена логическая машина дорожки i. Законы мышления хранятся в `rita_logic_law` и проверяются через `bl_equiv` как тавтологии; A/E/I/O представлены масками областей объёмов в `rita_logic_judgement`; связи логического квадрата лежат в `rita_logic_square`; допустимые формы четырёх фигур силлогизма — в `rita_logic_syllogism`. `a2l_logic` исполняет команды `LAW`, `JUDGEMENT`, `SQUARE`, `SYLLOGISM`.

Файлы: `Rita/learn/mind/97-a2-logic.cipher`, `Rita/kb/99-a2-logic.sql`.

Проверка: `php Rita/tools/mind-build.php Rita/learn/mind/97-a2-logic.cipher` — `| ok`; `php -l Rita/var/code/cipher/mind_a2_logic.php` — чисто; ручной `php -r` с `PDO :memory:` и двумя SQL — 11/11 законов, 0 не-тавтологий, `A-O=contradiction`, `E` и `AAA` первой фигуры корректны, 4 команды машины выполнены.

Ограничения: функция разговора не зарегистрирована в `99-mind-hooks.sql`; подключение предложить командой `php Rita/tools/mind-hook.php add m_a2l_logic ...`. Полная интеграция с SWEET16-регистрами и входом процессора остаётся следующим шагом.

## i-a2-02 — 2026-11-21

Сделано: `a2l_syllogism` перебирает все 256 байтов восьми областей Венна и проверяет большую посылку, малую посылку и вывод вентилями A/E/I/O для всех четырёх фигур. Добавлен аудит всех 256 сочетаний модусов: пятнадцать без экзистенциального допущения и двадцать четыре при непустых объёмах S, M и P. В SQL добавлены пять недостающих форм до полного списка двадцати четырёх и фраза для модуля `m_a2l_logic`.

Файлы: `Rita/learn/mind/97-a2-logic.cipher`, `Rita/kb/99-a2-logic.sql`.

Проверка: сборка шифра — `| ok`; `php -l Rita/var/code/cipher/mind_a2_logic.php` — чисто; ручной прогон — `audit=256,plain=15,existential=24`, `AAA` корректен, `AEE` отвергнут с байтом-контрпримером; файловая SQLite-проверка модуля вернула вывод о смертности Сократа и выполнила три команды.

Ограничения: хук `m_a2l_logic` не зарегистрирован согласно контракту; предложить `php Rita/tools/mind-hook.php add m_a2l_logic ...`. SWEET16-регистры и вход процессора не подключены.

## i-a2-03 — 2026-11-21

Сделано: логическая машина дополнена шестнадцатью регистрами `R0..R15` в `rita_a2_logic_reg`; команды `SET`, `AND`, `OR`, `NOT`, `IMP`, `EQV`, `TEST`, `SYL`, `BR`, `RTN` исполняются из короткой программы с метками. Таблица команд и две программы-образца (доказательство от противного и дилемма) добавлены в `rita_a2_logic_op` и `rita_a2_prog`.

Файлы: `Rita/learn/mind/97-a2-logic.cipher`, `Rita/kb/99-a2-logic.sql`.

Проверка: `php Rita/tools/mind-build.php Rita/learn/mind/97-a2-logic.cipher` — `| ok`; `php -l Rita/var/code/cipher/mind_a2_logic.php` — чисто; ручная SQLite-проба — машина остановилась за 5 шагов, `AAA` первой фигуры валиден, ветвление по метке остановилось, аудит `256/15/24`; `git diff --check` — чисто.

Ограничения: формулы регистров хранятся строками и проверяются существующим `bl_equiv`; вход процессора и хук разговора не подключены. Хук предложить командой `php Rita/tools/mind-hook.php add m_a2l_logic ...`.

## i-a2-free-001 — 2026-11-21

Выбрано следующее улучшение: явное доказательство и опровержение формул в SWEET16-подобной машине. Предыдущий `TEST` сообщал только тавтологию, поэтому добавлены `PROVE` и `REFUTE`: `a2l_logic_proof` перебирает все наборы переменных через булевы функции, возвращает `proven` для доказанной формулы или первый `counterexample` для опровержения; `REFUTE` дополнительно выставляет `refuted`. В SQL добавлены описания команд и программы `a2_i_proof`, `a2_i_refute`.

Файлы: `Rita/learn/mind/97-a2-logic.cipher`, `Rita/kb/99-a2-logic.sql`.

Проверка: `php Rita/tools/mind-build.php Rita/learn/mind/97-a2-logic.cipher` — `| ok`; `php -l Rita/var/code/cipher/mind_a2_logic.php` — чисто; ручной SQLite-прогон дал `prove=yes refute=yes witness=P=0 Q=0 steps=3,3`; `git diff --check` — чисто.

Ограничения: хук `m_a2l_logic` не зарегистрирован; предложить `php Rita/tools/mind-hook.php add m_a2l_logic ...`. Проверены полные наборы формул и SQLite, но не MySQL и не реальный вход процессора.

## i-a2-free-002 — 2026-11-21

Выбрано следующее улучшение: индукция Милля как булева система. Это полезнее очередного расширения силлогизмов: пять методов индукции теперь представлены выходами одной схемы `a2_i_mill`, где `agreement=C&X`, `difference=X&N`, `joint=C&X&N`, `residue=Q&X`, `variation=V&X`. Команда `INDUCT` SWEET16-подобной машины читает пять свидетельств из R0..R4, вычисляет выход через `ck_eval`, а формулы и описания лежат в SQL.

Файлы: `Rita/learn/mind/97-a2-logic.cipher`, `Rita/kb/99-a2-logic.sql`.

Проверка: `php Rita/tools/mind-build.php Rita/learn/mind/97-a2-logic.cipher` — `| ok`; `php -l Rita/var/code/cipher/mind_a2_logic.php` — чисто; ручной SQLite-прогон дал `agreement=1 difference=1 program=1/1`; `blCheck` схемы дал `circuit=5 formulas=5`. `git diff --check` — чисто.

Ограничения: свидетельства пока подаются регистрами `R0..R4`, а не извлекаются из наблюдений; хук `m_a2l_logic` не зарегистрирован, предложить `php Rita/tools/mind-hook.php add m_a2l_logic ...`; MySQL и реальный вход процессора не проверялись.

## i-a2-free-003 — 2026-11-21

Выбрано следующее улучшение: проверяемое следование из посылок в заключение. Это полезнее ещё одного списка силлогизмов: одна вентильная формула `!(посылка1&посылка2&...)|заключение` обнаруживает ошибки рассуждения и возвращает булев контрпример. Добавлены команда `INFER`, функция `a2l_inference`, SQL-описания утверждения следствия и отрицания основания, а также программы-примеры.

Файлы: `Rita/learn/mind/97-a2-logic.cipher`, `Rita/kb/99-a2-logic.sql`.

Проверка: `php Rita/tools/mind-build.php Rita/learn/mind/97-a2-logic.cipher` — `| ok`; `php -l Rita/var/code/cipher/mind_a2_logic.php` — чисто; ручной SQLite-прогон дал `valid=1`, обе ошибки `valid=0`, контрпример `P=0 Q=1`; `git diff --check` — чисто.

Ограничения: посылки и заключение пока подаются регистрами SWEET16, не извлекаются из текста; хук `m_a2l_logic` не зарегистрирован, предложить `php Rita/tools/mind-hook.php add m_a2l_logic ...`; MySQL и реальный вход процессора не проверялись.

## i-a2-free-004 — 2026-11-21

Выбрано следующее улучшение: распознавание ошибок условного рассуждения. Одного `INFER` недостаточно: он находил контрпример, но не различал утверждение следствия и отрицание основания. Добавлены команда `FALLACY` и `a2l_fallacy`; после полного булева перебора они сопоставляют две канонические формы через `bl_equiv` и возвращают идентификатор, название, объяснение и контрпример. Операция и две программы-образца записаны в SQL.

Файлы: `Rita/learn/mind/97-a2-logic.cipher`, `Rita/kb/99-a2-logic.sql`.

Проверка: `php Rita/tools/mind-build.php Rita/learn/mind/97-a2-logic.cipher` — `| ok`; `php -l Rita/var/code/cipher/mind_a2_logic.php` — чисто; ручной SQLite-прогон дал `affirm=affirm_consequent witness=P=0 Q=1 deny=deny_antecedent witness=P=0 Q=1`; `git diff --check` — чисто.

Ограничения: распознаются две канонические ошибки и только при подаче формул через регистры; извлечение посылок из текста, MySQL, процессор и hook открыты. Хук `m_a2l_logic` предложить командой `php Rita/tools/mind-hook.php add m_a2l_logic ...`.

## i-a2-free-005 — 2026-11-21

Выбрано следующее улучшение: доказательный аудит законов мышления. Прежний `a2l_law_check` возвращал только отметку тавтологии; теперь команда `LAWS` перебирает формулу каждого закона через булевы наборы и возвращает формулу, смысл и первый контрпример для ошибочного закона. Это полезнее нового списка законов: данные из книг получают воспроизводимое свидетельство проверки.

Файлы: `Rita/learn/mind/97-a2-logic.cipher`, `Rita/kb/99-a2-logic.sql`.

Проверка: `php Rita/tools/mind-build.php Rita/learn/mind/97-a2-logic.cipher` — `| ok`; `php -l Rita/var/code/cipher/mind_a2_logic.php` — чисто; ручной SQLite-прогон `LAWS;RTN` дал `laws=11 first=identity=1 audit_ok=1`, а `P&Q;PROVE` — `bad_witness=P=0 Q=0`; `git diff --check` — чисто.

Ограничения: аудит вызывается программой SWEET16-подобной машины, но не подключён к текстовому входу процессора; MySQL и hook не проверялись. Хук `m_a2l_logic` предложить командой `php Rita/tools/mind-hook.php add m_a2l_logic ...`.
