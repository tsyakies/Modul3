<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
        public function index()
    {
    $dosens = [
        ['nama1' => 'Tasya',   'nip1' => '0123456789'],
        ['nama2' => 'Thalita',   'nip2' => '9876543210'],
        ['nama3' => 'Nabila','nip3' => '1122334455'],
       ];
        return view('dosen.index', ['dosens' => $dosens]);

    }
}
