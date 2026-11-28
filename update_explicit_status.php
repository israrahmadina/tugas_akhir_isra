<?php

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/tests/Feature'));
$updatedFiles = 0;

foreach ($iterator as $file) {
    if ($file->isFile() && str_ends_with($file->getFilename(), 'Test.php')) {
        $content = file_get_contents($file->getPathname());
        $lines = explode("\n", $content);
        $newLines = [];
        $changed = false;

        for ($i = 0; $i < count($lines); $i++) {
            $line = $lines[$i];
            
            // If line has $response->assertRedirect or $response->assertSessionHasErrors or $response->assertSessionHas
            // Check if previous non-empty line already has assertStatus
            if (preg_match('/(\s+)\$response->assertRedirect\(/', $line, $matches) ||
                preg_match('/(\s+)\$response->assertSessionHasErrors\(/', $line, $matches) ||
                preg_match('/(\s+)\$response->assertSessionHas\(/', $line, $matches)) {
                
                $indent = $matches[1];
                
                // Check backwards in newLines for assertStatus
                $hasStatus = false;
                for ($k = count($newLines) - 1; $k >= max(0, count($newLines) - 5); $k--) {
                    if (str_contains($newLines[$k], '$response->assertStatus')) {
                        $hasStatus = true;
                        break;
                    }
                    if (str_contains($newLines[$k], '$response =') || str_contains($newLines[$k], 'public function')) {
                        break;
                    }
                }

                if (!$hasStatus) {
                    $newLines[] = $indent . '$response->assertStatus(302);';
                    $changed = true;
                }
            }

            $newLines[] = $line;
        }

        if ($changed) {
            file_put_contents($file->getPathname(), implode("\n", $newLines));
            echo "Updated: " . $file->getFilename() . "\n";
            $updatedFiles++;
        }
    }
}

echo "Total files updated: $updatedFiles\n";
