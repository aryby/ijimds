<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authors = Author::withCount('articles')
            ->latest()
            ->paginate(15);
            
        return view('admin.authors.index', compact('authors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.authors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:authors,email',
            'affiliation' => 'nullable|string|max:500',
            'bio' => 'nullable|string',
            'orcid' => 'nullable|string|max:255|unique:authors,orcid',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $filename = uniqid() . '.' . $request->file('profile_image')->getClientOriginalExtension();
            $request->file('profile_image')->move(public_path('uploads/authors/profiles'), $filename);
            $validated['profile_image'] = 'uploads/authors/profiles/' . $filename;
        }

        // Create author
        $author = Author::create($validated);

        // If email is provided and author doesn't have a user account, send invitation
        if (!empty($validated['email']) && !User::where('email', $validated['email'])->exists()) {
            $this->sendAuthorInvitationEmail($author);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'author' => $author,
                'message' => !empty($validated['email']) ? 'Author created and invitation email sent.' : 'Author created successfully.'
            ]);
        }

        $message = !empty($validated['email']) ? 'Author created and invitation email sent.' : 'Author created successfully.';
        return redirect()->route('admin.authors.index')
            ->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $author = Author::with(['articles' => function($query) {
            $query->with(['category', 'issue'])->latest();
        }])->findOrFail($id);
        
        return view('admin.authors.show', compact('author'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $author = Author::findOrFail($id);
        
        return view('admin.authors.edit', compact('author'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $author = Author::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:authors,email,' . $id,
            'affiliation' => 'nullable|string|max:500',
            'bio' => 'nullable|string',
            'orcid' => 'nullable|string|max:255|unique:authors,orcid,' . $id,
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($author->profile_image && file_exists(public_path($author->profile_image))) {
                unlink(public_path($author->profile_image));
            }
            $filename = uniqid() . '.' . $request->file('profile_image')->getClientOriginalExtension();
            $request->file('profile_image')->move(public_path('uploads/authors/profiles'), $filename);
            $validated['profile_image'] = 'uploads/authors/profiles/' . $filename;
        }

        // Update author
        $author->update($validated);

        return redirect()->route('admin.authors.index')
            ->with('success', 'Author updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $author = Author::findOrFail($id);
        
        // Delete profile image if exists
        if ($author->profile_image && file_exists(public_path($author->profile_image))) {
            unlink(public_path($author->profile_image));
        }
        
        // Check if author has articles
        if ($author->articles()->count() > 0) {
            return redirect()->route('admin.authors.index')
                ->with('error', 'Cannot delete author with existing articles. Please remove articles first.');
        }
        
        $author->delete();

        return redirect()->route('admin.authors.index')
            ->with('success', 'Author deleted successfully!');
    }

    /**
     * Send invitation email to author for account creation
     */
    private function sendAuthorInvitationEmail(Author $author)
    {
        if (empty($author->email)) {
            return false;
        }

        // Generate secure password
        $password = $this->generateSecurePassword();

        try {
            // Create user account for the author
            $user = User::create([
                'name' => $author->name,
                'email' => $author->email,
                'password' => Hash::make($password),
                'role' => 'author',
                'username' => $this->generateUniqueUsername($author->name),
                'email_verified_at' => null
            ]);

            // Link author to user
            $author->update(['user_id' => $user->id]);

            // Prepare email content
            $emailContent = "
# Welcome to International Journal of Intelligent Management and Data Systems - Author Account Created

Hello {$author->name},

An author account has been created for you in the International Journal of Intelligent Management and Data Systems (IJIMDS) system.

## Your Account Details:
- **Name:** {$author->name}
- **Email:** {$author->email}
- **Affiliation:** " . ($author->affiliation ?: 'Not specified') . "

## Login Credentials:
- **Email:** {$author->email}
- **Password:** {$password}
- **Login URL:** " . route('login') . "

## What you can do:
- Submit and manage your manuscripts
- Track submission status and reviews
- Update your author profile
- Access published articles

## Next Steps:
1. Login using the credentials above
2. Complete your author profile
3. Start submitting your research articles

For any assistance, please contact our editorial team.

Best regards,  
International Journal of Intelligent Management and Data Systems Team
            ";

            // Send email with admin copy
            $htmlContent = \App\Helpers\EmailHelper::textToHtml($emailContent);
            \App\Helpers\EmailHelper::sendHtmlWithAdminCopy($htmlContent, $author->email, 'Welcome to IJIMDS - Author Account Created');

            return true;

        } catch (\Exception $e) {
            \Log::error('Failed to send author invitation email', [
                'author_id' => $author->id,
                'email' => $author->email,
                'error' => $e->getMessage()
            ]);
            return false;
        }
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
    private function generateUniqueUsername($name)
    {
        $baseUsername = Str::slug(strtolower($name));
        $username = $baseUsername;
        $counter = 1;
        
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . '_' . $counter;
            $counter++;
        }
        
        return $username;
    }
}
