<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\Response;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Skip auth for login and register endpoints
        $uri = $request->getUri();
        $path = $uri->getPath();
        
        if (strpos($path, '/api/auth/login') !== false || 
            strpos($path, '/api/auth/register') !== false) {
            return;
        }
        
        $token = $request->getHeaderLine('Authorization');
        
        if (empty($token)) {
            return $this->unauthorized();
        }
        
        // Remove 'Bearer ' prefix if present
        $token = str_replace('Bearer ', '', $token);
        
        $session = session();
        $session->start();
        
        // Check if token matches session or validate JWT token here
        // For simplicity, we'll use session-based auth
        if (!$session->get('user_id')) {
            return $this->unauthorized();
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
    
    private function unauthorized()
    {
        $response = service('response');
        $response->setStatusCode(401);
        $response->setJSON([
            'status' => 'error',
            'message' => 'Unauthorized. Please login first.'
        ]);
        return $response;
    }
}

