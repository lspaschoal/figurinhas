<?php

namespace App\Http\Controllers;

use App\Models\Figurinha;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use PhpParser\Node\Expr\BinaryOp\BooleanAnd;

class MainController extends Controller
{
    public function home(): View
    {
        $inventario = Auth::user()->figurinhas;
        $total_possuido = 0;
        $repetidas = [];
        $total_repetidas = 0;
        foreach ($inventario as $figurinha) {
            $total_possuido += $figurinha->pivot->quantidade;
            if ($figurinha->pivot->quantidade > 1) {
                $repetidas[] = ['codigo' => $figurinha->codigo, 'quantidade' => $figurinha->pivot->quantidade - 1, 'id' => $figurinha->id];
                $total_repetidas += $figurinha->pivot->quantidade - 1;
            }
        }
        $ja_tenho = Auth::user()->figurinhas()->pluck('codigo')->toArray();
        $codigos_figurinhas = Figurinha::pluck('codigo')->toArray();
        $codigos_paises = Figurinha::pluck('codigo_selecao')->unique()->toArray();
        unset($codigos_paises[array_search('FWC', $codigos_paises)]);
        unset($codigos_paises[array_search('CC', $codigos_paises)]);
        $nomes_figurinhas = Figurinha::select('codigo', 'nome')->get()->toArray();
        // dd($nomes_figurinhas);
        return view('pages.minha-colecao', compact('inventario', 'total_possuido', 'repetidas', 'total_repetidas', 'ja_tenho', 'codigos_figurinhas', 'codigos_paises', 'nomes_figurinhas'));
    }

    public function adicionar_figurinhas(): View
    {
        $minhas_figurinhas = Auth::user()->figurinhas()->pluck('codigo')->toArray();
        // dd($minhas_figurinhas);
        return view('pages.adicionar-figurinhas', compact('minhas_figurinhas'));
    }

    public function adicionar_figurinhas_post(Request $request): View|RedirectResponse
    {
        // validando o input
        $request->validate(
            [
                'codigos_figurinhas' => 'required',
            ],
            [
                'codigos_figurinhas.required' => 'Informe os códigos das figurinhas',
            ],
        );
        $codigos_figurinhas = explode(',', str_replace(' ', '', strtoupper($request->codigos_figurinhas)));
        foreach ($codigos_figurinhas as $indice => $codigo_figurinha) {
            if (preg_match('/^\D{3}\d$/', $codigo_figurinha)) {
                $codigos_figurinhas[$indice] = substr($codigo_figurinha, 0, 3) . '0' . substr($codigo_figurinha, 3, 1);
            }
        }
        $codigos_validos = Figurinha::pluck('codigo')->toArray();
        foreach ($codigos_figurinhas as $figurinha) {
            if (!in_array($figurinha, $codigos_validos)) {
                return redirect()
                    ->back()
                    ->withErrors(['codigos_figurinhas' => 'Códigos Inválidos'])
                    ->withInput();
            }
        }

        // adicionando as figurinhas
        $adicionadas = Auth::user()->adicionarFigurinhas($codigos_figurinhas);
        return view('pages.adicionar-figurinhas', compact('adicionadas'));
    }

    public function atualizar_repetidas(Request $request)
    {
        foreach ($request['ids'] as $index => $id) {
            $quantidade = intval($request['quantidades'][$index]) + 1;
            DB::table('figurinha_user')->where('figurinha_id', $id)->update(['quantidade' => $quantidade]);
        }
        return redirect()->route('minha-colecao');
    }

    public function testar_figurinhas(): View
    {
        return view('pages.testar-bolo');
    }


    public function testar_figurinhas_post(Request $request): View | RedirectResponse
    {
        // validando o input
        $request->validate(
            [
                'codigos_figurinhas' => 'required',
            ],
            [
                'codigos_figurinhas.required' => 'Informe os códigos das figurinhas',
            ],
        );
        $codigos_figurinhas = explode(',', str_replace(' ', '', strtoupper($request->codigos_figurinhas)));
        foreach ($codigos_figurinhas as $indice => $codigo_figurinha) {
            if (preg_match('/^\D{3}\d$/', $codigo_figurinha)) {
                $codigos_figurinhas[$indice] = substr($codigo_figurinha, 0, 3) . '0' . substr($codigo_figurinha, 3, 1);
            }
        }
        $codigos_validos = Figurinha::pluck('codigo')->toArray();
        foreach ($codigos_figurinhas as $figurinha) {
            if (!in_array($figurinha, $codigos_validos)) {
                return redirect()
                    ->back()
                    ->withErrors(['codigos_figurinhas' => 'Códigos Inválidos'])
                    ->withInput();
            }
        }

        //checando quais já tenho
        $minhas_figurinhas = Auth::user()->figurinhas()->pluck('codigo')->toArray();

        $ja_tenho = [];
        $novas = [];
        foreach ($codigos_figurinhas as $codigo) {
            if (in_array($codigo, $minhas_figurinhas)) {
                $ja_tenho[] = $codigo;
            } else {
                $novas[] = $codigo;
            }
        }
        return view('pages.testar-bolo', compact('codigos_figurinhas','ja_tenho', 'novas'));
    }

    public function teste()
    {
        // $user = User::find(1);

        // foreach ($user->figurinhas as $figurinha) {
        //     echo "Figurinha: {$figurinha->id}";
        //     echo " | Código: {$figurinha->codigo}";
        //     echo " | Seleção: {$figurinha->selecao}";
        //     echo " | Quantidade: {$figurinha->pivot->quantidade}";
        // }
        echo '<pre>';
        print_r(Auth::user()->adicionarFigurinhas(['CC02', 'GER20', 'KOR15']));
        echo '</pre>';
    }
}
