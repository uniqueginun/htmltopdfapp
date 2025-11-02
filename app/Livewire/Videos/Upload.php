<?php

namespace App\Livewire\Videos;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Livewire\Component;
use Pion\Laravel\ChunkUpload\Handler\HandlerFactory;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;

class Upload extends Component
{
    public function handleChunkCompleted($path, $name)
    {
        $file = storage_path("app/private/chunks/{$path}");

        $uploadedFile = new UploadedFile($file, $name);

        auth()->user()->videos()->create([
            'filename' => $uploadedFile->getClientOriginalName(),
            'filepath' => $uploadedFile->store(Video::UPLOAD_PATH)
        ]);

        $this->dispatch('saved');
    }

    public function handleUpload(Request $request)
    {
        $receiver = new FileReceiver(
            UploadedFile::fake()->createWithContent('file', $request->getContent()),
            $request,
            HandlerFactory::classFromRequest($request)
        );

        $save = $receiver->receive();

        if ($save->isFinished()) {
            // save the file and return any response you need, current example uses `move` function. If you are
            // not using move, you need to manually delete the file by unlink($save->getFile()->getPathname())
            // return $this->saveFile($save->getFile());

            return response()->json([
                "path" => $save->getFile()->getFilename(),
                "name" => $save->getFile()->getClientOriginalName(),
                'done' => true
            ]);
        }

        $handler = $save->handler();

        return response()->json([
            'path' => null,
            'done' => false
        ]);
    }

    public function render()
    {
        return view('livewire.videos.upload');
    }
}
