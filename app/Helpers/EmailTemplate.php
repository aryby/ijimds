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
We look forward to receiving your valuable contributions and thank you for choosing IJEMD as a platform for your research.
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
<b>IJEMD System</b><br>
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
Dear <b>{$user->name}</b>,
<br><br>
We received a request to reset your password for your IJEMD account. If you did not make this request, please ignore this email.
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
<b>IJEMD Team</b><br>
International Journal of Intelligent Management and Data Systems<br>
Email: <a href='mailto:editor@ijimds.org' style='color: #007bff;'>editor@ijimds.org</a><br>
Website: <a href='https://www.ijimds.org' style='color: #007bff;'>https://www.ijimds.org</a>
        ";

        return $content;
    }

    /**
     * Revision notification email for reviewers
     */
    public static function revisionNotification($revision, $reviewer)
    {
        $submission = $revision->submission;
        $referenceNumber = 'EMD-' . str_pad($submission->id, 4, '0', STR_PAD_LEFT);
        $revisionDate = $revision->created_at->format('F d, Y');
        
        $content = "
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Manuscript Revision Submitted - Review Required</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #0084ff 0%, #0071cd 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 25px;
            color: #2c3e50;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #0084ff;
            margin-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 8px;
        }
        .manuscript-details {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            align-items: flex-start;
        }
        .detail-label {
            font-weight: 600;
            color: #495057;
            min-width: 120px;
            flex-shrink: 0;
        }
        .detail-value {
            color: #2c3e50;
            flex: 1;
        }
        .summary-box {
            background-color: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }
        .summary-title {
            font-weight: 600;
            color: #1976d2;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .summary-content {
            color: #2c3e50;
            line-height: 1.7;
        }
        .action-button {
            display: inline-block;
            background: linear-gradient(135deg, #0084ff 0%, #0071cd 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            margin: 20px 0;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 132, 255, 0.3);
            transition: all 0.3s ease;
        }
        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 132, 255, 0.4);
        }
        .footer {
            background-color: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer-content {
            color: #6c757d;
            font-size: 14px;
            line-height: 1.6;
        }
        .footer-links {
            margin-top: 15px;
        }
        .footer-links a {
            color: #0084ff;
            text-decoration: none;
            margin: 0 10px;
        }
        .footer-links a:hover {
            text-decoration: underline;
        }
        .urgent-notice {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
        }
        .urgent-notice strong {
            color: #856404;
        }
        @media (max-width: 600px) {
            .content {
                padding: 20px 15px;
            }
            .header {
                padding: 20px 15px;
            }
            .detail-row {
                flex-direction: column;
            }
            .detail-label {
                min-width: auto;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class='email-container'>
        <div class='header'>
            <h1>📝 Manuscript Revision Submitted</h1>
            <p>Review Required - International Journal of Intelligent Management and Data Systems</p>
        </div>
        
        <div class='content'>
            <div class='greeting'>
                Dear Dr. {$reviewer->name},
            </div>
            
            <div class='urgent-notice'>
                <strong>🔔 Action Required:</strong> A corrected version of the manuscript you are reviewing has been submitted by the author. Your review of this revision is requested.
            </div>
            
            <div class='section'>
                <div class='section-title'>📋 Manuscript Details</div>
                <div class='manuscript-details'>
                    <div class='detail-row'>
                        <div class='detail-label'>Manuscript ID:</div>
                        <div class='detail-value'><strong>{$referenceNumber}</strong></div>
                    </div>
                    <div class='detail-row'>
                        <div class='detail-label'>Title:</div>
                        <div class='detail-value'>{$submission->title}</div>
                    </div>
                    <div class='detail-row'>
                        <div class='detail-label'>Revision Version:</div>
                        <div class='detail-value'><strong>Version {$revision->version_number}</strong></div>
                    </div>
                    <div class='detail-row'>
                        <div class='detail-label'>Submitted:</div>
                        <div class='detail-value'>{$revisionDate}</div>
                    </div>
                </div>
            </div>
            
            <div class='section'>
                <div class='section-title'>📝 Author's Summary of Changes</div>
                <div class='summary-box'>
                    <div class='summary-content'>
                        " . nl2br(htmlspecialchars($revision->change_summary)) . "
                    </div>
                </div>
            </div>
            
            <div class='section'>
                <div class='section-title'>💬 Author's Response to Reviewers</div>
                <div class='summary-box'>
                    <div class='summary-content'>
                        " . nl2br(htmlspecialchars($revision->response_to_reviewers)) . "
                    </div>
                </div>
            </div>
            
            <div class='section'>
                <div class='section-title'>🎯 Next Steps</div>
                <p>Please review the corrected manuscript and provide your feedback on whether the author has adequately addressed your previous concerns.</p>
                
                <a href='" . route('reviewer.revisions.show', $revision->id) . "' class='action-button'>
                    🔍 Access Revision Review
                </a>
                
                <p style='margin-top: 20px; color: #6c757d; font-size: 14px;'>
                    <strong>Note:</strong> You can also access this revision through your reviewer dashboard at any time.
                </p>
            </div>
            
            <div class='section'>
                <div class='section-title'>📞 Need Help?</div>
                <p>If you have any questions or encounter any issues while reviewing the revision, please don't hesitate to contact our editorial team.</p>
            </div>
        </div>
        
        <div class='footer'>
            <div class='footer-content'>
                <strong>Thank you for your continued contribution to the peer review process.</strong>
                <br><br>
                <strong>Editorial Team</strong><br>
                International Journal of Intelligent Management and Data Systems
                <div class='footer-links'>
                    <a href='mailto:editor@ijimds.org'>📧 editor@ijimds.org</a> |
                    <a href='https://www.ijimds.org'>🌐 www.ijimds.org</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
        ";

        return $content;
    }
} 