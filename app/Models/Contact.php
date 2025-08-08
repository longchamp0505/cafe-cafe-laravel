<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name', 'kana', 'tel', 'email', 'body'
    ];

    // created_at, updated_at は timestamps() で自動管理していない場合は以下追加
    public $timestamps = false;
}
