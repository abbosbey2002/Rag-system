<?php

namespace Tests\Unit\Modules\Rag;

use Modules\Rag\Services\OpenAIService;
use Modules\Rag\Services\RagService;
use Tests\TestCase;

class RagServiceBuildPromptTest extends TestCase
{
    public function test_build_prompt_contains_context_and_question_roles(): void
    {
        $openai = $this->createMock(OpenAIService::class);
        $service = new RagService($openai);

        $messages = $service->buildPrompt('Qanday?', ['bir', 'ikki']);

        $this->assertCount(2, $messages);
        $this->assertSame('system', $messages[0]['role']);
        $this->assertSame('user', $messages[1]['role']);
        $this->assertSame('Qanday?', $messages[1]['content']);
        $this->assertStringContainsString('bir', $messages[0]['content']);
        $this->assertStringContainsString('ikki', $messages[0]['content']);
        $this->assertStringContainsString('Qanday?', $messages[0]['content']);
    }

    public function test_build_prompt_uses_fallback_when_chunks_empty(): void
    {
        $openai = $this->createMock(OpenAIService::class);
        $service = new RagService($openai);

        $messages = $service->buildPrompt('Savol', []);

        $this->assertStringContainsString('No context available.', $messages[0]['content']);
    }
}
