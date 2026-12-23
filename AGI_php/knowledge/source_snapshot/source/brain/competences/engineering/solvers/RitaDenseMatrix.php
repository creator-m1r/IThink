<?php
declare(strict_types=1);

/**
 * Плотная квадратная матрица двойной точности в плоском массиве — общее линейное ядро инженерных
 * решателей (ai-engineer/11, строка 29; ai-engineer/21, раздел 5).
 *
 * Числа хранятся в одном `SplFixedArray` длиной N·N с доступом `[i·N + j]`, а не во вложенных массивах
 * PHP: расход памяти падает в разы, а Холецкий идёт одним плоским проходом. Класс держит четыре
 * алгоритма, которые нужны рамам и балкам:
 *
 * 1. Плоские матрицы: сборка, сложение, умножение на вектор, главная подматрица по списку индексов.
 * 2. Разложение Холецкого K = L·Lᵀ **с детектором механизма**: если на шаге k диагональ не больше
 *    `tol` от нормы своей строки до исключения, матрица не положительно определена — это незакреплённое
 *    движение. Деления на ноль нет, возвращается индекс негодной степени свободы. Порог безразмерный
 *    (норма и диагональ одной размерности), поэтому не смешивает Н/мм переноса и Н·мм поворота (L-236).
 * 3. QR по отражениям Хаусхолдера — устойчивое решение переопределённых систем (наименьшие квадраты).
 * 4. Метод обратных итераций и частное Рэлея — первая собственная частота f₁ по (K, M).
 *
 * Единицы не вводит: всё в единицах вызвавшего решателя (мм, Н, МПа). Ошибки — кодами в структуре ответа.
 */
final class RitaDenseMatrix
{
    public const TOL = 1e-12;

    /** @var \SplFixedArray Данные в плоском виде [i·N + j]. */
    private \SplFixedArray $data;
    private int $n;

    private function __construct(int $n)
    {
        $this->n = $n;
        $this->data = new \SplFixedArray($n * $n);
        $cells = $n * $n;
        for ($k = 0; $k < $cells; $k++) $this->data[$k] = 0.0;
    }

    /** Нулевая матрица N×N. */
    public static function zeros(int $n): self
    {
        if ($n < 0) $n = 0;
        return new self($n);
    }

    /** Единичная матрица N×N. */
    public static function identity(int $n): self
    {
        $m = self::zeros($n);
        for ($i = 0; $i < $n; $i++) $m->set($i, $i, 1.0);
        return $m;
    }

    /** Диагональная матрица из списка значений. */
    public static function diagonal(array $values): self
    {
        $m = self::zeros(count($values));
        $i = 0;
        foreach ($values as $v) {
            $m->set($i, $i, (float)$v);
            $i++;
        }
        return $m;
    }

    /** Матрица из вложенных строк; строки должны быть квадратными и одинаковой длины. */
    public static function fromRows(array $rows): self
    {
        $n = count($rows);
        $m = self::zeros($n);
        for ($i = 0; $i < $n; $i++) {
            $row = array_values($rows[$i]);
            if (count($row) !== $n) throw new \InvalidArgumentException('matrix.shape');
            for ($j = 0; $j < $n; $j++) $m->set($i, $j, (float)$row[$j]);
        }
        return $m;
    }

    public function size(): int
    {
        return $this->n;
    }

    public function get(int $i, int $j): float
    {
        return $this->data[$i * $this->n + $j];
    }

    public function set(int $i, int $j, float $value): void
    {
        $this->data[$i * $this->n + $j] = $value;
    }

    public function add(int $i, int $j, float $value): void
    {
        $this->data[$i * $this->n + $j] += $value;
    }

    public function copy(): self
    {
        $m = new self($this->n);
        for ($k = 0, $cells = $this->n * $this->n; $k < $cells; $k++) $m->data[$k] = $this->data[$k];
        return $m;
    }

    /** Вектор диагонали. */
    public function diagonalValues(): array
    {
        $out = [];
        for ($i = 0; $i < $this->n; $i++) $out[] = $this->get($i, $i);
        return $out;
    }

    /** Наибольший по модулю элемент строки i — масштаб жёсткости этой степени свободы. */
    public function rowNorm(int $i): float
    {
        $norm = 0.0;
        $base = $i * $this->n;
        for ($j = 0; $j < $this->n; $j++) {
            $v = abs($this->data[$base + $j]);
            if ($v > $norm) $norm = $v;
        }
        return $norm;
    }

    /** Наибольший по модулю элемент всей матрицы. */
    public function maxAbs(): float
    {
        $m = 0.0;
        for ($k = 0, $cells = $this->n * $this->n; $k < $cells; $k++) {
            $v = abs($this->data[$k]);
            if ($v > $m) $m = $v;
        }
        return $m;
    }

    /** Строки — для тестов и печати. */
    public function toRows(): array
    {
        $out = [];
        for ($i = 0; $i < $this->n; $i++) {
            $row = [];
            for ($j = 0; $j < $this->n; $j++) $row[] = $this->get($i, $j);
            $out[] = $row;
        }
        return $out;
    }

    /** Умножение на вектор: M·x. */
    public function matVec(array $x): array
    {
        $out = array_fill(0, $this->n, 0.0);
        for ($i = 0; $i < $this->n; $i++) {
            $base = $i * $this->n;
            $sum = 0.0;
            for ($j = 0; $j < $this->n; $j++) $sum += $this->data[$base + $j] * $x[$j];
            $out[$i] = $sum;
        }
        return $out;
    }

    /** Умножение матриц: this·b. */
    public function mul(self $b): self
    {
        $m = self::zeros($this->n);
        for ($i = 0; $i < $this->n; $i++) {
            for ($k = 0; $k < $this->n; $k++) {
                $a = $this->get($i, $k);
                if ($a == 0.0) continue;
                for ($j = 0; $j < $this->n; $j++) $m->add($i, $j, $a * $b->get($k, $j));
            }
        }
        return $m;
    }

    /** Главная подматрица по списку индексов (для исключения закреплённых степеней свободы). */
    public function subarray(array $indices): self
    {
        $indices = array_values($indices);
        $m = self::zeros(count($indices));
        foreach ($indices as $a => $ia) {
            foreach ($indices as $b => $ib) $m->set($a, $b, $this->get((int)$ia, (int)$ib));
        }
        return $m;
    }

    /**
     * Разложение Холецкого this = L·Lᵀ для симметричной положительно определённой матрицы.
     *
     * Детектор механизма: диагональ `sum` на шаге i сравнивается с `tol`, умноженным на норму своей
     * строки исходной матрицы (и на единицу — абсолютный пол). Порог безразмерный. Встретилось —
     * возвращается `bad` = индекс степени свободы, деления на ноль нет.
     *
     * @param float $tol относительный порог (по умолчанию 1e-12)
     * @return array{ok:bool,L:?RitaDenseMatrix,bad:?int}
     */
    public function cholesky(float $tol = self::TOL): array
    {
        $n = $this->n;
        $rowNorm = [];
        for ($i = 0; $i < $n; $i++) $rowNorm[$i] = max(1.0, $this->rowNorm($i));
        $L = self::zeros($n);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j <= $i; $j++) {
                $sum = $this->get($i, $j);
                for ($k = 0; $k < $j; $k++) $sum -= $L->get($i, $k) * $L->get($j, $k);
                if ($i === $j) {
                    if ($sum <= $tol * $rowNorm[$i]) return ['ok' => false, 'L' => null, 'bad' => $i];
                    $L->set($i, $i, sqrt($sum));
                } else {
                    $pivot = $L->get($j, $j);
                    if ($pivot == 0.0) return ['ok' => false, 'L' => null, 'bad' => $j];
                    $L->set($i, $j, $sum / $pivot);
                }
            }
        }
        return ['ok' => true, 'L' => $L, 'bad' => null];
    }

    /**
     * Решение L·Lᵀ·x = b по готовому множителю L (прямой и обратный ход).
     * @return array<int,float>
     */
    public static function choleskySolve(self $L, array $b): array
    {
        $n = $L->size();
        $y = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $sum = (float)$b[$i];
            for ($k = 0; $k < $i; $k++) $sum -= $L->get($i, $k) * $y[$k];
            $y[$i] = $sum / $L->get($i, $i);
        }
        $x = array_fill(0, $n, 0.0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $sum = $y[$i];
            for ($k = $i + 1; $k < $n; $k++) $sum -= $L->get($k, $i) * $x[$k];
            $x[$i] = $sum / $L->get($i, $i);
        }
        return $x;
    }

    /**
     * Решение симметричной системы A·x = b с контролем вырожденности.
     * @return array{ok:bool,x:array,bad:?int}
     */
    public static function solveSymmetric(self $A, array $b, float $tol = self::TOL): array
    {
        $fac = $A->cholesky($tol);
        if (!$fac['ok']) return ['ok' => false, 'x' => [], 'bad' => $fac['bad']];
        return ['ok' => true, 'x' => self::choleskySolve($fac['L'], $b), 'bad' => null];
    }

    /**
     * QR по отражениям Хаусхолдера: this = Q·R, Q ортогональна, R верхнетреугольная.
     * @return array{Q:RitaDenseMatrix,R:RitaDenseMatrix}
     */
    public function qr(): array
    {
        $n = $this->n;
        $A = $this->copy();
        $Q = self::identity($n);
        for ($k = 0; $k < $n; $k++) {
            $v = array_fill(0, $n, 0.0);
            $norm2 = 0.0;
            for ($i = $k; $i < $n; $i++) {
                $v[$i] = $A->get($i, $k);
                $norm2 += $v[$i] * $v[$i];
            }
            if ($norm2 <= 0.0) continue;
            $alpha = $v[$k] >= 0.0 ? -sqrt($norm2) : sqrt($norm2);
            $v[$k] -= $alpha;
            $vnorm2 = 0.0;
            for ($i = $k; $i < $n; $i++) $vnorm2 += $v[$i] * $v[$i];
            if ($vnorm2 <= 1e-300) continue;
            // A ← (I − 2 v vᵀ/vnorm2)·A справа по столбцам.
            for ($j = $k; $j < $n; $j++) {
                $dot = 0.0;
                for ($i = $k; $i < $n; $i++) $dot += $v[$i] * $A->get($i, $j);
                $coef = 2.0 * $dot / $vnorm2;
                for ($i = $k; $i < $n; $i++) $A->add($i, $j, -$coef * $v[$i]);
            }
            // Q ← Q·(I − 2 v vᵀ/vnorm2).
            for ($i = 0; $i < $n; $i++) {
                $dot = 0.0;
                for ($j = $k; $j < $n; $j++) $dot += $Q->get($i, $j) * $v[$j];
                $coef = 2.0 * $dot / $vnorm2;
                for ($j = $k; $j < $n; $j++) $Q->add($i, $j, -$coef * $v[$j]);
            }
        }
        // Зачистка нижнего треугольника от накопленного шума.
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $i; $j++) $A->set($i, $j, 0.0);
        }
        return ['Q' => $Q, 'R' => $A];
    }

    /**
     * Решение переопределённой системы A·x ≈ b по наименьшим квадратам через QR.
     * @return array<int,float>|null null при вырожденной R
     */
    public static function qrSolve(self $A, array $b): ?array
    {
        $n = $A->size();
        $qr = $A->qr();
        $Q = $qr['Q'];
        $R = $qr['R'];
        $qt = [];
        for ($i = 0; $i < $n; $i++) {
            $sum = 0.0;
            for ($k = 0; $k < $n; $k++) $sum += $Q->get($k, $i) * (float)$b[$k];
            $qt[$i] = $sum;
        }
        $x = array_fill(0, $n, 0.0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $sum = $qt[$i];
            for ($k = $i + 1; $k < $n; $k++) $sum -= $R->get($i, $k) * $x[$k];
            $pivot = $R->get($i, $i);
            if (abs($pivot) < 1e-300) return null;
            $x[$i] = $sum / $pivot;
        }
        return $x;
    }

    /**
     * Частное Рэлея λ = (xᵀ·K·x)/(xᵀ·M·x) — оценка собственного значения сверху.
     * @return float|false false при нулевом знаменателе
     */
    public static function rayleighQuotient(self $K, self $M, array $x)
    {
        $kx = $K->matVec($x);
        $mx = $M->matVec($x);
        $num = 0.0;
        $den = 0.0;
        $nn = $K->size();
        for ($i = 0; $i < $nn; $i++) {
            $num += $x[$i] * $kx[$i];
            $den += $x[$i] * $mx[$i];
        }
        if ($den == 0.0) return false;
        return $num / $den;
    }

    /**
     * Первая собственная частота f₁ пары (K, M) методом обратных итераций с частным Рэлея.
     *
     * Степенной сходимости нет: каждую итерацию решается K·z = M·x, затем вектор нормируется по массе
     * (zᵀ·M·z = 1), сходимость измеряется по изменению λ. Система с K решается Холецким один раз.
     * Если K вырождена — это механизм: возвращается `ok = false` и индекс степени свободы.
     *
     * @param array|null $x0 начальный вектор (по умолчанию все единицы)
     * @return array{ok:bool,frequency:float,eigenvalue:float,vector:array,iterations:int,converged:bool,bad:?int}
     */
    public static function firstFrequency(self $K, self $M, ?array $x0 = null, int $maxIter = 200, float $tol = self::TOL): array
    {
        $n = $K->size();
        $fac = $K->cholesky($tol);
        if (!$fac['ok']) {
            return ['ok' => false, 'frequency' => 0.0, 'eigenvalue' => 0.0, 'vector' => [], 'iterations' => 0,
                'converged' => false, 'bad' => $fac['bad']];
        }
        $x = $x0 !== null && count($x0) === $n ? array_values($x0) : self::startVector($n);
        $lambda = 0.0;
        $converged = false;
        $iterations = 0;
        for ($it = 1; $it <= $maxIter; $it++) {
            $iterations = $it;
            $mx = $M->matVec($x);
            $z = self::choleskySolve($fac['L'], $mx);
            $mn = 0.0;
            $mz = $M->matVec($z);
            for ($i = 0; $i < $n; $i++) $mn += $z[$i] * $mz[$i];
            $mn = sqrt(max($mn, 0.0));
            if ($mn <= 0.0) {
                return ['ok' => false, 'frequency' => 0.0, 'eigenvalue' => 0.0, 'vector' => [], 'iterations' => $it,
                    'converged' => false, 'bad' => null];
            }
            for ($i = 0; $i < $n; $i++) $x[$i] = $z[$i] / $mn;
            $new = self::rayleighQuotient($K, $M, $x);
            if ($new === false) {
                return ['ok' => false, 'frequency' => 0.0, 'eigenvalue' => 0.0, 'vector' => [], 'iterations' => $it,
                    'converged' => false, 'bad' => null];
            }
            if ($it > 1 && abs($new - $lambda) <= $tol * max(1.0, abs($new))) {
                $converged = true;
                $lambda = $new;
                break;
            }
            $lambda = $new;
        }
        $omega = sqrt(max($lambda, 0.0));
        return ['ok' => true, 'frequency' => $omega / (2.0 * M_PI), 'eigenvalue' => $lambda, 'vector' => $x,
            'iterations' => $iterations, 'converged' => $converged, 'bad' => null];
    }

    /**
     * Детерминированный несимметричный начальный вектор обратных итераций: у симметричной задачи
     * постоянный вектор вида (1, 1, …) может оказаться ортогонален младшей форме и увести к старшей.
     * Линейный конгруэнтный датчик с постоянным зерном даёт повторяемый старт без источника случайности.
     */
    private static function startVector(int $n): array
    {
        $x = [];
        $seed = 0x2545F491;
        for ($i = 0; $i < $n; $i++) {
            $seed = ($seed * 1103515245 + 12345) & 0x7FFFFFFF;
            $x[] = 1.0 + ($seed % 1000) / 1000.0;
        }
        return $x;
    }
}
