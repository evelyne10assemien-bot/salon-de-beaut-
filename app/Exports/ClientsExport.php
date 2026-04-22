<?php

namespace App\Exports;

use App\Models\Client;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClientsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $status;
    protected $type;

    public function __construct($status = null, $type = null)
    {
        $this->status = $status;
        $this->type = $type;
    }

    public function collection()
    {
        $query = Client::withCount(['rendezVous'])
            ->withSum('rendezVous', 'prix')
            ->withMax('rendezVous', 'date_heure');

        if ($this->status) {
            $query->where('actif', $this->status === 'active');
        }

        if ($this->type) {
            $query->where('type_client', $this->type);
        }

        return $query->orderBy('nom')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nom Complet',
            'Email',
            'Téléphone',
            'Type Client',
            'Statut',
            'Nombre de Visites',
            'Total Dépenses (FCFA)',
            'Dernière Visite',
            'Date de Naissance',
            'Ville',
            'Date Création'
        ];
    }

    public function map($client): array
    {
        return [
            $client->id,
            $client->nom_complet,
            $client->email,
            $client->telephone,
            ucfirst($client->type_client),
            $client->actif ? 'Actif' : 'Inactif',
            $client->rendez_vous_count ?? 0,
            number_format($client->rendez_vous_sum_prix ?? 0, 0, ',', ' '),
            $client->rendez_vous_max_date_heure ? $client->rendez_vous_max_date_heure->format('d/m/Y H:i') : 'Jamais',
            $client->date_naissance ? $client->date_naissance->format('d/m/Y') : 'Non renseignée',
            $client->ville ?? 'Non renseignée',
            $client->created_at->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '6B46C1']],
            ],
        ];
    }
}
