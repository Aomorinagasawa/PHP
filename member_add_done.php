<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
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

            $dbh=new PDO('sqlite:kadai.db');
            $dbh->exec('CREATE TABLE IF NOT EXISTS member(id INTEGER PRIMARY KEY,name TEXT,password TEXT,email TEXT,jusyo TEXT)');
            $sql='INSERT INTO member(name,password,email,jusyo)VALUES("'.$name.'","'.$password.'","'.$email.'","'.$jusyo.'")';
            $stmt=$dbh->prepare($sql);
            $stmt->execute();
            $dbh=null;
            
            print '下記内容で登録しました。<br>';
            print'<br>';
            print '氏名：';
            print $name;
            print '<br>';
            print 'パスワード：';
            print $password;
            print '<br>';
            print 'メールアドレス：';
            print $email;
            print '<br>';
            print '住所：';
            print $jusyo;
            print '<br>';
        ?>
    </body>
</html>