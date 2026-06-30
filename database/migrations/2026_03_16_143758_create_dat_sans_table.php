<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('dat_san', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('san_bong_id');
        $table->unsignedBigInteger('khung_gio_id');

        $table->date('ngay_dat');
        $table->string('trang_thai')->default('cho_duyet');

        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users');
        $table->foreign('san_bong_id')->references('id')->on('san_bong');
        $table->foreign('khung_gio_id')->references('id')->on('khung_gio');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dat_sans');
    }
};
