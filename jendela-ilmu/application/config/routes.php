<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'catalog';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['book/(:num)'] = 'catalog/detail/$1';

$route['admin'] = 'admin/dashboard';
$route['admin/books'] = 'admin/books/index';
$route['admin/books/create'] = 'admin/books/create';
$route['admin/books/edit/(:num)'] = 'admin/books/edit/$1';
$route['admin/books/delete/(:num)'] = 'admin/books/delete/$1';
