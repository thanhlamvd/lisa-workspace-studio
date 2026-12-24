<?php require 'lib.php'; $t=token(); $id=$_SESSION['tt_publish_id']??'';
[$code,$j]=http_json('https://open.tiktokapis.com/v2/post/publish/status/fetch/','POST',['Authorization: Bearer '.$t,'Content-Type: application/json; charset=UTF-8'],json_encode(['publish_id'=>$id]));
$st=$j['data']['status']??'UNKNOWN';
?>
<!doctype html><html lang="vi"><meta charset="utf-8"><title>Trạng thái đăng TikTok — VideoShop AI</title>
<body style="font-family:system-ui;max-width:680px;margin:auto;padding:28px 18px">
<h1>Trạng thái đăng video</h1><p>Tài khoản: <strong><?=htmlspecialchars($_SESSION['tt_name']??'')?></strong></p>
<p>Publish ID: <?=htmlspecialchars($id)?></p><p>Trạng thái TikTok: <strong><?=htmlspecialchars($st)?></strong></p>
<?php if($st!=='PUBLISH_COMPLETE'):?><p><a href="status.php">Kiểm tra lại</a></p><?php else:?><p>Đăng hoàn tất. Mở app TikTok của tài khoản đã ủy quyền để xác nhận video.</p><?php endif;?>
<p><a href="publish.php">Đăng video khác</a> · <a href="../dashboard.html">Trang quản lý</a></p></body></html>
