<?php

namespace App\Http\Controllers;

use App\Models\VillageProfile;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function villageProfile()
    {
        $profile = VillageProfile::first();
        
        return view('village-profile', compact('profile'));
    }
}