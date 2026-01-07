<?php

namespace Pakura\Lfm\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class LiteLfmController extends Controller
{
    public function index(Request $request)
    {
        $disk = $request->has('disk') ? $request->disk : config('lite-lfm.default_disk');
        $defaultPath = $request->has('path') ? $request->path : config('lite-lfm.default_path');
        $data['items'] = $this->getDirectoryTree($defaultPath, $disk);
        $data['files'] = $this->getFilesFromDir($defaultPath, $disk);

        return view('lfm::index', $data);
    }

    private function getDirectoryTree(string $dir = '/', string $disk = null): array
    {
        $disk = $disk ?? config('lite-lfm.default_disk');
        $directories = Storage::disk($disk)->directories($dir);
        $directoryTree = [];

        foreach ($directories as $directory) {
            $nameSegments = explode('/', $directory);
            $directoryTree[] = [
                'name' => end($nameSegments),
                'path' => $directory,
                'files' => $this->getFilesFromDir($directory, $disk),
            ];
        }

        return $directoryTree;
    }

    private function getFilesFromDir(string $dir, string $disk = null): array
    {
        $disk = $disk ?? config('lite-lfm.default_disk');
        $items = Storage::disk($disk)->files($dir);

        $files = [];

        foreach ($items as $item) {
            $files[] = [
                'name' => basename($item),
                'path' => $item,
                'capacity' => Storage::disk($disk)->fileSize($item) / 1024,
                'extension' => pathinfo($item, PATHINFO_EXTENSION),
            ];
        }

        return $files;
    }
}
