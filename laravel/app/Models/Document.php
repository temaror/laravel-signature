<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'fio',
        'iin',
        'doc_date',
        'body',
        'signature_cms',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'doc_date' => 'date',
        ];
    }

    public function hasSignature(): bool
    {
        return $this->signature_cms !== null && $this->signature_cms !== '';
    }
}
