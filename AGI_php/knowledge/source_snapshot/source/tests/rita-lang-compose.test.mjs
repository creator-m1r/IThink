import test from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { mkdtempSync } from './_tmp.mjs';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const exam = JSON.parse(readFileSync(new URL('../../Rita/exam/lang-compose.json', import.meta.url), 'utf8'));

function runPhp(code) {
  const dir = mkdtempSync(join(tmpdir(), 'rita-lang-compose-'));
  const r = spawnSync('php', ['-d', 'memory_limit=1G', '-r', code], { encoding: 'utf8', cwd: process.cwd(), env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: dir } });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
}

test('discourse plan lays claims out by parts: main, reason, detail, caveat, next', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaDiscoursePlan.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $p = new RitaDiscoursePlan($m);
    $claims = [
      ['kind' => 'isa_agree', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'Да, насос — это машина.']],
      ['kind' => 'why_known', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'Потому что так записано.']],
      ['kind' => 'has_part', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'У насоса есть корпус.']],
      ['kind' => 'guess', 'status' => 'hypothesis', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'Наверное, есть клапан.']],
      ['kind' => 'offer', 'status' => 'known', 'roles' => ['theme' => 'obj:pump'], 'values' => ['text' => 'Рассказать подробнее?']],
    ];
    $out = $p->plan($claims, 'isa_check', 'Насос — это машина?', ['fit' => false]);
    echo json_encode([
      'kind' => $out['kind'],
      'order' => $out['order'],
      'parts' => array_map(fn($rows) => array_column($rows, 'kind'), $out['parts']),
      'claims' => array_map(fn($c) => [$c['kind'], $c['_discourse_part']], $out['claims']),
      'complexity' => $out['complexity'],
    ], JSON_UNESCAPED_UNICODE);
  `;
  const out = runPhp(code);
  assert.equal(out.kind, 'yesno', 'вопрос «проверка рода» — вид ответа да или нет');
  assert.deepEqual(out.order, ['main', 'reason', 'detail', 'caveat', 'next'], 'порядок частей: главное → обоснование → детали → оговорки → следующий шаг');
  assert.deepEqual(out.parts.main, ['isa_agree'], 'прямой ответ идёт в главное');
  assert.deepEqual(out.parts.reason, ['why_known'], 'основание идёт в обоснование');
  assert.deepEqual(out.parts.detail, ['has_part'], 'части и свойства идут в детали');
  assert.deepEqual(out.parts.caveat, ['guess'], 'догадка идёт в оговорки');
  assert.deepEqual(out.parts.next, ['offer'], 'предложение продолжить идёт в следующий шаг');
  assert.deepEqual(out.claims.map((c) => c[1]), ['main', 'reason', 'detail', 'caveat', 'next'], 'утверждения выстроены по частям');
});

test('discourse plan measures volume by intention and complexity and trims the plan', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaDiscoursePlan.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $p = new RitaDiscoursePlan($m);
    $claims = [];
    foreach (['isa_agree', 'why_known', 'has_part', 'guess', 'offer'] as $i => $k) {
      $claims[] = ['kind' => $k, 'status' => $k === 'guess' ? 'hypothesis' : 'known', 'roles' => [], 'values' => ['text' => 'Утверждение ' . $i]];
    }
    $short = $p->plan($claims, 'isa_check', 'Насос — это машина?', ['complexity' => 'simple']);
    echo json_encode([
      'yesno' => $p->volume('isa_check', 'normal'),
      'define' => $p->volume('define', 'normal'),
      'simple' => $p->complexity('Насос?', 1),
      'normal' => $p->complexity('Почему насос гудит, когда вода идёт по трубе?', 2),
      'detailed' => $p->complexity('Расскажи подробно про насос и его устройство', 2),
      'trimmed' => count($short['claims']),
      'trimmed_order' => $short['order'],
      'volume' => $short['volume'],
    ], JSON_UNESCAPED_UNICODE);
  `;
  const out = runPhp(code);
  assert.deepEqual(out.yesno, { max_parts: 2, max_sentences: 2, max_chars: 260 }, 'вид ответа да или нет держит две части');
  assert.deepEqual(out.define, { max_parts: 4, max_sentences: 3, max_chars: 340 }, 'определение — договор по сложности normal');
  assert.equal(out.simple, 'simple', 'короткий вопрос — короткий ответ');
  assert.equal(out.normal, 'normal', 'обычный вопрос — обычная длина');
  assert.equal(out.detailed, 'detailed', 'просьба подробно — развёрнутый ответ');
  assert.equal(out.trimmed, 2, 'объём по намерению ужимает план до двух утверждений');
  assert.deepEqual(out.trimmed_order, ['main', 'reason'], 'ужимаются оговорки и следующий шаг, главное и обоснование остаются');
  assert.deepEqual(out.volume, { max_parts: 2, max_sentences: 2, max_chars: 260 });
});

test('discourse plan maps question kinds to answer kinds and survives empty claims', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaDiscoursePlan.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $p = new RitaDiscoursePlan($m);
    $empty = $p->plan([], 'isa_check', '');
    echo json_encode([
      'yesno' => $p->answerKind('isa_check'),
      'explain' => $p->answerKind('why'),
      'list' => $p->answerKind('has_part'),
      'unknown' => $p->answerKind('zzz_nevidannoe'),
      'fact_part' => $p->part('yesno', ['kind' => 'fact', 'status' => 'known']),
      'assumed_part' => $p->part('yesno', ['kind' => 'assumed', 'status' => 'assumed']),
      'empty_ok' => $empty['claims'] === [] && $empty['order'] === [],
    ], JSON_UNESCAPED_UNICODE);
  `;
  const out = runPhp(code);
  assert.equal(out.yesno, 'yesno');
  assert.equal(out.explain, 'explain');
  assert.equal(out.list, 'list');
  assert.equal(out.unknown, 'default', 'незнакомый вид вопроса — общие правила');
  assert.deepEqual(out.fact_part, ['main', ''], 'прочее идёт в главное по общему правилу');
  assert.deepEqual(out.assumed_part, ['caveat', ''], 'допущение уходит в оговорки');
  assert.equal(out.empty_ok, true, 'пустой план не падает');
});

test('discourse plan follows the held-out exam: answer kind, parts order, complexity and volume', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaDiscoursePlan.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $p = new RitaDiscoursePlan($m);
    $exam = json_decode(file_get_contents('Rita/exam/lang-compose.json'), true);
    $out = ['kinds' => [], 'plans' => [], 'complexity' => [], 'volume' => []];
    foreach ($exam['kinds'] as $it) $out['kinds'][] = $p->answerKind((string)$it['intention']);
    foreach ($exam['plans'] as $it) {
      $claims = [];
      foreach ($it['claims'] as $c) $claims[] = ['kind' => (string)$c['kind'], 'status' => (string)($c['status'] ?? 'known'), 'roles' => [], 'values' => ['text' => 'claim']];
      $plan = $p->plan($claims, (string)$it['intention'], (string)$it['text'], ['fit' => false]);
      $fitted = $p->plan($claims, (string)$it['intention'], (string)$it['text']);
      $out['plans'][] = [
        'kind' => $plan['kind'],
        'order' => $plan['order'],
        'fitted_order' => $fitted['order'],
        'parts' => array_map(fn($rows) => array_column($rows, 'kind'), $plan['parts']),
        'claims' => array_map(fn($c) => [$c['kind'], $c['_discourse_part']], $plan['claims']),
        'complexity' => $plan['complexity'],
        'volume' => $plan['volume'],
        'fitted_claims' => count($fitted['claims']),
      ];
    }
    foreach ($exam['complexity'] as $it) $out['complexity'][] = $p->complexity((string)$it['text'], (int)$it['claims']);
    foreach ($exam['volume'] as $it) $out['volume'][] = $p->volume((string)$it['intention'], (string)$it['complexity']);
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  `;
  const out = runPhp(code);

  exam.kinds.forEach((it, i) => assert.equal(out.kinds[i], it.kind, `${it.intention}: вид ответа`));
  exam.plans.forEach((it, i) => {
    const got = out.plans[i];
    const expectedClaims = it.order.flatMap((part) => (it.parts[part] ?? []).map((kind) => [kind, part]));
    assert.equal(got.kind, it.kind, `${it.name}: вид ответа`);
    assert.deepEqual(got.order, it.order, `${it.name}: порядок частей`);
    assert.deepEqual(got.fitted_order, it.fitted_order, `${it.name}: объём по намерению ужимает части`);
    assert.deepEqual(got.parts, it.parts, `${it.name}: утверждения по частям`);
    assert.deepEqual(got.claims, expectedClaims, `${it.name}: утверждения выстроены по частям`);
    assert.equal(got.fitted_claims <= got.claims.length, true, `${it.name}: ужатый план не длиннее полного`);
    assert.equal(got.complexity, it.complexity, `${it.name}: сложность вопроса`);
    assert.equal(got.volume.max_parts > 0, true, `${it.name}: объём взят из rita_discourse_volume`);
  });
  exam.complexity.forEach((it, i) => assert.equal(out.complexity[i], it.expected, `сложность: ${it.text}`));
  exam.volume.forEach((it, i) => assert.deepEqual(out.volume[i], it.expected, `объём: ${it.intention}/${it.complexity}`));
});

test('discourse compose joins parts into paragraphs with connectives, without repeats, and reports rhythm', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaComposeText.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $c = new RitaComposeText($m);
    $parts = ['main', 'reason', 'detail', 'caveat', 'next'];
    $sents = ['Насос — это машина', 'Он качает воду', 'У него есть корпус', 'Наверное, есть клапан', 'Рассказать подробнее?'];
    $claims = [];
    foreach ($parts as $p) $claims[] = ['kind' => 'fact', '_discourse_part' => $p];
    $flow = $c->flow($claims, $sents);
    echo json_encode([
      'parts' => $flow['parts'],
      'links' => $flow['links'],
      'changed' => $flow['changed'],
      'sentences' => count($flow['sentences']),
      'has_por' => str_contains($flow['text'], 'Поэтому у него есть корпус.'),
      'has_odnako' => str_contains($flow['text'], 'Однако наверное, есть клапан.'),
      'has_itak' => str_contains($flow['text'], 'Итак, рассказать подробнее?'),
      'break' => str_contains($flow['text'], "\n\n"),
      'rhythm' => $flow['rhythm'],
      'ok' => $flow['ok'],
    ], JSON_UNESCAPED_UNICODE);
  `;
  const out = runPhp(code);
  assert.deepEqual(out.parts, ['main', 'reason', 'detail', 'caveat', 'next'], 'части идут по порядку смыслового плана');
  assert.deepEqual(out.links, { detail: 'поэтому', caveat: 'однако', next: 'итак' }, 'связки взяты из rita_discourse_link по отношению частей');
  assert.equal(out.changed, true, 'сборка меняет текст: связки и абзацы');
  assert.equal(out.sentences, 5, 'все предложения сохранены');
  assert.equal(out.has_por, true, 'причина: «поэтому» перед подробностью');
  assert.equal(out.has_odnako, true, 'уступка: «однако» перед оговоркой');
  assert.equal(out.has_itak, true, 'вывод: «итак» перед следующим шагом');
  assert.equal(out.break, true, 'пять частей — ответ делится на абзацы');
  assert.equal(out.rhythm.count, 5, 'ритм измеряет все предложения');
  assert.equal(out.ok, true, 'ответ укладывается в границы повторов и ритма');
});

test('discourse compose removes duplicate sentences and reads links, parts and punctuation from the held-out exam', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaComposeText.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $c = new RitaComposeText($m);
    $exam = json_decode(file_get_contents('Rita/exam/lang-compose.json'), true);
    $out = ['links' => [], 'compose' => [], 'punct' => []];
    foreach ($exam['links'] as $it) {
      $lk = $c->link((string)$it['from'], (string)$it['to']);
      $out['links'][] = $lk === null ? null : $lk['link'];
    }
    foreach ($exam['compose'] as $it) {
      $claims = [];
      foreach ($it['parts'] as $p) $claims[] = ['kind' => 'fact', '_discourse_part' => (string)$p];
      $flow = $c->flow($claims, $it['sentences'], ['paragraphs' => (bool)$it['paragraph_break']]);
      $out['compose'][] = [
        'parts' => $flow['parts'],
        'links' => $flow['links'],
        'dropped' => count($it['sentences']) - count($flow['sentences']),
        'break' => str_contains($flow['text'], "\n\n"),
      ];
    }
    foreach ($exam['punct'] as $it) $out['punct'][] = $c->punctuate((string)$it['text']);
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  `;
  const out = runPhp(code);
  exam.links.forEach((it, i) => assert.equal(out.links[i], it.expected, `связка ${it.from}→${it.to}: ${it.why}`));
  exam.compose.forEach((it, i) => {
    const got = out.compose[i];
    assert.deepEqual(got.parts, it.out_parts, `${it.name}: части после сборки`);
    assert.deepEqual(got.links, it.links, `${it.name}: связки частей`);
    assert.equal(got.dropped, it.dropped, `${it.name}: убрано двойных предложений`);
    assert.equal(got.break, it.paragraph_break, `${it.name}: деление на абзацы`);
  });
  exam.punct.forEach((it, i) => assert.equal(out.punct[i], it.expected, `пунктуация: ${it.text}`));
});

test('discourse compose measures repeats and rhythm boundaries', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaComposeText.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $c = new RitaComposeText($m);
    $claims = [];
    foreach (['main', 'main', 'main'] as $p) $claims[] = ['kind' => 'fact', '_discourse_part' => $p];
    echo json_encode([
      'dedup' => $c->dedup(['Насос шумит.', 'Насос шумит.', 'Насос гудит.']),
      'repeat_share' => $c->repeats(['Насос шумит, насос гудит.']),
      'monotone' => $c->rhythm(['Раз.', 'Два.', 'Три.'])['monotone'],
      'varied_ok' => $c->rhythm(['Коротко.', 'Это предложение заметно длиннее первого и разбивает ровный ритм речи.'])['ok'],
      'paragraphs' => array_map(fn($p) => $p['part'], $c->paragraphs($claims, ['Первое.', 'Второе.', 'Третье.'])),
    ], JSON_UNESCAPED_UNICODE);
  `;
  const out = runPhp(code);
  assert.deepEqual(out.dedup, ['Насос шумит.', 'Насос гудит.'], 'двойное предложение подряд убрано');
  assert.equal(out.repeat_share, 0.25, 'доля повторов: из четырёх слов одно повторено');
  assert.equal(out.monotone, 3, 'три коротких предложения подряд — самая длинная серия');
  assert.equal(out.varied_ok, true, 'разная длина предложений укладывается в ритм');
  assert.deepEqual(out.paragraphs, ['main'], 'подряд идущие части одной мысли — один абзац');
});

test('style rule: address on «ты», tone by theme, terms explained, units to SI and numbers by mode', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaComposeStyle.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $s = new RitaComposeStyle($m);
    echo json_encode([
      'address' => $s->address('Как вы думаете, что скажете?'),
      'address_cap' => $s->address('Вы можете помочь?'),
      'address_skip' => $s->address('Выше горы только небо.'),
      'tone_measure' => $s->tone('measure'),
      'tone_define' => $s->tone('define'),
      'tone_unknown' => $s->tone('zzz'),
      'term' => $s->explainTerms('Подшипник держит вал.')['text'],
      'term_once' => $s->explainTerms('В подшипнике (опора вращающегося вала) есть шарики.')['text'],
      'units' => $s->units('Длина 2 m, масса 3kg'),
      'percent' => $s->units('Всего 50 %'),
      'number_talk' => $s->numbers('В корпусе 3 части.', 'talk'),
      'number_calc' => $s->numbers('В корпусе 3 части.', 'calc'),
      'number_unit' => $s->numbers('Отмерь 2 м доски.', 'talk'),
      'style' => $s->style([], 'Скажите, подшипник на 3 kg.', ['topic' => 'measure']),
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  `;
  const out = runPhp(code);
  assert.equal(out.address, 'Как ты думаешь, что скажешь?', 'второе лицо множественного — на «ты»');
  assert.equal(out.address_cap, 'Ты можешь помочь?', 'заглавная в начале сохранена: «Ты»');
  assert.equal(out.address_skip, 'Выше горы только небо.', '«выше» — не обращение');
  assert.equal(out.tone_measure, 'technical', 'мера — технический тон');
  assert.equal(out.tone_define, 'talk', 'определение — разговорный тон');
  assert.equal(out.tone_unknown, 'talk', 'незнакомая тема — договор по умолчанию');
  assert.equal(out.term, 'Подшипник (опора вращающегося вала) держит вал.', 'термин поясняется при первом упоминании');
  assert.equal(out.term_once, 'В подшипнике (опора вращающегося вала) есть шарики.', 'уже пояснённый термин не повторяется');
  assert.equal(out.units, 'Длина 2 м, масса 3 кг', 'латиница — русский канон, пробел между числом и единицей');
  assert.equal(out.percent, 'Всего 50%', 'процент пишется слитно с числом');
  assert.equal(out.number_talk, 'В корпусе три части.', 'в разговоре число до порога — словом');
  assert.equal(out.number_calc, 'В корпусе 3 части.', 'в расчёте число — цифрами');
  assert.equal(out.number_unit, 'Отмерь 2 м доски.', 'число с единицей остаётся цифрой');
  assert.equal(out.style.text, 'Скажи, подшипник (опора вращающегося вала) на 3 кг.', 'полный стиль применяет всё вместе');
  assert.deepEqual(out.style.applied, ['address', 'unit', 'term'], 'отмечено, что применено; числа в расчёте не тронуты');
  assert.equal(out.style.tone, 'technical', 'тон взят из темы');
});

test('style rule follows the held-out exam: address, tone, terms, units, numbers, full apply', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaComposeStyle.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $s = new RitaComposeStyle($m);
    $exam = json_decode(file_get_contents('Rita/exam/lang-compose.json'), true);
    $out = ['address' => [], 'tone' => [], 'terms' => [], 'units' => [], 'numbers' => [], 'apply' => []];
    foreach ($exam['style']['address'] as $it) $out['address'][] = $s->address((string)$it['text']);
    foreach ($exam['style']['tone'] as $it) $out['tone'][] = $s->tone((string)$it['topic']);
    foreach ($exam['style']['terms'] as $it) $out['terms'][] = $s->explainTerms((string)$it['text'])['text'];
    foreach ($exam['style']['units'] as $it) $out['units'][] = $s->units((string)$it['text']);
    foreach ($exam['style']['numbers'] as $it) $out['numbers'][] = $s->numbers((string)$it['text'], (string)$it['mode']);
    foreach ($exam['style']['apply'] as $it) $out['apply'][] = $s->style([], (string)$it['text'], ['topic' => (string)$it['topic']]);
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  `;
  const out = runPhp(code);
  exam.style.address.forEach((it, i) => assert.equal(out.address[i], it.expected, `обращение: ${it.why}`));
  exam.style.tone.forEach((it, i) => assert.equal(out.tone[i], it.expected, `тон: ${it.why}`));
  exam.style.terms.forEach((it, i) => assert.equal(out.terms[i], it.expected, `термин: ${it.why}`));
  exam.style.units.forEach((it, i) => assert.equal(out.units[i], it.expected, `единицы: ${it.why}`));
  exam.style.numbers.forEach((it, i) => assert.equal(out.numbers[i], it.expected, `числа: ${it.why}`));
  exam.style.apply.forEach((it, i) => {
    assert.equal(out.apply[i].text, it.expected, `полный стиль: ${it.why}`);
    assert.deepEqual(out.apply[i].applied, it.applied, `применённые правила: ${it.why}`);
  });
});

test('compose verify reads the plan back: 100 % of statements kept, lost ones restored, agreement by rita_agree', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaComposeVerify.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $v = new RitaComposeVerify($m);
    $exam = json_decode(file_get_contents('Rita/exam/lang-compose.json'), true);
    $out = ['plans' => [], 'agree' => []];
    foreach ($exam['verify']['plans'] as $it) {
      $plan = [];
      foreach ($it['claims'] as $c) $plan[] = ['kind' => $c['kind'], 'status' => $c['status'], 'text' => $c['text']];
      $res = $v->verify((string)$it['reply'], $plan, ['reverse' => (bool)($it['reverse'] ?? false), 'fix' => (bool)($it['fix'] ?? true)]);
      $fixed = (string)($it['fixed_contains'] ?? '');
      $out['plans'][] = [
        'name' => $it['name'],
        'coverage' => $res['coverage'],
        'missing' => $res['missing'],
        'agreement' => count($res['agreement']),
        'defects' => count($res['defects']),
        'fixed' => $fixed === '' ? null : str_contains(mb_strtolower((string)$res['reply']), mb_strtolower($fixed)),
      ];
    }
    foreach ($exam['verify']['agree'] as $it) $out['agree'][] = $v->agreement((string)$it['text']);
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  `;
  const out = runPhp(code);
  exam.verify.plans.forEach((it, i) => {
    const got = out.plans[i];
    assert.equal(got.coverage, it.coverage, `${it.name}: доля утверждений плана, читаемых в ответе`);
    assert.deepEqual(got.missing, it.missing, `${it.name}: потерянные утверждения плана`);
    if (it.agreement !== undefined) assert.equal(got.agreement, it.agreement, `${it.name}: расхождения согласования`);
    if (it.min_defects !== undefined) assert.equal(got.defects >= it.min_defects, true, `${it.name}: обратный разбор нашёл потерю числа`);
    if (it.fixed_contains !== undefined) assert.equal(got.fixed, true, `${it.name}: потерянное утверждение дописано прямым слотом`);
  });
  exam.verify.agree.forEach((it, i) => {
    assert.equal(out.agree[i].length, it.defects, `${it.text}: ${it.why}`);
    if (it.cat) {
      const first = out.agree[i][0] || {};
      assert.equal(String(first.cat || '').includes(it.cat), true, `${it.text}: категория расхождения ${it.cat}`);
    }
  });
});

test('compose verify reads 200 held-out answers with zero agreement defects', { skip: !hasPhp && 'no php sqlite', timeout: 300000 }, () => {
  const code = String.raw`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/language/speech/RitaComposeVerify.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $v = new RitaComposeVerify($m);
    $exam = json_decode(file_get_contents('Rita/exam/lang-compose.json'), true);
    $bad = [];
    $n = 0;
    foreach ($exam['verify']['answers'] as $text) {
      $n++;
      $d = $v->agreement((string)$text);
      if ($d !== []) $bad[] = ['text' => $text, 'defects' => $d];
    }
    echo json_encode(['count' => $n, 'bad' => count($bad), 'sample' => array_slice($bad, 0, 3)], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  `;
  const out = runPhp(code);
  assert.equal(out.count, 200, 'в отложенном наборе ровно 200 ответов');
  assert.equal(out.bad, 0, `ни одного расхождения согласования (примеры: ${JSON.stringify(out.sample)})`);
});

