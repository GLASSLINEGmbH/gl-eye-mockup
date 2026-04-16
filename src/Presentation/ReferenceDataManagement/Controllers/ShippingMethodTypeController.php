<?php

declare(strict_types=1);

namespace Src\Presentation\ReferenceDataManagement\Controllers;

use Illuminate\Http\Request;
use Src\Domain\Customers\Entities\ShippingMethodType;

class ShippingMethodTypeController
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:shipping_method_types,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
        ]);

        // Auto-calculate sort_order
        $validated['sort_order'] = ShippingMethodType::max('sort_order') + 1;

        $item = ShippingMethodType::create($validated);

        return back()->with('flash', ['item' => $item, 'message' => 'Shipping method created successfully']);
    }

    public function update(Request $request, int $id)
    {
        $item = ShippingMethodType::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:shipping_method_types,code,'.$id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
        ]);

        $item->update($validated);

        return back();
    }

    public function destroy(int $id)
    {
        $item = ShippingMethodType::findOrFail($id);
        $item->delete();

        return back();
    }
}
