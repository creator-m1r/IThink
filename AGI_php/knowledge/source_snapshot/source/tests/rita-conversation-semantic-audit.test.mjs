import test, { before, after } from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const root = join(import.meta.dirname, '..', '..');
const cases = {
  content: ['Что такое ламбрика?', 'Ламбрика — это дерево.'],
  content2: ['Что такое зеврика?', 'Зеврика является инструментом.'],
  falsehood: ['Что такое ламбрика?', 'Ламбрика — это квадратный круг.'],
  falsehood2: ['Что такое зеврика?', 'Зеврика — это живой камень.'],
  empty: ['Что такое жеврика?', 'Жеврика — это нечто.'],
  empty2: ['Что такое пурлика?', 'Пурлика — это вещь.'],
  negation: ['Что такое варбика?', 'Варбика — это вовсе не растение.'],
  tautology: ['Что такое мервика?', 'Мервика — это сама мервика.'],
  pronoun: ['Что такое тирбика?', 'Это дерево.'],
  conflict: ['Что такое дорвика?', 'Дорвика — это дерево.', 'Что такое дорвика?', 'Дорвика — это инструмент.'],
  history: ['Что такое келвика?', 'не знаю', 'Что такое келвика?', 'Келвика — это дерево.'],
};

let dir;
let results;
before(() => {
  dir = mkdtempSync(join(tmpdir(), 'rita-semantic-audit-'));
  const php = String.raw`
    require 'Rita/brain/core/think/RitaThink.php';
    $m = RitaMemory::open($argv[1]); $m->deploy(null, $argv[2]); $t = new RitaThink($m); $out = [];
    foreach (json_decode($argv[3], true) as $session => $texts) {
      foreach ($texts as $text) {
        $turn = $t->think($session, $text);
        $questions = $m->rows('SELECT * FROM rita_conversation_question WHERE session = ? ORDER BY turn', [$session]);
        $responses = $m->rows('SELECT r.* FROM rita_conversation_question_response r JOIN rita_conversation_question q ON q.id = r.question_id WHERE q.session = ? ORDER BY r.rowid', [$session]);
        $concepts = $m->value("SELECT COUNT(*) FROM rita_concept WHERE head IN ('ламбрика', 'зеврика', 'варбика', 'мервика', 'дорвика')");
        $out[$session][] = ['turn' => $turn, 'questions' => $questions, 'responses' => $responses, 'concepts' => (int)$concepts];
      }
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
  `;
  results = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2G', '-r', php, join(dir, 'brain.sqlite'), join(dir, 'memory'), JSON.stringify(cases)], {
    cwd: root, encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' }, maxBuffer: 20 * 1024 * 1024,
  }));
});
after(() => { if (dir) rmSync(dir, { recursive: true, force: true }); });

function opened(name) {
  const first = results[name][0];
  assert.equal(first.turn.query, 'clarify_gap');
  assert.equal(first.questions.length, 1);
  assert.equal(first.questions[0].status, 'waiting');
  return first.questions[0].id;
}

function accepted(name) {
  const id = opened(name);
  const step = results[name][1];
  assert.equal(step.turn.question?.kind, 'answer');
  assert.equal(step.questions[0].status, 'answered');
  assert.deepEqual(step.responses.map(r => [r.question_id, r.kind, r.response]), [[id, 'answer', cases[name][1]]]);
}

function notAccepted(name) {
  const id = opened(name);
  const step = results[name][1];
  assert.equal(step.questions.find(q => q.id === id).status, 'waiting', `небезопасное закрытие: ${JSON.stringify(step)}`);
  assert.ok(!step.responses.some(r => r.question_id === id && r.kind === 'answer'));
}

test('содержательное определение дерева сохраняется как ответ человека', () => accepted('content'));
test('содержательное определение инструмента сохраняется как ответ человека', () => accepted('content2'));
test('противоречивый квадратный круг не принимается как определение', { todo: 'Словарная проверка не выявляет логическое противоречие признаков.' }, () => notAccepted('falsehood'));
test('сомнительный живой камень не принимается без уточнения', { todo: 'Известные слова сами по себе не подтверждают совместимость признака и рода.' }, () => notAccepted('falsehood2'));
test('нечто не даёт содержательного определения', () => notAccepted('empty'));
test('вещь не даёт содержательного определения неизвестного понятия', () => notAccepted('empty2'));
test('отрицание с усилителем не превращается в утвердительное определение', { todo: 'Отрицание после усилителя не распознаётся проверкой начала определения.' }, () => notAccepted('negation'));
test('тавтология с уточняющим словом не является определением', () => notAccepted('tautology'));
test('местоимение без надёжного связывания не закрывает вопрос', () => notAccepted('pronoun'));
test('противоречащий предыдущему ответ не закрывает повторный вопрос без проверки', { todo: 'Повторно открытый вопрос не сверяет новый ответ с предыдущим.' }, () => {
  const id = opened('conflict');
  const steps = results.conflict;
  assert.equal(steps[1].questions[0].status, 'answered');
  assert.equal(steps[2].questions[0].status, 'waiting');
  assert.equal(steps[3].questions[0].status, 'waiting');
  assert.ok(!steps[3].responses.some(r => r.question_id === id && r.response === cases.conflict[3] && r.kind === 'answer'));
});
test('история неизвестного ответа и последующего определения сохраняется по одному вопросу', () => {
  const id = opened('history');
  const steps = results.history;
  assert.equal(steps[1].questions[0].status, 'answered');
  assert.equal(steps[2].questions[0].status, 'waiting');
  assert.equal(steps[3].questions[0].status, 'answered');
  assert.deepEqual(steps[3].responses.map(r => [r.question_id, r.kind, r.response]), [
    [id, 'unknown', 'не знаю'], [id, 'answer', 'Келвика — это дерево.'],
  ]);
});
test('проверенные ответы не создают соответствующие понятия картины мира', () => {
  for (const steps of Object.values(results)) for (const step of steps) {
    assert.equal(step.concepts, 0);
    if (step.turn.query === 'question_response') assert.deepEqual(step.turn.learned, []);
  }
});
