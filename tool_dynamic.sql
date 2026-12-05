-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 12:32 PM
-- Server version: 10.4.13-MariaDB
-- PHP Version: 7.4.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tool_dynamic`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `blog_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blog_slug` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_alt_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hash_tags` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blog_text` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_one` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_one_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_two` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_two_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_three` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_three_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fourth` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fourth_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fifth` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fifth_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_alt_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hash_tags` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blog_text` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_one` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_one_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_two` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_two_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_three` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_three_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fourth` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fourth_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fifth` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fifth_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_12_03_071624_create_categories_table', 1),
(6, '2026_12_03_071638_create_subcategories_table', 1),
(7, '2026_12_03_071647_create_tools_table', 1),
(8, '2026_12_03_071721_create_toollogs_table', 1),
(9, '2026_12_03_075707_create_blogs_table', 1),
(10, '2026_12_05_000001_create_tools_and_conversions_tables', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subcategory_slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_alt_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hash_tags` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blog_text` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_one` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_one_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_two` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_two_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_three` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_three_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fourth` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fourth_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fifth` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faq_question_fifth_answer` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `toollogs`
--

CREATE TABLE `toollogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tool_id` bigint(20) UNSIGNED NOT NULL,
  `ip` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `time` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `timestamp` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tools`
--

CREATE TABLE `tools` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PDF Tools',
  `icon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `primary_keyword` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secondary_keyword` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `h1_title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `h2_subtitle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aeo_paragraph` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `conversion_steps` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`conversion_steps`)),
  `faqs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`faqs`)),
  `outbound_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`outbound_links`)),
  `featured_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `featured_image_alt` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `usage_count` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tools`
--

INSERT INTO `tools` (`id`, `name`, `slug`, `category`, `icon`, `short_description`, `meta_title`, `meta_description`, `primary_keyword`, `secondary_keyword`, `h1_title`, `h2_subtitle`, `aeo_paragraph`, `conversion_steps`, `faqs`, `outbound_links`, `featured_image`, `featured_image_alt`, `is_active`, `sort_order`, `usage_count`, `created_at`, `updated_at`) VALUES
(1, 'Word to PDF Converter', 'word-to-pdf-converter', 'PDF Tools', 'fa-file-word', 'Convert DOC and DOCX documents to crisp, print-ready PDF files in seconds.', 'Word to PDF Converter Online Free | Without Sign-In', 'Use our word to pdf converter online free without sign-in. Convert DOC and DOCX files to high-quality PDFs instantly with zero registration.', 'word to pdf converter online free', 'batch convert word to pdf', 'Word to PDF Converter Online Free – Without Sign-In', 'Fast & Secure Way to Batch Convert Word to PDF', 'To convert a Word document to PDF online for free without signing in, upload your .doc or .docx file to our converter, wait for the chunked upload to reach 100%, and download your formatted PDF immediately.', '[{\"title\":\"Upload Your Word Document (.DOC or .DOCX)\",\"description\":\"Drag and drop your Microsoft Word file into the upload box above, or click to browse from your computer, phone, or tablet. Our Laravel chunked uploader automatically splits large Word documents with embedded images into small chunks so the upload never times out.\"},{\"title\":\"Monitor Real-Time Chunked Processing\",\"description\":\"Watch the live percentage progress bar as your document is securely transferred and converted. Our engine preserves your original fonts, headings, tables, bullet lists, and page margins without shifting the layout.\"},{\"title\":\"Automatic Quality & Watermark-Free Check\",\"description\":\"Once the progress bar reaches 100%, your PDF is generated according to the ISO 32000 standard\\u2014completely clean, sharp, and free of any watermarks or branding.\"},{\"title\":\"Download Your PDF Instantly Without Sign-In\",\"description\":\"Click the Download Converted File button to save your PDF immediately. No email address, credit card, or account sign-in is ever required, and your temporary files are automatically removed after download.\"}]', '[{\"question\":\"Is this Word to PDF converter online free without sign-in?\",\"answer\":\"Yes. You can convert Word documents to PDF 100% free with no account, no email, and no sign-in required.\"},{\"question\":\"Does it support large Word files?\",\"answer\":\"Yes. Our Laravel chunked upload system splits large .doc and .docx files into small chunks so they upload reliably without timing out.\"},{\"question\":\"Will my Word formatting stay intact in the PDF?\",\"answer\":\"Yes. Headings, tables, images, and margins are preserved to match the ISO 32000 PDF standard.\"},{\"question\":\"Are my uploaded Word files stored on your server?\",\"answer\":\"No. Files are processed temporarily for conversion and automatically purged after your download.\"},{\"question\":\"Can I convert both DOC and DOCX formats?\",\"answer\":\"Yes, both legacy .doc and modern .docx Microsoft Word formats are fully supported.\"},{\"question\":\"Can I use this Word to PDF converter on Mac, Windows, or mobile?\",\"answer\":\"Yes. It works directly in any modern web browser on Windows, macOS, Linux, iOS, and Android without installing software.\"},{\"question\":\"Are there any daily conversion limits or watermarks?\",\"answer\":\"No. You can convert as many Word documents as you need with zero watermarks added to your PDFs.\"},{\"question\":\"What should I do if my internet is slow during a large upload?\",\"answer\":\"Keep the tab open until the progress bar reaches 100%. Our chunked upload handles large files steadily and warns you before accidentally reloading.\"}]', '[{\"title\":\"ISO 32000 PDF Standard\",\"url\":\"https:\\/\\/www.iso.org\\/standard\\/75839.html\",\"anchor_text\":\"ISO 32000 PDF specification\"},{\"title\":\"Microsoft OpenXML Documentation\",\"url\":\"https:\\/\\/learn.microsoft.com\\/en-us\\/office\\/open-xml\\/open-xml-sdk\",\"anchor_text\":\"OpenXML (.docx) standard\"},{\"title\":\"PDF Association\",\"url\":\"https:\\/\\/pdfa.org\\/resource\\/iso-32000-2\\/\",\"anchor_text\":\"PDF Association technical resources\"}]', NULL, 'Word to PDF converter online free without sign-in interface', 1, 1, 0, '2026-12-05 03:35:18', '2026-12-05 04:07:14'),
(2, 'PDF to Word Converter', 'pdf-to-word-converter', 'PDF Tools', 'fa-file-pdf', 'Turn static PDFs into fully editable Microsoft Word (.docx) documents.', 'Convert PDF to Word Online for Free | Without Sign-In', 'Convert PDF to Word online for free without sign-in. Extract editable text, tables, and layouts into DOCX format with no trial or signup.', 'convert pdf to word online for free', 'free pdf to word document converter online', 'Convert PDF to Word Online for Free – Without Sign-In', 'Accurate Free PDF to Word Document Converter Online', 'You can convert PDF to Word online for free without sign-in by uploading your PDF file, letting the converter extract text and layout into an editable .docx file, and downloading it directly.', '[{\"title\":\"Select or Drop Your PDF File\",\"description\":\"Choose any PDF document from your device or drag it into the upload zone. Large multi-page PDFs are automatically broken into 1MB chunks for fast, reliable uploading.\"},{\"title\":\"Track Live Conversion Percentage\",\"description\":\"Follow the real-time progress bar as our converter reads your PDF structure, extracts paragraphs, and maps tables and columns into editable Word elements.\"},{\"title\":\"Clean DOCX Formatting & Structure\",\"description\":\"The output is formatted as a standard .docx document so you can immediately edit text, fix typos, or update tables in Microsoft Word, Google Docs, or LibreOffice.\"},{\"title\":\"Download Editable Word File Free\",\"description\":\"Click Download Converted File once it hits 100%. No trial, no watermark, and no sign-in required.\"}]', '[{\"question\":\"Can I convert PDF to Word online for free without a trial?\",\"answer\":\"Yes. Our PDF to Word converter is completely free with no trial, no watermark, and no sign-in required.\"},{\"question\":\"Can I edit the converted Word document?\",\"answer\":\"Yes. The output is a standard .docx file that you can edit in Microsoft Word, Google Docs, or LibreOffice Writer.\"},{\"question\":\"How are large PDF files handled?\",\"answer\":\"We use chunked uploading with real-time percentage tracking so even large multi-page PDFs upload smoothly.\"},{\"question\":\"Is it safe to convert confidential PDFs?\",\"answer\":\"Yes. Your files are transmitted over HTTPS and automatically deleted after conversion.\"},{\"question\":\"Does it work on Mac, Windows, and mobile?\",\"answer\":\"Yes, it runs in any modern browser on Windows, macOS, iOS, and Android.\"},{\"question\":\"Will tables and bullet points stay editable?\",\"answer\":\"Yes. Our converter preserves standard tables, lists, and paragraph spacing so you can edit them easily in Word.\"},{\"question\":\"Do I need to install Microsoft Word to convert?\",\"answer\":\"No. The conversion happens online in your browser, and you can open the resulting .docx in Word, Google Docs, or LibreOffice.\"},{\"question\":\"Is there a limit on how many PDFs I can convert?\",\"answer\":\"No. You can convert PDFs to Word as often as you need without creating an account.\"}]', '[{\"title\":\"Adobe PDF Overview\",\"url\":\"https:\\/\\/www.adobe.com\\/acrobat\\/about-adobe-pdf.html\",\"anchor_text\":\"Portable Document Format (PDF)\"},{\"title\":\"LibreOffice Writer\",\"url\":\"https:\\/\\/www.libreoffice.org\\/discover\\/writer\\/\",\"anchor_text\":\"open-source Word document editing\"},{\"title\":\"ISO 32000 PDF Standard\",\"url\":\"https:\\/\\/www.iso.org\\/standard\\/75839.html\",\"anchor_text\":\"ISO 32000 PDF specification\"}]', NULL, 'Convert PDF to Word online for free without sign-in tool', 1, 2, 1, '2026-12-05 03:35:18', '2026-12-05 04:07:14'),
(3, 'PDF to JPG Converter', 'pdf-to-jpg-converter', 'PDF Tools', 'fa-file-image', 'Extract high-resolution JPG/JPEG images from every page of your PDF.', 'How to Convert PDF into JPG Free | Without Sign-In', 'Learn how to convert PDF into JPG free without sign-in. Turn PDF pages into crisp JPG/JPEG images online in seconds.', 'how to convert pdf into jpg', 'pdf to jpg/jpeg converter free', 'How to Convert PDF into JPG Free – Without Sign-In', 'Fast PDF to JPG/JPEG Converter Free Online', 'To convert a PDF into JPG images for free without signing in, upload your PDF document, wait for the 100% progress bar, and download each page as a high-resolution JPG image.', '[{\"title\":\"Upload Your PDF Document\",\"description\":\"Drag and drop your PDF file into the uploader above. Large PDFs are uploaded in small chunks so your browser stays responsive.\"},{\"title\":\"High-Resolution Page Rendering\",\"description\":\"Each page of your PDF is rendered into a crisp, high-DPI JPG\\/JPEG image suitable for presentations, social media, and printing.\"},{\"title\":\"Watch Live Progress to 100%\",\"description\":\"Track the exact percentage progress bar. Please keep the page open until the conversion finishes.\"},{\"title\":\"Download Your JPG Images\",\"description\":\"Save your converted JPG files immediately with one click\\u2014100% free and without sign-in.\"}]', '[{\"question\":\"How to convert PDF into JPG without signing in?\",\"answer\":\"Simply upload your PDF to our tool, wait for the progress bar to reach 100%, and click Download. No account is needed.\"},{\"question\":\"What image quality does the PDF to JPG converter use?\",\"answer\":\"Pages are exported as high-resolution JPG\\/JPEG images suitable for web, presentations, and printing.\"},{\"question\":\"Can I convert a multi-page PDF to JPG?\",\"answer\":\"Yes. Every page of your PDF is converted into a separate JPG image.\"},{\"question\":\"Is there a file size limit?\",\"answer\":\"Thanks to chunked uploading, you can upload large PDFs smoothly without browser freezes.\"},{\"question\":\"Are my PDFs kept private?\",\"answer\":\"Yes. All uploaded files are automatically removed after processing.\"},{\"question\":\"Can I open the converted JPGs on iPhone and Android?\",\"answer\":\"Yes. Standard JPG\\/JPEG files open natively in every phone gallery, browser, and image editor.\"},{\"question\":\"Does this tool work for scanned PDFs?\",\"answer\":\"Yes. Scanned PDF pages are rendered cleanly into high-quality JPG images.\"},{\"question\":\"Are any watermarks added to the JPG images?\",\"answer\":\"No. Every exported JPG image is completely clean and watermark-free.\"}]', '[{\"title\":\"JPEG Standard (ISO\\/IEC 10918)\",\"url\":\"https:\\/\\/jpeg.org\\/jpeg\\/\",\"anchor_text\":\"official JPEG image standard\"},{\"title\":\"ISO 32000 PDF Specification\",\"url\":\"https:\\/\\/www.iso.org\\/standard\\/75839.html\",\"anchor_text\":\"ISO 32000 PDF specification\"},{\"title\":\"MDN Image File Type Guide\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/Media\\/Formats\\/Image_types\",\"anchor_text\":\"MDN web image format guide\"}]', NULL, 'How to convert PDF into JPG free without sign-in tool', 1, 3, 2, '2026-12-05 03:35:19', '2026-12-05 04:07:14'),
(4, 'PNG to PDF Converter', 'png-to-pdf-converter', 'PDF Tools', 'fa-images', 'Convert and combine PNG images into a clean, shareable PDF document.', 'Convert PNG to PDF Free Online | Without Sign-In', 'Convert PNG to PDF free without sign-in. Turn single or multiple PNG images into a high-quality PDF document in seconds.', 'convert png to pdf free', 'png to pdf converter online free', 'Convert PNG to PDF Free – Without Sign-In', 'Reliable PNG to PDF Converter Online Free', 'To convert PNG to PDF for free without sign-in, upload your PNG image(s) to our converter, track the upload progress to 100%, and download your ready-to-share PDF file.', '[{\"title\":\"Upload Your PNG Image\",\"description\":\"Click or drag your PNG file into the upload box. High-resolution PNGs are uploaded safely in chunks without slowing down your browser.\"},{\"title\":\"Automatic Page Fitting & Sharpness\",\"description\":\"Your PNG image is placed cleanly onto a standard PDF page while preserving crisp edges, text clarity, and colors.\"},{\"title\":\"Monitor Real-Time Progress\",\"description\":\"Watch the percentage bar reach 100% before closing or refreshing the page.\"},{\"title\":\"Download Your Clean PDF\",\"description\":\"Click Download Converted File to save your PDF immediately\\u2014100% free, watermark-free, and without sign-in.\"}]', '[{\"question\":\"Is it really free to convert PNG to PDF without sign-in?\",\"answer\":\"Yes. You can convert PNG images to PDF completely free with zero registration or sign-in.\"},{\"question\":\"Will my PNG transparency or quality be preserved?\",\"answer\":\"Yes. Our converter maintains crisp image resolution and clean page backgrounds.\"},{\"question\":\"Can I upload large PNG files?\",\"answer\":\"Yes. Our chunked upload system handles large high-resolution PNG files reliably.\"},{\"question\":\"Can I use this on my phone?\",\"answer\":\"Yes, the tool is mobile-friendly and works on iOS, Android, Windows, and Mac.\"},{\"question\":\"Do you add watermarks to the PDF?\",\"answer\":\"Never. Your converted PDF is 100% clean and watermark-free.\"},{\"question\":\"Can I print the converted PDF?\",\"answer\":\"Yes. The generated PDF is print-ready and compatible with all standard PDF viewers and printers.\"},{\"question\":\"How long are my PNG files kept?\",\"answer\":\"Files are only kept temporarily during conversion and are deleted automatically after download.\"},{\"question\":\"Is there a limit on daily conversions?\",\"answer\":\"No. You can convert as many PNGs to PDF as you need, completely free.\"}]', '[{\"title\":\"W3C PNG Specification\",\"url\":\"https:\\/\\/www.w3.org\\/TR\\/png\\/\",\"anchor_text\":\"W3C PNG image specification\"},{\"title\":\"ISO 32000 PDF Standard\",\"url\":\"https:\\/\\/www.iso.org\\/standard\\/75839.html\",\"anchor_text\":\"ISO 32000 PDF document standard\"},{\"title\":\"MDN Image File Type Guide\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/Media\\/Formats\\/Image_types\",\"anchor_text\":\"MDN image format documentation\"}]', NULL, 'Convert PNG to PDF free online without sign-in', 1, 4, 1, '2026-12-05 03:35:19', '2026-12-05 04:07:14'),
(5, 'HEIC to PNG Converter', 'heic-to-png-converter', 'Image Tools', 'fa-image', 'Convert iPhone HEIC/HEIF photos to lossless PNG images online in seconds.', 'HEIC to PNG Converter Free Online | Without Sign-In', 'Use our heic to png converter free without sign-in. Convert Apple HEIC photos to crisp, lossless PNG files instantly with zero registration.', 'heic to png converter free', 'convert heic to png online', 'HEIC to PNG Converter Free – Without Sign-In', 'Fast & Lossless Way to Convert HEIC to PNG Online', 'To convert HEIC to PNG for free without signing in, upload your .heic or .heif photo, wait for the chunked upload progress bar to turn green at 100%, and download your lossless PNG image immediately.', '[{\"title\":\"Upload Your HEIC \\/ HEIF Photo\",\"description\":\"Drag and drop your iPhone or iPad .heic image into the upload box. Large high-resolution photos are uploaded reliably in 1MB chunks.\"},{\"title\":\"Lossless Decoding & Conversion\",\"description\":\"Our converter decodes the Apple HEIF container and encodes it into a universal, lossless PNG file without quality loss.\"},{\"title\":\"Monitor Live Progress to 100%\",\"description\":\"Watch the progress bar reach 100% and turn green. Please keep the tab open until conversion finishes.\"},{\"title\":\"Download PNG Without Sign-In\",\"description\":\"Click Download to save your PNG file immediately\\u2014100% free, watermark-free, and with zero registration.\"}]', '[{\"question\":\"Is this HEIC to PNG converter free without sign-in?\",\"answer\":\"Yes. You can convert HEIC photos to PNG 100% free with no account, email, or sign-in required.\"},{\"question\":\"Does converting HEIC to PNG lose image quality?\",\"answer\":\"No. PNG is a lossless image format, so your photo sharpness and details are preserved.\"},{\"question\":\"Can I convert iPhone Live Photos or large HEIC files?\",\"answer\":\"Yes. Our chunked upload handles large high-resolution HEIC\\/HEIF images smoothly.\"},{\"question\":\"Are my private photos stored on your server?\",\"answer\":\"No. Uploaded files are processed temporarily and automatically deleted after download.\"},{\"question\":\"Does it work on Windows and Android?\",\"answer\":\"Yes. You can open the resulting PNG on any Windows PC, Android phone, Mac, or web browser.\"},{\"question\":\"Is there a daily limit on HEIC to PNG conversions?\",\"answer\":\"No. You can convert as many HEIC images as you need without limits.\"},{\"question\":\"What is the difference between HEIC and HEIF?\",\"answer\":\"HEIC is Apple\\u2019s implementation of the HEIF (High Efficiency Image Format) standard; our tool supports both .heic and .heif.\"},{\"question\":\"Do you add any watermarks to converted PNGs?\",\"answer\":\"Never. Every converted PNG image is completely clean and watermark-free.\"}]', '[{\"title\":\"W3C PNG Specification\",\"url\":\"https:\\/\\/www.w3.org\\/TR\\/png\\/\",\"anchor_text\":\"W3C PNG image specification\"},{\"title\":\"Nokia HEIF Technical Overview\",\"url\":\"https:\\/\\/nokiatech.github.io\\/heif\\/technical.html\",\"anchor_text\":\"HEIF \\/ HEIC image format standard\"},{\"title\":\"MDN Image File Type Guide\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/Media\\/Formats\\/Image_types\",\"anchor_text\":\"MDN web image format guide\"}]', NULL, 'HEIC to PNG converter free without sign-in', 1, 5, 0, '2026-12-05 04:17:34', '2026-12-05 04:17:34'),
(6, 'PNG to JPG Converter', 'png-to-jpg-converter', 'Image Tools', 'fa-file-image', 'Convert large PNG images into lightweight, web-ready JPG/JPEG files.', 'PNG to JPG Converter Free Online | Without Sign-In', 'Use our png to jpg converter free without sign-in. Turn PNG images into fast-loading, high-quality JPG files instantly with zero registration.', 'png to jpg converter free', 'free png to jpg converter', 'PNG to JPG Converter Free – Without Sign-In', 'Fast Free PNG to JPG Converter for Web & Email', 'To convert PNG to JPG for free without sign-in, upload your .png file, let our converter flatten transparency onto a clean white background and compress it to high-quality JPEG, and download your .jpg file at 100%.', '[{\"title\":\"Upload Your PNG Image\",\"description\":\"Drop your .png file into the uploader above. Large PNGs are uploaded safely in 1MB chunks.\"},{\"title\":\"Smart Transparency & Color Handling\",\"description\":\"Transparent PNG backgrounds are cleanly flattened onto white and encoded into high-quality 95% JPEG.\"},{\"title\":\"Watch Live Progress to 100%\",\"description\":\"Track the progress bar until it turns green at 100%\\u2014no page reload needed.\"},{\"title\":\"Download Lightweight JPG\",\"description\":\"Save your smaller, faster-loading JPG image immediately without any sign-in.\"}]', '[{\"question\":\"Is this PNG to JPG converter free without sign-in?\",\"answer\":\"Yes. It is 100% free with no account or sign-in required.\"},{\"question\":\"What happens to transparent areas in my PNG?\",\"answer\":\"Since JPG does not support transparency, transparent areas are cleanly filled with a crisp white background.\"},{\"question\":\"Will my JPG file size be smaller than the PNG?\",\"answer\":\"Yes. Converting PNG to JPG typically reduces file size significantly, making it ideal for websites and email.\"},{\"question\":\"Can I convert large PNG screenshots?\",\"answer\":\"Yes. Chunked uploading ensures large high-DPI PNGs upload smoothly.\"},{\"question\":\"Are my images kept private?\",\"answer\":\"Yes. All files are automatically deleted after you download the converted JPG.\"},{\"question\":\"Does it work on iPhone, Android, Mac, and Windows?\",\"answer\":\"Yes, it works in any modern browser on desktop or mobile.\"},{\"question\":\"Is there any quality loss?\",\"answer\":\"We export at 95% JPEG quality so your images stay sharp while drastically reducing file size.\"},{\"question\":\"Are watermarks added?\",\"answer\":\"No. Your converted JPG is 100% clean and watermark-free.\"}]', '[{\"title\":\"JPEG Standard (ISO\\/IEC 10918)\",\"url\":\"https:\\/\\/jpeg.org\\/jpeg\\/\",\"anchor_text\":\"official JPEG image standard\"},{\"title\":\"W3C PNG Specification\",\"url\":\"https:\\/\\/www.w3.org\\/TR\\/png\\/\",\"anchor_text\":\"W3C PNG specification\"},{\"title\":\"MDN Image File Type Guide\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/Media\\/Formats\\/Image_types\",\"anchor_text\":\"MDN web image format guide\"}]', NULL, 'PNG to JPG converter free without sign-in', 1, 6, 0, '2026-12-05 04:17:34', '2026-12-05 04:17:34'),
(7, 'Image Color Picker', 'image-color-picker', 'Image Tools', 'fa-eye-dropper', 'Pick exact HEX, RGB, and HSL color codes from any image directly in your browser.', 'Color Picker Online From Image Free | Without Sign-In', 'Use our color picker online from image free without sign-in. Extract exact HEX, RGB, and HSL color codes from any photo or logo instantly.', 'color picker online from image', 'image color picker hex rgb', 'Color Picker Online From Image Free – Without Sign-In', 'Instant Image Color Picker for HEX, RGB & HSL Codes', 'To pick a color from an image online for free without signing in, upload or drop any photo into our browser-based color picker, click any pixel on the image, and copy the exact HEX or RGB code instantly.', '[{\"title\":\"Load Any Image in Your Browser\",\"description\":\"Drop a PNG, JPG, or WebP image into the picker. Your image is rendered locally on an HTML5 Canvas\\u2014nothing is even uploaded to a server.\"},{\"title\":\"Click Any Pixel to Sample Color\",\"description\":\"Move your cursor over the image and click any pixel to inspect its exact color in real time.\"},{\"title\":\"View HEX, RGB & HSL Values\",\"description\":\"Instantly see the color swatch alongside its exact HEX, RGB, and HSL codes.\"},{\"title\":\"One-Click Copy Without Sign-In\",\"description\":\"Click Copy to grab the color code for CSS, Figma, or Photoshop\\u2014100% free and without sign-in.\"}]', '[{\"question\":\"Is this image color picker free without sign-in?\",\"answer\":\"Yes. You can pick unlimited colors from images 100% free with no sign-in required.\"},{\"question\":\"Is my image uploaded to a server?\",\"answer\":\"No. The Image Color Picker runs 100% locally in your browser using HTML5 Canvas for instant speed and total privacy.\"},{\"question\":\"Which color formats are supported?\",\"answer\":\"You get exact HEX, RGB, and HSL color codes with one-click copy.\"},{\"question\":\"Which image formats can I load?\",\"answer\":\"You can load PNG, JPG, JPEG, WebP, GIF, and SVG images.\"},{\"question\":\"How accurate is the pixel color?\",\"answer\":\"It reads the exact 24-bit RGB pixel data directly from the rendered canvas.\"},{\"question\":\"Does it work on mobile phones?\",\"answer\":\"Yes. Tap anywhere on the image on iOS or Android to pick the color.\"},{\"question\":\"Can designers and developers use it for CSS\\/Tailwind?\",\"answer\":\"Yes. The HEX and RGB outputs are ready to paste directly into CSS, Tailwind, or design tools.\"},{\"question\":\"Are there any usage limits?\",\"answer\":\"No. Pick as many colors from as many images as you like.\"}]', '[{\"title\":\"W3C CSS Color Module\",\"url\":\"https:\\/\\/www.w3.org\\/TR\\/css-color-4\\/\",\"anchor_text\":\"W3C CSS Color specification\"},{\"title\":\"MDN HTML5 Canvas API\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/API\\/Canvas_API\",\"anchor_text\":\"MDN HTML5 Canvas API\"},{\"title\":\"MDN Image File Type Guide\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/Media\\/Formats\\/Image_types\",\"anchor_text\":\"MDN web image format guide\"}]', NULL, 'Color picker online from image free without sign-in', 1, 7, 0, '2026-12-05 04:17:34', '2026-12-05 04:17:34'),
(8, 'HEIC to JPG Converter', 'heic-to-jpg-converter', 'Image Tools', 'fa-image', 'Convert Apple HEIC/HEIF photos to universal JPG/JPEG images instantly.', 'Free Convert HEIC to JPG Online | Without Sign-In', 'Use our free convert heic to jpg tool without sign-in. Turn iPhone HEIC photos into high-quality JPG images in seconds with zero registration.', 'free convert heic to jpg', 'heic to jpg converter free online', 'Free Convert HEIC to JPG Online – Without Sign-In', 'Fast HEIC to JPG Converter Free Online', 'To convert HEIC to JPG for free without signing in, upload your .heic or .heif photo, wait for the chunked upload progress bar to reach 100% green, and download your standard JPG image immediately.', '[{\"title\":\"Upload Your HEIC \\/ HEIF File\",\"description\":\"Drop your iPhone .heic photo into the upload box. Large files are uploaded safely in 1MB chunks.\"},{\"title\":\"High-Quality JPEG Encoding\",\"description\":\"Our converter decodes the Apple HEIF image and saves it at 95% JPEG quality for universal compatibility.\"},{\"title\":\"Watch Live Progress to 100%\",\"description\":\"Wait for the progress bar to turn green at 100% before leaving the page.\"},{\"title\":\"Download JPG Without Sign-In\",\"description\":\"Click Download to save your JPG immediately\\u2014100% free and watermark-free.\"}]', '[{\"question\":\"Is this HEIC to JPG converter free without sign-in?\",\"answer\":\"Yes. It is 100% free with no account or sign-in required.\"},{\"question\":\"Will my iPhone photo quality be preserved?\",\"answer\":\"Yes. We export at 95% JPEG quality so your photos remain sharp and vibrant.\"},{\"question\":\"Can I open the converted JPG on Windows?\",\"answer\":\"Yes. JPG opens natively on Windows, Android, Mac, and every web browser.\"},{\"question\":\"Does it support large HEIC files?\",\"answer\":\"Yes. Chunked uploading handles large high-resolution photos smoothly.\"},{\"question\":\"Are my photos stored on your server?\",\"answer\":\"No. Files are deleted automatically after download.\"},{\"question\":\"Do you support .heif as well as .heic?\",\"answer\":\"Yes, both .heic and .heif extensions are supported.\"},{\"question\":\"Is there a daily conversion limit?\",\"answer\":\"No. Convert as many HEIC photos as you need.\"},{\"question\":\"Are watermarks added?\",\"answer\":\"Never. Every converted JPG is completely clean.\"}]', '[{\"title\":\"JPEG Standard (ISO\\/IEC 10918)\",\"url\":\"https:\\/\\/jpeg.org\\/jpeg\\/\",\"anchor_text\":\"official JPEG image standard\"},{\"title\":\"Nokia HEIF Technical Overview\",\"url\":\"https:\\/\\/nokiatech.github.io\\/heif\\/technical.html\",\"anchor_text\":\"HEIF \\/ HEIC image format standard\"},{\"title\":\"MDN Image File Type Guide\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/Media\\/Formats\\/Image_types\",\"anchor_text\":\"MDN web image format guide\"}]', NULL, 'Free convert HEIC to JPG online without sign-in', 1, 8, 0, '2026-12-05 04:22:30', '2026-12-05 04:22:30'),
(9, 'JPG to PNG Converter', 'jpg-to-png-converter', 'Image Tools', 'fa-file-image', 'Convert JPG/JPEG images into lossless PNG format with crisp detail.', 'JPG to PNG Converter Free Online | Without Sign-In', 'Use our jpg to png converter free without sign-in. Convert JPG/JPEG photos to lossless PNG format online in seconds with zero signup.', 'jpg to png converter', 'convert jpg to png format', 'JPG to PNG Converter Free – Without Sign-In', 'Fast Way to Convert JPG to PNG Format Online', 'To convert JPG to PNG for free without sign-in, upload your .jpg or .jpeg image, wait for the 100% green progress bar, and download your lossless PNG file immediately.', '[{\"title\":\"Upload Your JPG \\/ JPEG Image\",\"description\":\"Select or drop your .jpg or .jpeg file into the upload box. Large images upload safely in chunks.\"},{\"title\":\"Lossless PNG Encoding\",\"description\":\"Your image is converted to a crisp, lossless PNG format ideal for editing and graphics.\"},{\"title\":\"Track Live Progress\",\"description\":\"Monitor the percentage bar until it turns green at 100%.\"},{\"title\":\"Download PNG Without Sign-In\",\"description\":\"Save your converted PNG file with one click\\u2014no registration needed.\"}]', '[{\"question\":\"Is this JPG to PNG converter free without sign-in?\",\"answer\":\"Yes. It is 100% free with no account or sign-in required.\"},{\"question\":\"Why convert JPG to PNG?\",\"answer\":\"PNG is lossless, making it better for editing, screenshots, and graphics without compression artifacts.\"},{\"question\":\"Does it support .jpeg as well as .jpg?\",\"answer\":\"Yes, both .jpg and .jpeg extensions are supported.\"},{\"question\":\"Can I convert large JPG files?\",\"answer\":\"Yes, chunked uploading handles large files reliably.\"},{\"question\":\"Are my images kept private?\",\"answer\":\"Yes. Uploaded files are deleted automatically after download.\"},{\"question\":\"Does it work on mobile devices?\",\"answer\":\"Yes, it works on iOS, Android, Windows, and Mac browsers.\"},{\"question\":\"Are there any daily limits?\",\"answer\":\"No. Convert unlimited JPGs to PNG.\"},{\"question\":\"Do you add watermarks?\",\"answer\":\"No, all converted PNGs are watermark-free.\"}]', '[{\"title\":\"W3C PNG Specification\",\"url\":\"https:\\/\\/www.w3.org\\/TR\\/png\\/\",\"anchor_text\":\"W3C PNG image specification\"},{\"title\":\"JPEG Standard (ISO\\/IEC 10918)\",\"url\":\"https:\\/\\/jpeg.org\\/jpeg\\/\",\"anchor_text\":\"official JPEG image standard\"},{\"title\":\"MDN Image File Type Guide\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/Media\\/Formats\\/Image_types\",\"anchor_text\":\"MDN web image format guide\"}]', NULL, 'JPG to PNG converter free without sign-in', 1, 9, 0, '2026-12-05 04:22:31', '2026-12-05 04:22:31'),
(10, 'Combine / JPG to PDF', 'combine-jpg-to-pdf', 'PDF Tools', 'fa-file-pdf', 'Convert JPG/JPEG images into a clean, print-ready PDF document.', 'Combine JPG to PDF Free Online | Without Sign-In', 'Combine JPG to PDF free without sign-in. Turn JPG/JPEG photos into a clean, shareable PDF document in seconds with zero registration.', 'combine jpg to pdf', '.jpg to pdf converter free', 'Combine JPG to PDF Free – Without Sign-In', 'Reliable .JPG to PDF Converter Free Online', 'To convert JPG to PDF for free without sign-in, upload your .jpg or .jpeg image, wait for the 100% green progress bar, and download your clean PDF document immediately.', '[{\"title\":\"Upload Your JPG \\/ JPEG Image\",\"description\":\"Drop your .jpg or .jpeg file into the uploader. Large photos upload safely in 1MB chunks.\"},{\"title\":\"Clean PDF Page Formatting\",\"description\":\"Your image is fitted cleanly onto a standard PDF page with sharp resolution.\"},{\"title\":\"Monitor Live Progress\",\"description\":\"Watch the progress bar reach 100% and turn green.\"},{\"title\":\"Download PDF Without Sign-In\",\"description\":\"Save your PDF immediately\\u2014100% free and watermark-free.\"}]', '[{\"question\":\"Is this JPG to PDF converter free without sign-in?\",\"answer\":\"Yes. It is 100% free with no account or sign-in required.\"},{\"question\":\"Will my JPG quality stay sharp in the PDF?\",\"answer\":\"Yes. Images are embedded at high resolution for crisp viewing and printing.\"},{\"question\":\"Can I upload large JPG files?\",\"answer\":\"Yes, chunked uploading handles large files smoothly.\"},{\"question\":\"Are my files stored on your server?\",\"answer\":\"No. Files are deleted automatically after download.\"},{\"question\":\"Does it work on iPhone and Android?\",\"answer\":\"Yes, it works in any mobile or desktop browser.\"},{\"question\":\"Do you add watermarks to the PDF?\",\"answer\":\"Never. Your PDF is 100% clean.\"},{\"question\":\"Is there a daily limit?\",\"answer\":\"No. Convert as many JPGs to PDF as you need.\"},{\"question\":\"Can I print the resulting PDF?\",\"answer\":\"Yes, the output is a standard, print-ready PDF.\"}]', '[{\"title\":\"ISO 32000 PDF Standard\",\"url\":\"https:\\/\\/www.iso.org\\/standard\\/75839.html\",\"anchor_text\":\"ISO 32000 PDF specification\"},{\"title\":\"JPEG Standard (ISO\\/IEC 10918)\",\"url\":\"https:\\/\\/jpeg.org\\/jpeg\\/\",\"anchor_text\":\"official JPEG image standard\"},{\"title\":\"PDF Association\",\"url\":\"https:\\/\\/pdfa.org\\/resource\\/iso-32000-2\\/\",\"anchor_text\":\"PDF Association technical resources\"}]', NULL, 'Combine JPG to PDF free without sign-in', 1, 10, 0, '2026-12-05 04:22:31', '2026-12-05 04:22:31'),
(11, 'WebP to PNG Converter', 'webp-to-jpg-png-converter', 'Image Tools', 'fa-images', 'Convert modern WebP images into universal PNG files with full compatibility.', 'WebP to PNG & JPG Converter Free | Without Sign-In', 'Convert WebP to PNG free without sign-in. Turn web-only WebP images into universal PNG files instantly with zero registration.', 'webp to png converter free', 'convert webp to png online', 'WebP to PNG Converter Free – Without Sign-In', 'Fast Way to Convert WebP to PNG Online', 'To convert WebP to PNG for free without sign-in, upload your .webp image, wait for the 100% green progress bar, and download your universal PNG file immediately.', '[{\"title\":\"Upload Your WebP Image\",\"description\":\"Drop your .webp file into the upload box. Large files upload safely in 1MB chunks.\"},{\"title\":\"Lossless PNG Conversion\",\"description\":\"Our converter decodes WebP (including transparency) into a universal PNG image.\"},{\"title\":\"Monitor Live Progress\",\"description\":\"Watch the progress bar reach 100% and turn green.\"},{\"title\":\"Download PNG Without Sign-In\",\"description\":\"Save your PNG immediately\\u2014100% free and watermark-free.\"}]', '[{\"question\":\"Is this WebP to PNG converter free without sign-in?\",\"answer\":\"Yes. It is 100% free with no sign-in required.\"},{\"question\":\"Is WebP transparency preserved in PNG?\",\"answer\":\"Yes. PNG fully supports alpha transparency from WebP images.\"},{\"question\":\"Why convert WebP to PNG?\",\"answer\":\"Many older editors and apps do not support WebP, whereas PNG works everywhere.\"},{\"question\":\"Can I upload large WebP files?\",\"answer\":\"Yes, chunked uploading handles large files reliably.\"},{\"question\":\"Are my images kept private?\",\"answer\":\"Yes. Files are deleted automatically after download.\"},{\"question\":\"Does it work on Mac and Windows?\",\"answer\":\"Yes, it works in any modern browser.\"},{\"question\":\"Is there a daily limit?\",\"answer\":\"No. Convert unlimited WebP images.\"},{\"question\":\"Are watermarks added?\",\"answer\":\"No, every converted PNG is clean.\"}]', '[{\"title\":\"Google WebP Documentation\",\"url\":\"https:\\/\\/developers.google.com\\/speed\\/webp\",\"anchor_text\":\"official WebP image format\"},{\"title\":\"W3C PNG Specification\",\"url\":\"https:\\/\\/www.w3.org\\/TR\\/png\\/\",\"anchor_text\":\"W3C PNG image specification\"},{\"title\":\"MDN Image File Type Guide\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/Media\\/Formats\\/Image_types\",\"anchor_text\":\"MDN web image format guide\"}]', NULL, 'WebP to PNG converter free without sign-in', 1, 11, 0, '2026-12-05 04:22:31', '2026-12-05 04:22:31'),
(12, 'PNG to HEIC Converter', 'png-to-heic-converter', 'Image Tools', 'fa-mobile-screen', 'Compress PNG images into space-saving Apple HEIC format.', 'PNG to HEIC Converter Free Online | Without Sign-In', 'Convert PNG to HEIC free without sign-in. Shrink large PNG images into high-efficiency Apple HEIC files instantly with zero signup.', 'png to heic converter free', 'convert png to heic online', 'PNG to HEIC Converter Free – Without Sign-In', 'High-Efficiency Way to Convert PNG to HEIC Online', 'To convert PNG to HEIC for free without sign-in, upload your .png image, wait for the 100% green progress bar, and download your compact HEIC file immediately.', '[{\"title\":\"Upload Your PNG Image\",\"description\":\"Drop your .png file into the upload box. Large PNGs upload safely in 1MB chunks.\"},{\"title\":\"High-Efficiency HEIF Encoding\",\"description\":\"Your PNG is compressed into the modern HEIC format for smaller file sizes.\"},{\"title\":\"Monitor Live Progress\",\"description\":\"Watch the progress bar reach 100% and turn green.\"},{\"title\":\"Download HEIC Without Sign-In\",\"description\":\"Save your HEIC file immediately\\u2014100% free and watermark-free.\"}]', '[{\"question\":\"Is this PNG to HEIC converter free without sign-in?\",\"answer\":\"Yes. It is 100% free with no account or sign-in required.\"},{\"question\":\"Why convert PNG to HEIC?\",\"answer\":\"HEIC offers much smaller file sizes than PNG while maintaining high visual quality, ideal for iPhone and iPad storage.\"},{\"question\":\"Can I upload large PNG files?\",\"answer\":\"Yes, chunked uploading handles large files smoothly.\"},{\"question\":\"Are my images stored on your server?\",\"answer\":\"No. Files are deleted automatically after download.\"},{\"question\":\"Does it work on iPhone and Mac?\",\"answer\":\"Yes. HEIC opens natively on all Apple devices.\"},{\"question\":\"Is there a daily limit?\",\"answer\":\"No. Convert as many PNGs to HEIC as you need.\"},{\"question\":\"Do you add watermarks?\",\"answer\":\"Never. Every converted file is clean.\"},{\"question\":\"Is registration required?\",\"answer\":\"No registration or email is ever needed.\"}]', '[{\"title\":\"Nokia HEIF Technical Overview\",\"url\":\"https:\\/\\/nokiatech.github.io\\/heif\\/technical.html\",\"anchor_text\":\"HEIF \\/ HEIC image format standard\"},{\"title\":\"W3C PNG Specification\",\"url\":\"https:\\/\\/www.w3.org\\/TR\\/png\\/\",\"anchor_text\":\"W3C PNG image specification\"},{\"title\":\"MDN Image File Type Guide\",\"url\":\"https:\\/\\/developer.mozilla.org\\/en-US\\/docs\\/Web\\/Media\\/Formats\\/Image_types\",\"anchor_text\":\"MDN web image format guide\"}]', NULL, 'PNG to HEIC converter free without sign-in', 1, 12, 0, '2026-12-05 04:22:31', '2026-12-05 04:22:31');

-- --------------------------------------------------------

--
-- Table structure for table `tool_conversions`
--

CREATE TABLE `tool_conversions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tool_id` bigint(20) UNSIGNED NOT NULL,
  `upload_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_filename` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('uploading','processing','completed','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'uploading',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tool_conversions`
--

INSERT INTO `tool_conversions` (`id`, `tool_id`, `upload_id`, `original_filename`, `file_size`, `status`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 4, 'up_1796463873751_7ut9ue', 'Screenshot_20230502-170433.png', 389518, 'completed', '127.0.0.1', '2026-12-05 03:44:34', '2026-12-05 03:44:34'),
(2, 3, 'up_1796464384267_kjt5m0', 'UCB-sub-merchent-reg-form.pdf', 7117600, 'completed', '127.0.0.1', '2026-12-05 03:53:04', '2026-12-05 03:53:07'),
(14, 3, 'up_1796464681772_v4qkyw', 'UCB-sub-merchent-reg-form.pdf', 7117600, 'completed', '127.0.0.1', '2026-12-05 03:58:02', '2026-12-05 03:58:04'),
(15, 2, 'up_1796464874796_tcchqx', 'Task_List-30April.pdf', 477691, 'completed', '127.0.0.1', '2026-12-05 04:01:15', '2026-12-05 04:01:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blogs_user_id_foreign` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_category_name_unique` (`category_name`),
  ADD UNIQUE KEY `categories_category_slug_unique` (`category_slug`),
  ADD KEY `categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subcategories_subcategory_name_unique` (`subcategory_name`),
  ADD UNIQUE KEY `subcategories_subcategory_slug_unique` (`subcategory_slug`),
  ADD KEY `subcategories_user_id_foreign` (`user_id`),
  ADD KEY `subcategories_category_id_foreign` (`category_id`);

--
-- Indexes for table `toollogs`
--
ALTER TABLE `toollogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `toollogs_tool_id_foreign` (`tool_id`);

--
-- Indexes for table `tools`
--
ALTER TABLE `tools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tools_slug_unique` (`slug`);

--
-- Indexes for table `tool_conversions`
--
ALTER TABLE `tool_conversions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tool_conversions_tool_id_foreign` (`tool_id`),
  ADD KEY `tool_conversions_upload_id_index` (`upload_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `toollogs`
--
ALTER TABLE `toollogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tools`
--
ALTER TABLE `tools`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tool_conversions`
--
ALTER TABLE `tool_conversions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `subcategories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `toollogs`
--
ALTER TABLE `toollogs`
  ADD CONSTRAINT `toollogs_tool_id_foreign` FOREIGN KEY (`tool_id`) REFERENCES `tools` (`id`);

--
-- Constraints for table `tool_conversions`
--
ALTER TABLE `tool_conversions`
  ADD CONSTRAINT `tool_conversions_tool_id_foreign` FOREIGN KEY (`tool_id`) REFERENCES `tools` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
