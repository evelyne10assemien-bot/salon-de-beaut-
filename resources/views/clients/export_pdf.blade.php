<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Export Clients - Salon de Beauté</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 20px;
            color: #374151;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #6B46C1;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #6B46C1;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            color: #6B7280;
            margin: 5px 0 0 0;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #6B46C1;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            border: 1px solid #6B46C1;
        }
        td {
            padding: 10px 8px;
            border: 1px solid #E5E7EB;
            font-size: 11px;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #F9FAFB;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
        }
        .badge-vip { background-color: #EDE9FE; color: #6B46C1; }
        .badge-regulier { background-color: #F3F4F6; color: #374151; }
        .badge-nouveau { background-color: #F0F9FF; color: #0284C7; }
        .badge-actif { background-color: #D1FAE5; color: #059669; }
        .badge-inactif { background-color: #FEE2E2; color: #DC2626; }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
            text-align: center;
            color: #6B7280;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Salon de Beauté</h1>
        <p>Liste des Clients - Exporté le {{ now()->format('d/m/Y H:i') }}</p>
        <p>Total: {{ $clients->count() }} client(s)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom Complet</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Type</th>
                <th>Statut</th>
                <th class="text-center">Visites</th>
                <th class="text-right">Dépenses</th>
                <th>Dernière Visite</th>
                <th>Ville</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
                <tr>
                    <td>{{ $client->id }}</td>
                    <td><strong>{{ $client->nom_complet }}</strong></td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->telephone }}</td>
                    <td>
                        <span class="badge badge-{{ $client->type_client }}">
                            {{ ucfirst($client->type_client) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $client->actif ? 'actif' : 'inactif' }}">
                            {{ $client->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td class="text-center">{{ $client->rendez_vous_count ?? 0 }}</td>
                    <td class="text-right">{{ number_format($client->rendez_vous_sum_prix ?? 0, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $client->rendez_vous_max_date_heure ? $client->rendez_vous_max_date_heure->format('d/m/Y H:i') : 'Jamais' }}</td>
                    <td>{{ $client->ville ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Aucun client trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Salon de Beauté - Système de Gestion Client</p>
        <p>Généré automatiquement le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>
</body>
</html>
