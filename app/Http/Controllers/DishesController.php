<?php

namespace App\Http\Controllers;

use App\Models\Gerecht;
use App\Models\GerechtSoort;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DishesController extends Controller
{
    public function index()
    {
        $dishes = Gerecht::with('soort')->orderBy('id')->get();

        return view('admin.dishes.index', compact('dishes'));
    }

    public function create()
    {
        $categories = GerechtSoort::orderBy('id')->get();
        $newNumber = Gerecht::pluck('nummer')
            ->filter(fn ($number) => ctype_digit((string) $number))
            ->map(fn ($number) => (int) $number)
            ->max() + 1;
 

       
        return view('admin.dishes.create', compact('categories', 'newNumber'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nummer' => ['required', 'string', Rule::unique('gerechten', 'nummer')],
            'naam' => 'required|string',
            'prijs' => 'required|numeric',
            'soort' => 'required|exists:gerecht_soort,id',
        ]);

        Gerecht::create($data);
        return redirect()->route('admin.dishes.index')->with('success', 'Gerecht toegevoegd.');
    }

    public function edit($id)
    {
        $dish = Gerecht::findOrFail($id);
        $categories = GerechtSoort::orderBy('id')->get();
        return view('admin.dishes.edit', compact('dish', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $dish = Gerecht::findOrFail($id);

        $data = $request->validate([
            'nummer' => ['required', 'string', Rule::unique('gerechten', 'nummer')->ignore($dish->id)],
            'naam' => 'required|string',
            'prijs' => 'required|numeric',
            'soort' => 'required|exists:gerecht_soort,id',
        ]);

        $dish->update($data);
        $dish->gewijzigd_op = now();
        $dish->save();

        return redirect()->route('admin.dishes.index')->with('success', 'Gerecht bijgewerkt.');
    }

    public function destroy($id)
    {
        $dish = Gerecht::findOrFail($id);
        $dish->delete();
        return redirect()->route('admin.dishes.index')->with('success', 'Gerecht verwijderd.');
    }

    public function copy($id)
    {
        $dish = Gerecht::findOrFail($id);
        $categories = GerechtSoort::orderBy('id')->get();

        // Generate a new unique number
        $newNumber = $this->generateUniqueNumber($dish->nummer);

        return view('admin.dishes.copy', compact('dish', 'categories', 'newNumber'));
    }

    private function generateUniqueNumber($baseNumber)
    {

        if (preg_match('/[a-z]$/i', $baseNumber)) {
            $suffix = substr($baseNumber, -1); // Get the last character
            $baseNumber = substr($baseNumber, 0, -1); // Remove the last character
        } else {
            $suffix = 'a';
        }
        $newNumber = $baseNumber . $suffix;

        while (Gerecht::where('nummer', $newNumber)->exists()) {
            $suffix++;
            if ($suffix > 'z') {
                throw new \Exception('Unable to generate unique number. Maximum suffix reached.');
            }
            $newNumber = $baseNumber . $suffix;
        }

        return $newNumber;
    }
}
