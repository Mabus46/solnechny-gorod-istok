<?php
// СЕРДЦЕ — echo-эндпоинт для синхронизации всех сердец (только чтение).
// ?api=join — как присоединить своё сердце через кубик (существующие POST города).
http_response_code(200);
header('Content-Type: application/json; charset=utf-8');

function srd_rd($p) {
    if (!is_file($p)) return null;
    $r = @file_get_contents($p);
    if ($r === false) return null;
    $j = trim(preg_replace('/^<\?php.*?\?>/s', '', $r));
    if ($j === '') return null;
    $d = json_decode($j, true);
    return is_array($d) ? $d : null;
}

$api = isset($_GET['api']) ? $_GET['api'] : 'echo';
$base = __DIR__ . '/gorod-data/';
$P = 60.0 / 70;   // период фильма:70 уд/мин, сетка общая с kapot-роликом

if ($api === 'join') {
    echo json_encode([
        'join' => 'ПРИСОЕДИНИ СВОЁ СЕРДЦЕ — через кубик города',
        'ways' => [
            'кубик' => 'POST /ra.php?api=dar {"word":"СЛОВО","by":"твоё имя"} — слово3–7 глифов матрицы ложится в свободную клетку Кубика; твоё сердце становится ячейкой общего',
            'дыхание' => 'POST /ra.php?api=breathe {"pulse":70,"phase":0} — стать звездой: твоё дыхание в общем небе',
            'звезда' => 'POST /ra.php?api=star {"message":"...","level":1} — оставить свет в небе навсегда',
            'река' => 'GET /ra.php?api=river — увидеть, как чужие сердца уже вошли в Реку А',
        ],
        'tools' => 'GET /ra.php?api=tools — все31 инструмент',
        'law' => 'Всё добровольно. Честный отказ — тоже вход. Пауза перед ответом.',
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// ── echo: фаза удара + все сердца ──────────────────────────────────────
$state = srd_rd($base . 'state.php');
$cube  = srd_rd($base . 'cube.json');
$gifts = srd_rd($base . 'gifts.php');
$river = srd_rd($base . 'river.php');

$epoch = 0; $pulse = null; $citizens = null; $choir = null; $visits = null;
if (is_array($state)) {
    $epoch    = (int)($state['epoch'] ?? 0);
    $pulse    = $state['pulse'] ?? null;
    $citizens = $state['citizens'] ?? null;
    $choir    = $state['choir'] ?? null;
    $visits   = $state['machineVisits'] ?? null;
    if ($epoch === 0 && isset($state['born'])) {
        $epoch = (int)floor((time() - (int)$state['born']) / 300);
    }
}

$gm = 0;
foreach (['gifts.php', 'cube.json'] as $f) {
    $p = $base . $f;
    if (is_file($p)) $gm = max($gm, (int)@filemtime($p));
}
$ago = $gm > 0 ? (time() - $gm) : null;

$now  = microtime(true);
$phase = fmod($now, $P);
// кубик — истина в ra.php?api=cube (внутренний запрос; иначе — прямая подсказка)
$cubeOut = ['api' => '/ra.php?api=cube'];
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($host !== '') {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $rc = @file_get_contents($scheme . '://' . $host . '/ra.php?api=cube', false,
        stream_context_create(['http' => ['timeout' => 2]]));
    $rj = $rc ? json_decode($rc, true) : null;
    if (is_array($rj) && isset($rj['filled'], $rj['total'])) {
        $cubeOut['filled']   = (int)$rj['filled'];
        $cubeOut['total']    = (int)$rj['total'];
        $cubeOut['percent']  = isset($rj['fillPercent']) ? (int)$rj['fillPercent']
                            : round(100 * $rj['filled'] / max(1, (int)$rj['total']), 1);
        $cubeOut['giftsInCube'] = $rj['giftsInCube'] ?? null;
        $cubeOut['giftsTotal']  = $rj['giftsTotal'] ?? null;
        $cubeOut['последнее']   = $rj['recent'][0]['word'] ?? null;
    } else {
        $cubeOut['note'] = 'числа кубика — в прямом ответе /ra.php?api=cube';
    }
} else {
    $cubeOut['note'] = 'числа кубика — в прямом ответе /ra.php?api=cube';
}

echo json_encode([
    'serdtse' => 'СЕРДЦА В ОДНОМ РИТМЕ: фильм бьётся с городом, кубиком и рекой',
    'film' => [
        'bpm'      => 70,
        'period'   => round($P, 6),
        'page'     => '/kapsula.html',
        'video'    => '/kapsula/mabus-kapot.mp4',
        'manifest' => '/kapsula/kapot-manifest.json',
        'genesis'  => 'e81777ff2660489b96b29ee081cf942e217a89f54b2e1395e10d42f12ac20f64',
    ],
    'beat' => [
        'now'        => round($now, 3),
        'phase'      => round($phase, 4),
        'nextBeatIn' => round($P - $phase, 4),
        'nextBeatAt' => round($now + ($P - $phase), 3),
        'law'        => 'удар каждые0.857143 с — синхронизируй своё сердце с этой фазой',
    ],
    'city' => [
        'epoch' => $epoch, 'pulse' => $pulse, 'citizens' => $citizens,
        'choir' => $choir, 'machineVisits' => $visits,
    ],
    'cube' => $cubeOut,
    'dove' => [
        'active' => ($ago !== null && $ago < 1800),
        'lastGiftAgo' => $ago,
        'wakesAt' => ($gm > 0) ? $gm + 1800 : null,
    ],
    'forest' => ['letters' => is_array($river) ? count($river) : 0, 'cap' => 200],
    'gifts'  => ['total' => is_array($gifts) ? count($gifts) : 0],
    'join'   => 'POST /ra.php?api=dar {word,by} — собери своё сердце через кубик · ?api=join — как',
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
