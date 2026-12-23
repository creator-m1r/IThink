# Эпистемическая калибровка и защита от ложной точности

**Отдел:** FrontalLobe (оценка уверенности и суждение).  
**Код:** [`EpistemicCalibrationEngine.php`](../../../AGI_php/src/Brain/FrontalLobe/EpistemicCalibrationEngine.php).  
**Процедура runtime:** `frontal.epistemic_calibrate` версии `1.0.0`.  
**Источник переноса:** [`RitaEpistemicCalib.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/decision/evaluate/RitaEpistemicCalib.php).  
**Тест:** `php AGI_php/tests/calibration_and_decision_capabilities.php`.

## Назначение

Двумерная оценка утверждения `(s, c)` по независимым семействам источников:
- `s` — взвешенная доля поддержки среди семейств (внутри семейства свидетельства усредняются и дают один голос);
- `c = n / (n + k)`, где `n` — суммарный вес (максимальное доверие) семейств, `k` — параметр.

Реализованы пересмотр двух оценок без двойного счёта одного семейства, цепочка вывода с затуханием, интервалы входов, распространение неопределённости через функцию (углы гиперкуба и середины для малого числа входов), честная запись числа по разбросу и обнаружение ложной точности. Класс только считает и не пишет в память и мир.

## Параметры

По умолчанию: `k=1.0`, `chain_decay=0.9`, `rel_known=0.01`, `rel_derived=0.05`, `rel_assumed=0.3`, `rel_hypothesis=0.5`, `interval_rel=0.05`, `digits_max=6`, `confident_c=0.6`, `strong_s=0.8`. Переопределяются явным массивом `params` (числа; имена могут быть расширены вызывающим кодом).

## Операции

### `truth(array $evidence, array $sourceFamilies = []): array`

Свидетельство: `{family?, source?, sign?, strength?, weight?}`.
1. Семейство: `family`, иначе `familyOf(source)`; пустое → `unknown`.
2. Сила: `strength` (зажимается в `0..1`), иначе `sign > 0 ? 1.0 : 0.0`.
3. Вес: `weight` (зажимается в `0..1`); вес `<= 0` пропускается.
4. В семействе: `sum += w * strength`, `w += w`, `wmax = max(wmax, w)`, `count++`.
5. Семейный голос: `s_f = sum / w`, вес голоса `wmax`; семейства сортируются по имени.
6. Итог: `n = Σ wmax`; `s = Σ(wmax * s_f) / n` (при `n=0` → `0.5`); `c = n/(n+k)`; значения округляются до 4 знаков; `label(s,c)`.

`familyOf(source, sourceFamilies)`: префиксы из `sourceFamilies` сортируются по длине убыванию, затем по строке; первое совпадение `str_starts_with`. Иначе снимается один известный префикс `verdict:|probe:|eval:|mask:`; для `world:` возвращается сегмент до `/`, иначе сегмент до `:`.

### `revise(array $a, array $b): array`

Если множества ключей `families` пересекаются и оба не пусты: `overlap=true`, выбирается оценка с большей `c` (при равенстве — `a`), `families = array_replace(b.families, a.families)`, `n = best.n ?? count(best.c)`.

Иначе: `n = n_a + n_b` (где `n_i = assessment.n ?? count(c_i)`), `s = (n_a*s_a + n_b*s_b) / n` (при `n=0` → `0.5`), `c = n/(n+k)`, `families = a.families + b.families` (PHP union), `overlap=false`.

### `chain(array $links): array`

Для каждого звена `{id?, s?, c?}`: `s *= clamp(s)`, `c *= clamp(c)`; слабейшее звено — первое с минимальным `c` (`weakest`). Затем `c *= chain_decay^(N-1)`. Возвращает `s, c, n=count(c), length, weakest, label`; пустая цепочка — `unknown`.

### `label(float $s, float $c): string`

`c < 1e-9` → `unknown`. Если `c >= confident_c`: `s >= strong_s` → `established`, `s <= 1-strong_s` → `refuted`, иначе `contested`. Если `c < confident_c`: `s >= strong_s` → `plausible`, `s <= 1-strong_s` → `doubtful`, иначе `open`.

### `interval(array $item): array`

- Если заданы `min` и `max`: упорядочить, `mid = value ?? (lo+hi)/2`.
- Иначе `v = value ?? 0`, относительный разброс `rel` из `item.rel` или `rel_<status>` (по умолчанию `rel_assumed`), `d = |v| * max(0,rel)`, интервал `[v-d, v, v+d]`.

### `propagate(callable $f, array $inputs, string $prefer = 'max'): array`

1. Не более `MAX_INPUTS = 10` входов; каждый вход → интервал `[lo, mid, hi]`.
2. `center = f(mid)`.
3. Узлы: при числе входов `<= GRID_INPUTS = 5` для каждого входа берутся `lo, mid, (lo+hi)/2, hi` (уникально), иначе только `lo, hi`; перебираются все комбинации, нечисловые результаты игнорируются.
4. `min`, `max` по узлам; `swing[name] = |f(name→hi) - f(name→lo)|` при остальных на середине; сортировка по убыванию; `dominant` — первый ключ.
5. `rel = |center|>1e-12 ? (max-min)/(2*|center|) : (max-min>0 ? 1 : 0)`; `conservative = prefer==='min' ? min : max`; добавляются поля `honest(center, min, max)`.
6. `propagate` принимает PHP-callable и намеренно не экспортируется через JSON-процедуру runtime.

### `honest(float $value, float $lo, float $hi): array`

- Нулевой/микроскопический разброс (`half<=0` или `rel<1e-12`): `digits=digits_max`, точное форматирование, `exact=true`.
- `rel > interval_rel`: `digits=2`, обе границы округляются до 2 значащих цифр и выводятся с общим шагом записи через тире `–` (`4,9–7,3`).
- Иначе число значащих цифр — по разбросу (не больше `digits_max`, не меньше 1); `exact=false`.
- Формат чисел — десятичная запятая.

### `falsePrecision(string $text, float $rel): array`

При `rel <= 0` — `[]`. Допустимое число значащих цифр: `rel > interval_rel ? 2 : max(1, min(digits_max, ceil(-log10(rel))))`. Регулярное выражение находит числа; значащие цифры — цифры без ведущих нулей, для целых без разделителя — без хвостовых нулей (чтобы «5500» не считалось четырьмя значащими). Возвращает список `{number, digits, allowed}` для превышений.

## Процедура runtime

`frontal.epistemic_calibrate`: вход `{operation, params?, ...}`; `operation` ∈ `truth`, `revise`, `chain`, `interval`, `honest`, `false_precision`; результат в `output.result`. Неизвестная операция и неверные входы → `InvalidArgumentException`.

## Ошибки и ограничения

- Некорректные параметры/операция/входы → `InvalidArgumentException`.
- Калибровка — кандидатная оценка по явным свидетельствам; она не доказывает истинность и не разрешает действие.
- Вход не мутируется; результат детерминирован.
