<?php

namespace App\Http\Controllers;

use App\Models\LottoDraw;
use App\Services\LottoService;
use Illuminate\Http\Request;

class LottoController extends Controller
{
    public function draw(LottoService $lotto)
    {
        $numbers = $lotto->draw();

        $saved = LottoDraw::create([
            'numbers' => $numbers
        ]);

        return response()->json([
            'id' => $saved->id,
            'numbers' => $numbers,
            'created_at' => $saved->created_at,
        ]);
    }

    public function history()
    {
        return LottoDraw::query()
            ->latest()
            ->take(20)
            ->get(['id', 'numbers', 'created_at']);
    }

    public function simulate(Request $request, LottoService $lotto)
    {
        // biztonság: ne fagyasszuk le a gépet
        $runs = (int) $request->query('runs', 100000);
        $runs = max(1, min($runs, 200000)); // 200k plafon

        return response()->json(
            $lotto->simulate($runs)
        );
    }
}
