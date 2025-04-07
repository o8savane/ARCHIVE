<?php

namespace App\Livewire;

use Flux\Flux;
use App\Models\Agence;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Agences extends Component
{
    use WithPagination;

    
    public string $nom = '';


    public int $seletedid=0;




   


    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';
     

    public function render()
    {
        $agences=Agence::query()->where('client_id',Auth::user()->client_id);

        if($this->search!="")
        {
            $agences->where('nom',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ;
        }
        
        return view('livewire.agences.index',['agences'=>$agences->with('user')->latest()->paginate($this->perPage)]);
    }


      /**
     * Create
     */
    public function create()
    {
       
        Flux::modal('modal-agence-create')->show();
    }




    /**
     * Store
     */
    public function store(): void
    {
        $data = $this->validate([
            'nom' => ['required', 'string', 'max:255']
        ]);

        $data['user_id'] = Auth::user()->id;
        $data['client_id'] = Auth::user()->client_id;

        $agence = Agence::create($data);

        $this->resetData();

        Flux::modal('modal-agence-create')->close();

        session()->flash('success', 'Agence :  '.$agence->nom.' enregistrée avec succes.');
 
      
    }


    public function resetData()
    {
        $this->nom="";
        $this->seletedid=0;
       
    }

     /**
     * Edit
     */
    public function edit($id): void
    {
        $agence=Agence::findorfail($id);
        $this->nom=$agence->nom;
        $this->seletedid=$agence->id;
        Flux::modal('modal-agence-edit')->show();
       
    }


     /**
     * Update
     */
    public function update()
    {
        $data = $this->validate([
            'nom' => ['required', 'string', 'max:255']
        ]);

        $agence=Agence::findorfail($this->seletedid);
        $agence->update($data);

        $this->resetData();

        Flux::modal('modal-agence-edit')->close();

        session()->flash('success', "les informations de l'agence :  ".$agence->nom." mise à jour avec succes.");
      
    }


   
}
