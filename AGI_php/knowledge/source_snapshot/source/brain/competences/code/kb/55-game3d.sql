-- Общие части 3D (arch graphics: математика, сетки, отрисовка WebGL) — для игры game3d и просмотрщика model3d (56-model3d.sql).
-- Архитектура «3D-гонка в браузере» (game3d): модули в языке сущностей по картине 3D (32-graphics3d.sql) и API
-- браузера и WebGL (33-libraries.sql). Чистые модули (математика, сетки, физика, соперники) проверяются тестами в Node;
-- отрисовка и игровой цикл — синтаксисом и показом в браузере. Параметры выбирает руководитель (Алиса или человек) —
-- rc_code_arch_param; места {{…}} заполняет RitaCodePlan::game. Библиотек загружать не нужно: только WebGL браузера.
REPLACE INTO rc_code_arch (id, entity, title_ru, about_ru) VALUES
  ('game3d', 'g:scene', '3D-гонка в браузере на WebGL',
   'Модули: математика 3D, сетки, физика машины, соперники, отрисовка WebGL, игровой цикл; страница index.html. Без загрузок: всё на API браузера.');

REPLACE INTO rc_code_arch_param (arch, name, type, min, max, def, about_ru) VALUES
  ('game3d', 'title', 'str', NULL, NULL, 'Гонка МИР', 'Название игры на странице.'),
  ('game3d', 'laps', 'int', 1, 10, '3', 'Кругов до финиша.'),
  ('game3d', 'opponents', 'int', 0, 7, '3', 'Соперников под управлением программы.'),
  ('game3d', 'radius', 'float', 60, 400, '140', 'Радиус трассы-кольца, м.'),
  ('game3d', 'width', 'float', 8, 40, '16', 'Ширина дороги, м.'),
  ('game3d', 'max_speed', 'float', 15, 90, '45', 'Наибольшая скорость, м/с.'),
  ('game3d', 'trees', 'int', 0, 400, '120', 'Деревьев вокруг трассы.'),
  ('game3d', 'sky_top', 'color', NULL, NULL, '[0.18, 0.38, 0.78]', 'Цвет неба в зените (r, g, b от 0 до 1).'),
  ('game3d', 'sky_horizon', 'color', NULL, NULL, '[0.75, 0.86, 0.97]', 'Цвет неба у горизонта и тумана.'),
  ('game3d', 'ground', 'color', NULL, NULL, '[0.28, 0.55, 0.25]', 'Цвет земли (трава).'),
  ('game3d', 'road', 'color', NULL, NULL, '[0.22, 0.22, 0.24]', 'Цвет асфальта.'),
  ('game3d', 'player_color', 'color', NULL, NULL, '[0.85, 0.1, 0.1]', 'Цвет машины игрока.'),
  ('game3d', 'opponent_colors', 'colors', NULL, NULL, '[[0.1, 0.35, 0.9], [0.95, 0.75, 0.1], [0.1, 0.7, 0.3], [0.6, 0.2, 0.8], [0.95, 0.45, 0.1], [0.9, 0.9, 0.9], [0.15, 0.15, 0.15]]', 'Цвета машин соперников по порядку.'),
  ('game3d', 'camera_distance', 'float', 4, 30, '11', 'Камера позади машины, м.'),
  ('game3d', 'camera_height', 'float', 1, 15, '4.5', 'Высота камеры, м.');

REPLACE INTO rc_code_part (arch, role, n, file, needs, entity, about_ru, body) VALUES
('graphics', 'math', 1, 'math3d', '', 'g:matrix', 'Математика 3D: векторы и матрицы 4×4 по столбцам, как их ждёт WebGL.',
'fn vec_sub(a: list<float>, b: list<float>) -> list<float> { return [a[0] - b[0], a[1] - b[1], a[2] - b[2]] }

fn vec_dot(a: list<float>, b: list<float>) -> float { return a[0] * b[0] + a[1] * b[1] + a[2] * b[2] }

fn vec_cross(a: list<float>, b: list<float>) -> list<float> {
  return [a[1] * b[2] - a[2] * b[1], a[2] * b[0] - a[0] * b[2], a[0] * b[1] - a[1] * b[0]]
}

fn vec_normalize(a: list<float>) -> list<float> {
  len = sqrt(vec_dot(a, a))
  if len == 0 { return [0.0, 0.0, 0.0] }
  return [a[0] / len, a[1] / len, a[2] / len]
}

fn vec_near(a: list<float>, b: list<float>, eps: float) -> bool {
  for i in 0..a.len {
    if abs(a[i] - b[i]) > eps { return false }
  }
  return true
}

fn mat_identity() -> list<float> {
  return [1.0, 0.0, 0.0, 0.0, 0.0, 1.0, 0.0, 0.0, 0.0, 0.0, 1.0, 0.0, 0.0, 0.0, 0.0, 1.0]
}

fn mat_multiply(a: list<float>, b: list<float>) -> list<float> {
  out = []
  for c in 0..4 {
    for r in 0..4 {
      sum = 0.0
      for k in 0..4 { sum += a[k * 4 + r] * b[c * 4 + k] }
      out.push(sum)
    }
  }
  return out
}

fn mat_translation(x: float, y: float, z: float) -> list<float> {
  m = mat_identity()
  m[12] = x
  m[13] = y
  m[14] = z
  return m
}

fn mat_rotation_y(a: float) -> list<float> {
  c = cos(a)
  s = sin(a)
  return [c, 0.0, -s, 0.0, 0.0, 1.0, 0.0, 0.0, s, 0.0, c, 0.0, 0.0, 0.0, 0.0, 1.0]
}

fn mat_perspective(fovy: float, aspect: float, near: float, far: float) -> list<float> {
  f = 1.0 / tan(fovy / 2.0)
  nf = 1.0 / (near - far)
  return [f / aspect, 0.0, 0.0, 0.0, 0.0, f, 0.0, 0.0, 0.0, 0.0, (far + near) * nf, -1.0, 0.0, 0.0, 2.0 * far * near * nf, 0.0]
}

fn mat_look_at(eye: list<float>, target: list<float>, up: list<float>) -> list<float> {
  z = vec_normalize(vec_sub(eye, target))
  x = vec_normalize(vec_cross(up, z))
  y = vec_cross(z, x)
  return [x[0], y[0], z[0], 0.0, x[1], y[1], z[1], 0.0, x[2], y[2], z[2], 0.0, -vec_dot(x, eye), -vec_dot(y, eye), -vec_dot(z, eye), 1.0]
}

fn mat_transform(m: list<float>, p: list<float>) -> list<float> {
  return [m[0] * p[0] + m[4] * p[1] + m[8] * p[2] + m[12], m[1] * p[0] + m[5] * p[1] + m[9] * p[2] + m[13], m[2] * p[0] + m[6] * p[1] + m[10] * p[2] + m[14]]
}'),

('graphics', 'math_tests', 2, 'math3d', '', 'c:test', 'Тесты математики 3D.',
'test "единичная матрица ничего не меняет" { assert_eq(mat_multiply(mat_identity(), mat_translation(1.0, 2.0, 3.0)), mat_translation(1.0, 2.0, 3.0)) }
test "поворот на 90° переводит вперёд в право" { assert_true(vec_near(mat_transform(mat_rotation_y(pi() / 2.0), [0.0, 0.0, 1.0]), [1.0, 0.0, 0.0], 0.000001)) }
test "камера в (0, 0, 5) видит начало впереди" { assert_true(vec_near(mat_transform(mat_look_at([0.0, 0.0, 5.0], [0.0, 0.0, 0.0], [0.0, 1.0, 0.0]), [0.0, 0.0, 0.0]), [0.0, 0.0, -5.0], 0.000001)) }
test "нормаль — векторное произведение" { assert_eq(vec_cross([1.0, 0.0, 0.0], [0.0, 1.0, 0.0]), [0.0, 0.0, 1.0]) }
test "перспектива: w = -z" { assert_eq(mat_perspective(1.0, 1.0, 1.0, 100.0)[11], -1.0) }'),

('graphics', 'meshes', 3, 'meshes', 'math3d:vec_normalize', 'g:mesh', 'Сетки: вершины (положение, нормаль, цвет) и треугольники; кузов, колёса, трасса, бордюры, земля, небо, деревья.',
'fn mesh_new() -> map<str,list<float>> {
  return {"positions": [], "normals": [], "colors": [], "indices": []}
}

fn add_vertex(m: map<str,list<float>>, p: list<float>, n: list<float>, c: list<float>) -> int {
  idx = m["positions"].len // 3
  for k in 0..3 {
    m["positions"].push(p[k])
    m["normals"].push(n[k])
    m["colors"].push(c[k])
  }
  return idx
}

fn add_triangle(m: map<str,list<float>>, a: int, b: int, c: int) {
  m["indices"].push(a)
  m["indices"].push(b)
  m["indices"].push(c)
}

fn add_quad(m: map<str,list<float>>, a: list<float>, b: list<float>, c: list<float>, d: list<float>, n: list<float>, color: list<float>) {
  i0 = add_vertex(m, a, n, color)
  i1 = add_vertex(m, b, n, color)
  i2 = add_vertex(m, c, n, color)
  i3 = add_vertex(m, d, n, color)
  add_triangle(m, i0, i1, i2)
  add_triangle(m, i0, i2, i3)
}

fn add_box(m: map<str,list<float>>, cx: float, cy: float, cz: float, w: float, h: float, d: float, color: list<float>) {
  x0 = cx - w / 2.0
  x1 = cx + w / 2.0
  y0 = cy - h / 2.0
  y1 = cy + h / 2.0
  z0 = cz - d / 2.0
  z1 = cz + d / 2.0
  add_quad(m, [x1, y0, z0], [x1, y1, z0], [x1, y1, z1], [x1, y0, z1], [1.0, 0.0, 0.0], color)
  add_quad(m, [x0, y0, z1], [x0, y1, z1], [x0, y1, z0], [x0, y0, z0], [-1.0, 0.0, 0.0], color)
  add_quad(m, [x0, y1, z0], [x0, y1, z1], [x1, y1, z1], [x1, y1, z0], [0.0, 1.0, 0.0], color)
  add_quad(m, [x0, y0, z1], [x0, y0, z0], [x1, y0, z0], [x1, y0, z1], [0.0, -1.0, 0.0], color)
  add_quad(m, [x0, y0, z1], [x1, y0, z1], [x1, y1, z1], [x0, y1, z1], [0.0, 0.0, 1.0], color)
  add_quad(m, [x1, y0, z0], [x0, y0, z0], [x0, y1, z0], [x1, y1, z0], [0.0, 0.0, -1.0], color)
}

# Колесо — цилиндр вдоль оси x: обод из прямоугольников и два диска веером.
fn add_wheel(m: map<str,list<float>>, cx: float, cy: float, cz: float, radius: float, width: float, seg: int, color: list<float>) {
  xa = cx - width / 2.0
  xb = cx + width / 2.0
  ca = add_vertex(m, [xa, cy, cz], [-1.0, 0.0, 0.0], color)
  cb = add_vertex(m, [xb, cy, cz], [1.0, 0.0, 0.0], color)
  for i in 0..seg {
    a0 = 2.0 * pi() * i / seg
    a1 = 2.0 * pi() * (i + 1) / seg
    am = (a0 + a1) / 2.0
    y0 = cy + radius * cos(a0)
    z0 = cz + radius * sin(a0)
    y1 = cy + radius * cos(a1)
    z1 = cz + radius * sin(a1)
    add_quad(m, [xa, y0, z0], [xb, y0, z0], [xb, y1, z1], [xa, y1, z1], [0.0, cos(am), sin(am)], color)
    add_triangle(m, ca, add_vertex(m, [xa, y0, z0], [-1.0, 0.0, 0.0], color), add_vertex(m, [xa, y1, z1], [-1.0, 0.0, 0.0], color))
    add_triangle(m, cb, add_vertex(m, [xb, y1, z1], [1.0, 0.0, 0.0], color), add_vertex(m, [xb, y0, z0], [1.0, 0.0, 0.0], color))
  }
}

fn add_cone(m: map<str,list<float>>, cx: float, cy: float, cz: float, radius: float, height: float, seg: int, color: list<float>) {
  for i in 0..seg {
    a0 = 2.0 * pi() * i / seg
    a1 = 2.0 * pi() * (i + 1) / seg
    am = (a0 + a1) / 2.0
    n = vec_normalize([cos(am), radius / height, sin(am)])
    p0 = add_vertex(m, [cx + radius * cos(a0), cy, cz + radius * sin(a0)], n, color)
    p1 = add_vertex(m, [cx + radius * cos(a1), cy, cz + radius * sin(a1)], n, color)
    top = add_vertex(m, [cx, cy + height, cz], n, color)
    add_triangle(m, p0, top, p1)
  }
}

# Кольцо на высоте y между радиусами; dashed — только чётные отрезки (разметка), checker — чередование двух цветов (бордюр).
fn add_ring(m: map<str,list<float>>, inner: float, outer: float, y: float, seg: int, color: list<float>, other: list<float>, dashed: bool, checker: bool) {
  for i in 0..seg {
    if dashed && i % 2 == 1 { continue }
    a0 = 2.0 * pi() * i / seg
    a1 = 2.0 * pi() * (i + 1) / seg
    col = color
    if checker && i % 2 == 1 { col = other }
    add_quad(m, [inner * cos(a0), y, inner * sin(a0)], [inner * cos(a1), y, inner * sin(a1)], [outer * cos(a1), y, outer * sin(a1)], [outer * cos(a0), y, outer * sin(a0)], [0.0, 1.0, 0.0], col)
  }
}

# Небо — купол: от горизонта к зениту цвет переходит из horizon в top; ниже горизонта — пояс цвета горизонта.
fn add_sky(m: map<str,list<float>>, radius: float, seg: int, rows: int, top: list<float>, horizon: list<float>) {
  for r in 0..rows {
    t0 = r / rows
    t1 = (r + 1) / rows
    e0 = t0 * pi() / 2.0
    e1 = t1 * pi() / 2.0
    c0 = [horizon[0] + (top[0] - horizon[0]) * t0, horizon[1] + (top[1] - horizon[1]) * t0, horizon[2] + (top[2] - horizon[2]) * t0]
    c1 = [horizon[0] + (top[0] - horizon[0]) * t1, horizon[1] + (top[1] - horizon[1]) * t1, horizon[2] + (top[2] - horizon[2]) * t1]
    for i in 0..seg {
      a0 = 2.0 * pi() * i / seg
      a1 = 2.0 * pi() * (i + 1) / seg
      v0 = add_vertex(m, [radius * cos(e0) * cos(a0), radius * sin(e0), radius * cos(e0) * sin(a0)], [0.0, 1.0, 0.0], c0)
      v1 = add_vertex(m, [radius * cos(e0) * cos(a1), radius * sin(e0), radius * cos(e0) * sin(a1)], [0.0, 1.0, 0.0], c0)
      v2 = add_vertex(m, [radius * cos(e1) * cos(a1), radius * sin(e1), radius * cos(e1) * sin(a1)], [0.0, 1.0, 0.0], c1)
      v3 = add_vertex(m, [radius * cos(e1) * cos(a0), radius * sin(e1), radius * cos(e1) * sin(a0)], [0.0, 1.0, 0.0], c1)
      add_triangle(m, v0, v1, v2)
      add_triangle(m, v0, v2, v3)
    }
  }
  for i in 0..seg {
    a0 = 2.0 * pi() * i / seg
    a1 = 2.0 * pi() * (i + 1) / seg
    add_quad(m, [radius * cos(a0), -radius * 0.3, radius * sin(a0)], [radius * cos(a1), -radius * 0.3, radius * sin(a1)], [radius * cos(a1), 0.0, radius * sin(a1)], [radius * cos(a0), 0.0, radius * sin(a0)], [0.0, 1.0, 0.0], horizon)
  }
}

fn color_scale(c: list<float>, k: float) -> list<float> { return [c[0] * k, c[1] * k, c[2] * k] }

# Машина вдоль оси z (вперёд — +z): кузов, кабина, четыре колеса, фары, задние огни.
fn build_car(color: list<float>) -> map<str,list<float>> {
  m = mesh_new()
  add_box(m, 0.0, 0.65, 0.0, 2.0, 0.6, 4.2, color)
  add_box(m, 0.0, 1.2, -0.3, 1.6, 0.5, 2.1, color_scale(color, 0.55))
  add_box(m, 0.0, 0.75, -2.0, 1.9, 0.12, 0.4, color_scale(color, 0.7))
  wheel = [0.08, 0.08, 0.09]
  add_wheel(m, -1.05, 0.42, 1.35, 0.42, 0.32, 12, wheel)
  add_wheel(m, 1.05, 0.42, 1.35, 0.42, 0.32, 12, wheel)
  add_wheel(m, -1.05, 0.42, -1.35, 0.42, 0.32, 12, wheel)
  add_wheel(m, 1.05, 0.42, -1.35, 0.42, 0.32, 12, wheel)
  add_box(m, -0.65, 0.7, 2.11, 0.4, 0.18, 0.04, [1.0, 0.95, 0.6])
  add_box(m, 0.65, 0.7, 2.11, 0.4, 0.18, 0.04, [1.0, 0.95, 0.6])
  add_box(m, -0.7, 0.75, -2.11, 0.35, 0.14, 0.04, [0.9, 0.05, 0.05])
  add_box(m, 0.7, 0.75, -2.11, 0.35, 0.14, 0.04, [0.9, 0.05, 0.05])
  return m
}

fn add_tree(m: map<str,list<float>>, x: float, z: float, h: float) {
  add_box(m, x, h * 0.15, z, 0.5, h * 0.3, 0.5, [0.4, 0.26, 0.13])
  add_cone(m, x, h * 0.25, z, h * 0.28, h * 0.75, 8, [0.12, 0.42, 0.16])
}

# Ель: ствол-цилиндр и три яруса хвои, каждый уже и светлее нижнего (свет сверху).
fn add_fir(m: map<str,list<float>>, x: float, z: float, h: float) {
  add_cylinder_y(m, x, 0.0, z, h * 0.045, h * 0.3, 10, [0.36, 0.23, 0.12])
  for k in 0..3 {
    base = h * (0.2 + 0.22 * k)
    r = h * (0.36 - 0.09 * k)
    shade = 0.32 + 0.07 * k
    add_cone(m, x, base, z, r, h * 0.42, 20, [0.1, shade, 0.14])
  }
}

# Цилиндр по вертикали (ось y): боковина и два диска.
fn add_cylinder_y(m: map<str,list<float>>, cx: float, cy: float, cz: float, radius: float, height: float, seg: int, color: list<float>) {
  bottom = add_vertex(m, [cx, cy, cz], [0.0, -1.0, 0.0], color)
  top = add_vertex(m, [cx, cy + height, cz], [0.0, 1.0, 0.0], color)
  for i in 0..seg {
    a0 = 2.0 * pi() * i / seg
    a1 = 2.0 * pi() * (i + 1) / seg
    am = (a0 + a1) / 2.0
    x0 = cx + radius * cos(a0)
    z0 = cz + radius * sin(a0)
    x1 = cx + radius * cos(a1)
    z1 = cz + radius * sin(a1)
    add_quad(m, [x0, cy, z0], [x1, cy, z1], [x1, cy + height, z1], [x0, cy + height, z0], [cos(am), 0.0, sin(am)], color)
    add_triangle(m, bottom, add_vertex(m, [x1, cy, z1], [0.0, -1.0, 0.0], color), add_vertex(m, [x0, cy, z0], [0.0, -1.0, 0.0], color))
    add_triangle(m, top, add_vertex(m, [x0, cy + height, z0], [0.0, 1.0, 0.0], color), add_vertex(m, [x1, cy + height, z1], [0.0, 1.0, 0.0], color))
  }
}

# Дом: стены, двускатная крыша (два ската и два фронтона), дверь, окна, труба.
fn build_house(wall: list<float>, roof: list<float>) -> map<str,list<float>> {
  m = mesh_new()
  add_box(m, 0.0, 1.5, 0.0, 6.0, 3.0, 5.0, wall)
  r = 0.3
  add_quad(m, [-3.0 - r, 3.0, -2.5 - r], [-3.0 - r, 3.0, 2.5 + r], [0.0, 5.0, 2.5 + r], [0.0, 5.0, -2.5 - r], vec_normalize([-2.0, 3.0, 0.0]), roof)
  add_quad(m, [3.0 + r, 3.0, 2.5 + r], [3.0 + r, 3.0, -2.5 - r], [0.0, 5.0, -2.5 - r], [0.0, 5.0, 2.5 + r], vec_normalize([2.0, 3.0, 0.0]), roof)
  add_triangle(m, add_vertex(m, [-3.0, 3.0, 2.5], [0.0, 0.0, 1.0], wall), add_vertex(m, [3.0, 3.0, 2.5], [0.0, 0.0, 1.0], wall), add_vertex(m, [0.0, 5.0, 2.5], [0.0, 0.0, 1.0], wall))
  add_triangle(m, add_vertex(m, [3.0, 3.0, -2.5], [0.0, 0.0, -1.0], wall), add_vertex(m, [-3.0, 3.0, -2.5], [0.0, 0.0, -1.0], wall), add_vertex(m, [0.0, 5.0, -2.5], [0.0, 0.0, -1.0], wall))
  add_box(m, 0.0, 1.0, 2.52, 1.1, 2.0, 0.06, [0.35, 0.2, 0.1])
  add_box(m, -1.9, 1.8, 2.52, 1.0, 0.9, 0.06, [0.55, 0.75, 0.95])
  add_box(m, 1.9, 1.8, 2.52, 1.0, 0.9, 0.06, [0.55, 0.75, 0.95])
  add_box(m, 3.02, 1.8, 0.0, 0.06, 0.9, 1.2, [0.55, 0.75, 0.95])
  add_box(m, 1.6, 4.6, -1.0, 0.6, 1.6, 0.6, [0.5, 0.25, 0.2])
  return m
}

# Ракета: корпус-цилиндр, обтекатель-конус, иллюминатор, четыре стабилизатора, сопло.
fn build_rocket(body: list<float>, accent: list<float>) -> map<str,list<float>> {
  m = mesh_new()
  add_cylinder_y(m, 0.0, 1.0, 0.0, 0.8, 5.0, 24, body)
  add_cone(m, 0.0, 6.0, 0.0, 0.8, 2.0, 24, accent)
  add_cylinder_y(m, 0.0, 0.4, 0.0, 0.55, 0.6, 16, [0.3, 0.3, 0.32])
  add_box(m, 0.0, 4.5, 0.78, 0.6, 0.6, 0.1, [0.55, 0.8, 1.0])
  add_box(m, 1.05, 1.6, 0.0, 0.6, 1.6, 0.12, accent)
  add_box(m, -1.05, 1.6, 0.0, 0.6, 1.6, 0.12, accent)
  add_box(m, 0.0, 1.6, 1.05, 0.12, 1.6, 0.6, accent)
  add_box(m, 0.0, 1.6, -1.05, 0.12, 1.6, 0.6, accent)
  return m
}

# Модель по названию: car, house, tree, rocket; scene — всё вместе на площадке.
fn build_model(kind: str, color: list<float>, accent: list<float>) -> map<str,list<float>> {
  if kind == "house" { return build_house(color, accent) }
  if kind == "rocket" { return build_rocket(color, accent) }
  if kind == "tree" {
    m = mesh_new()
    add_fir(m, 0.0, 0.0, 8.0)
    return m
  }
  if kind == "scene" {
    m = build_house(color, accent)
    add_fir(m, -6.5, 1.0, 6.0)
    add_fir(m, 6.5, -2.0, 7.5)
    add_fir(m, -5.0, -5.0, 5.0)
    return m
  }
  return build_car(color)
}'),

('graphics', 'meshes_tests', 4, 'meshes', '', 'c:test', 'Тесты сеток.',
'test "ящик: 24 вершины и 12 треугольников" { m = mesh_new()
  add_box(m, 0.0, 0.0, 0.0, 1.0, 1.0, 1.0, [1.0, 0.0, 0.0])
  assert_eq(m["positions"].len, 72)
  assert_eq(m["indices"].len, 36) }
test "машина: номера вершин в пределах и в Uint16" { m = build_car([1.0, 0.0, 0.0])
  n = m["positions"].len // 3
  ok = true
  for i in m["indices"] {
    if i >= n { ok = false }
  }
  assert_true(ok)
  assert_true(n < 65536) }
test "кольцо с разметкой — вдвое меньше" { a = mesh_new()
  b = mesh_new()
  add_ring(a, 9.0, 10.0, 0.0, 16, [1.0, 1.0, 1.0], [1.0, 1.0, 1.0], false, false)
  add_ring(b, 9.0, 10.0, 0.0, 16, [1.0, 1.0, 1.0], [1.0, 1.0, 1.0], true, false)
  assert_eq(b["indices"].len * 2, a["indices"].len) }
test "дом, ракета, сцена — номера вершин в Uint16" { for kind in ["house", "rocket", "tree", "scene", "car"] {
    m = build_model(kind, [0.8, 0.8, 0.8], [0.6, 0.1, 0.1])
    assert_true(m["indices"].len > 0)
    assert_true(m["positions"].len // 3 < 65536)
  } }
test "нормали единичной длины" { m = build_car([0.0, 0.0, 1.0])
  ok = true
  for i in 0..m["normals"].len // 3 {
    x = m["normals"][i * 3]
    y = m["normals"][i * 3 + 1]
    z = m["normals"][i * 3 + 2]
    if abs(x * x + y * y + z * z - 1.0) > 0.001 { ok = false }
  }
  assert_true(ok) }'),

('game3d', 'physics', 5, 'physics', '', 'c:algorithm', 'Физика машины: газ, тормоз, сопротивление, обочина, поворот от скорости; круги по углу вокруг центра трассы.',
'fn new_car(x: float, z: float, heading: float, color: list<float>, name: str) -> map<str,any> {
  return {"x": x, "z": z, "heading": heading, "speed": 0.0, "lap": 0, "angle": atan2(z, x), "progress": 0.0, "color": color, "name": name, "lane": 0.0, "target": 0.0, "finished": false}
}

fn on_track(x: float, z: float, radius: float, width: float) -> bool {
  d = sqrt(x * x + z * z)
  return d > radius - width / 2.0 && d < radius + width / 2.0
}

fn wrap_angle(a: float) -> float {
  while a > pi() { a -= 2.0 * pi() }
  while a < -pi() { a += 2.0 * pi() }
  return a
}

# Шаг физики: forward = (sin heading, cos heading); steer > 0 — поворот к +x.
fn step_car(car: map<str,any>, throttle: float, brake: float, steer: float, dt: float, radius: float, width: float, max_speed: float) {
  speed = car["speed"]
  speed += (throttle * 16.0 - brake * 26.0) * dt
  speed -= speed * 0.22 * dt
  if !on_track(car["x"], car["z"], radius, width) { speed -= speed * 1.8 * dt }
  if speed > max_speed { speed = max_speed }
  if speed < -max_speed / 4.0 { speed = -max_speed / 4.0 }
  grip = min(abs(speed) / 8.0, 1.0)
  car["heading"] = car["heading"] + steer * 1.5 * grip * dt
  car["x"] = car["x"] + sin(car["heading"]) * speed * dt
  car["z"] = car["z"] + cos(car["heading"]) * speed * dt
  car["speed"] = speed
  angle = atan2(car["z"], car["x"])
  car["progress"] = car["progress"] + wrap_angle(angle - car["angle"])
  car["angle"] = angle
  car["lap"] = floor(car["progress"] / (2.0 * pi()))
}

# Водитель-соперник: точка на своей полосе впереди по кругу → нужный курс → руль; газ, пока медленнее цели.
fn ai_controls(car: map<str,any>, radius: float, look: float) -> list<float> {
  ta = car["angle"] + look / radius
  want = atan2(car["lane"] * cos(ta) - car["x"], car["lane"] * sin(ta) - car["z"])
  steer = wrap_angle(want - car["heading"]) * 2.5
  if steer > 1.0 { steer = 1.0 }
  if steer < -1.0 { steer = -1.0 }
  throttle = 1.0
  if car["speed"] > car["target"] { throttle = 0.0 }
  return [throttle, 0.0, steer]
}

# Места: по пройденному пути (вставками, устойчиво).
fn standings(cars: list<map<str,any>>) -> list<map<str,any>> {
  out = cars.copy()
  for i in 1..out.len {
    cur = out[i]
    j = i - 1
    while j >= 0 && out[j]["progress"] < cur["progress"] {
      out[j + 1] = out[j]
      j -= 1
    }
    out[j + 1] = cur
  }
  return out
}'),

('game3d', 'physics_tests', 6, 'physics', '', 'c:test', 'Тесты физики и соперников.',
'test "газ разгоняет, без газа машина катится и тормозится" { c = new_car(100.0, 0.0, 0.0, [1.0, 0.0, 0.0], "a")
  for i in 0..60 { step_car(c, 1.0, 0.0, 0.0, 0.0166, 100.0, 16.0, 45.0) }
  fast = c["speed"]
  assert_true(fast > 10.0)
  for i in 0..60 { step_car(c, 0.0, 1.0, 0.0, 0.0166, 100.0, 16.0, 45.0) }
  assert_true(c["speed"] < fast) }
test "на обочине медленнее" { a = new_car(100.0, 0.0, 0.0, [1.0, 0.0, 0.0], "a")
  b = new_car(140.0, 0.0, 0.0, [1.0, 0.0, 0.0], "b")
  for i in 0..120 {
    step_car(a, 1.0, 0.0, 0.0, 0.0166, 100.0, 16.0, 45.0)
    step_car(b, 1.0, 0.0, 0.0, 0.0166, 100.0, 16.0, 45.0)
  }
  assert_true(b["speed"] < a["speed"]) }
test "соперник держит трассу и проходит круг" { c = new_car(100.0, 0.0, 0.0, [1.0, 0.0, 0.0], "ai")
  c["lane"] = 100.0
  c["target"] = 25.0
  stayed = true
  for i in 0..3000 {
    ctl = ai_controls(c, 100.0, 14.0)
    step_car(c, ctl[0], ctl[1], ctl[2], 0.0166, 100.0, 16.0, 45.0)
    if !on_track(c["x"], c["z"], 100.0, 16.0) { stayed = false }
  }
  assert_true(stayed)
  assert_true(c["lap"] >= 1) }
test "места по пройденному пути" { a = new_car(100.0, 0.0, 0.0, [1.0, 0.0, 0.0], "a")
  b = new_car(100.0, 0.0, 0.0, [1.0, 0.0, 0.0], "b")
  b["progress"] = 3.0
  assert_eq(standings([a, b])[0]["name"], "b") }'),

('graphics', 'render', 7, 'render', 'math3d:mat_multiply', 'g:pipeline', 'Отрисовка WebGL: шейдеры GLSL, буферы вершин и индексов в видеопамяти, вызов рисования с матрицами, туман цвета горизонта.',
'vertex_src = """attribute vec3 a_pos;
attribute vec3 a_normal;
attribute vec3 a_color;
uniform mat4 u_mvp;
uniform mat4 u_model;
varying vec3 v_color;
varying vec3 v_normal;
varying float v_depth;
void main() {
  gl_Position = u_mvp * vec4(a_pos, 1.0);
  v_normal = (u_model * vec4(a_normal, 0.0)).xyz;
  v_color = a_color;
  v_depth = gl_Position.w;
}"""

fragment_src = """precision mediump float;
uniform vec3 u_fog;
uniform float u_unlit;
uniform float u_fog_near;
uniform float u_fog_far;
varying vec3 v_color;
varying vec3 v_normal;
varying float v_depth;
void main() {
  vec3 n = normalize(v_normal);
  float light = 0.45 + 0.55 * max(dot(n, normalize(vec3(0.4, 1.0, 0.3))), 0.0);
  vec3 col = mix(v_color * light, v_color, u_unlit);
  float f = clamp((v_depth - u_fog_near) / (u_fog_far - u_fog_near), 0.0, 1.0) * (1.0 - u_unlit);
  gl_FragColor = vec4(mix(col, u_fog, f), 1.0);
}"""

fn compile_shader(gl: ext, kind: ext, src: str) -> ext {
  sh = gl.createShader(kind)
  gl.shaderSource(sh, src)
  gl.compileShader(sh)
  if !gl.getShaderParameter(sh, gl.COMPILE_STATUS) { throw "шейдер: " + gl.getShaderInfoLog(sh) }
  return sh
}

fn create_renderer(gl: ext) -> map<str,any> {
  prog = gl.createProgram()
  gl.attachShader(prog, compile_shader(gl, gl.VERTEX_SHADER, vertex_src))
  gl.attachShader(prog, compile_shader(gl, gl.FRAGMENT_SHADER, fragment_src))
  gl.linkProgram(prog)
  if !gl.getProgramParameter(prog, gl.LINK_STATUS) { throw "программа: " + gl.getProgramInfoLog(prog) }
  gl.enable(gl.DEPTH_TEST)
  return {"program": prog, "a_pos": gl.getAttribLocation(prog, "a_pos"), "a_normal": gl.getAttribLocation(prog, "a_normal"),
    "a_color": gl.getAttribLocation(prog, "a_color"), "u_mvp": gl.getUniformLocation(prog, "u_mvp"), "u_model": gl.getUniformLocation(prog, "u_model"),
    "u_fog": gl.getUniformLocation(prog, "u_fog"), "u_unlit": gl.getUniformLocation(prog, "u_unlit"),
    "u_fog_near": gl.getUniformLocation(prog, "u_fog_near"), "u_fog_far": gl.getUniformLocation(prog, "u_fog_far")}
}

fn make_buffer(gl: ext, target: ext, data: ext) -> ext {
  b = gl.createBuffer()
  gl.bindBuffer(target, b)
  gl.bufferData(target, data, gl.STATIC_DRAW)
  return b
}

# Сетка → видеопамять один раз: три буфера атрибутов и буфер индексов.
fn upload(gl: ext, mesh: map<str,list<float>>) -> map<str,any> {
  return {"pos": make_buffer(gl, gl.ARRAY_BUFFER, new Float32Array(mesh["positions"])), "normal": make_buffer(gl, gl.ARRAY_BUFFER, new Float32Array(mesh["normals"])),
    "color": make_buffer(gl, gl.ARRAY_BUFFER, new Float32Array(mesh["colors"])), "index": make_buffer(gl, gl.ELEMENT_ARRAY_BUFFER, new Uint16Array(mesh["indices"])),
    "count": mesh["indices"].len}
}

fn bind_attr(gl: ext, buffer: ext, loc: ext) {
  gl.bindBuffer(gl.ARRAY_BUFFER, buffer)
  gl.vertexAttribPointer(loc, 3, gl.FLOAT, false, 0, 0)
  gl.enableVertexAttribArray(loc)
}

fn begin_frame(gl: ext, r: map<str,any>, w: int, h: int, fog: list<float>, near: float, far: float) {
  gl.viewport(0, 0, w, h)
  gl.clearColor(fog[0], fog[1], fog[2], 1.0)
  gl.clear(gl.COLOR_BUFFER_BIT + gl.DEPTH_BUFFER_BIT)
  gl.useProgram(r["program"])
  gl.uniform3f(r["u_fog"], fog[0], fog[1], fog[2])
  gl.uniform1f(r["u_fog_near"], near)
  gl.uniform1f(r["u_fog_far"], far)
}

fn draw_mesh(gl: ext, r: map<str,any>, g: map<str,any>, model: list<float>, view_proj: list<float>, unlit: float) {
  bind_attr(gl, g["pos"], r["a_pos"])
  bind_attr(gl, g["normal"], r["a_normal"])
  bind_attr(gl, g["color"], r["a_color"])
  gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, g["index"])
  gl.uniformMatrix4fv(r["u_mvp"], false, new Float32Array(mat_multiply(view_proj, model)))
  gl.uniformMatrix4fv(r["u_model"], false, new Float32Array(model))
  gl.uniform1f(r["u_unlit"], unlit)
  gl.drawElements(gl.TRIANGLES, g["count"], gl.UNSIGNED_SHORT, 0)
}'),

('game3d', 'game', 8, 'game', 'math3d:mat_identity,mat_multiply,mat_translation,mat_rotation_y,mat_perspective,mat_look_at meshes:mesh_new,add_quad,add_ring,add_sky,add_tree,build_car physics:new_car,step_car,ai_controls,standings render:create_renderer,upload,begin_frame,draw_mesh', 'g:scene', 'Игровой цикл: сцена, управление, физика, соперники, камера позади машины, табло; requestAnimationFrame.',
'title = "{{title}}"
laps = {{laps}}
opponents = {{opponents}}
track_radius = {{radius}}
track_width = {{width}}
max_speed = {{max_speed}}
tree_count = {{trees}}
sky_top = {{sky_top}}
sky_horizon = {{sky_horizon}}
ground_color = {{ground}}
road_color = {{road}}
player_color = {{player_color}}
opponent_colors = {{opponent_colors}}
camera_distance = {{camera_distance}}
camera_height = {{camera_height}}

keys = {}
cars = []
gpu_cars = []
gpu_world = []
gpu_sky = nil
gl = nil
canvas = nil
hud = nil
renderer = nil
last_time = 0.0
finished = false
result = ""

fn on_key_down(e: ext) {
  keys[e.key] = true
  if e.key == "r" || e.key == "R" { window.location.reload() }
}

fn on_key_up(e: ext) { keys[e.key] = false }

fn pressed(k: str) -> bool { return keys.has(k) && keys[k] }

fn build_world() {
  inner = track_radius - track_width / 2.0
  outer = track_radius + track_width / 2.0
  ground = mesh_new()
  g = track_radius * 4.0
  add_quad(ground, [-g, -0.05, -g], [-g, -0.05, g], [g, -0.05, g], [g, -0.05, -g], [0.0, 1.0, 0.0], ground_color)
  gpu_world.push(upload(gl, ground))
  road = mesh_new()
  add_ring(road, inner, outer, 0.0, 160, road_color, road_color, false, false)
  add_ring(road, track_radius - 0.15, track_radius + 0.15, 0.02, 160, [0.95, 0.95, 0.95], [0.95, 0.95, 0.95], true, false)
  add_ring(road, inner - 1.0, inner, 0.03, 160, [0.9, 0.1, 0.1], [0.95, 0.95, 0.95], false, true)
  add_ring(road, outer, outer + 1.0, 0.03, 160, [0.9, 0.1, 0.1], [0.95, 0.95, 0.95], false, true)
  add_quad(road, [inner, 0.04, -1.0], [inner, 0.04, 1.0], [outer, 0.04, 1.0], [outer, 0.04, -1.0], [0.0, 1.0, 0.0], [0.95, 0.95, 0.95])
  gpu_world.push(upload(gl, road))
  trees = mesh_new()
  for i in 0..tree_count {
    a = 2.0 * pi() * i / tree_count + random() * 0.04
    d = outer + 6.0 + random() * 60.0
    if i % 3 == 0 { d = inner - 6.0 - random() * (inner * 0.6) }
    add_tree(trees, d * cos(a), d * sin(a), 5.0 + random() * 6.0)
  }
  gpu_world.push(upload(gl, trees))
  sky = mesh_new()
  add_sky(sky, 800.0, 32, 8, sky_top, sky_horizon)
  gpu_sky = upload(gl, sky)
}

fn build_cars() {
  player = new_car(track_radius - track_width / 4.0, 0.0, 0.0, player_color, "Вы")
  cars.push(player)
  for i in 0..opponents {
    lane = track_radius + track_width / 4.0
    if i % 2 == 1 { lane = track_radius - track_width / 4.0 }
    c = new_car(lane, -7.0 * (i + 1), 0.0, opponent_colors[i % opponent_colors.len], "Соперник " + str(i + 1))
    c["lane"] = lane
    c["target"] = max_speed * (0.62 + 0.06 * (i % 4))
    cars.push(c)
  }
  for c in cars { gpu_cars.push(upload(gl, build_car(c["color"]))) }
}

fn place_of(car: map<str,any>) -> int {
  order = standings(cars)
  for i in 0..order.len {
    if order[i]["name"] == car["name"] { return i + 1 }
  }
  return order.len
}

fn update(dt: float) {
  player = cars[0]
  throttle = 0.0
  brake = 0.0
  steer = 0.0
  if pressed("ArrowUp") || pressed("w") { throttle = 1.0 }
  if pressed("ArrowDown") || pressed("s") { brake = 1.0 }
  if pressed("ArrowLeft") || pressed("a") { steer = 1.0 }
  if pressed("ArrowRight") || pressed("d") { steer = -1.0 }
  step_car(player, throttle, brake, steer, dt, track_radius, track_width, max_speed)
  for i in 1..cars.len {
    c = cars[i]
    ctl = ai_controls(c, track_radius, 14.0)
    step_car(c, ctl[0], ctl[1], ctl[2], dt, track_radius, track_width, max_speed)
  }
  if player["lap"] >= laps {
    finished = true
    result = "Финиш! Место " + str(place_of(player)) + " из " + str(cars.len) + ". R — заново"
  }
}

fn draw() {
  w = window.innerWidth
  h = window.innerHeight
  if canvas.width != w || canvas.height != h {
    canvas.width = w
    canvas.height = h
  }
  player = cars[0]
  fx = sin(player["heading"])
  fz = cos(player["heading"])
  eye = [player["x"] - fx * camera_distance, camera_height, player["z"] - fz * camera_distance]
  target = [player["x"] + fx * 6.0, 1.0, player["z"] + fz * 6.0]
  view_proj = mat_multiply(mat_perspective(1.0, w / h, 0.5, 2000.0), mat_look_at(eye, target, [0.0, 1.0, 0.0]))
  begin_frame(gl, renderer, w, h, sky_horizon, track_radius * 1.2, track_radius * 4.0)
  draw_mesh(gl, renderer, gpu_sky, mat_translation(eye[0], 0.0, eye[2]), view_proj, 1.0)
  for g in gpu_world { draw_mesh(gl, renderer, g, mat_identity(), view_proj, 0.0) }
  for i in 0..cars.len {
    c = cars[i]
    draw_mesh(gl, renderer, gpu_cars[i], mat_multiply(mat_translation(c["x"], 0.0, c["z"]), mat_rotation_y(c["heading"])), view_proj, 0.0)
  }
  lap = min(player["lap"] + 1, laps)
  text = title + " · круг " + str(max(lap, 1)) + "/" + str(laps) + " · место " + str(place_of(player)) + "/" + str(cars.len) + " · " + str(round(abs(player["speed"]) * 3.6)) + " км/ч"
  if finished { text = result }
  hud.textContent = text
}

fn frame(t: float) {
  dt = (t - last_time) / 1000.0
  if dt > 0.05 { dt = 0.05 }
  last_time = t
  if !finished { update(dt) }
  draw()
  requestAnimationFrame(frame)
}

fn start() {
  canvas = document.getElementById("game")
  hud = document.getElementById("hud")
  gl = canvas.getContext("webgl")
  if gl == nil {
    hud.textContent = "Нужен браузер с WebGL"
    return
  }
  renderer = create_renderer(gl)
  build_world()
  build_cars()
  window.addEventListener("keydown", on_key_down)
  window.addEventListener("keyup", on_key_up)
  last_time = performance.now()
  requestAnimationFrame(frame)
}

start()'),

('game3d', 'page', 9, 'index.html', '', 'c:browser', 'Страница игры: холст, табло, подсказка управления.',
'<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{title}}</title>
<style>
  html, body { margin: 0; height: 100%; overflow: hidden; background: #000; }
  canvas { display: block; width: 100vw; height: 100vh; }
  #hud { position: fixed; left: 16px; top: 12px; color: #fff; font: 600 17px/1.4 system-ui, sans-serif; text-shadow: 0 1px 3px #000; }
  #help { position: fixed; left: 16px; bottom: 12px; color: #fff; opacity: 0.85; font: 14px system-ui, sans-serif; text-shadow: 0 1px 3px #000; }
</style>
</head>
<body>
<canvas id="game"></canvas>
<div id="hud"></div>
<div id="help">↑ / W — газ · ↓ / S — тормоз · ← → / A D — руль · R — заново. Написала Рита по указаниям Алисы.</div>
<script type="module" src="src/game.js"></script>
</body>
</html>');
