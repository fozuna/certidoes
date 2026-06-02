<?php

class Router
{
    private array $routes = [];

    public function get(string $path, array $action, array $middlewares = []): void
    {
        $this->addRoute('GET', $path, $action, $middlewares);
    }

    public function post(string $path, array $action, array $middlewares = []): void
    {
        $this->addRoute('POST', $path, $action, $middlewares);
    }

    public function addRoute(string $method, string $path, array $action, array $middlewares = []): void
    {
        $this->routes[$method][] = [
            'path' => $path,
            'action' => $action,
            'middlewares' => $middlewares,
        ];
    }

    public function dispatch(string $method, string $path): void
    {
        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $route['path']);
            $pattern = rtrim((string) $pattern, '/');
            $pattern = $pattern === '' ? '/' : $pattern;
            $pattern = '#^' . $pattern . '$#';
            $normalizedPath = rtrim($path, '/') ?: '/';

            if (!preg_match($pattern, $normalizedPath, $matches)) {
                continue;
            }

            $this->runMiddlewares($route['middlewares']);

            [$controllerName, $methodName] = $route['action'];
            $controller = new $controllerName();
            $params = array_values(array_filter($matches, static fn ($key) => !is_int($key), ARRAY_FILTER_USE_KEY));
            call_user_func_array([$controller, $methodName], $params);
            return;
        }

        http_response_code(404);
        echo 'Pagina nao encontrada.';
    }

    private function runMiddlewares(array $middlewares): void
    {
        if (Request::method() === 'POST') {
            Csrf::ensure();
        }

        foreach ($middlewares as $middleware) {
            if ($middleware === 'auth') {
                Auth::requireAuth();
            }

            if ($middleware === 'guest') {
                Auth::requireGuest();
            }

            if (str_starts_with($middleware, 'role:')) {
                $roles = explode(',', substr($middleware, 5));
                Auth::requireRole($roles);
            }
        }
    }
}
