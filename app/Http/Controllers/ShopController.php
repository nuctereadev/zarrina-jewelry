<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Commitment;
use App\Models\Faq;
use App\Models\Gift;
use App\Models\Product;
use App\Models\Review;
use App\Models\ServiceItem;
use App\Models\Showcase;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $budgets = [];
        for ($i = 1; $i <= 4; $i++) {
            $min = trim((string) setting('budget'.$i.'_min', ''));
            $max = trim((string) setting('budget'.$i.'_max', ''));
            $budgets[] = [
                'label' => setting('budget'.$i.'_label', ''),
                'amount' => setting('budget'.$i.'_amount', ''),
                'image' => setting('budget'.$i.'_image', 'ring-stack'),
                'hot' => (string) setting('budget'.$i.'_hot', '0') === '1',
                'min' => en_num($min) !== '' ? (int) en_num($min) : null,
                'max' => en_num($max) !== '' ? (int) en_num($max) : null,
            ];
        }

        $heroTabs = [];
        for ($i = 1; $i <= 3; $i++) {
            $heroTabs[] = [
                'title' => setting('hero_tab'.$i.'_title', ''),
                'sub' => setting('hero_tab'.$i.'_sub', ''),
            ];
        }

        return view('home', [
            'showcases' => Showcase::with('product')->where('is_active', true)->get()->keyBy('slot'),
            'heroTabs' => $heroTabs,
            'minis' => Product::active()->where('is_mini', true)->take(3)->get(),
            'categories' => Category::active()->get(),
            'best' => Product::active()->where('is_best', true)->take(3)->get(),
            'fresh' => Product::active()->where('is_new', true)->take(6)->get(),
            'brands' => Brand::active()->with('products')->get(),
            'gifts' => Gift::active()->with('products')->get(),
            'budgets' => $budgets,
            'commitments' => Commitment::active()->get(),
            'reviews' => Review::active()->with('product')->get(),
            'articles' => Article::active()->take(3)->get(),
            'faqs' => Faq::active()->get(),
            'services' => ServiceItem::active()->get(),
        ]);
    }

    public function category(Request $request, Category $category)
    {
        $products = $this->sorted(Product::active()->where('category_id', $category->id), $request)->get();

        return view('pages.listing', [
            'title' => $category->name,
            'subtitle' => $category->subtitle,
            'products' => $products,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'دسته‌بندی‌ها', 'url' => route('home').'#cats'], ['label' => $category->name]],
        ]);
    }

    public function brand(Request $request, Brand $brand)
    {
        $products = $this->sorted(Product::active()->where('brand_id', $brand->id), $request)->get();

        return view('pages.listing', [
            'title' => 'محصولات '.$brand->name,
            'subtitle' => trim(($brand->latin ? $brand->latin.' · ' : '').$brand->tagline),
            'products' => $products,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'برندها', 'url' => route('home').'#brands'], ['label' => $brand->name]],
        ]);
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q'));
        $min = $request->query('min');
        $max = $request->query('max');

        $products = Product::active()
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->where('name', 'like', '%'.$query.'%')
                        ->orWhere('meta', 'like', '%'.$query.'%')
                        ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', '%'.$query.'%')->orWhere('latin', 'like', '%'.$query.'%'))
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', '%'.$query.'%'));
                });
            })
            ->when(is_numeric($min), fn ($b) => $b->where('price', '>=', (int) $min))
            ->when(is_numeric($max), fn ($b) => $b->where('price', '<=', (int) $max));

        $products = $this->sorted($products, $request)->get();

        $title = $query === '' ? 'همه‌ی جواهرات' : 'جست‌وجو برای «'.$query.'»';
        if ($query === '' && (is_numeric($min) || is_numeric($max))) {
            $title = 'جواهرات در بازهٔ قیمتی انتخابی';
        }

        return view('pages.listing', [
            'title' => $title,
            'subtitle' => fa_num($products->count()).' قطعه پیدا شد',
            'products' => $products,
            'query' => $query,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'جست‌وجو']],
        ]);
    }

    public function magazine()
    {
        return view('pages.magazine', [
            'articles' => Article::active()->get(),
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'مجلهٔ زرینا']],
        ]);
    }

    public function article(Article $article)
    {
        $more = Article::active()->where('id', '!=', $article->id)->take(3)->get();

        return view('pages.article', [
            'article' => $article,
            'more' => $more,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'مجلهٔ زرینا', 'url' => route('magazine')], ['label' => $article->title]],
        ]);
    }

    public function gift(Gift $gift)
    {
        $gift->load('products');

        return view('pages.gift', [
            'gift' => $gift,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => 'هدیه و مناسبت‌ها', 'url' => route('home').'#gifts'], ['label' => $gift->name]],
        ]);
    }

    public function product(Product $product)
    {
        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where(fn ($q) => $q->where('category_id', $product->category_id)->orWhere('brand_id', $product->brand_id))
            ->take(4)
            ->get();

        return view('pages.product', [
            'product' => $product,
            'related' => $related,
            'crumbs' => [['label' => 'خانه', 'url' => route('home')], ['label' => $product->category?->name ?? 'محصولات', 'url' => $product->category ? route('category', $product->category) : route('home')], ['label' => $product->name]],
        ]);
    }

    private function sorted($query, Request $request)
    {
        return match ((string) $request->query('sort')) {
            'cheap' => $query->orderBy('price'),
            'expensive' => $query->orderByDesc('price'),
            'new' => $query->orderByDesc('id'),
            'popular' => $query->orderByDesc('votes'),
            default => $query,
        };
    }
}
