<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Support\Facades\DB;

class User extends Authenticable
{
    public function figurinhas()
    {
        return $this->belongsToMany(Figurinha::class)->withPivot('quantidade');
    }

    public function adicionarFigurinhas($codigos)
    {
        $novas = [];
        $repetidas = [];


        foreach($codigos as $codigo){
            $figurinha_id = Figurinha::where('codigo',$codigo)->first()->id;
            $ja_tenho = DB::table('figurinha_user')->where('user_id', $this->id)->where('figurinha_id', $figurinha_id)->get()->first();
            if($ja_tenho){
                DB::table('figurinha_user')->where('id', $ja_tenho->id)->update(['quantidade' => $ja_tenho->quantidade + 1]);
                $repetidas[] = $codigo;
            }else{
                DB::table('figurinha_user')->insert([
                    'user_id' => $this->id,
                    'figurinha_id' => $figurinha_id,
                    'quantidade' => 1
                ]);
                $novas[] = $codigo;
            }
        }
        return ['novas' => $novas, 'repetidas' => $repetidas];
    }
}
