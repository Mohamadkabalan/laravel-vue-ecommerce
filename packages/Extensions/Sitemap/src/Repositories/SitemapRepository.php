<?php

namespace Extensions\Sitemap\Repositories;

use Extensions\Core\Eloquent\Repository;
use Extensions\Sitemap\Contracts\Sitemap;

class SitemapRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return Sitemap::class;
    }
}
