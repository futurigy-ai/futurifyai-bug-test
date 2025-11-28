<?php
 
use CodeIgniter\Router\RouteCollection;
 
/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'UserController::index',['filter'=>'noauth']);
$routes->get('autoscrolling', 'UserController::autoscrolling',['filter'=>'noauth']);


$routes->get('aiblogs', 'UserController::aiblogs',['filter'=>'noauth']);
$routes->get('topgpt', 'UserController::topgpts',['filter'=>'noauth']);
$routes->get('contact', 'UserController::contact',['filter'=>'noauth']);
$routes->get('filterd', 'UserController::filterdata',['filter'=>'noauth']);
$routes->get('usersignin', function(){ return view('front-end/sign-up');},['filter'=>'noauth']);

// add by inder
$routes->get('google', 'UserController::googleLogin',['filter'=>'noauth']);
$routes->get('google_callback', 'UserController::googleCallback',['filter'=>'noauth']);
$routes->post('user-signup', 'UserController::usersignup',['filter'=>'noauth']);
$routes->post('user-login', 'UserController::userslogin',['filter'=>'noauth']);
$routes->get('user-logout', 'UserController::userslogout',['filter'=>'noauth']);
// end
 
 
$routes->post('userlogin', 'UserController::userlogin',['filter'=>'noauth']);
$routes->post('liked','UserController::favourites',['filters'=>'auth']);
$routes->post('user-register', 'UserController::user_register',['filter'=>'noauth']);
 
// Admincontroler get routes
 
$routes->get('admin', 'AdminController::index',['filter'=>'noauth']);
$routes->get('dashboard', 'AdminController::home',['filter'=>'auth']);
$routes->get('ai-news', 'AdminController::ainews',['filter'=>'auth']);
$routes->get('top-gpts', 'AdminController::topgpts',['filter'=>'auth']);
$routes->get('ai-blogs', 'AdminController::aiblogs',['filter'=>'auth']);
$routes->get('menu-master', 'AdminController::menumaster',['filter'=>'auth']);
$routes->get('view-users', 'AdminController::viewusers',['filter'=>'auth']);
$routes->get('ads', 'AdminController::ads',['filter'=>'auth']);
$routes->get('logout', 'AdminController::logout',['filter'=>'auth']);
$routes->get('socialmedia', 'AdminController::socialmedia',['filter'=>'auth']);
$routes->get('logallusers', 'AdminController::logallusers',['filter'=>'auth']);
$routes->get('changepassword', 'AdminController::changepassword',['filter'=>'auth']);
 
 
 
 
 
$routes->post('fetch-ainews','AdminController::fetch_ainews_home',['filter'=>'auth']);
$routes->post('fetch-gpts','AdminController::fetch_gpt',['filter'=>'auth']);
$routes->post('fetch-blogs','AdminController::fetch_blogs',['filter'=>'auth']);
$routes->post('fetch-category','AdminController::fetch_category',['filter'=>'auth']);
$routes->post('fetch-users','AdminController::fetch_users',['filter'=>'auth']);
$routes->post('fetch-ads','AdminController::fetch_ads',['filter'=>'auth']);
$routes->post('fetch-socialmedia','AdminController::fetch_socialmedia',['filter'=>'auth']);
$routes->post('fetch-logallusers','AdminController::fetch_logallusers',['filter'=>'auth']);

 
 
$routes->post('userauth', 'AdminController::login',['filter'=>'noauth']);
$routes->post('save-ainews', 'AdminController::saveainews_home',['filter'=>'auth']);
$routes->post('save-gpts', 'AdminController::savetopgpt',['filter'=>'auth']);
$routes->post('save-blogs', 'AdminController::saveblog',['filter'=>'auth']);
$routes->post('save-category', 'AdminController::save_category',['filter'=>'auth']);
$routes->post('save-ads', 'AdminController::save_ads',['filter'=>'auth']);
$routes->post('save-user', 'AdminController::save_user',['filter'=>'auth']);
$routes->post('save-socialmedia', 'AdminController::save_socialmedia',['filter'=>'auth']);
 
 
$routes->post('delete-ainews','AdminController::deletainews_home',['filter'=>'auth']);
$routes->post('delete-gpts','AdminController::delete_gpt',['filter'=>'auth']);
$routes->post('delete-blogs','AdminController::delete_blog',['filter'=>'auth']);
$routes->post('delete-category','AdminController::delete_category',['filter'=>'auth']);
$routes->post('delete-ads','AdminController::delete_ads',['filter'=>'auth']);
$routes->post('delete-socialmedia','AdminController::delete_socialmedia',['filter'=>'auth']);
 
$routes->post('update-ainews', 'AdminController::updateainews_home',['filter'=>'auth']);
$routes->post('update-gpts', 'AdminController::update_topgpt',['filter'=>'auth']);
$routes->post('update-blogs', 'AdminController::update_blog',['filter'=>'auth']);
$routes->post('update-category', 'AdminController::update_category',['filter'=>'auth']);
$routes->post('update-ads', 'AdminController::update_ads',['filter'=>'auth']);
$routes->post('update-socialmedia', 'AdminController::update_socialmedia',['filter'=>'auth']);
 
 
$routes->post('post-change-password', 'AdminController::post_changepassword',['filter'=>'auth']);