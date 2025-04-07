<?php

namespace App\Livewire;

use Flux\Flux;
use App\Models\Boite;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;


class AdminBoites extends Component
{
    use WithPagination;

    
    public  $entrepot = '';

    public  $position = '';

    public  $boite ;


    public  $seletedid=0;



    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';
     

    public function render()
    {
        $boites=Boite::query();

        if($this->search!="")
        {
            $boites->where('numero',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ;
        }
        
        return view('livewire.admin.boites.index',['boites'=>$boites->with('user')->latest()->paginate($this->perPage)]);
    }


    public function resetData()
    {
        $this->entrepot="";
        $this->position="";
        $this->seletedid=0;
       
    }

     /**
     * Edit
     */
    public function edit($id): void
    {
        $boite=Boite::findorfail($id);
        $this->entrepot=$boite->entrepot;
        $this->position=$boite->position;
        $this->seletedid=$boite->id;
       
    
        Flux::modal('modal-admin-boite-edit')->show();
       
    }


     /**
     * Update
     */
    public function update()
    {
        $data = $this->validate([
            'entrepot' => ['required'],
            'position' => ['required']
        ]);

       
        $boite=Boite::findorfail($this->seletedid);

        $boite->update($data);

        $this->resetData();

        Flux::modal('modal-admin-boite-edit')->close();

        session()->flash('success', "les informations de la boite numero :  ".$boite->numero." mise à jour avec succes.");
      
    }


    /**
     * Show
     */
    public function show($id)
    {
        $boite=Boite::findorfail($id);
        $this->boite=$boite;

        Flux::modal('modal-admin-boite-show')->show();

    }

     /**
     * Status
     */
    public function status($id)
    {
        $boite=Boite::findorfail($id);
        $boite->update(['status'=> ! $boite->status]);

        session()->flash('success', "Status de la Boite numero ".$boite->numero." modifié avec succes.");
    }




}
