<?php

use App\Services\Connection;

if (!function_exists('user_have_access')) {
    function user_have_access(string $code, string $userId): int
    {
        $conn = new Connection();

        $sql = "
            DECLARE @UserHaveAccess BIT = 0;

            IF EXISTS(
                SELECT a.id, m.code, m.description
                FROM tblUserAccess a
                LEFT JOIN tblMenu m ON a.MenuId = m.Id
                LEFT JOIN tblUsers u ON a.UserId = u.Id
                WHERE u.id = ? AND m.Code = ?
            )
            SET @UserHaveAccess = 1;

            SELECT @UserHaveAccess AS UserHaveAccess;
        ";

        $result = $conn->findBySql($sql, [$userId, $code]);

        return isset($result[0]['UserHaveAccess']) ? (int)$result[0]['UserHaveAccess'] : 0;
    }
}
