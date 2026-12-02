<?php

declare(strict_types=1);

namespace App\Http\Requests\Dashboard;

use App\Enums\ArticlePackage;
use App\Models\Article;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:10', 'max:255'],
            'dateline' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('is_active', true)],
            'package' => ['required', Rule::enum(ArticlePackage::class)],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'cover_caption' => ['nullable', 'string', 'max:255'],
            'cover_credit' => ['nullable', 'string', 'max:255'],
            'pay_now' => ['boolean'],
        ];
    }

    /**
     * Each package carries a set number of photos: the cover plus any images in the body.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var Article|null $article */
            $article = $this->route('article');
            $package = $article?->hasPaidOrder()
                ? $article->package
                : ArticlePackage::tryFrom((string) $this->input('package'));

            if ($package === null || $validator->errors()->hasAny(['package', 'body', 'cover'])) {
                return;
            }

            $hasCover = $this->hasFile('cover') || $article?->getFirstMedia('cover') !== null;
            $photos = (int) $hasCover + (int) preg_match_all('/<img\b/i', (string) $this->input('body'));

            if ($photos > $package->maxPhotos()) {
                $validator->errors()->add('body', sprintf(
                    'Paket %s hanya boleh memuat %d foto (termasuk gambar sampul). Naskah ini memuat %d foto.',
                    $package->label(),
                    $package->maxPhotos(),
                    $photos,
                ));
            }
        });
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'body' => 'isi berita',
            'excerpt' => 'ringkasan',
            'category_id' => 'kategori',
            'package' => 'paket',
            'cover' => 'gambar sampul',
        ];
    }
}
