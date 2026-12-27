<?php
// Liste les MP4 du dossier videos/ : {"3":"videos/...Episode03....mp4"}. Aucun renommage nécessaire.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache');
$v = []; $d = [];
foreach (scandir(__DIR__ . '/videos') as $f) {
    if (!preg_match('/\.mp4$/i', $f) || preg_match('/brouillon|president|annonce|promo/i', $f)) continue;
    if (preg_match('/guerrier_malgre/i', $f)) $n = 41;
    elseif (preg_match('/episode[ _-]*0*(\d{1,2})(?!\d)/i', $f, $m)) $n = (int)$m[1];
    else continue;
    $t = filemtime(__DIR__ . '/videos/' . $f);
    if ($n < 1 || $n > 42 || (isset($d[$n]) && $d[$n] >= $t)) continue; // en double : le plus récent
    $d[$n] = $t; $v[$n] = 'videos/' . rawurlencode($f);
}
echo json_encode((object)$v, JSON_UNESCAPED_SLASHES);
