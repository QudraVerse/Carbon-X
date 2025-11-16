<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Candidat;
use App\Models\Recruiter;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class DowngradeExpiredPremiumPlans extends Command
{
    protected $signature = 'downgrade:expired-premium';

    protected $description = 'Downgrade candidate and recruiter premium/basic plans to acces_limite after 30 days';

    public function handle()
    {
        $expirationDate = now()->subDays(30);

        $expiredCandidates = Candidat::where('plan', 'premium')
            ->whereNotNull('date_payement')
            ->where('date_payement', '<=', $expirationDate)
            ->get();

        $expiredRecruiters = Recruiter::whereIn('plan', ['premium', 'basic'])
            ->whereNotNull('date_payement')
            ->where('date_payement', '<=', $expirationDate)
            ->get();

        $downgradedCount = 0;

        foreach ($expiredCandidates as $candidate) {
            try {
                $candidate->plan = 'acces_limite';
                $candidate->save();

                $user = User::find($candidate->user_id);
                if ($user) {
                    $user->premium = 0;
                    $user->save();
                }

                $downgradedCount++;

            } catch (\Exception $e) {
                Log::error("Failed to downgrade expired premium plan", [
                    'candidate_id' => $candidate->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        foreach ($expiredRecruiters as $recruiter) {
            try {
                $recruiter->plan = 'acces_limite';
                $recruiter->save();

                $user = User::find($recruiter->user_id);
                if ($user) {
                    $user->premium = 0;
                    $user->save();
                }

                $downgradedCount++;

            } catch (\Exception $e) {
                Log::error("Failed to downgrade expired premium/basic plan", [
                    'recruiter_id' => $recruiter->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return Command::SUCCESS;
    }
}

