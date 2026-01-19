<?php 

namespace App\Controllers;
use CodeIgniter\Controllers; 
use App\Services\Connection;

class TaskController extends BaseController {
    public function getrecenttask(){
        try {
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null;

            if(!$userId) throw new \Exception("Session connection not available");

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");

            $result = $conn->storedProcedure('GetRecentTask',[$userId]); 

            return $this->response->setJSON([
                'error_message' => "",
                'record'=> $result
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }

    public function getmytask(){
        try {
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null; 

            if(!$userId) throw new \Exception("Session connection not available");

            $page = max(((int)$this->request->getGet('page') - 1), 0);
            $limit = ($this->request->getGet('is_load_all') == 'true') ? 1000000 : 10; 
            $offset = ($this->request->getGet('is_load_all') == 'true') ? $page : ceil($page * $limit);

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");

            $result = $conn->storedProcedure('GetMyTask', [$userId, $offset, $limit]);

            return $this->response->setJSON([
                'error_message'=> '',
                'record'=> $result,
                'page'=> $page + 1,
                'total_pages' => (count($result) > 0 && isset($result[0]['TotalCount'])) ? (int)ceil((int)$result[0]['TotalCount'] / $limit) : 0
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }

    public function save(){
        try {
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null;
            $post = $this->request->getJSON(true);
            if(!$post) throw new \Exception("No post data");
            if(!$userId) throw new \Exception("Session connection not available");

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");
            $params = json_decode($post['params'], true);
            
            if(!$params) throw new \Exception("Invalid JSON Format");
            $paramsArr = [
                $params['Id'], 
                $params['MasterForm']['Name'],
                $params['MasterForm']['Description'],
                $params['MasterForm']['StatusTypeId'],
                $userId,
                $params['MasterForm']['DateStart'],
                $params['MasterForm']['DateEnd'],
            ];

            $result = $conn->withTransactionProcedure("SavingTask", $paramsArr);

            return $this->response->setJSON([
                'error_message' => "",
                'Id'=> $result[0]['RecordedId']
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }

    public function databyid(){
        try {
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null;
            $Id = $this->request->getGet('Id');

            if(!$userId) throw new \Exception("Session connection not available");
            if(!$Id) throw new \Exception("Data not available");

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");
            $result = $conn->storedProcedure('GetMyTaskById',[$Id, $userId]); 

            return $this->response->setJSON([
                'error_message' => '',
                'record' => !empty($result[0]) ? $result[0] : (object)[]
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }

    public function deletebyid(){
        try {
            $post = $this->request->getJSON(true);
            if(!$post) throw new \Exception("No post data");
            $Ids =  json_decode($post['Ids'], true);

            if(!$Ids) throw new \Exception("Delete Item is not working"); 

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");

            $result = null; 

            foreach($Ids as $Id ){
                $result = $conn->withTransactionProcedure('DeleteTaskById', [$Id]);
            };
            

            return $this->response->setJSON([
                'error_message' => "",
                'isDeleted' =>  $result[0]['AffectedRows'] == 1
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }

    public function getallusertask(){
        try{
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null; 

            if(!$userId) throw new \Exception("Session connection not available");

            $page = max(((int)$this->request->getGet('page') - 1), 0);
            $limit = ($this->request->getGet('is_load_all') == 'true') ? 1000000 : 10; 
            $offset = ($this->request->getGet('is_load_all') == 'true') ? $page : ceil($page * $limit);

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");

            $result = $conn->storedProcedure('GetAllUsersTask', [$userId, $offset, $limit]);

            return $this->response->setJSON([
                'error_message'=> '',
                'record'=> $result,
                'page'=> $page + 1,
                'total_pages' => (count($result) > 0 && isset($result[0]['TotalCount'])) ? (int)ceil((int)$result[0]['TotalCount'] / $limit) : 0
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }
    public function usertaskbyid(){
        try {
            $header = $this->request->getHeader('x-session-id');
            $userId = $header ? $header->getValue() : null;
            $Id = $this->request->getGet('Id');
            if(!$userId) throw new \Exception("Session connection not available");
            if(!$Id) throw new \Exception("Data not available");

            $conn = new Connection();
            if(!$conn) throw new \Exception("Database connection not available");
            $result = $conn->storedProcedure('GetUserTaskById',[$Id]); 

            return $this->response->setJSON([
                'error_message' => "",
                'record' => !empty($result[0]) ? $result[0] : (object)[]
            ]);
        }
        catch(\Exception $e){
            return $this->response->setJSON([
                'error_message' => $e->getMessage()
            ]);
        }
    }
}