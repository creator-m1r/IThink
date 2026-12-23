-- Матрица из 06-CODEGEN §7: y — есть, e — эмуляция, n — нет.
REPLACE INTO rcx_target_feature (lang,feature,support) VALUES
('java','generics','y'),('cpp','generics','y'),('ts','generics','y'),('py','generics','y'),('cs','generics','y'),('go','generics','y'),('c','generics','n'),
('java','overload','y'),('cpp','overload','y'),('ts','overload','e'),('py','overload','n'),('cs','overload','y'),('go','overload','n'),('c','overload','n'),
('java','default_args','e'),('cpp','default_args','y'),('ts','default_args','y'),('py','default_args','y'),('cs','default_args','y'),('go','default_args','n'),('c','default_args','n'),
('java','multiple_inheritance','n'),('cpp','multiple_inheritance','y'),('ts','multiple_inheritance','n'),('py','multiple_inheritance','y'),('cs','multiple_inheritance','n'),('go','multiple_inheritance','n'),('c','multiple_inheritance','n'),
('java','default_interface','y'),('cpp','default_interface','e'),('ts','default_interface','e'),('py','default_interface','e'),('cs','default_interface','y'),('go','default_interface','n'),('c','default_interface','n'),
('java','exceptions','y'),('cpp','exceptions','y'),('ts','exceptions','y'),('py','exceptions','y'),('cs','exceptions','y'),('go','exceptions','e'),('c','exceptions','n'),
('java','records','y'),('cpp','records','y'),('ts','records','e'),('py','records','y'),('cs','records','y'),('go','records','e'),('c','records','e'),
('java','operators','n'),('cpp','operators','y'),('ts','operators','n'),('py','operators','y'),('cs','operators','y'),('go','operators','n'),('c','operators','n'),
('java','async','e'),('cpp','async','e'),('ts','async','y'),('py','async','y'),('cs','async','y'),('go','async','e'),('c','async','n'),
('java','destructor','e'),('cpp','destructor','y'),('ts','destructor','n'),('py','destructor','e'),('cs','destructor','e'),('go','destructor','n'),('c','destructor','n');
