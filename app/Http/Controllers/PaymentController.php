<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Certificate;
use App\Models\PaymentRecord;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show event registration payment form
     */
    public function showEventPayment(Event $event)
    {
        // Check if event requires payment
        if (!$event->registration_fee || $event->registration_fee <= 0) {
            return redirect()->route('events.register', $event)
                ->with('info', 'This event is free to attend.');
        }

        // Check if user is already registered
        $existingRegistration = Registration::where('event_id', $event->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingRegistration) {
            return redirect()->route('events.show', $event)
                ->with('info', 'You are already registered for this event.');
        }

        $paymentDetails = [
            'item_type' => 'event_registration',
            'item_id' => $event->id,
            'amount' => $event->registration_fee,
            'currency' => 'USD',
            'description' => "Registration for: {$event->title}",
        ];

        return view('payments.event-registration', compact('event', 'paymentDetails'));
    }

    /**
     * Show certificate payment form
     */
    public function showCertificatePayment(Event $event)
    {
        // Check if user attended the event
        $registration = Registration::where('event_id', $event->id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$registration) {
            return redirect()->route('events.show', $event)
                ->with('error', 'You must be registered for this event to request a certificate.');
        }

        // Check if user attended
        if (!$registration->attendance || !$registration->attendance->attended) {
            return redirect()->route('events.show', $event)
                ->with('error', 'You must have attended the event to request a certificate.');
        }

        // Check if certificate already exists
        $existingCertificate = Certificate::where('event_id', $event->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingCertificate) {
            return redirect()->route('certificates.show', $existingCertificate)
                ->with('info', 'You already have a certificate for this event.');
        }

        $certificateFee = $this->getCertificateFee($event);

        if ($certificateFee <= 0) {
            return redirect()->route('certificates.generate', $event)
                ->with('info', 'Certificate is free for this event.');
        }

        $paymentDetails = [
            'item_type' => 'certificate',
            'item_id' => $event->id,
            'amount' => $certificateFee,
            'currency' => 'USD',
            'description' => "Certificate for: {$event->title}",
        ];

        return view('payments.certificate', compact('event', 'paymentDetails', 'certificateFee'));
    }

    /**
     * Process payment details form (UI only - no actual processing)
     */
    public function processPaymentDetails(Request $request)
    {
        $request->validate([
            'item_type' => 'required|in:event_registration,certificate',
            'item_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:credit_card,debit_card,paypal,bank_transfer',
            'cardholder_name' => 'required_if:payment_method,credit_card,debit_card|string|max:255',
            'card_number' => 'required_if:payment_method,credit_card,debit_card|string|size:19', // Formatted: 1234 5678 9012 3456
            'expiry_month' => 'required_if:payment_method,credit_card,debit_card|integer|between:1,12',
            'expiry_year' => 'required_if:payment_method,credit_card,debit_card|integer|min:' . date('Y'),
            'cvv' => 'required_if:payment_method,credit_card,debit_card|string|size:3',
            'billing_address' => 'required|string|max:500',
            'billing_city' => 'required|string|max:100',
            'billing_state' => 'required|string|max:100',
            'billing_zip' => 'required|string|max:20',
            'billing_country' => 'required|string|max:100',
        ]);

        // Create payment record (for tracking purposes)
        $paymentRecord = PaymentRecord::create([
            'user_id' => auth()->id(),
            'item_type' => $request->item_type,
            'item_id' => $request->item_id,
            'amount' => $request->amount,
            'currency' => 'USD',
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'payment_details' => [
                'cardholder_name' => $request->cardholder_name,
                'card_last_four' => $request->payment_method === 'credit_card' || $request->payment_method === 'debit_card'
                    ? substr(str_replace(' ', '', $request->card_number), -4)
                    : null,
                'billing_address' => [
                    'address' => $request->billing_address,
                    'city' => $request->billing_city,
                    'state' => $request->billing_state,
                    'zip' => $request->billing_zip,
                    'country' => $request->billing_country,
                ],
            ],
        ]);

        // Simulate payment processing (in real implementation, integrate with payment gateway)
        $this->simulatePaymentProcessing($paymentRecord);

        return redirect()->route('payments.success', $paymentRecord->id)
            ->with('success', 'Payment details submitted successfully!');
    }

    /**
     * Show payment success page
     */
    public function showSuccess(PaymentRecord $paymentRecord)
    {
        // Ensure user can only see their own payment records
        if ($paymentRecord->user_id !== auth()->id()) {
            abort(403);
        }

        return view('payments.success', compact('paymentRecord'));
    }

    /**
     * Show payment history
     */
    public function showHistory()
    {
        $payments = PaymentRecord::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('payments.history', compact('payments'));
    }

    /**
     * Get certificate fee for event
     */
    private function getCertificateFee(Event $event)
    {
        // Default certificate fee (can be made configurable)
        return 10.00; // $10 USD
    }

    /**
     * Simulate payment processing (for demo purposes)
     */
    private function simulatePaymentProcessing(PaymentRecord $paymentRecord)
    {
        // In a real implementation, this would integrate with:
        // - Stripe, PayPal, Square, etc.
        // - Handle actual payment processing
        // - Update payment status based on gateway response

        // For demo purposes, mark as completed
        $paymentRecord->update([
            'status' => 'completed',
            'transaction_id' => 'demo_' . uniqid(),
            'processed_at' => now(),
        ]);

        // Process the item based on payment type
        if ($paymentRecord->item_type === 'event_registration') {
            $this->processEventRegistration($paymentRecord);
        } elseif ($paymentRecord->item_type === 'certificate') {
            $this->processCertificateRequest($paymentRecord);
        }
    }

    /**
     * Process event registration after payment
     */
    private function processEventRegistration(PaymentRecord $paymentRecord)
    {
        $event = Event::find($paymentRecord->item_id);

        if ($event) {
            Registration::create([
                'user_id' => $paymentRecord->user_id,
                'event_id' => $event->id,
                'registration_date' => now(),
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'payment_record_id' => $paymentRecord->id,
            ]);
        }
    }

    /**
     * Process certificate request after payment
     */
    private function processCertificateRequest(PaymentRecord $paymentRecord)
    {
        $event = Event::find($paymentRecord->item_id);

        if ($event) {
            Certificate::create([
                'user_id' => $paymentRecord->user_id,
                'event_id' => $event->id,
                'certificate_number' => 'CERT-' . strtoupper(uniqid()),
                'issued_date' => now(),
                'status' => 'issued',
                'payment_record_id' => $paymentRecord->id,
            ]);
        }
    }
}
