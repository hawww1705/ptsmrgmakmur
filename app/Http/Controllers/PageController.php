<?php

namespace App\Http\Controllers;

use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Controller tampilan murni (GET only).
 * Seluruh data diambil dari array PHP terpusat di config/site.php tanpa database.
 */
class PageController extends Controller
{
    public function home(): View
    {
        $experienceYears = Site::experienceYears();

        $stats = array_map(function (array $stat) use ($experienceYears) {
            if (($stat['type'] ?? '') === 'experience_years') {
                $stat['value'] = $experienceYears;
            }

            return $stat;
        }, config('site.stats', []));

        return view('pages.home', [
            'experienceYears' => $experienceYears,
            'hero' => config('site.hero'),
            'stats' => $stats,
            'featuredProducts' => Site::featuredProducts(),
            'whyChooseUs' => config('site.why_choose_us', []),
            'orderSteps' => config('site.order_steps', []),
            'shipping' => config('site.shipping_coverage', []),
            'testimonials' => config('site.testimonials', []),
            'faqs' => array_slice(config('site.faqs', []), 0, 4),
            'latestArticles' => Site::articles(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'experienceYears' => Site::experienceYears(),
            'about' => config('site.about', []),
            'stats' => config('site.stats', []),
        ]);
    }

    public function products(Request $request): View
    {
        return view('pages.products.index', [
            'categories' => config('site.product_categories', []),
            'products' => Site::products(),
            'initialCategory' => (string) $request->query('kategori', 'semua'),
        ]);
    }

    public function productShow(string $slug): View
    {
        $product = Site::findProductBySlug($slug);
        abort_if($product === null, 404);

        return view('pages.products.show', [
            'product' => $product,
            'relatedProducts' => Site::relatedProducts($slug, 3),
        ]);
    }

    public function services(): View
    {
        return view('pages.services', [
            'services' => config('site.services', []),
            'orderSteps' => config('site.order_steps', []),
            'faqs' => config('site.faqs', []),
        ]);
    }

    public function articles(): View
    {
        return view('pages.articles.index', [
            'articles' => Site::articles(),
        ]);
    }

    public function articleShow(string $slug): View
    {
        $article = Site::findArticleBySlug($slug);
        abort_if($article === null, 404);

        $relatedProduct = ! empty($article['related_product_slug'])
            ? Site::findProductBySlug($article['related_product_slug'])
            : null;

        return view('pages.articles.show', [
            'article' => $article,
            'relatedProduct' => $relatedProduct,
            'otherArticles' => Site::otherArticles($slug),
        ]);
    }

    public function contact(Request $request): View
    {
        $selectedProduct = '';
        $productSlug = (string) $request->query('produk', '');

        if ($productSlug !== '') {
            $found = Site::findProductBySlug($productSlug);
            $selectedProduct = $found ? $found['name'] : $productSlug;
        }

        return view('pages.contact', [
            'products' => Site::products(),
            'selectedProduct' => $selectedProduct,
        ]);
    }

    /**
     * Sitemap XML statis yang dibangun otomatis dari daftar halaman, produk, dan artikel.
     */
    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'monthly'],
            ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('products.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('services'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('articles.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('contact'), 'priority' => '0.9', 'changefreq' => 'monthly'],
        ];

        foreach (Site::products() as $product) {
            $urls[] = [
                'loc' => route('products.show', $product['slug']),
                'priority' => '0.8',
                'changefreq' => 'weekly',
            ];
        }

        foreach (Site::articles() as $article) {
            $urls[] = [
                'loc' => route('articles.show', $article['slug']),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        return response()
            ->view('pages.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
