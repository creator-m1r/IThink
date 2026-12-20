-- SOURCE TRANSCRIPTION from creator-m1r/mir_web:Rita/kb/35-science-people.sql
-- Source blob: a399cf6acabbc00d5c980ab96eace5beb3dba893
-- Source data preserved; factual claims remain UNASSESSED pending independent review.
-- Reference-only: requires Rita's rita_entity/rita_fact/rita_link schema; do not execute in IThink.

REPLACE INTO rita_entity (id, kind, title_ru) VALUES
('physics','field','Физика'),('chemistry','field','Химия'),('biology','field','Биология'),('astronomy','field','Астрономия'),('medicine','field','Медицина'),
('newton','scientist','Исаак Ньютон'),('einstein','scientist','Альберт Эйнштейн'),('galileo','scientist','Галилео Галилей'),
('copernicus','scientist','Николай Коперник'),('darwin','scientist','Чарльз Дарвин'),('mendeleev','scientist','Дмитрий Менделеев'),
('lomonosov','scientist','Михаил Ломоносов'),('curie','scientist','Мария Кюри'),('tesla','scientist','Никола Тесла'),
('pasteur','scientist','Луи Пастер'),('faraday','scientist','Майкл Фарадей'),('bohr','scientist','Нильс Бор'),
('planck','scientist','Макс Планк'),('mendel','scientist','Грегор Мендель'),('rutherford','scientist','Эрнест Резерфорд'),
('fleming','scientist','Александр Флеминг'),('maxwell','scientist','Джеймс Клерк Максвелл'),('kepler','scientist','Иоганн Кеплер'),
('lovelace','scientist','Ада Лавлейс'),('hubble','scientist','Эдвин Хаббл'),('becquerel','scientist','Анри Беккерель'),
('gravity_law','discovery','Закон всемирного тяготения'),('relativity','discovery','Специальная теория относительности'),
('periodic_law','discovery','Периодический закон'),('evolution_selection','discovery','Эволюция путём естественного отбора'),
('heliocentrism','discovery','Гелиоцентрическая система Коперника'),('jupiter_moons','discovery','Спутники Юпитера'),
('radium','discovery','Радий'),('induction','discovery','Электромагнитная индукция'),
('bohr_atom','discovery','Модель атома Бора'),('energy_quanta','discovery','Гипотеза квантов энергии'),
('inheritance_laws','discovery','Законы наследственности Менделя'),('atomic_nucleus','discovery','Атомное ядро'),
('penicillin','discovery','Пенициллин'),('electromagnetic_theory','discovery','Электромагнитная теория света'),
('planetary_motion','discovery','Законы движения планет Кеплера'),('hubble_law','discovery','Закон Хаббла'),
('radioactivity','discovery','Естественная радиоактивность'),('pasteurization','discovery','Пастеризация'),
('induction_motor','discovery','Асинхронный двигатель Теслы'),('venus_atmosphere','discovery','Атмосфера Венеры'),
('bernoulli_program','discovery','Алгоритм Лавлейс для чисел Бернулли');

REPLACE INTO rita_fact (id, subject, predicate, object) VALUES
('newton_field','newton','field','физика'),('einstein_field','einstein','field','физика'),('galileo_field','galileo','field','астрономия'),('darwin_field','darwin','field','биология'),('curie_field','curie','field','химия'),
('copernicus_born','copernicus','born','1473'),('copernicus_died','copernicus','died','1543'),('copernicus_country','copernicus','country','Польша'),('copernicus_field','copernicus','field','астрономия'),
('mendeleev_born','mendeleev','born','1834'),('mendeleev_died','mendeleev','died','1907'),('mendeleev_country','mendeleev','country','Россия'),('mendeleev_field','mendeleev','field','химия'),
('lomonosov_born','lomonosov','born','1711'),('lomonosov_died','lomonosov','died','1765'),('lomonosov_country','lomonosov','country','Россия'),('lomonosov_field','lomonosov','field','астрономия'),
('tesla_born','tesla','born','1856'),('tesla_died','tesla','died','1943'),('tesla_country','tesla','country','США'),('tesla_field','tesla','field','физика'),
('pasteur_born','pasteur','born','1822'),('pasteur_died','pasteur','died','1895'),('pasteur_country','pasteur','country','Франция'),('pasteur_field','pasteur','field','биология'),
('faraday_born','faraday','born','1791'),('faraday_died','faraday','died','1867'),('faraday_country','faraday','country','Великобритания'),('faraday_field','faraday','field','физика'),
('bohr_born','bohr','born','1885'),('bohr_died','bohr','died','1962'),('bohr_country','bohr','country','Дания'),('bohr_field','bohr','field','физика'),
('planck_born','planck','born','1858'),('planck_died','planck','died','1947'),('planck_country','planck','country','Германия'),('planck_field','planck','field','физика'),
('mendel_born','mendel','born','1822'),('mendel_died','mendel','died','1884'),('mendel_country','mendel','country','Австрия'),('mendel_field','mendel','field','биология'),
('rutherford_born','rutherford','born','1871'),('rutherford_died','rutherford','died','1937'),('rutherford_country','rutherford','country','Новая Зеландия'),('rutherford_field','rutherford','field','физика'),
('fleming_born','fleming','born','1881'),('fleming_died','fleming','died','1955'),('fleming_country','fleming','country','Великобритания'),('fleming_field','fleming','field','медицина'),
('maxwell_born','maxwell','born','1831'),('maxwell_died','maxwell','died','1879'),('maxwell_country','maxwell','country','Великобритания'),('maxwell_field','maxwell','field','физика'),
('kepler_born','kepler','born','1571'),('kepler_died','kepler','died','1630'),('kepler_country','kepler','country','Германия'),('kepler_field','kepler','field','астрономия'),
('lovelace_born','lovelace','born','1815'),('lovelace_died','lovelace','died','1852'),('lovelace_country','lovelace','country','Великобритания'),('lovelace_field','lovelace','field','математика'),
('hubble_born','hubble','born','1889'),('hubble_died','hubble','died','1953'),('hubble_country','hubble','country','США'),('hubble_field','hubble','field','астрономия'),
('becquerel_born','becquerel','born','1852'),('becquerel_died','becquerel','died','1908'),('becquerel_country','becquerel','country','Франция'),('becquerel_field','becquerel','field','физика'),
('gravity_law_year','gravity_law','year','1687'),('relativity_year','relativity','year','1905'),('periodic_law_year','periodic_law','year','1869'),('evolution_selection_year','evolution_selection','year','1859'),
('heliocentrism_year','heliocentrism','year','1543'),('jupiter_moons_year','jupiter_moons','year','1610'),('radium_year','radium','year','1898'),('induction_year','induction','year','1831'),
('bohr_atom_year','bohr_atom','year','1913'),('energy_quanta_year','energy_quanta','year','1900'),('inheritance_laws_year','inheritance_laws','year','1866'),('atomic_nucleus_year','atomic_nucleus','year','1911'),
('penicillin_year','penicillin','year','1928'),('electromagnetic_theory_year','electromagnetic_theory','year','1865'),('planetary_motion_year','planetary_motion','year','1609'),('hubble_law_year','hubble_law','year','1929'),
('radioactivity_year','radioactivity','year','1896'),('pasteurization_year','pasteurization','year','1864'),('induction_motor_year','induction_motor','year','1888'),('venus_atmosphere_year','venus_atmosphere','year','1761'),('bernoulli_program_year','bernoulli_program','year','1843');

REPLACE INTO rita_entity (id, kind, title_ru) VALUES ('mathematics','field','Математика');
REPLACE INTO rita_link (from_id, to_id, rel) VALUES
('newton','gravity_law','discovered'),('einstein','relativity','discovered'),('mendeleev','periodic_law','discovered'),('darwin','evolution_selection','discovered'),
('copernicus','heliocentrism','discovered'),('galileo','jupiter_moons','discovered'),('curie','radium','discovered'),('faraday','induction','discovered'),
('bohr','bohr_atom','discovered'),('planck','energy_quanta','discovered'),('mendel','inheritance_laws','discovered'),('rutherford','atomic_nucleus','discovered'),
('fleming','penicillin','discovered'),('maxwell','electromagnetic_theory','discovered'),('kepler','planetary_motion','discovered'),('hubble','hubble_law','discovered'),
('becquerel','radioactivity','discovered'),('pasteur','pasteurization','discovered'),('tesla','induction_motor','discovered'),('lomonosov','venus_atmosphere','discovered'),('lovelace','bernoulli_program','discovered'),
('newton','physics','field'),('einstein','physics','field'),('galileo','astronomy','field'),('copernicus','astronomy','field'),('darwin','biology','field'),('mendeleev','chemistry','field'),
('lomonosov','astronomy','field'),('curie','chemistry','field'),('tesla','physics','field'),('pasteur','biology','field'),('faraday','physics','field'),('bohr','physics','field'),
('planck','physics','field'),('mendel','biology','field'),('rutherford','physics','field'),('fleming','medicine','field'),('maxwell','physics','field'),('kepler','astronomy','field'),
('lovelace','mathematics','field'),('hubble','astronomy','field'),('becquerel','physics','field'),
('gravity_law','physics','field'),('relativity','physics','field'),('periodic_law','chemistry','field'),('evolution_selection','biology','field'),('heliocentrism','astronomy','field'),
('jupiter_moons','astronomy','field'),('radium','chemistry','field'),('induction','physics','field'),('bohr_atom','physics','field'),('energy_quanta','physics','field'),
('inheritance_laws','biology','field'),('atomic_nucleus','physics','field'),('penicillin','medicine','field'),('electromagnetic_theory','physics','field'),('planetary_motion','astronomy','field'),
('hubble_law','astronomy','field'),('radioactivity','physics','field'),('pasteurization','biology','field'),('induction_motor','physics','field'),('venus_atmosphere','astronomy','field'),('bernoulli_program','mathematics','field');
