<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Landing Page
$routes->get('/', 'Home::index');

// Authentication
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::processLogin');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::processRegister');

$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('forgot-password', 'AuthController::sendResetLink');

$routes->get('reset-password/(:any)', 'AuthController::resetPassword/$1');
$routes->post('update-password', 'AuthController::updatePassword');

$routes->get('logout', 'AuthController::logout');

// Dashboards (protected)
$routes->get('/dashboard', 'DashboardController::index');
$routes->get('/tourist/dashboard', 'TouristController::dashboard');
$routes->get('/owner/dashboard', 'OwnerController::dashboard');

// Dashboards (protected)
$routes->get('/dashboard', 'DashboardController::index');
$routes->get('/tourist/dashboard', 'TouristController::dashboard');
$routes->get('/owner/dashboard', 'OwnerController::dashboard');

// Owner Routes
$routes->group('owner', function ($routes) {
    $routes->get('add-business', 'OwnerController::addBusiness');
    $routes->post('save-business', 'OwnerController::saveBusiness');
    $routes->get('manage-business', 'OwnerController::manageBusiness');
    $routes->post('add-motor-image/(:any)', 'OwnerController::addMotorImage/$1');
    
});

// Tourist routes
$routes->get('tourist/rent', 'TouristController::rent');
$routes->get('tourist/rent-motor/(:segment)', 'TouristController::rentMotor/$1');
$routes->post('tourist/submit-rental', 'TouristController::submitRental');
$routes->get('tourist/edit-profile', 'TouristController::editProfile');
$routes->post('tourist/update-profile', 'TouristController::updateProfile');


// ==================== TOURIST ROUTES ====================
$routes->group('tourist', function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'TouristController::dashboard');
    
    // Rent Motors
    $routes->get('rent', 'TouristController::rent');
    $routes->get('rent-motor/(:num)', 'TouristController::rentMotor/$1');
    $routes->post('submit-rental', 'TouristController::submitRental');
    
    // Profile Management
    $routes->get('edit-profile', 'TouristController::editProfile');
    $routes->post('update-profile', 'TouristController::updateProfile');
    
    // Rental Management (My Rentals)
    $routes->get('my-rentals', 'TouristController::myRentals');
    $routes->get('view-rentals', 'TouristController::viewRentals'); // Alias
    $routes->get('rental-details/(:num)', 'TouristController::rentalDetails/$1');
    $routes->post('cancel-rental/(:num)', 'TouristController::cancelRental/$1');
});

// Owner Routes
$routes->post('owner/update-motor/(:segment)', 'OwnerController::updateMotor/$1');
$routes->get('owner/delete-motor/(:segment)', 'OwnerController::deleteMotor/$1');
// (If you prefer POST for delete, use $routes->post(...) instead of get)
$routes->get('manage-rentals', 'OwnerController::manageRentals');
$routes->get('owner/add-business', 'OwnerController::addBusiness');
$routes->get('owner/manage-business', 'OwnerController::manageBusiness');


$routes->get('owner/manage-rentals', 'OwnerController::manageRentals');
$routes->post('owner/update_status/(:num)', 'OwnerController::updateStatus/$1');

// In app/Config/Routes.php
$routes->get('about', 'Home::about');
$routes->get('service', 'Home::service');
$routes->get('contact', 'Home::contact');