<?php require 'lib.php'; $c=cfg(); $_SESSION['tt_state']=bin2hex(random_bytes(16));
$url='https://www.tiktok.com/v2/auth/authorize/?'.http_build_query(['client_key'=>$c['client_key'],'scope'=>$c['scopes'],'response_type'=>'code','redirect_uri'=>$c['redirect_uri'],'state'=>$_SESSION['tt_state']]);
header('Location: '.$url);
