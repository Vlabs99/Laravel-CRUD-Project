<?php
namespace App\Http\Controllers;

use App\Models\Pizza;
use Illuminate\Http\Request;

class PizzaController extends Controller
{
    public function index()
    {
        $pizzas = Pizza::all();

        return view('pizzas.index', compact('pizzas'));
    }

    public function create()
    {
        return view('pizzas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'size' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
        ]);

        Pizza::create($validated);

        return redirect()->route('pizzas.index')
            ->with('success', 'Pizza added successfully.');
    }

    public function show(Pizza $pizza)
    {
        return view('pizzas.show', compact('pizza'));
    }

    public function edit(Pizza $pizza)
    {
        return view('pizzas.edit', compact('pizza'));
    }

    public function update(Request $request, Pizza $pizza)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'size' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
        ]);

        $pizza->update($validated);

        return redirect()->route('pizzas.index')
            ->with('success', 'Pizza updated successfully.');
    }

    public function destroy(Pizza $pizza)
    {
        $pizza->delete();

        return redirect()->route('pizzas.index')
            ->with('success', 'Pizza deleted successfully.');
    }
}
