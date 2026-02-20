/**
 * Hàm hiển thị Toastify chuẩn style hệ thống
 * @param {string} type - Loại thông báo: 'success', 'error', 'info', 'warning'
 * @param {string} message - Nội dung thông báo
 */
function showToast(type, message, callback) {
    // 1. Cấu hình màu sắc và Icon dựa trên loại thông báo
    const config = {
        success: {
            icon: '<i class="fa-solid fa-circle-check text-green-500 text-xl"></i>',
            border: 'border-green-500',
            bg: 'bg-white'
        },
        error: {
            icon: '<i class="fa-solid fa-circle-xmark text-red-500 text-xl"></i>',
            border: 'border-red-500',
            bg: 'bg-white'
        },
        warning: {
            icon: '<i class="fa-solid fa-triangle-exclamation text-yellow-500 text-xl"></i>',
            border: 'border-yellow-500',
            bg: 'bg-white'
        },
        info: {
            icon: '<i class="fa-solid fa-circle-info text-blue-500 text-xl"></i>',
            border: 'border-blue-500',
            bg: 'bg-white'
        }
    };

    // Lấy style tương ứng, mặc định là info nếu không khớp
    const style = config[type] || config.info;

    // 2. Gọi Toastify
    Toastify({
        // Render nội dung HTML với Tailwind Classes
        text: `
            <div class="flex items-center gap-3 px-4 py-3 rounded-2xl shadow-lg shadow-gray-200 border-l-4 ${style.border} ${style.bg} min-w-[300px]">
                <div class="flex-shrink-0">
                    ${style.icon}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800">${message}</p>
                </div>
            </div>
        `,
        duration: 3000,
        destination: null,
        newWindow: true,
        close: false,
        gravity: "bottom",
        position: "right",
        stopOnFocus: true,
        escapeMarkup: false, // Quan trọng: Cho phép render HTML (để hiện icon)
        onClick: callback,

        // Style nền trong suốt để div bên trong tự lo hiển thị
        style: {
            background: "transparent",
            boxShadow: "none",
        }
    }).showToast();
}