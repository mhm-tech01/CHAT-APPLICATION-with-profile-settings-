<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileSettings extends Component
{
    use WithFileUploads;

    // Public properties (bound to form fields)
    public $profile_photo;
    public $name;
    public $email;
    public $address;
    public $bio;
    public $location;

    // Mount authenticated user data
    public function mount()
    {
        $user = Auth::user();

        $this->name     = $user->name;
        $this->email    = $user->email;
        $this->address  = $user->address ?? '';
        $this->bio      = $user->bio ?? '';
        $this->location = $user->location ?? '';
    }

    // Validation rules
    protected function rules()
    {
        return [
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'address'       => 'nullable|string|max:255',
            'bio'           => 'nullable|string|max:500',
            'location'      => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|max:2048', // 2MB max
        ];
    }

    // Save profile updates
    public function updateProfile()
    {
        $this->validate();

        $user = Auth::user();

        // Keep old photo by default
        $path = $user->profile_photo;

        // If a new photo is uploaded, overwrite path
        if ($this->profile_photo) {
            $path = $this->profile_photo->store('profile-photos', 'public');
        }

        $user->update([
            'name'          => $this->name,
            'email'         => $this->email,
            'address'       => $this->address,
            'bio'           => $this->bio,
            'location'      => $this->location,
            'profile_photo' => $path,
        ]);

        session()->flash('success', 'Profile updated successfully!');
        
    }

    

    public function render()
    {
        return view('livewire.profile-settings', [
            'profilePictureUrl' => Auth::user()->profile_photo
                ? Storage::url(Auth::user()->profile_photo)
                : 'https://via.placeholder.com/150', // fallback if no photo
        ]);
    }
}
