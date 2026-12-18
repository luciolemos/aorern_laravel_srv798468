<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Associados e diretoria: quadro social, solicitações de filiação, mandatos,
 * cargos e carteirinhas digitais.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            // Matrícula: <ano NPOR>-<nº> (ex.: 2010-10) quando há dados militares; senão ASSOC-<sequência>.
            $table->string('registration', 30)->unique();
            $table->string('name', 160);
            $table->string('war_name', 60)->nullable();
            $table->string('cpf', 11)->unique();
            $table->string('rg', 40)->nullable();
            $table->string('cam', 40)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('email', 160)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('state', 2)->nullable();
            $table->string('mother_name', 160)->nullable();
            $table->string('father_name', 160)->nullable();
            $table->string('photo')->nullable();
            // Dados do NPOR
            $table->string('npor_year', 4)->nullable();
            $table->string('npor_class', 80)->nullable();
            $table->string('military_number', 10)->nullable();
            $table->string('rank', 60)->nullable();
            $table->string('branch', 120)->nullable();
            $table->string('military_situation', 120)->nullable();
            // Quadro social
            $table->string('category', 20)->default('provisorio')->index();
            $table->string('status', 20)->default('ativo')->index();
            $table->date('joined_on')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('membership_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('email', 160)->index();
            $table->string('password'); // já com hash; vira a senha da conta na aprovação
            $table->string('cpf', 11)->index();
            $table->string('rg', 40);
            $table->string('cam', 40);
            $table->date('birth_date');
            $table->string('phone', 20);
            $table->string('city', 120);
            $table->string('state', 2);
            $table->string('mother_name', 160)->nullable();
            $table->string('father_name', 160)->nullable();
            $table->string('npor_year', 4);
            $table->string('npor_class', 80)->nullable();
            $table->string('military_number', 10);
            $table->string('war_name', 60);
            $table->string('rank', 60);
            $table->string('branch', 120);
            $table->string('military_situation', 120)->nullable();
            $table->string('photo');
            $table->json('documents')->nullable(); // caminhos no disco "private"
            $table->text('applicant_notes')->nullable();
            $table->timestamp('terms_accepted_at');
            $table->string('status', 20)->default('pendente')->index();
            $table->string('category', 20)->default('provisorio');
            $table->text('admin_notes')->nullable();
            $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('complemented_at')->nullable();
            $table->timestamp('notified_at')->nullable();
            $table->text('notification_error')->nullable();
            $table->timestamps();
        });

        Schema::create('board_positions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('group', 120)->nullable(); // Diretoria executiva, Conselho fiscal...
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('board_terms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('status', 20)->default('planned')->index();
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('board_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_term_id')->constrained()->cascadeOnDelete();
            $table->foreignId('board_position_id')->constrained()->restrictOnDelete();
            $table->foreignId('member_id')->constrained()->restrictOnDelete();
            $table->string('panel_role', 20)->nullable(); // operador ou gerente: acesso ao painel pelo cargo
            $table->unsignedInteger('sort')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['board_term_id', 'board_position_id']);
        });

        Schema::create('digital_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->string('code', 40)->unique();
            $table->string('token', 64)->unique();
            $table->string('status', 20)->default('ativa')->index();
            $table->timestamp('issued_at');
            $table->date('valid_until')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->string('revoke_reason')->nullable();
            $table->json('snapshot'); // dados impressos no momento da emissão
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_cards');
        Schema::dropIfExists('board_memberships');
        Schema::dropIfExists('board_terms');
        Schema::dropIfExists('board_positions');
        Schema::dropIfExists('membership_applications');
        Schema::dropIfExists('members');
    }
};
