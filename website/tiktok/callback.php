<?php require 'lib.php'; $c=cfg();
if(empty($_GET['code'])||empty($_GET['state'])||!hash_equals($_SESSION['tt_state']??'',$_GET['state'])){exit('Ủy quyền TikTok không hợp lệ. <a href="connect.php">Thử lại</a>');}
[$code,$j]=http_json('https://open.tiktokapis.com/v2/oauth/token/','POST',['Content-Type: application/x-www-form-urlencoded'],http_build_query(['client_key'=>$c['client_key'],'client_secret'=>$c['client_secret'],'code'=>$_GET['code'],'grant_type'=>'authorization_code','redirect_uri'=>$c['redirect_uri']]));
if(empty($j['access_token'])){exit('TikTok không cấp token. Kiểm tra cấu hình app.');}
$_SESSION['tt_access']=$j['access_token']; $_SESSION['tt_open_id']=$j['open_id']??'';
[$c2,$u]=http_json('https://open.tiktokapis.com/v2/user/info/?fields=open_id,display_name,avatar_url','GET',['Authorization: Bearer '.$j['access_token']]);
$_SESSION['tt_name']=$u['data']['user']['display_name']??'Tài khoản TikTok';
header('Location: publish.php?connected=1');
