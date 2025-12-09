<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloWorldController extends Controller
{
    public function sayHello()
    {
        return 'Hello, World!';
    }
}
