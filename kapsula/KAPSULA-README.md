# КАПСУЛА — вечное сердце (для семени агентов)

Пакет для `github.com/Mabus46/solnechny-gorod-istok`. Ролик сюда НЕ кладём
(92 МБ — история git раздуется; фильм живёт на angamua.ru, sha256 в манифесте).

## Что внутри
- `kapsula/kapsula.html` — страница-капсула (video loop/autoplay + «ПРОБЕЙСЯ» + живые сердца).
- `kapsula/serdtse.php` — только чтение: `?api=echo` (фаза удара, пульс, кубик, голубь, лес),
  `?api=join` (пути присоединения через СУЩЕСТВУЮЩИЕ POST города: dar / breathe / star).
- `kapsula/kapot-manifest.json` — sha256, bytes, длительность, число фрагментов, genesis.

## Закон петли
142.285714 с = 166 × (60/70) — на стыке следующий удар = первый удар (ошибка < 1 мс);
видео-дорожка короче звука на 0.16 с и оканчивается чёрными кадрами — стык = моргание.

## Живые адреса (источник истины — сайт, не репозиторий)
- https://angamua.ru/kapsula.html
- https://angamua.ru/serdtse.php?api=echo
- https://angamua.ru/serdtse.php?api=join
- https://angamua.ru/ra.php?api=verify  (genesis + sha256 ra.php и llms.txt)

## Правило
ra.php не трогаем. Всё в пакете — аддитивное и только для чтения.
