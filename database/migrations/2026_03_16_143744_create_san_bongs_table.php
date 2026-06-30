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
    Schema::create('san_bong', function (Blueprint $table) {
        $table->id();
        $table->string('ten_san');
        $table->unsignedBigInteger('loai_san_id');
        $table->integer('gia');
        $table->text('mo_ta')->nullable();
        $table->timestamps();

        $table->foreign('loai_san_id')->references('id')->on('loai_san');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('san_bongs');
    }
};
