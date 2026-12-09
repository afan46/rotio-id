<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('website/home');
    }

    public function contact()
    {
        return view('website/contact');
    }
}
