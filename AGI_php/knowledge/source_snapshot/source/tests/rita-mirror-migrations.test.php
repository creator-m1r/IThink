<?php
declare(strict_types=1);
require_once __DIR__ . '/../../server/database/connection.php';

function check(bool $value, string $message): void {
    if (!$value) throw new RuntimeException($message);
}
function duplicate(PDO $db, string $sql): void {
    try { $db->exec($sql); } catch (PDOException $e) { return; }
    throw new RuntimeException('Дублирование не отклонено');
}

$db = mir_db_open_sqlite(':memory:');
$first = mir_migrate($db);
check($first['rita-mirror'] === 'applied', 'Миграция не подключена');
check(mir_migration_status($db)['rita-mirror'] === 'up-to-date', 'Нет отметки миграции');
$db->exec("INSERT INTO rita_weight_learn (feature,target,scope,delta,n) VALUES ('f','t','global',0.75,3)");
$db->exec("INSERT INTO rita_lexeme_learn (form,concept,w,mode,lang,scope) VALUES ('пример','cmd:x',0.5,'exact','ru','device')");
$db->exec("INSERT INTO rita_mirror_replica VALUES ('r','s','knowledge','replica','unknown',NULL,NULL)");
$db->exec("INSERT INTO rita_mirror_revision VALUES ('v','s','knowledge','e','42','v1','sha256:abc','{}','2026-10-28')");
$db->exec("INSERT INTO rita_mirror_apply_log VALUES ('r','v','2026-10-28')");
$db->exec("INSERT INTO rita_mirror_check VALUES ('c','r','v','2026-10-28','pass')");
$db->exec("INSERT INTO rita_mirror_restore_event VALUES ('x','r','v','2026-10-28','approve','u','pending')");
duplicate($db, "INSERT INTO rita_mirror_revision VALUES ('v2','s','knowledge','e','42','v1','sha256:abc','{}','2026-10-28')");
duplicate($db, "INSERT INTO rita_mirror_apply_log VALUES ('r','v','2026-10-28')");
$db->beginTransaction();
$db->exec("INSERT INTO rita_mirror_revision VALUES ('rollback','s','knowledge','e','43','v1','sha256:abc','{}','2026-10-28')");
$db->exec("INSERT INTO rita_mirror_apply_log VALUES ('r','rollback','2026-10-28')");
$db->rollBack();
check((int)$db->query("SELECT COUNT(*) FROM rita_mirror_revision WHERE id='rollback'")->fetchColumn() === 0, 'Ревизия не откачена');
check((int)$db->query("SELECT COUNT(*) FROM rita_mirror_apply_log WHERE revision_id='rollback'")->fetchColumn() === 0, 'Журнал не откачен');
check(mir_migrate($db)['rita-mirror'] === 'up-to-date', 'Повтор не пропущен');
check(mir_migrate($db, true)['rita-mirror'] === 'applied', 'Принудительный повтор не выполнен');
check((float)$db->query("SELECT delta FROM rita_weight_learn WHERE feature='f'")->fetchColumn() === 0.75, 'Потерян вес');
check((float)$db->query("SELECT w FROM rita_lexeme_learn WHERE form='пример'")->fetchColumn() === 0.5, 'Потеряно слово');
foreach (['replica', 'revision', 'apply_log', 'check', 'restore_event'] as $table) {
    check((int)$db->query("SELECT COUNT(*) FROM rita_mirror_$table")->fetchColumn() === 1, "Потеряны данные $table");
}
echo "Миграции зеркала SQLite: pass\n";
