# تقرير إصلاح صلاحيات إدارة CMS — 2026-10-15

> سجل تاريخي لتنفيذ P0. أُعيد تشغيل اختبارات الصلاحيات لاحقًا على Laravel 12 وPHP 8.3؛ راجع [مصفوفة الأدلة](evidence-matrix.md).

تم تنفيذ إصلاح P0 محليًا. لا نشر ولا commit ولا push ولا وصول إلى AWS، ولم تُشغّل أوامر على قاعدة بيانات التطبيق الفعلية. استؤنف العمل بناءً على توجيه المالك الأخير بالبدء؛ حالة إلغاء رمز GitLab ما زالت غير مؤكدة. التحقق السابق من الريموت لم يجد بيانات اعتماد مضمنة في عنوانَي الجلب والدفع، ولم تُعرض قيمتهما.

## السلوك بعد الإصلاح

- استخدام تسجيل الدخول الحالي وحارس الجلسة `web`، مع اشتراط `auth` و`can:manage-cms` معًا لكل عمليات الإدارة.
- بوابة `manage-cms` تسمح فقط لمستخدم لديه `is_admin = true`.
- إضافة migration تجعل `is_admin` افتراضيًا `false` للمستخدمين الحاليين والجدد. الحقل خارج `$fillable` لمنع منح الصلاحية عبر mass assignment.
- الزائر يُحوّل إلى `/login`، أو يحصل على `401` عند طلب JSON. المستخدم المسجّل غير المسؤول يحصل على `403`.
- إبقاء التسجيل العام مغلقًا: `GET /register` و`POST /register` يعيدان `404`، حتى مع إرسال `is_admin`.
- الحفاظ على صفحات الموقع ونماذج التعليقات والتواصل العامة.
- الإبقاء على CSRF الفعلي دون إضافة استثناءات. تم التأكد من وجود `@csrf` في نماذج الإدارة وتسجيل الدخول، واختبار رفض الطلبات دون الرمز أو برمز غير صحيح بـ`419`.

## حصر مسارات الإدارة

في التطبيق الأساسي، **65 تعريف مسار** تعطي **111 زوجًا من HTTP method وURI**، باحتساب HEAD وPATCH.

| بادئة المورد | Controller |
| --- | --- |
| `panel` | `PanelController` |
| `panel/blog` | `BlogController` |
| `panel/content` | `ContentController` |
| `panel/video` | `VideoController` |
| `panel/troweqa` | `TroweqaController` |
| `panel/album` | `AlbumController` |
| `panel/photo` | `PhotoController` |
| `panel/instagram` | `InstagramController` |
| `panel/twitter` | `TwitterController` |

كل بادئة مما سبق مسجلة بـ`Route::resource` وتشمل:

| الطرق | المسار النسبي | العملية |
| --- | --- | --- |
| GET, HEAD | `/` | index |
| GET, HEAD | `/create` | create |
| POST | `/` | store |
| GET, HEAD | `/{id}` | show |
| GET, HEAD | `/{id}/edit` | edit |
| PUT, PATCH | `/{id}` | update |
| DELETE | `/{id}` | destroy |

بالإضافة إلى `GET/HEAD panel/social` و`POST panel/social` عبر `SocialSettingsController`.

نسخة التطبيق المستقلة داخل `app/import` مستبعدة من صورة النشر الحالية عبر `.dockerignore`، لكن مساراتها كانت مكافئة وغير محمية. تم تأمين موارد `panel` و`panel/blog` و`panel/content` و`panel/video` فيها أيضًا: **28 تعريفًا و48 زوجًا من method وURI**، مع تفعيل تسجيل الدخول الموجود وتعطيل التسجيل العام.

لم يوجد endpoint إداري مسجل خارج هذه المجموعات في ملفات المسارات الحالية. `ContactMessageController` موجود دون مسارات مسجلة، ولم تُضف له مسارات. بقي `/api/user` على حمايته الحالية `auth:api`.

بعض دوال CRUD المسجلة كانت فارغة مسبقًا؛ شملتها حماية الصلاحيات دون إضافة وظائف جديدة لها. اختبار التحديث المسموح ينفذ تحديث إعدادات التواصل الفعلي، واختبارا الإنشاء والحذف المسموحين ينفذان عمليات على المقالات.

## الملفات المعدلة في هذه المهمة

التطبيق الأساسي:

- `app/app/User.php`
- `app/app/Providers/AuthServiceProvider.php`
- `app/routes/web.php`
- `app/database/migrations/2026_10_15_000000_add_is_admin_to_users_table.php` — جديد.
- `app/phpunit.xml`
- `app/tests/bootstrap.php`
- `app/tests/CreatesApplication.php`
- `app/tests/Feature/ExampleTest.php` — الحفاظ على فحص health وتصحيح افتراض سماح أي مستخدم بالإدارة.
- `app/tests/Unit/ExampleTest.php` — الحفاظ على اختبار إخفاء كلمة المرور وإضافة منع التصعيد بالصلاحية.
- `app/tests/Feature/AdminAuthorizationTest.php` — جديد.
- `app/tests/Feature/AdminCrudAuthorizationTest.php` — جديد.
- `app/tests/Feature/PublicRoutesTest.php` — جديد.
- `app/tests/Support/EnforceCsrfToken.php` — جديد؛ تفعيل فحص CSRF داخل الاختبارات فقط.

نسخة `import`:

- `app/import/app/User.php`
- `app/import/app/Providers/AuthServiceProvider.php`
- `app/import/app/Http/Controllers/Auth/LoginController.php`
- `app/import/routes/web.php`
- `app/import/database/migrations/2026_10_15_000000_add_is_admin_to_users_table.php` — جديد.
- `app/import/resources/views/auth/login.blade.php` — جديد، باستخدام نموذج الدخول الموجود في التطبيق الأساسي.
- `app/import/phpunit.xml`
- `app/import/tests/bootstrap.php`
- `app/import/tests/CreatesApplication.php`
- `app/import/tests/Feature/ExampleTest.php`
- `app/import/tests/Unit/ExampleTest.php` — استبدال `assertTrue(true)` باختبارات سلوك حقيقية.
- `app/import/tests/Feature/AdminAuthorizationTest.php` — جديد.
- `app/import/tests/Support/EnforceCsrfToken.php` — جديد.

وهذا التقرير: `docs/P0-admin-authorization-report.md`.

التعديلات السابقة على Docker وCI وREADME وملفات frontend والسكربتات ونموذج الدخول الأساسي بقيت كما هي. بُني تعديل المسارات والاختبارات الأساسية على التعديلات الموجودة وقت البدء دون إرجاعها.

## عزل الاختبارات

الجهاز المضيف لا يحتوي على PHP. استُخدمت صورة Docker المحلية الموجودة `laravelops:audit`، بإصدار PHP 8.0.30 وPHPUnit 8.5.50 واعتمادات Laravel 6 المثبتة من `app/composer.lock`.

نُسخت ملفات المصدر المطلوبة فقط إلى `/tmp/laravelops-p0-60fwp5p4/main` و`/tmp/laravelops-p0-60fwp5p4/import`. لم تُنسخ `.env` أو السجلات أو ملفات config/route cache الموجودة. تم تثبيت اعتمادات التطوير في النسخة المؤقتة باستخدام `--no-scripts` وComposer home جديد دون بيانات اعتماد. استخدمت نسخة `import` نفس اعتمادات التطبيق الأساسي للاختبار؛ لم تُغيّر قيود Composer الخاصة بها.

يفرض bootstrap الاختبارات `APP_ENV=testing` وSQLite `:memory:` و`DATABASE_URL` فارغًا قبل تشغيل Laravel، ويستخدم مفتاح تطبيق خاصًا بالاختبار ومسارات cache مؤقتة عشوائية. لا يحمّل `.env` المحلي. يتحقق إنشاء التطبيق من عزل الاتصال قبل تشغيل migrations. تُنشأ الجداول بواسطة `migrate` في الذاكرة فقط، دون `migrate:fresh` أو reset أو rollback. شُغلت جميع الاختبارات مع `--network none` ودون ربط قاعدة بيانات أو مجلد المصدر الفعلي بالحاوية.

## الأوامر والنتائج

| الأمر أو التحقق | Exit code | النتيجة |
| --- | --- | --- |
| `git status --short` | 0 | تسجيل التعديلات الموجودة قبل العمل ومراجعتها بعده. |
| `php -v` على المضيف | 127 | PHP غير مثبت؛ انتقل التشغيل إلى Docker. |
| `composer install --prefer-dist --no-interaction --no-progress --no-scripts` داخل الحاوية المؤقتة | 0 | تثبيت اعتمادات الاختبار من lock دون تغيير lock في المستودع. |
| أول تشغيل كامل لـPHPUnit في التطبيق الأساسي | 2 | خطأ في تجهيز fixture لـContent بسبب mass assignment؛ صُحح fixture دون تعديل صلاحيات النموذج. |
| التشغيل النهائي للتطبيق الأساسي الموضح أدناه | 0 | **22 اختبارًا، 985 تحققًا**. |
| التشغيل النهائي لنسخة import الموضح أدناه | 0 | **17 اختبارًا، 408 تحققات**. |
| قراءة inventory المسارات داخل كل حاوية اختبار | 0 لكل نسخة | 65/111 للتطبيق الأساسي و28/48 لـimport. |
| إزالة `can:manage-cms` في النسخة المؤقتة وتشغيل اختبار المستخدم العادي | 1 متوقع | الاختبار فشل لأن `/panel/blog` أعاد 200 بدل 403. |
| إزالة `auth` والبوابة في النسخة المؤقتة وتشغيل اختبار الزائر | 1 متوقع | الاختبار فشل لأن `/panel/blog` أعاد 200 بدل التحويل إلى تسجيل الدخول. |
| `git diff --check` | 0 | لا أخطاء whitespace. |
| `rg -n 'assertTrue\(true\)' app/tests app/import/tests` | 1 | لا تطابقات؛ هذا رمز rg الطبيعي عند عدم وجود نتائج. |

أوامر التشغيل النهائي، من جذر المستودع:

```bash
docker run --rm --network none --user 0:0 --entrypoint php \
  --mount type=bind,src=/tmp/laravelops-p0-60fwp5p4/main,dst=/work \
  -w /work laravelops:audit vendor/bin/phpunit --testdox

docker run --rm --network none --user 0:0 --entrypoint php \
  --mount type=bind,src=/tmp/laravelops-p0-60fwp5p4/import,dst=/work \
  -w /work laravelops:audit vendor/bin/phpunit --testdox
```

الاختبارات تغطي الرفض لكل مسارات الإدارة، وتسجيل الدخول الفعلي للمستخدم العادي والمسؤول، ومنع التسجيل العام والتصعيد عبر بيانات الطلب، وعدم تغيير السجلات أو رفع الملفات عند رفض create/update/delete، ونجاح عمليات فعلية للمسؤول، ورفض CSRF غير الصحيح، واستمرار الصفحات والتعليقات والتواصل العامة. أُعيدت ملفات النسخة المؤقتة بعد اختبارات إزالة الحماية، ونجحت المجموعة الكاملة بعدها.

## المتبقي قبل تفعيل الإصلاح في بيئة فعلية

- لم تُطبّق migration على قاعدة بيانات فعلية، وفق نطاق المهمة. يلزم تطبيقها ضمن إجراء نشر معتمد لاحقًا، ثم منح `is_admin` صراحةً لحساب إداري موثوق من جهة الخادم. جميع الحسابات غير مخولة افتراضيًا؛ لا ترقية تلقائية ولا تسجيل إداري عام.
- حالة إلغاء رمز GitLab المكشوف غير مؤكدة؛ صفحتا الحساب والمشروع اللتان شاركهما المالك لا تعرضان رموزًا نشطة. تنظيف الريموت لا يلغي الرمز لدى GitLab.
- التحقق هنا على SQLite معزولة، وليس اختبار تكامل على MySQL أو بيئة إنتاج. لم يُغيّر CI/CD أو Terraform أو Kubernetes في هذه المهمة.
