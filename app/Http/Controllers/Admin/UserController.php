<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();
        
        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        
        // Filter by email verification status
        if ($request->filled('email_verified')) {
            if ($request->email_verified === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->email_verified === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }
        
        $users = $query->orderByDesc('created_at')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:admin,editor,reviewer,author',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);
        return redirect()->route('admin.users.index')->with('success', 'User created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        
        // Role-based restrictions
        if (auth()->user()->role !== 'admin' && $user->role === 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'You cannot edit admin users.');
        }
        
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        
        // Role-based restrictions
        if (auth()->user()->role !== 'admin' && $user->role === 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'You cannot edit admin users.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'role' => 'required|in:admin,editor,reviewer,author',
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        
        // Prevent non-admins from assigning admin role
        if (auth()->user()->role !== 'admin' && $validated['role'] === 'admin') {
            return redirect()->route('admin.users.edit', $user)->with('error', 'You cannot assign admin role.');
        }
        
        if ($validated['password']) {
            $user->password = Hash::make($validated['password']);
        }
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        
        // Handle email verification checkbox
        if ($request->has('email_verified_at')) {
            $user->email_verified_at = now();
        } else {
            $user->email_verified_at = null;
        }
        $user->save();
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        
        // Role-based restrictions
        if (auth()->user()->role !== 'admin' && $user->role === 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete admin users.');
        }
        
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully!');
    }

    /**
     * Export users to Excel
     */
    public function export(Request $request)
    {
        $query = User::query();
        
        // Apply the same filters as the index method
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        
        // Filter by email verification status
        if ($request->filled('email_verified')) {
            if ($request->email_verified === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->email_verified === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }
        
        $users = $query->orderByDesc('created_at')->get();

        // Create new Spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator('International Journal of Intelligent Management and Data Systems Admin')
            ->setLastModifiedBy('International Journal of Intelligent Management and Data Systems Admin')
            ->setTitle('Users Export')
            ->setSubject('Users Data Export')
            ->setDescription('Users data exported from International Journal of Intelligent Management and Data Systems Admin Panel');

        // Set headers
        $headers = [
            'ID',
            'Name',
            'Username',
            'Email',
            'Role',
            'Email Verified',
            'Created Date',
            'Last Login',
            'Status'
        ];

        // Style for headers
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1976D2'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        // Add headers
        foreach ($headers as $columnIndex => $header) {
            $column = chr(65 + $columnIndex); // A, B, C, etc.
            $sheet->setCellValue($column . '1', $header);
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Apply header style
        $sheet->getStyle('A1:I1')->applyFromArray($headerStyle);

        // Add data rows
        $row = 2;
        foreach ($users as $user) {
            $sheet->setCellValue('A' . $row, $user->id);
            $sheet->setCellValue('B' . $row, $user->name);
            $sheet->setCellValue('C' . $row, $user->username ?? 'N/A');
            $sheet->setCellValue('D' . $row, $user->email);
            $sheet->setCellValue('E' . $row, ucfirst($user->role));
            $sheet->setCellValue('F' . $row, $user->email_verified_at ? 'Yes' : 'No');
            $sheet->setCellValue('G' . $row, $user->created_at->format('Y-m-d H:i:s'));
            $sheet->setCellValue('H' . $row, $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : 'Never');
            $sheet->setCellValue('I' . $row, 'Active');
            
            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Create the Excel file
        $writer = new Xlsx($spreadsheet);
        
        // Generate filename with timestamp
        $filename = 'users_export_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        
        // Set headers for download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        // Save file to output
        $writer->save('php://output');
        exit;
    }

    /**
     * Send bulk email to selected users
     */
    public function bulkEmail(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => 'required|string', // JSON string of user IDs
            'email_type' => 'required|in:news,offer,announcement,custom',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'send_test' => 'boolean',
        ]);

        $userIds = json_decode($validated['user_ids'], true);
        
        if (empty($userIds)) {
            return response()->json([
                'success' => false,
                'message' => 'No users selected'
            ]);
        }

        $users = User::whereIn('id', $userIds)->get();
        
        if ($users->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No valid users found'
            ]);
        }

        // If test email is requested, send only to admin
        if ($request->boolean('send_test')) {
            $this->sendBulkEmailToUser(auth()->user(), $validated['subject'], $validated['content'], $validated['email_type']);
            
            return response()->json([
                'success' => true,
                'message' => 'Test email sent to ' . auth()->user()->email
            ]);
        }

        // Send emails to all selected users
        $sentCount = 0;
        $failedCount = 0;

        foreach ($users as $user) {
            try {
                $this->sendBulkEmailToUser($user, $validated['subject'], $validated['content'], $validated['email_type']);
                $sentCount++;
            } catch (\Exception $e) {
                \Log::error('Failed to send bulk email to user', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'error' => $e->getMessage()
                ]);
                $failedCount++;
            }
        }

        $message = "Successfully sent {$sentCount} emails";
        if ($failedCount > 0) {
            $message .= ", {$failedCount} failed";
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'sent_count' => $sentCount,
            'failed_count' => $failedCount
        ]);
    }

    /**
     * Send bulk email to a specific user
     */
    private function sendBulkEmailToUser(User $user, string $subject, string $content, string $emailType)
    {
        // Replace placeholders in content
        $personalizedContent = str_replace(
            ['{name}', '{email}', '{role}'],
            [$user->name, $user->email, ucfirst($user->role)],
            $content
        );

        // Replace placeholders in subject
        $personalizedSubject = str_replace(
            ['{name}', '{email}', '{role}'],
            [$user->name, $user->email, ucfirst($user->role)],
            $subject
        );

        // Check if content contains HTML
        $isHtml = strip_tags($personalizedContent) !== $personalizedContent;

        if ($isHtml) {
            // Send as HTML email
            $emailContent = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .header { background: #1976d2; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background: #f5f5f5; padding: 15px; text-align: center; font-size: 12px; color: #666; }
        .footer a { color: #1976d2; text-decoration: none; }
    </style>
</head>
<body>
    <div class='header'>
        <h1>{$personalizedSubject}</h1>
    </div>
    <div class='content'>
        {$personalizedContent}
    </div>
    <div class='footer'>
        <p><em>This email was sent from the International Journal of Intelligent Management and Data Systems Admin Panel.</em><br>
        <em>If you have any questions, please contact the editorial team.</em></p>
    </div>
</body>
</html>";

            try {
                            \App\Helpers\EmailHelper::sendHtmlWithAdminCopy($emailContent, function ($message) use ($user, $personalizedSubject) {
                $message->to($user->email)
                        ->subject($personalizedSubject)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            }, $personalizedSubject);
            } catch (\Exception $e) {
                \Log::error('Failed to send bulk HTML email', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'subject' => $personalizedSubject,
                    'error' => $e->getMessage()
                ]);
                throw $e;
            }
        } else {
            // Send as plain text email
            $emailContent = "
# {$personalizedSubject}

{$personalizedContent}

---

*This email was sent from the International Journal of Intelligent Management and Data Systems Admin Panel.*
*If you have any questions, please contact the editorial team.*
        ";

            try {
                            \App\Helpers\EmailHelper::sendWithAdminCopy($emailContent, function ($message) use ($user, $personalizedSubject) {
                $message->to($user->email)
                        ->subject($personalizedSubject)
                        ->from(config('mail.from.address'), config('mail.from.name'));
            }, $personalizedSubject);
            } catch (\Exception $e) {
                \Log::error('Failed to send bulk plain text email', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'subject' => $personalizedSubject,
                    'error' => $e->getMessage()
                ]);
                throw $e;
            }
        }
    }
}
