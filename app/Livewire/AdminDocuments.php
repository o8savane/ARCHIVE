<?php

namespace App\Livewire;

use Flux\Flux;
use App\Models\Boite;
use App\Models\Agence;
use App\Models\Client;
use Livewire\Component;
use App\Models\Document;
use App\Models\Sortie;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Collection;


class AdminDocuments extends Component
{
    use WithPagination;
    
    use WithFileUploads;


    public  $boite = '';

    public  $photo ;

    public $nom, $description;

    public  $url = '';

    public  $document ="";



    public  $client ="";
    public  $agence ="";


    public  $seletedid=0;




    public  $clients =[];

    public  $agences =[];

    public  $boites =[];
   


    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';
     

    public function render()
    {
        $documents=Document::query();

        if($this->search!="")
        {
            $documents->where('nom',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ->orWhere('created_at',"LIKE",'%'.$this->search.'%')
                  ;
        }
        
        return view('livewire.admin.documents.index',['documents'=>$documents->latest()->paginate($this->perPage)]);
    }


      /**
     * Edit
     */
    public function edit($id): void
    {
        $document=Document::findorfail($id);
        $this->nom=$document->nom;
        $this->description=$document->description;

        $this->url=$document->url;
    
        $this->seletedid=$document->id;

        Flux::modal('modal-admin-document-edit')->show();
       
    }


     /**
     * Update
     */
    public function update()
    {
        $data = $this->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);


        $document=Document::findorfail($this->seletedid);

       
        $document->update($data);

        $this->resetData();

        Flux::modal('modal-admin-document-edit')->close();

        session()->flash('success', 'les informations du document :  #'.$document->id.' mise à jour avec succes.');
      
    }

    public function chargerAgence()
    {   
        $this->agences=Agence::where('client_id',$this->client)->get();
   
    }

    public function chargerBoite()
    {   
        $this->boites=Boite::where('agence_id',$this->agence)->get();
    }


   

    public function resetData()
    {
        $this->url="";
        $this->photo="";
        $this->seletedid=0;
        $this->client="";
        $this->agence="";
        $this->boite="";
        $this->boites=[];
        $this->clients=[];
        $this->agences=[];
       
    }


    /**
     * reception
     */
    public function reception($id)
    {
        $document=Document::findorfail($id);
        $document->update(['status'=> 1]);;

        Flux::modal('modal-admin-document-validation')->close();

        session()->flash('success', "Document #".$document->id." reçu avec succes.");
       
    }

     
     /**
     * show
     */
    public function show($id): void
    {
        $document=Document::with('client','user','boite','agence')->findorfail($id);
        $this->document=$document;

        Flux::modal('modal-admin-document-show')->show();
       
    }

     /**
     * validation
     */
    public function validation($id): void
    {
        $document=Document::with('client','user','boite','agence')->findorfail($id);
        $this->document=$document;

        Flux::modal('modal-admin-document-validation')->show();
       
    }


     /**
     * boite
     */
    public function boitedocument($id)
    {  
        $document=Document::findorfail($id);
        
        $this->clients=Client::where('id',$document->client_id)->get();

        $this->seletedid=$id;

        $this->url=$document->url;


        Flux::modal('modal-admin-document-boite')->show();
       
    }

     /**
     * Sortie create
     */
    public function sortiecreate($id)
    {  
        $document=Document::findorfail($id);
        $this->seletedid=$id;
        $this->url=$document->url;


        Flux::modal('modal-admin-sortie')->show();
       
    }


     /**
     * Store
     */
    public function storesortie(): void
    {

        $data = $this->validate([
            'nom' => ['required'],
            'photo' => ['required', 'mimes:pdf','max:2048'],
        ]);

        $document=Document::findorfail($this->seletedid);

        $data['user_id'] = Auth::user()->id;
        $data['client_id'] =$document->client_id;
        $data['document_id']=$document->id;


        $data['url']= $this->photo->store('sorties', 'public');

       $sortie = Sortie::create($data) ;

       
       session()->flash('success', 'Sortie du document enregistrée avec succes.');


        $this->resetData();

        Flux::modal('modal-admin-sortie')->close();
 
      
    }


     /**
     * boite
     */
    public function changerboite()
    {
       
        $data = $this->validate([
            'boite' => ['required'],
        ]);


        $document=Document::findorfail($this->seletedid);

       
        $document->update(['boite_id'=>$data['boite']]);

        $this->resetData();

        
        Flux::modal('modal-admin-document-boite')->close();

        session()->flash('success', 'Changement de boite du document :  #'.$document->id.' effectué avec succes.');
       
    }


}
