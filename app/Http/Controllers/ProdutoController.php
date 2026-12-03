<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

class ProdutoController extends Controller
{
    // Listar, pesquisar, filtrar e ordenar produtos
    public function index(Request $request)
    {
        $query = Produto::with('categoria');

        // Pesquisa por nome ou descrição
        if ($request->filled('pesquisa')) {
            $pesquisa = $request->pesquisa;

            $query->where(function ($q) use ($pesquisa) {
                $q->where('nome', 'like', "%{$pesquisa}%")
                  ->orWhere('descricao', 'like', "%{$pesquisa}%");
            });
        }

        // Filtrar por categoria
        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        // Ordenar produtos
        $ordenacao = $request->input('ordenacao', 'nome_asc');

        switch ($ordenacao) {
            case 'preco_asc':
                $query->orderBy('preco', 'asc');
                break;

            case 'preco_desc':
                $query->orderBy('preco', 'desc');
                break;

            case 'nome_desc':
                $query->orderBy('nome', 'desc');
                break;

            default:
                $query->orderBy('nome', 'asc');
                break;
        }

        $produtos = $query->get();
        $categorias = Categoria::all();

        return view('produtos.index', compact('produtos', 'categorias'));
    }

    // Formulário para criar produto
    public function create()
    {
        $categorias = Categoria::all();

        return view('produtos.create', compact('categorias'));
    }

    // Guardar produto
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|min:3',
            'descricao' => 'required',
            'preco' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'imagem' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'categoria_id' => 'required|exists:categorias,id'
        ]);

        $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));

        $resultado = $cloudinary->uploadApi()->upload(
            $request->file('imagem')->getRealPath(),
            ['folder' => 'loja_gaming']
        );

        $dados['imagem'] = $resultado['secure_url'];

        Produto::create($dados);

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Produto criado com sucesso!');
    }

    // Mostrar detalhes do produto
    public function show(Produto $produto)
    {
        $produto->load('categoria');

        return view('produtos.show', compact('produto'));
    }

    // Formulário para editar produto
    public function edit(Produto $produto)
    {
        $categorias = Categoria::all();

        return view('produtos.edit', compact('produto', 'categorias'));
    }

    // Atualizar produto
    public function update(Request $request, Produto $produto)
    {
        $dados = $request->validate([
            'nome' => 'required|min:3',
            'descricao' => 'required',
            'preco' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'categoria_id' => 'required|exists:categorias,id'
        ]);

        // Se for enviada uma nova imagem
        if ($request->hasFile('imagem')) {
            $cloudinary = new Cloudinary(env('CLOUDINARY_URL'));

            $resultado = $cloudinary->uploadApi()->upload(
                $request->file('imagem')->getRealPath(),
                ['folder' => 'loja_gaming']
            );

            $dados['imagem'] = $resultado['secure_url'];
        } else {
            unset($dados['imagem']);
        }

        $produto->update($dados);

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Produto atualizado com sucesso!');
    }

    // Eliminar produto
    public function destroy(Produto $produto)
    {
        $produto->delete();

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Produto eliminado com sucesso!');
    }
}
