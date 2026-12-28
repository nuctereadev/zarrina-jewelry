<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function index(Request $request)
    {
        $number = strtoupper(trim(en_num((string) $request->query('number'))));
        $phone = preg_replace('/\D/', '', en_num((string) $request->query('phone')));
        $searched = $number !== '' && $phone !== '';

        $order = $searched ? Order::where('number', $number)->get()->first(fn ($o) => preg_replace('/\D/', '', en_num($o->phone)) === $phone) : null;

        return view('pages.track', [
            'number' => $number,
            'phone' => $request->query('phone'),
            'searched' => $searched,
            'order' => $order,
        ]);
    }
}
