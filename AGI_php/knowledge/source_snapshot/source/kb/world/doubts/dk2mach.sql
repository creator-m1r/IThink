-- Сомнения по динамике транспорта, source = 'world:dynamics/dk2mach/10'.
CREATE TABLE IF NOT EXISTS rita_doubt (
  id VARCHAR(60) PRIMARY KEY, kind VARCHAR(20) NOT NULL, subject TEXT NOT NULL,
  why TEXT NOT NULL, action VARCHAR(20) NOT NULL, now_at TEXT NOT NULL,
  layer TEXT, status VARCHAR(12) NOT NULL DEFAULT 'open', decision TEXT,
  found_by VARCHAR(40) NOT NULL, found_on VARCHAR(10) NOT NULL, source VARCHAR(80) NOT NULL
);
REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dk2mach:transport-parameters', 'data', 'масса, тяга, тормозная сила и сопротивление конкретных поездов, самолётов и велосипедов', 'в картине мира нет проверенных паспортных значений; типовые числа нельзя выдумывать и нельзя подставлять вместо данных конкретной машины', 'asked', 'сцены world:dynamics/dk2mach/10 получают величины через --set', 'process', 'open', NULL, 'dk2mach', '2026-11-03', 'world:dynamics/dk2mach/10');

REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dk2mach:lifting-parameters', 'data', 'масса груза, подъёмная сила, число ветвей полиспаста, плечи рычага и момент устойчивости крана', 'проверенных значений для конкретных машин, груза и схемы опоры нет; подстановка типовых чисел изменила бы исход сцены и нарушила запрет на выдумывание', 'asked', 'сцены world:dynamics/dk2mach/20 получают величины через --set; формулы подъёма и закона рычага записаны без численных мер', 'process', 'open', NULL, 'dk2mach', '2026-11-03', 'world:dynamics/dk2mach/20');

REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES
  ('d:dk2mach:mechanism-parameters', 'data', 'число зубьев, диаметры шкивов, скорости, моменты, расход воздуха, давление и площади пресса', 'в базе нет одного проверенного набора параметров конкретного механизма; типовые числа нельзя подставлять в сцену как свойства изделия', 'asked', 'сцены world:dynamics/dk2mach/30 получают величины через --set; правила и законы записаны без численных мер', 'process', 'open', NULL, 'dk2mach', '2026-11-03', 'world:dynamics/dk2mach/30'),
  ('d:dk2mach:mechanical-spring-concept', 'link', 'механическая пружина — obj:spring', 'адрес obj:spring уже занят понятием времени года, а отдельного понятия механической пружины в картине мира не найдено; связывать процесс с омонимом нельзя', 'asked', 'proc:spring_storage связан только со схемой накопления и не получает ошибочную связь concept; нужен владелец понятия в ветви техники', 'process', 'open', NULL, 'dk2mach', '2026-11-03', 'world:dynamics/dk2mach/30');
