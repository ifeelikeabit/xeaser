<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use function Pest\Laravel\json;

class listen extends Controller
{

    public function listen(Request $req)
    {

        $data = $req->text;
        return view('listen', ['data' => $data]);

    }
}
