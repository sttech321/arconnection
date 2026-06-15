<?php

namespace App\Http\Controllers;


class AdsController extends Controller
{
    public function index()
    {
        return view('ads.index');
    }

    public function show($adId)
    {
        return view('ads.show', compact('adId'));
    }

    public function create()
    {
        return view('ads.create');
    }

    public function edit($adId)
    {
        return view('ads.edit', compact('adId'));
    }
}