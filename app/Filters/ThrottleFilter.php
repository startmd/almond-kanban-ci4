<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class ThrottleFilter implements FilterInterface
{
    /**
     * Rate limit authentication routes
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $throttler = Services::throttler();

        // Limit to 5 attempts per minute per IP
        // Use a generic name for auth throttling
        if ($throttler->check(md5($request->getIPAddress()), 5, MINUTE) === false) {
            return Services::response()->setStatusCode(429)->setJSON([
                'success' => false,
                'error' => 'Too many requests. Please try again in a minute.'
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
