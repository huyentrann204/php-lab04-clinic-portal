<?php

namespace app\Controllers;

class HomeController
{
    public function index(): void
    {
        view('home', [
            'view' => 'home',
        ]);
    }
}