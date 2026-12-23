<?php
declare(strict_types=1);

/**
 * Проверка утверждений для внешних источников гипотез (Rita/docs/73-MATH-FORMAL.md): одна строка JSON на входе — одна на выходе.
 * Вход: утверждение RitaConjecture. Выход: verdict (proved | refuted | open), method, counter, steps. Базы не трогает.
 *   php Rita/tools/conjecture.php < claims.jsonl
 */
require_once __DIR__ . '/../brain/competences/math/formal/RitaConjecture.php';

$c = new RitaConjecture();
while (($l = fgets(STDIN)) !== false) {
    $q = json_decode(trim($l), true);
    if (!is_array($q)) { echo json_encode(['verdict' => 'open', 'method' => 'unparsed', 'steps' => [], 'counter' => null]), "\n"; continue; }
    echo json_encode($c->check($q), JSON_UNESCAPED_UNICODE), "\n";
}
