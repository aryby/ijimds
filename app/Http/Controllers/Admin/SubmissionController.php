<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Category;
use App\Models\User;
use App\Models\SuggestedReviewer;
use App\Models\ReviewerSubmissionAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $query = Submission::with(['user', 'category'])->latest('submission_date');
        if ($user->role === 'author') {
            $query->where('user_id', $user->id);
        }
        $submissions = $query->paginate(15);
        return view('admin.submissions.index', compact('submissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $users = User::all();
        
        return view('admin.submissions.create', compact('categories', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string',
            'keywords' => 'nullable|string',
            'manuscript_file' => 'required|file|mimes:pdf,doc,docx|max:8192', // 8MB max as per IJIMDS
            'cover_letter' => 'nullable|string',
            'supplementary_files' => 'nullable|file|mimes:pdf,doc,docx,zip,rar|max:20480', // 20MB max
            'status' => 'nullable|in:submitted,under_review,accepted,rejected',
            'user_id' => 'nullable|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'reviewer_comments' => 'nullable|string',
            'editor_comments' => 'nullable|string',
            'submission_date' => 'nullable|date',
            'review_deadline' => 'nullable|date|after:submission_date',
        ]);

        // Set default values for optional fields
        $validated['status'] = $validated['status'] ?? 'submitted';
        $validated['submission_date'] = $validated['submission_date'] ?? now()->format('Y-m-d');
        $validated['user_id'] = $validated['user_id'] ?? auth()->id();

        // Handle manuscript file upload
        if ($request->hasFile('manuscript_file')) {
            $filename = uniqid() . '.' . $request->file('manuscript_file')->getClientOriginalExtension();
            $request->file('manuscript_file')->move(public_path('uploads/submissions/manuscripts'), $filename);
            $validated['manuscript_file'] = 'uploads/submissions/manuscripts/' . $filename;
        }

        // Handle supplementary files upload
        if ($request->hasFile('supplementary_files')) {
            $filename = uniqid() . '.' . $request->file('supplementary_files')->getClientOriginalExtension();
            $request->file('supplementary_files')->move(public_path('uploads/submissions/supplementary'), $filename);
            $validated['supplementary_files'] = 'uploads/submissions/supplementary/' . $filename;
        }

        // Create submission
        $submission = Submission::create($validated);

        return redirect()->route('admin.submissions.index')
            ->with('success', 'Submission created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $submission = Submission::with(['user', 'category'])->findOrFail($id);
        
        return view('admin.submissions.show', compact('submission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $submission = Submission::findOrFail($id);
        $categories = Category::all();
        $users = User::all();
        
        return view('admin.submissions.edit', compact('submission', 'categories', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $submission = Submission::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string',
            'keywords' => 'nullable|string',
            'manuscript_file' => 'nullable|file|mimes:pdf,doc,docx|max:8192', // 8MB max as per IJIMDS
            'cover_letter' => 'nullable|string',
            'supplementary_files' => 'nullable|file|mimes:pdf,doc,docx,zip,rar|max:20480',
            'status' => 'nullable|in:submitted,under_review,accepted,rejected',
            'user_id' => 'nullable|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'reviewer_comments' => 'nullable|string',
            'editor_comments' => 'nullable|string',
            'submission_date' => 'nullable|date',
            'review_deadline' => 'nullable|date|after:submission_date',
        ]);

        // Set default values for optional fields if not provided
        $validated['status'] = $validated['status'] ?? $submission->status;
        $validated['submission_date'] = $validated['submission_date'] ?? $submission->submission_date;
        $validated['user_id'] = $validated['user_id'] ?? $submission->user_id;

        // Handle manuscript file upload
        if ($request->hasFile('manuscript_file')) {
            // Delete old file if exists
            if ($submission->manuscript_file && file_exists(public_path($submission->manuscript_file))) {
                unlink(public_path($submission->manuscript_file));
            }
            $filename = uniqid() . '.' . $request->file('manuscript_file')->getClientOriginalExtension();
            $request->file('manuscript_file')->move(public_path('uploads/submissions/manuscripts'), $filename);
            $validated['manuscript_file'] = 'uploads/submissions/manuscripts/' . $filename;
        }

        // Handle supplementary files upload
        if ($request->hasFile('supplementary_files')) {
            // Delete old file if exists
            if ($submission->supplementary_files && file_exists(public_path($submission->supplementary_files))) {
                unlink(public_path($submission->supplementary_files));
            }
            $filename = uniqid() . '.' . $request->file('supplementary_files')->getClientOriginalExtension();
            $request->file('supplementary_files')->move(public_path('uploads/submissions/supplementary'), $filename);
            $validated['supplementary_files'] = 'uploads/submissions/supplementary/' . $filename;
        }

        // Update submission
        $submission->update($validated);

        return redirect()->route('admin.submissions.index')
            ->with('success', 'Submission updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $submission = Submission::findOrFail($id);
        
        // Delete files if they exist
        if ($submission->manuscript_file && file_exists(public_path($submission->manuscript_file))) {
            unlink(public_path($submission->manuscript_file));
        }
        
        if ($submission->supplementary_files && file_exists(public_path($submission->supplementary_files))) {
            unlink(public_path($submission->supplementary_files));
        }
        
        $submission->delete();

        return redirect()->route('admin.submissions.index')
            ->with('success', 'Submission deleted successfully!');
    }

    /**
     * Assign an existing user as a reviewer for the submission
     */
    public function assignReviewer(Request $request, $submissionId)
    {
        $submission = Submission::findOrFail($submissionId);
        $userId = $request->input('user_id');
        $user = User::findOrFail($userId);

        // Validate user role
        if ($user->role !== 'reviewer' && $user->role !== 'editor' && $user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Selected user does not have reviewer privileges.'
            ]);
        }

        // Validate email
        if (!$this->isValidEmail($user->email)) {
            return response()->json([
                'success' => false,
                'message' => 'User has an invalid email address.'
            ]);
        }

        // Check if user is already assigned
        if ($submission->reviewers()->where('reviewer_id', $userId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'User is already assigned as a reviewer for this submission.'
            ]);
        }

        try {
            // Create reviewer assignment
            $assignment = ReviewerSubmissionAssignment::create([
                'submission_id' => $submission->id,
                'reviewer_id' => $userId,
                'editor_id' => auth()->id(),
                'invited_at' => now(),
                'status' => 'invited'
            ]);

            // Send invitation email with verification
            $emailSent = $this->sendReviewerInvitationEmail($user, $submission);
            
            if (!$emailSent) {
                return response()->json([
                    'success' => true,
                    'message' => 'Reviewer assigned successfully. Warning: Email invitation could not be sent.',
                    'email_warning' => true
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Reviewer assigned successfully and invitation email sent.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to assign reviewer', [
                'user_id' => $userId,
                'submission_id' => $submissionId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to assign reviewer. Please try again.'
            ]);
        }
    }

    /**
     * Create a new reviewer account and assign them to the submission
     */
    public function createAndAssignReviewer(Request $request, $submissionId)
    {
        $submission = Submission::findOrFail($submissionId);
        $suggestedReviewerId = $request->input('suggested_reviewer_id');
        $suggestedReviewer = SuggestedReviewer::findOrFail($suggestedReviewerId);

        // Enhanced email validation
        if (!$this->isValidEmail($suggestedReviewer->email)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email address format.'
            ]);
        }

        // Check if email domain is valid and reachable
        if (!$this->isEmailDomainValid($suggestedReviewer->email)) {
            return response()->json([
                'success' => false,
                'message' => 'Email domain appears to be invalid or unreachable.'
            ]);
        }

        // Check if user already exists with this email
        $existingUser = User::where('email', $suggestedReviewer->email)->first();
        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'A user with this email already exists. Please use the "Assign Reviewer" option instead.'
            ]);
        }

        // Generate secure random password
        $password = $this->generateSecurePassword();

        try {
            // Create new user with reviewer role
            $user = User::create([
                'name' => trim($suggestedReviewer->firstname . ' ' . $suggestedReviewer->lastname),
                'email' => strtolower(trim($suggestedReviewer->email)),
                'password' => Hash::make($password),
                'role' => 'reviewer',
                'username' => $this->generateUniqueUsername($suggestedReviewer->firstname, $suggestedReviewer->lastname),
                'email_verified_at' => null // Will be verified when they first login
            ]);

            // Create reviewer assignment
            $assignment = ReviewerSubmissionAssignment::create([
                'submission_id' => $submission->id,
                'reviewer_id' => $user->id,
                'editor_id' => auth()->id(),
                'invited_at' => now(),
                'status' => 'invited'
            ]);

            // Send invitation email with verification
            $emailSent = $this->sendReviewerInvitationEmail($user, $submission, $password);
            
            if (!$emailSent) {
                // If email fails, still return success but warn about email
                return response()->json([
                    'success' => true,
                    'message' => 'Reviewer account created and assigned successfully. Warning: Email invitation could not be sent.',
                    'email' => $user->email,
                    'password' => $password,
                    'email_warning' => true
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Reviewer account created and assigned successfully. Invitation email sent.',
                'email' => $user->email,
                'password' => $password
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to create and assign reviewer', [
                'suggested_reviewer_id' => $suggestedReviewerId,
                'email' => $suggestedReviewer->email,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create reviewer account. Please try again.'
            ]);
        }
    }

    /**
     * Unassign a reviewer from the submission
     */
    public function unassignReviewer(Request $request, $submissionId)
    {
        $submission = Submission::findOrFail($submissionId);
        $userId = $request->input('user_id');

        // Remove reviewer assignment
        ReviewerSubmissionAssignment::where('submission_id', $submission->id)
            ->where('reviewer_id', $userId)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reviewer unassigned successfully.'
        ]);
    }

    /**
     * Assign all suggested reviewers to the submission
     */
    public function assignAllReviewers(Request $request, $submissionId)
    {
        $submission = Submission::findOrFail($submissionId);
        $createdAccounts = [];

        foreach ($submission->suggestedReviewers as $suggestedReviewer) {
            // Check if user already exists
            $existingUser = User::where('email', $suggestedReviewer->email)->first();

            if ($existingUser) {
                // If user exists and is a reviewer, assign them
                if ($existingUser->role === 'reviewer' && !$submission->reviewers()->where('reviewer_id', $existingUser->id)->exists()) {
                    ReviewerSubmissionAssignment::create([
                        'submission_id' => $submission->id,
                        'reviewer_id' => $existingUser->id,
                        'editor_id' => auth()->id(),
                        'invited_at' => now(),
                        'status' => 'invited'
                    ]);

                    // Send invitation email
                    $this->sendReviewerInvitationEmail($existingUser, $submission);
                }
            } else {
                // Create new user with reviewer role
                $password = Str::random(8);
                $user = User::create([
                    'name' => $suggestedReviewer->firstname . ' ' . $suggestedReviewer->lastname,
                    'email' => $suggestedReviewer->email,
                    'password' => Hash::make($password),
                    'role' => 'reviewer',
                    'username' => Str::slug($suggestedReviewer->firstname . '_' . $suggestedReviewer->lastname) . '_' . Str::random(4)
                ]);

                // Create reviewer assignment
                ReviewerSubmissionAssignment::create([
                    'submission_id' => $submission->id,
                    'reviewer_id' => $user->id,
                    'editor_id' => auth()->id(),
                    'invited_at' => now(),
                    'status' => 'invited'
                ]);

                $createdAccounts[] = [
                    'email' => $user->email,
                    'password' => $password
                ];

                // Send invitation email
                $this->sendReviewerInvitationEmail($user, $submission, $password);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'All reviewers assigned successfully and invitation emails sent.',
            'created_accounts' => $createdAccounts
        ]);
    }

    /**
     * Assign selected reviewers to the submission (both suggested and existing users)
     */
    public function assignSelectedReviewers(Request $request, $submissionId)
    {
        $submission = Submission::findOrFail($submissionId);
        $selectedReviewers = $request->input('selected_reviewers', []);
        $createdAccounts = [];

        foreach ($selectedReviewers as $reviewerData) {
            $reviewerId = $reviewerData['id'];
            $reviewerType = $reviewerData['type'];

            if ($reviewerType === 'suggested') {
                // Handle suggested reviewer
                $suggestedReviewerId = str_replace('suggested_', '', $reviewerId);
                $suggestedReviewer = SuggestedReviewer::where('submission_id', $submissionId)
                    ->where('id', $suggestedReviewerId)
                    ->first();

                if (!$suggestedReviewer) {
                    continue;
                }

                // Check if user already exists
                $existingUser = User::where('email', $suggestedReviewer->email)->first();

                if ($existingUser) {
                    // If user exists and is a reviewer, assign them
                    if ($existingUser->role === 'reviewer' && !$submission->reviewers()->where('reviewer_id', $existingUser->id)->exists()) {
                        ReviewerSubmissionAssignment::create([
                            'submission_id' => $submission->id,
                            'reviewer_id' => $existingUser->id,
                            'editor_id' => auth()->id(),
                            'invited_at' => now(),
                            'status' => 'invited'
                        ]);

                        // Send invitation email
                        $this->sendReviewerInvitationEmail($existingUser, $submission);
                    }
                } else {
                    // Create new user with reviewer role
                    $password = Str::random(8);
                    $user = User::create([
                        'name' => $suggestedReviewer->firstname . ' ' . $suggestedReviewer->lastname,
                        'email' => $suggestedReviewer->email,
                        'password' => Hash::make($password),
                        'role' => 'reviewer',
                        'username' => Str::slug($suggestedReviewer->firstname . '_' . $suggestedReviewer->lastname) . '_' . Str::random(4)
                    ]);

                    // Create reviewer assignment
                    ReviewerSubmissionAssignment::create([
                        'submission_id' => $submission->id,
                        'reviewer_id' => $user->id,
                        'editor_id' => auth()->id(),
                        'invited_at' => now(),
                        'status' => 'invited'
                    ]);

                    $createdAccounts[] = [
                        'email' => $user->email,
                        'password' => $password
                    ];

                    // Send invitation email
                    $this->sendReviewerInvitationEmail($user, $submission, $password);
                }
            } elseif ($reviewerType === 'user') {
                // Handle existing user reviewer
                $userId = str_replace('user_', '', $reviewerId);
                $user = User::find($userId);

                if ($user && $user->role === 'reviewer' && !$submission->reviewers()->where('reviewer_id', $user->id)->exists()) {
                    ReviewerSubmissionAssignment::create([
                        'submission_id' => $submission->id,
                        'reviewer_id' => $user->id,
                        'editor_id' => auth()->id(),
                        'invited_at' => now(),
                        'status' => 'invited'
                    ]);

                    // Send invitation email
                    $this->sendReviewerInvitationEmail($user, $submission);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Selected reviewers assigned successfully and invitation emails sent.',
            'created_accounts' => $createdAccounts
        ]);
    }

    /**
     * Send invitation emails to all assigned reviewers
     */
    public function sendInvitations(Request $request, $submissionId)
    {
        $submission = Submission::findOrFail($submissionId);
        $sentCount = 0;

        foreach ($submission->reviewers as $reviewer) {
            $assignment = ReviewerSubmissionAssignment::where('submission_id', $submission->id)
                ->where('reviewer_id', $reviewer->id)
                ->first();

            if ($assignment && $assignment->status === 'invited') {
                // Send invitation email
                $this->sendReviewerInvitationEmail($reviewer, $submission);
                $sentCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Invitation emails sent to {$sentCount} reviewers.",
            'sent_count' => $sentCount
        ]);
    }

    /**
     * Send reviewer invitation email
     */
    private function sendReviewerInvitationEmail(User $reviewer, Submission $submission, $password = null)
    {
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        
        if ($password) {
            // New reviewer account with password
            $emailContent = "
# Invitation to Review Manuscript for the International Journal of Intelligent Management and Data Systems

Dear Dr./Prof. {$reviewer->name},<br>

I hope this message finds you well.<br>

On behalf of the Editorial Board of the International Journal of Intelligent Management and Data Systems, I am pleased to invite you to review a manuscript that has been submitted for possible publication in our journal.
<br>
**Manuscript Title:** \"{$submission->title}\"  
<br>
**Manuscript ID:** {$referenceNumber}
<br>
**Abstract:**  
{$submission->abstract}
<br>
Given your expertise, we believe you would provide valuable insights and constructive feedback to ensure the quality and relevance of the research.
<br>
Should you accept this invitation, we kindly ask that you complete your review within **14 days** from the date of acceptance.
<br>
To respond to this invitation and access the manuscript, please log into our submission system:
<br>
## Reviewer Login Details:<br>
- **Username:** {$reviewer->email}
<br>
- **Password:** {$password}<br>

## Next Steps:<br>
1. Login to your reviewer dashboard at: " . route('login') . "<br>
2. Navigate to your assigned submissions<br>
3. Download and review the manuscript<br>
4. Submit your review comments and recommendation<br>
<br>
We appreciate your time and dedication to supporting scholarly publishing, and we hope you will be able to assist us in this important process.<br>
<br>
Please don't hesitate to contact us if you have any questions or require further information.<br>
<br>
Warm regards,<br>
<br>
**Editorial Office**
<br>
International Journal of Intelligent Management and Data Systems<br>
Email: editor@ijimds.org<br>
Website: https://www.ijimds.org<br>
            ";
        } else {
            // Existing reviewer
            $emailContent = "
# Invitation to Review Manuscript for the International Journal of Intelligent Management and Data Systems
<br>
Dear Dr./Prof. {$reviewer->name},<br>
<br>
I hope this message finds you well.<br>

On behalf of the Editorial Board of the International Journal of Intelligent Management and Data Systems, I am pleased to invite you to review a manuscript that has been submitted for possible publication in our journal.
<br>
**Manuscript Title:** \"{$submission->title}\"  <br>
**Manuscript ID:** {$referenceNumber}
<br>
**Abstract:**  
{$submission->abstract}
<br>    
Given your expertise, we believe you would provide valuable insights and constructive feedback to ensure the quality and relevance of the research.
<br>
Should you accept this invitation, we kindly ask that you complete your review within **14 days** from the date of acceptance.
<br>
To respond to this invitation and access the manuscript, please log into our submission system:
<br>
## Reviewer Login Details:
- **Username:** {$reviewer->email}
- **Password:** Use your existing password
<br>
## Next Steps:
1. Login to your reviewer dashboard at: " . route('login') . "<br>
2. Navigate to your assigned submissions<br>
3. Download and review the manuscript<br>
4. Submit your review comments and recommendation<br>
<br>
We appreciate your time and dedication to supporting scholarly publishing, and we hope you will be able to assist us in this important process.
<br>
Please don't hesitate to contact us if you have any questions or require further information.<br>
<br>
Warm regards,<br>
<br>
**Editorial Office**  <br>
International Journal of Intelligent Management and Data Systems  <br>
Email: editor@ijimds.org  <br>
Website: https://www.ijimds.org<br>
            ";
        }

        try {
            \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($reviewer, $submission) {
                $message->to($reviewer->email)
                        ->subject('Invitation to Review Manuscript for the International Journal of Intelligent Management and Data Systems')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            }, 'Invitation to Review Manuscript for the International Journal of Intelligent Management and Data Systems');
        } catch (\Exception $e) {
            \Log::error('Failed to send reviewer invitation email', [
                'reviewer_id' => $reviewer->id,
                'reviewer_email' => $reviewer->email,
                'submission_id' => $submission->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
        
        return true;
    }

    /**
     * Enhanced email validation
     */
    private function isValidEmail($email)
    {
        // Basic format validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Check for common invalid patterns
        if (preg_match('/^[^@]+@[^@]+\.[^@]+$/', $email) === 0) {
            return false;
        }

        // Check for disposable email domains
        $disposableDomains = [
            '10minutemail.com', 'tempmail.org', 'guerrillamail.com', 
            'mailinator.com', 'throwaway.email', 'temp-mail.org'
        ];
        
        $domain = strtolower(substr(strrchr($email, "@"), 1));
        if (in_array($domain, $disposableDomains)) {
            return false;
        }

        return true;
    }

    /**
     * Check if email domain is valid and reachable
     */
    private function isEmailDomainValid($email)
    {
        $domain = substr(strrchr($email, "@"), 1);
        
        // Check if domain has MX record
        if (!checkdnsrr($domain, 'MX') && !checkdnsrr($domain, 'A')) {
            return false;
        }

        return true;
    }

    /**
     * Generate secure password
     */
    private function generateSecurePassword($length = 12)
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $symbols = '!@#$%^&*';
        
        $password = '';
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $symbols[random_int(0, strlen($symbols) - 1)];
        
        $allChars = $uppercase . $lowercase . $numbers . $symbols;
        for ($i = 4; $i < $length; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }
        
        return str_shuffle($password);
    }

    /**
     * Generate unique username
     */
    private function generateUniqueUsername($firstname, $lastname)
    {
        $baseUsername = Str::slug($firstname . '_' . $lastname);
        $username = $baseUsername;
        $counter = 1;
        
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . '_' . $counter;
            $counter++;
        }
        
        return $username;
    }

    /**
     * Get a specific suggested reviewer
     */
    public function getSuggestedReviewer($submissionId, $reviewerId)
    {
        $suggestedReviewer = SuggestedReviewer::where('submission_id', $submissionId)
            ->where('id', $reviewerId)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'reviewer' => $suggestedReviewer
        ]);
    }

    /**
     * Store a new suggested reviewer
     */
    public function storeSuggestedReviewer(Request $request, $submissionId)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'affiliation' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
        ]);

        $suggestedReviewer = SuggestedReviewer::create([
            'submission_id' => $submissionId,
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'email' => $validated['email'],
            'affiliation' => $validated['affiliation'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Suggested reviewer added successfully.',
            'reviewer' => $suggestedReviewer
        ]);
    }

    /**
     * Update a suggested reviewer
     */
    public function updateSuggestedReviewer(Request $request, $submissionId, $reviewerId)
    {
        $suggestedReviewer = SuggestedReviewer::where('submission_id', $submissionId)
            ->where('id', $reviewerId)
            ->firstOrFail();

        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'affiliation' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
        ]);

        $suggestedReviewer->update([
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'email' => $validated['email'],
            'affiliation' => $validated['affiliation'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Suggested reviewer updated successfully.',
            'reviewer' => $suggestedReviewer
        ]);
    }

    /**
     * Delete a suggested reviewer
     */
    public function destroySuggestedReviewer($submissionId, $reviewerId)
    {
        $suggestedReviewer = SuggestedReviewer::where('submission_id', $submissionId)
            ->where('id', $reviewerId)
            ->firstOrFail();

        $suggestedReviewer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Suggested reviewer deleted successfully.'
        ]);
    }
}
