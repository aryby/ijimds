# Reviewer Assignment Email Guide

## Overview

When reviewers are assigned to submissions in the International Journal of Intelligent Management and Data Systems system, automatic invitation emails are sent to notify them of their assignment. This guide explains how the email functionality works and how to test it.

## Email Functionality

### When Emails Are Sent

Emails are automatically sent in the following scenarios:

1. **Individual Reviewer Assignment** - When an admin assigns an existing reviewer to a submission
2. **Create and Assign Reviewer** - When an admin creates a new reviewer account from a suggested reviewer
3. **Assign All Reviewers** - When an admin assigns all suggested reviewers at once
4. **Bulk Assign Selected Reviewers** - When an admin selects multiple reviewers to assign
5. **Manual Send Invitations** - When an admin manually triggers sending invitations to all assigned reviewers

### Email Content

The invitation email includes:

- **Greeting** with reviewer's name
- **Submission details** (title, category, author, submission date)
- **Login credentials** (email and password for new accounts)
- **Next steps** for the review process
- **Review deadline** (if set)
- **Contact information**

### Email Configuration

The system uses Laravel's mail configuration from `config/mail.php`. Key settings:

- **Default mailer**: Set via `MAIL_MAILER` environment variable
- **From address**: Set via `MAIL_FROM_ADDRESS` environment variable
- **From name**: Set via `MAIL_FROM_NAME` environment variable

## Testing Email Functionality

### 1. Test Command

Use the provided test command to verify email functionality:

```bash
php artisan test:reviewer-invitation-email {submission_id} {reviewer_email}
```

Example:
```bash
php artisan test:reviewer-invitation-email 1 test@example.com
```

### 2. Manual Testing

1. Go to Admin Dashboard → Submissions → Edit a submission
2. In the "Reviewer Management" section:
   - Assign an existing reviewer
   - Create and assign a new reviewer from suggested reviewers
   - Use bulk assignment to select multiple reviewers
3. Check that confirmation messages mention email sending
4. Verify emails are received (check inbox or logs)

### 3. Email Logging

If using the 'log' mailer, emails are written to:
- `storage/logs/laravel.log`

## Environment Variables

Ensure these environment variables are set in your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@ijimds.com
MAIL_FROM_NAME="International Journal of Intelligent Management and Data Systems Editorial Team"
```

## Troubleshooting

### Common Issues

1. **Emails not sending**
   - Check mail configuration in `.env`
   - Verify SMTP credentials
   - Check Laravel logs for errors

2. **Emails going to spam**
   - Configure proper SPF/DKIM records
   - Use a reputable email service
   - Set proper "From" address

3. **Test command fails**
   - Ensure submission ID exists
   - Check database connection
   - Verify mail configuration

### Debug Steps

1. Check Laravel logs: `tail -f storage/logs/laravel.log`
2. Test mail configuration: `php artisan tinker`
   ```php
   Mail::raw('Test email', function($message) {
       $message->to('test@example.com')->subject('Test');
   });
   ```
3. Verify environment variables: `php artisan config:cache`

## Code Structure

### Controller Methods

- `assignReviewer()` - Assign existing reviewer
- `createAndAssignReviewer()` - Create and assign new reviewer
- `assignAllReviewers()` - Assign all suggested reviewers
- `assignSelectedReviewers()` - Bulk assign selected reviewers
- `sendInvitations()` - Manual send invitations
- `sendReviewerInvitationEmail()` - Private email sending method

### Email Template

The email content is generated in the `sendReviewerInvitationEmail()` method in `SubmissionController.php`. It includes:

- Markdown formatting for readability
- Dynamic content from submission and reviewer data
- Clear call-to-action steps
- Professional formatting

## Security Considerations

1. **Password Generation**: New reviewer accounts get random 8-character passwords
2. **Email Validation**: All email addresses are validated before sending
3. **Error Handling**: Failed emails are logged with detailed error information
4. **Rate Limiting**: Consider implementing rate limiting for email sending

## Future Enhancements

Potential improvements:

1. **Email Templates**: Move email content to Blade templates
2. **Queue System**: Use Laravel queues for better email delivery
3. **Email Tracking**: Track email opens and clicks
4. **Reminder Emails**: Automatic follow-up emails for unresponded invitations
5. **Email Preferences**: Allow reviewers to set email preferences 