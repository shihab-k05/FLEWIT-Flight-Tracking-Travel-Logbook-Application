<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller'] = 'landing';

// Auth
$route['login']    = 'Auth/login';
$route['register'] = 'Auth/register';
$route['logout']   = 'Auth/logout';
$route['Auth/check_username'] = 'Auth/check_username';
$route['Auth/check_email']    = 'Auth/check_email';

// Dashboard
$route['dashboard']              = 'Dashboard/index';
$route['dashboard/save_widgets'] = 'Dashboard/save_widgets';

// Flights
$route['flights']                 = 'Flights/index';
$route['flights/add']             = 'Flights/add';
$route['flights/store']           = 'Flights/store';
$route['flights/route_check']     = 'Flights/route_check';
$route['flights/view/(:num)']     = 'Flights/view/$1';
$route['flights/edit/(:num)']     = 'Flights/edit/$1';
$route['flights/update/(:num)']   = 'Flights/update/$1';
$route['flights/delete/(:num)']   = 'Flights/delete/$1';

// Trips
$route['trips']                   = 'Trips/index';
$route['trips/add']               = 'Trips/add';
$route['trips/store']             = 'Trips/store';
$route['trips/view/(:num)']       = 'Trips/view/$1';
$route['trips/edit/(:num)']       = 'Trips/edit/$1';
$route['trips/update/(:num)']     = 'Trips/update/$1';
$route['trips/delete/(:num)']     = 'Trips/delete/$1';

// Badges & Account
$route['badges']         = 'Badges/index';
$route['account']        = 'Account/index';
$route['account/update'] = 'Account/update';

// Admin
$route['admin']                        = 'Admin/index';
$route['admin/dashboard']              = 'Admin/dashboard';
$route['admin/users']                  = 'Admin/users';
$route['admin/user_profile/(:num)']    = 'Admin/user_profile/$1';
$route['admin/user_edit/(:num)']       = 'Admin/user_edit/$1';
$route['admin/user_update/(:num)']     = 'Admin/user_update/$1';
$route['admin/user_toggle_block/(:num)'] = 'Admin/user_toggle_block/$1';
$route['admin/user_delete/(:num)']     = 'Admin/user_delete/$1';
$route['admin/user_make_pro/(:num)']   = 'Admin/user_make_pro/$1';
$route['admin/flights']                = 'Admin/flights';
$route['admin/flight_delete/(:num)']   = 'Admin/flight_delete/$1';
$route['admin/flight_edit/(:num)']     = 'Admin/flight_edit/$1';
$route['admin/trips']                  = 'Admin/trips';
$route['admin/trip_delete/(:num)']     = 'Admin/trip_delete/$1';
$route['admin/trip_edit/(:num)']       = 'Admin/trip_edit/$1';
$route['admin/badges']                 = 'Admin/badges';
$route['admin/badge_add']              = 'Admin/badge_add';
$route['admin/badge_delete/(:num)']    = 'Admin/badge_delete/$1';
$route['admin/settings']               = 'Admin/settings';
$route['admin/logout']                 = 'Admin/logout';
$route['admin/flight_delete_from_profile/(:num)/(:num)'] = 'Admin/flight_delete_from_profile/$1/$2';
$route['admin/trip_delete_from_profile/(:num)/(:num)']   = 'Admin/trip_delete_from_profile/$1/$2';

$route['admin/widgets']              = 'Admin/widgets';
$route['admin/widget_upload']        = 'Admin/widget_upload';
$route['admin/widget_delete/(:num)'] = 'Admin/widget_delete/$1';
$route['admin/widget_toggle']        = 'Admin/widget_toggle';

$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;
