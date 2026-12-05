<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('dashboard/index', [
            'title'  => 'Dashboard',
            'orders' => [], // replace with a model query
        ]);
    }
}