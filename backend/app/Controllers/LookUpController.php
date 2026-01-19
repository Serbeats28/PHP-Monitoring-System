<?php 
namespace App\Controllers;
use CodeIgniter\Controllers; 
use App\Services\Connection;

class LookUpController extends BaseController {
    public function getlookup() {
        try {
            $post = $this->request->getJSON(true); 
            $attribute = $post['attribute'] ?? null; 

            if(!$attribute) throw new \Exception("Attribute data is missing");

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");

            $sql = [
                'status_type_id' => "SELECT Id, Name AS Text FROM tblTodoStatusType",
                'user_type_id' => "SELECT Id, Name  AS Text FROM tblUserType"
            ];

            if (!isset($sql[$attribute])) throw new \Exception("Invalid Attribute key: ". $attribute);
            $result = $conn->findBySql($sql[$attribute]); 

            return $this->response->setJSON([
                'error_message' => "",
                'result' => $result
            ]);
        }
        catch (\Exception  $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }
}