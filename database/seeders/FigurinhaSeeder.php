<?php

namespace Database\Seeders;

use App\Models\Figurinha;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FigurinhaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $selecoes = [
            ['grupo' => 'A', 'codigo' => 'MEX', 'selecao' => 'México'],
            ['grupo' => 'A', 'codigo' => 'RSA', 'selecao' => 'África do Sul'],
            ['grupo' => 'A', 'codigo' => 'KOR', 'selecao' => 'Coréia do Sul'],
            ['grupo' => 'A', 'codigo' => 'CZE', 'selecao' => 'República Tcheca'],
            ['grupo' => 'B', 'codigo' => 'CAN', 'selecao' => 'Canadá'],
            ['grupo' => 'B', 'codigo' => 'BIH', 'selecao' => 'Bósnia'],
            ['grupo' => 'B', 'codigo' => 'QAT', 'selecao' => 'Catar'],
            ['grupo' => 'B', 'codigo' => 'SUI', 'selecao' => 'Suiça'],
            ['grupo' => 'C', 'codigo' => 'BRA', 'selecao' => 'Brasil'],
            ['grupo' => 'C', 'codigo' => 'MAR', 'selecao' => 'Marrocos'],
            ['grupo' => 'C', 'codigo' => 'HAI', 'selecao' => 'Haiti'],
            ['grupo' => 'C', 'codigo' => 'SCO', 'selecao' => 'Escócia'],
            ['grupo' => 'D', 'codigo' => 'USA', 'selecao' => 'Estados Unidos'],
            ['grupo' => 'D', 'codigo' => 'PAR', 'selecao' => 'Austrália'],
            ['grupo' => 'D', 'codigo' => 'AUS', 'selecao' => 'Paraguai'],
            ['grupo' => 'D', 'codigo' => 'TUR', 'selecao' => 'Turquia'],
            ['grupo' => 'E', 'codigo' => 'GER', 'selecao' => 'Alemanha'],
            ['grupo' => 'E', 'codigo' => 'CUW', 'selecao' => 'Curaçao'],
            ['grupo' => 'E', 'codigo' => 'CIV', 'selecao' => 'Costa do Marfim'],
            ['grupo' => 'E', 'codigo' => 'ECU', 'selecao' => 'Equador'],
            ['grupo' => 'F', 'codigo' => 'NED', 'selecao' => 'Holanda'],
            ['grupo' => 'F', 'codigo' => 'JPN', 'selecao' => 'Japão'],
            ['grupo' => 'F', 'codigo' => 'SWE', 'selecao' => 'Suécia'],
            ['grupo' => 'F', 'codigo' => 'TUN', 'selecao' => 'Tunísia'],
            ['grupo' => 'G', 'codigo' => 'BEL', 'selecao' => 'Bélgica'],
            ['grupo' => 'G', 'codigo' => 'EGY', 'selecao' => 'Egito'],
            ['grupo' => 'G', 'codigo' => 'IRN', 'selecao' => 'Irã'],
            ['grupo' => 'G', 'codigo' => 'NZL', 'selecao' => 'Nova Zelândia'],
            ['grupo' => 'H', 'codigo' => 'ESP', 'selecao' => 'Espanha'],
            ['grupo' => 'H', 'codigo' => 'CPV', 'selecao' => 'Cabo Verde'],
            ['grupo' => 'H', 'codigo' => 'KSA', 'selecao' => 'Arábia Saudita'],
            ['grupo' => 'H', 'codigo' => 'URU', 'selecao' => 'Uruguai'],
            ['grupo' => 'I', 'codigo' => 'FRA', 'selecao' => 'França'],
            ['grupo' => 'I', 'codigo' => 'SEN', 'selecao' => 'Senegal'],
            ['grupo' => 'I', 'codigo' => 'IRQ', 'selecao' => 'Iraque'],
            ['grupo' => 'I', 'codigo' => 'NOR', 'selecao' => 'Noruega'],
            ['grupo' => 'J', 'codigo' => 'ARG', 'selecao' => 'Argentina'],
            ['grupo' => 'J', 'codigo' => 'ALG', 'selecao' => 'Algéria'],
            ['grupo' => 'J', 'codigo' => 'AUT', 'selecao' => 'Áustria'],
            ['grupo' => 'J', 'codigo' => 'JOR', 'selecao' => 'Jordânia'],
            ['grupo' => 'K', 'codigo' => 'POR', 'selecao' => 'Portugal'],
            ['grupo' => 'K', 'codigo' => 'COD', 'selecao' => 'Congo'],
            ['grupo' => 'K', 'codigo' => 'UZB', 'selecao' => 'Uzbequistão'],
            ['grupo' => 'K', 'codigo' => 'COL', 'selecao' => 'Colômbia'],
            ['grupo' => 'L', 'codigo' => 'ENG', 'selecao' => 'Inglaterra'],
            ['grupo' => 'L', 'codigo' => 'CRO', 'selecao' => 'Croácia'],
            ['grupo' => 'L', 'codigo' => 'GHA', 'selecao' => 'Gana'],
            ['grupo' => 'L', 'codigo' => 'PAN', 'selecao' => 'Panamá']
        ];

        $figurinhas = [];
        foreach ($selecoes as $selecao) {
            for ($i = 1; $i <= 20; $i++) {
                $codigo = $selecao['codigo'] . (($i < 10) ? "0" . $i : $i);
                $figurinhas[] = [
                    'codigo' => $codigo,
                    'grupo' => $selecao['grupo'],
                    'selecao' => $selecao['selecao'],
                ];
            }
        }

        //FWC
        for ($i = 1; $i <= 19; $i++) {
            $codigo = "FWC" . (($i < 10) ? "0" . $i : $i);
            $figurinhas[] = [
                'codigo' => $codigo,
                'grupo' => null,
                'selecao' => "FIFA World Cup",
            ];
        }

        //Coca-Cola
        for ($i = 1; $i <= 14; $i++) {
            $codigo = "CC" . (($i < 10) ? "0" . $i : $i);
            $figurinhas[] = [
                'codigo' => $codigo,
                'grupo' => null,
                'selecao' => "Coca-Cola",
            ];
        }

        Figurinha::insert($figurinhas);
    }
}
