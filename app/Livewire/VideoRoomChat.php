<?php

namespace App\Livewire;

use App\Events\MessageSent;
use App\Models\ChatMessage;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class VideoRoomChat extends Component
{
    public $booking;
    public $partner;
    public $me;
    
    public $messages = [];
    public $newMessage = '';

    public function mount($booking, $partner, $me)
    {
        $this->booking = $booking;
        $this->partner = $partner;
        $this->me = $me;
        $this->loadMessages();
    }

    public function loadMessages()
    {
        // Lấy toàn bộ lịch sử tin nhắn giữa 2 người
        $messagesRaw = ChatMessage::where(function ($query) {
                $query->where('sender_id', $this->me->id)
                      ->where('receiver_id', $this->partner->id);
            })
            ->orWhere(function ($query) {
                $query->where('sender_id', $this->partner->id)
                      ->where('receiver_id', $this->me->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $this->messages = $messagesRaw->map(function($msg) {
            return [
                'id' => $msg->id,
                'sender_id' => $msg->sender_id,
                'message' => $msg->message,
                'time' => $msg->created_at->format('H:i'),
                'display_date' => $msg->display_date,
            ];
        })->toArray();
    }

    public function sendMessage()
    {
        $this->validate([
            'newMessage' => 'required|string|max:1000',
        ]);

        $chatMessage = ChatMessage::create([
            'sender_id' => $this->me->id,
            'receiver_id' => $this->partner->id,
            'message' => $this->newMessage,
        ]);

        $msgData = [
            'id' => $chatMessage->id,
            'sender_id' => $chatMessage->sender_id,
            'message' => $chatMessage->message,
            'time' => $chatMessage->created_at->format('H:i'),
            'display_date' => $chatMessage->display_date,
        ];

        $this->messages[] = $msgData;
        $this->newMessage = '';

        // Dispatch sự kiện cập nhật giao diện (Cuộn xuống)
        $this->dispatch('message-sent');

        // Gửi event qua Reverb
        broadcast(new MessageSent($chatMessage))->toOthers();
    }

    public function getListeners()
    {
        // Lắng nghe trên kênh riêng tư của User đang đăng nhập
        return [
            "echo-private:chat.{$this->me->id},.MessageSent" => 'receiveMessage',
        ];
    }

    public function receiveMessage($event)
    {
        $data = $event['chatMessage'];
        
        // Nếu tin nhắn gửi từ đúng người Partner hiện tại thì mới thêm vào mảng
        if ($data['sender_id'] == $this->partner->id) {
            $this->messages[] = [
                'id' => $data['id'],
                'sender_id' => $data['sender_id'],
                'message' => $data['message'],
                'time' => \Carbon\Carbon::parse($data['created_at'])->format('H:i'),
                'display_date' => $data['display_date'] ?? '',
            ];
            
            // Dispatch event để báo cho JS có tin nhắn (hiện dấu chấm đỏ)
            $this->dispatch('message-received', senderName: $this->partner->name);
        }
    }

    public function render()
    {
        return view('livewire.video-room-chat');
    }
}
