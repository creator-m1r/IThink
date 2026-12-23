import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const root = join(import.meta.dirname, '..', '..');

function conversation(dir, turns, inspect = false) {
  const code = String.raw`
    require 'Rita/brain/core/think/RitaThink.php';
    $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $t = new RitaThink($m); $out = [];
    foreach (json_decode($argv[3], true) as $item) $out[] = $t->think($item['session'], $item['text']);
    if ($argv[4] === '1') {
      $exists = $m->value("SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = 'rita_conversation_question'");
      $out = ['turns' => $out, 'questions' => $exists ? $m->rows('SELECT * FROM rita_conversation_question ORDER BY session, original') : [], 'responses' => $exists ? $m->rows('SELECT * FROM rita_conversation_question_response ORDER BY rowid') : []];
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `;
  return JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', code, join(dir, 'brain.sqlite'), join(dir, 'memory'), JSON.stringify(turns), inspect ? '1' : '0'], {
    cwd: root, encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' }, maxBuffer: 10 * 1024 * 1024
  }));
}

test('настоящий RitaThink задаёт основанный вопрос о незнакомом слове и связывает ответ', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-conversation-question-'));
  try {
    const out = conversation(dir, [
      { session: 'one', text: 'Что такое зорбала?' },
      { session: 'one', text: 'Зорбала — это предмет.' },
      { session: 'two', text: 'Что такое зорбала?' }
    ]);
    assert.match(out[0].reply, /зорбала/iu);
    assert.match(out[0].reply, /отложить|не знаю/iu);
    assert.equal(out[0].query, 'clarify_gap');
    assert.equal(out[0].claims[0].kind, 'clarify_gap');
    assert.equal(out[1].query, 'question_response');
    assert.match(out[1].reply, /временной памяти/iu);
    assert.equal(out[2].query, 'clarify_gap', 'параллельные сеансы не должны смешиваться');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('повтор открывает вопрос заново; ответы и основание остаются в сеансе', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-conversation-repeat-'));
  try {
    const out = conversation(dir, [
      { session: 'a', text: 'Что такое фурзяка?' },
      { session: 'a', text: 'Не знаю.' },
      { session: 'a', text: 'Что такое фурзяка?' },
      { session: 'a', text: 'Фурзяка это растение.' },
      { session: 'b', text: 'Что такое фурзяка?' }
    ], true);
    assert.equal(out.turns[0].query, 'clarify_gap');
    assert.equal(out.turns[1].question.kind, 'unknown');
    assert.equal(out.turns[2].query, 'clarify_gap');
    assert.equal(out.turns[3].question.kind, 'answer');
    assert.equal(out.turns[4].query, 'clarify_gap');
    const a = out.questions.find(q => q.session === 'a');
    assert.equal(a.original, 'Что такое фурзяка?');
    assert.equal(JSON.parse(a.basis).original, a.original);
    assert.equal(JSON.parse(a.context).query, 'define');
    assert.equal(a.status, 'answered');
    assert.equal(out.responses.length, 2);
    assert.ok(out.responses.every(r => r.question_id === a.id));
    assert.equal(out.questions.find(q => q.session === 'b').status, 'waiting');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('неполный ответ не должен закрывать вопрос', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-conversation-incomplete-'));
  try {
    const out = conversation(dir, [{ session: 'a', text: 'Что такое фурзяка?' }, { session: 'a', text: 'Это что-то.' }], true);
    assert.equal(out.questions[0].status, 'waiting');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('смена темы не должна считаться ответом', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-conversation-topic-'));
  try {
    const out = conversation(dir, [{ session: 'a', text: 'Что такое фурзяка?' }, { session: 'a', text: 'Расскажи про стол' }], true);
    assert.notEqual(out.turns[1].query, 'question_response');
    assert.equal(out.questions[0].status, 'waiting');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('отложенный вопрос не поглощает новую тему и снова задаётся по запросу', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-conversation-deferred-'));
  try {
    const out = conversation(dir, [
      { session: 'a', text: 'Что такое квазябра?' },
      { session: 'a', text: 'отложи' },
      { session: 'a', text: 'Расскажи про стол' },
      { session: 'a', text: 'Что такое квазябра?' },
      { session: 'a', text: 'не знаю' }
    ], true);
    assert.equal(out.turns[1].question.status, 'deferred');
    assert.notEqual(out.turns[2].query, 'question_response');
    assert.equal(out.turns[3].query, 'clarify_gap');
    assert.equal(out.turns[4].question.kind, 'unknown');
    assert.deepEqual(out.responses.map(r => r.kind), ['defer', 'unknown']);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('известный запрос не создаёт вопрос, а «не знаю» завершает его без обучения', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-conversation-known-'));
  try {
    const out = conversation(dir, [{ session: 'known', text: 'Что такое стол?' }, { session: 'known', text: 'не знаю' }]);
    assert.notEqual(out[0].query, 'clarify_gap');
    assert.doesNotMatch(out[0].reply, /отложить этот вопрос/iu);
    assert.notEqual(out[1].query, 'question_response');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('вопрос можно отложить, а неполный запрос получает основание из рамки', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-conversation-defer-'));
  try {
    const out = conversation(dir, [
      { session: 'defer', text: 'Расскажи про зорбалу без уточнения.' },
      { session: 'defer', text: 'отложи' },
      { session: 'other', text: 'Что такое зорбала?' }
    ]);
    assert.equal(out[0].claims[0].kind, 'clarify_gap');
    assert.equal(out[1].query, 'question_response');
    assert.match(out[1].reply, /отложила этот вопрос/iu);
    assert.equal(out[2].claims[0].kind, 'clarify_gap');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('ожидающий вопрос восстанавливается после нового экземпляра RitaThink', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-conversation-restart-'));
  try {
    const first = conversation(dir, [{ session: 'restart', text: 'Что такое лембара?' }], true);
    assert.equal(first.questions[0].status, 'waiting');
    const second = conversation(dir, [{ session: 'restart', text: 'Лембара — это растение.' }], true);
    assert.equal(second.turns[0].query, 'question_response');
    assert.equal(second.questions[0].status, 'answered');
    assert.equal(second.responses[0].kind, 'answer');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('название без сведений не является полным ответом', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-question-empty-term-'));
  try {
    const out = conversation(dir, [
      { session: 'a', text: 'Что такое мирзава?' },
      { session: 'a', text: 'Мирзава.' }
    ], true);
    assert.equal(out.turns[0].query, 'clarify_gap');
    assert.equal(out.questions[0].status, 'waiting');
    assert.ok(!out.responses.some(r => r.kind === 'answer'));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('тавтология не является определением', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-question-tautology-'));
  try {
    const out = conversation(dir, [
      { session: 'a', text: 'Что такое мирзава?' },
      { session: 'a', text: 'Мирзава это мирзава.' }
    ], true);
    assert.equal(out.questions[0].status, 'waiting');
    assert.equal(out.responses.length, 0);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('сведения о другом предмете не отвечают на ожидающий вопрос', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-question-address-'));
  try {
    const out = conversation(dir, [
      { session: 'a', text: 'Что такое вельзана?' },
      { session: 'a', text: 'Стол — это мебель.' }
    ], true);
    assert.equal(out.turns[0].query, 'clarify_gap');
    assert.notEqual(out.turns[1].query, 'question_response');
    assert.equal(out.questions[0].status, 'waiting');
    assert.ok(!out.responses.some(r => r.kind === 'answer'));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('три явные формулировки одного определения отвечают, местоимение остаётся открытым', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-question-short-'));
  try {
    const out = conversation(dir, [
      { session: 'a', text: 'Что такое норбика?' },
      { session: 'a', text: 'Норбика это растение.' },
      { session: 'b', text: 'Что такое велбика?' },
      { session: 'b', text: 'Велбика является растением.' },
      { session: 'c', text: 'Что такое торбика?' },
      { session: 'c', text: 'Торбика представляет собой растение.' },
      { session: 'd', text: 'Что такое норбика?' },
      { session: 'd', text: 'Это растение.' }
    ], true);
    assert.equal(out.turns[0].query, 'clarify_gap');
    assert.equal(out.turns[1].question?.kind, 'answer');
    assert.equal(out.turns[2].query, 'clarify_gap');
    assert.equal(out.turns[3].question?.kind, 'answer');
    assert.equal(out.turns[4].query, 'clarify_gap');
    assert.equal(out.turns[5].question?.kind, 'answer');
    assert.equal(out.turns[6].query, 'clarify_gap');
    assert.notEqual(out.turns[7].query, 'question_response');
    assert.deepEqual(out.responses.map(r => r.kind), ['answer', 'answer', 'answer']);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('отрицание и неизвестный посторонний класс не закрывают вопрос, корректный ответ закрывает его', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-question-negative-'));
  try {
    const out = conversation(dir, [
      { session: 'a', text: 'Что такое селбара?' },
      { session: 'a', text: 'Селбара — это не растение.' },
      { session: 'a', text: 'Селбара — это квазиобъект.' },
      { session: 'a', text: 'Селбара — это растение.' }
    ], true);
    assert.equal(out.turns[1].query, 'question_response');
    assert.equal(out.turns[1].question.kind, 'incomplete');
    assert.equal(out.turns[2].query, 'question_response');
    assert.equal(out.turns[2].question.kind, 'incomplete');
    assert.equal(out.turns[3].question?.kind, 'answer');
    assert.equal(out.questions[0].status, 'answered');
    assert.deepEqual(out.responses.map(r => r.kind), ['answer']);
    assert.ok(out.responses.every(r => r.question_id === out.questions[0].id));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('после перезапуска ответ другого сеанса не закрывает чужой вопрос', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-question-session-restart-'));
  try {
    const first = conversation(dir, [{ session: 'a', text: 'Что такое журалика?' }], true);
    assert.equal(first.turns[0].query, 'clarify_gap');
    const other = conversation(dir, [{ session: 'b', text: 'Журалика — это растение.' }], true);
    assert.notEqual(other.turns[0].query, 'question_response');
    assert.equal(other.questions.find(q => q.session === 'a').status, 'waiting');
    assert.equal(other.responses.length, 0);
    const own = conversation(dir, [{ session: 'a', text: 'Журалика — это растение.' }], true);
    assert.equal(own.turns[0].question?.kind, 'answer');
    assert.equal(own.questions.find(q => q.session === 'a').status, 'answered');
    assert.equal(own.responses.length, 1);
    assert.equal(own.responses[0].question_id, own.questions.find(q => q.session === 'a').id);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('реплики без открытого вопроса не создают ответов на вопрос', () => {
  const dir = mkdtempSync(join(tmpdir(), 'rita-question-absent-'));
  try {
    const out = conversation(dir, [
      { session: 'a', text: 'не знаю' },
      { session: 'b', text: 'отложи' }
    ], true);
    assert.ok(out.turns.every(turn => turn.query !== 'question_response'));
    assert.deepEqual(out.questions, []);
    assert.deepEqual(out.responses, []);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
