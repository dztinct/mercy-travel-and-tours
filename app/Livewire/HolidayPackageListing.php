<?php

namespace App\Livewire;

use App\Enums\HolidayPackageCategory;
use App\Models\HolidayPackage;
use App\Support\LocalizedRoute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class HolidayPackageListing extends Component
{
    use WithPagination;

    public const int PER_PAGE = 9;

    #[Url(except: '')]
    public $search = '';

    #[Url(except: '')]
    public $category = '';

    public function mount(): void
    {
        // Preserve literal query text (for example numeric strings) before URL JSON decoding.
        if (request()->query->has('search')) {
            $this->search = request()->query('search');
        }
        $this->normalizeFilters();
    }

    public function updatedSearch(): void
    {
        $this->applyFilters();
    }

    public function updatedCategory(): void
    {
        $this->applyFilters();
    }

    public function applyFilters(): void
    {
        $this->normalizeFilters();
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->category = '';
        $this->resetPage();
    }

    private function normalizeFilters(): void
    {
        // URL and Livewire state are untrusted, including array-shaped values.
        $this->search = is_string($this->search) ? mb_substr(trim($this->search), 0, 100) : '';
        $this->category = is_string($this->category) && HolidayPackageCategory::tryFrom($this->category)
            ? $this->category : '';
    }

    public function render(): View
    {
        $this->normalizeFilters();
        $locale = app()->getLocale();
        abort_unless(in_array($locale, ['en', 'de'], true), 404);

        $query = HolidayPackage::published()->ordered();
        if ($this->category !== '') {
            $query->category(HolidayPackageCategory::from($this->category));
        }
        if ($this->search !== '') {
            $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($this->search)).'%';
            $query->where(function (Builder $search) use ($locale, $pattern): void {
                foreach (['title', 'short_description', 'destination'] as $field) {
                    // Only fixed columns and a supported locale enter the identifier.
                    // Laravel compiles this to MySQL JSON_UNQUOTE(JSON_EXTRACT(...)).
                    $column = $search->getQuery()->getGrammar()->wrap($field.'->'.$locale);
                    $search->orWhereRaw("LOWER({$column}) LIKE ? ESCAPE '!'", [$pattern]);
                }
            });
        }

        if (! is_array($this->paginators)) {
            $this->paginators = [];
        }
        $page = $this->getPage();
        $page = filter_var($page, FILTER_VALIDATE_INT) !== false ? max(1, min((int) $page, 10000)) : 1;
        $packages = $query->paginate(self::PER_PAGE, ['*'], 'page', $page);
        if ($page > $packages->lastPage()) {
            $page = $packages->lastPage();
            $packages = $query->paginate(self::PER_PAGE, ['*'], 'page', $page);
        }
        $this->paginators = ['page' => $page];
        $packages->withPath(LocalizedRoute::url('packages.index'))->appends(array_filter([
            'search' => $this->search, 'category' => $this->category,
        ], fn ($value) => $value !== ''));

        return view('livewire.holiday-package-listing', [
            'packages' => $packages,
            'categories' => HolidayPackageCategory::cases(),
        ]);
    }
}
