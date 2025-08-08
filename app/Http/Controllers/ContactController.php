<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\XssController;
use App\Models\Contact;  


class ContactController extends Controller
{
    public function showForm()
    {
        $contacts = Contact::latest()->get(); // 新しい順に全件取得
        return view('contact', compact('contacts'));
    }

    public function confirm(Request $request)
    {
        // XSSサニタイズ
        $inputs = XssController::sanitize($request);

        // バリデーション
        $request->validate([
            'name' => 'required|max:10',
            'kana' => 'required|max:10',
            'tel' => 'nullable|numeric',
            'email' => 'required|email',
            'body' => 'required',
        ], [
            'name.required'  => '氏名は必須入力です。',
            'kana.required'  => 'フリガナは必須入力です。',
            'email.required' => 'メールアドレスは必須入力です。',
            'email.email'    => 'メールアドレスにはメール形式（xxxx@xxxx.xxx)でしか入力出来ません。',
            'body.required'  => 'お問い合わせ内容は必須入力です。',
            'tel.numeric'    => '電話番号には半角数字しか入力出来ません。',
        ]);

        // セッションに保存
        $request->session()->put('contact_input', $inputs);

        return view('confirm', compact('inputs'));
    }


   public function send(Request $request)
    {
        if ($request->input('action') === 'back') {
            return redirect()->route('contact.form')->withInput();
        }

        // セッションから取得（ダイレクトアクセス対策）
        $inputs = $request->session()->get('contact_input');

        if (!$inputs) {
            return redirect()->route('contact.form');
        }

        // DB保存
        Contact::create([
            'name' => $inputs['name'],
            'kana' => $inputs['kana'],
            'tel' => $inputs['tel'],
            'email' => $inputs['email'],
            'body' => $inputs['body'],
        ]);

        // セッション削除
        $request->session()->forget('contact_input');

        return view('complete');
    }


   public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('edit', compact('contact'));
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:10',
            'kana' => 'required|max:10',
            'tel' => 'nullable|numeric',
            'email' => 'required|email',
            'body' => 'required',
        ], [
            'name.required'  => '氏名は必須入力です。',
            'kana.required'  => 'フリガナは必須入力です。',
            'email.required' => 'メールアドレスは必須入力です。',
            'email.email'    => 'メールアドレスにはメール形式（xxxx@xxxx.xxx)でしか入力出来ません。',
            'body.required'  => 'お問い合わせ内容は必須入力です。',
            'tel.numeric'    => '電話番号には半角数字しか入力出来ません。',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->fill($validated);
        $contact->save(); // これで updated_at も自動更新される

        return redirect()->route('complete');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete(); // 論理削除でなく物理削除

        return redirect()->route('contact.form')->with('success', '削除しました');
    }



}
