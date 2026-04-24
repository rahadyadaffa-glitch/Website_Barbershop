<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use App\Models\Service;
use App\Models\User;

class ManageServices extends Component
{
    public $services;
    public $barbers;
    public $editingId = null;
    public $editingPrice = 0;

    // New Service State
    public $showAddForm = false;
    public $newName = '';
    public $newPrice = '';
    public $newDuration = 1;

    public function mount()
    {
        $this->loadServices();
    }

    public function loadServices()
    {
        $this->services = Service::all();
        $this->barbers = User::barbers()->get();
    }

    public function startEdit($id, $price)
    {
        $this->editingId = $id;
        $this->editingPrice = $price;
    }

    public function cancelEdit()
    {
        $this->editingId = null;
        $this->editingPrice = 0;
    }

    public function updatePrice()
    {
        $this->validate([
            'editingPrice' => 'required|numeric|min:0',
        ]);

        $service = Service::find($this->editingId);
        $service->update(['price' => $this->editingPrice]);

        $this->editingId = null;
        $this->loadServices();
        session()->flash('message', 'Global service price synchronized.');
    }

    public function addService()
    {
        $this->validate([
            'newName' => 'required|string|max:255',
            'newPrice' => 'required|numeric|min:0',
            'newDuration' => 'required|numeric|min:1|max:4',
        ]);

        Service::create([
            'name' => $this->newName,
            'price' => $this->newPrice,
            'duration_hours' => $this->newDuration,
        ]);

        $this->reset(['newName', 'newPrice', 'newDuration', 'showAddForm']);
        $this->loadServices();
        session()->flash('message', 'New service added to the roster.');
    }

    public function deleteService($id)
    {
        if ($id == 1) {
            session()->flash('error', 'The core Haircut service cannot be deleted.');
            return;
        }

        Service::destroy($id);
        $this->loadServices();
        session()->flash('message', 'Service removed.');
    }

    public function render()
    {
        return view('livewire.owner.manage-services');
    }
}
