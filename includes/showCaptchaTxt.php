<?php
/*
 * Generates text captcha challange using api of
 * https://textcaptcha.com/
 *
 */

$version = substr('$LastChangedDate: 2022-02-06 09:58:40 +0800 (Sun, 06 Feb 2022) $', 18, 10);
$rev = trim('$Rev: 106 $', "$");

$cptUrl = 'http://api.textcaptcha.com/' . MY_DOMAIN . '.json';
$cpt = json_decode((string) @file_get_contents(
    $cptUrl,
    false,
    stream_context_create(array('http' => array('timeout' => 3)))
), true);

if (!isset($cpt['q'], $cpt['a'])) {
    // fallback challenge: a new sum each time
    $n1 = random_int(2, 20);
    $n2 = random_int(2, 20);
    $cpt = array(
        'q' => "What is $n1 plus $n2? (number)",
        'a' => array(md5((string) ($n1 + $n2)))
    );
    trigger_error("showCaptchaTxt.php: no result from api.textcaptcha.com", E_USER_WARNING);
}

$_SESSION['captcha'] = $cpt['a'];
echo htmlentities($cpt['q']);
