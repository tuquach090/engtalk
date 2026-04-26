@extends('layouts.videoroom')

@section('content')
<div x-data="videoRoomAlpine()" class="flex h-screen w-full relative" id="app">

    <!-- KHU VỰC VIDEO CHÍNH -->
    <div class="flex-1 relative flex flex-col h-full">

        <!-- Top Header -->
        <div class="absolute top-0 left-0 w-full p-4 z-10 bg-gradient-to-b from-black/80 to-transparent flex justify-between items-start">
            <div>
                <h1 class="text-lg font-bold tracking-wide text-white drop-shadow-md">
                    One2Eng: {{ $booking->enrollment->course_name ?? 'Lớp học Trực Tuyến' }}
                </h1>
                <span class="text-xs text-gray-300 flex items-center gap-1 mt-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse" id="status-dot" style="display:none"></span>
                    <span id="status-text" class="font-bold">Đang thiết lập kết nối...</span>
                </span>
            </div>
            <div class="flex items-center gap-2 bg-indigo-600/80 px-3 py-1.5 rounded-full text-xs shadow-lg backdrop-blur-sm border border-indigo-400">
                <i class="fa-solid fa-bolt text-yellow-300"></i>
                <span class="font-bold text-white">Powered by Agora</span>
            </div>
        </div>

        <!-- Main Video Area -->
        <div class="w-full h-full relative bg-gray-800 flex items-center justify-center overflow-hidden">

            <!-- Video Đối tác (Remote) -->
            <div id="remote-player" class="w-full h-full" style="display:none"></div>

            <!-- Màn hình chờ -->
            <div id="waiting-screen" class="absolute inset-0 flex flex-col items-center justify-center text-center p-8 bg-gray-900 z-0">
                <div class="relative">
                    <img src="{{ $partner->avatar_url }}" class="w-28 h-28 rounded-full mb-6 border-4 border-gray-700 object-cover shadow-2xl z-10 relative">
                    <div class="absolute inset-0 rounded-full border-4 border-indigo-500/30 animate-ping"></div>
                </div>
                <h3 class="text-2xl font-bold text-gray-100 mb-2">Đang đợi {{ $partner->name }}...</h3>
                <p class="text-gray-400 text-sm mb-6 max-w-md leading-relaxed">
                    {{ $isTeacher ? 'Học viên' : 'Giáo viên' }} chưa tham gia phòng học. Hệ thống sẽ tự động kết nối khi họ xuất hiện.
                </p>
                <div class="flex gap-3">
                    <div class="w-2.5 h-2.5 bg-indigo-500 rounded-full animate-bounce"></div>
                    <div class="w-2.5 h-2.5 bg-indigo-500 rounded-full animate-bounce" style="animation-delay: 0.15s"></div>
                    <div class="w-2.5 h-2.5 bg-indigo-500 rounded-full animate-bounce" style="animation-delay: 0.3s"></div>
                </div>
            </div>

            <!-- Partner Name Badge -->
            <div id="partner-badge" class="absolute bottom-24 left-6 bg-black/70 px-4 py-1.5 rounded-lg text-sm font-medium backdrop-blur-md shadow-xl z-20 flex items-center gap-2 border border-white/10" style="display:none">
                <span class="text-white">{{ $partner->name }}</span>
                <i class="fa-solid fa-microphone text-green-400 text-xs"></i>
            </div>
        </div>

        <!-- Video Của Mình (Local PIP) -->
        <div class="absolute bottom-24 right-6 w-56 h-40 bg-gray-800 rounded-xl shadow-2xl overflow-hidden border border-gray-600 z-20">
            <div id="local-player" class="w-full h-full"></div>
            <div class="absolute bottom-2 left-3 text-xs font-bold text-white drop-shadow-md z-20 bg-black/40 px-2 py-0.5 rounded">Bạn</div>
            <div id="mic-off-badge" class="absolute top-2 right-2 p-1.5 rounded-full bg-red-600 text-white z-20 shadow-lg" style="display:none">
                <i class="fa-solid fa-microphone-slash text-[10px]"></i>
            </div>
        </div>

        <!-- Thanh Điều Khiển -->
        <div class="absolute bottom-0 left-0 w-full h-20 bg-gray-900/95 backdrop-blur-md border-t border-gray-800 flex justify-center items-center gap-6 z-30">

            <button id="btn-mic" onclick="toggleMic()" class="w-12 h-12 flex items-center justify-center rounded-full bg-gray-700 hover:bg-gray-600 text-white shadow-lg transition-all">
                <i class="fa-solid fa-microphone text-lg"></i>
            </button>

            <button id="btn-cam" onclick="toggleCam()" class="w-12 h-12 flex items-center justify-center rounded-full bg-gray-700 hover:bg-gray-600 text-white shadow-lg transition-all">
                <i class="fa-solid fa-video text-lg"></i>
            </button>

            <!-- Nút bật/tắt chat -->
            <button @click="toggleChat()" class="relative w-12 h-12 flex items-center justify-center rounded-full bg-gray-700 hover:bg-gray-600 text-white shadow-lg transition-all">
                <i class="fa-solid fa-message text-lg"></i>
                <span x-show="unreadCount > 0" x-cloak class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border-2 border-gray-900 shadow-lg" :class="{ 'animate-bounce': unreadCount > 0 }" x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
            </button>

            <button onclick="leaveCall()" class="h-12 px-8 flex items-center justify-center rounded-full bg-red-600 hover:bg-red-700 text-white font-bold shadow-lg mx-2 transition-all active:scale-95">
                <i class="fa-solid fa-phone-slash mr-2"></i> Kết thúc
            </button>
        </div>
    </div>

    <!-- KHU VỰC CHAT DRAWER -->
    <div x-show="chatOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         class="w-full sm:w-96 h-full bg-white shadow-[-10px_0_30px_rgba(0,0,0,0.3)] z-40 relative flex-shrink-0"
         style="display: none;" x-cloak>
         @livewire('video-room-chat', ['booking' => $booking, 'partner' => $partner, 'me' => $me])
    </div>
</div>

<script>
    function videoRoomAlpine() {
        return {
            chatOpen: false, 
            unreadCount: 0,
            titleInterval: null,
            originalTitle: document.title,
            
            init() {
                // Lắng nghe sự kiện có tin nhắn mới từ Livewire
                window.addEventListener('message-received', (event) => {
                    this.handleNewMessage(event.detail.senderName);
                });

                // Lắng nghe sự kiện chuyển tab trình duyệt
                window.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'visible') {
                        if (this.titleInterval) {
                            clearInterval(this.titleInterval);
                            this.titleInterval = null;
                        }
                        document.title = (this.unreadCount > 0 ? `(${this.unreadCount}) ` : '') + this.originalTitle;
                    }
                });
            },
            
            handleNewMessage(senderName) {
                if (!this.chatOpen) {
                    this.unreadCount++;
                    this.updateTitle(senderName);
                }
            },
            
            updateTitle(senderName) {
                const countStr = this.unreadCount > 0 ? `(${this.unreadCount}) ` : '';
                const standardTitle = countStr + this.originalTitle;
                
                if (document.visibilityState === 'hidden') {
                    if (this.titleInterval) clearInterval(this.titleInterval);
                    
                    const notifyTitle = (senderName || 'Đối tác') + ' vừa nhắn tin...';
                    let isNotify = true;
                    document.title = notifyTitle;
                    
                    this.titleInterval = setInterval(() => {
                        isNotify = !isNotify;
                        document.title = isNotify ? notifyTitle : standardTitle;
                    }, 1000);
                    
                    setTimeout(() => {
                        if (this.titleInterval) {
                            clearInterval(this.titleInterval);
                            this.titleInterval = null;
                            document.title = standardTitle;
                        }
                    }, 10000);
                } else {
                    document.title = standardTitle;
                }
            },
            
            toggleChat() {
                this.chatOpen = !this.chatOpen;
                if (this.chatOpen) {
                    this.unreadCount = 0;
                    if (this.titleInterval) clearInterval(this.titleInterval);
                    this.titleInterval = null;
                    document.title = this.originalTitle;
                }
            }
        };
    }

    // === CẤU HÌNH AGORA ===
    const APP_ID  = '{{ $appId }}';
    const CHANNEL = '{{ $channelName }}';
    const TOKEN   = '{{ $token }}';
    const UID     = {{ $uid }};

    // === BIẾN TOÀN CỤC ===
    let client = null;
    let localAudioTrack = null;
    let localVideoTrack = null;
    let micOn = true;
    let camOn = true;

    // === KHỞI TẠO ===
    async function initAgora() {
        console.log("[Agora] Bắt đầu khởi tạo...");
        console.log("[Agora] AppID:", APP_ID);
        console.log("[Agora] Channel:", CHANNEL);
        console.log("[Agora] UID:", UID);

        client = AgoraRTC.createClient({ mode: "rtc", codec: "vp8" });

        // Giám sát trạng thái kết nối
        client.on("connection-state-change", (cur, prev, reason) => {
            console.log(`[Agora] Trạng thái: ${prev} → ${cur} | Lý do: ${reason}`);
        });

        // Khi partner tham gia channel
        client.on("user-joined", (user) => {
            console.log("[Agora] Partner JOIN channel, UID:", user.uid);
        });

        // Khi partner publish media
        client.on("user-published", async (user, mediaType) => {
            console.log("[Agora] user-published | UID:", user.uid, "| media:", mediaType);

            try {
                await client.subscribe(user, mediaType);
                console.log("[Agora] Subscribe thành công! UID:", user.uid, "| media:", mediaType);

                if (mediaType === "video") {
                    document.getElementById("waiting-screen").style.display = "none";
                    document.getElementById("remote-player").style.display = "block";
                    document.getElementById("partner-badge").style.display = "flex";
                    document.getElementById("status-dot").style.display = "inline-block";
                    document.getElementById("status-text").textContent = "Đang trong lớp học";
                    user.videoTrack.play("remote-player");
                }
                if (mediaType === "audio" && user.audioTrack) {
                    user.audioTrack.play();
                }
            } catch (e) {
                console.error("[Agora] Subscribe thất bại:", e);
            }
        });

        // Khi partner tắt media
        client.on("user-unpublished", (user, mediaType) => {
            console.log("[Agora] user-unpublished | UID:", user.uid, "| media:", mediaType);
        });

        // Khi partner rời channel
        client.on("user-left", (user, reason) => {
            console.log("[Agora] user-left | UID:", user.uid, "| Lý do:", reason);
            document.getElementById("waiting-screen").style.display = "flex";
            document.getElementById("remote-player").style.display = "none";
            document.getElementById("partner-badge").style.display = "none";
            document.getElementById("status-dot").style.display = "none";
            document.getElementById("status-text").textContent = "Đối tác đã rời phòng";
        });

        // === JOIN CHANNEL ===
        try {
            console.log("[Agora] Đang join channel...");
            await client.join(APP_ID, CHANNEL, TOKEN, UID);
            console.log("[Agora] JOIN thành công! UID:", UID);

            // Tạo tracks
            const tracks = await AgoraRTC.createMicrophoneAndCameraTracks();
            localAudioTrack = tracks[0];
            localVideoTrack = tracks[1];

            // Play local
            localVideoTrack.play("local-player");

            // Publish
            await client.publish([localAudioTrack, localVideoTrack]);
            console.log("[Agora] Publish thành công!");

        } catch (error) {
            console.error("[Agora] Lỗi khởi tạo:", error);
        }
    }

    // === ĐIỀU KHIỂN ===
    async function toggleMic() {
        if (!localAudioTrack) return;
        micOn = !micOn;
        await localAudioTrack.setMuted(!micOn);
        document.getElementById("btn-mic").className = `w-12 h-12 flex items-center justify-center rounded-full shadow-lg transition-all ${micOn ? 'bg-gray-700 hover:bg-gray-600 text-white' : 'bg-red-500 hover:bg-red-600 text-white'}`;
        document.getElementById("btn-mic").innerHTML = micOn
            ? '<i class="fa-solid fa-microphone text-lg"></i>'
            : '<i class="fa-solid fa-microphone-slash text-lg"></i>';
        document.getElementById("mic-off-badge").style.display = micOn ? "none" : "block";
    }

    async function toggleCam() {
        if (!localVideoTrack) return;
        camOn = !camOn;
        await localVideoTrack.setMuted(!camOn);
        document.getElementById("btn-cam").className = `w-12 h-12 flex items-center justify-center rounded-full shadow-lg transition-all ${camOn ? 'bg-gray-700 hover:bg-gray-600 text-white' : 'bg-red-500 hover:bg-red-600 text-white'}`;
        document.getElementById("btn-cam").innerHTML = camOn
            ? '<i class="fa-solid fa-video text-lg"></i>'
            : '<i class="fa-solid fa-video-slash text-lg"></i>';
    }

    async function leaveCall() {
        if (localAudioTrack) localAudioTrack.close();
        if (localVideoTrack) localVideoTrack.close();
        if (client) await client.leave();
        window.close();
    }

    // === CHẠY ===
    initAgora();
</script>
@endsection
