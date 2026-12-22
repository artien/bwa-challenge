<?php

return [
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'exists' => ':Attribute yang dipilih tidak ditemukan.',
    'enum' => ':Attribute yang dipilih tidak valid.',
    'date_format' => ':Attribute tidak sesuai format.',
    'unique' => ':Attribute sudah dipakai.',
    'min' => [
        'numeric' => ':Attribute tidak boleh kurang dari :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'max' => [
        'numeric' => ':Attribute tidak boleh lebih dari :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],

    'attributes' => [
        'email' => 'email',
        'password' => 'password',
        'property_id' => 'properti',
        'period_month' => 'bulan',
        'occupied_units' => 'unit terisi',
        'rent_collected' => 'sewa diterima',
        'rent_outstanding' => 'tunggakan',
        'status' => 'status',
        'notes' => 'catatan',
    ],
];
