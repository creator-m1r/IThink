# Research 35 — Faithfulness of decision explanations, post-hoc rationalization and counterfactual validity

**Связь:** AL-AR04-336 — Evidence-Bound Decision Explanation Fidelity & Post-hoc Rationalization Audit.  
**Назначение:** научные основания для проверки того, соответствует ли позднее сформированное объяснение фактически сохранённым decision/trace records, и не приписывает ли оно системе причины, которые не подтверждены исходной историей.  
**Статус:** research-grounded engineering transfer. Исследования объяснимости моделей не доказывают, что архитектура IThink имеет доступ ко всем внутренним причинам собственного вычисления. Нельзя переносить модельные тесты на универсальное познание без отдельной валидации.

## 1. Atanasova et al. (2023) — Faithfulness Tests for Natural Language Explanations

**Источник:** Pepa Atanasova, Oana-Maria Camburu, Christina Lioma, Thomas Lukasiewicz, Jakob Grue Simonsen, Isabelle Augenstein. “Faithfulness Tests for Natural Language Explanations.” *Proceedings of ACL 2023*, Volume 2: Short Papers, pp. 283–294.  
ACL Anthology: https://aclanthology.org/2023.acl-short.25/  
DOI: https://doi.org/10.18653/v1/2023.acl-short.25

### Подтверждённое положение

Авторы исследуют faithfulness natural-language explanations и предлагают два тестовых направления:
- counterfactual input editing: добавлять или менять факторы, способные изменить предсказание, и проверять, отражает ли объяснение их влияние;
- reconstruction from stated reasons: восстанавливать вход из причин, названных в объяснении, и проверять, воспроизводится ли исходное предсказание.

Работа подчёркивает, что гладкое естественно-языковое объяснение может не отражать факторы, реально влияющие на модельный вывод.

### Перенос в IThink

- Каждая объяснительная причина должна ссылаться на contemporaneous decision/trace/evidence refs, если заявляется как фактическая причина.
- Если объяснение утверждает, что фактор был решающим, необходимо проверить его присутствие в исходном decision context и соответствующем следе.
- Воспроизводимость вывода из названных оснований — отдельный тест, а не автоматическое доказательство исторической причинности.
- Контрфактическая проверка должна маркироваться как новый аналитический эксперимент, а не как событие первоначального решения.

### Ограничения

Предложенные тесты изучались для natural-language explanations в ML-задачах. Они не гарантируют выявление всех скрытых причин, не доказывают причинную структуру реального мира и не дают универсального теста для символических, нейросимволических и человеческих решений.

## 2. Laugel et al. (2019) — The Dangers of Post-hoc Interpretability

**Источник:** Thibault Laugel, Marie-Jeanne Lesot, Christophe Marsala, Xavier Renard, Marcin Detyniecki. “The Dangers of Post-hoc Interpretability: Unjustified Counterfactual Explanations.” *Proceedings of IJCAI 2019*, pp. 2801–2807.  
https://www.ijcai.org/proceedings/2019/388  
DOI: https://doi.org/10.24963/ijcai.2019/388  
Preprint: https://arxiv.org/abs/1907.09294

### Подтверждённое положение

Постфактум сгенерированные counterfactual explanations могут описывать нереалистичные или не обоснованные данными варианты. Формальное изменение входа и изменение вывода модели не гарантируют, что изменённый вариант допустим в реальном data-generating process.

### Перенос в IThink

- Counterfactual branch обязан сохранять допустимость вмешательства, ограничения домена и доказательства правдоподобия.
- «Если бы X было иначе» не должно автоматически становиться утверждением о том, что X было причиной.
- Альтернативы должны различать наблюдённые, рассмотренные в момент решения, и созданные позже для анализа.
- Непроверенные counterfactuals остаются гипотезами/сценариями.

### Ограничения

Результаты относятся к изученным методам и наборам данных. Нельзя утверждать, что любой post-hoc counterfactual ложен или что все методы объяснения имеют одинаковые дефекты.

## 3. Siegel et al. (2024) — The Probabilities Also Matter

**Источник:** Noah Siegel, Oana-Maria Camburu, Nicolas Heess, Maria Perez-Ortiz. “The Probabilities Also Matter: A More Faithful Metric for Faithfulness of Free-Text Explanations in Large Language Models.” *Proceedings of ACL 2024*, Volume 2: Short Papers, pp. 530–546.  
https://aclanthology.org/2024.acl-short.49/  
DOI: https://doi.org/10.18653/v1/2024.acl-short.49

### Подтверждённое положение

Работа предлагает correlational counterfactual test (CCT), учитывающий изменение распределения вероятностей предсказаний при контрфактических изменениях факторов, упомянутых в объяснении. Авторы показывают, что связь упомянутых факторов с влиянием на предсказание меняется в зависимости от модели и задачи.

### Перенос в IThink

- Для стохастических/вероятностных компонентов можно хранить распределение исходов и delta, а не только бинарный flip.
- Величина sensitivity не равна исторической причинности.
- Результат теста должен быть привязан к модели, версии, prompt/context, intervention semantics и evaluation dataset.
- Объяснение должно различать фактическое влияние на вычисление и нормативную значимость фактора.

### Ограничения

CCT — оценочная методика для определённого класса модельных объяснений, а не универсальная причинная идентификация. Корреляция контрфактической чувствительности с названным фактором не доказывает, что фактор был единственной причиной решения.

## 4. Matton et al. (ICLR 2025) — Walk the Talk?

**Источник:** Katie Matton, Robert Osazuwa Ness, John Guttag, Emre Kiciman. “Walk the Talk? Measuring the Faithfulness of Large Language Model Explanations.” *ICLR 2025*.  
https://www.microsoft.com/en-us/research/publication/walk-the-talk-measuring-the-faithfulness-of-large-language-model-explanations/

### Подтверждённое положение

Работа предлагает оценивать соответствие между факторами, которые explanation представляет как влиятельные, и факторами, оказывающими влияние в модельных counterfactual experiments. Авторы сообщают о случаях, когда объяснения могут скрывать влияние определённых факторов или ошибочно приписывать влияние свидетельствам.

### Перенос в IThink

- Проверять не только наличие ссылок, но и совпадение роли ссылки с заявлением: input, consulted, decisive, supporting, contradicting, ignored, unavailable.
- Нельзя называть свидетельство «решающим», если trace фиксирует только его доступность или просмотр.
- Отсутствие следа о влиянии не доказывает отсутствия влияния; результат должен быть UNKNOWN, если наблюдаемость неполна.
- Faithfulness evaluation должна сохранять blind spots и уровень доступа к внутреннему вычислению.

### Ограничения

Это работа об измерении faithfulness LLM explanations в конкретных задачах и экспериментальных условиях. Она не предоставляет универсального доступа к скрытым состояниям и не подтверждает, что словесная chain-of-thought является точной записью вычисления.

## 5. W3C PROV Constraints — согласованность происхождения

**Источник:** W3C Recommendation, *Constraints of the PROV Data Model*, 30 April 2013.  
https://www.w3.org/TR/prov-constraints/

### Подтверждённое положение

PROV Constraints задаёт типовые, временные и ordering constraints для provenance instances. В частности, документ различает относительный порядок событий и временные метки; физические timestamp не используются как автоматическое доказательство event order. Проверка допустимости provenance позволяет обнаруживать несовместимые описания истории.

### Перенос в IThink

- Explanation claim должен быть привязан к существующей версии DecisionRecord/TraceEvent/EvidenceLink.
- Позднее созданное explanation artifact имеет собственную provenance и время создания, отличные от времени исходного решения.
- Нельзя добавлять ретроспективные причины в исходную decision history.
- Исправления и дополнения оформляются как новые версии/annotations с явным временем и авторством.

### Ограничения

PROV consistency не доказывает истинность source content, полноту наблюдения или корректность причинного вывода. AL-336 не создаёт и не изменяет canonical provenance graph.

## 6. Синтез и обязательные различения AL-336

| Понятие | Что означает | Что не означает |
|---|---|---|
| Historical trace fidelity | объяснение соответствует доступной исходной трассе | трасса содержит все внутренние причины |
| Evidence support | свидетельство поддерживает утверждение по declared relation | свидетельство фактически повлияло на выбор |
| Influence evidence | есть trace/controlled test о влиянии фактора | фактор — единственная причина |
| Plausibility | вариант согласуется с domain constraints/data | вариант исторически рассматривался |
| Counterfactual sensitivity | изменение фактора меняет вывод в тесте | историческая причинность |
| Verifiability | проверяющий может проверить основания | объяснение полностью faithful |
| Unknown | данных недостаточно | отсутствие влияния/события |

## 7. Инженерные правила

1. **No invented historical causes.** Не добавлять в историю решения причины, которых нет в contemporaneous records.
2. **No retrospective timestamp laundering.** Поздняя запись не становится ранним событием из-за narrative order.
3. **Access is not influence.** Просмотр свидетельства не доказывает, что оно повлияло на решение.
4. **Support is not influence.** Поддержка тезиса не доказывает фактическое влияние на выбор.
5. **Influence is not truth.** Фактор, повлиявший на модель, не обязательно был истинным или нормативно допустимым.
6. **Plausibility is not history.** Правдоподобная альтернатива не является рассмотренной альтернативой.
7. **Counterfactual is a new branch.** Поздний контрфактический анализ получает собственные refs и не меняет исходный DecisionRecord.
8. **Unknown is preserved.** Неполная наблюдаемость не превращается в отрицательное утверждение.
9. **Human approval is separate.** Проверка объяснения не означает одобрение исходного решения.
10. **Faithfulness and truth are separate.** Точная запись ошибочного решения остаётся точной записью ошибочного решения.

**Итог:** AL-336 проверяет, не выдаёт ли позднее объяснение за фактическую историю более сильные утверждения, чем позволяют contemporaneous records, provenance, dependency and counterfactual evidence.
