<?php
namespace App\Model;

use App\Config\Database;

class Draw
{
    // save a set of pairs for a given draw number
    public static function savePairs($drawNumber, array $pairs)
    {
        $pdo = Database::getPdo();
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO draw_pairs (draw_number, giver_id, receiver_id) VALUES (?,?,?)');
        foreach ($pairs as $giver => $receiver) {
            $stmt->execute([$drawNumber, $giver, $receiver]);
        }
        $pdo->commit();
    }

    public static function lastDrawNumber()
    {
        $pdo = Database::getPdo();
        $stmt = $pdo->query('SELECT MAX(draw_number) AS maxn FROM draw_pairs');
        $r = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $r ? (int)$r['maxn'] : 0;
    }
}
