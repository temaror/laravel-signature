<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'fio' => ['required', 'string', 'max:255'],
            'iin' => ['required', 'digits:12'],
            'doc_date' => ['required', 'date'],
            'body' => ['required', 'string', 'max:10000'],
            'signature_cms' => ['nullable', 'string', 'max:5000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'fio' => 'ФИО',
            'iin' => 'ИИН',
            'doc_date' => 'дата',
            'body' => 'текст',
            'signature_cms' => 'подпись ЭЦП',
        ];
    }
}
