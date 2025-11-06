<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SzincronController extends Controller
{
    public function index($ido,$uzenet){
        sleep($ido);
        $data['error'] = false;
        $data['msg'] = $uzenet;
        return response()->json($data);
    }
}
