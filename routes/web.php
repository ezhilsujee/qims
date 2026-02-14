<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\ExpensesController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\MCompanyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ELoginController;
use App\Http\Controllers\EmployeeDashboardController;
// use App\Http\Controllers\EmployeeAuthController;
use App\Http\Controllers\MActivityController;
use App\Http\Controllers\TActivityController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\TaskController;


use App\Http\Controllers\ProjectController;

use App\Http\Controllers\AttendanceController;

use App\Http\Controllers\ProductionEntryController;
use App\Http\Controllers\TaskHistoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\YardController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ShiftAllocationController;



Route::get('/login', [LoginController::class, 'showloginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
// Dashboard route - only accessible after login
Route::middleware('auth:web')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/employee', [EmployeeController::class, 'index'])->name('employee');
    Route::post('/employees/store', [EmployeeController::class, 'store'])->name('employees.store');
   Route::get('/departments/{id}/designations', [EmployeeController::class, 'getDesignations']);

Route::get('/employees/next-id/{company_id}', [EmployeeController::class, 'getNextEmployeeId'])
    ->name('employees.nextId');
Route::get('/employee/{id}', [EmployeeController::class, 'show'])
    ->name('employees.show');

    Route::post('/employees/update/{id}', [EmployeeController::class, 'update'])
    ->name('employees.update');
Route::get('/employees/next-id/{company_id}', [EmployeeController::class, 'nextId'])
     ->name('employees.nextId');

Route::post('/employee-basic-details/{id}', [EmployeeController::class, 'updateBasicDetails'])
     ->name('employee.basicDetails.update');
Route::post('employee/{employeeId}/bank-details', [EmployeeController::class, 'saveOrUpdateBankDetails'])
    ->name('employee.save_or_update_bank_details');
Route::post('/employee/personal-details/save', [EmployeeController::class, 'savePersonalDetails'])
    ->name('employee.personal-details.save');
Route::post('/employees/{id}/emergency-contact', 
    [EmployeeController::class, 'saveEmergencyContact']
)->name('employee.emergency.store');
Route::post('/agent/save', [EmployeeController::class, 'agent_save'])->name('agent.save');
Route::post('/employee/salary/save', [EmployeeController::class, 'saveSalary'])
    ->name('employee.salary.save');
Route::post('/employee/save-family', [EmployeeController::class, 'familymemberssave'])->name('employee.family.save');
Route::post('/employee/education/save', [EmployeeController::class, 'educationaldetailsave'])->name('employee.education.save');
Route::post('/employee/experience/save', [EmployeeController::class, 'saveExperience'])
      ->name('employee.experience.save');
Route::post('/employee/course/save', [EmployeeController::class, 'saveCourse'])
     ->name('employee.course.save');
Route::post('/employee/address/save',[EmployeeController::class, 'Addresssave'])
    ->name('employee.address.save');
Route::post('/employee/interested/save', [EmployeeController::class, 'saveInterested'])
     ->name('employee.interested.save');

Route::get('/companies', [CompanyController::class, 'index'])->name('companies');
Route::post('/companies/store', [CompanyController::class, 'store'])->name('companies.store');
Route::get('/companies/{id}/edit-data', [CompanyController::class, 'editData'])->name('companies.edit');
Route::put('/companies/{id}', [CompanyController::class, 'update'])
    ->name('companies.update');
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
// Fetch contact details for edit (returns JSON)
Route::get('/contacts/{id}/edit', [ContactController::class, 'edit'])->name('contacts.edit');
Route::post('/contacts/{id}', [ContactController::class, 'update'])->name('contacts.update');

Route::get('/rep-activity', [ActivityController::class, 'index'])->name('rep-activity');
Route::post('/rep-activity/store', [ActivityController::class, 'store'])->name('rep-activity.store');
Route::get('/rep-activity/{id}/edit-data', [ActivityController::class, 'editData'])->name('rep-activity.edit');
Route::put('/rep-activity/{id}', [ActivityController::class, 'update'])
    ->name('rep-activity.update');
Route::get('/get-rep-reference/{employee}', [ActivityController::class, 'getRepReference'])
     ->name('rep.reference');
Route::get('/activities/export/excel', [ActivityController::class, 'exportExcel'])
    ->name('activities.export.excel');

Route::get('/view-activity', [ActivityController::class, 'view'])->name('view-activity');
Route::get('/view-activities/filter', [ActivityController::class, 'filter'])
    ->name('view.activities.filter');

Route::get('/view-activities/export-excel', [ActivityController::class, 'exportViewActivity'])
    ->name('view.activities.export.excel');



Route::get('/estimates', [EstimateController::class, 'index'])->name('estimates');
Route::post('/estimates', [EstimateController::class, 'store'])->name('estimates.store');
// Fetch contact details for edit (returns JSON)
Route::get('/estimates/{id}/edit', [EstimateController::class, 'edit'])->name('estimates.edit');
// Update contact via AJAX
Route::post('/estimates/{id}/update', [EstimateController::class, 'update'])->name('estimates.update');
Route::get('/estimates/{id}/print', [EstimateController::class, 'print'])->name('estimates.print');
Route::get('/estimates/{id}/download', [EstimateController::class, 'download'])
    ->name('estimates.download');

Route::get('/quotation-no', [EstimateController::class, 'getQuotationNo'])
     ->name('quotation.no');
Route::get('/company-details/{id}', [EstimateController::class, 'getCompanyDetails'])
     ->name('company.details');
Route::get('/contact-details/{id}', [EstimateController::class, 'getContactDetails'])
     ->name('contact.details');
Route::get('/contact-list/{companyId}', [EstimateController::class, 'getContactByCompany'])
     ->name('contact.list');
Route::get('/contact-reference/{contactId}', [EstimateController::class, 'getReferenceByContact'])
     ->name('contact.reference');

     // Route to get contacts by company ID
Route::get('/company/{company}/contacts', [EstimateController::class, 'getByCompany'])->name('company.contacts');
Route::get('/contacts/{contact}', [EstimateController::class, 'show'])->name('contacts.show');

Route::get('/expenses', [ExpensesController::class, 'index'])->name('expenses');
Route::post('/expenses/store', [ExpensesController::class, 'store'])
    ->name('expenses.store');
Route::get('/expenses/{id}/edit', [ExpensesController::class, 'edit'])->name('expenses.edit');
Route::put('/expenses/{id}', [ExpensesController::class, 'update'])->name('expenses.update');

Route::get('/mcompanies', [MCompanyController::class, 'index'])->name('mcompanies');
Route::post('/mcompanies/store', [MCompanyController::class, 'store'])->name('mcompanies.store');
Route::get('/mcompanies/{id}/edit-data', [MCompanyController::class, 'editData'])->name('mcompanies.edit');
Route::put('/mcompanies/{id}', [MCompanyController::class, 'update'])
    ->name('mcompanies.update');

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::post('/users/{id}/update', [UserController::class, 'update'])->name('users.update');

Route::get('/modules', [ModuleController::class, 'index'])->name('module.index');
Route::post('/modules/store', [ModuleController::class, 'store'])->name('module.store');
Route::get('/modules/{id}/edit', [ModuleController::class, 'edit'])->name('module.edit');
Route::post('/modules/{id}/update', [ModuleController::class, 'update'])->name('module.update');

Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
Route::post('/permissions/store', [PermissionController::class, 'store'])->name('permissions.store');
Route::get('/permissions/{id}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
Route::post('/permissions/{id}/update', [PermissionController::class, 'update'])->name('permissions.update');


Route::get('/tactivity', [TActivityController::class, 'index'])->name('task-activity.index');
Route::post('/tactivity/store', [TActivityController::class, 'store'])->name('task-activity.store');
Route::get('/tactivity/{id}/edit', [TActivityController::class, 'edit'])->name('task-activity.edit');
Route::post('/tactivity/{id}/update', [TActivityController::class, 'update'])->name('task-activity.update');
Route::get('/tactivity/export/excel', [TActivityController::class, 'exportExcel'])
    ->name('tactivity.export.excel');

Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
Route::get('holidays/{id}', [HolidayController::class, 'show']);
Route::put('/holidays/{holiday}', [HolidayController::class, 'update'])->name('holidays.update');
Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');



Route::resource('task', TaskController::class)->except(['show']);
Route::middleware(['auth:web'])->group(function() {
    Route::get('task/history', [TaskHistoryController::class, 'index'])->name('task.history');
});

    


Route::prefix('production')->group(function () {
    Route::get('/', [ProductionEntryController::class, 'index'])->name('production.index');
    Route::post('/store', [ProductionEntryController::class, 'store'])->name('production.store');
    Route::get('/{id}/edit', [ProductionEntryController::class, 'edit']);
    Route::post('/{id}/update', [ProductionEntryController::class, 'update']);
    Route::post('/{id}/delete', [ProductionEntryController::class, 'destroy']);
    
});

Route::middleware(['auth'])->group(function () {
Route::resource('clients', ClientController::class);
});

Route::get('projects/{project}/sub-projects', function ($projectId) {return \App\Models\SubProject::where('project_id', $projectId)
            ->select('id','sub_project_code','name','description')
            ->get();
});
Route::get('/projects/yards-by-client', [ProjectController::class, 'yardsByClient'])->name('projects.yardsByClient');
Route::resource('projects', ProjectController::class);

Route::middleware(['auth'])->group(function () {
Route::resource('yards', YardController::class);
});

// Route::resource('shifts', ShiftController::class);

// // Shift Allocation
// Route::get('shift_allocation', [ShiftAllocationController::class, 'index'])->name('shift_allocation.index');
// Route::get('shift_allocation/employees', [ShiftAllocationController::class, 'loadEmployees'])->name('shift_allocation.employees');
// Route::post('shift_allocation', [ShiftAllocationController::class, 'store'])->name('shift_allocation.store');

Route::resource('shifts', ShiftController::class);

Route::get('shift_allocation', [ShiftAllocationController::class, 'index'])->name('shift_allocation.index');
Route::get('shift_allocation/employees', [ShiftAllocationController::class, 'loadEmployees'])->name('shift_allocation.employees');
Route::post('shift_allocation', [ShiftAllocationController::class, 'store'])->name('shift_allocation.store');
Route::post('shift_allocation/updateAllocation', [ShiftAllocationController::class, 'updateAllocation'])->name('shift_allocation.updateAllocation');
Route::post('shift_allocation/deleteAllocation', [ShiftAllocationController::class, 'deleteAllocation'])->name('shift_allocation.deleteAllocation');
// // AJAX
Route::get('shift_allocation/editAllocation', [ShiftAllocationController::class, 'editAllocation'])->name('shift_allocation.editAllocation');
Route::post('shift_allocation/updateAllocation', [ShiftAllocationController::class, 'updateAllocation'])->name('shift_allocation.updateAllocation');
Route::post('shift_allocation/deleteAllocation', [ShiftAllocationController::class, 'deleteAllocation'])->name('shift_allocation.deleteAllocation');

// Route::get('shift_allocation/weeklyRoster', [ShiftAllocationController::class, 'weeklyRoster'])->name('shift_allocation.weeklyRoster');


Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
Route::get('attendance/employees', [AttendanceController::class, 'getEmployees'])->name('attendance.employees');
Route::post('attendance/save', [AttendanceController::class, 'saveAttendance'])->name('attendance.save');
Route::post('attendance/update', [AttendanceController::class, 'updateAttendance'])->name('attendance.update');
Route::post('attendance/delete', [AttendanceController::class, 'deleteAttendance'])->name('attendance.delete');



Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
});



Route::prefix('user/employee')->group(function() {
    Route::get('/login', function() {
        return view('employees.login');
    })->name('employee.login');
    Route::post('/login', [ELoginController::class, 'loginSubmit'])->name('employee.login.submit');
    Route::middleware('auth:employee')->group(function() {
    Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('employee.dashboard');

    Route::get('/manager-activity', [MActivityController::class, 'index'])->name('manager-activity');
    Route::post('/manager-activity/store', [MActivityController::class, 'store'])->name('manager.activity.store');

    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('employee.tasks.index');

    Route::post('/tasks', [TaskController::class, 'store'])
        ->name('employee.tasks.store');

    Route::put('/tasks/{id}', [TaskController::class, 'update'])
        ->name('employee.tasks.update');

    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])
            ->name('employee.tasks.destroy');
     
     Route::middleware(['auth:employee'])->group(function() {
    Route::get('employee/tasks/history', [TaskHistoryController::class, 'index'])->name('employee.tasks.history');
});       

     

       // Route::get('/logout', [EmployeeAuthController::class, 'logout'])->name('employee.logout');
    });
});


