<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
class SkataController extends Controller
{

public function show(string $name): View
    {
        return view('flight.profile', [
            'flight' => User::findOrFail($name)
        ]);
}
}
