<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validationRules = [
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'username' => ['required', 'string', 'max:32', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'given_name' => ['required', 'string', 'max:100'],
            'family_name' => ['nullable', 'string', 'max:100'],
            'affiliation' => ['required', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
            'privacyConsent' => ['required', 'accepted'],
            'role' => ['required', 'in:author,reviewer'],
            'specialization' => ['nullable', 'string', 'max:500'],
            'review_experience' => ['nullable', 'string', 'max:1000'],
        ];

        /* 
        // Make specialization required for reviewers
        if ($request->role === 'reviewer') {
            $validationRules['specialization'] = ['required', 'string', 'max:500'];
        }
         */

        $request->validate($validationRules);

        $fullName = trim($request->given_name . ' ' . $request->family_name);

        $user = User::create([
            'name' => $fullName,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Create or update author record based on email
        $authorData = [
            'name' => $fullName,
            'email' => $request->email,
            'affiliation' => $request->affiliation,
            'country' => $request->country,
            'user_id' => $user->id,
            'is_active' => true,
        ];
        if ($request->role === 'reviewer') {
            $authorData['bio'] = $request->review_experience;
            $authorData['specialization'] = $request->specialization;
        }
        $author = \App\Models\Author::where('email', $request->email)->first();
        if ($author) {
            $author->update($authorData);
        } else {
            \App\Models\Author::create($authorData);
        }

        // Send welcome email to the new user
        $this->sendWelcomeEmail($user, $request->role);

        // Send notification to admin users
        $this->sendAdminNotification($user, $request->role);

        Auth::login($user);

        // Redirect based on role
        if ($request->role === 'reviewer') {
            return redirect(route('reviewer.dashboard'));
        } else {
            return redirect(route('author.dashboard'));
        }
    }

    /**
     * Send welcome email to new user
     */
    private function sendWelcomeEmail(User $user, string $role): void
    {
        $roleText = ucfirst($role);
        $dashboardUrl = $role === 'reviewer' 
            ? route('reviewer.dashboard') 
            : route('author.dashboard');

        if ($role === 'author') {
            $emailContent = "
# Author Registration Successful – International Journal of Intelligent Management and Data Systems
<br>
Dear {$user->name},<br>
<br>
Thank you for registering with the International Journal of Intelligent Management and Data Systems.<br>
<br>
We are pleased to confirm that your author account has been successfully created on our journal's submission platform. You may now log in to submit new manuscripts, track the status of your submissions, and communicate with our editorial team.
<br>
## Your Registration Details:<br>
<br>
- **Registered Name:** {$user->name}
<br>
- **Username:** {$user->username}
<br>
- **Registration Date:** " . $user->created_at->format('F d, Y') . "
<br>
- **Website:** https://www.ijimds.org
<br>
To submit your manuscript, please log in to your account and follow the submission steps provided in the author guidelines.
<br>
🔗 **Login here:** {$dashboardUrl}
<br>
📄 **Submission Guidelines:** https://ijimds.org/guide-for-authors
<br>
If you have any questions or require assistance, feel free to contact us at editor@ijimds.org.
<br>
We look forward to receiving your valuable contributions and thank you for choosing IJIMDS as a platform for your research.
<br>
Best regards,
<br>
**Editorial Office**  <br>
International Journal of Intelligent Management and Data Systems  <br>
Email: editor@ijimds.org  <br>
Website: https://www.ijimds.org<br>
            ";
        } else {
            // Reviewer registration
            $emailContent = "
# Reviewer Registration Successful – International Journal of Intelligent Management and Data Systems
<br>
Dear {$user->name},<br>
<br>
We are pleased to inform you that your registration as a reviewer for the International Journal of Intelligent Management and Data Systems has been successfully completed.<br>
<br>
Your expertise is highly valued, and we appreciate your willingness to contribute to the peer review process. As a reviewer, your insights will play a critical role in maintaining the academic rigor and quality of the journal.
<br>
You can now access your reviewer account through our submission and review system at: https://ijimds.org/login
<br>
## Reviewer Login Details:<br>
<br>
- **Username:** {$user->email}
<br>
- **Password:** Use the password you set during registration
<br>
<br>
**Login to Reviewer Dashboard:** {$dashboardUrl}
<br>
If you have any questions or encounter any issues, please feel free to contact us at editor@ijimds.org.
<br>
Thank you once again for joining our reviewer community. We look forward to your valuable contributions.
<br>
Best regards,
<br>
**Editorial Office**  <br>
International Journal of Intelligent Management and Data Systems  <br>
Email: editor@ijimds.org  <br>
Website: https://www.ijimds.org<br>
            ";
        }

        try {
            \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($user, $roleText) {
                $message->to($user->email)
                        ->subject("{$roleText} Registration Successful – International Journal of Intelligent Management and Data Systems")
                        ->from(config('mail.from.address'), config('mail.from.name'));
            }, "{$roleText} Registration Successful – International Journal of Intelligent Management and Data Systems");
        } catch (\Exception $e) {
            \Log::error('Failed to send welcome email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send notification to admin users
     */
    private function sendAdminNotification(User $user, string $role): void
    {
        $roleText = ucfirst($role);
        $adminUsers = User::where('role', 'admin')->get();

        $emailContent = "
# New {$roleText} Registration - IJIMDS
<br>
Hello Admin!
<br>
A new {$roleText} has registered with IJIMDS.
<br>
## User Details:
<br>
- **Name:** {$user->name}
<br>
- **Email:** {$user->email}
<br>
- **Username:** {$user->username}
<br>
- **Role:** {$roleText}
<br>
- **Registration Date:** {$user->created_at->format('M d, Y H:i:s')}
<br>
<br>
**View User in Admin Panel:** " . route('admin.users.show', $user->id) . "
<br>
Please review the new user's information and take any necessary actions.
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
                \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($admin, $roleText) {
                    $message->to($admin->email)
                            ->subject("New {$roleText} Registration - IJIMDS")
                            ->from(config('mail.from.address'), config('mail.from.name'));
                }, "New {$roleText} Registration - IJIMDS");
            } catch (\Exception $e) {
                \Log::error('Failed to send admin notification', [
                    'admin_id' => $admin->id,
                    'admin_email' => $admin->email,
                    'new_user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }
}
