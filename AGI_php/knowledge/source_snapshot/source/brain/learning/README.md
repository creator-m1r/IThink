# Обучение — пластичность и память опыта

Рита учится в разговоре, по книгам, сама и у учителя; учит других. Выученное идёт в `Rita/memory/<машина>`.

| Файл | Что делает |
| --- | --- |
| [`RitaAlgoLearn.php`](RitaAlgoLearn.php) | Рита сама строит алгоритм из блоков (Rita/docs/47-GAMES.md, D-266t). |
| [`RitaCurious.php`](RitaCurious.php) | Любопытство Риты (D-176): по тексту учителя найти, где понимание беднее всего, и составить вопросы. |
| [`RitaJudgeLearn.php`](RitaJudgeLearn.php) | Среда суждений: проба (что видно) и правда судьи. Шахматы: ход и «можно / нельзя» от движка. |
| [`RitaLearn.php`](RitaLearn.php) | Обучение в общении (Rita/docs/24-WORLD-DOMAINS.md, раздел 11): каждое сообщение проходит через картину мира, и всё, |
| [`RitaMind.php`](RitaMind.php) | Разум Риты на сервере (D-32, docs/ai-cad/autonomous/16-RITA.md, «Самообучение»): знания, которых нет в базе, |
| [`RitaQuiz.php`](RitaQuiz.php) | Тест с вариантами ответа (D-177m): учитель спрашивает о том, чего в картине мира Риты нет; Рита не знает ответа и |
| [`RitaBookDesign.php`](RitaBookDesign.php) | Опыт проектирования из книг (Rita/docs/66-BOOKS-SELF-LEARNING.md, D-309r): правила конструктора и порядок работ с цитатой; закрепление по числу книг. |
| [`RitaBookIngest.php`](RitaBookIngest.php) | Чтение книги в изолированном портовом хранилище; извлечённое остаётся временным. |
| [`RitaBookQuestions.php`](RitaBookQuestions.php) | Вопросы по непонятому в книге с источником и очередью ответов. |
| [`RitaConversationQuestions.php`](RitaConversationQuestions.php) | Уточняющие вопросы о пробелах понимания в текущем разговоре. |
| [`RitaEngBookReader.php`](RitaEngBookReader.php) | Приёмы конструктора из инженерных книг (Rita/ai-engineer/19, f5-4-1): абзацы Орлова «Неправильно → Правильно» → кандидаты rita_repair_topology и rita_causal с цитатой, закрепление по числу книг. |
| [`RitaRead.php`](RitaRead.php) | Чтение книг (Rita/docs/25-READING.md): Рита сама строит картину мира из книг, под присмотром руководителя. |
| [`RitaSelfLearn.php`](RitaSelfLearn.php) | Самообучение (Rita/docs/43-SELF-LEARNING.md, D-258r): Рита сама выводит правила из текстов и применяет их. |
| [`RitaSort.php`](RitaSort.php) | Пресортировка опыта (Rita/docs/24-WORLD-DOMAINS.md, раздел 12): всё, что Рита узнала в общении и сложила во |
| [`RitaStage.php`](RitaStage.php) | Песочница учителя (Rita/docs/45-TEACHER-STAGE.md, D-262r): отдельная область памяти, куда учитель (Алиса, другая |
| [`RitaTeach.php`](RitaTeach.php) | Компетенция «Обучение» (Rita/docs/49-TEACHING.md, D-269r): Рита учит человека из своей памяти. |
| [`RitaTeacherCheck.php`](RitaTeacherCheck.php) | Самопроверка учителя (Rita/docs/45-TEACHER-STAGE.md, раздел 7; D-264m): правила, по которым Рита сама решает, можно ли |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
