<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Messages;
use Carbon\Carbon;
use GuzzleHttp\Client;
use App\Models\User;
use App\Mail\AlertRetour;
use App\Mail\EnvoyerMessageAdmin;

class GestionMessagesController extends Controller
{

    public function envoyerEmail(Request $request)
    {
       if(Mail::send(new AlertRetour($request->message, $request->email))){
        return redirect()->route('liste.emprunt')->with('success', 'Message envoyé avec succès');
       }
       else{
        return redirect()->route('liste.emprunt')->with('error', 'Echec de l\envoie du message');
       }
    }

    public function envoyerEmailtoAdmin(Request $request)
    {
       if(Mail::send(new EnvoyerMessageAdmin($request->nom, $request->message, $request->email))){
        return redirect()->back()->with('success', 'Message envoyé avec succès');
       }
       else{
        return redirect()->route('liste.emprunt')->with('error', 'Echec de l\envoie du message');
       }
    }

    public function envoyerMessage(Request $request)
    {
        $utilisateur = User::findOrFail($request->utilisateur);
        $numero = $utilisateur->telephone;
        $client = new Client();

        $response = $client->post('https://n8wdly.api.infobip.com/sms/2/text/advanced', [
            'headers' => [
                'Authorization' => 'App a02c5f9f44626becf9209f0e59bae8ca-09e76254-b007-40f2-b3d6-de34e31cfd0b',
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'json' => [
                'messages' => [
                    [
                        'destinations' => [
                            ['to' => $numero]
                        ],
                        'from' => 'SMS_DPT_TIC',
                        'text' => $request->message,
                    ]
                ]
            ]
        ]);

        if ($response->getStatusCode() == 200) {
            return redirect()->route('liste.emprunt')->with('success', 'Message envoyé avec succès');
        } else {
            return redirect()->route('liste.emprunt')->with('error', 'Echec de l\envoie du message');
        }
    }
}