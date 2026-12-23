<?php

namespace App;

class Router
{
    protected $routes = [];

    private function addRoute($route, $controller, $action, $method)
    {

        $this->routes[$method][$route] = ['controller' => $controller, 'action' => $action];
    }

    public function get($route, $controller, $action)
    {
        $this->addRoute($route, $controller, $action, "GET");
    }

    public function post($route, $controller, $action)
    {
        $this->addRoute($route, $controller, $action, "POST");
    }

    public function put($route, $controller, $action)
    {
        $this->addRoute($route, $controller, $action, "PUT");
    }

    public function delete($route, $controller, $action)
    {
        $this->addRoute($route, $controller, $action, "DELETE");
    }

    public function patch($route, $controller, $action)
    {
        $this->addRoute($route, $controller, $action, "PATCH");
    }

    public function dispatch()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if (strpos($uri, '/public') === 0) {
            $uri = substr($uri, strlen('/public'));
        }

        $uri = '/' . trim($uri, '/');
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if (!isset($this->routes[$method])) {
            http_response_code(404);
            echo "404 - Route not found: $uri";
            return;
        }

        foreach ($this->routes[$method] as $route => $target) {
            $pattern = preg_quote($route, '#');
            preg_match_all('/\{([A-Za-z_][A-Za-z0-9_]*)\}/', $route, $matches);

            if (!empty($matches[1])) {
                $pattern = preg_quote($route, '#');
                foreach ($matches[1] as $name) {
                    $pattern = str_replace(preg_quote('{' . $name . '}', '#'), '([^/]+)', $pattern);
                }
            }

            if (!preg_match('#^' . $pattern . '$#', $uri, $values)) {
                continue;
            }

            array_shift($values);
            $params = [];
            foreach ($matches[1] as $index => $name) {
                $params[$name] = $values[$index] ?? null;
            }

            $controller = new $target['controller']();
            $controller->{$target['action']}(...array_values($params));
            return;
        }

        http_response_code(404);
        echo "404 - Route not found: $uri";
    }
}
