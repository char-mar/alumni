USE the_graduates;

-- Super Admin
INSERT INTO users (username, email, password, institution_id, role, email_verified, is_active)
VALUES ('superadmin', 'superadmin@thegraduates.com', '$2y$10$pKJPMEjriDVu6iuTwYsfau.6EzC0GYopzl9BAIlmdqqSS2ZOiKysG', 1, 'super_admin', TRUE, TRUE);

-- Admin
INSERT INTO users (username, email, password, institution_id, role, email_verified, is_active)
VALUES ('admin', 'admin@thegraduates.com', '$2y$10$pKJPMEjriDVu6iuTwYsfau.6EzC0GYopzl9BAIlmdqqSS2ZOiKysG', 1, 'admin', TRUE, TRUE);
