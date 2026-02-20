<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;

class UploadService
{
    /**
     * Upload avatar to laravel-filemanager directory structure
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folderName
     * @return string|null Relative path to the file
     */
    public function uploadAvatar($file, $folderName = 'photos/shares')
    {
        if (!$file || !$file->isValid()) {
            return null;
        }

        // Tạo tên file duy nhất
        $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $fileName = Str::slug($fileName) . '-' . time() . '.' . $extension;

        // Đường dẫn thư mục đích
        $destinationPath = public_path('storage/' . $folderName);

        // Tạo thư mục nếu chưa tồn tại
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        // Lưu file
        $file->move($destinationPath, $fileName);

        // Trả về đường dẫn tương đối để lưu vào DB (dạng URL đầy đủ hoặc path tương đối tuỳ config)
        // Ở đây giả sử lưu path dạng: /storage/photos/shares/filename.jpg
        return '/storage/' . $folderName . '/' . $fileName;
    }
}
