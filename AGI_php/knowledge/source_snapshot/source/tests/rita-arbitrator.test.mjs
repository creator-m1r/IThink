// Арбитр прочтений (f2-1-1): контракт двухфазного чтения, откат пробы и законы арбитра.
// Запуск: node --test Rita/tests/rita-arbitrator.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v']).status === 0;

test('арбитр прочтений: контракт, откат пробы и четыре закона', { skip: !hasPhp, timeout: 180000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-arb-'));
  try {
    const raw = execFileSync('php', ['Rita/tests/rita-arbitrator-harness.php'], {
      encoding: 'utf8',
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') },
    });
    const o = JSON.parse(raw.trim().split('\n').pop());
    assert.equal(o.probe_rollback, true, 'проба чтения откатывает записи шлюза (SAVEPOINT)');
    assert.equal(o.commit_writes, true, 'исполнение победителя пишет по-настоящему');
    assert.equal(o.learn_on_ask, true, 'на вопросе шлюз записи уступает обычному чтению');
    assert.equal(o.learn_on_tell, true, 'на утверждении точная рамка шлюза записи побеждает');
    assert.equal(o.self_citation, true, 'ссылка на слова текущей реплики отвергнута');
    assert.equal(o.ambiguous, true, 'два смысла одного понятия при близком счёте — честная неоднозначность');
    assert.equal(o.distinct_ok, true, 'разные понятия не путаются с неоднозначностью');
    assert.equal(o.ratio_half, true, 'покрытие: доля объяснённых содержательных слов');
    assert.equal(o.unexplained, true, 'покрытие: необъяснённое число названо');
    assert.equal(o.ratio_all, true, 'покрытие: все содержательные объяснены — доля единица');
    assert.equal(o.ratio_none, true, 'покрытие: содержательных слов нет — спорить не о чем');
    assert.equal(o.coverage_wins, true, 'покрытие токенов решает: чтение с полным покрытием побеждает');
    assert.equal(o.coverage_reported, true, 'покрытие каждого чтения посчитано и возвращено');
    assert.equal(o.unexplained_reported, true, 'необъяснённое содержание названо по леммам');
    assert.equal(o.lemma_coverage, true, 'шлюз называет объясненные слова леммами — все вхождения покрыты');
    assert.equal(o.board_rollback, true, 'проба откатывает и лист разбора, а не только записи базы');
    assert.equal(o.learn_gate_alone_blocked, true, 'единственный шлюз записи на вопросе отвергнут (закон 1)');
    assert.equal(o.learn_gate_alone_no_commit, true, 'отвергнутый шлюз записи ничего не исполняет');
    assert.equal(o.empty, true, 'без кандидатов арбитр ничего не решает');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('арбитр прочитан из настоящего входа: команда разбора текста идёт через арбитра', { skip: !hasPhp, timeout: 180000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-arb-entry-'));
  try {
    const run = (text) => JSON.parse(execFileSync('php',
      ['Rita/tools/rita-chat.php', `--db=${path.join(dir, 'brain.sqlite')}`, '--session=arb', '--time=14:00', '--json', text],
      { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') } }));
    const a = run('Разбери текст: Медведь ест мёд.');
    assert.equal(a.query, 'text_read', 'команда чтения текста распознана');
    assert.equal(a.reading?.gate, 'text_read', 'чтение выбрано арбитром, а не старым ранним выходом');
    assert.ok((a.reading?.count ?? 0) >= 1, 'в соревновании был хотя бы один кандидат');
    assert.ok((a.reply ?? '').length > 0, 'ответ выдан');
    assert.deepEqual(a.defects, [], 'без дефектов разбора');
    // Первые семь смысловых шлюзов входа соревнуются арбитром: процесс и живой разговор — его чтения.
    const c = run('Разбери процесс: кипение воды');
    assert.equal(c.reading?.gate, 'process_scene', 'процесс из слоёв смысла выбран арбитром');
    assert.equal(c.reading?.coverage, 1, 'покрытие содержательных слов посчитано');
    assert.deepEqual(c.reading?.unexplained, [], 'необъяснённого содержания нет');
    assert.deepEqual(c.defects, [], 'без дефектов разбора');
    const d = run('Расскажи о себе');
    assert.equal(d.reading?.gate, 'dialog', 'живой разговор выбран арбитром');
    // Обычная реплика арбитром не перехвачена: смысл идёт прежним путём.
    const b = run('Что такое стол?');
    assert.equal(b.reading, undefined, 'обычный вопрос — не через чтение арбитра');
    assert.match(b.reply, /стол/i, 'обычный ответ сохранён');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('остальные восемь шлюзов идут через арбитра, на вопросе не учатся', { skip: !hasPhp, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-arb-all-'));
  try {
    const run = (session, text) => JSON.parse(execFileSync('php',
      ['Rita/tools/rita-chat.php', `--db=${path.join(dir, 'brain.sqlite')}`, `--session=${session}`, '--time=14:00', '--json', text],
      { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') } }));
    const gates = [
      ['abstract', 'Что общего у разрыва троса и плавления льда?', 'abstract'],
      ['plan', 'Сначала возьми молоток, потом забей гвоздь', 'plan'],
      ['lesson', 'Научи меня ботанике', 'teach'],
      ['person', 'Что ты обо мне знаешь?', 'person'],
      ['cause', 'Лёд растаял, потому что стало тепло', 'cause'],
      ['scale', 'Посмотри под микроскопом', 'scale'],
      ['live', 'Спасибо, пока!', 'live'],
      ['deduce', 'Все люди смертны. Сократ — человек. Смертен ли Сократ?', 'deduce'],
    ];
    for (const [session, text, gate] of gates) {
      const a = run(session, text);
      assert.equal(a.reading?.gate, gate, `шлюз «${gate}» выбран арбитром на настоящем входе`);
      assert.ok((a.reply ?? '').length > 0, `шлюз «${gate}» дал ответ`);
      assert.deepEqual(a.defects, [], `шлюз «${gate}» без дефектов разбора`);
    }
    // Закон 1: повествовательные посылки перед вопросом — не знание мира, а условие вопроса: обучение не идёт.
    const d = run('deduce2', 'Все люди смертны. Сократ — человек. Смертен ли Сократ?');
    assert.deepEqual(d.learned, [], 'на вопросе посылки не записываются в память');
    const h = run('homonym', 'Из крана на кухне капает вода, а подъёмный кран поднимает плиту. О каком кране речь?');
    assert.deepEqual(h.learned, [], 'вопрос об омонимах не перехвачен записью в память');
    assert.equal(h.reading?.gate ?? null, 'homonym', 'вопрос об омонимах решён шлюзом омонимов, а не обучением');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('арбитр не замедляет реплику: прогретый ответ укладывается в бюджет 55 мс, пробы дешевы и без мусора', { skip: !hasPhp, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-arb-speed-'));
  try {
    const measure = (mode) => {
      const raw = execFileSync('php', ['Rita/tests/rita-arbitrator-speed.php', `--arb=${mode}`], {
        encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, `memory-${mode}`) },
      });
      return JSON.parse(raw.trim().split('\n').pop());
    };
    const arb = measure('on');
    // Соревнование прогонялось: значительная часть реплик отдана шлюзу арбитра, а не старому раннему выходу.
    assert.equal(arb.mode, 'arb', 'замер в режиме арбитра');
    assert.ok(arb.samples >= 20, 'замер по многим репликам, а не по одной');
    assert.ok(arb.arbitrated >= 1, 'арбитр действительно выбрал чтение хотя бы одной реплики');
    // Ранец перебора пробы: шлюзы пробуются до первого, которое уже не обогнать, — не все подряд.
    assert.ok(arb.gates_total >= 16, 'во входе не меньше шестнадцати шлюзов');
    assert.ok(arb.probed_min < arb.gates_total,
      `дача реплики не перебирает все шлюзы: проб ${arb.probed_min}, всего ${arb.gates_total}`);
    assert.ok(arb.probed_max <= arb.gates_total, 'проб не больше числа шлюзов');
    // Бюджет отклика обычной реплики чата (Rita/ai-engineer/21-IMPL-PERFORMANCE-DB-AND-PORTABILITY.md, раздел 3).
    assert.ok(arb.reply_median_ms <= 55, `медиана прогретой реплики ${arb.reply_median_ms} мс ≤ 55 мс`);
    assert.ok(arb.reply_p90_ms <= 55, `девяносто процентов реплик ${arb.reply_p90_ms} мс ≤ 55 мс`);

    // Фаза проб: сотни соревнований подряд ничего не пишут в базу (SAVEPOINT-откат) и не дорожают со временем.
    assert.equal(arb.probe_leak, 0, 'пробы не оставляют записей в базе');
    assert.ok(arb.probe_median_ms <= 5, `чистое соревнование из 16 шлюзов ${arb.probe_median_ms} мс — малая доля бюджета`);
    assert.ok(arb.probe_batch_last_ms <= arb.probe_batch_first_ms * 3 + 5,
      `пробы не деградируют: первая сотня ${arb.probe_batch_first_ms} мс, последняя ${arb.probe_batch_last_ms} мс`);

    // Арбитр не удваивает разбор: реплика с ним ненамного дороже реплики с выключенным соревнованием.
    const plain = measure('off');
    assert.equal(plain.mode, 'plain', 'сравнение с выключенным арбитром');
    assert.equal(plain.arbitrated, 0, 'при выключенном арбитре соревнования нет');
    assert.ok(plain.reply_median_ms <= 55, `реплика без арбитра ${plain.reply_median_ms} мс ≤ 55 мс`);
    assert.ok(arb.reply_median_ms <= plain.reply_median_ms + 25,
      `арбитр не замедляет разбор: ${arb.reply_median_ms} мс против ${plain.reply_median_ms} мс без него`);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
