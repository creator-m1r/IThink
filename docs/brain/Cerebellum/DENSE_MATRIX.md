# Плотная матрица: Холецкий, QR, Рэлей и первая частота

**Отдел:** Cerebellum (точное процедурное исполнение).  
**Код:** [`DenseMatrix.php`](../../../AGI_php/src/Brain/Cerebellum/DenseMatrix.php).  
**Процедура runtime:** `cerebellum.dense_matrix` версии `1.0.0`.  
**Источник переноса:** [`RitaDenseMatrix.php`](../../../AGI_php/knowledge/source_snapshot/source/brain/competences/engineering/solvers/RitaDenseMatrix.php).  
**Тест:** `php AGI_php/tests/engineering_core_capabilities.php`.

## Назначение

Плотная квадратная матрица в одном `SplFixedArray` (`[i·N+j]`) — общее линейно-алгебраическое ядро инженерных решателей: сборка, матрично-векторные и матрично-матричные произведения, главная подматрица, разложение Холецкого с детектором механизма, QR Хаусхолдера, обратная итерация с отношением Рэлея для первой собственной частоты.

## Состав класса

- Создание: `zeros`, `identity`, `diagonal`, `fromRows` (несовпадение размера строки → `InvalidArgumentException('matrix.shape')`).
- Доступ: `size`, `get`, `set`, `add`, `copy`, `diagonalValues`, `rowNorm`, `maxAbs`, `toRows`.
- Операции: `matVec`, `mul`, `subarray` (главная подматрица по списку индексов).
- Решатели: `cholesky`, `choleskySolve`, `solveSymmetric`, `qr`, `qrSolve`, `rayleighQuotient`, `firstFrequency`.

## Алгоритм

1. **Холецкий** `A=L·Lᵀ`: на шаге `i` сравнивает диагональный остаток с `tol·max(1, rowNorm(i))` (по умолчанию `TOL=1e-12`). Если остаток `<=` порога — возвращает `{ok:false, L:null, bad:i}` без деления на ноль. Иначе `L_ii=sqrt(sum)`, `L_ij=sum/L_jj`.
2. **Решение** `L·Lᵀ·x=b`: прямая и обратная подстановка.
3. **`solveSymmetric`**: `cholesky`, при отказе `{ok:false, x:[], bad}`, иначе `{ok:true, x, bad:null}`.
4. **QR** Хаусхолдера: `Q` ортогональна, `R` верхнетреугольна, нижний треугольник `R` обнуляется. Для нулевого столбца преобразование пропускается.
5. **`qrSolve`**: `x` из `R·x=Qᵀ·b`; при `|R_ii|<1e-300` → `null`.
6. **`rayleighQuotient`**: `(xᵀKx)/(xᵀMx)`; нулевой знаменатель → `false`.
7. **`firstFrequency`**: Холецкий `K` (при механизме `ok:false, bad`), затем обратная итерация `K·z=M·x`, нормировка по массе `zᵀMz=1`, сходимость `|new−lambda| <= tol·max(1,|new|)`, `maxIter=200`. Начальный вектор по умолчанию детерминированный (LCG, seed `0x2545F491`, множитель `1103515245`, приращение `12345`, маска `0x7FFFFFFF`). Возвращает `{ok, frequency, eigenvalue, vector, iterations, converged, bad}`; `frequency=sqrt(lambda)/(2π)`.

## Чистая обёртка

`DenseMatrix::analyze(array $input)` — приватный конструктор сохранён; операции: `solve_symmetric`, `cholesky`, `qr`, `qr_solve`, `first_frequency`, `rayleigh_quotient`, `matvec`, `mul`, `subarray`, `to_rows`. Возвращает `{format:'ithink-dense-matrix/1', operation, result, sql_used:false, input_mutated:false}`. Результаты отказа (механизм/сингулярность) передаются полями `ok`/`bad`/`null`, а не исключениями.

## Ограничения

- Все величины в единицах вызывающей стороны; перевод единиц не выполняется.
- `solve`/`qr` рассчитаны на квадратные матрицы; переопределённая система решается только в объёме `n×n`.
- `firstFrequency` возвращает первую частоту обратной итерацией; гарантия сходимости для произвольного спектра не заявляется.
