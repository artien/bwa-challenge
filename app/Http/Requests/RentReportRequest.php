<?php

namespace App\Http\Requests;

use App\Enums\ReportStatus;
use App\Models\Property;
use App\Models\RentReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Aturan yang sama dipakai saat menambah dan mengubah laporan.
 */
class RentReportRequest extends FormRequest
{
    /** Batas wajar supaya nominal salah ketik tidak melewati kapasitas kolom. */
    private const MAX_RUPIAH = 999_999_999_999;

    public function authorize(): bool
    {
        $report = $this->route('report');

        return $report instanceof RentReport
            ? $this->user()->can('update', $report)
            : $this->user()->can('create', RentReport::class);
    }

    /**
     * Terima nominal dengan titik ribuan, misalnya 72.000.000.
     */
    protected function prepareForValidation(): void
    {
        foreach (['rent_collected', 'rent_outstanding'] as $field) {
            $value = $this->input($field);

            if (is_string($value) && preg_match('/^-?\d{1,3}(\.\d{3})+$/', $value)) {
                $this->merge([$field => str_replace('.', '', $value)]);
            }
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'property_id' => ['bail', 'required', 'integer', Rule::exists('properties', 'id')],
            'period_month' => [
                'bail',
                'required',
                'string',
                'date_format:Y-m',
                function (string $attribute, string $value, callable $fail) {
                    if ($value > now()->format('Y-m')) {
                        $fail('Bulan tidak boleh melewati bulan berjalan.');
                    }
                },
                Rule::unique('rent_reports', 'period_month')
                    ->where('property_id', $this->integer('property_id'))
                    ->ignore($this->route('report')),
            ],
            'occupied_units' => ['bail', 'required', 'integer', 'min:0'],
            'rent_collected' => ['bail', 'required', 'integer', 'min:0', 'max:'.self::MAX_RUPIAH],
            'rent_outstanding' => ['bail', 'required', 'integer', 'min:0', 'max:'.self::MAX_RUPIAH],
            'status' => ['required', Rule::enum(ReportStatus::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Total unit bergantung pada properti yang dipilih, jadi dicek setelah aturan dasar lolos.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->hasAny(['property_id', 'occupied_units'])) {
                return;
            }

            $property = Property::find($this->integer('property_id'));

            if ($this->integer('occupied_units') > $property->total_units) {
                $validator->errors()->add(
                    'occupied_units',
                    "Unit terisi melebihi total unit {$property->name} ({$property->total_units} unit).",
                );
            }
        }];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'property_id.required' => 'Pilih properti.',
            'period_month.required' => 'Pilih bulan laporan.',
            'period_month.unique' => 'Properti ini sudah punya laporan untuk bulan tersebut. Ubah laporan yang ada.',
            'rent_collected.max' => 'Sewa diterima terlalu besar. Periksa jumlah nolnya.',
            'rent_outstanding.max' => 'Tunggakan terlalu besar. Periksa jumlah nolnya.',
        ];
    }
}
