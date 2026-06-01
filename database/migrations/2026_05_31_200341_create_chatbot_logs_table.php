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
        Schema::create('chatbot_logs', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('session_id')->nullable()->index();
            $table->text('user_message');
            $table->text('normalized_message')->nullable();
            $table->string('intent')->nullable();
            $table->boolean('rag_mode')->default(true);
            $table->integer('query_time_ms')->nullable();
            $table->integer('ai_response_time_ms')->nullable();
            $table->integer('total_response_time_ms')->nullable();
            $table->integer('results_count')->default(0);
            $table->boolean('is_fallback')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_logs');
    }
};
