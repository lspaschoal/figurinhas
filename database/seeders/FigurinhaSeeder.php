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
         $figurinhas = [];
         
        //FWC
        for ($i = 1; $i <= 16; $i++) {
            $codigo = "FWC" . (($i < 10) ? "0" . $i : $i);
            $figurinhas[] = [
                'codigo_selecao' => 'FWC',
                'codigo' => $codigo,
                'grupo' => null,
                'selecao' => "FIFA World Cup",
                'nome' => '',
            ];
        }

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

        foreach ($selecoes as $selecao) {
            for ($i = 1; $i <= 20; $i++) {
                $codigo = $selecao['codigo'] . (($i < 10) ? "0" . $i : $i);
                $figurinhas[] = [
                    'codigo_selecao' => $selecao['codigo'],
                    'codigo' => $codigo,
                    'grupo' => $selecao['grupo'],
                    'selecao' => $selecao['selecao'],
                    'nome' => '',
                ];
            }
        }

        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC01', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Lamine Yamal'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC02', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Joshua Kimmich'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC03', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Harry Kane'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC04', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Santiago Gimenez'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC05', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Joško Gvardiol'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC06', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Federico Valverde'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC07', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Jefferson Lerma'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC08', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Enner Valencia'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC09', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Gabriel Magalhães'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC10', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Virgil van Dijk'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC11', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Alphonso Davies'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC12', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Emiliano Martínez'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC13', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Raúl Jiménez'];
        $figurinhas[] = ['codigo_selecao' => 'CC', 'codigo' => 'CC14', 'grupo' => null, 'selecao' => 'Coca-Cola', 'nome' => 'Lautaro Martínez'];

        Figurinha::insert($figurinhas);
    }
}
