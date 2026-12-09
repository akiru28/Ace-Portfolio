ALTER TABLE site_content
    ADD COLUMN about_heading VARCHAR(150) NOT NULL DEFAULT 'Curious by nature.',
    ADD COLUMN about_heading_accent VARCHAR(150) NOT NULL DEFAULT 'Builder by choice.',
    ADD COLUMN about_description VARCHAR(500) NOT NULL DEFAULT 'A little about the person, process, and learning journey behind the work.';
