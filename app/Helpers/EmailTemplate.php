<?php

namespace App\Helpers;

class EmailTemplate
{
    /**
     * Author registration successful email
     */
    public static function authorRegistration($user, $password = null)
    {
        $content = "
Dear {$user->name},
<br><br>
Thank you for registering with the International Journal of Intelligent Management and Data Systems.
<br><br>
We are pleased to confirm that your author account has been successfully created on our journal's submission platform. You may now log in to submit new manuscripts, track the status of your submissions, and communicate with our editorial team.
<br><br>
<b>Your Registration Details:</b><br>
- <b>Registered Name:</b> {$user->name}<br>
- <b>Username:</b> " . ($user->username ?: $user->email) . "<br>
- <b>Registration Date:</b> " . $user->created_at->format('F d, Y') . "<br>
- <b>Website:</b> https://www.ijimds.org<br>
<br>
To submit your manuscript, please log in to your account and follow the submission steps provided in the author guidelines.
<br><br>
🔗 <b>Login here:</b> <a href='https://www.ijimds.org/login' style='color: #007bff;'>https://www.ijimds.org/login</a><br>
📄 <b>Submission Guidelines:</b> <a href='https://ijimds.org/guide-for-authors' style='color: #007bff;'>https://ijimds.org/guide-for-authors</a><br>
<br>
If you have any questions or require assistance, feel free to contact us at <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a>.
<br><br>
We look forward to receiving your valuable contributions and thank you for choosing IJIMDS as a platform for your research.
<br><br>
Best regards,
<br><br>
<b>Editorial Office</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a><br>
Website: <a href='https://www.ijimds.org' style='color: #007bff;'>https://www.ijimds.org</a>
        ";

        return $content;
    }

    /**
     * Reviewer registration successful email
     */
    public static function reviewerRegistration($user, $password)
    {
        $content = "
Dear {$user->name},
<br><br>
We are pleased to inform you that your registration as a reviewer for the International Journal of Intelligent Management and Data Systems has been successfully completed.
<br><br>
Your expertise is highly valued, and we appreciate your willingness to contribute to the peer review process. As a reviewer, your insights will play a critical role in maintaining the academic rigor and quality of the journal.
<br><br>
You can now access your reviewer account through our submission and review system at: <a href='https://ijimds.org/login' style='color: #007bff;'>https://ijimds.org/login</a>
<br><br>
<b>Reviewer Login Details:</b><br>
- <b>Username:</b> " . ($user->username ?: $user->email) . "<br>
- <b>Password:</b> {$password}<br>
<br>
If you have any questions or encounter any issues, please feel free to contact us at <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a>.
<br><br>
Thank you once again for joining our reviewer community. We look forward to your valuable contributions.
<br><br>
Best regards,
<br><br>
<b>Editorial Office</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a><br>
Website: <a href='https://www.ijimds.org' style='color: #007bff;'>https://www.ijimds.org</a>
        ";

        return $content;
    }

    /**
     * New reviewer account creation and assignment email
     */
    public static function newReviewerAssignment($assignment, $password)
    {
        $submission = $assignment->submission;
        $reviewer = $assignment->reviewer;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $dueDate = $assignment->review_due_at ? $assignment->review_due_at->format('F d, Y') : 'To be determined';
        
        $content = "
Dear {$reviewer->name},
<br><br>
We are pleased to inform you that you have been selected as a reviewer for the International Journal of Intelligent Management and Data Systems. A reviewer account has been created for you, and you have been assigned to review a manuscript.
<br><br>
<b>Manuscript Details:</b><br>
- <b>Title:</b> \"{$submission->title}\"<br>
- <b>Manuscript ID:</b> {$referenceNumber}<br>
- <b>Review Due Date:</b> {$dueDate}<br>
<br>
<b>Your Account Login Details:</b><br>
- <b>Username:</b> " . ($reviewer->username ?: $reviewer->email) . "<br>
- <b>Password:</b> {$password}<br>
- <b>Login URL:</b> <a href='https://ijimds.org/login' style='color: #007bff;'>https://ijimds.org/login</a><br>
<br>
<b>Next Steps:</b><br>
1. Login to your reviewer dashboard using the credentials above<br>
2. Navigate to your assigned submissions<br>
3. Download and review the manuscript<br>
4. Submit your review comments and recommendation within 14 days<br>
<br>
Your expertise is highly valued, and we believe you will provide valuable insights to ensure the quality and relevance of this research.
<br><br>
If you have any questions or encounter any issues, please feel free to contact us at <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a>.
<br><br>
Thank you for your valuable contribution to our peer review process.
<br><br>
Best regards,
<br><br>
<b>Editorial Office</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a><br>
Website: <a href='https://www.ijimds.org' style='color: #007bff;'>https://www.ijimds.org</a>
        ";

        return $content;
    }

    /**
     * Reviewer invitation email
     */
    public static function reviewerInvitation($assignment)
    {
        $submission = $assignment->submission;
        $reviewer = $assignment->reviewer;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $dueDate = $assignment->review_due_at ? $assignment->review_due_at->format('F d, Y') : 'To be determined';
        
        $content = "
Dear Dr. {$reviewer->name},
<br><br>
I hope this message finds you well.
<br><br>
On behalf of the Editorial Board of the International Journal of Intelligent Management and Data Systems, I am pleased to invite you to review a manuscript that has been submitted for possible publication in our journal.
<br><br>
<b>Manuscript Title:</b> \"{$submission->title}\"<br>
<b>Manuscript ID:</b> {$referenceNumber}<br>
<b>Abstract:</b> {$submission->abstract}<br>
<br>
Given your expertise, we believe you would provide valuable insights and constructive feedback to ensure the quality and relevance of the research.
<br><br>
Should you accept this invitation, we kindly ask that you complete your review within 14 days from the date of acceptance.
<br><br>
To respond to this invitation and access the manuscript, please log into our submission system:
<br><br>
<b>Reviewer Login Details:</b><br>
- <b>Username:</b> " . ($reviewer->username ?: $reviewer->email) . "<br>
- <b>Password:</b> " . ($assignment->password ?? 'Your account password') . "<br>
<br>
<b>Next Steps:</b><br>
1. Login to your reviewer dashboard at: <a href='https://ijimds.org/login' style='color: #007bff;'>https://ijimds.org/login</a><br>
2. Navigate to your assigned submissions<br>
3. Download and review the manuscript<br>
4. Submit your review comments and recommendation<br>
<br>
We appreciate your time and dedication to supporting scholarly publishing, and we hope you will be able to assist us in this important process.
<br><br>
Please don't hesitate to contact us if you have any questions or require further information.
<br><br>
Warm regards,
<br><br>
<b>Editorial Office</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a><br>
Website: <a href='https://www.ijimds.org' style='color: #007bff;'>https://www.ijimds.org</a>
        ";

        return $content;
    }

    /**
     * Review completion confirmation email
     */
    public static function reviewCompletion($assignment)
    {
        $submission = $assignment->submission;
        $reviewer = $assignment->reviewer;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        
        $content = "
Dear {$reviewer->name},
<br><br>
We would like to extend our sincere appreciation for your valuable contribution to the peer review process of the International Journal of Intelligent Management and Data Systems. This is to confirm that your review for the manuscript titled:
<br><br>
<b>Manuscript Title:</b> \"{$submission->title}\"<br>
<b>Manuscript ID:</b> {$referenceNumber}<br>
<br>
has been successfully received and marked as complete in our editorial system.
<br><br>
Your expert insights and constructive feedback are instrumental in maintaining the quality and integrity of our publication. We truly appreciate the time and effort you devoted to this task.
<br><br>
If you have any questions or would like to access your completed review, you may log in to your account at: <a href='https://www.ijimds.org/login' style='color: #007bff;'>https://www.ijimds.org/login</a>
<br><br>
Once again, thank you for your valuable service to the academic community.
<br><br>
With kind regards
<br><br>
<b>Editorial Office</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a><br>
Website: <a href='https://www.ijimds.org' style='color: #007bff;'>https://www.ijimds.org</a>
        ";

        return $content;
    }

    /**
     * Review reminder email
     */
    public static function reviewReminder($assignment)
    {
        $submission = $assignment->submission;
        $reviewer = $assignment->reviewer;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $responseDeadline = $assignment->invited_at->addDays(7)->format('F d, Y');
        
        $content = "
Dear {$reviewer->name},
<br><br>
I hope this message finds you well.
<br><br>
I am writing to kindly remind you of our recent invitation to review the manuscript titled:
<br><br>
<b>Manuscript Title:</b> \"{$submission->title}\"<br>
<b>Manuscript ID:</b> {$referenceNumber}<br>
<br>
submitted to the International Journal of Intelligent Management and Data Systems.
<br><br>
We greatly value your expertise in the field and believe your review would provide valuable insights to support the editorial decision. If you are available to review the manuscript, we would be grateful if you could confirm your acceptance by {$responseDeadline}. The review itself would ideally be submitted within 14 days after your confirmation.
<br><br>
To respond or access the manuscript, please log into the journal's submission system:
<br><br>
<b>Reviewer Login Details:</b><br>
- <b>Username:</b> " . ($reviewer->username ?: $reviewer->email) . "<br>
- <b>Password:</b> " . ($assignment->password ?? 'Your account password') . "<br>
<br>
<b>Next Steps:</b><br>
1. Login to your reviewer dashboard at: <a href='https://ijimds.org/login' style='color: #007bff;'>https://ijimds.org/login</a><br>
2. Navigate to your assigned submissions<br>
3. Download and review the manuscript<br>
4. Submit your review comments and recommendation<br>
<br>
We thank you in advance for considering this invitation and for your contribution to the academic community.
<br><br>
Warm regards,
<br><br>
<b>Editorial Office</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a><br>
Website: <a href='https://www.ijimds.org' style='color: #007bff;'>https://www.ijimds.org</a>
        ";

        return $content;
    }

    /**
     * Submission acknowledgment email
     */
    public static function submissionAcknowledgment($submission)
    {
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        
        $content = "
Dear {$submission->user->name},
<br><br>
We are pleased to inform you that your manuscript titled:
<br><br>
\"{$submission->title}\"
<br><br>
has been successfully received via our online submission system for consideration in the International Journal of Intelligent Management and Data Systems.
<br><br>
<b>Manuscript ID:</b> {$referenceNumber}<br>
<b>Date of Submission:</b> {$submission->submission_date->format('F d, Y')}<br>
<b>Corresponding Author:</b> {$submission->user->name} & {$submission->user->email}<br>
<br>
Your manuscript is currently under initial editorial screening. You will be notified once it is assigned to an editor or reviewers. Please ensure that any further communication regarding this manuscript includes the manuscript ID mentioned above.
<br><br>
We appreciate your interest in publishing with International Journal of Intelligent Management and Data Systems and look forward to reviewing your valuable contribution.
<br><br>
If you have any questions regarding the status of your submission, please do not hesitate to contact us at <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a>.
<br><br>
Kind regards,
<br><br>
<b>Editorial Office</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a><br>
Website: <a href='https://www.ijimds.org' style='color: #007bff;'>https://www.ijimds.org</a>
        ";

        return $content;
    }



    /**
     * Legacy methods for backward compatibility
     */
    public static function userRegistration($user, $password = null)
    {
        if ($user->role === 'reviewer') {
            return self::reviewerRegistration($user, $password);
        }
        return self::authorRegistration($user, $password);
    }

    public static function submissionConfirmation($submission)
    {
        return self::submissionAcknowledgment($submission);
    }

    public static function reviewerAssignment($assignment)
    {
        return self::reviewerInvitation($assignment);
    }

    public static function reviewerFeedback($submission, $assignment)
    {
        return self::reviewCompletion($assignment);
    }

    public static function adminNewSubmission($submission)
    {
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        
        $content = "
Dear Admin,

A new manuscript has been submitted to the International Journal of Intelligent Management and Data Systems and requires your attention.

<b>Submission Details:</b><br>
- <b>Manuscript ID:</b> {$referenceNumber}<br>
- <b>Title:</b> {$submission->title}<br>
- <b>Author:</b> {$submission->user->name}<br>
- <b>Email:</b> {$submission->user->email}<br>
- <b>Category:</b> " . ($submission->category ? $submission->category->name : 'N/A') . "<br>
- <b>Submission Date:</b> {$submission->submission_date->format('F d, Y H:i')}<br>";

        if ($submission->abstract) {
            $content .= "
- <b>Abstract:</b> " . substr($submission->abstract, 0, 200) . "...<br>";
        }

        $content .= "
<br>
<b>Required Actions:</b><br>
- Review the manuscript for initial screening<br>
- Assign appropriate reviewers<br>
- Set review deadlines<br>
- Monitor the review process<br>
<br>
Please take the necessary actions to ensure timely processing of this submission.
<br><br>
Best regards,
<br><br>
<b>IJIMDS System</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: editor@ijimds.org<br>
Website: https://www.ijimds.org
        ";

        return $content;
    }

    public static function passwordReset($user, $token)
    {
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);
        
        $content = "
Dear {$user->name},
<br><br>
We received a request to reset your password for your IJIMDS account. If you did not make this request, please ignore this email.
<br><br>
<b>Password Reset Request:</b><br>
- <b>Account:</b> {$user->email}<br>
- <b>Request Date:</b> " . now()->format('F d, Y H:i') . "<br>
- <b>Expires:</b> " . now()->addHour()->format('F d, Y H:i') . "<br>
<br>
To reset your password, click the link below:
<br><br>
🔗 <b>Reset Password:</b> <a href='{$resetUrl}' style='color: #007bff;'>{$resetUrl}</a><br>
<br>
This password reset link will expire in 60 minutes for security reasons.
<br><br>
If you're having trouble clicking the link, copy and paste the following URL into your web browser: {$resetUrl}
<br><br>
Best regards,
<br><br>
<b>IJIMDS Team</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a><br>
Website: <a href='https://www.ijimds.org' style='color: #007bff;'>https://www.ijimds.org</a>
        ";

        return $content;
    }
} 