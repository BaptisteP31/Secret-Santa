<?php
namespace App\Controller;

use App\Model\Person;
use App\Model\Exclusion;

class ExclusionController extends BaseController
{
    public function index($request)
    {
        $persons = Person::all();
        $exclusions = Exclusion::allWithNames();
        $msg = $_GET['msg'] ?? null;
        echo $this->twig->render('exclusion/list.html.twig', ['persons' => $persons, 'exclusions' => $exclusions, 'msg' => $msg]);
    }

    public function add($request)
    {
        $giver = $_POST['person_id'] ?? null;
        $excluded = $_POST['excluded_person_id'] ?? null;
        if ($giver && $excluded) {
            $ok = Exclusion::create($giver, $excluded);
            if (! $ok) {
                header('Location: /exclusions?msg=not_added');
                return;
            }
        }
        header('Location: /exclusions');
    }

    public function delete($request)
    {
        $id = $_POST['id'] ?? null;
        if ($id) {
            Exclusion::delete($id);
        }
        header('Location: /exclusions');
    }
}
