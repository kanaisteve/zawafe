<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\DocumentCategory;
use App\Models\Company;
use App\Models\Folder;
use App\Models\Document;
use Carbon\Carbon;
use Auth;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.documents.index')
            ->with('companies', Company::all())
            ->with('folders', Folder::all())
            ->with('document_categories', DocumentCategory::all())
            ->with('documents', Document::latest()->get());
    }

    /**
     * Display a listing of the resources in a grid layout.
     */
    public function grid()
    {
        return view('admin.documents.files')
            ->with('companies', Company::all())
            ->with('folders', Folder::all())
            ->with('document_categories', DocumentCategory::all())
            ->with('documents', Document::latest()->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // 'document_type_id' => 'nullable|string',
            // 'folder_id' => 'nullable|string',
            // 'document_type' => 'nullable|required|string|max:255', // e.g., Invoice, Report
            // 'folder' => 'nullable|string|max:255', // Optional folder categorization
            'title' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'folder_id' => 'required|string',
            // 'description' => 'required',
            'file' => 'required|file|mimes:pdf,docx|max:2048', // Allow specific file types
            // 'file' => 'required|mimes:pdf,docx,jpeg,png|max:2048', 
        ]);

        // Store the uploaded file
        $file = $request->file('file');
        $filename = Str::slug($request->title, '-') . '.' . $file->getClientOriginalExtension();
        // $filePath = $file->store('documents', 'public');

        $filePath = $file->storeAs('documents', $filename, 'public');

        // get file size
        /**
         * To convert and store the file size in MBs or KBs:
         *   1 KB = 1024 bytes
         *   1 MB = 1024 KB = 1024 * 1024 bytes
         */
        $fileSizeInBytes = $file->getSize(); // Get the file size in bytes

        if ($fileSizeInBytes >= 1048576) { // 1 MB = 1048576 bytes
            $fileSize = number_format($fileSizeInBytes / 1048576, 1) . ' MB'; // Convert to MB and format to 2 decimal places
        } else {
            $fileSize = number_format($fileSizeInBytes / 1024, 1) . ' KB'; // Convert to KB and format to 2 decimal places
        }

        Document::create([
            'title' => $request->title,
            // 'document_category_id' => $request->document_category_id,
            // 'shelf_reference' => $request->shelf_reference,
            // 'description' => $request->description,
            // 'abstract' => $request->abstract,
            // 'edition' => $request->edition,
            // 'cover_photo' => $request->cover_photo,
            'filename' => $filename,
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'file_type' => $file->getClientOriginalExtension(),
            'uploaded_by' => Auth::id(), // Get the authenticated user's ID
            'company_id' => $request->company_id,
            'folder_id' => $request->folder_id,
            // 'user_id' => Auth::id(),
        ]);

        $notification = array(
            'message' => 'Document added successfully',
            'type' => 'success',
        );

        // Session::flash('success', 'Document added successfully');
        // return redirect()->route('admin.documents.index');
        return redirect()->route('admin.documents.index')->with($notification);
    }

    // Document download function
    public function download($id)
    {
        $document = Document::findOrFail($id);
        $document->incrementDownloadCount();

        // Return the file to be downloaded
        return Storage::disk('public')->download($document->file_path);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        if ($request->file('logo')) {

            $file = Document::findOrFail($id)->path;

            // Check if the old file path exists
            if (is_string($file->path) && file_exists(public_path($file->path))) {
                unlink(public_path($file->path));
            }

            $filename = Str::slug($request->title, '-') . '.' . $file->getClientOriginalExtension();
            // $filePath = $file->store('documents', 'public');

            $filePath = $file->storeAs('documents', $filename, 'public');

            // get file size
            /**
             * To convert and store the file size in MBs or KBs:
             *   1 KB = 1024 bytes
             *   1 MB = 1024 KB = 1024 * 1024 bytes
             */
            $fileSizeInBytes = $file->getSize(); // Get the file size in bytes

            if ($fileSizeInBytes >= 1048576) { // 1 MB = 1048576 bytes
                $fileSize = number_format($fileSizeInBytes / 1048576, 1) . ' MB'; // Convert to MB and format to 2 decimal places
            } else {
                $fileSize = number_format($fileSizeInBytes / 1024, 1) . ' KB'; // Convert to KB and format to 2 decimal places
            }

            Document::findOrFail($id)->update([
                'title' => $request->title,
                'company_id' => $request->company_id,
                'folder_id' => $request->folder_id,
                // 'document_category_id' => $request->document_category_id,
                // 'shelf_reference' => $request->shelf_reference,
                // 'description' => $request->description,
                // 'abstract' => $request->abstract,
                // 'edition' => $request->edition,
                // 'cover_photo' => $request->cover_photo,
                'file_path' => $filePath,
                'file_size' => $fileSize,
                'file_type' => $file->getClientOriginalExtension(),
                'updated_by' => Auth::id(), // Get the authenticated user's ID
            ]);

            $notification = array(
                'message' => 'Document details updated with new file upload successfully',
                'type' => 'success',
            );

            return redirect()->route('admin.documents.index')->with($notification);
        } else {

            Document::findOrFail($id)->update([
                'title' => $request->title,
                'company_id' => $request->company_id,
                'folder_id' => $request->folder_id,
                // 'document_category_id' => $request->document_category_id,
                // 'shelf_reference' => $request->shelf_reference,
                // 'description' => $request->description,
                // 'abstract' => $request->abstract,
                // 'edition' => $request->edition,
                // 'cover_photo' => $request->cover_photo,
                // 'update_date' => Carbon::now(),
                'updated_by' => Auth::id(), // Get the authenticated user's ID
            ]);

            $notification = array(
                'message' => 'Document details updated successfully',
                'type' => 'success',
            );

            return redirect()->route('admin.documents.index')->with($notification);
        }
    }

    public function trash($id)
    {
        // dd($company);
        $document = Document::where('id', $id)->first();
        $file_path = $document->file_path;

        // Check if the old file path exists
        // if (File::exists(public_path($file_path))) {
        //     File::delete(public_path($file_path));
        // }

        // Check if the $file_path is a string and if the file exists before attempting to delete
        // if (is_string($file_path) && file_exists(public_path($file_path))) {
        //     unlink(public_path($file_path));
        // }

        $document->delete();

        $notification = array(
            'message' => 'Document has been trashed',
            'alert-type' => 'danger'
        );

        return redirect()->back()->with($notification);
    }

    public function trashed()
    {
        $documents = Document::onlyTrashed()->get();

        return view('admin.documents.trashed')
            ->with('companies', Company::all())
            ->with('folders', Folder::all())
            ->with('document_categories', DocumentCategory::all())
            ->with('documents', $documents);
    }

    public function restore($id)
    {
        $document = Document::withTrashed()->where('id', $id)->first();
        $document->restore();

        $notification = array(
            'message' => 'Document restored successfully',
            'type' => 'success',
        );

        // Session::flash('success', 'Document restored successfully.');
        return redirect()->back()->with($notification);
        // return redirect()->route('documents.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $document = Document::withTrashed()->where('id', $id)->first();
        $file_path = $document->file_path;
        // dd($document);

        // Check if the old file path exists
        // if (File::exists(public_path($file_path))) {
        //     File::delete(public_path($file_path));
        // }

        // Check if the $file_path is a string and if the file exists before attempting to delete
        if (is_string($file_path) && file_exists(public_path($file_path))) {
            unlink(public_path($file_path));
        }

        $document->forceDelete();
        // Session::flash('success', 'Document deleted permanently.');
        // return redirect()->back();

        $notification = array(
            'message' => 'Document deleted permanently',
            'alert-type' => 'danger'
        );

        return redirect()->back()->with($notification);
    }

    // Mark document as a favorite or "star" it.
    public function star($id)
    {
        $document = Document::findOrFail($id);
        $document->starred = !$document->starred; // Toggle star status
        $document->save();

        return redirect()->back()->with('success', 'Document starred status updated.');
    }

    // Share the document with other users by specifying their user IDs
    public function share(Request $request, $id)
    {
        $request->validate([
            'shared_with' => 'required|array', // Accept an array of user IDs
            'shared_with.*' => 'exists:users,id', // Ensure all user IDs exist
        ]);

        $document = Document::findOrFail($id);
        $document->shared_with = json_encode($request->shared_with); // Store user IDs as JSON
        $document->save();

        return redirect()->back()->with('success', 'Document shared successfully.');
    }

    public function markAsPublished($id)
    {
        $document = Document::find($id);
        $document->status = 'published';
        $document->update();

        Session::flash('success', 'Document status changed successfully.');
        return redirect()->back();
    }

    public function markAsDraft($id)
    {
        $document = Document::find($id);
        $document->status = 'draft';
        $document->update();

        Session::flash('success', 'Document status changed successfully.');
        return redirect()->back();
    }

    // Like Document
    public function likeRecord($id)
    {
        // check if user already liked the document or not
        $user = Auth::user();
        $likedDocument = $user->likes()->where('document_id', $id)->count();

        if ($likedDocument == 0) {
            $user->likes()->attach($id);
        } else {
            $user->likes()->detach($id);
        }

        Session::flash('success', 'Document like successfully.');
        return redirect()->back();
    }

    // Liked documents
    public function likedDocuments()
    {
        return view('user.favorites.index');
    }

    public function likedByUsers(string $id)
    {
        $document = Document::findOrFail($id);
        return view('admin.documents.liked_by_users', compact('document'));
    }
}
