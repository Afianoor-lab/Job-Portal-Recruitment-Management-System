<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('role', 50)->nullable();
            $table->string('table_name', 100);
            $table->string('action', 100);
            $table->string('resource_id', 50)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at']);
            $table->index(['table_name', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
      
    }
};
