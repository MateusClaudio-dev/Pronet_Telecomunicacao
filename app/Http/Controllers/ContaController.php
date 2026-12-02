<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use App\Http\Requests\ContaRequest;
use App\Models\Conta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContaController extends Controller
{
    // Recupera os registro do BD
    public function index(Request $request) 
    {
        // Filtra os dados pelo campo de pessquisa
        $contas = Conta::when($request->has('nome'), function($whenQuery) use($request) {
            $whenQuery->where('nome', 'like', '%' . $request->nome . '%');
        })
        // Filtra os dados pela data de início
        ->when($request->filled('data-inicio'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '>=', \Carbon\Carbon::parse($request->data_inicio)->format
            ('Y-m-d'));
        })
        // Filtra os dados pela data fim
        ->when($request->filled('data_fim'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '<=', \Carbon\Carbon::parse($request->data_fim)->format
            ('Y-m-d'));
        })
        ->with('situacaoConta')
        ->orderByDesc('created_at')
        ->paginate(10)
        ->withQueryString();

        
        
        // Carrega a view
        return view('contas.index', [
            'contas' => $contas,
            'nome' => $request->nome,
            'data_inicio' => $request->data_inicio,
            'data_fim' => $request->data_fim,
        ]);
    }

    // Criar formulário
    public function create()
    {
        return view('contas.create');
    }

    // Cadastrar no BD nova conta 
    public function store(ContaRequest $request)
    {
        // Validar formulário
        $request->validated();

        try {
            // Cadastrar no BD na tabela 'contas' os valores de todos os campos
            $conta = Conta::create([
                'nome' => $request->nome,
                'valor' => str_replace(',', '.', str_replace('.', '', $request->valor)),
                'vencimento' => $request->vencimento
            ]);
            
            // Salvar log
            Log::info('Conta cadastrada', ['id' => $conta->id, 'conta' => $conta]);

            // Redirecionar para tela de vizualização + mensagem de sucesso.
            return redirect()->route('conta.show', ['contaSelecionadaId' => $conta->id])->with('success', 'Cliente cadastrada com sucesso');
            
        } catch (Exception $error) {
            // Salvar Log
            Log::warning('Erro ao tentar salvar registro', ['erro' => $error->getMessage()]);

            // Retorna mensagem de erro personalizada.
            return back()->withInput()->with('error', 'Não foi possível cadastrar. Tente novamente mais tarde');
        }

    }

    // Mostar contas salvas no BD
    public function show(Conta $contaSelecionadaId)
    {
        // Exibi detalhes da conta apontada pela URL por meio do ID
        return view ('contas.show', ['conta' => $contaSelecionadaId]);
    }

    // Carregar formulário editar conta
    public function edit(Conta $contaSelecionadaId)
    {

        return view('contas.edit', ['conta' => $contaSelecionadaId]);
    }

    // Editar no BD a conta
    public function update(ContaRequest $request, Conta $contaSelecionadaId)
    {   
        $request->validated();

        try {
           $contaEditada = $contaSelecionadaId->update([
            'nome' => $request->nome,
            'valor' => str_replace( ',', '.', str_replace( '.', '', $request->valor) ),
            'vencimento' => \Carbon\Carbon::createFromFormat('d/m/Y', $request->vencimento)->format('Y-m-d')
        ]);

        // Salvar log
        Log::info('Conta editada', ['conta' => $contaSelecionadaId]);
        
        // Redirecionar para tela de vizualização + mensagem de sucesso.
        return redirect()->route('conta.show', ['contaSelecionadaId' => $contaSelecionadaId->id])->with('success', 'Registro editado com sucesso');

        } catch (Exception $error) {
            // Salvar Log
            Log::warning('Erro ao tentar editar registro', ['erro' => $error->getMessage()]);

            // Retorna mensagem de erro personalizada.
            return back()->withInput()->with('error', 'Não foi possível editar no momento. Tente novamente mais tarde');
        }
    }

    // Excluir a conta do BD
    public function destroy(Conta $contaSelecionadaId)
    {
        $contaSelecionadaId->delete();

        return redirect()->route('conta.index')->with('success', 'Conta apagada');
    }

    public function gerarPdf(Request $request) 
    {
        
         // Filtra os dados pelo campo de pessquisa
        $contas = Conta::when($request->has('nome'), function($whenQuery) use($request) {
            $whenQuery->where('nome', 'like', '%' . $request->nome . '%');
        })
        // Filtra os dados pela data de início
        ->when($request->filled('data_inicio'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '>=', \Carbon\Carbon::parse($request->data_inicio)->format
            ('Y-m-d'));
        })
        // Filtra os dados pela data fim
        ->when($request->filled('data_fim'), function($whenQuery) use($request) {
            $whenQuery->where('vencimento', '<=', \Carbon\Carbon::parse($request->data_fim)->format
            ('Y-m-d'));
        })
        ->orderByDesc('created_at')
        ->get();

        $totalValor = $contas->sum('valor');

        $pdf = PDF::loadView('contas.gerar-pdf', [
            'contas' => $contas,
            'totalValor' => $totalValor
        ])->setPaper('a4','portrait');

        return $pdf->download('listar_contas.pdf');
    }
}
