<?php

namespace app\core;

use app\exceptions\NotFoundException;

class Router
{
    public array $routes = [];

    public function get(string $uri, string $controller, string $callback)
    {
        $this->routes[$uri]['GET'] = [$controller => $callback];
    }

    public function post(string $uri, string $controller, string $callback) 
    {
        $this->routes[$uri]['POST'] = [$controller => $callback];
    }

    public function put(string $uri, string $controller, string $callback) 
    {
        $this->routes[$uri]['PUT'] = [$controller => $callback];
    }

    public function patch(string $uri, string $controller, string $callback) 
    {
        $this->routes[$uri]['PATCH'] = [$controller => $callback];
    }

    public function delete(string $uri, string $controller, string $callback) 
    {
        $this->routes[$uri]['DELETE'] = [$controller => $callback];
    }

    public function options(string $uri, string $controller, string $callback)
    {
        $this->routes[$uri]['OPTIONS'] = [$controller => $callback];
    }

    /**
     * @throws NotFoundException
     */
    public function findHandler(Request $request) 
    {
        $method = $request->getMethod();
        $uri = $request->getPath();
        
        
        if (isset($this->routes[$uri][$method])) {
            return $this->routes[$uri][$method];
        }
        
        foreach (array_keys($this->routes) as $route) {
            $pattern = preg_replace('/(:\w+)/', '(\w+)', $route);
            $pattern = "@^" . $pattern . "$@";
            
            if (preg_match($pattern, $uri, matches: $matches)) {
                if (isset($this->routes[$route][$method])) {
                    array_shift($matches);
                    $request->setPathParams($matches);
                    return $this->routes[$route][$method];
                }
                
                throw new NotFoundException("Method not allowed for this route.");
            }
        }
        
        throw new NotFoundException($request->getPath() . 'tidak ditemukan');
    }

    /**
     * @throws NotFoundException
     */
    public function resolve(Request $request) {
        $handler = $this->findHandler($request);
        $controllerClass = array_key_first($handler);
        $method = $handler[$controllerClass];

        $controller = new $controllerClass;
        $middlewares = $controller->getMiddlewares();
        if (isset($middlewares[$method])) {
            $middlewareClass = $middlewares[$method];
            $middleware = new $middlewareClass;
            $middleware->execute();
        }

        $param = $request->getPathParams();
        return call_user_func([$controller, $method], $request);
    }
}