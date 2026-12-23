## f4-3-1 — 2026-11-14

Сделано: добавлен `FaceBVH` поверх `AABBTree` для B-Rep-граней. Индекс строится по `meshFace` или готовым записям, поддерживает пересечения боксов, ближайшее и все лучевые попадания, фильтр, ограничения дальности и явную/ленивую перестройку после перемещения. Узкая фаза `cad-clash-clearance.mjs` использует BVH тела для отбора пар граней вместо полного перебора.

Файлы: `src/brep/spatial/face-bvh.js`, `assets/js/cad/assembly/cad-clash-clearance.mjs`, `tests/face-bvh.test.mjs`.

Проверка: `node --test tests/face-bvh.test.mjs` — 3/3; `node --test tests/cad-spatial-audit.test.mjs` — 19/19.

Ограничение: перестройка модели по `revision` или `_geometryVersion`; после перемещения без обновления этих маркеров нужно вызвать `update(model)` явно.

## f4-3-3 — 2026-11-14

Сделано: добавлен `cad-disassembly-access.mjs`. `buildDisassemblyGraph` строит направленный граф блокировок по заметаемым габаритам и при наличии face-записей уточняет кандидатов через `FaceBVH`; `buildToolCylinder` и `checkToolAccess` читают размеры цилиндра из строк SQL-каталога и проверяют проход ключа до стенок. Единый `auditDisassemblyAccess` принимает как операции CAD, так и нормализованные тела.

Файлы: `assets/js/cad/assembly/cad-disassembly-access.mjs`, `Rita/kb/99-disassembly.sql`, `tests/cad-disassembly-access.test.mjs`.

Проверка: `node --test tests/cad-disassembly-access.test.mjs tests/face-bvh.test.mjs tests/cad-spatial-audit.test.mjs` — 27/27; `php Rita/tools/kb.php deploy /tmp/rita-disassembly.sqlite` — OK; `git diff --check` — OK.

Ограничение: интеграция в производные snapshot KB и desktop-копию выполняется интегратором; отдельная проверка цилиндра требует передать строки `rita_disassembly_tool` через `standardParts`.
