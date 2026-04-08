# Configuring ProcessWire for the NexaWeld Landing Page

By default, the ProcessWire `home` template is an empty canvas. To make the exact NexaWeld landing page (`home.php`) fully configurable via the CMS without touching the code again, you need to map our frontend sections to ProcessWire **Fields**.

Because the NexaWeld landing page has a specific, fixed structure (Hero → Products → Facility → Approvals → Resources), the best native approach is to add specific Custom Fields to your `home` template and organize them using **Fieldsets** for a clean admin UI.

---

## Step 1: Create the Required Fields

Log into your ProcessWire Admin (usually `/processwire/`), navigate to **Setup > Fields**, and create the following fields. Most will be standard `Text` or `Textarea` fields, but we will use `Image` fields for backgrounds.

### 1. Hero Section Fields
| Field Name | Type | Description |
| :--- | :--- | :--- |
| `hero_kicker` | Text | Small red text above headline (e.g., "Precision Engineering"). |
| `hero_headline` | Textarea | The massive H1 headline. |
| `hero_subheading` | Textarea | The paragraph text beneath the main headline. |
| `hero_bg_image` | Image | Background image for the hero section (set Max Files to 1). |
| `hero_primary_btn` | Text | Text for the red primary button. |
| `hero_secondary_btn` | Text | Text for the secondary button. |

### 2. Product Categories Teaser Fields
*(Note: Instead of hardcoding categories here, ideally, you pull these using a Page Reference field pointing to your actual Product Category pages. But for a simple setup, use these:)*
| Field Name | Type | Description |
| :--- | :--- | :--- |
| `categories_kicker` | Text | e.g., "Core Range" |
| `categories_headline` | Text | e.g., "PRODUCT CATEGORIES" |
| `categories_summary` | Textarea | e.g., "Engineered for structural integrity..." |

### 3. Manufacturing Facility Fields
| Field Name | Type | Description |
| :--- | :--- | :--- |
| `facility_headline` | Text | e.g., "MANUFACTURING EXCELLENCE" |
| `facility_list_1_title` | Text | e.g., "AUTOMATED WIRE DRAWING" |
| `facility_list_1_desc` | Text | Description for list item 1. |
| `facility_image` | Image | The image of the manufacturing hub (set Max Files to 1). |
| `facility_stat_number` | Text | e.g., "0%" |
| `facility_stat_label` | Text | e.g., "Defect Tolerance" |

---

## Step 2: Assign Fields to the `home` Template

1. Go to **Setup > Templates** and click on `home`.
2. In the **Basics** tab, you will see a list of available fields.
3. Add all the fields you created in Step 1 to this template.

> **Pro-Tip (Fieldsets):** To keep the Admin UI clean for the client, add `FieldsetOpen` fields (e.g., `fieldset_hero_open`) before a group of fields, and a `FieldsetClose` immediately after. This groups the Hero fields, Facility fields etc., into clean collapsible accordions in the page editor!

---

## Step 3: Populate the Data

1. Go to the **Pages** tree and click **Edit** on your `Home` page.
2. You will now see all your custom fields.
3. Copy the raw text and images from the original `home.php` file and paste them into these CMS fields. 
4. Save the page.

---

## Step 4: Map the PHP Variables in `home.php`

Now, open `/var/www/html/templates/Nexa/home.php`. You must replace the static HTML text with the ProcessWire variables.

### Example: The Hero Section

**Change this:**
```html
<div class="flex items-center gap-4">
    <span class="w-12 h-[2px] bg-primary-container"></span>
    <span class="text-xs uppercase tracking-[0.3em] font-bold text-primary">Precision Engineering</span>
</div>
<h1 class="text-5xl md:text-8xl font-headline font-black leading-[0.9] tracking-tighter text-on-surface">
    PRECISION METALLURGICAL MASTERY: NEXAWELD'S ZERO-DEFECT SOLUTIONS
</h1>
```

**To this:**
```php
<div class="flex items-center gap-4">
    <span class="w-12 h-[2px] bg-primary-container"></span>
    <span class="text-xs uppercase tracking-[0.3em] font-bold text-primary"><?= $page->hero_kicker; ?></span>
</div>
<h1 class="text-5xl md:text-8xl font-headline font-black leading-[0.9] tracking-tighter text-on-surface">
    <?= $page->hero_headline; ?>
</h1>
```

### Example: Background Images

When dealing with Image fields in ProcessWire, you echo the URL of the image object.

**Change this:**
```html
<img src="https://lh3.googleusercontent.com/..." class="..." />
```

**To this:**
```php
<?php if ($page->hero_bg_image): ?>
    <img src="<?= $page->hero_bg_image->url; ?>" class="..." />
<?php endif; ?>
```

---

## Advanced Architecture Strategy: 'Matrix / Builder'

If you want the ability to add, remove, and reorder these sections dynamically (e.g., "I want to move the Approvals section above the Products section"), the standard fields approach won't work.

For a true "Page Builder" experience in ProcessWire:
1. **Repeater Matrix (Pro Module):** The industry standard for ProcessWire page builders. You create a Matrix field called `page_builder`, define block types (`hero`, `text_block`, `facility_block`), and the user can stack them infinitely in the admin panel.
2. **PageTable / Repeater:** A free native alternative. You create standard `Repeater` fields representing different block types, though it's slightly clunkier than the premium Matrix module.

---

## Step 5: Managing Downloadable PDFs

ProcessWire handles document management identically to images via the **File** field type. Since you will need PDFs in various sections (e.g., Technical Resources downloading PDS/SDS, Company Profile downloads, etc.), here is how to configure them securely.

### 1. Creating the File Field
1. Navigate to **Setup > Fields > Add New**.
2. Name the field `downloadable_pdf` (or `product_sds_pdf`, `company_profile_pdf` depending on context).
3. Select **File** as the field type and save.
4. Go to the **Details** tab of your new field. 
5. Under **Valid File Extensions**, explicitly type `pdf` (or `pdf doc docx`) to prevent accidental uploads of unapproved formats.
6. Check **Use tags?** if you intend to have one generic `documents` field and want to tag them as "PDS" or "SDS". This allows your PHP to filter them elegantly on the frontend!

### 2. Outputting the PDF in your Templates

When a user uploads a PDF, ProcessWire tracks its details and secures its path.

**Single PDF Example (Max Files set to 1):**

If your "Download Profile" button needs to link to an uploaded file, change your HTML from this:
```html
<a href="#">Download Profile</a>
```

To this:
```php
<?php if ($page->company_profile_pdf): ?>
    <a href="<?= $page->company_profile_pdf->url; ?>" target="_blank" rel="noopener">
        Download Profile (<?= strtoupper($page->company_profile_pdf->ext); ?>)
    </a>
<?php endif; ?>
```

**Multiple PDFs Example (Max Files set to 0 / unlimited):**

If you have a generic block where clients can upload multiple technical resources, loop through them using standard PHP:
```php
<?php if (count($page->technical_pdfs)): ?>
    <div class="flex flex-wrap gap-8">
    <?php foreach ($page->technical_pdfs as $pdf): ?>
        <a href="<?= $pdf->url ?>" target="_blank" class="flex items-center gap-4">
            <span class="material-symbols-outlined text-primary">picture_as_pdf</span>
            <span class="text-xs font-bold uppercase tracking-widest">
                <?= $pdf->description ?: $pdf->name; ?> 
                <span class="opacity-50">(<?= number_format($pdf->filesize / 1024 / 1024, 2); ?> MB)</span>
            </span>
        </a>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
```

> **Pro-Tip:** Utilizing the `$pdf->description` property allows the CMS admin to type a clean, readable label for the file (e.g., "NexaWeld ISO-9001 Certificate") rather than dumping the raw filename `iso-9001-final-v2-fixed.pdf` on the frontend.
