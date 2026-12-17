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
        Schema::create('contractors', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\User::class)->primary()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('organization_name')->nullable();
            $table->foreignIdFor(\App\Models\Category::class, 'main_category_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('city');
            $table->text('description')->nullable();
            $table->foreignIdFor(\App\Models\ContractorStatus::class, )->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->text('reject_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contractors');
    }
};
