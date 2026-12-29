<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PageContent::PAGES as $page) {
            PageContent::for($page);
        }
    }
}
