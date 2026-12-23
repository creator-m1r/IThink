<?php
declare(strict_types=1);

require __DIR__ . '/../../server/database/migrations.php';

function check(bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
}

function duplicate(PDO $db, string $sql): void {
    try { $db->exec($sql); } catch (PDOException $e) {
        check(str_starts_with((string)$e->getCode(), '23'), 'Ожидалось нарушение уникальности: ' . $e->getMessage());
        return;
    }
    throw new RuntimeException('Повтор ключа был принят');
}

foreach ([false, true] as $existing) {
    $db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec('PRAGMA foreign_keys=ON');
    if ($existing) {
        $db->exec('CREATE TABLE rita_weight_learn (feature VARCHAR(80) NOT NULL, target VARCHAR(40) NOT NULL, scope VARCHAR(10) NOT NULL, delta REAL NOT NULL, n INTEGER NOT NULL, at VARCHAR(40), PRIMARY KEY (feature, target, scope))');
        $db->exec("INSERT INTO rita_weight_learn VALUES ('shape','cmd:box','global',0.75,3,'2026-01-01')");
        $db->exec('CREATE TABLE rita_lexeme_learn (form VARCHAR(60) NOT NULL, concept VARCHAR(40) NOT NULL, w REAL NOT NULL, mode VARCHAR(8) NOT NULL, lang VARCHAR(4) NOT NULL, scope VARCHAR(10) NOT NULL, at VARCHAR(40), PRIMARY KEY (form, concept, scope))');
        $db->exec("INSERT INTO rita_lexeme_learn VALUES ('плита','cmd:box',1.5,'exact','ru','global','2026-01-01')");
    }
    $first = mir_migrate($db);
    check($first['rita'] === 'applied', 'Схема Риты не применена');
    $db->exec("INSERT INTO rita_algorithm VALUES ('beam','calculation','Балка','Расчёт балки')");
    $db->exec("INSERT INTO rita_algorithm VALUES ('material','calculation','Материал','Свойства материала')");
    $db->exec("INSERT INTO rita_algorithm_version VALUES ('beam','1', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa','ручной источник','admin','2026-01-01','published','{}','{}')");
    $db->exec("INSERT INTO rita_algorithm_version VALUES ('beam','2', 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb','второй источник','admin','2026-01-02','published','{}','{}')");
    $db->exec("INSERT INTO rita_algorithm_version VALUES ('material','1', 'cccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccc','источник','admin','2026-01-01','published','{}','{}')");
    $db->exec("INSERT INTO rita_algorithm_dependency VALUES ('beam','1','material','1')");
    $db->exec("INSERT INTO rita_algorithm_audit VALUES ('event1','beam','1','publish','admin','2026-01-01','{}')");
    $db->exec("INSERT INTO rita_algorithm_audit VALUES ('event2','beam','2','publish','admin','2026-01-02','{}')");
    $db->exec("INSERT INTO rita_algorithm_active VALUES ('beam','1','aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa','1','dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd',1,NULL,'admin','2026-01-03')");
    duplicate($db, "INSERT INTO rita_algorithm VALUES ('beam','calculation','Повтор','Повтор')");
    duplicate($db, "INSERT INTO rita_algorithm_version SELECT * FROM rita_algorithm_version WHERE algorithm_id='beam' AND version='1'");
    duplicate($db, "INSERT INTO rita_algorithm_dependency VALUES ('beam','1','material','1')");
    duplicate($db, "INSERT INTO rita_algorithm_audit VALUES ('event1','beam','1','publish','admin','2026-01-01','{}')");
    duplicate($db, "INSERT INTO rita_algorithm_dependency VALUES ('beam','1','material','missing')");
    duplicate($db, "INSERT INTO rita_algorithm_active VALUES ('beam','2','bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb','1','dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd',2,'1','admin','2026-01-04')");
    duplicate($db, "INSERT INTO rita_algorithm_active VALUES ('material','missing','cccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccc','1','dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd',1,NULL,'admin','2026-01-05')");
    check(mir_migrate($db)['rita'] === 'up-to-date', 'Повтор без изменений');
    check(mir_migrate($db, true)['rita'] === 'applied', 'Принудительный повтор');
    check((int)$db->query('SELECT COUNT(*) FROM rita_algorithm_version')->fetchColumn() === 3, 'История версий потеряна');
    check((int)$db->query('SELECT COUNT(*) FROM rita_algorithm_dependency')->fetchColumn() === 1, 'Зависимость потеряна');
    check((int)$db->query('SELECT COUNT(*) FROM rita_algorithm_audit')->fetchColumn() === 2, 'История аудита потеряна');
    check((int)$db->query('SELECT generation FROM rita_algorithm_active WHERE algorithm_id = \'beam\'')->fetchColumn() === 1, 'Активный указатель потерян');
    if ($existing) {
        $weight = $db->query('SELECT delta, n FROM rita_weight_learn')->fetch(PDO::FETCH_ASSOC);
        $lexeme = $db->query('SELECT form, w FROM rita_lexeme_learn')->fetch(PDO::FETCH_ASSOC);
        check((float)$weight['delta'] === 0.75 && (int)$weight['n'] === 3, 'Выученный вес изменился');
        check($lexeme['form'] === 'плита' && (float)$lexeme['w'] === 1.5, 'Выученное слово изменилось');
    }
}
fwrite(STDOUT, "OK\n");
