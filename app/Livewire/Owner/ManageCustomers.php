<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;

class ManageCustomers extends Component
{
    use WithPagination;

    public $search = '';
    
    // Safety Delete State
    public $confirmingCustomerDeletion = null;
    public $deleteConfirmationInput = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmingCustomerDeletion = $id;
        $this->deleteConfirmationInput = '';
    }

    public function cancelDelete()
    {
        $this->confirmingCustomerDeletion = null;
        $this->deleteConfirmationInput = '';
    }

    public function deleteCustomer()
    {
        if ($this->deleteConfirmationInput !== 'DELETE') {
            $this->addError('deleteConfirmationInput', 'Please type DELETE to confirm.');
            return;
        }

        $customer = User::findOrFail($this->confirmingCustomerDeletion);
        $customer->delete();

        $this->confirmingCustomerDeletion = null;
        $this->deleteConfirmationInput = '';
        session()->flash('message', 'Client identity purged from records.');
    }

    public function render()
    {
        $customers = User::customers()
            ->where(function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->paginate(12);

        return view('livewire.owner.manage-customers', [
            'customers' => $customers
        ]);
    }
}
