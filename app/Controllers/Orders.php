<?php
namespace App\Controllers;

class Orders extends BaseController
{
    public function index()
    {
        return view('orders/index', ['title' => 'Orders']);
    }
}