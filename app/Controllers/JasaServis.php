<?php

namespace App\Controllers;

class JasaServis extends BaseController
{
    public function index(): string
    {
        return view('jasa_servis/index', [
            'title'      => 'Data Jasa Servis',
            'pageTitle'  => 'Data Jasa Servis',
            'breadcrumb' => 'Dashboard / Jasa Servis',
            'activeMenu' => 'jasa-servis',
        ]);
    }
}
