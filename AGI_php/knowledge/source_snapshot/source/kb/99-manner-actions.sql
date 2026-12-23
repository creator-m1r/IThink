-- Действие с образом действия (П-165): «думать молча», «читать вслух» — своё понятие действия, у которого mods — наречие
-- образа действия. RitaRoles::how выбирает его, когда в вопросе «как …?» есть это наречие (sit.manner), и рассказывает шаги.
DELETE FROM rita_sense WHERE source = 'kb:manner-actions';
REPLACE INTO rita_sense (lemma, n, concept, class, register, lang, status, source, note_ru) VALUES
  ('молча', 1, 'man:silently', 'manner', 'common', 'ru', 'kb', 'kb:manner-actions', 'без слов вслух'),
  ('вслух', 1, 'man:aloud', 'manner', 'common', 'ru', 'kb', 'kb:manner-actions', 'голосом, слышно другим');
DELETE FROM rita_concept WHERE source = 'kb:manner-actions';
REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('act:think_silently', 'action', 'думать', 'молча', '', NULL, 'kb', 'kb:manner-actions', 'kb', 'думать про себя, внутренней речью'),
  ('act:read_aloud', 'action', 'читать', 'вслух', '', NULL, 'kb', 'kb:manner-actions', 'kb', 'читать голосом, чтобы слышали');
DELETE FROM rita_relation WHERE source = 'kb:manner-actions';
REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('act:think_silently', 'is_a', 'act:think', NULL, 1, 'kb', 'kb:manner-actions', 'kb'),
  ('act:read_aloud', 'is_a', 'act:read', NULL, 1, 'kb', 'kb:manner-actions', 'kb');
DELETE FROM rita_essence WHERE source = 'kb:manner-actions';
REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('act:think_silently', 1, 'essential', 'is_a', 'act:think', 'думать про себя: мысли звучат внутренней речью, вслух ничего не произносишь', 'kb:manner-actions'),
  ('act:think_silently', 2, 'step', '', '', 'сомкни губы и проговаривай мысль про себя, не вслух', 'kb:manner-actions'),
  ('act:think_silently', 3, 'step', '', '', 'слушай свой внутренний голос — внутреннюю речь', 'kb:manner-actions'),
  ('act:think_silently', 4, 'step', '', '', 'записывай мысли или рисуй схему, когда они путаются', 'kb:manner-actions'),
  ('act:read_aloud', 1, 'essential', 'is_a', 'act:read', 'читать голосом, чтобы текст слышали другие', 'kb:manner-actions'),
  ('act:read_aloud', 2, 'step', '', '', 'возьми текст и сядь или встань прямо', 'kb:manner-actions'),
  ('act:read_aloud', 3, 'step', '', '', 'читай чётко, делай паузы на точках и запятых', 'kb:manner-actions');
