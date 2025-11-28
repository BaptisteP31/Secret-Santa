<?php
namespace App\Controller;

use App\Model\Person;
use App\Model\Exclusion;
use App\Model\Draw;

class DrawController extends BaseController
{
    public function index($request)
    {
        $persons = Person::all();
        echo $this->twig->render('draw/index.html.twig', ['persons' => $persons]);
    }

    public function run($request)
    {
        $persons = Person::all();
        $ids = array_column($persons, 'id');

        // build exclusion map
        $exclusions = [];
        foreach ($ids as $id) {
            $exclusions[$id] = Exclusion::excludedFor($id);
        }

        // try to compute a valid matching with simple backtracking
        $pairs = $this->computeMatching($ids, $exclusions);
        if ($pairs === null) {
            echo $this->twig->render('draw/result.html.twig', ['error' => 'Impossible de trouver une attribution respectant les exclusions']);
            return;
        }

        $drawNumber = Draw::lastDrawNumber() + 1;
        Draw::savePairs($drawNumber, $pairs);

        // prepare display data
        $results = [];
        foreach ($pairs as $giver => $receiver) {
            $g = array_values(array_filter($persons, fn($p) => $p['id'] == $giver))[0];
            $r = array_values(array_filter($persons, fn($p) => $p['id'] == $receiver))[0];
            $results[] = ['giver' => $g, 'receiver' => $r];
        }

        echo $this->twig->render('draw/result.html.twig', ['pairs' => $results, 'drawNumber' => $drawNumber]);
    }

    private function computeMatching(array $ids, array $exclusions)
    {
        // try random permutations up to attempts
        $attempts = 2000;
        for ($i = 0; $i < $attempts; $i++) {
            $shuffled = $ids;
            shuffle($shuffled);
            $ok = true;
            $pairs = [];
            foreach ($ids as $index => $giver) {
                $receiver = $shuffled[$index];
                if ($giver == $receiver) { $ok = false; break; }
                if (in_array($receiver, $exclusions[$giver] ?? [])) { $ok = false; break; }
                $pairs[$giver] = $receiver;
            }
            if ($ok) return $pairs;
        }
        // fallback to backtracking exact algorithm
        $used = [];
        $pairs = [];
        // ensure $shuffled is a variable (empty array if never set)
        $shuffledVar = $shuffled ?? [];
        if ($this->backtrackPairs($ids, $exclusions, 0, $shuffledVar, $used, $pairs)) {
            return $pairs;
        }
        return null;
    }

    private function backtrackPairs($ids, $exclusions, $pos, &$shuffled, &$used, &$pairs)
    {
        if ($pos >= count($ids)) return true;
        $giver = $ids[$pos];
        foreach ($ids as $candidate) {
            if (isset($used[$candidate])) continue;
            if ($candidate == $giver) continue;
            if (in_array($candidate, $exclusions[$giver] ?? [])) continue;
            $used[$candidate] = true;
            $pairs[$giver] = $candidate;
            if ($this->backtrackPairs($ids, $exclusions, $pos + 1, $shuffled, $used, $pairs)) return true;
            unset($used[$candidate]);
            unset($pairs[$giver]);
        }
        return false;
    }
}
