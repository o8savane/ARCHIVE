<?php

namespace App\Livewire;

use App\Models\Client;
use Flux\Flux;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;


class AdminUsers extends Component
{
    use WithPagination;

    
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $client = '';

    public string $password_confirmation = '';

    public  $role = '';

    public  $clients = '';

    public int $seletedid=0;


    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';

    #[Url(except: '')] 
    public $filtreClient = '';
     

    public function render()
    {
        $users=User::query();

        $this->clients=Client::all();

        if($this->filtreClient!="")
        {
           $users->where('client_id',$this->filtreClient);
        }


        if($this->search!="" )
        {
            $users->where('name',"LIKE",'%'.$this->search.'%')
                  ->orWhere('email',"LIKE",'%'.$this->search.'%')
                  ->orWhere('role',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ;
        }



        
        return view('livewire.admin.users.index',['users'=>$users->with('client')->latest()->paginate($this->perPage)]);
    }


    public function create()
    {
       
        $this->clients=Client::all();

        Flux::modal('modal-user-create')->show();
    }

     /**
     * Status
     */
    public function status($id)
    {
        $user=User::findorfail($id);
        $user->update(['status'=> ! $user->status]);

        session()->flash('success', "Status de l'utilisateur ".$user->name." modifié avec succes.");
    }


    /**
     * Store
     */
    public function store(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed','min:6'],
            'role' => ['required', 'string', 'max:255'],
            'client' => ['nullable','sometimes'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['client_id'] = $data['client'];

        $user = User::create($data);

        $this->resetData();

        Flux::modal('modal-user-create')->close();

        session()->flash('success', 'Utilisateur '.$user->name.' enregistré avec succes.');
 
      
    }


    public function resetData()
    {
        $this->name="";
        $this->email="";
        $this->role="";
        $this->clients="";
        $this->client="";
        $this->seletedid=0;
       
    }

     /**
     * Store
     */
    public function edit($id): void
    {
        $user=User::findorfail($id);
        $this->clients=Client::all();

        $this->name=$user->name;
        $this->email=$user->email;
        $this->role=$user->role;
        $this->client=$user->client_id;
        $this->seletedid=$user->id;
        Flux::modal('modal-user-edit')->show();
       
    }

    public function update()
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class.',email,'.$this->seletedid],
            'role' => ['required', 'string', 'max:255'],
            'client' => ['nullable','sometimes'],
        ]);

        $user=User::findorfail($this->seletedid);
        $data['client_id'] = $data['client'];

        $user->update($data);

        $this->resetData();

        Flux::modal('modal-user-edit')->close();

        session()->flash('success', 'les informations de '.$user->name.' mise à jour avec succes.');
      
    }



}
