<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ManageBarbers extends Component
{
    use WithFileUploads;

    public $search = '';
    public $filterMonth = '';
    public $filterYear = '';
    public $name = '';
    public $email = '';
    public $password = '';
    public $photo;
    public $base_price = '';
    public $barber_title = '';

    public $showAddForm = false;
    public $showEditForm = false;
    public $edit_id;
    public $origin;
    public $view = 'active'; // 'active' or 'resigned'
    
    // Edit State
    public $editingBarberId = null;
    public $edit_name = '';
    public $edit_email = '';
    public $edit_base_price = '';
    public $edit_barber_title = '';
    public $edit_photo;

    // Action Confirmation State
    public $confirmingAction = null; // 'resign' or 'purge'
    public $confirmingBarberId = null;
    public $confirmationInput = '';

    public function mount($edit_id = null)
    {
        $this->origin = request()->query('from');
        $this->view = request()->query('view', 'active');
        $this->filterYear = date('Y');
        
        if ($edit_id) {
            $barber = User::find($edit_id);
            if ($barber && $barber->role === 'barber') {
                $this->startEdit($edit_id);
            }
        }
    }

    public function toggleAddForm()
    {
        $this->showAddForm = !$this->showAddForm;
        $this->showEditForm = false;
    }

    public function addBarber()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'base_price' => 'nullable|numeric|min:0',
            'photo' => 'nullable|image|max:2048',
            'barber_title' => 'required|in:Head Barber,Senior Barber,Junior Barber',
        ]);

        $photoPath = null;
        if ($this->photo) {
            $photoPath = $this->photo->store('barber_photos', 'public');
        }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'barber',
            'base_price' => $this->base_price ?: null,
            'photo_path' => $photoPath,
            'barber_title' => $this->barber_title,
        ]);

        $this->reset(['name', 'email', 'password', 'photo', 'base_price', 'barber_title', 'showAddForm']);
        session()->flash('message', 'Barber added successfully.');
    }

    public function editBarber($id)
    {
        return redirect()->route('owner.barbers.edit', $id);
    }

    public function startEdit($id)
    {
        $barber = User::findOrFail($id);
        $this->editingBarberId = $id;
        $this->edit_name = $barber->name;
        $this->edit_email = $barber->email;
        $this->edit_base_price = $barber->base_price;
        $this->edit_barber_title = $barber->barber_title;
        $this->edit_photo = null;
        $this->showEditForm = true;
        $this->showAddForm = false;
    }

    public function updateBarber()
    {
        $this->validate([
            'edit_name' => 'required|string|max:255',
            'edit_email' => 'required|email|unique:users,email,' . $this->editingBarberId,
            'edit_base_price' => 'nullable|numeric|min:0',
            'edit_barber_title' => 'required|in:Head Barber,Senior Barber,Junior Barber',
            'edit_photo' => 'nullable|image|max:1024',
        ]);

        $barber = User::findOrFail($this->editingBarberId);
        
        $data = [
            'name' => $this->edit_name,
            'email' => $this->edit_email,
            'base_price' => $this->edit_base_price ?: null,
            'barber_title' => $this->edit_barber_title,
        ];

        if ($this->edit_photo) {
            if ($barber->photo_path) {
                Storage::disk('public')->delete($barber->photo_path);
            }
            $data['photo_path'] = $this->edit_photo->store('barbers', 'public');
        }

        $barber->update($data);

        $this->showEditForm = false;
        $this->editingBarberId = null;
        session()->flash('message', 'Barber updated successfully.');

        if ($this->origin === 'services') {
            return redirect()->route('owner.services');
        }
    }

    public function restoreBarber($id)
    {
        $barber = User::withTrashed()->findOrFail($id);
        $barber->restore();
        session()->flash('message', 'Barber has been reactivated.');
    }

    public function confirmResign($id)
    {
        $this->confirmingAction = 'resign';
        $this->confirmingBarberId = $id;
        $this->confirmationInput = '';
    }

    public function confirmPurge($id)
    {
        $this->confirmingAction = 'purge';
        $this->confirmingBarberId = $id;
        $this->confirmationInput = '';
    }

    public function cancelAction()
    {
        $this->confirmingAction = null;
        $this->confirmingBarberId = null;
        $this->confirmationInput = '';
    }

    public function processAction()
    {
        $keyword = $this->confirmingAction === 'resign' ? 'RESIGN' : 'PURGE';
        if ($this->confirmationInput !== $keyword) {
            $this->addError('confirmationInput', "Please type $keyword to confirm.");
            return;
        }

        $barber = User::withTrashed()->findOrFail($this->confirmingBarberId);

        if ($this->confirmingAction === 'resign') {
            $barber->delete(); // Soft delete
            session()->flash('message', 'Barber marked as resigned.');
        } else {
            // Prevent purging if there are linked appointments to maintain database integrity
            if ($barber->appointments()->exists()) {
                session()->flash('error', 'Cannot purge this barber. They have associated booking records. Please use "Resign" instead to deactivate them.');
                $this->cancelAction();
                return;
            }

            if ($barber->photo_path) {
                Storage::disk('public')->delete($barber->photo_path);
            }
            $barber->forceDelete(); // Hard delete
            session()->flash('message', 'Barber record purged permanently.');
        }
        $this->cancelAction();
    }

    public function forcePurge()
    {
        $barber = User::withTrashed()->findOrFail($this->confirmingBarberId);
        
        // Delete all associated appointments to satisfy database integrity
        $barber->appointments()->delete();
        
        if ($barber->photo_path) {
            Storage::disk('public')->delete($barber->photo_path);
        }
        
        $barber->forceDelete();
        session()->flash('message', 'Barber records and history links have been force-purged.');
        $this->cancelAction();
    }

    public function render()
    {
        $query = User::barbers();
        
        if ($this->view === 'resigned') {
            $query->onlyTrashed();
            
            if ($this->filterMonth) {
                $query->whereMonth('deleted_at', $this->filterMonth);
            }
            if ($this->filterYear) {
                $query->whereYear('deleted_at', $this->filterYear);
            }
        } else {
            $query->withoutTrashed();
        }

        $barbers = $query->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->get();
            
        return view('livewire.owner.manage-barbers', [
            'barbers' => $barbers
        ]);
    }
}
