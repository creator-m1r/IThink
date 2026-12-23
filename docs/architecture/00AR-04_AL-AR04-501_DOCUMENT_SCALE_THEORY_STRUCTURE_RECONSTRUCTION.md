# AL-AR04-501 — Реконструкция структуры научной теории на масштабе целого документа

**Версия:** 1.0. **Статус:** L1 research-to-engineering supplement.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение и границы

AL-501 отвечает на вопрос: **как восстановить внутреннюю архитектуру теории, изложенной в одной книге, монографии, статье или связанном документе, сохранив, какие положения автор определяет, принимает как исходные, обосновывает, выводит, ограничивает и использует для объяснения?**

AL-501 принимает уже извлечённые source-grounded элементы AL-445 и собирает из них проверяемую реконструкцию структуры одного источника. Это следующий уровень организации знаний, а не повторное извлечение текста.

**Узкая граница:** source-local, document-scale reconstruction. AL-501 не объединяет независимые публикации, не определяет истинность теории, не проводит метаанализ и не продвигает знания в постоянную память.

## 2. Ownership analysis и недублирование

Канонические владельцы:
- **AL-445** — извлечение из документов: структура, термины, claims, assumptions, evidence links, процедуры, альтернативы и source trace.
- **AL-436** — целостная интеграция смысла.
- **AL-437** — абстракция, иерархии понятий и обобщения.
- **AL-442** — логический вывод, derivation и proof obligations.
- **AL-444** — междоменное сопоставление и интеграция знаний.
- **AL-037** — синтез свидетельств между исследованиями и научная проверка claims.
- **AL-041** — интерпретация результатов и калибровка заключений.
- **AL-042 / AL-413** — lifecycle claims и governance продвижения знаний.
- **AL-055 / AL-245** — семантические представления и provenance.
- **AL-423** — единственная World Model.
- **AL-494 / AL-031** — причинно-механистическое мышление и причинная проверка.

AL-501 заполняет только промежуток между source-level extraction и downstream integration: собирает внутри одного источника карту взаимосвязей между тезисами, определениями, предпосылками, аргументами, моделями, объяснениями и ограничениями. Его read-only projections используют записи существующих владельцев. Он не создаёт новую каноническую БД теорий, argument graph store, parser, semantic engine или knowledge graph.

## 3. Что означает «структура теории»

Не навязывается одна универсальная философская модель теории. В зависимости от дисциплины и автора теория может включать концептуальный каркас и определения; аксиомы, постулаты и допущения; эмпирические обобщения; формальные уравнения; модели или семейства моделей; механистические описания; объяснения, предсказания и ретродикции; эмпирические основания; границы применимости, идеализации и исключения; конкурирующие формулировки и исторические версии.

Синтаксические, семантические и гибридные представления теорий могут быть полезны в разных контекстах. Реконструкция хранит исходную архитектуру конкретного автора и, если нужно, несколько альтернативных представлений.

## 4. Обязательные различения

| Различие | Правило |
|---|---|
| Текстовый порядок / логическая зависимость | Порядок разделов не доказывает аргументное ребро |
| Авторское положение / вывод системы | Inference никогда не выдаётся за цитату |
| Claim / ground / warrant / backing / qualifier / rebuttal | Функциональные роли сохраняются раздельно |
| Определение / аксиома / гипотеза / закон / результат | Тип утверждения не схлопывается |
| Концептуальный каркас / эмпирическая истинность | Определение оценивается по ясности и применимости |
| Формальная модель / репрезентативная модель / механизм | Не отождествлять представление и объект |
| Explanandum / explanans | Что объясняется и чем объясняется — разные узлы |
| Предсказание / объяснение | Успех предсказания не доказывает механизм |
| Авторская версия / историческая версия | Временные редакции не смешиваются |

## 5. Входной контракт

Требуется immutable source reference и source version; acquisition episode AL-445 и coverage report; document hierarchy, spans, tables, figures, equations; extracted semantic units, claims, definitions, assumptions, evidence references; attribution, uncertainty and unresolved items; task scope; rights/privacy constraints. Неполный вход даёт partial reconstruction и coverage debt, а не ложное заявление о полноте.

## 6. Выходной контракт

TheoryStructureReconstructionCandidate содержит ссылки на source/version; source-local thesis/claim/definition/assumption/model references; typed argumentative relations и spans; author-stated versus system-inferred status; formal systems and derivation obligations; explanandum/explanans; scope, idealizations, exceptions and historical versions; alternative reconstructions and unresolved links; provenance, uncertainty, coverage and owner handoffs.

Это логическая спецификация пакета, не новая таблица SQL и не новый persistent graph.

## 7. Сорок процедур AL501.01–AL501.40

### AL501.01 — Входной пакет AL-445

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Прими immutable, provenance-bearing acquisition package AL-445; проверь scope, coverage, extraction status, unresolved items и rights. Не повторяй парсинг.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.02 — Границы реконструкции

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Зафиксируй границы книги/статьи/монографии, версии, главы и приложения; отдели один источник от cross-source synthesis.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.03 — Композиция документа

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Используй документную иерархию как свидетельство композиции, но не принимай оглавление за логическую структуру без подтверждения.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.04 — Авторская атрибуция

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Раздели автора, соавторов, цитируемых лиц, редактора, переводчика и институцию; цитата не равна позиции автора.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.05 — Исследовательская проблема

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Определи феномены, вопросы и задачи, вокруг которых организован текст; сохраняй несколько проблемных постановок.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.06 — Центральный тезис

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Свяжи основной тезис с подчинёнными утверждениями; не выбирай тезис только по частоте или позиции в документе.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.07 — Иерархия утверждений

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Построй source-local иерархию тезисов, подутверждений и аргументов с точными spans и альтернативными связями.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.08 — Типизация положений

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Различай определения, аксиомы, постулаты, гипотезы, обобщения, законы, результаты и нормативные положения.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.09 — Концептуальный каркас

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Собери определения и роль понятий в описании феноменов; не канонизируй и не заменяй ontology AL-055.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.10 — Локальные определения

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Сопоставь употребления ключевых терминов с source-local определением, контекстом, исключениями и изменениями смысла.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.11 — Предпосылки и идеализации

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Выдели явные/неявные предпосылки, идеализации и ceteris-paribus clauses; inferred warrants не приписывай автору.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.12 — Цепочки аргументации

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Свяжи аргументные фрагменты между главами; каждое ребро имеет тип и provenance.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.13 — Роли аргументных компонентов

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Размечай claim, grounds/data, warrant, backing, qualifier и rebuttal как функциональные роли, а не универсальную онтологию.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.14 — Неявные посылки

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Восстанавливай опущенную посылку только как кандидат с альтернативами, минимальным дополнением и критическими вопросами.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.15 — Типы инференциальных переходов

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Классифицируй переход как deductive, inductive, abductive, analogical, statistical, causal, explanatory или normative; допускай смешанные типы.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.16 — Формализмы и законы

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Выдели уравнения, формальные определения, ограничения и законы; proof obligations передай AL-442.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.17 — Связь моделей с феноменами

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Определи, какие модели являются центральными/вспомогательными, что они представляют, на каком уровне и для какой задачи.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.18 — Типизация моделей

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Различай формальную модель, модель-представление и реальный объект/механизм; сохраняй авторскую трактовку.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.19 — Механистические объяснения

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Определи, заявляет ли текст механизм компонентов/активностей/организации или только корреляцию/регулярность; причинную проверку оставь AL-494.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.20 — Explanandum и explanans

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Свяжи explanandum с explanans: законами, начальными условиями, причинами, статистическими отношениями или иными ресурсами.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.21 — Эмпирические основания

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Сопоставь выводы с наблюдениями, измерениями, экспериментальными установками и источниками; не синтезируй evidence вместо AL-037/041.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.22 — Данные и интерпретации

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Отдели непосредственно полученные данные от авторской интерпретации и теоретической экстраполяции.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.23 — Условия применимости

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Реконструируй domain, population, scale, conditions, temporal scope, idealization и boundary conditions.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.24 — Исключения и оговорки

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Сохрани отрицательные результаты, исключения, rebuttals и случаи неприменимости; не удаляй их ради гладкости.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.25 — Межраздельные зависимости

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Свяжи утверждения между главами внутри одной source identity; совместное упоминание не доказывает зависимости.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.26 — Циклические обоснования

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Обнаружь круговое обоснование, взаимную поддержку без независимого основания и скрытые циклы; не считай цикл автоматически ошибкой.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.27 — Альтернативные формулировки

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Сопоставь переформулировки: синонимия, уточнение, ограничение, изменение значения или противоречие.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.28 — Исторические версии

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Сохраняй временную последовательность версий; не смешивай ранние и поздние положения автора.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.29 — Конкурирующие объяснения

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Восстанови альтернативные объяснения, реально обсуждаемые автором; не выдумывай позиции оппонентов.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.30 — Внутренние противоречия

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Зафиксируй противоречия при согласованных scope и времени; проверь, не объясняются ли они изменением версии.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.31 — Полнота теоретических переходов

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Проверь прослеживаемость переходов от понятий к обобщениям, моделям и объяснениям/предсказаниям.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.32 — Неразрешённые узлы

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Перечисли недостающие определения, доказательства, переходы, измерения и ограничения; не заполняй домыслом.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.33 — Альтернативные реконструкции

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Если текст допускает несколько архитектур, сохрани каждую с основаниями и тестами различения.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.34 — Контрпрочтения

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Проверь реконструкцию альтернативным чтением, изменением предпосылки и контрпримером; формальную проверку передай AL-442.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.35 — Трассируемость связей

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Для каждого узла и ребра укажи source span, extraction candidate, confidence, reconstruction status и owner.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.36 — Вопросы к теории

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Сформулируй вопросы автору/эксперту для проверки неоднозначных или недоопределённых связей.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.37 — Handoff формальных обязательств

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Формальные entailments передай AL-442; причинные claims AL-494/031; evidence AL-037/041; promotion AL-042/413.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.38 — Объяснение архитектуры

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Объясни архитектуру без потери тезисов, определений, оснований, моделей, ограничений, альтернатив и неизвестного.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.39 — Read-only проекция

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Создай временную read-only проекцию, не новую каноническую теорию/граф/БД; узлы ссылаются на записи владельцев.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

### AL501.40 — Передача владельцам

**Вход:** immutable source/version; AL-445 acquisition package; source-local semantic units, claims, definitions, assumptions, evidence refs; task scope; provenance and unresolved items.

**Процедура:** Передай ошибки извлечения AL-445, интеграцию AL-436, абстракцию AL-437, cross-domain AL-444 и governance AL-042/413.

**Выход:** versioned reconstruction candidate with typed nodes/edges, author-vs-inference status, alternatives, gaps, scope, provenance and owner handoffs. No canonical state mutation.

## 8. Типы связей реконструкции

- `defines`: источник вводит определение.
- `assumes`: положение принято как предпосылка.
- `supports` / `attacks`: поддержка или возражение.
- `warrants`: правило связывает grounds и claim.
- `backs`: обоснование warrant.
- `qualifies`: ограничивает силу или область claim.
- `rebuts`: указывает контрслучай или ограничение.
- `derives`: выводится при конкретных предпосылках и правилах.
- `models`: модель представляет феномен для указанной задачи.
- `explains`: explanatory resource направлен на explanandum.
- `depends_on`: структурная зависимость.
- `supersedes`: более поздняя версия заменяет раннюю в определённом scope.
- `contradicts`: несовместимые положения при согласованных scope и времени.
- `contextualizes`: задаёт фон или интерпретацию.

Наличие слов «поэтому», «следовательно» или «потому что» недостаточно для назначения ребра.

## 9. Несколько проекций одной реконструкции

Допускаются авторская структурная карта; логико-аргументная карта; концептуальная карта; модельная карта; explanatory map; scope map. Это разные проекции одного реконструкционного кандидата, а не шесть независимых баз данных.

Аргументная схема Toulmin (claim, grounds/data, warrant, backing, qualifier, rebuttal) полезна как один из шаблонов, но не универсальная онтология всех дисциплин. Пропущенные компоненты не заполняются без явной маркировки.

## 10. Проверка качества

Проверяются отдельно coverage; attribution; precision/recall типизированных рёбер; role fidelity; scope fidelity; temporal/version fidelity; preservation of alternatives; provenance completeness; reconstruction stability; critical review. Полнота карты не доказывает истинность её содержимого. Точность реконструкции авторского аргумента не доказывает, что аргумент корректен.

## 11. Handoff

AL-445 получает ошибки извлечения; AL-436 — предложения по интеграции; AL-437 — candidate hierarchy/abstraction; AL-442 — entailments и proof obligations; AL-444 — cross-domain mapping только по отдельному запросу; AL-037/041 — evidence questions; AL-042/413 — promotion requests после проверок; AL-494/031 — causal/mechanistic claims. AL-501 не меняет claim status, не модифицирует World Model и не выполняет внешних действий.

## 12. Научные основания и ограничения

Литература не поддерживает одну обязательную структуру всех теорий. В философии науки обсуждаются синтаксические, семантические и гибридные взгляды; в практических реконструкциях часто полезны концептуальный каркас, обобщения, модели и scope. Аргументные схемы различают claims, grounds, warrants, backing, qualifiers и rebuttals, но связи могут быть неявными и распределёнными по тексту. Модели и механизмы также нельзя смешивать: how-possibly модель не доказывает how-actually механизм.

Research 89 содержит 16 курируемых источников и три синтеза. Они поддерживают проектирование проверок, но не доказывают, что алгоритм реализован или работает.

## 13. Критерии документальной полноты

- 40 процедур AL501.01–AL501.40.
- 120 уникальных инвариантов.
- 10 read-only evidence views.
- EXP-415: 96 уникальных сценариев, 8 групп × 12; все NOT_STARTED.
- Research 89: 16 библиографических записей, 16 URL, 3 synthesis records.
- README и source catalog обновлены.
- Проекции read-only; канонические владельцы не изменены.
- Runtime, SQL, CI, GitHub Actions и эмпирическая валидация не заявляются.
