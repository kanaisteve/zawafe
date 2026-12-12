<?php

namespace App\Services;

use Intervention\Image\Facades\Image;
use Illuminate\Http\UploadedFile;

/*
|--------------------------------------------------------------------------
| Image Service Class
|--------------------------------------------------------------------------
|
| The Image Service Class handles all image-related operations such as uploading images,
| resizing images, compressing images, cropping images, etc. using the Intervention Image.
|
*/

class ImageService
{
    /**
     * 1.1 Upload, Resize and save an image.
     *
     * @param UploadedFile $file
     * @param string $folder or $path
     * @param string $fileName
     * @return string
     */
    public function upload(UploadedFile $file, string $folder = 'images', int $width = null, int $height = null)
    {
		$fileName = $this->generateFileName($file);

        $image = Image::make($file);

        if ($width && $height) {
            $image->fit($width, $height);
        }

        // $directory = storage_path('app/public/' . $folder . '/'); // storage/app/public/
        $directory = public_path('uploads/' . $folder . '/'); // public/uploads/images

        // check if directory exists and create it if it doesn't.
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $filePath = $directory . $fileName;
        $image->save($filePath);

        // setting file permission for saved image to '777'
        chmod($filePath, 0777);

        // return $filePath;
        return $fileName;
    }

    /**
     * 2.1 Upload an Image and return the file path
     *
     * @param UploadedFile $file
     * @param string $folder
     * @param string|null $fileName
     * @return string|null
     */
    public function uploadImage(UploadedFile $file, string $folder = 'images', ?string $filename = null): ?string
    {
        $fileName = $filename ?? $this->generateFileName($file);
        $image = Image::make($file);

        //$this->createDirectoryIfNotExists($folder);
        $filePath = $image->save(storage_path("app/public/$folder/$fileName"));

        //return "storage/$folder/$fileName";
        return $filePath;
    }

    /**
     * 3.1 Resize an image.
     *
     * @param string $filePath
     * @param int $width
     * @param int|null $height
     * @return bool
     */
    public function resize(string $filePath, int $width, int $height = null): bool 
    {
        $image = Image::make(storage_path('app/public/' . $filePath));

        $image->resize($width, $height, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        // $pathinfo = pathinfo($path);
        // $resized_path = $pathinfo['dirname'] . '/' . $pathinfo['filename'] . '_resized.' . $pathinfo['extension'];
        $image->save(storage_path('app/public/' . $filePath));

        //return $image->save($resized_path) ? $resized_path : null;
        return true;
    }

    /**
     * 4.1 Compress an image file.
     *
     * @param string $filePath
     * @param int $quality
     * @return bool
     */
    public function compress(string $filePath, int $quality = 75): bool
    {
        $filePath = storage_path('app/public/' . $filePath);
        $image = Image::make($filePath);

        // $image->save($filePath, $quality);
		// $image->encode($image->extension, $quality);
        $image->encode('jpg', $quality);

        // $pathinfo = pathinfo($path);
        // $compressed_path = $pathinfo['dirname'] . '/' . $pathinfo['filename'] . '_compressed.' . $pathinfo['extension'];
        $image->save($filePath);

        // return $image->save($compressed_path) ? $compressed_path : null;
        return true;
    }

    /**
     * 5.1 Crop image and save to the given path
     *
     * @param string $filePath
     * @param int $width
     * @param int $height
     * @param int $x
     * @param int $y
     * @return bool
     */
    public function crop(string $filePath, int $width, int $height, int $x, int $y): bool
    {
        $filePath = storage_path('app/public/' . $filePath);
        $image = Image::make($filePath);
        $image->crop($width, $height, $x, $y);

        // $pathinfo = pathinfo($path);
        // $cropped_path = $pathinfo['dirname'] . '/' . $pathinfo['filename'] . '_cropped.' . $pathinfo['extension'];
        $image->save($filePath);

        // return $image->save($cropped_path) ? $cropped_path : null;
        return true;
    }

    /**
     * Generate a filename for an uploaded image
     *
     * @param UploadedFile $file
     * @return string
     */
    protected function generateFileName(UploadedFile $file): string 
    {
        $name = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $fileName =  pathinfo($name, PATHINFO_FILENAME) . '-' . time() . '.' . $extension;

        return $fileName;
    }
}