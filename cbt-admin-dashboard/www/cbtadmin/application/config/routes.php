<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';

$route['dashboard'] = 'dashboard/index';

$route['participant-status'] = 'participant_status_runtime/index';
$route['participant-status/(:num)/state'] = 'participant_status_runtime/state/$1';
$route['participant-status/(:num)/block'] = 'participant_status_runtime/block/$1';
$route['participant-status/(:num)/unblock'] = 'participant_status_runtime/unblock/$1';
$route['participant-status/(:num)/history'] = 'participant_status_runtime/history/$1';

$route['reset-login'] = 'reset_login_runtime/index';
$route['reset-login/run'] = 'reset_login_runtime/run';

$route['activities'] = 'activities/index';
$route['activities/create'] = 'activities/create';
$route['activities/(:num)/edit'] = 'activities/edit/$1';
$route['activities/(:num)/delete'] = 'activities/delete/$1';

$route['proctors'] = 'proctors/index';
$route['proctors/create'] = 'proctors/create';
$route['proctors/(:num)/edit'] = 'proctors/edit/$1';
$route['proctors/(:num)/delete'] = 'proctors/delete/$1';

$route['exam-control'] = 'exam_control/index';

$route['rooms'] = 'rooms/index';
$route['rooms/create'] = 'rooms/create';
$route['rooms/(:num)/edit'] = 'rooms/edit/$1';
$route['rooms/(:num)/delete'] = 'rooms/delete/$1';

$route['exam-sessions'] = 'exam_sessions/index';
$route['exam-sessions/create'] = 'exam_sessions/create';
$route['exam-sessions/(:num)/edit'] = 'exam_sessions/edit/$1';
$route['exam-sessions/(:num)/delete'] = 'exam_sessions/delete/$1';

$route['participants'] = 'participants/index';
$route['participants/create'] = 'participants/create';
$route['participants/import'] = 'participants/import';
$route['participants/template-csv'] = 'participants/template_csv';
$route['participants/template-excel'] = 'participants/template_excel';
$route['participants/export-moodle'] = 'participants/export_moodle';
$route['participants/(:num)/edit'] = 'participants/edit/$1';
$route['participants/(:num)/delete'] = 'participants/delete/$1';

$route['documents'] = 'documents/index';
$route['documents/proctor-codes'] = 'documents/proctor_codes';
$route['documents/participant-cards'] = 'documents/participant_cards';
$route['documents/attendance-sheet'] = 'documents/attendance_sheet';
$route['documents/minutes-report'] = 'documents/minutes_report';

$route['moodle-integration'] = 'moodle_integration/index';
$route['moodle-integration/purge-caches'] = 'moodle_integration/purge_caches';
$route['moodle-integration/delete-caches'] = 'moodle_integration/delete_caches';

$route['results'] = 'results/index';
$route['results/export-csv'] = 'results/export_csv';
$route['results/export-xlsx'] = 'results/export_xlsx';
$route['results/(:num)/edit'] = 'results/edit/$1';

$route['activity-logs'] = 'activity_logs/index';
$route['activity-logs/export-csv'] = 'activity_logs/export_csv';

$route['settings'] = 'settings/index';
