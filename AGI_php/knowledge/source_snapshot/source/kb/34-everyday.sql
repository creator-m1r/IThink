-- Профессии, транспорт, продукты, части дома и инструменты.
REPLACE INTO rita_entity (id, kind, title_ru) VALUES
('doctor','profession','Врач'),('teacher','profession','Учитель'),('cook','profession','Повар'),
('driver','profession','Водитель'),('builder','profession','Строитель'),('engineer','profession','Инженер'),
('programmer','profession','Программист'),('lawyer','profession','Юрист'),('electrician','profession','Электрик'),
('welder','profession','Сварщик'),('carpenter','profession','Плотник'),('plumber','profession','Сантехник'),
('mechanic','profession','Механик'),('farmer','profession','Фермер'),('baker','profession','Пекарь'),
('dentist','profession','Стоматолог'),('nurse','profession','Медсестра'),('pilot','profession','Пилот'),
('firefighter','profession','Пожарный'),('tailor','profession','Портной'),('painter','profession','Маляр'),
('car','vehicle','Автомобиль'),('bus','vehicle','Автобус'),('train','vehicle','Поезд'),
('airplane','vehicle','Самолёт'),('ship','vehicle','Корабль'),('bicycle','vehicle','Велосипед'),
('tram','vehicle','Трамвай'),('motorcycle','vehicle','Мотоцикл'),('truck','vehicle','Грузовик'),
('helicopter','vehicle','Вертолёт'),('boat','vehicle','Лодка'),('submarine','vehicle','Подводная лодка'),
('bread','food','Хлеб'),('milk','food','Молоко'),('apple','food','Яблоко'),('meat','food','Мясо'),
('fish_food','food','Рыба'),('vegetables','food','Овощи'),('cheese','food','Сыр'),('egg','food','Яйцо'),
('rice','food','Рис'),('potato','food','Картофель'),('carrot','food','Морковь'),('tomato','food','Помидор'),
('banana','food','Банан'),('butter','food','Сливочное масло'),('yogurt','food','Йогурт'),
('kitchen','house_part','Кухня'),('bedroom','house_part','Спальня'),('bathroom','house_part','Ванная'),
('roof','house_part','Крыша'),('foundation','house_part','Фундамент'),('living_room','house_part','Гостиная'),
('hallway','house_part','Прихожая'),('basement','house_part','Подвал'),('attic','house_part','Чердак'),
('wall','house_part','Стена'),('floor','house_part','Пол'),
('hammer','tool','Молоток'),('screwdriver','tool','Отвёртка'),('saw','tool','Пила'),('wrench','tool','Гаечный ключ'),
('drill','tool','Дрель'),('stethoscope','tool','Стетоскоп'),('pliers','tool','Плоскогубцы'),
('shovel','tool','Лопата'),('trowel','tool','Мастерок'),('needle','tool','Игла'),('brush','tool','Кисть'),
('multimeter','tool','Мультиметр'),('welding_torch','tool','Сварочная горелка'),('knife','tool','Нож'),
('tools','category','Инструменты'),('house','building','Дом'),
('land_transport','vehicle_type','Наземный транспорт'),('air_transport','vehicle_type','Воздушный транспорт'),
('water_transport','vehicle_type','Водный транспорт');

REPLACE INTO rita_fact (id, subject, predicate, object) VALUES
('doctor_place','doctor','place','больница'),('teacher_place','teacher','place','школа'),
('cook_place','cook','place','ресторан'),('driver_place','driver','place','транспортное предприятие'),
('builder_place','builder','place','стройка'),('engineer_place','engineer','place','проектное бюро'),
('programmer_place','programmer','place','офис'),('lawyer_place','lawyer','place','юридическая фирма'),
('electrician_place','electrician','place','строительная площадка'),('welder_place','welder','place','завод'),
('carpenter_place','carpenter','place','мастерская'),('plumber_place','plumber','place','жилой дом'),
('mechanic_place','mechanic','place','автосервис'),('farmer_place','farmer','place','ферма'),
('baker_place','baker','place','пекарня'),('dentist_place','dentist','place','стоматология'),
('nurse_place','nurse','place','больница'),('pilot_place','pilot','place','аэропорт'),
('firefighter_place','firefighter','place','пожарная часть'),('tailor_place','tailor','place','ателье'),
('painter_place','painter','place','стройка'),
('car_type','car','type','наземный'),('bus_type','bus','type','наземный'),('train_type','train','type','наземный'),
('airplane_type','airplane','type','воздушный'),('ship_type','ship','type','водный'),
('bicycle_type','bicycle','type','наземный'),('tram_type','tram','type','наземный'),
('motorcycle_type','motorcycle','type','наземный'),('truck_type','truck','type','наземный'),
('helicopter_type','helicopter','type','воздушный'),('boat_type','boat','type','водный'),
('submarine_type','submarine','type','водный'),
('bread_category','bread','category','хлебобулочные изделия'),('milk_category','milk','category','молочные продукты'),
('apple_category','apple','category','фрукты'),('meat_category','meat','category','мясные продукты'),
('fish_food_category','fish_food','category','рыба и морепродукты'),('vegetables_category','vegetables','category','овощи'),
('cheese_category','cheese','category','молочные продукты'),('egg_category','egg','category','яйца'),
('rice_category','rice','category','крупы'),('potato_category','potato','category','овощи'),
('carrot_category','carrot','category','овощи'),('tomato_category','tomato','category','овощи'),
('banana_category','banana','category','фрукты'),('butter_category','butter','category','молочные продукты'),
('yogurt_category','yogurt','category','молочные продукты');

REPLACE INTO rita_link (from_id, to_id, rel) VALUES
('doctor','stethoscope','uses'),('nurse','stethoscope','uses'),('cook','knife','uses'),
('builder','trowel','uses'),('electrician','multimeter','uses'),('welder','welding_torch','uses'),
('carpenter','saw','uses'),('plumber','wrench','uses'),('mechanic','wrench','uses'),
('farmer','shovel','uses'),('tailor','needle','uses'),('painter','brush','uses'),
('car','land_transport','part_of'),('bus','land_transport','part_of'),('train','land_transport','part_of'),
('bicycle','land_transport','part_of'),('tram','land_transport','part_of'),('motorcycle','land_transport','part_of'),
('truck','land_transport','part_of'),('airplane','air_transport','part_of'),('helicopter','air_transport','part_of'),
('ship','water_transport','part_of'),('boat','water_transport','part_of'),('submarine','water_transport','part_of'),
('hammer','tools','part_of'),('screwdriver','tools','part_of'),('saw','tools','part_of'),
('wrench','tools','part_of'),('drill','tools','part_of'),('stethoscope','tools','part_of'),
('pliers','tools','part_of'),('shovel','tools','part_of'),('trowel','tools','part_of'),
('needle','tools','part_of'),('brush','tools','part_of'),('multimeter','tools','part_of'),
('welding_torch','tools','part_of'),('knife','tools','part_of');

-- Комнаты находятся в доме, конструктивные элементы также входят в его состав.
REPLACE INTO rita_link (from_id, to_id, rel)
SELECT id, 'house', 'located_in' FROM rita_entity WHERE kind = 'house_part';
REPLACE INTO rita_link (from_id, to_id, rel)
SELECT id, 'house', 'part_of' FROM rita_entity WHERE kind = 'house_part';
