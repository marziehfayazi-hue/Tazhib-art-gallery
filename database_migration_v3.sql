-- TAZHIB v3: translated historical periods and multiple images per artwork.
-- Back up tazhib_db before running. Safe to run repeatedly.
USE tazhib_db;
CREATE TABLE IF NOT EXISTS period_translations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  period_id INT NOT NULL,
  language_code CHAR(2) NOT NULL,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  UNIQUE KEY uq_period_language (period_id, language_code),
  CONSTRAINT fk_period_translation_period FOREIGN KEY(period_id) REFERENCES periods(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS artwork_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  artwork_id INT NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_artwork_images_order (artwork_id, sort_order),
  UNIQUE KEY uq_artwork_image_path (artwork_id, image_path),
  CONSTRAINT fk_artwork_images_artwork FOREIGN KEY(artwork_id) REFERENCES artworks(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO artwork_images(artwork_id,image_path,sort_order)
SELECT a.id,a.image_path,0 FROM artworks a WHERE a.image_path IS NOT NULL AND a.image_path<>'';
INSERT IGNORE INTO period_translations(period_id,language_code,name,description)
SELECT id,'en',name,'' FROM periods;
INSERT IGNORE INTO period_translations(period_id,language_code,name,description)
SELECT id,'de',
 CASE name WHEN 'Seljuk' THEN 'Seldschukenzeit' WHEN 'Timurid' THEN 'Timuridenzeit' WHEN 'Safavid' THEN 'Safawidenzeit' WHEN 'Qajar' THEN 'Kadscharenzeit' ELSE name END,
 '' FROM periods;
INSERT IGNORE INTO period_translations(period_id,language_code,name,description)
SELECT id,'fa',
 CASE name WHEN 'Seljuk' THEN 'دورهٔ سلجوقی' WHEN 'Timurid' THEN 'دورهٔ تیموری' WHEN 'Safavid' THEN 'دورهٔ صفوی' WHEN 'Qajar' THEN 'دورهٔ قاجار' ELSE name END,
 '' FROM periods;

UPDATE period_translations SET description=CASE language_code
 WHEN 'en' THEN 'Explore ornamental traditions associated with the Seljuk era, including repeated forms, interlacing designs and strong geometric structure.'
 WHEN 'de' THEN 'Entdecken Sie ornamentale Traditionen der Seldschukenzeit mit wiederkehrenden Formen, verschlungenen Mustern und klarer geometrischer Struktur.'
 WHEN 'fa' THEN 'در آرایه‌های این دوره، تکرار سنجیدهٔ نقش‌ها، درهم‌تنیدگی خطوط و استواری ساختارهای هندسی جلوه‌ای ویژه دارد.'
 ELSE description END
WHERE period_id=(SELECT id FROM periods WHERE name='Seljuk' LIMIT 1) AND (description IS NULL OR description='');
UPDATE period_translations SET description=CASE language_code
 WHEN 'en' THEN 'Timurid-era book arts are admired for refined compositions, intricate ornament and carefully organised page layouts.'
 WHEN 'de' THEN 'Die Buchkunst der Timuridenzeit ist für raffinierte Kompositionen, feine Ornamente und sorgfältig gestaltete Seiten bekannt.'
 WHEN 'fa' THEN 'در هنر کتاب‌آرایی تیموری، ترکیب‌بندی‌های ظریف، آرایه‌های پرکار و صفحه‌آرایی سنجیده جایگاهی برجسته دارند.'
 ELSE description END
WHERE period_id=(SELECT id FROM periods WHERE name='Timurid' LIMIT 1) AND (description IS NULL OR description='');
UPDATE period_translations SET description=CASE language_code
 WHEN 'en' THEN 'Safavid manuscript arts are known for richly decorated pages, elaborate floral ornament and sophisticated use of colour.'
 WHEN 'de' THEN 'Die Manuskriptkunst der Safawidenzeit zeichnet sich durch reich verzierte Seiten, florale Ornamente und anspruchsvolle Farbgestaltung aus.'
 WHEN 'fa' THEN 'صفحات آراسته، نقش‌مایه‌های گیاهی پیچیده و بهره‌گیری سنجیده از رنگ، از جلوه‌های شناخته‌شدهٔ هنر نسخه‌آرایی صفوی‌اند.'
 ELSE description END
WHERE period_id=(SELECT id FROM periods WHERE name='Safavid' LIMIT 1) AND (description IS NULL OR description='');
UPDATE period_translations SET description=CASE language_code
 WHEN 'en' THEN 'Qajar-era decorative arts continued earlier traditions while developing their own visual tastes and approaches to ornament.'
 WHEN 'de' THEN 'Die dekorative Kunst der Kadscharenzeit führte frühere Traditionen fort und entwickelte zugleich eigene ästhetische Vorlieben.'
 WHEN 'fa' THEN 'هنرهای تزئینی دورهٔ قاجار ضمن تداوم سنت‌های پیشین، به بیان بصری و سلیقه‌های آرایه‌پردازی ویژهٔ خود نیز دست یافتند.'
 ELSE description END
WHERE period_id=(SELECT id FROM periods WHERE name='Qajar' LIMIT 1) AND (description IS NULL OR description='');
