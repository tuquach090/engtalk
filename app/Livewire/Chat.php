<?php

namespace App\Livewire;

use App\Events\MessageSent;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\Admin;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;

class Chat extends Component
{
    public $search = '';
    public $activeChat = null;
    public $messages = [];
    public $newMessage = '';
    public $totalUnread = 0;

    // Thuộc tính để render
    public $contacts = [];
    public $guardType = 'web';

    // Phân trang
    public $perPage = 20;
    public $loadedCount = 20;
    public $hasMoreMessages = false;

    public function mount()
    {
        $prefix = request()->segment(1);
        if ($prefix === 'admin') {
            $this->guardType = 'admin';
        } elseif ($prefix === 'teacher') {
            $this->guardType = 'teacher';
        } else {
            $this->guardType = 'web';
        }

        $this->loadContacts();
    }

    public function loadContacts()
    {
        // Xác định user theo đúng guard của Request Livewire Component
        $user = Auth::guard($this->guardType)->user();

        if (!$user) {
            return;
        }

        $query = User::query();

        if ($user->type === 'admin') {
            // Admin thấy học viên mình quản lý và tất cả giáo viên
            $adminUser = Admin::find($user->id);
            $managedStudentIds = $adminUser ? $adminUser->managedStudents()->pluck('users.id')->toArray() : [];
            $query->where(function ($q) use ($managedStudentIds) {
                $q->whereIn('id', $managedStudentIds)->orWhere('type', 'teacher');
            });
        } elseif ($user->type === 'teacher') {
            // Giáo viên thấy học viên đã đặt lịch và tất cả admin
            $teacherUser = Teacher::find($user->id);
            $bookedStudentIds = $teacherUser ? $teacherUser->students()->pluck('users.id')->toArray() : [];
            $query->where(function ($q) use ($bookedStudentIds) {
                $q->whereIn('id', $bookedStudentIds)->orWhere('type', 'admin');
            });
        } elseif ($user->type === 'student') {
            // Học viên thấy admin quản lý mình và giáo viên đã đặt lịch
            $studentUser = Student::find($user->id);
            $managerIds = $studentUser ? $studentUser->managers()->pluck('users.id')->toArray() : [];
            $bookedTeacherIds = $studentUser ? $studentUser->teachers()->pluck('users.id')->toArray() : [];
            $query->where(function ($q) use ($managerIds, $bookedTeacherIds) {
                $q->whereIn('id', $managerIds)->orWhereIn('id', $bookedTeacherIds);
            });
        }

        // Loại bỏ chính mình khỏi danh sách
        $query->where('id', '!=', $user->id);

        // Lọc theo search
        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        $users = $query->get();

        // Map thêm thông báo chưa đọc, tin nhắn cuối... (Đơn giản hóa cho hiện tại)
        // Lưu ý: Cần xử lý query N+1 cho phần lấy tin nhắn cuối nếu cần tối ưu
        $this->contacts = $users->map(function ($contact) use ($user) {
            $lastConversation = ChatMessage::where(function ($q) use ($user, $contact) {
                $q->where('sender_id', $user->id)->where('receiver_id', $contact->id);
            })->orWhere(function ($q) use ($user, $contact) {
                $q->where('sender_id', $contact->id)->where('receiver_id', $user->id);
            })->latest()->first();

            $unreadCount = ChatMessage::where('sender_id', $contact->id)
                ->where('receiver_id', $user->id)
                ->whereNull('readed_at')
                ->count();

            return [
                'id' => $contact->id,
                'name' => $contact->name,
                'type' => $contact->type,
                'avatar' => $contact->avatar_url,
                'lastMessage' => $lastConversation ? $lastConversation->message : 'Bắt đầu trò chuyện...',
                'lastTime' => $lastConversation ? $lastConversation->created_at->diffForHumans(null, true) : '',
                'unread' => $unreadCount,
                'online' => false,
            ];
        })->groupBy('type')->map(function ($group) {
            return $group->sortByDesc('lastTime')->values()->toArray();
        })->toArray();

        // Tính tổng tin nhắn chưa đọc
        $this->totalUnread = collect($this->contacts)->flatten(1)->sum('unread');
    }

    public function updatedSearch()
    {
        $this->loadContacts();
    }

    public function selectContact($userId)
    {
        // Chuyển mảng contacts thành collection và flatten để tìm
        $contact = collect($this->contacts)->flatten(1)->firstWhere('id', $userId);

        if ($contact) {
            $this->activeChat = $contact;
            $this->loadedCount = $this->perPage; // Reset số lượng tin khi đổi người chat

            // Mark messages as read when opening chat
            $userId = Auth::guard($this->guardType)->id();
            ChatMessage::where('sender_id', $this->activeChat['id'])
                ->where('receiver_id', $userId)
                ->whereNull('readed_at')
                ->update(['readed_at' => now()]);

            $this->dispatch('chat-opened'); // Báo cho Badge cập nhật lại số lượng
            $this->loadMessages();
            $this->loadContacts(); // Refresh sidebar to remove individual unread badge
        }
    }

    public function loadMessages()
    {
        if (!$this->activeChat) return;

        $userId = Auth::guard($this->guardType)->id(); // Lấy ID của user hiện tại theo đúng guard
        $receiverId = $this->activeChat['id'];

        $query = ChatMessage::where(function ($q) use ($userId, $receiverId) {
            $q->where('sender_id', $userId)->where('receiver_id', $receiverId);
        })->orWhere(function ($q) use ($userId, $receiverId) {
            $q->where('sender_id', $receiverId)->where('receiver_id', $userId);
        });

        // Kiểm tra xem còn tin nhắn cũ hơn không
        $totalMessages = (clone $query)->count();
        $this->hasMoreMessages = $totalMessages > $this->loadedCount;

        $this->messages = $query->orderBy('created_at', 'desc')
            ->take($this->loadedCount)
            ->get()
            ->reverse()
            ->map(function ($msg) use ($userId) {
                return [
                    'id' => $msg->id,
                    'text' => $msg->message,
                    'time' => $msg->created_at->format('H:i'),
                    'date' => $msg->created_at->format('Y-m-d'),
                    'displayDate' => $msg->display_date,
                    'isMe' => $msg->sender_id === $userId
                ];
            })->toArray();
    }

    public function loadMore()
    {
        if (!$this->hasMoreMessages) return;

        $this->loadedCount += $this->perPage;
        $this->loadMessages();

        // Phát sự kiện để JS xử lý giữ vị trí cuộn
        $this->dispatch('messages-loaded');
    }

    public function sendMessage()
    {
        $this->validate([
            'newMessage' => 'required|string',
            'activeChat' => 'required'
        ]);

        $userId = Auth::guard($this->guardType)->id();

        $message = ChatMessage::create([
            'sender_id' => $userId,
            'receiver_id' => $this->activeChat['id'],
            'message' => $this->newMessage,
        ]);

        // Broadcast event
        broadcast(new MessageSent($message));

        // Add to local state to show immediately
        $this->messages[] = [
            'id' => $message->id,
            'text' => $message->message,
            'time' => $message->created_at->format('H:i'),
            'date' => $message->created_at->format('Y-m-d'),
            'displayDate' => $message->display_date,
            'isMe' => true
        ];

        $this->newMessage = '';

        // Load lại danh bạn để cập nhật tin nhắn cuối cùng
        $this->loadContacts();
    }

    // Lắng nghe sự kiện qua Reverb/Echo
    // Vì channel dynamic, chúng ta lắng nghe bằng Livewire Attribute.
    // LƯU Ý: Phải sử dụng syntax getListeners để định nghĩa động nếu #[On] không hỗ trợ dynamic placeholder

    public function getListeners()
    {
        $userId = Auth::guard($this->guardType)->id();
        return [
            "echo-private:chat.{$userId},.MessageSent" => 'receiveMessage',
        ];
    }

    public function receiveMessage($event)
    {
        $payload = $event['chatMessage'];

        // Nếu đang mở chat đúng với người gửi tin nhắn
        if ($this->activeChat && $this->activeChat['id'] === $payload['sender_id']) {
            $this->messages[] = [
                'id' => $payload['id'],
                'text' => $payload['message'],
                'time' => Carbon::parse($payload['created_at'])->format('H:i'),
                'date' => $payload['date'],
                'displayDate' => $payload['display_date'],
                'isMe' => false
            ];

            // Đánh dấu đã đọc ngay lập tức vì đang mở tab này
            ChatMessage::find($payload['id'])?->update(['readed_at' => now()]);
        } else {
            // Có thể cần thông báo âm thanh hoặc toast ở đây, +1 badge chưa đọc
        }

        // Cập nhật lại contact list (đẩy contact này lên đầu kèm tin mới nhất)
        $this->loadContacts();

        // Bắn sự kiện browser để cập nhật title nếu tab đang ẩn
        $this->dispatch('new-message-received', senderName: $payload['sender']['name'] ?? 'Ai đó');
    }



    #[Layout('layouts.chat')]
    public function render()
    {
        return view('livewire.chat');
    }
}
