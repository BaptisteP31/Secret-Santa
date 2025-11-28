<?php
namespace App\Model;

use App\Config\Database;

class Person
{
    public static function all()
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->query('SELECT * FROM persons ORDER BY id');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function find($id)
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT * FROM persons WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function create($firstname, $lastname)
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('INSERT INTO persons (firstname, lastname) VALUES (?,?)');
        $stmt->execute([$firstname, $lastname]);
        return $pdo->lastInsertId();
    }

    public static function delete($id)
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('DELETE FROM persons WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
