<?php

namespace Config;

class Services
{
    private static $routes = null;
    
    public static function routes()
    {
        if (self::$routes === null) {
            self::$routes = new RouteCollection();
        }
        return self::$routes;
    }
}

class RouteCollection
{
    private $routes = [];
    
    public function get($path, $handler)
    {
        $this->routes['GET'][$path] = $handler;
        return $this;
    }
    
    public function post($path, $handler)
    {
        $this->routes['POST'][$path] = $handler;
        return $this;
    }
    
    public function put($path, $handler)
    {
        $this->routes['PUT'][$path] = $handler;
        return $this;
    }
    
    public function delete($path, $handler)
    {
        $this->routes['DELETE'][$path] = $handler;
        return $this;
    }
    
    public function group($prefix, $options, $callback)
    {
        if (is_callable($callback)) {
            $callback($this);
        }
        return $this;
    }
    
    public function getRoutes()
    {
        return $this->routes;
    }
}
