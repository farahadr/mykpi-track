<?php
$url = "https://directory.upsi.edu.my/experts/cv/F6997EA6B55A8B36";
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_USERAGENT => "MyKPI-Test",
]);
// Use same CA bundle as controller if available
$cacert = realpath(__DIR__ . '/cacert.pem');
if ($cacert && is_file($cacert)) {
    curl_setopt($ch, CURLOPT_CAINFO, $cacert);
}
$data = curl_exec($ch);
$info = curl_getinfo($ch);
curl_close($ch);
file_put_contents(__DIR__ . '/tmp_upsi_info.json', json_encode($info, JSON_PRETTY_PRINT));
file_put_contents(__DIR__ . '/tmp_upsi_resp.txt', substr($data, 0, 2000));
echo "OK\n";
