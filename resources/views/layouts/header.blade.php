<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ホーム画面</title>
    <!-- CSSやJSの読み込みなど -->
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="alert"><a href="#">新型コロナウイルスに対する取り組みの最新情報をご案内</a></div>
<header>
    <h1 class="concept">あなたの<br>好きな空間を作る。</h1>
    <!-- ナビゲーションなど -->
    <nav>
        <div class="logo"><a href="{{ url('/') }}"><img src="img/logo.png" alt="Cafe"></a></div>
        <div class="g_nav">
            <div class="menu _click"><a href="#introduction">はじめに</a></div>
            <div class="menu _click"><a href="#experience">体験</a></div>
            <div class="menu"><a href="{{ url('/contact') }}">お問い合わせ</a></div>
        </div>    
        @include('layouts._hamburger_menu')
    </nav>
</header>
<div id="overlay">
  <div id="sign_in">
    <h2>ログイン</h2>
    <form action="" method="post">
      <dl>
        <dd><input type="text" name="name" placeholder="メールアドレス"></dd>
        <dd><input type="password" name="pass" placeholder="パスワード"></dd>
        <dd><button type="submit">送　信</button></dd>
      </dl>
      <dl class="sns">
        <dd><button name="twitter"><img src="img/twitter.png"></button></dd>
        <dd><button name="facebook"><img src="img/fb.png"></button></dd>
        <dd><button name="google"><img src="img/google.png"></button></dd>
        <dd><button name="apple"><img src="img/apple.png"></button></dd>
      </dl>
    </form>
  </div>
</div>

