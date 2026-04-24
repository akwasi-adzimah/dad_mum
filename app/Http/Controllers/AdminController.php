<?php

namespace App\Http\Controllers;

use App\Models\Drugs;
use App\Models\Patient;
use App\Models\Prescriptions;
use App\Models\Purchases;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function Dashboard()
    {
        $now = Carbon::now();
        $monthBuckets = collect(range(11, 0))->map(function ($monthsAgo) use ($now) {
            return $now->copy()->startOfMonth()->subMonths($monthsAgo);
        });

        $monthLabels = $monthBuckets->map(fn ($date) => $date->format('M Y'))->values();
        $monthKeys = $monthBuckets->map(fn ($date) => $date->format('Y-m'))->values();
        $reportStartDate = $monthBuckets->first()->copy()->startOfMonth();

        $prescriptionsByMonth = Prescriptions::where('created_at', '>=', $reportStartDate)
            ->get()
            ->groupBy(fn ($prescription) => optional($prescription->created_at)->format('Y-m'))
            ->map(fn ($items) => $items->count());

        $purchasesByMonth = Purchases::where(function ($query) use ($reportStartDate) {
                $query->whereDate('date', '>=', $reportStartDate->toDateString())
                    ->orWhere('created_at', '>=', $reportStartDate);
            })
            ->get()
            ->groupBy(function ($purchase) {
                $sourceDate = $purchase->date ?? $purchase->created_at;

                return optional($sourceDate)->format('Y-m');
            })
            ->map(function ($items) {
                return round($items->sum(fn ($purchase) => (float) $purchase->grand_total), 2);
            });

        $prescriptionSeries = $monthKeys->map(fn ($key) => $prescriptionsByMonth->get($key, 0))->values();
        $purchaseSeries = $monthKeys->map(fn ($key) => $purchasesByMonth->get($key, 0))->values();

        $patients = Patient::all();
        $genderCounts = [
            'Male' => 0,
            'Female' => 0,
            'Other' => 0,
        ];

        foreach ($patients as $patient) {
            $gender = strtolower(trim((string) $patient->gender));

            if ($gender === 'male') {
                $genderCounts['Male']++;
            } elseif ($gender === 'female') {
                $genderCounts['Female']++;
            } else {
                $genderCounts['Other']++;
            }
        }

        $patientDemographicLabels = collect($genderCounts)
            ->filter(fn ($count) => $count > 0)
            ->keys()
            ->values();

        $patientDemographicSeries = collect($genderCounts)
            ->filter(fn ($count) => $count > 0)
            ->values();

        $dashboardStats = [
            'totalPatients' => $patients->count(),
            'totalPrescriptions' => Prescriptions::count(),
            'totalPurchases' => Purchases::count(),
            'totalPurchaseValue' => round((float) Purchases::sum('grand_total'), 2),
            'totalDrugs' => Drugs::count(),
        ];

        return view('admin.index', [
            'dashboardStats' => $dashboardStats,
            'monthLabels' => $monthLabels,
            'prescriptionSeries' => $prescriptionSeries,
            'purchaseSeries' => $purchaseSeries,
            'patientDemographicLabels' => $patientDemographicLabels,
            'patientDemographicSeries' => $patientDemographicSeries,
            'genderCounts' => $genderCounts,
            'dashboardMonth' => $now->format('F Y'),
        ]);
    }
    //End Method

     public function AdminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
    //End Method

    public function AdminProfile(){
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('admin.admin_profile', compact('profileData'));
    }
    //End Method

    public function StoreProfile(Request $request){
        $id = Auth::user()->id;
        $data = User::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $oldPhotoPath = $data->photo;
        if ($request->hasFile('photo')){
            $file = $request->file('photo');
            $filename = date('YmdHi') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/user_images'), $filename);
            $data->photo = 'upload/user_images/' . $filename;
            if ($oldPhotoPath && file_exists(public_path($oldPhotoPath))) {
                unlink(public_path($oldPhotoPath));
            }
        }
        $data->save();

        $notification = array(
            'message' => 'Admin Profile Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.profile')->with($notification);
    }
    //End Method

    public function PasswordUpdate(Request $request){
        $user = Auth::user();
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        $hashedPassword = $user->password;

        if (!Hash::check($request->old_password, $hashedPassword)) {
            $notification = array(
                'message' => 'Old password does not match',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        User::whereId($user->id)->update([
            'password' => Hash::make($request->new_password)
        ]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $notification = array(
            'message' => 'Password updated successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('login')->with($notification);

    }
    //End Method

}
