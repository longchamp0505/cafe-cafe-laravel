<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>お問い合わせ完了画面</title>
<link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/sp.css') }}">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body id="app">
    <header class="contact">
        <nav class="motion">
            <div class="logo"><a href="{{ url('/') }}"><img src="{{ asset('img/logo.png') }}" alt="Cafe"></a></div>
            <div class="g_nav">
                <div class="menu"><a href="/#introduction">はじめに</a></div>
                <div class="menu"><a href="/#experience">体験</a></div>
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

    <section>
        <div class="contact_box">
            <h2>お問い合わせ</h2>
            <div class="complete_msg">
                <p>お問い合わせ頂きありがとうございます。</p>
                <p>送信頂いた件につきましては、当社より折り返しご連絡を差し上げます。</p>
                <p>なお、ご連絡までに、お時間を頂く場合もございますので予めご了承ください。</p>
                <a id="transition" href="{{ url('/') }}">トップへ戻る</a>
            </div>
        </div>
    </section>
    @include('layouts.footer')

        <!-- JS -->
    <script type="text/javascript" src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/contact.js') }}"></script>
</body>
</html>



