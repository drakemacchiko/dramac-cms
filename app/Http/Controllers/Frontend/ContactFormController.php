<?php

namespace App\Http\Controllers\Frontend;

use App\Models\ContactForm;
use App\Models\ContactFormSubmission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ContactFormController extends Controller
{
    protected $tenant;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->tenant = $request->get('tenant');
            return $next($request);
        });
    }

    public function submit(Request $request, $slug)
    {
        $form = ContactForm::where('tenant_id', $this->tenant->id)
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Rate limiting
        $key = 'contact-form:' . $request->ip() . ':' . $form->id;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => "Too many attempts. Please try again in {$seconds} seconds."
            ]);
        }

        // Build validation rules from form configuration
        $rules = $this->buildValidationRules($form);
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            RateLimiter::hit($key, 60);
            return back()->withErrors($validator)->withInput();
        }

        // Verify reCAPTCHA if enabled
        if ($form->hasRecaptcha()) {
            $this->verifyRecaptcha($request, $form);
        }

        // Save submission
        $submission = ContactFormSubmission::create([
            'contact_form_id' => $form->id,
            'data' => $request->only(array_keys($rules)),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Send notification email
        if ($form->notification_email) {
            $this->sendNotificationEmail($form, $submission);
        }

        RateLimiter::clear($key);

        $successMessage = $form->success_message ?: 'Thank you for your message. We will get back to you soon!';
        
        return back()->with('success', $successMessage);
    }

    protected function buildValidationRules(ContactForm $form): array
    {
        $rules = [];
        $fields = $form->fields ?? [];

        foreach ($fields as $fieldName => $fieldConfig) {
            $fieldRules = [];

            if ($fieldConfig['required'] ?? false) {
                $fieldRules[] = 'required';
            }

            switch ($fieldConfig['type'] ?? 'text') {
                case 'email':
                    $fieldRules[] = 'email';
                    break;
                case 'phone':
                    $fieldRules[] = 'regex:/^[\+]?[1-9][\d]{0,15}$/';
                    break;
                case 'textarea':
                    $fieldRules[] = 'string';
                    $fieldRules[] = 'max:5000';
                    break;
                case 'number':
                    $fieldRules[] = 'numeric';
                    break;
                default:
                    $fieldRules[] = 'string';
                    $fieldRules[] = 'max:255';
            }

            if (!empty($fieldRules)) {
                $rules[$fieldName] = implode('|', $fieldRules);
            }
        }

        return $rules;
    }

    protected function verifyRecaptcha(Request $request, ContactForm $form)
    {
        $recaptchaResponse = $request->input('g-recaptcha-response');
        
        if (!$recaptchaResponse) {
            throw ValidationException::withMessages([
                'recaptcha' => 'Please verify that you are not a robot.'
            ]);
        }

        $secretKey = $form->settings['recaptcha_secret_key'] ?? config('services.recaptcha.secret');
        
        $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?" . http_build_query([
            'secret' => $secretKey,
            'response' => $recaptchaResponse,
            'remoteip' => $request->ip()
        ]));

        $result = json_decode($response, true);

        if (!$result['success']) {
            throw ValidationException::withMessages([
                'recaptcha' => 'reCAPTCHA verification failed. Please try again.'
            ]);
        }
    }

    protected function sendNotificationEmail(ContactForm $form, ContactFormSubmission $submission)
    {
        try {
            $data = $submission->getFormattedData();
            
            Mail::send('emails.contact-form-notification', [
                'form' => $form,
                'submission' => $submission,
                'data' => $data,
                'tenant' => $this->tenant
            ], function ($message) use ($form) {
                $message->to($form->notification_email)
                        ->subject("New contact form submission: {$form->title}");
            });
        } catch (\Exception $e) {
            // Log the error but don't fail the form submission
            logger()->error('Failed to send contact form notification email', [
                'form_id' => $form->id,
                'submission_id' => $submission->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}