<?php

namespace App\Livewire;

use Flux\Flux;
use App\Models\Client;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Clients extends Component
{
    use WithPagination;

    
    public string $nom = '';

    public string $email = '';

    public string $adresse = '';

    public string $contact = '';


    public int $seletedid=0;


    public $client = null;


   


    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';
     

    public function render()
    {
        $clients=Client::query();

        if($this->search!="")
        {
            $clients->where('nom',"LIKE",'%'.$this->search.'%')
                  ->orWhere('email',"LIKE",'%'.$this->search.'%')
                  ->orWhere('adresse',"LIKE",'%'.$this->search.'%')
                  ->orWhere('contact',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ;
        }
        
        return view('livewire.admin.clients.index',['clients'=>$clients->latest()->paginate($this->perPage)]);
    }


      /**
     * Create
     */
    public function create()
    {
       
        Flux::modal('modal-client-create')->show();
    }


     /**
     * Status
     */
    public function status($id)
    {
        $client=Client::findorfail($id);
        $client->update(['status'=> ! $client->status]);

        $users=User::where('client_id',$id)->update(['status'=> $client->status]);
       

        session()->flash('success', "Status du client ".$client->nom." modifié avec succes.");
    }


    /**
     * Store
     */
    public function store(): void
    {
        $data = $this->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Client::class],
            'adresse' => ['required', 'string','min:6'],
            'contact' => ['required', 'string', 'max:255'],
        ]);

        $data['user_id'] = Auth::user()->id;

        $client = Client::create($data);

        $this->resetData();

        Flux::modal('modal-client-create')->close();

        session()->flash('success', 'Le client :  '.$client->nom.' enregistré avec succes.');
 
      
    }


    public function resetData()
    {
        $this->nom="";
        $this->email="";
        $this->adresse="";
        $this->contact="";
        $this->seletedid=0;
        $this->client="";
       
    }

     /**
     * Edit
     */
    public function edit($id): void
    {
        $client=Client::findorfail($id);
        $this->nom=$client->nom;
        $this->email=$client->email;
        $this->adresse=$client->adresse;
        $this->contact=$client->contact;
        $this->seletedid=$client->id;
        Flux::modal('modal-client-edit')->show();
       
    }


     /**
     * Update
     */
    public function update()
    {
        $data = $this->validate([
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Client::class.',email,'.$this->seletedid],
            'adresse' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
        ]);

        $client=Client::findorfail($this->seletedid);
        $client->update($data);

        $this->resetData();

        Flux::modal('modal-client-edit')->close();

        session()->flash('success', 'les informations du client :  '.$client->nom.' mise à jour avec succes.');
      
    }


     /**
     * show
     */
    public function show($id): void
    {
        $client=Client::with('user')->findorfail($id);
        $this->nom=$client->nom;
        $this->client=$client;

        Flux::modal('modal-client-show')->show();
       
    }

}
