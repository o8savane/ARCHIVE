<?php

namespace App\Livewire;

use Flux\Flux;

use App\Models\User;
use App\Models\Agence;
use App\Models\Ticket;
use Livewire\Component;
use App\Models\Document;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Documents extends Component
{
    use WithPagination;
    
    use WithFileUploads;

    
    public  $nom = '';


    public  $photo ;

    public  $photos = [];

    public  $description = '';

    public  $taille = '';

    public  $visible = '';

    public  $boite = '';

    public  $agence = '';


    public  $document="" ;

    public  $url = '';

    public  $agences = '';

    public  $users = "";


    public  $seletedid=0;
   


    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';
     

    public function render()
    {
        $documents=Document::query()->where('client_id',Auth::user()->client_id);

        if($this->search!="")
        {
            $documents->where('nom',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ->orWhere('created_at',"LIKE",'%'.$this->search.'%')
                  ;
        }
        
        return view('livewire.documents.index',['documents'=>$documents->latest()->paginate($this->perPage)]);
    }


      /**
     * Create
     */
    public function create()
    {
        Flux::modal('modal-document-client-create')->show();
    }


     /**
     * visible
     */
    public function visible($id)
    {
        $document=Document::findorfail($id);
        $document->update(['visible'=> ! $document->visible]);
       

        session()->flash('success', "Visibilité document #".$document->id." modifié avec succes.");
    }


    /**
     * Store
     */
    public function store(): void
    {
        $data = $this->validate([
            'photos.*' => ['required', 'mimes:pdf','max:2048'],
        ]);


        $data['user_id'] = Auth::user()->id;
        $data['client_id'] = Auth::user()->client_id;

       

        $data['nom'] = "default";

        foreach ($this->photos as $doc)
         {

            $data['url']= $doc->store('documents/'. $data['client_id'], 'public');

            $data['taille']=$doc->getSize();

           $document = Document::create($data) ;

       
            session()->flash('success', 'Document  :  #'.$document->id.' enregistré avec succes.');

        }


        $this->resetData();

        Flux::modal('modal-document-client-create')->close();
 
      
    }


    public function resetData()
    {
        $this->nom="";
        $this->photos=[];
        $this->description="";
        $this->agences="";
        $this->agence="";
        $this->seletedid=0;
       
    }

     /**
     * Edit
     */
    public function edit($id)
    {
        $document=Document::findorfail($id);

        $this->nom=$document->nom;
        $this->description=$document->description;
        
        $this->agence=$document->agence_id;

        $this->url=$document->url;

        $this->agences=Agence::where('client_id',$document->client_id)->get();

        $this->seletedid=$document->id;

        Flux::modal('modal-document-edit')->show();
       
    }


     /**
     * Update
     */
    public function update()
    {
        $data = $this->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'agence' => ['required'],
        ]);

        $data['visible']=$this->visible ? 1 : 0 ;
        $data['agence_id']=$this->agence;

        $document=Document::findorfail($this->seletedid);

        $docurl=$document->url;

        if($this->photo)
        {   
            $data['url']= $this->photo->store('documents/'. $document->client_id, 'public');
            $data['taille']=$this->photo->getSize();

            Storage::disk('public')->delete($docurl);

        }
       

       
        $document->update($data);

        $this->resetData();

        Flux::modal('modal-document-edit')->close();

        session()->flash('success', 'les informations du document :  #'.$document->id.' mise à jour avec succes.');
      
    }


     /**
     * show
     */
    public function show($id): void
    {
        $document=Document::with('client','user')->findorfail($id);
        $this->document=$document;

        Flux::modal('modal-document-show')->show();
       
    }




    //demande de documents

      /**
     * demande
     */
    public function demande($id)
    {
        $this->seletedid=$id;   
        $document=Document::with('client','user')->findorfail($id);
        $this->url=$document->url;
        Flux::modal('modal-ticket-create')->show();
    }

     
    /**
     * demande store
     */
    public function demandestore(): void
    {
        $data = $this->validate([
            'description' => ['required']
        ]);

        $data['nom'] = "Demande du document #". $this->seletedid;
        $data['user_id'] = Auth::user()->id;
        $data['client_id'] = Auth::user()->client_id;
       

        $ticket = Ticket::create($data);

        $this->resetData();

        Flux::modal('modal-ticket-create')->close();

        session()->flash('success', 'Votre demande est enregistrée, sous le Ticket numero :  '.$ticket->id.' .');
 
    }

   //Autorisation

   /**
     * autorisation
     */
    public function autorisation($id) 
    {   
         $document=Document::findorfail($id);
         $this->seletedid=$id;
         $this->url=$document->url;
         $this->users=User::where('client_id',Auth::user()->client_id)->where('role','user')->get();
         Flux::modal('modal-document-user')->show();
    }

     /**
     * autorisation save
     */
    public function autorisationsave($id) 
    {   
        
        $user=User::findorfail($id);
        
        $user->documentuser()->toggle($this->seletedid);
        
        session()->flash('success', 'Autorisation de  :  '.$user->name.' enregistrée avec succes.');

    }


    public function isUserdocument($user,$document)
    {
       return $user->documentuser()->wherePivot('user_id',$user)->wherePivot('docuemnt_id',$document)->exists();
    }




}
