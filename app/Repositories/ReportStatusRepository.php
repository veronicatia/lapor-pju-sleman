<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\ReportStatus;
use App\Interfaces\ReportStatusRepositoryInterface;
use Illuminate\Support\Facades\Hash;    

class ReportStatusRepository implements ReportStatusRepositoryInterface
{
    public function getAllReportStatuses()
    {
        // eager loading biar $ReportStatus->user tidak N+1
        return ReportStatus::with('user')->get();
    }

    public function getReportStatusById(int $id)
    {
        return ReportStatus::with('user')->find($id);
    }

    public function createReportStatus(array $data)
    {
       return ReportStatus::create($data);    
    }

    public function updateReportStatus(int $id, array $data)
    {
        $ReportStatus = $this->getReportStatusById($id);    

        return $ReportStatus->update($data);
    }

    public function deleteReportStatus(int $id)
    {
        $ReportStatus = $this->getReportStatusById($id);

        $ReportStatus->delete();
        return $ReportStatus->delete();
    }
}
