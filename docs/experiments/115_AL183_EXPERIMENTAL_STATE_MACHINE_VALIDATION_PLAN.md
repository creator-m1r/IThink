# EXP-115 — Проверка AL-183: replay и конечный автомат экспериментального процесса

**Статус:** NOT_STARTED. Сценарии описаны; выполнение не заявлено.  
**Компонент:** AGI_php/src/ExperimentalStateProjector.php.  
**Вход:** события AL-182, загруженные в порядке sequence.  
**Режим:** локальный PHP; GitHub Actions не запускать без отдельного разрешения владельца репозитория.

## Preconditions
- PHP >= 8.1.
- Focused AL-182 harness должен пройти до использования реального event ledger.
- AL-183 unit harness может использовать синтетические event objects; интеграционные тесты должны отдельно создавать реальные события через AL-182.
- Отсутствие обязательного расширения PHP — FAIL, не SKIP.

## A. История и envelope
1. Пустая история отклоняется.
2. Первое событие не EXPERIMENT_REGISTERED — нарушение.
3. Повторный EXPERIMENT_REGISTERED — нарушение.
4. Sequence начинается с 1.
5. Разрыв sequence — нарушение.
6. Повторный event_id — нарушение.
7. Разные experiment_id — нарушение.
8. Неизвестный event_type — нарушение.
9. Невалидный payload type — нарушение.
10. Детерминированный replay одной истории выдаёт эквивалентный JSON-отчёт.

## B. Protocol и authorization
11. RUN_STARTED до PROTOCOL_FROZEN — нарушение.
12. PROTOCOL_FROZEN с другой protocol_ref — нарушение.
13. Повторная фиксация протокола — нарушение.
14. AUTHORIZATION_RECORDED до PROTOCOL_FROZEN — нарушение.
15. RUN_STARTED без AUTHORIZATION_RECORDED — нарушение.
16. DENIED authorization не разрешает запуск.
17. APPROVED authorization с другим run_id не разрешает запуск.
18. APPROVED authorization с другой версией протокола не разрешает запуск.
19. valid_from позже occurred_at запуска — нарушение.
20. valid_until раньше occurred_at запуска — нарушение.
21. AL-183 никогда не выдаёт authorization_granted=true.
22. Повторное использование authorization_id — нарушение.

## C. Run lifecycle
23. RUN_STARTED с пустым run_id — нарушение.
24. Повторный run_id — нарушение.
25. RUN_COMPLETED без активного запуска — нарушение.
26. RUN_ABORTED без активного запуска — нарушение.
27. RUN_ABORTED без abort_reason — нарушение.
28. RUN_COMPLETED после RUN_ABORTED — нарушение.
29. RUN_ABORTED после RUN_COMPLETED — нарушение.
30. Acquisition event до RUN_STARTED — нарушение.
31. Acquisition event после терминального события — нарушение.
32. Event с неизвестным run_id — нарушение.
33. Два независимых run_id сохраняют раздельные event/artifact sets.
34. Открытый RUNNING на конце истории классифицируется как incomplete.
35. Завершение не выдаёт scientific success.
36. RUN_COMPLETED при незакрытом отклонении отклоняется.
37. DEVIATION_ASSESSMENT_RECORDED ссылается на ранее зарегистрированное отклонение того же run_id.
38. UNRESOLVED assessment оставляет обязательство открытым.
39. INVALIDATES_RUN запрещает RUN_COMPLETED, но допускает RUN_ABORTED.

## D. Analysis и result
40. ANALYSIS_EXECUTED до завершения run — нарушение.
41. ANALYSIS_EXECUTED для неизвестного run_id — нарушение.
42. Анализ без analysis_id/version — нарушение.
43. Анализ с пустым input_artifact_ids — нарушение.
44. Анализ с неизвестным artifact ID — нарушение.
45. Анализ с artifact ID из другого run — нарушение.
46. RESULT_CLASSIFIED без анализа — нарушение.
47. RESULT_CLASSIFIED со ссылкой на анализ другого run — нарушение.
48. Неизвестная classification — нарушение.
49. Пустое uncertainty — нарушение.
50. Дублированная классификация одного run — нарушение.

## E. Review and dependency recheck
51. HYPOTHESIS_REVIEW_REQUESTED без результата — нарушение.
52. Review request с неизвестным result event — нарушение.
53. Повторный review_request_id — нарушение.
54. REVIEW_DECISION_RECORDED без открытого запроса — нарушение.
55. Повторное решение по одному запросу — нарушение.
56. DEPENDENCY_RECHECK_REQUESTED до решения — нарушение.
57. Dependency recheck не меняет статусы зависимых знаний.
58. Review decision не промотирует гипотезу автоматически.

## F. Corrections, time and diagnostics
59. CORRECTION_APPENDED к неизвестному событию — нарушение.
60. CORRECTION_APPENDED к будущему событию — нарушение.
61. Исправление не удаляет исходное событие и не переписывает replay.
62. Несогласованность timestamps даёт warning, а не переставляет sequence.
63. История с нарушением сохраняет диагностические записи независимых нарушений.
64. Нарушившее событие не меняет проекцию состояния.
65. Структурированный violation содержит code, sequence, event_id, event_type, message.
66. В отчёте всегда authorization_granted=false, experiment_executed=false, hypothesis_promoted=false.

## Acceptance
EXP-115 не переходит из NOT_STARTED, пока не выполнены PHP syntax checks, focused harness, интеграционные тесты AL-182→AL-183 и полный локальный php tests/run.php. Нужны также property-based generation и state-space exploration для проверки комбинаций переходов. Успешные примеры не доказывают формальную корректность всех возможных последовательностей.
