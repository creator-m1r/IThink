-- Дорожка p: фразы входа разговорного модуля разбора слова.
CREATE TABLE IF NOT EXISTS rita_ling_p_chat_rule (
  id VARCHAR(80) PRIMARY KEY,
  layer VARCHAR(20) NOT NULL,
  intent VARCHAR(20) NOT NULL,
  trigger TEXT NOT NULL,
  title TEXT NOT NULL,
  condition TEXT NOT NULL,
  effect TEXT NOT NULL,
  example TEXT NOT NULL,
  counter TEXT NOT NULL,
  source TEXT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'planned'
);

REPLACE INTO rita_ling_p_chat_rule
 (id,layer,intent,trigger,title,condition,effect,example,counter,source,status) VALUES
 ('word-phon','phon','phon','фонетический разбор:','фонетический разбор','есть фраза фонетического запроса и слово после двоеточия','вернуть транскрипцию, слоги, ударение и строки слоя p','фонетический разбор: ёжик','морфемный разбор: ёжик не выбирает фонетический маршрут','Аванесов, школьный фонетический разбор','ready'),
 ('word-morph','morph','morph','морфемный разбор:','морфемный разбор','есть фраза морфемного запроса и слово после двоеточия','вернуть корень, аффиксы, окончание и строку MRF','морфемный разбор: подоконник','фонетический разбор: подоконник не выбирает морфемный маршрут','Тихонов, морфемный словарь','ready'),
 ('word-composition','morph','composition','состав слова:','состав слова','есть фраза запроса состава и слово после двоеточия','вернуть полный код слоя p с MRF, DRV и NST при наличии данных','состав слова: учитель','разбор предложения: учитель не является запросом слоя p','Русская грамматика 1980, морфемика и словообразование','ready');
