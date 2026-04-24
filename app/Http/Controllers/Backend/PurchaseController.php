<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchases;
use App\Models\PurchaseItem;
use App\Models\Drugs;
use App\Models\supplier;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    //
    public function AllPurchases(){
        $purchases = Purchases::with('supplier')->latest()->get();
        return view('admin.backend.purchases.all_purchases', compact('purchases'));

    }
    //End Method

    public function AddPurchase(){
        $suppliers = supplier::orderBy('name')->get();
        $drugs = Drugs::orderBy('name')->get();

        return view('admin.backend.purchases.add_purchases', compact('suppliers', 'drugs'));
    }
    //End Method

    public function ViewPurchase($id){
        $purchase = Purchases::with(['supplier', 'items.drug'])->findOrFail($id);

        return view('admin.backend.purchases.view_purchase', compact('purchase'));
    }
    //End Method

    public function StorePurchase(Request $request){
        $validated = $request->validate($this->purchaseValidationRules());

        try {
            DB::transaction(function () use ($validated) {
                $purchase = Purchases::create($this->purchasePayload($validated));
                $this->syncPurchaseItems($purchase, $validated['items']);
            });
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()->withInput()->with([
                'message' => 'Purchase could not be added. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        $notification = array(
            'message' => 'Purchase Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.purchases')->with($notification);
    }
    //End Method

    public function EditPurchase($id){
        $purchase = Purchases::with('items.drug')->findOrFail($id);
        $suppliers = supplier::orderBy('name')->get();
        $drugs = Drugs::orderBy('name')->get();

        return view('admin.backend.purchases.edit_purchases', compact('purchase', 'suppliers', 'drugs'));
    }
    //End Method
    public function UpdatePurchase(Request $request, $id){
        $purchase = Purchases::with('items.drug')->findOrFail($id);
        $validated = $request->validate($this->purchaseValidationRules());

        try {
            DB::transaction(function () use ($purchase, $validated) {
                $this->revertPurchaseStock($purchase);
                $purchase->items()->delete();
                $purchase->update($this->purchasePayload($validated));
                $this->syncPurchaseItems($purchase, $validated['items']);
            });
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()->withInput()->with([
                'message' => 'Purchase could not be updated. Please try again.',
                'alert-type' => 'error',
            ]);
        }

        $notification = array(
            'message' => 'Purchase Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.purchases')->with($notification);
    }
    //End Method

    public function DeletePurchase($id){
        $purchase = Purchases::with('items.drug')->findOrFail($id);
        try {
            DB::transaction(function () use ($purchase) {
                $this->revertPurchaseStock($purchase);
                $purchase->delete();
            });
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->route('all.purchases')->with([
                'message' => 'Purchase could not be deleted. Please try again.',
                'alert-type' => 'error',
                'alert-mode' => 'sweetalert',
                'alert-title' => 'Delete Failed',
            ]);
        }

        return redirect()->route('all.purchases')->with([
            'message' => 'Purchase Deleted Successfully',
            'alert-type' => 'success',
            'alert-mode' => 'sweetalert',
            'alert-title' => 'Deleted',
        ]);
    }
    //End Method

    private function purchaseValidationRules(): array
    {
        return [
            'date' => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'note' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.drug_id' => 'required|distinct|exists:drugs,id',
            'items.*.cost' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
        ];
    }

    private function purchasePayload(array $validated): array
    {
        return [
            'date' => $validated['date'],
            'supplier_id' => $validated['supplier_id'],
            'grand_total' => $this->calculateGrandTotal($validated['items']),
            'note' => $validated['note'] ?? null,
        ];
    }

    private function calculateGrandTotal(array $items): float
    {
        return round(
            collect($items)->sum(function ($item) {
                return $this->normalizeMoney($item['cost']) * (int) $item['quantity'];
            }),
            2
        );
    }

    private function syncPurchaseItems(Purchases $purchase, array $items): void
    {
        $items = array_values($items);
        $drugs = Drugs::whereIn('id', collect($items)->pluck('drug_id')->all())->get()->keyBy('id');

        foreach ($items as $item) {
            $drug = $drugs->get((int) $item['drug_id']);

            if (!$drug) {
                throw new \RuntimeException('Selected drug is no longer available.');
            }

            $cost = $this->normalizeMoney($item['cost']);
            $quantity = (int) $item['quantity'];
            $subtotal = round($cost * $quantity, 2);
            $updatedStock = (int) $drug->stock + $quantity;

            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'drug_id' => $drug->id,
                'cost' => $cost,
                'stock' => $updatedStock,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ]);

            $drug->update([
                'cost' => (string) $cost,
                'stock' => (string) $updatedStock,
            ]);
        }
    }

    private function revertPurchaseStock(Purchases $purchase): void
    {
        $purchase->loadMissing('items.drug');

        foreach ($purchase->items as $item) {
            if (!$item->drug) {
                continue;
            }

            $updatedStock = max(0, (int) $item->drug->stock - (int) $item->quantity);

            $item->drug->update([
                'stock' => (string) $updatedStock,
            ]);
        }
    }

    private function normalizeMoney($value): float
    {
        return round((float) $value, 2);
    }
}
