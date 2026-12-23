-- Архитектура «3D-модель в браузере» (model3d): просмотрщик модели на общих частях 3D (graphics — математика, сетки,
-- WebGL). Камера по орбите вокруг центра модели: мышь — вращать, колесо — приблизить, без мыши — автоповорот.
-- Модель выбирает руководитель из того, что Рита умеет строить (build_model: car, house, tree, rocket, scene).
REPLACE INTO rc_code_arch (id, entity, title_ru, about_ru) VALUES
  ('model3d', 'g:mesh', '3D-модель в браузере на WebGL',
   'Просмотрщик: модель из сеток, освещение, земля, небо, вращение мышью, приближение колесом, автоповорот, число вершин и треугольников. Без загрузок.');

REPLACE INTO rc_code_arch_param (arch, name, type, min, max, def, about_ru) VALUES
  ('model3d', 'title', 'str', NULL, NULL, '3D-модель МИР', 'Название на странице.'),
  ('model3d', 'object', 'enum', NULL, NULL, 'car|house|tree|rocket|scene', 'Что построить: car — автомобиль, house — дом, tree — дерево, rocket — ракета, scene — дом с деревьями.'),
  ('model3d', 'color', 'color', NULL, NULL, '[0.85, 0.1, 0.1]', 'Основной цвет модели (кузов, стены, корпус).'),
  ('model3d', 'accent', 'color', NULL, NULL, '[0.55, 0.2, 0.15]', 'Второй цвет (крыша, обтекатель, стабилизаторы).'),
  ('model3d', 'sky_top', 'color', NULL, NULL, '[0.2, 0.42, 0.8]', 'Цвет неба в зените.'),
  ('model3d', 'sky_horizon', 'color', NULL, NULL, '[0.8, 0.88, 0.97]', 'Цвет неба у горизонта.'),
  ('model3d', 'ground', 'color', NULL, NULL, '[0.35, 0.55, 0.3]', 'Цвет площадки под моделью.'),
  ('model3d', 'auto_rotate', 'float', 0, 90, '18', 'Автоповорот, градусов в секунду (0 — стоит).');

REPLACE INTO rc_code_part (arch, role, n, file, needs, entity, about_ru, body) VALUES
('model3d', 'viewer', 10, 'viewer', 'math3d:mat_identity,mat_multiply,mat_translation,mat_perspective,mat_look_at meshes:mesh_new,add_ring,add_sky,build_model render:create_renderer,upload,begin_frame,draw_mesh', 'g:scene', 'Просмотрщик: модель, орбитальная камера, мышь и колесо, автоповорот, табло.',
'title = "{{title}}"
object = "{{object}}"
model_color = {{color}}
accent_color = {{accent}}
sky_top = {{sky_top}}
sky_horizon = {{sky_horizon}}
ground_color = {{ground}}
auto_rotate = {{auto_rotate}}

gl = nil
canvas = nil
hud = nil
renderer = nil
gpu_model = nil
gpu_ground = nil
gpu_sky = nil
center = [0.0, 0.0, 0.0]
size = 1.0
yaw = 0.7
pitch = 0.35
dist = 10.0
dragging = false
last_x = 0.0
last_y = 0.0
last_time = 0.0
stats = ""

# Габариты сетки: наименьшие и наибольшие координаты → центр и размер (картина: g:bbox).
fn bounds(m: map<str,list<float>>) -> list<float> {
  p = m["positions"]
  lo = [p[0], p[1], p[2]]
  hi = [p[0], p[1], p[2]]
  for i in 0..p.len // 3 {
    for k in 0..3 {
      v = p[i * 3 + k]
      if v < lo[k] { lo[k] = v }
      if v > hi[k] { hi[k] = v }
    }
  }
  return [lo[0], lo[1], lo[2], hi[0], hi[1], hi[2]]
}

fn on_down(e: ext) {
  dragging = true
  last_x = e.clientX
  last_y = e.clientY
}

fn on_up(e: ext) { dragging = false }

fn on_move(e: ext) {
  if !dragging { return }
  yaw = yaw - (e.clientX - last_x) * 0.01
  pitch = pitch + (e.clientY - last_y) * 0.01
  if pitch < 0.05 { pitch = 0.05 }
  if pitch > 1.45 { pitch = 1.45 }
  last_x = e.clientX
  last_y = e.clientY
}

fn on_wheel(e: ext) {
  e.preventDefault()
  dist = dist * (1.0 + e.deltaY * 0.001)
  if dist < size * 0.6 { dist = size * 0.6 }
  if dist > size * 8.0 { dist = size * 8.0 }
}

fn setup() {
  m = build_model(object, model_color, accent_color)
  b = bounds(m)
  center = [(b[0] + b[3]) / 2.0, (b[1] + b[4]) / 2.0, (b[2] + b[5]) / 2.0]
  size = max(max(b[3] - b[0], b[4] - b[1]), b[5] - b[2])
  dist = size * 1.9
  stats = str(m["positions"].len // 3) + " вершин · " + str(m["indices"].len // 3) + " треугольников"
  gpu_model = upload(gl, m)
  g = mesh_new()
  add_ring(g, 0.0, size * 4.0, b[1] - 0.01, 64, ground_color, ground_color, false, false)
  r = size * 0.5
  while r < size * 4.0 {
    add_ring(g, r - 0.02, r + 0.02, b[1], 96, [ground_color[0] * 0.8, ground_color[1] * 0.8, ground_color[2] * 0.8], ground_color, false, false)
    r += size * 0.5
  }
  gpu_ground = upload(gl, g)
  sky = mesh_new()
  add_sky(sky, size * 30.0, 32, 8, sky_top, sky_horizon)
  gpu_sky = upload(gl, sky)
}

fn frame(t: float) {
  dt = (t - last_time) / 1000.0
  if dt > 0.05 { dt = 0.05 }
  last_time = t
  if !dragging { yaw = yaw + auto_rotate * pi() / 180.0 * dt }
  w = window.innerWidth
  h = window.innerHeight
  if canvas.width != w || canvas.height != h {
    canvas.width = w
    canvas.height = h
  }
  eye = [center[0] + dist * cos(pitch) * sin(yaw), center[1] + dist * sin(pitch), center[2] + dist * cos(pitch) * cos(yaw)]
  view_proj = mat_multiply(mat_perspective(0.9, w / h, size * 0.05, size * 80.0), mat_look_at(eye, center, [0.0, 1.0, 0.0]))
  begin_frame(gl, renderer, w, h, sky_horizon, size * 6.0, size * 25.0)
  draw_mesh(gl, renderer, gpu_sky, mat_translation(eye[0], 0.0, eye[2]), view_proj, 1.0)
  draw_mesh(gl, renderer, gpu_ground, mat_identity(), view_proj, 0.0)
  draw_mesh(gl, renderer, gpu_model, mat_identity(), view_proj, 0.0)
  hud.textContent = title + " · " + stats
  requestAnimationFrame(frame)
}

fn start() {
  canvas = document.getElementById("view")
  hud = document.getElementById("hud")
  gl = canvas.getContext("webgl")
  if gl == nil {
    hud.textContent = "Нужен браузер с WebGL"
    return
  }
  renderer = create_renderer(gl)
  setup()
  canvas.addEventListener("pointerdown", on_down)
  window.addEventListener("pointerup", on_up)
  window.addEventListener("pointermove", on_move)
  canvas.addEventListener("wheel", on_wheel, {"passive": false})
  last_time = performance.now()
  requestAnimationFrame(frame)
}

start()'),

('model3d', 'page', 11, 'index.html', '', 'c:browser', 'Страница просмотрщика.',
'<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{title}}</title>
<style>
  html, body { margin: 0; height: 100%; overflow: hidden; background: #000; }
  canvas { display: block; width: 100vw; height: 100vh; cursor: grab; touch-action: none; }
  #hud { position: fixed; left: 16px; top: 12px; color: #fff; font: 600 17px/1.4 system-ui, sans-serif; text-shadow: 0 1px 3px #000; }
  #help { position: fixed; left: 16px; bottom: 12px; color: #fff; opacity: 0.85; font: 14px system-ui, sans-serif; text-shadow: 0 1px 3px #000; }
</style>
</head>
<body>
<canvas id="view"></canvas>
<div id="hud"></div>
<div id="help">Мышь — вращать · колесо — приблизить. Модель построила Рита по указаниям Алисы.</div>
<script type="module" src="src/viewer.js"></script>
</body>
</html>');
