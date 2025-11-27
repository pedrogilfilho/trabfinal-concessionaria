<?php

namespace App\Http\Controllers;

use App\Models\Carro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarroController extends Controller
{
    /**
     * Listar todos os carros
     */
    public function index()
    {
        $carros = Carro::orderBy('created_at', 'desc')->paginate(12);
        
        return view('carros.index', compact('carros'));
    }

    /**
     * Mostrar formulário de criação
     */
    public function create()
    {
        return view('carros.create');
    }

    /**
     * Armazenar novo carro
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'ano' => 'required|integer|min:1900|max:' . date('Y'),
            'preco' => 'required|integer|min:0',
            'descricao' => 'nullable|string|max:1000',
            'imagem' => 'nullable|image|mimes:png,jpg,jpeg|max:5120', // 5MB
        ]);

        // Processar upload de imagem
        if ($request->hasFile('imagem')) {
            $file = $request->file('imagem');
            $path = $file->store('carros', 'public');
            $validated['imagem_path'] = $path;
            $validated['imagem_url'] = asset('storage/' . $path);
        }

        // Salvar última marca acessada em cookie
        cookie()->queue('ultima_marca', $validated['marca'], 60 * 24 * 30); // 30 dias

        Carro::create($validated);

        return redirect()->route('carros.index')
                        ->with('success', 'Carro criado com sucesso!');
    }

    /**
     * Mostrar detalhes de um carro
     */
    public function show(Carro $carro)
    {
        return view('carros.show', compact('carro'));
    }

    /**
     * Mostrar formulário de edição
     */
    public function edit(Carro $carro)
    {
        return view('carros.edit', compact('carro'));
    }

    /**
     * Atualizar carro
     */
    public function update(Request $request, Carro $carro)
    {
        $validated = $request->validate([
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'ano' => 'required|integer|min:1900|max:' . date('Y'),
            'preco' => 'required|integer|min:0',
            'descricao' => 'nullable|string|max:1000',
            'imagem' => 'nullable|image|mimes:png,jpg,jpeg|max:5120', // 5MB
        ]);

        // Processar upload de imagem
        if ($request->hasFile('imagem')) {
            // Deletar imagem antiga
            if ($carro->imagem_path && Storage::disk('public')->exists($carro->imagem_path)) {
                Storage::disk('public')->delete($carro->imagem_path);
            }

            // Salvar nova imagem
            $file = $request->file('imagem');
            $path = $file->store('carros', 'public');
            $validated['imagem_path'] = $path;
            $validated['imagem_url'] = asset('storage/' . $path);
        }

        // Salvar última marca acessada em cookie
        cookie()->queue('ultima_marca', $validated['marca'], 60 * 24 * 30); // 30 dias

        $carro->update($validated);

        return redirect()->route('carros.index')
                        ->with('success', 'Carro atualizado com sucesso!');
    }

    /**
     * Deletar carro
     */
    public function destroy(Carro $carro)
    {
        // Deletar imagem
        if ($carro->imagem_path && Storage::disk('public')->exists($carro->imagem_path)) {
            Storage::disk('public')->delete($carro->imagem_path);
        }

        $carro->delete();

        return redirect()->route('carros.index')
                        ->with('success', 'Carro deletado com sucesso!');
    }
}
