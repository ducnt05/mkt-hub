<?php

namespace App\Http\Controllers;

use App\Models\KpiActual;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KpiActualController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('modules.page', [
            'title' => 'Leads & KPIs',
            'headline' => 'KPI Input',
            'description' => 'Khung nhập số liệu actual cho Lead, MQL, SQL, OPP, Closed Deal và pipeline.',
            'highlights' => [
                'Chuẩn bị form nhập plan/actual theo tuần',
                'Là nguồn dữ liệu cho dashboard funnel',
                'Sẽ ghép tiếp với customer pipeline trong bước sau',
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
    public function show(KpiActual $kpiActual)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KpiActual $kpiActual)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KpiActual $kpiActual)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KpiActual $kpiActual)
    {
        //
    }
}
