// Общая память машин через GitHub (Rita/memory/README.md): две машины — два клона одного удалённого репозитория.
// Альфа выучила и опубликовала — бета после git pull знает; бета выучила своё — её папка не повторяет знание альфы;
// разговоры в репозиторий не уходят; разные правки одной ячейки на двух машинах останавливают публикацию.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { copyFileSync, existsSync, mkdirSync, mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('выученное разных машин: публикация, получение, без дублей и разговоров, расхождение правок', { timeout: 600000 }, () => {
  const tmp = mkdtempSync(path.join(tmpdir(), 'rita-share-'));
  const gitEnv = { GIT_AUTHOR_NAME: 'Rita test', GIT_AUTHOR_EMAIL: 'rita@test', GIT_COMMITTER_NAME: 'Rita test', GIT_COMMITTER_EMAIL: 'rita@test' };
  const git = (cwd, ...args) => {
    const r = spawnSync('git', args, { cwd, encoding: 'utf8', env: { ...process.env, ...gitEnv } });
    assert.equal(r.status, 0, `git ${args.join(' ')}: ${r.stderr}`);
    return r.stdout;
  };
  try {
    // Удалённый репозиторий и первый коммит с правилами папки памяти.
    const remote = path.join(tmp, 'remote.git');
    git(tmp, 'init', '--bare', '-b', 'main', remote);
    const a = path.join(tmp, 'a');
    git(tmp, 'clone', remote, a);
    mkdirSync(path.join(a, 'memory'));
    for (const f of ['.gitignore', 'README.md']) copyFileSync(path.join(root, 'Rita/memory', f), path.join(a, 'memory', f));
    git(a, 'checkout', '-b', 'main');
    git(a, 'add', '.');
    git(a, 'commit', '-m', 'память');
    git(a, 'push', '-u', 'origin', 'main');
    const b = path.join(tmp, 'b');
    git(tmp, 'clone', remote, b);

    const machine = (name, repo) => {
      const env = { ...process.env, ...gitEnv, RITA_MACHINE: name, RITA_MEMORY_ROOT: path.join(repo, 'memory') };
      delete env.RITA_MEMORY_DIR;
      const db = path.join(tmp, `${name}.sqlite`);
      const php = (file, args) => spawnSync('php', [path.join(root, file), `--db=${db}`, ...args], { cwd: root, encoding: 'utf8', env, maxBuffer: 16 * 1024 * 1024 });
      return {
        say: (text) => php('Rita/tools/rita-chat.php', [`--session=${name}`, '--time=14:00', text]).stdout.trim(),
        publish: (...args) => php('Rita/tools/memory-publish.php', args),
        cell: (...args) => php('Rita/tools/rita-cell.php', args),
        // Супервизор переносит сказанное о слове в общую память (П-246): без этого другая машина его не получит.
        approve: (word) => {
          const items = JSON.parse(php('Rita/tools/self-knowledge.php', ['--json']).stdout).filter((r) => r.id.includes(word)).map((r) => r.id);
          return php('Rita/tools/self-knowledge.php', ['approve', ...items, '--by=owner', '--why=тест']);
        },
        check: () => spawnSync('php', [path.join(root, 'Rita/tools/memory-check.php'), '--json'], { cwd: root, encoding: 'utf8', env }),
      };
    };
    const alpha = machine('alpha', a);
    const beta = machine('beta', b);

    // Альфа учится и публикует.
    assert.match(alpha.say('Зубобор — это мощная машина.'), /Запомнила/);
    assert.equal(alpha.approve('зубобор').status, 0);
    const pa = alpha.publish('--push');
    assert.equal(pa.status, 0, pa.stderr + pa.stdout);
    const tracked = git(a, 'ls-files', 'memory');
    assert.match(tracked, /memory\/alpha\/20-learned-world\.sql/);
    assert.match(tracked, /memory\/alpha\/MANIFEST\.json/);
    assert.doesNotMatch(tracked, /50-experience/, 'разговоры в репозиторий не уходят');
    assert.doesNotMatch(tracked, /25-session/, 'временная память в репозиторий не уходит (П-246)');
    assert.ok(existsSync(path.join(a, 'memory/alpha/50-experience.sql')), 'опыт остаётся на машине');
    const manifest = JSON.parse(readFileSync(path.join(a, 'memory/alpha/MANIFEST.json'), 'utf8'));
    assert.equal(manifest.machine, 'alpha');
    assert.ok(manifest.files['20-learned-world.sql'].rows > 0);
    assert.equal(manifest.files['50-experience.sql'], undefined);

    // Бета получает знание альфы.
    git(b, 'pull');
    assert.match(beta.say('Что такое зубобор?'), /мощная машина/, 'знание другой машины есть после git pull');

    // Бета учится своему и публикует: её папка не повторяет знание альфы.
    beta.say('Жатвобор — это уборочная машина.');
    assert.equal(beta.approve('жатвобор').status, 0);
    const pb = beta.publish('--push');
    assert.equal(pb.status, 0, pb.stderr + pb.stdout);
    const betaWorld = readFileSync(path.join(b, 'memory/beta/20-learned-world.sql'), 'utf8');
    assert.match(betaWorld, /'new:жатвобор', 'is_a'/, 'своё новое знание беты');
    assert.doesNotMatch(betaWorld, /зубобор/, 'чужое знание обратно не выгружается');
    git(a, 'pull');
    alpha.say('Привет');                                   // первая реплика разворачивает память с папкой беты
    const got = alpha.cell('show', `rita_relation:new:жатвобор|is_a|${betaWorld.match(/'new:жатвобор', 'is_a', '([^']+)'/)[1]}`);
    assert.equal(got.status, 0, got.stderr);
    assert.equal(JSON.parse(got.stdout).row.source, 'dialog:beta:2', 'строка беты есть в памяти альфы — с источником');

    // Разные правки одной ячейки: альфа опубликовала, бета узнаёт о расхождении до отправки.
    const A = 'rita_relation:obj:table|has_part|obj:leg';
    assert.equal(alpha.cell('edit', A, 'qty=3', '--reason=три ножки').status, 0);
    assert.equal(alpha.publish('--push').status, 0);
    assert.equal(beta.cell('edit', A, 'qty=5', '--reason=пять ножек').status, 0);
    const conflict = beta.publish('--push');
    assert.equal(conflict.status, 3, conflict.stdout + conflict.stderr);
    assert.match(conflict.stdout, /Расхождение rita_relation:/);
    const report = JSON.parse(beta.check().stdout);
    assert.equal(report.conflicts.length, 1);
    assert.deepEqual(Object.keys(report.conflicts[0].values).sort(), ['alpha', 'beta']);
    assert.ok(!git(b, 'log', '--oneline', 'origin/main').includes('qty'), 'правка с расхождением не ушла');
  } finally { rmSync(tmp, { recursive: true, force: true }); }
});
