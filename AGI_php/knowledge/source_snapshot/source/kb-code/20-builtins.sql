-- Подписи общих операций; len и empty используются как свойства.
REPLACE INTO rcx_builtin_member (owner_type, name, signature) VALUES
('list','push','(T)->void'), ('map','get','(K)->opt<V>'),
('map','has','(K)->bool'), ('map','del','(K)->bool'),
('list','len','()->i32'),('list','empty','()->bool'),('list','get','(i32)->T'),('list','set','(i32,T)->void'),('list','clear','()->void'),('list','has','(T)->bool'),('list','index','(T)->i32'),('list','insert','(i32,T)->void'),('list','remove','(i32)->T'),
('set','len','()->i32'),('set','empty','()->bool'),('set','has','(T)->bool'),('set','add','(T)->bool'),('set','del','(T)->bool'),('set','clear','()->void'),
('map','len','()->i32'),('map','empty','()->bool'),('map','set','(K,V)->void'),('map','clear','()->void'),('map','keys','()->set<K>'),('map','values','()->list<V>'),
('str','len','()->i32'),('str','empty','()->bool'),('str','has','(str)->bool'),('str','starts','(str)->bool'),('str','ends','(str)->bool'),('str','index','(str)->i32'),('str','lower','()->str'),('str','upper','()->str'),('str','trim','()->str'),('str','replace','(str,str)->str'),('str','split','(str)->list<str>'),
('arr','len','()->i32'),('arr','empty','()->bool'),('arr','get','(i32)->T'),('arr','set','(i32,T)->void'),
('opt','has','()->bool'),('opt','empty','()->bool'),('opt','get','()->T'),('opt','or','(T)->T');
-- copy returns a shallow, independent collection; slice uses [start, end).
REPLACE INTO rcx_builtin_member (owner_type, name, signature) VALUES
('list','copy','()->list<T>'),('list','reverse','()->void'),('list','slice','(i32,i32)->list<T>'),('list','sort','()->void'),
('set','copy','()->set<T>'),('set','union','(set<T>)->set<T>'),('set','intersect','(set<T>)->set<T>'),('set','difference','(set<T>)->set<T>'),('set','subset','(set<T>)->bool'),
('map','copy','()->map<K,V>'),('map','has_value','(V)->bool'),
('str','slice','(i32,i32)->str'),('str','repeat','(i32)->str'),('str','concat','(str)->str'),
('arr','copy','()->arr<T,n>'),('arr','has','(T)->bool');
-- Математические функции имеют обычную семантику соответствующего языка.
REPLACE INTO rcx_builtin_type (name,arity,title_ru) VALUES
('i8',0,'Знаковое целое 8 бит'),('i16',0,'Знаковое целое 16 бит'),('i32',0,'Знаковое целое 32 бита'),('i64',0,'Знаковое целое 64 бита'),
('u8',0,'Беззнаковое целое 8 бит'),('u16',0,'Беззнаковое целое 16 бит'),('u32',0,'Беззнаковое целое 32 бита'),('u64',0,'Беззнаковое целое 64 бита'),
('f32',0,'Число с плавающей точкой 32 бита'),('f64',0,'Число с плавающей точкой 64 бита'),
('bool',0,'Логическое значение'),('char',0,'Символ'),('str',0,'Строка'),('byte',0,'Байт'),('void',0,'Нет значения'),('any',0,'Любой тип'),
('list',1,'Список'),('set',1,'Множество'),('map',2,'Словарь'),('opt',1,'Необязательное значение'),
('arr',2,'Массив фиксированной длины'),('tup',-1,'Кортеж'),('fn',2,'Функция'),('res',2,'Результат или ошибка'),
('fut',1,'Будущее значение'),('own',1,'Единственное владение'),('shr',1,'Общее владение'),('ptr',1,'Указатель без владения');
-- Сигнатуры универсальных функций; отсутствие шаблона языка означает, что генерация ещё не поддержана.
REPLACE INTO rcx_builtin_fn (name,signature,title_ru) VALUES
('print','(any)->void','Вывести значение'),('min','(T,T)->T','Минимум'),('max','(T,T)->T','Максимум'),
('abs','(number)->number','Абсолютная величина'),
('sqrt','(f64)->f64','Квадратный корень'),('floor','(f64)->f64','Округление вниз'),('ceil','(f64)->f64','Округление вверх'),('round','(f64)->f64','Округление'),('sin','(f64)->f64','Синус'),('cos','(f64)->f64','Косинус'),('tan','(f64)->f64','Тангенс'),('log','(f64)->f64','Натуральный логарифм'),('exp','(f64)->f64','Экспонента'),('pow','(f64,f64)->f64','Степень'),('atan2','(f64,f64)->f64','Арктангенс двух аргументов');
