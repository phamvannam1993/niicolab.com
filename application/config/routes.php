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
$route['default_controller'] = 'Home/index';
$route['api/create'] = 'Home/apiCreate';
$route['api/export-db'] = 'Database/exportDB';
$route['migrate'] = 'Migrate/index';
$route['cau-thu'] = 'Person/list';
$route['squad-builder'] = 'Person/buildTeam';

$route['admin'] = 'Admin/admin';
$route['admin/login'] = 'Admin/view_login';
$route['admin/user'] = 'User/index';
$route['admin/login_admin'] = 'Admin/login_admin';

$route['api/tournament/copy'] = 'Tournament/copyData';
$route['api/team/copy'] = 'Team/copyData';
$route['api/league/copy'] = 'League/copyData';
$route['api/team/get-build-team'] = 'Team/getBuildTeam';

$route['team-color'] = 'Country/list';

$route['api/country/copy'] = 'Country/copyData';
$route['api/country/search'] = 'Country/search';
$route['api/country/total-person'] = 'Country/totalPerson';

$route['api/skill/copy'] = 'Skill/copyData';
$route['api/traits/copy'] = 'Traits/copyData';
$route['api/nation/copy'] = 'Nation/copyData';
$route['api/person/copy'] = 'Person/copyData';
$route['api/person/list'] = 'Person/apiList';
$route['api/person/getHtml/(:any)'] = 'Person/getHtml/$1';
$route['api/person/update'] = 'Person/update';
$route['api/person/update-trait'] = 'Person/updateTraitPerson';
$route['api/person/search'] = 'Person/search';
$route['api/person/box-search'] = 'Person/getBoxSearch';
$route['api/person/show-detail'] = 'Person/showDetail';

$route['admin/person_blog/form'] = 'PersonBlog/form';
$route['admin/person_blog/form/(:any)'] = 'PersonBlog/form/$1';
$route['admin/person_blog/save'] = 'PersonBlog/save';
$route['admin/person_blog'] = 'PersonBlog/index';

$route['admin/team_color/form'] = 'TeamColor/form';
$route['admin/team_color/form/(:any)'] = 'TeamColor/form/$1';
$route['admin/team_color/save'] = 'TeamColor/save';
$route['admin/team_color'] = 'TeamColor/index';

$route['admin/add_blog'] = 'Admin/view_add_blog';
$route['admin/add_page'] = 'Admin/add_page';
$route['admin/ajax_add_blog'] = 'Admin/ajax_add_blog';
$route['admin/list_blog'] = 'Admin/list_blog';
$route['admin/list_blog/(:num)'] = 'Admin/list_blog';
$route['admin/add_chuyenmuc'] = 'Admin/view_add_chuyenmuc';
$route['admin/ajax_add_chuyenmuc'] = 'Admin/ajax_add_chuyenmuc';
$route['admin/list_chuyenmuc'] = 'Admin/list_chuyenmuc';
$route['admin/list_chuyenmuc/(:num)'] = 'Admin/list_chuyenmuc';
$route['admin/list_page'] = 'Admin/list_page';
$route['admin/list_url'] = 'Admin/list_url';
$route['admin/add_url'] = 'Admin/add_url';
$route['admin/ajax_url'] = 'Admin/ajax_url';
$route['admin/info'] = 'Admin/info';
$route['admin/ajax_author'] = 'Admin/ajax_author';
$route['admin/list_author'] = 'Admin/list_author';
$route['admin/pre_blog'] = 'Admin/pre_blog';


$route['cau-thu/(:any)-mua-(:any).html'] = 'Person/detail/$1/$2';
$route['exportDataTableUser'] = 'Person/exportDataTableUser';
$route['nang-cap-the'] = 'Person/upgradeCard';
$route['tax-caculator'] = 'Person/taxCaculator';
$route['custom-card'] = 'Person/customCard';
$route['mua-the/(:any)'] = 'Person/muathe/$1';
$route['team-color/(:any)'] = 'Person/teamColor/$1';
$route['author/(:any).html'] = 'Home/author/$1';
$route['(:any).html'] = 'Country/detail/$1';
$route['(:any)'] = 'Home/detail/$1';
