# AL-129 — исполняемый вертикальный срез: прогноз, расхождение, кандидат модели и governance

**Дата:** 2026-12-16  
**Версия отчёта:** 1.0  
**Статус:** локальный C++20 reference harness реализован и проверен; GitHub Actions run 767 для commit `f5e98b7` завершился success, включая структурный валидатор, CMake configure/build и CTest. Более поздние изменения затрагивали только документацию и проходят отдельные push runs.  
**Связи:** AL-15, AL-74, AL-75, AL-85, AL-86, AL-88, AL-108, AL-128, AL-129; runtime map 00BB; аудит 00BC.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Цель и точная область проверки

Создать первый исполняемый end-to-end фрагмент, который проверяет следующий ограниченный поток:

`Versioned Baseline Model → Forecast → Synthetic Observation → Residual → Parameter Candidate → Locked Holdout → Governance Gate → Active Model Unchanged/Versioned Admission`

Это **reference fixture**, а не production runtime и не полноценная реализация AL-129. Он проверяет совместимость нескольких критически важных принципов на одном детерминированном физическом примере.

Fixture намеренно не содержит:
- реального датчика, привода или физического объекта;
- идентификации неизвестного класса моделей;
- обучения нейросети;
- причинного вывода для произвольных данных;
- персистентной базы моделей;
- сетевого или межпроцессного обмена;
- полноценного механизма авторизации человека;
- доказательства человеческого мышления, сознания или AGI.

## 2. Реализация в репозитории

- `cpp/CMakeLists.txt` — корневая конфигурация C++20, target существующего `src/main.cpp`, CTest и подключение fixture.
- `cpp/experiments/al129_vertical_slice/CMakeLists.txt` — executable и тест CTest.
- `cpp/experiments/al129_vertical_slice/main.cpp` — реализация сценария и девяти проверок.
- `.github/workflows/validate.yml` — после структурного валидатора конфигурирует CMake, собирает C++ targets и запускает CTest.

Внешние библиотеки не требуются. Используются C++20 standard library, CMake и CTest.

## 3. Синтетическая физическая система

Рассматривается одномерное поступательное движение тела с:
- массой (m = 2,kg);
- положением (x), m;
- скоростью (v), m/s;
- внешней силой (F), N;
- длительностью шага (Delta t), s;
- вязким коэффициентом сопротивления (b), N·s/m.

Используется явно заданная дискретная модель semi-implicit Euler:

[
a_t = \frac{F_t-bv_t}{m}
]

[
v_{t+1}=v_t+a_t\Delta t
]

[
x_{t+1}=x_t+v_{t+1}\Delta t
]

Baseline model имеет (b=0). Синтетическая тестовая среда имеет (b=0.5,N\cdot s/m). Значение параметра среды заранее известно только автору fixture и используется для проверки правильности оценки; исполняемая процедура получает наблюдаемые переходы и обучающие примеры.

### Независимость расчётного пути

Функция прогноза `transition()` и генератор наблюдений `observe_synthetic_plant()` реализуют формулы в двух отдельных кодовых путях. Генератор наблюдений намеренно не вызывает функцию прогноза. Это снижает риск общей ошибки одного вызова, но не делает синтетическую среду независимым физическим измерением: обе реализации следуют одной заранее известной дискретной модели.

## 4. Обучающая и контрольная выборки

**Training:** четыре эпизода с ID `TRAIN-01`–`TRAIN-04`. Используются только для оценки параметра (b).

**Locked holdout:** три эпизода с ID `HOLDOUT-01`–`HOLDOUT-03`. Используются только после формирования кандидата для сравнения прогнозной ошибки baseline и candidate. Значения holdout не участвуют в оценке коэффициента.

Перед оценкой выполняется проверка непересечения ID training и holdout. Повторный ID блокирует построение кандидата. Это минимальная защита от очевидной утечки идентичных эпизодов; она не является универсальной проверкой зависимости между близкими/родственными наблюдениями, временной утечки, дубликатов с разными ID или provenance по исходным измерениям.

## 5. Оценка кандидата

После выбора гипотезы о вязком сопротивлении оценивается только параметр заранее выбранного семейства:

[
m\frac{\Delta v}{\Delta t}=F-bv
]

[
F-m\frac{\Delta v}{\Delta t}=bv
]

Для нескольких эпизодов применяется least-squares оценка через сумму (v_i(F_i-m\Delta v_i/\Delta t_i)) и сумму (v_i^2). Если скорости не возбуждают параметр (например, все (v_i=0)), процедура возвращает отказ: параметр не идентифицируется на данных.

Ключевое ограничение: fixture **не открывает** новый физический механизм автоматически. Гипотеза «вязкое сопротивление» уже задана сценарием; программа оценивает коэффициент в выбранной модели. Это проверяет параметрическую коррекцию внутри заданного класса, а не discovery неизвестной структуры мира.

## 6. Результат локального запуска

Среда проверки:
- GCC 14.2.0;
- CMake 3.31.6;
- C++20;
- GCC 14.2.0 Release configuration;
- Clang 17.0.0 direct compilation with AddressSanitizer and UndefinedBehaviorSanitizer;
- CTest.

Команды из корня репозитория:

```bash
cmake -S cpp -B build/ithink-cpp -DCMAKE_BUILD_TYPE=Release
cmake --build build/ithink-cpp --parallel
ctest --test-dir build/ithink-cpp --output-on-failure
```

Локальный прогон полной CMake-структуры (runtime target + AL-129 fixture) завершился успешно: конфигурация, компиляция двух targets и CTest — PASS. Сам CTest обнаружил один зарегистрированный integration test, который внутри запускает девять детерминированных проверок. Дополнительно fixture напрямую скомпилирована Clang 17.0.0 с AddressSanitizer и UndefinedBehaviorSanitizer; запуск прошёл без диагностик sanitizer, 9/9 проверок PASS.

Ожидаемый и фактически полученный вывод fixture:

```text
Contract, leakage and governance tests: PASS (9/9)
IThink AL-129 vertical slice — deterministic synthetic experiment
Active model: baseline-v1, mass=2.000000 kg, damping=0.000000 N*s/m
Training episodes: 4; locked holdout episodes: 3
Residuals (observed - forecast):
  TRAIN-01: dx=-0.250000 m, dv=-0.250000 m/s
  TRAIN-02: dx=-0.125000 m, dv=-0.250000 m/s
  TRAIN-03: dx=-0.046875 m, dv=-0.187500 m/s
  TRAIN-04: dx=-0.040000 m, dv=-0.200000 m/s
Candidate: AL129-CANDIDATE-001, proposed damping=0.500000 N*s/m
Holdout MAE velocity: baseline=0.218750, candidate=0.000000 m/s
Holdout gate: PASS
Governance: PENDING; active model changed=no
Scope: synthetic deterministic plant; no physical measurements; no generalization claim.
Vertical slice: PASS
```

## 7. Девять обязательных проверок

1. **Invalid action duration:** нулевая длительность шага отклоняется.
2. **Forecast/outcome mismatch:** разные episode ID не сравниваются.
3. **Non-identifiable parameter:** нулевая скорость без возбуждения не используется для оценки сопротивления.
4. **Train/holdout overlap:** одинаковые ID в двух наборах блокируют candidate generation.
5. **Stale candidate parent:** candidate, построенный от старой версии модели, не принимается.
6. **Failed holdout:** даже явное approval не допускает candidate, который не прошёл holdout gate.
7. **Governance denied:** отказ не изменяет active model.
8. **Governance pending:** отсутствие решения не изменяет active model.
9. **Explicit approval:** только явный тестовый статус APPROVED для прошедшего holdout кандидата создаёт новую версию модели.

Дополнительно `ForecastRecord` имеет const-поля и compile-time assertion, запрещающий copy assignment после создания записи.

## 8. Интерпретация результатов

Для этого синтетического сценария:
- baseline velocity MAE на holdout: (0.218750,m/s);
- candidate velocity MAE на holdout: (0.000000,m/s);
- оценка (b): (0.500000,N\cdot s/m);
- pending governance оставляет active model `baseline-v1` без изменения.

Нулевой holdout error здесь ожидаем из-за точно совпадающих синтетических предпосылок, известного параметрического семейства, одинаковой дискретной схемы и отсутствия шума. Это не означает нулевую ошибку в реальной механике, не доказывает переносимость и не является независимым подтверждением универсального качества алгоритма.

## 9. Научные и методологические основания

1. Schelter, S., Guha, S., Grafberger, S. (2024). *Automated Provenance-Based Screening of ML Data Preparation Pipelines*. Datenbank-Spektrum, 24, 187–196. DOI: https://doi.org/10.1007/s13222-024-00483-4. Работа описывает использование record-level provenance для проверки корректности data preparation и обнаружения train/test leakage, включая включение проверок в CI. Источник обосновывает важность provenance и контроля изоляции выборок, но не задаёт физическую модель IThink.
2. Joeres, R., Blumenthal, D. B., Kalinina, O. V. (2025). *Data splitting to avoid information leakage with DataSAIL*. Nature Communications, 16, 3337. DOI: https://doi.org/10.1038/s41467-025-58606-8. Работа показывает, что случайного разделения может быть недостаточно при структурной зависимости данных; проверка должна соответствовать intended use и независимости объектов. Это подчёркивает, что ID-disjointness в данной fixture — лишь минимальный барьер.
3. scikit-learn contributors. *Common pitfalls and recommended practices: data leakage*. https://scikit-learn.org/stable/common_pitfalls.html. Документация указывает, что test data не должны влиять на fitting или выбор модели. Использовано как практическое правило для separation of candidate fitting and locked holdout evaluation.
4. Kapoor, S. & Narayanan, A. (2023). *Leakage and the reproducibility crisis in machine-learning-based science*. Patterns / source record: https://pmc.ncbi.nlm.nih.gov/articles/PMC10499856/. Обсуждает формы leakage при сборе данных, preprocessing, моделировании и оценке, включая временную и зависимую выборки. Библиографические поля перед публикационным цитированием следует сверять с издательской записью.

## 10. Что реализовано и чего пока нет

**Реализовано и локально проверено:**
- C++20 executable reference fixture;
- явные state/action/model/forecast/outcome/residual/candidate records;
- immutable forecast value record;
- независимый кодовый путь синтетической среды;
- parameter estimate для заранее выбранного damping model;
- disjoint ID check для train/holdout;
- locked holdout evaluation;
- version compatibility gate;
- явный pending/denied/approved governance state;
- девять детерминированных проверок;
- корневая CMake-сборка существующего runtime target и fixture;
- GitHub Actions steps для сборки и CTest.

**Не реализовано/не доказано:**
- production model registry и durable storage;
- cryptographic hashes и полноценный provenance DAG;
- измерение реального механизма и независимая физическая проверка;
- noise/uncertainty propagation и state estimation;
- confidence intervals и статистическая мощность;
- проверка нескольких конкурирующих структурных гипотез;
- автоматический search новых физических механизмов;
- temporal/group/source dependence leakage checks;
- аппаратная portability matrix;
- runtime интеграция с AL-15, AL-74/75, AL-85/86, AL-88, AL-108 и AL-128;
- human approval UI / access control;
- CI run 767: success на commit `f5e98b7acc3b1c0d34f1db1fc8b93f0b7c907049`; все шаги structural validation, CMake configure, C++ build и CTest завершились success. [Workflow run 767](https://github.com/creator-m1r/IThink/actions/runs/49726484309).

## 11. Следующие эксперименты

- **EXP-129-VS-01:** независимое повторение сборки и CTest на GitHub Actions.
- **EXP-129-VS-02:** [выполнено частично] Clang 17.0.0 + AddressSanitizer/UndefinedBehaviorSanitizer и GCC 14.2.0 прошли fixture; сравнение полного набора платформенных expected outputs ещё не выполнено.
- **EXP-129-VS-03:** шум наблюдений и оценка uncertainty; кандидат не должен выдавать ложную точность.
- **EXP-129-VS-04:** близкие, но разные ID одного исходного эпизода; проверка provenance-level leakage.
- **EXP-129-VS-05:** временное разделение train/holdout для последовательных измерений.
- **EXP-129-VS-06:** сравнение damping hypothesis с альтернативами (constant force bias, mass mismatch, time-step mismatch).
- **EXP-129-VS-07:** OOD holdout с другим диапазоном скоростей/сил.
- **EXP-129-VS-08:** rollback и конфликт версии active model после создания candidate.
- **EXP-129-VS-09:** сериализация/десериализация и проверка schema version.
- **EXP-129-VS-10:** replay из immutable source records без чтения исходного процесса памяти.

## 12. Уровень зрелости и вывод

Спецификация AL-129 остаётся L1. Созданный код — ограниченный исполняемый reference fixture, который проверяет конкретный синтетический сценарий. Наличие работающей fixture не повышает автоматически зрелость всей AL-129, AL-128 или IThink runtime.

**Итог:** первый вертикальный срез построен и локально прошёл компиляцию и тесты. Теперь у нас есть воспроизводимая основа, на которой можно последовательно расширять provenance, неопределённость, конкуренцию гипотез и реальные физические данные, не смешивая тестовый пример с доказанным общим интеллектом.
