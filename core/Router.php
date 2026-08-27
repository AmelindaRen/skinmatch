<?php
/**
 * Simple Router
 * Menangani routing URL ke controller yang sesuai
 */

class Router {
    private $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];
        
        // Hapus base URL dari URI
        $basePath = BASE_URL;
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        
        // Hapus query string
        $uri = strtok($uri, '?');
        
        // Pastikan dimulai dengan /
        if (empty($uri) || $uri === false) {
            $uri = '/';
        }
        
        // Hapus trailing slash (kecuali root)
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        // Cari route yang cocok (exact match dulu)
        if (isset($this->routes[$method][$uri])) {
            return call_user_func($this->routes[$method][$uri]);
        }

        // Cari route dengan parameter (pattern matching)
        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $route => $callback) {
                // Convert route parameter {id} ke regex
                $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $route);
                $pattern = '#^' . $pattern . '$#';
                
                if (preg_match($pattern, $uri, $matches)) {
                    array_shift($matches); // hapus full match
                    return call_user_func_array($callback, $matches);
                }
            }
        }

        // 404
        http_response_code(404);
        include __DIR__ . '/../views/errors/404.php';
    }
}
