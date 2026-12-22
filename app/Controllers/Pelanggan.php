<?php

namespace App\Controllers;

class Pelanggan extends BaseController
{
    public function index(): string
    {
        return view('pelanggan/index', [
            'title'      => 'Data Pelanggan',
            'pageTitle'  => 'Data Pelanggan',
            'breadcrumb' => 'Dashboard / Pelanggan',
            'activeMenu' => 'pelanggan',
        ]);
    }
}
