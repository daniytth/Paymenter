<?php

namespace Paymenter\Extensions\Others\Knowledgebase\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class KnowledgeArticle extends Model
{
    protected $table = 'ext_kb_articles';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'summary',
        'content',
        'is_active',
        'sort_order',
        'published_at',
        'view_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(KnowledgeCategory::class, 'category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where(function (Builder $publishedQuery) {
                $publishedQuery
                    ->whereNull('published_at')
                    ->orWhere('published_at', '<=', Carbon::now());
            })
            ->whereHas('category', function (Builder $categoryQuery) {
                $categoryQuery->where('is_active', true)
                    ->where(function (Builder $parentQuery) {
                        $parentQuery->whereNull('parent_id')
                            ->orWhereHas('parent', fn (Builder $q) => $q->where('is_active', true));
                    });
            });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $term = trim($term);
        if ($term === '') {
            return $query;
        }

        $like = '%' . $term . '%';

        return $query->where(function (Builder $searchQuery) use ($like) {
            $searchQuery
                ->where('title', 'like', $like)
                ->orWhere('summary', 'like', $like)
                ->orWhere('content', 'like', $like);
        });
    }

    public function scopeForCategory(Builder $query, KnowledgeCategory $category): Builder
    {
        return $query->whereBelongsTo($category, 'category');
    }

    public function isPublished(): bool
    {
        if (!$this->is_active || ($this->published_at && $this->published_at->isFuture())) {
            return false;
        }

        $category = $this->relationLoaded('category') ? $this->category : $this->loadMissing('category')->category;

        return $category && $category->isEffectivelyActive();
    }

    public function recordView(): void
    {
        $this->increment('view_count');
    }

    // Sanitized at read time via a real HTML parser (not stored) so content is XSS-safe
    // for any admin without needing a data migration for already-stored articles.
    protected function sanitizedContent(): Attribute
    {
        return Attribute::make(
            get: function () {
                $value = $this->attributes['content'] ?? null;

                if (!$value) {
                    return '';
                }

                $config = (new HtmlSanitizerConfig())
                    ->allowElement('p')
                    ->allowElement('br')
                    ->allowElement('strong')
                    ->allowElement('b')
                    ->allowElement('em')
                    ->allowElement('i')
                    ->allowElement('u')
                    ->allowElement('s')
                    ->allowElement('sub')
                    ->allowElement('sup')
                    ->allowElement('small')
                    ->allowElement('a', ['href', 'target', 'rel'])
                    ->allowElement('h1')
                    ->allowElement('h2')
                    ->allowElement('h3')
                    ->allowElement('blockquote')
                    ->allowElement('pre')
                    ->allowElement('code')
                    ->allowElement('ul')
                    ->allowElement('ol')
                    ->allowElement('li')
                    ->allowElement('details')
                    ->allowElement('summary')
                    ->allowElement('table')
                    ->allowElement('thead')
                    ->allowElement('tbody')
                    ->allowElement('tr')
                    ->allowElement('td', ['colspan', 'rowspan'])
                    ->allowElement('th', ['colspan', 'rowspan'])
                    ->allowElement('img', ['src', 'alt', 'width', 'height'])
                    ->allowElement('hr')
                    ->allowElement('div')
                    ->allowElement('span')
                    ->allowLinkSchemes(['http', 'https'])
                    ->allowRelativeLinks()
                    ->allowMediaSchemes(['http', 'https'])
                    ->allowRelativeMedias()
                    ->forceAttribute('a', 'rel', 'noopener noreferrer');

                return (new HtmlSanitizer($config))->sanitize($value);
            },
        );
    }

    public function adjacentArticles(): array
    {
        $siblings = self::published()
            ->forCategory($this->category ?? $this->loadMissing('category')->category)
            ->select(['id', 'title', 'slug', 'category_id'])
            ->ordered()
            ->get();

        $index = $siblings->search(fn (KnowledgeArticle $item) => $item->id === $this->id);

        if ($index === false) {
            return [null, null];
        }

        return [
            $siblings->get($index - 1),
            $siblings->get($index + 1),
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
