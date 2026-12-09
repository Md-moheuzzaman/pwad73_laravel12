<?php

namespace App\Http\Controllers;

use App\Models\Student;

use Illuminate\Http\Request;
use Inertia\Inertia;

class FrontController extends Controller
{
    public function home(){
         $data['students'] = Student::all();
          // $data ['title'] = "Home page"; 
          // $data ['msg'] = "Today's Pitthas was too good";
          //$data['pithas'] = ['vapa pitha', 'pati shapta', 'jhal pitha'];
         return Inertia::render('Home', $data);
    }

    public function about(){
         return Inertia::render('About');
    }
    public function contact(){
         return Inertia::render('Contact');
    }
}
