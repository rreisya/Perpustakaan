<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
public function index() {
    $loggedIn = true;
    $menus = array(
        array(
            'label' => 'Home',
            'href' => '#'
        ),
        array(
            'label' => 'Books',
            'href' => '#'
        ),
    );

    return view('pages.user.home', array(
        'loggedIn' => $loggedIn,
        'menus' => $menus
    ));
}  
}