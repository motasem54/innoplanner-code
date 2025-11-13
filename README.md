# متجر الاكسسوارات الإلكتروني

موقع إلكتروني متكامل لبيع الاكسسوارات تم بناؤه باستخدام PHP و MySQL.

## المميزات

### للعملاء:
- 🏪 عرض المنتجات مع التصنيفات
- 🔍 البحث عن المنتجات
- 🛒 سلة تسوق كاملة
- 📦 نظام الطلبات
- 📱 تصميم متجاوب (Responsive)
- ⭐ عرض المنتجات المميزة

### للمديرين:
- 📊 لوحة تحكم شاملة
- ➕ إضافة وتعديل وحذف المنتجات
- 📂 إدارة التصنيفات
- 📋 إدارة الطلبات وتغيير حالتها
- 📈 إحصائيات المبيعات

## المتطلبات

- PHP 7.4 أو أحدث
- MySQL 5.7 أو أحدث
- خادم ويب (Apache أو Nginx)
- phpMyAdmin (اختياري)

## التثبيت

### 1. تحميل الملفات

قم بنسخ جميع الملفات إلى مجلد الخادم المحلي:
- XAMPP: `C:\xampp\htdocs\accessories-shop\`
- WAMP: `C:\wamp64\www\accessories-shop\`
- MAMP: `/Applications/MAMP/htdocs/accessories-shop/`

### 2. إنشاء قاعدة البيانات

1. افتح phpMyAdmin من المتصفح: `http://localhost/phpmyadmin`
2. قم بإنشاء قاعدة بيانات جديدة باسم `accessories_shop`
3. اختر قاعدة البيانات ثم اذهب إلى تبويب "Import"
4. قم بتحميل ملف `database.sql`
5. اضغط على "Go" لتنفيذ الاستعلامات

### 3. إعداد الاتصال بقاعدة البيانات

افتح ملف `config.php` وقم بتعديل إعدادات الاتصال حسب الحاجة:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'accessories_shop');
```

### 4. إنشاء مجلدات الصور

قم بإنشاء المجلدات التالية:
```
images/
├── products/
└── categories/
```

يمكنك إنشاء المجلدات عبر الأمر:
```bash
mkdir -p images/products images/categories
```

### 5. تشغيل الموقع

1. تأكد من تشغيل خادم Apache و MySQL
2. افتح المتصفح واذهب إلى: `http://localhost/accessories-shop/`

## معلومات تسجيل الدخول للوحة التحكم

للوصول إلى لوحة التحكم:

**الرابط:** `http://localhost/accessories-shop/admin/login.php`

**بيانات الدخول الافتراضية:**
- اسم المستخدم: `admin`
- كلمة المرور: `admin123`

⚠️ **مهم:** قم بتغيير كلمة المرور الافتراضية بعد أول تسجيل دخول!

## هيكل المشروع

```
accessories-shop/
├── admin/                      # لوحة التحكم
│   ├── index.php              # الصفحة الرئيسية للوحة التحكم
│   ├── login.php              # صفحة تسجيل الدخول
│   ├── logout.php             # تسجيل الخروج
│   ├── products.php           # إدارة المنتجات
│   ├── categories.php         # إدارة التصنيفات
│   ├── orders.php             # إدارة الطلبات
│   └── api/
│       └── get-order.php      # API لجلب تفاصيل الطلب
├── api/                        # APIs
│   └── add-to-cart.php        # API إضافة للسلة
├── images/                     # مجلد الصور
│   ├── products/              # صور المنتجات
│   └── categories/            # صور التصنيفات
├── config.php                  # إعدادات الاتصال بقاعدة البيانات
├── index.php                   # الصفحة الرئيسية
├── product.php                 # صفحة تفاصيل المنتج
├── cart.php                    # سلة التسوق
├── checkout.php                # صفحة إتمام الطلب
├── order-success.php           # صفحة نجاح الطلب
├── style.css                   # ملف التنسيقات
├── script.js                   # ملف JavaScript
├── database.sql                # قاعدة البيانات
└── README.md                   # هذا الملف
```

## قاعدة البيانات

### الجداول:

1. **categories** - التصنيفات
   - id, name, description, image, created_at

2. **products** - المنتجات
   - id, category_id, name, description, price, image, stock, is_featured, created_at, updated_at

3. **users** - المستخدمين
   - id, username, email, password, full_name, phone, address, is_admin, created_at

4. **cart** - السلة
   - id, session_id, product_id, quantity, created_at

5. **orders** - الطلبات
   - id, customer_name, customer_email, customer_phone, customer_address, total_amount, status, created_at, updated_at

6. **order_items** - عناصر الطلبات
   - id, order_id, product_id, product_name, quantity, price

## الاستخدام

### إضافة منتج جديد:

1. قم بتسجيل الدخول إلى لوحة التحكم
2. اذهب إلى "المنتجات"
3. اضغط على "إضافة منتج جديد"
4. املأ البيانات المطلوبة
5. اضغط على "حفظ"

### إدارة الطلبات:

1. اذهب إلى "الطلبات" من لوحة التحكم
2. يمكنك تغيير حالة الطلب من القائمة المنسدلة:
   - معلق (Pending)
   - قيد المعالجة (Processing)
   - مكتمل (Completed)
   - ملغى (Cancelled)
3. اضغط على "عرض التفاصيل" لرؤية تفاصيل الطلب الكامل

### إضافة صور المنتجات:

1. ضع صور المنتجات في مجلد `images/products/`
2. عند إضافة منتج، أدخل اسم الملف فقط (مثل: `product1.jpg`)

## التخصيص

### تغيير اسم الموقع:

في ملف `config.php`:
```php
define('SITE_NAME', 'اسم المتجر الجديد');
```

### تغيير العملة:

في ملف `config.php`:
```php
define('CURRENCY', 'ر.س'); // أو أي عملة أخرى
```

### تغيير سعر الشحن:

في ملف `cart.php` و `checkout.php`:
```php
$shipping = 50; // غيّر القيمة حسب الحاجة
```

### تخصيص الألوان:

قم بتعديل ملف `style.css` لتغيير الألوان والأنماط.

## الأمان

### نصائح أمنية مهمة:

1. **تغيير كلمة مرور المدير:** غيّر كلمة المرور الافتراضية فوراً
2. **حماية ملف config.php:** لا تشارك معلومات قاعدة البيانات
3. **تحديث كلمات المرور:** استخدم كلمات مرور قوية
4. **النسخ الاحتياطي:** احفظ نسخة احتياطية من قاعدة البيانات بانتظام
5. **HTTPS:** استخدم SSL/TLS في بيئة الإنتاج

### تغيير كلمة مرور المدير:

قم بتشغيل هذا الاستعلام في phpMyAdmin (بعد تغيير 'new_password' بكلمة المرور الجديدة):

```sql
UPDATE users
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE username = 'admin';
```

أو استخدم PHP لتوليد hash:
```php
echo password_hash('new_password', PASSWORD_DEFAULT);
```

## استكشاف الأخطاء

### خطأ الاتصال بقاعدة البيانات:
- تأكد من تشغيل MySQL
- تحقق من بيانات الاتصال في `config.php`
- تأكد من إنشاء قاعدة البيانات واستيراد `database.sql`

### الصور لا تظهر:
- تأكد من وجود مجلد `images/products/`
- تحقق من أذونات المجلد (755)
- تأكد من وجود الصور بالأسماء الصحيحة

### المنتجات لا تظهر:
- تأكد من وجود بيانات في جدول products
- تحقق من أن المنتجات مرتبطة بتصنيفات موجودة

## الدعم الفني

إذا واجهت أي مشكلة:
1. تحقق من ملفات السجلات (logs) في خادم الويب
2. تأكد من تفعيل عرض الأخطاء في PHP:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```

## الترقيات المستقبلية المقترحة

- [ ] نظام المراجعات والتقييمات
- [ ] قائمة الأمنيات (Wishlist)
- [ ] مقارنة المنتجات
- [ ] تكامل مع بوابات الدفع
- [ ] نظام الكوبونات والخصومات
- [ ] متابعة الشحن
- [ ] إشعارات البريد الإلكتروني
- [ ] تقارير مبيعات متقدمة
- [ ] Multi-language support
- [ ] تطبيق موبايل

## الترخيص

هذا المشروع مجاني للاستخدام الشخصي والتجاري.

## المطور

تم تطوير هذا الموقع باستخدام:
- PHP
- MySQL
- HTML5 & CSS3
- JavaScript (Vanilla JS)

---

**ملاحظة:** هذا مشروع تعليمي/تجريبي. يُنصح بمراجعة الكود وتحسين الأمان قبل الاستخدام في بيئة الإنتاج.

**تاريخ الإنشاء:** 2024
**الإصدار:** 1.0.0
