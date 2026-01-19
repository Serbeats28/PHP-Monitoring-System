<?php
namespace App\Services; 

use Config\Database;


class Connection {
    private $connection;

    public function __construct(string $group = 'default') {
        try {
            $dbConfig = new Database();

            if (!isset($dbConfig->$group)) {
                throw new \Exception("Database group '$group' not found in Config\\Database.php");
            }

            $default = $dbConfig->$group;

            $server   = $default['hostname'] . ',' . ($default['port'] ?? '1433');
            $database = $default['database'];
            $username = $default['username'];
            $password = $default['password'];

            $connectionInfo = [
                "Database"     => $database,
                "UID"          => $username,
                "PWD"          => $password,
                "CharacterSet" => "UTF-8",
            ];

            $this->connection = sqlsrv_connect($server, $connectionInfo);

            if ($this->connection === false) {
                throw new \Exception(
                    "Database connection failed: " . print_r(sqlsrv_errors(), true)
                );
            }

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function beginTransaction(){
        if(!sqlsrv_begin_transaction($this->connection)) throw new \Exception("Failed to start transaction: " . print_r(sqlsrv_errors(), true));
    }

    public function commitTransaction(){
         if (!sqlsrv_commit($this->connection)) throw new \Exception("Commit failed: " . print_r(sqlsrv_errors(), true));
    }

    public function rollbackTransaction() {
        if (!sqlsrv_rollback($this->connection)) throw new \Exception("Rollback failed: " . print_r(sqlsrv_errors(), true));
    }

    public function findBySql(string $query, array $params = []) {
        try {
            $stmt = sqlsrv_query($this->connection, $query, $params);

            if ($stmt === false) {
                throw new \Exception(
                    "Query failed: " . print_r(sqlsrv_errors(), true)
                );
            }

            $rows = [];
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $rows[] = $row;
            }

            sqlsrv_free_stmt($stmt);
            return $rows;

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function sqlQuery(string $query, array $params = []) {
        try {
            $stmt = sqlsrv_query($this->connection, $query, $params);

            if ($stmt === false) {
                throw new \Exception(
                    "Execution failed: " . print_r(sqlsrv_errors(), true)
                );
            }

            $affected = sqlsrv_rows_affected($stmt);
            sqlsrv_free_stmt($stmt);
            return $affected;

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function storedProcedure(string $procedureName, array $params = []) {
        try {
            $placeholders = implode(',', array_fill(0, count($params), '?'));
            $sql = "EXEC $procedureName $placeholders";

            $stmt = sqlsrv_query($this->connection, $sql, array_values($params));

            if ($stmt === false) {
                throw new \Exception(
                    "Stored procedure failed: " . print_r(sqlsrv_errors(), true)
                );
            }

            $rows = [];
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $rows[] = $row;
            }

            sqlsrv_free_stmt($stmt);
            return $rows;

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function withTransactionProcedure(string $procedureName, array $params = []) {
        try {
            $this->beginTransaction();
            $placeholders = implode(',', array_fill(0, count($params), '?'));
            $sql = "EXEC $procedureName $placeholders";

            $stmt = sqlsrv_query($this->connection, $sql, array_values($params));

            if($stmt == false) throw new \Exception("Stored procedure failed: " . print_r(sqlsrv_errors(), true));

            $rows = [];
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
                $rows[] = $row;
            }

            sqlsrv_free_stmt($stmt);
            $this->commitTransaction();
            return $rows;
        }
        catch(\Exception $e){
            $this->rollbackTransaction();
            throw $e;
        }
    }
}