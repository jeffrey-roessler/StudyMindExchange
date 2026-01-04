<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

// 1. Autoloader: Automatically loads classes (Controllers, Models)
spl_autoload_register(function ($class) {
    // Convert namespace to file path (e.g., controllers\homeController -> ../controllers/homeController.php)
    $path = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

// 2. Routing Configuration
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Remove trailing slash for consistency (except for root)
if ($requestUri !== '/' && substr($requestUri, -1) === '/') {
    $requestUri = rtrim($requestUri, '/');
}

// Map URL paths to [Controller Class, Method]
$routes = [
    '/' => [\controllers\HomeController::class, 'view'],
    '/index.php' => [\controllers\HomeController::class, 'view'],
    '/home' => [\controllers\HomeController::class, 'view'],
    '/login' => [\controllers\UserController::class, 'login'],
    '/logout' => [\controllers\UserController::class, 'logout'],
    '/register' => [\controllers\UserController::class, 'register'],
    '/post' => [\controllers\PostController::class, 'create'],
    '/post/{id}' => [\controllers\PostController::class, 'view'],
    '/post/{id}/like' => [\controllers\PostController::class, 'toggleLike'],
    '/post/{id}/comment' => [\controllers\CommentController::class, 'create'],
    '/post/{postId}/comment/{id}/like' => [\controllers\CommentController::class, 'toggleLike'],
    '/post/{postId}/comment/{id}/delete' => [\controllers\CommentController::class, 'delete'],
    '/post/{postId}/comment/{id}/report' => [\controllers\CommentController::class, 'report'],
];

function matchRoute($requestUri, $routes)
{
    if (array_key_exists($requestUri, $routes)) {
        return ['handler' => $routes[$requestUri], 'params' => []];
    }

    // Then try pattern matching for dynamic routes
    foreach ($routes as $pattern => $handler) {
        // Convert route pattern to regex
        $regex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>\d+)', $pattern);
        $regex = '#^' . $regex . '$#';
        
        if (preg_match($regex, $requestUri, $matches)) {
            // Extract only named parameters
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return ['handler' => $handler, 'params' => $params];
        }
    }
    
    return null;
}

$match = matchRoute($requestUri, $routes);

if ($match) {
    [$controllerClass, $method] = $match['handler'];
    $controller = new $controllerClass();
    // Pass parameters to the method
    $controller->$method(...array_values($match['params']));
} else {
    http_response_code(404);
    echo "404 - Seite nicht gefunden";
}
?>