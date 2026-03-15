<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\ReportCategory;
use App\Interfaces\ReportCategoryRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class ReportCategoryRepository implements ReportCategoryRepositoryInterface
{
    public function getAllReportCategories()
    {
        // eager loading biar $ReportCategory->user tidak N+1
        return ReportCategory::with('user')->get();
    }

    public function getReportCategoryById(int $id)
    {
        return ReportCategory::with('user')->find($id);
    }

    public function createReportCategory(array $data)
    {
       return ReportCategory::create($data);    
    }

    public function updateReportCategory(int $id, array $data)
    {
        $reportCategory = $this->getReportCategoryById($id);    

        return $reportCategory->update($data);
    }

    public function deleteReportCategory(int $id)
    {
        $reportCategory = $this->getReportCategoryById($id);

        $reportCategory->delete();

        return $reportCategory->delete();
    }
}
