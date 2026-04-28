<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Http\Resources\FileResource;

use App\Http\Requests\AddToFavouritesRequest;
use App\Http\Requests\FilesActionRequest;
use App\Http\Requests\ShareFilesRequest;
use App\Http\Requests\StoreFileRequest;
use App\Http\Requests\StoreFolderRequest;
use App\Http\Requests\TrashFilesRequest;
use App\Http\Requests\UpdateFileDescriptionRequest;

use App\Models\File;
use App\Models\User;

class DriveFileController extends Controller
{
    public function index(Request $request, string $folder = null)
    {
         $search = $request->get('search');

        if ($folder) {
            $folder = File::query()
                ->where('created_by', Auth::id())
                ->where('path', $folder)
                ->firstOrFail();
        }
        if (!$folder) {
            $folder = $this->getRoot();
        }

        $favourites = (int)$request->get('favourites');

        $query = File::query()
            ->select('files.*')
            
            ->where('created_by', Auth::id())
            ->where('_lft', '!=', 1)
            ->orderBy('is_folder', 'desc')
            ->orderBy('files.created_at', 'desc')
            ->orderBy('files.id', 'desc');

        // if ($search) {
        //     $query->where('name', 'like', "%$search%");
        // } else {
        //     $query->where('parent_id', $folder->id);
        // }

        // if ($favourites === 1) {
        //     $query->join('starred_files', 'starred_files.file_id', '=', 'files.id')
        //         ->where('starred_files.user_id', Auth::id());
        // }

        $files = $query->paginate(10);

        $files = FileResource::collection($files);

        if ($request->wantsJson()) {
            return $files;
        }

        $ancestors = FileResource::collection([...$folder->ancestors, $folder]);

        $folder = new FileResource($folder);

        return view('drivefiles.MyFiles', compact('files', 'folder', 'ancestors'));
    }

    private function getRoot()
    {
        return File::query()->whereIsRoot()->where('created_by', Auth::id())->firstOrFail();
    }

        // create folder
    public function createFolder(StoreFolderRequest $request)
{
    try {
        // Get data whether it's JSON or form data
        $data = $request->isJson() ? $request->json()->all() : $request->all();
        
        // Or simpler:
        $name = $request->input('name');
        $parentId = $request->input('parent_id');
        
        Log::info('Creating folder with data:', $data);
        
        // Get parent folder
        if ($parentId) {
            $parent = File::findOrFail($parentId);
        } else {
            $parent = $this->getRoot();
        }

        $file = new File();
        $file->is_folder = 1;
        $file->name = $name;
        $file->created_by = auth()->id();
        
        $parent->appendNode($file);
        
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Folder created successfully',
                'folder' => $file
            ]);
        }
        
        return redirect()->back()->with('success', 'Folder created successfully');
        
    } catch (\Exception $e) {
        Log::error('Folder creation error: ' . $e->getMessage());
        
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()->with('error', $e->getMessage());
    }
}
}
