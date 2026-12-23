// Проверка размерностей (RitaDims, П-36, D-355r): сумма разного, результат не той размерности, корень и степень, число —
// перевод масштаба, скрытая постоянная g по данным dim.const. Запуск: node --test Rita/tests/rita-dims.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

test('размерности: сходится, не сходится, скрытая постоянная', { skip: !hasPhp && 'нет php' }, () => {
  const php = `
    require 'Rita/brain/knowledge/rules/RitaDims.php';
    $u = [['key_name' => 'Н', 'dir' => 'M1 L1 T-2'], ['key_name' => 'м/с', 'dir' => 'L1 T-1'], ['key_name' => 'Вт', 'dir' => 'M1 L2 T-3'],
          ['key_name' => 'кг/с', 'dir' => 'M1 T-1'], ['key_name' => 'м', 'dir' => 'L1'], ['key_name' => 'мм', 'dir' => 'L1'], ['key_name' => 'с', 'dir' => 'T1']];
    $d = RitaDims::fromRows($u, [['key_name' => '9.81', 'dir' => 'L1 T-2']]);
    $o = [];
    $o[] = $d->check('F*v/1000', ['F' => 'Н', 'v' => 'м/с'], 'Вт')['status'];
    $o[] = $d->check('F/v', ['F' => 'Н', 'v' => 'м/с'], 'Вт')['status'];
    $o[] = $d->check('L+t', ['L' => 'м', 't' => 'с'], 'м')['status'];
    $o[] = $d->check('sqrt(L*L)+100', ['L' => 'мм'], 'м')['status'];
    $o[] = $d->check('0.3', [], 'м/с')['status'];
    $o[] = $d->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Вт')['status'];
    $d->consts = true;
    $o[] = $d->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Вт')['status'];
    $o[] = $d->check('q*9.81*h', ['q' => 'кг/с', 'h' => 'м'], 'Н')['status'];
    echo json_encode($o);`;
  const o = JSON.parse(execFileSync('php', ['-r', php], { encoding: 'utf8' }));
  assert.deepEqual(o, ['ok', 'mismatch', 'inner', 'ok', 'ok', 'mismatch', 'ok', 'mismatch']);
});
