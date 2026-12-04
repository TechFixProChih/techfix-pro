<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'asunto' => 'required|string|max:150',
            'mensaje' => 'required|string|max:5000',
        ]);

        ContactMessage::create([
            'name' => $datos['nombre'],
            'email' => $datos['email'],
            'subject' => $datos['asunto'],
            'message' => $datos['mensaje'],
            'status' => 'pendiente',
        ]);

        return redirect()->route('contacto')
            ->with('success', 'Tu mensaje fue enviado correctamente.');
    }
}
