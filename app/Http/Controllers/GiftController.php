<?php

namespace App\Http\Controllers;

use App\Models\Gift;
use App\Models\Category;
use Illuminate\Http\Request;

class GiftController extends Controller
{
    public function index()
    {
        $gifts = Gift::with('category')->latest()->paginate(20);
        $categories = Category::orderBy('prioridad')->get();
        return view('gifts.index', compact('gifts','categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('prioridad')->get();
        return view('gifts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_regalo' => ['required','string','max:255'],
            'descripcion' => ['nullable','string'],
            'url_compra' => ['nullable','url'],
            'categoria_id' => ['required','exists:categories,id'],
        ]);
        Gift::create($data);
        return redirect()->route('gifts.index')->with('status','Regalo creado');
    }

    public function edit(Gift $gift)
    {
        $categories = Category::orderBy('prioridad')->get();
        return view('gifts.edit', compact('gift','categories'));
    }

    public function update(Request $request, Gift $gift)
    {
        $data = $request->validate([
            'nombre_regalo' => ['required','string','max:255'],
            'descripcion' => ['nullable','string'],
            'url_compra' => ['nullable','url'],
            'categoria_id' => ['required','exists:categories,id'],
            'estado' => ['nullable','string'],
        ]);
        $gift->update($data);
        return redirect()->route('gifts.index')->with('status','Regalo actualizado');
    }

    public function destroy(Gift $gift)
    {
        $gift->delete();
        return redirect()->route('gifts.index')->with('status','Regalo eliminado');
    }

    public function markReceived(Gift $gift)
    {
        $gift->estado = 'Recibido';
        $gift->save();
        return back()->with('status','Regalo marcado como recibido');
    }

    public function publicIndex(Request $request)
    {
        $categoryId = $request->query('categoria_id');
        $query = Gift::with('category')->where('estado','Pendiente');
        if ($categoryId) {
            $query->where('categoria_id', $categoryId);
        }
        $gifts = $query->orderBy('categoria_id')->orderBy('nombre_regalo')->get();
        $categories = Category::orderBy('prioridad')->get();
        return view('wishlist', compact('gifts','categories','categoryId'));
    }
}
