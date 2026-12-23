<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/**
 * Концентраторы напряжений и усталостный запас вала по ГОСТ 25.504 (f3-3-3).
 *
 * Эффективные коэффициенты K_sigma, K_tau, масштабный фактор epsilon_sigma, epsilon_tau и влияние поверхности
 * beta берутся из кривых картины мира (`rita_eng_factor_curve`), чувствительность к асимметрии цикла psi — из
 * `rita_eng_asymmetry`, пределы выносливости sigma_-1, tau_-1 и допускаемый запас [n] — из `rita_eng_material` и
 * `rita_eng_allowable`. Никакое справочное число в код не вписано.
 *
 * Между узлами кривой значение берётся линейной интерполяцией, за границей узлов — отказ с названной причиной
 * (экстраполяции нет: за пределами проверенного диапазона норма не действует, D-k06).
 *
 * Запас опасного сечения:
 *   n_sigma = sigma_-1 / ((K_sigma/(epsilon_sigma*beta))*sigma_a + psi_sigma*sigma_m),
 *   n_tau   = tau_-1   / ((K_tau/(epsilon_tau*beta))*tau_a + psi_tau*tau_m),
 *   n = n_sigma*n_tau / sqrt(n_sigma^2 + n_tau^2).
 * Единицы: напряжения МПа, размеры мм, относительные аргументы кривых безразмерны.
 */
final class RitaStressConcentration
{
    private const TOL = 1e-9;

    /** @var array<string,list<array{0:float,1:float}>>|null кривые, сгруппированные по «вид|признак» */
    private ?array $cache = null;
    private string $cacheGen = '';

    public function __construct(private RitaMemory $mem) {}

    /**
     * Значение кривой (kind, feature) в точке x: линейная интерполяция между узлами; вне узлов — null.
     * @param string $kind вид фактора (Ksigma, Ktau, EpsilonSigma, EpsilonTau, BetaSurface)
     * @param string $feature признак-аргумент (shoulder_r_over_d, diameter_mm, roughness_ra_um, …)
     */
    public function interpolate(string $kind, string $feature, float $x): ?float
    {
        if (!is_finite($x)) return null;
        $points = $this->curves()[strtolower($kind) . '|' . $feature] ?? null;
        if ($points === null || $points === []) return null;
        $n = count($points);
        $lo = $points[0][0];
        $hi = $points[$n - 1][0];
        if ($x < $lo - self::TOL || $x > $hi + self::TOL) return null;
        if ($n === 1 || $hi - $lo <= self::TOL) return $points[0][1];
        for ($i = 1; $i < $n; $i++) {
            if ($x <= $points[$i][0] + self::TOL) {
                $x0 = $points[$i - 1][0];
                $x1 = $points[$i][0];
                if ($x1 - $x0 <= self::TOL) return $points[$i][1];
                $t = ($x - $x0) / ($x1 - $x0);
                return $points[$i - 1][1] + $t * ($points[$i][1] - $points[$i - 1][1]);
            }
        }
        return $points[$n - 1][1];
    }

    /** Признак-аргумент кривой по виду концентратора; null — концентратора нет. */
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

    /** Безразмерный аргумент кривой из описания концентратора: r/d, глубина/d или натяг/d. */
    public function argumentOf(string $kind, array $site, float $d): float
    {
        if ($d <= 0.0) return NAN;
        return match ($kind) {
            'shoulder' => (float)($site['r'] ?? 0.0) / $d,
            'keyway', 'thread' => (float)($site['depth'] ?? 0.0) / $d,
            'fit' => (float)($site['interference'] ?? 0.0) / $d,
            default => 0.0,
        };
    }

    /**
     * Коэффициенты сечения: K_sigma, K_tau, epsilon_sigma, epsilon_tau, beta. Вид 'none' — гладкий вал (K = 1).
     * Отказ (ok = false) с названной причиной: незнакомый вид, кривая вне узлов, диаметр вне масштабной кривой.
     * @param array $site описание концентратора (kind, r, depth, interference, …)
     * @param float $d диаметр сечения, мм
     * @param float|null $beta заданное влияние поверхности; null — взять из шероховатости
     * @param float|null $roughnessRa шероховатость Ra, мкм (если beta не задан)
     * @return array{ok:bool,K_sigma:float,K_tau:float,epsilon_sigma:float,epsilon_tau:float,beta:float,error:?string,x:?float}
     */
    public function coefficients(array $site, float $d, ?float $beta = null, ?float $roughnessRa = null): array
    {
        if (!is_finite($d) || $d <= 0.0) return $this->coefFail('fatigue.diameter');
        $kind = (string)($site['kind'] ?? 'none');
        $ks = 1.0;
        $kt = 1.0;
        $x = null;
        $feature = $this->featureOf($kind);
        if ($feature === null && $kind !== 'none') return $this->coefFail('fatigue.kind');
        if ($feature !== null) {
            $x = $this->argumentOf($kind, $site, $d);
            if (!is_finite($x) || $x < 0.0) return $this->coefFail('fatigue.notch');
            $ks = isset($site['K_sigma']) ? (float)$site['K_sigma'] : $this->interpolate('Ksigma', $feature, $x);
            if ($ks === null) return $this->coefFail('fatigue.k_sigma', $x);
            $kt = isset($site['K_tau']) ? (float)$site['K_tau'] : $this->interpolate('Ktau', $feature, $x);
            if ($kt === null) return $this->coefFail('fatigue.k_tau', $x);
        } else {
            if (isset($site['K_sigma'])) $ks = (float)$site['K_sigma'];
            if (isset($site['K_tau'])) $kt = (float)$site['K_tau'];
        }
        $es = isset($site['epsilon_sigma']) ? (float)$site['epsilon_sigma'] : $this->interpolate('EpsilonSigma', 'diameter_mm', $d);
        if ($es === null) return $this->coefFail('fatigue.epsilon_sigma');
        $et = isset($site['epsilon_tau']) ? (float)$site['epsilon_tau'] : $this->interpolate('EpsilonTau', 'diameter_mm', $d);
        if ($et === null) return $this->coefFail('fatigue.epsilon_tau');
        if ($es <= 0.0) return $this->coefFail('fatigue.epsilon_sigma');
        if ($et <= 0.0) return $this->coefFail('fatigue.epsilon_tau');
        if ($ks <= 0.0) return $this->coefFail('fatigue.k_sigma', $x);
        if ($kt <= 0.0) return $this->coefFail('fatigue.k_tau', $x);
        $b = $beta;
        if ($b === null && $roughnessRa !== null) $b = $this->interpolate('BetaSurface', 'roughness_ra_um', $roughnessRa);
        if ($b === null) $b = 1.0;
        if (!is_finite($b) || $b <= 0.0) return $this->coefFail('fatigue.beta');
        return ['ok' => true, 'K_sigma' => $ks, 'K_tau' => $kt, 'epsilon_sigma' => $es,
            'epsilon_tau' => $et, 'beta' => $b, 'error' => null, 'x' => $x];
    }

    /**
     * Запас по ГОСТ 25.504 по амплитудам и средним цикла. Работает только изгиб или только кручение — запас по
     * нему; оба слагаемых нулевые — запаса нет (null, бесконечная выносливость не выдумывается).
     * @return array{n_sigma:?float,n_tau:?float,safety:?float}
     */
    public function safety(float $sigmaA, float $sigmaM, float $tauA, float $tauM,
        float $sigma1, float $tau1, array $coef, float $psiS, float $psiT): array
    {
        $denS = $coef['K_sigma'] / ($coef['epsilon_sigma'] * $coef['beta']) * $sigmaA + $psiS * $sigmaM;
        $denT = $coef['K_tau'] / ($coef['epsilon_tau'] * $coef['beta']) * $tauA + $psiT * $tauM;
        $nS = ($denS > self::TOL && $sigma1 > 0.0) ? $sigma1 / $denS : null;
        $nT = ($denT > self::TOL && $tau1 > 0.0) ? $tau1 / $denT : null;
        $n = null;
        if ($nS !== null && $nT !== null) $n = $nS * $nT / sqrt($nS * $nS + $nT * $nT);
        elseif ($nS !== null) $n = $nS;
        elseif ($nT !== null) $n = $nT;
        return [
            'n_sigma' => $nS === null ? null : $this->clean($nS),
            'n_tau' => $nT === null ? null : $this->clean($nT),
            'safety' => $n === null ? null : $this->clean($n),
        ];
    }

    /**
     * Пределы выносливости материала sigma_-1, tau_-1 (МПа) и род материала; null — строки нет.
     * @return array{sigma_1:float,tau_1:float,category:string}|null
     */
    public function endurance(string $materialId): ?array
    {
        if ($materialId === '') return null;
        $row = $this->mem->row(
            'SELECT sigma_endur, tau_endur, category FROM rita_eng_material WHERE id = ? AND verified = 1',
            [$materialId]);
        if ($row === null) return null;
        return [
            'sigma_1' => (float)$row['sigma_endur'] / 1.0e6,
            'tau_1' => (float)$row['tau_endur'] / 1.0e6,
            'category' => (string)$row['category'],
        ];
    }

    /**
     * Чувствительность к асимметрии цикла psi_sigma, psi_tau по роду материала; нет строки — нули.
     * @return array{psi_sigma:float,psi_tau:float}
     */
    public function asymmetry(string $category): array
    {
        if ($category === '') return ['psi_sigma' => 0.0, 'psi_tau' => 0.0];
        $row = $this->mem->row(
            'SELECT psi_sigma, psi_tau FROM rita_eng_asymmetry WHERE material_category = ? AND verified = 1',
            [$category]);
        if ($row === null) return ['psi_sigma' => 0.0, 'psi_tau' => 0.0];
        return ['psi_sigma' => (float)$row['psi_sigma'], 'psi_tau' => (float)$row['psi_tau']];
    }

    /** Допускаемый запас [n] из справочника; нет строки — null (проверка не выдумывается). */
    public function requiredSafety(string $materialId, string $loadKind = 'bending'): ?float
    {
        if ($materialId === '') return null;
        $v = $this->mem->value(
            'SELECT safety_factor FROM rita_eng_allowable WHERE material_id = ? AND load_kind = ? AND verified = 1 LIMIT 1',
            [$materialId, $loadKind]);
        return $v === null ? null : (float)$v;
    }

    private function coefFail(string $error, ?float $x = null): array
    {
        return ['ok' => false, 'K_sigma' => 1.0, 'K_tau' => 1.0, 'epsilon_sigma' => 1.0,
            'epsilon_tau' => 1.0, 'beta' => 1.0, 'error' => $error, 'x' => $x];
    }

    /** @return array<string,list<array{0:float,1:float}>> */
    private function curves(): array
    {
        $gen = $this->mem->tableGen('rita_eng_factor_curve');
        if ($this->cache === null || $this->cacheGen !== $gen) {
            $this->cache = $this->loadCurves();
            $this->cacheGen = $gen;
        }
        return $this->cache;
    }

    /** @return array<string,list<array{0:float,1:float}>> */
    private function loadCurves(): array
    {
        $rows = $this->mem->rows(
            'SELECT factor_kind, feature, x, value FROM rita_eng_factor_curve WHERE verified = 1 ORDER BY x ASC');
        $out = [];
        foreach ($rows as $row) {
            $key = strtolower((string)$row['factor_kind']) . '|' . (string)$row['feature'];
            $out[$key][] = [(float)$row['x'], (float)$row['value']];
        }
        return $out;
    }

    private function clean(float $v): float
    {
        return abs($v) < 1e-12 ? 0.0 : $v;
    }
}
