<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Answer;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class AnswerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($contactId)
    {
        $contact = \App\Models\Contact::findOrFail($contactId);
        $answers = $contact->answers()->with('admin')->orderByDesc('created_at')->paginate(15);
        return view('admin.answers.index', compact('contact', 'answers'));
    }

    /**
     * Show the form for creating a new answer for a contact.
     */
    public function create($contactId)
    {
        $contact = Contact::findOrFail($contactId);
        return view('admin.answers.create', compact('contact'));
    }

    /**
     * Store a newly created answer in storage.
     */
    public function store(Request $request, $contactId)
    {
        $contact = Contact::findOrFail($contactId);
        $validated = $request->validate([
            'answer' => 'required|string',
            'status' => 'required|in:under_review,processing,answered,completed',
        ]);

        $answer = Answer::create([
            'contact_id' => $contact->id,
            'admin_id' => Auth::id(),
            'answer' => $validated['answer'],
        ]);

        $contact->status = $validated['status'];
        $contact->save();

        // Send notification to contact's email
        if ($contact->email) {
            $this->sendContactAnswerEmail($contact, $answer);
        }

        // Notify all admins in-app
        $this->sendAdminContactNotification($contact, $answer);

        return redirect()->route('admin.contacts.show', $contact)->with('success', 'Answer sent and status updated.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified answer.
     */
    public function edit($id)
    {
        $answer = Answer::with('contact')->findOrFail($id);
        return view('admin.answers.edit', compact('answer'));
    }

    /**
     * Update the specified answer in storage.
     */
    public function update(Request $request, $id)
    {
        $answer = Answer::findOrFail($id);
        $validated = $request->validate([
            'answer' => 'required|string',
        ]);
        $answer->update([
            'answer' => $validated['answer'],
        ]);
        return redirect()->route('admin.contacts.show', $answer->contact_id)->with('success', 'Answer updated successfully.');
    }

    /**
     * Remove the specified answer from storage.
     */
    public function destroy($id)
    {
        $answer = Answer::findOrFail($id);
        $contactId = $answer->contact_id;
        $answer->delete();
        return redirect()->route('admin.contacts.show', $contactId)->with('success', 'Answer deleted successfully.');
    }

    /**
     * Send contact answer email to the contact person
     */
    private function sendContactAnswerEmail(Contact $contact, Answer $answer): void
    {
        $emailContent = "
# Your Contact Message Has Been Answered

Hello {$contact->name},

Thank you for reaching out to us. Here is our response to your message:

---

## Your Message:
{$contact->message}

---

## Our Answer:
{$answer->answer}

---

If you have further questions, feel free to reply to this email.

Best regards,  
The Editorial Team
        ";

        try {
            \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($contact) {
                $message->to($contact->email)
                        ->subject('Your Contact Message Has Been Answered')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            }, 'Your Contact Message Has Been Answered');
        } catch (\Exception $e) {
            \Log::error('Failed to send contact answer email', [
                'contact_id' => $contact->id,
                'contact_email' => $contact->email,
                'answer_id' => $answer->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Send notification to admin users about contact answer
     */
    private function sendAdminContactNotification(Contact $contact, Answer $answer): void
    {
        $adminUsers = User::where('role', 'admin')->get();

        $emailContent = "
# Contact Message Answered - IJIMDS

Hello Admin!

A contact message has been answered.

## Contact Details:

- **Name:** {$contact->name}
- **Email:** {$contact->email}
- **Subject:** {$contact->subject}
- **Answered by:** " . ($answer->admin ? $answer->admin->name : 'Admin') . "
- **Answered at:** {$answer->created_at->format('M d, Y H:i:s')}

## Original Message:
{$contact->message}

## Answer Provided:
{$answer->answer}

Best regards,  
International Journal of Intelligent Management and Data Systems System
        ";

        foreach ($adminUsers as $admin) {
            try {
                            \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($admin) {
                $message->to($admin->email)
                        ->subject('Contact Message Answered - IJIMDS')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            }, 'Contact Message Answered - IJIMDS');
            } catch (\Exception $e) {
                \Log::error('Failed to send admin contact notification', [
                    'admin_id' => $admin->id,
                    'admin_email' => $admin->email,
                    'contact_id' => $contact->id,
                    'answer_id' => $answer->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }
}
