<?php

// INSERT INTO table (field1, field2) VALUES (:field1, :field2)
function insert(PDO $conn, string $table, array $data)
{
    $fields = array_keys($data);
    $quotedFields = array_map(function ($f) {
        return "`$f`";
    }, $fields);
    $placeholders = array_map(function ($f) {
        return ":$f";
    }, $fields);

    $sql = "INSERT INTO `$table` (" . implode(", ", $quotedFields) . ") VALUES (" . implode(", ", $placeholders) . ")";

    $stmt = $conn->prepare($sql);

    if ($stmt->execute($data)) {
        return $conn->lastInsertId();
    }

    return false;
}


/*
Usage:
insert($conn, 'users', [
    'name' => 'Adams',
    'email' => 'adams@example.com'
]);
*/


// SELECT * FROM table [WHERE conditions]
function select(PDO $conn, string $table, array $where = []): array
{
    $sql = "SELECT * FROM `$table`";
    if (!empty($where)) {
        $conditions = [];
        foreach ($where as $key => $val) {
            $conditions[] = "`$key` = :$key";
        }
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($where);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
/*
Usage:
select($conn, 'users'); // Get all users
select($conn, 'users', ['level' => '100']); // Get users with level = 100
*/


// SELECT * FROM table WHERE id = ?
function findById(PDO $conn, string $table, int $id): ?array
{
    $sql = "SELECT * FROM `$table` WHERE id = :id LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ?: null;
}
/*
Usage:
$user = findById($conn, 'users', 1); // Get user with id = 1
*/


// UPDATE table SET field1 = :field1 WHERE conditions
function update(PDO $conn, string $table, array $data, array $where): bool
{
    $setParts = [];
    foreach ($data as $key => $val) {
        $setParts[] = "`$key` = :$key";
    }

    $whereParts = [];
    foreach ($where as $key => $val) {
        $whereParts[] = "`$key` = :where_$key";
    }

    $sql = "UPDATE `$table` SET " . implode(", ", $setParts) . " WHERE " . implode(" AND ", $whereParts);

    $params = array_merge($data, []);
    foreach ($where as $key => $val) {
        $params["where_$key"] = $val;
    }

    $stmt = $conn->prepare($sql);
    return $stmt->execute($params);
}
/*
Usage:
update($conn, 'users', ['email' => 'new@example.com'], ['id' => 1]);
*/


// DELETE FROM table WHERE conditions
function delete(PDO $conn, string $table, array $where): bool
{
    $whereParts = [];
    foreach ($where as $key => $val) {
        $whereParts[] = "`$key` = :$key";
    }

    $sql = "DELETE FROM `$table` WHERE " . implode(" AND ", $whereParts);
    $stmt = $conn->prepare($sql);
    return $stmt->execute($where);
}
/*
Usage:
delete($conn, 'users', ['id' => 1]); // Delete user with id = 1
*/

function query(PDO $conn, string $sql, array $params = []): array
{
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
