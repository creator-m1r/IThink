#!/usr/bin/env php
<?php
/**
 * Knowledge Base Verification Script
 * 
 * Verifies that the IThink Knowledge Base is correctly structured
 * and that the AGI_php system runs correctly with it.
 */

declare(strict_types=1);

echo "=== IThink Knowledge Base Verification ===\n\n";

$allPassed = true;

// 1. JSON syntax check
echo "1. Checking JSON syntax...\n";
$files = [
    'knowledge/rules/rules.json',
    'knowledge/episodes/episodes.json',
    'knowledge/knowledge_base.json',
    'knowledge/examples/example_tick.json',
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    $decoded = json_decode($content, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo "   FAIL: $file - " . json_last_error_msg() . "\n";
        $allPassed = false;
    } else {
        echo "   PASS: $file\n";
    }
}

// 2. Rules structure check
echo "\n2. Checking rules structure...\n";
$rules = json_decode(file_get_contents('knowledge/rules/rules.json'), true);
if (isset($rules['rules']) && is_array($rules['rules'])) {
    $active = 0;
    $candidate = 0;
    foreach ($rules['rules'] as $rule) {
        $required = ['rule', 'conditions', 'status', 'boundary', 'source', 'created', 'verification'];
        foreach ($required as $field) {
            if (!isset($rule[$field])) {
                echo "   FAIL: rule missing required field $field\n";
                $allPassed = false;
            }
        }
        if ($rule['status'] === 'active') $active++;
        if ($rule['status'] === 'candidate') $candidate++;
    }
    $total = count($rules['rules']);
    echo "   Total rules: $total (active: $active, candidate: $candidate)\n";
    if ($total !== 9 || $active !== 4 || $candidate !== 5) {
        echo "   FAIL: expected 9 total, 4 active, 5 candidate\n";
        $allPassed = false;
    } else {
        echo "   PASS: counts match expected\n";
    }
} else {
    echo "   FAIL: rules.json missing 'rules' array\n";
    $allPassed = false;
}

// 3. Episodes structure check
echo "\n3. Checking episodes structure...\n";
$episodes = json_decode(file_get_contents('knowledge/episodes/episodes.json'), true);
if (isset($episodes['episodes']) && is_array($episodes['episodes'])) {
    $active = 0;
    $candidate = 0;
    foreach ($episodes['episodes'] as $ep) {
        $required = ['episode_id', 'timestamp', 'tick', 'goal', 'sense', 'workspace_active', 'processor', 'action', 'error', 'resolution', 'status', 'boundary', 'verification_status'];
        foreach ($required as $field) {
            if (!isset($ep[$field])) {
                echo "   FAIL: episode missing required field $field\n";
                $allPassed = false;
            }
        }
        if ($ep['status'] === 'active') $active++;
        if ($ep['status'] === 'candidate') $candidate++;
    }
    $total = count($episodes['episodes']);
    echo "   Total episodes: $total (active: $active, candidate: $candidate)\n";
    if ($total !== 6 || $active !== 3 || $candidate !== 3) {
        echo "   FAIL: expected 6 total, 3 active, 3 candidate\n";
        $allPassed = false;
    } else {
        echo "   PASS: counts match expected\n";
    }
} else {
    echo "   FAIL: episodes.json missing 'episodes' array\n";
    $allPassed = false;
}

// 4. Example tick structure check
echo "\n4. Checking example_tick.json structure...\n";
$tick = json_decode(file_get_contents('knowledge/examples/example_tick.json'), true);
if (isset($tick['goalRecord'], $tick['lemmas'], $tick['hasModel'], $tick['hasVerification'])) {
    echo "   PASS: all required fields present\n";
    echo "   Lemmas count: " . count($tick['lemmas']) . "\n";
} else {
    echo "   FAIL: missing required fields\n";
    $allPassed = false;
}

// 5. Run AGI_php tests
echo "\n5. Running AGI_php test suite...\n";
exec('php tests/run.php 2>&1', $output, $returnCode);
if ($returnCode === 0) {
    $lastLine = end($output);
    if (strpos($lastLine, 'passed, 0 failed') !== false) {
        echo "   PASS: $lastLine\n";
    } else {
        echo "   FAIL: unexpected output: $lastLine\n";
        $allPassed = false;
    }
} else {
    echo "   FAIL: test suite returned code $returnCode\n";
    $allPassed = false;
}

// 6. Run vertical slice
echo "\n6. Running vertical slice (00BC §6)...\n";
exec('php bin/ithink.php slice --output text 2>&1', $output, $returnCode);
if ($returnCode === 0) {
    $outputStr = implode("\n", $output);
    if (strpos($outputStr, 'Contract: COMPATIBLE') !== false &&
        strpos($outputStr, 'Audit: COMPLETE_VERIFIED') !== false &&
        strpos($outputStr, 'active unchanged without approval: yes') !== false) {
        echo "   PASS: vertical slice completed successfully\n";
    } else {
        echo "   FAIL: unexpected output\n";
        echo implode("\n", $output) . "\n";
        $allPassed = false;
    }
} else {
    echo "   FAIL: slice command returned code $returnCode\n";
    $allPassed = false;
}

// 7. Run batch-2 slice
echo "\n7. Running Batch-2 slice (AL-107..127)...\n";
exec('php bin/ithink.php slice2 --output text 2>&1', $output, $returnCode);
if ($returnCode === 0) {
    $outputStr = implode("\n", $output);
    if (strpos($outputStr, 'Contract: COMPATIBLE') !== false &&
        strpos($outputStr, 'Diagnosis: OK') !== false &&
        strpos($outputStr, 'Candidate: LC-s2-gain-1') !== false) {
        echo "   PASS: batch-2 slice completed successfully\n";
    } else {
        echo "   FAIL: unexpected output\n";
        echo implode("\n", $output) . "\n";
        $allPassed = false;
    }
} else {
    echo "   FAIL: slice2 command returned code $returnCode\n";
    $allPassed = false;
}

// Summary
echo "\n=== Verification Summary ===\n";
if ($allPassed) {
    echo "✓ ALL CHECKS PASSED - Knowledge Base VERIFIED\n";
    exit(0);
} else {
    echo "✗ SOME CHECKS FAILED - Knowledge Base NOT VERIFIED\n";
    exit(1);
}