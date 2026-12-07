<!doctype html">
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>アンケート入力</title>
</head>
<body>
<?php
    $nickname=$_POST['nickname'];
    $mailaddress=$_POST['mailaddress'];
    $goiken=$_POST['goiken'];
    
    $nickname= htmlspecialchars($nickname);
    $mailaddress= htmlspecialchars($mailaddress);
    $goiken= htmlspecialchars($goiken);

    if($nickname=='') {
        print 'ニックネームが入力されていません。<br>';
    } else {
        print 'ようこそ';
        print $nickname;
        print '様'; print '<br>';
    }
    if($mailaddress=='') {
        print 'メールアドレスが入力されていません。<br>';
    } else {
        print 'メールアドレス:';
        print $mailaddress;
        print '<br>';
    }
    if($goiken=='') {
        print 'ご意見が入力されていません。<br>';
    } else {
        print 'ご意見[';
        print $goiken;
        print '] <br>';
    }
    if($nickname==''||$mailaddress==''||$goiken=='') {
        print'<form>';
        print'<input type="button" onclick="history.back()" value="戻る">';
        print'</form>';
    } else {
        print'<form method="post" action="thanks.php">';
        print'<input name="nickname" type="hidden" value="'.$nickname.'">';
        print'<input name="mailaddress" type="hidden" value="'.$mailaddress.'">';
        print'<input name="goiken" type="hidden" value="'.$goiken.'">';
        print'<input type="button" onclick="history.back()" value="戻る">';
        print'<input type="submit" value="OK">';
        print'</form>';
    }    
?>
</body>
</html>
