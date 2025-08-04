<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Card extends Component
{
    /**
     * Create a new component instance.
     */


    public $nama;
    public $username;
    public $foto;
    public $deskripsi;

    public function __construct($nama, $username, $foto, $deskripsi)
    {
        $this->nama = $nama;
        $this->username = $username;
        $this->foto = $foto;
        $this->deskripsi = $deskripsi;
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.card');
    }
}
