<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use ZipArchive;

class SubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::where('user_id', Auth::id())
            ->with(['category'])
            ->latest()
            ->paginate(10);

        return view('author.submissions.index', compact('submissions'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        $isAuthor = true;
        
        return view('author.submissions.create', compact('categories', 'isAuthor'));
    }

    public function submitDraft(Request $request, Submission $submission)
    {
        // Ensure the submission belongs to the current user and is a draft
        if ($submission->user_id !== Auth::id() || !$submission->isDraft()) {
            abort(403);
        }

        // Validate the current draft data to ensure it's ready for submission
        $errors = [];
        
        // Check required fields from the existing submission
        if (empty($submission->title)) {
            $errors[] = 'Title is required for submission.';
        }
        
        if (empty($submission->abstract)) {
            $errors[] = 'Abstract is required for submission.';
        }
        
        if (empty($submission->category_id)) {
            $errors[] = 'Category selection is required for submission.';
        }
        
        if (empty($submission->manuscript_file)) {
            $errors[] = 'Manuscript file is required for submission.';
        }
        
        // If there are validation errors, return them
        if (!empty($errors)) {
            return redirect()->back()
                ->withErrors(['submission' => $errors])
                ->with('error', 'Please complete all required fields before submitting.');
        }

        // Optional: Allow updating fields during submission if provided
        $updateData = [];
        
        if ($request->filled('title')) {
            $request->validate(['title' => 'string|max:255']);
            $updateData['title'] = $request->title;
        }
        
        if ($request->filled('abstract')) {
            $request->validate(['abstract' => 'string|max:10000']);
            $updateData['abstract'] = $request->abstract;
        }
        
        if ($request->filled('keywords')) {
            $request->validate(['keywords' => 'string|max:1000']);
            $updateData['keywords'] = $request->keywords;
        }
        
        if ($request->filled('category_id')) {
            $request->validate(['category_id' => 'exists:categories,id']);
            $updateData['category_id'] = $request->category_id;
        }
        
        if ($request->filled('cover_letter')) {
            $request->validate(['cover_letter' => 'string|max:5000']);
            $updateData['cover_letter'] = $request->cover_letter;
        }
        
        if ($request->filled('authors_list')) {
            $request->validate(['authors_list' => 'string|max:2000']);
            $updateData['authors_list'] = $request->authors_list;
        }
        
        // Handle file uploads if new files are provided
        if ($request->hasFile('manuscript_file')) {
            $request->validate(['manuscript_file' => 'file|mimes:pdf,doc,docx|max:10240']);
            
            // Delete old file if exists
            if ($submission->manuscript_file) {
                Storage::disk('public')->delete($submission->manuscript_file);
            }
            
            $manuscriptPath = $request->file('manuscript_file')->store('manuscripts', 'public');
            $updateData['manuscript_file'] = $manuscriptPath;
        }

        if ($request->hasFile('supplementary_files')) {
            $request->validate(['supplementary_files' => 'file|mimes:zip,rar|max:10240']);
            
            // Delete old file if exists
            if ($submission->supplementary_files) {
                Storage::disk('public')->delete($submission->supplementary_files);
            }
            
            $supplementaryPath = $request->file('supplementary_files')->store('supplementary', 'public');
            $updateData['supplementary_files'] = $supplementaryPath;
        }

        // Change status to submitted and set submission date
        $updateData['status'] = 'submitted';
        $updateData['submission_date'] = now();

        $submission->update($updateData);

        // Send notifications
        $this->sendSubmissionConfirmationEmail($submission);
        $this->sendAdminSubmissionNotification($submission);

        return redirect()->route('author.submissions.index')
            ->with('success', 'Draft submitted successfully!');
    }

    public function deleteDraft(Submission $submission)
    {
        // Ensure the submission belongs to the current user and is a draft
        if ($submission->user_id !== Auth::id() || !$submission->canBeDeleted()) {
            abort(403);
        }

        // Delete associated files
        if ($submission->manuscript_file) {
            Storage::disk('public')->delete($submission->manuscript_file);
        }
        if ($submission->supplementary_files) {
            Storage::disk('public')->delete($submission->supplementary_files);
        }

        $submission->delete();

        return redirect()->route('author.submissions.index')
            ->with('success', 'Draft deleted successfully.');
    }

    public function sendSubmission(Request $request, Submission $submission)
    {
        // Ensure the submission belongs to the current user and can be submitted
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Check if submission can be sent (must be draft or submitted status)
        if (!in_array($submission->status, ['draft', 'submitted'])) {
            return redirect()->back()
                ->with('error', 'This submission cannot be sent at this stage.');
        }

        // Validate required fields for submission
        $errors = [];
        
        if (empty($submission->title)) {
            $errors[] = 'Title is required for submission.';
        }
        
        if (empty($submission->abstract)) {
            $errors[] = 'Abstract is required for submission.';
        }
        
        if (empty($submission->category_id)) {
            $errors[] = 'Category selection is required for submission.';
        }
        
        if (empty($submission->manuscript_file)) {
            $errors[] = 'Manuscript file is required for submission.';
        }
        
        // If there are validation errors, return them
        if (!empty($errors)) {
            return redirect()->back()
                ->withErrors(['submission' => $errors])
                ->with('error', 'Please complete all required fields before sending the submission.');
        }

        // Update submission status and date
        $updateData = [
            'status' => 'submitted',
            'submission_date' => now()
        ];

        // If this was a draft, also update any optional fields that might have been filled
        if ($submission->status === 'draft') {
            if ($request->filled('keywords')) {
                $request->validate(['keywords' => 'string|max:1000']);
                $updateData['keywords'] = $request->keywords;
            }
            
            if ($request->filled('cover_letter')) {
                $request->validate(['cover_letter' => 'string|max:5000']);
                $updateData['cover_letter'] = $request->cover_letter;
            }
            
            if ($request->filled('authors_list')) {
                $request->validate(['authors_list' => 'string|max:2000']);
                $updateData['authors_list'] = $request->authors_list;
            }
        }

        $submission->update($updateData);

        // Send notifications only if this was a draft being submitted for the first time
        if ($submission->getOriginal('status') === 'draft') {
            $this->sendSubmissionConfirmationEmail($submission);
            $this->sendAdminSubmissionNotification($submission);
        }

        return redirect()->route('author.submissions.index')
            ->with('success', 'Submission sent successfully!');
    }

    public function saveAsDraft(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'abstract' => 'nullable|string|max:10000',
                'keywords' => 'nullable|string|max:1000',
                'category_id' => 'nullable|exists:categories,id',
                'manuscript_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
                'cover_letter' => 'nullable|string|max:5000',
                'supplementary_files' => 'nullable|file|mimes:zip,rar|max:10240',
                'authors_list' => 'nullable|string|max:2000',
            ]);

            $data = $request->only([
                'title', 'abstract', 'keywords', 'category_id', 
                'cover_letter', 'authors_list'
            ]);
            $data['user_id'] = Auth::id();
            $data['status'] = 'draft';
            $data['submission_date'] = null; // Drafts don't have submission date
            
            // Ensure empty strings are converted to null for nullable fields
            $nullableFields = ['abstract', 'keywords', 'category_id', 'cover_letter', 'authors_list'];
            foreach ($nullableFields as $field) {
                if (isset($data[$field]) && $data[$field] === '') {
                    $data[$field] = null;
                }
            }

            // Handle file uploads
            if ($request->hasFile('manuscript_file')) {
                $manuscriptPath = $request->file('manuscript_file')->store('manuscripts', 'public');
                $data['manuscript_file'] = $manuscriptPath;
            }

            if ($request->hasFile('supplementary_files')) {
                $supplementaryPath = $request->file('supplementary_files')->store('supplementary', 'public');
                $data['supplementary_files'] = $supplementaryPath;
            }

            $submission = Submission::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Draft saved successfully!',
                'submission_id' => $submission->id
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Draft save error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving the draft: ' . $e->getMessage()
            ], 500);
        }
    }

    public function preview(Request $request)
    {
        $data = $request->all();
        
        return response()->json([
            'success' => true,
            'preview' => [
                'title' => $data['title'] ?? '',
                'abstract' => $data['abstract'] ?? '',
                'keywords' => $data['keywords'] ?? '',
                'category' => $data['category_id'] ? Category::find($data['category_id'])->name : '',
                'authors_list' => $data['authors_list'] ?? '',
                'cover_letter' => $data['cover_letter'] ?? ''
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string',
            'keywords' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'manuscript_file' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'cover_letter' => 'nullable|string',
            'supplementary_files' => 'nullable|file|mimes:zip,rar|max:10240',
            'authors_list' => 'nullable|string|max:1000',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['submission_date'] = now();
        $data['status'] = 'submitted';

        // Handle manuscript file upload
        if ($request->hasFile('manuscript_file')) {
            $manuscriptPath = $request->file('manuscript_file')->store('submissions/manuscripts', 'public');
            $data['manuscript_file'] = $manuscriptPath;
        }

        // Handle supplementary files upload
        if ($request->hasFile('supplementary_files')) {
            $supplementaryPath = $request->file('supplementary_files')->store('submissions/supplementary', 'public');
            $data['supplementary_files'] = $supplementaryPath;
        }

        $submission = Submission::create($data);

        // Save suggested reviewers if provided
        if ($request->has('suggested_reviewers') && is_array($request->suggested_reviewers)) {
            foreach ($request->suggested_reviewers as $reviewer) {
                // Only save if at least one field is filled
                if (isset($reviewer['firstname']) || isset($reviewer['lastname']) || isset($reviewer['email']) || isset($reviewer['affiliation']) || isset($reviewer['notes'])) {
                    $submission->suggestedReviewers()->create([
                        'firstname' => $reviewer['firstname'] ?? null,
                        'lastname' => $reviewer['lastname'] ?? null,
                        'email' => $reviewer['email'] ?? null,
                        'affiliation' => $reviewer['affiliation'] ?? null,
                        'notes' => $reviewer['notes'] ?? null,
                    ]);
                }
            }
        }

        // Send confirmation email to the author
        $this->sendSubmissionConfirmationEmail($submission);

        // Notify all admin users about the new submission
        $this->sendAdminSubmissionNotification($submission);

        return redirect()->route('author.submissions.index')
            ->with('success', 'Submission created successfully.');
    }

    public function show(Submission $submission)
    {
        // Ensure the author can only view their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $submission->load(['category', 'user', 'suggestedReviewers']);
        
        // Get timeline events and available actions
        $timelineEvents = $submission->getTimelineEvents();
        $availableActions = $submission->getAvailableActions();
        $statusBadge = $submission->getStatusBadge();
        
        return view('author.submissions.show', compact('submission', 'timelineEvents', 'availableActions', 'statusBadge'));
    }

    public function edit(Submission $submission)
    {
        // Ensure the author can only edit their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Check if submission can be edited
        if (!$submission->canBeEdited()) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'This submission cannot be edited at this stage.');
        }

        $categories = Category::active()->get();
        
        return view('author.submissions.edit', compact('submission', 'categories'));
    }

    public function update(Request $request, Submission $submission)
    {
        // Ensure the author can only update their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Check if submission can be edited
        if (!$submission->canBeEdited()) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'This submission cannot be edited at this stage.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string',
            'keywords' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'manuscript_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'cover_letter' => 'nullable|string',
            'supplementary_files' => 'nullable|file|mimes:zip,rar|max:10240',
            'authors_list' => 'nullable|string|max:1000',
        ]);

        $data = $request->except(['manuscript_file', 'supplementary_files']);

        // Handle manuscript file upload
        if ($request->hasFile('manuscript_file')) {
            // Delete old file if exists
            if ($submission->manuscript_file) {
                Storage::disk('public')->delete($submission->manuscript_file);
            }
            
            $manuscriptPath = $request->file('manuscript_file')->store('submissions/manuscripts', 'public');
            $data['manuscript_file'] = $manuscriptPath;
        }

        // Handle supplementary files upload
        if ($request->hasFile('supplementary_files')) {
            // Delete old file if exists
            if ($submission->supplementary_files) {
                Storage::disk('public')->delete($submission->supplementary_files);
            }
            
            $supplementaryPath = $request->file('supplementary_files')->store('submissions/supplementary', 'public');
            $data['supplementary_files'] = $supplementaryPath;
        }

        $submission->update($data);

        // Handle suggested reviewers update
        if ($request->has('suggested_reviewers') && is_array($request->suggested_reviewers)) {
            $existingIds = $submission->suggestedReviewers->pluck('id')->toArray();
            $requestIds = [];
            foreach ($request->suggested_reviewers as $idx => $reviewer) {
                $reviewerId = $reviewer['id'] ?? null;
                // Only save if at least one field is filled
                $hasData = isset($reviewer['firstname']) || isset($reviewer['lastname']) || isset($reviewer['email']) || isset($reviewer['affiliation']) || isset($reviewer['notes']);
                if ($reviewerId && $hasData) {
                    // Update existing
                    $submission->suggestedReviewers()->where('id', $reviewerId)->update([
                        'firstname' => $reviewer['firstname'] ?? null,
                        'lastname' => $reviewer['lastname'] ?? null,
                        'email' => $reviewer['email'] ?? null,
                        'affiliation' => $reviewer['affiliation'] ?? null,
                        'notes' => $reviewer['notes'] ?? null,
                    ]);
                    $requestIds[] = $reviewerId;
                } elseif (!$reviewerId && $hasData) {
                    // New reviewer
                    $new = $submission->suggestedReviewers()->create([
                        'firstname' => $reviewer['firstname'] ?? null,
                        'lastname' => $reviewer['lastname'] ?? null,
                        'email' => $reviewer['email'] ?? null,
                        'affiliation' => $reviewer['affiliation'] ?? null,
                        'notes' => $reviewer['notes'] ?? null,
                    ]);
                    $requestIds[] = $new->id;
                }
            }
            // Delete reviewers not present in request
            $toDelete = array_diff($existingIds, $requestIds);
            if (!empty($toDelete)) {
                $submission->suggestedReviewers()->whereIn('id', $toDelete)->delete();
            }
        } else {
            // If no reviewers sent, delete all
            $submission->suggestedReviewers()->delete();
        }

        return redirect()->route('author.submissions.show', $submission)
            ->with('success', 'Submission updated successfully.');
    }

    public function revise(Submission $submission)
    {
        // Ensure the author can only revise their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Check if submission can be revised
        if (!$submission->canBeRevised()) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'This submission cannot be revised at this stage.');
        }

        $categories = Category::active()->get();
        
        return view('author.submissions.revise', compact('submission', 'categories'));
    }

    public function submitRevision(Request $request, Submission $submission)
    {
        // Ensure the author can only revise their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Check if submission can be revised
        if (!$submission->canBeRevised()) {
            return redirect()->route('author.submissions.show', $submission)
                ->with('error', 'This submission cannot be revised at this stage.');
        }

        $request->validate([
            'revised_manuscript' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'response_to_reviewers' => 'required|string',
            'cover_letter' => 'nullable|string',
        ]);

        $data = [
            'status' => 'under_review',
            'response_to_reviewers' => $request->response_to_reviewers,
        ];

        // Handle revised manuscript upload
        if ($request->hasFile('revised_manuscript')) {
            $revisedPath = $request->file('revised_manuscript')->store('submissions/revised', 'public');
            $data['revised_manuscript'] = $revisedPath;
        }

        // Update cover letter if provided
        if ($request->cover_letter) {
            $data['cover_letter'] = $request->cover_letter;
        }

        $submission->update($data);

        return redirect()->route('author.submissions.show', $submission)
            ->with('success', 'Revision submitted successfully.');
    }

    public function download(Submission $submission)
    {
        // Ensure the author can only download their own submissions
        if ($submission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $zip = new \ZipArchive();
        $zipName = 'submission_' . $submission->id . '_files.zip';
        $zipPath = storage_path('app/temp/' . $zipName);

        // Create temp directory if it doesn't exist
        if (!file_exists(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        if ($zip->open($zipPath, \ZipArchive::CREATE) === TRUE) {
            // Add manuscript file
            if ($submission->manuscript_file && file_exists(public_path($submission->manuscript_file))) {
                $zip->addFile(
                    public_path($submission->manuscript_file),
                    'manuscript.' . pathinfo($submission->manuscript_file, PATHINFO_EXTENSION)
                );
            }

            // Add supplementary files
            if ($submission->supplementary_files && file_exists(public_path($submission->supplementary_files))) {
                $zip->addFile(
                    public_path($submission->supplementary_files),
                    'supplementary.' . pathinfo($submission->supplementary_files, PATHINFO_EXTENSION)
                );
            }

            // Add revised manuscript if exists
            if (isset($submission->revised_manuscript) && file_exists(public_path($submission->revised_manuscript))) {
                $zip->addFile(
                    public_path($submission->revised_manuscript),
                    'revised_manuscript.' . pathinfo($submission->revised_manuscript, PATHINFO_EXTENSION)
                );
            }

            // Add submission details as text file
            $details = "Submission Details\n";
            $details .= "==================\n\n";
            $details .= "Title: " . $submission->title . "\n";
            $details .= "Category: " . ($submission->category ? $submission->category->name : 'N/A') . "\n";
            $details .= "Status: " . ucfirst($submission->status) . "\n";
            $details .= "Submitted: " . $submission->submission_date->format('M d, Y') . "\n";
            $details .= "Abstract: " . $submission->abstract . "\n";
            $details .= "Keywords: " . $submission->keywords . "\n";
            if ($submission->cover_letter) {
                $details .= "\nCover Letter:\n" . $submission->cover_letter . "\n";
            }
            $zip->addFromString('submission_details.txt', $details);
            $zip->close();
            return response()->download($zipPath)->deleteFileAfterSend();
        }
        return redirect()->route('author.submissions.show', $submission)
            ->with('error', 'Failed to create download package.');
    }

    /**
     * Send submission confirmation email to author
     */
    private function sendSubmissionConfirmationEmail(Submission $submission): void
    {
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $appUrl = config('app.url');
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');

        $emailContent = "
# Acknowledgment of Submission – Manuscript ID {$referenceNumber}
<br>
Dear {$submission->user->name},
<br>
We are pleased to inform you that your manuscript titled:
<br>
**\"{$submission->title}\"**
<br>
has been successfully received via our online submission system for consideration in the International Journal of Intelligent Management and Data Systems.
<br>
## Submission Details:
<br>
- **Manuscript ID:** {$referenceNumber}
<br>
- **Date of Submission:** " . $submission->submission_date->format('F d, Y') . "
<br>
- **Corresponding Author:** {$submission->user->name} ({$submission->user->email})
<br>
Your manuscript is currently under initial editorial screening. You will be notified once it is assigned to an editor or reviewers. Please ensure that any further communication regarding this manuscript includes the manuscript ID mentioned above.
<br>
We appreciate your interest in publishing with International Journal of Intelligent Management and Data Systems and look forward to reviewing your valuable contribution.
<br>
If you have any questions regarding the status of your submission, please do not hesitate to contact us at editor@ijimds.org.
<br>
Kind regards,
<br>
**Editorial Office**  <br>
International Journal of Intelligent Management and Data Systems  <br>
Email: editor@ijimds.org  <br>
Website: https://www.ijimds.org<br>
        ";

        try {
            \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($submission, $fromAddress, $fromName, $referenceNumber) {
                $message->to($submission->user->email)
                        ->subject("Acknowledgment of Submission – Manuscript ID {$referenceNumber}")
                        ->from($fromAddress, $fromName);
            }, "Acknowledgment of Submission – Manuscript ID {$referenceNumber}");
        } catch (\Exception $e) {
            \Log::error('Failed to send submission confirmation email', [
                'submission_id' => $submission->id,
                'user_email' => $submission->user->email,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send notification to admin users about new submission
     */
    private function sendAdminSubmissionNotification(Submission $submission): void
    {
        $referenceNumber = 'EMD_' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $adminUsers = User::where('role', 'admin')->get();

        $emailContent = "
# New Submission Received - EMD Journal
<br>
Hello Admin!
<br>
A new submission has been received through the online submission system.
<br>
## Submission Details:
<br>
- **Reference Number:** {$referenceNumber}
<br>
- **Title:** {$submission->title}
<br>
- **Author:** {$submission->user->name}
<br>
- **Email:** {$submission->user->email}
<br>
- **Category:** " . ($submission->category ? $submission->category->name : 'N/A') . "
<br>
- **Submission Date:** {$submission->submission_date->format('M d, Y H:i')}
<br>
**View Submission:** " . route('admin.submissions.show', $submission->id) . "
<br>
Please review this submission and take appropriate action.
<br>
Best regards,  
<br>
International Journal of Intelligent Management and Data Systems System
<br>
Email: editor@ijimds.org
<br>
Website: https://www.ijimds.org
<br>
        ";

        foreach ($adminUsers as $admin) {
            try {
                \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($admin) {
                    $message->to($admin->email)
                            ->subject('New Submission Received - EMD Journal')
                            ->from(config('mail.from.address'), config('mail.from.name'));
                }, 'New Submission Received - EMD Journal');
            } catch (\Exception $e) {
                \Log::error('Failed to send admin submission notification', [
                    'admin_id' => $admin->id,
                    'admin_email' => $admin->email,
                    'submission_id' => $submission->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }
} 