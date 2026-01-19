<?php 

namespace App\Controllers;
use CodeIgniter\Controllers; 
// use Config\Database;
use App\Services\Connection;

class LoginController extends BaseController {

    public function login(){
        try{
            $post = $this->request->getJSON(true); 
            if ($post === null) throw new \Exception("Invalid or missing credentials");

            $email = $post['email'] ?? null;
            $password = $post['password'] ?? null;

            if (!$email || !$password) throw new \Exception("Invalid or missing credentials");

            $conn = new Connection();

            $result = $conn->findBySql("SELECT u.Id,
                    CONCAT(u.FirstName, ' ', u.LastName) AS FormalName,
                    ust.Name AS RoleName, ust.code AS Role
                    FROM tblUsers u
                        INNER JOIN tblUserType ust ON u.UserTypeId = ust.Id
                    WHERE Email = ? AND Password = ?",[$email,  $password]);

            if(!$result) throw new \Exception("Access Denied");
            return $this->response->setJSON([
                'error_message' => '',
                'result' =>$result[0]
            ]);
            
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }
}