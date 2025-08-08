<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>お問い合わせ画面</title>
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

            <form action="{{ route('contact.confirm') }}" method="post" id="contactForm">
                @csrf
                <h3>下記の項目をご記入の上送信ボタンを押してください</h3>
                <p>送信頂いた件につきましては、当社より折り返しご連絡を差し上げます。</p>
                <p>なお、ご連絡までに、お時間を頂く場合もございますので予めご了承ください。</p>
                <p><span class="required">*</span>は必須項目となります。</p>
                <dl>
                    <dt><label for="name">氏名</label><span class="required">*</span></dt>
                    @if ($errors->has('name'))
                        <dd id="vali_name" style="color: red;">{{ $errors->first('name') }}</dd>
                    @endif
                    <dd><input type="text" name="name" id="name" placeholder="山田太郎" value="{{ old('name') }}"></dd>

                    <dt><label for="kana">フリガナ</label><span class="required">*</span></dt>
                    @if ($errors->has('kana'))
                        <dd id="vali_kana" style="color: red;">{{ $errors->first('kana') }}</dd>
                    @endif
                    <dd><input type="text" name="kana" id="kana" placeholder="ヤマダタロウ" value="{{ old('kana') }}"></dd>

                    <dt><label for="tel">電話番号</label></dt>
                    @if ($errors->has('tel'))
                        <dd id="vali_tel" style="color: red;">{{ $errors->first('tel') }}</dd>
                    @endif
                    <dd><input type="text" name="tel" id="tel" placeholder="09012345678" value="{{ old('tel') }}"></dd>

                    <dt><label for="email">メールアドレス</label><span class="required">*</span></dt>
                    @if ($errors->has('email'))
                        <dd id="vali_email" style="color: red;">{{ $errors->first('email') }}</dd>
                    @endif
                    <dd><input type="text" name="email" id="email" placeholder="test@test.co.jp" value="{{ old('email') }}"></dd>
                </dl>

                <h3><label for="body">お問い合わせ内容をご記入ください<span class="required">*</span></label></h3>
                <dl class="body">
                    @if ($errors->has('body'))
                        <dd id="vali_contact" style="color: red;">{{ $errors->first('body') }}</dd>
                    @endif
                    <dd><textarea name="body" id="body">{{ old('body') }}</textarea></dd>
                    <dd><button type="submit">送　信</button></dd>
                </dl>

            </form>
        </div>

       @if ($contacts->isNotEmpty())
        <h3 class="contact-list-title">問い合わせ一覧</h3>
        <table class="contact-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>氏名</th>
                    <th>フリガナ</th>
                    <th>電話番号</th>
                    <th>メールアドレス</th>
                    <th>問い合わせ内容</th>
                    <th> </th>
                    <th> </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contacts as $contact)
                <tr>
                    <td>{{ $contact->id }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->kana }}</td>
                    <td>{{ $contact->tel }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->body }}</td>
                    <td>
                        <a id="edit_link" href="{{ route('contact.edit', $contact->id) }}">編集</a>
                    </td>
                    <td>
                        <form action="{{ route('contact.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button id="delete_link" type="submit">削除</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif


    </section>

    @include('layouts.footer')

    <!-- JS -->
    <script type="text/javascript" src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/contact.js') }}"></script>

</body>
</html>
