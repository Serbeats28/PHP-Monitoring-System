<?php 

namespace App\Controllers;
use CodeIgniter\Controllers; 
use App\Services\Connection;

class UserController extends BaseController {
    public function getusers(){
        try {
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null; 

            if(!$userId) throw new \Exception("Session connection not available");

            $page = max(((int)$this->request->getGet('page') - 1), 0);
            $limit = ($this->request->getGet('is_load_all') == 'true') ? 1000000 : 10; 
            $offset = ($this->request->getGet('is_load_all') == 'true') ? $page : ceil($page * $limit);

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");

            $result = $conn->storedProcedure('GetUsers', [$userId, $offset, $limit]);

            return $this->response->setJSON([
                'error_message'=> '',
                'record'=> $result,
                'page'=> $page + 1,
                'total_pages' => (count($result) > 0 && isset($result[0]['TotalCount'])) ? (int)ceil((int)$result[0]['TotalCount'] / $limit) : 0
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message'=> $e->getMessage()
            ]);
        }
    }

    public function save(){
        try{
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null;
            $post = $this->request->getJSON(true);
            if(!$post) throw new \Exception("No post data");
            if(!$userId) throw new \Exception("Session connection not available");

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");

            $params = json_decode($post['params'], true);
            if(!$params)throw new \Exception("Invalid JSON Format");
            if(!filter_var($params['MasterForm']['Email'], FILTER_VALIDATE_EMAIL)) throw new \Exception("Email is invalid");

            $record = $conn->findBySql("SELECT Id FROM tblUsers WHERE Email = ? AND id != ?", [$params['MasterForm']['Email'], $params['Id']]);

            if(!empty($record)) throw new \Exception("Email is already used by other users");

            $paramsArr = [
                $params['Id'],
                $params['MasterForm']['FirstName'],
                $params['MasterForm']['LastName'],
                $params['MasterForm']['Email'],
                $params['MasterForm']['Password'],
                $params['MasterForm']['UserTypeId'],
                (bool)$params['MasterForm']['Active'] == 1 ? true : false,
            ];
            $result = $conn->withTransactionProcedure('SaveUser',  $paramsArr);

            return $this->response->setJSON([
                'error_message'=> "",
                "Id"=> $result[0]['RecordedId']
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message'=> $e->getMessage()
            ]);
        }
    }

    public function databyid(){
        try{
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null;
            $Id = $this->request->getGet('Id');

            if(!$userId) throw new \Exception("Session connection not available");
            if(!$Id) throw new \Exception("Data not available");

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");
            $result = $conn->storedProcedure('GetUserById',[$Id]); 

            return $this->response->setJSON([
                'error_message'=> "",
                'record' => !empty($result[0]) ? $result[0] : (object)[]
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message'=> $e->getMessage()
            ]);
        }
    }
}