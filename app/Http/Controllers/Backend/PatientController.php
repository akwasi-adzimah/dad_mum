<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Patient;
use App\Models\Prescriptions;

class PatientController extends Controller
{
    //
    public function AllPatients(){
        $patients = Patient::latest()->get();
        return view('admin.backend.patient.all_patients', compact('patients'));

    }
    //End Method

    public function AddPatient(){
        return view('admin.backend.patient.add_patient');
    }
    //End Method

    public function ViewPatient($id){
        $patient = Patient::findOrFail($id);
        $prescriptions = Prescriptions::with('drug')
            ->where('patient_id', $patient->id)
            ->latest()
            ->get();

        return view('admin.backend.patient.view_patient', compact('patient', 'prescriptions'));
    }
    //End Method

    public function StorePatient(Request $request){
        $validated = $request->validate([
            'patient_code' => 'required|string|max:255|unique:patients,patient_code',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:patients,email',
            'phone' => 'required|regex:/^[0-9]{10}$/',
            'address' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'hospital_id' => 'required|string|max:255',
        ]);

        $validated['date_of_birth'] = Carbon::parse($validated['date_of_birth'])->toDateString();

        try {
            Patient::create($validated);
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()->withInput()->with([
                'message' => 'Patient could not be added. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        $notification = array(
            'message' => 'Patient Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.patients')->with($notification);
    }
    //End Method

    public function EditPatient($id){
        $patient = Patient::findOrFail($id);

        if (filled($patient->date_of_birth)) {
            $patient->date_of_birth = Carbon::parse($patient->date_of_birth)->toDateString();
        }

        return view('admin.backend.patient.edit_patient', compact('patient'));
    }
    //End Method

    public function UpdatePatient(Request $request, $id){
        $patient = Patient::findOrFail($id);
        $validated = $request->validate([
            'patient_code' => 'required|string|max:255|unique:patients,patient_code,' . $patient->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:patients,email,' . $patient->id,
            'phone' => 'required|regex:/^[0-9]{10}$/',
            'address' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'hospital_id' => 'required|string|max:255',
        ]);

        $validated['date_of_birth'] = Carbon::parse($validated['date_of_birth'])->toDateString();

        try {
            $patient->update($validated);
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()->withInput()->with([
                'message' => 'Patient could not be updated. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        $notification = array(
            'message' => 'Patient Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.patients')->with($notification);
    }
    //End Method

    public function DeletePatient($id){
        $patient = Patient::findOrFail($id);

        try {
            $patient->delete();
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('all.patients')->with([
                'message' => 'Patient could not be deleted. Please try again.',
                'alert-type' => 'error',
                'alert-mode' => 'sweetalert',
                'alert-title' => 'Delete Failed',
            ]);
        }

        return redirect()->route('all.patients')->with([
            'message' => 'Patient Deleted Successfully',
            'alert-type' => 'success',
            'alert-mode' => 'sweetalert',
            'alert-title' => 'Deleted',
        ]);
    }
    //End Method
}
