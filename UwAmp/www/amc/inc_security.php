<?php

if(!isset($_SESSION)){
    session_start();
}
// $_SESSION['baran'] = "SAVRAN";
// print_r($_SESSION);

if(!$_SESSION["logged-in"]){
    header("Location: login.php");
    exit;
}


function base64_url_encode($input) {
return strtr(base64_encode($input), '+/=', '._-');
}

function base64_url_decode($input) {
return base64_decode(strtr($input, '._-', '+/='));
}


function encodeLink($id, $action="view"){
    $id = intval($id);
    $action = trim($action);

    $return_arr = array();
    
    $return_arr['id']        = $id;
    $return_arr['action']    = $action;

    $seri_arr   = serialize($return_arr);

    $base64txt  = base64_url_encode($seri_arr);

    return $base64txt;
}



function decodeLink($link){

    // Seri mi kontrolü
    // base 64 mü kontrolü

    $arr_txt = base64_url_decode($link);
    $arr     = unserialize($arr_txt);

    return $arr;

}
