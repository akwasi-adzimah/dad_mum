<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Supplier;

class SupplierController extends Controller
{
    //
    public function AllSuppliers(){
        $suppliers = Supplier::latest()->get();
        return view('admin.backend.suppliers.all_suppliers', compact('suppliers'));

    }
    public function AddSupplier(){
        return view('admin.backend.suppliers.add_suppliers');
    }
    //End Method

    public function StoreSupplier(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:suppliers,email',
            'phone' => 'required|regex:/^[0-9]{10}$/',
            'address' => 'required|string|max:255',
        ]);

        try {
            Supplier::create($validated);
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()->withInput()->with([
                'message' => 'Supplier could not be added. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        $notification = array(
            'message' => 'Supplier Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.suppliers')->with($notification);
    }

    public function EditSupplier($id){
        $supplier = Supplier::findOrFail($id);
        return view('admin.backend.suppliers.edit_suppliers', compact('supplier'));
    }

    public function UpdateSupplier(Request $request, $id){
        $supplier = Supplier::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:suppliers,email,'.$supplier->id,
            'phone' => 'required|regex:/^[0-9]{10}$/',
            'address' => 'required|string|max:255',
        ]);

        try {
            $supplier->update($validated);
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()->withInput()->with([
                'message' => 'Supplier could not be updated. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        $notification = array(
            'message' => 'Supplier Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.suppliers')->with($notification);
    }

    public function DeleteSupplier($id){
        $supplier = Supplier::findOrFail($id);

        try {
            $supplier->delete();
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('all.suppliers')->with([
                'message' => 'Supplier could not be deleted. Please try again.',
                'alert-type' => 'error',
                'alert-mode' => 'sweetalert',
                'alert-title' => 'Delete Failed',
            ]);
        }

        return redirect()->route('all.suppliers')->with([
            'message' => 'Supplier Deleted Successfully',
            'alert-type' => 'success',
            'alert-mode' => 'sweetalert',
            'alert-title' => 'Deleted',
        ]);
    }
}
