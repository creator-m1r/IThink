// Рита в Telegram (D-313r, Rita/docs/67-SOCIAL.md): решение по черновику — ответить, промолчать или позвать владельца.
// Запуск: node --test Rita/tests/rita-telegram.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { decide } from '../tools/telegram/decide.mjs';

const ok = { act: 'share', draft: 'Ого, это интересно!', flags: [], triage: { bot: 0 } };
const now = 1_000_000_000;

test('Telegram: Рита отвечает сама, молчит или зовёт владельца', () => {
  const s = decide(ok, {}, {}, now);
  assert.equal(s.action, 'send');
  assert.ok(s.delayMs >= 20_000, 'человеческий темп: пауза перед ответом');
  assert.equal(decide({ ...ok, triage: { bot: 1 } }, {}, {}, now).action, 'silent', 'бот или мошенник — молчать');
  assert.equal(decide(ok, { ownerAt: now - 3600_000 }, {}, now).action, 'silent', 'владелец ведёт чат сам — Рита уступает');
  assert.equal(decide(ok, { ownerAt: now - 13 * 3600_000 }, {}, now).action, 'send', 'через 12 часов — снова Рита');
  assert.equal(decide({ ...ok, draft: '', flags: ['встреча — решаешь ты'] }, {}, {}, now).action, 'owner', 'встреча — владельцу');
  assert.equal(decide({ ...ok, flags: ['вопрос о тебе'] }, {}, {}, now).action, 'owner', 'пометка — владельцу, даже с черновиком');
  assert.equal(decide(ok, { sentHour: 20 }, {}, now).action, 'owner', 'предел ответов за час');
});
