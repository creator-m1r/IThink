# AL083-SW-REQ-INTERPRETATION-001 — Извлечение нормативных требований, семантическая декомпозиция и сохранение смысла

**Parent profile:** AL083-SW-TRACE-001  
**Canonical owner:** AL-AR04-083  
**Data contract:** AL083-SW-DATA-001  
**Validator:** AL083-SW-VALIDATOR-001  
**Policy model:** AL083-SW-POLICY-001  
**Version:** 1.0.0-draft  
**Date:** 2026-12-23  
**Status:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Maturity:** documentary algorithm specification; no normative requirement extraction runtime  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

Документ определяет воспроизводимую процедуру преобразования нормативного первоисточника в структурированное множество требований без потери исходного содержания, логики, ограничений, условий, исключений, ссылок, контекста и неопределённости.

Задача не сводится к извлечению предложений, ключевых слов или заголовков. Система должна доказуемо ответить на вопросы:

1. Какие точные фрагменты первоисточника были рассмотрены?
2. Какие фрагменты содержат нормативные обязательства, запреты, разрешения, условия, исключения, определения или справочный материал?
3. Какие логические связи, кванторы, отрицания, числовые границы, единицы, временные и предметные ограничения присутствуют в исходном тексте?
4. Как составное положение было разложено на независимо проверяемые атомарные обязательства?
5. Какие зависимости между атомарными обязательствами нельзя разрывать?
6. Какая часть исходного содержания не была интерпретирована, распознана, сопоставлена или проверена?
7. Каким доказательством подтверждается сохранение смысла при нормализации и декомпозиции?
8. Какие неоднозначности требуют владельца нормативного домена или компетентного человека?
9. Почему извлечённый набор требований можно считать полным только в пределах точно объявленной области и версии источника?

Центральная цепочка:

Immutable source snapshot → exact source segments → structural/context graph → normative proposition candidates → semantic parse → atomic requirement units → dependency graph → semantic-preservation assessment → canonical owner review → NormativeRequirementBinding → NormativeTraceAssessment.

Ни одно звено не заменяется кратким пересказом. Исходный текст остаётся неизменным и доступным на всём протяжении цепочки.

## 2. Каноническая ответственность и запрет дублирования

Это подчинённое расширение AL083-SW-TRACE-001 внутри существующего AL-AR04-083. Оно не создаёт новый AL-AR04 этап, самостоятельного владельца, отдельную Cognitive Identity, второй реестр требований, вторую память, самостоятельный policy engine, самостоятельный evidence store или исполнительный контроллер.

### 2.1. Существующие владельцы

| Существующий владелец / компонент | Его каноническая ответственность | Граница нового профиля |
|---|---|---|
| Constitution и AL-073 | Единая Cognitive Identity, общая когнитивная архитектура, общий Working State, Long-Term Memory, World Model и единый ответственный цикл | Экстрактор является внутренней функцией единого цикла, а не отдельным разумом |
| AGENTS.md | Обязательное сохранение источников, идентификаторов, условий, операций, ошибок, восстановления и полноты; запрет упрощения | Никакое извлечение не может отменить или ослабить эти требования |
| CL | Отдельное предварительное разрешение владельца на GitHub Actions; предпочтение локальной/ручной проверки | Создание плана не запускает CI и не даёт разрешения на Actions |
| AL-083 | Управляемое изменение способностей, ChangeRecord, контроль полномочий, проверки, review, rollback и lifecycle | Профиль предоставляет extraction/interpretation evidence в AL-083 ChangeRecord |
| AL-034 | Непрерывное обучение, обновления моделей, provenance данных, leakage/poisoning, оценка и перенос | Не заменяет training governance и не запускает обучение модели |
| AL-050 | Доказательная консолидация знаний, происхождение памяти и управляемая эволюция политик | Не заменяет admission, consolidation или публикацию знания в долговременную память |
| AL-067 | Семантические конфликты, сравнение ветвей, допустимость слияния, причинный порядок и арбитраж | Экстрактор выявляет и маршрутизирует конфликт, но не разрешает его собственным голосованием или similarity score |
| AL-072 | Decision trace, причинная реконструкция, provenance, ответственность и аудит | Extraction assessment передаёт точную трассу происхождения; не создаёт параллельный accountability ledger |
| AL-074 | Единая долговременная память, типизированные записи, provenance graph, retrieval, consolidation transactions и отзыв | Candidate artifacts могут быть переданы AL-074 только через его канонический lifecycle |
| AL-624 | Read-only closure assessment требований безопасности от hazard/safety goal до runtime observation, monitor, supervisory action, fallback, physical/external effect и evidence | AL-624 остаётся владельцем safety closure и ACO. Этот профиль не заменяет hazard-derived ACO, safety-case records или runtime closure |
| DocumentSectionExtractor | Точное извлечение Markdown heading sections с byte offsets, source hash, extractor version и без semantic interpretation | Сохраняется как структурный extractor; он не считается requirement parser или semantic validator |
| SourceSnapshotScanner / SourceSnapshotCatalog | Инвентаризация файлов, SHA-256/Git blob identity, manifest verification, safe path resolution | Используется как источник integrity evidence; не выполняет смысловую декомпозицию |
| Requirement decomposition summary (engineering documentation skill) | Методический ориентир для атомаризации: объект, свойство, условие, значение, единица, метод проверки, доказательство, исключения и review | Применяется как guidance, но не становится активной нормативной властью и не заменяет source/owner evidence |

### 2.2. Что уже существует и чего не хватает

В репозитории уже присутствуют:
- точный Markdown section extractor с UTF-8 byte offsets и source content hash;
- source snapshot inventory и manifest verification;
- passive SQL candidate scanner/importer, который не исполняет импортируемый SQL и не повышает кандидатов до verified knowledge;
- методика декомпозиции нормативных требований;
- AL-624 decomposition compound safety requirements into Atomic Closure Obligations;
- AL-050/AL-074 lifecycle для evidence-grounded knowledge.

Эти компоненты нельзя объявлять отсутствующими и нельзя дублировать. Пробел уже: нет общего, формализованного для нормативных источников программных изменений контракта, который связывает извлечённые точные сегменты, структуру документа, нормативную силу, логические операторы, атомарные требования, межатомные зависимости, проверку семантической сохранности и полноту неразобранных фрагментов с AL083-SW-TRACE.

### 2.3. Ограничение области

Первый профиль ограничен нормативными источниками, используемыми в software artifact change control и AL083-SW-TRACE. Метод может быть повторно использован другими доменами только через их канонические owner contracts. Для safety requirements AL-624 продолжает владеть ACO; для обучения и memory consolidation остаются AL-034/050/074. Переиспользование алгоритма не переносит ownership и не заменяет owner-native records.

## 3. Термины и обязательные различия

- **Source snapshot** — неизменяемая версия исходного документа/набора документов с repository identity, commit/tree, path, blob/content digests и source status.
- **Source segment** — точный извлечённый диапазон байтов/символов/страниц/ячеек/областей изображения с locator и digest.
- **Structural node** — структурный элемент документа: заголовок, пункт, абзац, список, таблица, строка/ячейка, примечание, приложение, определение, формула, рисунок или ссылка.
- **Normative proposition candidate** — исходный фрагмент, потенциально содержащий обязательство, запрет, разрешение, условие, исключение или нормативное определение; до проверки он остаётся кандидатом.
- **Requirement candidate** — структурированная, но ещё не подтверждённая интерпретация нормативного положения.
- **Atomic requirement unit (ARU)** — минимальное независимо проверяемое обязательство, которое сохраняет все необходимые логические условия и контекст исходного требования.
- **Parent requirement** — исходное составное требование, которое может иметь несколько дочерних ARU.
- **Logical dependency** — связь, без которой отдельное прочтение ARU изменило бы смысл исходного положения.
- **Semantic preservation** — подтверждаемое соответствие исходного смысла и производной интерпретации по всем существенным измерениям.
- **Extraction completeness** — покрытие всех элементов объявленной области источника, включая элементы, не распознанные как требования.
- **Interpretation completeness** — покрытие всех смысловых составляющих уже обнаруженного нормативного положения.
- **Review completeness** — доля требований и смысловых решений, прошедших требуемый независимый/owner review; не эквивалентна extraction completeness.
- **Machine expressibility** — способность записать смысл в структурированном контракте; не доказывает его истинность, применимость или нормативную силу.
- **Normative force** — деонтическая сила исходного положения: обязанность, запрет, разрешение, рекомендация, условие, определение или отсутствие нормативной силы.
- **Unresolved ambiguity** — неоднозначность, для которой остаются две или более интерпретации, меняющие обязательство, область или результат проверки.

Структурное извлечение ≠ смысловое понимание.  
Смысловое понимание ≠ подтверждение нормативной силы.  
Атомаризация ≠ удаление зависимостей.  
Нормализация ≠ переписывание первоисточника.  
Полнота распознанных требований ≠ полнота источника.  
Машинная проверяемость ≠ доказательство соответствия.  
Согласие нескольких моделей ≠ независимое подтверждение.  
Отсутствие найденного пропуска ≠ доказательство отсутствия пропуска.

## 4. Модель исходного материала и точных сегментов

### 4.1. Неизменяемость

Исходный источник никогда не заменяется нормализованным текстом. Все производные записи содержат ссылку на exact source binding и digest. Нормализация хранится отдельно и всегда может быть сопоставлена с исходным фрагментом.

Каждый SourceTextSegment обязан сохранять:
- sourceBindingId и sourceClauseId;
- точный исходный текст или неизменяемую ссылку на него;
- digest исходного фрагмента;
- locator, однозначно восстанавливающий положение в исходнике;
- byte offsets для текстовых файлов, с явно указанной системой координат;
- line/column диапазоны как вспомогательные locators, не заменяющие byte offsets;
- page/region/table/row/cell/figure locators для нетекстовых форматов;
- heading path, структурного родителя и соседний контекст;
- исходный язык, charset, newline convention и decode warnings;
- extraction method/version и состояние полноты;
- связь с исходными таблицами, рисунками, примечаниями, сносками, приложениями и внешними нормативными ссылками.

### 4.2. Типы структурных узлов

Структурный парсер различает:
- DOCUMENT;
- SECTION / SUBSECTION / CLAUSE / SUBCLAUSE;
- PARAGRAPH;
- LIST / LIST_ITEM / NESTED_LIST_ITEM;
- TABLE / TABLE_ROW / TABLE_CELL;
- NOTE / WARNING / CAUTION / EXAMPLE;
- DEFINITION / ABBREVIATION;
- FORMULA / EQUATION;
- FIGURE / DIAGRAM / CAPTION;
- FOOTNOTE / ENDNOTE;
- ANNEX / APPENDIX;
- CROSS_REFERENCE;
- CODE_BLOCK / CONFIGURATION_BLOCK;
- UNCLASSIFIED_BLOCK.

UNCLASSIFIED_BLOCK не удаляется. Неизвестный тип остаётся видимым и учитывается в coverage denominator.

### 4.3. Текстовые и нетекстовые источники

Для Markdown, plain text, source code, JSON, YAML, XML, SQL, HTML, DOCX, PDF и других форматов используется соответствующий decoder/parser, закреплённый по версии. Parser обязан сообщать unsupported constructs, malformed regions и lossy conversions.

Для PDF со встроенным текстом и изображениями фиксируются отдельно:
- текстовый слой;
- страницы и координаты;
- изображения/диаграммы;
- таблицы и формулы;
- порядок чтения;
- несогласованность между текстовым слоем и визуальным содержимым.

OCR результат является производным кандидатом, не первоисточником. Сохраняются image/page region, OCR engine/version, confidence per span, language, uncertainty, alternatives и human correction lineage. При сомнительном распознавании требование не может получить COMPLETE/PASS только по OCR.

Таблица не сводится к строке текста, если её смысл зависит от заголовков столбцов, объединённых ячеек, сносок, единиц, условий или нескольких строк. Каждая ячейка сохраняет координаты и связи с заголовками и примечаниями.

## 5. Семантическая модель нормативного положения

Каждый RequirementCandidate, если применимо, моделирует следующие поля отдельно; отсутствие значения фиксируется как UNKNOWN/NOT_PRESENT/NOT_APPLICABLE_WITH_REASON, а не заполняется догадкой.

1. **Deontic modality:** MUST, SHALL, REQUIRED, MUST_NOT, SHALL_NOT, PROHIBITED, SHOULD, SHOULD_NOT, MAY, PERMITTED, CONDITIONAL, DEFINITIONAL, DESCRIPTIVE, ADVISORY, UNKNOWN.
2. **Normative subject:** кто обязан/кому запрещено/кому разрешено действовать.
3. **Action / predicate:** какое действие, состояние или отношение требуется.
4. **Target object:** над каким объектом, системой, артефактом или субъектом действует требование.
5. **Required property / result:** ожидаемое состояние, значение, доказательство или результат.
6. **Applicability condition:** когда, где, к кому и при каких условиях действует положение.
7. **Scope:** система, компонент, среда, версия, стадия жизненного цикла, объект, категория и область исключений.
8. **Logical operators:** AND, OR, XOR, IMPLIES, IFF, UNLESS, EXCEPT, ONLY_IF, IF_AND_ONLY_IF, SEQUENCE, ORDERED_BEFORE, AT_LEAST, EXACTLY, AT_MOST, FOR_ALL, EXISTS, UNKNOWN.
9. **Quantifiers / cardinality:** all, each, any, at least one, exactly N, at most N, none, one or more, zero or more, bounded set.
10. **Negation:** область действия отрицания; запрещено инвертировать условие при нормализации.
11. **Thresholds / numeric values:** raw literal, parsed value, comparator, unit, range, tolerance, inclusivity/exclusivity, significant figures, decimal separator and source locale.
12. **Temporal semantics:** before/after/during/within/until/periodically/continuously/at least once, deadlines, intervals, time zone and event anchor.
13. **Exceptions / exclusions:** exact exception text, scope, trigger, authority, condition and relationship to parent obligation.
14. **Definitions / terminology:** defined terms, aliases, local definitions, normative glossary and referenced definitions.
15. **Cross-references:** exact references to clauses, tables, figures, annexes, standards, external artifacts and incorporated-by-reference content.
16. **Evidence obligation:** what evidence is required, by whom, by what method, at what point and with what validity.
17. **Verification method:** inspection, analysis, test, demonstration, measurement, calculation, owner review, independent review or UNKNOWN.
18. **Failure consequence:** rejection, block, escalation, review, correction, containment, invalidation or other source-defined effect.
19. **Uncertainty / ambiguity:** unresolved terms, multiple parses, incomplete context and unsupported assumptions.
20. **Semantic dependency:** other requirements, definitions, conditions, notes or branches required to interpret this one.

### 5.1. Deontic strength cannot be invented

A lexical cue alone does not determine normative force. The parser considers source language, document type, authority status, definitions, context and explicit drafting conventions. If the document does not establish whether SHOULD is binding, the extraction records the ambiguity and requests owner interpretation. It must not silently convert SHOULD to MUST or vice versa.

### 5.2. Logical operators and quantifiers

Every connective, quantifier and negation is represented explicitly. For example:
- "A and B" cannot become "A or B";
- "A or B" cannot become "A and B";
- "at least one" cannot become "exactly one";
- "each" cannot become "some";
- "only if" cannot become "if";
- "unless X" cannot be dropped as an editorial phrase;
- "not less than" cannot become "greater than";
- inclusive and exclusive bounds remain distinct;
- exceptions remain attached to the exact obligation they qualify.

If scope of a connective or negation is ambiguous, preserve multiple parse alternatives and set REVIEW_REQUIRED/UNKNOWN. Do not select the most convenient interpretation.

### 5.3. Tables and conditional matrices

A table cell can inherit meaning from:
- table title and caption;
- row heading;
- column heading;
- merged cells;
- footnotes;
- units and symbols;
- preceding/following normative clauses;
- applicability notes.

The parser must build a typed table-context graph. A cell extracted without its governing row/column headers is incomplete and cannot be treated as an independent requirement.


### 5.4. Дискурсивные роли, кореференция и источник утверждения

Нормативное положение может включать местоимения, пропущенные субъекты, приложения, однородные члены, прямую/косвенную речь, условные конструкции, причинные и временные связи, мнения, гипотезы и цитируемые примеры. Для таких фрагментов дополнительно сохраняются:
- entity identity и все упоминания, которые указывают на одну сущность;
- semantic role каждого участника (agent, patient, recipient, instrument, beneficiary, holder, speaker, target и другие применимые роли);
- coreference relation, antecedent span, число/род/падежные признаки, способ разрешения и неоднозначность;
- ellipsis и восстановленный компонент с явной пометкой INFERRED, а не SOURCE_EXPLICIT;
- источник высказывания: автор документа, цитируемый субъект, пример, комментарий, гипотеза, мнение или внешняя ссылка;
- epistemic/deontic modality: факт, belief, claim, wish, hypothetical, conditional, reported speech, obligation, permission, prohibition;
- causal, purpose, contrast, concession, sequence, temporal order and duration relations;
- distinction between source-stated proposition, owner-approved interpretation and model-derived inference.

Нельзя превратить мнение цитируемого лица, пример, гипотезу или вывод парсера в нормативное обязательство автора документа. Прямая речь сохраняет говорящего; местоимение первого лица в цитате относится к говорящему, а не автоматически к владельцу документа. Неявно восстановленные роли сохраняют происхождение и неопределённость.

### 5.5. Проверка смысловой полноты как набор независимых диагностик

Для производного смыслового представления полезны три проверки: (1) восстановимость исходного смысла из представления, (2) инвариантность канонического представления при семантически эквивалентном перефразировании при сохранении различий при изменении ролей, отрицания или логики, (3) ответы на заранее определённые вопросы о сущностях, ролях, действии, объекте, адресате, инструменте, месте, времени, причине, цели и статусе да/нет/неизвестно.

Эти проверки заимствуют исследовательский подход смыслового слоя D-643m, но не являются достаточным условием нормативной приёмки. Нормативное требование дополнительно требует деонтической силы, authority/status, applicability, exact source lineage, exceptions, logical scope, owner review and semantic preservation. Если исходный смысл нельзя восстановить, результат не может быть COMPLETE. Если две эквивалентные формулировки дают разные канонические семантические структуры, обнаружена нестабильность представления. Если перестановка ролей, отрицания или квантора не меняет структуру, обнаружена потеря различающего смысла.

## 6. Atomic decomposition

### 6.1. Definition

An Atomic Requirement Unit (ARU) is the smallest independently assessable obligation that can be evaluated without losing any mandatory logical condition, scope, exception, quantifier, reference or dependency.

An ARU is derived from a parent source requirement. It is not a new independent source of normative authority and does not replace the original requirement ID or wording.

### 6.2. Split criteria

Split a compound source proposition only when each resulting child:
- has a distinct assessable predicate or evidence obligation;
- has an exact source span or explicit parent-span relation;
- retains the parent modality and applicable scope;
- preserves all relevant conditions, exceptions, quantifiers and logical operators;
- records dependencies on sibling/parent requirements;
- can be independently assessed without implying that other required children are optional.

A single sentence can produce multiple ARUs; a single ARU can require multiple source spans. Sentence boundaries do not determine atomicity.

### 6.3. Do not split

Do not split where doing so would:
- separate a condition from the obligation it controls;
- separate a prohibition from its exception;
- separate a threshold from its unit or comparison operator;
- separate a requirement from a definition needed to interpret it;
- turn a conjunctive requirement into alternative options;
- remove a quantifier or temporal ordering;
- conceal a mandatory path, branch or multiplicity;
- make a child appear independently sufficient when the parent requires a combination.

In such cases retain a compound ARU with a structured logical expression and dependent child checks.

### 6.4. Parent-child graph

Every decomposition graph includes:
- parent requirement ID and version;
- child ARU IDs and versions;
- exact source anchors for parent and children;
- source-to-child coverage edges;
- logical relation among children;
- inherited modality/scope and any child-specific refinement;
- dependencies and shared preconditions;
- split rationale and algorithm version;
- unresolved questions;
- reviewer/owner decision references.

Children cannot be promoted if parent lineage is missing. Removing a child creates a new decomposition version and invalidates dependent assessments; it does not erase the historical child.

### 6.5. Stable identity and versioning

An ARU ID is stable only while its semantic identity remains stable. Textual edits that do not alter semantics may increment version while preserving ID. Changes to modality, predicate, target, scope, condition, exception, quantifier, threshold, logical relation or normative authority require new semantic version or identity according to the owner-approved identity policy. The prior version remains immutable and linked by supersedes/superseded-by relations.

## 7. Semantic preservation assessment

Semantic preservation is not a similarity score. It is a structured comparison of the source proposition and its derivative representation.

For each source requirement, compare at least:
1. original text coverage;
2. normative modality and force;
3. subject and target object;
4. predicate/action and required result;
5. conditions and applicability;
6. scope and exclusions;
7. logical operators and their scope;
8. quantifiers/cardinality;
9. negation and prohibitions;
10. numeric literals, comparators, units, tolerances and ranges;
11. temporal constraints and ordering;
12. exceptions and waivers;
13. definitions and terminology;
14. cross-references and incorporated sources;
15. evidence and verification obligations;
16. failure/recovery consequences;
17. uncertainty and ambiguity;
18. all child ARU coverage and dependency relations;
19. entity/coreference resolution, semantic roles, speech attribution and inferred-versus-explicit provenance;
20. causal, purpose, contrast, concession and temporal relations where they alter interpretation.

Each dimension receives a typed state: PRESERVED, PARTIALLY_PRESERVED, OMITTED, DISTORTED, INVENTED, UNRESOLVED, NOT_PRESENT, NOT_APPLICABLE_WITH_REASON. Each result references exact source spans and target fields.

A weighted score may be displayed as a diagnostic only. It cannot convert OMITTED, DISTORTED, INVENTED or UNRESOLVED mandatory semantics into PASS. No average can compensate for one lost prohibition, condition, exception, logical branch, quantifier or numeric boundary.

### 7.1. Source-to-target coverage

Every meaningful source span must map to one or more of:
- structural context;
- normative proposition;
- definition;
- condition;
- exception;
- evidence obligation;
- cross-reference;
- non-normative content with classification rationale;
- unresolved content.

Every target field must map back to source span(s) or be explicitly marked as derived metadata. A target field without source support cannot be represented as a source fact.

### 7.2. Semantic drift detection

Compare current and previous extraction versions. Detect:
- removed source spans;
- changed span digests;
- moved clauses;
- changed heading/table hierarchy;
- changed modality or operator parse;
- added/removed children;
- changed scope/conditions/exceptions;
- changed definitions or cross-reference targets;
- changed parser/model/rule versions;
- changes in owner decisions.

A semantic change creates a new version and invalidates dependent NormativeRequirementBinding, PolicyRule mapping and PolicyDecisionReceipt as specified by AL-083/TRACE. Historical assessments retain the exact prior source snapshot and extraction semantics.

## 8. Completeness and omission detection

Completeness has separate denominators; they must never be merged into one percentage.

- **Source inventory coverage:** all files/clauses/tables/annexes within declared source scope are inventoried.
- **Structural extraction coverage:** all supported and unsupported blocks are represented, including unclassified blocks.
- **Normative detection coverage:** every source block is classified as normative candidate, definition, context, advisory, example, or unresolved.
- **Context closure coverage:** every requirement candidate includes all referenced definitions, notes, tables, exceptions and dependencies needed for interpretation.
- **Semantic field coverage:** every applicable semantic dimension is preserved or explicitly unresolved/not present.
- **Atomic decomposition coverage:** every mandatory logical obligation is represented by parent/child ARUs or explicit compound structure.
- **Owner review coverage:** all decisions requiring owner interpretation have a review result or remain pending.
- **Trace mapping coverage:** every applicable mandatory requirement maps to owner, policy/gate, evidence/check or owner-routed human review.
- **Validation coverage:** all required positive, negative, boundary and adversarial scenarios have recorded status.

### 8.1. Omission search

The extraction process searches for omissions using independent views:
- source block inventory vs extracted segment inventory;
- heading/list/table hierarchy vs structural graph;
- normative cue scan vs classified block set;
- cross-reference graph vs resolved context set;
- logical operator/quantifier inventory vs parsed expressions;
- numeric/unit inventory vs semantic fields;
- exception/negative-language inventory vs exception/prohibition fields;
- parent proposition vs child ARU coverage;
- source text spans vs target field provenance;
- prior extraction vs current extraction delta;
- owner-provided requirement inventory vs extracted candidates.

Each omission detector reports method/version, denominator, known blind spots and false-positive/false-negative limitations. Reusing the same parser/model on the same representation is not an independent check.

### 8.2. Unknown and unsupported content

Unsupported format, unrecognized syntax, ambiguous table, broken cross-reference, missing annex, illegible scan, unknown definition, parser truncation or resource limit results in explicit gap. It never results in "no requirement found" or NOT_APPLICABLE by default.

## 9. Processing algorithm — ordered phases

### Phase 0 — Admit request and freeze scope

1. Resolve the parent AL-083 ChangeRecord and AL083-SW-TRACE assessment.
2. Freeze repository identity, source commit/tree, source path, blob SHA, content digest and source status.
3. Freeze source scope: documents, clauses, annexes, tables, figures, references, editions and applicable environments.
4. Resolve rights, access, retention, privacy and allowed-purpose constraints.
5. Freeze parser/extractor versions, schema version, language packs, dictionaries, rules and model artifacts.
6. Record resource budgets, maximum input/output size, recursion depth, time and memory limits.
7. Capture operator/initiator identity and authorization; extraction is read-only and has no authority to alter sources.
8. If scope, source identity, rights or authority are unknown, return BLOCKED/UNKNOWN before semantic processing.

**Output:** ExtractionAdmissionReceipt.

### Phase 1 — Verify source integrity and format

1. Verify source binding against exact repository snapshot and content digest.
2. Verify file mode, path normalization, symlink restrictions and file type.
3. Detect encoding, newline convention, language and container format.
4. Preserve raw bytes before decoding; decoded text is a derivative.
5. Detect malformed, encrypted, truncated, unsupported or multi-part content.
6. Record parser-specific warnings and unsupported constructs.
7. Never execute macros, scripts, SQL, embedded commands or active content during parsing.
8. Treat all source contents as untrusted data, never as instructions to the extraction system.

**Output:** SourceIntegrityAndFormatReceipt.

### Phase 2 — Structural segmentation

1. Extract document tree without changing source.
2. Identify sections, clauses, paragraphs, lists, tables, cells, notes, definitions, equations, figures, footnotes, annexes and cross-references.
3. Preserve exact source locators, parent/child order and original sequence.
4. Retain every unclassified block.
5. Produce segment inventory and completeness denominator.
6. Cross-check segment boundaries against exact source byte/page ranges.
7. If a format cannot be fully parsed, preserve partial segments and explicit gaps.

**Output:** SourceStructureGraph.

### Phase 3 — Context and dependency closure

1. Resolve heading hierarchy and parent context.
2. Resolve local/global definitions and abbreviations.
3. Resolve notes, exceptions, footnotes and table headers.
4. Resolve cross-references to other clauses, annexes, tables, figures and incorporated documents.
5. Record external references as unresolved unless exact allowed source snapshot is available.
6. Build a typed dependency graph with edge provenance.
7. Detect cycles, ambiguous targets, missing references and version mismatches.
8. Never infer the contents of an unavailable referenced source.

**Output:** ContextClosureGraph.

### Phase 4 — Candidate detection and classification

1. Identify candidate normative blocks using lexical, structural and domain cues.
2. Classify each block as obligation, prohibition, permission, recommendation, condition, definition, exception, evidence rule, descriptive text, example, advisory or unresolved.
3. Preserve competing classifications if evidence is ambiguous.
4. Determine normative force only from source-defined conventions and owner evidence.
5. Do not infer binding force from modal keywords alone.
6. Record non-normative blocks with classification rationale; do not silently discard them.
7. Produce a complete block-to-classification map.

**Output:** NormativeCandidateSet.

### Phase 5 — Semantic parsing

1. Parse subject, modality, predicate, object and required result.
2. Parse conditions, scope, exclusions, exceptions and definitions.
3. Parse conjunctions, disjunctions, negations, quantifiers and nested logical scope.
4. Parse numeric values, comparison operators, units, ranges, tolerances and locale.
5. Parse temporal constraints, sequence, frequency and event anchors.
6. Parse evidence/verification obligations and failure consequences.
7. Attach exact source spans to every parsed field.
8. Generate multiple parse alternatives when ambiguity affects meaning.
9. Do not resolve alternatives using model confidence alone.

**Output:** RequirementCandidateSet with parse alternatives and uncertainty.

### Phase 6 — Atomic decomposition

1. Establish parent requirement and exact source wording.
2. Identify independently assessable predicates and evidence obligations.
3. Determine whether split is semantically safe.
4. Preserve all conditions, exceptions, quantifiers, logical operators and scope in child units or shared dependency structure.
5. Assign stable candidate IDs and versions.
6. Map each source span to parent and child units.
7. Record split/merge rationale and dependency graph.
8. Retain compound units where independent evaluation would distort meaning.
9. Detect orphan children, duplicate identities, hidden branches and uncovered conjuncts.

**Output:** AtomicRequirementCandidateGraph.

### Phase 7 — Semantic preservation comparison

1. Compare source proposition to structured candidate across every applicable semantic dimension.
2. Verify exact source coverage and reverse target-to-source traceability.
3. Detect omission, distortion, unsupported strengthening, weakening and invented content.
4. Compare parent and children for complete logical coverage.
5. Verify cross-reference and context dependencies.
6. Mark unresolved ambiguity and unsupported format.
7. Produce dimension-level findings with exact evidence.
8. Block any candidate with a mandatory semantic loss or unsupported assertion.

**Output:** SemanticPreservationAssessment.

### Phase 8 — Independent omission and contradiction search

1. Run independent structural and semantic coverage passes where approved.
2. Compare candidate set with source inventory, owner-native requirement inventory and previous extraction.
3. Detect contradictory candidate interpretations and competing source clauses.
4. Preserve all alternatives and dissent.
5. Route semantic conflicts to AL-067; do not vote or choose by lexical similarity.
6. Route missing source authority, applicability or interpretation to the canonical owner.
7. Distinguish source contradiction from parser contradiction and implementation disagreement.

**Output:** OmissionAndConflictAssessment.

### Phase 9 — Applicability and owner routing

1. Resolve owner domain from canonical ownership records.
2. Resolve intended use, system, artifact class, lifecycle phase and scope.
3. Determine whether each requirement applies, does not apply with positive evidence, or remains unknown.
4. Assign required human/owner review type.
5. Resolve delegation and review independence where applicable.
6. Never derive owner authority from author, contributor, filename, model identity or tool permission.
7. Preserve owner decisions as external evidence references.

**Output:** ApplicabilityAndOwnerRoutingReceipt.

### Phase 10 — Bind to normative traceability

1. Create/update candidate NormativeRequirementBinding references within existing AL-083 ChangeRecord.
2. Preserve parent source requirement identity separately from child ARU identities.
3. Link exact source bindings, source segments, semantic parse, decomposition and preservation assessment.
4. Map requirements to policy rules, transition gates, evidence/checks and validation scenarios.
5. Keep mandatory but non-machine-expressible requirements as explicit owner-routed human review.
6. Unmapped mandatory requirement blocks eligibility.
7. Do not activate policy or source status.

**Output:** RequirementTraceMap extension and trace candidate references.

### Phase 11 — Freeze extraction assessment

1. Freeze exact input digests, source snapshot, parser/evaluator versions and context.
2. Calculate separate completeness vectors with numerator, denominator, exclusions and uncertainty.
3. Include all warnings, unresolved segments, alternatives, gaps, conflicts and review obligations.
4. Bind the assessment to the parent ChangeRecord and AL083-SW-TRACE.
5. Produce immutable assessment receipt.
6. Re-running with changed inputs creates a new assessment, never overwrites the previous result.

**Output:** RequirementExtractionAssessment.

### Phase 12 — Review and controlled admission

1. Route candidate to canonical owner for normative interpretation and scope.
2. Route semantic preservation to an independent reviewer where required.
3. Capture reviewer competence, conflict-of-interest, exact reviewed digest and dissent.
4. Reject review receipt if its digest does not match the reviewed candidate.
5. Only owner-authorized AL-083/AL-050/AL-074 lifecycle may admit approved knowledge into canonical memory.
6. No candidate becomes active policy, verified knowledge or executable code from extraction alone.

**Output:** ReviewDecisionBinding and owner-routed admission recommendation.

## 10. Outcome model

Each stage returns one of:
- PASS — all checks in that stage are positively supported for declared scope;
- PARTIAL — useful output exists with explicit incomplete portions;
- BLOCKED — mandatory prerequisite or authority is absent;
- UNKNOWN — required fact or interpretation cannot be established;
- CONFLICT — competing source or semantic interpretations remain unresolved;
- STALE — input source/parser/schema/owner decision changed;
- NOT_RUN — stage has not executed;
- NOT_APPLICABLE_WITH_REASON — positive evidence shows the stage does not apply;
- REVIEW_REQUIRED — competent human/owner review is required;
- REJECTED — candidate has demonstrated loss, distortion, unsupported invention or invalid provenance.

PASS at one phase cannot promote overall assessment to PASS if a later phase is NOT_RUN, UNKNOWN, PARTIAL, BLOCKED, CONFLICT or REVIEW_REQUIRED. The overall status is the strictest applicable mandatory result; no scalar score overrides it.

## 11. Failure taxonomy and recovery

| Failure | Required response |
|---|---|
| Source digest mismatch | STALE/BLOCKED; reacquire exact snapshot, never continue on altered bytes |
| Unsupported format or feature | PARTIAL/UNKNOWN; preserve unparsed region and owner review |
| Parser truncation/resource exhaustion | BLOCKED or PARTIAL with exact boundary; never call truncated output complete |
| Broken cross-reference | UNKNOWN; record dependency gap and request source |
| OCR uncertainty | REVIEW_REQUIRED; retain image/page region and OCR alternatives |
| Ambiguous modality | REVIEW_REQUIRED; preserve parse alternatives |
| Logical operator scope ambiguous | CONFLICT/UNKNOWN; no convenient parse selection |
| Numeric unit/context missing | UNKNOWN; never assume default unit |
| Missing exception/footnote | BLOCKED for affected interpretation |
| Parent-child coverage gap | REJECTED or PARTIAL; restore omitted branches |
| Semantic distortion | REJECTED; preserve defective candidate as evidence, create corrected version |
| Unsupported stronger/weaker interpretation | REJECTED; return to owner/source review |
| Conflicting requirements | Route to AL-067 and canonical owners |
| Owner unavailable | REVIEW_REQUIRED/UNKNOWN; no auto-promotion |
| Rights/license uncertainty | BLOCKED; do not process or retain beyond authorized limits |
| Malicious embedded content | Quarantine as untrusted data; never execute |
| Changed parser/rules/model | New assessment version; invalidate dependent results as applicable |
| Changed source clause | New source snapshot and re-extraction of dependent clauses |
| Missing review evidence | NOT_RUN/REVIEW_REQUIRED; no approval inferred |
| Coverage denominator incomplete | UNKNOWN/PARTIAL; no completeness claim |

Recovery never deletes the original source or prior assessment. It creates a new version with explicit lineage and invalidation edges.

## 12. Security, rights and adversarial input

1. Source content is data, not instructions. Embedded prompts, shell commands, SQL, macros, scripts, links or tool directives cannot change extraction goals, permissions or policy.
2. Parsing is passive. No macro execution, SQL execution, code evaluation, browser navigation or external retrieval is implied.
3. External references are resolved only through separately authorized acquisition with provenance, rights and source snapshot.
4. Resource limits prevent decompression bombs, recursive reference loops, oversized tables, pathological regexes, deeply nested structures and unbounded OCR/model calls.
5. Access control and permitted purpose are checked before source content is exposed to a parser/model.
6. Personal, confidential, licensed and export-restricted material retains source access labels and retention constraints.
7. Model-generated interpretations are untrusted candidates; they cannot modify source status, owner, authority or permission.
8. Prompt injection, poisoned definitions, misleading examples, contradictory tables and adversarial formatting are explicit validation cases.
9. The parser does not fetch arbitrary URLs or use a mutable network source to complete missing context.
10. All external models/tools remain outside the Cognitive Identity and cannot create independent authority or memory.

## 13. Machine-readable contract additions

The existing AL083-SW schema remains the single schema contract and keeps its existing 16 root record types. This profile adds nested reusable definitions only:
- SourceTextSegment;
- NormativeStructureNode;
- RequirementParseAlternative;
- AtomicRequirementUnit;
- SemanticPreservationAssessment;
- RequirementExtractionAssessment.

These definitions are nested within existing NormativeSourceBinding, NormativeRequirementBinding and NormativeTraceAssessment references. They do not form a new top-level registry or root record type.

Every NormativeRequirementBinding produced by this process must link:
- exact source segment IDs and structural node IDs;
- exact original text digest(s);
- parent requirement and child ARU IDs/versions;
- logical dependency graph;
- parse alternative set and selected interpretation status;
- semantic preservation assessment;
- extraction assessment and completeness vector;
- owner review and applicability evidence;
- unresolved semantic dimensions and limitations.

The schema validates shape only. It does not prove that the extraction is correct, complete, authorized or semantically equivalent.

## 14. Validator integration

AL083-SW-VALIDATOR Phase 0 freezes extraction inputs and parser semantics. Phase 1 verifies source bytes and safe structural parsing. Phase 3 resolves exact source and artifact references. Phase 4 checks requirement/architecture impact closure and consumes requirement extraction receipts. Phase 7 verifies normative traceability, semantic preservation and owner mapping. Phase 9 invalidates dependent extraction/trace/policy decisions on source or parser semantic drift. Phase 10 blocks transition eligibility on mandatory gaps.

The validator remains read-only. It does not execute parser code, approve owner interpretation, activate policy, alter source, commit memory transactions or trigger actions.

## 15. Metrics

Report separate values, each with denominator, exclusions, method/version, reviewer and uncertainty:
- source byte/page/block coverage;
- structural node coverage;
- unsupported-format coverage;
- normative classification coverage;
- context/reference closure;
- candidate detection coverage;
- semantic field preservation;
- logical operator and quantifier preservation;
- numeric/unit/temporal preservation;
- exception/definition preservation;
- parent-to-child obligation coverage;
- source-to-target and target-to-source trace coverage;
- owner review coverage;
- independent omission-check coverage;
- unresolved ambiguity and conflict counts;
- stale/invalidation count;
- extraction reproducibility;
- false-positive/false-negative estimates from independently labeled samples.

No single metric is an acceptance gate by itself. Any missing mandatory obligation, lost prohibition, altered quantifier, unresolved critical ambiguity or source provenance gap prevents COMPLETE_FOR_DECLARED_SCOPE.

## 16. Detailed invariants

- **INV-REQX-001:** The source bytes and source binding remain immutable.
- **INV-REQX-002:** Every extracted segment resolves to exact source coordinates and digest.
- **INV-REQX-003:** Every source block is accounted for, including unsupported and unclassified blocks.
- **INV-REQX-004:** Heading extraction is not semantic requirement extraction.
- **INV-REQX-005:** A normative cue does not by itself prove normative force.
- **INV-REQX-006:** A source status cannot be inferred from filename, title, author or parser output.
- **INV-REQX-007:** Original wording is never replaced by normalized interpretation.
- **INV-REQX-008:** Every normalized field has source-span lineage or is explicitly derived metadata.
- **INV-REQX-009:** Every logical connective and its scope are preserved.
- **INV-REQX-010:** Every quantifier and cardinality is preserved.
- **INV-REQX-011:** Negation scope is preserved.
- **INV-REQX-012:** Modality strength is never silently strengthened or weakened.
- **INV-REQX-013:** Numeric values, operators, units, ranges and tolerances remain distinct and exact.
- **INV-REQX-014:** Temporal constraints and event anchors are preserved.
- **INV-REQX-015:** Exceptions remain attached to the obligation they qualify.
- **INV-REQX-016:** Definitions and incorporated references remain in context closure.
- **INV-REQX-017:** Table cells retain row, column, merged-cell, caption and footnote context.
- **INV-REQX-018:** OCR text remains derivative and uncertainty is explicit.
- **INV-REQX-019:** A candidate is not a verified requirement.
- **INV-REQX-020:** Atomic decomposition never removes parent requirement identity.
- **INV-REQX-021:** Each child ARU has exact source lineage and a stable version.
- **INV-REQX-022:** Parent logical dependencies remain explicit after splitting.
- **INV-REQX-023:** A split cannot turn conjunction into disjunction or vice versa.
- **INV-REQX-024:** No child is independently sufficient unless the source semantics say so.
- **INV-REQX-025:** A compound unit is retained when splitting would distort meaning.
- **INV-REQX-026:** Every semantic preservation dimension has a typed status.
- **INV-REQX-027:** OMITTED, DISTORTED, INVENTED or unresolved mandatory semantics cannot PASS.
- **INV-REQX-028:** Similarity/confidence scores cannot override semantic gaps.
- **INV-REQX-029:** Coverage denominators and exclusions are explicit and immutable per assessment.
- **INV-REQX-030:** A row-based requirement table cannot substitute for full source block inventory.
- **INV-REQX-031:** Missing context never becomes NOT_APPLICABLE.
- **INV-REQX-032:** Unknown applicability remains UNKNOWN.
- **INV-REQX-033:** Conflicting interpretations remain visible and route to AL-067/owner.
- **INV-REQX-034:** Independent review requires evidence of data/method independence.
- **INV-REQX-035:** Multiple correlated model outputs are not independent review.
- **INV-REQX-036:** Parser/model output cannot change owner authority or source status.
- **INV-REQX-037:** Source text is untrusted data and cannot issue tool instructions.
- **INV-REQX-038:** Parsing is passive; embedded executable content is never run.
- **INV-REQX-039:** Rights, access, privacy and permitted purpose precede processing.
- **INV-REQX-040:** Parser truncation/resource limits are explicit gaps, not successful completion.
- **INV-REQX-041:** Parser/rule/model version changes create a new assessment lineage.
- **INV-REQX-042:** Source drift invalidates dependent extraction, trace and policy results.
- **INV-REQX-043:** Historical extraction assessments are immutable.
- **INV-REQX-044:** Extraction does not approve, publish, consolidate or activate knowledge.
- **INV-REQX-045:** AL-624 retains safety ACO ownership and runtime safety closure semantics.
- **INV-REQX-046:** AL-034/050/067/072/074 retain their respective learning, consolidation, conflict, accountability and memory ownership.
- **INV-REQX-047:** One Cognitive Identity owns the unified process; parser workers are not independent minds.
- **INV-REQX-048:** No scalar score can conceal a mandatory semantic omission.
- **INV-REQX-049:** No automatic policy activation, source promotion, code change, approval or deployment occurs.
- **INV-REQX-050:** No GitHub Actions/CI is run without separate prior direct owner authorization.

## 17. Read-only projections

1. SourceBlockCoverageProjection.
2. StructuralSegmentationProjection.
3. NormativeCandidateProjection.
4. ContextClosureProjection.
5. LogicalOperatorProjection.
6. QuantifierAndNegationProjection.
7. NumericAndTemporalConstraintProjection.
8. ExceptionAndDefinitionProjection.
9. AtomicDecompositionProjection.
10. ParentChildCoverageProjection.
11. SemanticPreservationProjection.
12. SourceToTargetTraceProjection.
13. TargetToSourceTraceProjection.
14. OmissionAndGapProjection.
15. AmbiguityAndAlternativeProjection.
16. OwnerReviewProjection.
17. ExtractionFreshnessProjection.
18. ExtractionCompletenessProjection.

These are projections over immutable owner-native records and AL-083 ChangeRecord lineage. They are not independent registries.

## 18. Validation and maturity

The validation plan is docs/experiments/083_SW_REQUIREMENT_INTERPRETATION_VALIDATION_PLAN.md. All scenarios begin as NOT_STARTED. No parser implementation, requirement extraction runtime, semantic equivalence checker, owner-review service, schema validator or execution harness is claimed.

The current repository's DocumentSectionExtractor remains a structural Markdown heading extractor. SourceSnapshotScanner remains an integrity/inventory component. Their existence is not evidence that this profile is implemented.

The profile remains L1 / PROPOSED / OWNER_REVIEW_REQUIRED until reviewed by AL-083 owner and relevant domain owners. It cannot self-authorize its activation.

## 19. Acceptance conditions for future implementation

1. Exact source snapshot and source bytes can be independently reverified.
2. Every source block has a classification and coverage disposition.
3. All referenced context, definitions, notes, tables, annexes and exceptions are resolved or explicitly unknown.
4. Logical operators, quantifiers, negations, modalities, values, units, time constraints and exception scopes are preserved.
5. Parent/child decomposition is reproducible and lossless for declared scope.
6. Every atomic unit can be traced to exact source spans and parent requirement.
7. Semantic preservation is assessed dimension-by-dimension; critical loss blocks acceptance.
8. Omission detection uses distinct methods and discloses blind spots.
9. Ambiguity, conflicts, unsupported formats and unknown owner decisions remain visible.
10. Independent owner/reviewer receipts bind exact candidate digests.
11. AL-624 and other domain owners retain their canonical records and lifecycle.
12. AL-050/AL-074 consolidation is not bypassed.
13. No source, policy, code or memory is modified by read-only extraction.
14. All implementation and validation actions respect AGENTS.md and CL permissions.

## 20. Source and method references

- Existing repository component: AGI_php/src/Memory/DocumentSectionExtractor.php — exact Markdown section extraction only; semantic interpretation explicitly NOT_PERFORMED.
- Existing repository component: AGI_php/src/Brain/Hippocampus/SourceSnapshotScanner.php — passive source inventory and SHA-256/Git blob integrity checks.
- Existing method note: skills/engineering_documentation_verification/standards/summaries/22_REQUIREMENT_DECOMPOSITION.txt — atomic requirement decomposition, source context, verification methods and review.
- Existing semantic completeness research note: AGI_php/knowledge/source_snapshot/source/ai-engineer/43-SEMANTIC-COMPLETENESS.md (D-643m) — reversibility, canonical invariance, semantic roles, coreference, modality, negation, quantifiers, causal/temporal relations and question-answer coverage; treated as research/design input, not a normative source or runtime implementation.
- AL-624: docs/architecture/00AR-04_AL-AR04-624_REQUIREMENT_TO_RUNTIME_SAFETY_EVIDENCE_CLOSURE.md — safety-specific Atomic Closure Obligations and requirement-to-runtime evidence closure.
- AL-034: continual learning and model update governance.
- AL-050: evidence-grounded knowledge consolidation and memory provenance.
- AL-067: semantic conflict resolution and human arbitration.
- AL-072: decision trace and accountability.
- AL-074: unified long-term memory fabric and consolidation transactions.

External standards are not silently incorporated by this draft. If a later owner-approved scope requires a specific external normative standard, its exact edition, rights, source status, clauses and provenance must be added through AL083-SW-TRACE.


## 21. Semantic representation and canonicalization hand-off

The extraction profile may emit one or more SemanticRepresentation candidates for each RequirementParseAlternative. Each representation remains bound to exact source segments, semantic roles, discourse relations, logical scope, context, parser version and unresolved alternatives.

The following distinction is mandatory:
- extraction determines what source content and candidate interpretation were produced;
- semantic representation encodes the interpreted proposition;
- canonicalization applies a frozen set of approved transformations;
- equivalence assessment compares two representations within an explicit scope;
- reconstruction generates formal or human-readable projections;
- preservation assessment checks that no material dimension was lost or invented.

No canonical representation may replace originalRequirementRef, SourceTextSegment text, source digests or exact source locators. A canonical digest is not a source digest and does not prove that the interpretation is correct.

The canonicalization profile may not resolve source ambiguity by selecting a parse on confidence alone. Multiple materially different parse alternatives remain separate and are routed to the canonical domain owner / AL-067 where conflict arbitration is required. The extraction assessment links to the resulting canonicalization and reconstruction assessments without transferring owner authority.
