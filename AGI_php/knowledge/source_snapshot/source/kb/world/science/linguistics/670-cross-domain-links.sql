-- Языкознание, задача 670: перекрёстные связи с общей картиной мира.
-- Метка строк — source = 'world:linguistics/670'.

DELETE FROM rita_relation WHERE source = 'world:linguistics/670';
DELETE FROM rita_domain_member WHERE source = 'world:linguistics/670';

REPLACE INTO rita_relation (subj, rel, obj, qty, n, status, source, rev) VALUES
  ('obj:dictionary_linguistic', 'is_a', 'obj:book', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:dictionary_linguistic', 'is_a', 'obj:text', NULL, 3, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:dictionary_linguistic', 'is_a', 'obj:artifact', NULL, 4, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:corpus_linguistic', 'is_a', 'obj:text', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:interlinear_gloss_linguistic', 'is_a', 'obj:text', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:transcription_linguistic', 'is_a', 'obj:text', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:phonetic_transcription_linguistic', 'is_a', 'obj:text', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:speech_sound', 'is_a', 'obj:sound', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:language_documentation_method_linguistic', 'is_a', 'obj:method', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:language_survey_linguistic', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:language_planning_linguistic', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:language_revitalization_linguistic', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:language_assessment_linguistic', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:language_production_linguistic', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:language_comprehension_linguistic', 'is_a', 'obj:activity', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:terminology_linguistic', 'is_a', 'obj:science', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:conversation_linguistic', 'is_a', 'obj:communication', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:speech_community_linguistic', 'is_a', 'obj:society', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:language_contact_linguistic', 'is_a', 'obj:phenomenon', NULL, 2, 'kb', 'world:linguistics/670', 'kb'),
  ('obj:semantic_shift_linguistic', 'is_a', 'obj:phenomenon', NULL, 2, 'kb', 'world:linguistics/670', 'kb');

REPLACE INTO rita_domain_member (domain, concept, source) VALUES
  ('dom:science.linguistics', 'obj:dictionary_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:corpus_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:interlinear_gloss_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:transcription_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:phonetic_transcription_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:speech_sound', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:language_documentation_method_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:language_survey_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:language_planning_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:language_revitalization_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:language_assessment_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:language_production_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:language_comprehension_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:terminology_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:conversation_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:speech_community_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:language_contact_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:semantic_shift_linguistic', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:book', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:text', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:artifact', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:sound', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:method', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:activity', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:science', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:communication', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:society', 'world:linguistics/670'),
  ('dom:science.linguistics', 'obj:phenomenon', 'world:linguistics/670');
