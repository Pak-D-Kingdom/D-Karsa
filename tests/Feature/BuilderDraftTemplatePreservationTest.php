<?php

namespace Tests\Feature;

use Tests\TestCase;

class BuilderDraftTemplatePreservationTest extends TestCase
{
    /**
     * Test: Halaman builder memuat mekanisme proteksi penyimpanan draf template
     */
    public function test_builder_view_contains_draft_template_preservation_logic(): void
    {
        $response = $this->get('/buat-undangan');
        $response->assertStatus(200);

        $content = $response->getContent();

        // 1. Kunci proteksi restorasi
        $this->assertStringContainsString('window._isRestoringDraft', $content, 'Harus ada lock _isRestoringDraft untuk mencegah cascading event menimpa template');

        // 2. selectTemplate harus memanggil saveDraftToStorage
        $this->assertStringContainsString('saveDraftToStorage()', $content, 'selectTemplate harus langsung memicu penyimpanan draf');

        // 3. onSelectCategoryChapter & onSubCategoryChange tidak boleh menimpa saat _isRestoringDraft
        $this->assertStringContainsString('!window._isRestoringDraft', $content, 'onSelectCategoryChapter dan onSubCategoryChange harus memeriksa _isRestoringDraft');

        // 4. Banner draf memiliki ringkasan tema & kategori yang tersimpan
        $this->assertStringContainsString('draftSavedSummaryText', $content, 'Banner draf harus memiliki ID draftSavedSummaryText untuk menampilkan tema tersimpan');

        // 5. Restorasi draf mengecualikan structural keys dari cascading event change
        $this->assertStringContainsString('[\'category\', \'sub_category\', \'selected_theme\', \'selected_package\'].includes(key)', $content, 'Field structural harus dikecualikan dari loop change event');

        // 6. Restorasi draf memulihkan tema template di akhir proses
        $this->assertStringContainsString('selectTemplate(themeToRestore, false, false)', $content, 'restoreDraftData harus memulihkan tema template tersimpan secara eksplisit');

        // 7. Skrip utama harus tetap valid agar kontrol preview, kustom, dan langkah form dapat berjalan.
        $this->assertStringContainsString("raw.split(/\\r?\\n/)", $content, 'Pemisah cerita harus menggunakan regex satu baris yang valid');

        // 8. Data form harus me-refresh preview, tidak hanya saat desain template berubah.
        $this->assertStringContainsString('currentLoadedPreviewUrl !== targetUrl', $content, 'URL preview terbaru harus memicu reload iframe');

        // 9. Pilihan warna harus memakai jalur pemilihan template yang sama dengan kartu aktif dan preview.
        $this->assertStringContainsString('resolveSelectableTemplate(item)', $content, 'Swatch warna harus menyinkronkan template aktif yang tersedia');

        // 10. Membuang draf juga harus membuang cache foto preview yang tersimpan terpisah.
        $this->assertStringContainsString('clearDraftPreviewMedia();', $content, 'Draf yang dibuang tidak boleh meninggalkan cache foto');

        // 11. Auto-save tidak boleh langsung membuat ulang draf yang baru dibuang.
        $this->assertStringContainsString('window._draftDiscarded = true;', $content, 'Membuang draf harus mengunci auto-save sampai ada isian baru');

        // 12. Preview aktif harus memakai URL baru setelah draf dibuang, agar DOM iframe lama tidak tersisa.
        $this->assertStringContainsString("params.set('_preview_reset', previewResetNonce)", $content, 'Draf yang dibuang harus memaksa reload preview baru');

        // 13. Reset foto harus diterima oleh bridge di template, bukan hanya dikirim oleh builder.
        $bridge = file_get_contents(resource_path('views/templates/partials/preview-media-bridge.blade.php'));
        $this->assertStringContainsString("data.type === 'RESET_PREVIEW_PHOTO'", $bridge, 'Bridge template harus merespons reset foto draf');
        $this->assertStringContainsString("get('preview') === '1'", $bridge, 'Demo bersih tidak boleh membaca cache foto builder');

        // 14. Cache media tanpa draf aktif harus dibersihkan saat builder dimuat kembali.
        $this->assertStringContainsString('clearOrphanedPreviewMediaOnLoad();', $content, 'Builder harus membersihkan foto yatim saat halaman dibuka');

        // 15. Cache foto draf hanya boleh dipakai setelah unggahan/pemulihan draf yang eksplisit.
        $this->assertStringContainsString("params.set('preview_media', '1')", $content, 'Preview harus menandai media yang memang aktif');

        // 16. Filter gaya lama harus tetap dapat memilih desain unik yang tersedia.
        $this->assertStringContainsString('function resolveSelectableTemplate(item)', $content, 'Pilihan gaya harus dipetakan ke template unik aktif');
    }
}
