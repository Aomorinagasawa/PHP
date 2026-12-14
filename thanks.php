<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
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

            $dbh=new PDO('sqlite:phpkiso.db');
            $dbh->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            $dbh->exec('CREATE TABLE IF NOT EXISTS anketo(id INTEGER PRIMARY KEY,nickname TEXT,mailaddress TEXT,goiken TEXT)');
            
            $sql='INSERT INTO anketo(nickname,mailaddress,goiken)VALUES("'.$nickname.'","'.$mailaddress.'","'.$goiken.'")';
            $stmt=$dbh->prepare($sql);
            $stmt->execute();

            $dbh=null;

            

            print $nickname;
            print '様<br>';
            print 'ご意見ありがとうございました<br>';
            print '頂いたご意見『';
            print $goiken;
            print '』<br>';
            print $mailaddress;
            print 'にメールを送りましたのでご確認ください。';
        ?>
    </body>
</html>