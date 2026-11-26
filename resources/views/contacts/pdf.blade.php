<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Contatos - AgendaPro</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #374151;
            font-size: 12px;
        }

        .header {
            background-color: #312e81;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin-bottom: 0;
        }

        .info {
            margin: 20px 0;
            color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #e0e7ff;
            color: #312e81;
            padding: 12px 8px;
            text-align: left;
        }

        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e5e7eb;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #9ca3af;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #9ca3af;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>AgendaPro</h1>
        <p>Relatório de Contatos</p>
    </div>

    <div class="info">
        <strong>Proprietário:</strong> {{ auth()->user()->name }}<br>
        <strong>Data de emissão:</strong> {{ date('d/m/Y H:i') }}<br>
        <strong>Total de contatos:</strong> {{ $contacts->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Categoria</th>
            </tr>
        </thead>

        <tbody>
            @forelse($contacts as $contact)
                <tr>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email ?: 'Não informado' }}</td>
                    <td>{{ $contact->phone ?: 'Não informado' }}</td>
                    <td>{{ $contact->type }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">
                        Nenhum contato cadastrado.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Documento gerado automaticamente pelo AgendaPro.
    </div>

</body>
</html>
