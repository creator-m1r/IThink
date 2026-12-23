<?php
declare(strict_types=1);

/** Validate engineering reference rows. Use --apply only after independent source review. */
$path = $argv[1] ?? '';
$apply = in_array('--apply', $argv, true);
$report = '';
foreach ($argv as $index => $argument) {
    if ($argument === '--report' && isset($argv[$index + 1])) $report = (string)$argv[$index + 1];
}
if ($path === '' || !is_file($path)) {
    fwrite(STDERR, "Usage: php Rita/tools/std-verify.php <sqlite> [--apply]\n");
    exit(2);
}
$db = new PDO('sqlite:' . $path);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$tables = ['rita_eng_material', 'rita_eng_material_temp', 'rita_eng_profile', 'rita_eng_std_part'];
$optionalTables = ['rita_eng_tolerance_range', 'rita_eng_tolerance_grade', 'rita_eng_deviation', 'rita_eng_fit', 'rita_eng_factor_curve', 'rita_eng_allowable', 'rita_eng_friction'];
$jointOptionalTables = ['rita_eng_weld_resistance', 'rita_eng_weld_factor', 'rita_eng_bolt_class', 'rita_eng_thread_area'];
$flowTables = ['rita_eng_vessel_factor', 'rita_eng_local_loss', 'rita_eng_roughness', 'rita_eng_fluid_property'];
$effectTables = ['rita_eng_func', 'rita_eng_effect_seed', 'rita_eng_effect'];
$dfmTable = 'rita_eng_dfm_rule';
$transmissionTables = ['rita_eng_gear_module', 'rita_eng_ratio_series', 'rita_eng_belt_section', 'rita_eng_chain'];
$pneumoHydraulicTables = ['rita_eng_cylinder', 'rita_eng_cylinder_stroke', 'rita_eng_gear_pump', 'rita_eng_hydraulic_pipe', 'rita_eng_flow_rule'];
$portTable = 'rita_eng_port';
$drawTable = 'rita_draw_rule';
$portGraphTables = ['rita_eng_adapter_rule', 'rita_eng_unit_envelope', 'rita_eng_flow_axis', 'rita_eng_rcl_map'];
$principleTable = 'rita_eng_principle';
$errors = [];
$auditErrors = [];
$auditRows = [];
$engineeringTables = [
    'rita_spec_bound', 'rita_spec_cue', 'rita_env_requirement', 'rita_exec_env',
    'rita_eng_material', 'rita_eng_material_temp', 'rita_eng_profile', 'rita_eng_std_part',
    'rita_eng_func', 'rita_eng_effect_seed', 'rita_eng_effect', 'rita_eng_port',
    'rita_repair_topology', 'rita_eng_tolerance_range', 'rita_eng_tolerance_grade',
    'rita_eng_deviation', 'rita_eng_fit', 'rita_eng_factor_curve', 'rita_eng_allowable',
    'rita_eng_friction', 'rita_eng_weld_resistance', 'rita_eng_weld_factor',
    'rita_eng_bolt_class', 'rita_eng_thread_area', 'rita_eng_vessel_factor',
    'rita_eng_local_loss', 'rita_eng_roughness', 'rita_eng_fluid_property',
    'rita_eng_dfm_rule',
    'rita_eng_gear_module', 'rita_eng_ratio_series', 'rita_eng_belt_section', 'rita_eng_chain',
    'rita_eng_cylinder', 'rita_eng_cylinder_stroke', 'rita_eng_gear_pump', 'rita_eng_hydraulic_pipe', 'rita_eng_flow_rule',
    'rita_eng_adapter_rule', 'rita_eng_unit_envelope', 'rita_eng_flow_axis', 'rita_eng_rcl_map', 'rita_eng_principle',
    'rita_eng_cable', 'rita_eng_drive_rule',
];
foreach ($tables as $table) {
    $exists = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$table'")->fetchColumn();
    if ($exists !== 1) $errors[] = "$table: missing table";
}
$electricalAuditTables = ['rita_eng_cable', 'rita_eng_drive_rule'];
foreach ($electricalAuditTables as $table) {
    if ((int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$table'")->fetchColumn() === 1) $engineeringTables[] = $table;
}
$check = static function (float $value, float $min, float $max): bool { return is_finite($value) && $value > $min && $value < $max; };
$hasGost = static function (string $value): bool { return (bool)preg_match('/(?:\x{0413}\x{041e}\x{0421}\x{0422}|ISO)\s+[0-9]/u', $value); };
if (!$errors) {
    foreach ($db->query('SELECT * FROM rita_eng_material') as $row) {
        $e = (float)$row['E_pa'];
        $gExpected = $e / (2.0 * (1.0 + (float)$row['nu']));
        $gError = abs((float)$row['G_pa'] - $gExpected) / $gExpected;
        $ok = $check((float)$row['rho'], 100.0, 30000.0) && $check($e, 1.0e6, 1.0e12)
            && $check((float)$row['G_pa'], 1.0e5, 1.0e12) && $gError <= 0.03
            && (float)$row['nu'] > -1.0 && (float)$row['nu'] < 0.5
            && $check((float)$row['sigma_y_pa'], 0.0, 1.0e10)
            && $check((float)$row['sigma_u_pa'], (float)$row['sigma_y_pa'], 1.0e11)
            && $check((float)$row['sigma_endur'], 0.0, (float)$row['sigma_u_pa'])
            && $check((float)$row['tau_endur'], 0.0, 1.0e11)
            && $check((float)$row['KCU_j_cm2'], 0.0, 1000.0)
            && $check((float)$row['hardness_hb'], 0.0, 1000.0)
            && (float)$row['temp_min_c'] < (float)$row['temp_max_c']
            && $hasGost((string)$row['standard']) && $row['source'] !== '';
        if (!$ok) {
            $errors[] = "rita_eng_material: {$row['id']}";
            if ($apply) $db->prepare('UPDATE rita_eng_material SET verified = 0 WHERE id = ?')->execute([$row['id']]);
        } elseif ($apply) {
            $db->prepare('UPDATE rita_eng_material SET verified = 1 WHERE id = ?')->execute([$row['id']]);
        }
    }
    $curves = [];
    foreach ($db->query('SELECT * FROM rita_eng_material_temp ORDER BY material_id, T_c') as $row) {
        $id = (string)$row['material_id'];
        $curves[$id][] = $row;
        $ok = $check((float)$row['T_c'], -273.15, 1000.0)
            && $check((float)$row['E_pa'], 1.0e5, 1.0e12)
            && $check((float)$row['sigma_y_pa'], 0.0, 1.0e12)
            && (string)$row['source'] !== '';
        if (!$ok) $errors[] = "rita_eng_material_temp: {$id}:{$row['T_c']}";
    }
    foreach ($curves as $id => $rows) {
        $material = $db->prepare('SELECT E_pa, sigma_y_pa, sigma_u_pa, temp_min_c, temp_max_c FROM rita_eng_material WHERE id = ?');
        $material->execute([$id]); $base = $material->fetch(PDO::FETCH_ASSOC);
        if (!$base || count($rows) < 4) { $errors[] = "rita_eng_material_temp: incomplete {$id}"; continue; }
        $lastT = null; $lastE = INF; $lastYield = INF;
        foreach ($rows as $row) {
            $t = (float)$row['T_c']; $e = (float)$row['E_pa']; $yield = (float)$row['sigma_y_pa'];
            $ok = $lastT === null || ($t > $lastT && $e < $lastE && $yield < $lastYield)
                && $t >= (float)$base['temp_min_c'] && $t <= (float)$base['temp_max_c']
                && $yield < (float)$base['sigma_u_pa'];
            if (!$ok) $errors[] = "rita_eng_material_temp: order {$id}:{$t}";
            $lastT = $t; $lastE = $e; $lastYield = $yield;
        }
        $first = $rows[0];
        if (abs((float)$first['E_pa'] - (float)$base['E_pa']) / (float)$base['E_pa'] > 0.03
            || abs((float)$first['sigma_y_pa'] - (float)$base['sigma_y_pa']) / (float)$base['sigma_y_pa'] > 0.03) {
            $errors[] = "rita_eng_material_temp: base mismatch {$id}";
        }
    }
    // Сортаменты. Трубы сверяются с геометрией сечения; прокат (швеллер, двутавр, уголок) — табличный, поэтому
    // сверяется по независимым связям: масса = A·ρ, W = I/c, радиус инерции и момент внутри границ сечения.
    // Заглушки (I или W не больше единицы) не проходят никогда.
    $profiles = iterator_to_array($db->query('SELECT * FROM rita_eng_profile'));
    // Standards can overlap in height; monotonicity is meaningful per series.
    $lastMass = [];
    usort($profiles, static fn (array $a, array $b): int => [$a['kind'], (float)$a['h_mm'], (float)$a['b_mm'], (float)$a['s_mm']]
        <=> [$b['kind'], (float)$b['h_mm'], (float)$b['b_mm'], (float)$b['s_mm']]);
    $rel = static fn (float $have, float $want): float => $want > 0.0 ? abs($have - $want) / $want : 1.0;
    foreach ($profiles as $row) {
        $h = (float)$row['h_mm'];
        $b = (float)$row['b_mm'];
        $s = (float)$row['s_mm'];
        $A = (float)$row['area_mm2'];
        $iy = (float)$row['Iy_mm4'];
        $iz = (float)$row['Iz_mm4'];
        $wy = (float)$row['Wy_mm3'];
        $wz = (float)$row['Wz_mm3'];
        $J = (float)$row['J_mm4'];
        $mass = (float)$row['mass_kg_m'];
        $kind = (string)$row['kind'];
        $ok = $check($h, 0.0, 10000.0) && $check($b, 0.0, 10000.0) && $check($s, 0.0, 0.5 * min($h, $b))
            && $check($A, 0.0, $h * $b) && $iy > 1.0 && $iz > 1.0 && $wy > 1.0 && $wz > 1.0 && $J > 1.0
            && $rel($mass, $A * 0.00785) <= 0.02
            && preg_match('/GOST\s+[0-9]/', (string)$row['standard']) === 1 && $row['source'] !== '';
        if ($ok) {
            $ok = match ($kind) {
                'tube_rect' => $rel($A, 2.0 * $s * ($h + $b - 2.0 * $s)) <= 0.02
                    && $rel($iy, ($b * $h ** 3 - ($b - 2.0 * $s) * ($h - 2.0 * $s) ** 3) / 12.0) <= 0.005
                    && $rel($iz, ($h * $b ** 3 - ($h - 2.0 * $s) * ($b - 2.0 * $s) ** 3) / 12.0) <= 0.005
                    && $rel($wy, 2.0 * $iy / $h) <= 0.005 && $rel($wz, 2.0 * $iz / $b) <= 0.005,
                'tube_round' => $rel($A, M_PI * ($b * $s - $s * $s)) <= 0.02
                    && $rel($iy, M_PI * ($b ** 4 - ($b - 2.0 * $s) ** 4) / 64.0) <= 0.005 && $rel($iz, $iy) <= 0.005
                    && $rel($wy, 2.0 * $iy / $b) <= 0.005,
                // Симметричный по высоте прокат: W = 2I/h до 2 %; площадь не меньше стенки с тонкими полками;
                // момент между «одна стенка» и «сплошной прямоугольник»; слабая ось слабее сильной.
                'ibeam', 'channel' => $A >= 2.0 * $b * $s + ($h - 2.0 * $s) * $s
                    && $iy > $s * $h ** 3 / 12.0 && $iy < $b * $h ** 3 / 12.0 && $iz < $iy
                    && $rel($wy, 2.0 * $iy / $h) <= 0.02
                    && ($kind === 'channel' || $rel($wz, 2.0 * $iz / $b) <= 0.02),
                // Уголок: площадь ≈ сумма перьев (скругления дают до +10 %); центр тяжести внутри пера: W > I/h.
                'angle_equal', 'angle_unequal' => $A >= ($h + $b - $s) * $s * 0.98 && $A <= ($h + $b - $s) * $s * 1.10
                    && $iy < $s * $h ** 3 / 3.0 + $b * $s ** 3 && $wy > $iy / $h && $wy < 2.0 * $iy / $h
                    && ($kind === 'angle_unequal' || $rel($iy, $iz) <= 0.005),
                default => false,
            };
        }
        $series = $kind . '|' . (string)$row['standard'];
        if (str_starts_with($kind, 'tube_')) $series .= '|' . $b . '|' . $s;
        if (isset($lastMass[$series]) && $mass + 1.0e-9 < $lastMass[$series]) $ok = false;
        $lastMass[$series] = $mass;
        if (!$ok) {
            $errors[] = "rita_eng_profile: {$row['id']}";
            if ($apply) $db->prepare('UPDATE rita_eng_profile SET verified = 0 WHERE id = ?')->execute([$row['id']]);
        } elseif ($apply) {
            $db->prepare('UPDATE rita_eng_profile SET verified = 1 WHERE id = ?')->execute([$row['id']]);
        }
    }
    foreach ($db->query('SELECT * FROM rita_eng_std_part') as $row) {
        $dims = json_decode((string)$row['dims_json'], true);
        $kind = (string)$row['kind'];
        $positive = static function (array $data, array $keys): bool {
            foreach ($keys as $key) if (!isset($data[$key]) || !is_numeric($data[$key]) || (float)$data[$key] <= 0.0) return false;
            return true;
        };
        $ok = is_array($dims) && $check((float)$row['key_size_mm'], 0.0, 100000.0)
            && (float)$row['mass_kg'] > 0.0 && $row['source'] !== '' && $row['designation'] !== ''
            && preg_match('/(?:GOST|ISO|\x{0413}\x{041e}\x{421}\x{422})\s+[0-9]/u', (string)$row['standard']) === 1;
        if ($ok) {
            $ok = match ($kind) {
                'bolt' => $positive($dims, ['d', 'L', 'S', 'k']) && (float)$dims['L'] >= (float)$dims['d']
                    && (!array_key_exists('p', $dims) || ((float)$dims['p'] > 0.0 && (float)$dims['p'] < (float)$dims['d'])),
                'nut' => $positive($dims, ['d', 'S', 'm']),
                'washer' => $positive($dims, ['d', 'D', 's']) && (float)$dims['d'] < (float)$dims['D'],
                'key' => $positive($dims, ['b', 'h', 'L', 't1', 't2']) && (float)$dims['b'] < (float)$dims['L']
                    && (array_key_exists('d_min', $dims) ? ((float)$dims['d_min'] < (float)$dims['d_max']
                        && (float)$dims['d_min'] >= 6.0 && (float)$dims['d_max'] <= 200.0
                        && abs((float)$dims['t1'] + (float)$dims['t2'] - (float)$dims['h']) <= 0.3) : isset($dims['d']))
                    && (float)$dims['b'] > 0.0,
                'bearing_ball', 'bearing_taper', 'bearing_spherical', 'bearing_thrust' => $positive($dims, ['d', 'D', 'B', 'C', 'C0', 'n_pred'])
                    && (float)$dims['d'] < (float)$dims['D'] && (float)$dims['C'] > 0.0 && (float)$dims['C0'] > 0.0,
                'motor' => $positive($dims, ['P_kW', 'rpm', 'T_Nm', 'L', 'W', 'H', 'h', 'd1'])
                    && abs((float)$dims['T_Nm'] - 9550.0 * (float)$dims['P_kW'] / (float)$dims['rpm']) <= 0.03,
                'gearbox', 'worm_gearbox', 'planetary_gearbox' => $positive($dims, ['u', 'T_out', 'a_w', 'L', 'W', 'H'])
                    && (float)$dims['u'] >= 1.0 && (float)$dims['a_w'] <= (float)$dims['L'],
                'coupling_muvp', 'coupling_jaw', 'coupling_gear', 'coupling_rigid' => $positive($dims, ['T_nom', 'd_min', 'd_max', 'n_pred', 'L', 'D'])
                    && (float)$dims['d_min'] < (float)$dims['d_max'] && (float)$dims['n_pred'] > 0.0
                    && (float)($dims['misalign_angular_deg'] ?? 0.0) >= 0.0
                    && (float)($dims['misalign_parallel_mm'] ?? 0.0) >= 0.0
                    && (float)($dims['misalign_axial_mm'] ?? 0.0) >= 0.0,
                default => false,
            };
        }
        if (!$ok) $errors[] = "rita_eng_std_part: {$row['id']}";
        elseif ($apply) $db->prepare('UPDATE rita_eng_std_part SET verified = 1 WHERE id = ?')->execute([$row['id']]);
    }
    $cableExists = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = 'rita_eng_cable'")->fetchColumn() === 1;
    if ($cableExists) foreach ($db->query('SELECT * FROM rita_eng_cable') as $row) {
        $ok = $check((float)$row['section_mm2'], 0.0, 10000.0) && (int)$row['cores'] >= 2
            && in_array((string)$row['material'], ['Cu', 'Al'], true) && $row['insulation'] !== ''
            && in_array((string)$row['install_method'], ['B1', 'C'], true) && $check((float)$row['ampacity_a'], 0.0, 10000.0)
            && $hasGost((string)$row['standard']) && $row['source'] !== '' && (int)$row['verified'] === 1;
        if (!$ok) $errors[] = "rita_eng_cable: {$row['id']}";
    }
    $driveRuleExists = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = 'rita_eng_drive_rule'")->fetchColumn() === 1;
    if ($driveRuleExists) foreach ($db->query('SELECT * FROM rita_eng_drive_rule') as $row) {
        $kind = (string)$row['kind']; $value = (float)$row['value'];
        $ok = $value > 0.0 && $row['unit'] !== '' && trim((string)$row['standard']) !== '' && $row['source'] !== ''
            && (int)$row['verified'] === 1
            && (($kind === 'cos_phi' || $kind === 'efficiency') ? $value <= 1.0 : true);
        if (!$ok) $errors[] = "rita_eng_drive_rule: {$row['id']}";
    }

    $portGraphExists = [];
    foreach ($portGraphTables as $table) $portGraphExists[$table] = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$table'")->fetchColumn() === 1;
    if (in_array(true, $portGraphExists, true)) {
        foreach ($portGraphTables as $table) if (!$portGraphExists[$table]) $errors[] = "$table: missing table";
    }
    if (count(array_filter($portGraphExists)) === count($portGraphTables)) {
        $validPortKinds = ['mech_rot', 'mech_lin', 'fluid', 'elec', 'optical'];
        $validTests = ['speed_ratio', 'shaft_to_shaft', 'motion_change', 'guard'];
        foreach ($db->query('SELECT * FROM rita_eng_adapter_rule ORDER BY n') as $row) {
            $rangeOk = $row['test'] === 'speed_ratio' ? (float)$row['hi'] > (float)$row['lo'] : (float)$row['lo'] >= 0.0 && (float)$row['hi'] >= 0.0;
            $ok = in_array($row['test'], $validTests, true) && in_array($row['port_kind'], $validPortKinds, true)
                && ($row['port_kind_to'] === '' || in_array($row['port_kind_to'], $validPortKinds, true))
                && $rangeOk && (float)$row['efficiency'] > 0.0 && (float)$row['efficiency'] <= 1.0
                && trim((string)$row['adapter_concept']) !== '' && trim((string)$row['note_ru']) !== '' && trim((string)$row['source']) !== '';
            if (!$ok) $errors[] = "rita_eng_adapter_rule: {$row['n']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_unit_envelope') as $row) {
            $ok = trim((string)$row['concept']) !== '' && in_array((string)$row['scale_by'], ['', 'P', 'T', 'F'], true)
                && (float)$row['ref_value'] > 0.0 && (float)$row['exponent'] >= 0.0
                && (float)$row['l_mm'] > 0.0 && (float)$row['b_mm'] > 0.0 && (float)$row['h_mm'] > 0.0
                && (float)$row['mass_kg'] > 0.0 && (float)$row['shaft_h'] > 0.0 && (float)$row['cost_k'] > 0.0
                && in_array((int)$row['verified'], [0, 1], true) && trim((string)$row['source']) !== '';
            if ((int)$row['verified'] === 1) $ok = $ok && (float)$row['l_mm'] > 1.0 && (float)$row['b_mm'] > 1.0
                && (float)$row['h_mm'] > 1.0 && (float)$row['mass_kg'] > 1.0;
            if (!$ok) $errors[] = "rita_eng_unit_envelope: {$row['concept']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_flow_axis') as $row) {
            $ok = in_array($row['port_kind'], $validPortKinds, true) && preg_match('/^[+-][xyz]$/', (string)$row['axis']) === 1
                && in_array((int)$row['gravity'], [0, 1], true) && trim((string)$row['note_ru']) !== '';
            if (!$ok) $errors[] = "rita_eng_flow_axis: {$row['port_kind']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_rcl_map') as $row) {
            $ok = trim((string)$row['concept']) !== '' && in_array($row['rcl_kind'], ['shell_housing', 'shaft', 'plate'], true)
                && (float)$row['wall_mm'] > 0.0 && trim((string)$row['note_ru']) !== '';
            if (!$ok) $errors[] = "rita_eng_rcl_map: {$row['concept']}";
        }
    }
    $principleExists = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$principleTable'")->fetchColumn() === 1;
    if ($principleExists) {
        $functionIds = [];
        foreach ($db->query('SELECT id FROM rita_eng_func') as $row) $functionIds[(string)$row['id']] = true;
        $principleCounts = [];
        foreach ($db->query('SELECT * FROM rita_eng_principle ORDER BY func_id, n') as $row) {
            $principleCounts[$row['func_id']] = ($principleCounts[$row['func_id']] ?? 0) + 1;
            $port = $db->prepare('SELECT count(*) FROM rita_eng_port WHERE concept = ?');
            $port->execute([$row['carrier_concept']]);
            $portBacked = (string)$row['source'] !== 'Koller:carrier-principles-k21' || (int)$port->fetchColumn() > 0;
            $ok = isset($functionIds[$row['func_id']]) && (int)$row['n'] > 0 && $portBacked
                && trim((string)$row['law_or_proc']) !== '' && trim((string)$row['applicability']) !== ''
                && (float)$row['efficiency_typ'] > 0.0 && (float)$row['efficiency_typ'] <= 1.0
                && trim((string)$row['pros_ru']) !== '' && trim((string)$row['cons_ru']) !== '' && trim((string)$row['source']) !== '';
            if (!$ok) $errors[] = "rita_eng_principle: {$row['func_id']}:{$row['n']}";
        }
        foreach (array_keys($functionIds) as $functionId) if (($principleCounts[$functionId] ?? 0) < 4) $errors[] = "rita_eng_principle: too few carriers $functionId";
    }
    $optionalExists = [];
    foreach ($optionalTables as $table) {
        $optionalExists[$table] = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$table'")->fetchColumn() === 1;
    }
    if (in_array(true, $optionalExists, true)) {
        foreach ($optionalTables as $table) if (!$optionalExists[$table]) $errors[] = "$table: missing table";
    }
    if (count(array_filter($optionalExists)) === count($optionalTables)) {
        $ranges = iterator_to_array($db->query('SELECT * FROM rita_eng_tolerance_range ORDER BY id'));
        $previousMax = 0.0;
        foreach ($ranges as $range) {
            $min = (float)$range['min_mm']; $max = (float)$range['max_mm'];
            $ok = $min >= $previousMax && $max > $min && $max <= 500.0 && (float)$range['mean_mm'] > $min
                && (float)$range['mean_mm'] < $max && $range['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_tolerance_range: {$range['id']}";
            $previousMax = $max;
            $grades = $db->prepare('SELECT * FROM rita_eng_tolerance_grade WHERE range_id = ? ORDER BY grade');
            $grades->execute([$range['id']]); $rows = $grades->fetchAll(PDO::FETCH_ASSOC);
            $last = 0.0; $seen = [];
            foreach ($rows as $row) {
                $grade = (int)$row['grade']; $value = (float)$row['tolerance_um'];
                $valid = $grade >= 5 && $grade <= 14 && !isset($seen[$grade]) && $value > $last && $row['source'] !== '';
                if (!$valid) $errors[] = "rita_eng_tolerance_grade: {$range['id']}:{$grade}";
                $seen[$grade] = true; $last = $value;
            }
            if (count($rows) !== 10) $errors[] = "rita_eng_tolerance_grade: {$range['id']}:count";
        }
        $deviations = iterator_to_array($db->query('SELECT * FROM rita_eng_deviation'));
        $required = ['H:hole', 'h:shaft', 'JS:hole', 'js:shaft', 'G:hole', 'g:shaft', 'K:hole', 'k:shaft', 'P:hole', 'p:shaft'];
        $actual = [];
        foreach ($deviations as $row) {
            $key = $row['letter'] . ':' . $row['element']; $actual[$key] = true;
            $valid = in_array($row['element'], ['hole', 'shaft'], true) && (float)$row['coefficient'] >= 0.0
                && (float)$row['exponent'] >= 0.0 && abs((int)$row['direction']) === 1 && $row['source'] !== '';
            if (!$valid) $errors[] = "rita_eng_deviation: {$key}";
        }
        foreach ($required as $key) if (!isset($actual[$key])) $errors[] = "rita_eng_deviation: missing {$key}";
        foreach ($db->query('SELECT * FROM rita_eng_fit') as $row) {
            $valid = preg_match('/^[A-Z][0-9]\/[a-z][0-9]$/', (string)$row['designation']) === 1
                && $row['hole_class'] . '/' . $row['shaft_class'] === $row['designation']
                && (float)$row['clearance_min_um'] <= (float)$row['clearance_max_um'] && $row['source'] !== '';
            if (!$valid) $errors[] = "rita_eng_fit: {$row['designation']}";
        }
        if ($apply) {
            $db->exec('UPDATE rita_eng_tolerance_range SET verified = 1');
            $db->exec('UPDATE rita_eng_tolerance_grade SET verified = 1');
            $db->exec('UPDATE rita_eng_deviation SET verified = 1');
            $db->exec('UPDATE rita_eng_fit SET verified = 1');
        }
    }
    $factorExists = $optionalExists['rita_eng_factor_curve'] && $optionalExists['rita_eng_allowable'] && $optionalExists['rita_eng_friction'];
    if ($factorExists) {
        foreach ($db->query('SELECT * FROM rita_eng_factor_curve') as $row) {
            $ok = in_array((string)$row['factor_kind'], ['Ksigma', 'Ktau', 'EpsilonSigma', 'EpsilonTau', 'BetaSurface'], true)
                && $row['feature'] !== '' && (float)$row['x'] >= 0.0 && (float)$row['value'] > 0.0
                && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_factor_curve: {$row['id']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_allowable') as $row) {
            $ok = $row['material_id'] !== '' && in_array((string)$row['load_kind'], ['bending', 'torsion'], true)
                && (float)$row['temp_min_c'] < (float)$row['temp_max_c'] && (float)$row['safety_factor'] > 1.0
                && (float)$row['allowable_mpa'] > 0.0 && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_allowable: {$row['id']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_friction') as $row) {
            $ok = $row['joint_kind'] !== '' && $row['surface'] !== '' && $row['condition'] !== ''
                && (float)$row['mu_min'] > 0.0 && (float)$row['mu_min'] <= (float)$row['mu_typ']
                && (float)$row['mu_typ'] <= (float)$row['mu_max'] && (float)$row['mu_max'] < 1.0
                && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_friction: {$row['id']}";
        }
    }
    $jointTables = ['rita_eng_weld_resistance', 'rita_eng_weld_factor', 'rita_eng_bolt_class', 'rita_eng_thread_area'];
    $jointOptionalExists = [];
    foreach ($jointOptionalTables as $table) {
        $jointOptionalExists[$table] = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$table'")->fetchColumn() === 1;
    }
    $jointExists = array_reduce($jointTables, static fn (bool $carry, string $table): bool => $carry && $jointOptionalExists[$table], true);
    if ($jointExists) {
        foreach ($db->query('SELECT * FROM rita_eng_weld_resistance') as $row) {
            $ok = preg_match('/^group_[1-4]$/', (string)$row['steel_group']) === 1
                && (float)$row['thickness_min'] > 0.0 && (float)$row['thickness_max'] > (float)$row['thickness_min']
                && (float)$row['Rwf_mpa'] > 0.0 && (float)$row['Rwz_mpa'] > (float)$row['Rwf_mpa']
                && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_weld_resistance: {$row['id']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_weld_factor') as $row) {
            $ok = in_array((string)$row['weld_kind'], ['fillet', 'butt'], true)
                && (float)$row['beta_f'] > 0.0 && (float)$row['beta_f'] <= 1.0
                && (float)$row['beta_z'] > 0.0 && (float)$row['beta_z'] <= 1.0
                && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_weld_factor: {$row['id']}";
        }
        $previousTensile = 0.0;
        foreach ($db->query('SELECT * FROM rita_eng_bolt_class ORDER BY tensile_mpa, class_name') as $row) {
            $tensile = (float)$row['tensile_mpa']; $yield = (float)$row['yield_mpa']; $proof = (float)$row['proof_mpa'];
            $ok = preg_match('/^(?:[4-9]|1[0-2])\.[6-9]$/', (string)$row['class_name']) === 1
                && $tensile > $yield && $yield >= $proof && $tensile >= $previousTensile
                && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_bolt_class: {$row['class_name']}";
            $previousTensile = $tensile;
        }
        foreach ($db->query('SELECT * FROM rita_eng_thread_area') as $row) {
            $d = (float)$row['nominal_mm']; $pitch = (float)$row['pitch_mm'];
            $d2 = (float)$row['pitch_dia_mm']; $d3 = (float)$row['minor_dia_mm'];
            $expected = M_PI / 4.0 * (($d2 + $d3) / 2.0) ** 2;
            $ok = preg_match('/^M[0-9]+(?:\.[0-9]+)?x[0-9]+(?:\.[0-9]+)?$/', (string)$row['designation']) === 1
                && $d > 0.0 && $pitch > 0.0 && $d > $d2 && $d2 > $d3 && $d3 > 0.0
                && (float)$row['area_s_mm2'] > 0.0 && abs((float)$row['area_s_mm2'] - $expected) / $expected <= 0.025
                && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_thread_area: {$row['designation']}";
        }
    }
    $flowExists = [];
    foreach ($flowTables as $table) $flowExists[$table] = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$table'")->fetchColumn() === 1;
    if (in_array(true, $flowExists, true)) {
        foreach ($flowTables as $table) if (!$flowExists[$table]) $errors[] = "$table: missing table";
    }
    if (count(array_filter($flowExists)) === count($flowTables)) {
        foreach ($db->query('SELECT * FROM rita_eng_vessel_factor') as $row) {
            $ok = in_array((string)$row['factor_kind'], ['weld_strength', 'corrosion_rate', 'head_coefficient'], true)
                && (float)$row['value'] > 0.0 && $row['unit'] !== '' && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_vessel_factor: {$row['id']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_local_loss') as $row) {
            $ok = (float)$row['zeta'] > 0.0 && (float)$row['diameter_min_mm'] > 0.0
                && (float)$row['diameter_max_mm'] > (float)$row['diameter_min_mm'] && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_local_loss: {$row['id']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_roughness') as $row) {
            $ok = (float)$row['roughness_mm'] > 0.0 && (float)$row['roughness_mm'] < 100.0 && $row['material'] !== '' && $row['standard'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_roughness: {$row['id']}";
        }
        $last = [];
        foreach ($db->query('SELECT * FROM rita_eng_fluid_property ORDER BY fluid, property, temperature_c') as $row) {
            $key = $row['fluid'] . ':' . $row['property'];
            $ok = (float)$row['value'] > 0.0 && $row['unit'] !== '' && $row['standard'] !== '' && $row['source'] !== ''
                && (!isset($last[$key]) || (float)$row['temperature_c'] > $last[$key]);
            if (!$ok) $errors[] = "rita_eng_fluid_property: {$row['id']}";
            $last[$key] = (float)$row['temperature_c'];
        }
    }
    $effectExists = [];
    foreach ($effectTables as $table) $effectExists[$table] = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$table'")->fetchColumn() === 1;
    if (in_array(true, $effectExists, true)) {
        foreach ($effectTables as $table) if (!$effectExists[$table]) $errors[] = "$table: missing table";
    }
    if (count(array_filter($effectExists)) === count($effectTables)) {
        $funcCount = (int)$db->query('SELECT count(*) FROM rita_eng_func')->fetchColumn();
        $effectCount = (int)$db->query('SELECT count(*) FROM rita_eng_effect')->fetchColumn();
        if ($funcCount !== 30 || $effectCount !== 150) $errors[] = "rita_eng_effect: expected 30 functions and 150 effects";
        foreach ($db->query('SELECT * FROM rita_eng_effect') as $row) {
            $ok = $row['func_id'] !== '' && $row['effect_code'] !== '' && $row['law_or_proc'] !== ''
                && $row['carrier_concept'] !== '' && (float)$row['input_min'] >= 0.0
                && (float)$row['input_max'] > (float)$row['input_min'] && (float)$row['output_min'] >= 0.0
                && (float)$row['output_max'] > (float)$row['output_min'] && $row['applicability'] !== ''
                && $row['limits_ru'] !== '' && $row['source'] !== '';
            if (!$ok) $errors[] = "rita_eng_effect: {$row['func_id']}:{$row['n']}";
        }
    }
    $portExists = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$portTable'")->fetchColumn() === 1;
    if ($portExists) {
        $portKinds = ['mech_rot', 'mech_lin', 'mech_mount', 'fluid', 'elec', 'optical'];
        $ports = $db->query("SELECT * FROM $portTable")->fetchAll(PDO::FETCH_ASSOC);
        $concepts = [];
        foreach ($ports as $row) {
            $valid = in_array($row['direction'], ['in', 'out', 'bi', 'mount'], true)
                && in_array($row['port_kind'], $portKinds, true) && $row['concept'] !== ''
                && $row['port_name'] !== '' && $row['interface'] !== '' && $row['params_csv'] !== '' && $row['source'] !== '';
            if (!$valid) $errors[] = "rita_eng_port: {$row['concept']}:{$row['port_name']}";
            $concepts[$row['concept']][$row['direction']] = true;
        }
        if (count($concepts) !== 80 || count($ports) < 240) $errors[] = 'rita_eng_port: expected 80 concepts and at least 240 rows';
        foreach ($concepts as $concept => $directions) {
            foreach (['in', 'out', 'mount'] as $direction) if (!isset($directions[$direction])) $errors[] = "rita_eng_port: $concept missing $direction";
        }
    }
    $dfmExists = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$dfmTable'")->fetchColumn() === 1;
    if ($dfmExists) {
        $processes = ['machining', 'sheet_laser_bend', 'weldment', 'casting', '3d_print', 'dfa'];
        $severities = ['error', 'warning'];
        $rules = $db->query("SELECT * FROM $dfmTable ORDER BY process, feature, metric, id")->fetchAll(PDO::FETCH_ASSOC);
        if (count($rules) < 15) $errors[] = "$dfmTable: too few rules";
        $seen = [];
        foreach ($rules as $row) {
            $key = $row['process'] . ':' . $row['feature'] . ':' . $row['metric'];
            $valid = in_array($row['process'], $processes, true) && !isset($seen[$key])
                && in_array($row['severity'], $severities, true) && (float)$row['min_value'] >= 0.0
                && (float)$row['max_value'] > (float)$row['min_value'] && $row['unit'] !== ''
                && $row['standard'] !== '' && $row['source'] !== '' && (int)$row['verified'] === 1;
            if (!$valid) $errors[] = "$dfmTable: {$row['id']}";
            $seen[$key] = true;
        }
        foreach ($processes as $process) {
            $count = (int)$db->query("SELECT count(*) FROM $dfmTable WHERE process = " . $db->quote($process))->fetchColumn();
            if ($count === 0) $errors[] = "$dfmTable: missing process $process";
        }
    }
    $transmissionExists = [];
    foreach ($transmissionTables as $table) $transmissionExists[$table] = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$table'")->fetchColumn() === 1;
    if (in_array(true, $transmissionExists, true)) {
        foreach ($transmissionTables as $table) if (!$transmissionExists[$table]) $errors[] = "$table: missing table";
    }
    if (count(array_filter($transmissionExists)) === count($transmissionTables)) {
        foreach ($db->query('SELECT * FROM rita_eng_gear_module') as $row) {
            if ((float)$row['module_mm'] <= 0.0 || $row['source'] === '' || (int)$row['verified'] !== 1 || !$hasGost((string)$row['standard'])) $errors[] = "rita_eng_gear_module: {$row['id']}";
        }
        $lastRatio = 0.0;
        foreach ($db->query('SELECT * FROM rita_eng_ratio_series ORDER BY u') as $row) {
            $ok = (float)$row['u'] >= 1.0 && (float)$row['u'] > $lastRatio && $row['source'] !== '' && (int)$row['verified'] === 1;
            if (!$ok) $errors[] = "rita_eng_ratio_series: {$row['id']}";
            $lastRatio = (float)$row['u'];
        }
        foreach ($db->query('SELECT * FROM rita_eng_belt_section') as $row) {
            $ok = (float)$row['rated_power_kw'] > 0.0 && (float)$row['max_speed_m_s'] > 0.0 && (float)$row['mass_kg_m'] > 0.0 && $row['section'] !== '' && $row['source'] !== '' && (int)$row['verified'] === 1;
            if (!$ok) $errors[] = "rita_eng_belt_section: {$row['id']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_chain') as $row) {
            $ok = (float)$row['pitch_mm'] > 0.0 && (float)$row['breaking_load_kn'] > 0.0 && (float)$row['mass_kg_m'] > 0.0 && (float)$row['rated_power_kw'] > 0.0 && (float)$row['max_speed_m_s'] > 0.0 && $row['designation'] !== '' && $row['source'] !== '' && (int)$row['verified'] === 1;
            if (!$ok) $errors[] = "rita_eng_chain: {$row['id']}";
        }
    }
    $pneumoHydraulicExists = [];
    foreach ($pneumoHydraulicTables as $table) $pneumoHydraulicExists[$table] = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$table'")->fetchColumn() === 1;
    if (in_array(true, $pneumoHydraulicExists, true)) {
        foreach ($pneumoHydraulicTables as $table) if (!$pneumoHydraulicExists[$table]) $errors[] = "$table: missing table";
    }
    if (count(array_filter($pneumoHydraulicExists)) === count($pneumoHydraulicTables)) {
        foreach ($db->query('SELECT * FROM rita_eng_cylinder') as $row) {
            $bore = (float)$row['bore_mm']; $rod = (float)$row['rod_mm']; $pressure = (float)$row['pressure_bar'] * 100000.0;
            $extend = $pressure * M_PI * $bore ** 2 / 4.0e6;
            $retract = $pressure * M_PI * ($bore ** 2 - $rod ** 2) / 4.0e6;
            $ok = $bore > $rod && in_array($row['standard'], ['ISO 15552', 'ГОСТ 15608-81'], true) && $row['source'] !== '' && (int)$row['verified'] === 1
                && abs((float)$row['force_extend_n'] - $extend) / $extend <= 0.01
                && abs((float)$row['force_retract_n'] - $retract) / $retract <= 0.01;
            if (!$ok) $errors[] = "rita_eng_cylinder: {$row['id']}";
        }
        $lastStroke = 0.0;
        foreach ($db->query('SELECT * FROM rita_eng_cylinder_stroke ORDER BY stroke_mm') as $row) {
            $ok = (float)$row['stroke_mm'] > $lastStroke && (float)$row['stroke_mm'] <= 2000.0
                && $row['standard'] === 'ISO 15552' && $row['series'] !== '' && $row['source'] !== '' && (int)$row['verified'] === 1;
            if (!$ok) $errors[] = "rita_eng_cylinder_stroke: {$row['id']}";
            $lastStroke = (float)$row['stroke_mm'];
        }
        foreach ($db->query('SELECT * FROM rita_eng_gear_pump') as $row) {
            $flow = (float)$row['displacement_cm3_rev'] * (float)$row['speed_rpm'] * (float)$row['volumetric_efficiency'] / 1000.0;
            $ok = (float)$row['pressure_mpa'] === 16.0 && (float)$row['volumetric_efficiency'] > 0.0 && (float)$row['volumetric_efficiency'] <= 1.0
                && abs((float)$row['flow_l_min'] - $flow) / $flow <= 0.01 && $row['source'] !== '' && (int)$row['verified'] === 1;
            if (!$ok) $errors[] = "rita_eng_gear_pump: {$row['id']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_hydraulic_pipe') as $row) {
            $d = (float)$row['outer_diameter_mm']; $wall = (float)$row['wall_mm'];
            $pressure = 2.0 * (float)$row['allowable_stress_mpa'] * $wall / ((float)$row['safety_factor'] * ($d - 2.0 * $wall));
            $ok = $d > 2.0 * $wall && (float)$row['allowable_stress_mpa'] > 0.0 && (float)$row['safety_factor'] > 1.0
                && abs((float)$row['working_pressure_mpa'] - $pressure) / $pressure <= 0.01
                && $row['standard'] === 'ГОСТ 8734-75' && $row['source'] !== '' && (int)$row['verified'] === 1;
            if (!$ok) $errors[] = "rita_eng_hydraulic_pipe: {$row['id']}";
        }
        foreach ($db->query('SELECT * FROM rita_eng_flow_rule') as $row) {
            if ($row['formula_code'] === '' || $row['input_unit'] === '' || $row['output_unit'] === '' || $row['source'] === '' || (int)$row['verified'] !== 1) {
                $errors[] = "rita_eng_flow_rule: {$row['id']}";
            }
        }
    }
    $drawExists = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = '$drawTable'")->fetchColumn() === 1;
    if (!$drawExists) {
        $errors[] = "$drawTable: missing table";
    } else {
        $requiredDrawCodes = [
            'format.sheet_size', 'scale.allowed', 'line.thickness', 'font.height',
            'surface.roughness_ra', 'weld.symbol.arrow', 'thread.designation',
            'position.unique', 'bom.sections', 'title_block.form',
        ];
        $stmt = $db->prepare("SELECT count(*) FROM $drawTable WHERE code = ? AND system IN ('ESKD', 'BOTH') AND verified = 1");
        foreach ($requiredDrawCodes as $code) {
            $stmt->execute([$code]);
            if ((int)$stmt->fetchColumn() === 0) $errors[] = "$drawTable: missing verified code $code";
        }
    }
}
if ($errors && $report === '') {
    fwrite(STDERR, implode("\n", $errors) . "\n");
    exit(1);
}
$auditColumns = static function (PDO $db, string $table): array {
    $columns = [];
    foreach ($db->query("PRAGMA table_info('$table')") as $column) $columns[] = (string)$column['name'];
    return $columns;
};
$auditTable = static function (PDO $db, string $table) use (&$auditErrors, &$auditRows, $auditColumns): void {
    $exists = (int)$db->query("SELECT count(*) FROM sqlite_master WHERE type = 'table' AND name = " . $db->quote($table))->fetchColumn() === 1;
    if (!$exists) {
        $auditErrors[] = "$table: missing table";
        $auditRows[$table] = ['rows' => 0, 'verified' => null, 'duplicates' => 0, 'errors' => ['missing table']];
        return;
    }
    $columns = $auditColumns($db, $table);
    $rows = $db->query("SELECT * FROM '$table'")->fetchAll(PDO::FETCH_ASSOC);
    $hasSource = in_array('source', $columns, true);
    $hasVerified = in_array('verified', $columns, true);
    $unitColumns = array_values(array_filter(['unit', 'input_unit', 'output_unit'], static fn (string $column): bool => in_array($column, $columns, true)));
    $verified = 0; $duplicates = 0; $seen = []; $localErrors = [];
    foreach ($rows as $row) {
        if ($hasVerified) {
            $value = (int)$row['verified'];
            if (!in_array($value, [0, 1], true)) $localErrors[] = (string)($row['id'] ?? 'row') . ': verified';
            if ($value === 1) $verified++;
        }
        if ($hasSource && trim((string)$row['source']) === '') $localErrors[] = (string)($row['id'] ?? 'row') . ': source';
        foreach ($unitColumns as $column) if (trim((string)$row[$column]) === '') $localErrors[] = (string)($row['id'] ?? 'row') . ": $column";
        $identity = $row;
        unset($identity['id'], $identity['source'], $identity['verified']);
        $key = json_encode($identity, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($key !== false && isset($seen[$key])) $duplicates++;
        if ($key !== false) $seen[$key] = true;
    }
    if ($duplicates > 0) $localErrors[] = "duplicate rows: $duplicates";
    foreach ($localErrors as $error) $auditErrors[] = "$table: $error";
    $auditRows[$table] = ['rows' => count($rows), 'verified' => $hasVerified ? $verified : null, 'duplicates' => $duplicates, 'errors' => $localErrors];
};
foreach ($engineeringTables as $table) $auditTable($db, $table);
$allErrors = array_values(array_unique(array_merge($errors, $auditErrors)));
if ($report !== '') {
    $lines = ['# Engineering Knowledge Status', '', '| Table | Rows | Verified | Duplicates | Result |', '| --- | ---: | ---: | ---: | --- |'];
    foreach ($auditRows as $table => $summary) {
        $verified = $summary['verified'] === null ? '-' : (string)$summary['verified'];
        $result = $summary['errors'] === [] ? 'ok' : 'not converged';
        $lines[] = "| `$table` | {$summary['rows']} | $verified | {$summary['duplicates']} | $result |";
    }
    $lines[] = '';
    $lines[] = '## Mismatches';
    if ($allErrors === []) $lines[] = '- none';
    else foreach ($allErrors as $error) $lines[] = '- ' . $error;
    $lines[] = '';
    $lines[] = '## Totals';
    $lines[] = '- Tables: ' . count($auditRows);
    $lines[] = '- Rows: ' . array_sum(array_column($auditRows, 'rows'));
    $lines[] = '- Verified rows: ' . array_sum(array_map(static fn (array $row): int => (int)($row['verified'] ?? 0), $auditRows));
    $lines[] = '- Mismatches: ' . count($allErrors);
    $directory = dirname($report);
    if ($directory !== '' && $directory !== '.') @mkdir($directory, 0777, true);
    file_put_contents($report, implode("\n", $lines) . "\n");
}
if ($report !== '' && $allErrors !== []) {
    fwrite(STDERR, implode("\n", $allErrors) . "\n");
    exit(1);
}
echo 'engineering standards: ok' . ($apply ? ' (verified rows updated)' : '') . "\n";
