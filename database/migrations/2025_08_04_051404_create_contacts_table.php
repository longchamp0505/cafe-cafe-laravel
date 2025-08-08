<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->increments('id'); // int 主キー AUTO_INCREMENT
            $table->string('name', 50); // varchar(50) NOT NULL
            $table->string('kana', 50); // varchar(50) NOT NULL
            $table->string('tel', 11)->nullable(); // varchar(11)
            $table->string('email', 100); // varchar(100) NOT NULL
            $table->text('body')->nullable(); // text
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('contacts');
    }
};
