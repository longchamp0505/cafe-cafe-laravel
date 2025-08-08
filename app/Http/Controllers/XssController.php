<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class XssController extends Controller
{
    /**
     * 入力値をサニタイズして返す
     */
    public static function sanitize(Request $request)
    {
        $data = $request->all();
        $sanitized = [];
        $fields = ['name', 'kana', 'tel', 'email', 'body'];

        foreach ($fields as $field) {
            $value = $data[$field] ?? ''; // ← 空欄も含め必ず値を取得
            $sanitized[$field] = trim(strip_tags($value));
        }

        return $sanitized;
    }

}
