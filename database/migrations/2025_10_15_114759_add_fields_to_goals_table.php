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
        Schema::table('goals', function (Blueprint $table) {
            $table->integer('total_work_days')->default(0); // số công đã làm
            $table->integer('total_money')->default(0); // tổng tiền đã kiếm
            $table->integer('target_work_days')->default(10); // mục tiêu số công (bạn có thể đổi)
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('goals', function (Blueprint $table) {
            //
        });
    }
};
