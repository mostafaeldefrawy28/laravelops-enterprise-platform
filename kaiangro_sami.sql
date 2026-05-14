-- MySQL dump 10.13  Distrib 8.0.45, for Linux (x86_64)
--
-- Host: localhost    Database: kaiangro_sami
-- ------------------------------------------------------
-- Server version	8.0.45

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `albums`
--

DROP TABLE IF EXISTS `albums`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `albums` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `albums`
--

LOCK TABLES `albums` WRITE;
/*!40000 ALTER TABLE `albums` DISABLE KEYS */;
/*!40000 ALTER TABLE `albums` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blog`
--

DROP TABLE IF EXISTS `blog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blog` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `content` text,
  `image` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog`
--

LOCK TABLES `blog` WRITE;
/*!40000 ALTER TABLE `blog` DISABLE KEYS */;
INSERT INTO `blog` VALUES (1,'أصحاب النفوس العالية','<p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span dir=\"RTL\"></span><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:23.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#5F497A;mso-themecolor:accent4;\r\nmso-themeshade:191\"><span dir=\"RTL\"></span><span dir=\"RTL\"></span>&nbsp;لا يقفون عند حد .. بل يتطّلعون للمعالي ويسعون\r\nلها .. همتهم عالية وطموحهم كبير ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:23.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">وفي كل شأنٍ لهم سهم\r\nفهم يعقدون علاقات إيجابية مع غيرهم ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:23.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">ويصفحون عن من أخطأ في\r\nحقهم ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:23.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">ويتجاوزون عن هفوات\r\nغيرهم ولا يلقون لها بالاً ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:23.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">سخيّةً نفوسهم لا\r\nيتطلعون إلى أراذل الأمور ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify;text-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:23.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">تستّر بالسخاء فكل عيب &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; يغطّيه كما قيل السخاء<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:23.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">يبحثون عن حاجات الناس\r\nونقائصهم ويسعون لسدها لا ينتظرون ثناءً من أحد .. سوى المنعم المتفضل .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:23.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">إذا تأخّر بذلهم لسبب\r\nأو لآخر كأنهم يتقلبون في مقلاة ينتظرون فرجاً قريباً .. فلله درُّهم .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:3.0in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">محبكم / سامي الجارالله<o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:3.0in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">9 / 12 / 1431هـ</span><span lang=\"AR-SA\" style=\"font-size:\r\n24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"> <o:p></o:p></span></p>','blog/nfoos.jpg','2019-10-13 14:39:37','2019-10-22 12:09:01'),(2,'أقوالهم أعمال أم أعمالهم أقوال','<p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right;\"><span style=\"font-family: &quot;DecoType Naskh Special&quot;; font-size: 18pt;\">أعجب\r\nمن كثير ممن يتصف بالخير ويجعله له منهجاً لكن أقوالهم تسيطر على أعمالهم فهم\r\nيعشقون كثيراً الأحاديث والنقاشات فضلاً عن الملحوظات والانتقادات ...فالقناة\r\nالفلانية لا تقدم الإعلام كما ينبغي والداعية الفلاني يكثر الطرق في مواضيع ويجاهل\r\nأخرى ..والمؤلف الفلاني تنقصه الخبرة في مجال معين .</span><br></p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:18.0pt;line-height:115%;font-family:&quot;DecoType Naskh Special&quot;\">فهم\r\nباختصار يملكون نفساً طويلاً وجلداً &nbsp;عجيباً في مثل هذه الأمور .. و ياليتهم صرفوا\r\nشيئاً من ذلك في عمل تطوعي في مؤسسة خيرية مثلاً أو جعلوا جهدهم في تسخير أقلامهم\r\nضد أعداء الله .<o:p></o:p></span></p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:18.0pt;line-height:115%;font-family:&quot;DecoType Naskh Special&quot;\">أو\r\nعلى أقل تقدير طرحوا أفكاراً لنشر دين الله وسنة نبيه صلى الله عليه وسلم .<o:p></o:p></span></p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:18.0pt;line-height:115%;font-family:&quot;DecoType Naskh Special&quot;\">و\r\nلا ننسى أبداً كيف كان سلفنا الصالح يبادرون للعمل بمجرد العلم تزكية لتحصيله .<o:p></o:p></span></p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right; margin-right: 1in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:18.0pt;line-height:\r\n115%;font-family:&quot;DecoType Naskh Special&quot;\">هتف العلم بالعمل<o:p></o:p></span></p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right; margin-right: 1.5in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:18.0pt;line-height:\r\n115%;font-family:&quot;DecoType Naskh Special&quot;\">فإن أجابه وإلا ارتحل<o:p></o:p></span></p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right; margin-right: 1.5in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:18.0pt;line-height:\r\n115%;font-family:&quot;DecoType Naskh Special&quot;\">وابقوا سالمين من كل قول يتخلف عنه\r\nعمل .<o:p></o:p></span></p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right; margin-right: 4in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:18.0pt;line-height:\r\n115%;font-family:&quot;DecoType Naskh Special&quot;\">محبكم ... سامي الجارالله<o:p></o:p></span></p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right;\">\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align: right; margin-right: 4in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:18.0pt;line-height:\r\n115%;font-family:&quot;DecoType Naskh Special&quot;\">الاثنين 11 / 10 / 1431هـ</span><span dir=\"LTR\" style=\"font-size:18.0pt;line-height:115%;mso-bidi-font-family:&quot;DecoType Naskh Special&quot;\"><o:p></o:p></span></p>','blog/2kwal.jpg','2019-10-13 15:29:11','2019-10-22 12:09:41'),(3,'الجوال','<p class=\"MsoListParagraphCxSpFirst\" dir=\"RTL\" style=\"text-align:justify;\r\ntext-indent:-.25in;mso-list:l0 level1 lfo1\"><!--[if !supportLists]--><span style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\nmso-fareast-font-family:&quot;Arabic Typesetting&quot;;color:red\">-<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">تواصل مع أقربائك\r\nوتعاهدهم برسالة سلامٍ واطمئنان وابدأ بالكبير منهم ومن له حق الوصل عليك .</span><span dir=\"LTR\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoListParagraphCxSpMiddle\" dir=\"RTL\" style=\"text-align:justify;\r\ntext-indent:-.25in;mso-list:l0 level1 lfo1\"><!--[if !supportLists]--><span style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\nmso-fareast-font-family:&quot;Arabic Typesetting&quot;;color:red\">-<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">تواصل مع من لهم حقٌ\r\nعليك لكبر سن أو شريف علم برسالة شكر وعرفان .</span><span dir=\"LTR\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoListParagraphCxSpMiddle\" dir=\"RTL\" style=\"text-align:justify;\r\ntext-indent:-.25in;mso-list:l0 level1 lfo1\"><!--[if !supportLists]--><span style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\nmso-fareast-font-family:&quot;Arabic Typesetting&quot;;color:red\">-<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">اختر مجموعة من القرناء\r\nوالذين تقدرهم وتكن لهم كل احترام وراسلهم برسالة تجديد عهد ومواصلة مودة .</span><span dir=\"LTR\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoListParagraphCxSpMiddle\" dir=\"RTL\" style=\"text-align:justify;\r\ntext-indent:-.25in;mso-list:l0 level1 lfo1\"><!--[if !supportLists]--><span style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\nmso-fareast-font-family:&quot;Arabic Typesetting&quot;;color:red\">-<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">تواصل مع من تمر عليهم\r\nأحداثاً مختلفة وتفاعل معهم حسب الحدث ( فرح أو حزن .. ) .</span><span dir=\"LTR\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoListParagraphCxSpMiddle\" dir=\"RTL\" style=\"text-align:justify;\r\ntext-indent:-.25in;mso-list:l0 level1 lfo1\"><!--[if !supportLists]--><span style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\nmso-fareast-font-family:&quot;Arabic Typesetting&quot;;color:red\">-<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">ابدأ بالتذكير أو\r\nالتهنئة واستعد مبكراً لذلك بتجهيز رسائل وتوقيعات مناسبة مثل تهاني العيد ورمضان\r\n.</span><span dir=\"LTR\" style=\"font-size:22.0pt;line-height:115%;font-family:\r\n&quot;Arabic Typesetting&quot;;color:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoListParagraphCxSpMiddle\" dir=\"RTL\" style=\"text-align:justify;\r\ntext-indent:-.25in;mso-list:l0 level1 lfo1\"><!--[if !supportLists]--><span style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\nmso-fareast-font-family:&quot;Arabic Typesetting&quot;;color:red\">-<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">في حال وصول رسالة\r\nلجوالك بها معلومة مهمة أو عنواناً مهماً لا تغلقها مباشرة بل فكّر في أحد ممن\r\nتحتفظ باسمه في جوالك قد يحتاجها وابعثها إليه .</span><span dir=\"LTR\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoListParagraphCxSpMiddle\" dir=\"RTL\" style=\"text-align:justify;\r\ntext-indent:-.25in;mso-list:l0 level1 lfo1\"><!--[if !supportLists]--><span style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\nmso-fareast-font-family:&quot;Arabic Typesetting&quot;;color:red\">-<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">في حال نما إليك علمٌ\r\nبأن أحداً من معارفك يحتاج لمعلومة معينة أو شخص معين أو جهة معينة فما أجمل أن\r\nتبحث عنها وترسلها إليه .</span><span dir=\"LTR\" style=\"font-size:22.0pt;\r\nline-height:115%;font-family:&quot;Arabic Typesetting&quot;;color:#365F91;mso-themecolor:\r\naccent1;mso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoListParagraphCxSpMiddle\" dir=\"RTL\" style=\"text-align:justify;\r\ntext-indent:-.25in;mso-list:l0 level1 lfo1\"><!--[if !supportLists]--><span style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\nmso-fareast-font-family:&quot;Arabic Typesetting&quot;;color:red\">-<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">تعرف على محبوبات بعض\r\nمن تحبهم وتود لهم الخير وراسلهم بصورها أو معلومات عنها والأمثلة لا حصر لها .</span><span dir=\"LTR\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoListParagraphCxSpLast\" dir=\"RTL\" style=\"text-align:justify;text-indent:\r\n-.25in;mso-list:l0 level1 lfo1\"><!--[if !supportLists]--><span style=\"font-size:\r\n30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;mso-fareast-font-family:\r\n&quot;Arabic Typesetting&quot;;color:red\">-<span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: &quot;Times New Roman&quot;;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;\r\n</span></span><!--[endif]--><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">اعرض اقتراحاً – اطرح\r\nمشكلة – ساهم في تبرع – انشر رقماً – اشكر ناجحاً – ادعم جهةً – ابدأ مشروعاً.</span><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:3.0in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">محبكم / سامي الجارالله - كيرلا<o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:3.0in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 4 / 7 / 1434هـ</span><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">\r\n</span><span lang=\"AR-SA\" style=\"font-size:32.0pt;line-height:115%;font-family:\r\n&quot;Arabic Typesetting&quot;\"><o:p></o:p></span></p>','blog/phone.jpg','2019-10-13 15:30:06','2019-10-22 12:09:51'),(4,'الداعية قناص','<p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">تمر\r\nعلى الداعية لحظات مع الناس ينبغي على كل لبيب أن يستثمرها ويجيد التعامل معها ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">فحين\r\nيُصاب أحدٌ من معارفك بمصيبة فهي فرصة فاقتنصها .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">وحين\r\nتمر عليك أزمان فاضلة ولحظات روحانية كالحج ورمضان فهي فرصة فاقتنصها .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">وحين\r\nيشكو لك رفيق حاله الصعبة أو دينَه القاهر فهي فرصة فاقتنصها .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">وحين\r\nيستفتيك أحدهم في مسألة يجهلها فهي فرصة فاقتنصها .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">إذا\r\nهبّت رياحك فاغتنمها <o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 1in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;\">فإن الخافقات لها سكون <o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"><o:p>&nbsp;</o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 3.5in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;\">&nbsp; سامي <o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 2.5in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:25.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;\">فجر الاثنين 11 / 10 / 1431هـ&nbsp;<o:p></o:p></span></p>','blog/target.jpg','2019-10-13 15:31:20','2019-10-22 12:10:07'),(5,'الصورة المتحركة','<p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:red\">الصورةُ المتحركةُ المتقنةُ الجاذبةُ هي صاحبةُ الأثر الأعلى ولا شك .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p>&nbsp;</o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; نعم سيبقى الأثر القوي للكلمة والصورة\r\nالثابتة لكن كل هذه الأمور لا تُقارن في عصرنا هذا بما ذكرته سابقاً .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; خذ أيَّ أمرٍ تريده ورغّب فيه بما ذكرت من\r\nوسائل فستجد الأثر الواضح البين القوي والسريع للصورة المتحركة .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\"><o:p>&nbsp;</o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">حينها أقول وبكل وضوح\r\nأنها حصلت على المركز الأول .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><!--[if gte vml 1]><v:shapetype\r\n id=\"_x0000_t75\" coordsize=\"21600,21600\" o:spt=\"75\" o:preferrelative=\"t\"\r\n path=\"m@4@5l@4@11@9@11@9@5xe\" filled=\"f\" stroked=\"f\">\r\n <v:stroke joinstyle=\"miter\"/>\r\n <v:formulas>\r\n  <v:f eqn=\"if lineDrawn pixelLineWidth 0\"/>\r\n  <v:f eqn=\"sum @0 1 0\"/>\r\n  <v:f eqn=\"sum 0 0 @1\"/>\r\n  <v:f eqn=\"prod @2 1 2\"/>\r\n  <v:f eqn=\"prod @3 21600 pixelWidth\"/>\r\n  <v:f eqn=\"prod @3 21600 pixelHeight\"/>\r\n  <v:f eqn=\"sum @0 0 1\"/>\r\n  <v:f eqn=\"prod @6 1 2\"/>\r\n  <v:f eqn=\"prod @7 21600 pixelWidth\"/>\r\n  <v:f eqn=\"sum @8 21600 0\"/>\r\n  <v:f eqn=\"prod @7 21600 pixelHeight\"/>\r\n  <v:f eqn=\"sum @10 21600 0\"/>\r\n </v:formulas>\r\n <v:path o:extrusionok=\"f\" gradientshapeok=\"t\" o:connecttype=\"rect\"/>\r\n <o:lock v:ext=\"edit\" aspectratio=\"t\"/>\r\n</v:shapetype><v:shape id=\"صورة_x0020_7\" o:spid=\"_x0000_s1026\" type=\"#_x0000_t75\"\r\n alt=\"http://images2.fanpop.com/images/photos/3600000/a-thoughtfull-pen-writing-3647581-2560-1702.jpg\"\r\n style=\'position:absolute;left:0;text-align:left;margin-left:180.75pt;\r\n margin-top:73.6pt;width:130.3pt;height:86.25pt;z-index:-251656192;\r\n visibility:visible;mso-wrap-style:square;mso-wrap-distance-left:9pt;\r\n mso-wrap-distance-top:0;mso-wrap-distance-right:9pt;\r\n mso-wrap-distance-bottom:0;mso-position-horizontal:absolute;\r\n mso-position-horizontal-relative:text;mso-position-vertical:absolute;\r\n mso-position-vertical-relative:text\' filled=\"t\">\r\n <v:fill src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image001.jpg\"\r\n  o:title=\"a-thoughtfull-pen-writing-3647581-2560-1702\" recolor=\"t\" rotate=\"t\"\r\n  type=\"tile\"/>\r\n <v:imagedata src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image002.jpg\"\r\n  o:title=\"a-thoughtfull-pen-writing-3647581-2560-1702\" gain=\"96376f\"/>\r\n</v:shape><![endif]--><!--[if !vml]--><span style=\"text-align: right; position: absolute; z-index: -1895823360; left: 0px; margin-left: 241px; margin-top: 98px; width: 174px; height: 115px;\"><img width=\"174\" height=\"115\" src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image003.jpg\" alt=\"http://images2.fanpop.com/images/photos/3600000/a-thoughtfull-pen-writing-3647581-2560-1702.jpg\" v:shapes=\"صورة_x0020_7\"></span><!--[endif]--><span dir=\"RTL\"><div style=\"text-align: right;\"><span style=\"color: rgb(54, 95, 145); font-family: &quot;Arabic Typesetting&quot;; font-size: 30pt;\">&nbsp; &nbsp; &nbsp;</span><span style=\"color: rgb(54, 95, 145); font-family: &quot;Arabic Typesetting&quot;; font-size: 30pt;\">فالتفتوا إليها\r\nوأعملوا أذهانكم وأجسادكم فيها يا أصحاب الأثر والتأثير .</span></div></span><span dir=\"RTL\"></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 3in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">محبكم / سامي الجارالله<o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 3in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">20 / 6 / 1436هـ</span><span lang=\"AR-SA\" style=\"font-size:\r\n24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"> </span><span lang=\"AR-SA\" style=\"font-size:32.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"><o:p></o:p></span></p>',NULL,'2019-10-13 15:34:11','2019-10-13 15:34:11'),(6,'المتلونون','<p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">هي لحظاتُ تأمل ووقفاتُ\r\nتدبر على حالِ كثيرٍ ممن تتغيّر مواقفهم من لحظةٍ لأخرى وفي مناسبةٍ لغيرها ومع\r\nشخص لغيره .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; فهم بحق أُسارى للحظة وليدة .. قد يمتلكون\r\nمبدأً ولكنهم لا يجرئون على إظهاره وقد لا يملكون ( وهو الأغلب ) فلذلك أصبحت\r\nتُسيّرهم المواقف ففي كل يوم يحملون لوناً مختلفاً وشكلاً جديداً ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; فواعجباً لهؤلاء ! كيف يهنأ الواحدُ منهم\r\nبعيش ويلذّ له قرار وتصفوا لهم حياة ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 0.5in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#5F497A;mso-themecolor:accent4;\r\nmso-themeshade:191\">فاللهم نقِّ سرائرنا وأحسن علانيتنا .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><!--[if gte vml 1]><v:shapetype\r\n id=\"_x0000_t75\" coordsize=\"21600,21600\" o:spt=\"75\" o:preferrelative=\"t\"\r\n path=\"m@4@5l@4@11@9@11@9@5xe\" filled=\"f\" stroked=\"f\">\r\n <v:stroke joinstyle=\"miter\"/>\r\n <v:formulas>\r\n  <v:f eqn=\"if lineDrawn pixelLineWidth 0\"/>\r\n  <v:f eqn=\"sum @0 1 0\"/>\r\n  <v:f eqn=\"sum 0 0 @1\"/>\r\n  <v:f eqn=\"prod @2 1 2\"/>\r\n  <v:f eqn=\"prod @3 21600 pixelWidth\"/>\r\n  <v:f eqn=\"prod @3 21600 pixelHeight\"/>\r\n  <v:f eqn=\"sum @0 0 1\"/>\r\n  <v:f eqn=\"prod @6 1 2\"/>\r\n  <v:f eqn=\"prod @7 21600 pixelWidth\"/>\r\n  <v:f eqn=\"sum @8 21600 0\"/>\r\n  <v:f eqn=\"prod @7 21600 pixelHeight\"/>\r\n  <v:f eqn=\"sum @10 21600 0\"/>\r\n </v:formulas>\r\n <v:path o:extrusionok=\"f\" gradientshapeok=\"t\" o:connecttype=\"rect\"/>\r\n <o:lock v:ext=\"edit\" aspectratio=\"t\"/>\r\n</v:shapetype><v:shape id=\"صورة_x0020_2\" o:spid=\"_x0000_s1026\" type=\"#_x0000_t75\"\r\n alt=\"https://pbs.twimg.com/profile_images/2963145095/396b1b7465b3bb18393da95dcd066d79.jpeg\"\r\n style=\'position:absolute;left:0;text-align:left;margin-left:177pt;\r\n margin-top:22.2pt;width:115.5pt;height:114pt;z-index:-251657216;visibility:visible;\r\n mso-wrap-style:square;mso-wrap-distance-left:9pt;mso-wrap-distance-top:0;\r\n mso-wrap-distance-right:9pt;mso-wrap-distance-bottom:0;\r\n mso-position-horizontal:absolute;mso-position-horizontal-relative:text;\r\n mso-position-vertical:absolute;mso-position-vertical-relative:text\'>\r\n <v:imagedata src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image001.jpg\"\r\n  o:title=\"396b1b7465b3bb18393da95dcd066d79\"/>\r\n</v:shape><![endif]--><!--[if !vml]--><span style=\"text-align: right; position: absolute; z-index: -1895824384; left: 0px; margin-left: 236px; margin-top: 30px; width: 154px; height: 152px;\"><img width=\"154\" height=\"152\" src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image002.jpg\" alt=\"https://pbs.twimg.com/profile_images/2963145095/396b1b7465b3bb18393da95dcd066d79.jpeg\" v:shapes=\"صورة_x0020_2\"></span><!--[endif]--><span lang=\"AR-SA\" style=\"font-size:\r\n24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"><o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"><o:p>&nbsp;</o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 3in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">محبكم / سامي الجارالله<o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 3in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">9 / 12 / 1431هـ</span><span lang=\"AR-SA\" style=\"font-size:\r\n24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"> <o:p></o:p></span></p>',NULL,'2019-10-13 15:36:18','2019-10-13 15:36:18'),(7,'الى إخوتي','<p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align:center\"><span dir=\"RTL\"></span><span dir=\"RTL\"></span><span style=\"font-size:26.0pt;line-height:\r\n115%;font-family:&quot;PT Bold Heading&quot;\"><span dir=\"RTL\"></span><span dir=\"RTL\"></span>&nbsp;<span lang=\"AR-SA\">إخوتي ...<o:p></o:p></span></span></p><p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align:center\"><span lang=\"AR-SA\" style=\"font-size:26.0pt;line-height:115%;font-family:&quot;PT Bold Heading&quot;\">ألا\r\nفلنطرح الشيطان جانباً ...<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:19.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">من\r\nالمسلمات البدهية أن الشيطان له نصيب وافر في وسوسة ابن آدم وفي عباداته تحديداً ،\r\nفخنزب له &nbsp;دور ، والولهان كذلك وغيرهما ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:19.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">ولكن\r\nحديثي سيتعلق خصوصاً في جان بالعلاقات الأخوية وما يحدث بينهما من تنافر تسوءُ معه\r\nالنتائج وتصعب معه الحياة .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:19.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">أشعر\r\nوبكل قوة أن ما ينقصنا تحديداً التربية الذاتية لأن من أسهل وأسرع الأمور أن نلقي\r\nاللوم على الشيطان وأن نتهرب من اتهام أنفسنا فنحن الكاملون المكملون وغيرنا هم\r\nالناقصون .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:19.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\">من\r\nيتأمل في علاقة بعض الأخوة فيما بينهم يجد جفاءً وبعداً ملموسين ..<o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span dir=\"LTR\" style=\"font-size:19.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"><o:p>&nbsp;</o:p></span></p>',NULL,'2019-10-13 15:37:12','2019-10-13 15:37:12'),(8,'عندها تذكر','<p class=\"MsoNormal\" dir=\"RTL\"><span style=\"color: rgb(227, 108, 10); font-family: &quot;Arabic Typesetting&quot;; font-size: 24pt; text-align: justify;\">حين يصطفيك الله ليجعلك\r\nمحطاً لأنظار الآخرين فاحمد الله ...</span><br></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">وحين يختارك الله ليعرض\r\nعليك أحدٌ حاجته أو مشكلته فاحمد الله ...<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">وحين يجعلك الله مقصداً\r\nلكثير من الناس لكي يطرحوا بين يديك همومهم أو مشاكلهم فاحمد الله ...<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">فهي بحق نعمة عظيمة تستحق\r\nالشكر أن جعلك يداً عليا في هذا الأمر ...<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">ربما يتضايق البعض\r\nلتصدر مثل هذه الأمور والقضايا ولكن المؤمّل من كل لبيب أن يفرح بهذه النعمة ويحمد\r\nالله عليها .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">فلو توقفنا عند ما ورد\r\nفي السيرة حين وصف آخر حياة النبي صلى الله عليه وسلم : حين حطمه الناس .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">فلم يحطموه إلا بكثرة\r\nالترداد عليه وهو يحمل هم هذه الأمة \" فلعلك باخع نفسك على آثارهم .. \"\r\n\" .. ضائق به صدرك .. \" .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">ألا من شكر لهذه النعمة\r\n.<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;font-family:&quot;PT Bold Heading&quot;;\r\nmso-ascii-font-family:&quot;Arabic Typesetting&quot;;mso-hansi-font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#548DD4;mso-themecolor:text2;mso-themetint:153\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;سامي الجارالله<o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:3.5in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#548DD4;mso-themecolor:text2;mso-themetint:\r\n153\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 1431هـ<o:p></o:p></span></p>',NULL,'2019-10-13 15:37:54','2019-10-13 15:37:54'),(9,'هل من تنظيم لحياتك','<p class=\"MsoNormal\" dir=\"RTL\"><!--[if gte vml 1]><v:shapetype id=\"_x0000_t75\"\r\n coordsize=\"21600,21600\" o:spt=\"75\" o:preferrelative=\"t\" path=\"m@4@5l@4@11@9@11@9@5xe\"\r\n filled=\"f\" stroked=\"f\">\r\n <v:stroke joinstyle=\"miter\"/>\r\n <v:formulas>\r\n  <v:f eqn=\"if lineDrawn pixelLineWidth 0\"/>\r\n  <v:f eqn=\"sum @0 1 0\"/>\r\n  <v:f eqn=\"sum 0 0 @1\"/>\r\n  <v:f eqn=\"prod @2 1 2\"/>\r\n  <v:f eqn=\"prod @3 21600 pixelWidth\"/>\r\n  <v:f eqn=\"prod @3 21600 pixelHeight\"/>\r\n  <v:f eqn=\"sum @0 0 1\"/>\r\n  <v:f eqn=\"prod @6 1 2\"/>\r\n  <v:f eqn=\"prod @7 21600 pixelWidth\"/>\r\n  <v:f eqn=\"sum @8 21600 0\"/>\r\n  <v:f eqn=\"prod @7 21600 pixelHeight\"/>\r\n  <v:f eqn=\"sum @10 21600 0\"/>\r\n </v:formulas>\r\n <v:path o:extrusionok=\"f\" gradientshapeok=\"t\" o:connecttype=\"rect\"/>\r\n <o:lock v:ext=\"edit\" aspectratio=\"t\"/>\r\n</v:shapetype><v:shape id=\"صورة_x0020_1\" o:spid=\"_x0000_s1027\" type=\"#_x0000_t75\"\r\n alt=\"http://noivinhaenoivinho.zip.net/images/200394647-001.jpg\" style=\'position:absolute;\r\n left:0;text-align:left;margin-left:-30.75pt;margin-top:-1.05pt;width:192.75pt;\r\n height:116.25pt;z-index:-251658240;visibility:visible;mso-wrap-style:square;\r\n mso-wrap-distance-left:9pt;mso-wrap-distance-top:0;mso-wrap-distance-right:9pt;\r\n mso-wrap-distance-bottom:0;mso-position-horizontal:absolute;\r\n mso-position-horizontal-relative:text;mso-position-vertical:absolute;\r\n mso-position-vertical-relative:text\'>\r\n <v:imagedata src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image001.jpg\"\r\n  o:title=\"200394647-001\"/>\r\n</v:shape><![endif]--><!--[if !vml]--><span style=\"mso-ignore:vglayout;position:\r\nrelative;z-index:-1895825408\"><span style=\"left:0px;position:absolute;\r\nleft:-41px;top:-1px;width:257px;height:155px\"><img width=\"257\" height=\"155\" src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image002.jpg\" alt=\"http://noivinhaenoivinho.zip.net/images/200394647-001.jpg\" v:shapes=\"صورة_x0020_1\"></span></span><!--[endif]--><span lang=\"AR-SA\" style=\"font-size:26.0pt;line-height:115%;font-family:&quot;PT Bold Heading&quot;;\r\ncolor:#5F497A;mso-themecolor:accent4;mso-themeshade:191\">هل <o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\"><span lang=\"AR-SA\" style=\"font-size:26.0pt;line-height:\r\n115%;font-family:&quot;PT Bold Heading&quot;;color:#5F497A;mso-themecolor:accent4;\r\nmso-themeshade:191\">من تنظيمٍ لحياتنا ؟</span><span lang=\"AR-SA\" style=\"font-size:26.0pt;line-height:115%;font-family:&quot;PT Bold Heading&quot;\"><o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">تمر الأيام ... وتنقضي\r\nالسنون ... والكثير منّا يراوح خطاه ...<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; جهود مبعثرة ... وأوقات مهدرة ... وطاقات\r\nذهنية وبدنية تذهب سُدى ...<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; في نظري أن الكثير من مجتمعاتنا تفتقد\r\nللتنظيم الحياتي وبطبيعة الحال الفرد منّا يعاني من هذا الشيء ، وبنظرة سماوية\r\nنعتقد ابتداءً أن المسلم منظم بالفطرة وبرعاية إلهية لكن الكثير من الناس يخفق في\r\nتنظيم حياته وترتيب تفاصيلها فهو يبدأ يومه وهو لا يدرك ما لذي سيفعله ؟<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">ويشرع في نهاره وهو لا\r\nيعرف إلى أين يسير ؟<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:.5in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#365F91;mso-themecolor:accent1;\r\nmso-themeshade:191\">جئتُ لا أدري&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ولكنّي أتيتُ<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:.5in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:30.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#365F91;mso-themecolor:accent1;\r\nmso-themeshade:191\">ولقد أبصرتُ طريقاً &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; قُدّامي\r\nفمشيتُ<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><!--[if gte vml 1]><v:shape\r\n id=\"صورة_x0020_2\" o:spid=\"_x0000_s1026\" type=\"#_x0000_t75\" alt=\"https://pbs.twimg.com/profile_images/2963145095/396b1b7465b3bb18393da95dcd066d79.jpeg\"\r\n style=\'position:absolute;left:0;text-align:left;margin-left:173.65pt;\r\n margin-top:31.85pt;width:98.3pt;height:97.35pt;z-index:-251656192;\r\n visibility:visible;mso-wrap-style:square;mso-wrap-distance-left:9pt;\r\n mso-wrap-distance-top:0;mso-wrap-distance-right:9pt;\r\n mso-wrap-distance-bottom:0;mso-position-horizontal:absolute;\r\n mso-position-horizontal-relative:text;mso-position-vertical:absolute;\r\n mso-position-vertical-relative:text\'>\r\n <v:imagedata src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image003.jpg\"\r\n  o:title=\"396b1b7465b3bb18393da95dcd066d79\"/>\r\n</v:shape><![endif]--><!--[if !vml]--><span style=\"mso-ignore:vglayout;position:\r\nabsolute;z-index:-1895823360;left:0px;margin-left:232px;margin-top:42px;\r\nwidth:131px;height:130px\"><img width=\"131\" height=\"130\" src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image004.jpg\" alt=\"https://pbs.twimg.com/profile_images/2963145095/396b1b7465b3bb18393da95dcd066d79.jpeg\" v:shapes=\"صورة_x0020_2\"></span><!--[endif]--><span lang=\"AR-SA\" style=\"font-size:\r\n30.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;color:#365F91;\r\nmso-themecolor:accent1;mso-themeshade:191\">لا ينقضي عجبي من هؤلاء وتصرفاتهم </span><span lang=\"AR-SA\" style=\"font-size:17.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#365F91;mso-themecolor:accent1;mso-themeshade:191\">&nbsp;</span><span lang=\"AR-SA\" style=\"font-size:30.0pt;\r\nline-height:115%;font-family:&quot;Arabic Typesetting&quot;;color:#365F91;mso-themecolor:\r\naccent1;mso-themeshade:191\">.. فا للهم ارحمنا .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:3.0in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">محبكم / سامي الجارالله<o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:3.0in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:24.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#632423;mso-themecolor:accent2;\r\nmso-themeshade:128\">9 / 12 / 1431هـ</span><span lang=\"AR-SA\" style=\"font-size:\r\n24.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"> </span><span lang=\"AR-SA\" style=\"font-size:32.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;\"><o:p></o:p></span></p>',NULL,'2019-10-13 15:38:27','2019-10-13 15:38:27'),(10,'هو الحب اذا تجاوز حده','<p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span dir=\"RTL\"></span><span dir=\"RTL\"></span><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#E36C0A;mso-themecolor:accent6;\r\nmso-themeshade:191\"><span dir=\"RTL\"></span><span dir=\"RTL\"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;من\r\nخصائص ديننا الأصيلة والجميلة أنه وسط بين الأديان وكذلك في السلوك والأخلاق\r\nوالمعاملات وفي حياتنا كلها ...<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; ومن خلال تأملي لكثير من الوسائل الإعلامية\r\nأجد فرطاً في الميل للإنشاد والشعر فهذه قناة متخصصة في النشيد الإسلامي وهذا\r\nبرنامج متخصص للنشيد والمنشدين وتلك لقاءات خاصة مع مجموعة من المنشدين في جوٍ\r\nاحتفائي ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; لست كارهاً لهذا الفن بجملته ولا مبغضاً لإخواننا\r\nالمنشدين لكني أختلف كلياً مع هذا التضخيم وإعطاء الأمر أكثر من حقه .. ويعظم\r\nالأمر في نظري إذا كان هذا المنشد حدثاً أو آخر لا يحمل همةً لخدمة هذا الدين أو\r\nتظهر عليه بعض المخالفات الشرعية ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; فأي منطق هذا إذا كان المنشد يتكلم عن نشر\r\nهذا الدين وأنه يستخدم هذه الوسيلة في الدعوة ونحن نجده يتمايل في إنشاده واضعاً\r\nصورته على غلاف شريطه أو راضياً بهذا في منظرٍ يغري أصحاب القلوب المريضة ويشمت\r\nبنا من يتحرّون سقطة هنا وهناك ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp; إنني ومن خلال قلمي هذا أدعوا إخواني\r\nالمنشدين في التفكير مليّاً قبل الإقدام على أي عمل من شأنه أن يعود عليهم بالثلب\r\n.<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:1.5in;text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">مع دعائي وحبي لهم .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:3.5in;text-align:justify;\r\ntext-indent:.5in\"><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;\r\nfont-family:&quot;PT Bold Heading&quot;;mso-ascii-font-family:&quot;Arabic Typesetting&quot;;\r\nmso-hansi-font-family:&quot;Arabic Typesetting&quot;;color:#E36C0A;mso-themecolor:accent6;\r\nmso-themeshade:191\">سامي الجارالله<o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"margin-right:3.5in;text-align:justify\"><span lang=\"AR-SA\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;9 / 12 / 1431هـ</span><span dir=\"LTR\" style=\"font-size:22.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#E36C0A;mso-themecolor:accent6;mso-themeshade:191\"><o:p></o:p></span></p>',NULL,'2019-10-13 15:39:33','2019-10-13 15:39:33'),(11,'وقفة','<p class=\"MsoNormal\" align=\"center\" dir=\"RTL\" style=\"text-align:center\"><v:shapetype id=\"_x0000_t75\" coordsize=\"21600,21600\" o:spt=\"75\" o:preferrelative=\"t\" path=\"m@4@5l@4@11@9@11@9@5xe\" filled=\"f\" stroked=\"f\">\r\n <v:stroke joinstyle=\"miter\">\r\n <v:formulas>\r\n  <v:f eqn=\"if lineDrawn pixelLineWidth 0\">\r\n  <v:f eqn=\"sum @0 1 0\">\r\n  <v:f eqn=\"sum 0 0 @1\">\r\n  <v:f eqn=\"prod @2 1 2\">\r\n  <v:f eqn=\"prod @3 21600 pixelWidth\">\r\n  <v:f eqn=\"prod @3 21600 pixelHeight\">\r\n  <v:f eqn=\"sum @0 0 1\">\r\n  <v:f eqn=\"prod @6 1 2\">\r\n  <v:f eqn=\"prod @7 21600 pixelWidth\">\r\n  <v:f eqn=\"sum @8 21600 0\">\r\n  <v:f eqn=\"prod @7 21600 pixelHeight\">\r\n  <v:f eqn=\"sum @10 21600 0\">\r\n </v:f></v:f></v:f></v:f></v:f></v:f></v:f></v:f></v:f></v:f></v:f></v:f></v:formulas>\r\n <v:path o:extrusionok=\"f\" gradientshapeok=\"t\" o:connecttype=\"rect\">\r\n <o:lock v:ext=\"edit\" aspectratio=\"t\">\r\n</o:lock></v:path></v:stroke></v:shapetype><v:shape id=\"صورة_x0020_1\" o:spid=\"_x0000_s1026\" type=\"#_x0000_t75\" alt=\"https://c1.staticflickr.com/3/2600/4198284090_f4c284aa9b.jpg\" style=\"text-align: right; position: absolute; left: 0px; margin-left: -48pt; margin-top: -46.5pt; width: 165pt; height: 177.75pt; z-index: -251658240; visibility: visible;\">\r\n <v:imagedata src=\"file:///C:/Users/KAIANT~1/AppData/Local/Temp/msohtmlclip1/01/clip_image001.jpg\" o:title=\"4198284090_f4c284aa9b\">\r\n</v:imagedata></v:shape><span lang=\"AR-SA\" style=\"font-family:&quot;DecoType Thuluth&quot;\"><div style=\"text-align: right;\">بسم الله\r\nالرحمن الرحيم</div><o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\"><span lang=\"AR-SA\" style=\"font-size:46.0pt;line-height:\r\n115%;font-family:&quot;PT Bold Heading&quot;;mso-ascii-font-family:&quot;Arabic Typesetting&quot;;\r\nmso-hansi-font-family:&quot;Arabic Typesetting&quot;;color:#E36C0A;mso-themecolor:accent6;\r\nmso-themeshade:191\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; وقفة ...</span><span dir=\"LTR\"></span><span dir=\"LTR\"></span><span lang=\"AR-SA\" dir=\"LTR\"><span dir=\"LTR\"></span><span dir=\"LTR\"></span> </span><span lang=\"AR-SA\" style=\"font-size:46.0pt;line-height:\r\n115%;font-family:&quot;PT Bold Heading&quot;;mso-ascii-font-family:&quot;Arabic Typesetting&quot;;\r\nmso-hansi-font-family:&quot;Arabic Typesetting&quot;;color:#E36C0A;mso-themecolor:accent6;\r\nmso-themeshade:191\"><o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#548DD4;mso-themecolor:text2;mso-themetint:153\">&nbsp;&nbsp;&nbsp;&nbsp; متى ما حمل الإنسانُ شيئاً من مشاعر الرحمة\r\nوبعضاً من عواطف جيّاشة فليبشر بخير وليعلم أنه بإذن الله تعالى على هدى ... <o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#548DD4;mso-themecolor:text2;mso-themetint:153\">فالداعية إذا لم ينطلق في\r\nدعوته من شفقةٍ على حال المدعو فماذا عساه أن يُلاقي من ثمرة ؟ .. والأبُ إذا لم\r\nتغلف تربيته لأولاده مشاعر الحنان فماذا يرجوا أن يرى ؟ .. <o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#548DD4;mso-themecolor:text2;mso-themetint:153\">والأم إذا لم تعطف على\r\nبناتها قبل أن تعنفهم أو توبخهم فهل تنتظر ثمرةً غير مرُةٍ كالعلقم ؟ ..<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#548DD4;mso-themecolor:text2;mso-themetint:153\">والمعلم إذا لم يحن على\r\nطلابه ويمنحهم فرصة للتعلم ويبتدئ معهم بالرفق قبل النزع فماذا سيكون ذلك نهاية\r\nالسنة ؟ .. وغيرهم من المصلحين والقادات .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#548DD4;mso-themecolor:text2;mso-themetint:153\">&nbsp;&nbsp;&nbsp;&nbsp; إنني لا أخوض في هذا الموضوع منطلقاً من\r\nعاطفة صرفة بل أرغب في تمهيد أرضية خصبة لتحقيق ما نريد ونصبوا إليه .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#548DD4;mso-themecolor:text2;mso-themetint:153\">&nbsp;&nbsp; &nbsp;&nbsp;وما\r\nأزال أسترجع ذلك المشهد في مخيلتي حين كان ابن مسعود يضرب غلاماً له فسمع صوتاً من\r\nخلفه ينادي : احلم أبا عبدالرحمن احلم أبا عبدالرحمن ، وإذ به رسول الله صلى الله\r\nعليه وسلم .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#548DD4;mso-themecolor:text2;mso-themetint:153\">&nbsp;&nbsp;&nbsp;&nbsp; وإنني أحسب أن هذا العطف والحنان من أعظم\r\nدعائم الحكمة والتي هي مطلب ملح لكل عمل ، جعلنا الله وإياكم من الحكماء وممن\r\nيحملون راية الحلم والرفق .<o:p></o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 3in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#548DD4;mso-themecolor:text2;mso-themetint:\r\n153\"><o:p>&nbsp;</o:p></span></p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 3.5in; text-indent: 0.5in;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;\r\nfont-family:&quot;Arabic Typesetting&quot;;color:#548DD4;mso-themecolor:text2;mso-themetint:\r\n153\">كتبه .. سامي الجارالله<o:p></o:p></span></p><p>\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" dir=\"RTL\" style=\"text-align: right; margin-right: 4in;\"><span lang=\"AR-SA\" style=\"font-size:21.0pt;line-height:115%;font-family:&quot;Arabic Typesetting&quot;;\r\ncolor:#548DD4;mso-themecolor:text2;mso-themetint:153\">&nbsp;&nbsp;&nbsp;&nbsp; 1431 هـ<o:p></o:p></span></p>',NULL,'2019-10-13 15:39:57','2019-10-13 15:39:57');
/*!40000 ALTER TABLE `blog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `catagory`
--

DROP TABLE IF EXISTS `catagory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `catagory` (
  `id` int NOT NULL AUTO_INCREMENT,
  `catagory` int DEFAULT NULL,
  `page` int DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `name_ar` varchar(255) DEFAULT NULL,
  `descreption` text,
  `image` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `catagory`
--

LOCK TABLES `catagory` WRITE;
/*!40000 ALTER TABLE `catagory` DISABLE KEYS */;
INSERT INTO `catagory` VALUES (1,NULL,NULL,'PORTFOLIO','سابقة الأعمال',NULL,NULL,'2019-10-22 14:01:59','2019-11-03 09:54:17'),(2,1,NULL,'TV Shows','برامج تلفزيونية',NULL,NULL,'2019-11-02 21:00:00','2019-11-04 12:05:32'),(3,1,NULL,'Drawing','رسم',NULL,NULL,'2019-11-03 09:54:46','2019-11-04 12:07:54'),(4,1,NULL,'Album','ألبوم',NULL,NULL,'2019-11-03 10:16:12','2019-11-04 12:07:57'),(5,1,NULL,'Drama scene','مشاهد درامية',NULL,NULL,'2019-11-04 12:07:36','2019-11-04 12:08:00'),(6,1,NULL,'My Books','كتبي',NULL,NULL,'2019-11-04 12:07:36','2019-11-04 12:08:03');
/*!40000 ALTER TABLE `catagory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `content`
--

DROP TABLE IF EXISTS `content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `content` (
  `id` int NOT NULL AUTO_INCREMENT,
  `catagory` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_ar` varchar(255) DEFAULT NULL,
  `descreption` text,
  `descreption_ar` text,
  `image` text,
  `purchase_link` varchar(255) DEFAULT NULL,
  `read_link` varchar(255) DEFAULT NULL,
  `book_pdf` varchar(255) DEFAULT NULL,
  `book_cover` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `content`
--

LOCK TABLES `content` WRITE;
/*!40000 ALTER TABLE `content` DISABLE KEYS */;
INSERT INTO `content` VALUES (1,6,'الهدوء ضرورة','الهدوء ضرورة','هذا النص هو مثال لنص يمكن أن يستبدل في نفس المساحة، لقد تم توليد هذا النص من مولد النص العربى، حيث يمكنك أن تولد مثل هذا النص أو العديد من النصوص الأخرى إضافة إلى زيادة عدد الحروف التى يولدها التطبيق. إذا كنت تحتاج إلى عدد أكبر من الفقرات يتيح لك مولد النص العربى زيادة عدد الفقرات كما تريد، النص لن يبدو مقسما ولا يحوي أخطاء لغوية، مولد النص العربى مفيد لمصممي المواقع على وجه الخصوص، حيث يحتاج العميل فى كثير من الأحيان أن يطلع على صورة حقيقية لتصميم الموقع.','هذا النص هو مثال لنص يمكن أن يستبدل في نفس المساحة، لقد تم توليد هذا النص من مولد النص العربى، حيث يمكنك أن تولد مثل هذا النص أو العديد من النصوص الأخرى إضافة إلى زيادة عدد الحروف التى يولدها التطبيق. إذا كنت تحتاج إلى عدد أكبر من الفقرات يتيح لك مولد النص العربى زيادة عدد الفقرات كما تريد، النص لن يبدو مقسما ولا يحوي أخطاء لغوية، مولد النص العربى مفيد لمصممي المواقع على وجه الخصوص، حيث يحتاج العميل فى كثير من الأحيان أن يطلع على صورة حقيقية لتصميم الموقع.','content/uP6miHC8KXFvCQmzixRpWKzJr6unvULuVeMtK4Ks.jpeg',NULL,NULL,NULL,NULL,'2019-11-06 14:19:04','2019-11-06 14:19:04'),(3,6,'كتاب استثناء','كتاب استثناء','حين أتأمل ماذكره ابن مسعود بقوله : ينبغي لقارئ القرآن أن يُعرف بليله إذا الناس نائمون وبنهاره إذا الناس مفطرون وببكائه إذا الناس يضحكون ووو ... ملخص القول أن المؤمن ينبغي أن يُستثنى عن بقية البشر والمؤمن العامل لابد أن يختلف عن غيره همة وعزماً وعملاً وإبداعاً وهكذا ... لذا سطرنا من خلال كتاب استثناء جوانب إبداعية ينبغي أن لاتغيب عن ذهن المؤمن الفطن ... فكن لها ..','حين أتأمل ماذكره ابن مسعود بقوله : ينبغي لقارئ القرآن أن يُعرف بليله إذا الناس نائمون وبنهاره إذا الناس مفطرون وببكائه إذا الناس يضحكون ووو ... ملخص القول أن المؤمن ينبغي أن يُستثنى عن بقية البشر والمؤمن العامل لابد أن يختلف عن غيره همة وعزماً وعملاً وإبداعاً وهكذا ... لذا سطرنا من خلال كتاب استثناء جوانب إبداعية ينبغي أن لاتغيب عن ذهن المؤمن الفطن ... فكن لها ..','content/lzq2XMl8q4CaSq99sAeXkFvWYiuFSBl0RJcYZ8fL.jpeg',NULL,NULL,NULL,NULL,'2019-12-07 18:11:18','2019-12-07 18:11:18'),(4,6,'كتاب أضف حتى تُضف','كتاب أضف حتى تُضف','قواميس التاريخ شحيحة لا تفتح صفحاتها لأي أحد إلا بعد كد وتعب .. هل أنت من هؤلاء الذين يضيفون في حياتهم شيئاً تجعل التاريخ يُفرد له صفحات ... هذا ما سأسطره في هذا الكتاب','قواميس التاريخ شحيحة لا تفتح صفحاتها لأي أحد إلا بعد كد وتعب .. هل أنت من هؤلاء الذين يضيفون في حياتهم شيئاً تجعل التاريخ يُفرد له صفحات ... هذا ما سأسطره في هذا الكتاب','content/BSn2M900QLDwFd4w5vjriW0h3Rwbzf9XKOG1KjZF.jpeg',NULL,NULL,NULL,NULL,'2019-12-07 18:28:56','2019-12-07 18:28:56'),(5,6,'كتاب أشيعوا الفرح','كتاب أشيعوا الفرح','يظن البعض بأن السعادة في الأخذ وما دروا أنها في العطاء ... وأجمل ما تعطيه وتبذله إدخال السرور على المسلم ... هنا وفي هذا الكتاب سنتعرف على أبجديات هذه العبادة والمهارة في نفس الوقت','يظن البعض بأن السعادة في الأخذ وما دروا أنها في العطاء ... وأجمل ما تعطيه وتبذله إدخال السرور على المسلم ... هنا وفي هذا الكتاب سنتعرف على أبجديات هذه العبادة والمهارة في نفس الوقت','content/GXgNIPLquZho26hgzDcGIII0uXFCRIqMxK3CJMx4.jpeg',NULL,NULL,NULL,NULL,'2019-12-07 18:42:23','2019-12-07 18:42:23');
/*!40000 ALTER TABLE `content` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `images`
--

DROP TABLE IF EXISTS `images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `images` (
  `id` int NOT NULL AUTO_INCREMENT,
  `content` int DEFAULT NULL,
  `path` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `images`
--

LOCK TABLES `images` WRITE;
/*!40000 ALTER TABLE `images` DISABLE KEYS */;
INSERT INTO `images` VALUES (1,1,'images/6o05bf4ojsLFfAsxcmDHOePgx7HHBCJJpeiDZwqb.jpeg','2019-11-06 14:19:04','2019-11-06 14:19:04'),(2,1,'images/cNNphS9C3aTGi3NzoaWsdSmfvaPMIGjWdbrDri3V.jpeg','2019-11-06 14:19:04','2019-11-06 14:19:04'),(4,3,'images/uTtv9rbUKTo2VQoO9XwG23u5iMlGfKdeB0T6MICw.jpeg','2019-12-07 18:11:18','2019-12-07 18:11:18'),(5,4,'images/EejpJ2ik56DCdy8HkujIvW2xiTyyYastyi5QwS2S.jpeg','2019-12-07 18:28:56','2019-12-07 18:28:56'),(6,5,'images/YXpBHlQrXXMNOVDMrmQsKEzrY8x1oDywO7bPdRjD.jpeg','2019-12-07 18:42:23','2019-12-07 18:42:23');
/*!40000 ALTER TABLE `images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `instagram_posts`
--

DROP TABLE IF EXISTS `instagram_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `instagram_posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `instagram_posts`
--

LOCK TABLES `instagram_posts` WRITE;
/*!40000 ALTER TABLE `instagram_posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `instagram_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(4,'2025_12_24_022157_create_blog_table',1),(5,'2025_12_24_023013_create_catagory_table',1),(6,'2025_12_24_023423_create_videos_table',1),(7,'2025_12_24_024657_create_content_table',1),(8,'2025_12_24_024802_create_images_table',1),(14,'2026_01_28_000002_add_book_fields_to_content_table',1),(18,'2026_01_27_000001_create_troweqas_table',2),(19,'2014_10_12_100000_create_password_resets_table',3),(20,'2019_08_19_000000_create_failed_jobs_table',3),(21,'2026_01_06_000000_create_instagram_posts_table',3),(22,'2026_01_06_000001_create_social_settings_table',3),(23,'2026_01_06_000002_create_twitter_posts_table',3),(24,'2026_01_06_000003_add_image_to_instagram_posts_table',3),(25,'2026_01_28_000002_create_albums_table',3),(26,'2026_01_28_000003_create_photos_table',3),(27,'2026_01_28_000004_create_contact_messages_table',3),(28,'2026_01_30_110213_fix_missing_book_fields_in_content_table',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `photos`
--

DROP TABLE IF EXISTS `photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `photos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `album_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `photos_album_id_foreign` (`album_id`),
  CONSTRAINT `photos_album_id_foreign` FOREIGN KEY (`album_id`) REFERENCES `albums` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `photos`
--

LOCK TABLES `photos` WRITE;
/*!40000 ALTER TABLE `photos` DISABLE KEYS */;
/*!40000 ALTER TABLE `photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `social_settings`
--

DROP TABLE IF EXISTS `social_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `social_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `twitter_timeline_url` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `social_settings`
--

LOCK TABLES `social_settings` WRITE;
/*!40000 ALTER TABLE `social_settings` DISABLE KEYS */;
INSERT INTO `social_settings` VALUES (1,'https://twitter.com/Sa1_Gar1','2026-01-30 08:12:18','2026-01-30 08:12:18');
/*!40000 ALTER TABLE `social_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `troweqas`
--

DROP TABLE IF EXISTS `troweqas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `troweqas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `troweqas`
--

LOCK TABLES `troweqas` WRITE;
/*!40000 ALTER TABLE `troweqas` DISABLE KEYS */;
INSERT INTO `troweqas` VALUES (8,'الحلقة الخامسة عشر - انشغل بذاتك','troweqa/iteYRa3ktIyqgALQUsk7.mp4','2026-01-31 08:54:01','2026-01-31 08:54:01');
/*!40000 ALTER TABLE `troweqas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `twitter_posts`
--

DROP TABLE IF EXISTS `twitter_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `twitter_posts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `twitter_posts`
--

LOCK TABLES `twitter_posts` WRITE;
/*!40000 ALTER TABLE `twitter_posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `twitter_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` text,
  `remember_tokem` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `videos`
--

DROP TABLE IF EXISTS `videos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `videos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `catagory` int DEFAULT NULL,
  `url` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `videos`
--

LOCK TABLES `videos` WRITE;
/*!40000 ALTER TABLE `videos` DISABLE KEYS */;
INSERT INTO `videos` VALUES (2,2,'https://www.youtube.com/embed/fA-V9nunCRI','2019-11-06 14:42:10','2019-11-06 14:42:40'),(4,5,'https://www.youtube.com/embed/PtbIA3JVIb0','2019-11-10 11:24:23','2019-11-10 11:24:23'),(5,2,'https://www.youtube.com/embed/-puS7j_XjQ4','2019-11-10 12:01:34','2019-11-10 12:01:34'),(6,2,'https://www.youtube.com/embed/TXn1nM5Wti8','2019-11-10 12:01:52','2019-11-10 12:01:52'),(7,2,'https://www.youtube.com/embed/3x6Hqz-sFwM','2019-11-10 12:02:32','2019-11-10 12:02:32'),(8,2,'https://www.youtube.com/embed/cACv7p4T7Fw','2019-11-10 12:03:08','2019-11-10 12:03:08'),(9,5,'https://www.youtube.com/embed/QoeU7RSxlWA','2019-11-10 12:03:56','2019-11-10 12:03:56'),(10,2,'https://www.youtube.com/embed/0jF6gER3pKk','2019-11-10 12:04:55','2019-11-10 12:04:55'),(11,5,'https://www.youtube.com/embed/wimn09EHC9k','2019-11-10 12:05:10','2019-11-10 12:05:10'),(12,2,'https://www.youtube.com/embed/tEoOeqqKUXg','2019-11-10 12:05:32','2019-11-10 12:05:32'),(13,2,'https://www.youtube.com/embed/OwEeWX3gHpo','2019-11-10 12:05:47','2019-11-10 12:05:47'),(14,5,'https://www.youtube.com/embed/vxAblHVwUJI','2019-11-10 12:07:38','2019-11-10 12:07:38');
/*!40000 ALTER TABLE `videos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'kaiangro_sami'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-31 16:14:34
