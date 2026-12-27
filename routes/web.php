<?php

use App\Http\Controllers\Panel\ApplicationDocumentController;
use App\Http\Controllers\Panel\CardPreviewController;
use App\Http\Controllers\Panel\FeeReceiptController;
use App\Http\Controllers\Panel\FeeReportCsvController;
use App\Http\Controllers\Panel\ReportController;
use App\Http\Controllers\Site;
use App\Http\Middleware\RecordMemberVisit;
use Illuminate\Support\Facades\Route;

/*
 * Site público. O painel (Filament) fica em /painel e registra as próprias rotas.
 */

Route::get('/', Site\HomeController::class)->name('home');
Route::get('/sobre', [Site\PageController::class, 'about'])->name('about');
Route::get('/diretoria', [Site\PageController::class, 'board'])->name('board');
Route::get('/turmas', [Site\NporClassController::class, 'index'])->name('npor-classes');
Route::get('/privacidade', [Site\PageController::class, 'privacy'])->name('privacy');
Route::get('/termos', [Site\PageController::class, 'terms'])->name('terms');
Route::view('/identidade-visual', 'site.brand')->name('brand');
Route::get('/sitemap.xml', Site\SitemapController::class)->name('sitemap');

Route::get('/noticias', [Site\NewsController::class, 'index'])->name('news.index');
Route::get('/noticias/{slug}', [Site\NewsController::class, 'show'])->name('news.show');

Route::get('/galeria', [Site\GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeria/{album:slug}', [Site\GalleryController::class, 'show'])->name('gallery.show');

Route::get('/hinos-e-cancoes', [Site\SongController::class, 'index'])->name('institutional.songs');
Route::get('/hinos-e-cancoes/{song}', [Site\SongController::class, 'show'])->name('institutional.songs.show');
Route::get('/hinos-e-cancoes/{song}/imprimir', [Site\SongController::class, 'print'])->name('institutional.songs.print');
Route::get('/institucional', [Site\InstitutionalController::class, 'index'])->name('institutional.index');
Route::get('/institucional/documentos', [Site\InstitutionalController::class, 'documents'])->name('institutional.documents');
Route::get('/institucional/estatuto', [Site\InstitutionalController::class, 'statute'])->name('institutional.statute');
Route::get('/institucional/{page}', [Site\InstitutionalController::class, 'show'])->name('institutional.show');

Route::get('/contato', [Site\ContactController::class, 'create'])->name('contact');
Route::post('/contato', [Site\ContactController::class, 'store'])->middleware('throttle:forms')->name('contact.store');

// Filiação: pedido público, acompanhamento e complementação (sem conta: e-mail + CPF).
Route::get('/filiacao', [Site\MembershipController::class, 'create'])->name('membership.create');
Route::post('/filiacao', [Site\MembershipController::class, 'store'])->middleware('throttle:forms')->name('membership.store');
Route::get('/filiacao/acompanhar', [Site\MembershipController::class, 'status'])->name('membership.status');
Route::post('/filiacao/acompanhar', [Site\MembershipController::class, 'lookup'])->middleware('throttle:forms')->name('membership.lookup');
Route::post('/filiacao/complementar', [Site\MembershipController::class, 'complement'])->middleware('throttle:forms')->name('membership.complement');
Route::get('/filiacao/municipios/{uf}', [Site\MembershipController::class, 'cities'])->name('membership.cities');

// Guardião, o assistente virtual (só responde com ANTHROPIC_API_KEY no .env).
Route::post('/assistente', [Site\AssistantController::class, 'ask'])->middleware('throttle:assistant')->name('assistant.ask');
Route::get('/assistente', [Site\AssistantController::class, 'history'])->name('assistant.history');

// Arquivo de um documento: confere se é público, só de associados ou oculto.
Route::get('/documentos/{document:slug}', Site\DocumentFileController::class)->name('documents.file');

Route::get('/carteirinha/validar/{token}', [Site\CardController::class, 'validate'])->name('card.validate');

// Área do associado.
Route::middleware('guest')->group(function () {
    Route::get('/entrar', [Site\AuthController::class, 'create'])->name('login');
    Route::post('/entrar', [Site\AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/sair', [Site\AuthController::class, 'destroy'])->name('logout');
    // Painel do associado: uma página por assunto, com o menu lateral (resources/views/site/member/_nav.blade.php).
    // Cada dia de uso fica anotado para o relatório "Acessos dos associados" (só o dia, por 12 meses).
    Route::middleware(RecordMemberVisit::class)->group(function () {
        Route::get('/associado', [Site\MemberAreaController::class, 'show'])->name('member.area');
        Route::get('/associado/dados', [Site\MemberAreaController::class, 'profile'])->name('member.profile');
        Route::put('/associado/dados', [Site\MemberAreaController::class, 'update'])->name('member.update');
        Route::get('/associado/carteirinha', [Site\MemberAreaController::class, 'card'])->name('member.card');
        Route::get('/associado/anuidade', [Site\MemberAreaController::class, 'feePage'])->name('member.fee');
        Route::post('/associado/anuidade', [Site\MemberAreaController::class, 'fee'])->middleware('throttle:10,60')->name('member.fee.store');
        Route::get('/associado/prestacao-de-contas', [Site\MemberAreaController::class, 'accountsPage'])->name('member.accounts');
        Route::get('/associado/documentos', [Site\MemberAreaController::class, 'documents'])->name('member.documents');
        Route::get('/associado/carometro', [Site\MemberAreaController::class, 'roster'])->name('member.roster');
        Route::get('/associado/turma', [Site\MemberAreaController::class, 'classmatesPage'])->name('member.classmates');
        Route::get('/associado/conta', [Site\MemberAreaController::class, 'account'])->name('member.account');
        Route::put('/associado/senha', [Site\MemberAreaController::class, 'password'])->name('member.password');
        Route::put('/associado/privacidade', [Site\MemberAreaController::class, 'privacy'])->name('member.privacy');
    });

    Route::get('/painel-arquivos/filiacao/{application}/{index}', ApplicationDocumentController::class)
        ->whereNumber('index')->name('panel.application-document');
    Route::get('/painel-arquivos/anuidade/{payment}', FeeReceiptController::class)->name('panel.fee-receipt');
    Route::get('/painel-arquivos/arrecadacao.csv', FeeReportCsvController::class)->name('panel.fee-report.csv');
    Route::get('/painel-arquivos/ficha-cadastral', [ReportController::class, 'memberForm'])->name('panel.member-form');
    Route::get('/painel-arquivos/ficha-cadastral/honorario', [ReportController::class, 'honoraryMemberForm'])->name('panel.member-form.honorary');
    Route::get('/painel-arquivos/relatorios/quadro-de-associados', [ReportController::class, 'board'])->name('panel.reports.board');
    Route::get('/painel-arquivos/relatorios/aniversariantes', [ReportController::class, 'birthdays'])->name('panel.reports.birthdays');
    Route::get('/painel-arquivos/relatorios/filiacoes.csv', [ReportController::class, 'applicationsCsv'])->name('panel.reports.applications.csv');
    Route::get('/painel-arquivos/relatorios/turmas', [ReportController::class, 'classes'])->name('panel.reports.classes');
    Route::get('/painel-arquivos/relatorios/turmas.csv', [ReportController::class, 'classesCsv'])->name('panel.reports.classes.csv');
    Route::get('/painel-arquivos/relatorios/lista-nominal', [ReportController::class, 'roster'])->name('panel.reports.roster');
    Route::get('/painel-arquivos/relatorios/lista-nominal.csv', [ReportController::class, 'rosterCsv'])->name('panel.reports.roster.csv');
    Route::get('/painel-arquivos/relatorios/assembleia', [ReportController::class, 'assembly'])->name('panel.reports.assembly');
    Route::get('/painel-arquivos/relatorios/assembleia.csv', [ReportController::class, 'assemblyCsv'])->name('panel.reports.assembly.csv');
    Route::get('/painel-arquivos/relatorios/cadastro-incompleto.csv', [ReportController::class, 'incompleteCsv'])->name('panel.reports.incomplete.csv');
    Route::get('/painel-arquivos/carteirinha/{card}', [CardPreviewController::class, 'card'])->name('panel.card-preview');
    Route::get('/painel-arquivos/associado/{member}/carteirinha-previa', [CardPreviewController::class, 'draft'])->name('panel.card-draft');
});
