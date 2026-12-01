<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerar PDF</title>
</head>
<body style="font-size: 12px;">
    <h2 style="text-align: center;">Contas</h2>

    <table style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr style="background-color: #adb5bd ">
                <th style="border: 1px solid #ccc">ID</th>
                <th style="border: 1px solid #ccc">Nome</th>
                <th style="border: 1px solid #ccc">Vencimento</th>
                <th style="border: 1px solid #ccc">Valor</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($contas as $conta)
                <tr>
                    <td style="border: 1px solid #ccc; border-top: none;">{{$conta->id}}</td>
                    <td style="border: 1px solid #ccc; border-top: none;">{{$conta->nome}}</td>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ \Carbon\Carbon::parse($conta->vencimento)->tz('America/Sao_Paulo')->format('d/m/Y')}}</td>
                    <td style="border: 1px solid #ccc; border-top: none;">{{ 'R$' . number_format($conta->valor, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td class="alert alert-primary card mt-3 mb-3" colspan="4">
                        Nenhuma conta encontrada
                    </td>
                </tr>
            @endforelse
            <tr>
                <td style="border: 1px solid #ccc; border-top: none;" colspan="3">Total</td>
                <td>{{ 'R$' . number_format($totalValor, 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>