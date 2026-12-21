<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Documentos em pastas cadastradas no painel, com visibilidade (público, só associados, oculto).
 *
 * - Os tipos fixos (estatuto, ata...) viram pastas; cada documento vai para a pasta do seu tipo.
 * - "Publicado" vira Público; rascunho e arquivado viram Oculto.
 * - Os arquivos saem de public/uploads/documentos/ para storage/app/private/documentos/:
 *   passam a ser entregues por uma rota que confere quem pode abrir cada um.
 */
return new class extends Migration
{
    private const FOLDERS = [
        'estatuto' => 'Estatuto e regimentos',
        'ata' => 'Atas',
        'oficio' => 'Ofícios',
        'formulario' => 'Formulários',
        'politica' => 'Políticas',
        'termo' => 'Termos',
        'marca' => 'Marca e identidade visual',
        'outro' => 'Outros documentos',
    ];

    public function up(): void
    {
        Schema::create('document_folders', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->foreignId('document_folder_id')->nullable()->after('id')->constrained('document_folders')->restrictOnDelete();
            $table->string('visibility', 20)->default('hidden')->after('external_url')->index();
            $table->unsignedBigInteger('file_size')->nullable()->after('file');
        });

        $now = now();
        $folders = [];
        foreach (array_values(self::FOLDERS) as $i => $name) {
            $folders[] = DB::table('document_folders')->insertGetId(['name' => $name, 'sort' => $i + 1, 'created_at' => $now, 'updated_at' => $now]);
        }
        $folderByType = array_combine(array_keys(self::FOLDERS), $folders);

        foreach (DB::table('documents')->get() as $document) {
            DB::table('documents')->where('id', $document->id)->update([
                'document_folder_id' => $folderByType[$document->type] ?? $folderByType['outro'],
                'visibility' => $document->status === 'published' ? 'public' : 'hidden',
                ...$this->moveFile($document->file, 'site', 'private', 'documentos/'),
            ]);
        }

        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropIndex(['status']);
        });
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('type', 20)->default('outro')->index();
            $table->string('status', 20)->default('draft')->index();
        });

        $typeByFolder = DB::table('document_folders')->pluck('name', 'id')
            ->map(fn (string $name) => array_search($name, self::FOLDERS, true) ?: 'outro');

        foreach (DB::table('documents')->get() as $document) {
            DB::table('documents')->where('id', $document->id)->update([
                'type' => $typeByFolder[$document->document_folder_id] ?? 'outro',
                'status' => $document->visibility === 'hidden' ? 'draft' : 'published',
                ...$this->moveFile($document->file, 'private', 'site', 'uploads/documentos/'),
            ]);
        }

        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['document_folder_id']);
            $table->dropIndex(['visibility']);
        });
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['document_folder_id', 'visibility', 'file_size']);
        });
        Schema::dropIfExists('document_folders');
    }

    /** Copia o arquivo para o outro disco, apaga o antigo e devolve as colunas a gravar. */
    private function moveFile(?string $path, string $from, string $to, string $directory): array
    {
        if (blank($path) || str_contains($path, '..') || ! Storage::disk($from)->exists($path)) {
            return [];
        }

        $target = $directory.basename($path);
        if (Storage::disk($to)->exists($target)) {
            $target = $directory.pathinfo($path, PATHINFO_FILENAME).'-'.substr(md5($path), 0, 6).'.'.pathinfo($path, PATHINFO_EXTENSION);
        }

        if (! Storage::disk($to)->writeStream($target, Storage::disk($from)->readStream($path))) {
            throw new RuntimeException("Não foi possível mover o documento {$path}.");
        }

        $result = ['file' => $target];
        if ($to === 'private') {
            $result['file_size'] = Storage::disk($to)->size($target);
        }

        // Só apaga o original enviado pelo painel; arquivos do projeto (fora de uploads/) ficam.
        if ($from === 'private' || str_starts_with($path, 'uploads/')) {
            Storage::disk($from)->delete($path);
        }

        return $result;
    }
};
