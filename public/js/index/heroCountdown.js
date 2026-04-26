function heroCountdown(startTimeIso, endTimeIso) {
    return {
        status: '', // Trạng thái dùng cho Badge: 'upcoming', 'now', 'past'
        canJoin: false, // Trạng thái ẩn/hiện nút "Vào lớp ngay"
        statusText: 'Đang tải...', // Chữ hiển thị ở nút đếm ngược
        timer: null,

        init() {
            this.checkTime();
            // Cứ 10 giây tính toán lại 1 lần
            this.timer = setInterval(() => this.checkTime(), 10000);
        },

        checkTime() {
            const now = new Date();
            const startTime = new Date(startTimeIso);
            const endTime = new Date(endTimeIso);

            // Cho phép học viên vào phòng sớm 5 phút (5 * 60 * 1000 ms)
            const allowedJoinTime = new Date(startTime.getTime() - (5 * 60000));

            // ==========================================
            // TRƯỜNG HỢP 1: ĐÃ QUÁ GIỜ KẾT THÚC CỦA CA HỌC
            // ==========================================
            if (now > endTime) {
                this.status = 'past';
                this.canJoin = false;
                this.statusText = 'Đang tải ca học tiếp theo...';

                if (this.timer) clearInterval(this.timer);
                //  CHUYỂN LỚP: Sau 3 giây, tự động F5 để tải dữ liệu lớp mới
                setTimeout(() => {
                    window.location.reload();
                }, 3000);
            }
            // ==========================================
            // TRƯỜNG HỢP 2: ĐANG TRONG GIỜ HỌC
            // ==========================================
            else if (now >= allowedJoinTime) {
                this.status = 'now';
                this.canJoin = true; // MỞ NÚT VÀO LỚP
                this.statusText = 'Lớp đang mở';
            }
            // ==========================================
            // TRƯỜNG HỢP 3: CHƯA TỚI GIỜ (Đếm ngược)
            // ==========================================
            else {
                this.status = 'upcoming';
                this.canJoin = false; // KHÓA NÚT

                // Tính khoảng cách từ Hiện tại đến Lúc được phép join (allowedJoinTime)
                const diffMs = allowedJoinTime - now;
                const diffMins = Math.ceil(diffMs / 60000); // Làm tròn lên số phút

                if (diffMins > 60) {
                    const diffHours = Math.floor(diffMins / 60);
                    const remainMins = diffMins % 60;
                    this.statusText = `Vào lớp sau ${diffHours}h ${remainMins}p`;
                } else {
                    this.statusText = `Vào lớp sau ${diffMins} phút`;
                }
            }
        }
    };
}