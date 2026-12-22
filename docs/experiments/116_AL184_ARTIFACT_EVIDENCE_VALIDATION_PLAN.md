# EXP-116 — План валидации AL-184 Artifact Evidence Verifier

**Статус:** NOT_STARTED. Все сценарии ниже запланированы; успешное выполнение не заявлено.  
**Реализация:** `ArtifactStoreResolver`, `ArtifactEvidenceVerifier`.  
**Команда после подготовки локальной среды:** `php tests/al184_artifact_evidence_verifier.php` из `AGI_php/`.

## A. Locator security and availability

1. Существующий файл внутри разрешённого root разрешается.
2. Отсутствующий файл возвращает INCOMPLETE.
3. Произвольный абсолютный путь отклоняется.
4. `file://` отклоняется.
5. HTTP/HTTPS locator не вызывает сетевой запрос и возвращает INCOMPLETE.
6. Неизвестная схема отклоняется.
7. Пустой namespace отклоняется.
8. Пустой сегмент пути отклоняется.
9. `.` и `..` отклоняются.
10. Percent-encoded `..` отклоняется после однократного декодирования.
11. Encoded slash/backslash внутри сегмента отклоняется.
12. NUL в locator отклоняется.
13. Symlink, ведущий за пределы root, отклоняется.
14. Directory вместо regular file отклоняется.
15. Нечитаемый файл возвращает соответствующий статус (если среда позволяет воспроизводимо проверить ACL).

## B. Byte integrity

16. Совпадающий SHA-256 и byte_length дают BYTE_INTEGRITY_VERIFIED.
17. Несовпадающий SHA-256 даёт AL184_FAILED.
18. Несовпадающий byte_length даёт AL184_FAILED.
19. Пустой файл с SHA-256 пустой последовательности и длиной 0 обрабатывается корректно.
20. Файл большого размера хэшируется потоково без чтения целиком в память.
21. Изменение файла во время чтения обнаруживается, если наблюдаемые fstat признаки изменились.
22. Невалидный digest отклоняется.
23. Невалидный byte_length отклоняется.
24. Невалидный media_type отклоняется.
25. Media type не переопределяется по результату MIME sniffing.

## C. Identity and event input

26. Дублированный artifact_id не перезаписывает первый ref и делает пакет FAILED.
27. Дублированный event_id явно отражается в violations.
28. Непредставимое событие не пропускается молча.
29. Неправильная форма artifact_refs отражается в violations.
30. Пустая коллекция событий возвращает корректный пустой отчёт (решение о статусе должно быть закреплено контрактом).
31. Объектные и associative-array представления события дают эквивалентную проекцию.
32. Неизвестные дополнительные поля не меняют результат byte hashing, но сохраняются источником AL-182.

## D. Raw acquisition provenance

33. RAW_ARTIFACT_REGISTERED с equipment_ref, calibration_ref, acquisition_software_ref, capture_method и operator_id проходит контекстную проверку.
34. Отсутствие capture_context даёт INCOMPLETE, а не FAILED.
35. Отсутствующая версия оборудования даёт INCOMPLETE.
36. Отсутствующая версия калибровки даёт INCOMPLETE.
37. Отсутствующая версия acquisition software даёт INCOMPLETE.
38. Наличие контекста не устанавливает подлинность оператора, прибора или калибровки.
39. Raw artifact с upstream source_artifact_ids помечается нарушением.

## E. Derived lineage

40. Производный артефакт с одним parent и полным derivation metadata образует ребро DERIVED_FROM.
41. Производный артефакт с несколькими parent формирует несколько рёбер.
42. Отсутствующий parent делает lineage неполным.
43. Повторяющийся parent ID отклоняется.
44. Самоссылка отклоняется.
45. Цикл в графе отклоняется.
46. Узел downstream от цикла также не должен получать LINEAGE_COMPLETE.
47. Отсутствующая software_ref делает derivation неполным.
48. Отсутствующая version у software_ref делает derivation неполным.
49. Отсутствующая workflow_ref делает derivation неполным.
50. Отсутствующий parameters_sha256 делает derivation неполным.
51. created_by_event_id должен совпадать с event_id, в котором находится ref.
52. Дублированные event IDs не должны разрешать ambiguity в created_by_event_id.
53. Артефакт с ролью, не начинающейся с DERIVED_, не получает автоматического предположения о производности по имени файла.

## F. Reports, integration and boundaries

54. Отчёт содержит expected и actual digest/length.
55. Отчёт детерминирован для одинаковых событий и неизменного store.
56. Изменение байтов между проверками меняет статус.
57. Вызов AL-184 не изменяет event history.
58. Byte verification никогда не устанавливает recorder_authenticity_verified.
59. Byte verification никогда не устанавливает measurement_authenticity_verified.
60. Byte verification никогда не устанавливает scientific_validity_verified.
61. Byte verification никогда не устанавливает independent_reproducibility_verified.
62. Вызов AL-184 после успешного AL-182 integrity check документирован и проверен интеграционным тестом.
63. Неудача AL-182 integrity check блокирует последующий pipeline на уровне вызывающего orchestration layer.
64. AL-184 не скачивает URL и не исполняет workflow.
65. Большие графы проверяются на память/время с фиксированными лимитами и без неявного усечения.
66. Валидный sourceHeadHash сохраняется в отчёте; некорректный digest отклоняется.
67. Пустая история событий возвращает INCOMPLETE.
68. История без artifact refs возвращает INCOMPLETE.
69. Числовой строковый artifact_id не вызывает преобразование PHP array key с TypeError.
70. Symlink, ведущий за пределы настроенного root, отклоняется.
71. Наличие source_artifact_ids без роли DERIVED_* отклоняется.
72. Повторный event_id не позволяет неоднозначно разрешить created_by_event_id.
73. Производный артефакт не может ссылаться на родителя, зарегистрированного позже него в sequence журнала.
74. Артефакт роли DERIVED_* нельзя регистрировать событием RAW_ARTIFACT_REGISTERED.

## G. Условия приёмки

- Все обязательные security и byte-integrity сценарии проходят.
- Ни один недоступный или неполный источник не превращается в PASS.
- Для derived artifacts отсутствующие родители/параметры/версии видны как provenance gaps.
- Циклы отклоняются существующим `LineageGraph`.
- События AL-182 остаются неизменными.
- В документации явно разделены fixity, provenance completeness, authenticity, scientific validity и reproducibility.
- Полный suite запускается только локально по решению владельца; GitHub Actions не запускаются автоматически.
