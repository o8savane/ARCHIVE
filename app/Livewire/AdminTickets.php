<?php

namespace App\Livewire;

use Flux\Flux;
use App\Models\Ticket;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

class AdminTickets extends Component
{
    use WithPagination;


    public $ticket="";



    #[Url(except: '')] 
    public $search = '';

    #[Url] 
    public $perPage = '10';
     

    public function render()
    {
       
       $tickets=Ticket::query();
      

        if($this->search!="")
        {
            $tickets->where('nom',"LIKE",'%'.$this->search.'%')
                  ->orWhere('id',"LIKE",'%'.$this->search.'%')
                  ;
        }
        
        return view('livewire.admin.tickets.index',['tickets'=>$tickets->with('user','client')->latest()->paginate($this->perPage)]);
    }



   /**
    *show
   */
   public function show($id): void
   {
       $ticket=Ticket::findorfail($id);
       $this->ticket=$ticket;

       Flux::modal('modal-ticket-admin-show')->show();
      
   }

   /**
    *reception
   */
  public function reception($id): void
  {
      $ticket=Ticket::findorfail($id);
      $ticket->update(['status'=>2]);

      Flux::modal('modal-ticket-admin-show')->close();

      session()->flash('success', 'Reception du ticket enregistrée avec succes.');
     
  }

   /**
    *cloture
   */
  public function cloture($id): void
  {
      $ticket=Ticket::findorfail($id);
      $ticket->update(['status'=>1]);

      Flux::modal('modal-ticket-admin-show')->close();

      session()->flash('success', 'Cloture du ticket enregistrée avec succes.');
     
  }

   

    
}
