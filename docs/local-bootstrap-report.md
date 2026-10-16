# تقرير التشغيل المحلي — 2026-10-15

> سجل تاريخي لخط الأساس وقت التنفيذ. الإصدارات ونتائج التدقيق الحالية موثقة في [README](../README.md) و[مصفوفة الأدلة](evidence-matrix.md).

التطبيق يعمل على `http://localhost:8081` داخل مشروع Compose المستقل `laravelops-local`. حالتا التطبيق وMySQL هما `healthy`. نُفذت migrations العشرون على قاعدة التطوير الجديدة `laravelops_local` فقط. لم يُلمس أي اتصال إنتاج أو AWS، ولم يحدث commit أو push أو نشر.

## الملفات المتغيرة في هذه المهمة

| الملف | التغيير |
| --- | --- |
| `Dockerfile` | تثبيت صور Node وComposer بالدجست، والإبقاء على PHP المثبت بالدجست؛ إنشاء مسارات التخزين قبل Composer autoload؛ إنشاء رابط public/storage؛ هدف testing منفصل مع اعتمادات التطوير، وهدف runtime افتراضي بدونها. |
| `.dockerignore` | استبعاد رابط التخزين وبيانات الرفع المحلية وdocs وscripts من سياق التطبيق، مع الإبقاء على استبعادات الأسرار ونسخة import الموجودة سابقًا. |
| `docker-compose.yml` | MySQL 8.0.46 مثبت بالدجست؛ قاعدة واسم مستخدم محليان ثابتان؛ إلغاء استيراد SQL التلقائي؛ إزالة نشر منفذ MySQL؛ نشر HTTP على loopback فقط؛ فحوص صحة فعلية. |
| `.env.example` | توثيق مفاتيح LOCAL الأربعة الخاصة بمسار التشغيل المعزول. |
| `docker/entrypoint.sh` | رفض APP_KEY المفقود برسالة واضحة؛ استخدام إعدادات الحاوية بدل نسخ .env؛ التحقق من قابلية الكتابة وعدم تجاهل فشل config:clear. |
| `scripts/local-up.sh` | توسيع السكربت الموجود: إعداد .env.local محلي، تحقق صارم، بناء وانتظار صحة، تحقق من هوية قاعدة البيانات، migrations آمنة وقياس زمن الإقلاع؛ خيار --no-build. |
| `README.md` | خطوات التشغيل والاختبار والإيقاف مع حفظ البيانات؛ إزالة تعليمات حذف الأحجام من مسار الإعداد المحلي. |
| `docs/local-bootstrap-report.md` | هذا التقرير. |

تم الحفاظ على تعديلات الصلاحيات والاختبارات وملفات الواجهة والتعديلات السابقة الأخرى. لم تُعدّل ملفات Kubernetes أو Terraform أو CI/CD في هذه المهمة.

## الاعتمادات والإصدارات

- PHP **8.0.30**، Node **16.20.2** مع npm **8.19.4**، Composer **2.7.9**، MySQL **8.0.46**. الصور الأربع مثبتة بالدجست؛ حزم نظام PHP تعتمد على Debian snapshot المثبت الموجود في ملف Dockerfile.
- `app/composer.lock` موجود ومتوافق مع manifest؛ نجح `composer validate --no-check-publish`.
- `app/package-lock.json` الموجود مسبقًا كملف غير متتبع يطابق `package.json`، بإصدار lockfile رقم 2 وintegrity hashes للحزم المحملة عبر HTTPS. لم يُعد توليده أو تغيير إصدارات الاعتمادات.
- البناء يستخدم `composer install` و`npm ci --legacy-peer-deps` من القفل. كانت طبقات تثبيت اعتمادات runtime والواجهة موجودة في الكاش؛ تثبيت اعتمادات التطوير في هدف testing نُفذ فعليًا ونجح.
- نُزلت صورة MySQL وثُبتت اعتمادات الاختبار داخل Docker بعد موافقة المالك؛ لم تُثبت اعتمادات على الجهاز المضيف.

## عزل البيئة وحفظ البيانات

السكربت يمرر ملف Compose واسم المشروع و`.env.local` صراحة، ولا يحمّل `.env` أو `app/.env`. تُقرأ مفاتيح LOCAL المحددة كبيانات دون source، وتُستبعد قيمها الموروثة من shell. هذا يمنع تأثير أولوية متغيرات shell على القيم المقصودة، وفق [توثيق Docker لأولوية المتغيرات](https://docs.docker.com/compose/how-tos/environment-variables/envvars-precedence/).

ملف `.env.local` مولّد بصلاحيات `600` ومتجاهَل بواسطة Git؛ لم تُطبع قيمه. يرفض السكربت إنشاء بيانات اعتماد بديلة إذا كان الملف مفقودًا وأحجام المشروع موجودة. كما يرفض Docker daemon بعيدًا وأسماء مشاريع خارج بادئة `laravelops-local`.

إعداد اتصال التطبيق ثابت على خدمة `db` وقاعدة `laravelops_local`، و`DATABASE_URL` فارغ. قبل migrations يتحقق PHP من البيئة ونوع الاتصال والمضيف والمنفذ واسم القاعدة والمستخدم، ثم يقرأ `SELECT DATABASE()` للتحقق من الاتصال الفعلي. فحص صحة MySQL ينفذ SELECT بحساب التطبيق بدل الاكتفاء بـping.

الأحجام المحلية هي `laravelops-local_dbdata` و`laravelops-local_app_storage`. لم تُحذف أحجام أو بيانات أو كاش. نجحت إعادة التشغيل مع بقاء ملف تحقق في التخزين وسجلات migrations العشرين، وأعاد التشغيل المتكرر `Nothing to migrate.`. الملف التجريبي غير الحساس موجود في `storage/app/local-bootstrap-smoke.txt` داخل حجم التخزين.

## أوامر البناء والاختبار وأكواد الخروج

الأوامر من جذر المستودع ما لم يُذكر خلاف ذلك:

| الأمر | Exit code | النتيجة |
| --- | --- | --- |
| `docker pull mysql:8.0.46` | 0 | تنزيل الصورة بعد الموافقة، ثم تثبيت الدجست الناتج في Compose. |
| `./scripts/local-up.sh` | 0 | بناء runtime، صحة الخدمتين، تحقق القاعدة، 20 migration، ونجاح /health. |
| `./scripts/local-up.sh` مرة ثانية | 0 | تشغيل متكرر ناجح؛ Nothing to migrate. |
| `docker compose -p laravelops-local --env-file .env.local -f docker-compose.yml stop` | 0 | إيقاف الحاويات مع حفظ الأحجام. |
| `./scripts/local-up.sh` بعد الإيقاف | 0 | إعادة تشغيل ناجحة وبقاء البيانات. |
| `./scripts/local-up.sh --no-build` | 0 | إعادة استخدام الصورة دون بناء؛ نجاح التحقق وmigrations و/health. |
| `docker build --pull=false --target testing -t laravelops:local-test .` | 0 | بناء صورة الاختبار من ملف القفل. |
| `docker run --rm --pull never --network none laravelops:local-test --testdox` | 0 | **22 اختبارًا و985 تحققًا** للتطبيق الأساسي على SQLite في الذاكرة. |
| أمر اختبار import أدناه | 0 | **17 اختبارًا و408 تحققات** على SQLite في الذاكرة. |
| `curl --noproxy '*' -fsS --max-time 10 http://127.0.0.1:8081/health` | 0 | `{"status":"ok"}`. |
| `bash -n scripts/local-up.sh` و`sh -n docker/entrypoint.sh` | 0 لكل منهما | صحة تركيب السكربتين. |
| أمر ShellCheck أدناه | 0 | دون ملاحظات في النسخة النهائية. |
| أمر Hadolint أدناه | 0 | دون أخطاء عند عتبة error. |
| `git diff --check` | 0 | لا أخطاء whitespace. |

اختبار النسخة القديمة يستخدم نسخة المصدر المؤقتة المعزولة من مهمة الصلاحيات السابقة، لأن `import` مستبعدة من صورة runtime:

```bash
docker run --rm --pull never --network none --user 0:0 --entrypoint php \
  --mount type=bind,src=/tmp/laravelops-p0-60fwp5p4/import,dst=/work \
  -w /work laravelops:local-test vendor/bin/phpunit --testdox
```

فحص Composer دون تثبيت أي شيء على المضيف:

```bash
docker run --rm --pull never --network none --entrypoint composer \
  --mount type=bind,src="$PWD/app/composer.json",dst=/work/composer.json,readonly \
  --mount type=bind,src="$PWD/app/composer.lock",dst=/work/composer.lock,readonly \
  -w /work composer:2.7 validate --no-check-publish
```

نتيجته `0`. وفحوص shell وDockerfile:

```bash
docker run --rm --pull never --network none --entrypoint shellcheck \
  -v "$PWD/scripts/local-up.sh:/local-up.sh:ro" \
  -v "$PWD/docker/entrypoint.sh:/entrypoint.sh:ro" \
  koalaman/shellcheck-alpine:v0.10.0 /local-up.sh /entrypoint.sh

docker run --rm --pull never --network none --entrypoint sh \
  -v "$PWD/Dockerfile:/Dockerfile:ro" hadolint/hadolint:2.12.0-alpine \
  -c 'hadolint --failure-threshold error /Dockerfile'
```

الصور المستخدمة للفحص كانت موجودة محليًا. فحص HTTP فعلي أكد: `/health` و`/` و`/login` وملفا CSS/JS يعيدون 200، و`/panel` يعيد 302، و`/register` يعيد 404. أكد الفحص أيضًا أن صورة التطبيق لا تحتوي `.env` وأن رابط التخزين يشير إلى مسار دائم قابل للكتابة، وأن MySQL لا يملك port binding على المضيف.

فحوص رفض متعمدة:

- تشغيل الصورة دون APP_KEY: `docker run --rm --pull never --network none laravelops:local` أعاد **78** مع رسالة إعداد واضحة.
- سبعة فحوص للسكربت في مجلدات مؤقتة رفضت endpoint Docker بعيدًا، واسم مشروع غير محلي، ومفتاح تطبيق غير صالح، ومنفذ غير صالح، وبيانات اعتماد ناقصة، ومفتاح إعداد غير مدعوم، وغياب env مع وجود الأحجام. أعاد كل سيناريو **1 المتوقع** دون بدء خدمات أو إنشاء بيانات اعتماد بديلة.
- تشغيل تحقق migrations داخل الحاوية مع تجاوز APP_ENV أو DB_HOST أو DB_DATABASE بقيم غير مطابقة أعاد **1 المتوقع** قبل إجراء اتصال بقاعدة غير مطابقة.

أثناء العمل نجح أول بناء runtime، لكن محاولة الإقلاع المحيطة به انتهت بـ**2** لأن السكربت عُدّل أثناء تنفيذه. أُعيد تشغيل النسخة المكتملة ونجحت. أول استدعاء لأداة ShellCheck انتهى بـ127 بسبب entrypoint غير مناسب للصورة؛ صُحح الاستدعاء، ثم أُصلحت ملاحظات الفحص ونجح الفحص النهائي بـ0.

## قياسات الزمن الفعلية

بيئة القياس: Docker Desktop / Engine 29.4.3، Compose 5.1.3، x86_64، 12 CPU و8,207,302,656 بايت ذاكرة متاحة لمحرك Docker. القياس الخارجي استخدم `time.monotonic()` حول استدعاء السكربت كاملًا. قيم السكربت الداخلية صحيحة بالثواني الكاملة وتبدأ بعد التحقق من الإعدادات.

| الحالة | زمن الأمر كاملًا | زمن البناء/تحضير الصور داخل السكربت | الزمن الداخلي حتى نجاح /health |
| --- | --- | --- | --- |
| أول إقلاع ناجح: صور وطبقات بناء موجودة، أحجام وقاعدة MySQL جديدتان | **45.70 ثانية** | 2 ثانية | 44 ثانية |
| إعادة تشغيل السكربت مع الأحجام الموجودة والخدمات العاملة، وبناء من الكاش | **15.33 ثانية** | 3 ثوانٍ | 14 ثانية |
| بعد إيقاف الخدمتين، مع صور وكاش وأحجام محفوظة | **16.71 ثانية** | 2 ثانية | 16 ثانية |

**لم يُقَس cold-cache كامل.** كانت الصور الأساسية وطبقات Composer وnpm موجودة مسبقًا، وصورة MySQL نُزلت قبل بدء القياس. أول محاولة بناء بكاش جزئي أعادت خطوات نسخ المصدر وتهيئة runtime، لكن إقلاعها لم يكتمل فلا تُستخدم كقياس بدء. لم يُحذف كاش للحصول على رقم بارد، ولا توجد مقارنة قبل/بعد تثبت تحسن الأداء. بناء صورة testing ليس جزءًا من قياسات الإقلاع.

## الحدود والمتبقي

- لا يوجد عائق حالي لتشغيل البيئة المحلية؛ تُركت الخدمتان بحالة healthy.
- إلغاء رمز GitLab القديم ما زال غير مؤكد، ولم يُقرأ الرمز أو يُستخدم.
- PHP وNode المثبتان يحافظان على توافق Laravel 6 القديم؛ ترقيات الإصدارات المدعومة عمل منفصل.
- لا يُنشئ الإقلاع مستخدمًا إداريًا أو محتوى تجريبيًا، ولا يفتح التسجيل. الدخول للإدارة يتطلب حسابًا موثوقًا ممنوحًا له is_admin صراحةً.
- لم يُختبر مسار أول تنزيل كامل بلا كاش أو تشغيله على ARM، ولم تُختبر تغييرات Kubernetes أو Terraform أو CI/CD.
