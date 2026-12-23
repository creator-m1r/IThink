-- Начальный набор запрещённых имён; расширение полных списков остаётся задачей Ш0.
REPLACE INTO rcx_reserved (lang,word,category) VALUES
('java','class','keyword'),('java','interface','keyword'),('java','int','keyword'),('java','default','keyword'),('java','return','keyword'),
('cpp','class','keyword'),('cpp','int','keyword'),('cpp','delete','keyword'),('cpp','template','keyword'),('cpp','namespace','keyword'),
('ts','class','keyword'),('ts','interface','keyword'),('ts','default','keyword'),('ts','function','keyword'),('ts','return','keyword'),
('js','class','keyword'),('js','default','keyword'),('js','function','keyword'),('js','return','keyword'),('js','const','keyword'),
('py','class','keyword'),('py','def','keyword'),('py','return','keyword'),('py','async','keyword'),('py','None','keyword'),
('py','sum','builtin'),('py','list','builtin'),('py','id','builtin'),('py','type','builtin'),
('cs','class','keyword'),('cs','int','keyword'),('cs','namespace','keyword'),('cs','return','keyword'),('cs','default','keyword'),
('go','func','keyword'),('go','package','keyword'),('go','type','keyword'),('go','return','keyword'),('go','interface','keyword'),
('php','class','keyword'),('php','function','keyword'),('php','namespace','keyword'),('php','return','keyword'),('php','default','keyword'),
('kt','class','keyword'),('kt','fun','keyword'),('kt','interface','keyword'),('kt','return','keyword'),('kt','object','keyword');
