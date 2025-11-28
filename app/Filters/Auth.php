<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
     
        if (!session()->get('isloggedin')) {
            return redirect()->to('adminpanel-signin');
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
     
       
    }
}
?>