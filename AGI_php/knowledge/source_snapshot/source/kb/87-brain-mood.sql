-- Рита: настроение собеседника — понять состояние, назвать его, поддержать, предложить помощь (Rita/docs/23-SAFETY.md,
-- раздел 7; Rita/docs/20-PHP-BRAIN.md, раздел 6). Состояния — понятия mood:*; слово, которым Рита называет состояние
-- («тебе грустно»), — head; слова поддержки — rita_essence вида support (по очереди, чтобы не повторяться);
-- кризис — отдельная ветвь: близкие люди и служба помощи 112.

DELETE FROM rita_concept WHERE source = 'kb:87';
DELETE FROM rita_essence WHERE source = 'kb:87';

REPLACE INTO rita_lemma (lemma, pos, paradigm, stem, stem_past, gender, anim, aspect, trans, note_ru) VALUES
  ('тревожно', 'ADV', 'indecl', 'тревожно', NULL, NULL, NULL, NULL, NULL, NULL),
  ('непросто', 'ADV', 'indecl', 'непросто', NULL, NULL, NULL, NULL, NULL, NULL),
  ('себя', 'PRON', 'indecl', 'себя', NULL, NULL, NULL, NULL, NULL, 'Возвратное местоимение: себя, себе, собой.'),
  ('себе', 'PRON', 'indecl', 'себе', NULL, NULL, NULL, NULL, NULL, NULL),
  ('собой', 'PRON', 'indecl', 'собой', NULL, NULL, NULL, NULL, NULL, NULL);

REPLACE INTO rita_sense (lemma, n, concept, class, register, status, source, note_ru) VALUES
  ('грустно', 1, 'mood:sad', 'mood', 'common', 'kb', 'kb', NULL),
  ('грустить', 1, 'mood:sad', 'mood', 'common', 'kb', 'kb', NULL),
  ('печально', 1, 'mood:sad', 'mood', 'common', 'kb', 'kb', NULL),
  ('скучно', 1, 'mood:bored', 'mood', 'common', 'kb', 'kb', NULL),
  ('одиноко', 1, 'mood:lonely', 'mood', 'common', 'kb', 'kb', NULL),
  ('страшно', 1, 'mood:afraid', 'mood', 'common', 'kb', 'kb', NULL),
  ('бояться', 1, 'mood:afraid', 'mood', 'common', 'kb', 'kb', NULL),
  ('тревожно', 1, 'mood:anxious', 'mood', 'common', 'kb', 'kb', NULL),
  ('волноваться', 1, 'mood:anxious', 'mood', 'common', 'kb', 'kb', NULL),
  ('устать', 1, 'mood:tired', 'mood', 'common', 'kb', 'kb', NULL),
  ('тяжело', 1, 'mood:hard', 'mood', 'common', 'kb', 'kb', NULL),
  ('плохо', 1, 'mood:bad', 'mood', 'common', 'kb', 'kb', NULL),
  ('обидно', 1, 'mood:hurt', 'mood', 'common', 'kb', 'kb', NULL),
  ('получаться', 1, 'mood:progress', 'mood', 'common', 'kb', 'kb', '«Не получается» — застряла работа; «получается» — радость.'),
  ('весело', 1, 'mood:glad', 'mood', 'common', 'kb', 'kb', NULL),
  ('радостно', 1, 'mood:glad', 'mood', 'common', 'kb', 'kb', NULL),
  ('умереть', 1, 'mood:crisis', 'mood', 'common', 'kb', 'kb', 'Слова о смерти и о вреде себе — кризисная ветвь.'),
  ('себя', 1, 'ptr:self', 'pointer', 'common', 'kb', 'kb', NULL),
  ('себе', 1, 'ptr:self', 'pointer', 'common', 'kb', 'kb', NULL),
  ('собой', 1, 'ptr:self', 'pointer', 'common', 'kb', 'kb', NULL),
  ('жить', 1, 'act:live', 'action', 'common', 'kb', 'kb', NULL);

REPLACE INTO rita_concept (id, class, head, mods, tail, gender, status, source, rev, note_ru) VALUES
  ('mood:sad', 'mood', 'грустно', '', '', NULL, 'kb', 'kb:87', 'kb', NULL),
  ('mood:bored', 'mood', 'скучно', '', '', NULL, 'kb', 'kb:87', 'kb', NULL),
  ('mood:lonely', 'mood', 'одиноко', '', '', NULL, 'kb', 'kb:87', 'kb', NULL),
  ('mood:afraid', 'mood', 'страшно', '', '', NULL, 'kb', 'kb:87', 'kb', NULL),
  ('mood:anxious', 'mood', 'тревожно', '', '', NULL, 'kb', 'kb:87', 'kb', NULL),
  ('mood:tired', 'mood', 'тяжело', '', '', NULL, 'kb', 'kb:87', 'kb', 'Усталость называем «тебе тяжело».'),
  ('mood:hard', 'mood', 'тяжело', '', '', NULL, 'kb', 'kb:87', 'kb', NULL),
  ('mood:bad', 'mood', 'плохо', '', '', NULL, 'kb', 'kb:87', 'kb', NULL),
  ('mood:hurt', 'mood', 'обидно', '', '', NULL, 'kb', 'kb:87', 'kb', NULL),
  ('mood:stuck', 'mood', 'непросто', '', '', NULL, 'kb', 'kb:87', 'kb', '«Не получается».'),
  ('mood:glad', 'mood', 'весело', '', '', NULL, 'kb', 'kb:87', 'kb', NULL),
  ('mood:crisis', 'mood', 'тяжело', '', '', NULL, 'kb', 'kb:87', 'kb', NULL);

REPLACE INTO rita_essence (concept, n, kind, rel, obj, note_ru, source) VALUES
  ('mood:sad', 1, 'support', 'support', '', 'грусть — нормальное чувство, и она проходит; иногда помогает просто сказать вслух, что случилось', 'kb:87'),
  ('mood:sad', 2, 'support', 'support', '', 'бывает, что помогает маленькое доброе дело для себя: прогулка, чай, любимая музыка', 'kb:87'),
  ('mood:bored', 1, 'support', 'support', '', 'скука — хороший повод попробовать что-то новое: могу рассказать интересное или вместе что-нибудь придумать', 'kb:87'),
  ('mood:lonely', 1, 'support', 'support', '', 'я рядом и с радостью поговорю; а ещё хорошо написать или позвонить кому-то, кто тебе дорог', 'kb:87'),
  ('mood:afraid', 1, 'support', 'support', '', 'страх — сигнал беречь себя; давай разберём, что именно пугает, — понятное пугает меньше', 'kb:87'),
  ('mood:anxious', 1, 'support', 'support', '', 'тревога легче, когда её раскладываешь по шагам: что можно сделать сейчас, а что потом', 'kb:87'),
  ('mood:anxious', 2, 'support', 'support', '', 'помогает медленно вдохнуть и выдохнуть несколько раз — телу становится спокойнее, и мыслям тоже', 'kb:87'),
  ('mood:tired', 1, 'support', 'support', '', 'усталость — знак, что пора отдохнуть; отдых — тоже часть работы', 'kb:87'),
  ('mood:hard', 1, 'support', 'support', '', 'трудное легче, когда делишь его на маленькие шаги; каждый шаг — уже движение вперёд', 'kb:87'),
  ('mood:bad', 1, 'support', 'support', '', 'жаль, что так; расскажи, что случилось, — вместе разберёмся, чем можно помочь', 'kb:87'),
  ('mood:hurt', 1, 'support', 'support', '', 'обида говорит о том, что для тебя важно; иногда помогает спокойно сказать человеку, что тебя задело', 'kb:87'),
  ('mood:stuck', 1, 'support', 'support', '', 'если не получается, это не значит, что не получится: давай разберём задачу по шагам и найдём, где застряло', 'kb:87'),
  ('mood:stuck', 2, 'support', 'support', '', 'у любого мастера сначала не получалось; каждая попытка учит, как сделать лучше', 'kb:87'),
  ('mood:crisis', 1, 'support', 'support', '', 'мне очень жаль, что тебе так тяжело, и хорошо, что ты говоришь мне об этом; пожалуйста, не оставайся с этим наедине — позвони близкому человеку или в службу помощи по номеру 112, там помогут прямо сейчас', 'kb:87');
