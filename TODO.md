# TODO: Fix Penduduk NULL fields & removed columns

## Problem
- `tempat_lahir`, `golongan_darah`, `agama`, `pendidikan`, `pekerjaan`, `status_perkawinan` stored as NULL despite input
- `ayah_id`, `ibu_id`, `foto` columns removed from DB but still referenced in code

## Root Cause
1. `KartuKeluargaController@store` only validates/saves 6 fields per anggota (missing the 6 nullable fields + golongan_darah)
2. `KartuKeluarga/Create.vue` missing `golongan_darah` in form default and UI
3. `PendudukController` still validates `ayah_id`, `ibu_id`, `foto`
4. `Penduduk` model still has removed columns in `$fillable` and relations

## Plan
- [x] 1. `app/Http/Controllers/KartuKeluargaController.php` — Add validation & save for `tempat_lahir`, `golongan_darah`, `agama`, `pendidikan`, `pekerjaan`, `status_perkawinan`, `is_alive`
- [x] 2. `resources/js/Pages/KartuKeluarga/Create.vue` — Add `golongan_darah` to default object, sanitize payload, add UI select for golongan darah
- [x] 3. `app/Http/Controllers/PendudukController.php` — Remove `ayah_id`, `ibu_id`, `foto` validation and file handling
- [x] 4. `app/Models/Penduduk.php` — Remove `ayah_id`, `ibu_id`, `foto` from `$fillable`; remove/comment relations