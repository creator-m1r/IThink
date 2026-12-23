<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;
use SplFixedArray;

/**
 * Dense square double-precision matrix in a flat array: the common linear
 * algebra core of engineering solvers.
 *
 * Numbers are stored in one SplFixedArray of length N*N accessed as [i*N+j].
 * The class provides:
 *
 * 1. Flat matrix operations: assembly, matrix-vector and matrix-matrix
 *    products, principal submatrix by index list.
 * 2. Cholesky K = L*L^T with a mechanism detector: if the diagonal on step k
 *    is not greater than tol times its row norm before elimination, the matrix
 *    is not positive definite (unrestrained motion). Returns the bad degree of
 *    freedom without division by zero.
 * 3. QR via Householder reflections for overdetermined least-squares systems.
 * 4. Inverse iteration with Rayleigh quotient for the first natural frequency
 *    from (K, M).
 *
 * Units are not introduced: everything is in caller units (mm, N, MPa).
 * Errors are returned as codes/structure fields.
 */
final class DenseMatrix
{
    public const TOL = 1e-12;
    public const FORMAT = 'ithink-dense-matrix/1';

    /** @var SplFixedArray flat data [i*N + j] */
    private SplFixedArray $data;
    private int $n;

    private function __construct(int $n)
    {
        $this->n = $n;
        $this->data = new SplFixedArray($n * $n);
        $cells = $n * $n;
        for ($k = 0; $k < $cells; $k++) {
            $this->data[$k] = 0.0;
        }
    }

    /**
     * Pure operation wrapper used by the internal runtime. Every operation
     * receives explicit matrix rows or vectors and returns arrays/primitives.
     *
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public static function analyze(array $input): array
    {
        $allowed = [
            'operation', 'matrix', 'mass', 'rhs', 'x', 'x0', 'tol', 'max_iter',
            'rows', 'factor', 'indices',
        ];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown dense matrix field: ' . $key . '.');
            }
        }
        $operation = $input['operation'] ?? 'solve_symmetric';
        if (!is_string($operation) || !in_array($operation, [
            'solve_symmetric', 'cholesky', 'qr', 'qr_solve', 'first_frequency',
            'rayleigh_quotient', 'matvec', 'mul', 'subarray', 'to_rows',
        ], true)) {
            throw new InvalidArgumentException(
                'operation must be solve_symmetric, cholesky, qr, qr_solve, first_frequency, rayleigh_quotient, matvec, mul, subarray or to_rows.'
            );
        }
        $tol = self::optionalFloat($input, 'tol', self::TOL);
        $result = match ($operation) {
            'solve_symmetric' => self::solveSymmetric(
                self::matrixInput($input, 'matrix'),
                self::vectorInput($input, 'rhs'),
                $tol
            ),
            'cholesky' => (static function (array $fac): array {
                return ['ok' => $fac['ok'], 'L' => $fac['L']?->toRows(), 'bad' => $fac['bad']];
            })(self::matrixInput($input, 'matrix')->cholesky($tol)),
            'qr' => (static function (array $qr): array {
                return ['Q' => $qr['Q']->toRows(), 'R' => $qr['R']->toRows()];
            })(self::matrixInput($input, 'matrix')->qr()),
            'qr_solve' => self::qrSolve(
                self::matrixInput($input, 'matrix'),
                self::vectorInput($input, 'rhs')
            ),
            'first_frequency' => self::firstFrequency(
                self::matrixInput($input, 'matrix'),
                self::matrixInput($input, 'mass'),
                array_key_exists('x0', $input) ? self::vectorValue($input['x0'], 'x0') : null,
                self::optionalInt($input, 'max_iter', 200),
                $tol
            ),
            'rayleigh_quotient' => self::rayleighQuotient(
                self::matrixInput($input, 'matrix'),
                self::matrixInput($input, 'mass'),
                self::vectorInput($input, 'x')
            ),
            'matvec' => self::matrixInput($input, 'matrix')->matVec(self::vectorInput($input, 'x')),
            'mul' => self::matrixInput($input, 'matrix')
                ->mul(self::matrixInput($input, 'factor'))
                ->toRows(),
            'subarray' => self::matrixInput($input, 'matrix')
                ->subarray(self::indexList($input))
                ->toRows(),
            'to_rows' => self::matrixInput($input, 'matrix')->toRows(),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    /** Zero matrix N x N. */
    public static function zeros(int $n): self
    {
        if ($n < 0) {
            $n = 0;
        }
        return new self($n);
    }

    /** Identity matrix N x N. */
    public static function identity(int $n): self
    {
        $m = self::zeros($n);
        for ($i = 0; $i < $n; $i++) {
            $m->set($i, $i, 1.0);
        }
        return $m;
    }

    /** Diagonal matrix from a list of values. */
    public static function diagonal(array $values): self
    {
        $m = self::zeros(count($values));
        $i = 0;
        foreach ($values as $v) {
            $m->set($i, $i, (float) $v);
            $i++;
        }
        return $m;
    }

    /** Matrix from nested rows; rows must be square and equal length. */
    public static function fromRows(array $rows): self
    {
        $n = count($rows);
        $m = self::zeros($n);
        for ($i = 0; $i < $n; $i++) {
            $row = array_values($rows[$i]);
            if (count($row) !== $n) {
                throw new InvalidArgumentException('matrix.shape');
            }
            for ($j = 0; $j < $n; $j++) {
                $m->set($i, $j, (float) $row[$j]);
            }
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
        for ($k = 0, $cells = $this->n * $this->n; $k < $cells; $k++) {
            $m->data[$k] = $this->data[$k];
        }
        return $m;
    }

    /** Vector of diagonal values. */
    public function diagonalValues(): array
    {
        $out = [];
        for ($i = 0; $i < $this->n; $i++) {
            $out[] = $this->get($i, $i);
        }
        return $out;
    }

    /** Largest absolute element of row i: stiffness scale of this degree of freedom. */
    public function rowNorm(int $i): float
    {
        $norm = 0.0;
        $base = $i * $this->n;
        for ($j = 0; $j < $this->n; $j++) {
            $v = abs($this->data[$base + $j]);
            if ($v > $norm) {
                $norm = $v;
            }
        }
        return $norm;
    }

    /** Largest absolute element of the whole matrix. */
    public function maxAbs(): float
    {
        $m = 0.0;
        for ($k = 0, $cells = $this->n * $this->n; $k < $cells; $k++) {
            $v = abs($this->data[$k]);
            if ($v > $m) {
                $m = $v;
            }
        }
        return $m;
    }

    /** Rows of the matrix for tests and printing. */
    public function toRows(): array
    {
        $out = [];
        for ($i = 0; $i < $this->n; $i++) {
            $row = [];
            for ($j = 0; $j < $this->n; $j++) {
                $row[] = $this->get($i, $j);
            }
            $out[] = $row;
        }
        return $out;
    }

    /** Matrix-vector product: M*x. */
    public function matVec(array $x): array
    {
        $out = array_fill(0, $this->n, 0.0);
        for ($i = 0; $i < $this->n; $i++) {
            $base = $i * $this->n;
            $sum = 0.0;
            for ($j = 0; $j < $this->n; $j++) {
                $sum += $this->data[$base + $j] * $x[$j];
            }
            $out[$i] = $sum;
        }
        return $out;
    }

    /** Matrix product: this*b. */
    public function mul(self $b): self
    {
        $m = self::zeros($this->n);
        for ($i = 0; $i < $this->n; $i++) {
            for ($k = 0; $k < $this->n; $k++) {
                $a = $this->get($i, $k);
                if ($a == 0.0) {
                    continue;
                }
                for ($j = 0; $j < $this->n; $j++) {
                    $m->add($i, $j, $a * $b->get($k, $j));
                }
            }
        }
        return $m;
    }

    /** Principal submatrix by an index list (for excluding restrained degrees of freedom). */
    public function subarray(array $indices): self
    {
        $indices = array_values($indices);
        $m = self::zeros(count($indices));
        foreach ($indices as $a => $ia) {
            foreach ($indices as $b => $ib) {
                $m->set($a, $b, $this->get((int) $ia, (int) $ib));
            }
        }
        return $m;
    }

    /**
     * Cholesky factorization this = L*L^T for a symmetric positive-definite matrix.
     *
     * Mechanism detector: diagonal sum on step i is compared with tol times
     * the row norm of the original matrix (and with one as an absolute floor).
     * If triggered, returns ok = false and bad = degree-of-freedom index, with
     * no division by zero.
     *
     * @param float $tol relative threshold (default 1e-12)
     * @return array{ok:bool,L:?DenseMatrix,bad:?int}
     */
    public function cholesky(float $tol = self::TOL): array
    {
        $n = $this->n;
        $rowNorm = [];
        for ($i = 0; $i < $n; $i++) {
            $rowNorm[$i] = max(1.0, $this->rowNorm($i));
        }
        $L = self::zeros($n);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j <= $i; $j++) {
                $sum = $this->get($i, $j);
                for ($k = 0; $k < $j; $k++) {
                    $sum -= $L->get($i, $k) * $L->get($j, $k);
                }
                if ($i === $j) {
                    if ($sum <= $tol * $rowNorm[$i]) {
                        return ['ok' => false, 'L' => null, 'bad' => $i];
                    }
                    $L->set($i, $i, sqrt($sum));
                } else {
                    $pivot = $L->get($j, $j);
                    if ($pivot == 0.0) {
                        return ['ok' => false, 'L' => null, 'bad' => $j];
                    }
                    $L->set($i, $j, $sum / $pivot);
                }
            }
        }
        return ['ok' => true, 'L' => $L, 'bad' => null];
    }

    /**
     * Solve L*L^T*x = b using an existing factor L (forward and back substitution).
     *
     * @return array<int,float>
     */
    public static function choleskySolve(self $L, array $b): array
    {
        $n = $L->size();
        $y = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $sum = (float) $b[$i];
            for ($k = 0; $k < $i; $k++) {
                $sum -= $L->get($i, $k) * $y[$k];
            }
            $y[$i] = $sum / $L->get($i, $i);
        }
        $x = array_fill(0, $n, 0.0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $sum = $y[$i];
            for ($k = $i + 1; $k < $n; $k++) {
                $sum -= $L->get($k, $i) * $x[$k];
            }
            $x[$i] = $sum / $L->get($i, $i);
        }
        return $x;
    }

    /**
     * Solve the symmetric system A*x = b with degeneracy detection.
     *
     * @return array{ok:bool,x:array,bad:?int}
     */
    public static function solveSymmetric(self $A, array $b, float $tol = self::TOL): array
    {
        $fac = $A->cholesky($tol);
        if (!$fac['ok']) {
            return ['ok' => false, 'x' => [], 'bad' => $fac['bad']];
        }
        return ['ok' => true, 'x' => self::choleskySolve($fac['L'], $b), 'bad' => null];
    }

    /**
     * QR via Householder reflections: this = Q*R, Q orthogonal, R upper triangular.
     *
     * @return array{Q:DenseMatrix,R:DenseMatrix}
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
            if ($norm2 <= 0.0) {
                continue;
            }
            $alpha = $v[$k] >= 0.0 ? -sqrt($norm2) : sqrt($norm2);
            $v[$k] -= $alpha;
            $vnorm2 = 0.0;
            for ($i = $k; $i < $n; $i++) {
                $vnorm2 += $v[$i] * $v[$i];
            }
            if ($vnorm2 <= 1e-300) {
                continue;
            }
            // A <- (I - 2 v v^T/vnorm2)*A by columns.
            for ($j = $k; $j < $n; $j++) {
                $dot = 0.0;
                for ($i = $k; $i < $n; $i++) {
                    $dot += $v[$i] * $A->get($i, $j);
                }
                $coef = 2.0 * $dot / $vnorm2;
                for ($i = $k; $i < $n; $i++) {
                    $A->add($i, $j, -$coef * $v[$i]);
                }
            }
            // Q <- Q*(I - 2 v v^T/vnorm2).
            for ($i = 0; $i < $n; $i++) {
                $dot = 0.0;
                for ($j = $k; $j < $n; $j++) {
                    $dot += $Q->get($i, $j) * $v[$j];
                }
                $coef = 2.0 * $dot / $vnorm2;
                for ($j = $k; $j < $n; $j++) {
                    $Q->add($i, $j, -$coef * $v[$j]);
                }
            }
        }
        // Clean lower triangle from accumulated noise.
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $i; $j++) {
                $A->set($i, $j, 0.0);
            }
        }
        return ['Q' => $Q, 'R' => $A];
    }

    /**
     * Solve overdetermined A*x ~= b by QR least squares.
     *
     * @return array<int,float>|null null for a singular R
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
            for ($k = 0; $k < $n; $k++) {
                $sum += $Q->get($k, $i) * (float) $b[$k];
            }
            $qt[$i] = $sum;
        }
        $x = array_fill(0, $n, 0.0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $sum = $qt[$i];
            for ($k = $i + 1; $k < $n; $k++) {
                $sum -= $R->get($i, $k) * $x[$k];
            }
            $pivot = $R->get($i, $i);
            if (abs($pivot) < 1e-300) {
                return null;
            }
            $x[$i] = $sum / $pivot;
        }
        return $x;
    }

    /**
     * Rayleigh quotient lambda = (x^T*K*x)/(x^T*M*x): upper estimate of the eigenvalue.
     *
     * @return float|false false when the denominator is zero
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
        if ($den == 0.0) {
            return false;
        }
        return $num / $den;
    }

    /**
     * First natural frequency f1 of pair (K, M) by inverse iteration with
     * Rayleigh quotient.
     *
     * Each iteration solves K*z = M*x, then normalizes the vector by mass
     * (z^T*M*z = 1); convergence is measured by the change of lambda. The
     * system with K is factorized by Cholesky once. A singular K is a mechanism:
     * returns ok = false and the bad degree-of-freedom index.
     *
     * @param array<int,float>|null $x0 initial vector (defaults to an explicit pattern)
     * @return array{ok:bool,frequency:float,eigenvalue:float,vector:array,iterations:int,converged:bool,bad:?int}
     */
    public static function firstFrequency(self $K, self $M, ?array $x0 = null, int $maxIter = 200, float $tol = self::TOL): array
    {
        $n = $K->size();
        $fac = $K->cholesky($tol);
        if (!$fac['ok']) {
            return [
                'ok' => false,
                'frequency' => 0.0,
                'eigenvalue' => 0.0,
                'vector' => [],
                'iterations' => 0,
                'converged' => false,
                'bad' => $fac['bad'],
            ];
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
            for ($i = 0; $i < $n; $i++) {
                $mn += $z[$i] * $mz[$i];
            }
            $mn = sqrt(max($mn, 0.0));
            if ($mn <= 0.0) {
                return [
                    'ok' => false,
                    'frequency' => 0.0,
                    'eigenvalue' => 0.0,
                    'vector' => [],
                    'iterations' => $it,
                    'converged' => false,
                    'bad' => null,
                ];
            }
            for ($i = 0; $i < $n; $i++) {
                $x[$i] = $z[$i] / $mn;
            }
            $new = self::rayleighQuotient($K, $M, $x);
            if ($new === false) {
                return [
                    'ok' => false,
                    'frequency' => 0.0,
                    'eigenvalue' => 0.0,
                    'vector' => [],
                    'iterations' => $it,
                    'converged' => false,
                    'bad' => null,
                ];
            }
            if ($it > 1 && abs($new - $lambda) <= $tol * max(1.0, abs($new))) {
                $converged = true;
                $lambda = $new;
                break;
            }
            $lambda = $new;
        }
        $omega = sqrt(max($lambda, 0.0));
        return [
            'ok' => true,
            'frequency' => $omega / (2.0 * M_PI),
            'eigenvalue' => $lambda,
            'vector' => $x,
            'iterations' => $iterations,
            'converged' => $converged,
            'bad' => null,
        ];
    }

    /**
     * Deterministic non-symmetric initial vector for inverse iteration: for a
     * symmetric problem the constant vector (1, 1, ...) may be orthogonal to
     * the lowest mode. A linear congruential generator with a fixed seed gives
     * a repeatable start without a randomness source.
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

    /** @param array<string,mixed> $input */
    private static function matrixInput(array $input, string $key): self
    {
        $rows = $input[$key] ?? null;
        if (!is_array($rows) || !array_is_list($rows)) {
            throw new InvalidArgumentException($key . ' must be a list of rows.');
        }
        foreach ($rows as $row) {
            if (!is_array($row) || !array_is_list($row)) {
                throw new InvalidArgumentException($key . ' must be a list of rows.');
            }
            foreach ($row as $value) {
                if (!is_int($value) && !is_float($value)) {
                    throw new InvalidArgumentException($key . ' entries must be numbers.');
                }
            }
        }
        return self::fromRows($rows);
    }

    /** @param array<string,mixed> $input */
    private static function vectorInput(array $input, string $key): array
    {
        $value = $input[$key] ?? null;
        return self::vectorValue($value, $key);
    }

    private static function vectorValue(mixed $value, string $key): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($key . ' must be a list of numbers.');
        }
        $out = [];
        foreach ($value as $item) {
            if (!is_int($item) && !is_float($item)) {
                throw new InvalidArgumentException($key . ' must be a list of numbers.');
            }
            $out[] = (float) $item;
        }
        return $out;
    }

    /** @param array<string,mixed> $input */
    private static function indexList(array $input): array
    {
        $indices = $input['indices'] ?? null;
        if (!is_array($indices) || !array_is_list($indices)) {
            throw new InvalidArgumentException('indices must be a list of integers.');
        }
        foreach ($indices as $index) {
            if (!is_int($index)) {
                throw new InvalidArgumentException('indices must be a list of integers.');
            }
        }
        return $indices;
    }

    /** @param array<string,mixed> $input */
    private static function optionalFloat(array $input, string $key, float $default): float
    {
        if (!array_key_exists($key, $input)) {
            return $default;
        }
        $value = $input[$key];
        if (!is_int($value) && !is_float($value)) {
            throw new InvalidArgumentException($key . ' must be a number.');
        }
        return (float) $value;
    }

    /** @param array<string,mixed> $input */
    private static function optionalInt(array $input, string $key, int $default): int
    {
        if (!array_key_exists($key, $input)) {
            return $default;
        }
        $value = $input[$key];
        if (!is_int($value)) {
            throw new InvalidArgumentException($key . ' must be an integer.');
        }
        return $value;
    }
}
