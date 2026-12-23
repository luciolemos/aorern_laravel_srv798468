<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Pagamentos de anuidade (Estatuto, Art. 46, f e 50, d), lançados pela tesouraria ou enviados pelo associado. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annual_fee_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->decimal('amount', 8, 2);
            $table->date('paid_on');
            $table->string('method', 20);
            $table->string('receipt')->nullable();
            $table->string('status', 20)->default('pendente')->index();
            $table->boolean('sent_by_member')->default(false);
            $table->text('notes')->nullable();
            $table->text('review_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['member_id', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annual_fee_payments');
    }
};
