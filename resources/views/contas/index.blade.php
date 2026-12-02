@extends('layout.admin')

@section('content')
    <div class="card mt-3 mb-4 border-ligth shadow">
        <div class="card-header d-flex justify-content-between">
            <span>Pesquisar</span>
        </div>

        <div class="card-body">
            <form action="{{ route('conta.index') }}">
                <div class="row">

                    <div class="col-md-3 col-sm-12">
                        <label class="form-label" for="nome">Nome</label>
                        <input type="text" name="nome" id="nome" class="form-control" value="{{ $nome }}" 
                        placeholder="Nome da conta">
                    </div>

                    <div class="col-md-3 col-sm-12">
                        <label class="form-label" for="nome">Data início</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control" value="{{ $data_inicio }}">
                    </div>
                    
                    <div class="col-md-3 col-sm-12">
                        <label class="form-label" for="nome">Data fim</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control" value="{{ $data_fim }}">
                    </div>

                    <div class="col-md-3 col-sm-12 mt-3 pt-3">
                        <button type="submit" class="btn btn-primary bt-sm">Pesquisar</button>
                        <a href="{{ route('conta.index') }}" class="btn btn-secondary bt-sm">Limpar</a>
                    </div>

                </div>
            </form>
        </div>


    </div>
        <div class="card mt-4 mb-4 border-light shadow">
            <div class="card-header d-flex justify-content-between">
                <span>Registro de clientes</span>
                <span>
                    <a class="btn btn-success btn-sm" href="{{ route('conta.create') }}">Cadastrar novo cliente</a>    
                    <a class="btn btn-warning btn-sm" href="{{ url('gerar-pdf-conta?' . request()->getQueryString() ) }}">Gerar PDF</a>    
                </span>
            </div>
           
            <!-- Feedback de sucesso para o usúario -->
            <x-alert />

            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th ecope="col">Nome</th>
                            <th ecope="col">Plano</th>
                            <th ecope="col">Vencimento</th>
                            <th ecope="col">Situação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($contas as $conta)
                            <tr>
                                <td>{{$conta->nome}}</td>
                                <td>{{ number_format($conta->valor, 2, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($conta->vencimento)->tz('America/Sao_Paulo')->format('d/m/Y') }}</td>
                                <td>{!! '<span class="badge text-bg-' . $conta->situacaoConta->cor . ' ">' . $conta->situacaoConta->nome . '</span>' !!}</td>
                                <td class="d-md-flex justify-content-center">
                                    <a href="{{ route('conta.show', ['contaSelecionadaId' => $conta->id] ) }}">
                                        <button class="btn btn-outline-primary btn-sm me-2">Ver detalhes</button>
                                    </a>
                                    <a href="{{ route('conta.edit', ['contaSelecionadaId' => $conta->id] ) }}">
                                        <button class="btn btn-outline-primary btn-sm me-2">Editar</button>
                                    </a>
                                    <form id="formExcluir{{$conta->id}}" action="{{ route('conta.destroy', ['contaSelecionadaId' => $conta->id] ) }}" method="POST">
                                        @csrf
                                        @method('delete')
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm me-2"  
                                            onclick="confirmarExclusao(event, '{{ $conta->id }}' )">
                                            
                                            Apagar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <span class="alert alert-primary card mt-3 mb-3" style="color: black;">
                                Nenhum registro encontrado
                            </span>
                        @endforelse
                    </tbody>
                </table>
                {{ $contas->onEachSide(0)->links() }}
            </div>
        
            <div class="container_buttons"></div>
        </div>
@endsection
