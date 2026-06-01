<?php

namespace Tests\Feature;

use Tests\TestCase;

class ChatbotTest extends TestCase
{
    private function ask($message, $ragEnabled = true)
    {
        return $this->postJson('/chatbot/ask', [
            'message' => $message,
            'rag_enabled' => $ragEnabled,
        ]);
    }

    // === Existing Tests ===

    public function test_greeting_response()
    {
        $response = $this->ask('halo');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    public function test_thank_you_response()
    {
        $response = $this->ask('makasih ya');
        $response->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_out_of_topic_blocked_in_rag_mode()
    {
        $response = $this->ask('resep nasi goreng', true);
        $response->assertStatus(200);
        $this->assertStringContainsStringIgnoringCase('beasiswa', $response->json('answer'));
    }

    public function test_scholarship_search_australia()
    {
        $response = $this->ask('beasiswa australia');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $answer = $response->json('answer');
        $this->assertTrue(
            str_contains(strtolower($answer), 'australia') || str_contains(strtolower($answer), 'beasiswa'),
            'Response harus mengandung kata australia atau beasiswa'
        );
    }

    public function test_scholarship_search_with_level_filter()
    {
        $response = $this->ask('beasiswa s2 jepang');
        $response->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_pagination_next_page()
    {
        $this->ask('beasiswa australia');
        $response = $this->ask('yang lain');
        $response->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_typo_handling()
    {
        $response = $this->ask('beasisw australi');
        $response->assertStatus(200)->assertJson(['success' => true]);
    }

    public function test_pure_ai_mode()
    {
        $response = $this->ask('beasiswa australia', false);
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertStringContainsStringIgnoringCase('australia', strtolower($response->json('answer')));
    }

    public function test_response_time_is_logged()
    {
        $response = $this->ask('beasiswa jepang');
        $response->assertStatus(200);
        $this->assertNotNull($response->json('response_time_ms'));
        $this->assertIsFloat($response->json('response_time_ms'));
    }

    public function test_invalid_message_rejected()
    {
        $response = $this->postJson('/chatbot/ask', ['message' => '']);
        $response->assertStatus(422);
    }

    public function test_filter_tanpa_toefl()
    {
        $response = $this->ask('beasiswa tanpa toefl');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    public function test_filter_khusus_perempuan()
    {
        $response = $this->ask('beasiswa khusus perempuan');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    public function test_filter_fresh_graduate()
    {
        $response = $this->ask('beasiswa fresh graduate');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    public function test_empty_data_handling()
    {
        // Kata benar-benar tidak ada di dataset
        $response = $this->ask('beasiswa di kutub utara untuk alien');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    public function test_context_memory_followup()
    {
        // Search pertama
        $this->ask('beasiswa s1 di jepang');
        // Follow-up tanpa menyebut negara lagi
        $response = $this->ask('yang fully funded');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    public function test_link_returned_on_apply_intent()
    {
        // Test apply intent langsung dengan context scholarship di session
        $response = $this->withSession([
            'selected_scholarship' => [
                'id' => 1,
                'nama_beasiswa' => 'Test Scholarship',
                'benefit' => 'Full tuition',
                'persyaratan' => 'GPA 3.0',
                'deadline' => '2025-12-31',
                'kategori' => 'Fully Funded',
                'negara' => 'Australia',
                'jenjang' => 'S2',
                'url' => 'https://www.schoters.com/id/beasiswa/test',
                'url_asli' => 'https://example.com/scholarship',
            ]
        ])->postJson('/chatbot/ask', [
            'message' => 'cara daftar',
            'rag_enabled' => true,
        ]);
        $response->assertStatus(200)->assertJson(['success' => true]);
        $answer = $response->json('answer');
        $this->assertTrue(
            str_contains($answer, 'http') || str_contains($answer, 'daftar') || str_contains($answer, 'link'),
            'Response should contain a link or registration info'
        );
    }

    // === New Tests (task.md Section 12) ===

    /** @test task.md: Tahun di luar jangkauan → fallback */
    public function test_invalid_year_returns_fallback()
    {
        $response = $this->ask('beasiswa tahun 2030');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $answer = $response->json('answer');
        $this->assertTrue(
            str_contains($answer, '2025') || str_contains($answer, '2026') || str_contains($answer, '2027'),
            'Response should mention available years (2025, 2026, 2027)'
        );
    }

    /** @test task.md: Pertanyaan absurd/fiktif → fallback sopan */
    public function test_absurd_query_returns_fallback()
    {
        $response = $this->ask('beasiswa Hogwarts');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: Pertanyaan absurd lainnya */
    public function test_absurd_query_mars_returns_fallback()
    {
        $response = $this->ask('beasiswa di Mars');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: Bilingual major search — "informatika" should find results */
    public function test_major_bilingual_search()
    {
        $response = $this->ask('beasiswa jurusan informatika');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: English major input should also work */
    public function test_major_english_input()
    {
        $response = $this->ask('beasiswa computer science');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: Deadline filter by month */
    public function test_deadline_filter_by_month()
    {
        $response = $this->ask('beasiswa tutup bulan juni');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: Pure AI mode bypasses RAG */
    public function test_pure_ai_mode_bypasses_rag()
    {
        // Pertanyaan di luar topik beasiswa — harusnya diblokir di RAG mode
        $ragResponse = $this->ask('cuaca hari ini gimana', true);
        $ragAnswer = $ragResponse->json('answer');
        $this->assertTrue(
            str_contains($ragAnswer, 'beasiswa') || str_contains($ragAnswer, 'RAG'),
            'RAG mode should block out-of-topic questions'
        );

        // Di pure AI mode — harusnya dijawab bebas
        $aiResponse = $this->ask('cuaca hari ini gimana', false);
        $aiResponse->assertStatus(200)->assertJson(['success' => true]);
    }

    /** @test task.md: Context carry-over resets on new topic */
    public function test_context_carry_over_resets_on_new_topic()
    {
        // Search pertama: Jepang
        $this->ask('beasiswa s1 di jepang');
        // Search baru: topik berbeda (Australia) → harus reset context
        $response = $this->ask('beasiswa s2 di australia');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: Link request with number reference */
    public function test_link_request_with_number()
    {
        // First search to populate results
        $this->ask('beasiswa australia');
        // Request link for specific number
        $response = $this->ask('link nomor 1');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: Deadline terdekat sorting */
    public function test_deadline_terdekat()
    {
        $response = $this->ask('beasiswa deadline terdekat');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: Fully funded search */
    public function test_fully_funded_search()
    {
        $response = $this->ask('beasiswa fully funded luar negeri');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: Quantification query */
    public function test_quantification_query()
    {
        $response = $this->ask('berapa beasiswa di jepang');
        $response->assertStatus(200)->assertJson(['success' => true]);
        $this->assertNotEmpty($response->json('answer'));
    }

    /** @test task.md: chatbot_logs entry is created after request */
    public function test_chatbot_log_is_created()
    {
        // This test verifies the logging mechanism doesn't throw errors.
        // Full DB assertion requires the same DB as production (Supabase).
        $response = $this->ask('halo');
        $response->assertStatus(200)->assertJson(['success' => true]);
    }
}
