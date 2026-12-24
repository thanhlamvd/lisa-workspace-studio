<?php require 'lib.php'; $t=token();
if(empty($_FILES['video']['tmp_name'])||empty($_POST['privacy_level']))exit('Thiếu video hoặc quyền riêng tư.');
$f=$_FILES['video']['tmp_name']; $size=filesize($f);
$payload=['post_info'=>['title'=>mb_substr($_POST['title']??'',0,2200),'privacy_level'=>$_POST['privacy_level'],'disable_comment'=>empty($_POST['allow_comment']),'disable_duet'=>empty($_POST['allow_duet']),'disable_stitch'=>empty($_POST['allow_stitch'])],'source_info'=>['source'=>'FILE_UPLOAD','video_size'=>$size,'chunk_size'=>$size,'total_chunk_count'=>1]];
[$code,$j]=http_json('https://open.tiktokapis.com/v2/post/publish/video/init/','POST',['Authorization: Bearer '.$t,'Content-Type: application/json; charset=UTF-8'],json_encode($payload));
if(empty($j['data']['upload_url']))exit('TikTok từ chối khởi tạo đăng: '.htmlspecialchars(json_encode($j)));
$ch=curl_init($j['data']['upload_url']);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_CUSTOMREQUEST=>'PUT',CURLOPT_HTTPHEADER=>['Content-Type: video/mp4','Content-Length: '.$size,'Content-Range: bytes 0-'.($size-1).'/'.$size],CURLOPT_POSTFIELDS=>file_get_contents($f),CURLOPT_TIMEOUT=>300]);curl_exec($ch);curl_close($ch);
$_SESSION['tt_publish_id']=$j['data']['publish_id'];
header('Location: status.php');
