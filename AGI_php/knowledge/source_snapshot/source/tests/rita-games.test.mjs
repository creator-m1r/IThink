// Самообучение пробами и ошибками (Rita/docs/47-GAMES.md, D-266t, D-241l): одна методика без правок строит алгоритм в
// разных средах — теннис, посадка, поиск, уклонение, балансир, регулятор, они же вслепую (величины и действия под
// случайными именами), правила шахматных ходов. Мера растёт от эпохи к эпохе, все правила выведены Ритой, руками — ни
// одного. Модель действий, прогнозы, курс на лучший алгоритм — отдельными проверками.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { existsSync, mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const bench = (...args) => JSON.parse(execFileSync('php', ['Rita/tools/games.php', 'bench', ...args], { encoding: 'utf8', maxBuffer: 1 << 24, timeout: 1200000 }));

for (const [env, blind] of [['tennis', null], ['tennis', 5], ['lander', null], ['lander', 3], ['seek', null], ['seek', 4], ['dodge', null]]) {
  test(`${env}${blind ? ' вслепую' : ''}: алгоритм из блоков, мера растёт, руками — ноль`, () => {
    const r = bench(`--env=${env}`, '--epochs=10', ...(blind ? [`--blind=${blind}`] : []));
    const first = r.rates[0], best = Math.max(...r.rates.slice(-3));
    assert.equal(r.hand, 0, 'правил, заданных руками, нет');
    assert.ok(r.self >= 1, `Рита вывела правила сама: ${r.algorithm}`);
    assert.ok(best >= 0.85, `мера в конце ${r.rates.join(' ')}`);
    assert.ok(best >= first + 0.2 || first >= 0.9, `мера растёт: ${r.rates.join(' ')}`);
    if (blind) assert.match(r.algorithm, /в\d+/, 'вслепую Рита видит только «в1», «д2» — слова ей не подсказывают');
  });
}

test('шахматы: правила ходов по ответам судьи Sjeng', { skip: !existsSync('/System/Applications/Chess.app/Contents/Resources/sjeng.ChessEngine') && 'нет приложения Chess' }, () => {
  const r = bench('--env=chess', '--epochs=2', '--quick');
  assert.equal(r.hand, 0);
  assert.ok(r.self >= 2, r.algorithm);
  assert.ok(r.rates.at(-1) >= 0.7, `угадано ${r.rates.join(' ')}`);
});

test('балансир: прогноз «наклон + вращение» — без успехов в начале, по длине попытки; мера растёт', () => {
  const r = bench('--env=balance', '--epochs=2');
  assert.equal(r.hand, 0);
  assert.ok(Math.max(...r.rates) >= 0.6, `мера ${r.rates.join(' ')}`);
  assert.match(r.algorithm, /наклон→\d+/, 'правило на прогнозе наклона');
});

test('регулятор: правило на прогнозе температуры к цели; мера растёт от исходной', () => {
  const r = bench('--env=thermo', '--epochs=6');
  assert.equal(r.hand, 0);
  assert.ok(Math.max(...r.rates) >= 0.2, `мера ${r.rates.join(' ')} (наугад — около 10 %)`);
  assert.match(r.algorithm, /цель .* температура→\d+|температура→\d+ .* цель/, r.algorithm);
});

const php = (code) => execFileSync('php', ['-r', `require 'Rita/brain/learning/RitaAlgoLearn.php'; foreach (glob('Rita/brain/competences/games/Rita{Tennis,Lander,Worlds}.php', GLOB_BRACE) as $f) require_once $f; ${code}`], { encoding: 'utf8', timeout: 600000 });

test('свои руки и думать наперёд: модель действий и найденные скорости изменения', () => {
  const r = JSON.parse(php(`$t = new RitaAlgoLearn(new RitaTennis()); $b = new RitaAlgoLearn(new RitaBalance());
    echo json_encode(['tennis' => $t->effectsText(), 'rates' => $b->blocks->rates], JSON_UNESCAPED_UNICODE);`));
  assert.match(r.tennis, /«влево» уменьшает платформа\.x/);
  assert.match(r.tennis, /«вправо» увеличивает платформа\.x/);
  assert.ok(r.rates.some(([a, b]) => a === 'наклон' && b === 'вращение'), 'вращение — скорость изменения наклона: ' + JSON.stringify(r.rates));
});

test('курс на лучшее: лучший алгоритм запоминается, окно стартует с лучшего', () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-games-'));
  try {
    const r = JSON.parse(php(`$m = RitaMemory::open('${path.join(dir, 'b.sqlite')}'); RitaAlgoLearn::ensure($m);
      $L = new RitaAlgoLearn(new RitaTennis(), $m); $rates = []; for ($i = 0; $i < 2; $i++) $rates[] = $L->epoch()['rate'];
      $best = $m->pdo->query("SELECT rate, rules FROM rita_algo_best WHERE env = 'tennis'")->fetch();
      // Последняя мера хуже лучшей — новый ученик (окно после перезапуска) начинает с лучшего алгоритма.
      $m->pdo->exec("UPDATE rita_algo_epoch SET rate = 0 WHERE env = 'tennis'");
      $m->pdo->exec("UPDATE rita_algo_rule SET status = 'retired' WHERE env = 'tennis'");
      $L2 = new RitaAlgoLearn(new RitaTennis(), $m);
      echo json_encode(['rates' => $rates, 'best' => (float)$best['rate'], 'n' => count(json_decode($best['rules'], true)), 'restored' => count($L2->rules)]);`));
    assert.equal(r.best, Math.max(...r.rates), 'лучшая мера запомнена');
    assert.ok(r.n >= 1, 'с правилами');
    assert.equal(r.restored, r.n, 'старт с лучшего алгоритма');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
