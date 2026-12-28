# CLAUDE.md — zarrina-jewelry

راهنمای کار برای دستیارهای کدنویسی در این پروژه. جزئیات بیشتر در `AGENTS.md` است.

- پروژه: فروشگاه جواهرات «زرینا» — Laravel 13 + SQLite + Blade فارسی/RTL.
- تست: `php artisan test` (باید بدون خطا پاس شود).
- دیتابیس محلی: `database/database.sqlite`؛ ساخت مجدد: `php artisan migrate:fresh --seed --force`.
- اجرا: `php artisan serve --host=127.0.0.1 --port=8085`.
- صفحه اصلی (`/`) باید ظاهر قالب `03-zarrina-jewelry-shop.html` را حفظ کند؛ تغییرها فقط داینامیک و از دیتابیس باشند.
- پنل ادمین: `/admin` — منابع و فیلدها در `config/admin.php` تعریف شده‌اند.
- متن‌های سایت در جدول `settings` (گروه‌های `config/admin.php → setting_groups`) ذخیره می‌شوند.
- برای فایل‌های جدید Blade از `{{ }}` استفاده کنید؛ `{!! !!}` فقط با داده‌ی امن.
- رمز ادمین: `.env` → `ADMIN_EMAIL`, `ADMIN_PASSWORD` (حداقل ۱۲ کاراکتر).
- بدون درخواست کاربر commit یا push نکنید؛ این پروژه مخزن git ندارد.
