<?php

use Illuminate\Support\Facades\Route;
use App\Controllers\Home;
use App\Controllers\Migrasi;
use App\Controllers\DummySeeder;
use App\Controllers\Api;
use App\Controllers\Auth;
use App\Controllers\Client;
use App\Controllers\Org;
use App\Controllers\GlobalSto;
use App\Controllers\PayrollScheme;
use App\Controllers\ContractCompensation;
use App\Controllers\Payroll;
use App\Controllers\UmkSeeder;
use App\Controllers\Employee;
use App\Controllers\WorkLocation;
use App\Http\Controllers\WorkLocationController;

use App\Controllers\Contract;
use App\Controllers\Fpk;
use App\Controllers\Ai;

// Main web views
Route::get('/', [Home::class, 'index']);
Route::get('login', [Home::class, 'login']);
Route::get('dashboard', [Home::class, 'dashboard']);
Route::get('calculator', [Home::class, 'calculator']);

// Database migration / seed endpoints
Route::get('migrasi', [Migrasi::class, 'index']);
Route::get('migrasi/seed-ump', [Migrasi::class, 'seedUmp']);
Route::get('seed-dummy', [DummySeeder::class, 'run']);

// Public API routes
Route::prefix('api')->group(function() {
    Route::post('login', [Auth::class, 'login']);
    Route::post('auth/register', [Auth::class, 'register']);
    Route::post('auth/forgot-password', [Auth::class, 'forgotPassword']);
    Route::post('auth/reset-password', [Auth::class, 'resetPassword']);
});

// Authenticated read-only API routes (any authenticated user)
Route::prefix('api')->middleware('role')->group(function() {
    Route::get('clients', [Client::class, 'index']);
    Route::get('clients/schema/{id}', [Client::class, 'getSchema']);
    Route::get('clients/components/{id}', [Client::class, 'getComponents']);

    Route::get('org', [Org::class, 'index']);
    Route::get('positions/client/{id}', [Org::class, 'getPositionsByClient']);

    Route::get('global-divisions', [GlobalSto::class, 'getDivisions']);
    Route::get('global-departments', [GlobalSto::class, 'getDepartments']);
    Route::get('global-positions', [GlobalSto::class, 'getPositions']);

    Route::get('payroll-schemes', [Api::class, 'getPayrollSchemes']);
    Route::get('payroll-schemes-templates', [PayrollScheme::class, 'index']);
    Route::get('payroll-schemes-templates/by-org', [PayrollScheme::class, 'getByOrgStructure']);
    Route::get('payroll-schemes-templates/for-employee', [PayrollScheme::class, 'getSchemeForEmployee']);
    Route::get('payroll-schemes-templates/{id}', [PayrollScheme::class, 'show']);

    Route::get('tax-schemes', [Api::class, 'getTaxSchemes']);
    Route::get('compensation-schemes', [Api::class, 'getCompensationSchemes']);
    Route::get('schedule-templates', [Api::class, 'getScheduleTemplates']);
    Route::get('client-configs', [Api::class, 'getClientConfigs']);
    Route::get('client-configs-mapping/{id}', [Api::class, 'getClientConfigMappings']);

    Route::get('pkwt', [Api::class, 'getPKWT']);
    Route::get('sync-employees-pkwt', [Api::class, 'syncEmployeesPKWTEndpoint']);

    Route::get('contract-compensations', [ContractCompensation::class, 'index']);
    Route::get('contract-compensations/{id}', [ContractCompensation::class, 'show']);

    Route::get('periods', [Api::class, 'getPeriods']);
    Route::get('attendance/{id}', [Api::class, 'getAttendance']);
    Route::get('payroll-results/{id}', [Api::class, 'getPayrollResults']);
    Route::get('slip-details/{id}', [Api::class, 'getSlipDetails']);
    Route::get('export-payroll/{id}', [Api::class, 'exportPayrollCsv']);
    Route::get('payroll-export/{id}', [Api::class, 'exportExcel']);
    Route::get('payroll/status', [Payroll::class, 'getStatus']);
    Route::get('payroll/attendance-summary', [Payroll::class, 'getAttendanceSummary']);
    Route::get('payroll/check', [Payroll::class, 'checkCutOff']);
    Route::get('payroll/slip/{id}', [Payroll::class, 'getSlip']);

    Route::get('minimum-wages', [Api::class, 'getMinimumWages']);
    Route::get('seed-umk', [UmkSeeder::class, 'index']);

    Route::get('client-compensations/{id}', [Api::class, 'getCompensations']);
    Route::get('client-absence-config/{id}', [Api::class, 'getAbsenceConfig']);
    Route::get('check-schema', [Api::class, 'checkSchema']);
    Route::get('preview-payroll', [Api::class, 'previewPayroll']);

    Route::get('notifications', [Api::class, 'getNotifications']);
    Route::post('notifications/dismiss', [Api::class, 'dismissNotification']);

    Route::get('logs', [Api::class, 'getLogs']);
    Route::get('attendance-logs', [Api::class, 'getAttendanceLogs']);
    Route::get('overtime-logs', [Api::class, 'getOvertimeLogs']);
    Route::get('early-arrival', [Api::class, 'getEarlyArrivalLogs']);
    Route::get('holidays', [Api::class, 'getHolidays']);

    Route::get('employees', [Employee::class, 'index']);
    Route::get('employees/{id}', [Employee::class, 'show']);
    Route::get('employees/next-employ-id', [Employee::class, 'nextEmployId']);

    Route::get('work-locations', [WorkLocationController::class, 'index']);
    Route::get('work-locations/{id}', [WorkLocationController::class, 'show']);

    Route::get('contracts/client/{id}', [Contract::class, 'getByClient']);
    Route::get('contracts/{id}', [Contract::class, 'show']);

    Route::get('shift-schemes', [Api::class, 'getShiftSchemes']);
    Route::get('employee-shifts', [Api::class, 'getEmployeeShifts']);

    Route::get('fpk', [Fpk::class, 'index']);
    Route::get('fpk/assignments', [Fpk::class, 'getAssignments']);

    Route::post('ai/summarize-dashboard', [Ai::class, 'summarizeDashboard']);
    Route::post('ai/summarize-payroll', [Ai::class, 'summarizePayroll']);
    Route::post('ai/chat', [Ai::class, 'chat']);
});

// Client CRUD routes (payroll, hc_ops, recruiter, business_development)
Route::prefix('api')->middleware('role:payroll,hc_ops,recruiter,business_development')->group(function() {
    Route::post('clients/bulk', [Api::class, 'createClientBulk']);
    Route::post('clients', [Client::class, 'create']);
    Route::put('clients/{id}', [Client::class, 'update']);
    Route::delete('clients/{id}', [Client::class, 'delete']);
});

// HC Ops management routes
Route::prefix('api')->middleware('role:hc_ops')->group(function() {
    Route::post('clients/schema', [Client::class, 'saveSchema']);
    Route::post('clients/components', [Client::class, 'saveComponent']);
    Route::delete('clients/components/{id}', [Client::class, 'deleteComponent']);

    Route::post('divisions', [Org::class, 'createDivision']);
    Route::post('departments', [Org::class, 'createDepartment']);
    Route::post('positions', [Org::class, 'createPosition']);
    Route::put('org/{segment}/{id}', [Org::class, 'update']);
    Route::delete('org/{segment}/{id}', [Org::class, 'delete']);

    Route::post('global-divisions', [GlobalSto::class, 'createDivision']);
    Route::put('global-divisions/{id}', [GlobalSto::class, 'updateDivision']);
    Route::delete('global-divisions/{id}', [GlobalSto::class, 'deleteDivision']);
    Route::post('global-departments', [GlobalSto::class, 'createDepartment']);
    Route::put('global-departments/{id}', [GlobalSto::class, 'updateDepartment']);
    Route::delete('global-departments/{id}', [GlobalSto::class, 'deleteDepartment']);
    Route::post('global-positions', [GlobalSto::class, 'createPosition']);
    Route::put('global-positions/{id}', [GlobalSto::class, 'updatePosition']);
    Route::delete('global-positions/{id}', [GlobalSto::class, 'deletePosition']);

    Route::post('payroll-schemes', [Api::class, 'createPayrollScheme']);
    Route::put('payroll-schemes/{id}', [Api::class, 'updatePayrollScheme']);
    Route::delete('payroll-schemes/{id}', [Api::class, 'deletePayrollScheme']);
    Route::post('payroll-components', [Api::class, 'createPayrollComponent']);
    Route::put('payroll-components/{id}', [Api::class, 'updatePayrollComponent']);
    Route::delete('payroll-components/{id}', [Api::class, 'deletePayrollComponent']);
    Route::post('payroll-schemes-templates', [PayrollScheme::class, 'create']);
    Route::put('payroll-schemes-templates/{id}', [PayrollScheme::class, 'update']);
    Route::delete('payroll-schemes-templates/{id}', [PayrollScheme::class, 'delete']);
    Route::post('payroll-schemes-templates/toggle-active/{id}', [PayrollScheme::class, 'toggleActive']);

    Route::post('tax-schemes', [Api::class, 'createTaxScheme']);
    Route::put('tax-schemes/{id}', [Api::class, 'updateTaxScheme']);
    Route::delete('tax-schemes/{id}', [Api::class, 'deleteTaxScheme']);

    Route::post('compensation-schemes', [Api::class, 'createCompensationScheme']);
    Route::put('compensation-schemes/{id}', [Api::class, 'updateCompensationScheme']);
    Route::delete('compensation-schemes/{id}', [Api::class, 'deleteCompensationScheme']);
    Route::post('compensation-components', [Api::class, 'createCompensationComponent']);
    Route::put('compensation-components/{id}', [Api::class, 'updateCompensationComponent']);
    Route::delete('compensation-components/{id}', [Api::class, 'deleteCompensationComponent']);

    Route::post('schedule-templates', [Api::class, 'createScheduleTemplate']);
    Route::put('schedule-templates/{id}', [Api::class, 'updateScheduleTemplate']);
    Route::delete('schedule-templates/{id}', [Api::class, 'deleteScheduleTemplate']);

    Route::post('client-configs', [Api::class, 'saveClientConfig']);
    Route::delete('client-configs/{id}', [Api::class, 'deleteClientConfig']);

    Route::post('client-compensations', [Api::class, 'createCompensation']);
    Route::put('client-compensations/{id}', [Api::class, 'updateCompensation']);
    Route::delete('client-compensations/{id}', [Api::class, 'deleteCompensation']);

    Route::post('client-absence-config', [Api::class, 'saveAbsenceConfig']);

    Route::post('contract-compensations/calculate', [ContractCompensation::class, 'calculate']);
    Route::post('contract-compensations/set/{id}', [ContractCompensation::class, 'setCompensation']);
    Route::delete('contract-compensations/{id}', [ContractCompensation::class, 'delete']);
});

// Recruiter & HC Ops routes
Route::prefix('api')->middleware('role:recruiter,hc_ops')->group(function() {
    Route::post('employees', [Employee::class, 'create']);
    Route::put('employees/{id}', [Employee::class, 'update']);
    Route::delete('employees/{id}', [Employee::class, 'delete']);

    Route::post('pkwt', [Api::class, 'createPKWT']);
    Route::delete('pkwt/{id}', [Api::class, 'deletePKWT']);
    Route::post('contracts', [Contract::class, 'create']);
    Route::put('contracts/{id}', [Contract::class, 'update']);
    Route::post('contracts/terminate/{id}', [Contract::class, 'terminate']);
});

// Recruiter only routes
Route::prefix('api')->middleware('role:recruiter')->group(function() {
    Route::post('fpk/assign', [Fpk::class, 'assign']);
    Route::delete('fpk/assignments/{id}', [Fpk::class, 'revokeAssignment']);
});

// Payroll & HC Ops routes
Route::prefix('api')->middleware('role:payroll,hc_ops')->group(function() {
    Route::post('periods', [Api::class, 'createPeriod']);
    Route::post('attendance', [Api::class, 'saveAttendance']);
    Route::post('attendance-bulk', [Api::class, 'saveAttendanceBulk']);
});

// Payroll only routes
Route::prefix('api')->middleware('role:payroll')->group(function() {
    Route::post('minimum-wages', [Api::class, 'saveMinimumWages']);
    Route::post('generate-payroll/{id}', [Api::class, 'generatePayroll']);
    Route::post('payroll/process-bulk', [Payroll::class, 'processBulk']);
    Route::post('upload-manual-payroll', [Api::class, 'uploadManualPayroll']);
});

// HC Ops holidays, shifts, locations, etc.
Route::prefix('api')->middleware('role:hc_ops')->group(function() {
    Route::post('holidays', [Api::class, 'createHoliday']);
    Route::post('holidays/sync', [Api::class, 'syncGoogleHolidays']);
    Route::put('holidays/{id}', [Api::class, 'updateHoliday']);
    Route::delete('holidays/{id}', [Api::class, 'deleteHoliday']);

    Route::post('attendance-logs', [Api::class, 'createAttendanceLog']);
    Route::post('attendance-logs/bulk', [Api::class, 'createAttendanceBulk']);
    Route::put('attendance-logs/{id}', [Api::class, 'updateAttendanceLog']);
    Route::delete('attendance-logs/{id}', [Api::class, 'deleteAttendanceLog']);

    Route::post('shift-schemes', [Api::class, 'createShiftScheme']);
    Route::put('shift-schemes/{id}', [Api::class, 'updateShiftScheme']);
    Route::delete('shift-schemes/{id}', [Api::class, 'deleteShiftScheme']);

    Route::post('employee-shifts', [Api::class, 'assignEmployeeShift']);
    Route::delete('employee-shifts/{id}', [Api::class, 'deleteEmployeeShift']);

    Route::post('work-locations', [WorkLocationController::class, 'create']);
    Route::put('work-locations/{id}', [WorkLocationController::class, 'update']);
    Route::delete('work-locations/{id}', [WorkLocationController::class, 'delete']);

    Route::post('fpk', [Fpk::class, 'create']);
    Route::put('fpk/{id}', [Fpk::class, 'update']);
    Route::delete('fpk/{id}', [Fpk::class, 'delete']);
});

// Client / Superior routes
Route::prefix('api')->middleware('role:client_superior')->group(function() {
    Route::post('approve-payroll/{id}', [Api::class, 'approvePayroll']);
    Route::post('approve-payroll-bulk', [Api::class, 'approvePayrollBulk']);
    Route::post('payroll/approve/{id}', [Payroll::class, 'approve']);
    Route::post('payroll/approve-all', [Payroll::class, 'approveAll']);
    Route::delete('payroll/reject/{id}', [Payroll::class, 'reject']);

    Route::post('overtime-logs', [Api::class, 'createOvertimeLog']);
    Route::put('overtime-logs/{id}', [Api::class, 'updateOvertimeLog']);
    Route::delete('overtime-logs/{id}', [Api::class, 'deleteOvertimeLog']);
    Route::post('overtime-logs/approve/{id}', [Api::class, 'approveOvertimeLog']);
    Route::post('overtime-logs/reject/{id}', [Api::class, 'rejectOvertimeLog']);
    Route::post('overtime-logs/reset/{id}', [Api::class, 'resetOvertimeLog']);
    Route::post('overtime-logs/bulk-approve', [Api::class, 'bulkApproveOvertimeLogs']);
    Route::post('overtime-logs/bulk-reject', [Api::class, 'bulkRejectOvertimeLogs']);
    Route::post('overtime-logs/import', [Api::class, 'importOvertimeLogs']);

    Route::post('early-arrival/approve/{id}', [Api::class, 'approveEarlyArrivalLog']);
    Route::post('early-arrival/reject/{id}', [Api::class, 'rejectEarlyArrivalLog']);
    Route::post('early-arrival/reset/{id}', [Api::class, 'resetEarlyArrivalLog']);
    Route::post('early-arrival/bulk-approve', [Api::class, 'bulkApproveEarlyArrivalLogs']);
    Route::post('early-arrival/bulk-reject', [Api::class, 'bulkRejectEarlyArrivalLogs']);

    Route::post('contract-compensations/approve/{id}', [ContractCompensation::class, 'approve']);
    Route::post('contract-compensations/reject/{id}', [ContractCompensation::class, 'reject']);
});
