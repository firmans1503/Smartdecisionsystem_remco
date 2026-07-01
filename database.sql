-- Hapus tabel jika sudah ada
DROP TABLE IF EXISTS `users`;

-- Struktur dari tabel `users`
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','timbangan','pembelian','pimpinan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data dummy untuk tabel `users`
-- Password untuk semua user adalah: 1234567890
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@remco.com', NOW(), '$2y$10$0fZc//SBEgN5pyOC4pE9cu3vUGu2J28lODA.nDOVL5yGl9l3yhqVW', 'admin', NULL, NOW(), NOW()),
(2, 'jurutimbang', 'timbangan@remco.com', NOW(), '$2y$10$0fZc//SBEgN5pyOC4pE9cu3vUGu2J28lODA.nDOVL5yGl9l3yhqVW', 'timbangan', NULL, NOW(), NOW()),
(3, 'kepalapembelian', 'pembelian@remco.com', NOW(), '$2y$10$0fZc//SBEgN5pyOC4pE9cu3vUGu2J28lODA.nDOVL5yGl9l3yhqVW', 'pembelian', NULL, NOW(), NOW()),
(4, 'pimpinan', 'pimpinan@remco.com', NOW(), '$2y$10$0fZc//SBEgN5pyOC4pE9cu3vUGu2J28lODA.nDOVL5yGl9l3yhqVW', 'pimpinan', NULL, NOW(), NOW());
