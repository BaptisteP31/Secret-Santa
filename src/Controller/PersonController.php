<?php
namespace App\Controller;

use App\Model\Person;
use App\Model\Exclusion;

class PersonController extends BaseController
{
    public function index($request)
    {
        $persons = Person::all();
        echo $this->twig->render('person/list.html.twig', ['persons' => $persons]);
    }

    public function add($request)
    {
        // $request is an array (from public/index.php -> $_REQUEST)
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($method === 'POST') {
            $firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
            $lastname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
            if ($firstname && $lastname) {
                Person::create($firstname, $lastname);
                header('Location: /persons');
                return;
            }
        }
        $persons = Person::all();
        echo $this->twig->render('person/add.html.twig', ['persons' => $persons]);
    }

    public function delete($request)
    {
        $id = $_POST['id'] ?? null;
        if ($id) {
            Person::delete($id);
        }
        header('Location: /persons');
    }
}
