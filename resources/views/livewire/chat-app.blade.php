<div class="max-w-4xl mx-auto p-5 bg-gray-900 text-white rounded-lg shadow flex flex-col h-[600px]">
    <!-- Header -->
    <div class="flex items-center justify-between border-b border-gray-700 pb-3 mb-3">
        <h2 class="text-xl font-bold">Messages</h2>
        <span class="text-sm text-gray-400">Online</span>
    </div>

    <!-- Main Content -->
    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar -->
        <div class="w-1/3 bg-gray-800 p-3 overflow-y-auto">
        <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold">Chats</h3>
                <button wire:click="$set('showGroupModal', true)"
                    class="px-2 py-1 text-sm bg-blue-600 rounded shadow hover:bg-blue-500 transition">
                    Create Group
                </button>
            </div>
        
                {{-- Conversations list --}}
            @foreach($conversations as $conv)
                @php
                    $otherUser = null;
                    if ($conv->users->count() === 2) {
                        $otherUser = $conv->users->where('id', '!=', auth()->id())->first();
                    }
                        $lastMessage = $conv->messages()->latest()->first();
                    @endphp

                <div class="flex items-center gap-3 p-2 mb-2 bg-gray-700 rounded cursor-pointer hover:bg-gray-600"
                    wire:click="$set('conversationId', {{ $conv->id }})">

                    <!-- Delete button -->
                    @if($conv->name) {{-- only show for groups --}}
                        <button wire:click="deleteConversation({{ $conv->id }})"
                            class="text-red-400 hover:text-red-600 text-xs ml-2">
                            Delete
                        </button>
                    @endif

                    {{-- Profile photo --}}
                        @if($otherUser)
                <img src="{{ $otherUser->profile_photo 
                    ? Storage::url($otherUser->profile_photo) 
                    : 'https://ui-avatars.com/api/?name=' . urlencode($otherUser->name) . '&background=1E293B&color=fff' }}"
                    alt="Avatar"
                    class="w-10 h-10 rounded-full shadow">
                    @else
                        {{-- Group avatar fallback --}}
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($conv->name ?? 'Group') }}&background=1E293B&color=fff"
                            alt="Group Avatar"
                            class="w-10 h-10 rounded-full shadow">
                    @endif

                    {{-- Name --}}
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold truncate">
                            {{ $conv->name ?? ($otherUser->name ?? 'Unknown') }}
                        </p>
                        @if($lastMessage)
                            <p class="text-sm text-gray-400 truncate">
                                {{ $lastMessage->user_id === auth()->id() ? 'You: ' : '' }}
                                {{ $lastMessage->message }}
                            </p>
                        @endif
                    </div>

                    {{-- Time --}}
                    @if($lastMessage)
                        <span class="text-xs text-gray-500 whitespace-nowrap">
                            {{ $lastMessage->created_at->timezone('Asia/Manila')->format('H:i') }}
                        </span>
                    @endif
                </div>
            @endforeach


            <!-- Group Modal -->
            @if($showGroupModal)
                <div class="fixed inset-0 backdrop-blur-sm bg-black/20 flex items-center justify-center z-50">
                    <div class="bg-gray-800 p-6 rounded-lg w-96 shadow">
                        <h2 class="text-lg font-bold mb-4">Create Group Chat</h2>

                        <!-- Group name -->
                        <input type="text" wire:model="groupName" placeholder="Group Name"
                            class="w-full mb-3 px-3 py-2 rounded bg-gray-700 text-white border border-gray-600">

                        <!-- Select users -->
                        <div class="max-h-40 overflow-y-auto mb-3 space-y-2">
                            @foreach($users as $user)
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" wire:model="selectedUsers" value="{{ $user->id }}">
                                    <span>{{ $user->name }}</span>
                                </label>
                            @endforeach
                        </div>

                        @error('groupName') 
                            <p class="text-red-400 text-sm">{{ $message }}</p> 
                        @enderror

                        @error('selectedUsers') 
                            <p class="text-red-400 text-sm">{{ $message }}</p> 
                        @enderror


                        <div class="flex justify-end space-x-2">
                            <button wire:click="$set('showGroupModal', false)" 
                                class="px-4 py-2 bg-gray-600 rounded hover:bg-gray-500">Cancel</button>
                            <button wire:click="createGroupChat"
                                class="px-4 py-2 bg-blue-600 rounded hover:bg-blue-500">Create</button>
                        </div>
                    </div>
                </div>
            @endif
        </div>



        <!-- Chat Window -->
        <div class="flex-1 flex flex-col p-5">
            @if($conversationId)
                <!-- Messages -->
               <div class="flex-1 overflow-y-auto space-y-3 pr-1">
                @foreach($messages as $msg)
                    <div class="flex items-end gap-2 {{ $msg->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                        
                        {{-- Avatar (only show on left for other user, on right for self) --}}
                        @if ($msg->user_id !== auth()->id())
                            <img src="{{ $msg->user->profile_photo 
                                ? Storage::url($msg->user->profile_photo) 
                                : 'https://ui-avatars.com/api/?name=' . urlencode($msg->user->name ?? 'Guest') . '&background=1E293B&color=fff' }}"
                                alt="Avatar"
                                class="w-8 h-8 rounded-full shadow">
                        @endif

                        {{-- Message bubble --}}
                        <div class="max-w-[70%] px-4 py-2 rounded-2xl shadow
                            {{ $msg->user_id === auth()->id() 
                                ? 'bg-blue-600 text-white rounded-br-none' 
                                : 'bg-gray-700 text-gray-200 rounded-bl-none' }}">
                            
                            <p class="text-sm font-semibold">
                                {{ $msg->user->name ?? 'Guest' }}
                            </p>
                            <p>{{ $msg->message }}</p>
                            <span class="text-xs text-gray-300 block mt-1 text-right">
                                {{ $msg->created_at->timezone('Asia/Manila')->format('H:i') }}
                            </span>
                        </div>

                        @if ($msg->user_id === auth()->id())
                            <img src="{{ $msg->user->profile_photo 
                                ? Storage::url($msg->user->profile_photo) 
                                : 'https://ui-avatars.com/api/?name=' . urlencode($msg->user->name ?? 'Me') . '&background=2563EB&color=fff' }}"
                                alt="Avatar"
                                class="w-8 h-8 rounded-full shadow">
                        @endif

                    </div>
                @endforeach
            </div>


                <!-- Input -->
                <form wire:submit.prevent="sendMessage" class="mt-3 flex items-center space-x-2">
                    <input type="text" wire:model="messageText" placeholder="Type a message..."
                        class="flex-1 px-4 py-2 rounded-full bg-gray-800 border border-gray-600 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 rounded-full shadow hover:bg-blue-500 transition">
                        Send
                    </button>
                </form>
            @else
                <div class="flex-1 flex items-center justify-center text-gray-400">
                    Select a conversation
                </div>
            @endif
        </div>
    </div>
</div>
