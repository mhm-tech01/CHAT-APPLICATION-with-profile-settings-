<div class="max-w-2xl mx-auto p-8 bg-gray-900 text-gray-200 rounded-2xl shadow-xl border border-slate-700">
    <!-- Header -->
    <div class="text-center">
        <h1 class="text-3xl font-bold tracking-tight text-white">Profile Settings</h1>
    </div>

    <!-- Profile Image -->
    <div class="mt-6 flex flex-col items-center">
        <img src="{{ $profilePictureUrl }}" 
            alt="Profile Picture" 
            class="w-32 h-32 rounded-full ring-4 ring-slate-700 shadow-md">
        
        <label for="profile_photo" 
            class="mt-4 inline-flex items-center justify-center px-6 py-2 bg-white text-sm font-medium text-black rounded-full shadow transition cursor-pointer">
            Change Photo
        </label>
        <input type="file" id="profile_photo" wire:model="profile_photo" class="hidden">

        @error('profile_photo')
            <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
        @enderror
    </div>

    <!-- Success Message -->
    @if (session()->has('success'))
        <div class="mt-4 p-3 bg-green-600 text-white rounded-lg text-center">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form -->
    <form wire:submit.prevent="updateProfile" class="mt-8 space-y-6">
        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-300">Name</label>
            <input type="text" id="name" wire:model.defer="name" 
                   class="mt-1 block w-full rounded-lg border border-slate-600 bg-slate-800 text-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
            <input type="email" id="email" wire:model.defer="email" 
                   class="mt-1 block w-full rounded-lg border border-slate-600 bg-slate-800 text-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Address -->
        <div>
            <label for="address" class="block text-sm font-medium text-gray-300">Address</label>
            <input type="text" id="address" wire:model.defer="address" 
                   class="mt-1 block w-full rounded-lg border border-slate-600 bg-slate-800 text-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
            @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Bio -->
        <div>
            <label for="bio" class="block text-sm font-medium text-gray-300">Bio</label>
            <textarea id="bio" rows="3" wire:model.defer="bio" 
                      class="mt-1 block w-full rounded-lg border border-slate-600 bg-slate-800 text-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50"></textarea>
            @error('bio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Location -->
        <div>
            <label for="location" class="block text-sm font-medium text-gray-300">Location</label>
            <input type="text" id="location" wire:model.defer="location" 
                   class="mt-1 block w-full rounded-lg border border-slate-600 bg-slate-800 text-gray-200 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50">
            @error('location') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-700">
            <button type="button" 
                    class="px-6 py-2 bg-slate-700 text-sm font-medium text-gray-200 rounded-full shadow transition hover:bg-slate-600">
                Cancel
            </button>
            <button type="submit"
                    class="btn btn-primary px-6 py-2 bg-white text-sm font-medium text-black rounded-full shadow transition hover:bg-gray-200">
                Save Changes
            </button>
        </div>
    </form>
</div>
