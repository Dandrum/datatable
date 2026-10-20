<?php

declare(strict_types=1);

namespace Dandrum\Datatable\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;

trait Search
{
    #[Url]
    public ?string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function highlight($text): string
    {
        // Erzeugen Sie das hervorgehobene Wort mit HTML-Tag
        $highlighted = '<span style="color: red;font-weight: bold">'.Str::trim($this->search).'</span>';

        // Ersetzen Sie das Wort im Text durch das hervorgehobene Wort (unabhängig von Groß- und Kleinschreibung)
        return str_ireplace(Str::trim($this->search), $highlighted, $text);
    }

    public function getSearchableColumnNames(): array
    {
        $searchableColumns = [];
        foreach ($this->columns() as $c) {
            if ($c->isSearchable()) {
                $searchableColumns[] = $c->getTitle();
            }
        }

        return $searchableColumns;
    }

    private function search(Builder|Model $query): Builder
    {
        $searchFields = [];
        foreach ($this->columns() as $c) {
            if ($c->isSearchable()) {
                $searchFields[] = $c->getField();
            }
        }

        // Searchable
        $searchString = Str::of($this->search ?? '')
            ->trim()
            ->lower()
            ->toString();

        if ($searchString !== '' && count($searchFields) > 0) {
            $mainTable = app($this->model)->getTable();
            $locale = $this->filterLocale();

            $query = $query->where(function ($q) use ($searchFields, $searchString, $mainTable, $locale) {
                foreach ($searchFields as $field) {
                    $fieldName = str_contains($field, '.') ? substr($field, strrpos($field, '.') + 1) : $field;

                    if ($this->isTranslatableField($fieldName, $mainTable)) {
                        $q->orWhereRaw("LOWER({$field}->>'{$locale}') LIKE ?", ['%'.$searchString.'%']);
                    } else {
                        $q->orWhereRaw('LOWER('.$field.') LIKE ?', ['%'.$searchString.'%']);
                    }
                }
            });
        }

        return $query;
    }
}
