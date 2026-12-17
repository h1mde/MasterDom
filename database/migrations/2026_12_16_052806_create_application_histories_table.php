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
        Schema::create('application_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\ApplicationStatus::class, )->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('changed_at')->useCurrent();
            $table->foreignIdFor(\App\Models\User::class, 'changed_by')->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(\App\Models\Application::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_histories');
    }
};
