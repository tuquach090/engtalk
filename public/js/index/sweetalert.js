const swalConfig = {
    customClass: {
        popup: 'rounded-3xl shadow-xl border border-gray-100', // Bo tròn to, bóng đổ
        title: 'text-xl font-bold text-gray-900', // Font tiêu đề
        htmlContainer: 'text-sm text-gray-500', // Font nội dung
        confirmButton: 'bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-blue-200 transition transform hover:-translate-y-0.5', // Nút Primary chuẩn style
        cancelButton: 'bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-3 px-6 rounded-xl transition me-3' // Nút Cancel xám
    },
    buttonsStyling: false,// TẮT style mặc định để Tailwind
    heightAuto: false,       // Ngăn SweetAlert tự ý chỉnh chiều cao của body/html
    scrollbarPadding: false,
};

function sweetAlert(icon, title, content = null) {
    Swal.fire({
        ...swalConfig,
        icon,
        title,
        html: content ?? ''
    });
}

function confirmSweetAlert(input = {}, callback) {
    Swal.fire({
        ...swalConfig,
        icon: input.icon ?? 'question',
        title: input.title ?? '',
        html: input.content ?? '',
        showCancelButton: true,
        confirmButtonText: input.confirmButtonText ?? 'Yes',
        cancelButtonText: input.cancelButtonText ?? 'No',
        reverseButtons: true,
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            callback();
        }
    });
}