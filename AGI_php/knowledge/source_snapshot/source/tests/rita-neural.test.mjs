// Нейросетевой слой — советчик (Rita/brain/neural, D-297r; спецификация — Rita/docs/61-HANDOFF-D295.md, раздел 8):
// выключен по умолчанию; гипотезы со статусом hypothesis проверяет ядро по назначению; журнал-кэш даёт тот же ответ без
// повторного вызова поставщика; доверие считается; в таблицы знаний слой не пишет.
// Запуск: node --test Rita/tests/rita-neural.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync, writeFileSync, readFileSync, existsSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('нейросетевой слой: советчик под проверкой ядра', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-neural-'));
  try {
    mkdirSync(path.join(dir, 'memory'));
    // Поставщик испытания (внутри процесса, вместо модели): считает вызовы и предлагает исправления опечатки —
    // верное, далёкое и несловарное; роль — допустимую и выдуманную.
    const calls = path.join(dir, 'calls.txt');
    const php = `
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
      $word = new RitaWord($m); $world = new RitaWorld($m, new RitaTrace());
      $fake = new class($argv[3]) implements RitaNeuralSource {
        public function __construct(private string $calls) {}
        public function id(): string { return 'test'; }
        public function version(): string { return '1'; }
        public function propose(string $p, array $r, int $ms): array {
          file_put_contents($this->calls, 'x', FILE_APPEND);
          return $p === 'typo' ? [['value' => 'кошка', 'confidence' => 0.9], ['value' => 'ракета', 'confidence' => 0.6], ['value' => 'кошькаа', 'confidence' => 0.4]]
            : ($p === 'role' ? [['value' => $r['want'], 'confidence' => 0.8], ['value' => 'nonsense_role', 'confidence' => 0.7]] : []);
        }
      };
      $know = fn() => (int)$m->value('SELECT COUNT(*) FROM rita_concept') . '/' . (int)$m->value('SELECT COUNT(*) FROM rita_relation') . '/' . (int)$m->value('SELECT COUNT(*) FROM rita_essence');
      $before = $know();
      putenv('RITA_NEURAL'); $off = (new RitaNeural($m, $word, $world, [$fake]))->ask('typo', ['word' => 'кошька']);
      putenv('RITA_NEURAL=on');
      $n = new RitaNeural($m, $word, $world, [$fake]);
      $typo = $n->ask('typo', ['word' => 'кошька']);
      $again = $n->ask('typo', ['word' => 'кошька']);
      $cr = $m->row('SELECT prep, gram, role FROM rita_case_role ORDER BY prep, gram LIMIT 1');
      $role = $n->ask('role', ['prep' => $cr['prep'], 'gram' => $cr['gram'], 'want' => $cr['role']]);
      // Память кодов: реплика, понятая раньше, подсказывает намерение похожей.
      $ic = new RitaIntentCode($m, $world, $word);
      $code = $ic->encode('перескажи книгу', ['ref:title']);
      $intent = $ic->match('gist', $code)[0]['intent'] ?? null;
      $m->exec("REPLACE INTO rita_intent_log (id, domain, code, seen, intent, score, second, at) VALUES ('t1', 'gist', ?, 3, ?, 2, '', 'now')", [json_encode($code, JSON_UNESCAPED_UNICODE), (string)$intent]);
      $mem = (new RitaNeural($m, $word, $world))->ask('intent', ['domain' => 'gist', 'code' => $code]);
      $trust = $m->rows('SELECT source, purpose, proposed, accepted, rejected FROM rita_neural_trust ORDER BY source, purpose');
      echo json_encode(['off' => $off, 'typo' => $typo, 'again' => $again, 'role' => $role, 'intent' => $intent, 'mem' => $mem, 'trust' => $trust,
        'before' => $before, 'after' => $know(), 'calls' => (int)$m->value('SELECT COUNT(*) FROM rita_neural_call')], JSON_UNESCAPED_UNICODE);`;
    const o = JSON.parse(execFileSync('php', ['-r', php, path.join(dir, 'brain.sqlite'), path.join(dir, 'memory'), calls],
      { encoding: 'utf8', maxBuffer: 1 << 26, env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_NEURAL: '' } }));

    assert.deepEqual(o.off.hypotheses, [], 'по умолчанию слой выключен: пустой ответ, ядро как без него');
    assert.equal(o.typo.status, 'hypothesis', 'статус слоя — только гипотеза');
    const byValue = Object.fromEntries(o.typo.hypotheses.map((h) => [h.value, h]));
    assert.equal(byValue['кошка'].ok, true, 'словарное слово рядом — принято');
    assert.equal(byValue['ракета'].ok, false, `далёкое слово отвергнуто: ${byValue['ракета'].why}`);
    assert.equal(byValue['кошькаа'].ok, false, 'несловарное слово отвергнуто');
    assert.equal(o.typo.hypotheses[0].value, 'кошка', 'проверенная ядром гипотеза — первой');
    assert.match(o.typo.hypotheses[0].source, /^test@/);
    assert.equal(o.again.cached, true, 'тот же запрос — из журнала-кэша');
    assert.deepEqual(o.again.hypotheses, o.typo.hypotheses, 'повторяемость: тот же ответ');
    assert.equal(readFileSync(path.join(dir, 'calls.txt'), 'utf8').length, 2, 'поставщик вызван дважды: опечатка и роль, повтор — из кэша');
    const roleOk = o.role.hypotheses.find((h) => h.value !== 'nonsense_role');
    assert.equal(roleOk.ok, true, 'роль, которую допускают предлог и падеж, принята');
    assert.equal(o.role.hypotheses.find((h) => h.value === 'nonsense_role').ok, false, 'выдуманная роль отвергнута');
    assert.ok(o.intent, 'каркас пересказа подходит к коду «перескажи книгу»');
    assert.equal(o.mem.hypotheses[0]?.value, o.intent, 'память кодов подсказала намерение похожей реплики');
    assert.equal(o.mem.hypotheses[0].ok, true, 'и ядро его подтвердило');
    const t = Object.fromEntries(o.trust.map((r) => [`${r.source}/${r.purpose}`, r]));
    assert.deepEqual([t['test/typo'].proposed, t['test/typo'].accepted, t['test/typo'].rejected], [3, 1, 2], 'доверие: три предложения, одно принято (повтор из кэша не считается)');
    assert.equal(o.after, o.before, 'в таблицы знаний слой не пишет');
    assert.ok(o.calls >= 3, 'каждый вызов поставщика — в журнале');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('нейросетевой слой: по умолчанию выключен — ответ Риты как без слоя', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const ask = (neural) => {
    const dir = mkdtempSync(path.join(tmpdir(), 'rita-neural-off-'));
    try {
      return execFileSync('php', ['Rita/tools/rita-chat.php', '--db=' + path.join(dir, 'b.sqlite'), 'Сколько ножек у стола?'],
        { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_NEURAL: neural, RITA_MEMORY_DIR: path.join(dir, 'm') } }).trim().split('\n').pop();
    } finally { rmSync(dir, { recursive: true, force: true }); }
  };
  assert.equal(ask(''), ask('off'), 'без выключателя слой молчит');
});
