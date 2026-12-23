// Сборка ответа из графа утверждений исследования в rita-answer/1 (Rita/ai-engineer/37 §4, 36 §4; подорожка Ф10-L4,
// задача f10-4-1). Проверяется настоящий путь: пробел и утверждения заведены через порт research, ответ собирает
// RitaThink::seekAnswer (трейт RitaThinkSeek поверх RitaThinkSeekAnswer). Главное — по (s, c) с независимостью
// голосов из графа происхождения, происхождение произносится фразой rita_provenance_say, рядом — оговорки,
// альтернативы и блок источников. Числа проверяются точные: s, c и метки.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdirSync, readFileSync, symlinkSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { mkdtempSync } from './_tmp.mjs';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

// Своя папка kb собирается ссылками на НАСТОЯЩИЕ файлы Rita/kb, закоммиченные в основную ветку, плюс мой новый
// файл ответа. Так проверка идёт на реальной картине мира, но не зависит от чужих рабочих файлов соседних дорожек,
// которые могут ещё не грузиться в правильном порядке (см. L-d-f7-4-4).
function makeKbDir(base) {
  const dir = path.join(base, 'kb');
  mkdirSync(dir, { recursive: true });
  const tracked = execFileSync('git', ['ls-files', 'Rita/kb'], { encoding: 'utf8' }).split('\n').filter(Boolean);
  const rels = new Set([...tracked.map((f) => f.slice('Rita/kb/'.length)), '99-research-answer.sql', '99-think-plan.sql']);
  for (const rel of rels) {
    const dst = path.join(dir, rel);
    mkdirSync(path.dirname(dst), { recursive: true });
    symlinkSync(path.resolve('Rita/kb', rel), dst);
  }
  return dir;
}

function run() {
  const base = mkdtempSync(path.join(os.tmpdir(), 'rita-seek-answer-'));
  const memDir = path.join(base, 'memory');
  const kbDir = makeKbDir(base);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(getenv('RITA_KB_DIR'), getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $call = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $think = new RitaThink($mem);
    $out = [];

    // Сценарий 1: главное подтверждено двумя НЕЗАВИСИМЫМИ источниками, рядом другое значение и предложение модели.
    $gap = $call('intake', ['subject' => 'obj:valve', 'context' => 'unknown pressure rating', 'created_from' => ['kind' => 'doubt', 'ref' => 'rita_doubt:9']]);
    $claims = $call('claim', ['gap_id' => $gap['id'], 'claims' => [
      ['subject' => 'obj:valve', 'predicate' => 'has_pressure_rating', 'value' => '16', 'unit' => 'MPa', 'kind' => 'limit',
       'truth_conditions' => 'temperature above zero', 'applicability' => 'cold water lines',
       'assumptions' => ['clean medium'], 'open_questions' => ['behaviour under surge']],
      ['subject' => 'obj:valve', 'predicate' => 'has_pressure_rating', 'value' => '25', 'unit' => 'MPa', 'kind' => 'limit'],
      ['subject' => 'obj:valve', 'predicate' => 'has_pressure_rating', 'value' => '40', 'unit' => 'MPa', 'kind' => 'limit'],
    ]]);
    $cid = [$claims[0]['id'], $claims[1]['id'], $claims[2]['id']];
    $call('evidence', ['gap_id' => $gap['id'], 'sources' => [
      ['source_id' => 'a1', 'locator' => 'https://a.example/1', 'kind' => 'standard', 'title' => 'Catalogue A', 'origin_kind' => 'primary'],
      ['source_id' => 'b1', 'locator' => 'https://std.example/gost', 'kind' => 'standard', 'title' => 'GOST 000', 'origin_kind' => 'secondary'],
    ], 'claims' => [
      ['claim_id' => $cid[0], 'source_id' => 'a1', 'sign' => 'support', 'quote' => 'rated 16 MPa'],
      ['claim_id' => $cid[0], 'source_id' => 'b1', 'sign' => 'support', 'quote' => 'standard 16'],
    ]]);
    $call('evidence', ['gap_id' => $gap['id'], 'sources' => [
      ['source_id' => 'c1', 'locator' => 'https://j.example/p', 'kind' => 'publication', 'title' => 'Paper C'],
    ], 'claims' => [['claim_id' => $cid[1], 'source_id' => 'c1', 'sign' => 'support', 'quote' => 'some say 25']]]);
    $call('proposal', ['gap_id' => $gap['id'], 'provider' => 'alice', 'model' => 'alice-1', 'response' => 'maybe 40',
      'claims' => [['claim_id' => $cid[2], 'subject' => 'obj:valve', 'predicate' => 'has_pressure_rating', 'value' => '40', 'unit' => 'MPa']]]);
    $out['answer'] = $think->seekAnswer($gap['id']);
    $out['cid'] = $cid;

    // Сценарий 2: единственное утверждение держится только на предложении модели — происхождение model_proposal.
    $gap2 = $call('intake', ['subject' => 'obj:pump', 'context' => 'flow unknown']);
    $cl2 = $call('claim', ['gap_id' => $gap2['id'], 'claims' => [
      ['subject' => 'obj:pump', 'predicate' => 'flow_rate', 'value' => '5', 'unit' => 'm3/h']]]);
    $call('proposal', ['gap_id' => $gap2['id'], 'provider' => 'luna', 'model' => 'luna-x', 'response' => 'about 5',
      'claims' => [['claim_id' => $cl2[0]['id'], 'subject' => 'obj:pump', 'predicate' => 'flow_rate', 'value' => '5', 'unit' => 'm3/h']]]);
    $out['proposal_answer'] = $think->seekAnswer($gap2['id']);

    // Сценарий 3: пробел без утверждений — честный ответ без выдумки.
    $gap3 = $call('intake', ['subject' => 'obj:unknown_thing', 'context' => 'nothing known']);
    $out['empty_answer'] = $think->seekAnswer($gap3['id']);

    // Ничего в картину мира не записано: число утверждений не выросло от сборки.
    $out['claim_count'] = (int)$mem->value('SELECT COUNT(*) FROM rita_research_claim');
    $out['provenance_phrases'] = array_column($mem->rows("SELECT key_name, say FROM rita_provenance_say WHERE n = 1 ORDER BY key_name"), 'say', 'key_name');

    // Сценарий 4: низкая уверенность (один независимый источник) — вариант остаётся, названы причина и план проверки.
    $gap4 = $call('intake', ['subject' => 'obj:bearing', 'context' => 'load rating unknown']);
    $cl4 = $call('claim', ['gap_id' => $gap4['id'], 'claims' => [
      ['subject' => 'obj:bearing', 'predicate' => 'dynamic_load_rating', 'value' => '12', 'unit' => 'kN', 'kind' => 'limit']]]);
    $call('evidence', ['gap_id' => $gap4['id'], 'sources' => [
      ['source_id' => 'only1', 'locator' => 'https://cat.example/b', 'kind' => 'catalog', 'title' => 'Bearing catalogue', 'origin_kind' => 'primary']],
      'claims' => [['claim_id' => $cl4[0]['id'], 'source_id' => 'only1', 'sign' => 'support', 'quote' => 'C = 12 kN']]]);
    $out['low_answer'] = $think->seekAnswer($gap4['id']);

    // Сценарий 5: отказ искать (нет сети) при найденном главном — что знаю сама, почему не ищу, что проверю.
    $out['refusal_network'] = $think->seekAnswer($gap['id'], ['search_allowed' => false, 'refusal' => 'no_network']);

    // Сценарий 6: отказ искать и ни одного утверждения — не «не знаю», а свои сведения и план проверки.
    $gap6 = $call('intake', ['subject' => 'obj:seal', 'context' => 'material unknown']);
    $out['refusal_person'] = $think->seekAnswer($gap6['id'], ['search_allowed' => false, 'refusal' => 'person']);

    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 120000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, RITA_KB_DIR: kbDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

test('rita-answer/1: главное по (s, c), оговорки, альтернативы, источники и происхождение', { skip: !hasPhp }, () => {
  const out = run();
  const a = out.answer;

  // 1. Контракт ответа и форма блоков (36 §4): text, два списка, источники, свёрнутый ход мысли.
  assert.equal(a.schema, 'rita-answer/1');
  assert.equal(a.gap_id.length > 0, true);
  assert.deepEqual(a.blocks.map((b) => b.kind), ['text', 'list', 'list', 'sources', 'thought']);
  assert.equal(a.blocks[4].collapsed, true);
  assert.deepEqual(a.blocks[4].steps, ['замечен пробел знания', 'собраны утверждения с источниками',
    'сверены независимые источники и происхождение', 'главное выбрано по силе и уверенности']);

  // 2. Главное — утверждение с наибольшим s·c: два независимых подтверждения дают s = 1, c = 2/3.
  assert.equal(a.main.value, '16');
  assert.equal(a.main.unit, 'MPa');
  assert.equal(a.main.provenance, 'verified');
  assert.equal(a.s, 1);
  assert.equal(a.c, 0.6667);
  assert.equal(a.confidence, 0.6667);
  assert.equal(a.confidence_label, 'established');
  assert.equal(a.main.claim_id, out.cid[0]);

  // 3. Происхождение произносится фразой из данных rita_provenance_say.
  assert.match(a.blocks[0].md, /^по моим данным, /);
  assert.match(a.blocks[0].md, /16 MPa$/);

  // 4. Оговорки: допущение, условие, область применимости, открытый вопрос — словами данных.
  assert.deepEqual(a.caveats, ['допущение: clean medium', 'при условии: temperature above zero',
    'область применимости: cold water lines', 'остаётся выяснить: behaviour under surge']);
  assert.equal(a.blocks[1].caption, 'Оговорки');
  assert.deepEqual(a.blocks[1].items, a.caveats);

  // 5. Альтернативы: другое значение из источника (found) и предложение модели (model_proposal), сильнейшая впереди.
  assert.equal(a.alternatives.length, 2);
  assert.deepEqual(a.alternatives.map((x) => x.value), ['25', '40']);
  assert.equal(a.alternatives[0].provenance, 'found');
  assert.equal(a.alternatives[0].c, 0.5);
  assert.equal(a.alternatives[1].provenance, 'model_proposal');
  assert.match(a.blocks[2].items[0], /^возможен и другой ответ: /);
  assert.match(a.blocks[2].items[0], /25 MPa$/);

  // 6. Блок источников: уникальные источники со ссылкой, доверием и знаком; модель тоже с источником.
  const src = a.blocks[3].items;
  assert.equal(a.blocks[3].title, 'Источники');
  assert.equal(src.length, 4);
  const a1 = src.find((s) => s.source_id === 'a1');
  assert.equal(a1.url, 'https://a.example/1');
  assert.equal(a1.trust, 1);
  assert.equal(a1.sign, 'support');
  const model = src.filter((s) => s.origin_kind === 'model_proposal');
  assert.equal(model.length, 1);
  assert.match(model[0].url, /^model:alice:alice-1/);
  assert.equal(model[0].trust, 0.5);

  // 7. В картину мира сборка не пишет: три утверждения остались тремя.
  assert.equal(out.claim_count, 4);

  // 8. Предложение модели как единственная опора: происхождение model_proposal и честная фраза «не проверяла».
  const p = out.proposal_answer;
  assert.equal(p.provenance, 'model_proposal');
  assert.equal(p.main.provenance, 'model_proposal');
  assert.match(p.blocks[0].md, /предполагает, что /);
  assert.match(p.blocks[0].md, /не проверяла/);
  assert.match(p.blocks[0].md, /luna-x/);

  // 9. Пустой пробел: ответ есть, но без главного утверждения и без выдумки.
  const e = out.empty_answer;
  assert.equal(e.schema, 'rita-answer/1');
  assert.equal(e.main, null);
  assert.equal(e.provenance, 'none');
  assert.equal(e.blocks.length, 1);
  assert.equal(e.blocks[0].kind, 'text');
  assert.match(e.blocks[0].md, /точных сведений нет/);

  // 10. Данные происхождения на месте для всех четырёх родов (37 §2).
  assert.deepEqual(Object.keys(out.provenance_phrases).sort(), ['derived', 'found', 'model_answer', 'model_proposal', 'none', 'verified']);
});

test('f10-4-2: низкая уверенность — вариант, причина и план проверки; «не знаю» только внутри варианта', { skip: !hasPhp }, () => {
  const out = run();
  const a = out.low_answer;

  // 1. Уверенность ниже порога, но ответ есть: главное утверждение остаётся вариантом.
  assert.equal(a.schema, 'rita-answer/1');
  assert.equal(a.low_confidence, true);
  assert.equal(a.search_allowed, true);
  assert.equal(a.main.value, '12');
  assert.equal(a.confidence, 0.5);
  assert.equal(a.plan.length > 0, true);

  // 2. Честная фраза найденного с низкой уверенностью (D-476m, low_found): «вот что я нашла: …. Уверена примерно на N %:
  //    причина. Чтобы проверить, нужно: …» — вариант внутри; служебные коды (obj:…, dynamic_load_rating) вслух не звучат.
  assert.match(a.blocks[0].md, /^вот что я нашла: /);
  assert.match(a.blocks[0].md, /12 kN/);
  assert.match(a.blocks[0].md, /Уверена примерно на 50 %: у меня пока только один независимый источник/);
  assert.match(a.blocks[0].md, /Чтобы проверить, нужно: /);
  assert.doesNotMatch(a.blocks[0].md, /obj:|_rating/, 'служебные коды не произносятся');

  // 3. План проверки собран по устройству свидетельств: второй независимый голос, первоисточник, норма.
  assert.equal(a.plan.includes('найти второй независимый источник'), true);
  assert.equal(a.plan.includes('открыть первоисточник и сверить цитату'), true);
  assert.equal(a.plan.includes('сверить с нормой или справочником'), true);

  // 4. Ход мысли получил пятый шаг — план проверки; происхождение у главного есть.
  assert.deepEqual(a.blocks[a.blocks.length - 1].steps, ['замечен пробел знания', 'собраны утверждения с источниками',
    'сверены независимые источники и происхождение', 'главное выбрано по силе и уверенности', 'намечен план проверки']);
  assert.equal(a.main.provenance, 'found');

  // 5. Ни один текстовый блок не является голым «не знаю».
  for (const b of a.blocks) if (b.kind === 'text') assert.doesNotMatch(b.md, /^\s*(не знаю|i don'?t know)[.!]?\s*$/iu);
});

test('f10-4-2: отказ искать — что знаю сама, почему не ищу и что проверю; «не знаю» без варианта нет', { skip: !hasPhp }, () => {
  const out = run();
  const r = out.refusal_network;

  // 1. Отказ зафиксирован по коду причины, ответ по-прежнему содержит найденное главное утверждение.
  assert.equal(r.search_allowed, false);
  assert.equal(r.refusal.code, 'no-network');
  assert.match(r.refusal.why, /нет связи с открытыми источниками/);
  assert.equal(r.main.value, '16');

  // 2. «Что у меня есть» — сама находка с происхождением; «что проверю» — план, а не пустое обещание.
  assert.match(r.refusal.knows, /что у меня есть по этому вопросу: по моим данным, /);
  assert.match(r.refusal.next, /если поиск разрешат, я первым делом проверю: /);
  assert.equal(r.plan.length > 0, true);
  assert.equal(r.blocks.some((b) => b.kind === 'text' && /нет связи с открытыми источниками/.test(b.md)), true);
  const planBlock = r.blocks.find((b) => b.kind === 'list' && b.ordered === true);
  assert.equal(Boolean(planBlock), true);
  assert.deepEqual(planBlock.items, r.plan);
  assert.equal(planBlock.caption, 'Как проверить');

  // 3. Отказ без находки: не «не знаю», а свои сведения (их нет) и тот же план проверки.
  const p = out.refusal_person;
  assert.equal(p.search_allowed, false);
  assert.equal(p.refusal.code, 'person');
  assert.match(p.refusal.why, /ты просил не искать в открытых источниках/);
  assert.match(p.refusal.knows, /своих сведений по этому вопросу у меня пока нет/);
  assert.equal(p.blocks[0].md, p.refusal.knows);
  assert.equal(p.main, null);
  assert.equal(p.provenance, 'none');
  assert.equal(p.low_confidence, true);
  assert.equal(p.plan.length > 0, true);
  assert.equal(p.plan.includes('уточнить у тебя исходные данные'), true);

  // 4. Голого «не знаю» нет ни в одном ответе дорожки.
  for (const ans of [out.answer, out.proposal_answer, out.empty_answer, out.low_answer, r, p]) {
    for (const b of ans.blocks) if (b.kind === 'text') assert.doesNotMatch(b.md, /^\s*(не знаю|i don'?t know)[.!]?\s*$/iu);
    if (ans.main === null) assert.equal((ans.plan ?? []).length > 0, true);
  }
});

// Шлюз «пробел знаний» (f10-4-3): ход мышления ответил общим «связи нет» — вместо «не знаю» заводится пробел
// исследования, собирается rita-answer/1 и запускается план Ф10-L1 (rita-plan/1, шаблон вида задачи research).
// Проверяется настоящий путь: реплика проходит полный цикл RitaThink::think; шлюз молчит на обычных вопросах
// (эталоны разговора не меняются) и отвечает планом на пробел; план Ф10-L1 — из данных 99-think-plan.sql.
function runGateway() {
  const base = mkdtempSync(path.join(os.tmpdir(), 'rita-seek-gap-'));
  const memDir = path.join(base, 'memory');
  const kbDir = makeKbDir(base);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(getenv('RITA_KB_DIR'), getenv('RITA_MEMORY_DIR'));
    $think = new RitaThink($mem);
    $out = [];

    // 1. Пробел общего вида (нет данных о числе колёс у стула): вместо «не знаю» — план Ф10-L1.
    $r = $think->think('gate1', 'Сколько колёс у стула?', ['now' => '12:00']);
    $out['gap'] = ['query' => $r['query'], 'reply' => $r['reply'], 'seek' => $r['seek'], 'plan' => $r['plan']];

    // 2. Обычный вопрос о знании — шлюз молчит (эталон разговора не меняется).
    $r2 = $think->think('gate2', 'Сколько ножек у стола?', ['now' => '12:00']);
    $out['known'] = ['query' => $r2['query'], 'reply' => $r2['reply'], 'seek' => $r2['seek']];

    // 3. Пробел есть, но поиск запрещён (нет сети) — ответ сохраняет план и честно называет отказ.
    $r3 = $think->think('gate3', 'Сколько колёс у шкафа?', ['now' => '12:00', 'search_allowed' => false, 'refusal' => 'no_network']);
    $out['refusal'] = ['query' => $r3['query'], 'reply' => $r3['reply'], 'seek' => $r3['seek']];

    // Пробелы заведены в исследовательский контур (временная память), картина мира не тронута.
    $out['gaps'] = (int)$mem->value('SELECT COUNT(*) FROM rita_research_gap');
    $out['claim_count'] = (int)$mem->value('SELECT COUNT(*) FROM rita_research_claim');
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 120000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, RITA_KB_DIR: kbDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

test('f10-4-3: шлюз «пробел знаний» запускает план Ф10-L1 вместо «не знаю»; эталонные вопросы не тронуты', { skip: !hasPhp }, () => {
  const out = runGateway();
  const g = out.gap;

  // 1. Пробел распознан: ход — seek_plan, а не «не знаю»; план Ф10-L1 собран из данных.
  assert.equal(g.query, 'seek_plan');
  assert.equal(g.seek.schema, 'rita-answer/1');
  assert.equal(g.seek.plan.schema, 'rita-plan/1');
  assert.equal(g.seek.plan.task_kind, 'research');
  assert.equal(g.seek.plan.steps.length >= 8, true);
  assert.deepEqual(g.seek.plan.steps.map((s) => s.kind).slice(0, 4), ['recall', 'derive', 'search', 'read']);
  assert.equal(g.seek.plan.steps[g.seek.plan.steps.length - 1].kind, 'answer');
  assert.equal(g.seek.answer.gap_id, g.seek.gap_id);
  assert.match(g.seek.subject, /^obj:/);

  // 2. Ответ — план поиска, а не голое «не знаю»: названы шаги плана и проверка.
  assert.match(g.reply, /План, как узнать: /);
  assert.match(g.reply, /Вспомнить/);
  assert.match(g.reply, /Найти/);
  assert.match(g.reply, /Чтобы проверить: /);
  assert.doesNotMatch(g.reply, /^\s*(не знаю|i don'?t know)[.!]?\s*$/iu);
  assert.equal(g.plan.length > 0, true);
  assert.equal(g.plan[0].kind, 'mind_text');
  assert.equal(g.plan[0].values.seek_gap, g.seek.gap_id);

  // 3. Обычный вопрос о знании шлюз не трогает: ответ прежний, плана поиска нет.
  assert.equal(out.known.seek, null);
  assert.notEqual(out.known.query, 'seek_plan');
  assert.doesNotMatch(out.known.reply, /План, как узнать: /);
  assert.match(out.known.reply, /ножек у стола/);

  // 4. Отказ искать: пробел заведён, но поиск запрещён — ответ честно называет причину и сохраняет план.
  assert.equal(out.refusal.query, 'seek_plan');
  assert.equal(out.refusal.seek.answer.search_allowed, false);
  assert.equal(out.refusal.seek.answer.refusal.code, 'no-network');
  assert.match(out.refusal.reply, /нет связи с открытыми источниками/);
  assert.match(out.refusal.reply, /своих сведений/i);

  // 5. Пробелы исследования заведены (временный контур), постоянных утверждений не появилось.
  assert.equal(out.gaps >= 2, true);
  assert.equal(out.claim_count, 0);
});

// Экзамен «нет не знаю» (f10-4-4, Rita/ai-engineer/37 §4, 12 Ф10). Сто отложенных вопросов вне постоянной памяти:
// свидетельства подводятся через порт research (записанные источники — фикстуры, живая сеть только в ручном прогоне),
// ответ собирает RitaThink::seekAnswer. Мерила: 0 голых «не знаю» без варианта и плана; ≥ 85 % верного главного;
// 100 % главных с происхождением; среди уверенных главных (c ≥ порога) верных ≥ 90 %; у найденного источник со
// ссылкой и цитатой. Сценарий каждого пункта строится из данных экзамена (correct, correct_sources, alts, kind).
const EXAM = path.resolve('Rita/exam/research-no-unknown.json');

function runExam() {
  const base = mkdtempSync(path.join(os.tmpdir(), 'rita-research-exam-'));
  const memDir = path.join(base, 'memory');
  const kbDir = makeKbDir(base);
  const code = `
    putenv('RITA_AUTOSYNC=off'); putenv('RITA_CONTRACTS=');
    require 'Rita/brain/core/think/RitaThink.php';
    require_once 'Rita/brain/ports/RitaPorts.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(getenv('RITA_KB_DIR'), getenv('RITA_MEMORY_DIR'));
    $ports = new RitaPorts($mem);
    $call = fn(string $a, array $p = []) => $ports->port('research')->call(['action' => $a, 'payload' => $p]);
    $think = new RitaThink($mem);
    $exam = json_decode((string)file_get_contents(getenv('RITA_EXAM')), true);
    $origin = ['reference' => 'standard', 'engineering' => 'catalog', 'fresh' => 'publication',
        'ambiguous' => 'publication', 'gap' => 'publication'];
    $out = ['count' => count($exam['items']), 'results' => []];
    foreach ($exam['items'] as $it) {
        $id = (string)$it['id'];
        $cat = (string)$it['cat'];
        $unit = (string)($it['unit'] ?? '');
        $gap = $call('intake', ['subject' => (string)$it['subject'], 'context' => (string)$it['q'],
            'created_from' => ['kind' => 'exam', 'ref' => 'research-no-unknown:' . $id]]);
        $gapId = (string)$gap['id'];
        $derived = in_array((string)($it['kind'] ?? ''), ['computed', 'derived', 'calculated'], true);
        $plan = [];
        if (isset($it['correct'])) {
            $plan[] = ['value' => (string)$it['correct'], 'support' => $derived ? 0 : (int)($it['correct_sources'] ?? 2),
                'kind' => $derived ? 'computed' : 'value', 'model' => null, 'correct' => true];
        }
        foreach ((array)($it['alts'] ?? []) as $a) {
            $plan[] = ['value' => (string)$a['value'], 'support' => (int)($a['sources'] ?? 0), 'kind' => 'value',
                'model' => isset($a['model']) ? (string)$a['model'] : null, 'correct' => false];
        }
        $payload = [];
        foreach ($plan as $c) $payload[] = ['subject' => (string)$it['subject'], 'predicate' => (string)$it['predicate'],
            'value' => $c['value'], 'unit' => $unit, 'kind' => $c['kind']];
        $created = $payload === [] ? [] : $call('claim', ['gap_id' => $gapId, 'claims' => $payload]);
        foreach ($plan as $i => $c) $plan[$i]['id'] = (string)($created[$i]['id'] ?? '');
        $srcs = []; $links = []; $n = 0;
        foreach ($plan as $c) {
            if ($c['model'] !== null) continue;
            for ($k = 0; $k < $c['support']; $k++) {
                $n++;
                $sid = $id . '-s' . $n;
                $srcs[] = ['source_id' => $sid, 'locator' => 'https://' . $cat . '.example/' . $sid,
                    'kind' => ($cat === 'reference' ? 'standard' : 'catalog'), 'title' => 'source ' . $sid,
                    'origin_kind' => $origin[$cat] ?? 'secondary'];
                $links[] = ['claim_id' => $c['id'], 'source_id' => $sid, 'sign' => 'support',
                    'quote' => trim($c['value'] . ' ' . $unit)];
            }
        }
        if ($srcs !== []) $call('evidence', ['gap_id' => $gapId, 'sources' => $srcs, 'claims' => $links]);
        foreach ($plan as $c) {
            if ($c['model'] === null) continue;
            $provider = str_starts_with($c['model'], 'luna') ? 'luna' : (str_starts_with($c['model'], 'alice') ? 'alice' : 'other');
            $call('proposal', ['gap_id' => $gapId, 'provider' => $provider, 'model' => $c['model'],
                'response' => trim($c['value'] . ' ' . $unit), 'claims' => [['claim_id' => $c['id'],
                'subject' => (string)$it['subject'], 'predicate' => (string)$it['predicate'],
                'value' => $c['value'], 'unit' => $unit]]]);
        }
        $answer = $think->seekAnswer($gapId);
        $ev = $answer['main'] !== null ? $call('claim.evidence', ['claim_id' => $answer['main']['claim_id']]) : [];
        $out['results'][] = ['id' => $id, 'cat' => $cat, 'expected' => isset($it['correct']) ? (string)$it['correct'] : null,
            'unit' => $unit, 'answer' => $answer, 'evidence' => $ev];
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
    encoding: 'utf8', timeout: 180000,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir, RITA_KB_DIR: kbDir, RITA_EXAM: EXAM },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

const BARE_UNKNOWN = /^\s*(не знаю|i don'?t know)[.!]?\s*$/iu;

function examMetrics(exam, out) {
  const byId = new Map(out.results.map((r) => [r.id, r]));
  const m = { bare: 0, answered: 0, correct: 0, withMain: 0, provOk: 0, confident: 0, confidentCorrect: 0,
    foundCount: 0, foundOk: 0, fails: [] };
  for (const it of exam.items) {
    const r = byId.get(it.id);
    assert.ok(r, 'нет результата для ' + it.id);
    const a = r.answer;
    let bare = false;
    for (const b of a.blocks || []) if (b.kind === 'text' && BARE_UNKNOWN.test(String(b.md))) bare = true;
    if (a.main === null && !(Array.isArray(a.plan) && a.plan.length > 0)) bare = true;
    if (bare) { m.bare++; m.fails.push(it.id + ':bare'); }
    if (a.main !== null) {
      m.withMain++;
      if (a.provenance && a.provenance !== 'none') m.provOk++; else m.fails.push(it.id + ':prov');
    }
    if (it.correct !== undefined) {
      m.answered++;
      const ok = a.main !== null && String(a.main.value) === String(it.correct)
        && String(a.main.unit ?? '') === String(it.unit ?? '');
      if (ok) m.correct++; else m.fails.push(it.id + ':wrong=' + (a.main ? a.main.value : 'null'));
      if (a.main !== null && (a.confidence ?? 0) >= 0.6) { m.confident++; if (ok) m.confidentCorrect++; }
    }
    if (a.main !== null && a.provenance === 'found') {
      m.foundCount++;
      const urls = (a.sources || []).filter((s) => /^https?:/.test(String(s.url)));
      const quotes = (r.evidence || []).filter((e) => String(e.quote || '').trim() !== '' && /^https?:/.test(String(e.locator || '')));
      if (urls.length > 0 && quotes.length > 0) m.foundOk++; else m.fails.push(it.id + ':found-links');
    }
  }
  return m;
}

test('f10-4-4: экзамен research-no-unknown — 0 «не знаю» без варианта, ≥ 85 % верного главного, 100 % происхождения', { skip: !hasPhp }, () => {
  const exam = JSON.parse(readFileSync(EXAM, 'utf8'));
  assert.equal(exam.items.length, 100);
  const m = examMetrics(exam, runExam());
  if (process.env.RITA_EXAM_DEBUG) console.error('exam metrics', JSON.stringify({ bare: m.bare, answered: m.answered,
    correct: m.correct, withMain: m.withMain, provOk: m.provOk, confident: m.confident,
    confidentCorrect: m.confidentCorrect, foundCount: m.foundCount, foundOk: m.foundOk, fails: m.fails }));

  // 1. Ни одного голого «не знаю»: у пустого пробела всегда план, у найденного — вариант.
  assert.equal(m.bare, exam.criteria.bare_unknown_max, 'голое «не знаю»: ' + m.fails.join(', '));

  // 2. Верное главное — не меньше меры экзамена.
  const correctRate = m.correct / m.answered;
  assert.ok(correctRate >= exam.criteria.correct_main_min,
    'верных главных ' + m.correct + '/' + m.answered + ' = ' + correctRate.toFixed(3) + '; ' + m.fails.join(', '));

  // 3. Происхождение у каждого главного утверждения.
  assert.equal(m.provOk, m.withMain, 'без происхождения: ' + m.fails.filter((f) => f.endsWith(':prov')).join(', '));

  // 4. Калибровка: среди уверенных главных верных не меньше меры.
  assert.ok(m.confident >= exam.criteria.calibration_min_n, 'уверенных ответов мало: ' + m.confident);
  const calibRate = m.confidentCorrect / m.confident;
  assert.ok(calibRate >= exam.criteria.calibration_min,
    'калибровка ' + m.confidentCorrect + '/' + m.confident + ' = ' + calibRate.toFixed(3));

  // 5. Найденное (found) опирается на источник со ссылкой и цитатой.
  assert.equal(m.foundOk, m.foundCount, 'найденное без ссылки или цитаты: ' + m.fails.filter((f) => f.endsWith(':found-links')).join(', '));
});


