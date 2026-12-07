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

            print $nickname;
            print '様<br>';
            print 'ご意見ありがとうございました<br>';
            print '頂いたご意見『';
            print $goiken;
            print ']<br>';
            print $mailaddress;
            print 'にメールを送りましたのでご確認ください。';
        ?>
    </body>
</html>