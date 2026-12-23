# Решения и оценка

Слой D-486m: методы выбора и принятия решений и методы оценки — в одном месте, над рассуждением и под навыками,
портами и ядром. Им пользуется универсальный планировщик (`core/think/plan/RitaThinkPlanTask`): шаги «рассчитать»,
«сверить», «свести» и итог задачи. Старые пути подключения (`core/conscious/*`, `reasoning/*`,
`competences/engineering/council/*`) оставлены переходниками на один `require_once`.

| Файл | Что решает | Пишет в знания | Входы |
| --- | --- | --- | --- |
| [`RitaJudge.php`](RitaJudge.php) | Общий судья: все применимые оценщики (данные `plan.judge`) → двумерная уверенность (s, c) по независимым свидетельствам → решение по полномочиям A0…A4 и ожидаемой потере: ответить, спросить, проверить опытом, остановиться ради безопасности | — | judge, word |
| [`evaluate/RitaEpistemicCalib.php`](evaluate/RitaEpistemicCalib.php) | Двумерная уверенность PLN (s, c) по независимым семействам источников, пересмотр, цепочки, слово уверенности | — | truth, truthOf, revise, chain, label |
| [`evaluate/RitaSelfCalibration.php`](evaluate/RitaSelfCalibration.php) | Надёжность по классам задач из опыта: решено сразу, после ремонта, отказ, исправлено человеком | `rita_self_calibration` (свои счётчики) | bump, stats, reliability |
| [`evaluate/RitaVerifyClaim.php`](evaluate/RitaVerifyClaim.php) | Сверка утверждения с картиной мира: роды и несовместимость, численные меры, фазовые переходы, законы | — | verify, run, make |
| [`evaluate/RitaQuality.php`](evaluate/RitaQuality.php) | Сравнение результатов одного эталона по случаям: успех не скрывает регрессию | — | normalize, compare |
| [`choose/RitaDecisionAuthority.php`](choose/RitaDecisionAuthority.php) | Полномочия A0…A4, ожидаемая потеря, ценность проверочного опыта, выбор «стоп / спросить / опыт / действовать», журнал решений | `rita_decision_log` | classify, risk, eviLab, choose, record |
| [`choose/RitaInnerCouncil.php`](choose/RitaInnerCouncil.php) | Внутренний совет четырёх ролей (изобретатель, прочнист, технолог, инспектор безопасности) с правом вето | — | rules, review, rank |
| [`choose/RitaImpasseResolver.php`](choose/RitaImpasseResolver.php) | Тупик → подцель → стратегия из данных, закрепление рецепта | `rita_subgoal`, `rita_learned_recipe` | strategy, raise, attempt, resolve, chunk, reuse |
| [`choose/RitaLabDirector.php`](choose/RitaLabDirector.php) | План факторного опыта (углы гиперкуба, латинский гиперкуб), отбор лучшего и недоминируемых | `rita_lab_plan` | corners, lhs, evaluate, boxBehnken, fitQuadratic, plan, record |
| [`methods/RitaMethodLibrary.php`](methods/RitaMethodLibrary.php) | Библиотека методов `rita_method`: выбор по предусловиям и цене, расчёт, проверка диапазона, чего не хватает | — | select, run, quantities |
| [`methods/RitaMethodDeterminize.php`](methods/RitaMethodDeterminize.php) | Детерминирование: формула из ответа модели → выражение → величины и константы → проверка размерности → исправление или отказ → расчёт | — | run, equations, normalize, meanings, pretty |
