<?php

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use App\Models\Agence;
use App\Models\Boite;
use App\Models\Client;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardConttoler extends Controller
{
   public function index()
   {

     $nbclient=0;
     $nbboite=0;
     $nbdocument=0;
     $nbuser=0;
     $nbtaille=0;
     $documents=[];

     if(Auth::user()->role==UserStatus::Admin or Auth::user()->role==UserStatus::Admin)
     {
      $nbagence=Agence::all()->count();
      $nbboite=Boite::all()->count();
      $nbdocument=Document::all()->count();
      $nbuser=User::all()->count();
      $documents=Document::with('client','agence')->latest()->take(10)->get();

      $nbtaille=Document::Sum('taille');

     }
     else
     { $clientid=Auth::user()->client_id;
      $nbagence=Agence::where('client_id',$clientid)->count();
      $nbboite=boite::where('client_id',$clientid)->count();
      $nbdocument=Document::where('client_id',$clientid)->count();
      $nbuser=User::where('client_id',$clientid)->count();
      $documents=Document::with('client','agence')->where('client_id',$clientid)->latest()->take(10)->get();

      $nbtaille=Document::where('client_id',$clientid)->sum('taille');

     }

    //conversion de taille
     $tmo=1024*1024;
     $tgo=1024*1024*1024;

     $taillemo=$nbtaille/$tmo;

     $taillego=$nbtaille/$tgo;

     
     if($taillemo < 1024 )
     {
      $nbtaille=round($taillemo,2). " (Mo)";
     }
     else
     {
      $nbtaille=round($taillego,2). " (Go)";
     }


     return view('dashboard',compact('nbagence','nbboite','nbdocument','nbuser','documents','nbtaille'));
     
   }
}
