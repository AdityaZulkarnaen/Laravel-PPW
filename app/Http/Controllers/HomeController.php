<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lowongan;

class HomeController extends Controller
{
    /**
     * Display the home page with latest job listings.
     */
    public function index(Request $request)
    {
        // Get search and company filter parameters
        $searchKeyword = $request->get('search');
        $companyFilter = $request->get('company');
        
        // Build query with optional filters
        $query = Lowongan::orderBy('created_at', 'desc');
        
        // Apply search filter
        if ($searchKeyword) {
            $query->where(function($q) use ($searchKeyword) {
                $q->where('title', 'LIKE', "%{$searchKeyword}%")
                  ->orWhere('company', 'LIKE', "%{$searchKeyword}%")
                  ->orWhere('location', 'LIKE', "%{$searchKeyword}%")
                  ->orWhere('job_type', 'LIKE', "%{$searchKeyword}%");
            });
        }
        
        // Apply company filter
        if ($companyFilter && $companyFilter !== 'semua') {
            $query->where('company', $companyFilter);
        }
        
        // Mengambil lowongan dengan filter (tanpa limit jika ada pencarian, dengan limit jika tidak)
        $latestJobs = $searchKeyword ? $query->get() : $query->limit(6)->get();
        
        // Mengambil total lowongan untuk statistik
        $totalJobs = Lowongan::count();
        
        // Mengambil semua perusahaan unik untuk dropdown
        $companies = Lowongan::select('company')
                            ->distinct()
                            ->orderBy('company')
                            ->pluck('company');
        
        // Statistik gaji
        $allJobs = Lowongan::all();
        $salaries = [];
        $totalSalary = 0;
        
        foreach ($allJobs as $job) {
            // Ekstrak angka dari string gaji
            $numericSalary = (int) preg_replace('/[^0-9]/', '', $job->salary);
            if ($numericSalary > 0) {
                $salaries[] = $numericSalary;
                $totalSalary += $numericSalary;
            }
        }
        
        $highestSalary = !empty($salaries) ? max($salaries) : 0;
        $lowestSalary = !empty($salaries) ? min($salaries) : 0;
        
        return view('index', compact(
            'latestJobs', 
            'totalJobs', 
            'companies', 
            'companyFilter',
            'searchKeyword',
            'totalSalary',
            'highestSalary',
            'lowestSalary'
        ));
    }
}