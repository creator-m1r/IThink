<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Cerebellum;

use InvalidArgumentException;

/**
 * Stress concentrators and fatigue safety factor of a shaft according to
 * GOST 25.504. Effective factors K_sigma, K_tau, scale factors epsilon_sigma,
 * epsilon_tau and surface factor beta are read from explicit curve rows;
 * asymmetry sensitivity psi and allowable safety factors come from explicit
 * material, asymmetry and allowable tables. No reference number is embedded
 * in code.
 *
 * Between curve nodes values are linearly interpolated; outside node bounds
 * the calculation fails with an explicit error code (no extrapolation).
 *
 * Dangerous-section safety:
 *   n_sigma = sigma_-1 / ((K_sigma/(epsilon_sigma*beta))*sigma_a + psi_sigma*sigma_m),
 *   n_tau   = tau_-1   / ((K_tau/(epsilon_tau*beta))*tau_a + psi_tau*tau_m),
 *   n = n_sigma*n_tau / sqrt(n_sigma^2 + n_tau^2).
 * Units: stresses MPa, dimensions mm, curve arguments dimensionless.
 */
final class StressConcentrationSolver
{
    public const FORMAT = 'ithink-stress-concentration/1';
    private const TOL = 1e-9;

    /** @var list<array<string,mixed>> */
    private array $curveRows;

    /** @var list<array<string,mixed>> */
    private array $materialRows;

    /** @var list<array<string,mixed>> */
    private array $asymmetryRows;

    /** @var list<array<string,mixed>> */
    private array $allowableRows;

    /** @var array<string,list<array{0:float,1:float}>>|null curves grouped by "kind|feature" */
    private ?array $cache = null;

    /**
     * @param list<array<string,mixed>> $curves rows with factor_kind, feature, x, value, verified
     * @param list<array<string,mixed>> $materials rows with id, sigma_endur, tau_endur, category, verified
     * @param list<array<string,mixed>> $asymmetry rows with material_category, psi_sigma, psi_tau, verified
     * @param list<array<string,mixed>> $allowable rows with material_id, load_kind, safety_factor, verified
     */
    public function __construct(
        array $curves = [],
        array $materials = [],
        array $asymmetry = [],
        array $allowable = []
    ) {
        $this->curveRows = array_values($curves);
        $this->materialRows = array_values($materials);
        $this->asymmetryRows = array_values($asymmetry);
        $this->allowableRows = array_values($allowable);
    }

    /**
     * @param array<string,mixed> $input
     * @return array<string,mixed>
     */
    public function analyze(array $input): array
    {
        $allowed = [
            'operation', 'curves', 'materials', 'asymmetry', 'allowable',
            'kind', 'feature', 'x', 'site', 'd', 'beta', 'roughness_ra',
            'sigma_a', 'sigma_m', 'tau_a', 'tau_m', 'sigma_1', 'tau_1', 'coef',
            'psi_sigma', 'psi_tau', 'material_id', 'category', 'load_kind',
        ];
        foreach (array_keys($input) as $key) {
            if (!in_array($key, $allowed, true)) {
                throw new InvalidArgumentException('Unknown stress concentration field: ' . $key . '.');
            }
        }
        $calculator = $this;
        if (array_key_exists('curves', $input)
            || array_key_exists('materials', $input)
            || array_key_exists('asymmetry', $input)
            || array_key_exists('allowable', $input)
        ) {
            $curves = $input['curves'] ?? $this->curveRows;
            $materials = $input['materials'] ?? $this->materialRows;
            $asymmetry = $input['asymmetry'] ?? $this->asymmetryRows;
            $allowable = $input['allowable'] ?? $this->allowableRows;
            foreach ([$curves, $materials, $asymmetry, $allowable] as $table) {
                if (!is_array($table)) {
                    throw new InvalidArgumentException('curves, materials, asymmetry and allowable must be arrays.');
                }
            }
            $calculator = new self(
                array_values($curves),
                array_values($materials),
                array_values($asymmetry),
                array_values($allowable)
            );
        }
        $operation = $input['operation'] ?? null;
        if (!is_string($operation) || !in_array($operation, [
            'interpolate', 'feature_of', 'argument_of', 'coefficients',
            'safety', 'endurance', 'asymmetry', 'required_safety',
        ], true)) {
            throw new InvalidArgumentException(
                'operation must be interpolate, feature_of, argument_of, coefficients, safety, endurance, asymmetry or required_safety.'
            );
        }
        $result = match ($operation) {
            'interpolate' => $calculator->interpolate(
                self::requireString($input, 'kind'),
                self::requireString($input, 'feature'),
                self::requireNumber($input, 'x')
            ),
            'feature_of' => $calculator->featureOf(self::requireString($input, 'kind')),
            'argument_of' => $calculator->argumentOf(
                self::requireString($input, 'kind'),
                self::site($input),
                self::requireNumber($input, 'd')
            ),
            'coefficients' => $calculator->coefficients(
                self::site($input),
                self::requireNumber($input, 'd'),
                self::optionalNumber($input, 'beta'),
                self::optionalNumber($input, 'roughness_ra')
            ),
            'safety' => $calculator->safety(
                self::requireNumber($input, 'sigma_a'),
                self::requireNumber($input, 'sigma_m'),
                self::requireNumber($input, 'tau_a'),
                self::requireNumber($input, 'tau_m'),
                self::requireNumber($input, 'sigma_1'),
                self::requireNumber($input, 'tau_1'),
                self::coef($input),
                self::requireNumber($input, 'psi_sigma'),
                self::requireNumber($input, 'psi_tau')
            ),
            'endurance' => $calculator->endurance(self::requireString($input, 'material_id')),
            'asymmetry' => $calculator->asymmetry(self::requireString($input, 'category')),
            'required_safety' => $calculator->requiredSafety(
                self::requireString($input, 'material_id'),
                (string) ($input['load_kind'] ?? 'bending')
            ),
        };
        return [
            'format' => self::FORMAT,
            'operation' => $operation,
            'result' => $result,
            'sql_used' => false,
            'input_mutated' => false,
        ];
    }

    /**
     * Curve value (kind, feature) at x: linear interpolation between nodes;
     * outside node bounds returns null.
     *
     * @param string $kind factor kind (Ksigma, Ktau, EpsilonSigma, EpsilonTau, BetaSurface)
     * @param string $feature argument feature (shoulder_r_over_d, diameter_mm, roughness_ra_um, ...)
     */
    public function interpolate(string $kind, string $feature, float $x): ?float
    {
        if (!is_finite($x)) {
            return null;
        }
        $points = $this->curves()[strtolower($kind) . '|' . $feature] ?? null;
        if ($points === null || $points === []) {
            return null;
        }
        $n = count($points);
        $lo = $points[0][0];
        $hi = $points[$n - 1][0];
        if ($x < $lo - self::TOL || $x > $hi + self::TOL) {
            return null;
        }
        if ($n === 1 || $hi - $lo <= self::TOL) {
            return $points[0][1];
        }
        for ($i = 1; $i < $n; $i++) {
            if ($x <= $points[$i][0] + self::TOL) {
                $x0 = $points[$i - 1][0];
                $x1 = $points[$i][0];
                if ($x1 - $x0 <= self::TOL) {
                    return $points[$i][1];
                }
                $t = ($x - $x0) / ($x1 - $x0);
                return $points[$i - 1][1] + $t * ($points[$i][1] - $points[$i - 1][1]);
            }
        }
        return $points[$n - 1][1];
    }

    /** Curve argument feature for a concentrator kind; null when there is no concentrator. */
    public function featureOf(string $kind): ?string
    {
        return match ($kind) {
            'shoulder' => 'shoulder_r_over_d',
            'keyway' => 'keyway_depth_over_d',
            'fit' => 'interference_over_d',
            'thread' => 'thread_depth_over_d',
            default => null,
        };
    }

    /** Dimensionless curve argument from the concentrator description: r/d, depth/d or interference/d. */
    public function argumentOf(string $kind, array $site, float $d): float
    {
        if ($d <= 0.0) {
            return NAN;
        }
        return match ($kind) {
            'shoulder' => (float) ($site['r'] ?? 0.0) / $d,
            'keyway', 'thread' => (float) ($site['depth'] ?? 0.0) / $d,
            'fit' => (float) ($site['interference'] ?? 0.0) / $d,
            default => 0.0,
        };
    }

    /**
     * Section factors: K_sigma, K_tau, epsilon_sigma, epsilon_tau, beta.
     * Kind 'none' is a smooth shaft (K = 1). Failure (ok = false) with an
     * explicit reason: unknown kind, curve outside nodes, diameter outside
     * scale curve.
     *
     * @param array<string,mixed> $site concentrator description (kind, r, depth, interference, ...)
     * @param float $d section diameter, mm
     * @param float|null $beta explicit surface factor; null means take from roughness
     * @param float|null $roughnessRa roughness Ra, um (when beta is not supplied)
     * @return array{ok:bool,K_sigma:float,K_tau:float,epsilon_sigma:float,epsilon_tau:float,beta:float,error:?string,x:?float}
     */
    public function coefficients(array $site, float $d, ?float $beta = null, ?float $roughnessRa = null): array
    {
        if (!is_finite($d) || $d <= 0.0) {
            return $this->coefFail('fatigue.diameter');
        }
        $kind = (string) ($site['kind'] ?? 'none');
        $ks = 1.0;
        $kt = 1.0;
        $x = null;
        $feature = $this->featureOf($kind);
        if ($feature === null && $kind !== 'none') {
            return $this->coefFail('fatigue.kind');
        }
        if ($feature !== null) {
            $x = $this->argumentOf($kind, $site, $d);
            if (!is_finite($x) || $x < 0.0) {
                return $this->coefFail('fatigue.notch');
            }
            $ks = isset($site['K_sigma']) ? (float) $site['K_sigma'] : $this->interpolate('Ksigma', $feature, $x);
            if ($ks === null) {
                return $this->coefFail('fatigue.k_sigma', $x);
            }
            $kt = isset($site['K_tau']) ? (float) $site['K_tau'] : $this->interpolate('Ktau', $feature, $x);
            if ($kt === null) {
                return $this->coefFail('fatigue.k_tau', $x);
            }
        } else {
            if (isset($site['K_sigma'])) {
                $ks = (float) $site['K_sigma'];
            }
            if (isset($site['K_tau'])) {
                $kt = (float) $site['K_tau'];
            }
        }
        $es = isset($site['epsilon_sigma']) ? (float) $site['epsilon_sigma'] : $this->interpolate('EpsilonSigma', 'diameter_mm', $d);
        if ($es === null) {
            return $this->coefFail('fatigue.epsilon_sigma');
        }
        $et = isset($site['epsilon_tau']) ? (float) $site['epsilon_tau'] : $this->interpolate('EpsilonTau', 'diameter_mm', $d);
        if ($et === null) {
            return $this->coefFail('fatigue.epsilon_tau');
        }
        if ($es <= 0.0) {
            return $this->coefFail('fatigue.epsilon_sigma');
        }
        if ($et <= 0.0) {
            return $this->coefFail('fatigue.epsilon_tau');
        }
        if ($ks <= 0.0) {
            return $this->coefFail('fatigue.k_sigma', $x);
        }
        if ($kt <= 0.0) {
            return $this->coefFail('fatigue.k_tau', $x);
        }
        $b = $beta;
        if ($b === null && $roughnessRa !== null) {
            $b = $this->interpolate('BetaSurface', 'roughness_ra_um', $roughnessRa);
        }
        if ($b === null) {
            $b = 1.0;
        }
        if (!is_finite($b) || $b <= 0.0) {
            return $this->coefFail('fatigue.beta');
        }
        return [
            'ok' => true,
            'K_sigma' => $ks,
            'K_tau' => $kt,
            'epsilon_sigma' => $es,
            'epsilon_tau' => $et,
            'beta' => $b,
            'error' => null,
            'x' => $x,
        ];
    }

    /**
     * Safety factor according to GOST 25.504 from amplitudes and mean cycles.
     * Works for bending only or torsion only; both terms zero gives no safety
     * factor (null; infinite endurance is not invented).
     *
     * @param array{K_sigma:float,K_tau:float,epsilon_sigma:float,epsilon_tau:float,beta:float} $coef
     * @return array{n_sigma:?float,n_tau:?float,safety:?float}
     */
    public function safety(
        float $sigmaA,
        float $sigmaM,
        float $tauA,
        float $tauM,
        float $sigma1,
        float $tau1,
        array $coef,
        float $psiS,
        float $psiT
    ): array {
        $denS = $coef['K_sigma'] / ($coef['epsilon_sigma'] * $coef['beta']) * $sigmaA + $psiS * $sigmaM;
        $denT = $coef['K_tau'] / ($coef['epsilon_tau'] * $coef['beta']) * $tauA + $psiT * $tauM;
        $nS = ($denS > self::TOL && $sigma1 > 0.0) ? $sigma1 / $denS : null;
        $nT = ($denT > self::TOL && $tau1 > 0.0) ? $tau1 / $denT : null;
        $n = null;
        if ($nS !== null && $nT !== null) {
            $n = $nS * $nT / sqrt($nS * $nS + $nT * $nT);
        } elseif ($nS !== null) {
            $n = $nS;
        } elseif ($nT !== null) {
            $n = $nT;
        }
        return [
            'n_sigma' => $nS === null ? null : $this->clean($nS),
            'n_tau' => $nT === null ? null : $this->clean($nT),
            'safety' => $n === null ? null : $this->clean($n),
        ];
    }

    /**
     * Endurance limits sigma_-1, tau_-1 (MPa) and material category; null when
     * no matching verified row exists.
     *
     * @return array{sigma_1:float,tau_1:float,category:string}|null
     */
    public function endurance(string $materialId): ?array
    {
        if ($materialId === '') {
            return null;
        }
        $row = null;
        foreach ($this->materialRows as $candidate) {
            if (!is_array($candidate)) {
                continue;
            }
            if ((string) ($candidate['id'] ?? '') !== $materialId) {
                continue;
            }
            if (array_key_exists('verified', $candidate) && (int) $candidate['verified'] !== 1) {
                continue;
            }
            $row = $candidate;
            break;
        }
        if ($row === null) {
            return null;
        }
        return [
            'sigma_1' => (float) $row['sigma_endur'] / 1.0e6,
            'tau_1' => (float) $row['tau_endur'] / 1.0e6,
            'category' => (string) $row['category'],
        ];
    }

    /**
     * Asymmetry sensitivity psi_sigma, psi_tau by material category; zeroes
     * when no verified row exists.
     *
     * @return array{psi_sigma:float,psi_tau:float}
     */
    public function asymmetry(string $category): array
    {
        if ($category === '') {
            return ['psi_sigma' => 0.0, 'psi_tau' => 0.0];
        }
        $row = null;
        foreach ($this->asymmetryRows as $candidate) {
            if (!is_array($candidate)) {
                continue;
            }
            if ((string) ($candidate['material_category'] ?? '') !== $category) {
                continue;
            }
            if (array_key_exists('verified', $candidate) && (int) $candidate['verified'] !== 1) {
                continue;
            }
            $row = $candidate;
            break;
        }
        if ($row === null) {
            return ['psi_sigma' => 0.0, 'psi_tau' => 0.0];
        }
        return [
            'psi_sigma' => (float) $row['psi_sigma'],
            'psi_tau' => (float) $row['psi_tau'],
        ];
    }

    /** Required safety factor from the allowable table; null when no row matches. */
    public function requiredSafety(string $materialId, string $loadKind = 'bending'): ?float
    {
        if ($materialId === '') {
            return null;
        }
        foreach ($this->allowableRows as $candidate) {
            if (!is_array($candidate)) {
                continue;
            }
            if ((string) ($candidate['material_id'] ?? '') !== $materialId) {
                continue;
            }
            if ((string) ($candidate['load_kind'] ?? '') !== $loadKind) {
                continue;
            }
            if (array_key_exists('verified', $candidate) && (int) $candidate['verified'] !== 1) {
                continue;
            }
            return (float) $candidate['safety_factor'];
        }
        return null;
    }

    /** @return array{ok:bool,K_sigma:float,K_tau:float,epsilon_sigma:float,epsilon_tau:float,beta:float,error:?string,x:?float} */
    private function coefFail(string $error, ?float $x = null): array
    {
        return [
            'ok' => false,
            'K_sigma' => 1.0,
            'K_tau' => 1.0,
            'epsilon_sigma' => 1.0,
            'epsilon_tau' => 1.0,
            'beta' => 1.0,
            'error' => $error,
            'x' => $x,
        ];
    }

    /** @return array<string,list<array{0:float,1:float}>> */
    private function curves(): array
    {
        if ($this->cache === null) {
            $this->cache = $this->loadCurves();
        }
        return $this->cache;
    }

    /** @return array<string,list<array{0:float,1:float}>> */
    private function loadCurves(): array
    {
        $out = [];
        foreach ($this->curveRows as $row) {
            if (!is_array($row)) {
                continue;
            }
            if (array_key_exists('verified', $row) && (int) $row['verified'] !== 1) {
                continue;
            }
            $key = strtolower((string) $row['factor_kind']) . '|' . (string) $row['feature'];
            $out[$key][] = [(float) $row['x'], (float) $row['value']];
        }
        foreach ($out as &$points) {
            usort($points, static fn (array $a, array $b): int => $a[0] <=> $b[0]);
        }
        unset($points);
        return $out;
    }

    private function clean(float $v): float
    {
        return abs($v) < 1e-12 ? 0.0 : $v;
    }

    /** @param array<string,mixed> $input */
    private static function requireString(array $input, string $key): string
    {
        $value = $input[$key] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException($key . ' must be a string.');
        }
        return $value;
    }

    /** @param array<string,mixed> $input */
    private static function requireNumber(array $input, string $key): float
    {
        $value = $input[$key] ?? null;
        if (!is_int($value) && !is_float($value)) {
            throw new InvalidArgumentException($key . ' must be a number.');
        }
        return (float) $value;
    }

    /** @param array<string,mixed> $input */
    private static function optionalNumber(array $input, string $key): ?float
    {
        if (!array_key_exists($key, $input) || $input[$key] === null) {
            return null;
        }
        return self::requireNumber($input, $key);
    }

    /** @param array<string,mixed> $input @return array<string,mixed> */
    private static function site(array $input): array
    {
        $site = $input['site'] ?? null;
        if (!is_array($site)) {
            throw new InvalidArgumentException('site must be an array.');
        }
        return $site;
    }

    /** @param array<string,mixed> $input @return array{K_sigma:float,K_tau:float,epsilon_sigma:float,epsilon_tau:float,beta:float} */
    private static function coef(array $input): array
    {
        $coef = $input['coef'] ?? null;
        if (!is_array($coef)) {
            throw new InvalidArgumentException('coef must be an array.');
        }
        $out = [];
        foreach (['K_sigma', 'K_tau', 'epsilon_sigma', 'epsilon_tau', 'beta'] as $key) {
            $value = $coef[$key] ?? null;
            if (!is_int($value) && !is_float($value)) {
                throw new InvalidArgumentException('coef.' . $key . ' must be a number.');
            }
            $out[$key] = (float) $value;
        }
        return $out;
    }
}
