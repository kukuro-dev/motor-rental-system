<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('landing-index');  // loads app/Views/landing-index.php
    }

     public function about()
    {
        return view('about'); // The new about page
    }

      public function service()
    {
        return view('service'); // The new service page
    }

     public function contact()
    {
        return view('contact'); // The new contact page
    }
}
