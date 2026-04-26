<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One2Eng Video Room</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Tùy chỉnh thanh cuộn cho đẹp */
        .custom-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scroll::-webkit-scrollbar-thumb {
            background-color: #4b5563;
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-gray-900 text-white h-screen overflow-hidden">

    <div x-data="videoRoom()" class="flex h-full w-full relative">

        <div class="flex-1 relative flex flex-col h-full transition-all duration-300"
            :class="chatOpen ? 'mr-0' : 'mr-0'">

            <div
                class="absolute top-0 left-0 w-full p-4 z-10 bg-gradient-to-b from-black/70 to-transparent flex justify-between items-start">
                <div>
                    <h1 class="text-lg font-bold tracking-wide">One2Eng: Business English</h1>
                    <span class="text-xs text-gray-300 flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span> 00:12:45
                    </span>
                </div>
                <div class="flex items-center gap-2 bg-black/40 px-3 py-1 rounded-full text-xs">
                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 18.25V5.5m0 0l-4 4m4-4l4 4"></path>
                    </svg>
                    <span>Excellent</span>
                </div>
            </div>

            <div class="w-full h-full relative bg-gray-800 flex items-center justify-center">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=1000&auto=format&fit=crop"
                    class="w-full h-full object-cover" alt="Tutor Video">

                <div
                    class="absolute bottom-24 left-4 bg-black/60 px-3 py-1 rounded text-sm font-medium backdrop-blur-sm">
                    Sarah Teacher (USA) 🇺🇸
                </div>
            </div>

            <div
                class="absolute bottom-24 right-4 w-48 h-36 bg-gray-700 rounded-lg shadow-2xl overflow-hidden border-2 border-gray-600 hover:border-indigo-500 transition-colors cursor-move z-20 group">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop"
                    class="w-full h-full object-cover transform scale-x-[-1]" alt="My Video">
                <div x-show="!cameraOn" class="absolute inset-0 bg-gray-800 flex items-center justify-center z-10">
                    <div class="w-12 h-12 rounded-full bg-gray-600 flex items-center justify-center text-xl font-bold">
                        You</div>
                </div>

                <div class="absolute bottom-2 left-2 text-xs font-semibold drop-shadow-md">You</div>

                <button @click="micOn = !micOn" class="absolute top-2 right-2 p-1 rounded-full bg-red-600/80 text-white"
                    x-show="!micOn">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"></path>
                    </svg>
                </button>
            </div>

            <div
                class="absolute bottom-0 left-0 w-full h-20 bg-gray-900/90 backdrop-blur border-t border-gray-800 flex justify-center items-center gap-4 z-30">

                <button @click="micOn = !micOn" class="p-4 rounded-full transition-all duration-200 shadow-lg"
                    :class="micOn ? 'bg-gray-700 hover:bg-gray-600 text-white' : 'bg-red-500 hover:bg-red-600 text-white'">
                    <svg x-show="micOn" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z">
                        </path>
                    </svg>
                    <svg x-show="!micOn" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"></path>
                    </svg>
                </button>

                <button @click="cameraOn = !cameraOn" class="p-4 rounded-full transition-all duration-200 shadow-lg"
                    :class="cameraOn ? 'bg-gray-700 hover:bg-gray-600 text-white' : 'bg-red-500 hover:bg-red-600 text-white'">
                    <svg x-show="cameraOn" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                        </path>
                    </svg>
                    <svg x-show="!cameraOn" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"></path>
                    </svg>
                </button>

                <button class="p-4 rounded-full bg-red-600 hover:bg-red-700 text-white shadow-lg px-8 mx-2">
                    <svg class="w-6 h-6 transform rotate-135" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                        </path>
                    </svg>
                </button>

                <button class="p-4 rounded-full bg-gray-700 hover:bg-gray-600 text-white shadow-lg hidden md:block">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </button>

                <button @click="toggleChat()"
                    class="p-4 rounded-full bg-gray-700 hover:bg-gray-600 text-white shadow-lg relative"
                    :class="chatOpen ? 'bg-indigo-600 hover:bg-indigo-500' : ''">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                        </path>
                    </svg>
                    <span class="absolute top-1 right-1 flex h-3 w-3">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-sky-500"></span>
                    </span>
                </button>
            </div>
        </div>

        <!-- Chat Panel -->
        <div x-show="chatOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0 opacity-100"
            x-transition:leave-end="translate-x-full opacity-0"
            class="w-80 bg-gray-50 border-l border-gray-200 flex flex-col z-40 absolute right-0 top-0 h-full shadow-2xl md:relative">
            
            <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-white flex-shrink-0">
                <h3 class="font-bold text-gray-800">Messages</h3>
                <button @click="chatOpen = false" class="text-gray-500 hover:text-gray-700 md:hidden">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-4 custom-scroll bg-[#f0f2f5]" id="chatContainer">
                <div class="flex justify-center">
                    <span class="text-xs text-gray-500 bg-gray-200 px-3 py-1 rounded-full">Call started at 14:00</span>
                </div>

                <template x-for="msg in messages" :key="msg.id">
                    <div class="flex flex-col" :class="msg.isMe ? 'items-end' : 'items-start'">

                        <div class="flex items-end gap-2 max-w-[85%]"
                            :class="msg.isMe ? 'flex-row-reverse' : 'flex-row'">

                            <img x-show="!msg.isMe" :src="partner.avatar" class="w-8 h-8 rounded-full mb-1 border border-gray-200">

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
                    <img :src="partner.avatar" class="w-8 h-8 rounded-full border border-gray-200">
                    <div class="bg-white px-4 py-3 rounded-2xl rounded-tl-sm shadow-sm flex gap-1 border border-gray-100">
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce"></span>
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></span>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-white border-t border-gray-200 flex-shrink-0">
                <form @submit.prevent="sendMessage" class="flex items-end gap-2">
                    <button type="button" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-full flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                            </path>
                        </svg>
                    </button>

                    <div
                        class="flex-1 bg-gray-100 rounded-2xl flex items-center px-4 py-2 border border-transparent focus-within:border-indigo-500 focus-within:bg-white transition">
                        <input type="text" x-model="newMessage" placeholder="Type a message..."
                            class="w-full bg-transparent border-none focus:ring-0 text-sm py-1 text-gray-800 placeholder-gray-500">
                        <button type="button" class="text-gray-400 hover:text-yellow-500 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </button>
                    </div>

                    <button type="submit" class="p-3 rounded-full shadow-md transition flex-shrink-0"
                        :class="newMessage.trim() ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                        :disabled="!newMessage.trim()">
                        <svg class="w-5 h-5 transform rotate-90" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z">
                            </path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

    </div>

    <script>
        function videoRoom() {
            return {
                micOn: true,
                cameraOn: true,
                chatOpen: true, // Mặc định mở chat để dễ test
                newMessage: '',
                isTyping: false,

                // Mockup dữ liệu người đang nói chuyện cùng
                partner: {
                    name: 'Sarah Teacher',
                    avatar: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=100&auto=format&fit=crop'
                },
                
                // Mockup Messages
                messages: [
                    { id: 1, text: 'Hi! Can you hear me clearly?', time: '10:00 AM', isMe: false },
                    { id: 2, text: 'Yes, loud and clear!', time: '10:01 AM', isMe: true },
                    { id: 3, text: "Today's vocabulary: Negotiation", time: '10:02 AM', isMe: false },
                ],

                toggleChat() {
                    this.chatOpen = !this.chatOpen;
                    if (this.chatOpen) {
                        this.scrollToBottom();
                    }
                },

                sendMessage() {
                    if (!this.newMessage.trim()) return;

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
                            text: 'Got it. Thanks!',
                            time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                            isMe: false
                        });
                        this.scrollToBottom();
                    }, 2000);
                },

                scrollToBottom() {
                    setTimeout(() => {
                        const container = document.getElementById('chatContainer');
                        if (container) container.scrollTop = container.scrollHeight;
                    }, 50);
                }
            }
        }
    </script>
</body>

</html>
