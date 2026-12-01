<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class Upload
{
    /** Simpan file ke public/uploads/{folder} dan kembalikan path relatif (untuk asset()). */
    public static function simpan(UploadedFile $file, string $folder): string
    {
        $dir = public_path('uploads/'.$folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $nama = Str::random(32).'.'.strtolower($file->extension() ?: $file->getClientOriginalExtension());
        $file->move($dir, $nama);

        return 'uploads/'.$folder.'/'.$nama;
    }

    public static function hapus(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $full = public_path($path);
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}
