<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

trait FileManager
{
    public function saveFile($file, string $folder_path, $userId = null){
        $random = Str::random(10);
        $filename = ($userId ? $userId . '_' : '') . $random . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($folder_path, $filename, 'public');
        // Return full URL
        return asset('storage/' . $path);
    }

    public function deleteFile($path){
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function replaceFile($oldFilePath, $newFile, string $folder_path, $userId = null){
        if ($oldFilePath) {
            // Remove only the path after storage/ if it's a URL
            $relativePath = str_replace(asset('storage/'), '', $oldFilePath);
            $this->deleteFile($relativePath);
        }
        return $this->saveFile($newFile, $folder_path, $userId);
    }


}

