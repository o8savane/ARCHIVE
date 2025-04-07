<?php

namespace App\Livewire;

use Flux\Flux;
use App\Models\Sortie;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class AdminSorties extends Component
{
    use WithPagination;
    
    use WithFileUploads;



    public $nom, $description,$photo;

    public  $url = '';

    public  $sortie = '';


    public  $seletedid=0;


   

    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';
     

    public function render()
    {
        $sorties=Sortie::query();

        if($this->search!="")
        {
            $sorties->where('nom',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ->orWhere('created_at',"LIKE",'%'.$this->search.'%')
                  ;
        }
        
        return view('livewire.admin.sorties.index',['sorties'=>$sorties->latest()->paginate($this->perPage)]);
    }


      /**
     * show
     */
    public function show($id): void
    {
        $sortie=Sortie::findorfail($id);
        $this->sortie=$sortie;

        Flux::modal('modal-sortie-admin-show')->show();
       
    }


     /**
     * Edit
     */
    public function edit($id)
    {
        $sortie=Sortie::findorfail($id);

        $this->nom=$sortie->nom;
        $this->description=$sortie->description;


        $this->url=$sortie->url;


        $this->seletedid=$sortie->id;

        Flux::modal('modal-sortie-admin-edit')->show();
       
    }



    public function resetData()
    {
        $this->url="";
        $this->photo="";
        $this->seletedid=0;
        $this->nom="";
        $this->description="";
       
    }


     /**
     * Update
     */
    public function update()
    {
        $data = $this->validate([
            'nom' => ['required'],
            'description' => ['nullable'],
        ]);


        $sortie=Sortie::findorfail($this->seletedid);

        $docurl=$sortie->url;

        if($this->photo)
        {   
            $data['url']= $this->photo->store('sorties', 'public');
   
            Storage::disk('public')->delete($docurl);

        }
       

       
        $sortie->update($data);

        $this->resetData();

        Flux::modal('modal-sortie-admin-edit')->close();

        session()->flash('success', 'Mise à jour effectuée avec succes.');
      
    }




    

}
       
    
        
