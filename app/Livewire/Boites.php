<?php

namespace App\Livewire;

use App\Enums\UserStatus;
use App\Models\Agence;
use Flux\Flux;
use App\Models\Boite;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;


class Boites extends Component
{
    use WithPagination;

    
    public  $numero = '';

    public  $agence = '';

    public  $agences = "";

    public  $users = "";


    public int $seletedid=0;



    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';
     

    public function render()
    {
        if(Auth::user()->role == UserStatus::Admin)
        {
            $boites=Boite::query()->where('client_id',Auth::user()->client_id);

        }else
        {
          $boites=Boite::query()->where('client_id',Auth::user()->client_id);
        }

        if($this->search!="")
        {
            $boites->where('numero',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ;
        }
        
        return view('livewire.boites.index',['boites'=>$boites->with('user')->latest()->paginate($this->perPage)]);
    }


      /**
     * Create
     */
    public function create()
    {
        $this->agences=Agence::where('client_id',Auth::user()->client_id)->get();


        Flux::modal('modal-boite-create')->show();
    }

      /**
     * autorisation
     */
    public function autorisation($id) 
    {   
        $boite=Boite::findorfail($id);
        $this->numero=$boite->numero;
        $this->agence=$boite->agence_id;
        $this->seletedid=$boite->id;
        
        $this->users=User::where('client_id',Auth::user()->client_id)->where('role','user')->get();
        Flux::modal('modal-boite-user')->show();
    }

     /**
     * autorisation
     */
    public function autorisationsave($id) 
    {   
        
        $user=User::findorfail($id);
        
        $user->boiteuser()->toggle($this->seletedid);
        
        session()->flash('success', 'Autorisation de  :  '.$user->name.' enregistrée avec succes.');

    }


    public function isUserBoite($user,$boite)
    {
       return $user->boiteuser()->wherePivot('user_id',$user)->wherePivot('boite_id',$boite)->exists();
    }





    /**
     * Store
     */
    public function store(): void
    {
        $data = $this->validate([
            'numero' => ['required', 'string', 'max:255','unique:boites'],
            'agence' => ['required']
        ]);

        $data['user_id'] = Auth::user()->id;
        $data['client_id'] = Auth::user()->client_id;
        $data['agence_id'] =  $data['agence'];


        $boite = Boite::create($data);

        $this->resetData();

        Flux::modal('modal-boite-create')->close();

        session()->flash('success', 'Boite numero :  '.$boite->numero.' enregistrée avec succes.');
 
      
    }


    public function resetData()
    {
        $this->numero="";
        $this->agence="";
        $this->agences="";
        $this->seletedid=0;
       
    }

     /**
     * Edit
     */
    public function edit($id): void
    {
        $boite=Boite::findorfail($id);
        $this->numero=$boite->numero;
        $this->agence=$boite->agence_id;
        $this->seletedid=$boite->id;

        $this->agences=Agence::where('client_id',Auth::user()->client_id)->get();

        Flux::modal('modal-boite-edit')->show();
       
    }


     /**
     * Update
     */
    public function update()
    {
        $data = $this->validate([
            'numero' => ['required', 'string', 'max:255','unique:boites,id,'.$this->seletedid],
            'agence' => ['required']
        ]);

       
        $boite=Boite::findorfail($this->seletedid);

        $data['agence_id'] =  $this->agence;
        $boite->update($data);

        $this->resetData();

        Flux::modal('modal-boite-edit')->close();

        session()->flash('success', "les informations de la boite numero :  ".$boite->numero." mise à jour avec succes.");
      
    }

    
}
