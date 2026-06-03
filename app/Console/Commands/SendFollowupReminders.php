<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use MailchimpTransactional\ApiClient;
use Illuminate\Support\Facades\Log;

class SendFollowupReminders extends Command
{
    protected $signature = 'reminders:send-followups';
    protected $description = 'Send follow-up reminder emails for patients 7 days after baseline date using Mailchimp';

    public function handle()
    {
        $today = Carbon::today();

        // Fetch patients who have no followup and reminder not sent
        $patients = Patient::whereNull('date_of_followup')
            ->where('reminder_sent', false)
            ->get();

        if ($patients->isEmpty()) {
            $this->info('No patients found for reminder today.');
            return;
        }

        foreach ($patients as $patient) {
    $baseline = Carbon::parse($patient->date_of_baseline)->startOfDay();
    $today = Carbon::today()->startOfDay();

    $this->info("Patient {$patient->name} - Baseline: {$baseline->toDateString()} | Today: {$today->toDateString()} | Followup date should be: " . $baseline->copy()->addDays(7)->toDateString());

    // Trigger exactly 7 days after baseline
    if ($baseline->copy()->addDays(7)->isSameDay($today)) {
        $this->info('✅ Entered IF block for: ' . $patient->name);

        $user = User::find($patient->user_id);
        if ($user && $user->email) {
            try {
                $mailchimp = new ApiClient();
                $mailchimp->setApiKey(env('MAILCHIMP_TRANSACTIONAL_APIKEY'));

                $message = [
                    "from_email" => "info@qv.dermcare-trial.medcon.ae",
                    "subject" => "Reminder for Follow-up",
                    "html" => "
                        <p>Hi {$user->name},</p>
                        <p>Follow-up visit for patient <strong>{$patient->name}</strong> (ID: <strong>{$patient->patient_id}</strong>) is due today.</p>
                        <br>
                        <p>Best Regards,<br>Dermcare Trial Team</p>
                    ",
                    "to" => [
                        [
                            "email" => $user->email,
                            "name" => $user->name,
                            "type" => "to"
                        ]
                    ]
                ];

                $response = $mailchimp->messages->send(["message" => $message]);
                $patient->update(['reminder_sent' => true]);

                $this->info("Reminder sent to {$user->email} for patient {$patient->name}");
                Log::info("Follow-up reminder sent", [
                    'user_email' => $user->email,
                    'patient_id' => $patient->patient_id,
                    'response' => $response
                ]);
            } catch (\Exception $e) {
                Log::error('Mailchimp API Error', [
                    'error' => $e->getMessage(),
                    'patient_id' => $patient->patient_id,
                    'user_id' => $patient->user_id
                ]);
                $this->error("Failed to send reminder for {$patient->name}: " . $e->getMessage());
            }
        }
    }
}


        $this->info('Follow-up reminder check complete.');
    }

}