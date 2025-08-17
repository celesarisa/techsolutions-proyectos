<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class UfController extends Controller
{
    public static function getUf()
    {
        $response = Http::get('https://mindicador.cl/api/uf');
        $uf = $response->json()['serie'][0]['valor'] ?? 0;
        return $uf;
    }
}