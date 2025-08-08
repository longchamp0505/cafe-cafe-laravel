document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');

    if (form) {
        form.addEventListener('submit', function(e) {
            let errors = [];
            let name = document.getElementById('name').value.trim();
            let kana = document.getElementById('kana').value.trim();
            let email = document.getElementById('email').value.trim();
            let body = document.getElementById('body').value.trim();

            if (!name || name.length > 10) {
                errors.push('氏名は必須入力です。10文字以内で入力してください。');
            }
            if (!kana || kana.length > 10) {
                errors.push('フリガナは必須入力です。10文字以内で入力してください。');
            }
            if (!email.match(/^[^@]+@[^@]+\.[^@]+$/)) {
                errors.push('メールアドレスは正しくご入力ください。');
            }
            if (!body) {
                errors.push('お問い合わせ内容は必須入力です。');
            }

            if (errors.length > 0) {
                e.preventDefault();
                alert(errors.join('\n'));
            }
        });
    }
});
