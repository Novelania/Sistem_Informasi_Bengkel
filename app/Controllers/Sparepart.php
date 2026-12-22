<?php

namespace App\Controllers;

class Sparepart extends BaseController
{
    public function index(): string
    {
        return view('sparepart/index', [
            'title' => 'Data Sparepart',
            'pageTitle' => 'Data Sparepart',
            'breadcrumb' => 'Dashboard / Sparepart',
            'activeMenu' => 'sparepart',
        ]);
    }
}