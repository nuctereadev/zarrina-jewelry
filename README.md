# زرینا (Zarrina) — فروشگاه اینترنتی جواهرات طلا

فروشگاه اینترنتی کامل و داینامیک (راست‌به‌چپ فارسی) برای جواهرات طلا، ساخته‌شده با **Laravel 13** و **SQLite**، همراه با سبد خرید، ثبت سفارش، پیگیری سفارش، مجله و پنل مدیریت. صفحه‌ی اصلی دقیقاً بر اساس قالب `03-zarrina-jewelry-shop.html` ساخته شده، اما همه‌ی محتوا و متن‌ها از دیتابیس خوانده می‌شوند.

## امکانات

### فروشگاه
- **صفحه اصلی داینامیک**: هیرو با کارت شناور و نوار «از همین کالکشن»، دسته‌بندی‌ها، پرفروش‌ترین‌ها، تازه‌ها و برندها، هدیه و مناسبت‌ها، برندها، خرید بر اساس بودجه، تعهد زرینا، نظرات خریداران، مجله، سؤالات متداول و کارت اسکای‌لاین
- **صفحات داخلی**: دسته‌بندی (`/category/{id}`)، برند (`/brand/{id}`)، جزئیات محصول (`/product/{id}`) با محصولات مشابه، جست‌وجو (`/search`) با فیلتر قیمت و مرتب‌سازی، مجله (`/magazine`)، مقاله (`/magazine/{id}`)، هدیه (`/gift/{id}`)
- **سبد خرید و ثبت سفارش**: سبد مبتنی بر Session (`App\Support\Cart`)، تغییر تعداد، حذف، هزینه‌ی ارسال و ارسال رایگان، ثبت سفارش با شماره‌ی `ZR-…`، صفحه‌ی موفقیت سفارش
- **پیگیری سفارش** (`/track`) با شماره سفارش و شماره تماس (پشتیبانی از ارقام فارسی و عدم حساسیت به حروف کوچک/بزرگ)
- **افزودن به سبد بدون رفرش** با `fetch`، علاقه‌مندی‌های ماندگار در `localStorage`، اسلایدرها و اسلایدر موبایل

### پنل مدیریت (`/admin/login`)
- داشبورد با آمار سفارش‌ها، فروش، محصولات فعال و هشدار موجودی کم
- مدیریت کامل محتوا با CRUD برای: محصولات، دسته‌بندی‌ها، برندها، ویترین‌های ویژه، هدیه‌ها (با انتخاب چند محصول)، نظرات، مقالات، سؤالات متداول، تعهدها و خدمات
- مدیریت سفارش‌ها با فیلتر وضعیت، تغییر وضعیت و حذف
- تنظیمات سایت در گروه‌های اطلاعات فروشگاه، تماس، هیرو، عنوان بخش‌ها، پشتیبانی، بودجه، فوتر و فروش/ارسال
- آپلود عکس با انتخابگر عکس‌های آماده (در حالت دمو روی Vercel، آپلودها فقط موقت در `/tmp/uploads` ذخیره می‌شوند)
- تبدیل خودکار ارقام فارسی/عربی (`en_num`)

## اجرای محلی

پیش‌نیاز: PHP 8.3+، Composer، SQLite (افزونه‌ی `pdo_sqlite`).

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed --force
php artisan serve --host=127.0.0.1 --port=8085
```

سپس `http://127.0.0.1:8085` را باز کنید.

### ورود پنل مدیریت (محلی)
- آدرس: `http://127.0.0.1:8085/admin/login`
- ایمیل: `admin@zarrina.ir`
- رمز عبور: `Zarrina@1405Gold` (در `.env` محلی به‌صورت `ADMIN_PASSWORD` ذخیره شده است)

رمز عبور ادمین باید حداقل ۱۲ کاراکتر باشد؛ در غیر این صورت کاربر ادمین ساخته نمی‌شود.

## تست‌ها

```bash
php artisan test
```

تست‌ها صفحه‌های فروشگاه، سبد خرید، ثبت و پیگیری سفارش، همه‌ی صفحه‌های پنل ادمین، رد کردن رمز ضعیف ادمین و راه‌اندازی دیتابیس دموی Vercel را بررسی می‌کنند.

## اجرا روی Vercel (بدون دیتابیس)

پروژه برای دیپلوی روی Vercel آماده است و به هیچ دیتابیس یا متغیر محیطی نیاز ندارد:

- `vercel.json` با `"framework": null`، `buildCommand` و `installCommand` خالی و تابع `api/index.php` روی ران‌تایم `vercel-php@0.9.0`؛ همه‌ی مسیرها به `/api/index.php` می‌روند.
- `api/index.php` و `App\Support\VercelRuntime`: سرو فایل‌های استاتیک `public/` با MIME درست، مسدود کردن فایل‌های PHP و مخفی، انتقال کش/ویوهای کامپایل‌شده/لاگ به `/tmp`، نشست `cookie` و کش `array`.
- `App\Support\DemoSandbox` و میدل‌ور `EnsureDemoDatabaseReady`: در هر درخواست، داده‌های اولیه از `database/demo-seed.sql` در یک SQLite درون‌حافظه‌ای بارگذاری می‌شود؛ هیچ فایل یا سرور دیتابیسی ساخته نمی‌شود.
- **ورود نمایشی:** در صفحه‌ی `/admin/login` کادر «ورود نمایشی» با ایمیل `demo@zarrina.ir` و رمز `Demo@1405` و دکمه‌ی «ورود سریع با حساب دمو» نمایش داده می‌شود.
- **تغییرات هر بازدیدکننده:** هر تغییری که در پنل بدهید (محتوا، تنظیمات، سفارش، پیام و…) فقط در کوکی مرورگر خودتان (`demo_state`، فشرده و چندتکه) ذخیره می‌شود و برای دیگران دیده نمی‌شود. با پاک‌کردن کوکی‌های سایت، همه‌چیز به حالت اولیه برمی‌گردد.
- آپلود تصویر در پنل روی Vercel فقط به‌صورت موقت در `/tmp/uploads` ذخیره می‌شود و دائمی نیست.
- اجرای محلی حالت دمو: `DEMO_SANDBOX=true php artisan serve` (در حالت عادی، پروژه از `database/database.sqlite` استفاده می‌کند).
- بعد از تغییر Migrationها یا `SiteContentSeeder`، فایل داده‌ی دمو را با `php artisan demo:build-seed` دوباره بسازید.

در داشبورد Vercel: Framework Preset = Other، Build Command و Install Command خالی، Node.js 22.x. به Environment Variable نیازی نیست.

## ساختار مهم

- `app/Support/helpers.php`: توابع `setting`, `en_num`, `fa_num`, `toman`, `hl`
- `app/Support/Cart.php`: منطق سبد خرید و ارسال
- `app/Support/VercelRuntime.php` و `VercelDemoDatabase.php`: اجرای دموی Vercel
- `config/admin.php`: تعریف منابع مدیریت محتوا و گروه‌های تنظیمات
- `app/Http/Controllers/Admin/ResourceController.php`: CRUD عمومی پنل
- `resources/views/partials/sections/`: بخش‌های صفحه اصلی
- `database/seeders/SiteContentSeeder.php`: تنظیمات و محتوای اولیه

## امنیت

- همه‌ی فرم‌ها توکن CSRF دارند؛ خروجی‌ها با `{{ }}` escape می‌شوند.
- ورود ادمین با محدودیت نرخ (`throttle:6,1`) و ثبت سفارش با `throttle:20,1` محافظت می‌شود.
- رمزهای ادمین با `Hash::make` ذخیره می‌شوند و رمزهای ضعیف پذیرفته نمی‌شوند.
- آپلود عکس فقط با نوع تصویر و حجم حداکثر ۴ مگابایت و با نام تولیدشده در سرور ذخیره می‌شود.
- پیگیری سفارش فقط با تطبیق هم‌زمان شماره سفارش و شماره تماس ممکن است.

---

## پیش‌نمایش تصاویر (Screenshots)

### نسخه دسکتاپ (Desktop)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/01-zarrina-jewelry-desktop-light-homepage-hero.png" alt="Homepage Hero" width="420"><br>
      <sub>صفحه اصلی و هیرو</sub>
    </td>
    <td align="center">
      <img src="screenshots/02-zarrina-jewelry-desktop-light-categories-best-sellers.png" alt="Categories and Best Sellers" width="420"><br>
      <sub>دسته‌بندی‌ها و پرفروش‌ترین‌ها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/03-zarrina-jewelry-desktop-light-new-arrivals-gifts.png" alt="New Arrivals and Gifts" width="420"><br>
      <sub>تازه‌ها و هدیه‌ها</sub>
    </td>
    <td align="center">
      <img src="screenshots/04-zarrina-jewelry-desktop-light-brands-budget-guide.png" alt="Brands and Budget Guide" width="420"><br>
      <sub>برندها و خرید بر اساس بودجه</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/05-zarrina-jewelry-desktop-light-commitments-reviews.png" alt="Commitments and Reviews" width="420"><br>
      <sub>تعهدها و نظرات خریداران</sub>
    </td>
    <td align="center">
      <img src="screenshots/06-zarrina-jewelry-desktop-light-category-rings-listing.png" alt="Rings Category Listing" width="420"><br>
      <sub>صفحه دسته‌بندی انگشتر</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/07-zarrina-jewelry-desktop-light-product-detail.png" alt="Product Detail" width="420"><br>
      <sub>جزئیات محصول</sub>
    </td>
    <td align="center">
      <img src="screenshots/08-zarrina-jewelry-desktop-light-gift-collection.png" alt="Gift Collection" width="420"><br>
      <sub>صفحه هدیه</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/09-zarrina-jewelry-desktop-light-shopping-cart.png" alt="Shopping Cart" width="420"><br>
      <sub>سبد خرید</sub>
    </td>
    <td align="center">
      <img src="screenshots/10-zarrina-jewelry-desktop-light-checkout-form.png" alt="Checkout Form" width="420"><br>
      <sub>فرم ثبت سفارش</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/11-zarrina-jewelry-desktop-light-order-confirmation.png" alt="Order Confirmation" width="420"><br>
      <sub>تایید نهایی سفارش</sub>
    </td>
    <td align="center">
      <img src="screenshots/12-zarrina-jewelry-desktop-light-order-tracking.png" alt="Order Tracking" width="420"><br>
      <sub>پیگیری سفارش</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/13-zarrina-jewelry-desktop-light-admin-login.png" alt="Admin Login" width="420"><br>
      <sub>ورود به پنل مدیریت</sub>
    </td>
    <td align="center">
      <img src="screenshots/14-zarrina-jewelry-desktop-light-admin-dashboard.png" alt="Admin Dashboard" width="420"><br>
      <sub>داشبورد مدیریت</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/15-zarrina-jewelry-desktop-light-admin-orders-management.png" alt="Admin Orders Management" width="420"><br>
      <sub>مدیریت سفارش‌ها</sub>
    </td>
  </tr>
</table>

### نسخه موبایل (Mobile)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/16-zarrina-jewelry-mobile-light-homepage-hero.png" alt="Mobile Light Homepage Hero" width="240"><br>
      <sub>light homepage hero</sub>
    </td>
    <td align="center">
      <img src="screenshots/17-zarrina-jewelry-mobile-light-categories-best-sellers.png" alt="Mobile Light Categories Best Sellers" width="240"><br>
      <sub>light categories best sellers</sub>
    </td>
    <td align="center">
      <img src="screenshots/18-zarrina-jewelry-mobile-light-new-arrivals-gifts.png" alt="Mobile Light New Arrivals Gifts" width="240"><br>
      <sub>light new arrivals gifts</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/19-zarrina-jewelry-mobile-light-brands-budget-guide.png" alt="Mobile Light Brands Budget Guide" width="240"><br>
      <sub>light brands budget guide</sub>
    </td>
    <td align="center">
      <img src="screenshots/20-zarrina-jewelry-mobile-light-journal-faq.png" alt="Mobile Light Journal Faq" width="240"><br>
      <sub>light journal faq</sub>
    </td>
    <td align="center">
      <img src="screenshots/21-zarrina-jewelry-mobile-light-category-rings-listing.png" alt="Mobile Light Category Rings Listing" width="240"><br>
      <sub>light category rings listing</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/22-zarrina-jewelry-mobile-light-search-results.png" alt="Mobile Light Search Results" width="240"><br>
      <sub>light search results</sub>
    </td>
    <td align="center">
      <img src="screenshots/23-zarrina-jewelry-mobile-light-product-detail.png" alt="Mobile Light Product Detail" width="240"><br>
      <sub>light product detail</sub>
    </td>
    <td align="center">
      <img src="screenshots/24-zarrina-jewelry-mobile-light-magazine-article.png" alt="Mobile Light Magazine Article" width="240"><br>
      <sub>light magazine article</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/25-zarrina-jewelry-mobile-light-shopping-cart.png" alt="Mobile Light Shopping Cart" width="240"><br>
      <sub>light shopping cart</sub>
    </td>
    <td align="center">
      <img src="screenshots/26-zarrina-jewelry-mobile-light-checkout-form.png" alt="Mobile Light Checkout Form" width="240"><br>
      <sub>light checkout form</sub>
    </td>
    <td align="center">
      <img src="screenshots/27-zarrina-jewelry-mobile-light-order-tracking.png" alt="Mobile Light Order Tracking" width="240"><br>
      <sub>light order tracking</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/28-zarrina-jewelry-mobile-light-admin-dashboard.png" alt="Mobile Light Admin Dashboard" width="240"><br>
      <sub>light admin dashboard</sub>
    </td>
    <td align="center">
      <img src="screenshots/29-zarrina-jewelry-mobile-light-admin-order-detail.png" alt="Mobile Light Admin Order Detail" width="240"><br>
      <sub>light admin order detail</sub>
    </td>
    <td align="center">
      <img src="screenshots/30-zarrina-jewelry-mobile-light-admin-products-management.png" alt="Mobile Light Admin Products Management" width="240"><br>
      <sub>light admin products management</sub>
    </td>
  </tr>
</table>
