# AGENTS.md — zarrina-jewelry

## پروژه چیست
فروشگاه اینترنتی جواهرات طلا «زرینا» با Laravel 13، SQLite و Blade (فارسی و راست‌به‌چپ). صفحه اصلی از قالب `03-zarrina-jewelry-shop.html` الگو گرفته و همه‌ی محتوا از دیتابیس خوانده می‌شود.

## دستورهای پرکاربرد
- تست: `php artisan test`
- مایگریت و سید مجدد: `php artisan migrate:fresh --seed --force`
- اجرای محلی: `php artisan serve --host=127.0.0.1 --port=8085`
- پاک کردن کش تنظیمات پس از تغییر دستی دیتابیس: `php artisan cache:clear` (مدل `Setting` خودش کش را پاک می‌کند)

## نکته‌های توسعه
- توابع کمکی در `app/Support/helpers.php`: `setting()`، `en_num()`، `fa_num()`، `toman()`، `hl()` (تبدیل `**متن**` به `<em>`). این فایل در `composer.json` بخش autoload files ثبت شده است.
- قیمت‌ها به تومان و عدد صحیح ذخیره می‌شوند؛ در ورودی‌های ادمین ارقام فارسی با `en_num` تبدیل می‌شوند.
- بخش‌های صفحه اصلی در `resources/views/partials/sections/` و با داده‌ی `ShopController::home` کار می‌کنند.
- ویترین‌های ویژه (`Showcase`) با فیلد `slot` شناخته می‌شوند: `hero_float`, `zodiac`, `big_1`, `big_2`, `review_banner`, `skyline`.
- پنل ادمین از `config/admin.php` تغذیه می‌شود؛ برای افزودن منبع جدید فقط یک ورودی به `resources` و در صورت نیاز فیلد جدید به انواع `ResourceController` اضافه کنید.
- نوع‌های فیلد پشتیبانی‌شده: `text`, `textarea`, `number`, `money`, `bool`, `select`, `image` (با `{key}_pick`)، `relation`, `relation_many`, `list`.
- در Vercel آپلودها باید در `VercelRuntime::tmpRoot().'/uploads'` ذخیره شوند؛ این منطق در `ResourceController` پیاده شده است.
- شماره سفارش با پیشوند `ZR-` ساخته می‌شود.
- `site.js` بدون وابستگی بیرونی است؛ سبد با `fetch` و توکن CSRF در هدر `X-CSRF-TOKEN` کار می‌کند.

## امنیت
- بدون احراز هویت به `/admin/*` دسترسی نیست (`auth` middleware)؛ مهمان‌ها به `admin.login` هدایت می‌شوند.
- برای تغییرات جدید در فرم‌ها `@csrf` و در اعتبارسنجی از قوانین سخت‌گیرانه استفاده کنید.
- رمز ادمین فقط از `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`) با حداقل ۱۲ کاراکتر ساخته می‌شود.
- در Blade از `{!! !!}` فقط برای خروجی‌های امن مثل `hl()` و `nl2br(e())` استفاده کنید.
