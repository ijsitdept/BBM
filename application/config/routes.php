<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| RESERVED ROUTES
|--------------------------------------------------------------------------
*/
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
$route['auth']           = 'auth/index';
$route['auth/login']     = 'auth/login';
$route['auth/logout']    = 'auth/logout';

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
$route['dashboard']      = 'dashboard/index';

/*
|--------------------------------------------------------------------------
| MASTER DATA
|--------------------------------------------------------------------------
| Area, Driver, Vehicle, User
*/
$route['master/area']        = 'master/area';
$route['master/area/add']    = 'master/add_area';

$route['master/driver']      = 'master/driver';
$route['master/vehicle']     = 'master/vehicle';
$route['master/user']        = 'master/user';

/*
|--------------------------------------------------------------------------
| BBM FORM & LIST
|--------------------------------------------------------------------------
*/
$route['bbm']               = 'bbm/list';
$route['bbm/form']          = 'bbm/form';
$route['bbm/save']          = 'bbm/save';
$route['bbm/list']          = 'bbm/list';
