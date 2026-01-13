<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- ROOT & LOADING ---
$routes->get('/', 'Home::loading');
$routes->get('loading', 'Home::loading');

// --- TEST EMAIL (TEMPORARY) ---
//$routes->get('home/testEmail', 'Home::testEmail');

// --- AUTH ROUTES ---
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::registerProcess');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::loginProcess');
$routes->get('logout', 'Dashboard::logout');

// --- LECTURER DASHBOARD ROUTES ---
$routes->get('dashboard', 'LecturerDashboard::index');
$routes->get('dashboard/preview-report', 'LecturerDashboard::previewReport');
$routes->get('dashboard/download-report', 'LecturerDashboard::downloadReport');

// Application list (history of validations and promotions)
$routes->get('applications', 'LecturerDashboard::applicationList');
$routes->post('applications/record-validation/apply', 'LecturerDashboard::applyRecordValidation');

// 1. Document Timeline Routes (Specific routes must come BEFORE the generic (:segment) route)
$routes->get('document', 'LecturerDashboard::document'); // Timeline view
$routes->post('document/external-evaluation/save', 'LecturerDashboard::saveEvaluatorList');
$routes->get('document/track-selection', 'LecturerDashboard::trackSelection');
$routes->post('document/track-selection/save', 'LecturerDashboard::saveTrackSelection');
// Save for Syarat Khusus (Acknowledgement mapped to Special Criteria)
$routes->post('document/acknowledgement/save', 'LecturerDashboard::saveAcknowledgement');
// Also accept the 'other' alias for saving special criteria
$routes->post('document/other/save', 'LecturerDashboard::saveAcknowledgement');


// 2. Promotion Form Routes (This connects your "Application Form" button)
$routes->get('promotion', 'LecturerDashboard::promotion'); 
$routes->post('promotion/save', 'LecturerDashboard::savePromotion');
$routes->get('promotion/workflow', 'LecturerDashboard::promotionWorkflow');

// 2b. Document-based Promotion Application Form (wizard step)
$routes->post('document/promotion-application/save', 'LecturerDashboard::savePromotionApplication');

// 3. Profile Routes
$routes->get('profile', 'LecturerDashboard::profile');
$routes->post('profile/save', 'LecturerDashboard::saveProfile');
$routes->post('profile/change-password', 'LecturerDashboard::changePassword');
$routes->get('profile/details', 'LecturerDashboard::profileDetails');
$routes->post('profile/details/save', 'LecturerDashboard::saveProfileDetails');

// 4. Generic Document Routes (Wildcards) - More specific routes FIRST
$routes->get('document/(:segment)/setactive/(:num)', 'LecturerDashboard::setDocumentActive/$1/$2');
$routes->get('document/(:segment)/download/(:num)', 'LecturerDashboard::documentDownloadById/$1/$2');
$routes->get('document/(:segment)/delete/(:num)', 'LecturerDashboard::documentDeleteById/$1/$2');
$routes->get('document/(:segment)/view/(:num)', 'LecturerDashboard::documentViewById/$1/$2');
$routes->get('document/(:segment)', 'LecturerDashboard::documentPage/$1');
$routes->post('document/(:segment)/upload', 'LecturerDashboard::documentUpload/$1');
$routes->get('document/(:segment)/download', 'LecturerDashboard::documentDownload/$1');
$routes->get('document/(:segment)/delete', 'LecturerDashboard::documentDelete/$1');

// 5. KPI Routes
$routes->get('kpi/my', 'LecturerDashboard::index'); // Currently placeholder, update when you build KPI page

// --- DEAN & HR DASHBOARD ROUTES ---
$routes->get('approvals/promotion', 'DeanHrDashboard::promotionApprovals');
$routes->get('application/document', 'DeanHrDashboard::applicationDocument');
$routes->get('approval/document/download/(:num)', 'DeanHrDashboard::downloadApplicantDocument/$1');
$routes->get('approval/document/view/(:num)', 'DeanHrDashboard::viewApplicantDocument/$1');
$routes->post('approval/process', 'DeanHrDashboard::processApproval');
$routes->post('approval/document/verify', 'DeanHrDashboard::verifyDocument');
$routes->post('notifications/mark-read', 'DeanHrDashboard::markNotificationsRead');
$routes->post('notifications/mark-read/(:num)', 'DeanHrDashboard::markNotificationRead/$1');
$routes->get('notifications/count', 'DeanHrDashboard::unreadNotificationsCount');
$routes->post('approval/save_track', 'DeanHrDashboard::saveTrackVerification');

// HR evaluator selection (limit to 3)
$routes->post('approval/external-evaluation/select', 'DeanHrDashboard::saveExternalEvaluatorSelection');
$routes->get('approval/download-file', 'DeanHrDashboard::downloadEvaluatorFile');
$routes->get('approval/view-file', 'DeanHrDashboard::viewEvaluatorFile');
$routes->get('kpi/faculty', 'DeanHrDashboard::index'); 
$routes->get('kpi/approvals', 'DeanHrDashboard::index');

// Debug: list recent notifications for current user (JSON)
$routes->get('debug/notifications', 'Dashboard::debugNotifications');

// --- HR DASHBOARD ROUTES ---
$routes->get('employees', 'DeanHrDashboard::index');
$routes->get('reports', 'DeanHrDashboard::index');

// --- ADMIN ROUTES ---
$routes->get('admin', 'Admin::index');
$routes->get('admin/users', 'Admin::users');
$routes->get('admin/users/edit/(:num)', 'Admin::editUser/$1');
$routes->post('admin/users/save', 'Admin::saveUser');
$routes->post('admin/users/delete/(:num)', 'Admin::deleteUser/$1');

$routes->get('admin/kpi-criteria', 'Admin::kpiCriteria');
$routes->get('admin/kpi-criteria/edit/(:num)', 'Admin::editKpiCriteria/$1');
$routes->post('admin/kpi-criteria/save', 'Admin::saveKpiCriteria');
$routes->post('admin/kpi-criteria/delete/(:num)', 'Admin::deleteKpiCriteria/$1');
$routes->get('admin/faculties', 'Admin::faculties');
$routes->get('admin/faculties/edit/(:num)', 'Admin::editFaculty/$1');
$routes->post('admin/faculties/save', 'Admin::saveFaculty');
$routes->post('admin/faculties/delete/(:num)', 'Admin::deleteFaculty/$1');

$routes->get('admin/disciplines', 'Admin::disciplines');
$routes->get('admin/disciplines/edit/(:num)', 'Admin::editDiscipline/$1');
$routes->post('admin/disciplines/save', 'Admin::saveDiscipline');
$routes->post('admin/disciplines/delete/(:num)', 'Admin::deleteDiscipline/$1');

$routes->get('admin/tracks', 'Admin::tracks');
$routes->get('admin/tracks/edit/(:num)', 'Admin::editTrack/$1');
$routes->post('admin/tracks/save', 'Admin::saveTrack');
$routes->post('admin/tracks/delete/(:num)', 'Admin::deleteTrack/$1');
