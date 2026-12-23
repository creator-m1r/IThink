-- Геометрия: входные размеры в метрах.
REPLACE INTO rita_formula (id, kind, name_ru, expr, vars, units) VALUES
('area_rect', 'math', 'Площадь прямоугольника', 'a*b', 'a,b', 'м,м'),
('area_square', 'math', 'Площадь квадрата', 'a^2', 'a', 'м'),
('area_circle', 'math', 'Площадь круга', 'pi*r^2', 'r', 'м'),
('area_triangle', 'math', 'Площадь треугольника', 'a*h/2', 'a,h', 'м,м'),
('perim_rect', 'math', 'Периметр прямоугольника', '2*(a+b)', 'a,b', 'м,м'),
('circumference', 'math', 'Длина окружности', '2*pi*r', 'r', 'м'),
('volume_box', 'math', 'Объём прямоугольного параллелепипеда', 'a*b*c', 'a,b,c', 'м,м,м'),
('volume_cylinder', 'math', 'Объём цилиндра', 'pi*r^2*h', 'r,h', 'м,м'),
('volume_sphere', 'math', 'Объём шара', '4/3*pi*r^3', 'r', 'м'),
('volume_cone', 'math', 'Объём конуса', '1/3*pi*r^2*h', 'r,h', 'м,м'),
('surface_sphere', 'math', 'Площадь поверхности сферы', '4*pi*r^2', 'r', 'м'),
('perim_square', 'math', 'Периметр квадрата', '4*a', 'a', 'м'),
('perim_triangle', 'math', 'Периметр треугольника', 'a+b+c', 'a,b,c', 'м,м,м'),
('area_trapezoid', 'math', 'Площадь трапеции', '(a+b)*h/2', 'a,b,h', 'м,м,м'),
('surface_box', 'math', 'Площадь поверхности параллелепипеда', '2*(a*b+a*c+b*c)', 'a,b,c', 'м,м,м'),
('surface_cylinder', 'math', 'Площадь полной поверхности цилиндра', '2*pi*r*(r+h)', 'r,h', 'м,м');

-- Алгебра: квадратное уравнение при a != 0 и неотрицательном дискриминанте.
REPLACE INTO rita_formula (id, kind, name_ru, expr, vars, units) VALUES
('pythagorean', 'math', 'Гипотенуза по теореме Пифагора', 'sqrt(a^2+b^2)', 'a,b', 'м,м'),
('quadratic', 'math', 'Корень квадратного уравнения с плюсом', '(-b+sqrt(b^2-4*a*c))/(2*a)', 'a,b,c', ''),
('quadratic_minus', 'math', 'Корень квадратного уравнения с минусом', '(-b-sqrt(b^2-4*a*c))/(2*a)', 'a,b,c', ''),
('arith_mean', 'math', 'Среднее арифметическое двух чисел', '(a+b)/2', 'a,b', ''),
('geom_mean', 'math', 'Среднее геометрическое двух чисел', 'sqrt(a*b)', 'a,b', ''),
('percent', 'math', 'Процент от числа', 'a*b/100', 'a,b', '');

-- Равномерное движение: метры и секунды.
REPLACE INTO rita_formula (id, kind, name_ru, expr, vars, units) VALUES
('distance', 'math', 'Путь при равномерном движении', 'v*t', 'v,t', 'м/с,с'),
('speed_math', 'math', 'Скорость при равномерном движении', 's/t', 's,t', 'м,с'),
('travel_time', 'math', 'Время при равномерном движении', 's/v', 's,v', 'м,м/с');

-- Ускорение g, гравитационная постоянная G и газовая постоянная R задаются в СИ.
-- Их рекомендуемые значения: g=9.81, G=6.674e-11, R=8.314.
REPLACE INTO rita_formula (id, kind, name_ru, expr, vars, units) VALUES
('ohms_law', 'physics', 'Закон Ома', 'U=I*R', 'U,I,R', 'В,А,Ом'),
('power_el', 'physics', 'Электрическая мощность', 'P=U*I', 'P,U,I', 'Вт,В,А'),
('power_mech', 'physics', 'Механическая мощность', 'P=F*v', 'P,F,v', 'Вт,Н,м/с'),
('kinetic_energy', 'physics', 'Кинетическая энергия', 'E=m*v^2/2', 'E,m,v', 'Дж,кг,м/с'),
('potential_energy', 'physics', 'Потенциальная энергия у поверхности Земли', 'E=m*g*h', 'E,m,g,h', 'Дж,кг,м/с²,м'),
('newton2', 'physics', 'Второй закон Ньютона', 'F=m*a', 'F,m,a', 'Н,кг,м/с²'),
('weight', 'physics', 'Вес неподвижного тела', 'P=m*g', 'P,m,g', 'Н,кг,м/с²'),
('density', 'physics', 'Плотность', 'rho=m/V', 'rho,m,V', 'кг/м³,кг,м³'),
('speed', 'physics', 'Скорость равномерного движения', 'v=s/t', 'v,s,t', 'м/с,м,с'),
('gravity', 'physics', 'Закон всемирного тяготения', 'F=G*m1*m2/r^2', 'F,G,m1,m2,r', 'Н,Н*м²/кг²,кг,кг,м'),
('pressure', 'physics', 'Давление', 'p=F/S', 'p,F,S', 'Па,Н,м²'),
('work', 'physics', 'Работа силы вдоль перемещения', 'A=F*s', 'A,F,s', 'Дж,Н,м'),
('impulse', 'physics', 'Импульс тела', 'p=m*v', 'p,m,v', 'кг*м/с,кг,м/с'),
('heat', 'physics', 'Количество теплоты', 'Q=c*m*dt', 'Q,c,m,dt', 'Дж,Дж/(кг*К),кг,К'),
('thermal_exp', 'physics', 'Линейное тепловое расширение', 'dl=a*l*dt', 'dl,a,l,dt', 'м,1/К,м,К'),
('acceleration', 'physics', 'Ускорение при изменении скорости', 'a=dv/t', 'a,dv,t', 'м/с²,м/с,с'),
('frequency', 'physics', 'Частота по периоду', 'f=1/T', 'f,T', 'Гц,с'),
('charge', 'physics', 'Электрический заряд при постоянном токе', 'q=I*t', 'q,I,t', 'Кл,А,с'),
('spring_force', 'physics', 'Модуль силы упругости', 'F=k*x', 'F,k,x', 'Н,Н/м,м'),
('wave_speed', 'physics', 'Скорость волны', 'v=lambda*f', 'v,lambda,f', 'м/с,м,Гц'),
('mole', 'chemistry', 'Количество вещества', 'n=m/M', 'n,m,M', 'моль,кг,кг/моль'),
('mass_fraction', 'chemistry', 'Массовая доля в процентах', 'w=m_sub/m_total*100', 'w,m_sub,m_total', '%,кг,кг'),
('molarity', 'chemistry', 'Молярная концентрация', 'c=n/V', 'c,n,V', 'моль/м³,моль,м³'),
('gas_law', 'chemistry', 'Уравнение идеального газа', 'P*V=n*R*T', 'P,V,n,R,T', 'Па,м³,моль,Дж/(моль*К),К'),
('dilution', 'chemistry', 'Разбавление раствора', 'c1*V1=c2*V2', 'c1,V1,c2,V2', 'моль/м³,м³,моль/м³,м³'),
('molar_mass', 'chemistry', 'Молярная масса', 'M=m/n', 'M,m,n', 'кг/моль,кг,моль'),
('particle_count', 'chemistry', 'Число частиц', 'N=n*NA', 'N,n,NA', '1,моль,1/моль');
