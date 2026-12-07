<?php
namespace App\Controllers;
use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function bendahara()
    {
        return view('dashboard/bendahara', ['nama' => session()->get('bendahara_nama')]);
    }

    public function ketua()
    {
        return view('dashboard/ketua', ['nama' => session()->get('ketua_nama')]);
    }

    public function anggota()
    {
        return view('dashboard/anggota', ['nama' => session()->get('anggota_nama')]);
    }
}