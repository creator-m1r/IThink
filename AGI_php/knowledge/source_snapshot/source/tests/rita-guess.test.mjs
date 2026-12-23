// Слой оценки смысла новых слов: распределение вероятностей по понятиям и сортировка входящих.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { createKb } from '../../Rita/js/rita-kb.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { meaningDistribution, guessWord, rankUnknown, lexicalSimilarity, levenshtein, buildCooccurrence, evaluateGuesser, calibrateGuesser, proposalsFromUnknown } from '../../Rita/js/rita-guess.mjs';

const kb = () => createRita(loadSnapshot()).kb;

test('примитивы: расстояние правки и похожесть (без ложного префикса «под»)', () => {
  assert.equal(levenshtein('плита', 'плита'), 0);
  assert.ok(lexicalSimilarity('плита', 'плита') >= 1);
  assert.ok(lexicalSimilarity('плиты', 'плита') >= 0.8, 'основа «плит»');
  assert.equal(lexicalSimilarity('подушки', 'под'), 0, 'короткий предлог не цепляется за длинное слово');
});

test('известное слово и его форма → уверенно к своему смыслу', () => {
  const g = guessWord('плита', { kb: kb() });
  assert.equal(g.best.concept, 'part:плита');
  assert.ok(g.best.p >= 0.9);
  const g2 = guessWord('плиты', { kb: kb() });
  assert.equal(g2.best.concept, 'part:плита', 'падежная форма узнаётся по основе');
});

test('незнакомое слово со знакомой основой → распределение по близким смыслам', () => {
  const d = meaningDistribution('отверстиях', { kb: kb() });
  assert.equal(d[0].kind, 'cmd');
  assert.match(d[0].concept, /hole/);
  assert.ok(d[0].p > 0 && d[0].p < 1, d[0].p + ' — не 0 и не 1, есть неопределённость');
  const sum = d.reduce((a, x) => a + x.p, 0);
  assert.ok(sum <= 1.0001, 'распределение нормировано');
});

test('совсем незнакомое слово — честно «нет смысла», без выдумки', () => {
  assert.deepEqual(guessWord('подушки', { kb: kb() }).guesses, []);
  assert.deepEqual(guessWord('ъъъъ', { kb: kb() }).guesses, []);
});

test('контекст усиливает поддерживаемый смысл (совместная встречаемость из примеров)', () => {
  const k = createKb({ format: 'rita-kb/1', version: 't', tables: {
    lexeme: [
      { form: 'углам', concept: 'lay:corners', w: 3, mode: 'exact', lang: 'ru' },
      { form: 'отверстие', concept: 'cmd:hole', w: 3, mode: 'stem', lang: 'ru' },
    ],
    example: [{ text: 'отверстия по углам', expect: '' }],
  } });
  const noCtx = meaningDistribution('отверстие', { kb: k }).find((x) => x.concept === 'cmd:hole');
  const withCtx = meaningDistribution('отверстие', { kb: k, context: ['углам'] }).find((x) => x.concept === 'cmd:hole');
  assert.ok(noCtx && withCtx);
  assert.ok(withCtx.ctx > noCtx.ctx, 'соседнее «углам» усиливает смысл отверстия');
});

test('сортировка входящих: сначала те, чей смысл легче восстановить', () => {
  const ranked = rankUnknown(['ъъъъ', 'отверстиях', 'плиты'], { kb: kb() });
  assert.equal(ranked[0].word, 'плиты');
  assert.equal(ranked.at(-1).word, 'ъъъъ');
  assert.ok((ranked[0].best?.p ?? 0) >= (ranked.at(-1).best?.p ?? 0));
});

test('индекс совместной встречаемости строится один раз (кэш на kb)', () => {
  const k = kb();
  const co1 = buildCooccurrence(k);
  const co2 = buildCooccurrence(k);
  assert.equal(co1, co2);
});

test('Рита предлагает вероятный смысл незнакомого слова в отчёте «что не поняла»', async () => {
  const { gapReport } = await import('../../Rita/js/rita.mjs');
  const r1 = createRita(loadSnapshot());
  const rep = gapReport({ unknown: ['плиты'], commands: [], reasons: ['нет команд построения'] }, r1.kb);
  assert.ok(rep.gaps.guesses.some((g) => g.best?.concept === 'part:плита'), JSON.stringify(rep.gaps.guesses));
  assert.ok(rep.instructions.some((l) => /Возможно, они означают/.test(l)));
  assert.equal(typeof r1.meaning?.guess, 'function', 'слой доступен через фасад');
});

test('метрика слоя (leave-one-out) держится выше честного порога', () => {
  const e = evaluateGuesser(kb(), { sample: 200 });
  assert.ok(e.total > 40, `total ${e.total}`);
  assert.ok(e.topK >= 0.45, `top3 ${e.topK}`);
  assert.ok(e.siblings.total > 15, `siblings ${e.siblings.total}`);
  assert.ok(e.siblings.top1 >= 0.45, `sibling top1 ${e.siblings.top1}`);
  assert.ok(e.siblings.topK >= 0.65, `sibling topK ${e.siblings.topK}`);
});

test('предложение обучения из догадки: незнакомое+уверенно → учить, известное/слабое → нет', async () => {
  const { learningProposal, applyLearningProposal } = await import('../../Rita/js/rita-guess.mjs');
  const { gapReport } = await import('../../Rita/js/rita.mjs');
  const { stem: st } = await import('../../Rita/js/rita-text.mjs');
  const k = createRita(loadSnapshot()).kb;
  const tok = (w) => ({ form: w, stem: st(w) });
  assert.equal(k.lookup(tok('основа')).length, 0, 'до обучения слово незнакомо');
  const prop = learningProposal('основа', { kb: k });
  assert.ok(prop && prop.concept === 'part:основание', JSON.stringify(prop));
  assert.ok(prop.p > 0 && prop.p < 1);
  assert.equal(learningProposal('плита', { kb: k }), null, 'известное слово не предлагается');
  assert.equal(learningProposal('подушки', { kb: k }), null, 'слабая догадка не предлагается');
  assert.equal(applyLearningProposal(k, prop), true);
  assert.ok(k.lookup(tok('основа')).some((e) => e.concept === 'part:основание'), 'после подтверждения слово выучено');
  // отчёт «что не поняла» содержит предложение обучения
  const rep = gapReport({ unknown: ['основа'], commands: [], reasons: ['нет команд построения'] }, createRita(loadSnapshot()).kb);
  assert.ok((rep.gaps.learning ?? []).some((p) => p.concept === 'part:основание'));
  assert.ok(rep.instructions.some((l) => /Могу выучить/.test(l)));
});

test('калибровка: текущие веса близки к лучшей сетке (контроль, а не подгонка)', () => {
  const { best, current } = calibrateGuesser(kb(), { sample: 120 });
  const cur = current.siblings.top1 + current.siblings.topK + current.topK;
  assert.ok(best && best.weights);
  assert.ok(best.score - cur < 0.2, `текущие ${cur.toFixed(3)} vs лучшие ${best.score.toFixed(3)} — не должны сильно отставать`);
});

test('предложения обучения из журнала: частота × вероятность, известное/шум отброшено', () => {
  const k = createKb({ format: 'rita-kb/1', version: 't', tables: { lexeme: [{ form: 'плита', concept: 'part:плита', w: 1, mode: 'stem', lang: 'ru' }] } });
  const props = proposalsFromUnknown(['плитта', 'плитта', 'плита', 'ъъъъ'], { kb: k, minP: 0.4 });
  assert.equal(props.length, 1, JSON.stringify(props));
  assert.equal(props[0].word, 'плитта');
  assert.equal(props[0].concept, 'part:плита');
  assert.equal(props[0].count, 2, 'частота учтена');
  assert.ok(!props.some((p) => p.word === 'плита'), 'известное слово не предлагается');
  assert.ok(!props.some((p) => p.word === 'ъъъъ'), 'шум без догадки не предлагается');
});
