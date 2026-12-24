<?php require 'lib.php'; $t=token();
[$code,$info]=http_json('https://open.tiktokapis.com/v2/post/publish/creator_info/query/','POST',['Authorization: Bearer '.$t,'Content-Type: application/json; charset=UTF-8'],'{}');
$d=$info['data']??[]; $nick=htmlspecialchars($d['creator_nickname']??$_SESSION['tt_name']??'TikTok');
$opts=$d['privacy_level_options']??['SELF_ONLY'];
?>
<!doctype html><html lang="vi"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Đăng video TikTok — VideoShop AI</title>
<body style="font-family:system-ui;max-width:680px;margin:auto;padding:28px 18px">
<h1>VideoShop AI — Đăng video TikTok</h1>
<p>Đã kết nối tài khoản: <strong><?=$nick?></strong></p>
<form method="post" action="upload.php" enctype="multipart/form-data">
<p><label>Video MP4<br><input type="file" name="video" accept="video/mp4" required></label></p>
<p><label>Mô tả<br><textarea name="title" rows="3" style="width:100%" required></textarea></label></p>
<p><label>Quyền riêng tư<br><select name="privacy_level" required><option value="">— Chọn —</option>
<?php foreach($opts as $o):?><option value="<?=htmlspecialchars($o)?>"><?=htmlspecialchars($o)?></option><?php endforeach;?></select></label></p>
<label><input type="checkbox" name="allow_comment"> Cho phép bình luận</label><br>
<label><input type="checkbox" name="allow_duet"> Cho phép Duet</label><br>
<label><input type="checkbox" name="allow_stitch"> Cho phép Stitch</label>
<p><button type="submit">Đăng lên TikTok</button></p></form>
<p><a href="../dashboard.html">Về trang quản lý</a></p></body></html>
