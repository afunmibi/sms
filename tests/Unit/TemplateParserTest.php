<?php

namespace Tests\Unit;

use App\Services\TemplateParser;
use Tests\TestCase;

class TemplateParserTest extends TestCase
{
    protected TemplateParser $parser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->parser = new TemplateParser();
    }

    public function test_parse_replaces_variables(): void
    {
        $template = 'Hello {name}, your code is {code}';
        $variables = [
            'name' => 'John',
            'code' => '123456',
        ];

        $result = $this->parser->parse($template, $variables);

        $this->assertEquals('Hello John, your code is 123456', $result);
    }

    public function test_parse_preserves_unmatched_variables(): void
    {
        $template = 'Hello {name}, your code is {code}';
        $variables = [
            'name' => 'John',
        ];

        $result = $this->parser->parse($template, $variables);

        $this->assertEquals('Hello John, your code is {code}', $result);
    }

    public function test_extract_variables_finds_all_variables(): void
    {
        $template = 'Hello {name}, your {item} costs ${price}';

        $variables = $this->parser->extractVariables($template);

        $this->assertEquals(['name', 'item', 'price'], $variables);
    }

    public function test_extract_variables_returns_unique(): void
    {
        $template = '{name} said hello to {name} again';

        $variables = $this->parser->extractVariables($template);

        $this->assertEquals(['name'], $variables);
    }

    public function test_validate_variables_passes_with_all_variables(): void
    {
        $template = 'Hello {name}, welcome to {company}';
        $variables = [
            'name' => 'John',
            'company' => 'Acme Inc',
        ];

        $result = $this->parser->validateVariables($template, $variables);

        $this->assertTrue($result);
    }

    public function test_validate_variables_fails_with_missing_variables(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Missing required variables: name, company');

        $template = 'Hello {name}, welcome to {company}';
        $variables = [];

        $this->parser->validateVariables($template, $variables);
    }

    public function test_get_preview_with_sample_data(): void
    {
        $template = 'Hello {name}, your code is {code}';
        $sampleData = [
            'name' => 'John',
        ];

        $preview = $this->parser->getPreview($template, $sampleData);

        $this->assertEquals('Hello John, your code is [VAR]', $preview);
    }

    public function test_get_preview_replaces_all_with_placeholders(): void
    {
        $template = '{greeting} {name}!';
        $sampleData = [];

        $preview = $this->parser->getPreview($template, $sampleData);

        $this->assertEquals('[VAR] [VAR]!', $preview);
    }
}
