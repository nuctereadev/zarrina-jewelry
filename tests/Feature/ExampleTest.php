<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Gift;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\VercelDemoDatabase;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    private function setEnvVar(string $key, string $value): void
    {
        putenv($key.'='.$value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    protected function tearDown(): void
    {
        $this->setEnvVar('VERCEL', '0');
        $this->setEnvVar('VERCEL_TMP_DIR', '');

        parent::tearDown();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    public function test_the_shop_home_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('ZARRINA');
        $response->assertSee('محبوب‌ترین‌های');
        $response->assertSee('انگشتر سلست');
        $response->assertSee('آتلیه لومیا');
        $response->assertSee('سؤالات متداول');
    }

    public function test_listing_brand_search_product_magazine_gift_pages_load(): void
    {
        $category = Category::first();
        $product = Product::with('brand')->first();
        $article = Article::first();
        $gift = Gift::first();

        $this->get(route('category', $category))->assertOk()->assertSee($category->name);
        $this->get(route('brand', $product->brand))->assertOk()->assertSee($product->brand->name);
        $this->get(route('product', $product))->assertOk()->assertSee($product->name);
        $this->get(route('search', ['q' => mb_substr($product->name, 0, 4)]))->assertOk()->assertSee($product->name);
        $this->get(route('magazine'))->assertOk()->assertSee($article->title);
        $this->get(route('article', $article))->assertOk()->assertSee($article->title);
        $this->get(route('gift', $gift))->assertOk()->assertSee($gift->name);
    }

    public function test_cart_checkout_and_order_tracking(): void
    {
        $product = Product::first();

        config(['session.driver' => 'cookie']);

        $this->postJson(route('cart.add', $product), ['qty' => 2])
            ->assertOk()
            ->assertJson(['count' => 2]);

        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'مریم رضایی',
            'phone' => '09121234567',
            'city' => 'تهران',
            'address' => 'خیابان ولیعصر، کوچه بهار، پلاک ۱۲',
        ]);

        $order = Order::latest('id')->first();
        $this->assertNotNull($order);
        $this->assertStringStartsWith('ZR-', $order->number);
        $response->assertRedirect(route('order.success', $order));
        $this->get(route('order.success', $order))->assertOk()->assertSee($order->number);

        $this->get(route('order.track', ['number' => $order->number, 'phone' => '09121234567']))
            ->assertOk()->assertSee($order->number)->assertSee($order->status_label);
        $this->get(route('order.track', ['number' => $order->number, 'phone' => '09120000000']))
            ->assertOk()->assertDontSee($order->customer_name);
    }

    public function test_tracking_is_case_insensitive_and_accepts_persian_digits(): void
    {
        $product = Product::first();
        config(['session.driver' => 'cookie']);
        $this->postJson(route('cart.add', $product), ['qty' => 1]);
        $this->post(route('checkout.store'), [
            'customer_name' => 'علی کریمی',
            'phone' => '۰۹۱۲۱۱۱۱۱۱۱',
            'city' => 'اصفهان',
            'address' => 'خیابان چهارباغ، پلاک ۵',
        ]);
        $order = Order::latest('id')->first();

        $this->get(route('order.track', ['number' => strtolower($order->number), 'phone' => '۰۹۱۲۱۱۱۱۱۱۱']))
            ->assertOk()->assertSee($order->customer_name);
    }

    public function test_admin_seeder_rejects_weak_passwords(): void
    {
        $this->setEnvVar('ADMIN_EMAIL', 'admin@zarrina.ir');
        $this->setEnvVar('ADMIN_PASSWORD', 'zarrina1405');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $this->setEnvVar('ADMIN_PASSWORD', '');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $this->setEnvVar('ADMIN_PASSWORD', 'Zr#AdminTest!2026');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(1, User::count());
    }

    public function test_vercel_demo_database_is_ready_after_request_and_upload_goes_to_tmp(): void
    {
        $tmpDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'zarrina_vercel_test_'.uniqid();
        mkdir($tmpDir, 0777, true);
        $dbPath = $tmpDir.DIRECTORY_SEPARATOR.'database.sqlite';

        $origPath = config('database.connections.sqlite.database');

        try {
            $this->setEnvVar('VERCEL', '1');
            $this->setEnvVar('VERCEL_TMP_DIR', $tmpDir);
            $this->setEnvVar('ADMIN_EMAIL', 'admin@zarrina.ir');
            $this->setEnvVar('ADMIN_PASSWORD', 'Zr#VercelDemo!2026');

            config([
                'database.default' => 'sqlite',
                'database.connections.sqlite.database' => $dbPath,
            ]);
            \Illuminate\Support\Facades\DB::purge('sqlite');

            VercelDemoDatabase::ensureReady();
            $this->assertFileExists($dbPath);
            $this->assertFileExists($dbPath.'.ready');
            $productCount = Product::count();
            $this->assertGreaterThan(20, $productCount);

            Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\SiteContentSeeder', '--force' => true]);
            $this->assertSame($productCount, Product::count(), 'Re-seeding must not duplicate catalog content.');

            $admin = User::where('email', 'admin@zarrina.ir')->firstOrFail();
            $this->actingAs($admin);

            $fakePng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
            $uploadSource = $tmpDir.DIRECTORY_SEPARATOR.'tiny.png';
            file_put_contents($uploadSource, $fakePng);
            $file = new UploadedFile($uploadSource, 'tiny.png', 'image/png', null, true);

            $this->post(route('admin.resources.store', 'products'), [
                'name' => 'محصول تست ورسل',
                'price' => '12000000',
                'image' => $file,
                'is_active' => '1',
            ])->assertRedirect(route('admin.resources.index', 'products'));

            $created = Product::where('name', 'محصول تست ورسل')->firstOrFail();
            $this->assertFileExists($tmpDir.'/uploads/'.$created->image);
            $this->assertFileDoesNotExist(public_path('images/'.$created->image));
        } finally {
            $this->setEnvVar('VERCEL', '0');
            $this->setEnvVar('VERCEL_TMP_DIR', '');
            config(['database.connections.sqlite.database' => $origPath]);
            \Illuminate\Support\Facades\DB::purge('sqlite');
            foreach (glob($tmpDir.'/uploads/*') ?: [] as $f) {
                @unlink($f);
            }
            @rmdir($tmpDir.'/uploads');
            @unlink($dbPath);
            @unlink($dbPath.'.ready');
            @unlink($dbPath.'.lock');
            @unlink($tmpDir.'/tiny.png');
            @rmdir($tmpDir);
        }
    }
}
