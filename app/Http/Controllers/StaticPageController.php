<?php

namespace App\Http\Controllers;


class StaticPageController extends Controller
{
    public function faq()
    {
        return view('Pages.beranda.faq');
    }

    public function services()
    {
        return view('Pages.services.show');
    }

    public function story()
    {
        return view('Pages.ceritaKami.show');
    }
}