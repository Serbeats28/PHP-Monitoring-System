<?php 

namespace App\Controllers;
use CodeIgniter\Controllers; 
use App\Services\Connection;
use function user_have_access;

class MenuController extends BaseController {
    public function getmenu(){
        try {
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null; 

            if(!$userId) throw new \Exception("Session connection not available");

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");

            $menu = $conn->storedProcedure('GetMenu', [$userId]);
            return $this->response->setJSON([
                'error_message' => '',
                'menu' => $menu
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }
    public function getuseraccess(){
        try {
            
            $header = $this->request->getHeader('x-session-id');
            $code = $this->request->getGet('code');
            $userId = $header ? $header->getValue() : null;
            
            if(!$userId) throw new \Exception("Session connection not available");
            if(!$code) throw new \Exception("Access Denied");

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");
            $haveAccess = user_have_access($code, $userId);
            
            if($haveAccess == 0) throw new \Exception("Access Denied");
            $result = $conn->storedProcedure('GetUserAccess', [$userId, $code]);

            return $this->response->setJSON([
                'error_message' => '',
                'Access'=> $result
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }
}