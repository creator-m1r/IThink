// Проверка локальной модели как классификатора картины мира Риты (Rita/docs/25-READING.md, раздел 6): годится ли
// она, чтобы учить Риту напрямую — называть род и область понятия и давать определение, которое Рита сама разберёт.
//
//   node Rita/tools/alice-bench.mjs [--model=alice] [--n=40] [--seed=1]
//
// Понятия берутся из долговременной памяти (ответ известен): род — выбор из шести (верный и пять чужих родов), область —
// выбор из шести областей, определение «X — это Y» — Рита читает его режимом чтения и сверяет с картиной мира
// (known — род совпал, def — новый род из картины мира, conflict — несовместимый род). Итог — доли верного и
// время ответа; журнал — Rita/var/lab/bench/<модель>-<время>.jsonl.
import { execFileSync } from 'node:child_process';
import { mkdirSync, writeFileSync, appendFileSync, mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const arg = (k, d) => (process.argv.find((a) => a.startsWith(`--${k}=`)) || '').split('=')[1] || d;
const MODEL = arg('model', 'alice'); const N = Number(arg('n', 40)); let seed = Number(arg('seed', 1));
const rnd = () => ((seed = (seed * 1103515245 + 12345) % 2147483648) / 2147483648);
const shuffle = (a) => a.map((x) => [rnd(), x]).sort((p, q) => p[0] - q[0]).map((p) => p[1]);
const OLLAMA = process.env.OLLAMA_HOST || 'http://127.0.0.1:11434';

// Память: понятия с родом и областью — одной выгрузкой из развёрнутой базы (все слои kb).
const dir = mkdtempSync(path.join(tmpdir(), 'rita-bench-'));
const db = path.join(dir, 'b.sqlite');
const data = JSON.parse(execFileSync('php', ['-r', `require 'Rita/brain/core/think/RitaThink.php';
  $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
  $name = fn($c) => trim($c['mods'] . ' ' . $c['head']);
  $cs = []; foreach ($m->rows("SELECT * FROM rita_concept WHERE status = 'kb' AND id LIKE 'obj:%' AND tail = ''") as $c) $cs[$c['id']] = $name($c);
  $out = [];
  foreach ($m->rows("SELECT r.subj, r.obj, d.domain FROM rita_relation r JOIN rita_domain_member d ON d.concept = r.subj WHERE r.rel = 'is_a' AND r.n = 1 AND r.status = 'kb' AND r.subj LIKE 'obj:%' AND r.obj LIKE 'obj:%'") as $r)
    if (isset($cs[$r['subj']], $cs[$r['obj']]) && $r['obj'] !== 'obj:world') $out[$r['subj']] = ['id' => $r['subj'], 'name' => $cs[$r['subj']], 'genus' => $r['obj'], 'genus_name' => $cs[$r['obj']], 'domain' => $r['domain']];
  $doms = []; foreach ($m->rows("SELECT d.id, c.head, c.mods FROM rita_domain d LEFT JOIN rita_concept c ON c.id = d.concept") as $d) if ($d['head']) $doms[$d['id']] = $name($d);
  echo json_encode(['items' => array_values($out), 'domains' => $doms], JSON_UNESCAPED_UNICODE);`, db, path.join(dir, 'mem')], { encoding: 'utf8', maxBuffer: 256 << 20 }));
const items = shuffle(data.items.filter((x) => data.domains[x.domain])).slice(0, N);
const genera = [...new Set(data.items.map((x) => x.genus_name))];
const domains = Object.entries(data.domains);

async function ask(prompt) {
  const t = Date.now();
  const r = await fetch(`${OLLAMA}/api/chat`, { method: 'POST', body: JSON.stringify({ model: MODEL, stream: false, options: { temperature: 0, num_ctx: 4096 },
    messages: [{ role: 'system', content: 'Ты помогаешь составлять картину мира. Отвечай по-русски, коротко и точно, без пояснений.' }, { role: 'user', content: prompt }] }) }).then((x) => x.json());
  return { text: String(r.message?.content || '').trim(), ms: Date.now() - t };
}
const pick = (text, n) => { const m = text.match(/\d+/); const k = m ? Number(m[0]) : 0; return k >= 1 && k <= n ? k - 1 : -1; };

// Определение Рита читает режимом чтения (RitaRead::readSentence) — тот же путь, что у книг.
function ritaRead(sentences) {
  const f = path.join(dir, 'defs.txt');
  writeFileSync(f, sentences.map((s) => s.replace(/\n/g, ' ')).join('\n\n') + '\n');
  execFileSync('php', ['Rita/tools/read-book.php', f, `--db=${db}`, '--force', '--dry'], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'mem') } });
  return execFileSync('php', ['-r', `$p = new PDO('sqlite:' . $argv[1]); foreach ($p->query("SELECT status, result FROM rita_reading_sentence WHERE book = 'defs' ORDER BY n") as $r) echo $r['status'], "\\t", $r['result'], "\\n";`, db], { encoding: 'utf8' }).trim().split('\n').map((l) => l.split('\t'));
}

const out = path.join('Rita/var/lab/bench', `${MODEL.replace(/\W+/g, '')}-${new Date().toISOString().replace(/[:.]/g, '-').slice(0, 19)}.jsonl`);
mkdirSync(path.dirname(out), { recursive: true });
let gOk = 0, dOk = 0, ms = 0; const defs = [];
for (const [i, it] of items.entries()) {
  const gs = shuffle([it.genus_name, ...shuffle(genera.filter((g) => g !== it.genus_name && g !== it.name)).slice(0, 5)]);
  const g = await ask(`К какому роду относится «${it.name}»? Варианты:\n${gs.map((x, k) => `${k + 1}. ${x}`).join('\n')}\nОтветь только номером.`);
  const ds = shuffle([[it.domain, data.domains[it.domain]], ...shuffle(domains.filter(([id]) => id !== it.domain)).slice(0, 5)]);
  const d = await ask(`К какой области знания относится «${it.name}»? Варианты:\n${ds.map((x, k) => `${k + 1}. ${x[1]}`).join('\n')}\nОтветь только номером.`);
  const def = await ask(`Дай определение понятию «${it.name}» одним коротким предложением вида «${it.name} — это …». Без пояснений.`);
  const gRight = gs[pick(g.text, 6)] === it.genus_name, dRight = ds[pick(d.text, 6)]?.[0] === it.domain;
  gOk += gRight; dOk += dRight; ms += g.ms + d.ms + def.ms;
  defs.push(def.text.split(/(?<=[.!?])\s/)[0]);
  appendFileSync(out, JSON.stringify({ concept: it.id, name: it.name, genus: it.genus_name, genus_answer: g.text, genus_ok: gRight, domain: it.domain, domain_answer: d.text, domain_ok: dRight, definition: def.text }) + '\n');
  process.stderr.write(`${i + 1}/${items.length} ${it.name}: род ${gRight ? '✓' : '✗'} область ${dRight ? '✓' : '✗'}\n`);
}
const read = ritaRead(defs);
const st = {}; read.forEach(([s]) => { st[s] = (st[s] || 0) + 1; });
// Определение подходит для прямого обучения, если Рита его поняла и род совпал с известным или лёг в картину мира без спора.
const genusMatch = read.filter(([s, r], k) => s === 'known' || (s === 'def' && r.includes(items[k].genus))).length;
const pc = (x) => `${Math.round((100 * x) / items.length)}%`;
const summary = { model: MODEL, n: items.length, genus: pc(gOk), domain: pc(dOk), definitions_read: st, definition_genus_known: pc(genusMatch), sec_per_concept: Math.round(ms / items.length / 100) / 10, log: out };
appendFileSync(out, JSON.stringify({ summary }) + '\n');
console.log(`${MODEL}: ${items.length} понятий — род верно ${summary.genus}, область верно ${summary.domain}, определение с родом из картины мира ${summary.definition_genus_known}; Рита прочла определения: ${JSON.stringify(st)}; ${summary.sec_per_concept} с на понятие. Журнал: ${out}`);
rmSync(dir, { recursive: true, force: true });
