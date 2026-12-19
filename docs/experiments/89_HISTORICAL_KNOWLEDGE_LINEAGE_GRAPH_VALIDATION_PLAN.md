# EXP-89 — План проверки графа происхождения исторических знаний

**Идентификатор:** EXP-89  
**Дата:** 2026-12-19  
**Компонент:** AGI_php/src/HistoricalKnowledgeLineageValidator.php  
**Тесты:** AGI_php/tests/run.php  
**Спецификация:** docs/principles/HISTORICAL_KNOWLEDGE_LINEAGE_GRAPH_SPEC.md  
**Статус:** PLAN_DEFINED / EXECUTION_NOT_STARTED  
**Уровень:** L1 — контракт и реализация первого структурного валидатора добавлены; локальное исполнение не подтверждено.  
**CI:** GitHub Actions запрещено запускать без прямого разрешения владельца; соблюдается корневой AGENTS.md и CL.

---

## 1. Цель

Проверить структурную корректность графа происхождения, состоящего из пяти типов сущностей и шести типов отношений. Валидатор должен различать:
- ошибочный граф;
- корректный, но неполный черновой граф;
- структурно завершённый граф.

Ни один из этих статусов не означает научную истинность, безопасность, независимое подтверждение или разрешение на внедрение.

## 2. Проверяемые контракты

Сущности:
1. HistoricalSource;
2. MethodCandidate;
3. ScientificMethod;
4. CivilianApplication;
5. ValidationRecord.

Связи:
1. HistoricalSource --supports_extraction--> MethodCandidate;
2. MethodCandidate --formalized_as--> ScientificMethod;
3. ScientificMethod --evaluated_for--> CivilianApplication;
4. CivilianApplication --validated_by--> ValidationRecord;
5. ValidationRecord --evaluates_method--> ScientificMethod;
6. ValidationRecord --evaluates_application--> CivilianApplication.

## 3. Сценарии

| ID | Сценарий | Ожидаемый результат |
|---|---|---|
| HKG-001 | Полный граф пяти типов и шести связей | LINEAGE_COMPLETE |
| HKG-002 | Отсутствует обязательное поле оболочки | INVALID |
| HKG-003 | Пустое обязательное строковое поле | INVALID |
| HKG-004 | Неподдерживаемая schema_version | INVALID |
| HKG-005 | Неизвестный entity_type | INVALID |
| HKG-006 | Неизвестный тип отношения | INVALID |
| HKG-007 | Отсутствует исходная запись отношения | INVALID |
| HKG-008 | Отсутствует целевая запись отношения | INVALID |
| HKG-009 | Несовместимый тип конечных сущностей | INVALID |
| HKG-010 | Повторный record_id | INVALID |
| HKG-011 | Повторный relation_id | INVALID |
| HKG-012 | Повторная направленная связь | INVALID |
| HKG-013 | Отсутствует обязательное поле payload | INVALID |
| HKG-014 | Неверный тип payload | INVALID |
| HKG-015 | Кандидат без исходного источника | VALID_WITH_OPEN_LINEAGE |
| HKG-016 | Метод без формализующего кандидата | VALID_WITH_OPEN_LINEAGE |
| HKG-017 | Гражданское применение без оцениваемого метода | VALID_WITH_OPEN_LINEAGE |
| HKG-018 | Проверка без связи с применением или методом | VALID_WITH_OPEN_LINEAGE |
| HKG-019 | Валидный граф | may_be_deployed=false |
| HKG-020 | Невалидный граф | may_be_deployed=false |
| HKG-021 | Пустой граф | INVALID |
| HKG-022 | Источник без кандидата метода | VALID_WITH_OPEN_LINEAGE |

В текущем run.php добавлены assertions для пустого графа, изолированного источника и полного графа, постоянного запрета deployment, отсутствующей конечной записи, несовместимого типа отношения, открытой линии происхождения, повторного record_id, неизвестного типа сущности, дублирующего направленного отношения и отсутствующего formal_definition. Остальные сценарии остаются планом и не считаются исполненными.

## 4. Локальная процедура

Вручную выполнить из каталога AGI_php:

\`\`\`bash
php -l src/HistoricalKnowledgeLineageValidator.php
php -l tests/run.php
php tests/run.php
\`\`\`

Записать PHP version, ОС/архитектуру, commit SHA, stdout/stderr, exit code каждой команды, фактическое количество assertions, ошибки и непроверенные сценарии. Не заменять локальное исполнение статическим чтением кода. Не запускать GitHub Actions.

## 5. Критерии закрытия

EXP-89 закрывается только после:
1. успешного PHP lint для обоих файлов;
2. полного запуска tests/run.php с exit code 0;
3. фактической проверки всех HKG-001…HKG-020;
4. независимого review направлений отношений и различения ошибок/предупреждений;
5. проверки, что граф не может разрешить deployment;
6. документирования ограничений валидатора и оставшихся непроверенных аспектов.

Успешная проверка EXP-89 означает только корректность структурного валидатора в проверенной области. Она не доказывает подлинность источников, достоверность исторических утверждений, научную корректность методов, безопасность переноса или пригодность гражданского применения.

**Текущее состояние:** статический просмотр исходника и тестовых assertions выполнен через GitHub Contents API. PHP lint и тестовый runner не запускались. GitHub Actions не запускались.
