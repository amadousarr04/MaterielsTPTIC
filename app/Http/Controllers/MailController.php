<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use App\Mail\InfoMail;

class MailController extends Controller
{
    public function index(){
        $mailData = [
            'title' => 'Mail du gestionnaire des matériel de TP ',
            'body' => 'C\'est un message de teste',
        ];

        Mail::to('amadou.sarr.38018@gmail.com')->send(new InfoMail($mailData));

        dd('Email envyer');
    }
}