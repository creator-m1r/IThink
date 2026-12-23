-- Attested forms, not executable transformations. Ambiguity is retained.
CREATE TABLE IF NOT EXISTS rita_dialog_colloquial_form (
 id VARCHAR(80) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 form VARCHAR(120) NOT NULL,
 norm TEXT NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_colloquial_form (id,kind,form,norm,features,examples,counterexamples,source) VALUES
('spoken.shchas','colloquial','щас','сейчас','reduced pronunciation','Щас проверю.','Сейчас проверю.','Земская, Русская разговорная речь, 1987, раздел Фонетика; нормализация по словарной статье сейчас'),
('spoken.schas','colloquial','счас','сейчас','reduced pronunciation','Счас приду.','Сейчас приду.','Земская, 1987, Фонетика; словарная статья сейчас'),
('vernacular.ihniy','vernacular','ихний','их','nonstandard possessive','Ихний чертёж.','Их чертёж.','Лопатин, Русский орфографический словарь, статья их; Ушаков, статья ихний, просторечное'),
('vernacular.evoniy','vernacular','евойный','его','nonstandard possessive','Евойный инструмент.','Его инструмент.','Ушаков, Толковый словарь, статья евойный'),
('slang.komp','slang','комп','компьютер','informal device name','Включи комп.','Комплекс расчётов.','Викисловарь, статья комп, разговорное; Лопатин, статья компьютер'),
('short.sps','abbreviation','спс','спасибо','informal chat reduction','Спс за помощь.','Спасибо за помощь.','Викисловарь, статья спс; Лопатин, статья спасибо'),
('short.pzh','abbreviation','пж','пожалуйста','informal chat reduction','Проверь пж.','Пожалуйста, проверь.','Викисловарь, статья пж; Лопатин, статья пожалуйста'),
('short.plz','abbreviation','плз','пожалуйста','informal chat borrowing','Помоги плз.','Пожалуйста, помоги.','Викисловарь, статья плз; Лопатин, статья пожалуйста'),
('short.imho','slang','имхо','по моему мнению','subjective qualification retained','Имхо, надо проверить.','Объективно доказано.','Викисловарь, статья имхо'),
('typo.privet','typo','превет','привет','curated misspelling; no fuzzy repair','Превет!','Привет!','Лопатин, Русский орфографический словарь, статья привет; пример опечатки дорожки t-02'),
('typo.please','typo','пожалуйсто','пожалуйста','curated misspelling','Проверь пожалуйсто.','Пожалуйста.','Лопатин, статья пожалуйста; пример опечатки дорожки t-02'),
('typo.esche','typo','есчё','ещё','curated misspelling','Нужно есчё.','Ещё раз.','Лопатин, статья ещё; пример опечатки дорожки t-02'),
('ambiguous.che.what','ambiguous','чё','что','case depends on syntax','Чё случилось?','Чё тебе надо?','Земская, 1987, Лексика; разговорное сокращение, требуется контекст'),
('ambiguous.che.ofwhat','ambiguous','чё','чего','case depends on syntax','Чё тебе надо?','Чё случилось?','Земская, 1987, Лексика; разговорное сокращение, требуется контекст'),
('ambiguous.norm.adv','ambiguous','норм','нормально','part of speech unresolved','Всё норм.','Норм нагрузок нет.','Викисловарь, статья норм; Лопатин, статьи норма и нормально'),
('ambiguous.norm.noun','ambiguous','норм','норм','may be literary genitive plural','Норм нагрузок нет.','Всё норм.','Лопатин, статья норма; омонимия со сленгом');

-- Shared entity schema from 99-dialog-intent.sql; standalone loading is supported.
CREATE TABLE IF NOT EXISTS rita_dialog_particle (
 id VARCHAR(40) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 form TEXT NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_particle (id,kind,form,features,examples,counterexamples,source) VALUES
('tone.zhe','tone','же','emphasis; preserve proposition and scope','Проверь же вал.','Он тоже проверил.','Русская грамматика, 1980, т. I, раздел Частицы'),
('tone.ved','tone','ведь','appeal to shared grounds; not a new fact','Ведь вал греется.','Ведущий инженер.','Русская грамматика, 1980, т. I, раздел Частицы'),
('tone.nu','polyfunctional','ну','prompt, hesitation or incentive; interpretation unknown','Ну, проверь вал.','Ну и жара!','Русская грамматика, 1980, т. I, разделы Частицы и Междометия'),
('tone.vot','polyfunctional','вот','deixis or emphasis; do not discard','Вот чертёж.','Вот именно.','Русская грамматика, 1980, т. I, раздел Частицы'),
('emotion.oy','interjection','ой','emotional reaction; polarity not inferred','Ой, ошибка.','Ой, как красиво!','Русская грамматика, 1980, т. I, раздел Междометия'),
('emotion.ah','interjection','ах','emotional reaction; polarity not inferred','Ах, получилось!','Ах, опять ошибка.','Русская грамматика, 1980, т. I, раздел Междометия'),
('emotion.eh','interjection','эх','emotional reaction; no engineering intent inferred','Эх, не вышло.','Эх, прокачусь!','Русская грамматика, 1980, т. I, раздел Междометия');

CREATE TABLE IF NOT EXISTS rita_dialog_ellipsis_anchor (
 id VARCHAR(80) PRIMARY KEY,
 kind VARCHAR(40) NOT NULL,
 form VARCHAR(120) NOT NULL,
 predicate VARCHAR(120) NOT NULL,
 slot VARCHAR(40) NOT NULL,
 features TEXT NOT NULL,
 examples TEXT NOT NULL,
 counterexamples TEXT NOT NULL,
 source TEXT NOT NULL
);
REPLACE INTO rita_dialog_ellipsis_anchor (id,kind,form,predicate,slot,features,examples,counterexamples,source) VALUES
('question.check','question','что проверить','проверить','object','previous whole question; proposed object reply','Что проверить? — Вал.','Кто проверит вал? — Я.','Русская грамматика, 1980, т. II, раздел Неполные предложения'),
('question.build','question','что построить','построить','object','previous whole question; proposed object reply','Что построить? — Раму.','Где построить раму? — Здесь.','Русская грамматика, 1980, т. II, раздел Неполные предложения'),
('question.explain','question','что объяснить','объяснить','object','previous whole question; proposed object reply','Что объяснить? — Расчёт.','Почему объяснить нельзя?','Русская грамматика, 1980, т. II, раздел Неполные предложения'),
('imperative.check','imperative','проверь','проверь','object','contrast replaces previous object; no inflection guessing','Проверь раму. — А вал?','Проверь раму. — А если перегрев?','Земская, Русская разговорная речь, 1987, раздел Синтаксис'),
('imperative.build','imperative','построй','построй','object','contrast replaces previous object','Построй раму. — А опору?','Построй раму. — Почему?','Земская, 1987, раздел Синтаксис'),
('imperative.explain','imperative','объясни','объясни','object','contrast replaces previous object','Объясни расчёт. — А чертёж?','Объясни расчёт. — Не хочу.','Земская, 1987, раздел Синтаксис'),
('continuation.a','continuation','а','','','contrastive conjunction','А вал?','Рама.','Русская грамматика, 1980, т. II, раздел Неполные предложения'),
('block.condition','blocker','если','','','conditional clause is not an object','А если больше?','А вал?','Русская грамматика, 1980, т. II, раздел Условные предложения'),
('block.why','blocker','почему','','','independent question','Почему?','Вал.','Русская грамматика, 1980, т. II, раздел Вопросительные предложения'),
('block.how','blocker','как','','','independent question','А как?','А вал?','Русская грамматика, 1980, т. II, раздел Вопросительные предложения'),
('block.no','blocker','нет','','','negative reply is not an object','Нет.','Вал.','Русская грамматика, 1980, т. II, раздел Нечленимые предложения'),
('block.yes','blocker','да','','','affirmative reply is not an object','Да.','Раму.','Русская грамматика, 1980, т. II, раздел Нечленимые предложения');
