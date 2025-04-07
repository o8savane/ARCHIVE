<?php

namespace App\Livewire;

use Flux\Flux;
use App\Models\Ticket;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Tickets extends Component
{
    use WithPagination;

    
    public  $nom = '';

    public  $description = '';

    public $ticket="";


    public int $seletedid=0;



    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';
     

    public function render()
    {
       
       $tickets=Ticket::query()->where('client_id',Auth::user()->client_id);
      

        if($this->search!="")
        {
            $tickets->where('nom',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ;
        }
        
        return view('livewire.tickets.index',['tickets'=>$tickets->with('user')->latest()->paginate($this->perPage)]);
    }


      /**
     * Create
     */
    public function create()
    {
        
        Flux::modal('modal-ticket-create')->show();
    }

     
    /**
     * Store
     */
    public function store(): void
    {
        $data = $this->validate([
            'nom' => ['required'],
            'description' => ['required']
        ]);

        $data['user_id'] = Auth::user()->id;
        $data['client_id'] = Auth::user()->client_id;
       

        $ticket = Ticket::create($data);

        $this->resetData();

        Flux::modal('modal-ticket-create')->close();

        session()->flash('success', 'Ticke numero :  '.$ticket->id.' enregistré avec succes.');
 
      
    }


    public function resetData()
    {
        $this->nom="";
        $this->description="";
        $this->ticket="";
        $this->seletedid=0;
       
    }

    /**
     * show
     */
   public function show($id): void
   {
       $ticket=Ticket::findorfail($id);
       $this->ticket=$ticket;

       Flux::modal('modal-ticket-show')->show();
      
   }

     /**
     * Edit
     */
    public function edit($id): void
    {
        $ticket=ticket::findorfail($id);
        $this->nom=$ticket->nom;
        $this->description=$ticket->description;
        $this->seletedid=$ticket->id;

        Flux::modal('modal-ticket-edit')->show();
       
    }


     /**
     * Update
     */
    public function update()
    {
        $data = $this->validate([
            'nom' => ['required'],
            'description' => ['required']
        ]);

       
        $ticket=Ticket::findorfail($this->seletedid);

        $ticket->update($data);

        $this->resetData();

        Flux::modal('modal-ticket-edit')->close();

        session()->flash('success', "les informations du ticket numero :  ".$ticket->id." mise à jour avec succes.");
      
    }
}
