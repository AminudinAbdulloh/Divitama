<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $loggedIn = session()->get('admin_logged_in') === true;
        if (! $loggedIn) {
            /** @var RedirectResponse $resp */
            $resp = redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
            return $resp;
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}

