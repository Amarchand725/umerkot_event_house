<?php

namespace App\Modules\Gallery\Repositories\Eloquent;

use App\Repositories\Eloquent\BaseRepository;
use App\Modules\Gallery\Repositories\Contracts\GalleryContract;
use App\Modules\Gallery\Models\Gallery;
use App\Helpers\FileUploader;
use Illuminate\Database\Eloquent\Model;

class GalleryRepository extends BaseRepository implements GalleryContract
{
    public function __construct(Gallery $model)
    {
        parent::__construct($model);
    }

    public function storeModel(array $payload): Model
    {
        $model = $this->model->make();
        $model->toFill($payload, ['attachments']);
        $model->save();

        if (isset($payload['attachments'])) {
            foreach ($payload['attachments'] as $attachment) {
                if ($attachment instanceof \Illuminate\Http\UploadedFile) {
                    $this->attachUpload($model, $attachment);
                }
            }
        }

        return $model;
    }

    public function updateModel(Model $model, array $payload): Model
    {
        // Update model information
        $model->toFill($payload, ['attachments']);
        $model->save();

        // Upload multiple attachments
        if (!empty($payload['attachments'])) {
            foreach ($payload['attachments'] as $attachment) {
                if ($attachment instanceof \Illuminate\Http\UploadedFile) {
                    $this->attachUpload($model, $attachment);
                }
            }
        }

        return $model->refresh();
    }

    private function attachUpload(Gallery $gallery, \Illuminate\Http\UploadedFile $file): void
    {
        $attachment = FileUploader::uploadFile($file, $gallery, 'galleries', size: 64);

        // FileUploader may return a same-hash record that belongs to another
        // model. Give this gallery its own attachment row so the morphMany
        // relation always includes every selected image.
        if (
            (int) $attachment->model_id !== (int) $gallery->id
            || $attachment->model_type !== $gallery->getMorphClass()
        ) {
            $attachment = $attachment->replicate(['ulid']);
            $attachment->model_id = $gallery->id;
            $attachment->model_type = $gallery->getMorphClass();
            $attachment->author_id = auth()->id();
            $attachment->save();
        }
    }
}
