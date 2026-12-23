// Система правил инженерной графики (D-322r): Рита выбирает строку по положению дел, частное условие сильнее общего,
// шаги алгоритма зависят от условий, ключа нет — условие не выполнено. Запуск: node --test Rita/tests/rita-draw-rules.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const code = String.raw`
require 'Rita/brain/infra/RitaMemory.php';
require 'Rita/brain/knowledge/rules/RitaDrawRules.php';
$m = RitaMemory::open(tempnam(sys_get_temp_dir(), 'draw')); $m->deploy();
$m->exec('DELETE FROM rita_draw_rule');
$rows = [
 ['t-1','dimension.offset','value','10','','ESKD',0,''],
 ['t-2','dimension.offset','value','7','format=A4|A3; scale<1:1','ESKD',0,''],
 ['t-3','dimension.offset','value','8','','ISO',0,''],
 ['t-4','','step','','','BOTH',1,'auto'],
 ['t-5','','step','','part=shaft','BOTH',2,'auto'],
 ['t-6','','step','','','BOTH',3,'auto'],
 ['t-7','font.size','value','2.5;3.5;5','','ESKD',0,''],
 ['t-8','dimension.gap','value','7..10','','ESKD',0,''],
];
foreach ($rows as [$id,$c,$k,$v,$cond,$sys,$st,$proc]) $m->exec("INSERT INTO rita_draw_rule (id,code,topic,kind,subject,value,unit,cond,action,proc,step,system,standard) VALUES (?,?,'dimension',?,'x',?,'mm',?,'сделать шаг',?,?,?,'ГОСТ 2.307-2011')", [$id,$c,$k,$v,$cond,$proc,$st,$sys]);
$e = new RitaDrawRules($m); $i = new RitaDrawRules($m, 'ISO');
echo json_encode([
 'general' => $e->pick('dimension.offset', [])['value'],
 'special' => $e->pick('dimension.offset', ['format'=>'A3','scale'=>'1:2'])['value'],
 'scaleUp' => $e->pick('dimension.offset', ['format'=>'A3','scale'=>'2:1'])['value'],
 'iso' => $i->pick('dimension.offset', [])['value'],
 'none' => $e->pick('нет', []),
 'plate' => array_column($e->plan('auto', ['part'=>'plate']), 'rule'),
 'shaft' => array_column($e->plan('auto', ['part'=>'shaft']), 'rule'),
 'bad' => RitaDrawRules::parse('как-нибудь'),
 'procs' => $e->procedures(),
 'unverified' => $e->pick('dimension.offset', [])['verified'],
 'routeOk' => (function () use ($m, $e) { $m->exec("UPDATE rita_draw_rule SET needs = 'dimension.offset' WHERE id = 't-4'"); return $e->route('auto', ['part'=>'plate']); })(),
 'routeBad' => (function () use ($m, $e) { $m->exec("UPDATE rita_draw_rule SET needs = 'dimension.offset view.unknown' WHERE id = 't-4'"); return $e->route('auto', ['part'=>'plate']); })(),
 'routeNone' => $e->route('нет', [])['ready'],
 'links' => (function () use ($m, $e) {
   foreach ([['a.b','requires','c.d',''],['c.d','requires','e.f','format=A3'],['g.h','overrides','a.b','scale<1:1'],['a.b','conflicts','g.h','count>3']] as $i => [$f,$r,$t,$c])
     $m->exec('INSERT INTO rita_rule_link (id,from_code,relation,to_code,cond) VALUES (?,?,?,?,?)', ['l'.$i,$f,$r,$t,$c]);
   return ['a4' => $e->closure(['a.b'], ['format'=>'A4'])['codes'], 'a3' => $e->closure(['a.b'], ['format'=>'A3'])['codes'],
     'over' => $e->closure(['a.b','g.h'], ['scale'=>'1:2'])['codes'], 'conf' => count($e->closure(['a.b','g.h'], ['count'=>'5'])['conflicts'])];
 })(),
 'series' => (function () use ($m, $e) {
   foreach ([['s-1','16;18;20;100','ГОСТ 6636-69'],['s-2','30;110;120','ГОСТ 6636-69'],['s-3','5;7','ГОСТ 8032-84']] as [$id,$v,$std])
     $m->exec("INSERT INTO rita_draw_rule (id,code,topic,kind,subject,value,unit,cond,system,standard) VALUES (?,'series.x','dimension','value','x',?,'mm','','ESKD',?)", [$id,$v,$std]);
   $p = $e->pick('series.x', []); return [$p['value'], $p['merged'] ?? [], $p['conflict']];
 })(),
 'alt' => (function () use ($m, $e) {
   // Взаимоисключающие варианты шага (П-149): действует тот, чьё условие выполнено; противоречие — только если действуют оба.
   foreach ([['v-1','alt.a','fit=a'],['v-2','alt.b','fit=b'],['v-3','alt.c','']] as [$id,$c,$cond])
     $m->exec("INSERT INTO rita_draw_rule (id,code,topic,kind,subject,value,unit,cond,system,standard) VALUES (?,?,'dimension','value','x','1','mm',?,'ESKD','ГОСТ 1')", [$id,$c,$cond]);
   $m->exec("INSERT INTO rita_draw_rule (id,code,topic,kind,subject,cond,action,proc,step,needs,system,standard) VALUES ('v-s','','dimension','step','x','','шаг','altproc',1,'alt.a alt.b','BOTH','ГОСТ 1')");
   $m->exec("INSERT INTO rita_rule_link (id,from_code,relation,to_code,cond) VALUES ('lv1','alt.a','conflicts','alt.b','')");
   $one = $e->route('altproc', ['fit'=>'a']);
   $m->exec("UPDATE rita_draw_rule SET cond = '' WHERE id = 'v-2'");
   $both = $e->route('altproc', ['fit'=>'a']);
   // Код с другим разделителем (П-150): «alt_c» найдёт «alt.c».
   return [$one['ready'], count($one['missing']), $both['ready'], count($both['conflicts']), $e->pick('alt_c', [])['value'] ?? null];
 })(),
 'checks' => [$e->check('font.size', '3.5', [])['verdict'], $e->check('font.size', '4', [])['verdict'], $e->check('dimension.gap', '8', [])['verdict'], $e->check('нет.такого', '1', [])['verdict']],
]);`;

test('правила чертежа: выбор по положению дел и порядок операций', { skip: !hasPhp && 'нет php с pdo_sqlite', timeout: 120000 }, () => {
  const r = JSON.parse(execFileSync('php', ['-d', 'memory_limit=1G', '-r', code], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off' } }));
  assert.equal(r.general, '10', 'без условий — общее значение');
  assert.equal(r.special, '7', 'частное условие сильнее общего');
  assert.equal(r.scaleUp, '10', 'масштаб сравнивается числом: 2:1 не меньше 1:1');
  assert.equal(r.iso, '8', 'своя система');
  assert.equal(r.none, null);
  assert.deepEqual(r.plate, ['t-4', 't-6'], 'шаг для другой детали не входит в план');
  assert.deepEqual(r.shaft, ['t-4', 't-5', 't-6']);
  assert.equal(r.bad, null, 'неразборчивое условие отвергается');
  assert.deepEqual(r.procs, ['auto']);
  assert.equal(r.unverified, false, 'ответ говорит, что строка не сверена');
  assert.deepEqual(r.alt, [true, 0, false, 1, '1'], 'вариант по условию — путь готов; действуют оба — противоречие; двойник по разделителю найден');
  assert.deepEqual(r.series, ['16;18;20;100;110;120', ['s-2'], ['s-3']], 'ряд одного стандарта продолжается за края лучшего, внутри — сетка лучшего (П-35), ряд другого стандарта — противоречие');
  assert.equal(r.routeOk.ready, true, 'все правила есть — путь готов');
  assert.equal(r.routeOk.steps[0].values['dimension.offset'].value, '10', 'шаг получает значение из базы');
  assert.deepEqual(r.routeOk.unverified, ['t-1'], 'путь перечисляет несверенные правила');
  assert.equal(r.routeBad.ready, false, 'нет правила — путь заблокирован');
  assert.deepEqual(r.routeBad.missing, ['view.unknown']);
  assert.equal(r.routeNone, false, 'нет алгоритма — делать нечего');
  assert.deepEqual(r.links.a4, ['a.b', 'c.d'], 'связь тянет нужное правило');
  assert.deepEqual(r.links.a3, ['a.b', 'c.d', 'e.f'], 'связь действует по контексту');
  assert.deepEqual(r.links.over, ['g.h', 'c.d'], 'заменённое правило уходит');
  assert.equal(r.links.conf, 1, 'несовместимые правила названы');
  assert.deepEqual(r.checks, ['ok', 'wrong', 'ok', 'no_rule'], 'значение судится по базе; вне базы — неверно');
});
