<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatApp extends Component
{
    public $messageText;
    public $conversationId;
    public $selectedUsers = [];
    public $groupName = '';
    public $showGroupModal = false;
    public $users = [];


    protected $rules = [
        'messageText' => 'required|string|max:500',
        'conversationId' => 'required|exists:conversations,id',
    ];

    public function mount($conversationId = null)
    {
        $this->conversationId = $conversationId;
         $this->users = User::where('id', '!=', auth()->id())->get();

    }

    public function startConversation($userIds)
{
    $authId = auth()->id();

    // Normalize $userIds to always be an array
    $userIds = is_array($userIds) ? $userIds : [$userIds];

    // Always include the authenticated user
    $participants = array_merge([$authId], $userIds);
    sort($participants); 

    // Check if a conversation with exactly these participants already exists
    $conversation = \App\Models\Conversation::whereHas('users', function ($q) use ($participants) {
        $q->whereIn('user_id', $participants);
    }, '=', count($participants))
    ->whereDoesntHave('users', function ($q) use ($participants) {
        $q->whereNotIn('user_id', $participants);
    })
    ->first();

    // If no conversation exists, create a new one
    if (!$conversation) {
        $conversation = \App\Models\Conversation::create();
        $conversation->users()->attach($participants);
    }

    // Set current conversation
    $this->conversationId = $conversation->id;
    }

  public function sendMessage()
    {
    $this->validate([
        'messageText' => 'required|string|max:500',
        'conversationId' => 'required|exists:conversations,id',
    ]);

    Message::create([
        'conversation_id' => $this->conversationId,
        'user_id' => auth()->id(),
        'message' => $this->messageText, // ✅ correct column name
    ]);

    // reset input after sending
    $this->reset('messageText');
    $this->dispatch('$refresh');
    }

    public function createGroupChat()
    {
    $this->validate([
        'groupName' => 'required|string|max:255',
        'selectedUsers' => 'required|array|min:2',
    ]);

    $conversation = \App\Models\Conversation::create([
        'name' => $this->groupName,
    ]);

    $conversation->users()->attach(array_merge($this->selectedUsers, [auth()->id()]));

    $this->conversationId = $conversation->id;

    // Reset modal state
    $this->reset(['groupName', 'selectedUsers', 'showGroupModal']);
    $this->conversationId = $conversation->id;

    }

    public function deleteConversation($id)
{
    $conversation = \App\Models\Conversation::find($id);

    if ($conversation) {
        // Detach users first
        $conversation->users()->detach();

        // Delete messages if you want
        $conversation->messages()->delete();

        // Delete conversation
        $conversation->delete();
    }

    // Reset if you’re currently inside this convo
    if ($this->conversationId == $id) {
        $this->reset('conversationId');
    }
}

    public function render()
    {
        $conversation = \App\Models\Conversation::find($this->conversationId);

        $userConversations = auth()->user()->conversations()->with('users')->get();
        $existingUserIds = $userConversations
            ->pluck('users')
            ->flatten()
            ->pluck('id')
            ->unique()
            ->toArray();

        return view('livewire.chat-app', [
            'messages' => $conversation ? $conversation->messages()
                ->with('user')
                ->latest()
                ->take(20)
                ->get()
                ->reverse() : collect(),

            'conversations' => $userConversations,

            // ✅ exclude users you already have a conversation with
            'users' => User::where('id', '!=', auth()->id())
                ->whereNotIn('id', $existingUserIds)
                ->get(),
        ]);
    }

}
