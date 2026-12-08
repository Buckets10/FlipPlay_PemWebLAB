<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('PATCH');
        $req = $isPatch ? 'sometimes' : 'required';

        return [
            'title' => [$req, 'string', 'max:255',
                Rule::unique('media', 'title')->ignore($this->route('media'))],
            'genre' => [$req, 'string', 'max:100'],
            'year' => [$req, 'integer', 'min:1888'],
            'type' => [$req, Rule::in(['Anime', 'Drama'])],
            'episode_count' => [$isPatch ? 'sometimes' : 'required_if:type,Anime', 'nullable', 'integer', 'min:1'],
            'season_count' => [$isPatch ? 'sometimes' : 'required_if:type,Drama', 'nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi',
            'title.unique' => 'Judul media sudah ada',
            'type.in' => 'Tipe harus Anime atau Drama',
            'episode_count.required_if' => 'Jumlah episode wajib diisi untuk Anime',
            'season_count.required_if' => 'Jumlah season wajib diisi untuk Drama',
        ];
    }
}
