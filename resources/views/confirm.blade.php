<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>お問い合わせ確認画面</title>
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

 <div class="contact_box">
    <h2>お問い合わせ</h2>
        <form id="contactForm" action="{{ route('contact.send') }}" method="POST">
            @csrf
            <p>下記の内容をご確認の上送信ボタンを押してください</p>
            <p>内容を訂正する場合は戻るを押してください。</p>
            <dl class="confirm">
                <dt>氏名</dt>
                <dd>{{ $inputs['name'] }}</dd>
                <input type="hidden" id="name" name="name" value="{{ $inputs['name'] }}">

                <dt>フリガナ</dt>
                <dd>{{ $inputs['kana'] }}</dd>
                <input type="hidden" id="kana" name="kana" value="{{ $inputs['kana'] }}">

                <dt>電話番号</dt>
                <dd>{{ $inputs['tel'] ?? '' }}</dd>
                <input type="hidden" id="tel" name="tel" value="{{ $inputs['tel'] ?? '' }}">


                <dt>メールアドレス</dt>
                <dd>{{ $inputs['email'] }}</dd>
                <input type="hidden" id="mail" name="email" value="{{ $inputs['email'] }}">

                <dt>お問い合わせ内容</dt>
                <dd>{!! nl2br(e($inputs['body'])) !!}</dd>
                <input type="hidden" id="contact_text" name="body" value="{{ $inputs['body'] }}">

                <dd class="confirm_btn">
                    <button type="submit" id="send" name="action" value="submit">送　信</button>
                    <a href="javascript:history.back();">戻　る</a>
                </dd>
            </dl>
        </form>
    </div>

    @include('layouts.footer')

        <!-- JS -->
    <script type="text/javascript" src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/contact.js') }}"></script>
</body>
</html>
