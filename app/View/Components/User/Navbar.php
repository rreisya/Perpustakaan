<?php

namespace App\View\Components\User;

use Illuminate\View\Component;

class Navbar extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render(): View|Closure|string
{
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

    return view('components.user.navbar', array(
        'loggedIn' => $loggedIn,
        'menus' => $menus
    ));
}
}