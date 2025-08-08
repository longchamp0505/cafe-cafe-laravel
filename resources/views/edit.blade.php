<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>お問い合わせ編集画面</title>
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

    <section>
        <div class="contact_box">
            <h2>お問い合わせ</h2>

            <form action="{{ route('contact.update', $contact->id) }}" method="post" id="contactForm">
                @csrf
                @method('PUT')

                <h3>下記の項目をご記入の上送信ボタンを押してください</h3>
                <p>送信頂いた件につきましては、当社より折り返しご連絡を差し上げます。</p>
                <p>なお、ご連絡までに、お時間を頂く場合もございますので予めご了承ください。</p>
                <p><span class="required">*</span>は必須項目となります。</p>

                <dl>
                    <dt><label for="name">氏名</label><span class="required">*</span></dt>
                    @if ($errors->has('name'))
                        <dd id="vali_name" style="color: red;">{{ $errors->first('name') }}</dd>
                    @endif
                    <dd><input type="text" name="name" id="name" value="{{ old('name', $contact->name) }}"></dd>

                    <dt><label for="kana">フリガナ</label><span class="required">*</span></dt>
                    @if ($errors->has('kana'))
                        <dd id="vali_kana" style="color: red;">{{ $errors->first('kana') }}</dd>
                    @endif
                    <dd><input type="text" name="kana" id="kana" value="{{ old('kana', $contact->kana) }}"></dd>

                    <dt><label for="tel">電話番号</label></dt>
                    @if ($errors->has('tel'))
                        <dd id="vali_tel" style="color: red;">{{ $errors->first('tel') }}</dd>
                    @endif
                    <dd><input type="text" name="tel" id="tel" value="{{ old('tel', $contact->tel) }}"></dd>

                    <dt><label for="email">メールアドレス</label><span class="required">*</span></dt>
                    @if ($errors->has('email'))
                        <dd id="vali_email" style="color: red;">{{ $errors->first('email') }}</dd>
                    @endif
                    <dd><input type="text" name="email" id="email" value="{{ old('email', $contact->email) }}"></dd>
                </dl>

                <h3><label for="body">お問い合わせ内容をご記入ください<span class="required">*</span></label></h3>
                <dl class="body">
                    @if ($errors->has('body'))
                        <dd id="vali_contact" style="color: red;">{{ $errors->first('body') }}</dd>
                    @endif
                    <dd><textarea name="body" id="body">{{ old('body', $contact->body) }}</textarea></dd>
                    <dd><button type="submit">送　信</button></dd>
                </dl>
            </form>
        </div>
    </section>

    @include('layouts.footer')

    <script type="text/javascript" src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/contact.js') }}"></script>
</body>
</html>
