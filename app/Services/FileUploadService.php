<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Str;

/*
|--------------------------------------------------------------------------
| File Upload Service Class
|--------------------------------------------------------------------------
|
| The Image Service Class handles all file-related operations such as uploading files,
| renaming files, deleting files, validating files, generating a unique filename etc. 
| using the built-in storage methods.
|
*/

class FileUploadService
{
	protected $disk;
    protected $directory;
    protected $allowedExtensions;
    protected $maxFileSize;

    public function __construct($disk = 'public', $directory = 'uploads', $allowedExtensions = [], $maxFileSize = 2048)
    {
        $this->disk = $disk;
        $this->directory = $directory;
        $this->allowedExtensions = $allowedExtensions;
        $this->maxFileSize = $maxFileSize;
    }

	/**
     * 1. Upload a file to storage.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string|null $filename
     * @param string|null $disk
     * @return string|null
     */
    public function upload(UploadedFile $file, string $directory = 'uploads', string $disk = 'public')
    {
        // Ensure that the file is valid
        $this->validate($file);

        // Generate a unique filename
        $fileName = $this->generateFileName($file);
        
		// Store the file on the disk
		$filePath = $file->storeAs($directory, $fileName, $disk);
        //$filePath = $file->storeAs($this->directory, $filename, $this->disk);

		// return Storage::url($filePath) // returns public URL of the stored file using Laravel's Strage facade
		// return $filePath ?: false;
		return $filePath ?? null;
    }

	/**
     * 2. Upload a file to storage.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string|null $filename
     * @param string|null $disk
     * @return string
     */
    public function uploadFile(UploadedFile $file, string $directory, ?string $filename = null, ?string $disk = null): string
    {
        $filename = $filename ?? $file->getClientOriginalName();

        $path = $file->storeAs($directory, $filename, $disk);

        return $path;
    }

    /**
     * 3. Rename a file.
     *
     * @param  string  $oldPath
     * @param  string  $newName
     * @return string|false
     */
    public function rename($oldFilePath, $newFileName)
    {
        $extension = pathinfo($oldFilePath, PATHINFO_EXTENSION);
        $newFilePath = str_replace(basename($oldFilePath), $newFileName.'.'.$extension, $oldFilePath);

        return Storage::move($oldFilePath, $newFilePath) ? $newFilePath : false;
    }

	/**
     * 4. Delete a file from storage.
     *
     * @param string $path
     * @param string|null $disk
     * @return bool
     */
    public function deleteFile(string $path, ?string $disk = null): bool
    {
        return Storage::disk($disk)->delete($path);
    }

    /**
     * 5. Validate file
     *
     * @param UploadedFile $file
     * @param array $allowedExtensions = []
     * @param int $maxFileSize = 2048
     * @return string
     */
	protected function validate(UploadedFile $file, $allowedExtensions = [], $maxFileSize = 2048)
    {
        // Check if the file is too large
        if ($file->getSize() > ($maxFileSize * 1024)) {
            throw new \Exception('File size is too large');
        }

        // Check if the file has an allowed extension
        if (!empty($allowedExtensions) && !in_array($file->getClientOriginalExtension(), $allowedExtensions)) {
            throw new \Exception('File type is not allowed');
        }
    }


	//protected function generateFilename(UploadedFile $file)
    //{
    //    return time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
    //}

    /**
     * 6. Generate a filename for an uploaded image
     *
     * @param UploadedFile $file
     * @return string
     */
    protected function generateFileName(UploadedFile $file): string 
    {
        /* return time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        ** uniqid() . '.' . $file->getClientOriginalExtension();
        ** hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
        ** return Str::random(40) . '.' . $file->getClientOriginalExtension();
        */

        $name = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $fileName = uniqid() . '_' . $name . '.' . $extension;

        return $fileName;
    }
}