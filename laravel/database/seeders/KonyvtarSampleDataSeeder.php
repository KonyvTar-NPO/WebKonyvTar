<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Sample data from KonyvTar.sql, merged into the konyvtar database.
 * Idempotent (insertOrIgnore). The KonyvTar admin user (admin@konyvtar.test,
 * id 3f7d6f83-...) is skipped: the konyvtar admin (id 01a193ae-...) wins.
 */
class KonyvtarSampleDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            DB::table('users')->insertOrIgnore([
                ['id' => '1e4a8f32-fd54-4901-bd91-9720eb7e5ddd', 'first_name' => 'Katalin', 'last_name' => 'Szabó', 'email' => 'konyvtaros1@konyvtar.test', 'phone_number' => '+36301234567', 'password_hash' => '$2y$12$cCLROj4T/.dR3p2zRXMOC.wHpMUkR1L4ryR5Bdo5GtPeCAopYMxXa', 'role' => 'librarian', 'status' => 'active', 'gdpr_accepted' => 1, 'gdpr_accepted_at' => '2026-12-03 07:51:38', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => '41d813e5-de79-484a-8d48-3589dd1f7787', 'first_name' => 'Anna', 'last_name' => 'Nagy', 'email' => 'olvaso1@konyvtar.test', 'phone_number' => '+36201111111', 'password_hash' => '$2y$12$cCLROj4T/.dR3p2zRXMOC.wHpMUkR1L4ryR5Bdo5GtPeCAopYMxXa', 'role' => 'user', 'status' => 'active', 'gdpr_accepted' => 1, 'gdpr_accepted_at' => '2026-12-03 07:51:38', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => '5c332225-da66-4327-95b6-4558309a29f9', 'first_name' => 'Fruzsina', 'last_name' => 'Molnár', 'email' => 'olvaso6@konyvtar.test', 'phone_number' => null, 'password_hash' => '$2y$12$cCLROj4T/.dR3p2zRXMOC.wHpMUkR1L4ryR5Bdo5GtPeCAopYMxXa', 'role' => 'user', 'status' => 'pending', 'gdpr_accepted' => 1, 'gdpr_accepted_at' => '2026-12-03 07:51:38', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => '6fcab0f3-689b-4ec6-9af6-f5f4caecc781', 'first_name' => 'Dávid', 'last_name' => 'Varga', 'email' => 'olvaso4@konyvtar.test', 'phone_number' => null, 'password_hash' => '$2y$12$cCLROj4T/.dR3p2zRXMOC.wHpMUkR1L4ryR5Bdo5GtPeCAopYMxXa', 'role' => 'user', 'status' => 'suspended', 'gdpr_accepted' => 1, 'gdpr_accepted_at' => '2026-12-03 07:51:38', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => '98da9b05-cc5a-4cb8-8cd8-fe5a1de934c6', 'first_name' => 'Bence', 'last_name' => 'Kovács', 'email' => 'olvaso2@konyvtar.test', 'phone_number' => null, 'password_hash' => '$2y$12$cCLROj4T/.dR3p2zRXMOC.wHpMUkR1L4ryR5Bdo5GtPeCAopYMxXa', 'role' => 'user', 'status' => 'active', 'gdpr_accepted' => 1, 'gdpr_accepted_at' => '2026-12-03 07:51:38', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => '99f5e911-ce80-443f-bb83-a91cd93e2e45', 'first_name' => 'Csilla', 'last_name' => 'Tóth', 'email' => 'olvaso3@konyvtar.test', 'phone_number' => '+36202222222', 'password_hash' => '$2y$12$cCLROj4T/.dR3p2zRXMOC.wHpMUkR1L4ryR5Bdo5GtPeCAopYMxXa', 'role' => 'user', 'status' => 'active', 'gdpr_accepted' => 1, 'gdpr_accepted_at' => '2026-12-03 07:51:38', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => 'c95f08b9-7108-4527-8d7b-522c826aea40', 'first_name' => 'Péter', 'last_name' => 'Horváth', 'email' => 'konyvtaros2@konyvtar.test', 'phone_number' => null, 'password_hash' => '$2y$12$cCLROj4T/.dR3p2zRXMOC.wHpMUkR1L4ryR5Bdo5GtPeCAopYMxXa', 'role' => 'librarian', 'status' => 'active', 'gdpr_accepted' => 1, 'gdpr_accepted_at' => '2026-12-03 07:51:38', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => 'fc7bb518-65ec-4e28-9255-4c9506218d93', 'first_name' => 'Eszter', 'last_name' => 'Kiss', 'email' => 'olvaso5@konyvtar.test', 'phone_number' => null, 'password_hash' => '$2y$12$cCLROj4T/.dR3p2zRXMOC.wHpMUkR1L4ryR5Bdo5GtPeCAopYMxXa', 'role' => 'user', 'status' => 'active', 'gdpr_accepted' => 1, 'gdpr_accepted_at' => '2026-12-03 07:51:38', 'created_at' => '2026-12-03 07:51:38'],
            ]);

            DB::table('libraries')->insertOrIgnore([
                ['id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'name' => 'Mintaváros Városi Könyvtár', 'address' => '1112 Budapest, Példa tér 5.', 'qr_code_token' => 'gw8u4ymiMM504viDKhus8kzLH9oG6j3kQ2IdFcOdLNrqAuBc', 'admin_user_id' => 'c95f08b9-7108-4527-8d7b-522c826aea40'],
                ['id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'name' => 'Mintagimnázium Könyvtára', 'address' => '1111 Budapest, Minta utca 1.', 'qr_code_token' => 'XV51jk6VCOoI4Zfr8Q9jUsFclltp40vIPGoZBDy81me4Wik0', 'admin_user_id' => '1e4a8f32-fd54-4901-bd91-9720eb7e5ddd'],
            ]);

            DB::table('library_memberships')->insertOrIgnore([
                ['id' => '3bf05852-673e-4725-b94a-d7f1adc293c0', 'user_id' => 'fc7bb518-65ec-4e28-9255-4c9506218d93', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'status' => 'active', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => '3e990919-3ae6-4fa7-841d-d0d065184fff', 'user_id' => '98da9b05-cc5a-4cb8-8cd8-fe5a1de934c6', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'status' => 'active', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => '4aede4cc-66ac-4674-9262-18416a30fcc3', 'user_id' => '41d813e5-de79-484a-8d48-3589dd1f7787', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'status' => 'active', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => '8e547fbd-73c3-4648-b4e7-3f8216b155d9', 'user_id' => '41d813e5-de79-484a-8d48-3589dd1f7787', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'status' => 'active', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => '8fdf8c53-5629-4ef8-998b-1db16cfb549c', 'user_id' => '99f5e911-ce80-443f-bb83-a91cd93e2e45', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'status' => 'active', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => 'd6588023-0b49-4cbf-8187-2da83ad29fe3', 'user_id' => '6fcab0f3-689b-4ec6-9af6-f5f4caecc781', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'status' => 'suspended', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => 'efd5dea3-2f68-42fa-a918-b1d843ce3fb4', 'user_id' => '5c332225-da66-4327-95b6-4558309a29f9', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'status' => 'active', 'created_at' => '2026-12-03 07:51:38'],
                ['id' => 'fac1870c-e613-4cb5-9c72-f67482b60415', 'user_id' => '98da9b05-cc5a-4cb8-8cd8-fe5a1de934c6', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'status' => 'active', 'created_at' => '2026-12-03 07:51:38'],
            ]);

            DB::table('publishers')->insertOrIgnore([
                ['id' => '11af9a57-325e-4c76-bd2a-acce984aeca5', 'name' => 'Európa Kiadó'],
                ['id' => 'fdc7354e-cf06-4053-80a7-d8eb73221d3e', 'name' => 'Magvető Kiadó'],
                ['id' => 'b526a85f-538d-4266-8e52-9734f9eca0ac', 'name' => 'Móra Kiadó'],
                ['id' => 'bb9944a7-686b-46fa-b775-a2d680b441d7', 'name' => 'Osiris Kiadó'],
            ]);

            DB::table('authors')->insertOrIgnore([
                ['id' => '9ffebcfc-55a4-4895-9308-f6e486b116b0', 'name' => 'Antoine de Saint-Exupéry'],
                ['id' => 'bfeafeba-b0d3-4676-bab6-7d3e9122f143', 'name' => 'Arany János'],
                ['id' => '29a8ab4c-623b-495f-9270-6b51a8264120', 'name' => 'Fekete István'],
                ['id' => '9e762500-86e3-4b63-9d5c-750c627fbc55', 'name' => 'Gárdonyi Géza'],
                ['id' => '04554fc1-5c39-408b-a4de-7a7d2d567b4b', 'name' => 'Jókai Mór'],
                ['id' => '57738d3c-d346-4309-9d36-4d1fc3a29157', 'name' => 'Madách Imre'],
                ['id' => '063ad128-8759-4ceb-92aa-e3dffc804d12', 'name' => 'Mikszáth Kálmán'],
                ['id' => '4f945467-cd49-43a0-8811-a280f2bcf393', 'name' => 'Molnár Ferenc'],
                ['id' => 'c227bd6f-068c-4fdf-8e01-ec1c6fb3109f', 'name' => 'Móra Ferenc'],
                ['id' => '4e00e007-5483-403b-8d22-b19705223082', 'name' => 'Móricz Zsigmond'],
                ['id' => 'e96aae26-8211-4e18-b1c3-b5c051d0e5c5', 'name' => 'Szabó Magda'],
            ]);

            DB::table('genres')->insertOrIgnore([
                ['id' => 'c506a9ea-e11e-5fb7-810c-6b7010bbb96e', 'name' => 'Dráma'],
                ['id' => 'f88d985a-6f75-56bf-a906-9883fcbc8896', 'name' => 'Elbeszélő költemény'],
                ['id' => '60386127-af62-588d-baf9-2c8325857d49', 'name' => 'Ifjúsági regény'],
                ['id' => '59b9406b-c91e-5217-9421-d70299f36f66', 'name' => 'Mesés regény'],
                ['id' => 'aacbfd33-76a3-5019-9054-7fccc92f4679', 'name' => 'Regény'],
                ['id' => 'a2d168dd-5281-5a57-9ead-37d12313fccd', 'name' => 'Történelmi regény'],
            ]);

            DB::table('books')->insertOrIgnore([
                ['isbn' => '9789631000016', 'title' => 'Egri csillagok', 'author_id' => '9e762500-86e3-4b63-9d5c-750c627fbc55', 'publisher_id' => 'b526a85f-538d-4266-8e52-9734f9eca0ac', 'publication_year' => '2019', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => 'a2d168dd-5281-5a57-9ead-37d12313fccd'],
                ['isbn' => '9789631000023', 'title' => 'A Pál utcai fiúk', 'author_id' => '4f945467-cd49-43a0-8811-a280f2bcf393', 'publisher_id' => 'b526a85f-538d-4266-8e52-9734f9eca0ac', 'publication_year' => '2018', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => '60386127-af62-588d-baf9-2c8325857d49'],
                ['isbn' => '9789631000030', 'title' => 'Az ember tragédiája', 'author_id' => '57738d3c-d346-4309-9d36-4d1fc3a29157', 'publisher_id' => 'bb9944a7-686b-46fa-b775-a2d680b441d7', 'publication_year' => '2016', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => 'c506a9ea-e11e-5fb7-810c-6b7010bbb96e'],
                ['isbn' => '9789631000047', 'title' => 'Toldi', 'author_id' => 'bfeafeba-b0d3-4676-bab6-7d3e9122f143', 'publisher_id' => 'bb9944a7-686b-46fa-b775-a2d680b441d7', 'publication_year' => '2015', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => 'f88d985a-6f75-56bf-a906-9883fcbc8896'],
                ['isbn' => '9789631000054', 'title' => 'Légy jó mindhalálig', 'author_id' => '4e00e007-5483-403b-8d22-b19705223082', 'publisher_id' => 'b526a85f-538d-4266-8e52-9734f9eca0ac', 'publication_year' => '2017', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => 'aacbfd33-76a3-5019-9054-7fccc92f4679'],
                ['isbn' => '9789631000061', 'title' => 'Abigél', 'author_id' => 'e96aae26-8211-4e18-b1c3-b5c051d0e5c5', 'publisher_id' => 'fdc7354e-cf06-4053-80a7-d8eb73221d3e', 'publication_year' => '2020', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => '60386127-af62-588d-baf9-2c8325857d49'],
                ['isbn' => '9789631000078', 'title' => 'Az arany ember', 'author_id' => '04554fc1-5c39-408b-a4de-7a7d2d567b4b', 'publisher_id' => 'bb9944a7-686b-46fa-b775-a2d680b441d7', 'publication_year' => '2014', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => 'aacbfd33-76a3-5019-9054-7fccc92f4679'],
                ['isbn' => '9789631000085', 'title' => 'Kincskereső kisködmön', 'author_id' => 'c227bd6f-068c-4fdf-8e01-ec1c6fb3109f', 'publisher_id' => 'b526a85f-538d-4266-8e52-9734f9eca0ac', 'publication_year' => '2019', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => '60386127-af62-588d-baf9-2c8325857d49'],
                ['isbn' => '9789631000092', 'title' => 'A kőszívű ember fiai', 'author_id' => '04554fc1-5c39-408b-a4de-7a7d2d567b4b', 'publisher_id' => 'bb9944a7-686b-46fa-b775-a2d680b441d7', 'publication_year' => '2013', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => 'a2d168dd-5281-5a57-9ead-37d12313fccd'],
                ['isbn' => '9789631000108', 'title' => 'Szent Péter esernyője', 'author_id' => '063ad128-8759-4ceb-92aa-e3dffc804d12', 'publisher_id' => 'bb9944a7-686b-46fa-b775-a2d680b441d7', 'publication_year' => '2016', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => 'aacbfd33-76a3-5019-9054-7fccc92f4679'],
                ['isbn' => '9789631000115', 'title' => 'Tüskevár', 'author_id' => '29a8ab4c-623b-495f-9270-6b51a8264120', 'publisher_id' => 'b526a85f-538d-4266-8e52-9734f9eca0ac', 'publication_year' => '2021', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => '60386127-af62-588d-baf9-2c8325857d49'],
                ['isbn' => '9789631000122', 'title' => 'Vuk', 'author_id' => '29a8ab4c-623b-495f-9270-6b51a8264120', 'publisher_id' => 'b526a85f-538d-4266-8e52-9734f9eca0ac', 'publication_year' => '2021', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => '60386127-af62-588d-baf9-2c8325857d49'],
                ['isbn' => '9789631000139', 'title' => 'A kis herceg', 'author_id' => '9ffebcfc-55a4-4895-9308-f6e486b116b0', 'publisher_id' => '11af9a57-325e-4c76-bd2a-acce984aeca5', 'publication_year' => '2018', 'created_at' => '2026-12-03 07:51:38', 'genre_id' => '59b9406b-c91e-5217-9421-d70299f36f66'],
            ]);

            DB::table('authors_books')->insertOrIgnore([
                ['author_id' => '9e762500-86e3-4b63-9d5c-750c627fbc55', 'book_isbn' => '9789631000016'],
                ['author_id' => '4f945467-cd49-43a0-8811-a280f2bcf393', 'book_isbn' => '9789631000023'],
                ['author_id' => '57738d3c-d346-4309-9d36-4d1fc3a29157', 'book_isbn' => '9789631000030'],
                ['author_id' => 'bfeafeba-b0d3-4676-bab6-7d3e9122f143', 'book_isbn' => '9789631000047'],
                ['author_id' => '4e00e007-5483-403b-8d22-b19705223082', 'book_isbn' => '9789631000054'],
                ['author_id' => 'e96aae26-8211-4e18-b1c3-b5c051d0e5c5', 'book_isbn' => '9789631000061'],
                ['author_id' => '04554fc1-5c39-408b-a4de-7a7d2d567b4b', 'book_isbn' => '9789631000078'],
                ['author_id' => 'c227bd6f-068c-4fdf-8e01-ec1c6fb3109f', 'book_isbn' => '9789631000085'],
                ['author_id' => '04554fc1-5c39-408b-a4de-7a7d2d567b4b', 'book_isbn' => '9789631000092'],
                ['author_id' => '063ad128-8759-4ceb-92aa-e3dffc804d12', 'book_isbn' => '9789631000108'],
                ['author_id' => '29a8ab4c-623b-495f-9270-6b51a8264120', 'book_isbn' => '9789631000115'],
                ['author_id' => '29a8ab4c-623b-495f-9270-6b51a8264120', 'book_isbn' => '9789631000122'],
                ['author_id' => '9ffebcfc-55a4-4895-9308-f6e486b116b0', 'book_isbn' => '9789631000139'],
            ]);

            DB::table('book_copies')->insertOrIgnore([
                ['inventory_code' => 'MG-0001', 'isbn' => '9789631000016', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'borrowed'],
                ['inventory_code' => 'MG-0002', 'isbn' => '9789631000016', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0003', 'isbn' => '9789631000023', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'damaged', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0004', 'isbn' => '9789631000023', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'borrowed'],
                ['inventory_code' => 'MG-0005', 'isbn' => '9789631000030', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0006', 'isbn' => '9789631000030', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0007', 'isbn' => '9789631000047', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'borrowed'],
                ['inventory_code' => 'MG-0008', 'isbn' => '9789631000047', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0009', 'isbn' => '9789631000054', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'borrowed'],
                ['inventory_code' => 'MG-0010', 'isbn' => '9789631000054', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0011', 'isbn' => '9789631000061', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0012', 'isbn' => '9789631000061', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0013', 'isbn' => '9789631000078', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0014', 'isbn' => '9789631000085', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0015', 'isbn' => '9789631000092', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0016', 'isbn' => '9789631000108', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0017', 'isbn' => '9789631000115', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0018', 'isbn' => '9789631000122', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'MG-0019', 'isbn' => '9789631000139', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'book_condition' => 'unusable', 'book_status' => 'unavailable'],
                ['inventory_code' => 'VK-0001', 'isbn' => '9789631000016', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'VK-0002', 'isbn' => '9789631000023', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'book_condition' => 'good', 'book_status' => 'borrowed'],
                ['inventory_code' => 'VK-0003', 'isbn' => '9789631000030', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'VK-0004', 'isbn' => '9789631000047', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'VK-0005', 'isbn' => '9789631000054', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'VK-0006', 'isbn' => '9789631000061', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'VK-0007', 'isbn' => '9789631000078', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'book_condition' => 'good', 'book_status' => 'available'],
                ['inventory_code' => 'VK-0008', 'isbn' => '9789631000085', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'book_condition' => 'good', 'book_status' => 'available'],
            ]);

            DB::table('borrowings')->insertOrIgnore([
                ['id' => '26a7ad4f-2501-4a05-99e8-8f4aaacbbdce', 'inventory_code' => 'MG-0009', 'user_id' => '6fcab0f3-689b-4ec6-9af6-f5f4caecc781', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'librarian_id' => '1e4a8f32-fd54-4901-bd91-9720eb7e5ddd', 'borrowed_at' => '2026-10-29', 'due_date' => '2026-11-19', 'returned_at' => null, 'status' => 'overdue', 'notify_by_email' => 1],
                ['id' => '75980f1e-967c-4cac-aa19-b5541e5fecf0', 'inventory_code' => 'MG-0001', 'user_id' => '41d813e5-de79-484a-8d48-3589dd1f7787', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'librarian_id' => '1e4a8f32-fd54-4901-bd91-9720eb7e5ddd', 'borrowed_at' => '2026-11-28', 'due_date' => '2026-12-19', 'returned_at' => null, 'status' => 'active', 'notify_by_email' => 1],
                ['id' => 'a49261cb-72fa-4900-b2b0-a396f6fb10ec', 'inventory_code' => 'MG-0011', 'user_id' => '41d813e5-de79-484a-8d48-3589dd1f7787', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'librarian_id' => '1e4a8f32-fd54-4901-bd91-9720eb7e5ddd', 'borrowed_at' => '2026-10-04', 'due_date' => '2026-10-25', 'returned_at' => '2026-10-19', 'status' => 'returned', 'notify_by_email' => 1],
                ['id' => 'aaa05fbc-3b52-4b9a-99dc-e062b1418b3b', 'inventory_code' => 'VK-0002', 'user_id' => '98da9b05-cc5a-4cb8-8cd8-fe5a1de934c6', 'library_id' => '1d35ce69-482a-49b7-b0da-b0bf61338050', 'librarian_id' => 'c95f08b9-7108-4527-8d7b-522c826aea40', 'borrowed_at' => '2026-11-23', 'due_date' => '2026-12-21', 'returned_at' => null, 'status' => 'active', 'notify_by_email' => 1],
                ['id' => 'd8ee670c-0da2-4e35-98ed-43da261022d0', 'inventory_code' => 'MG-0013', 'user_id' => 'fc7bb518-65ec-4e28-9255-4c9506218d93', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'librarian_id' => '1e4a8f32-fd54-4901-bd91-9720eb7e5ddd', 'borrowed_at' => '2026-11-03', 'due_date' => '2026-11-24', 'returned_at' => '2026-11-21', 'status' => 'returned', 'notify_by_email' => 1],
                ['id' => 'dd0d315f-24be-4831-92cd-0c97f65c46a9', 'inventory_code' => 'MG-0007', 'user_id' => '99f5e911-ce80-443f-bb83-a91cd93e2e45', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'librarian_id' => '1e4a8f32-fd54-4901-bd91-9720eb7e5ddd', 'borrowed_at' => '2026-10-24', 'due_date' => '2026-11-14', 'returned_at' => null, 'status' => 'overdue', 'notify_by_email' => 1],
                ['id' => 'fc23d4f1-f5f6-4594-88af-6dfe2d3a7978', 'inventory_code' => 'MG-0004', 'user_id' => '98da9b05-cc5a-4cb8-8cd8-fe5a1de934c6', 'library_id' => '2553f58b-a8bf-48e7-9efa-61d77c8a383b', 'librarian_id' => '1e4a8f32-fd54-4901-bd91-9720eb7e5ddd', 'borrowed_at' => '2026-11-15', 'due_date' => '2026-12-06', 'returned_at' => null, 'status' => 'active', 'notify_by_email' => 1],
            ]);

            DB::table('notification_dictionary')->insertOrIgnore([
                ['type' => 'reminder', 'message' => 'Kedves {name}! Emlékeztetünk, hogy a(z) „{title}” című könyv visszavitelének határideje {due_date}. Kérjük, hozd vissza időben a(z) {library} könyvtárba.'],
                ['type' => 'overdue', 'message' => 'Kedves {name}! A(z) „{title}” című könyv visszavitelének határideje ({due_date}) lejárt. Kérjük, mielőbb hozd vissza a(z) {library} könyvtárba.'],
                ['type' => 'return_confirmed', 'message' => 'Kedves {name}! Köszönjük, a(z) „{title}” című könyv visszavételét rögzítettük ({returned_at}).'],
            ]);

            DB::table('notifications')->insertOrIgnore([
                ['id' => '0a47b64c-e6d2-4e45-8f55-8996ca8de9e1', 'borrowing_id' => 'aaa05fbc-3b52-4b9a-99dc-e062b1418b3b', 'type' => 'reminder', 'channel' => 'email', 'scheduled_at' => '2026-12-19 08:00:00', 'sent_at' => null, 'status' => 'pending'],
                ['id' => '5c2b2acf-b0c4-4295-a965-2c7f78b8df92', 'borrowing_id' => 'dd0d315f-24be-4831-92cd-0c97f65c46a9', 'type' => 'reminder', 'channel' => 'email', 'scheduled_at' => '2026-11-12 08:00:00', 'sent_at' => '2026-11-12 08:00:00', 'status' => 'sent'],
                ['id' => '7f446b59-db20-48ba-977f-99b852eaee56', 'borrowing_id' => '26a7ad4f-2501-4a05-99e8-8f4aaacbbdce', 'type' => 'overdue', 'channel' => 'email', 'scheduled_at' => '2026-11-20 08:00:00', 'sent_at' => '2026-11-20 08:00:00', 'status' => 'sent'],
                ['id' => '8e5816ba-1a6d-4eb1-88cf-7551d58c3dd5', 'borrowing_id' => 'd8ee670c-0da2-4e35-98ed-43da261022d0', 'type' => 'return_confirmed', 'channel' => 'email', 'scheduled_at' => '2026-11-21 12:00:00', 'sent_at' => '2026-11-21 12:00:00', 'status' => 'sent'],
                ['id' => 'af2b477a-fa19-4603-a61f-12b1508d5478', 'borrowing_id' => 'fc23d4f1-f5f6-4594-88af-6dfe2d3a7978', 'type' => 'reminder', 'channel' => 'email', 'scheduled_at' => '2026-12-04 08:00:00', 'sent_at' => null, 'status' => 'pending'],
                ['id' => 'c734306b-ecf1-4b7a-b6f5-054dfa089ad7', 'borrowing_id' => '75980f1e-967c-4cac-aa19-b5541e5fecf0', 'type' => 'reminder', 'channel' => 'email', 'scheduled_at' => '2026-12-17 08:00:00', 'sent_at' => null, 'status' => 'pending'],
                ['id' => 'e2e00eda-f6c4-4afb-a41b-5de41d32d353', 'borrowing_id' => 'dd0d315f-24be-4831-92cd-0c97f65c46a9', 'type' => 'overdue', 'channel' => 'email', 'scheduled_at' => '2026-11-15 08:00:00', 'sent_at' => '2026-11-15 08:00:00', 'status' => 'sent'],
                ['id' => 'e458b1c3-6e5a-4239-9ce5-ee9c80666632', 'borrowing_id' => '26a7ad4f-2501-4a05-99e8-8f4aaacbbdce', 'type' => 'reminder', 'channel' => 'email', 'scheduled_at' => '2026-11-17 08:00:00', 'sent_at' => '2026-11-17 08:00:00', 'status' => 'sent'],
                ['id' => 'e8cd3123-156b-4175-aff6-105208abbb90', 'borrowing_id' => 'a49261cb-72fa-4900-b2b0-a396f6fb10ec', 'type' => 'return_confirmed', 'channel' => 'email', 'scheduled_at' => '2026-10-19 12:00:00', 'sent_at' => '2026-10-19 12:00:00', 'status' => 'sent'],
            ]);

        });
    }
}
