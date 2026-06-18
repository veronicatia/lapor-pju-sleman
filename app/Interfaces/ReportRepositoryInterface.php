<?php

namespace App\Interfaces;

interface ReportRepositoryInterface
{
    public function getAllReport();
    public function getLatestReports();
    public function getReportByResidentId(string $status);
    public function getReportById(int $id);
    public function getReportByCode(string $code);
    public function getReportByCategory(string $category);
    public function createReport(array $data);
    public function updateReport(int $id, array $data);
    public function deleteReport(int $id);
    public function getReportsByDateRange($startDate, $endDate);
}