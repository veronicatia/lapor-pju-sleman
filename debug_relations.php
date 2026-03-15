<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Report;

class DebugRelations extends Command
{
    protected $signature = 'debug:relations {report_id}';
    protected $description = 'Debug relations for a report';

    public function handle()
    {
        $reportId = $this->argument('report_id');
        $report = Report::with(['resident.user'])->find($reportId);

        if (!$report) {
            $this->error("Report with ID {$reportId} not found!");
            return;
        }

        $this->info("=== DEBUG REPORT RELATIONS ===");
        $this->info("Report ID: {$report->id}");
        $this->info("Report Resident ID: {$report->resident_id}");
        
        if ($report->resident) {
            $this->info("\n✓ Resident found:");
            $this->info("  - Resident ID: {$report->resident->id}");
            $this->info("  - User ID: {$report->resident->user_id}");
            
            if ($report->resident->user) {
                $this->info("\n✓ User found:");
                $this->info("  - Name: {$report->resident->user->name}");
                $this->info("  - Email: {$report->resident->user->email}");
            } else {
                $this->error("\n✗ Resident has no user!");
                $this->info("  User ID in database: {$report->resident->user_id}");
                
                $userExists = \App\Models\User::find($report->resident->user_id);
                $this->info("  User exists: " . ($userExists ? 'YES' : 'NO'));
            }
        } else {
            $this->error("\n✗ Report has no resident!");
            $this->info("  Resident ID in database: {$report->resident_id}");
            
            $residentExists = \App\Models\Resident::find($report->resident_id);
            $this->info("  Resident exists: " . ($residentExists ? 'YES' : 'NO'));
        }
    }
}