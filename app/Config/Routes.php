<?php
use CodeIgniter\Router\RouteCollection;

// dd(config('Filters')->aliases);

/**
 * @var RouteCollection $routes
 */


$routes->get('/', 'Home::index', ['filter' => 'auth']);
$routes->get('/login', 'Login::index');
$routes->get('/login/setup/(:segment)', 'Login::setup/$1');
$routes->post('/login/setup', 'Login::completeSetup', ['filter' => 'csrf']);
$routes->post('/login/auth', 'Login::auth');
$routes->get('/login/hash', 'Login::test');
$routes->get('/logout', 'Login::logout');
$routes->get('/login/arrtojson', 'Login::arr_to_json');
$routes->get('/admin/login-logs', 'LoginLogs::index', ['filter' => 'auth']);
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('data-maintenance', 'DataMaintenance::index');
    $routes->post('data-maintenance/clear', 'DataMaintenance::clear', ['filter' => 'csrf']);
});

$routes->post('/login/notif', 'Login::notif');

$routes->get('/sso/login', 'Login::sso_login');

$routes->group('performance_eval', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'PerformanceEval::index');
    $routes->get('create', 'PerformanceEval::create');
    $routes->get('thresholds', 'PerformanceEval::thresholds');
    $routes->post('thresholds/save', 'PerformanceEval::saveThresholds', ['filter' => 'csrf']);
    $routes->get('metrics/preview', 'PerformanceEval::metricsPreview');
    $routes->post('store', 'PerformanceEval::store', ['filter' => 'csrf']);
    $routes->get('edit/(:num)', 'PerformanceEval::edit/$1');
    $routes->get('correct/(:num)', 'PerformanceEval::correct/$1');
    $routes->post('update/(:num)', 'PerformanceEval::update/$1', ['filter' => 'csrf']);
    $routes->get('view/(:num)', 'PerformanceEval::view/$1');
    $routes->post('delete/(:num)', 'PerformanceEval::deleteReview/$1', ['filter' => 'csrf']);
    $routes->post('submit/(:num)', 'PerformanceEval::submit/$1', ['filter' => 'csrf']);
    $routes->post('acknowledge/(:num)', 'PerformanceEval::acknowledge/$1', ['filter' => 'csrf']);
    $routes->post('close/(:num)', 'PerformanceEval::close/$1', ['filter' => 'csrf']);
    $routes->get('rankings', 'PerformanceEval::rankings');
    $routes->get('rankings/(:num)', 'PerformanceEval::ranking/$1');
    $routes->post('rankings/create', 'PerformanceEval::createRanking', ['filter' => 'csrf']);
    $routes->post('rankings/(:num)/delete', 'PerformanceEval::deleteRanking/$1', ['filter' => 'csrf']);
});

$routes->group('trainings', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Employee::trainings');
});

$routes->group('employee', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Employee::index');
    $routes->get('create', 'Employee::create');
    $routes->post('store', 'Employee::store');
    $routes->get('edit/(:num)', 'Employee::edit/$1');
    $routes->get('loan-ledger-pdf/(:num)', 'Employee::loanLedgerPdf/$1');
    $routes->get('photo/(:segment)', 'Employee::photo/$1');
    $routes->post('update/(:num)', 'Employee::update/$1');
    $routes->post('account/(:num)/setup', 'Employee::manageLogin/$1', ['filter' => 'csrf']);
    $routes->post('account/(:num)/credentials', 'Employee::createLoginCredentials/$1', ['filter' => 'csrf']);
    $routes->post('account/(:num)/deactivate', 'Employee::deactivateLogin/$1', ['filter' => 'csrf']);
    $routes->get('delete/(:num)', 'Employee::delete/$1');
    
    $routes->post('search', 'Employee::search');
    $routes->get('fetch-edu/', 'Employee::fetchEdu');
    $routes->get('fetch-skills/', 'Employee::fetchSkills');
    $routes->get('fetch-benefits/', 'Employee::fetchBenefits');

    $routes->post('delete-selected-edu/', 'Employee::deleteSelectedEdu');
    $routes->post('delete-selected-skills/', 'Employee::deleteSelectedSkills');
    $routes->post('delete-selected-children/', 'Employee::deleteSelectedChildren');
    $routes->post('delete-selected-benefits/', 'Employee::deleteSelectedBenefits');
    
    $routes->post('upload-photo/', 'Employee::uploadPhoto');
    $routes->get('get-employees/', 'Employee::getEmployees');
    $routes->get('get-employees-by-payfrequency/', 'Employee::getEmployeesByPayFrequency');
});

$routes->group('companies', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Company::index');
    $routes->get('create', 'Company::create');
    $routes->post('store', 'Company::store');
    $routes->get('edit/(:num)', 'Company::edit/$1');
    $routes->post('update/(:num)', 'Company::update/$1');
    $routes->get('delete/(:num)', 'Company::delete/$1');
    
    $routes->post('search', 'Company::search');
    $routes->get('get-companies', 'Company::GetCompanies');
    $routes->post('set-company', 'Company::setCompany');
});

$routes->group('departments', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Department::index');
    $routes->get('create', 'Department::create');
    $routes->post('store', 'Department::store');
    $routes->get('edit/(:num)', 'Department::edit/$1');
    $routes->post('update/(:num)', 'Department::update/$1');
    $routes->get('delete/(:num)', 'Department::delete/$1');
    
    $routes->post('search', 'Department::search');
    $routes->get('get-departments', 'Department::GetDepartments');
});

$routes->group('positions', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Position::index');
    $routes->get('create', 'Position::create');
    $routes->post('store', 'Position::store');
    $routes->get('edit/(:num)', 'Position::edit/$1');
    $routes->post('update/(:num)', 'Position::update/$1');
    $routes->get('delete/(:num)', 'Position::delete/$1');
    
    $routes->post('search', 'Position::search');
    $routes->get('get-positions', 'Position::GetPositions');
});

$routes->group('holidays', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Holiday::index');
    $routes->get('create', 'Holiday::create');
    $routes->post('store', 'Holiday::store', ['filter' => 'csrf']);
    $routes->get('edit/(:num)', 'Holiday::edit/$1');
    $routes->post('update/(:num)', 'Holiday::update/$1', ['filter' => 'csrf']);
    $routes->post('delete/(:num)', 'Holiday::delete/$1', ['filter' => 'csrf']);
    $routes->post('search', 'Holiday::search');
    
});

$routes->group('dtr', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'DtrUpload::index');
    $routes->get('upload', 'DtrUpload::upload');
    $routes->post('import', 'DtrUpload::import', ['filter' => 'csrf']);
    $routes->post('store', 'DtrUpload::store');
    $routes->get('edit/(:num)', 'DtrUpload::edit/$1');
    // $routes->post('update/(:num)', 'DtrUpload::update/$1');
    $routes->get('delete/(:num)', 'DtrUpload::delete/$1');

    $routes->post('bulk-update', 'DtrUpload::bulkUpdate');
    $routes->post('bulk-delete', 'DtrUpload::bulkDelete');    
    $routes->post('search', 'DtrUpload::search');    
});

$routes->group('payroll', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Payroll::index');
    $routes->get('create', 'Payroll::create');
    $routes->post('import', 'Payroll::import');
    $routes->post('store', 'Payroll::store', ['filter' => 'csrf']);
    $routes->get('edit/(:num)', 'Payroll::edit/$1');
    $routes->post('store/dtr', 'Payroll::storeDTR', ['filter' => 'csrf']);
    $routes->post('dtr/mark-absent', 'Payroll::markDtrAbsent', ['filter' => 'csrf']);
    $routes->get('delete/(:num)', 'Payroll::delete/$1');
    $routes->get('summary/(:num)', 'Payroll::summary/$1');
    $routes->get('loans', 'Payroll::governmentLoans');
    $routes->post('loans/save', 'Payroll::saveGovernmentLoans', ['filter' => 'csrf']);
    $routes->get('retro', 'Payroll::retroAdjustments');
    $routes->post('retro/save', 'Payroll::saveRetroAdjustment', ['filter' => 'csrf']);
    $routes->post('retro/(:num)/approve', 'Payroll::approveRetroAdjustment/$1', ['filter' => 'csrf']);
    $routes->post('retro/(:num)/delete', 'Payroll::deleteRetroAdjustment/$1', ['filter' => 'csrf']);
    $routes->post('status/(:num)', 'Payroll::updateStatus/$1', ['filter' => 'csrf']);
    $routes->post('summary/(:num)/save', 'Payroll::saveSummary/$1', ['filter' => 'csrf']);
    $routes->post('summary/(:num)/report', 'Payroll::summaryReport/$1', ['filter' => 'csrf']);
    $routes->post('summary/(:num)/payslip/(:num)', 'Payroll::payslip/$1/$2', ['filter' => 'csrf']);
    $routes->post('summary/(:num)/payslips', 'Payroll::payslips/$1', ['filter' => 'csrf']);

    $routes->post('search', 'Payroll::search');
    $routes->post('generate', 'Payroll::generate', ['filter' => 'csrf']);
    $routes->post('fetch-new-dtr', 'Payroll::fetchNewDtr', ['filter' => 'csrf']);
    $routes->post('retreive', 'Payroll::retreive');
    $routes->get('compute', 'Payroll::compute');
    $routes->post('compute2', 'Payroll::compute2');
    
});


$routes->group('users', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Users::index');
    $routes->get('create', 'Users::create');
    $routes->post('store', 'Users::store');
    $routes->get('edit/(:num)', 'Users::edit/$1');
    $routes->post('update/(:num)', 'Users::update/$1');
    $routes->get('delete/(:num)', 'Users::delete/$1');
    $routes->match(['get', 'post'], 'search', 'Users::search');

    $routes->get('get-users', 'Users::getUsers');
    $routes->get('get-workers', 'Users::getWorkers');
    
});

//endpoint:    2k7.2d9.mytemp.website/payms/api/companies
$routes->group('api', function($routes) {
    $routes->post('login', 'Login::apiAuth');
    $routes->get('companies', 'Api\SelfieController::index');
    $routes->get('employees', 'Api\SelfieController::employees');
    $routes->get('projects', 'Api\SelfieController::employees');
    $routes->post('upload', 'Api\SelfieController::upload');
});

$routes->group('selfies', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Selfies::index');    
    $routes->get('edit/(:num)', 'Selfies::edit/$1');    
    $routes->post('search', 'Selfies::search');
}); 

$routes->group('leaves', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Leaves::index');
    $routes->get('pdf/(:num)', 'Leaves::pdf/$1');
    $routes->get('balances', 'Leaves::balances');
    $routes->get('create', 'Leaves::create');
    $routes->post('store', 'Leaves::store');
    $routes->get('edit/(:num)', 'Leaves::edit/$1');
    $routes->post('update/(:num)', 'Leaves::update/$1');
    $routes->get('delete/(:num)', 'Leaves::delete/$1');
    $routes->post('search', 'Leaves::search');
    $routes->post('get-emp-detail', 'Leaves::getEmpDetail');
});

$routes->group('ot', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Ot::index');
    $routes->get('pdf/(:num)', 'Ot::pdf/$1');
    $routes->get('create', 'Ot::create');
    $routes->post('store', 'Ot::store');
    $routes->get('edit/(:num)', 'Ot::edit/$1');
    $routes->post('update/(:num)', 'Ot::update/$1');
    $routes->get('delete/(:num)', 'Ot::delete/$1');
    $routes->post('search', 'Ot::search');
    $routes->post('get-emp-detail', 'Ot::getEmpDetail');
});

$routes->group('ca', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Ca::index');
    $routes->get('create', 'Ca::create');
    $routes->post('store', 'Ca::store');
    $routes->get('edit/(:num)', 'Ca::edit/$1');
    $routes->post('update/(:num)', 'Ca::update/$1');
    $routes->get('delete/(:num)', 'Ca::delete/$1');
    $routes->post('search', 'Ca::search');
    $routes->post('get-emp-detail', 'Ca::getEmpDetail');
    
});

$routes->group('contributions', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Contributions::index');
    $routes->get('create', 'Contributions::create');
    $routes->post('store', 'Contributions::store');
    $routes->get('edit/(:num)', 'Contributions::edit/$1');
    $routes->post('update/(:num)', 'Contributions::update/$1');
    $routes->get('delete/(:num)', 'Contributions::delete/$1');
    $routes->post('search', 'Contributions::search');
    $routes->post('get-emp-detail', 'Contributions::getEmpDetail');
    
});

$routes->group('fs', ['filter' => 'auth'],function ($routes) {
    $routes->get('/', 'Fs::index');
    $routes->get('create', 'Fs::create');
    $routes->get('fetch/', 'Fs::fetch');
    $routes->get('fetch-project/', 'Fs::fetchProject');
    $routes->post('store', 'Fs::store');
    $routes->get('edit/(:any)/(:num)', 'Fs::edit/$1/$2');
    $routes->get('edit/(:any)/(:num)/(:any)', 'Fs::edit/$1/$2/$3');
    $routes->post('update/(:num)', 'Fs::update/$1');
    $routes->get('delete/(:num)', 'Fs::delete/$1');
    
    $routes->post('search', 'Fs::search');
    $routes->get('items', 'Fs::fetchItems');    
    $routes->post('delete-selected', 'Fs::delete_selected');
    $routes->get('get-fs', 'Fs::getFS');
});


$routes->get('files/download/(:any)', 'Files::download/$1');
$routes->get('files/', 'Files::index');
