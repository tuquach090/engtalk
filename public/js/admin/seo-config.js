// public/js/admin/seo-config.js

/**
 * Khởi tạo tính năng xem trước SEO (Google Preview) và đếm ký tự
 * Yêu cầu HTML phải có các ID tương ứng:
 * - Inputs: #meta_title, #meta_description, input[name="title"], input[name="slug"]
 * - Preview Elements: #preview-title, #preview-desc, #preview-slug
 * - Counters: #title-count, #desc-count
 * - Progress Bars: #title-progress, #desc-progress
 */
const initSeoPreview = () => {
    const updateSeoPreview = () => {
        // Lấy giá trị input (Ưu tiên Meta, nếu không có thì lấy Title chính)
        const titleVal = $('#meta_title').val() || $('input[name="title"]').val() || 'Tiêu đề trang...';
        const descVal = $('#meta_description').val() || "Chưa có mô tả meta. Google sẽ tự động lấy nội dung từ bài viết để hiển thị.";
        const slugVal = $('input[name="slug"]').val() || 'duong-dan-slug';

        // Cập nhật Preview Text (Google Box)
        $('#preview-title').text(titleVal);
        $('#preview-desc').text(descVal);
        $('#preview-slug').text(slugVal);

        // --- Xử lý thanh tiến trình cho Title (Chuẩn ~60 ký tự) ---
        const titleLen = titleVal.length;
        $('#title-count').text(titleLen);
        const titlePercent = Math.min((titleLen / 60) * 100, 100);
        $('#title-progress').css('width', titlePercent + '%');

        // Logic màu sắc: >60 (Đỏ - Quá dài), 50-60 (Xanh lá - Tốt), <50 (Xanh dương - An toàn/Ngắn)
        if (titleLen > 60) $('#title-progress').removeClass('bg-blue-500 bg-green-500').addClass('bg-red-500');
        else if (titleLen > 50) $('#title-progress').removeClass('bg-blue-500 bg-red-500').addClass('bg-green-500');
        else $('#title-progress').removeClass('bg-red-500 bg-green-500').addClass('bg-blue-500');

        // --- Xử lý thanh tiến trình cho Description (Chuẩn ~160 ký tự) ---
        const descLen = descVal.length;
        $('#desc-count').text(descLen);
        const descPercent = Math.min((descLen / 160) * 100, 100);
        $('#desc-progress').css('width', descPercent + '%');

        // Logic màu sắc: >160 (Đỏ), 120-160 (Xanh lá), <120 (Xanh dương)
        if (descLen > 160) $('#desc-progress').removeClass('bg-blue-500 bg-green-500').addClass('bg-red-500');
        else if (descLen > 120) $('#desc-progress').removeClass('bg-blue-500 bg-red-500').addClass('bg-green-500');
        else $('#desc-progress').removeClass('bg-red-500 bg-green-500').addClass('bg-blue-500');
    };

    // Gắn sự kiện nhập liệu để cập nhật realtime
    $('#meta_title, #meta_description, input[name="title"], input[name="slug"]').on('input keyup paste change', updateSeoPreview);

    // Chạy ngay lần đầu để hiển thị dữ liệu có sẵn (nếu đang Edit)
    updateSeoPreview();
};