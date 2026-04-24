<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Drugs;
use App\Models\Patient;
use App\Models\Purchases_items;
use App\Models\supplier;
use App\Models\Purchases;
use App\Models\Prescriptions;


class Reportscontroller extends Controller
{
    //
    public function allReports(){
        $prescriptionsCount = Prescriptions::with(['patient', 'drug'])->get();
        return view('admin.backend.report.all_report', compact('prescriptionsCount'));
    }
}
