<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EngTalk Chat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        /* Tùy chỉnh thanh cuộn */
        .scrollbar-custom::-webkit-scrollbar { width: 6px; }
        .scrollbar-custom::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        .scrollbar-custom::-webkit-scrollbar-track { background-color: transparent; }
    </style>
</head>
<body class="bg-gray-100 h-screen overflow-hidden">

    <div x-data="chatApp()" class="flex h-full max-w-7xl mx-auto shadow-2xl bg-white overflow-hidden rounded-none md:rounded-lg md:my-4 md:border border-gray-200">

        <div class="w-full md:w-1/3 lg:w-1/4 bg-white border-r border-gray-200 flex flex-col h-full"
             :class="activeChat ? 'hidden md:flex' : 'flex'">
            
            <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h2 class="text-xl font-bold text-gray-800">Chats</h2>
                <div class="flex gap-2">
                    <button class="p-2 text-gray-500 hover:bg-gray-200 rounded-full">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </button>
                </div>
            </div>

            <div class="px-4 py-2">
                <div class="relative">
                    <input type="text" x-model="search" placeholder="Tìm kiếm người dùng..." 
                           class="w-full bg-gray-100 text-gray-700 border-none rounded-full pl-10 pr-4 py-2 focus:ring-2 focus:ring-indigo-500 text-sm">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto scrollbar-custom">
                <ul>
                    <template x-for="user in filteredUsers" :key="user.id">
                        <li @click="selectUser(user)" 
                            class="px-4 py-3 cursor-pointer transition hover:bg-indigo-50 flex items-center gap-3"
                            :class="activeChat && activeChat.id === user.id ? 'bg-indigo-50 border-r-4 border-indigo-600' : ''">
                            
                            <div class="relative">
                                <img :src="user.avatar" class="w-12 h-12 rounded-full object-cover">
                                <span x-show="user.online" class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-baseline mb-1">
                                    <h3 class="font-semibold text-gray-800 truncate" x-text="user.name"></h3>
                                    <span class="text-xs text-gray-400" x-text="user.lastTime"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <p class="text-sm text-gray-500 truncate w-32" x-text="user.lastMessage"></p>
                                    <span x-show="user.unread > 0" x-text="user.unread" class="bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full"></span>
                                </div>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        <div class="flex-1 flex flex-col h-full bg-gray-50 relative"
             :class="!activeChat ? 'hidden md:flex' : 'flex w-full'">

            <div x-show="!activeChat" class="hidden md:flex flex-col items-center justify-center h-full text-center p-6">
                <div class="w-32 h-32 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-16 h-16 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800">Welcome to EngTalk Chat</h3>
                <p class="text-gray-500 mt-2">Chọn một giáo viên hoặc bạn học để bắt đầu trò chuyện.</p>
            </div>

            <template x-if="activeChat">
                <div class="flex flex-col h-full">
                    
                    <div class="h-16 px-4 bg-white border-b border-gray-200 flex items-center justify-between shadow-sm z-10">
                        <div class="flex items-center gap-3">
                            <button @click="activeChat = null" class="md:hidden p-2 -ml-2 text-gray-600 hover:bg-gray-100 rounded-full">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                            
                            <img :src="activeChat.avatar" class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <h3 class="font-bold text-gray-800 leading-tight" x-text="activeChat.name"></h3>
                                <p class="text-xs text-green-500 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Online
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 text-indigo-600">
                            <button class="p-2 hover:bg-indigo-50 rounded-full" title="Call">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </button>
                            <button class="p-2 hover:bg-indigo-50 rounded-full" title="Video Call">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                            <button class="p-2 hover:bg-indigo-50 rounded-full hidden sm:block" title="Info">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto p-4 space-y-4 scrollbar-custom bg-[#f0f2f5]" id="messagesContainer">
                        
                        <div class="flex justify-center">
                            <span class="text-xs text-gray-500 bg-gray-200 px-3 py-1 rounded-full">Hôm nay</span>
                        </div>

                        <template x-for="msg in messages" :key="msg.id">
                            <div class="flex flex-col" :class="msg.isMe ? 'items-end' : 'items-start'">
                                
                                <div class="flex items-end gap-2 max-w-[80%] md:max-w-[70%]" 
                                     :class="msg.isMe ? 'flex-row-reverse' : 'flex-row'">
                                    
                                    <img x-show="!msg.isMe" :src="activeChat.avatar" class="w-8 h-8 rounded-full mb-1">

                                    <div class="px-4 py-2 shadow-sm text-sm break-words relative group"
                                         :class="msg.isMe 
                                            ? 'bg-indigo-600 text-white rounded-2xl rounded-tr-sm' 
                                            : 'bg-white text-gray-800 rounded-2xl rounded-tl-sm border border-gray-100'">
                                        <p x-text="msg.text"></p>
                                        
                                        <span class="text-[10px] mt-1 block opacity-70" 
                                              :class="msg.isMe ? 'text-indigo-200 text-right' : 'text-gray-400'"
                                              x-text="msg.time"></span>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <div class="flex items-center gap-2" x-show="isTyping">
                            <img :src="activeChat.avatar" class="w-8 h-8 rounded-full">
                            <div class="bg-white px-4 py-3 rounded-2xl rounded-tl-sm shadow-sm flex gap-1">
                                <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></span>
                                <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
                                <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 bg-white border-t border-gray-200">
                        <form @submit.prevent="sendMessage" class="flex items-end gap-2">
                            <button type="button" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-full flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            </button>

                            <div class="flex-1 bg-gray-100 rounded-2xl flex items-center px-4 py-2 border border-transparent focus-within:border-indigo-500 focus-within:bg-white transition">
                                <input type="text" x-model="newMessage" placeholder="Nhập tin nhắn..." 
                                       class="w-full bg-transparent border-none focus:ring-0 text-sm py-1 max-h-20">
                                <button type="button" class="text-gray-400 hover:text-yellow-500 transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </button>
                            </div>

                            <button type="submit" 
                                    class="p-3 rounded-full shadow-md transition flex-shrink-0"
                                    :class="newMessage.trim() ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                                    :disabled="!newMessage.trim()">
                                <svg class="w-5 h-5 transform rotate-90" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg>
                            </button>
                        </form>
                    </div>

                </div>
            </template>
        </div>
    </div>

    <script>
        function chatApp() {
            return {
                search: '',
                activeChat: null,
                newMessage: '',
                isTyping: false,
                
                // Mockup dữ liệu Users
                users: [
                    { id: 1, name: 'Ms. Sarah Teacher', avatar: 'https://i.pravatar.cc/150?img=1', lastMessage: 'Great job today!', lastTime: '10:30 AM', unread: 2, online: true },
                    { id: 2, name: 'John Doe', avatar: 'https://i.pravatar.cc/150?img=11', lastMessage: 'Can you send me the homework?', lastTime: 'Yesterday', unread: 0, online: false },
                    { id: 3, name: 'English Support', avatar: 'https://ui-avatars.com/api/?name=English+Support&background=random', lastMessage: 'Your payment is confirmed.', lastTime: 'Mon', unread: 0, online: true },
                ],

                // Mockup Messages
                messages: [
                    { id: 1, text: 'Hello! How are you today?', time: '10:00 AM', isMe: false },
                    { id: 2, text: 'I am fine, thanks! I finished the exercise.', time: '10:05 AM', isMe: true },
                    { id: 3, text: 'That is awesome. Let me check it.', time: '10:06 AM', isMe: false },
                ],

                get filteredUsers() {
                    if (this.search === '') return this.users;
                    return this.users.filter(u => u.name.toLowerCase().includes(this.search.toLowerCase()));
                },

                selectUser(user) {
                    this.activeChat = user;
                    // Reset unread
                    user.unread = 0;
                    this.scrollToBottom();
                },

                sendMessage() {
                    if (!this.newMessage.trim()) return;

                    // Push tin nhắn của mình
                    this.messages.push({
                        id: Date.now(),
                        text: this.newMessage,
                        time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                        isMe: true
                    });
                    
                    this.newMessage = '';
                    this.scrollToBottom();

                    // Giả lập người kia trả lời
                    this.isTyping = true;
                    setTimeout(() => {
                        this.isTyping = false;
                        this.messages.push({
                            id: Date.now() + 1,
                            text: 'Ok, I got it. Very good grammar!',
                            time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                            isMe: false
                        });
                        this.scrollToBottom();
                    }, 2000);
                },

                scrollToBottom() {
                    setTimeout(() => {
                        const container = document.getElementById('messagesContainer');
                        if (container) container.scrollTop = container.scrollHeight;
                    }, 50);
                }
            }
        }
    </script>
</body>
</html>