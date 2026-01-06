<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransactionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:income,expense',
            'description' => 'required|string|max:255',
            'date' => 'required|date|before_or_equal:today',
        ];
    }

    public function messages()
    {
        return [
            'amount.required' => 'Jumlah transaksi harus diisi.',
            'amount.numeric' => 'Jumlah transaksi harus berupa angka.',
            'amount.min' => 'Jumlah transaksi harus lebih besar dari 0.',
            'type.required' => 'Tipe transaksi harus dipilih.',
            'description.required' => 'Deskripsi transaksi harus diisi.',
            'date.required' => 'Tanggal transaksi harus diisi.',
            'date.before_or_equal' => 'Tanggal transaksi tidak boleh lebih dari hari ini.',
        ];
    }
}

