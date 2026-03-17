<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Meilisearch\Client;

class SetupMeilisearch extends Command
{
    protected $signature = 'meili:setup';
    protected $description = 'Configure Meilisearch ranking rules and attributes for Product search';

    public function handle(): void
    {
        $client = new Client(
            config('scout.meilisearch.host'),
            config('scout.meilisearch.key')
        );

        $index = $client->index('products'); // matches your Product model index

        // Searchable fields
        $index->updateSearchableAttributes([
            'name',
            'brand',
            'categories',
            'tags',
            'description',
            'sku',
        ]);

        // Filterable fields
        $index->updateFilterableAttributes([
            'brand',
            'categories',
            'stock_status',
            'is_featured',
        ]);

        // Sortable fields
        $index->updateSortableAttributes([
            'views',
            'price',
            'created_at',
        ]);

        // Ranking rules (only built‑in + sort)
        $index->updateRankingRules([
            'words',
            'typo',
            'proximity',
            'attribute',
            'exactness',
            'sort',
        ]);

        $this->info('Meilisearch index configured successfully!');
    }
}
