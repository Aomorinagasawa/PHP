<!doctype html">
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>会員登録</title>
</head>
<body>
<?php
    $name=$_POST['name'];
    $password=$_POST['password'];
    $email=$_POST['email'];
    $jusyo=$_POST['jusyo'];

    $name= htmlspecialchars($name);
    $password= htmlspecialchars($password);
    $email= htmlspecialchars($email);
    $jusyo= htmlspecialchars($jusyo);

    if($name=='') {
        print '会員名が入力されていません。<br>';
    } else {
        print 'ようこそ  ';
        print $name;
        print '  様<br>';
    }
    if($password=='') {
        print 'パスワードが入力されていません。<br>';
    } else {
        print 'パスワード：';
        print $password;
        print '<br>';
    }
    if($email=='') {
        print 'メールアドレスが入力されていません。<br>';
    } else {
        print 'メールアドレス：';
        print $email;
        print '<br>';
    }
    if($jusyo=='') {
        print '住所が入力されていません。<br>';
    } else {
        print '住所：';
        print $jusyo;
        print '<br>';
    }

    if($name==''||$password==''||$email==''||$password==''||$jusyo=='') {
        print'<form>';
        print'<input type="button" onclick="history.back()" value="戻る">';
        print'</form>';
    } else {
        print'<form method="post" action="member_add_done.php">';
        print'<input name="name" type="hidden" value="'.$name.'">';
        print'<input name="password" type="hidden" value="'.$password.'">';
        print'<input name="email" type="hidden" value="'.$email.'">';
        print'<input name="jusyo" type="hidden" value="'.$jusyo.'">';
        print'<input type="button" onclick="history.back()" value="戻る">';
        print'<input type="submit" value="OK">';
        print'</form>';
    }   
?>
</body>
</html>