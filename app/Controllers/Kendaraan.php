<?php

namespace App\Controllers;

class Kendaraan extends BaseController
{
    public function index(): string
    {
        return view('kendaraan/index', [
            'title'      => 'Data Kendaraan',
            'pageTitle'  => 'Data Kendaraan',
            'breadcrumb' => 'Dashboard / Kendaraan',
            'activeMenu' => 'kendaraan',
        ]);
    }
}
