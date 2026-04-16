<?php

declare(strict_types=1);

namespace Src\Presentation\ReferenceDataManagement\Controllers;

use Illuminate\Http\Request;
use Src\Domain\Customers\Entities\PaymentTermType;

class PaymentTermTypeController
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:payment_term_types,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'days' => 'required|integer|min:0',
            'active' => 'boolean',
        ]);

        // Auto-calculate sort_order
        $validated['sort_order'] = PaymentTermType::max('sort_order') + 1;

        $item = PaymentTermType::create($validated);

        return back()->with('flash', ['item' => $item, 'message' => 'Payment term created successfully']);
    }

    public function update(Request $request, int $id)
    {
        $item = PaymentTermType::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:payment_term_types,code,'.$id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'days' => 'required|integer|min:0',
            'active' => 'boolean',
        ]);

        $item->update($validated);

        return back();
    }

    public function destroy(int $id)
    {
        $item = PaymentTermType::findOrFail($id);
        $item->delete();

        return back();
    }
}
