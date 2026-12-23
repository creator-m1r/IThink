# Игры — навык

Незнакомые среды: Рита сама строит алгоритм из блоков ([47-GAMES](../../../docs/47-GAMES.md)).

| Файл | Что делает |
| --- | --- |
| [`RitaChess.php`](RitaChess.php) | Шахматы для Риты (Rita/docs/47-GAMES.md): Рита пробует ходы, судья — движок Sjeng из приложения Chess в macOS |
| [`RitaCrossword.php`](RitaCrossword.php) | Кроссворд — испытание мышления Риты (D-174): Алиса пишет определения к словам картины мира, Рита отгадывает своим |
| [`RitaLander.php`](RitaLander.php) | Посадка (Rita/docs/47-GAMES.md): аппарат падает под тяжестью, газ толкает вверх. Коснуться земли медленнее |
| [`RitaTennis.php`](RitaTennis.php) | Простейший теннис (Rita/docs/47-GAMES.md): поле, мяч отскакивает от стен и потолка, внизу платформа, которую |
| [`RitaWorlds.php`](RitaWorlds.php) | Ещё четыре незнакомые среды (Rita/docs/47-GAMES.md, раздел 5; D-237l): другое устройство, чем теннис и посадка, — |

Слой и связи файла — `php Rita/tools/layers.php --file=<Класс>`; откуда переехал — `python3 tools/integrate/move-files.py where <имя>`.
