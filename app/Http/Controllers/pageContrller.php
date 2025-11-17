<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class pageContrller extends Controller
{
    public function showHome(){
        return view('welcome');
    }
    public function showUsers(){
        return view('user');
    }
    public function showUser(string $id){
        return view('user', compact ('id'));
    }
}
