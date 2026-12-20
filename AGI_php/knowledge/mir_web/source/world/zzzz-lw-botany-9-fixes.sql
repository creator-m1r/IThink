-- Финальные исправления задачи lw-botany-9 после загрузки cross-link-файлов.
-- Метка строк — source = 'world:botany/450-fixes'.

DELETE FROM rita_relation WHERE subj = 'obj:plant' AND rel = 'has_part' AND obj = 'obj:genome';
DELETE FROM rita_relation WHERE subj = 'obj:seed' AND rel = 'has_part' AND obj = 'obj:genome';
DELETE FROM rita_relation WHERE subj = 'obj:genome' AND rel = 'part_of' AND obj IN ('obj:plant', 'obj:seed');
DELETE FROM rita_relation WHERE subj = 'obj:plant_organ' AND rel = 'has_part' AND obj IN ('obj:cell', 'obj:tissue');
DELETE FROM rita_relation WHERE subj IN ('obj:cell', 'obj:tissue') AND rel = 'part_of' AND obj = 'obj:plant_organ';
