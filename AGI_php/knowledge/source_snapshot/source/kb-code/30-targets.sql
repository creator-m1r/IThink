-- Целевые языки первого этапа; остальные зарезервированы для будущих генераторов.
REPLACE INTO rcx_target (lang, version, extensions, ready) VALUES
('java','17','.java',1), ('kt','1.9','.kt',0), ('cs','12','.cs',0),
('ts','5','.ts',1), ('js','ES2022','.js',0), ('py','3.11','.py',1),
('cpp','20','.h,.cc,.hpp,.cpp',1), ('c','C11','.c,.h',0), ('go','1.22','.go',0),
('php','8.3','.php',1), ('rs','2021','.rs',0);

-- PHP 8.3: генератор emit-php.mjs (классы, записи, перечисления, методы).
REPLACE INTO rcx_target_feature (lang,feature,support) VALUES
('php','generics','n'),('php','overload','n'),('php','default_args','y'),('php','multiple_inheritance','n'),
('php','default_interface','y'),('php','exceptions','y'),('php','records','e'),('php','operators','n'),
('php','async','n'),('php','destructor','y');
