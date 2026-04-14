<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockTransactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'product_id'      => 'required|exists:products,id',
            'type'            => 'required|in:in,out',
            'quantity'        => 'required|integer|min:1',
            'price_per_unit'  => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:500',
            'source'          => 'nullable|string|max:50',
            'transaction_date' => 'required|date',
        ];
    }
}
