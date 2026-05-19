<?php

namespace App\Controllers;

class CreneauController extends BaseController
{
    /**
     * Affiche la liste des créneaux
     */
    public function list()
    {
        return view('creneaux');
    }
}
