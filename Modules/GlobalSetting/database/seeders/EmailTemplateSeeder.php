<?php

namespace Modules\GlobalSetting\database\seeders;

use Illuminate\Database\Seeder;
use Modules\GlobalSetting\app\Models\EmailTemplate;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'name'    => 'approved_withdraw',
                'subject' => 'Withdraw Request Approval',
                'message' => '<p>Dear {{user_name}},</p>
                <p>We are happy to say that, we have send a withdraw amount to your provided bank information.</p>
                <p>Thanks &amp; Regards</p>
                <p>Degmark</p>',
            ],
            [
                'name' => 'blog_comment',
                'subject' => 'New Blog Comment',
                'message' => '<p>Hello {{admin_name}},</p>
                <p> A new pending comment has been added by <b>{{user_name}}</b> on <a href="{{link}}">{{blog_title}}</a></p>',
            ],
            [
                'name' => 'contact_mail',
                'subject' => 'Contact Email',
                'message' => '<p>Hello there,</p>
                <p>Mr. {{name}} has sent a new message. you can see the message details below.&nbsp;</p>
                <p>Email: {{email}}</p>
                <p>Phone: {{phone}}</p>
                <p>Subject: {{subject}}</p>
                <p>Message: {{message}}</p>',
            ],
            [
                'name' => 'password_reset',
                'subject' => 'Password Reset',
                'message' => '<p>Dear {{user_name}},</p>
                <p>Do you want to reset your password? Please Click the following link and Reset Your Password.</p>',
            ],
            [
                'name' => 'social_login',
                'subject' => 'Social Login',
                'message' => '<p>Hello {{user_name}},</p>
                <p>Welcome to {{app_name}}! Your account has been created successfully.</p>
                <p>Your email: <b>{{email}}</b></p>
                <p>Your password: <b>{{password}}</b></p>
                <p>You can log in to your account at <a href="https://degmark.websolutionus.com">https://degmark.websolutionus.com</a></p>
                <p>Thank you for joining us.</p>',
            ],
            [
                'name' => 'subscribe_notification',
                'subject' => 'Subscribe Notification',
                'message' => '<p>Hi there, Congratulations! Your Subscription has been created successfully. Please Click the following link and Verified Your Subscription. If you will not approve this link, you can not get any newsletter from us.</p>',
            ],
            [
                'name' => 'user_verification',
                'subject' => 'User Verification',
                'message' => '<p>Dear {{user_name}},</p>
                <p>Congratulations! Your account has been created successfully. Please click the following link to activate your account.</p>',
            ],
            [
                'name' => 'order_completed',
                'subject' => 'Your order has been placed',
                'message' => '<p>HI, {{name}}</p>
                <p>Invoice ID: {{order_id}}</p>
                <p>paid amount: {{paid_amount}}</p>
                <p>payment method: {{payment_method}}</p>',
            ],
            [
                'name' => 'payment_status',
                'subject' => 'Update Payment Status',
                'message' => '<p>HI, {{name}}</p>
                <p>Invoice ID: {{order_id}}</p>
                <p>paid amount: {{paid_amount}}</p>
                <p>payment status: {{payment_status}}</p>',
            ],
            [
                'name' => 'new_product_submission',
                'subject' => 'New Product Submission',
                'message' => '<p>Hello,</p>
                <p>{{author}} has submitted a new product for review. You can find the details below:</p>
                <p><strong>Product Name:</strong> {{product_name}}</p>
                <p><strong>Review Link:</strong> <a href="{{review_link}}">{{review_link}}</a></p>
                <p>Please review and take the necessary action.</p>',
            ],
            [
                'name' => 'product_resubmission',
                'subject' => 'Product Resubmission',
                'message' => '<p>Hello,</p>
                <p>{{author}} has resubmitted a product for review. Please find the details below:</p>
                <p><strong>Product Name:</strong> {{product_name}}</p>
                <p><strong>Review Link:</strong> <a href="{{review_link}}">{{review_link}}</a></p>
                <p>Kindly review and take the necessary action.</p>',
            ],
            [
                'name' => 'product_soft_rejection',
                'subject' => 'Product Soft Rejected',
                'message' => '<p>Hello {{author}},</p>
                <p>Your product has been soft rejected. Please review the feedback below and make the necessary changes before resubmitting.</p>
                <p><strong>Product Name:</strong> {{product_name}}</p>
                <p><strong>Reason for Rejection:</strong> {{rejection_reason}}</p>
                <p>Once updated, you can resubmit your product for further review.</p>
                <p>Thank you!</p>',
            ],
            [
                'name' => 'product_hard_rejection',
                'subject' => 'Product Hard Rejected',
                'message' => '<p>Hello {{author}},</p>
                <p>Unfortunately, your product has been hard rejected and cannot be resubmitted. Please find the details below:</p>
                <p><strong>Product Name:</strong> {{product_name}}</p>
                <p><strong>Reason for Rejection:</strong> {{rejection_reason}}</p>
                <p>If you have any questions, feel free to reach out.</p>
                <p>Thank you for your understanding.</p>',
            ],
            [
                'name' => 'product_approved',
                'subject' => 'Product Approved',
                'message' => '<p>Hello {{author}},</p>
                <p>Great news! Your product has been approved and is now live.</p>
                <p><strong>Product Name:</strong> {{product_name}}</p>
                <p><strong>Product Link:</strong> <a href="{{product_link}}">{{product_link}}</a></p>
                <p>Thank you for your contribution!</p>',
            ],
            [
                'name' => 'product_deleted',
                'subject' => 'Product Deleted',
                'message' => '<p>Hello {{author}},</p>
                <p>Your product has been removed from the platform. Please find the details below:</p>
                <p><strong>Product Name:</strong> {{product_name}}</p>
                <p><strong>Reason for Deletion:</strong> {{deletion_reason}}</p>
                <p>If you have any questions, feel free to reach out.</p>
                <p>Thank you.</p>',
            ],
            [
                'name' => 'product_updated',
                'subject' => 'Product Updated Successfully',
                'message' => '<p>Hello {{author}},</p>
                <p>Your product has been successfully updated. Please find the details below:</p>
                <p><strong>Product Name:</strong> {{product_name}}</p>
                <p><strong>Product Link:</strong> <a href="{{product_link}}">{{product_link}}</a></p>
                <p>If you did not make this change or need further assistance, please contact support.</p>
                <p>Thank you!</p>',
            ],
            [
                'name' => 'product_updated_rejection',
                'subject' => 'Product Update Rejected',
                'message' => '<p>Hello {{author}},</p>
                <p>Unfortunately, your product update has been rejected. Please find the details below:</p>
                <p><strong>Product Name:</strong> {{product_name}}</p>
                <p><strong>Reason for Rejection:</strong> {{rejection_reason}}</p>
                <p>If you have any questions, feel free to reach out.</p>
                <p>Thank you for your understanding.</p>',
            ],
            [
                'name' => 'kyc_submission',
                'subject' => 'KYC Submission Notification',
                'message' => '<p>Hello Admin,</p>
                <p>{{user}} has submitted their KYC documents for verification. Kindly take the necessary action at your earliest convenience. If you have any questions, feel free to reach out.</p>
                <p><strong>Review Link:</strong> <a href="{{review_link}}">{{review_link}}</a></p>',
            ],
            [
                'name' => 'kyc_approved',
                'subject' => 'KYC Approved Notification',
                'message' => '<p>Hello {{user}},</p>
                <p>Congratulations! Your KYC verification has been successfully approved.</p>
                <p>You now have full access to our platform without any restrictions. Thank you for completing the verification process.</p>',
            ],
            [
                'name' => 'kyc_rejection',
                'subject' => 'kyc Rejected Notification',
                'message' => '<p>Hello {{user}},</p>
                <p>We regret to inform you that your KYC verification has been rejected.</p>
                <p><strong>Reason for Rejection:</strong> {{rejection_reason}}</p>
                <p>You may resubmit your documents for verification. Please ensure that all required information is accurate and meets the necessary guidelines.</p>
                <p>If you have any questions or need assistance, feel free to contact our support team.</p>',
            ],
            [
                'name' => 'order_status',
                'subject' => 'Order Status Update',
                'message' => '<p>Dear {{user_name}},</p>
                <p>Your order #{{order_id}} is now <b>{{order_status}}</b>.</p>',
            ],
            [
                'name' => 'approved_payment',
                'subject' => 'Payment Approved',
                'message' => '<p>Dear {{user_name}},</p>
                <p>Your order #{{order_id}} payment is approved.</p></p>',
            ],
            [
                'name' => 'reject_payment',
                'subject' => 'Payment Reject',
                'message' => '<p>Dear {{user_name}},</p>
                <p>Your order #{{order_id}} payment is rejected.</p>',
            ],
        ];

        foreach ($templates as $index => $template) {
            $new_template = new EmailTemplate();
            $new_template->name = $template['name'];
            $new_template->subject = $template['subject'];
            $new_template->message = $template['message'];
            $new_template->save();
        }
    }
}
