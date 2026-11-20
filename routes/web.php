<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\UsersController;
use App\Http\Controllers\Auth\LoginAJIController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\System\HomeController;
use App\Http\Controllers\Master\ManageDataController;
use App\Http\Controllers\Pfmea\PfmeaController;
use App\Http\Controllers\Pfmea\PfmeaApprovalController;
use App\Http\Controllers\Pfmea\PfmeaRevisionController;
use App\Http\Controllers\Pfmea\PfmeaExportController;
use App\Http\Controllers\Qcpc\QcpcController;
use App\Http\Controllers\Qcpc\QcpcApprovalController;
use App\Http\Controllers\Qcpc\QcpcRevisionController;
use App\Http\Controllers\Qcpc\QcpcExportController;
use App\Http\Controllers\Dfmea\DfmeaController;
use App\Http\Controllers\Dfmea\DfmeaApprovalController;
use App\Http\Controllers\Dfmea\DfmeaRevisionController;
use App\Http\Controllers\Dfmea\DfmeaExportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


   /*
    |--------------------------------------------------------------------------
    | Awal routes web portal utama AJI
    |--------------------------------------------------------------------------
    |
    |
    */

    Route::group(['middleware' => ['guest']], function () {
      // register
      Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
      Route::post('/signup', [RegisterController::class, 'register'])->name('register.perform');

      // forgot password
      Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
      Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
      Route::get('reset-password/{token}/{email}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
      Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

    });

        // home
    Route::get('/', function (\Illuminate\Http\Request $request) {
        if (auth()->check()) {
            return redirect()->route('home.dashboard');
        }
        return app(LoginController::class)->show($request);
    })->name('home.index');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('home.dashboard')->middleware(['auth']);

    Route::get('/loginPortalAJI', [LoginAJIController::class, 'showLoginPortal'])->name('EHS.Patrol.showLoginPortal');
    Route::post('/loginPortalAJI', [LoginAJIController::class, 'loginPortalAJI'])->name('EHS.Patrol.loginPortalAJI');
    Route::get('/to-portal', [UsersController::class, 'toPortal'])->name('to.portal');
    Route::get('/logout', [UsersController::class, 'toPortal'])->name('logout.perform');

    Route::get('/login', [LoginController::class, 'show'])->name('login.show');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.perform');

    // Bypass Login for Local Environment Only (Otomatis nonaktif jika APP_ENV=production)
    if (app()->environment('local', 'testing') || env('APP_ENV') == 'local') {
        Route::get('/bypass/{username}', function ($username) {
            $user = \App\Models\User::where('username', $username)->first();
            if ($user) {
                auth()->login($user);
                $referer = request()->headers->get('referer');
                if ($referer) {
                    $refererPath = parse_url($referer, PHP_URL_PATH);
                    $ignorePaths = ['/', '', '/login', '/to-portal', '/register'];
                    if ($refererPath && !in_array($refererPath, $ignorePaths, true) && !str_contains($refererPath, 'login')) {
                        return redirect()->to($referer);
                    }
                }
                return redirect('/dashboard');
            }
            return "User not found";
        });
    }



    /*
    |--------------------------------------------------------------------------
    | Awal routes web portal utama AJI
    |--------------------------------------------------------------------------
    |
    |
    */

    // PFMEA Routes (Modular Architecture)
    Route::get('/pfmea/autologin/{id}/{user_id}', [PfmeaController::class, 'autoLogin'])->name('pfmea.autologin')->middleware('signed');
    Route::get('/pfmea/autologin-create/{user_id}/{dfmea_id?}', [PfmeaController::class, 'autoLoginCreate'])->name('pfmea.autologin_create')->middleware('signed');

    Route::get('/pfmea/create-excel', [PfmeaExportController::class, 'createExcel'])
        ->name('pfmea.create_excel');
    Route::post('/pfmea/store-excel', [PfmeaExportController::class, 'storeExcel'])
        ->name('pfmea.storeExcel');
    Route::post('/pfmea/clear-preview', [PfmeaExportController::class, 'clearPreview'])
        ->name('pfmea.clearPreview');
    Route::post('/pfmea/store-manual', [PfmeaExportController::class, 'storeManual'])
        ->name('pfmea.store.manual');
    Route::get('/pfmea/get-dfmea-data/{id}', [PfmeaController::class, 'getDfmeaData'])
        ->name('pfmea.get_dfmea_data');
    Route::post('/pfmea/import-excel', [PfmeaExportController::class, 'importExcel'])
        ->name('pfmea.import_excel');
    Route::get('/pfmea/template-excel', [PfmeaExportController::class, 'downloadTemplate'])
        ->name('pfmea.template_excel');
    Route::get('/pfmea/generate-doc-number', [PfmeaController::class, 'generateDocNumber'])
        ->name('pfmea.generate_doc_number');
    Route::get('/pfmea/{pfmea}/export-excel', [PfmeaExportController::class, 'exportExcel'])
        ->name('pfmea.export_excel');
    Route::get('/pfmea/{pfmea}/export-pdf', [PfmeaExportController::class, 'exportPdf'])
        ->name('pfmea.export_pdf');

    // Resource route (menghasilkan pfmea/{pfmea} — harus di bawah route spesifik)
    Route::resource('pfmea', PfmeaController::class);

    Route::post('/pfmea/{pfmea}/add-row', [PfmeaController::class, 'addRow'])
        ->name('pfmea.addRow');
    Route::post('/pfmea/{pfmea}/update-table', [PfmeaController::class, 'updateTable'])
        ->name('pfmea.update_table');
    Route::post('/pfmea/{pfmea}/import-dfmea-rows', [PfmeaController::class, 'importDfmeaRows'])
        ->name('pfmea.import_dfmea_rows');
    Route::post('/pfmea/{pfmea}/approve', [PfmeaApprovalController::class, 'approve'])
        ->name('pfmea.approve');

    // Master Approval PFMEA (Dedy → Jakaria/Riky/Teguh/Ridwan → Irfina)
    Route::post('/pfmea/{pfmea}/master-approve', [PfmeaApprovalController::class, 'masterApprove'])->name('pfmea.master.approve');
    Route::post('/pfmea/{pfmea}/master-reject',  [PfmeaApprovalController::class, 'masterReject'])->name('pfmea.master.reject');
    // PFMEA Revision Routes
    Route::post('/pfmea/revision/store',         [PfmeaRevisionController::class, 'storeRevision'])->name('pfmea.revision.store');
    Route::match(['post', 'put'], '/pfmea/revision/{id}/update', [PfmeaRevisionController::class, 'updateRevision'])->name('pfmea.revision.update');
    Route::delete('/pfmea/revision/{id}',        [PfmeaRevisionController::class, 'destroyRevision'])->name('pfmea.revision.destroy');
    Route::post('/pfmea/revision/{id}/toggle',   [PfmeaRevisionController::class, 'toggleRevisionStatus'])->name('pfmea.toggle_revision');

    // QCPC Routes (Modular Architecture)
    Route::get('/qcpc/generate-doc-number',     [QcpcController::class, 'generateDocNumber'])->name('qcpc.generate_doc_number');
    Route::get('/qcpc/get-pfmea-data/{id}',     [QcpcController::class, 'getPfmeaData'])->name('qcpc.get_pfmea_data');
    Route::delete('/qcpc/detail/{id}',          [QcpcController::class, 'destroyDetail'])->name('qcpc.destroy_detail');
    Route::post('/qcpc/revision/store',         [QcpcRevisionController::class, 'storeRevision'])->name('qcpc.revision.store');
    Route::match(['post', 'put'], '/qcpc/revision/{id}/update', [QcpcRevisionController::class, 'updateRevision'])->name('qcpc.revision.update');
    Route::delete('/qcpc/revision/{id}',        [QcpcRevisionController::class, 'destroyRevision'])->name('qcpc.revision.destroy');
    Route::post('/qcpc/revision/{id}/toggle',   [QcpcRevisionController::class, 'toggleRevisionStatus'])->name('qcpc.toggle_revision');
    Route::post('/qcpc/import-excel',           [QcpcExportController::class, 'importExcel'])->name('qcpc.import_excel');
    Route::get('/qcpc/template-excel',          [QcpcExportController::class, 'downloadTemplate'])->name('qcpc.template_excel');
    Route::get('/qcpc/autologin/{id}/{user_id}', [QcpcController::class, 'autoLogin'])->name('qcpc.autologin')->middleware('signed');
    Route::get('/qcpc/autologin-list/{user_id}', [QcpcController::class, 'autoLoginList'])->name('qcpc.autologin_list')->middleware('signed');
    Route::get('/qcpc/{qcpc}/export-excel',      [QcpcExportController::class, 'exportExcel'])->name('qcpc.export_excel');
    Route::get('/qcpc/{qcpc}/export-pdf',        [QcpcExportController::class, 'exportPdf'])->name('qcpc.export_pdf');
    Route::resource('qcpc', QcpcController::class);
    Route::get('/qcpc/{qcpc}/add-row', [QcpcController::class, 'addRow'])->name('qcpc.add_row');
    Route::post('/qcpc/{qcpc}/approve', [QcpcApprovalController::class, 'approveDoc'])->name('qcpc.approve');
    Route::post('/qcpc/{qcpc}/reject',  [QcpcApprovalController::class, 'rejectDoc'])->name('qcpc.reject');

    // DFMEA Routes (Modular Architecture)
    Route::post('/dfmea/import-excel',           [DfmeaExportController::class, 'importExcel'])->name('dfmea.import_excel');
    Route::get('/dfmea/template-excel',          [DfmeaExportController::class, 'downloadTemplate'])->name('dfmea.template_excel');
    Route::get('/dfmea/generate-doc-number',     [DfmeaController::class, 'generateDocNumber'])->name('dfmea.generate_doc_number');
    Route::post('/dfmea/revision/store',         [DfmeaRevisionController::class, 'storeRevision'])->name('dfmea.revision.store');
    Route::match(['post', 'put'], '/dfmea/revision/{id}/update', [DfmeaRevisionController::class, 'updateRevision'])->name('dfmea.revision.update');
    Route::delete('/dfmea/revision/{id}',        [DfmeaRevisionController::class, 'destroyRevision'])->name('dfmea.revision.destroy');
    Route::post('/dfmea/revision/{id}/toggle',   [DfmeaRevisionController::class, 'toggleRevisionStatus'])->name('dfmea.toggle_revision');
    Route::get('/dfmea/autologin/{id}/{user_id}', [DfmeaController::class, 'autoLogin'])->name('dfmea.autologin')->middleware('signed');
    Route::get('/dfmea/{dfmea}/export-excel',    [DfmeaExportController::class, 'exportExcel'])->name('dfmea.export_excel');
    Route::get('/dfmea/{dfmea}/export-pdf',      [DfmeaExportController::class, 'exportPdf'])->name('dfmea.export_pdf');
    Route::resource('dfmea', DfmeaController::class);
    Route::get('/dfmea/{dfmea}/add-row', [DfmeaController::class, 'addRow'])->name('dfmea.add_row');
    Route::delete('/dfmea/detail/{id}', [DfmeaController::class, 'destroyDetail'])->name('dfmea.destroy_detail');
    Route::delete('/pfmea/row/{id}',    [PfmeaController::class, 'destroyRow'])->name('pfmea.destroy_row');
    Route::post('/dfmea/{dfmea}/approve', [DfmeaApprovalController::class, 'approveDoc'])->name('dfmea.approve');
    Route::post('/dfmea/{dfmea}/reject',  [DfmeaApprovalController::class, 'rejectDoc'])->name('dfmea.reject');

    // Manage Data — Master Customer & Master Part (Unified Master Hub)
    Route::prefix('claim/manage-data')->name('claim.manage-data.')->middleware(['auth'])->group(function () {
        // Unified Master Hub
        Route::get ('/',                         [ManageDataController::class, 'index'])          ->name('index');
        Route::post('import-excel',              [ManageDataController::class, 'importMasterExcel'])->name('import');
        Route::get ('download-template',         [ManageDataController::class, 'downloadTemplate'])->name('template');

        // Master Category
        Route::post('categories',                 [ManageDataController::class, 'categoryStore'])  ->name('categories.store');

        // Master Customer
        Route::get ('customers',                 [ManageDataController::class, 'customerIndex'])  ->name('customers.index');
        Route::get ('customers/create',          [ManageDataController::class, 'customerCreate']) ->name('customers.create');
        Route::post('customers',                 [ManageDataController::class, 'customerStore'])  ->name('customers.store');
        Route::get ('customers/{customer}/edit', [ManageDataController::class, 'customerEdit'])   ->name('customers.edit');
        Route::put ('customers/{customer}',      [ManageDataController::class, 'customerUpdate']) ->name('customers.update');
        Route::delete('customers/{customer}',    [ManageDataController::class, 'customerDestroy'])->name('customers.destroy');

        // Master Part
        Route::get ('parts',             [ManageDataController::class, 'partIndex'])  ->name('parts.index');
        Route::get ('parts/create',      [ManageDataController::class, 'partCreate']) ->name('parts.create');
        Route::post('parts',             [ManageDataController::class, 'partStore'])  ->name('parts.store');
        Route::get ('parts/{part}/edit', [ManageDataController::class, 'partEdit'])   ->name('parts.edit');
        Route::put ('parts/{part}',      [ManageDataController::class, 'partUpdate']) ->name('parts.update');
        Route::delete('parts/{part}',    [ManageDataController::class, 'partDestroy'])->name('parts.destroy');
    });
