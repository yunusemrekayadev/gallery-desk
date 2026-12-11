<?php

namespace App\Http\Requests;

use App\Models\Exhibition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExhibitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $unique = Rule::unique('exhibitions', 'slug');
        $exhibition = $this->route('exhibition');
        if ($exhibition instanceof Exhibition) {
            $unique->ignore($exhibition);
        }

        return [
            'slug' => ['required', 'string', 'max:80', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $unique],
            'title_en' => ['required', 'string', 'max:120'],
            'title_tr' => ['required', 'string', 'max:120'],
            'description_en' => ['required', 'string', 'max:4000'],
            'description_tr' => ['required', 'string', 'max:4000'],
            'venue_en' => ['required', 'string', 'max:120'],
            'venue_tr' => ['required', 'string', 'max:120'],
            'starts_on' => ['required', 'date_format:Y-m-d'],
            'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
        ];
    }

    public function attributes(): array
    {
        return __('gallery.exhibition_fields');
    }
}
