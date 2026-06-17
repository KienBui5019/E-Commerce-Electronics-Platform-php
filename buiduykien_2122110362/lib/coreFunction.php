<?php
include_once("db.php");

class CoreFunction extends Database
{
    public function setQuery(string $sql, array $params = []): mysqli_stmt
    {
        // Chuẩn bị câu query
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        // Bind params nếu có
        if (!empty($params)) {
            $types = '';
            $values = [];

            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
                $values[] = $param;
            }

            $stmt->bind_param($types, ...$values);
        }

        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }

        return $stmt;
    }

    public function getAll(string $sql, array $params = []): array
    {
        $stmt = $this->setQuery($sql, $params);
        $result = $stmt->get_result();
        $rows = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            $result->free();
        }

        $stmt->close();
        return $rows;
    }

    public function getOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->setQuery($sql, $params);
        $result = $stmt->get_result();

        $row = $result ? $result->fetch_assoc() : null;

        if ($result) {
            $result->free();
        }
        $stmt->close();

        return $row ?: null;
    }

    public function addRecord(string $table, array $params = []): bool
    {
      if (empty($params)) {
          return false; 
        }
        $columns = array_keys($params);
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $sql = "INSERT INTO `" . $table . "`(`" . implode('`, `', $columns) . "`) VALUES (" . $placeholders . ")";
        $values = array_values($params);
        $stmt = $this->setQuery($sql, $values);
        $success = $stmt->affected_rows > 0;
        $stmt->close();
        return $success;
    }
    public function editRecord(string $table, $id, array $params = [])
    {
        if (empty($params)) {
            return false; 
        }
        $columns = array_keys($params);
        $setParts = array_map(function($col) {
            return "`$col` = ?";
        }, $columns);
        $txtSet = implode(', ', $setParts);
        $sql = "UPDATE `" . $table . "` SET " . $txtSet . " WHERE `id` = ?";
        $values = array_values($params);
        $values[] = $id; 
        $stmt = $this->setQuery($sql, $values);
        $success = $stmt->affected_rows > 0;
        $stmt->close();
        return $success;
    }


public function checkExist($table, $field, $value)
{
    $sql = "SELECT $field FROM $table WHERE $field = ?";
    $result = $this->getOne($sql, [$value]);
    $message = "";
    if(!empty($result)){
        $message = $value. " Đã tồn tại, vui lòng nhập lại";
        return $message;
    }else{  
        return 1;
    }
}

public function delRecord($table, $id)
{
    $sql = "DELETE FROM $table WHERE id = ?";
    $this->setQuery($sql, [$id]);
}

public function trashRecord($table, $id)
{
    $sql = "UPDATE $table SET trash = 1 WHERE id = ?";
   $this->setQuery($sql, [$id]);
}

public function restoreRecord($table, $id)
{
    $sql = "UPDATE $table SET trash = 0 WHERE id = ?";
   $this->setQuery($sql, [$id]);

}
}
?>