-- Электроника: новейшие этапы развития стандартов, учебных платформ и связи.
-- Метка строк — source = 'world:electronics/140'. Договор — Rita/docs/24-WORLD-DOMAINS.md, раздел 7.
-- Источники: Raspberry Pi Foundation; Connectivity Standards Alliance; Wi-Fi Alliance;
-- Bluetooth SIG; HDMI Forum.

DELETE FROM rita_history WHERE source LIKE 'world:electronics/140%';

REPLACE INTO rita_history (domain, n, year, when_ru, note_ru, concept, source) VALUES
  ('dom:technology.electronics', 22, 2023, '2023', 'В 2023 году Raspberry Pi Foundation выпустила Raspberry Pi 5 с более производительным микропроцессором и поддержкой современных интерфейсов.', 'obj:printed_circuit_board', 'world:electronics/140 — Raspberry Pi Foundation, «Raspberry Pi 5»'),
  ('dom:technology.electronics', 23, 2023, '2023', 'В 2023 году Connectivity Standards Alliance опубликовала спецификацию Matter 1.2 для совместимой работы устройств умного дома.', 'obj:electronics', 'world:electronics/140 — Connectivity Standards Alliance, «Matter 1.2»'),
  ('dom:technology.electronics', 24, 2024, '2024', 'В 2024 году Wi-Fi Alliance запустила программу сертификации Wi-Fi CERTIFIED 7 для устройств беспроводной связи нового поколения.', 'obj:antenna', 'world:electronics/140 — Wi-Fi Alliance, «Wi-Fi CERTIFIED 7»'),
  ('dom:technology.electronics', 25, 2024, '2024', 'В 2024 году Connectivity Standards Alliance опубликовала спецификацию Matter 1.3 с новыми возможностями управления бытовыми устройствами и энергией.', 'obj:electronics', 'world:electronics/140 — Connectivity Standards Alliance, «Matter 1.3»'),
  ('dom:technology.electronics', 26, 2024, '2024', 'В 2024 году Bluetooth SIG опубликовала основную спецификацию Bluetooth 6.0 с усовершенствованиями беспроводной связи и определения расстояния.', 'obj:antenna', 'world:electronics/140 — Bluetooth SIG, «Bluetooth Core Specification Version 6.0»'),
  ('dom:technology.electronics', 27, 2024, '2024', 'В 2024 году Raspberry Pi Foundation представила Raspberry Pi AI Kit как доступное расширение для локальной обработки задач искусственного интеллекта.', 'obj:printed_circuit_board', 'world:electronics/140 — Raspberry Pi Foundation, «Raspberry Pi AI Kit»'),
  ('dom:technology.electronics', 28, 2025, '2025', 'В 2025 году HDMI Forum опубликовал спецификацию HDMI 2.2 с увеличенной пропускной способностью для передачи цифрового изображения и звука.', 'obj:connector', 'world:electronics/140 — HDMI Forum, «HDMI Specification 2.2»'),
  ('dom:technology.electronics', 29, 2025, '2025', 'В 2025 году Bluetooth SIG опубликовала основную спецификацию Bluetooth 6.1 с усовершенствованиями радиосвязи и энергосбережения.', 'obj:antenna', 'world:electronics/140 — Bluetooth SIG, «Bluetooth Core Specification Version 6.1»');
