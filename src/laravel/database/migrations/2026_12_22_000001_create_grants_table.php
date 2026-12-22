<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grants', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('code', 50)->nullable()->index();
            $table->string('title');
            $table->string('scheme_type', 30)->index();
            $table->string('funding_source', 30)->index();
            $table->unsignedBigInteger('budget_max')->default(0);
            $table->date('open_date');
            $table->date('close_date');
            $table->string('status', 20)->default('open')->index();
            $table->text('summary');
            $table->text('card_summary')->nullable();
            $table->json('eligibility')->nullable();
            $table->string('document_url')->nullable();
            $table->unsignedSmallInteger('duration_months')->nullable();
            $table->string('quota', 100)->nullable();
            $table->json('documents')->nullable();
            $table->json('timeline')->nullable();
            $table->timestamps();

            $table->index(['status', 'close_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grants');
    }
};
