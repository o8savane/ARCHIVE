<?php

namespace App\Livewire;

use App\Enums\UserStatus;
use Flux\Flux;
use App\Models\User;

use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class Users extends Component
{
    use WithPagination;

    
    public string $name = '';

    public string $email = '';

    public string $password = '';


    public string $password_confirmation = '';


    public int $seletedid=0;


    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';

     

    public function render()
    {
        $users=User::query()->where('client_id',Auth::user()->client_id)->where('role',UserStatus::User);

        if($this->search!="" )
        {
            $users->where('name',"LIKE",'%'.$this->search.'%')
                  ->orWhere('email',"LIKE",'%'.$this->search.'%')
                  ->orWhere('role',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ;
        }



        
        return view('livewire.users.index',['users'=>$users->latest()->paginate($this->perPage)]);
    }


    public function create()
    {

        Flux::modal('modal-user-client-create')->show();
    }

    public function showpassword($id)
    {
        $this->seletedid=$id;

        Flux::modal('modal-user-client-password')->show();
    }

     /**
     * changerpassword
     */
    public function changerpassword()
    {
       
        $user=User::findorfail($this->seletedid);
        $user->update(['password'=>Hash::make("bonjour@1")]);
        Flux::modal('modal-user-client-password')->close();

        session()->flash('success', "Mot de passe de l'utilisateur :  ".$user->name." modifié avec succes. Nouveau mot de passe est : bonjour@1");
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
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['client_id'] = Auth::user()->client_id;
        $data['role'] = UserStatus::User;

        $user = User::create($data);

        $this->resetData();

        Flux::modal('modal-user-client-create')->close();

        session()->flash('success', 'Utilisateur '.$user->name.' enregistré avec succes.');
 
      
    }


    public function resetData()
    {
        $this->name="";
        $this->email="";
        $this->seletedid=0;
       
    }

     /**
     * Store
     */
    public function edit($id): void
    {
        $user=User::findorfail($id);
       
        $this->name=$user->name;
        $this->email=$user->email;
        $this->seletedid=$user->id;
        Flux::modal('modal-user-client-edit')->show();
       
    }

    public function update()
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class.',email,'.$this->seletedid],
        ]);

        $user=User::findorfail($this->seletedid);
       
        $user->update($data);

        $this->resetData();

        Flux::modal('modal-user-client-edit')->close();

        session()->flash('success', 'les informations de '.$user->name.' mise à jour avec succes.');
      
    }



}
