<?php

declare(strict_types=1);

$finder = PhpCsFixer\Finder::create()
    ->exclude('vendor')
    ->in(__DIR__);

return (new PhpCsFixer\Config())
    ->setUsingCache(true)
    ->setRules([
        '@PSR2' => true,
        // Keep the empty-body handling of the removed braces rule
        'braces_position' => [
            'allow_single_line_anonymous_functions' => false,
            'allow_single_line_empty_anonymous_classes' => false,
        ],
        'encoding' => true,
        // Together with @PSR2, declare_parentheses, single_space_around_construct and
        // the curly_brace_block token of no_extra_blank_lines replace the deprecated braces
        'declare_parentheses' => true,
        'single_space_around_construct' => [
            // @PSR2 list plus 'match', as braces did
            'constructs_followed_by_a_single_space' => [
                'abstract', 'as', 'case', 'catch', 'class', 'do', 'else', 'elseif', 'final', 'for', 'foreach',
                'function', 'if', 'interface', 'match', 'namespace', 'private', 'protected', 'public', 'static',
                'switch', 'trait', 'try', 'use_lambda', 'while',
            ],
            'constructs_preceded_by_a_single_space' => ['as', 'else', 'elseif', 'use_lambda'],
        ],
        'elseif' => true,
        'no_spaces_after_function_name' => true,
        'function_declaration' => true,
        'indentation_type' => true,
        'blank_line_after_namespace' => true,
        'line_ending' => true,
        'constant_case' => ['case' => 'lower'], // Replaces lowercase_constants
        'lowercase_keywords' => true,
        'no_closing_tag' => true,
        'single_line_after_imports' => true,
        'no_trailing_whitespace' => true,
        'modifier_keywords' => true, // Replaces visibility_required
        'whitespace_after_comma_in_array' => true,
        'blank_line_after_opening_tag' => true,
        'no_empty_statement' => true,
        'no_extra_blank_lines' => ['tokens' => ['extra', 'curly_brace_block']], // Replaces no_extra_consecutive_blank_lines
        'type_declaration_spaces' => ['elements' => ['function']], // Replaces function_typehint_space
        'no_leading_namespace_whitespace' => true,
        'no_blank_lines_after_class_opening' => true,
        'no_blank_lines_after_phpdoc' => true,
        'phpdoc_scalar' => true,
        'phpdoc_types' => true,
        'no_leading_import_slash' => true,
        'blank_line_before_statement' => ['statements' => ['return']], // Replaces blank_line_before_return
        'self_accessor' => false,
        'no_short_bool_cast' => true,
        'no_trailing_comma_in_singleline' => ['elements' => ['array']], // Replaces no_trailing_comma_in_singleline_array
        'no_singleline_whitespace_before_semicolons' => true,
        'cast_spaces' => true,
        'standardize_not_equals' => true,
        'ternary_operator_spaces' => true,
        'trim_array_spaces' => true,
        'no_unused_imports' => true,
        'no_whitespace_in_blank_line' => true,
        'header_comment' => false,
        'linebreak_after_opening_tag' => true,
        'array_syntax' => ['syntax' => 'short'],
        'declare_strict_types' => true,
        'phpdoc_align' => true,
    ])
    ->setFinder($finder);