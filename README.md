# Furniture Transport Management (Procedural PHP)

نظام ويب لإدارة نقل الأثاث بين المحلات والزبائن عبر ناقلين معتمدين.

## Stack
- PHP Native Procedural (بدون Framework)
- MySQL
- Bootstrap 5 + JavaScript + Chart.js

## Structure
- `config/` إعدادات النظام وقاعدة البيانات
- `helpers/` دوال مساعدة (auth, wallet, audit...)
- `scripts/` منطق المعالجة (بديل Controllers)
- `views/` الواجهات
- `db/schema.sql` سكربت القاعدة الكامل
- `uploads/` صور إثبات التسليم

## Quick Start
1. أنشئ قاعدة البيانات باستيراد `db/schema.sql`.
2. اضبط متغيرات البيئة (اختياري):
   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
3. شغّل السيرفر المحلي:
   ```bash
   php -S 0.0.0.0:8000
   ```
4. افتح `http://localhost:8000`.

## Default Admin
- Email: `admin@example.com`
- Password: `admin123`

## Covered modules
- Authentication + Roles (Admin / Shop / Transporter)
- Orders creation with automatic direction classification
- Dynamic pricing by direction/size/stairs/no elevator
- Trip planning & assignment
- Transporter trip execution + delivery proof image upload
- Wallet and settlement updates (shop/transporter)
- Profit reports and dashboard KPIs
- Audit logs for key operations

## Notes
- الطباعة PDF هنا مبنية بصيغة printable report (window.print) بدون مكتبات خارجية.
- يدعم حالات الطلب والرحلة المطلوبة على مستوى قاعدة البيانات والتحديثات الأساسية في الواجهة.
