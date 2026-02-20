$('#title').on('keyup', function () {
    let title = $(this).val();
    let slug = generateSlug(title);
    $('#slug').val(slug);
    $('#preview-title').text(title || 'Tiêu đề bài viết...');
    $('#preview-slug').text(slug || 'duong-dan');
});

function generateSlug(str) {
    return str.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "")
        .replace(/[đĐ]/g, "d").replace(/([^0-9a-z-\s])/g, "")
        .replace(/(\s+)/g, "-").replace(/^-+|-+$/g, "");
}


function initLfmButton(buttonId, type = 'image') {
    const button = document.getElementById(buttonId);

    if (button) {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            let route_prefix = '/laravel-filemanager';
            let target_input = document.getElementById(button.getAttribute('data-input'));
            let target_preview = document.getElementById(button.getAttribute('data-preview'));

            window.open(route_prefix + '?type=' + (type || 'file'), 'FileManager', 'width=900,height=600');

            window.SetUrl = function (items) {
                let file_path = items.map(function (item) {
                    return item.url;
                }).join(',');

                if (target_input) {
                    target_input.value = file_path;
                    target_input.dispatchEvent(new Event('input'));
                }

                if (target_preview) {
                    target_preview.src = file_path;
                }
            };
        });
    }
}