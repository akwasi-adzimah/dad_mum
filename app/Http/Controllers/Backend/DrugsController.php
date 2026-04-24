<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Drugs;

class DrugsController extends Controller
{
    //
    public function AllDrugs(){
        $drugs = Drugs::latest()->get();
        return view('admin.backend.drug.all_drug', compact('drugs'));

    }

    public function AddDrug(){
        return view('admin.backend.drug.add_drugs');
    }
    //End Method

    public function StoreDrug(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'cost' => 'required|string|max:255',
            'stock' => 'required|string|max:255',
        ]);

        try {
            Drugs::create($validated);
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()->withInput()->with([
                'message' => 'Drug could not be added. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        $notification = array(
            'message' => 'Drug Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.drugs')->with($notification);
    }

        public function EditDrug($id){
            $drug = Drugs::findOrFail($id);
            return view('admin.backend.drug.edit_drugs', compact('drug'));
        }

        public function UpdateDrug(Request $request, $id){
            $drug = Drugs::findOrFail($id);
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'price' => 'required|string|max:255',
                'cost' => 'required|string|max:255',
                'stock' => 'required|string|max:255',
            ]);

            try {
                $drug->update($validated);
            } catch (\Throwable $exception) {
                report($exception);

                return redirect()->back()->withInput()->with([
                    'message' => 'Drug could not be updated. Please try again.',
                    'alert-type' => 'error',
                ]);
            }

            $notification = array(
                'message' => 'Drug Updated Successfully',
                'alert-type' => 'success'
            );

            return redirect()->route('all.drugs')->with($notification);
        }

        public function DeleteDrug($id){
            $drug = Drugs::findOrFail($id);

            try {
                $drug->delete();
            } catch (\Throwable $exception) {
                report($exception);

                return redirect()->route('all.drugs')->with([
                    'message' => 'Drug could not be deleted. Please try again.',
                    'alert-type' => 'error',
                    'alert-mode' => 'sweetalert',
                    'alert-title' => 'Delete Failed',
                ]);
            }

            return redirect()->route('all.drugs')->with([
                'message' => 'Drug Deleted Successfully',
                'alert-type' => 'success',
                'alert-mode' => 'sweetalert',
                'alert-title' => 'Deleted',
            ]);
        }
}
