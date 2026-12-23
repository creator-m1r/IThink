# Research 14 — вычислительная среда, provenance и независимое воспроизведение

**Связанный алгоритм:** AL-186.  
**Дата обращения:** 2026-12-22.  
**Назначение:** обосновать фиксацию точных вычислительных входов, среды, запуска и повторного запуска, а также разделение provenance, integrity и воспроизводимости.

## 1. Workflow Run RO-Crate

**Источник:** Leo et al. (2024), *Recording provenance of workflow runs with RO-Crate*, PLOS ONE 19(9), e0309210.  
URL: https://pmc.ncbi.nlm.nih.gov/articles/PMC11386446/  
Дополнительный профиль: https://www.researchobject.org/workflow-run-crate/

Работа описывает Workflow Run RO-Crate как расширение RO-Crate и Schema.org для фиксации provenance выполнения вычислительного workflow на разных уровнях детализации. Модель связывает план workflow, его исполнение и связанные объекты (inputs, outputs, code и другие ресурсы). Публикация сообщает о реализации в нескольких workflow systems и рассматривает interoperability.

**Значение для IThink:** AL-186 должен описывать не только программный стек, но и конкретные execution activities с точными входами, выходами, планом и фактом исполнения. Workflow Run RO-Crate — ориентир для совместимости, но AL-186 не заявляет автоматическое соответствие профилю.

## 2. W3C PROV-DM / PROV-O

**Источники:**
- PROV-DM: https://www.w3.org/TR/prov-dm/
- PROV-O: https://www.w3.org/TR/prov-o/
- PROV Primer: https://www.w3.org/TR/prov-primer/

W3C PROV разделяет Entity, Activity и Agent и описывает отношения использования, генерации, derivation и ответственности. Эта модель позволяет не смешивать неизменяемые входные/выходные сущности с действиями, которые их потребляют и создают.

**Решения AL-186:**
- входные данные, workflow definition, environment manifest и выходы — сущности;
- первоначальный запуск и replay — разные activities;
- исполнитель/runner и ответственный оператор — agents, если они идентифицированы;
- каждый выход связывается с activity, которая его сгенерировала;
- provenance самого provenance сохраняется как отдельное evidence.

**Ограничение:** PROV-модель описывает отношения происхождения, но сама по себе не удостоверяет истинность утверждений о событиях и не обеспечивает независимость исполнителя.

## 3. SLSA Build Provenance

**Источник:** SLSA Provenance v1.2.  
URL: https://slsa.dev/spec/v1.2/build-provenance

SLSA описывает attestation о том, какой builder произвёл артефакт, через какую build definition, с какими внешними параметрами и resolved dependencies. В частности, provenance различает параметры вызова и артефакты-зависимости, а выходные объекты идентифицируются digest.

**Решения AL-186:**
- фиксировать resolved dependencies с immutable digest, когда доступно;
- различать заявленные параметры и фактически разрешённые dependency objects;
- записывать builder/runner identity и конкретную invocation;
- использовать SLSA как форматный ориентир для build-подзадач.

**Ограничение:** SLSA Build Provenance — не универсальная схема для произвольного научного эксперимента и не доказательство независимого повторения. AL-186 не заявляет уровень SLSA и не считает неподписанный JSON attestation доверенным.

## 4. Reproducible Builds

**Источники:**
- Reproducible Builds — timestamps: https://reproducible-builds.org/docs/timestamps/
- Reproducible Builds — environment variations: https://reproducible-builds.org/docs/env-variations/
- Maven reproducible builds guide: https://maven.apache.org/guides/mini/guide-reproducible-builds.html

Практика reproducible builds показывает, что временные метки, filesystem metadata, architecture, locale, пути сборки и переменные окружения способны менять результат даже при одном исходном коде. Проект Reproducible Builds описывает `SOURCE_DATE_EPOCH` как способ управлять частью временной недетерминированности; он не устраняет все причины расхождения.

Maven описывает воспроизводимую сборку как независимое получение побайтно идентичных артефактов из одинаковых исходников, среды и инструкций.

**Решения AL-186:**
- фиксировать системные переменные, timezone, locale, timestamps, working directory и filesystem-related inputs, когда они влияют на результат;
- фиксировать исходный commit/tree и состояние незакоммиченных изменений;
- различать точное воспроизведение артефакта и научное воспроизведение результата;
- сохранять известные источники nondeterminism и не нормализовать их без явного правила.

**Ограничение:** воспроизводимая сборка бинарного пакета уже, чем воспроизведение научного workflow, измерения или вывода модели.

## 5. Научная неопределённость и сравнение

**Источник для дальнейшей методической работы:** NIST/SEMATECH e-Handbook of Statistical Methods, разделы measurement process characterization и uncertainty; https://www.itl.nist.gov/div898/handbook/

Сравнение двух численных результатов не должно ограничиваться абсолютной разностью. Нужны единицы, измерительная модель, неопределённость, корреляция измерений и заранее заданные критерии. Формула нормированного расхождения может быть полезна для независимых величин при корректных предпосылках, но не является универсальной для всех дисциплин.

**Решение AL-186:** каждый comparator profile объявляет метрики, units, tolerances, uncertainty model, обработку отсутствующих значений и критерии до повторного запуска. Если обоснованная неопределённость неизвестна, нельзя выдумывать допуск или объявлять результат совпавшим «в пределах погрешности».

## 6. Разделение понятий

| Понятие | Проверяемый вопрос | Тип свидетельства |
|---|---|---|
| Fixity | Не изменились ли байты файла? | digest + byte length |
| Provenance | Какие сущности и действия привели к объекту? | event/activity/entity graph |
| Environment capture | Какие условия были зафиксированы и откуда известно каждое значение? | environment manifest + field evidence |
| Execution | Был ли зарегистрирован запуск и что он сделал? | execution record + logs |
| Re-execution | Была ли выполнена отдельная попытка? | replay record |
| Reproducibility | Выполнены ли заранее заданные критерии сравнения? | comparator report + independence assessment |
| Scientific validity | Поддерживает ли эксперимент интерпретацию/гипотезу? | отдельный научный review |

## 7. Ограничения источников и вывод

Эти источники не дают универсального инструмента, который автоматически доказывает воспроизводимость любых вычислительных и физических экспериментов. SLSA сфокусирован на provenance сборки, Reproducible Builds — на идентичности сборочных артефактов, W3C PROV — на модели происхождения, Workflow Run RO-Crate — на упаковке provenance workflow. IThink должен использовать их как совместимые основания, сохраняя собственную предметную схему и явно обозначая границы соответствия.
