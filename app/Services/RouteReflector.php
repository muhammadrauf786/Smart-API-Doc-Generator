<?php

namespace App\Services;

use Illuminate\Support\Facades\Route;
use ReflectionClass;
use ReflectionMethod;

class RouteReflector
{
    public function getApiRoutesData(): array
    {
        $routes = Route::getRoutes();
        $apiData = [];

        foreach ($routes as $route) {
            // Only care about API routes
            if (in_array('api', $route->gatherMiddleware()) || str_starts_with($route->uri(), 'api/')) {
                $action = $route->getAction();

                if (isset($action['controller']) && str_contains($action['controller'], '@')) {
                    list($controller, $method) = explode('@', $action['controller']);

                    try {
                        $reflector = new ReflectionClass($controller);
                        $refMethod = $reflector->getMethod($method);
                        
                        $code = $this->getMethodSourceCode($refMethod);
                        $formRequestCode = $this->getFormRequestCode($refMethod);

                        $apiData[] = [
                            'method' => $route->methods()[0],
                            'uri' => $route->uri(),
                            'controller_code' => $code,
                            'form_request_code' => $formRequestCode
                        ];
                    } catch (\Exception $e) {
                        // Skip if we can't reflect
                    }
                }
            }
        }
        return $apiData;
    }

    protected function getMethodSourceCode(ReflectionMethod $method): string
    {
        $file = file($method->getFileName());
        return implode("", array_slice($file, $method->getStartLine() - 1, $method->getEndLine() - $method->getStartLine() + 1));
    }

    protected function getFormRequestCode(ReflectionMethod $method): ?string
    {
        foreach ($method->getParameters() as $param) {
            $type = $param->getType();
            if ($type && !$type->isBuiltin()) {
                $className = $type->getName();
                if (is_subclass_of($className, 'Illuminate\Foundation\Http\FormRequest')) {
                    try {
                        $refClass = new ReflectionClass($className);
                        return file_get_contents($refClass->getFileName());
                    } catch (\Exception $e) {
                        return null;
                    }
                }
            }
        }
        return null;
    }
}
