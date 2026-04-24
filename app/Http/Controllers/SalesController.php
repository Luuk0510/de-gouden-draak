<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bestelling;
use Carbon\Carbon;

class SalesController extends Controller
{
    public function getSalesData(Request $request)
    {
        $validated = $request->validate([
            'startDate' => ['required', 'date'],
            'endDate' => ['required', 'date', 'after_or_equal:startDate'],
        ]);

        $startDate = Carbon::parse($validated['startDate'])->startOfDay();
        $endDate = Carbon::parse($validated['endDate'])->endOfDay();

        $bestellingen = Bestelling::with('gerechtenHeeftBestelling.gerechtModel')
            ->whereHas('gerechtenHeeftBestelling')
            ->whereBetween('datum', [$startDate, $endDate])
            ->get();

        $salesData = $bestellingen->map(function ($bestelling) {
            $gerechten = $bestelling->gerechtenHeeftBestelling
                ->map(function ($item) {
                    $gerecht = $item->gerechtModel;

                    if (! $gerecht) {
                        return null;
                    }

                    return [
                        'id' => $item->id,
                        'gerecht_id' => $gerecht->id,
                        'naam' => $gerecht->naam,
                        'prijs' => $gerecht->prijs,
                        'aantal' => $item->deel,
                        'subtotaal' => $gerecht->prijs * $item->deel,
                    ];
                })
                ->filter()
                ->values();

            $totaal = $gerechten->sum('subtotaal');
            $formattedDate = Carbon::parse($bestelling->datum)->format('d-m-Y');

            return [
                'id' => $bestelling->id,
                'datum' => $formattedDate,
                'tafel_nummer' => $bestelling->tafel_nummer,
                'gerechten' => $gerechten,
                'totaal' => $totaal,
            ];
        });

        return response()->json($salesData);
    }
}
