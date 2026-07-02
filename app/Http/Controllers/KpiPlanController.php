<?php

namespace App\Http\Controllers;

use App\Models\KpiPlan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KpiPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('modules.page', [
            'title' => 'KPI Plans',
            'headline' => 'KPI Plan',
            'description' => 'Khung nhập kế hoạch KPI cho các kỳ tuần / tháng / quý / năm.',
            'highlights' => [
                'Target Lead, MQL, SQL, OPP, Closed Deal',
                'Target Pipeline Value và Won Value',
                'Dữ liệu đầu vào cho % đạt kế hoạch',
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(KpiPlan $kpiPlan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KpiPlan $kpiPlan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KpiPlan $kpiPlan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KpiPlan $kpiPlan)
    {
        //
    }
}
