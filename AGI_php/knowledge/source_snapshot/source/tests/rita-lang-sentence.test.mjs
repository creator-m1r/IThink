// Предложение и реплика (Ф9-L2, f9-2-1): дерево сложного предложения всех видов, однородные члены, обособления,
// вводные. Настоящий путь — RitaSyntax::tree через порт syntax (RitaSentence::understand). Отложенный набор —
// Rita/exam/lang-paraphrase.json. Запуск: node --test Rita/tests/rita-lang-sentence.test.mjs
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { mkdtempSync } from './_tmp.mjs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const exam = JSON.parse(readFileSync(new URL('../../Rita/exam/lang-paraphrase.json', import.meta.url), 'utf8'));

const code = `
putenv('RITA_AUTOSYNC=off');
require 'Rita/brain/core/think/RitaThink.php';
$mem = RitaMemory::open(':memory:');
$mem->deploy(null, getenv('RITA_MEMORY_DIR'));
$word = new RitaWord($mem); $world = new RitaWorld($mem, new RitaTrace());
$p = new RitaSentence($word, $mem, new RitaTrace(), fn($l) => $word->senses($l) !== [] || $world->findByName($l, []) !== null || $world->hasHead($l));
$per = new RitaPerceive();
$exam = json_decode(file_get_contents('Rita/exam/lang-paraphrase.json'), true);
$all = array_merge($exam['clauses'], $exam['homogeneous'], $exam['isolated'], $exam['intro'],
  $exam['roles'], $exam['negation'], $exam['quantifiers'], $exam['modality'], $exam['tense'], $exam['aspect'], $exam['bare']);
$sits = [];
$out = ['trees' => []];
foreach ($all as $it) if (!isset($sits[$it['text']])) $sits[$it['text']] = $p->understand($per->units($it['text']));
foreach ($sits as $text => $sit) $out['trees'][$text] = $sit['tree'];
$first = $exam['clauses'][0]['text'];
$sit = $sits[$first];
$out['direct'] = $sit['tree'];
$ports = new RitaPorts($mem);
$out['port'] = $ports->port('syntax')->call(['readings' => $sit['tree_in'], 'dashes' => $sit['dashes'] ?? [], 'names' => $sit['names'] ?? []]);
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;

let out;
test('предложение: части, однородные, обособления, вводные; настоящий путь через порт syntax', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-lang-sentence-'));
  const result = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], {
    encoding: 'utf8', maxBuffer: 1 << 26,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: dir },
  });
  assert.equal(result.status, 0, result.stderr || result.stdout);
  out = JSON.parse(result.stdout);

  const tree = (text) => { assert.ok(out.trees[text], `нет разбора: ${text}`); return out.trees[text]; };
  const low = (s) => String(s).toLowerCase().replace(/ё/g, 'е');
  const wi = (t, form) => t.words.findIndex((x) => x.pos !== 'PUNCT' && low(x.word) === low(form));
  const head = (t, form) => { const i = wi(t, form); return i < 0 || t.words[i].head === null ? null : t.words[t.words[i].head].word; };

  // Сложные предложения всех видов: разметка части, союз, вид связи, главное слово сказуемого.
  for (const it of exam.clauses) {
    const t = tree(it.text);
    const cl = t.clauses.find((c) => c.kind === it.kind);
    assert.ok(cl, `${it.text}: нет части вида ${it.kind} (есть: ${t.clauses.map((c) => c.kind)})`);
    assert.equal(cl.rel, it.rel, `${it.text}: вид связи ${it.kind}`);
    if (it.marker) assert.equal(low(cl.marker_word), low(it.marker), `${it.text}: союз части ${it.kind}`);
    assert.ok(cl.title && cl.title.length > 0, `${it.text}: нет русского названия части`);
    if (it.antecedent) assert.equal(low(cl.antecedent), low(it.antecedent), `${it.text}: определяемое слово придаточного`);
  }
  // Изъяснительное: сказуемое придаточного подчинено сказуемому главного.
  for (const it of exam.clauses) if (it.predicate && it.head) assert.equal(low(head(tree(it.text), it.predicate)), low(it.head), `${it.text}: ${it.predicate} при ${it.head}`);

  // Однородные члены — цепочкой conj.
  for (const it of exam.homogeneous) {
    const t = tree(it.text);
    for (const link of it.chain) {
      assert.equal(low(head(t, link.word)), low(link.head), `${it.text}: однородное ${link.word} → ${link.head}`);
      assert.equal(t.words[wi(t, link.word)].link, 'conj', `${it.text}: ${link.word} — связь conj`);
    }
    assert.ok(t.homogeneous.some((h) => low(h.word) === low(it.chain[0].word)), `${it.text}: однородные не отмечены`);
  }

  // Обособления: причастие — определение (acl), деепричастие — обстоятельство (advcl).
  for (const it of exam.isolated) {
    const t = tree(it.text);
    const iso = t.isolated.find((x) => low(x.word) === low(it.word));
    assert.ok(iso, `${it.text}: ${it.word} не обособлено`);
    assert.equal(iso.kind, it.kind, `${it.text}: вид обособления ${it.word}`);
    assert.equal(iso.link, it.link, `${it.text}: связь обособления ${it.word}`);
    assert.equal(low(head(t, it.word)), low(it.head), `${it.text}: ${it.word} → ${it.head}`);
  }

  // Вводные: разряд и связь discourse при сказуемом.
  for (const it of exam.intro) {
    const t = tree(it.text);
    const intro = t.intro.find((x) => low(x.word) === low(it.word));
    assert.ok(intro, `${it.text}: ${it.word} не вводное`);
    assert.equal(intro.kind, it.kind, `${it.text}: разряд вводного ${it.word}`);
    assert.equal(t.words[wi(t, it.word)].link, 'discourse', `${it.text}: связь вводного ${it.word}`);
  }

  // Смысл части (f9-2-2): роли и рамка предиката, область отрицания и кванторов, наклонение, время и вид.
  const utt = (text) => { const t = tree(text); assert.ok(t.semantics && t.semantics.format === 'rita-dialogue-semantics/1', `${text}: нет смысла части`); assert.ok(t.semantics.utterances.length > 0, `${text}: пустой смысл части`); return t.semantics.utterances[0]; };
  const argOf = (u, word) => u.arguments.find((a) => low(a.word) === low(word));

  // Роли и рамки: участник с ролью и лемма предиката (СМ-11, СМ-12).
  for (const it of exam.roles) {
    const u = utt(it.text);
    assert.equal(low(u.predicate && u.predicate.lemma), low(it.predicate), `${it.text}: предикат части`);
    for (const a of it.args) {
      const got = argOf(u, a.word);
      assert.ok(got, `${it.text}: нет участника ${a.word} в ${JSON.stringify(u.arguments.map((x) => x.word))}`);
      assert.equal(got.role, a.role, `${it.text}: роль ${a.word}`);
    }
  }

  // Отрицание и его область (СМ-13, «не только» — выделение, не отрицание).
  for (const it of exam.negation) {
    const u = utt(it.text);
    assert.equal(u.polarity, it.polarity, `${it.text}: полярность`);
    assert.ok(u.negation.length > 0, `${it.text}: отрицание не найдено`);
    assert.equal(u.negation[0].kind, it.kind, `${it.text}: область отрицания`);
    if (it.marker) assert.equal(low(u.negation[0].word), low(it.marker), `${it.text}: слово отрицания`);
    if (it.polarity === 'negative') assert.ok(Array.isArray(u.scope) && u.scope.length > 0, `${it.text}: нет области отрицания`);
    else assert.equal(u.scope, null, `${it.text}: выделение не должно давать область отрицания`);
  }

  // Кванторы: разряд по слову (СМ-12, все — universal, некоторые — existential, никто — negative).
  for (const it of exam.quantifiers) {
    const u = utt(it.text);
    const q = u.quantifiers.find((x) => low(x.word) === low(it.word));
    assert.ok(q, `${it.text}: нет квантора ${it.word} в ${JSON.stringify(u.quantifiers.map((x) => x.word))}`);
    assert.equal(q.kind, it.kind, `${it.text}: разряд квантора ${it.word}`);
  }

  // Модальность (СМ-14): возможность, необходимость, желание, способность.
  for (const it of exam.modality) assert.equal(utt(it.text).modality, it.kind, `${it.text}: модальность`);

  // Время (СМ-15): прошлое, настоящее, будущее.
  for (const it of exam.tense) assert.equal(utt(it.text).tense, it.tense, `${it.text}: время`);

  // Вид (СМ-15): завершённость, длительность, повтор.
  for (const it of exam.aspect) assert.equal(utt(it.text).aspect, it.aspect, `${it.text}: вид`);

  // Неизвестное остаётся неизвестным: у части без глагола вид и время не выдуманы.
  const bare = utt('Красивый сад.');
  assert.equal(bare.aspect, 'unknown', 'без глагола вид неизвестен');
  assert.ok(bare.unresolved.includes('aspect'), 'неизвестный вид отмечен в unresolved');

  // Настоящий путь: порт syntax отдаёт то же дерево, что и живой разбор (части и связи).
  assert.ok(Array.isArray(out.port.clauses) && out.port.clauses.length > 0, 'порт syntax не отдал части');
  assert.deepEqual(out.port.clauses, out.direct.clauses, 'порт syntax и живой разбор разошлись по частям');
  assert.deepEqual(out.port.words.map((w) => [w.word, w.head, w.link]), out.direct.words.map((w) => [w.word, w.head, w.link]),
    'порт syntax и живой разбор разошлись по связям слов');
  assert.deepEqual(out.port.semantics.utterances, out.direct.semantics.utterances, 'порт syntax и живой разбор разошлись по смыслу части');
});

// Контекст разговора (Ф9-L2, f9-2-3): местоимения по rita_board, эллипсис, тема и рема, «а если в два раза больше?»,
// веса альтернатив чтения. Настоящий путь — RitaThink::think → RitaContextLink::resolve и шлюз context.scale.
test('контекст: местоимения, эллипсис, тема и рема, пересчёт ответа', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-lang-context-'));
  const code = `
putenv('RITA_AUTOSYNC=off');
require 'Rita/brain/core/think/RitaThink.php';
$m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]);
$r = new RitaThink($m, null);
$o = [];
// Местоимение: «он» после «стол» — тот же стол по роду и числу; лучшее чтение — pronoun.
$r->think('p1', 'В комнате стоит стол.', ['now' => '12:00']);
$o['pronoun'] = $r->think('p1', 'Он деревянный.', ['now' => '12:01']);
// Тема и рема: повторённое имя — известное (тема), новых понятий нет.
$r->think('t1', 'В комнате стоит стол.', ['now' => '12:10']);
$o['theme'] = $r->think('t1', 'Стол деревянный.', ['now' => '12:11']);
// Эллипсис: короткая реплика с зацепкой «а» без сказуемого продолжает прежнюю мысль.
$r->think('e1', 'В комнате стоит стол.', ['now' => '12:20']);
$o['ellipsis'] = $r->think('e1', 'А синий?', ['now' => '12:21']);
// Масштаб: «а если в два раза больше?» — прежний числовой ответ пересчитывается.
$r->think('s1', 'Машина ехала 2 часа со скоростью 80 км/ч. Какое расстояние она проехала?', ['now' => '12:30']);
$o['scale'] = $r->think('s1', 'А если в два раза больше?', ['now' => '12:31']);
$o['half'] = $r->think('s1', 'А если вдвое меньше?', ['now' => '12:32']);
echo json_encode($o, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;
  const result = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code, join(dir, 'brain.sqlite'), join(dir, 'memory')], {
    encoding: 'utf8', maxBuffer: 1 << 24,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: join(dir, 'memory') },
  });
  assert.equal(result.status, 0, result.stderr || result.stdout);
  const out = JSON.parse(result.stdout);

  assert.equal(out.pronoun.context.previous, 1, 'прежняя реплика найдена по номеру листа');
  assert.equal(out.pronoun.context.pronouns[0].antecedent, 'стол', '«он» указывает на стол');
  assert.equal(out.pronoun.context.pronouns[0].basis, 'number_gender', 'род и число совпали');
  assert.equal(out.pronoun.context.readings[0].kind, 'pronoun', 'лучшее чтение — с разрешённым местоимением');
  assert.ok(out.pronoun.context.readings[0].score > out.pronoun.context.readings[1].score, 'вес местоимения выше буквального');

  assert.equal(out.theme.context.theme.topic, 'стол', 'тема реплики — стол');
  assert.ok(out.theme.context.theme.given.includes('стол'), 'повторённое имя — известное');
  assert.deepEqual(out.theme.context.theme.new, [], 'нового в реплике нет');

  assert.ok(out.ellipsis.context.ellipsis, 'эллипсис найден');
  assert.equal(out.ellipsis.context.ellipsis.cue, 'follow', 'слово-зацепка «а» — присоединение');
  assert.equal(out.ellipsis.context.readings[0].kind, 'ellipsis', 'лучшее чтение — с восполненным пропуском');
  assert.ok(out.ellipsis.context.ellipsis.roles.some((r) => r.head === 'стол'), 'роли прежней реплики перенесены');

  assert.equal(out.scale.query, 'context_scale', 'сработал шлюз пересчёта');
  assert.equal(out.scale.context.scale.base, 160, 'основа — прежний ответ о расстоянии');
  assert.equal(out.scale.context.scale.factor, 2, 'множитель два');
  assert.equal(out.scale.context.scale.value, 320, 'двойной ответ');
  assert.equal(out.scale.context.best, 'scale', 'лучшее чтение — пересчёт');
  assert.match(out.scale.reply, /320/u, 'в ответе новое расстояние');
  assert.equal(out.half.context.scale.value, 80, 'вдвое меньше — половина прежнего ответа');
  assert.match(out.half.reply, /80/u, 'в ответе половина расстояния');
});

// Смысловой маршрут (Ф9-L2, f9-2-4): отложенные группы перефразировок дают один смысловой вид не меньше 95 %.
// Настоящий путь — RitaThink::think (dialogue_route) и RitaSocial::draft (вид реплики по смыслу).
test('смысловой маршрут: перефразировки одной мысли дают один вид; подключён к RitaThink и RitaSocial', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 400000 }, () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-lang-route-'));
  const code = `
putenv('RITA_AUTOSYNC=off');
require 'Rita/brain/core/think/RitaThink.php';
require_once 'Rita/brain/language/understanding/RitaDialogueRoute.php';
require_once 'Rita/brain/api/RitaSocial.php';
$mem = RitaMemory::open($argv[1]); $mem->deploy(null, $argv[2]);
$route = new RitaDialogueRoute($mem);
$exam = json_decode(file_get_contents('Rita/exam/lang-paraphrase.json'), true);
$out = ['groups' => [], 'verified' => [], 'planned' => []];
foreach ($exam['groups'] as $kind => $texts) {
  $out['groups'][$kind] = [];
  foreach ($texts as $t) { $r = $route->route($t); $out['groups'][$kind][] = ['text' => $t, 'kind' => $r['kind'], 'route' => $r['route'], 'rule' => $r['rule'], 'facts' => $r['facts']]; }
}
foreach ($mem->rows('SELECT id, status FROM rita_dialogue_semantic_rule ORDER BY id') as $row) $out[$row['status'] === 'verified' ? 'verified' : 'planned'][] = $row['id'];
$out['social_act'] = $route->socialAct('choice');
$out['social_act_none'] = $route->socialAct('definition');
// Настоящий путь RitaThink: вопрос о причине — маршрут semantic и вид why.
$think = new RitaThink($mem, null);
$r1 = $think->think('lang-route-1', 'Почему листья желтеют?', ['now' => '12:00']);
$out['think'] = $r1['dialogue_route'] ?? null;
// Настоящий путь RitaSocial: выбор из названного — вид реплики choice по смыслу.
$social = new RitaSocial($mem);
$out['social'] = $social->draft('lang-route-chat', 'Чай или кофе?');
echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
`;
  const result = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code, join(dir, 'brain.sqlite'), join(dir, 'memory')], {
    encoding: 'utf8', maxBuffer: 1 << 24,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: join(dir, 'memory') },
  });
  assert.equal(result.status, 0, result.stderr || result.stdout);
  const out = JSON.parse(result.stdout);

  // Отложенные группы перефразировок: одна мысль — один смысловой вид; порог 95 %.
  let ok = 0; let total = 0; const wrong = [];
  for (const [kind, items] of Object.entries(out.groups)) {
    let gok = 0;
    for (const item of items) {
      total++;
      if (item.kind === kind && item.route === 'semantic') { ok++; gok++; } else wrong.push(`${kind}: ${item.text} => ${item.kind} (${item.route})`);
    }
    assert.ok(gok / items.length >= 0.8, `группа ${kind}: ${gok}/${items.length}`);
  }
  assert.ok(ok / total >= 0.95, `перефразировки: ${ok}/${total} = ${(100 * ok / total).toFixed(1)} %; промахи: ${wrong.slice(0, 8).join('; ')}`);

  // Снятие planned с проверенных правил: ровно те виды, что подтверждены группами, и они не исполнимы как planned.
  assert.deepEqual([...out.verified].sort(), ['SR-001', 'SR-002', 'SR-003', 'SR-004', 'SR-005', 'SR-006', 'SR-007', 'SR-008', 'SR-012', 'SR-013', 'SR-014'].sort());
  assert.ok(out.planned.includes('SR-009'), 'время остаётся проектируемым: признака времени ещё нет');
  assert.ok(!out.verified.includes('SR-009'));

  // Подключение к RitaSocial: смысловой вид называет общественное действие, отсутствующий — нет.
  assert.equal(out.social_act, 'choice', 'вид выбора отвечает social.act choice');
  assert.equal(out.social_act_none, null, 'вид определения общественного действия не называет');

  // Подключение к RitaThink: маршрут виден в ответе и выбран по смыслу.
  assert.ok(out.think, 'в ответе RitaThink есть смысловой маршрут');
  assert.equal(out.think.route, 'semantic', 'маршрут выбран по смыслу');
  assert.equal(out.think.kind, 'why', 'вопрос о причине — вид why');
  assert.equal(out.think.rule, 'SR-003');

  // Подключение к RitaSocial: вид реплики выбран по смыслу, но тема шифра сохранена.
  assert.equal(out.social.act, 'choice', 'вид реплики — выбор');
  assert.equal(out.social.route.route, 'semantic');
  assert.equal(out.social.route.kind, 'choice');
  assert.equal(out.social.route.rule, 'SR-001');
});

