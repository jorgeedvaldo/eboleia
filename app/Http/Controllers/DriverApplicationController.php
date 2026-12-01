<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDriverApplicationRequest;
use App\Models\DriverApplication;

class DriverApplicationController extends Controller
{
    public function store(StoreDriverApplicationRequest $request)
    {
        $data = $request->validated();

        DriverApplication::create([
            'name' => trim($data['name']),
            'phone' => $data['phone'],
            'has_license' => $data['has_license'] === 'sim',
            'vehicle_type' => $data['vehicle_type'],
            'owns_vehicle' => $data['owns_vehicle'] === 'sim',
            'consented_at' => now(),
            'ip_address' => $request->ip(),
        ]);

        $message = 'Recebemos o teu registo! Entraremos em contacto muito em breve.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 201);
        }

        return redirect()->route('home')->with('success', $message);
    }
}
