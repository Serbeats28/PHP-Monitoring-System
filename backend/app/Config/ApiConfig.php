<?php 
namespace App\Config;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class ApiConfig implements FilterInterface {
    public function before(RequestInterface $request, $arguments = null){
        $apiKey = 'b6115299004a6f1746d79fd838e10';
        $exceptions = ['/api/test']; 

        $currentPath = '/' . ltrim($request->getPath(), '/');

        if(!in_array( $currentPath, $exceptions)){
            $headerKey = $request->getHeaderLine('X-API-KEY');

            if($headerKey !== $apiKey){
                return service('response')->setStatusCode(403)->setBody(json_encode(['error_message' => "Can't Access Api"]))->setHeader('Content-Type', 'application/json');
            }
        }

        
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}