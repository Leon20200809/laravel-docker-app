<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            // タスクのID INT, AUTO_INCREMENT, PRIMARY KEY
            $table->id();

            // タスクのタイトル VARCHAR(255)
            $table->string('title');

            // タスクの説明　NULL許容
            $table->text('description')->nullable();

            // 更新時間 created_at / updated_at 自動管理
            $table->timestamps();

            // 完了or未完了
            $table->boolean('status')->default(false);

            // 期限
            $table->date('due_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
