<?php

namespace App\Http\Controllers;

use App\Models\act;
use App\Models\blogs;
use App\Models\destination;
use App\Models\service;
use App\Models\tour;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function welcome(){
        return view('public.welcome');
    }

    public function dest(){
        $desti = destination::all();
        return view('public.destination',compact('desti'));
    }

    public function book(){
        return view('public.book');
    }

    public function detail(string $id){
        $desti = destination::findOrFail($id);
        return view('public.details',compact('desti'));
    }

    public function exp(){
        $act = service::all();
        return view('public.activities',compact('act'));
    }

    public function tour(){
        $tour = tour::all();
        return view('public.tour',compact('tour'));
    }

    public function service(){
        $service = act::all();
        return view('public.service',compact('service'));
    }

    public function blogs(){
        $blogs = blogs::all();
        return view('public.blogs',compact('blogs'));
    }

    public function blogs1(string $id){
        $blogs = blogs::findOrFail($id);
        return view('public.blogs1',compact('blogs'));
    }

}
