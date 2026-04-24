<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use App\Models\Prescriptions;
use App\Models\Drugs;
use App\Models\Patient;

class PrescriptionsController extends Controller
{
    //
    public function allPrescriptions()
    {
        $prescriptions = Prescriptions::with(['patient', 'drug'])->latest()->get();
        return view('admin.backend.prescriptions.all_prescriptions', compact('prescriptions'));
    }
    //End method,
    public function addPrescription()
    {
        $patients = Patient::orderBy('name')->get();
        $drugs = Drugs::orderBy('name')->get();

        return view('admin.backend.prescriptions.add_prescription', compact('patients', 'drugs'));
    }
    //End method

    public function viewPrescription($id)
    {
        $prescription = Prescriptions::with(['patient', 'drug'])->findOrFail($id);

        return view('admin.backend.prescriptions.view_prescription', compact('prescription'));
    }
    //End method

    public function storePrescription(Request $request)
    {
        $validated = $request->validate($this->prescriptionValidationRules());

        try {
            DB::transaction(function () use ($validated) {
                $drug = Drugs::lockForUpdate()->findOrFail($validated['drug_id']);

                $this->ensureSufficientStock($drug, (int) $validated['quantity']);
                $this->updateDrugStock($drug, (int) $drug->stock - (int) $validated['quantity']);

                Prescriptions::create($validated);
            });
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()->withInput()->with([
                'message' => 'Prescription could not be added. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        return redirect()->route('all.prescriptions')->with([
            'message' => 'Prescription Added Successfully',
            'alert-type' => 'success',
        ]);
    }

    public function editPrescription($id)
    {
        $prescription = Prescriptions::findOrFail($id);
        $patients = Patient::orderBy('name')->get();
        $drugs = Drugs::orderBy('name')->get();

        return view('admin.backend.prescriptions.edit_prescriptions', compact('prescription', 'patients', 'drugs'));
    }

    public function updatePrescription(Request $request, $id)
    {
        $validated = $request->validate($this->prescriptionValidationRules());

        $prescription = Prescriptions::findOrFail($id);
        try {
            DB::transaction(function () use ($prescription, $validated) {
                $currentDrug = Drugs::lockForUpdate()->findOrFail($prescription->drug_id);
                $currentQuantity = (int) $prescription->quantity;
                $newDrugId = (int) $validated['drug_id'];
                $newQuantity = (int) $validated['quantity'];

                if ((int) $currentDrug->id === $newDrugId) {
                    $availableStock = (int) $currentDrug->stock + $currentQuantity;

                    $this->ensureSufficientStock($currentDrug, $newQuantity, $availableStock);
                    $this->updateDrugStock($currentDrug, $availableStock - $newQuantity);
                } else {
                    $this->updateDrugStock($currentDrug, (int) $currentDrug->stock + $currentQuantity);

                    $newDrug = Drugs::lockForUpdate()->findOrFail($newDrugId);
                    $this->ensureSufficientStock($newDrug, $newQuantity);
                    $this->updateDrugStock($newDrug, (int) $newDrug->stock - $newQuantity);
                }

                $prescription->update($validated);
            });
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()->withInput()->with([
                'message' => 'Prescription could not be updated. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        return redirect()->route('all.prescriptions')->with([
            'message' => 'Prescription Updated Successfully',
            'alert-type' => 'success',
        ]);
    }

     public function DeletePrescription($id){
        $prescription = Prescriptions::findOrFail($id);

        try {
            DB::transaction(function () use ($prescription) {
                $drug = Drugs::lockForUpdate()->find($prescription->drug_id);

                if ($drug) {
                    $this->updateDrugStock($drug, (int) $drug->stock + (int) $prescription->quantity);
                }

                $prescription->delete();
            });
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('all.prescriptions')->with([
                'message' => 'Prescription could not be deleted. Please try again.',
                'alert-type' => 'error',
                'alert-mode' => 'sweetalert',
                'alert-title' => 'Delete Failed',
            ]);
        }

        return redirect()->route('all.prescriptions')->with([
            'message' => 'Prescription Deleted Successfully',
            'alert-type' => 'success',
            'alert-mode' => 'sweetalert',
            'alert-title' => 'Deleted',
        ]);

}

    private function prescriptionValidationRules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'drug_id' => 'required|exists:drugs,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ];
    }

    private function ensureSufficientStock(Drugs $drug, int $requestedQuantity, ?int $availableStock = null): void
    {
        $availableStock = $availableStock ?? (int) $drug->stock;

        if ($requestedQuantity > $availableStock) {
            throw ValidationException::withMessages([
                'quantity' => 'Insufficient stock for ' . $drug->name . '. Available stock: ' . $availableStock . '.',
            ]);
        }
    }

    private function updateDrugStock(Drugs $drug, int $stock): void
    {
        $drug->update([
            'stock' => (string) max(0, $stock),
        ]);
    }
}
