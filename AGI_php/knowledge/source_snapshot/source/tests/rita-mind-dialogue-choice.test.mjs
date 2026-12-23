// Выбор смысла в диалоге: кнопка варианта посылает полную подпись («Австралия (континент)»),
// и сервер выбирает именно этот смысл, а не общий корень «Австралия». Ручной расчёт: у обоих вариантов
// совпадает слово «Австралия» (9 знаков), у выбранного добавляется «континент» — счёт больше, выбор один.
import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

function php(requires, source) {
  return JSON.parse(execFileSync('php', ['-r', `${requires}\n${source}`], { cwd: root, encoding: 'utf8' }));
}

test('полная подпись варианта закрывает вопрос на сервере, общий корень — нет', () => {
  const result = php("require 'server/http/problem-details.php'; require 'Rita/brain/reasoning/RitaDialogue.php';", `
    $s = ['tables'=>[
      'entity'=>[
        ['id'=>'australia','title_ru'=>'Австралия','kind'=>'country'],
        ['id'=>'australia_continent','title_ru'=>'Австралия','kind'=>'continent'],
      ],
      'fact'=>[], 'link'=>[],
    ]];
    $d = new RitaDialogue($s);
    $amb = $d->run(['state'=>[], 'text'=>'расскажи про Австралию']);
    $common = $d->run(['state'=>$amb['state'], 'text'=>'Австралия']);
    $label = $d->run(['state'=>$amb['state'], 'text'=>'Австралия (континент)']);
    $other = $d->run(['state'=>$amb['state'], 'text'=>'Австралия (страна)']);
    print json_encode(['amb'=>$amb, 'common'=>$common, 'label'=>$label, 'other'=>$other]);`);

  assert.equal(result.amb.questions[0].status, 'open');
  assert.equal(result.amb.state.pending.length, 1);
  assert.equal(result.common.questions[0].status, 'open', 'общий корень не выбирает смысл произвольно');
  assert.equal(result.common.state.pending.length, 1);

  assert.equal(result.label.questions[0].status, 'answered');
  assert.deepEqual(result.label.state.context, ['australia_continent']);
  assert.match(result.label.reply, /Австралия/);

  assert.equal(result.other.questions[0].status, 'answered');
  assert.deepEqual(result.other.state.context, ['australia']);
});
