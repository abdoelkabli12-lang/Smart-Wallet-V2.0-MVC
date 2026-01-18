<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/Router.php';
require_once __DIR__ . '/../database/Database.php';

require_once __DIR__ . '/../controllers/AuthsController.php';
require_once __DIR__ . '/../controllers/IncomeController.php';
require_once __DIR__ . '/../controllers/ExpenseController.php';
require_once __DIR__ . '/../controllers/DashboardController.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/public', '', $path);
$path = rtrim($path, '/') ?: '/';

$router = new Router();

$db = Database::getInstance()->getConnection();
$authController = new AuthController($db);
$incomeController = new IncomeController($db);
$ExpenseController = new ExpenseController($db);

/* ROUTES */

$router->add('/', fn() => header('Location: ./views/home/home.php'));
$router->add('/home', fn() => header('Location: ./views/home/home.php'));

/* AUTHENTICATION ROUTES */
// Show login form (GET)
 $router->add('/login', fn() => $authController->showLogin());

// Handle login form submission (POST)
$router->add('/login', fn() => $authController->login());

// Show signup form (GET)
 $router->add('/signup', fn() => $authController->showSignup());

// Handle signup form submission (POST)
$router->add('/signup', fn() => $authController->signup());

//auth
$router->add('/authenticate', fn() => $authController->authenticate());
$router->add('/register', fn() => $authController->register());

// Logout
$router->add('/logout', fn() => $authController->logout());

$router->add('/incomes', fn() => $incomeController->index());
$router->add('/incomes/store', fn() => $incomeController->store());
$router->add('/expenses', fn() => $ExpenseController->listExpenses());

$router->dispatch($path);
