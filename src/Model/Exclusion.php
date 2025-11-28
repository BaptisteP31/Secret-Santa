<?php
namespace App\Model;

use App\Config\Database;

class Exclusion
{
    public static function all()
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->query('SELECT * FROM exclusions');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function create($person_id, $excluded_person_id)
    {
        // prevent self-exclusion
        if ($person_id == $excluded_person_id) return false;
        $pdo = Database::getPdo();
        // check duplicate
        $check = $pdo->prepare('SELECT COUNT(*) as c FROM exclusions WHERE person_id = ? AND excluded_person_id = ?');
        $check->execute([$person_id, $excluded_person_id]);
        $r = $check->fetch(\PDO::FETCH_ASSOC);
        if ($r && $r['c'] > 0) return false;
        $stmt = $pdo->prepare('INSERT INTO exclusions (person_id, excluded_person_id) VALUES (?,?)');
        return $stmt->execute([$person_id, $excluded_person_id]);
    }

    public static function excludedFor($person_id)
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('SELECT excluded_person_id FROM exclusions WHERE person_id = ?');
        $stmt->execute([$person_id]);
        return array_column($stmt->fetchAll(\PDO::FETCH_ASSOC), 'excluded_person_id');
    }

    public static function allWithNames()
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->query('SELECT e.id, e.person_id, e.excluded_person_id, p1.firstname AS giver_firstname, p1.lastname AS giver_lastname, p2.firstname AS excl_firstname, p2.lastname AS excl_lastname FROM exclusions e JOIN persons p1 ON p1.id = e.person_id JOIN persons p2 ON p2.id = e.excluded_person_id ORDER BY e.id');
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function delete($id)
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->prepare('DELETE FROM exclusions WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
