<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\CurrentOpening;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\SitemapIndex;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function index()
    {
        return SitemapIndex::create()
            ->add(url('sitemap-pages.xml'))
            ->add(url('sitemap-blogs.xml'))
            ->add(url('sitemap-jobs.xml'))
            ->add(url('sitemap-industries.xml'))
            ->toResponse(request());
    }

    // STATIC PAGES Sitemap
    public function pages()
    {
        $sitemap = Sitemap::create();

        $staticRoutes = [
            '/', '/about-us', '/contact-us', '/team', '/services',
            '/recruitment', '/hr-excellence', '/contract-staffing',
            '/thinkhr-thinkus'
        ];

        foreach ($staticRoutes as $route) {
            $sitemap->add(Url::create($route)->setPriority(0.8));
        }

        return $sitemap->toResponse(request());
    }

    // BLOGS Dyanmic
    public function blogs()
    {
        $sitemap = Sitemap::create();

        BlogPost::select('slug', 'updated_at')->chunk(100, function ($blogs) use ($sitemap) {
            foreach ($blogs as $blog) {
                $sitemap->add(
                    Url::create("/blog/details/{$blog->slug}")
                        ->setLastModificationDate($blog->updated_at)
                        ->setChangeFrequency('weekly')
                        ->setPriority(0.9)
                );
            }
        });

        return $sitemap->toResponse(request());
    }

    // JOBS Dynamic Sitemap
    public function jobs()
    {
        $sitemap = Sitemap::create();

        CurrentOpening::select('job_id', 'updated_at')->chunk(100, function ($jobs) use ($sitemap) {
            foreach ($jobs as $job) {
                $sitemap->add(
                    Url::create("/current-openings/{$job->job_id}")
                        ->setLastModificationDate($job->updated_at)
                        ->setChangeFrequency('daily')
                        ->setPriority(1.0)
                );
            }
        });

        return $sitemap->toResponse(request());
    }

    // INDUSTRIES Sitemap
    public function industries()
    {
        $pages = [
            '/industries/banking',
            '/industries/engineering',
            '/industries/info-tech',
            '/industries/infrastructure',
            '/industries/manufacturing',
            '/industries/oil',
            '/industries/pharmaceutical',
            '/industries/chemicals',
            '/industries/port',
            '/industries/power',
            '/industries/real-estate',
            '/industries/travel'
        ];

        $sitemap = Sitemap::create();

        foreach ($pages as $url) {
            $sitemap->add(Url::create($url)->setPriority(0.7));
        }

        return $sitemap->toResponse(request());
    }
}
