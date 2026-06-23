<?php

namespace App\Services;

use App\Http\Requests\Inventory\UpdateInventoryRequest;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function list(): Collection
    {
        return Product::select('id', 'name', 'stock', 'price', 'version')->get();
    }

    public function updateStock(int $id, UpdateInventoryRequest $request): Product
    {
        $validated = $request->validated();
        $updated = DB::transaction(function () use ($id, $validated) {
            $prods = Product::where('id', $id)->where('version', $validated['version'])->update([
                'stock' => $validated['stock'],
                'version' => $validated['version'] + 1,
            ]);
            if ($prods === 0) {
                throw new \DomainException('Product version mismatch. Please refresh and try again.');
            }
            
            return Product::findOrFail($id);
        });
        return $updated;
    }
}
