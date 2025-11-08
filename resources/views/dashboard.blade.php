<x-layouts.app :title="__('Dashboard')">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                <h3 class="text-2xl font-bold">Profile Information</h3>
                <div class="mt-4">
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Profile Photo"
                         class="w-32 h-32 rounded-full border shadow">
                </div>
                
                <div class="mt-4">
                    <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p><strong>Address:</strong> {{ Auth::user()->address }}</p>
                    <p><strong>Bio:</strong> {{ Auth::user()->bio }}</p>
                    <p><strong>Location:</strong> {{ Auth::user()->location }}</p>
                </div>

                
            </div>
        </div>
    </div>
</x-layouts.app>
