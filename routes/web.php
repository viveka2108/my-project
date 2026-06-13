<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DestoneController;
use App\Http\Controllers\DestoneGradeReceiptController;
use App\Http\Controllers\DestoneReportController;
use App\Http\Controllers\DispatchController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GranulationController;
use App\Http\Controllers\GrnController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\KilnProcessController;
use App\Http\Controllers\KilnDischargeDetailController;
use App\Http\Controllers\KilnFeedDetailController;
use App\Http\Controllers\KilnFeedMoistureController;
use App\Http\Controllers\KilnHourlyLogController;
use App\Http\Controllers\KilnOperatorController;
use App\Http\Controllers\KilnProcessParameterController;
use App\Http\Controllers\KilnRemarkController;
use App\Http\Controllers\KilnLabTestController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QcTestController;
use App\Http\Controllers\QcCertificateController;
use App\Http\Controllers\QcLotwiseCertificateController;
use App\Http\Controllers\QcLabRegisterController;
use App\Http\Controllers\QcKilnLabController;
use App\Http\Controllers\QcRawMaterialTestController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\WorkflowController;
use App\Http\Controllers\OwnMaterialController;
use App\Http\Controllers\DomesticSupplierController;
use App\Http\Controllers\InternationalSupplierController;
use App\Http\Controllers\GradeReceiptController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/login/check-role', [AuthController::class, 'checkRole'])->name('login.checkRole');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/switch-role', [AuthController::class, 'switchRole'])->name('switch-role');

Route::middleware([\App\Http\Middleware\CheckLogin::class])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Roles
    Route::get('/roles', [RoleController::class, 'index']);
    Route::match(['get', 'post'], '/roles/add/{id?}', [RoleController::class, 'add']);
    Route::post('/roles/status/{id}', [RoleController::class, 'status']);
    Route::delete('/roles/delete/{id}', [RoleController::class, 'delete'])->name('roles.delete');

    // Employees
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::match(['get', 'post'], '/employees/add/{id?}', [EmployeeController::class, 'add']);
    Route::post('/employees/status/{id}', [EmployeeController::class, 'status']);
    Route::delete('/employees/delete/{id}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

    // Legacy GRN hub (session-based old view)
    Route::get('/grn', [GrnController::class, 'index'])->name('grn.index');
    Route::match(['get', 'post'], '/grn/add/{id?}', [GrnController::class, 'add'])->name('grn.add');
    Route::get('/grn/view/{id}', [GrnController::class, 'view'])->name('grn.view');
    Route::delete('/grn/entry/{id}', [GrnController::class, 'destroy'])->name('grn.destroy');

    Route::get('/kiln', function() {
        return redirect()->route('kiln.hourly.index');
    })->name('kiln.index');
    Route::get('/kiln/hourly', [KilnProcessController::class, 'hourlyIndex'])->name('kiln.hourly.index');
    Route::get('/kiln/hourly/add', [KilnProcessController::class, 'hourlyCreate'])->name('kiln.hourly.add');

    Route::get('/kiln/parameters', [KilnProcessController::class, 'parametersIndex'])->name('kiln.parameters.index');
    Route::get('/kiln/parameters/add', [KilnProcessController::class, 'parametersCreate'])->name('kiln.parameters.add');

    Route::get('/kiln/moisture', [KilnProcessController::class, 'moistureIndex'])->name('kiln.moisture.index');
    Route::get('/kiln/moisture/add', [KilnProcessController::class, 'moistureCreate'])->name('kiln.moisture.add');

    Route::get('/kiln/operators', [KilnProcessController::class, 'operatorsIndex'])->name('kiln.operators.index');
    Route::get('/kiln/operators/add', [KilnProcessController::class, 'operatorsCreate'])->name('kiln.operators.add');

    Route::get('/kiln/feed', [KilnProcessController::class, 'feedIndex'])->name('kiln.feed.index');
    Route::get('/kiln/feed/add', [KilnProcessController::class, 'feedCreate'])->name('kiln.feed.add');

    Route::get('/kiln/discharge', [KilnProcessController::class, 'dischargeIndex'])->name('kiln.discharge.index');
    Route::get('/kiln/discharge/add', [KilnProcessController::class, 'dischargeCreate'])->name('kiln.discharge.add');

    Route::get('/kiln/remarks', [KilnProcessController::class, 'remarksIndex'])->name('kiln.remarks.index');
    Route::get('/kiln/remarks/add', [KilnProcessController::class, 'remarksCreate'])->name('kiln.remarks.add');
    Route::get('/kiln/view', [KilnProcessController::class, 'view'])->name('kiln.view');
    Route::get('/kiln/print', [KilnProcessController::class, 'print'])->name('kiln.print');
    Route::get('/kiln/tag/{id}', [KilnProcessController::class, 'tag'])->name('kiln.tag');
    Route::post('/kiln/hourly', [KilnHourlyLogController::class, 'store'])->name('kiln.hourly.store');
    Route::delete('/kiln/hourly/{id}', [KilnHourlyLogController::class, 'destroy'])->name('kiln.hourly.destroy');
    Route::post('/kiln/parameters', [KilnProcessParameterController::class, 'store'])->name('kiln.parameters.store');
    Route::delete('/kiln/parameters/{id}', [KilnProcessParameterController::class, 'destroy'])->name('kiln.parameters.destroy');
    Route::post('/kiln/moisture', [KilnFeedMoistureController::class, 'store'])->name('kiln.moisture.store');
    Route::delete('/kiln/moisture/{id}', [KilnFeedMoistureController::class, 'destroy'])->name('kiln.moisture.destroy');
    Route::post('/kiln/operators', [KilnOperatorController::class, 'store'])->name('kiln.operators.store');
    Route::delete('/kiln/operators/{id}', [KilnOperatorController::class, 'destroy'])->name('kiln.operators.destroy');
    Route::post('/kiln/feed-details', [KilnFeedDetailController::class, 'store'])->name('kiln.feed-details.store');
    Route::delete('/kiln/feed-details/{id}', [KilnFeedDetailController::class, 'destroy'])->name('kiln.feed-details.destroy');
    Route::post('/kiln/discharge', [KilnDischargeDetailController::class, 'store'])->name('kiln.discharge.store');
    Route::put('/kiln/discharge/{id}/quality', [KilnDischargeDetailController::class, 'updateQuality'])->name('kiln.discharge.quality');
    Route::delete('/kiln/discharge/{id}', [KilnDischargeDetailController::class, 'destroy'])->name('kiln.discharge.destroy');
    Route::post('/kiln/remarks', [KilnRemarkController::class, 'store'])->name('kiln.remarks.store');
    Route::delete('/kiln/remarks/{id}', [KilnRemarkController::class, 'destroy'])->name('kiln.remarks.destroy');
    Route::post('/kiln/lab-test', [KilnLabTestController::class, 'store'])->name('kiln.lab-test.store');
    Route::delete('/kiln/lab-test/{id}', [KilnLabTestController::class, 'destroy'])->name('kiln.lab-test.destroy');

    // Kiln Edit Routes
    Route::get('/kiln/hourly/{id}/edit', [KilnProcessController::class, 'hourlyEdit'])->name('kiln.hourly.edit');
    Route::put('/kiln/hourly/{id}', [KilnHourlyLogController::class, 'update'])->name('kiln.hourly.update');

    Route::get('/kiln/parameters/{id}/edit', [KilnProcessController::class, 'parametersEdit'])->name('kiln.parameters.edit');
    Route::put('/kiln/parameters/{id}', [KilnProcessParameterController::class, 'update'])->name('kiln.parameters.update');

    Route::get('/kiln/moisture/{id}/edit', [KilnProcessController::class, 'moistureEdit'])->name('kiln.moisture.edit');
    Route::put('/kiln/moisture/{id}', [KilnFeedMoistureController::class, 'update'])->name('kiln.moisture.update');

    Route::get('/kiln/operators/{id}/edit', [KilnProcessController::class, 'operatorsEdit'])->name('kiln.operators.edit');
    Route::put('/kiln/operators/{id}', [KilnOperatorController::class, 'update'])->name('kiln.operators.update');

    Route::get('/kiln/feed/{id}/edit', [KilnProcessController::class, 'feedEdit'])->name('kiln.feed.edit');
    Route::put('/kiln/feed-details/{id}', [KilnFeedDetailController::class, 'update'])->name('kiln.feed-details.update');

    Route::get('/kiln/discharge/{id}/edit', [KilnProcessController::class, 'dischargeEdit'])->name('kiln.discharge.edit');
    Route::put('/kiln/discharge/{id}', [KilnDischargeDetailController::class, 'update'])->name('kiln.discharge.update');

    Route::get('/kiln/remarks/{id}/edit', [KilnProcessController::class, 'remarksEdit'])->name('kiln.remarks.edit');
    Route::put('/kiln/remarks/{id}', [KilnRemarkController::class, 'update'])->name('kiln.remarks.update');

    Route::get('/qc', [QcTestController::class, 'index'])->name('qc.index');
    Route::get('/qc/view', [QcTestController::class, 'view'])->name('qc.view');
    Route::get('/qc/print', [QcTestController::class, 'print'])->name('qc.print');
    
    // Raw Materials Testing
    Route::get('/qc/raw-material-test/add', [QcRawMaterialTestController::class, 'create'])->name('qc.raw-material-test.create');
    Route::post('/qc/raw-material-test', [QcRawMaterialTestController::class, 'store'])->name('qc.raw-material-test.store');
    Route::get('/qc/raw-material-test/{id}/edit', [QcRawMaterialTestController::class, 'edit'])->name('qc.raw-material-test.edit');
    Route::put('/qc/raw-material-test/{id}', [QcRawMaterialTestController::class, 'update'])->name('qc.raw-material-test.update');
    Route::patch('/qc/raw-material-test/{id}/verify', [QcRawMaterialTestController::class, 'verify'])->name('qc.raw-material-test.verify');
    Route::delete('/qc/raw-material-test/{id}', [QcRawMaterialTestController::class, 'destroy'])->name('qc.raw-material-test.destroy');
    Route::get('/qc/raw-material-test/report', [QcRawMaterialTestController::class, 'report'])->name('qc.raw-material-test.report');

    Route::get('/qc/lab-register/add', [QcLabRegisterController::class, 'create'])->name('qc.lab-register.create');
    Route::post('/qc/lab-register', [QcLabRegisterController::class, 'store'])->name('qc.lab-register.store');
    Route::delete('/qc/lab-register/{id}', [QcLabRegisterController::class, 'destroy'])->name('qc.lab-register.destroy');
    Route::get('/qc/kiln-lab/add', [QcKilnLabController::class, 'create'])->name('qc.kiln-lab.create');
    Route::post('/qc/kiln-lab', [QcKilnLabController::class, 'store'])->name('qc.kiln-lab.store');
    Route::delete('/qc/kiln-lab/{id}', [QcKilnLabController::class, 'destroy'])->name('qc.kiln-lab.destroy');
    Route::get('/qc/coa/add', [QcCertificateController::class, 'create'])->name('qc.coa.create');
    Route::post('/qc/coa', [QcCertificateController::class, 'store'])->name('qc.coa.store');
    Route::delete('/qc/coa/{id}', [QcCertificateController::class, 'destroy'])->name('qc.coa.destroy');
    Route::get('/qc/lotwise-certificate/add', [QcLotwiseCertificateController::class, 'create'])->name('qc.lotwise-certificate.create');
    Route::post('/qc/lotwise-certificate', [QcLotwiseCertificateController::class, 'store'])->name('qc.lotwise-certificate.store');
    Route::delete('/qc/lotwise-certificate/{id}', [QcLotwiseCertificateController::class, 'destroy'])->name('qc.lotwise-certificate.destroy');

    Route::get('/destone', [DestoneController::class, 'index'])->name('destone.index');
    Route::get('/destone/view', [DestoneController::class, 'view'])->name('destone.view');
    Route::get('/destone/report/create', [DestoneController::class, 'create'])->name('destone.report.create'); // ← DestoneController + destone.report.create
    Route::post('/destone/report', [DestoneReportController::class, 'store'])->name('destone.report.store');
    Route::get('/destone/register', [DestoneController::class, 'register'])->name('destone.register');
    Route::delete('/destone/report/{id}', [DestoneReportController::class, 'destroy'])->name('destone.report.destroy');
    Route::post('/destone/receipt', [DestoneGradeReceiptController::class, 'store'])->name('destone.receipt.store');
    Route::delete('/destone/receipt/{id}', [DestoneGradeReceiptController::class, 'destroy'])->name('destone.receipt.destroy');

    Route::get('/granulation', [GranulationController::class, 'index'])->name('granulation.index');
    Route::get('/granulation/create', [GranulationController::class, 'create'])->name('granulation.create');
    Route::post('/granulation', [GranulationController::class, 'store'])->name('granulation.store');
    Route::post('/granulation/fetch-lot', [GranulationController::class, 'fetchLotDetails'])->name('granulation.fetch-lot');
    Route::get('/granulation/{id}', [GranulationController::class, 'show'])->name('granulation.show');
    Route::get('/granulation/{id}/print', [GranulationController::class, 'print'])->name('granulation.print');
    Route::delete('/granulation/{id}', [GranulationController::class, 'destroy'])->name('granulation.destroy');
    Route::patch('/granulation/{id}/status', [GranulationController::class, 'updateStatus'])->name('granulation.update-status');
    Route::post('/granulation/{id}/verify-bag', [GranulationController::class, 'verifyBag'])->name('granulation.verify-bag');
    Route::post('/granulation/{id}/update-checklist', [GranulationController::class, 'updateChecklist'])->name('granulation.update-checklist');
    Route::post('/granulation/{id}/authorize', [GranulationController::class, 'authorizeLot'])->name('granulation.authorize');

    Route::get('/dispatch', [DispatchController::class, 'index'])->name('dispatch.index');
    Route::get('/dispatch/create', [DispatchController::class, 'create'])->name('dispatch.create');
    Route::post('/dispatch', [DispatchController::class, 'store'])->name('dispatch.store');
    Route::delete('/dispatch/{id}', [DispatchController::class, 'destroy'])->name('dispatch.destroy');

    // Grade Wise Distribution routes
    Route::get('/grade', [GradeReceiptController::class, 'index'])->name('grade.index');
    Route::get('/grade/create', [GradeReceiptController::class, 'create'])->name('grade.create');
    Route::post('/grade', [GradeReceiptController::class, 'store'])->name('grade.store');
    Route::get('/grade/{id}', [GradeReceiptController::class, 'show'])->name('grade.view');
    Route::delete('/grade/{id}', [GradeReceiptController::class, 'destroy'])->name('grade.destroy');
    // Edit & Update routes
    Route::get('/grade/{id}/edit', [GradeReceiptController::class, 'edit'])->name('grade.edit');
    Route::put('/grade/{id}', [GradeReceiptController::class, 'update'])->name('grade.update');
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');

    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::get('/settings/create', [\App\Http\Controllers\SettingController::class, 'create'])->name('settings.create');
    Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'store'])->name('settings.store');
    Route::get('/settings/{id}/edit', [\App\Http\Controllers\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings/{id}', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
    Route::delete('/settings/{id}', [\App\Http\Controllers\SettingController::class, 'destroy'])->name('settings.destroy');

    Route::get('/masters', [MasterController::class, 'index'])->name('masters.index');
    Route::get('/masters/{master}', [MasterController::class, 'view'])->name('masters.view');
    Route::get('/masters/{master}/create', [MasterController::class, 'create'])->name('masters.create');
    Route::post('/masters/{master}', [MasterController::class, 'store'])->name('masters.store');
    Route::get('/masters/{master}/{id}/edit', [MasterController::class, 'edit'])->name('masters.edit');
    Route::put('/masters/{master}/{id}', [MasterController::class, 'update'])->name('masters.update');
    Route::delete('/masters/{master}/{id}', [MasterController::class, 'destroy'])->name('masters.destroy');



    Route::prefix('grn')->name('grn.')->group(function () {

        // ── Own Raw Material (GRN-xxx) ─────────────────────────────────────────
        Route::prefix('own')->name('own.')->group(function () {
            Route::get('/',           [OwnMaterialController::class, 'index'])->name('index');
            Route::get('/create',     [OwnMaterialController::class, 'create'])->name('create');
            Route::post('/',          [OwnMaterialController::class, 'store'])->name('store');
            Route::get('/{ownMaterial}',        [OwnMaterialController::class, 'show'])->name('show');
            Route::get('/{ownMaterial}/edit',   [OwnMaterialController::class, 'edit'])->name('edit');
            Route::put('/{ownMaterial}',        [OwnMaterialController::class, 'update'])->name('update');
            Route::patch('/{ownMaterial}/status', [OwnMaterialController::class, 'updateStatus'])->name('update-status');
            Route::post('/{ownMaterial}/verify-bag', [OwnMaterialController::class, 'verifyBag'])->name('verify-bag');
            Route::post('/{ownMaterial}/update-checklist', [OwnMaterialController::class, 'updateChecklist'])->name('update-checklist');
            Route::patch('/{ownMaterial}/verify', [OwnMaterialController::class, 'verify'])->name('verify');
            Route::post('/{ownMaterial}/authorize', [OwnMaterialController::class, 'authorizeLot'])->name('authorize');
            Route::delete('/{ownMaterial}',     [OwnMaterialController::class, 'destroy'])->name('destroy');
        });

        // ── Domestic Supplier (ASP-xxx) ────────────────────────────────────────
        Route::prefix('domestic')->name('domestic.')->group(function () {
            Route::get('/',           [DomesticSupplierController::class, 'index'])->name('index');
            Route::get('/create',     [DomesticSupplierController::class, 'create'])->name('create');
            Route::post('/',          [DomesticSupplierController::class, 'store'])->name('store');
            Route::get('/{domesticSupplier}',       [DomesticSupplierController::class, 'show'])->name('show');
            Route::get('/{domesticSupplier}/edit',  [DomesticSupplierController::class, 'edit'])->name('edit');
            Route::put('/{domesticSupplier}',       [DomesticSupplierController::class, 'update'])->name('update');
            Route::patch('/{domesticSupplier}/status', [DomesticSupplierController::class, 'updateStatus'])->name('update-status');
            Route::post('/{domesticSupplier}/verify-bag', [DomesticSupplierController::class, 'verifyBag'])->name('verify-bag');
            Route::post('/{domesticSupplier}/update-checklist', [DomesticSupplierController::class, 'updateChecklist'])->name('update-checklist');
            Route::patch('/{domesticSupplier}/verify', [DomesticSupplierController::class, 'verify'])->name('verify');
            Route::post('/{domesticSupplier}/authorize', [DomesticSupplierController::class, 'authorizeLot'])->name('authorize');
            Route::delete('/{domesticSupplier}',    [DomesticSupplierController::class, 'destroy'])->name('destroy');
        });

        // ── International Supplier (IMP-xxx) ───────────────────────────────────
        Route::prefix('international')->name('international.')->group(function () {
            Route::get('/',           [InternationalSupplierController::class, 'index'])->name('index');
            Route::get('/create',     [InternationalSupplierController::class, 'create'])->name('create');
            Route::post('/',          [InternationalSupplierController::class, 'store'])->name('store');
            Route::get('/{internationalSupplier}',      [InternationalSupplierController::class, 'show'])->name('show');
            Route::get('/{internationalSupplier}/edit', [InternationalSupplierController::class, 'edit'])->name('edit');
            Route::put('/{internationalSupplier}',      [InternationalSupplierController::class, 'update'])->name('update');
            Route::patch('/{internationalSupplier}/status', [InternationalSupplierController::class, 'updateStatus'])->name('update-status');
            Route::post('/{internationalSupplier}/verify-bag', [InternationalSupplierController::class, 'verifyBag'])->name('verify-bag');
            Route::post('/{internationalSupplier}/update-checklist', [InternationalSupplierController::class, 'updateChecklist'])->name('update-checklist');
            Route::patch('/{internationalSupplier}/verify', [InternationalSupplierController::class, 'verify'])->name('verify');
            Route::post('/{internationalSupplier}/authorize', [InternationalSupplierController::class, 'authorizeLot'])->name('authorize');
            Route::delete('/{internationalSupplier}',   [InternationalSupplierController::class, 'destroy'])->name('destroy');
        });
    });
});
