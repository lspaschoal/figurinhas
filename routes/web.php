<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/email', function () {
    Mail::raw('Teste de e-mail!', function(Message $message){
        $message->to('teste@gmail.com')
        ->subject('Assunto')
        ->from('email@mailer.com');
    });
    echo 'e-mail enviado com sucesso!';
});