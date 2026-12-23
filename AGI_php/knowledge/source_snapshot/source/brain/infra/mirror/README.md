# Зеркало — программирование

Резервные копии базы, проверка, восстановление, учения отказов.

| Файл | Что делает |
| --- | --- |
| [`RitaMirrorAccess.php`](RitaMirrorAccess.php) | Права доступа к копиям зеркала памяти Риты. |
| [`RitaMirrorAlgorithmRestore.php`](RitaMirrorAlgorithmRestore.php) | Серверный порт правил восстановления доверенной версии алгоритма. |
| [`RitaMirrorAlgorithms.php`](RitaMirrorAlgorithms.php) | Серверный порт правил перечня алгоритмов: реестр доверенных PHP/JS исходников, |
| [`RitaMirrorArtifacts.php`](RitaMirrorArtifacts.php) | Серверный порт правил зеркала доверенных артефактов алгоритмов. |
| [`RitaMirrorBackup.php`](RitaMirrorBackup.php) | Серверный порт правил многоуровневых резервных копий: независимость носителя, |
| [`RitaMirrorBootstrap.php`](RitaMirrorBootstrap.php) | Быстрый первичный бутстрап зеркала памяти Риты: снимок и граница журнала. |
| [`RitaMirrorBudget.php`](RitaMirrorBudget.php) | Бюджет стоимости снимка и сверки зеркала памяти Риты. Считает прочитанные байты, |
| [`RitaMirrorCanonical.php`](RitaMirrorCanonical.php) | Канонизация и проверка целостности без подтверждения авторства и прав. |
| [`RitaMirrorCipher.php`](RitaMirrorCipher.php) | Шифрование копий зеркала памяти Риты на носителе. |
| [`RitaMirrorCrossDb.php`](RitaMirrorCrossDb.php) | Кросс-СУБД сверка знаний Риты: MySQL-первичная и SQLite-представление сравниваются |
| [`RitaMirrorExport.php`](RitaMirrorExport.php) | Безопасный экспорт и аудит копии памяти Риты. |
| [`RitaMirrorFaultDrill.php`](RitaMirrorFaultDrill.php) | Воспроизводимые испытания отказами зеркала памяти Риты. |
| [`RitaMirrorJournal.php`](RitaMirrorJournal.php) | Журнал ревизий одной цели зеркала памяти Риты: дописываемый файл `journal.jsonl`. |
| [`RitaMirrorMask.php`](RitaMirrorMask.php) | Маскирование персональных и секретных данных в копиях памяти Риты. |
| [`RitaMirrorMetrics.php`](RitaMirrorMetrics.php) | Метрики зеркала памяти Риты: отставание реплики, время последней сверки и оценка точки |
| [`RitaMirrorMismatchReport.php`](RitaMirrorMismatchReport.php) | Разбор расхождений зеркала памяти Риты: для каждого объекта, найденного сверкой, |
| [`RitaMirrorPointRestore.php`](RitaMirrorPointRestore.php) | Восстановление зеркала памяти Риты на момент времени или на конкретную ревизию |
| [`RitaMirrorQuarantine.php`](RitaMirrorQuarantine.php) | Серверные правила конфликтов и карантина ревизий зеркала. |
| [`RitaMirrorQuorum.php`](RitaMirrorQuorum.php) | Несколько целей зеркала памяти Риты (до трёх) и кворум по большинству. |
| [`RitaMirrorRestore.php`](RitaMirrorRestore.php) | Серверный порт правил восстановления памяти: неделимый архив, проверка схемы, |
| [`RitaMirrorRestoreDrill.php`](RitaMirrorRestoreDrill.php) | Учения по восстановлению зеркала памяти Риты: копия текущей ревизии переносится в |
| [`RitaMirrorRetention.php`](RitaMirrorRetention.php) | Политика хранения ревизий зеркала памяти Риты и ротация старых копий. |
| [`RitaMirrorSampledVerify.php`](RitaMirrorSampledVerify.php) | Полная и выборочная сверка зеркала памяти Риты по manifest `rita-mirror/1` или |
| [`RitaMirrorScheduleTarget.php`](RitaMirrorScheduleTarget.php) | Минимальная цель расписания: снимок памяти и его сверка по manifest `rita-mirror/1`. |
| [`RitaMirrorScheduler.php`](RitaMirrorScheduler.php) | Расписание репликации и сверки памяти Риты: ограничение частоты, backpressure и |
| [`RitaMirrorSetTarget.php`](RitaMirrorSetTarget.php) | Набор объектов зеркала памяти Риты: manifest `rita-mirror-set/1` с перечнем объектов. |
| [`RitaMirrorStatus.php`](RitaMirrorStatus.php) | Состояние зеркала памяти и алгоритмов для панели: реплики, ревизии, проверки, ошибки и |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
