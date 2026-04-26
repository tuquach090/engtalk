function configTeacherEvaluate(selector, height = 300) {
    return {
        selector: selector,
        height: height,
        menubar: true,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'charmap',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'table', 'help', 'wordcount', 'directionality'
        ],
        // Đã loại bỏ image, media và file_picker_callback
        toolbar: 'undo redo | blocks fontfamily fontsize | ' +
            'bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist outdent indent | link table | ' +
            'forecolor backcolor | removeformat | code fullscreen preview',

        content_style: 'body { font-family:Inter,Helvetica,Arial,sans-serif; font-size:14px; line-height: 1.6; }',
        relative_urls: false,
        remove_script_host: false,
        convert_urls: true,

        setup: (editor) => {
            editor.on('change', () => {
                editor.save(); // Đồng bộ dữ liệu sang textarea ngay khi có thay đổi
            });
        }
    };
}