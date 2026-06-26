<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::paginate(5); 
        return view('pages.services', compact('services'));
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);
        return view('pages.service-detail', compact('service'));
    }
}