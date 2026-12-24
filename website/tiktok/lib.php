<?php
session_start();
function cfg(){ static $c=null; if($c===null){ $p=__DIR__.'/../tiktok-config.php'; if(!file_exists($p)){http_response_code(503);exit('Chưa cấu hình TikTok (thiếu tiktok-config.php).');} $c=require $p;} return $c; }
function http_json($url,$method='GET',$headers=[],$body=null){$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_HTTPHEADER=>$headers,CURLOPT_TIMEOUT=>60]);if($body!==null)curl_setopt($ch,CURLOPT_POSTFIELDS,$body);$r=curl_exec($ch);$code=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);return [$code,json_decode($r,true),$r];}
function token(){ if(empty($_SESSION['tt_access'])){header('Location: connect.php');exit;} return $_SESSION['tt_access']; }
