<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Cookie: kunjungan pertama atau kembali
        $sambutan = $this->request->getCookie('netter')
            ? 'Welcome To My Website'
            : 'Welcome To My website';

        $this->response->setCookie('netter', '1', 60);

        return view('pages/home', [
            'title'    => 'Beranda',
            'sambutan' => $sambutan,
        ]);
    }
}
