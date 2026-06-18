<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Report;
use App\Models\MCDAResult;
use App\Services\MCDAService;

class RunMCDAForExistingReports extends Command
{
    protected $signature = 'run:mcda';

    protected $description = 'Run MCDA for existing reports';

    public function handle()
    {
        $mcdaService = app(MCDAService::class);

        $reports = Report::whereIn('report_category_id', [7, 3])->get();

        foreach ($reports as $report) {

            $exists = MCDAResult::where('report_id', $report->id)->exists();

            if (!$exists) {
                $mcdaService->analyzeAndStore($report->id);
            }

        }

        $this->info('MCDA selesai dijalankan.');
    }
}