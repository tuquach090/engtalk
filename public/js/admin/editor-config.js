// public/js/admin/editor-config.js

function configTinymce(selector, height = 500) {
    return {
        selector: selector,
        height: height,
        menubar: true,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount', 'directionality'
        ],
        toolbar: 'undo redo | blocks fontfamily fontsize | ' +
            'bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist outdent indent | link image media table | ' +
            'forecolor backcolor | removeformat | code fullscreen preview',

        // Cấu hình LFM (Laravel File Manager)
        file_picker_callback: (callback, value, meta) => {
            const x = window.innerWidth || document.documentElement.clientWidth || document
                .getElementsByTagName('body')[0].clientWidth;
            const y = window.innerHeight || document.documentElement.clientHeight || document
                .getElementsByTagName('body')[0].clientHeight;

            let type = 'image';
            if (meta.filetype === 'media') {
                type = 'media';
            }

            const cmsURL = '/laravel-filemanager?editor=tinymce5&type=' + type;

            tinymce.activeEditor.windowManager.openUrl({
                url: cmsURL,
                title: 'File Manager',
                width: x * 0.8,
                height: y * 0.8,
                onMessage: (api, message) => {
                    callback(message.content);
                }
            });
        },

        content_style: 'body { font-family:Inter,Helvetica,Arial,sans-serif; font-size:16px; line-height: 1.6; }',
        relative_urls: false,
        remove_script_host: false,
        convert_urls: true,

        setup: (editor) => {
            editor.on('change', () => {
                editor.save();
            });
        }
    };

}

