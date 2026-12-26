<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingListItem extends Model
{
    protected $fillable = [
        'open_library_key',
        'title',
        'authors',
        'first_publish_year',
        'cover_id',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'first_publish_year' => 'integer',
            'cover_id' => 'integer',
        ];
    }

    public function coverUrl(string $size = 'M'): ?string
    {
        if ($this->cover_id === null || $this->cover_id <= 0) {
            return null;
        }

        $size = in_array($size, ['S', 'M', 'L'], true) ? $size : 'M';
        $coversUrl = rtrim((string) config('services.openlibrary.covers_url', 'https://covers.openlibrary.org'), '/');

        return "{$coversUrl}/b/id/{$this->cover_id}-{$size}.jpg";
    }
}
