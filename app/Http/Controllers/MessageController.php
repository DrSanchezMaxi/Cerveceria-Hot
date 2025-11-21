<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|min:2',
            'email'   => 'required|email',
            'message' => 'required|string|min:5',
        ]);

        Message::create($data);

        return back()->with('ok', '¡Tu mensaje fue enviado correctamente!');
    }
}
