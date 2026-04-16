<?php

declare(strict_types=1);

namespace Src\Presentation\ReferenceDataManagement\Controllers;

use Illuminate\Http\Request;
use Src\Domain\Customers\Entities\DeliveryTermType;

class DeliveryTermTypeController
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:delivery_term_types,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
        ]);

        // Auto-calculate sort_order
        $validated['sort_order'] = DeliveryTermType::max('sort_order') + 1;

        $item = DeliveryTermType::create($validated);

        return back()->with('flash', ['item' => $item, 'message' => 'Delivery term created successfully']);
    }

    public function update(Request $request, int $id)
    {
        $item = DeliveryTermType::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:delivery_term_types,code,'.$id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
        ]);

        $item->update($validated);

        return back();
    }

    public function destroy(int $id)
    {
        $item = DeliveryTermType::findOrFail($id);
        $item->delete();

        return back();
    }
}
