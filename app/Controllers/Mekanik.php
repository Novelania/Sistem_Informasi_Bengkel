<?php

namespace App\Controllers;

class Mekanik extends BaseController
{
    public function index(): string
    {
        return view('mekanik/index', [
            'title'      => 'Data Mekanik',
            'pageTitle'  => 'Data Mekanik',
            'breadcrumb' => 'Dashboard / Mekanik',
            'activeMenu' => 'mekanik',
        ]);
    }
}
