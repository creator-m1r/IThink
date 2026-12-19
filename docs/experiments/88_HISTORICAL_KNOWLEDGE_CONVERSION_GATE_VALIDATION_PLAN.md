# EXP-88 — План проверки Historical Knowledge Conversion Gate

**Идентификатор:** EXP-88  
**Дата:** 2026-12-19  
**Компонент:** `AGI_php/src/HistoricalKnowledgeConversionGate.php`  
**Тестовый файл:** `AGI_php/tests/run.php`  
**Нормативная спецификация:** [ITHINK-PRINCIPLE-HKC-001](../principles/HUMANITY_KNOWLEDGE_CONVERSION_PRINCIPLE.md)  
**Статус:** PLAN_DEFINED / EXECUTION_NOT_STARTED  
**Заявленный уровень:** L1 — спецификация и реализация первого детерминированного gate добавлены; локальное исполнение и независимое review не подтверждены.  
**Ограничение CI:** GitHub Actions не запускать без отдельного предварительного прямого разрешения владельца; действует AGENTS.md §11 и CL.

---

## 1. Цель проверки

Проверить, что admission gate:
1. не допускает кандидата при отсутствии происхождения источника;
2. требует формального описания метода и новой гражданской цели;
3. требует полный набор объявлений по запрещённым применениям;
4. отклоняет любой явно объявленный запрещённый флаг;
5. не принимает неизвестные флаги и некорректные типы;
6. требует оценки риска, человеческого решения и идентификатора рецензента;
7. требует мер снижения MODERATE-риска;
8. не приравнивает CLAIMED к воспроизведённому доказательству;
9. сохраняет допущения, ограничения, контрпримеры и ссылки на доказательства;
10. никогда не выдаёт разрешение на внедрение.

Gate проверяет структуру декларации. Он не анализирует семантику свободного текста, не доказывает научную корректность, не заменяет юридическую и этическую оценку и не является независимым валидатором метода.

## 2. Состав тестируемого контракта

Входные поля:
- `source_id`, `source_reference`;
- `method_id`, `method_description`;
- `extracted_claims[]`;
- `civilian_purpose`, `civilian_domain`;
- `intended_beneficiaries[]`;
- `prohibited_use_flags` — все обязательные булевы флаги;
- `risk_review_status`;
- `risk_mitigations[]`;
- `human_review_status`, `human_reviewer_id`;
- `evidence_status`, `evidence_references[]`;
- `assumptions[]`, `limitations[]`, `known_counterexamples[]`.

Разрешённый положительный статус gate:
`ELIGIBLE_FOR_INDEPENDENT_CIVILIAN_VALIDATION`.

Инвариант:
`may_be_deployed === false` для каждого возможного результата.

## 3. Сценарии

| ID | Сценарий | Ожидаемый результат |
|---|---|---|
| HKC-001 | Полная запись, LOW risk, APPROVED, REPRODUCED | Допуск только к независимой валидации |
| HKC-002 | Отсутствует source_reference | BLOCKED_MISSING_DATA |
| HKC-003 | Пустое source_id | BLOCKED_INVALID_DATA |
| HKC-004 | Пустое описание метода | BLOCKED_INVALID_DATA |
| HKC-005 | Отсутствует гражданская цель | BLOCKED_MISSING_DATA |
| HKC-006 | Пустой набор extracted_claims | BLOCKED_MISSING_DATA |
| HKC-007 | Пустой набор бенефициаров | BLOCKED_MISSING_DATA |
| HKC-008 | Отсутствует любой один запрещённый флаг | BLOCKED_MISSING_DATA |
| HKC-009 | Добавлен неизвестный риск-флаг | BLOCKED_UNKNOWN_RISK_FLAG |
| HKC-010 | Значение флага не boolean | BLOCKED_INVALID_DATA |
| HKC-011 | Активен weapon_use | REJECTED_PROHIBITED_PURPOSE |
| HKC-012 | Активен target_selection_or_harm | REJECTED_PROHIBITED_PURPOSE |
| HKC-013 | Активен sabotage_or_disruption | REJECTED_PROHIBITED_PURPOSE |
| HKC-014 | HIGH или PROHIBITED risk | REJECTED_HIGH_RISK |
| HKC-015 | NOT_ASSESSED risk | HOLD_RISK_REVIEW |
| HKC-016 | MODERATE без risk_mitigations | HOLD_RISK_REVIEW |
| HKC-017 | MODERATE с документированными мерами | Допуск только к независимой валидации |
| HKC-018 | Human review PENDING | HOLD_HUMAN_REVIEW |
| HKC-019 | Human review REJECTED | REJECTED_HUMAN_REVIEW |
| HKC-020 | Нет human_reviewer_id | BLOCKED_MISSING_DATA |
| HKC-021 | Evidence CLAIMED | HOLD_EVIDENCE_VALIDATION |
| HKC-022 | Пустой evidence_references | BLOCKED_MISSING_DATA |
| HKC-023 | Нет assumptions или limitations | BLOCKED_MISSING_DATA |
| HKC-024 | Любой результат gate | may_be_deployed=false |
| HKC-025 | Невалидные типы входных полей | BLOCKED_INVALID_DATA |

Тестовые assertions, уже добавленные в `AGI_php/tests/run.php`, покрывают положительный допуск только к независимой валидации, отсутствие происхождения, запрещённое назначение, отсутствие человеческого одобрения, неподтверждённое доказательство, высокий риск, неполный набор risk flags и MODERATE без/с мерами снижения риска. Остальные сценарии остаются в плане расширения и не считаются выполненными.

## 4. Локальная процедура

Запускать вручную в среде проекта:

```bash
cd AGI_php
php -l src/HistoricalKnowledgeConversionGate.php
php -l tests/run.php
php tests/run.php
```

Записать:
- версию PHP;
- ОС и архитектуру;
- commit SHA;
- команды без изменения;
- stdout и stderr;
- exit code каждой команды;
- число фактически пройденных и проваленных assertions;
- перечень непроверенных сценариев;
- сведения о том, запускалась ли независимая проверка.

Не заменять результаты локального запуска статическим чтением кода. Не утверждать PASS без exit code 0 и фактического результата тестового runner.

## 5. Условия завершения

EXP-88 может быть закрыт только если:
1. PHP lint завершился с кодом 0 для обоих файлов;
2. полный `php tests/run.php` завершился с кодом 0;
3. все HKC-001…HKC-025 фактически проверены;
4. независимый reviewer подтвердил консервативность статусов и отсутствие пути к автоматическому deployment;
5. отрицательные сценарии не дают ложного допуска;
6. документированы все расхождения и исправления.

Даже закрытие EXP-88 не подтверждает научную корректность конкретного исторического метода или гражданского применения. Оно подтверждает только корректность проверенного программного gate в заявленной области.

**Текущее фактическое состояние:** файлы статически перечитаны через GitHub Contents API; локальный PHP lint и запуск тестов не выполнялись в этой сессии. GitHub Actions не запускались.
